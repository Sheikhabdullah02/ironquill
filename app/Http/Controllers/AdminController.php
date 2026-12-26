<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        // Password hashes are never selected or shown.
        $users = User::orderBy('id')->paginate(20, ['id', 'name', 'email', 'role', 'created_at']);

        return view('admin', compact('users'));
    }
}
