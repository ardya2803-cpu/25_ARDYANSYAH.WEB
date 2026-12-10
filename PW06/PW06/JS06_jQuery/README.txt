JOBSHEET 6 - JQUERY DAN AJAX  (siap pakai)
==========================================
1. Ekstrak zip, taruh folder "dasarWeb" ke htdocs (XAMPP) / www (Laragon).
   Hasil: htdocs/dasarWeb/JS06_jQuery/index.html
2. Nyalakan Apache, buka: http://localhost/dasarWeb/JS06_jQuery/
   (alternatif: masuk folder JS06_jQuery lalu jalankan  php -S localhost:8000
    atau  python -m http.server 8000)

SUDAH TERMASUK (tidak perlu download lagi, bisa offline):
- jquery-3.7.1.min.js          (versi terbaru sesuai catatan "Dirubah dengan versi terakhir")
- jquery-ui-1.12.1/            (jquery-ui.js + jquery-ui.css + images, untuk Datepicker & Accordion)
- img/gambar1-3.jpg, gambar.jpg (gambar contoh - boleh diganti foto sendiri dengan nama yang sama)

CATATAN PERUBAHAN DARI MODUL
- Semua file memakai jquery-3.7.1.min.js, bukan jquery-3.3.1.js.
- 6_effect_slidedown.html: di modul ada typo  id="kotak2 style=display:none;"
  sudah diperbaiki jadi  id="kotak2" style="display:none;".
- 12_load.html: path load() diganti ke "test-content.html" (relatif), karena path di modul
  (/dasarWeb/praktik_jquery/...) tidak sesuai nama folder JS06_jQuery.
- 3_selector.html sengaja tetap memakai id="paragraf" ganda seperti di modul (untuk soal 3);
  jQuery hanya akan menyembunyikan elemen pertama yang ber-id tersebut.
- Modul memakai nama file yang sama (6_effect.html, 7_animate.html) untuk beberapa langkah;
  di sini dibuat file terpisah supaya semua versi bisa dicoba.
