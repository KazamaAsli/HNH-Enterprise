# Integrasi Midtrans dan Mekari Jurnal

Integrasi ini menambahkan:

- Midtrans Snap pada checkout online.
- Webhook Midtrans yang memverifikasi signature sebelum mengaktifkan pesanan.
- Pemeriksaan ulang status transaksi langsung ke Midtrans pada finish URL.
- Sinkronisasi sales invoice ke Mekari Jurnal saat penjualan POS ditutup.
- Pembuatan receive payment Jurnal untuk nominal yang sudah dibayar.
- Jurnal umum otomatis untuk pembelian, expense, pembayaran supplier,
  penerimaan piutang, waste, adjustment stok, produksi final, dan refund
  penjualan.
- Reversal otomatis untuk transaksi jurnal umum yang dihapus.
- Transactional outbox, idempotensi, dan retry agar gangguan API tidak
  membatalkan transaksi lokal atau membuat jurnal ganda.

## 1. Migrasi database

Jalankan:

```powershell
php index.php Integration migrate
```

Atau jalankan SQL secara manual:

```sql
SOURCE docs/database/2026_07_28_payment_accounting_integrations.sql;
```

Atau impor file tersebut melalui phpMyAdmin. Instalasi baru sudah menyertakan tabel ini di `install/database.sql`.

## 2. Konfigurasi environment

Platform owner (`user_id=1`, `company_id=1`) dapat membuka
**Settings > Integrasi Midtrans & Jurnal** untuk menyimpan konfigurasi dan
menjalankan tes koneksi read-only. Credential disimpan di
`application/config/integrations.env`; folder `application` ditolak dari akses
web dan file tersebut dikecualikan dari Git.

Untuk konfigurasi manual, salin `.env.example` menjadi
`application/config/integrations.env`, lalu isi credential. Root `.env` lama
masih didukung sebagai fallback dan diblokir eksplisit oleh konfigurasi
Apache/IIS. Setelah konfigurasi lama berhasil dimigrasikan melalui halaman
admin, hapus root `.env` dan rotasi credential bila file tersebut pernah dapat
diakses dari publik.

Konfigurasi minimal Midtrans sandbox:

```dotenv
MIDTRANS_ENABLED=true
MIDTRANS_COMPANY_ID=1
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxx
```

Konfigurasi minimal Mekari Jurnal sandbox:

```dotenv
JURNAL_ENABLED=true
JURNAL_COMPANY_ID=1
JURNAL_BASE_URL=https://sandbox-api.mekari.com
MEKARI_API_CLIENT_ID=your-mekari-client-id
MEKARI_API_CLIENT_SECRET=your-mekari-client-secret
JURNAL_PAYMENT_METHOD_NAME=Kas Tunai
JURNAL_DEPOSIT_TO_NAME=Kas
JURNAL_PAYMENT_ACCOUNT_MAP={"1":"Kas","2":"Bank BCA","4":"Bank BCA"}
JURNAL_TRANSACTION_ACCOUNT_MAP={"sale":"Kas","purchase":"Bank BCA","expense":"Kas Kecil","supplier_payment":"Bank BCA","customer_due_receive":"Kas","sale_refund":"Kas","default":"Kas"}
JURNAL_EXPENSE_ACCOUNT_MAP={"1":"Beban Listrik","2":"Beban Transportasi"}
JURNAL_ACCOUNTS_RECEIVABLE_NAME=Piutang Usaha
JURNAL_ACCOUNTS_PAYABLE_NAME=Hutang Usaha
JURNAL_INVENTORY_ACCOUNT_NAME=Persediaan
JURNAL_PRODUCTION_INVENTORY_ACCOUNT_NAME=Persediaan Barang Jadi
JURNAL_DEFAULT_EXPENSE_ACCOUNT_NAME=Beban Operasional
JURNAL_WASTE_ACCOUNT_NAME=Beban Persediaan Rusak
JURNAL_INVENTORY_ADJUSTMENT_LOSS_NAME=Beban Penyesuaian Persediaan
JURNAL_INVENTORY_ADJUSTMENT_GAIN_NAME=Pendapatan Penyesuaian Persediaan
JURNAL_SALES_RETURN_ACCOUNT_NAME=Retur Penjualan
```

