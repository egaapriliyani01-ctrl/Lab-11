# Lab Sheet Pertemuan 11 — Basis Data Berorientasi Objek dengan PDO

Implementasi koneksi basis data berbasis OOP menggunakan PDO, kelas `Database`, kelas `SiswaRepository` (CRUD lengkap), pengujian SQL Injection (versi rentan vs versi aman prepared statement), serta skema SQL[span_0](start_span)[span_0](end_span)[span_1](start_span)[span_1](end_span).

## Identitas Kelompok
- **Anggota Kelompok:**
  1. Ega Apriliani — NIM `24.24.032958`
  2. Rahmansyah — NIM `24.24.032255`
- **Kelas:** B (Online)
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa, Ilmu Pengetahuan, dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Struktur Folder
```text
lab-11-pdo-repository/
├── README.md
├── database/
│   └── schema.sql
├── config/
│   └── Database.php
├── app/
│   └── Models/
│       └── SiswaRepository.php
├── security/
│   ├── sqli_rentan.php
│   └── sqli_aman_pdo.php
└── public/
    └── index.php
