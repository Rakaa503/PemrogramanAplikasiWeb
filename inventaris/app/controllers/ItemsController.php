<?php

declare(strict_types=1);

require_once ROOT_PATH . '/app/models/Item.php';
require_once ROOT_PATH . '/app/models/Category.php';

final class ItemsController extends Controller
{
    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));

        $categoryId = filter_var(
            $_GET['category_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (
            $categoryId === false
            || $categoryId === null
            || $categoryId < 1
        ) {
            $categoryId = null;
        }

        $itemModel = $this->model('Item');
        $categoryModel = $this->model('Category');

        $this->view('items/index', [
            'title' => 'Data Barang',
            'items' => $itemModel->getAll($search, $categoryId),
            'categories' => $categoryModel->getAll(),
            'search' => $search,
            'selectedCategory' => $categoryId,
        ]);
    }

    public function create(): void
    {
        $categoryModel = $this->model('Category');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->getFormData();
            $error = $this->validateItem($data);

            if ($error !== null) {
                $this->flash('error', $error);
                $this->redirect('items/create');
                return;
            }

            try {
                $this->model('Item')->create($data);

                $this->flash(
                    'success',
                    'Barang berhasil ditambahkan.'
                );

                $this->redirect('items');
                return;
            } catch (PDOException $exception) {
                $this->flash(
                    'error',
                    (string) $exception->getCode() === '23000'
                    ? 'Kode barang sudah digunakan atau kategori tidak valid.'
                    : 'Barang gagal disimpan.'
                );

                $this->redirect('items/create');
                return;
            }
        }

        $this->view('items/create', [
            'title' => 'Tambah Barang',
            'categories' => $categoryModel->getAll(),
        ]);
    }

    public function edit(string $id = ''): void
    {
        $itemId = filter_var(
            $id,
            FILTER_VALIDATE_INT
        );

        if (
            $itemId === false
            || $itemId === null
            || $itemId < 1
        ) {
            http_response_code(404);
            echo 'Barang tidak ditemukan.';
            return;
        }

        $itemModel = $this->model('Item');
        $categoryModel = $this->model('Category');

        $item = $itemModel->findById($itemId);

        if (!is_array($item) || (int) ($item['id'] ?? 0) !== $itemId) {
            http_response_code(404);
            echo 'Barang tidak ditemukan.';
            return;
        }

        $categories = $categoryModel->getAll();

        /*
         * Data barang dikirim langsung ke view.
         * View items/edit.php menggunakan variabel $item
         * untuk mengisi nilai awal setiap input.
         */
        $this->view('items/edit', [
            'title' => 'Edit Barang',
            'item' => $item,
            'categories' => $categories,
        ]);
    }

    public function update(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('items');
            return;
        }

        $itemId = filter_var(
            $id,
            FILTER_VALIDATE_INT
        );

        if (
            $itemId === false
            || $itemId === null
            || $itemId < 1
        ) {
            $this->flash('error', 'ID barang tidak valid.');
            $this->redirect('items');
            return;
        }

        $itemModel = $this->model('Item');

        if ($itemModel->findById($itemId) === null) {
            $this->flash('error', 'Barang tidak ditemukan.');
            $this->redirect('items');
            return;
        }

        $data = $this->getFormData();
        $error = $this->validateItem($data);

        if ($error !== null) {
            $this->flash('error', $error);
            $this->redirect('items/edit/' . $itemId);
            return;
        }

        try {
            $updated = $itemModel->update($itemId, $data);

            $this->flash(
                $updated ? 'success' : 'error',
                $updated
                ? 'Barang berhasil diperbarui.'
                : 'Tidak ada perubahan atau barang tidak ditemukan.'
            );
        } catch (PDOException $exception) {
            $this->flash(
                'error',
                (string) $exception->getCode() === '23000'
                ? 'Kode barang sudah digunakan atau kategori tidak valid.'
                : 'Barang gagal diperbarui.'
            );
        }

        $this->redirect('items');
    }

    public function delete(string $id = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('items');
            return;
        }

        $itemId = filter_var(
            $id,
            FILTER_VALIDATE_INT
        );

        if (
            $itemId === false
            || $itemId === null
            || $itemId < 1
        ) {
            $this->flash('error', 'ID barang tidak valid.');
            $this->redirect('items');
            return;
        }

        try {
            $deleted = $this->model('Item')->delete($itemId);

            $this->flash(
                $deleted ? 'success' : 'error',
                $deleted
                ? 'Barang berhasil dihapus.'
                : 'Barang tidak ditemukan.'
            );
        } catch (PDOException $exception) {
            $this->flash(
                'error',
                'Barang tidak dapat dihapus karena masih digunakan dalam transaksi.'
            );
        }

        $this->redirect('items');
    }

    private function getFormData(): array
    {
        $categoryId = filter_var(
            $_POST['category_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (
            $categoryId === false
            || $categoryId === null
            || $categoryId < 1
        ) {
            $categoryId = null;
        }

        return [
            'category_id' => $categoryId,
            'code' => trim((string) ($_POST['code'] ?? '')),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim(
                (string) ($_POST['description'] ?? '')
            ),
            'stock' => filter_var(
                $_POST['stock'] ?? null,
                FILTER_VALIDATE_INT
            ),
            'minimum_stock' => filter_var(
                $_POST['minimum_stock'] ?? null,
                FILTER_VALIDATE_INT
            ),
            'unit' => trim((string) ($_POST['unit'] ?? '')),
            'price' => filter_var(
                $_POST['price'] ?? null,
                FILTER_VALIDATE_FLOAT
            ),
        ];
    }

    private function validateItem(array $data): ?string
    {
        if (
            $data['code'] === ''
            || strlen($data['code']) > 50
        ) {
            return 'Kode barang wajib diisi, maksimal 50 karakter.';
        }

        if (
            $data['name'] === ''
            || mb_strlen($data['name']) > 150
        ) {
            return 'Nama barang wajib diisi, maksimal 150 karakter.';
        }

        if (
            $data['stock'] === false
            || $data['stock'] === null
            || $data['stock'] < 0
        ) {
            return 'Stok harus berupa bilangan bulat nol atau lebih.';
        }

        if (
            $data['minimum_stock'] === false
            || $data['minimum_stock'] === null
            || $data['minimum_stock'] < 0
        ) {
            return 'Stok minimum harus berupa bilangan bulat nol atau lebih.';
        }

        if (
            $data['unit'] === ''
            || mb_strlen($data['unit']) > 30
        ) {
            return 'Satuan wajib diisi, maksimal 30 karakter.';
        }

        if (
            $data['price'] === false
            || $data['price'] === null
            || $data['price'] < 0
        ) {
            return 'Harga harus berupa angka nol atau lebih.';
        }

        if (strlen($data['description']) > 5000) {
            return 'Deskripsi terlalu panjang.';
        }

        return null;
    }
}
