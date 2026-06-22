# PRODUCT REQUIREMENTS DOCUMENT (PRD)

# SafeTicket

Marketplace Jual Beli Tiket Bekas dengan Simulasi Escrow

Version: 1.1

---

# 1. PROJECT OVERVIEW

## Project Name

SafeTicket

---

## Project Type

Web Application

---

## Framework

Laravel 13.16.1

---

## Programming Language

PHP 8.3+

---

## Database

MySQL 8+

---

## Database Manager

phpMyAdmin

---

## Frontend Framework

Bootstrap 5

---

## Authentication

Laravel Breeze

---

## Purpose

SafeTicket merupakan marketplace jual beli tiket konser bekas yang menyediakan simulasi escrow sederhana untuk mengurangi risiko penipuan dalam transaksi antara penjual dan pembeli.

Untuk kebutuhan tugas kuliah, fitur escrow tidak menggunakan layanan pembayaran asli, melainkan disimulasikan menggunakan status transaksi yang tersimpan di database.

---

# 2. BUSINESS PROBLEM

Penjualan tiket konser bekas sering dilakukan melalui media sosial atau platform chat yang memiliki risiko:

* Penjual tidak mengirim tiket setelah pembayaran.
* Pembeli mengaku belum menerima tiket.
* Tidak adanya pihak ketiga yang mengawasi transaksi.

SafeTicket hadir sebagai solusi marketplace yang menyediakan mekanisme escrow sederhana untuk meningkatkan kepercayaan antara penjual dan pembeli.

---

# 3. PROJECT OBJECTIVES

Tujuan utama sistem:

* Menyediakan marketplace tiket bekas yang aman.
* Mengurangi risiko penipuan transaksi.
* Memudahkan proses jual beli tiket.
* Memberikan kontrol administrasi kepada pengelola sistem.
* Menyediakan simulasi escrow sebagai fitur utama aplikasi.

---

# 4. TARGET USERS

## Admin

Pengelola sistem yang bertanggung jawab terhadap monitoring dan verifikasi transaksi.

---

## Seller

Pengguna yang ingin menjual tiket konser miliknya.

---

## Buyer

Pengguna yang ingin membeli tiket konser dari marketplace.

---

# 5. USER ROLES

## Admin

Hak akses:

* Melihat seluruh user.
* Melihat seluruh tiket.
* Melihat seluruh transaksi.
* Verifikasi pembayaran.
* Menyelesaikan transaksi.
* Suspend user.
* Mengaktifkan kembali user.

---

## Seller

Hak akses:

* Membuat tiket.
* Mengubah tiket.
* Menghapus tiket.
* Melihat tiket miliknya.
* Melihat transaksi penjualan.

---

## Buyer

Hak akses:

* Melihat marketplace.
* Mencari tiket.
* Melihat detail tiket.
* Membeli tiket.
* Mengunggah bukti pembayaran.
* Mengkonfirmasi tiket diterima.
* Melihat riwayat pembelian.

---

# 6. FUNCTIONAL REQUIREMENTS

## FR-01 Authentication

Deskripsi:

Pengguna dapat melakukan registrasi dan login ke sistem.

Fitur:

* Register
* Login
* Logout

Prioritas:

High

---

## FR-02 User Management

Deskripsi:

Admin dapat mengelola seluruh pengguna.

Fitur:

* View Users
* Suspend User
* Activate User

Prioritas:

High

---

## FR-03 Ticket Management

Deskripsi:

Seller dapat mengelola tiket yang dijual.

Fitur:

* Create Ticket
* Read Ticket
* Update Ticket
* Delete Ticket

Prioritas:

High

---

## FR-04 Marketplace

Deskripsi:

Buyer dapat melihat seluruh tiket yang tersedia.

Fitur:

* Browse Tickets
* Search Ticket
* View Ticket Detail
* Sort Tickets

Prioritas:

High

---

## FR-05 Transaction Management

Deskripsi:

Mengelola proses pembelian tiket.

Fitur:

* Buy Ticket
* Upload Payment Proof
* Verify Payment
* Confirm Ticket Received

Prioritas:

High

---

## FR-06 Escrow Simulation

Deskripsi:

Sistem mensimulasikan escrow menggunakan status transaksi.

