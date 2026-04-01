<div>
    <h1>Delete Post</h1>
    <form action="{{ route('posts.destroy', $post['id']) }}" method="POST">
        @csrf
        @method('DELETE')
        <p>Are you sure you want to delete this post?</p>
        <button type="submit">Yes, Delete</button>
        <a href="{{ route('posts.show', $post['id']) }}">Cancel</a>
    </form>
</div>