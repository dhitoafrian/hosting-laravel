<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    function index() {
        $users = User::with('phones')->get();

        // return $users;
        return view('user', compact('users'));
    }
}
