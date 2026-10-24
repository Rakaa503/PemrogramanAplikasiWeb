<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>

<main class="container">
    <div class="page-header">
        <div>
            <h1>Tambah Transaksi</h1>
            <p>Catat barang masuk atau barang keluar dari inventaris.</p>
        </div>

        <a class="btn" href="<?= e(url('transactions')) ?>">
            Kembali
        </a>
    </div>

    <section class="card">
        <?php if (empty($items)): ?>
            <p>Belum ada barang. Tambahkan barang terlebih dahulu.</p>
            <a class="btn btn-primary" href="<?= e(url('items/create')) ?>">
                Tambah Barang
            </a>
        <?php else: ?>
            <form method="POST" action="<?= e(url('transactions/create')) ?>">
                <div class="form-group">
                    <label for="item_id">Barang <span aria-hidden="true">*</span></label>
                    <select id="item_id" name="item_id" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach ($items as $item): ?>
                            <option value="<?= e($item['id']) ?>">
                                <?= e($item['code']) ?> —
                                <?= e($item['name']) ?>
                                (Stok: <?= e($item['stock']) ?> <?= e($item['unit']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="type">Tipe Transaksi <span aria-hidden="true">*</span></label>
                    <select id="type" name="type" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="in">Barang Masuk</option>
                        <option value="out">Barang Keluar</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Jumlah <span aria-hidden="true">*</span></label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        step="1"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="notes">Catatan</label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="3"
                        maxlength="255"
                        placeholder="Contoh: pembelian stok atau pemakaian barang"
                    ></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan Transaksi
                    </button>
                    <a class="btn" href="<?= e(url('transactions')) ?>">
                        Batal
                    </a>
                </div>
            </form>
        <?php endif; ?>
    </section>
</main>

<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>