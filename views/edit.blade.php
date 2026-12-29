
@extends('layout')

@section('title', 'Edit Resource | StudyHub')

@section('content')

<main class="form-container">

    <h2>Edit Resource</h2>

    @if($errors)

        <ul class="errors">

            @foreach($errors as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    @endif

    <form method="post" enctype="multipart/form-data">

        <p>
            <label for="title">Title</label><br>

            <input
                type="text"
                id="title"
                name="title"
                maxlength="150"
                value="{{ $title }}"
                required
            >
        </p>

        <p>
            <label for="description">Description</label><br>

            <textarea
                id="description"
                name="description"
                rows="4"
            >{{ $description }}</textarea>
        </p>

        <p>
            <label for="course_id">Course</label><br>

            <select id="course_id" name="course_id" required>

                <option value="">
                    -- Choose a course --
                </option>

                @foreach($courses as $c)

                    <option
                        value="{{ $c['CourseID'] }}"
                        @if((int)$c['CourseID'] === (int)$courseId)
                            selected
                        @endif
                    >
                        {{ $c['CourseName'] }}
                    </option>

                @endforeach

            </select>

            <a href="courses.php">Add or Edit Course</a>

        </p>

        <!-- Current Image -->

        <p>
            <strong>Current Image:</strong><br>

            <img
                src="{{ $imagePath }}"
                alt="Current Image"
                width="150"
            >
        </p>

        <p>
            <label for="file">
                Upload New Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>
            <br>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >
        </p>

        <button type="submit">
            Save Changes
        </button>

        <a href="index.php">Cancel</a>

    </form>

</main>

@endsection
