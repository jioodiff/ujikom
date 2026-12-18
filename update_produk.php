<?php
// Halaman form untuk mengubah data produk berdasarkan ID

declare(strict_types=1);

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/ProdukModel.php';

startSession();

$pageTitle = 'Edit Produk';
$activePage = 'produk';

$rawId = $_GET['id'] ?? $_POST['id_produk'] ?? '';
$idProduk = filter_var($rawId, FILTER_VALIDATE_INT);

if ($idProduk === false || $idProduk <= 0) {
    setFlashAlert('error', 'ID Tidak Valid', 'Parameter ID produk tidak valid atau tidak ditemukan.');
    redirectTo('index.php');
}

$errors = [];
$inlineAlertScript = '';
$database = new Database();

try {
    $db = $database->getConnection();
    $produkModel = new ProdukModel($db);

    // Memastikan data produk dengan ID tersebut ada di database
    $existingData = $produkModel->getById((int) $idProduk);
    if ($existingData === null) {
        setFlashAlert('error', 'Data Tidak Ditemukan', "Data produk dengan ID #{$idProduk} tidak ditemukan.");
        redirectTo('index.php');
    }

    $formData = [
        'nama_produk' => (string) $existingData['nama_produk'],
        'harga' => (string) $existingData['harga'],
        'stok' => (string) $existingData['stok']
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formData['nama_produk'] = sanitizeInput($_POST['nama_produk'] ?? '');
        $formData['harga'] = sanitizeInput($_POST['harga'] ?? '');
        $formData['stok'] = sanitizeInput($_POST['stok'] ?? '');

        $errors = validateProdukInput($formData);

        if (empty($errors)) {
            $updated = $produkModel->update(
                (int) $idProduk,
                $formData['nama_produk'],
                (int) $formData['harga'],
                (int) $formData['stok']
            );

            if ($updated) {
                setFlashAlert(
                    'success',
                    'Berhasil!',
                    "Data produk \"{$formData['nama_produk']}\" berhasil diperbarui."
                );
                redirectTo('index.php');
            } else {
                $inlineAlertScript = buildSweetAlertScript('error', 'Gagal!', 'Gagal memperbarui data produk.');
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
            <h1 class="h6 fw-bold mb-0">Edit Data Produk</h1>
            <span class="badge text-bg-light border text-secondary">#<?= (int) $idProduk ?></span>
        </div>

        <div class="p-4">
            <form action="update_produk.php?id=<?= (int) $idProduk ?>" method="post" novalidate>
                <input type="hidden" name="id_produk" value="<?= (int) $idProduk ?>">

                <div class="mb-3">
                    <label for="nama_produk" class="form-label small fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                           id="nama_produk"
                           name="nama_produk"
                           maxlength="100"
                           value="<?= escapeHtml($formData['nama_produk']) ?>"
                           required>
                    <?php if (isset($errors['nama_produk'])): ?>
                        <div class="invalid-feedback"><?= escapeHtml($errors['nama_produk']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-7">
                        <label for="harga" class="form-label small fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="text"
                                   inputmode="numeric"
                                   class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                                   id="harga"
                                   name="harga"
                                   value="<?= escapeHtml($formData['harga']) ?>"
                                   required>
                            <?php if (isset($errors['harga'])): ?>
                                <div class="invalid-feedback"><?= escapeHtml($errors['harga']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12 col-sm-5">
                        <label for="stok" class="form-label small fw-semibold">Stok <span class="text-danger">*</span></label>
                        <input type="text"
                               inputmode="numeric"
                               class="form-control <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                               id="stok"
                               name="stok"
                               value="<?= escapeHtml($formData['stok']) ?>"
                               required>
                        <?php if (isset($errors['stok'])): ?>
                            <div class="invalid-feedback"><?= escapeHtml($errors['stok']) ?></div>
                        <?php endif; ?>
                    </div>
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
