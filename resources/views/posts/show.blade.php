<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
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
            margin-right: 15px;
            font-weight: bold;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        h1 {
            margin-top: 0;
            color: #111827;
        }
        p {
            line-height: 1.6;
            color: #374151;
        }
        .actions {
            margin-top: 20px;
        }
        .actions a {
            margin-right: 10px;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            color: white;
        }
        .back { background: #2563eb; }
        .back:hover { background: #1d4ed8; }
        .edit { background: #f59e0b; }
        .edit:hover { background: #d97706; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('posts.index') }}">← Back to Posts</a>
        <h1>{{ $post->title }}</h1>
    </header>

    <div class="container">
        <p>{{ $post->content }}</p>

        <div class="actions">
            <a href="{{ route('posts.edit', $post->id) }}" class="edit">Edit</a>
        </div>
    </div>
</body>
</html>
