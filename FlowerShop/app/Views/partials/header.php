<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Mistelteinn POS') ?></title>
    <style>
        :root {
            --brand-blue: #1c8ff7;
            --brand-sky: #80c2ff;
            --brand-soft-blue: #9fc5e8;
            --brand-pale-blue: #cfe2f3;
            --brand-light-blue: #8bbdeb;
        }
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: var(--brand-pale-blue);
            color: #333;
        }
        .page-wrapper {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Consistent Navigation Bar */
        nav {
            background: var(--brand-pale-blue);
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--brand-light-blue);
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 22px;
        }
        nav a {
            color: #2c3e50;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
            padding: 4px 0;
            transition: color 0.15s ease;
        }
        nav a:hover,
        nav a.active {
            color: var(--brand-blue);
            text-decoration: underline;
        }

        /* Card & Header */
        .card {
            background: #ffffff;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid var(--brand-light-blue);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 14px;
            border-bottom: 2px solid #eef2f4;
            margin-bottom: 20px;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 24px;
        }
        h2 {
            color: #2c3e50;
            margin: 0;
            font-size: 20px;
        }

        /* Consistent Buttons */
        .btn-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--brand-sky);
            color: #1e293b;
            padding: 9px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            line-height: 1.2;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }
        .btn:hover {
            background: var(--brand-soft-blue);
            color: #1e293b;
        }
        .btn-back {
            background: var(--brand-pale-blue);
            color: #2c3e50;
            border-color: var(--brand-light-blue);
        }
        .btn-back:hover {
            background: var(--brand-soft-blue);
            color: #2c3e50;
        }
        .btn-accent {
            background: var(--brand-blue);
            color: #102a43;
        }
        .btn-accent:hover {
            background: var(--brand-sky);
            color: #1e293b;
        }
        .btn-light {
            background: var(--brand-pale-blue);
            color: #2c3e50;
            border-color: var(--brand-light-blue);
        }
        .btn-light:hover {
            background: var(--brand-soft-blue);
            color: #2c3e50;
        }
        .btn-danger {
            background: #b91c1c;
            color: #ffffff;
        }
        .btn-danger:hover {
            background: #991b1b;
            color: #ffffff;
        }

        /* Alerts */
        .alert {
            background: #ffffff;
            border: 1px solid #e3e8ec;
            border-left: 4px solid var(--brand-blue);
            padding: 12px 16px;
            margin-bottom: 16px;
            border-radius: 5px;
        }
        .alert-error {
            border-left-color: #b91c1c;
            background: #fef2f2;
            color: #7f1d1d;
        }

        /* Tables */
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }
        th, td {
            border: 1px solid var(--brand-light-blue);
            padding: 12px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: var(--brand-pale-blue);
            color: #2c3e50;
            font-size: 14px;
        }
        tr:nth-child(even) {
            background-color: #fafbfc;
        }
        tr:hover {
            background-color: #eff7ff;
        }
        .thumb-img {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #d5dce0;
            background: var(--brand-pale-blue);
        }
        .avatar-img {
            width: 46px;
            height: 46px;
            object-fit: cover;
            border-radius: 50%;
            border: 1px solid #d5dce0;
            background: var(--brand-pale-blue);
        }

        /* Hero & Product Grid (Home) */
        .hero {
            background: var(--brand-pale-blue);
            color: #2c3e50;
            border-radius: 8px;
            padding: 26px 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            border-bottom: 4px solid var(--brand-blue);
        }
        .hero h1 {
            color: #2c3e50;
            font-size: 26px;
            margin-bottom: 6px;
        }
        .hero p {
            margin: 0;
            color: #334155;
            font-size: 15px;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 18px;
        }
        .product-card {
            background: #ffffff;
            border-radius: 8px;
            border: 1px solid #e3e8ec;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .product-thumb {
            width: 100%;
            height: 165px;
            object-fit: cover;
            background: #eef2f4;
            border-bottom: 1px solid #e3e8ec;
        }
        .product-body {
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .product-sku {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }
        .product-title {
            margin: 0 0 10px 0;
            font-size: 17px;
            color: #2c3e50;
        }
        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
        }
        .product-price {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
        }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            background: var(--brand-pale-blue);
            color: #2c3e50;
        }
        .badge-low {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-out {
            background: #fee2e2;
            color: #991b1b;
        }
        .empty-state {
            text-align: center;
            padding: 28px 16px;
            color: #555;
        }
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
        .site-footer {
            max-width: 1100px;
            margin: 24px auto 0;
            padding: 20px 24px;
            background: #ffffff;
            border: 1px solid var(--brand-light-blue);
            border-radius: 8px;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 14px;
        }
        .site-footer-brand strong {
            color: #2c3e50;
            font-size: 16px;
        }
        .site-footer-brand p,
        .site-footer-copyright {
            margin: 5px 0 0;
        }
        .site-footer nav {
            background: transparent;
            border: 0;
            border-radius: 0;
            box-shadow: none;
            display: flex;
            gap: 8px 18px;
            margin: 0;
            padding: 0;
        }
        .site-footer nav a {
            color: #2c3e50;
            font-size: 14px;
            padding: 0;
        }
        .site-footer nav a:hover {
            color: var(--brand-blue);
        }
        .site-footer-copyright {
            border-top: 1px solid var(--brand-pale-blue);
            flex-basis: 100%;
            font-size: 12px;
            padding-top: 14px;
        }
        @media (max-width: 520px) {
            .site-footer {
                padding: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <nav>
            <a href="<?= site_url('/') ?>" class="<?= uri_string() === '' ? 'active' : '' ?>">Home</a>
            <a href="<?= site_url('/about') ?>" class="<?= url_is('about*') ? 'active' : '' ?>">About</a>
            <a href="<?= site_url('/catalog') ?>" class="<?= url_is('catalog*') || url_is('cart*') ? 'active' : '' ?>">Catalog</a>
            <a href="<?= site_url('/products') ?>" class="<?= url_is('products*') ? 'active' : '' ?>">Products</a>
            <a href="<?= site_url('/sales') ?>" class="<?= url_is('sales*') ? 'active' : '' ?>">Sales</a>
            <a href="<?= site_url('/customers') ?>" class="<?= url_is('customers*') ? 'active' : '' ?>">Customer Accounts</a>
            <a href="<?= site_url('/users') ?>" class="<?= url_is('users*') ? 'active' : '' ?>">User Accounts</a>
            <?php if (session()->get('logged_in')): ?>
                <a href="<?= site_url('/logout') ?>">Logout</a>
            <?php endif; ?>
        </nav>