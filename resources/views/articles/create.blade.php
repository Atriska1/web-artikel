<html>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Artikel</title>
</head>
<body>

<h1>Tambah Artikel</h1>

<form method="POST" action="/articles">
    @csrf

    <label>Judul</label><br>
    <input type="text" name="title"><br><br>

    <label>Isi</label><br>
    <textarea name="content"></textarea><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>