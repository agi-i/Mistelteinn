<?= view('partials/header', ['pageTitle' => 'Sales - Mistelteinn']) ?>

<style>
    .sales-overview {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .sales-metric {
        min-width: 0;
        padding: 16px 18px;
        border: 1px solid var(--brand-light-blue);
        border-left: 4px solid var(--brand-blue);
        border-radius: 8px;
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(44, 62, 80, 0.05);
    }
    .sales-metric-label {
        margin: 0 0 8px;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }
    .sales-metric-value {
        margin: 0;
        color: #2c3e50;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }
    .sales-metric-note {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 12px;
    }
    .sales-list-heading {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        margin: 0 0 12px;
    }
    .sales-list-heading h2 {
        margin: 0;
        color: #2c3e50;
        font-size: 18px;
    }
    .sales-list-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }
    .sales-table {
        min-width: 1050px;
    }
    .sales-table th,
    .sales-table td:first-child,
    .sales-table td:nth-child(6),
    .sales-table td:nth-child(7),
    .sales-table td:nth-child(8),
    .sales-table td:nth-child(9),
    .sales-table td:last-child {
        white-space: nowrap;
    }
    .sales-table td:last-child {
        min-width: 160px;
    }
</style>

<div class="card">
    <div class="page-header">
        <div class="header-left">
            <h1>Sales</h1>
        </div>
        <div class="btn-group">
            <a href="<?= site_url('/sales/new') ?>" class="btn btn-accent">+ Record Sale</a>
        </div>
    </div>

    <section class="sales-overview" aria-label="Sales overview">
        <article class="sales-metric">
            <p class="sales-metric-label">Sales today</p>
            <p class="sales-metric-value"><?= number_format($todayRevenue, 2) ?></p>
            <p class="sales-metric-note">Revenue recorded today</p>
        </article>
        <article class="sales-metric">
            <p class="sales-metric-label">Orders today</p>
            <p class="sales-metric-value"><?= number_format($ordersToday) ?></p>
            <p class="sales-metric-note">Sales recorded since midnight</p>
        </article>
        <article class="sales-metric">
            <p class="sales-metric-label">Low-stock flowers</p>
            <p class="sales-metric-value"><?= number_format($lowStockProducts) ?></p>
            <p class="sales-metric-note">Products with 1–5 remaining</p>
        </article>
        <article class="sales-metric">
            <p class="sales-metric-label">Recent orders</p>
            <p class="sales-metric-value"><?= number_format($recentOrders) ?></p>
            <p class="sales-metric-note">Orders in the last 7 days</p>
        </article>
    </section>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="alert"><?= esc(session()->getFlashdata('message')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="sales-list-heading">
        <h2>Recent sales</h2>
        <p>Newest first</p>
    </div>

    <div class="table-responsive">
        <table class="sales-table">
            <thead>
                <tr>
                    <th>Sale ID</th>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Flower Note</th>
                    <th>Staff</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Payment Method</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($sales)): ?>
                    <?php foreach ($sales as $sale): ?>
                        <?php
                        $saleId = (int) ($sale['id'] ?? 0);
                        $amount = (float) ($sale['total_price'] ?? $sale['total_amount'] ?? 0);
                        $paymentLabel = strtoupper((string) ($sale['payment_method'] ?? 'cash'));
                        ?>
                        <tr>
                            <td><strong>#<?= $saleId ?></strong></td>
                            <td><?= esc($sale['product_name'] ?? '-') ?></td>
                            <td><?= esc($sale['customer_name'] ?? 'Walk-in Customer') ?></td>
                            <td>
                                <?php if (!empty($sale['note'])): ?>
                                    <?= esc($sale['note']) ?>
                                <?php else: ?>
                                    <span style="color: #888;">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($sale['staff_name'] ?? '-') ?></td>
                            <td><?= esc($sale['quantity'] ?? 0) ?></td>
                            <td><?= number_format($amount, 2) ?></td>
                            <td><?= esc($paymentLabel) ?></td>
                            <td><?= esc($sale['created_at'] ?? '—') ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?= site_url('/sales/show/' . $saleId) ?>" class="btn">View</a>
                                    <form
                                        action="<?= site_url('/sales/delete/' . $saleId) ?>"
                                        method="post"
                                        style="display: inline;"
                                        onsubmit="return confirm('Delete Sale #<?= $saleId ?>?');"
                                    >
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10">No sales recorded yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

    </div>
<?= view('partials/footer') ?>
</body>
</html>