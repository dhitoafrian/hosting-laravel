<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CommentController extends Controller
{

    function index()
    {
        $comments = Comment::with('blog')->get();
        return $comments;
    }

    function store(Request $request, $blog_id)
    {
        // return $blog_id;


        $request->validate([
            'comment_text' => 'required'
        ]);

        $request['blog_id'] = $blog_id;
        // return $request->all();
        Comment::create($request->all());

        Session::flash('success', 'comment posted successfully!');

        return redirect()->route('blog.detail', $blog_id);
    }
}
