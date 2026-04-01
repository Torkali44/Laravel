<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h1 class="card-title mb-3">{{ $post['title'] }}</h1>
                        <p class="text-muted mb-4">Post ID: {{ $post['id'] }}</p>
                        <p class="card-text">{{ $post['body'] }}</p>
                        <div class="mt-4 d-flex gap-2">
                            <a href="{{ route('posts.edit', $post['id']) }}" class="btn btn-secondary">Edit</a>
                            <a href="{{ route('posts.delete', $post['id']) }}" class="btn btn-danger">Delete</a>
                            <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