Environment variable dari web server selalu mengalahkan nilai dalam file konfigurasi.
`MIDTRANS_COMPANY_ID` membatasi merchant key ke satu perusahaan lokal agar
order tenant lain tidak masuk ke akun merchant yang salah.
`JURNAL_COMPANY_ID` adalah ID perusahaan lokal di `tbl_companies` yang
terhubung ke credential tersebut.

## 3. Midtrans Dashboard

Di Midtrans MAP, atur Payment Notification URL ke:

```text
https://domain-anda.com/midtrans/notification
```

Endpoint HTTPS yang sama juga dikirim sebagai `X-Append-Notification` ketika Snap token dibuat. Konfigurasi dashboard tetap dianjurkan sebagai fallback.

URL aplikasi harus menggunakan HTTPS publik dan port 443. `localhost` tidak dapat menerima webhook Midtrans tanpa tunnel HTTPS.

Alur status:

1. Checkout membuat kitchen sale tersembunyi.
2. Backend membuat Snap token dengan total dari database, bukan dari browser.
3. Browser menampilkan Snap.
4. Webhook memverifikasi `SHA512(order_id + status_code + gross_amount + server_key)`.
5. Hanya status `settlement` atau `capture`, status code `200`, dan fraud status yang aman yang membuat pesanan menjadi `Live`.

Callback JavaScript tidak pernah dipercaya sebagai bukti pembayaran. Finish URL selalu memanggil GET Status Midtrans.

## 4. Mekari Jurnal

Credential HMAC dibuat di Mekari Developer Dashboard. Request menggunakan endpoint:

- `POST /public/jurnal/api/v1/sales_invoices/`
- `POST /public/jurnal/api/v1/receive_payments`
- `POST /public/jurnal/api/v1/journal_entries`

Setiap request tulis mengirim `Date`, HMAC `Authorization`, `Digest` SHA-256
atas body JSON, dan kunci idempotensi.
Seluruh ID respons Mekari diperlakukan dan disimpan sebagai string agar aman
terhadap perluasan rentang primary key API.

Satu credential HMAC Mekari terikat ke satu perusahaan. Karena itu sinkronisasi
hanya berjalan untuk `JURNAL_COMPANY_ID`; sale perusahaan lain dilewati agar
tidak masuk ke pembukuan perusahaan yang salah.

Nama atau ID metode pembayaran serta akun deposit harus sama dengan master data perusahaan Jurnal. Jika perusahaan mengharuskan ID, isi:

```dotenv
JURNAL_PAYMENT_METHOD_ID=123456
```

`JURNAL_PAYMENT_ACCOUNT_MAP` memetakan ID metode pembayaran lokal ke nama
akun kas/bank Jurnal. ID tersebut hanya dipakai untuk memilih akun dan bukan
syarat transaksi disinkronkan. Bila ID tidak ditemukan,
`JURNAL_TRANSACTION_ACCOUNT_MAP` memilih akun berdasarkan jenis transaksi:
`sale`, `purchase`, `expense`, `supplier_payment`, `customer_due_receive`,
atau `sale_refund`. Kunci `default` menjadi fallback berikutnya, lalu
`JURNAL_DEPOSIT_TO_NAME`.

`JURNAL_EXPENSE_ACCOUNT_MAP` memetakan ID kategori expense lokal ke akun
beban; kategori yang belum dipetakan memakai
`JURNAL_DEFAULT_EXPENSE_ACCOUNT_NAME`. Dengan demikian pembelian, expense,
pembayaran supplier, penerimaan piutang, waste, adjustment, produksi, dan
refund tetap diantrikan meskipun `payment_id` kosong atau tidak ada dalam
mapping.

Invoice dibuat sebagai satu baris ringkasan agar total Jurnal selalu sama dengan `total_payable` POS, termasuk pajak, diskon, ongkir, layanan, dan pembulatan. Nama produk ringkasan dapat diubah:

```dotenv
JURNAL_PRODUCT_NAME=Penjualan Restoran
```

Jika hanya ingin membuat invoice tanpa receive payment:

```dotenv
JURNAL_CREATE_RECEIVE_PAYMENT=false
```

Jika pembayaran sale bertambah setelah sinkronisasi pertama, integrasi membuat
receive payment tambahan sebesar selisihnya dengan kunci idempotensi tersendiri.
Penurunan total atau pembayaran ditandai `manual_review` karena membutuhkan
credit memo/refund Jurnal, bukan receive payment negatif.

Transaksi selain penjualan dibuat sebagai jurnal umum berpasangan:

