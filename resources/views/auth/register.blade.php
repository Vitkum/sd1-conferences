@extends('layouts.app')

@section('content')
    <h2>{{ __('ui.register_account') }}</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('register.store') }}"
          method="POST" class="mt-4">
        @csrf

        <div class="mb-3">
            <label class="form-label">
                {{ __('ui.name') }}
            </label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   class="form-control">

            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">
                {{ __('ui.email') }}
            </label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   class="form-control">

            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">
                {{ __('ui.password') }}
            </label>
            <input type="password" name="password"
                   class="form-control">

            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">
                {{ __('ui.confirm_password') }}
            </label>
            <input type="password"
                   name="password_confirmation"
                   class="form-control">
        </div>

        <button type="submit" class="btn btn-success">
            {{ __('ui.register_account') }}
        </button>

        <a href="/" class="btn btn-secondary">
            {{ __('ui.back') }}
        </a>
    </form>
@endsection
