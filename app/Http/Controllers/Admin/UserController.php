<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function update(Request $request, User $user)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
    ]);

    $user->update($request->only('name','email'));

    return redirect()->back()->with('success', 'User updated successfully!');
}

public function destroy(User $user)
{
    $user->delete();
    return redirect()->back()->with('success', 'User deleted successfully!');
}

}
