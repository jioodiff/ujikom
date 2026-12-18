<?php
// Komponen header, Bootstrap 5, dan navigasi utama SIMASET

$pageTitle = $pageTitle ?? APP_NAME;
$activePage = $activePage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeHtml($pageTitle) ?> — <?= escapeHtml(APP_NAME) ?></title>

    <!-- Muat Bootstrap 5 CSS dan Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-simaset {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .brand-mark {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background-color: #2563eb;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }
        .navbar-simaset .nav-link {
            color: #475569;
            font-weight: 500;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
        }
        .navbar-simaset .nav-link:hover,
        .navbar-simaset .nav-link.active {
            color: #2563eb;
            background-color: #eff6ff;
        }
        .section-card,
        .form-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }
        .section-card-header {
            padding: 0.95rem 1.25rem;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-simaset thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.25rem;
            white-space: nowrap;
        }
        .table-simaset tbody td {
            padding: 0.85rem 1.25rem;
            border-bottom-color: #f1f5f9;
            vertical-align: middle;
        }
        .table-simaset tbody tr:last-child td {
            border-bottom: 0;
        }
        .form-wrapper {
            max-width: 520px;
            margin: 0 auto;
        }
        .empty-state-box {
            padding: 2rem 1rem;
            text-align: center;
            color: #64748b;
        }
        .footer-simaset {
            margin-top: auto;
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            font-size: 0.85rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <!-- Header Navigasi Sederhana & Responsif -->
    <header class="navbar navbar-expand-md navbar-light navbar-simaset sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="index.php">
                <span class="brand-mark">
                    <i class="bi bi-layers-half"></i>
                </span>
                <span><?= escapeHtml(APP_NAME) ?></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSimaset" aria-controls="navbarSimaset" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSimaset">
                <ul class="navbar-nav ms-auto gap-1 mt-2 mt-md-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'pengguna' ? 'active' : '' ?>" href="index.php?tab=pengguna">Pengguna</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'produk' ? 'active' : '' ?>" href="index.php?tab=produk">Produk</a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <main class="container py-4">
