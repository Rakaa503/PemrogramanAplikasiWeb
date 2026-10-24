<?php

declare(strict_types=1);

require_once ROOT_PATH . '/app/models/Transaction.php';
require_once ROOT_PATH . '/app/models/Item.php';

final class TransactionsController extends Controller
{
    public function index(): void
    {
        $transactionModel = $this->model('Transaction');

        $this->view('transactions/index', [
            'title' => 'Riwayat Transaksi',
            'transactions' => $transactionModel->getAll(),
        ]);
    }

    public function create(): void
    {
        $itemModel = $this->model('Item');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $itemId = filter_var(
                $_POST['item_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantity = filter_var(
                $_POST['quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            $type = $_POST['type'] ?? '';
            $notes = trim((string) ($_POST['notes'] ?? ''));

            if ($itemId === false || $itemId === null || $itemId <= 0) {
                $this->flash('error', 'Pilih barang yang valid.');
                $this->redirect('transactions/create');
            }

            if (!in_array($type, ['in', 'out'], true)) {
                $this->flash('error', 'Pilih tipe transaksi yang valid.');
                $this->redirect('transactions/create');
            }

            if ($quantity === false || $quantity === null || $quantity <= 0) {
                $this->flash('error', 'Jumlah harus berupa bilangan bulat positif.');
                $this->redirect('transactions/create');
            }

            if (strlen($notes) > 255) {
                $this->flash('error', 'Catatan maksimal 255 byte.');
                $this->redirect('transactions/create');
            }

            try {
                $transactionModel = $this->model('Transaction');

                $transactionModel->create(
                    $itemId,
                    null,
                    $type,
                    $quantity,
                    $notes !== '' ? $notes : null
                );

                $this->flash(
                    'success',
                    $type === 'in'
                        ? 'Barang masuk berhasil dicatat dan stok bertambah.'
                        : 'Barang keluar berhasil dicatat dan stok berkurang.'
                );

                $this->redirect('transactions');
            } catch (Throwable $exception) {
                $this->flash('error', $exception->getMessage());
                $this->redirect('transactions/create');
            }
        }

        $this->view('transactions/create', [
            'title' => 'Tambah Transaksi',
            'items' => $itemModel->getAll(),
        ]);
    }
}