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
            <div>
                <h2 class="mb-4 text-center">
                    Form Edit
                </h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <form action="{{ url('blog/' . $blog->id . '/update') }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label for="title" class="form-label">Title: </label>
                    <input type="text" class="form-control" name="title" value="{{ $blog->title }}">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description: </label>
                    <textarea name="description" class="form-control" id="area" rows="5">
                     {{ $blog->description }}
                </textarea>
                </div>

                <div class="mt-4">
                    <h5>Tags</h5>
                    @forelse ($blog->tags as $tag)
                        <span class="badge bg-primary">{{ $tag->name }}</span>
                    @empty
                        <span class="badge bg-secondary">No tags available.</span>
                    @endforelse
                </div>

                <div class="mb-2">
                    <label for="tag" class="form-label">Tags: </label>
                    @foreach ($tags as $tag)
                        <div class="form-check">
                            <input class="form-check-input" name="tags[]" type="checkbox" value="{{ $tag->id }}"
                                id="">
                            <label class="form-check-label" for="tag">
                                {{ $tag->name }}
                            </label>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="btn btn-success mt-2">Submit</button>
            </form>
        </div>
    </div>
</body>

</html>
