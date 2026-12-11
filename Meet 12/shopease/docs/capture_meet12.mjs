import { spawn } from 'node:child_process';
import { mkdtemp, readFile, writeFile, mkdir, rm } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { join, resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const app = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const images = resolve(app, '../Images');
const profile = await mkdtemp(join(tmpdir(), 'shopease-capture-'));
const browser = spawn('C:/Program Files/Google/Chrome/Application/chrome.exe', [
  '--headless=new', '--remote-debugging-port=0', '--no-first-run',
  '--no-default-browser-check', `--user-data-dir=${profile}`, 'about:blank',
], { windowsHide: true, stdio: 'ignore' });
const pause = ms => new Promise(r => setTimeout(r, ms));
let socket;
let sequence = 0;
const pending = new Map();
function call(method, params = {}) {
  const id = ++sequence;
  return new Promise((resolve, reject) => {
    const timeout = setTimeout(() => { pending.delete(id); reject(new Error(`CDP timeout: ${method}`)); }, 20000);
    pending.set(id, { resolve, reject, timeout });
    socket.send(JSON.stringify({ id, method, params }));
  });
}
async function evaluate(expression) {
  const result = await call('Runtime.evaluate', { expression, returnByValue: true, awaitPromise: true });
  if (result.exceptionDetails) throw new Error(result.exceptionDetails.text);
  return result.result?.value;
}
async function waitFor(expression) {
  for (let i = 0; i < 100; i++) {
    try { if (await evaluate(expression)) return; } catch {}
    await pause(150);
  }
  throw new Error('Page did not become ready: ' + expression);
}
try {
  let port;
  for (let i = 0; i < 100; i++) {
    try { port = (await readFile(join(profile, 'DevToolsActivePort'), 'utf8')).split('\n')[0]; break; } catch { await pause(100); }
  }
  if (!port) throw new Error('Chrome DevTools port did not become available.');
  const target = await (await fetch(`http://127.0.0.1:${port}/json/new?${encodeURIComponent('http://localhost:8086/login')}`, { method: 'PUT' })).json();
  socket = new WebSocket(target.webSocketDebuggerUrl);
  await new Promise((resolve, reject) => { socket.addEventListener('open', resolve, { once: true }); socket.addEventListener('error', reject, { once: true }); });
  socket.addEventListener('message', event => {
    const data = JSON.parse(event.data);
    const request = pending.get(data.id);
    if (!request) return;
    clearTimeout(request.timeout);
    pending.delete(data.id);
    if (data.error) request.reject(new Error(JSON.stringify(data.error))); else request.resolve(data.result);
  });
  await call('Page.enable');
  await call('Runtime.enable');
  await call('Emulation.setDeviceMetricsOverride', { width: 1600, height: 1100, deviceScaleFactor: 1, mobile: false });
  async function navigate(path) {
    await call('Page.navigate', { url: 'http://localhost:8086' + path });
    await waitFor(`location.pathname === ${JSON.stringify(path.split('?')[0])} && document.readyState === 'complete'`);
    await pause(300);
    const title = await evaluate('document.title');
    if (/error|exception/i.test(title)) throw new Error(`Page error: ${path}: ${title}`);
  }
  async function shot(name) {
    await evaluate("Promise.all(Array.from(document.images, img => img.complete ? Promise.resolve() : new Promise(resolve => { img.onload=resolve; img.onerror=resolve; }))).then(() => document.fonts.ready).then(() => true)");
    const {cssContentSize: c} = await call('Page.getLayoutMetrics');
    const result = await call('Page.captureScreenshot', {format:'png',captureBeyondViewport:true,clip:{x:0,y:0,width:c.width,height:c.height,scale:1}});
    await mkdir(images,{recursive:true}); await writeFile(join(images,name+'.png'),Buffer.from(result.data,'base64'));
    console.log(name, await evaluate('location.pathname'));
  }
  async function submitForm(selector, values = {}) {
    await evaluate(`(() => {
      const form = document.querySelector(${JSON.stringify(selector)});
      for (const [name, value] of Object.entries(${JSON.stringify(values)})) {
        form.elements.namedItem(name).value = value;
      }
      form.requestSubmit();
      return true;
    })()`);
  }

  const order = JSON.parse(await readFile(join(app, 'writable/cache/meet12-screens.json'), 'utf8'));
  async function screens(list) {
    for (const [name, path] of list) {
      await navigate(path);
      await shot(name);
    }
  }
  async function login(role, path) {
    await navigate('/login');
    await submitForm('form[action$="/login"]', {identity: role + '@shopease.test', password: role + '123'});
    await waitFor(`location.pathname === ${JSON.stringify(path)} && document.readyState === 'complete'`);
  }
  async function logout() {
    await submitForm('form[action$="/logout"]');
    await waitFor("location.pathname === '/' && document.readyState === 'complete'");
  }
  await call('Page.navigate', {url:'http://localhost:8086/keranjang'});
  await waitFor("location.pathname === '/login' && document.body.innerText.includes('Silakan masuk terlebih dahulu')");
  await shot('01-login-pembeli');
  await submitForm('form[action$="/login"]', {identity: 'pembeli@shopease.test', password: 'pembeli123'});
  await waitFor("location.pathname === '/keranjang' && document.body.innerText.includes('Keranjang Belanja')");
  await screens([['02-katalog','/katalog'], ['03-filter','/katalog?q=Notebook&kategori=1'], ['04-produk','/produk/notebook-grid-a5']]);
  await submitForm('form[action$="/keranjang/tambah"]', {qty: '1', varian:'Biru'});
  await waitFor("location.pathname === '/keranjang' && document.body.innerText.includes('Notebook Grid A5')");
  await shot('05-keranjang');
  await screens([
    ['06-checkout','/checkout'],
    ['07-bukti-transfer','/pesanan/' + order.menunggu_pembayaran],
    ['08-riwayat-pesanan','/pesanan'],
    ['09-lacak-kiriman','/pesanan/' + order.dikirim],
    ['10-pesanan-selesai','/pesanan/' + order.selesai],
  ]);
  await logout();
  await login('admin', '/admin/dashboard');
  await screens([
    ['11-crud-kategori','/admin/kategori'],
    ['12-daftar-produk','/admin/produk'],
    ['13-tambah-produk','/admin/produk/baru'],
    ['14-ubah-produk','/admin/produk/1/edit'],
    ['15-produk-nonaktif','/admin/produk?aktif=0'],
    ['16-daftar-pesanan','/admin/pesanan'],
    ['17-antrean-verifikasi','/admin/pembayaran'],
    ['18-verifikasi-bukti','/admin/pesanan/' + order.menunggu_verifikasi],
  ]);
  await logout();
  await login('operator','/admin/pesanan');
  await shot('19-antrean-operator');
  await screens([
    ['20-form-kurir-resi','/admin/pesanan/' + order.diproses],
    ['21-tandai-selesai','/admin/pesanan/' + order.dikirim],
  ]);
  await call('Browser.close');
} finally {
  socket?.close();
  if (browser.exitCode === null) browser.kill();
  // Delete only the temporary browser profile created by this script.
  if (resolve(profile).startsWith(resolve(tmpdir()) + '\\') && dirname(profile) === resolve(tmpdir()) && profile.includes('shopease-capture-')) {
    for (let i = 0; i < 10; i++) {
      try { await rm(profile, { recursive: true, force: true }); break; } catch { await pause(300); }
    }
  }
}
