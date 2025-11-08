<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Blog;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;


class BlogController extends Controller
{
    public function index(Request $request)
    {
        //QUERY BUILDER
        // $title = $request->title;

        // $blogs = DB::table('blogs')->where('title', 'LIKE', '%' . $title . '%')->orderBy('id', 'desc')->paginate(10);

        //ELOQUENT ORM
        $title = $request->title;
        $blogs = Blog::where('title', 'LIKE', '%' . $title . '%')->orderBy('id', 'desc')->paginate(10);

        return view('blog', compact('blogs', 'title'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('create', compact('tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:blogs|max:255',
            'description' => 'required',
        ]);



        // QUERY BUILDER
        // DB::table('blogs')->insert([
        //     'title' => $request->title,
        //     'description' => $request->description
        // ]);

        //ELOQUENT ORM
        $blog =Blog::create($request->all());
        $blog->tags()->attach($request->tags);

        Session::flash('success', 'Blog created successfully!');

        return redirect()->route('blog');
    }

    public function show($id)
    {

        //QOUERY BUILDER
        // $blog = DB::table('blogs')->where('id', $id)->first();
        // if (!$blog) {
        //     abort(404);
        // }

        //ELOQUENT ORM
        $blog = Blog::with('comments', 'tags')->findOrFail($id); // jika data tidak ada akan otomatis ke tampil 404

        return view('show', compact('blog'));
    }

    public function edit($id)
    {
        // $blog = DB::table('blogs')->where('id', $id)->first();
        // if (!$blog) {
        //     abort(404);
        // }
        $tags = Tag::all();
        $blog = Blog::with('tags')->findOrFail($id); // jika data tidak ada akan otomatis ke tampil 404

        return view('edit', compact('blog', 'tags'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|unique:blogs,title,'.$id.'|max:255',
            'description' => 'required',
        ]);

        // DB::table('blogs')->where('id', $id)->update([
        //     'title' => $request->title,
        //     'description' => $request->description
        // ]);

        $blog = Blog::with('tags')->findOrFail($id);
        // //detach/hapus tags
        // $blog->tags()->detach();

        // //attach/tambah tags
        // $blog->tags()->attach($request->tags);

        $blog->tags()->sync($request->tags);
        $blog->update($request->all());

        Session::flash('success', 'blog updated successufully!');

        return redirect()->route('blog');
    }

    public function destroy($id)
    {
        // $Post = DB::table('blogs')->where('id', $id)->delete();

        // $blog = Blog::find($id);
        // $blog->delete();

        Blog::findOrFail($id)->delete();

        Session::flash('success', 'blog updated successufully!');

        return redirect()->route('blog');
    }

    public function restore($id)
    {
        Blog::withTrashed($id)->findOrFail($id)->restore();
    }
}


