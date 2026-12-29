
<article class="card">

    <img
        src="{{ $resource['imagePath'] }}"
        alt="{{ $resource['ResourceTitle'] }}"
    >

    <h3>
        {{ $resource['ResourceTitle'] }}
    </h3>

    <p>
        {{ $resource['Description'] ?? '' }}
    </p>

    <p>
        <strong>Course:</strong>
        {{ $resource['CourseName'] }}
    </p>

    @if($isLoggedIn)

        <p>
            <a href="edit.php?id={{ $resource['ResourceID'] }}">
                Edit
            </a>

            <a href="delete.php?id={{ $resource['ResourceID'] }}">
                Delete
            </a>
        </p>

    @endif

</article>
