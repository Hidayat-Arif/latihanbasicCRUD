<h2>Daftar Post</h2>

<a href="/posts/create">+ Tambah Post</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($posts as $post)
    <div style="border:1px solid #000; margin:10px; padding:10px">
        <h3>{{ $post->title }}</h3>
        <p>{{ $post->content }}</p>

        <a href="/posts/{{ $post->id }}/edit">Edit</a>

        <form action="/posts/{{ $post->id }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </div>
@endforeach