Prioritas:

High

---

## FR-07 Dashboard

Deskripsi:

Menyediakan dashboard berbeda sesuai role pengguna.

Prioritas:

Medium

---

# 7. NON-FUNCTIONAL REQUIREMENTS

## Performance

* Halaman dapat dimuat dalam waktu kurang dari 3 detik pada jaringan lokal.

---

## Security

* Password dienkripsi menggunakan bcrypt Laravel.
* CSRF Protection aktif.
* Role-based access control diterapkan.
* Validasi file upload dilakukan pada server.

---

## Usability

* Responsive untuk desktop dan mobile.
* Navigasi sederhana dan mudah dipahami.

---

## Maintainability

* Menggunakan arsitektur MVC Laravel.
* Menggunakan Eloquent ORM.
* Struktur kode mengikuti standar Laravel 13.

---

# 8. DATABASE REQUIREMENTS

## users

| Field      | Type                     |
| ---------- | ------------------------ |
| id         | bigint                   |
| name       | varchar                  |
| email      | varchar                  |
| password   | varchar                  |
| phone      | varchar                  |
| role       | enum(admin,seller,buyer) |
| status     | enum(active,suspended)   |
| created_at | timestamp                |
| updated_at | timestamp                |

---

## tickets

| Field       | Type                 |
| ----------- | -------------------- |
| id          | bigint               |
| seller_id   | bigint               |
| event_name  | varchar              |
| event_date  | date                 |
| location    | varchar              |
| price       | decimal(12,2)        |
| description | text                 |
| ticket_file | varchar              |
| status      | enum(available,sold) |
| created_at  | timestamp            |
| updated_at  | timestamp            |

---

## transactions

| Field              | Type                                                           |
| ------------------ | -------------------------------------------------------------- |
| id                 | bigint                                                         |
| ticket_id          | bigint                                                         |
| buyer_id           | bigint                                                         |
| payment_proof      | varchar                                                        |
| payment_status     | enum(pending,verified,rejected)                                |
| escrow_status      | enum(hold,released)                                            |
| transaction_status | enum(waiting_payment,waiting_confirmation,completed,cancelled) |
| created_at         | timestamp                                                      |
| updated_at         | timestamp                                                      |

---

# 9. ESCROW FLOW

Transaction Status:

waiting_payment

↓

waiting_confirmation

↓

completed

Escrow Status:

hold

↓

released

---

# 10. USER FLOW

## Seller

Login

↓

Create Ticket

↓

Publish Ticket

↓

Receive Transaction

↓

Monitor Status

---

## Buyer

Login

↓

Browse Marketplace

↓

Buy Ticket

↓

Upload Payment Proof

↓

Wait Verification

↓

Confirm Ticket Received

↓

Transaction Completed

---

## Admin

Login

↓

Monitor Transactions

↓

Verify Payment

↓

Complete Transaction

---

# 11. FILE STORAGE REQUIREMENTS

Storage Location:

storage/app/public/tickets

Allowed Formats:

* PDF
* JPG
* PNG

Maximum Size:

5 MB

Storage Link:

php artisan storage:link

---

# 12. BUSINESS RULES

1. User wajib login untuk membeli tiket.

2. User tidak dapat membeli tiket miliknya sendiri.

3. Tiket yang sudah sold tidak dapat dibeli kembali.

4. Pembayaran harus memiliki bukti transfer.

5. Admin wajib memverifikasi pembayaran.

6. Setelah buyer mengkonfirmasi tiket diterima:

* transaction_status = completed
* escrow_status = released

7. User dengan status suspended tidak dapat mengakses sistem.

---

# 13. MVP COMPLETION CRITERIA

Project dianggap selesai apabila:

✓ Authentication berjalan

✓ CRUD Ticket berjalan

✓ Marketplace berjalan

✓ Upload File berjalan

✓ Transaction berjalan

✓ Dashboard berjalan

✓ Database MySQL berjalan

✓ Middleware Role berjalan

✓ Responsive Bootstrap berjalan

✓ Tidak ada error pada seluruh flow utama

---

# 14. FUTURE ENHANCEMENT

* Midtrans Payment Gateway
* Email Notification
* Live Chat
* QR Ticket Validation
* Mobile Application
* Real Escrow Integration
