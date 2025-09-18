<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 0;
        }
        header {
            background: #111827;
            color: white;
            padding: 20px;
            text-align: center;
        }
        header a {
            color: #fbbf24;
            text-decoration: none;
            font-weight: bold;
            margin-left: 15px;
        }
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .post-card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .post-card h2 {
            margin-top: 0;
            font-size: 22px;
            color: #111827;
        }
        .actions {
            margin-top: 15px;
        }
        .actions a, .actions button {
            margin-right: 10px;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }
        .actions a {
            background: #2563eb;
            color: white;
        }
        .actions a:hover {
            background: #1d4ed8;
        }
        .actions .edit {
            background: #f59e0b;
        }
        .actions .edit:hover {
            background: #d97706;
        }
        .actions .delete {
            background: #dc2626;
            color: white;
        }
        .actions .delete:hover {
            background: #b91c1c;
        }
    </style>
</head>
<body>
    <header>
        <h1>Latest Posts</h1>
        <a href="{{ route('posts.create') }}">+ Create New Post</a>
    </header>

    <div class="container">
        @foreach($posts as $post)
            <div class="post-card">
                <h2>
                    <a href="{{ route('posts.show', $post->id) }}" style="color: inherit; text-decoration: none;">
                        {{ $post->title }}
                    </a>
                </h2>
                <div class="actions">
                    <a href="{{ route('posts.show', $post->id) }}">View</a>
                    <a href="{{ route('posts.edit', $post->id) }}" class="edit">Edit</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete" onclick="return confirm('Delete this post?')">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
