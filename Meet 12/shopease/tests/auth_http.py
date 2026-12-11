"""Exercise registration, role checks and session revocation on the local demo."""

import argparse
import re
import subprocess
from uuid import uuid4

import requests

BASE = "http://localhost:8086"
PASSWORD = "Praktikum-11!"
NEW_PASSWORD = "Praktikum-12!"
AUTH_ERROR = "Email, username lama, atau kata sandi tidak sesuai."


def get(client, path):
    return client.get(BASE + path, timeout=15)


def submit(client, form, action=None, **fields):
    page = get(client, form)
    page.raise_for_status()
    token = re.search(r'name="(csrf_[^"]+)" value="([^"]+)"', page.text)
    assert token, form
    return client.post(
        BASE + (action or form), data={token[1]: token[2], **fields},
        headers={"Referer": page.url}, timeout=15,
    )


def login(client, identity, password=PASSWORD):
    return submit(client, "/login", identity=identity, password=password)


guest = requests.Session()
assert get(guest, "/keranjang").url.endswith("/login")
go_back = login(guest, "pembeli@shopease.test", "pembeli123")
assert go_back.url.endswith("/keranjang"), go_back.url
assert get(guest, "/admin/produk").status_code == 403
assert get(guest, "/register").url.endswith("/katalog")
assert get(guest, "/logout").status_code == 404
submit(guest, "/akun", "/logout")
assert get(guest, "/akun").url.endswith("/login")
print("PASS protected destination, guest and role filters, logout")

admin = requests.Session()
operator = requests.Session()
assert login(admin, "admin@shopease.test", "admin123").url.endswith("/admin/dashboard")
assert login(operator, "operator@shopease.test", "operator123").url.endswith("/admin/pesanan?status=diproses")
assert get(operator, "/admin/produk").status_code == 403
assert get(operator, "/akun").status_code == 200
print("PASS admin and operator email login")

suffix = uuid4().hex[:10]
registration = dict(nama="Demo Authentication", username="demo" + suffix,
                    email=f"demo{suffix}@shopease.test", no_hp="", password=PASSWORD,
                    password_confirm=PASSWORD)
first = requests.Session()
mismatched = submit(first, "/register", **(registration | {"password_confirm": "Tidak cocok"}))
assert "Konfirmasi kata sandi tidak sama" in mismatched.text
assert PASSWORD not in mismatched.text
created = submit(first, "/register", **registration, role="admin", is_active="0")
assert created.url.endswith("/login") and "Akun pembeli berhasil dibuat" in created.text
duplicate = submit(first, "/register", **(registration | {"username": "dupe" + suffix, "email": registration["email"].upper()}))
assert "Email sudah terdaftar" in duplicate.text
assert AUTH_ERROR in login(first, registration["email"], "Password salah").text
assert AUTH_ERROR in login(first, "unknown@shopease.test").text
assert AUTH_ERROR in login(first, registration["username"]).text
print("PASS validation, duplicate email, generic login failure")

before_login = first.cookies.get("shopease12_session")
assert login(first, registration["email"].upper()).url.endswith("/katalog")
assert first.cookies.get("shopease12_session") != before_login
assert get(first, "/admin/dashboard").status_code == 403
second = requests.Session()
assert login(second, registration["email"]).url.endswith("/katalog")
denied = submit(first, "/akun", "/akun/password",
                password_lama="Password salah", password_baru=NEW_PASSWORD, konfirmasi=NEW_PASSWORD)
assert "Kata sandi saat ini tidak sesuai" in denied.text
changed = submit(first, "/akun", "/akun/password",
                 password_lama=PASSWORD, password_baru=NEW_PASSWORD, konfirmasi=NEW_PASSWORD)
assert changed.url.endswith("/login")
assert get(second, "/akun").url.endswith("/login")
assert AUTH_ERROR in login(first, registration["email"]).text
assert login(first, registration["email"], NEW_PASSWORD).url.endswith("/katalog")
print("PASS session rotation, server-assigned role, password change and other-session revocation")

parser = argparse.ArgumentParser()
parser.add_argument("--mysql", help="MySQL CLI path for optional local database assertions")
args = parser.parse_args()
if args.mysql:
    username = registration["username"]

    def database(sql):
        return subprocess.check_output(
            [args.mysql, "-u", "root", "-N", "pbkk_shopease12", "-e", sql],
            text=True,
        ).strip()

    values = database(f"SELECT role, no_hp IS NULL, password <> '{NEW_PASSWORD}' FROM users WHERE username = '{username}'")
    assert values == "pembeli\t1\t1", values
    database(f"UPDATE users SET is_active = 0 WHERE username = '{username}'")
    assert get(first, "/akun").url.endswith("/login")
    assert AUTH_ERROR in login(first, registration["email"], NEW_PASSWORD).text
    database(f"UPDATE users SET is_active = 1, email = NULL WHERE username = '{username}'")
    assert login(first, username, NEW_PASSWORD).url.endswith("/akun")
    print("PASS inactive accounts, stored hash, optional phone and legacy username")
