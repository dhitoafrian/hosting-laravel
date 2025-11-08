<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="mt-5">
            <h2 class="mb-4 text-center">Blog Detail</h2>
            <a href="{{ url('/blog') }}" class="btn btn-primary mb-3">Back</a>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Title</th>
                        <th>Content</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $blog->id }}</td>
                        <td>{{ $blog->title }}</td>
                        <td>{{ $blog->description }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-4">
                <h5>Tags</h5>
                @forelse ($blog->tags as $tag)
                    <span class="badge bg-primary">{{ $tag->name }}</span>
                @empty
                    <span class="badge bg-secondary">No tags available.</span>
                @endforelse
            </div>

            <div class="mt-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (Session::has('success'))
                    <p class="alert alert-success">{{ Session::get('success') }}</p>
                @endif
                <h5>Comments</h5>
                <form action="{{ url('comment/ ' . $blog->id) }}" method="POST">
                    @csrf
                    <textarea name="comment_text" class="form-control" style="resize: none" rows="5"></textarea>
                    <button class="btn btn-success mt-4" type="submit">Kirim</button>
                </form>
            </div>
        </div>

        <hr class="mt-5">

        <div class="mt-5">
            <h3 class="text-center">Comment User</h3>
            <div class="mt-4">
                @forelse ($blog->comments as $comment)
                    <div class="mb-4 p-3 border border-dark rounded">{{ $comment->comment_text }}</div>
                @empty
                    <div class="alert alert-warning text-center">No comments available.</div>
                @endforelse
            </div>
        </div>
    </div>
</body>

</html>
