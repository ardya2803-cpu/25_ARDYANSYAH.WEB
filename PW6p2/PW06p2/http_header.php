<?php
// Soal no 19 (bonus): menampilkan HTTP header request & response lewat PHP.
// Cara lihat di browser: tekan F12 > tab Network > refresh halaman >
// klik nama file > tab Headers (Request Headers & Response Headers).
echo "<h3>Request Header (dikirim browser)</h3><pre>";
foreach (getallheaders() as $nama => $nilai) {
    echo htmlspecialchars("$nama: $nilai") . "\n";
}
echo "</pre>";

header("X-Contoh-Header: Halo dari PHP");
echo "<h3>Response Header (dari server, sebelum body)</h3><pre>";
foreach (headers_list() as $h) {
    echo htmlspecialchars($h) . "\n";
}
echo "</pre><p>Header lengkap (Date, Server, dll) bisa dilihat di tab Network.</p>";
