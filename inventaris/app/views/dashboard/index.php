<?php
declare(strict_types=1);

$pageTitle = 'Dashboard';

require ROOT_PATH . '/app/views/layouts/header.php';

function dashboardEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<section class="page-header">
    <div>
        <h1>Dashboard Inventaris</h1>
        <p>Ringkasan data barang, kategori, transaksi, dan kondisi stok.</p>
    </div>
</section>

<section class="stats">
    <article class="card">
        <div class="label">Total Barang</div>
        <div class="number">
            <?= dashboardEscape($stats['items'] ?? 0) ?>
        </div>
    </article>

    <article class="card">
        <div class="label">Kategori</div>
        <div class="number">
            <?= dashboardEscape($stats['categories'] ?? 0) ?>
        </div>
    </article>

    <article class="card">
        <div class="label">Transaksi</div>
        <div class="number">
            <?= dashboardEscape($stats['transactions'] ?? 0) ?>
        </div>
    </article>

    <article class="card">
        <div class="label">Barang Stok Rendah</div>
        <div class="number">
            <?= dashboardEscape($stats['lowStock'] ?? 0) ?>
        </div>
    </article>
</section>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Daftar Barang</h2>
            <p>Ringkasan persediaan barang yang tercatat dalam sistem.</p>
        </div>

        <a class="btn btn-primary" href="<?= e(url('items')) ?>">
            Lihat Semua Barang
        </a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Minimum</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="6" class="empty-state">
                            Belum ada data barang.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <?php
                        $stock = (int) ($item['stock'] ?? 0);
                        $minimumStock = (int) ($item['minimum_stock'] ?? 0);
                        $isLow = $stock <= $minimumStock;
                        ?>

                        <tr>
                            <td><?= e($item['code'] ?? '-') ?></td>
                            <td><?= e($item['name'] ?? '-') ?></td>
                            <td><?= e($item['category_name'] ?? '-') ?></td>
                            <td>
                                <?= $stock ?>
                                <?= e($item['unit'] ?? '') ?>
                            </td>
                            <td><?= $minimumStock ?></td>
                            <td>
                                <span class="badge <?= $isLow ? 'badge-danger' : 'badge-success' ?>">
                                    <?= $isLow ? 'Stok Rendah' : 'Aman' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>
