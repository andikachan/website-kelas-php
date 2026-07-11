<?php
/** Controller: Tentang Kelas */

$pageTitle       = 'Tentang Kami - ' . setting('nama_kelas');
$pageDescription = 'Profil, visi, misi, motto, dan wali kelas dari ' . setting('nama_kelas') . '.';
$breadcrumb      = ['Tentang' => BASE_URL . '/tentang'];

view('tentang', compact('pageTitle', 'pageDescription', 'breadcrumb'));
