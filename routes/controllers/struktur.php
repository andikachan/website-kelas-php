<?php
/** Controller: Struktur Kelas */

$strukturList = db()->query('SELECT * FROM struktur ORDER BY urutan ASC')->fetchAll();

$pageTitle       = 'Struktur Kelas - ' . setting('nama_kelas');
$pageDescription = 'Struktur organisasi ' . setting('nama_kelas') . ': ketua, wakil, sekretaris, bendahara, dan koordinator.';
$breadcrumb      = ['Struktur' => BASE_URL . '/struktur'];

view('struktur', compact('strukturList', 'pageTitle', 'pageDescription', 'breadcrumb'));
