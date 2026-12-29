
@extends('layout')

@section('title', 'Login | StudyHub')

@section('content')

<main class="form-container">

    <h2>Login</h2>

    @if($error)

        <p class="errors">
            {{ $error }}
        </p>

    @endif

    <form method="post" action="login.php">

        <p>
            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter username"
                value="{{ $username }}"
                autocomplete="username"
                required
            >
        </p>

        <p>
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter password"
                autocomplete="current-password"
                required
            >
        </p>

        <p>
            <button type="submit">Login</button>
        </p>

        <p>
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </form>

</main>

@endsection
