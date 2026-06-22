# SOFTWARE DESIGN DOCUMENT (SDD)

## SafeTicket – Marketplace Jual Beli Tiket Bekas dengan Simulasi Escrow

Version: 1.1

---

# 1. INTRODUCTION

## 1.1 Purpose

Software Design Document (SDD) ini menjelaskan desain teknis aplikasi SafeTicket yang dibangun menggunakan Laravel 13.16.1, PHP 8.3, MySQL, dan Bootstrap 5.

Dokumen ini digunakan sebagai pedoman implementasi selama proses pengembangan aplikasi.

---

## 1.2 Scope

SafeTicket merupakan marketplace jual beli tiket konser bekas yang menyediakan simulasi escrow sederhana untuk meningkatkan keamanan transaksi antara penjual dan pembeli.

Fitur utama:

* Authentication
* User Management
* Ticket Management
* Marketplace
* Transaction Management
* Escrow Simulation
* Dashboard Monitoring

---

## 1.3 Definitions

| Istilah     | Definisi                                         |
| ----------- | ------------------------------------------------ |
| Buyer       | Pengguna yang membeli tiket                      |
| Seller      | Pengguna yang menjual tiket                      |
| Admin       | Pengelola sistem                                 |
| Escrow      | Simulasi penahanan dana hingga transaksi selesai |
| Transaction | Proses pembelian tiket                           |

---

# 2. TECHNOLOGY STACK

| Component            | Technology      |
| -------------------- | --------------- |
| Backend Framework    | Laravel 13.16.1 |
| Programming Language | PHP 8.3+        |
| Database             | MySQL           |
| Frontend             | Bootstrap 5     |
| Authentication       | Laravel Breeze  |
| File Storage         | Laravel Storage |
| Local Development    | Laragon         |
| Version Control      | Git & GitHub    |
| Database Manager     | phpMyAdmin      |

---

# 3. SYSTEM ARCHITECTURE

## 3.1 Architecture Pattern

Aplikasi menggunakan pola MVC (Model View Controller).

Flow:

User Request

↓

Route

↓

Controller

↓

Model

↓

Database

↓

Blade View

↓

Response

---

## 3.2 Layer Architecture

### Presentation Layer

Menggunakan:

* Blade Template
* Bootstrap 5

### Business Logic Layer

Menggunakan:

* Controllers
* Middleware
* Services (opsional)

### Data Layer

Menggunakan:

* Eloquent ORM
* MySQL Database

---

# 4. PROJECT STRUCTURE

```text
safe-ticket/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   │
│   └── Models/
│       ├── User.php
│       ├── Ticket.php
│       └── Transaction.php
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
│
├── docs/
│   ├── PRD.md
│   └── SDD.md
│
├── public/
├── resources/
│   └── views/
│
├── routes/
│   └── web.php
│
└── storage/
```

---

# 5. DATABASE DESIGN

## 5.1 users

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

## 5.2 tickets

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

Foreign Key:

seller_id → users.id

---

## 5.3 transactions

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

Foreign Key:

ticket_id → tickets.id

buyer_id → users.id

---

# 6. ENTITY RELATIONSHIP

Relationship:

users.id → tickets.seller_id

users.id → transactions.buyer_id

tickets.id → transactions.ticket_id

---

# 7. MODEL DESIGN

## User Model

Relationships:

* tickets()
* transactions()

Attributes:

* id
* name
* email
* password
* phone
* role
* status

---

## Ticket Model

Relationships:

* seller()
* transactions()

Attributes:

* seller_id
* event_name
* event_date
* location
* price
* description
* ticket_file
* status

---

## Transaction Model

Relationships:

* ticket()
* buyer()

Attributes:

* ticket_id
* buyer_id
* payment_proof
* payment_status
* escrow_status
* transaction_status

---

# 8. AUTHENTICATION DESIGN

Framework:

Laravel Breeze

Features:

* Register
* Login
* Logout

Authentication Flow:

Register

↓

Validation

↓

Create User

↓

Login

↓

Dashboard

---

# 9. USER MANAGEMENT DESIGN

Actor:

Admin

Features:

* View Users
* Suspend User
* Activate User

Page:

/admin/users

---

# 10. TICKET MANAGEMENT DESIGN

Actor:

Seller

Features:

* Create Ticket
* Edit Ticket
* Delete Ticket
* View Ticket

Validation:

* Event Name wajib
* Harga harus lebih besar dari 0
* File tiket wajib

Supported File:

* PDF
* JPG
* PNG

Maximum Size:

5 MB

---

# 11. MARKETPLACE DESIGN

Actor:

Buyer

Features:

* Browse Tickets
* Search Tickets
* View Ticket Detail

Search By:

* Event Name
* Location

Sort By:

* Latest
* Cheapest

---

# 12. TRANSACTION DESIGN

Purchase Flow:

Buyer

↓

Buy Ticket

↓

Create Transaction

↓

waiting_payment

---

Payment Flow:

Buyer

↓

Upload Proof

