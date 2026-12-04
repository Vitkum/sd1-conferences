@extends('layouts.app')

@section('content')
    <h1>{{ __('ui.home_title') }}</h1>

    <p>{{ __('ui.student') }}: Matas Vitkus</p>
    <p>{{ __('ui.group') }}: PIT-23-I-NT</p>

    @auth
        <h3 class="mt-4">{{ __('ui.choose_role') }}</h3>

        <div class="list-group mt-3">

            @if(auth()->user()->roles()->where('name', 'client')->exists())
                <a href="{{ route('client.index') }}"
                   class="list-group-item list-group-item-action">
                    {{ __('ui.client') }}
                </a>
            @endif

            @if(auth()->user()->roles()->where('name', 'employee')->exists())
                <a href="{{ route('employee.index') }}"
                   class="list-group-item list-group-item-action">
                    {{ __('ui.employee') }}
                </a>
            @endif

            @if(auth()->user()->roles()->where('name', 'admin')->exists())
                <a href="{{ route('admin.index') }}"
                   class="list-group-item list-group-item-action">
                    {{ __('ui.admin') }}
                </a>
            @endif

        </div>
    @else
        <p class="mt-4">{{ __('ui.login_message') }}</p>

        <a href="{{ route('login') }}" class="btn btn-primary">
            {{ __('ui.login_account') }}
        </a>

        <a href="{{ route('register') }}" class="btn btn-success">
            {{ __('ui.register_account') }}
        </a>
    @endauth
@endsection
