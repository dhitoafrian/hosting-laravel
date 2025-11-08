<?php

use App\Models\Phone;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/blog', function () {
//     $profile = 'Testing';
//     return view('blog', ['data' => $profile]);
// })->name('blog');

// Route::get('/blog/{id}', function (Request $request) {

//     //anggap berhasil update data dan ke redirect
//     return redirect()->route('blog');
//     //contoh kasus nyata saat admin berhasil update blog(contoh) akan di arahkan ke halaman index/home

//     // return 'Ini adalah blog '.$request->id;
// });

Route::middleware('auth')->group(function () {
    Route::get('/blog', [BlogController::class, 'index'])->name('blog');
    Route::get('blog/create', [BlogController::class, 'create']);
    Route::post('blog/store', [BlogController::class, 'store'])->name('blog.store');
    Route::get('blog/{id}/detail', [BlogController::class, 'show'])->name('blog.detail');
    Route::get('blog/{id}/edit', [BlogController::class, 'edit']);
    Route::patch('blog/{id}/update', [BlogController::class, 'update'])->name('blog.update');
    Route::delete('blog/{id}/delete', [BlogController::class, 'destroy']);
    Route::get('blogs/{id}/restore', [BlogController::class, 'restore']);
    Route::get('/phone', function () {
        $phones = Phone::with('user')->get();

        return $phones;
    });

    Route::get('/comment', [CommentController::class, 'index']);

    Route::post('/comment/{blog_id}', [CommentController::class, 'store']);
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});



Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticating'])->name('auth');
});

// Route::get('/users', [UserController::class, 'index']);


// Route::get('/home', function () {
//     return '<a href="' . route('posts'). '">Go to Posts</a>';
// });

// Route::get('/posts', function (){
//     return redirect()->route('post');
// })->name('posts');

// Route::get('/post', function () {
//     return 'Hello, this is the Post Page';
// })->name('post');

// Route::get('/books', function() {
//     $books = Book::all();
//     return view('books.index' , compact("books"));
// });
