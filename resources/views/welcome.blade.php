<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Post App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h1 class="card-title mb-3">Welcome to the Post App</h1>
                        <p class="card-text text-muted mb-4">This is a simple Laravel application for managing posts with a minimal Bootstrap card design.</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('posts.index') }}" class="btn btn-primary">View Posts</a>
                            <a href="{{ route('posts.create') }}" class="btn btn-outline-secondary">Create Post</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>