"""Integration checks against a seeded LOCAL Meet 12 database.
Creates demo orders. Run only against the separate pbkk_shopease12 database.
"""
import re
import io
import base64
import json
import sys
import requests
from pathlib import Path

BASE = 'http://localhost:8086'
checks = []
def check(ok, label):
    assert ok, label
    checks.append(label)
    print('PASS', label, flush=True)
def get(s, path):
    r = s.get(BASE + path)
    assert r.status_code == 200, (path, r.status_code, r.text[:300])
    return r
def post(s, path, data=None, files=None, page='/'):
    html = get(s, page).text
    match = re.search(r'name="(csrf_\w+)" value="([^"]+)"', html)
    assert match, ('csrf missing', page)
    payload = dict(data or {})
    payload[match[1]] = match[2]
    return s.post(BASE + path, data=payload, files=files)
def login(name, password):
    s = requests.Session()
    r = post(s, '/login', {'identity':name + '@shopease.test', 'password':password}, page='/login')
    check(r.status_code == 200 and '/login' not in r.url, 'Login ' + name)
    return s

guest = requests.Session()
for path in ['/', '/katalog', '/tentang', '/kontak', '/register', '/login', '/produk/notebook-grid-a5']:
    check(get(guest, path).status_code == 200, 'Public ' + path)
check(guest.get(BASE + '/keranjang').url.endswith('/login'), 'Guest redirected to login')
check(guest.get(BASE + '/tidak-ada').status_code == 404, 'Unknown route 404')
buyer = login('pembeli', 'pembeli123')
admin = login('admin', 'admin123')
operator = login('operator', 'operator123')
check(buyer.get(BASE + '/admin/dashboard').status_code == 403, 'Buyer denied admin')
for path in ['/admin/produk', '/admin/laporan', '/admin/pembayaran']:
    check(operator.get(BASE + path).status_code == 403, 'Operator denied ' + path)
check(buyer.post(BASE + '/keranjang/tambah', data={'produk_id':1,'qty':1}).status_code == 403, 'CSRF missing rejected')
for path in ['/admin/dashboard', '/admin/produk', '/admin/kategori', '/admin/pembayaran', '/admin/laporan', '/admin/pelanggan', '/admin/ulasan']:
    check(get(admin, path).status_code == 200, 'Admin ' + path)

def checkout():
    post(buyer, '/keranjang/tambah', {'produk_id':1,'qty':1,'varian':'Biru'})
    html = get(buyer, '/checkout').text
    token = re.search(r'name="checkout_token" value="([^"]+)"', html)[1]
    data = {'checkout_token': token, 'nama_penerima':'Dimas Saputra', 'no_hp':'081234567890', 'alamat_pengiriman':'Jalan Kebutuhan Produktif 10, Surabaya'}
    r = post(buyer, '/checkout', data, page='/keranjang')
    check(re.search(r'/pesanan/\d+$', r.url) is not None, 'Checkout creates order')
    order_id = int(r.url.rsplit('/',1)[1])
    replay = post(buyer, '/checkout', data, page='/keranjang')
    check('sudah diproses' in replay.text, 'Checkout replay rejected')
    return order_id

order = checkout()
detail = f'/pesanan/{order}'
photo = base64.b64decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
if '--demo-screenshots' in sys.argv:
    from PIL import Image, ImageDraw, ImageFont

    receipt = Image.new('RGB', (520, 300), '#f5f3ed')
    draw = ImageDraw.Draw(receipt)
    draw.rectangle((0, 0, 520, 75), fill='#223bc4')
    draw.text((24, 24), 'BUKTI TRANSFER DEMO', fill='white', font=ImageFont.load_default(size=24))
    draw.text((24, 116), 'Nominal uji    Rp 60.000', fill='#29293a', font=ImageFont.load_default(size=25))
    draw.text((24, 170), 'Tujuan         ShopEase', fill='#29293a', font=ImageFont.load_default(size=23))
    draw.line((24, 221, 496, 221), fill='#d4d1c5', width=2)
    draw.text((24, 242), 'Simulasi - bukan transaksi bank', fill='#50485a', font=ImageFont.load_default(size=20))
    buffer = io.BytesIO()
    receipt.save(buffer, 'PNG')
    photo = buffer.getvalue()
