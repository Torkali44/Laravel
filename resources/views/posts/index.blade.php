<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">All Posts</h1>
                <p class="text-muted mb-0">Manage your posts from here.</p>
            </div>
            <a href="{{ route('posts.create') }}" class="btn btn-primary">Add Post</a>
        </div>

        @if(count($posts) > 0)
            <div class="row g-4">
                @foreach($posts as $post)
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">{{ $post['title'] }}</h5>
                                <p class="card-text text-muted">{{ $post['body'] }}</p>
                                <div class="btn-group" role="group" aria-label="Actions">
                                    <a href="{{ route('posts.show', $post['id']) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="{{ route('posts.edit', $post['id']) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('posts.destroy', $post['id']) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">No posts available. Click "Add Post" to create one.</div>
        @endif
    </div>
</body>
</html>