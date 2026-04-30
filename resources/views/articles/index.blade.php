<html>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Artikel</title>
</head>
<body>

<h1>Daftar Artikel</h1>

<a href="/articles/create">+ Tambah Artikel</a>

<hr>

@foreach ($articles as $article)
    <h3>{{ $article->title }}</h3>
    <p>{{ $article->content }}</p>
    <hr>
    <a href="/articles/{{ $article->id }}/edit">Edit</a>
     <form action="/articles/{{ $article->id }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Yakin mau hapus?')">
            Hapus
        </button>
    </form>

    <hr>
@endforeach

</body>
</html>