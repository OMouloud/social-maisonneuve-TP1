<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />

    <title>Social-maisonneuve</title>
</head>

<body>
    @if (session('success'))
        <div id="flash-message" class="flash-message">
            {{ session('success') }}
        </div>
    @endif

    <nav>
        <div class="nav-left">

            <img src="{{ asset('assets/images/social.png') }}" class="logo" />
            <span class="nav-span">Social-maisonneuve</span>

        </div>
        <div class="nav-right">
            <div class="search-box">
                <img src="{{ asset('assets/images/search.png') }}" />
                <form action="{{ route('welcome') }}" method="GET">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search" />
                </form>
            </div>
            {{-- <div class="nav-user-icon online">
                <img src="{{ asset('assets/images/profile-pic.png') }}" />
            </div> --}}
            <a href="{{ route('student.create') }}" class="signin">Sign in</a>
            <a href="{{ route('student.create') }}" class="signup">Sign Up</a>

        </div>
    </nav>

    @yield('content')
    <footer class="mt-auto py-3 bg-dark text-white">
        <div class="max-w-4xl mx-auto text-center">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.
        </div>
    </footer>
</body>
<script src="{{ asset('assets/js/app.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
</script>

</html>
