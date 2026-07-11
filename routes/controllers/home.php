<?php
/** Controller: Beranda */

$statistik = db()->query('SELECT * FROM statistik ORDER BY urutan ASC')->fetchAll();

$highlightSiswa = db()->query(
    'SELECT s.*, h.keterangan FROM highlight_siswa h
     JOIN siswa s ON s.id = h.siswa_id
     WHERE s.is_active = 1
     ORDER BY h.urutan ASC LIMIT 4'
)->fetchAll();

$highlightAlbum = db()->query(
    'SELECT * FROM album WHERE is_active = 1 ORDER BY tanggal DESC, id DESC LIMIT 3'
)->fetchAll();

$pageTitle       = setting('meta_title');
$pageDescription = setting('meta_description');
$canonicalUrl    = BASE_URL . '/';

view('home', compact('statistik', 'highlightSiswa', 'highlightAlbum', 'pageTitle', 'pageDescription', 'canonicalUrl'));
