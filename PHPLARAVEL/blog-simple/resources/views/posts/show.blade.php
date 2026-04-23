<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Blog Simple</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; background: #f5f5f5; }
        header { background: #fff; padding: 1rem 2rem; border-bottom: 1px solid #eee; }
        header h1 a { color: #333; text-decoration: none; font-size: 1.5rem; }
        main { max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        .post-content { background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .post-content h1 { margin-bottom: 0.5rem; }
        .post-meta { color: #666; font-size: 0.875rem; margin-bottom: 1rem; }
        .post-body { white-space: pre-wrap; }
        .btn { display: inline-block; padding: 0.5rem 1rem; background: #007bff; color: #fff; text-decoration: none; border-radius: 4px; margin-right: 0.5rem; }
        .btn:hover { background: #0056b3; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .actions { margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee; }
    </style>
</head>
<body>
    <header>
        <h1><a href="/">Blog Simple</a></h1>
    </header>
    <main>
        <article class="post-content">
            <h1>{{ $post->title }}</h1>
            <div class="post-meta">{{ $post->created_at->format('d/m/Y \à\s H:i') }}</div>
            <div class="post-body">{{ $post->content }}</div>
            <div class="actions">
                <a href="{{ route('posts.edit', $post->slug) }}" class="btn">Editar</a>
                <form action="{{ route('posts.destroy', $post->slug) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza?')">Excluir</button>
                </form>
            </div>
        </article>
    </main>
</body>
</html>