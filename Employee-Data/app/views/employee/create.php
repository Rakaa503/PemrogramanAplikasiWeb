<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Employee</title>
</head>
<body>
    <h2>Tambah Employee</h2>

    <form action="/employees/store" method="POST">
        <input type="text" name="nip" placeholder="NIP" required><br><br>
        <input type="text" name="name" placeholder="Nama" required><br><br>
        <input type="text" name="department" placeholder="Department" required><br><br>
        <input type="text" name="position" placeholder="Position" required><br><br>
        <input type="number" name="salary" placeholder="Salary" min="0" required><br><br>

        <button type="submit">Simpan</button>
        <a href="/employees">Kembali</a>
    </form>
</body>
</html>
