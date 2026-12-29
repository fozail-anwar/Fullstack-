
@extends('layout')

@section('title', 'Delete Resource | StudyHub')

@section('content')

<main class="form-container">

    <h2>Delete Resource</h2>

    @if($error)

        <p class="errors">
            {{ $error }}
        </p>

    @endif

    <p>
        Are you sure you want to delete
        <strong>{{ $resource['ResourceTitle'] }}</strong>?
    </p>

    <p>
        This action cannot be undone.
    </p>

    <form method="post" action="delete.php?id={{ $id }}">

        <button
            type="submit"
            style="background-color: #dc2626; color: white;"
        >
            Yes, Delete
        </button>

        <a href="index.php">
            Cancel
        </a>

    </form>

</main>

@endsection