def upload():
    with io.BytesIO(photo) as f:
        return post(buyer, detail + '/bukti', files={'bukti_bayar':('bukti.png',f,'image/png')}, page=detail)
r = upload()
check('menunggu_verifikasi' in r.text, 'Payment proof submitted')
filename = re.search(r'berkas/bukti/([^"\s]+)', r.text)[1]
check(admin.get(BASE + '/berkas/bukti/' + filename).status_code == 200, 'Admin can inspect protected proof')
check(operator.get(BASE + '/berkas/bukti/' + filename).status_code == 403, 'Operator cannot inspect payment proof')
admin_detail = f'/admin/pesanan/{order}'
r = post(admin, admin_detail + '/status', {'status':'menunggu_pembayaran'}, page=admin_detail)
check('Alasan penolakan wajib' in r.text, 'Reject without reason blocked')
r = post(admin, admin_detail + '/status', {'status':'menunggu_pembayaran','catatan':'Nominal belum terbaca; unggah ulang.'}, page=admin_detail)
check('Nominal belum terbaca' in get(buyer, detail).text, 'Rejection reason visible to buyer')
upload()
post(admin, admin_detail + '/status', {'status':'diproses','catatan':'Nominal sesuai.'}, page=admin_detail)
r = post(operator, admin_detail + '/status', {'status':'dikirim'}, page=admin_detail)
check('Isi kurir' in r.text, 'Shipment without courier and tracking blocked')
post(operator, admin_detail + '/status', {'status':'dikirim','kurir':'JNE','nomor_resi':'SE-DEMO-1001'}, page=admin_detail)
check('SE-DEMO-1001' in get(buyer, detail).text, 'Buyer sees shipment tracking')
check('Dikirim pada:' in get(buyer, detail).text, 'Shipping timestamp displayed to buyer')
post(operator, admin_detail + '/status', {'status':'selesai'}, page=admin_detail)
r = upload()
check('Bukti hanya dapat' in r.text, 'Completed order proof overwrite blocked')
check('selesai' in get(buyer, detail).text, 'Completed status preserved')
check('Diselesaikan pada:' in get(buyer, detail).text, 'Completion timestamp displayed to buyer')
check('Jejak pesanan' in get(buyer, detail).text, 'Order history displayed')

