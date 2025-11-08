<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Page Create</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    #area {
        resize: none;
    }
</style>

<body>

    <div class="container mt-5 col-md-6">
        <h2>Form Create</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('blog.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title: </label>
                <input type="text" class="form-control" name="title" value="{{ old('title') }}">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description: </label>
                <textarea name="description" class="form-control" id="area" rows="5">
                     {{ old('description') }}
                </textarea>
            </div>
            <div class="mb-2">
                <label for="tag" class="form-label">Tags: </label>
                @foreach ($tags as $tag)
                    <div class="form-check">
                        <input class="form-check-input" name="tags[]" type="checkbox" value="{{ $tag->id }}" id="">
                        <label class="form-check-label" for="tag">
                            {{ $tag->name }}
                        </label>
                    </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-success">Submit</button>
        </form>
    </div>

</body>

</html>
