\# Insurance Claim Approval System



\## Overview



Insurance Claim Approval System adalah aplikasi berbasis web yang digunakan untuk mengelola proses pengajuan klaim asuransi secara terstruktur dengan sistem verifikasi dan approval berjenjang.



Sistem ini terdiri dari dua bagian utama:



\* \*\*Backend API\*\* menggunakan Laravel

\* \*\*Frontend Application\*\* menggunakan Vue.js



Aplikasi ini memiliki tiga peran utama dalam workflow:



\* \*\*User\*\* – Mengajukan klaim asuransi

\* \*\*Verifier\*\* – Memeriksa dan memvalidasi klaim

\* \*\*Approver\*\* – Menyetujui atau menolak klaim



\---



\# System Architecture



```

Frontend (Vue.js)

&#x20;      |

&#x20;      | HTTP API (Axios)

&#x20;      |

Backend (Laravel API)

&#x20;      |

&#x20;      | Eloquent ORM

&#x20;      |

Database (MySQL)

```



Frontend berkomunikasi dengan backend melalui REST API menggunakan Axios.



\---



\# Project Structure



```

project-root/



├── insurance-claim

│   ├── app

│   ├── routes

│   ├── database

│   ├── config

│   └── ...

│

├── insurance-claim-frontend

│   ├── src

│   │   ├── components

│   │   ├── pages

│   │   ├── router

│   │   └── api

│   └── ...

│

└── README.md

```



\---



\# Tech Stack



\### Backend



\* Laravel

\* MySQL

\* REST API

\* Laravel Authentication

\* File Upload



\### Frontend



\* Vue 3

\* Vite

\* TailwindCSS

\* Axios

\* Vue Router



\---



\# Installation Guide



\## 1. Clone Repository



```

git clone https://github.com/monalsap27/insurance-claim-system.git

```



\---



\# Backend Installation (Laravel)



Masuk ke folder backend:



```

cd insurance-claim

```



Install dependency:



```

composer install

```



Copy environment file:



```

cp .env.example .env

```



Generate application key:



```

php artisan key:generate

```



Atur konfigurasi database pada file `.env`



```

DB\_DATABASE=insurance\_claim

DB\_USERNAME=root

DB\_PASSWORD=

```



Jalankan migration dan seed data:



```

php artisan migrate --seed

```



Jalankan server:



```

php artisan serve

```



Backend akan berjalan di:



```

http://localhost:8000

```



\---



\# Frontend Installation (Vue.js)



Masuk ke folder frontend:



```

cd insurance-claim-frontend

```



Install dependency:



```

npm install

```



Jalankan development server:



```

npm run dev

```



Frontend akan berjalan di:



```

http://localhost:5173

```



\---



\# System Workflow



\### 1. User



User melakukan login dan mengajukan klaim asuransi melalui sistem dengan mengisi informasi berikut:



\* Claim Title

\* Description

\* Amount

\* Upload dokumen pendukung



Status awal klaim:



```

Pending Verification

```



\---



\### 2. Verifier



Verifier bertugas untuk memeriksa klaim yang diajukan oleh User.



Verifier dapat:



\* Melihat detail klaim

\* Melihat dokumen yang diupload

\* Memvalidasi klaim



Jika klaim valid, maka status berubah menjadi:



```

Verified

```



\---



\### 3. Approver



Approver bertugas melakukan keputusan akhir terhadap klaim yang telah diverifikasi.



Approver dapat:



\* Menyetujui klaim (Approve)

\* Menolak klaim (Reject)



Status akhir klaim:



```

Approved

atau

Rejected

```



\---



\# Demo Accounts



Berikut akun yang dapat digunakan untuk testing sistem:



\### User



```

email: user@test.com

password: password

role: User

```



User dapat membuat klaim baru dan melihat status klaim.



\---



\### Verifier



```

email: verifier@test.com

password: password

role: Verifier

```



Verifier dapat memverifikasi klaim yang diajukan oleh user.



\---



\### Approver



```

email: approval@test.com

password: password

role: Approver

```



Approver dapat menyetujui atau menolak klaim setelah diverifikasi.



\---



\# API Documentation



\## Authentication



\### Login



```

POST /api/login

```



Request Body:



```

{

"email": "user@test.com",

"password": "password"

}

```



Response:



```

{

"token": "access\_token\_here",

"user": {

"id": 1,

"name": "User",

"email": "user@test.com",

"role": "user"

}

}

```



\---



\# Claims API



\### Get All Claims



```

GET /api/claims

```



Authorization:



```

Bearer Token

```



\---



\### Get Claim Detail



```

GET /api/claims/{id}

```



\---



\### Create Claim



```

POST /api/claims

```



Request Body:



```

{

"title": "Medical Claim",

"description": "Hospital treatment",

"amount": 500000

}

```



\---



\### Upload File



```

POST /api/claims/{id}/upload

```



Form Data:



```

file: document.jpg

```



\---



\# Verification API



\### Verify Claim



```

POST /api/claims/{id}/verify

```



Role:



```

Verifier

```



\---



\# Approval API



\### Approve Claim



```

POST /api/claims/{id}/approve

```



Role:



```

Approver

```



\---



\### Reject Claim



```

POST /api/claims/{id}/reject

```



Role:



```

Approver

```



\---



\# Features



\* Authentication System

\* Role Based Access (User, Verifier, Approver)

\* Insurance Claim Submission

\* File Upload Support

\* Claim Verification

\* Claim Approval / Rejection

\* REST API Architecture

\* Modern UI using Vue.js + TailwindCSS



\---



\# Author



Developed by

\*\*Aulia Saputri\*\*