cancel_order = checkout()
r = post(buyer, f'/pesanan/{cancel_order}/batal', page=f'/pesanan/{cancel_order}')
check('dibatalkan' in r.text, 'Unpaid cancellation works')
post(buyer, f'/pesanan/{cancel_order}/batal', page=f'/pesanan/{cancel_order}')
check('dibatalkan' in get(buyer, f'/pesanan/{cancel_order}').text, 'Repeated cancellation preserved')
check('Tanggal tidak valid' in get(admin, '/admin/laporan?mulai=2026-02-31').text, 'Invalid report date rejected')
check('Omzet produk' in get(admin, '/admin/laporan').text, 'Revenue report rendered')
check('Notebook Grid A5' in get(guest, '/katalog?q=Notebook').text, 'Catalog search works')
check(guest.get(BASE + '/produk/hub-usb-generasi-lama').status_code == 404, 'Inactive product hidden')
check('Hub USB Generasi Lama' not in get(guest, '/katalog').text, 'Inactive product excluded from catalog')
check(buyer.get(BASE + '/login').url.endswith('/katalog'), 'Guest filter redirects logged in buyer')
check('Keyboard Wireless Compact' in get(admin, '/admin/produk?q=Keyboard').text, 'Admin product search works')
check('Notebook Grid A5' not in get(admin, '/admin/produk?q=Keyboard').text, 'Admin product search filters other products')
check('Tanggal mulai harus' in get(admin, '/admin/laporan?mulai=2026-12-10&akhir=2026-12-01').text, 'Reversed report period rejected')
r = post(buyer, '/keranjang/tambah', {'produk_id':1,'qty':0,'varian':'Standar'})
check('Jumlah harus bilangan' in r.text, 'Zero quantity rejected')
r = post(buyer, '/keranjang/tambah', {'produk_id':1,'qty':999,'varian':'Standar'})
check('melebihi stok' in r.text, 'Overstock cart rejected')
other = login('rani', 'rani123')
check(other.get(BASE + detail).status_code == 404, 'Buyer cannot read another buyer order')
check(other.get(BASE + '/berkas/bukti/' + filename).status_code in (403,404), 'Buyer cannot read another buyer proof')
post(buyer, '/keranjang/tambah', {'produk_id':2,'qty':1,'varian':'Biru'})
check('Alamat tersimpan' in get(buyer, '/checkout').text, 'Saved addresses displayed')
r = post(buyer, '/checkout/alamat', {'nama_penerima':'Dimas Saputra','no_hp':'081234567890','alamat_pengiriman':'Jalan Produktif 25, Surabaya'}, page='/checkout')
check('Jalan Produktif 25' in r.text, 'New address saved and selected')
check('Jalan Produktif 25' not in get(other, '/checkout').text, 'Saved address isolated by owner')
r = post(admin, '/admin/kategori/1/hapus', page='/admin/kategori')
check('Kategori masih dipakai' in r.text, 'Used category deletion rejected')
check(get(guest, '/produk/notebook-grid-a5').status_code == 200, 'Category rejection preserves products')
post(admin, '/admin/produk/11/hapus', page='/admin/produk')
check(guest.get(BASE + '/produk/stand-laptop-aluminium').status_code == 404, 'Product delete deactivates public listing')
post(admin, '/admin/produk/11', {'nama':'Stand Laptop Aluminium','kategori_id':2,'merek':'Ruang','jenis_produk':'Aksesori','berat_gram':900,'spesifikasi':'Sudut lipat, laptop hingga 16 inci','harga':229000,'stok':7,'deskripsi':'Stand laptop lipat untuk meja kerja produktif.','is_aktif':1}, page='/admin/produk/11/edit')
check(get(guest, '/produk/stand-laptop-aluminium').status_code == 200, 'Admin update can restore active product')
check('Hub USB Generasi Lama' in get(admin, '/admin/produk?aktif=0').text, 'Admin inactive-product filter includes inactive item')
check('Notebook Grid A5' not in get(admin, '/admin/produk?aktif=0').text, 'Admin inactive-product filter excludes active item')
if '--demo-screenshots' in sys.argv:
    screens = {'selesai': order}
    for status in ('menunggu_pembayaran', 'menunggu_verifikasi', 'diproses', 'dikirim'):
        demo = checkout()
        screens[status] = demo
        if status == 'menunggu_pembayaran':
            continue
        post(buyer, f'/pesanan/{demo}/bukti', files={'bukti_bayar': ('demo.png', photo, 'image/png')}, page=f'/pesanan/{demo}')
        if status == 'menunggu_verifikasi':
            continue
        target = f'/admin/pesanan/{demo}'
        post(admin, target + '/status', {'status': 'diproses'}, page=target)
        if status == 'dikirim':
            post(operator, target + '/status', {'status': 'dikirim', 'kurir': 'JNE', 'nomor_resi': 'SE-DEMO-KIRIM'}, page=target)
    Path(__file__).parents[1].joinpath('writable/cache/meet12-screens.json').write_text(json.dumps(screens))
result = f'ALL {len(checks)} CHECKS PASSED'
Path(__file__).parents[1].joinpath('docs/hasil-http.txt').write_text('\n'.join(['PASS ' + label for label in checks] + [result]) + '\n', encoding='utf-8')
print(result)
