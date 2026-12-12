# Project Akhir Sistem Operasi — Membangun Mail Server (Postfix + Dovecot + Roundcube)

**Kelompok 5 (Kelas Rabu)**
Mata Kuliah: Sistem Operasi | Dosen: Ferdi Cahyadi, S.Kom., M.Cs.
Program Studi Teknik Informatika, Universitas Maritim Raja Ali Haji

## Anggota

- Mohd Athalla Pria Riardy (2501020002)
- Muhammad Iqbal (2501020006)
- Mohammad Alfin Faris Adz Dzikkri (2501020032)
- Mohammad Pandu Wirahman (2501020046)
- Fery Febrian (2501020049)

## Deskripsi Singkat

Membangun mail server lokal berbasis Ubuntu Server 24.04 LTS dengan domain `kelompok5.local`:

- **Bind9**: DNS (A record dan MX record)
- **Postfix**: SMTP (MTA)
- **Dovecot**: IMAP/POP3 dan autentikasi SASL (MDA)
- **Roundcube + Apache2 + MariaDB**: webmail
- **OpenSSL**: SSL/TLS (HTTPS, STARTTLS, IMAPS)

## Status & Jadwal Progres

- [x] **Tahap Awal (3 Desember 2026)**: Pembuatan repositori GitHub & unggah proposal (`Proposal_SO_Kelompok_5.docx`)
- [x] **Progres 1 (6 Desember 2026)**: Instalasi Ubuntu 24.04.4 LTS pada VM dan pembaruan paket sistem
- [x] **Progres 2 (13 Desember 2026)**: Hostname & IP statis, DNS Server (Bind9, MX Record), instalasi & konfigurasi Postfix + Dovecot, uji kirim-terima via terminal
- [ ] **Progres 3 (20 Desember 2026)**: Instalasi Apache2 & Roundcube Webmail (MariaDB), uji kirim-terima via browser
- [ ] **Progres 4 (27 Desember 2026)**: Konfigurasi SSL/TLS, pengujian & analisis (`/var/log/mail.log`), slide pitching
- [ ] **Presentasi Final (30 Desember 2026)**: Pitching (maks. 10 menit) & demonstrasi langsung

## Struktur Repositori

| Folder | Isi |
|---|---|
| `docs/` | Proposal, laporan progres, laporan akhir |
| `configs/` | File konfigurasi (Bind9, Postfix, Dovecot, Apache2, Roundcube) |
| `scripts/` | Skrip bantu dan skrip pengujian |
| `screenshots/` | Bukti implementasi dan pengujian |
| `tests/` | Hasil dan log pengujian |

## Informasi Server (diperbarui seiring progres)

| Komponen | Nilai |
|---|---|
| OS | Ubuntu Server 24.04 LTS |
| Domain | `kelompok5.local` |
| Hostname | `mail.kelompok5.local` |
| Alamat IP | _(menyusul setelah IP statis dikonfigurasi)_ |
