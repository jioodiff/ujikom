<?php
// Bagian footer halaman dan script SweetAlert2
$flashAlert = consumeFlashAlert();
$inlineAlertScript = $inlineAlertScript ?? '';
?>
    </main>

    <footer class="footer-simaset py-3">
        <div class="container text-center">
            <strong><?= escapeHtml(APP_NAME) ?></strong> &mdash; <?= escapeHtml(APP_FULL_NAME) ?>
        </div>
    </footer>

    <!-- Muat library Bootstrap 5 dan SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Konfirmasi hapus data menggunakan SweetAlert2 -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.btn-delete');

            deleteButtons.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.preventDefault();

                    const deleteUrl = button.getAttribute('data-delete-url');
                    const itemName = button.getAttribute('data-item-name') || 'data ini';
                    const entityLabel = button.getAttribute('data-entity-label') || 'data';

                    Swal.fire({
                        title: 'Konfirmasi Hapus Data',
                        text: `Apakah Anda yakin ingin menghapus ${entityLabel} "${itemName}"?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        focusCancel: true
                    }).then(function (result) {
                        if (result.isConfirmed && deleteUrl) {
                            window.location.href = deleteUrl;
                        }
                    });
                });
            });
        });
    </script>

    <?php if ($flashAlert !== null): ?>
        <?= buildSweetAlertScript(
            (string) ($flashAlert['icon'] ?? 'info'),
            (string) ($flashAlert['title'] ?? 'Informasi'),
            (string) ($flashAlert['text'] ?? '')
        ) ?>
    <?php endif; ?>

    <?= $inlineAlertScript ?>
</body>
</html>
