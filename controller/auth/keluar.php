<?php
// Logout: hapus session lalu kembali ke beranda.
require __DIR__ . '/../../config/inti.php';
session_destroy();
pindah('index.php');
