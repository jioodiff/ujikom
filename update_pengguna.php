<?php
// Halaman form untuk mengubah data pengguna berdasarkan ID

declare(strict_types=1);

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/PenggunaModel.php';

startSession();

$pageTitle = 'Edit Pengguna';
$activePage = 'pengguna';

// Memvalidasi parameter ID dari URL (GET) atau form (POST)
$rawId = $_GET['id'] ?? $_POST['id_pengguna'] ?? '';
$idPengguna = filter_var($rawId, FILTER_VALIDATE_INT);

if ($idPengguna === false || $idPengguna <= 0) {
    setFlashAlert('error', 'ID Tidak Valid', 'Parameter ID pengguna tidak valid atau tidak ditemukan.');
    redirectTo('index.php');
}

$errors = [];
$inlineAlertScript = '';
$database = new Database();

try {
    $db = $database->getConnection();
    $penggunaModel = new PenggunaModel($db);

    // Memeriksa keberadaan data pengguna sebelum menampilkan form edit
    $existingData = $penggunaModel->getById((int) $idPengguna);
    if ($existingData === null) {
        setFlashAlert('error', 'Data Tidak Ditemukan', "Data pengguna dengan ID #{$idPengguna} tidak ditemukan.");
        redirectTo('index.php');
    }

    $formData = [
        'nama' => (string) $existingData['nama'],
        'email' => (string) $existingData['email']
    ];

    // Memproses pembaruan data ketika form dikirim melalui POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formData['nama'] = sanitizeInput($_POST['nama'] ?? '');
        $formData['email'] = sanitizeInput($_POST['email'] ?? '');

        $errors = validatePenggunaInput($formData, $penggunaModel, (int) $idPengguna);

        if (empty($errors)) {
            $updated = $penggunaModel->update((int) $idPengguna, $formData['nama'], $formData['email']);

            if ($updated) {
                setFlashAlert(
                    'success',
                    'Berhasil!',
                    "Data pengguna \"{$formData['nama']}\" berhasil diperbarui."
                );
                redirectTo('index.php');
            } else {
                $inlineAlertScript = buildSweetAlertScript('error', 'Gagal!', 'Gagal memperbarui data pengguna.');
            }
        } else {
            $firstError = reset($errors);
            $inlineAlertScript = buildSweetAlertScript('error', 'Validasi Gagal', (string) $firstError);
        }
    }
} catch (mysqli_sql_exception $exception) {
    setFlashAlert('error', 'Kesalahan Basis Data', 'Tidak dapat terhubung ke basis data.');
    redirectTo('index.php');
} finally {
    $database->closeConnection();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="form-wrapper">
    <div class="mb-3">
        <a href="index.php" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
        </a>
    </div>

    <div class="form-card">
        <div class="section-card-header d-flex justify-content-between align-items-center">
            <h1 class="h6 fw-bold mb-0">Edit Data Pengguna</h1>
            <span class="badge text-bg-light border text-secondary">#<?= (int) $idPengguna ?></span>
        </div>

        <div class="p-4">
            <form action="update_pengguna.php?id=<?= (int) $idPengguna ?>" method="post" novalidate>
                <input type="hidden" name="id_pengguna" value="<?= (int) $idPengguna ?>">

                <div class="mb-3">
                    <label for="nama" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                           id="nama"
                           name="nama"
                           maxlength="100"
                           value="<?= escapeHtml($formData['nama']) ?>"
                           required>
                    <?php if (isset($errors['nama'])): ?>
                        <div class="invalid-feedback"><?= escapeHtml($errors['nama']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email"
                           class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           id="email"
                           name="email"
                           maxlength="100"
                           value="<?= escapeHtml($formData['email']) ?>"
                           required>
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= escapeHtml($errors['email']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border px-3">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
