<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/GuruModel.php';
require_once __DIR__ . '/Models/KelasModel.php';
require_once __DIR__ . '/Models/SiswaModel.php';
require_once __DIR__ . '/Models/NilaiModel.php';
require_once __DIR__ . '/ViewModels/DashboardViewModel.php';
require_once __DIR__ . '/ViewModels/GuruViewModel.php';
require_once __DIR__ . '/ViewModels/KelasViewModel.php';
require_once __DIR__ . '/ViewModels/SiswaViewModel.php';
require_once __DIR__ . '/ViewModels/NilaiViewModel.php';

/**
 * Helper untuk mengarahkan ulang halaman dengan flash message (PRG pattern).
 */
function redirectWithFlash(string $url, string $type, string $message, array $oldInput = []): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    if (!empty($oldInput)) {
        $_SESSION['old_input'] = $oldInput;
    }
    header('Location: ' . $url);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Koneksi Gagal</title></head><body>';
    echo '<h2>Gagal terhubung ke database MySQL</h2>';
    echo '<p>Pastikan service MySQL aktif dan file <code>database/db_sekolah_nusantara.sql</code> sudah diimpor.</p>';
    echo '<p>Detail: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '</body></html>';
    exit;
}

$guruModel = new GuruModel($db);
$kelasModel = new KelasModel($db);
$siswaModel = new SiswaModel($db);
$nilaiModel = new NilaiModel($db);

$sidebarStats = [
    'guru' => $guruModel->countAll(),
    'kelas' => $kelasModel->countAll(),
    'siswa' => $siswaModel->countAll(),
    'nilai' => $nilaiModel->countAll(),
    'rata_rata' => $nilaiModel->getRataRataNilai(),
];

$viewModels = [
    'guru' => new GuruViewModel($guruModel),
    'kelas' => new KelasViewModel($kelasModel, $guruModel),
    'siswa' => new SiswaViewModel($siswaModel, $kelasModel),
    'nilai' => new NilaiViewModel($nilaiModel, $siswaModel, $guruModel),
];

foreach ($viewModels as $viewModel) {
    $viewModel->setSidebarStats($sidebarStats);
}

$dashboardVm = new DashboardViewModel($guruModel, $kelasModel, $siswaModel, $nilaiModel);
$dashboardVm->setSidebarStats($sidebarStats);

$entity = $_GET['entity'] ?? 'dashboard';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$flash = $_SESSION['flash'] ?? null;
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['flash'], $_SESSION['old_input']);

if ($entity === 'dashboard' || !isset($viewModels[$entity])) {
    echo $dashboardVm->renderIndex($flash);
    exit;
}

$vm = $viewModels[$entity];

switch ($action) {
    case 'create':
        echo $vm->renderCreateForm($flash, $oldInput);
        break;

    case 'store':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?entity=' . urlencode($entity));
            exit;
        }
        $result = $vm->handleStore($_POST);
        if ($result['ok']) {
            redirectWithFlash('index.php?entity=' . urlencode($entity), 'success', $result['message']);
        }
        redirectWithFlash(
            'index.php?entity=' . urlencode($entity) . '&action=create',
            'error',
            $result['message'],
            $_POST
        );
        break;

    case 'edit':
        echo $vm->renderEditForm($id, $flash, $oldInput);
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?entity=' . urlencode($entity));
            exit;
        }
        $result = $vm->handleUpdate($id, $_POST);
        if ($result['ok']) {
            redirectWithFlash('index.php?entity=' . urlencode($entity), 'success', $result['message']);
        }
        redirectWithFlash(
            'index.php?entity=' . urlencode($entity) . '&action=edit&id=' . $id,
            'error',
            $result['message'],
            $_POST
        );
        break;

    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?entity=' . urlencode($entity));
            exit;
        }
        $deleteId = isset($_POST['id']) ? (int) $_POST['id'] : $id;
        $result = $vm->handleDelete($deleteId);
        redirectWithFlash(
            'index.php?entity=' . urlencode($entity),
            $result['ok'] ? 'success' : 'error',
            $result['message']
        );
        break;

    case 'list':
    default:
        echo $vm->renderList($flash);
        break;
}
