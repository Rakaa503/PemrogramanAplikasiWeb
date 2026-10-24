<?php

declare(strict_types=1);

require ROOT_PATH . '/app/views/layouts/header.php';
?>

<main class="container">
    <div class="page-header">
        <div>
            <h1>Riwayat Transaksi</h1>
            <p>Catatan barang masuk dan barang keluar.</p>
        </div>

        <a class="btn btn-primary" href="<?= e(url('transactions/create')) ?>">
            + Tambah Transaksi
        </a>
    </div>

    <?php if (empty($transactions)): ?>
        <section class="card">
            <p>Belum ada transaksi yang tercatat.</p>
            <a href="<?= e(url('transactions/create')) ?>">Catat transaksi pertama</a>
        </section>
    <?php else: ?>
        <section class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Pengguna</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><?= e($transaction['id']) ?></td>
                                <td>
                                    <?= e(date(
                                        'd-m-Y H:i',
                                        strtotime($transaction['transaction_date'])
                                    )) ?>
                                </td>
                                <td><?= e($transaction['item_code']) ?></td>
                                <td><?= e($transaction['item_name']) ?></td>
                                <td>
                                    <?php if ($transaction['type'] === 'in'): ?>
                                        <span class="badge badge-success">Barang Masuk</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Barang Keluar</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($transaction['quantity']) ?></td>
                                <td><?= e($transaction['user_name'] ?? '—') ?></td>
                                <td><?= e($transaction['notes'] ?? '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>