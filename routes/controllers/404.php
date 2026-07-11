<?php
/** Controller: 404 Not Found */

$pageTitle       = 'Halaman Tidak Ditemukan - ' . setting('nama_kelas');
$pageDescription = 'Halaman yang Anda cari tidak ditemukan.';

view('404', compact('pageTitle', 'pageDescription'));
