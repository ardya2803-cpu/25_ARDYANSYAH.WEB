<?php
// Soal no 21: output $_SERVER dalam bentuk JSON (pakai ekstensi JSON Vue/JSON View)
header('Content-Type: application/json');
echo json_encode($_SERVER);
