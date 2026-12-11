<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
</head>
<body>

    <h2>Form Identitas Mahasiswa</h2>

    <form action="/simpan" method="POST">
        @csrf

        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>NIM:</label><br>
        <input type="text" name="nim" required>
        <br><br>

        <button type="submit">Simpan Data</button>
    </form>

</body>
</html>