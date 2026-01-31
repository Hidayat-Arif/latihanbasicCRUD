<h2>Buat Post</h2>

<form method="POST" action="/posts">
    @csrf

    <input type="text" name="title" placeholder="Judul"><br><br>
    <textarea name="content" placeholder="Isi post"></textarea><br><br>

    <button type="submit">Simpan</button>
    <button type="button" onclick="window.location.href='/posts'">Kembali</button>
</form>
