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
  const target = await (await fetch(`http://127.0.0.1:${port}/json/new?${encodeURIComponent('http://localhost:8084/login')}`, { method: 'PUT' })).json();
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
    await call('Page.navigate', { url: 'http://localhost:8084' + path });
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
  await waitFor("document.readyState === 'complete' && !!document.querySelector('#username')");
  await shot('06-login');
  for (const [name,path] of [['07-registrasi','/register'],['08-beranda','/'],['09-katalog','/katalog'],['10-detail-produk','/produk/notebook-grid-a5'],['11-tentang','/tentang'],['12-kontak','/kontak']]) { await navigate(path); await shot(name); }
  await navigate('/login');
  await evaluate("document.querySelector('#username').value='pembeli'; document.querySelector('#password').value='pembeli123'; document.querySelector('#username').form.requestSubmit(); true");
  await waitFor("location.pathname === '/katalog' && document.readyState === 'complete'");
  await navigate('/produk/notebook-grid-a5');
  await evaluate("document.querySelector('form[action*=\"keranjang/tambah\"]').requestSubmit(); true");
  await waitFor("location.pathname === '/keranjang' && document.readyState === 'complete'");
  await shot('13-keranjang');
  for (const [name,path] of [['14-checkout','/checkout'],['15-favorit','/favorit'],['16-riwayat-pesanan','/pesanan'],['17-detail-pesanan','/pesanan/1']]) { await navigate(path); await shot(name); }
  await evaluate("document.querySelector('form[action*=\"logout\"]').requestSubmit(); true");
  await waitFor("location.pathname === '/' && document.readyState === 'complete'");
  await navigate('/login');
  await evaluate("document.querySelector('#username').value='admin'; document.querySelector('#password').value='admin123'; document.querySelector('#username').form.requestSubmit(); true");
  await waitFor("location.pathname === '/admin/dashboard' && document.readyState === 'complete' && document.body.innerText.includes('Status Toko Hari Ini')");
  for (const [name,path] of [['18-admin-produk','/admin/produk'],['19-admin-produk-baru','/admin/produk/baru'],['20-admin-kategori','/admin/kategori'],['21-admin-pesanan','/admin/pesanan'],['22-admin-detail-pesanan','/admin/pesanan/1'],['23-admin-pembayaran','/admin/pembayaran'],['24-admin-laporan','/admin/laporan'],['25-admin-pelanggan','/admin/pelanggan'],['26-admin-ulasan','/admin/ulasan']]) { await navigate(path); await shot(name); }
  await evaluate("document.querySelector('form[action*=\"logout\"]').requestSubmit(); true");
  await waitFor("location.pathname === '/' && document.readyState === 'complete'");
  await navigate('/login');
  await evaluate("document.querySelector('#username').value='operator'; document.querySelector('#password').value='operator123'; document.querySelector('#username').form.requestSubmit(); true");
  await waitFor("location.pathname === '/admin/pesanan' && document.readyState === 'complete'");
  await shot('27-operator-antrean');
  await navigate('/admin/pesanan/1'); await shot('28-operator-detail');
  await evaluate("document.querySelector('form[action*=\"logout\"]').requestSubmit(); true");
  await waitFor("location.pathname === '/' && document.readyState === 'complete'");
  await navigate('/login');
  await evaluate("document.querySelector('#username').value='admin'; document.querySelector('#password').value='admin123'; document.querySelector('#username').form.requestSubmit(); true");
  await waitFor("location.pathname === '/admin/dashboard' && document.readyState === 'complete'");
  await evaluate("Promise.all(Array.from(document.images, img => img.complete ? Promise.resolve() : new Promise(resolve => { img.onload=resolve; img.onerror=resolve; }))).then(() => document.fonts.ready).then(() => true)");
  const metrics = await call('Page.getLayoutMetrics');
  const content = metrics.cssContentSize;
  const screenshot = await call('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true, clip: { x: 0, y: 0, width: content.width, height: content.height, scale: 1 } });
  await mkdir(images, { recursive: true });
  const path = join(images, '05-dashboard-admin-shopease.png');
  await writeFile(path, Buffer.from(screenshot.data, 'base64'));
  const metadata = { captured_at: new Date().toISOString(), url: await evaluate('location.href'), title: await evaluate('document.title'), width: content.width, height: content.height, role: 'admin', browser: 'Chrome headless', screenshot: '../Images/05-dashboard-admin-shopease.png' };
  await writeFile(join(app, 'docs/dashboard-capture.json'), JSON.stringify(metadata, null, 2) + '\n');
  console.log(JSON.stringify({ screenshot: path, ...metadata }, null, 2));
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
