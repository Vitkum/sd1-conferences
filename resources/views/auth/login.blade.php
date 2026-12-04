@extends('layouts.app')

@section('content')
    <h2>{{ __('ui.login_account') }}</h2>

    <form action="{{ route('login.store') }}"
          method="POST" class="mt-4">
        @csrf

        <div class="mb-3">
            <label class="form-label">
                {{ __('ui.email') }}
            </label>

            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control">

            @error('email')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">
                {{ __('ui.password') }}
            </label>

            <input type="password"
                   name="password"
                   class="form-control">

            @error('password')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <button type="submit"
                class="btn btn-success">
            {{ __('ui.login_account') }}
        </button>

        <a href="{{ route('register') }}"
           class="btn btn-secondary">
            {{ __('ui.register_account') }}
        </a>
    </form>
@endsection
