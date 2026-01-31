<h2>Edit Post</h2>

<form method="POST" action="/posts/{{ $post->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $post->title }}"><br><br>
    <textarea name="content">{{ $post->content }}</textarea><br><br>

    <button type="submit">Update</button>
    <button type="button" onclick="window.location.href='/posts'">Kembali</button>
    
</form>
