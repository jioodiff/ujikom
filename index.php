<?php
// Halaman utama SIMASET untuk menampilkan data pengguna dan produk

declare(strict_types=1);

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/PenggunaModel.php';
require_once __DIR__ . '/models/ProdukModel.php';

startSession();

// Menentukan filter tampilan berdasarkan menu navigasi (?tab=pengguna | ?tab=produk | semua)
$rawTab = sanitizeInput($_GET['tab'] ?? 'semua');
$activeTab = in_array($rawTab, ['semua', 'pengguna', 'produk'], true) ? $rawTab : 'semua';

switch ($activeTab) {
    case 'pengguna':
        $pageTitle = 'Data Pengguna';
        $activePage = 'pengguna';
        $headingTitle = 'Data Pengguna';
        break;

    case 'produk':
        $pageTitle = 'Data Produk';
        $activePage = 'produk';
        $headingTitle = 'Data Produk';
        break;

    default:
        $pageTitle = 'Beranda';
        $activePage = 'dashboard';
        $headingTitle = 'Manajemen Data Pengguna & Produk';
        break;
}

$showPenggunaSection = ($activeTab === 'semua' || $activeTab === 'pengguna');
$showProdukSection = ($activeTab === 'semua' || $activeTab === 'produk');

$daftarPengguna = [];
$daftarProduk = [];
$databaseErrorMessage = null;

$database = new Database();

try {
    // Membuka koneksi MySQLi melalui kelas Database
    $db = $database->getConnection();

    // Instansiasi model PenggunaModel dan ProdukModel
    $penggunaModel = new PenggunaModel($db);
    $produkModel = new ProdukModel($db);

    // Mengambil seluruh data dari kedua tabel
    $daftarPengguna = $penggunaModel->getAll();
    $daftarProduk = $produkModel->getAll();
} catch (mysqli_sql_exception $exception) {
    $databaseErrorMessage = 'Basis data "simaset" belum terhubung atau tabel belum dibuat. Pastikan MySQL Laragon menyala dan impor simaset.sql.';
} finally {
    $database->closeConnection();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-4">
    <h1 class="h4 fw-bold mb-1"><?= escapeHtml($headingTitle) ?></h1>
    <p class="text-muted small mb-0">Kelola data pengguna dan produk dengan operasi tambah, ubah, dan hapus.</p>
</div>

<?php if ($databaseErrorMessage !== null): ?>
    <div class="alert alert-warning mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-1"></i> <?= escapeHtml($databaseErrorMessage) ?>
    </div>
<?php endif; ?>

<?php if ($showPenggunaSection): ?>
<!-- Tabel Data Pengguna -->
<section class="section-card <?= $showProdukSection ? 'mb-4' : '' ?>">
    <div class="section-card-header d-flex justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h2 class="h6 fw-bold mb-0">Data Pengguna</h2>
            <span class="badge rounded-pill text-bg-light border text-secondary"><?= count($daftarPengguna) ?></span>
        </div>
        <a href="create_pengguna.php" class="btn btn-sm btn-primary text-nowrap">
            <i class="bi bi-plus-lg me-1"></i>Tambah Pengguna
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-simaset mb-0">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th class="text-end" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarPengguna)): ?>
                    <tr>
                        <td colspan="4" class="empty-state-box">Tidak ada data...</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarPengguna as $pengguna): ?>
                        <tr>
                            <td class="text-muted fw-semibold">#<?= (int) $pengguna['id_pengguna'] ?></td>
                            <td class="fw-medium"><?= escapeHtml($pengguna['nama']) ?></td>
                            <td class="text-muted"><?= escapeHtml($pengguna['email']) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="update_pengguna.php?id=<?= (int) $pengguna['id_pengguna'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                    Edit
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger btn-delete"
                                        data-delete-url="delete.php?table=pengguna&id=<?= (int) $pengguna['id_pengguna'] ?>"
                                        data-item-name="<?= escapeHtml($pengguna['nama']) ?>"
                                        data-entity-label="pengguna">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>

<?php if ($showProdukSection): ?>
<!-- Tabel Data Produk -->
<section class="section-card">
    <div class="section-card-header d-flex justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h2 class="h6 fw-bold mb-0">Data Produk</h2>
            <span class="badge rounded-pill text-bg-light border text-secondary"><?= count($daftarProduk) ?></span>
        </div>
        <a href="create_produk.php" class="btn btn-sm btn-primary text-nowrap">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-simaset mb-0">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Nama Produk</th>
                    <th style="width: 170px;">Harga</th>
                    <th style="width: 100px;">Stok</th>
                    <th class="text-end" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarProduk)): ?>
                    <tr>
                        <td colspan="5" class="empty-state-box">Tidak ada data...</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarProduk as $produk): ?>
                        <tr>
                            <td class="text-muted fw-semibold">#<?= (int) $produk['id_produk'] ?></td>
                            <td class="fw-medium"><?= escapeHtml($produk['nama_produk']) ?></td>
                            <td class="text-nowrap"><?= escapeHtml(formatRupiah((int) $produk['harga'])) ?></td>
                            <td><?= (int) $produk['stok'] ?></td>
                            <td class="text-end text-nowrap">
                                <a href="update_produk.php?id=<?= (int) $produk['id_produk'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                    Edit
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger btn-delete"
                                        data-delete-url="delete.php?table=produk&id=<?= (int) $produk['id_produk'] ?>"
                                        data-item-name="<?= escapeHtml($produk['nama_produk']) ?>"
                                        data-entity-label="produk">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
