
@extends('layout')

@section('title', 'Register | StudyHub')

@section('content')

<main class="form-container">

    <h2>Create Account</h2>

    @if($error)

        <p class="errors">
            {{ $error }}
        </p>

    @endif

    <form method="post" action="register.php">

        <p>
            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter username"
                maxlength="50"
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
                autocomplete="new-password"
                required
            >
        </p>

        <p>
            <button type="submit">Register</button>
        </p>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </form>

</main>

@endsection