- Pembelian: debit persediaan, kredit kas/bank dan/atau hutang.
- Expense: debit akun kategori expense, kredit kas/bank.
- Pembayaran supplier: debit hutang, kredit kas/bank.
- Penerimaan piutang: debit kas/bank, kredit piutang.
- Waste: debit beban waste, kredit persediaan.
- Adjustment stok: persediaan berpasangan dengan laba/rugi adjustment.
- Produksi final: debit persediaan hasil produksi, kredit persediaan bahan.
- Refund: debit retur penjualan, kredit kas/bank.

Pembayaran supplier dan penerimaan piutang lokal tidak menyimpan alokasi ke
invoice tertentu. Karena itu keduanya sengaja dikirim sebagai jurnal umum,
bukan dipaksakan ke `purchase_payments`/`receive_payments` yang bisa menutup
invoice yang salah. Nama supplier/customer dan nomor referensi tetap dibawa
dalam deskripsi jurnal.

## 5. Outbox, backfill, dan retry sinkronisasi Jurnal

Controller hanya menulis event ke `tbl_integration_logs` dalam transaksi
database yang sama. Request API dilakukan worker setelah commit. Gangguan API
tidak membatalkan transaksi kasir; detail error dan status retry disimpan di
tabel tersebut.

Retry satu sale:

```powershell
php index.php Integration syncJurnal 123
```

Sinkronkan satu jenis transaksi:

```powershell
php index.php Integration syncJurnal expense 123
php index.php Integration syncJurnal purchase 123
```

Masukkan seluruh transaksi historis yang masih aktif ke antrean:

```powershell
php index.php Integration backfillJurnal
```

Tindakan yang sama tersedia melalui tombol **Antrekan Semua Transaksi** pada
halaman pengaturan integrasi. Backfill meliputi penjualan tertutup, pembelian,
expense, pembayaran supplier, penerimaan piutang, waste, adjustment stok,
produksi final, dan refund. Baris antrean yang sudah ada tidak dibuka ulang.

Proses maksimal 50 log yang belum selesai:

```powershell
php index.php Integration processJurnal 50
```

`retryJurnal` tetap tersedia sebagai alias. Jalankan `processJurnal` setiap
menit melalui Task Scheduler/cron. Platform owner juga dapat melihat ringkasan
antrean dan memproses 25 item dari halaman konfigurasi.

Perubahan nilai setelah sebuah journal entry tersinkron ditandai
`manual_review`; integrasi tidak mengubah baris jurnal tanpa ID baris dari
Mekari. Penghapusan memakai event reversal terpisah.

## 6. Pengujian sebelum production

Jalankan pemeriksaan lokal:

```powershell
php tests/integration_config_test.php
php tests/integration_protected_config_test.php
php tests/integration_signatures_test.php
php tests/jurnal_accounting_payload_test.php
php tests/jurnal_transaction_coverage_test.php
node --check assets/website/js/order.js
```

1. Biarkan kedua integrasi memakai sandbox.
2. Buat order online dan pilih Midtrans.
3. Selesaikan pembayaran sandbox.
4. Pastikan `tbl_kitchen_sales.del_status` menjadi `Live` hanya sesudah pembayaran sukses.
5. Ulangi webhook dari dashboard Midtrans dan pastikan notifikasi/order tidak berganda.
6. Tutup sale di POS.
7. Pastikan satu sales invoice dan receive payment sesuai pembayaran yang masuk muncul di Jurnal.
8. Buat pembelian, expense, pembayaran supplier, penerimaan piutang, waste,
   adjustment stok, produksi final, dan refund; proses antrean lalu periksa
   debit/kreditnya.
9. Jalankan worker lagi dan pastikan transaksi yang sudah `synced` tidak
   membuat journal entry baru.
10. Setelah lolos, ganti Midtrans ke production dan `JURNAL_BASE_URL` ke
    `https://api.mekari.com`.

## Catatan cakupan

Transfer stok antar-outlet dalam perusahaan yang sama tidak membuat jurnal
keuangan karena tidak mengubah nilai aset total. Integrasi multi-gudang
Mekari memerlukan mapping warehouse/product terpisah. Refund POS saat ini
dicatat sebagai jurnal retur; belum menggunakan dokumen native Sales Return
karena CODECAYON belum memiliki histori refund terpisah untuk menjamin satu
refund tidak menimpa refund sebelumnya.
