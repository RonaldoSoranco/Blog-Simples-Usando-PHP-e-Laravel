<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Simple</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; background: #f5f5f5; }
        header { background: #fff; padding: 1rem 2rem; border-bottom: 1px solid #eee; }
        header h1 a { color: #333; text-decoration: none; font-size: 1.5rem; }
        main { max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        .post-card { background: #fff; padding: 1.5rem; margin-bottom: 1rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .post-card h2 { margin-bottom: 0.5rem; }
        .post-card h2 a { color: #333; text-decoration: none; }
        .post-card h2 a:hover { color: #007bff; }
        .post-meta { color: #666; font-size: 0.875rem; margin-bottom: 0.5rem; }
        .btn { display: inline-block; padding: 0.5rem 1rem; background: #007bff; color: #fff; text-decoration: none; border-radius: 4px; }
        .btn:hover { background: #0056b3; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .actions { margin-top: 1rem; }
        .alert { padding: 1rem; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <header>
        <h1><a href="/">Blog Simple</a></h1>
    </header>
    <main>
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        
        <a href="{{ route('posts.create') }}" class="btn" style="margin-bottom: 1rem;">+ Novo Post</a>
        
        @forelse($posts as $post)
            <article class="post-card">
                <h2><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h2>
                <div class="post-meta">{{ $post->created_at->format('d/m/Y') }}</div>
                <p>{{ Str::limit($post->content, 150) }}</p>
            </article>
        @empty
            <p>Nenhum post encontrado.</p>
        @endforelse
    </main>
</body>
</html>