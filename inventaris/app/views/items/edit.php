<?php

declare(strict_types=1);

if (
    !isset($item)
    || !is_array($item)
    || !isset($item['id'])
    || (int) $item['id'] < 1
) {
    http_response_code(404);

    require ROOT_PATH . '/app/views/layouts/header.php';

    echo '<section class="panel">';
    echo '<h1>Barang tidak ditemukan</h1>';
    echo '<p>Data barang tidak tersedia atau ID tidak valid.</p>';
    echo '<a class="button" href="' . e(url('items')) . '">';
    echo 'Kembali ke daftar barang</a>';
    echo '</section>';

    require ROOT_PATH . '/app/views/layouts/footer.php';
    return;
}

$categories = is_array($categories ?? null) ? $categories : [];

$itemId = (int) $item['id'];
$csrfToken = $_SESSION['csrf_token'] ?? null;

require ROOT_PATH . '/app/views/layouts/header.php';
?>

<div class="page-heading">
    <div>
        <h1>Edit Barang</h1>
        <p>Perbarui informasi barang yang tersimpan di inventaris.</p>
    </div>

    <a class="button" href="<?= e(url('items')) ?>">
        &larr; Kembali
    </a>
</div>

<section class="panel">
    <form action="<?= e(url('items/update/' . $itemId)) ?>" method="POST">

        <?php if (is_string($csrfToken) && $csrfToken !== ''): ?>
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <?php endif; ?>

        <label for="code">Kode Barang *</label>
        <input type="text" id="code" name="code" maxlength="50" value="<?= e((string) ($item['code'] ?? '')) ?>"
            required>

        <label for="name">Nama Barang *</label>
        <input type="text" id="name" name="name" maxlength="150" value="<?= e((string) ($item['name'] ?? '')) ?>"
            required>

        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id">
            <option value="">Tanpa kategori</option>

            <?php foreach ($categories as $category): ?>
                <?php
                $categoryId = (int) ($category['id'] ?? 0);
                $selectedCategoryId = (int) ($item['category_id'] ?? 0);
                ?>

                <option value="<?= $categoryId ?>" <?= $categoryId === $selectedCategoryId ? 'selected' : '' ?>>
                    <?= e((string) ($category['name'] ?? '')) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="description">Deskripsi</label>
        <textarea id="description" name="description"
            rows="4"><?= e((string) ($item['description'] ?? '')) ?></textarea>

        <div class="grid">
            <div>
                <label for="stock">Stok *</label>
                <input type="number" id="stock" name="stock" min="0" step="1" value="<?= (int) ($item['stock'] ?? 0) ?>"
                    required>
            </div>

            <div>
                <label for="minimum_stock">Stok Minimum *</label>
                <input type="number" id="minimum_stock" name="minimum_stock" min="0" step="1"
                    value="<?= (int) ($item['minimum_stock'] ?? 0) ?>" required>
            </div>
        </div>

        <div class="grid">
            <div>
                <label for="unit">Satuan *</label>
                <input type="text" id="unit" name="unit" maxlength="30" value="<?= e((string) ($item['unit'] ?? '')) ?>"
                    required>
            </div>

            <div>
                <label for="price">Harga Satuan (Rp) *</label>
                <input type="number" id="price" name="price" min="0" step="0.01"
                    value="<?= e((string) ($item['price'] ?? '0')) ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Simpan Perubahan</button>
            <a class="button" href="<?= e(url('items')) ?>">
                Batal
            </a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>