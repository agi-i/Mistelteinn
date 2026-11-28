<?php
$heroProduct = $products[0] ?? null;
$heroImage = site_url('uploads/products/1795789522_d60dbbcfdd5431e7176c.png');
$heroName = $heroProduct['name'] ?? 'Fresh flowers';
?>
<?= view('partials/header', ['pageTitle' => 'Home - Mistelteinn']) ?>

<style>
    /* Hero Banner */
    .hero {
        background: var(--brand-pale-blue);
        color: #2c3e50;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(240px, 0.85fr);
        align-items: center;
        gap: 28px;
        border-bottom: 4px solid var(--brand-blue);
        overflow: hidden;
    }
    .hero h1 {
        margin: 0 0 10px;
        font-size: clamp(28px, 4vw, 40px);
        color: #2c3e50;
    }
    .hero .hero-kicker {
        margin: 0 0 10px;
        color: #1c8ff7;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }
    .hero p {
        margin: 0 0 20px;
        color: #334155;
        font-size: 16px;
        line-height: 1.6;
        max-width: 520px;
    }
    .hero-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }
    .hero-secondary-link {
        color: #2c3e50;
        font-size: 14px;
        font-weight: 700;
        text-decoration-color: var(--brand-blue);
        text-underline-offset: 4px;
    }
    .hero-media {
        min-width: 0;
        animation: hero-arrive 650ms ease-out both;
    }
    .hero-image {
        display: block;
        width: 100%;
        height: 260px;
        object-fit: cover;
        border: 1px solid var(--brand-light-blue);
        border-radius: 8px;
        box-shadow: 0 10px 24px rgba(44, 62, 80, 0.16);
    }
    @keyframes hero-arrive {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Product Showcase Grid */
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
        transition: transform 180ms ease, box-shadow 180ms ease;
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(44, 62, 80, 0.12);
    }
    .product-thumb {
        width: 100%;
        height: 175px;
        object-fit: cover;
        background: #eef2f4;
        border-bottom: 1px solid #e3e8ec;
        transition: transform 250ms ease;
    }
    .product-card:hover .product-thumb {
        transform: scale(1.035);
    }
    .product-body {
        padding: 15px 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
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
        border-top: 1px solid var(--brand-pale-blue);
    }
    .product-price {
        font-size: 16px;
        font-weight: bold;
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
        color: #475569;
        font-size: 14px;
    }
    .product-link {
        display: inline-block;
        margin-top: 12px;
        color: #2c3e50;
        font-size: 13px;
        font-weight: 700;
        text-decoration-color: var(--brand-blue);
        text-underline-offset: 4px;
    }
    @media (max-width: 650px) {
        .hero {
            grid-template-columns: 1fr;
            padding: 22px;
            gap: 20px;
        }
        .hero-image {
            height: 210px;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .hero-media,
        .product-card,
        .product-thumb {
            animation: none;
            transition: none;
        }
    }
</style>

<section class="hero">
    <div class="hero-copy">
        <p class="hero-kicker">Fresh flowers, thoughtfully arranged</p>
        <h1>Welcome to Mistelteinn!</h1>
        <p>Find a little beauty for every moment, from everyday bouquets to flowers for your most meaningful occasions.</p>
        <div class="hero-actions">
            <a href="<?= site_url('/catalog') ?>" class="btn btn-accent">Explore the Catalog</a>
            <a href="<?= site_url('/about') ?>" class="hero-secondary-link">Our story</a>
        </div>
    </div>
    <div class="hero-media">
        <img src="<?= esc($heroImage) ?>" alt="<?= esc($heroName) ?>" class="hero-image">
    </div>
</section>

<div class="card">
    <div class="page-header">
        <div class="header-left">
            <h2>Featured Products</h2>
        </div>
    </div>

    <?php if (!empty($products)): ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php
                $imgSrc = $product['image_url']
                    ?? (!empty($product['image'])
                        ? site_url('uploads/products/' . $product['image'])
                        : site_url('uploads/products/default-product.png'));
                $stockQty = (int) ($product['stock_quantity'] ?? 0);

                if ($stockQty <= 0) {
                    $badgeClass = 'badge-out';
                    $badgeLabel = 'Out of Stock';
                } elseif ($stockQty <= 5) {
                    $badgeClass = 'badge-low';
                    $badgeLabel = $stockQty . ' Left';
                } else {
                    $badgeClass = '';
                    $badgeLabel = 'In Stock (' . $stockQty . ')';
                }
                ?>
                <article class="product-card">
                    <img
                        src="<?= esc($imgSrc) ?>"
                        alt="<?= esc($product['name'] ?? 'Product') ?>"
                        class="product-thumb"
                    >
                    <div class="product-body">
                        <h3 class="product-title"><?= esc($product['name'] ?? 'Unnamed Product') ?></h3>
                        <div class="product-meta">
                            <span class="product-price"><?= number_format((float) ($product['price'] ?? 0), 2) ?></span>
                            <span class="badge <?= $badgeClass ?>"><?= esc($badgeLabel) ?></span>
                        </div>
                        <a class="product-link" href="<?= site_url('/catalog#product-' . (int) ($product['id'] ?? 0)) ?>">View in catalog</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p>No featured products available right now.</p>
        </div>
    <?php endif; ?>
</div>

    </div>
<?= view('partials/footer') ?>
</body>
</html>