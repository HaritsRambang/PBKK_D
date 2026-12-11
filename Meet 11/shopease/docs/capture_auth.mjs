import { spawn } from 'node:child_process';
import { mkdtemp, readFile, writeFile, mkdir, rm } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { join, resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { randomUUID } from 'node:crypto';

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
  const target = await (await fetch(`http://127.0.0.1:${port}/json/new?${encodeURIComponent('http://localhost:8085/login')}`, { method: 'PUT' })).json();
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
    await call('Page.navigate', { url: 'http://localhost:8085' + path });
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

  const demoPassword = 'Demo-Test-11';
  const demoUsername = 'lampiran' + randomUUID().slice(0, 8);
  const registration = {
    nama: 'Pembeli Demo',
    username: demoUsername,
    email: demoUsername + '@shopease.test',
    password: demoPassword,
    password_confirm: demoPassword,
  };

  await navigate('/login');
  await shot('01-login-email');
  await submitForm('form[action$="/login"]', {identity: 'pembeli@shopease.test', password: 'Demo-Salah-11'});
  await waitFor("location.pathname === '/login' && document.body.innerText.includes('kata sandi tidak sesuai')");
  await shot('07-login-gagal');

  await navigate('/register');
  await shot('02-registrasi');
  await submitForm('form[action$="/register"]', {...registration, email: 'pembeli@shopease.test'});
  await waitFor("location.pathname === '/register' && document.body.innerText.includes('Email sudah terdaftar')");
  await shot('03-email-duplikat');
  await submitForm('form[action$="/register"]', {...registration, password_confirm: 'Demo-Tidak-Cocok'});
  await waitFor("location.pathname === '/register' && document.body.innerText.includes('Konfirmasi kata sandi tidak sama')");
  await shot('08-konfirmasi-tidak-cocok');
  await submitForm('form[action$="/register"]', registration);
  await waitFor("location.pathname === '/login' && document.body.innerText.includes('Akun pembeli berhasil dibuat')");
  await shot('09-registrasi-berhasil');

  await call('Page.navigate', {url:'http://localhost:8085/keranjang'});
  await waitFor("location.pathname === '/login' && document.body.innerText.includes('Silakan masuk terlebih dahulu')");
  await shot('04-tamu-diarahkan-login');
  await submitForm('form[action$="/login"]', {identity: 'pembeli@shopease.test', password: 'pembeli123'});
  await waitFor("location.pathname === '/keranjang' && document.body.innerText.includes('Keranjang Belanja')");
  await shot('10-pembeli-kembali-ke-keranjang');
  await navigate('/akun');
  await shot('05-keamanan-akun');
  await call('Page.navigate', {url:'http://localhost:8085/admin/produk'});
  await waitFor("location.pathname === '/admin/produk' && document.readyState === 'complete' && /403|ditolak/i.test(document.body.innerText)");
  await shot('06-pembeli-ditolak');

  await navigate('/akun');
  await submitForm('form[action$="/logout"]');
  await waitFor("location.pathname === '/' && document.readyState === 'complete'");
  await call('Page.navigate', {url:'http://localhost:8085/akun'});
  await waitFor("location.pathname === '/login' && document.body.innerText.includes('Silakan masuk terlebih dahulu')");
  await shot('11-akses-setelah-logout');

  await submitForm('form[action$="/login"]', {identity: 'admin@shopease.test', password: 'admin123'});
  await waitFor("location.pathname === '/admin/dashboard' && document.body.innerText.includes('Status Toko Hari Ini')");
  await shot('12-akses-admin');
  await submitForm('form[action$="/logout"]');
  await waitFor("location.pathname === '/' && document.readyState === 'complete'");
  await navigate('/login');
  await submitForm('form[action$="/login"]', {identity: 'operator@shopease.test', password: 'operator123'});
  await waitFor("location.pathname === '/admin/pesanan' && location.search === '?status=diproses' && document.body.innerText.includes('Kelola Pesanan')");
  await shot('13-akses-operator');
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
