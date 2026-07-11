<?php
/** Controller: Kontak (tampilkan form + proses submit) */

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    if (tooManyRequests('kontak_submit', 3, 300)) {
        $errors[] = 'Terlalu banyak percobaan. Silakan coba lagi dalam beberapa menit.';
    } else {
        $nama   = clean($_POST['nama'] ?? '');
        $email  = clean($_POST['email'] ?? '');
        $subjek = clean($_POST['subjek'] ?? '');
        $pesan  = clean($_POST['pesan'] ?? '');

        if ($nama === '' || mb_strlen($nama) > 150) $errors[] = 'Nama wajib diisi (maks 150 karakter).';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
        if ($pesan === '' || mb_strlen($pesan) > 3000) $errors[] = 'Pesan wajib diisi (maks 3000 karakter).';

        // Honeypot anti-spam sederhana
        if (!empty($_POST['website'])) {
            $errors[] = 'Deteksi spam.';
        }

        if (empty($errors)) {
            $stmt = db()->prepare(
                'INSERT INTO kontak_pesan (nama, email, subjek, pesan, ip_address) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$nama, $email, $subjek, $pesan, currentIp()]);
            $success = true;
        }
    }
}

$pageTitle       = 'Kontak - ' . setting('nama_kelas');
$pageDescription = 'Hubungi ' . setting('nama_kelas') . ' melalui form kontak, telepon, atau media sosial.';
$breadcrumb      = ['Kontak' => BASE_URL . '/kontak'];

view('kontak', compact('errors', 'success', 'pageTitle', 'pageDescription', 'breadcrumb'));
