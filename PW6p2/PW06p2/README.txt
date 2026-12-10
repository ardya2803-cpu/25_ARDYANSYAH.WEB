JOBSHEET 06 - PHP FUNCTION, INTEGRASI PHP & HTML, JQUERY, DAN AJAX
==================================================================

CARA PAKAI
1. Ekstrak zip ini, lalu taruh folder "dasarWeb" ke dalam htdocs (XAMPP) / www (Laragon).
   Hasil akhirnya: htdocs/dasarWeb/index.php
2. Nyalakan Apache di XAMPP.
3. Buka browser: http://localhost/dasarWeb/
   Halaman index.php berisi link ke semua file praktikum.

Alternatif tanpa XAMPP (kalau PHP sudah terpasang):
   cd dasarWeb
   php -S localhost:8000
   lalu buka http://localhost:8000

STRUKTUR
dasarWeb/
  index.php                -> menu semua praktikum
  entities.html, date.php, time.php, http_header.php
  server_json.php, server_echo.php, halo-dunia.php, post.php, request.php, globals.php
  praktik_php/
     array_1.php, array_2.php, array_3.php, style.css
     fungsi*.php, rekursif*.php, menu_*.php
     string*.php, html_php_cara1.php, html_php_cara2.php

CATATAN
- rekursif.php (soal 9): kode di modul tidak punya kondisi berhenti sehingga kalau dijalankan
  akan berulang terus sampai error. Kode aslinya ada di komentar, dan yang dijalankan
  adalah versi aman dengan batas 10 kali.
- time.php memakai zona waktu Asia/Jakarta.
- Jawaban soal (pengamatan) tidak ada di zip ini, hanya kode programnya.
