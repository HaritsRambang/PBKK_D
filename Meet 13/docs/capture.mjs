import { spawn } from 'node:child_process';
import { mkdtemp, readFile, writeFile, mkdir, rm } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { join, resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const profile = await mkdtemp(join(tmpdir(), 'meet13-'));
const browser = spawn(process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe', ['--headless=new', '--remote-debugging-port=0', '--no-first-run', `--user-data-dir=${profile}`, 'about:blank'], { windowsHide: true, stdio: 'ignore' });
const pause = ms => new Promise(r => setTimeout(r, ms));
let socket, id = 0;
const pending = new Map();
function call(method, params = {}) {
    return new Promise((resolve, reject) => {
        const key = ++id;
        const timer = setTimeout(() => { pending.delete(key); reject(new Error(method)); }, 15000);
        pending.set(key, { resolve, reject, timer });
        socket.send(JSON.stringify({ id: key, method, params }));
    });
}
try {
    let port;
    for (let n = 0; n < 100; n++) {
        try { port = (await readFile(join(profile, 'DevToolsActivePort'), 'utf8')).split('\n')[0]; break; } catch { await pause(100); }
    }
    if (!port) throw new Error('Chrome tidak siap');
    const target = await (await fetch(`http://127.0.0.1:${port}/json/new?about:blank`, { method: 'PUT' })).json();
    socket = new WebSocket(target.webSocketDebuggerUrl);
    await new Promise(r => socket.addEventListener('open', r, { once: true }));
    socket.addEventListener('message', event => {
        const msg = JSON.parse(event.data), p = pending.get(msg.id);
        if (p) { clearTimeout(p.timer); pending.delete(msg.id); msg.error ? p.reject(msg.error) : p.resolve(msg.result); }
    });
    await call('Page.enable');
    await call('Runtime.enable');
    await mkdir(join(root, 'Images'), { recursive: true });
    const pages = [
        ['01-hello-world', '/', 'Hello World!'],
        ['02-route-teks', '/pesan', 'Selamat belajar Laravel!'],
        ['03-controller-view', '/salam', 'Selamat datang di latihan Laravel saya.'],
        ['04-parameter-nama', '/sapa/Harits', 'Halo, Harits!'],
        ['05-escaping', '/sapa/' + encodeURIComponent('<img src=x onerror=alert(1)>'), 'Halo,'],
    ];
    for (const [name, path, expected] of pages) {
        await call('Emulation.setDeviceMetricsOverride', { width: name === '07-mobile' ? 390 : 1440, height: name === '07-mobile' ? 1100 : 1000, deviceScaleFactor: 1, mobile: name === '07-mobile' });
        await call('Page.navigate', { url: 'http://localhost:8087' + path });
        let ready = false;
        for (let n = 0; n < 100; n++) {
            await pause(100);
            const result = await call('Runtime.evaluate', { expression: `document.readyState === 'complete' && document.body.innerText.includes(${JSON.stringify(expected)})`, returnByValue: true });
            if (result.result.value) { ready = true; break; }
        }
        if (!ready) throw new Error('Halaman gagal: ' + path);
        if (name === '05-escaping') {
            const result = await call('Runtime.evaluate', { expression: 'document.querySelectorAll("img").length', returnByValue: true });
            if (result.result.value !== 0) throw new Error('HTML input tidak di-escape');
        }
        const result = await call('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true });
        await writeFile(join(root, 'Images', name + '.png'), Buffer.from(result.data, 'base64'));
        console.log('Captured ' + name);
    }
} finally {
    socket?.close(); browser.kill();
    await pause(500);
    await rm(profile, { recursive: true, force: true, maxRetries: 5 }).catch(() => {});
}
