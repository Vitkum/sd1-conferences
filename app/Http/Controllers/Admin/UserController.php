<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')
            ->get()
            ->map(function ($user) {
                $parts = explode(' ', $user->name, 2);

                return [
                    'id' => $user->id,
                    'first_name' => $parts[0],
                    'last_name' => $parts[1] ?? '',
                    'email' => $user->email
                ];
            });

        return view('admin.users.index', compact('users'));
    }

    public function edit($id)
    {
        $userModel = User::findOrFail($id);

        $parts = explode(' ', $userModel->name, 2);

        $user = [
            'id' => $userModel->id,
            'first_name' => $parts[0],
            'last_name' => $parts[1] ?? '',
            'email' => $userModel->email
        ];

        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validated();

        $user->name = $data['first_name'] . ' ' . $data['last_name'];
        $user->email = $data['email'];

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('ui.user_updated'));
    }
}
