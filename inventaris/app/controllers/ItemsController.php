<?php

declare(strict_types=1);

if (!isset($item) || !is_array($item) || (int) ($item['id'] ?? 0) < 1) {
    http_response_code(404);
    echo 'Barang tidak ditemukan.';
    return;
}

$categories = is_array($categories ?? null) ? $categories : [];

$itemId = (int) $item['id'];

require ROOT_PATH . '/app/views/layouts/header.php';
?>

<main class="container">
    <h1>Edit Barang</h1>
    <p>Perbarui informasi barang yang tersimpan di inventaris.</p>

    <p>
        <a href="<?= e(url('items')) ?>">← Kembali</a>
    </p>

    <form action="<?= e(url('items/update/' . $itemId)) ?>" method="POST">
        <div>
            <label for="code">Kode Barang *</label>
            <input type="text" id="code" name="code" value="<?= e($item['code'] ?? '') ?>" maxlength="50" required>
        </div>

        <div>
            <label for="name">Nama Barang *</label>
            <input type="text" id="name" name="name" value="<?= e($item['name'] ?? '') ?>" maxlength="150" required>
        </div>

        <div>
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <option value="">Tanpa kategori</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (int) ($item['category_id'] ?? 0) === (int) $category['id']
                           ? 'selected'
                           : '' ?>>
                        <?= e($category['name'] ?? '') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4"><?= e($item['description'] ?? '') ?></textarea>
        </div>

        <div>
            <label for="stock">Stok *</label>
            <input type="number" id="stock" name="stock" value="<?= (int) ($item['stock'] ?? 0) ?>" min="0" required>
        </div>

        <div>
            <label for="minimum_stock">Stok Minimum *</label>
            <input type="number" id="minimum_stock" name="minimum_stock"
                value="<?= (int) ($item['minimum_stock'] ?? 0) ?>" min="0" required>
        </div>

        <div>
            <label for="unit">Satuan *</label>
            <input type="text" id="unit" name="unit" value="<?= e($item['unit'] ?? '') ?>" maxlength="30" required>
        </div>

        <div>
            <label for="price">Harga Satuan (Rp) *</label>
            <input type="number" id="price" name="price" value="<?= e($item['price'] ?? '0') ?>" min="0" step="0.01"
                required>
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="<?= e(url('items')) ?>">Batal</a>
    </form>
</main>

<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>