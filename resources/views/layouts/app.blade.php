<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ __('ui.system_name') }}</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">
                {{ __('ui.system_name') }}
            </a>

            @auth
                <span class="text-white">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="btn btn-outline-light">
                        {{ __('ui.logout') }}
                    </button>
                </form>
            @else
                <div>
                    <a href="{{ route('login') }}"
                       class="btn btn-outline-light me-2">
                        {{ __('ui.login_account') }}
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-outline-light">
                        {{ __('ui.register_account') }}
                    </a>
                </div>
            @endauth
        </div>
    </nav>

    <div class="container mt-5">
        @yield('content')
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
