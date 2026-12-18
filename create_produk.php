<?php
// Halaman form untuk menambahkan data produk baru

declare(strict_types=1);

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/ProdukModel.php';

startSession();

$pageTitle = 'Tambah Produk';
$activePage = 'produk';

$formData = [
    'nama_produk' => '',
    'harga' => '',
    'stok' => ''
];
$errors = [];
$inlineAlertScript = '';

// Memproses form saat metode HTTP POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['nama_produk'] = sanitizeInput($_POST['nama_produk'] ?? '');
    $formData['harga'] = sanitizeInput($_POST['harga'] ?? '');
    $formData['stok'] = sanitizeInput($_POST['stok'] ?? '');

    $errors = validateProdukInput($formData);

    if (empty($errors)) {
        $database = new Database();

        try {
            $db = $database->getConnection();
            $produkModel = new ProdukModel($db);

            $saved = $produkModel->create(
                $formData['nama_produk'],
                (int) $formData['harga'],
                (int) $formData['stok']
            );

            if ($saved) {
                setFlashAlert(
                    'success',
                    'Berhasil!',
                    "Data produk \"{$formData['nama_produk']}\" berhasil disimpan."
                );
                redirectTo('index.php');
            } else {
                $inlineAlertScript = buildSweetAlertScript('error', 'Gagal!', 'Terjadi kesalahan saat menyimpan data produk.');
            }
        } catch (mysqli_sql_exception $exception) {
            $inlineAlertScript = buildSweetAlertScript('error', 'Kesalahan Basis Data', 'Gagal menyimpan data ke basis data.');
        } finally {
            $database->closeConnection();
        }
    } else {
        $firstError = reset($errors);
        $inlineAlertScript = buildSweetAlertScript('error', 'Validasi Gagal', (string) $firstError);
    }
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
        <div class="section-card-header">
            <h1 class="h6 fw-bold mb-0">Tambah Produk Baru</h1>
        </div>

        <div class="p-4">
            <form action="create_produk.php" method="post" novalidate>
                <div class="mb-3">
                    <label for="nama_produk" class="form-label small fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                           id="nama_produk"
                           name="nama_produk"
                           maxlength="100"
                           value="<?= escapeHtml($formData['nama_produk']) ?>"
                           placeholder="Contoh: Macbook Pro 1 Tb"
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
                                   placeholder="Contoh: 10000000"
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
                               placeholder="Contoh: 5"
                               required>
                        <?php if (isset($errors['stok'])): ?>
                            <div class="invalid-feedback"><?= escapeHtml($errors['stok']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border px-3">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
