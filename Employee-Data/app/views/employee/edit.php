
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Karyawan</title>
</head>
<body>

<main class="container">
    <h2>Ubah Karyawan</h2>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form action="/employees/update" method="POST">

        <input type="hidden" name="id"
            value="<?= htmlspecialchars($employee['id'] ?? '') ?>">

        <input type="text" name="nip"
            value="<?= htmlspecialchars($employee['nip'] ?? '') ?>"
            placeholder="NIP" required>

        <input type="text" name="name"
            value="<?= htmlspecialchars($employee['name'] ?? '') ?>"
            placeholder="Nama Karyawan" required>

        <input type="text" name="department"
            value="<?= htmlspecialchars($employee['department'] ?? '') ?>"
            placeholder="Department" required>

        <input type="text" name="position"
            value="<?= htmlspecialchars($employee['position'] ?? '') ?>"
            placeholder="Position" required>

        <input type="number" name="salary"
            value="<?= htmlspecialchars($employee['salary'] ?? '') ?>"
            placeholder="Salary" min="0" required>

        <button type="submit">Update</button>
        <a href="/employees">Kembali</a>

    </form>
</main>

</body>
</html>
