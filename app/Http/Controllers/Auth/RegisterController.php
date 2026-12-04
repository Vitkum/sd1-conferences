<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::create(
                $request->validated()
            );

            $role = Role::where('name', 'client')->firstOrFail();

            $user->roles()->attach($role->id);
        });

        return redirect()
            ->route('register')
            ->with('success', __('ui.registration_completed'));
    }
}
