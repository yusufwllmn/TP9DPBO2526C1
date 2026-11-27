<?php
require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';
require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

$module = $_GET['module'] ?? 'kandidat';

if ($module === 'lowongan') {
    $model = new TabelLowongan('localhost', 'mvp_kandidat_db', 'root', '');
    $view = new ViewLowongan();
    $presenter = new PresenterLowongan($model, $view);
    $home = "index.php?module=lowongan";
} else {
    $model = new TabelKandidat('localhost', 'mvp_kandidat_db', 'root', '');
    $view = new ViewKandidat();
    $presenter = new PresenterKandidat($model, $view);
    $home = "index.php";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($module === 'lowongan') {
        $judul      = trim($_POST['judul'] ?? '');
        $departemen = trim($_POST['departemen'] ?? '');
        $lokasi     = trim($_POST['lokasi'] ?? '');
        $kuota      = max(1, (int)($_POST['kuota'] ?? 1));
        $lengkap    = $judul !== '' && $departemen !== '' && $lokasi !== '';

        if ($action === 'tambah' && $lengkap) {
            $presenter->tambahLowongan($judul, $departemen, $lokasi, $kuota);
        } elseif ($action === 'ubah' && $lengkap && $id > 0) {
            $presenter->ubahLowongan($id, $judul, $departemen, $lokasi, $kuota);
        } elseif ($action === 'hapus' && $id > 0) {
            $presenter->hapusLowongan($id);
        }
    } else {
        $nama     = trim($_POST['nama'] ?? '');
        $posisi   = trim($_POST['posisi'] ?? '');
        $domisili = trim($_POST['domisili'] ?? '');
        $skorTes  = min(100, max(0, (int)($_POST['skorTes'] ?? 0)));
        $pengalaman = max(0, (int)($_POST['pengalamanTahun'] ?? 0));
        $lengkap  = $nama !== '' && $posisi !== '' && $domisili !== '';

        if ($action === 'tambah' && $lengkap) {
            $presenter->tambahKandidat($nama, $posisi, $domisili, $skorTes, $pengalaman);
        } elseif ($action === 'ubah' && $lengkap && $id > 0) {
            $presenter->ubahKandidat($id, $nama, $posisi, $domisili, $skorTes, $pengalaman);
        } elseif ($action === 'hapus' && $id > 0) {
            $presenter->hapusKandidat($id);
        }
    }

    // aksi tidak dikenal atau data tidak lengkap: kembali ke daftar
    header("Location: " . $home);
    exit();
} else {
    $screen = $_GET['screen'] ?? 'list';

    if ($module === 'lowongan') {
        if ($screen === 'add') {
            echo $presenter->tampilkanFormLowongan();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenter->tampilkanFormLowongan((int)$_GET['id']);
        } else {
            echo $presenter->tampilkanLowongan();
        }
    } else {
        if ($screen === 'add') {
            echo $presenter->tampilkanFormKandidat();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenter->tampilkanFormKandidat((int)$_GET['id']);
        } else {
            echo $presenter->tampilkanKandidat();
        }
    }
}
?>