↓

payment_status = pending

---

Verification Flow:

Admin

↓

Verify Payment

↓

payment_status = verified

↓

transaction_status = waiting_confirmation

---

Completion Flow:

Buyer

↓

Confirm Ticket Received

↓

transaction_status = completed

↓

escrow_status = released

---

# 13. ESCROW SIMULATION DESIGN

Status Flow:

waiting_payment

↓

verified

↓

waiting_confirmation

↓

completed

Escrow Status:

hold

↓

released

---

# 14. CONTROLLER DESIGN

## DashboardController

Functions:

* Admin Dashboard
* Seller Dashboard
* Buyer Dashboard

---

## TicketController

Functions:

* index()
* create()
* store()
* edit()
* update()
* destroy()

---

## TransactionController

Functions:

* buy()
* uploadProof()
* confirmReceipt()

---

## UserController

Functions:

* index()
* suspend()
* activate()

---

## AdminController

Functions:

* verifyPayment()
* completeTransaction()

---

## ProfileController

Functions:

* edit()
* update()

---

# 15. MIDDLEWARE DESIGN

Authentication:

auth

Role Middleware:

* role:admin
* role:seller
* role:buyer

Laravel 13 menggunakan middleware alias yang diregistrasikan pada bootstrap/app.php.

---

# 16. ROUTE DESIGN

## Public Routes

GET /

GET /marketplace

GET /ticket/{id}

---

## Authenticated Routes

GET /dashboard

GET /profile

PUT /profile

---

## Seller Routes

GET /seller/tickets

GET /seller/tickets/create

POST /seller/tickets

GET /seller/tickets/{id}/edit

PUT /seller/tickets/{id}

DELETE /seller/tickets/{id}

---

## Buyer Routes

POST /ticket/{id}/buy

GET /buyer/transactions

POST /transaction/{id}/upload-proof

POST /transaction/{id}/confirm

---

## Admin Routes

GET /admin/dashboard

GET /admin/users

GET /admin/tickets

GET /admin/transactions

POST /admin/transaction/{id}/verify

POST /admin/transaction/{id}/complete

---

# 17. FILE STORAGE DESIGN

Storage Location:

storage/app/public/tickets

Storage Link:

php artisan storage:link

Allowed Format:

* PDF
* JPG
* PNG

Maximum Size:

5 MB

---

# 18. SECURITY DESIGN

Authentication:

Laravel Breeze

Authorization:

Role Based Access Control (RBAC)

CSRF Protection:

Laravel CSRF Token

Input Validation:

Laravel Validation Rules

File Validation:

* pdf
* jpg
* png
* max 5120 KB

---

# 19. DASHBOARD DESIGN

## Admin Dashboard

Display:

* Total Users
* Total Tickets
* Total Transactions
* Pending Verifications

---

## Seller Dashboard

Display:

* Active Listings
* Sold Tickets
* Revenue

---

## Buyer Dashboard

Display:

* Purchased Tickets
* Pending Transactions
* Completed Transactions

---

# 20. DATABASE SEEDER

Default Admin Account

Email:

[admin@safeticket.test](mailto:admin@safeticket.test)

Password:

password

Role:

admin

Status:

active

---

# 21. DEPLOYMENT DESIGN

Requirements:

* PHP 8.3+
* Composer 2.x
* Laravel 13.16.1
* MySQL 8+
* Node.js 22+
* NPM 10+

Installation:

1. Clone Repository
2. composer install
3. Copy .env
4. php artisan key:generate
5. php artisan migrate
6. php artisan db:seed
7. php artisan storage:link
8. php artisan serve

---

# 22. TESTING PLAN

Authentication Testing

* Register
* Login
* Logout

Ticket Testing

* Create Ticket
* Edit Ticket
* Delete Ticket

Marketplace Testing

* Search Ticket
* View Detail Ticket

Transaction Testing

* Buy Ticket
* Upload Proof
* Verify Payment
* Confirm Ticket Received

---

# 23. BUSINESS RULES

1. User wajib login untuk membeli tiket.

2. User tidak boleh membeli tiket miliknya sendiri.

3. Tiket dengan status sold tidak dapat dibeli kembali.

4. Pembayaran wajib memiliki bukti transfer.

5. Admin wajib memverifikasi pembayaran.

6. Escrow dilepas setelah buyer melakukan konfirmasi.

7. User suspended tidak dapat mengakses sistem.

---

# 24. MVP COMPLETION CRITERIA

✓ Authentication berjalan

✓ CRUD Ticket berjalan

✓ Marketplace berjalan

✓ Upload File berjalan

✓ Transaction berjalan

✓ Dashboard berjalan

✓ Database MySQL berjalan

✓ Middleware Role berjalan

✓ Responsive Bootstrap berjalan

✓ Tidak ada error pada flow utama

---

# 25. FUTURE ENHANCEMENT

* Midtrans Integration
* Email Notification
* Live Chat
* QR Ticket Validation
* Mobile Application
* Real Escrow Service
