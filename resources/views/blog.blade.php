<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog Sistem</title>
</head>

<body>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container mt-5">
        <h2 class="mb-4 text-center">Blog List</h2>
        <a href="{{ url('/blog/create') }}" class="btn btn-primary mb-3">Create</a>
        @if (Session::has('success'))
            <p class="alert alert-success">{{ Session::get('success') }}</p>
        @endif
        <form method="GET">
            <div class="input-group mb-3">
                <input type="text" name="title" value="{{ $title }}" class="form-control"
                    placeholder="search title" aria-label="search" aria-describedby="button-addon2">
                <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Search</button>
            </div>
        </form>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Title</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($blogs->count() == 0)
                    <tr>
                        <td colspan="3" class="text-center">No title <strong>{{ $title }}</strong> found</td>
                    </tr>
                @else
                @endif
                @foreach ($blogs as $blog)
                    <tr>
                        <td>{{ ($blogs->currentpage() - 1) * $blogs->perpage() + $loop->index + 1 }}</td>
                        <td>{{ $blog->title }}</td>
                        <td class="text-center"><a href="{{ url('blog/' . $blog->id . '/detail') }}">View</a> | <a
                                href="{{ url('blog/' . $blog->id . '/edit') }}">Edit</a> |
                                <form
                                action="{{ url('blog/' . $blog->id.'/delete') }}" method="POST" style="display:inline;"
                                onsubmit="return confirm('Yakin mau hapus blog ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>

                    </tr>
                @endforeach

            </tbody>
        </table>
        {{ $blogs->links() }}
    </div>
</body>

</html>
