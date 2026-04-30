<html>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Artikel</title>
</head>
<body>

<h1>Edit Artikel</h1>

<form method="POST" action="/articles/{{ $article->id }}">
    @csrf
    @method('PUT')

    <label>Judul</label><br>
    <input type="text" name="title" value="{{ $article->title }}"><br><br>

    <label>Isi</label><br>
    <textarea name="content">{{ $article->content }}</textarea><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>