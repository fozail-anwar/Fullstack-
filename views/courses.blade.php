
@extends('layout')

@section('title', 'Manage Courses | StudyHub')

@section('content')

<main class="form-container">

    <h2>
        {{ $isEditing ? 'Edit Course' : 'Add Course' }}
    </h2>

    <!-- Display validation errors -->

    @if($errors)

        <ul class="errors">

            @foreach($errors as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    @endif

    <!-- Course Form -->

    <form method="post">

        <!-- Course Name -->

        <p>

            <label for="course_name">
                Course Name
            </label>

            <br>

            <input
                type="text"
                id="course_name"
                name="course_name"
                maxlength="100"
                value="{{ $courseName }}"
                required
            >

        </p>

        <!-- Description -->

        <p>

            <label for="description">
                Description
            </label>

            <br>

            <textarea
                id="description"
                name="description"
                rows="4"
                required
            >{{ $description }}</textarea>

        </p>

        <!-- Course Level -->

        <p>

            <label for="course_level">
                Course Level
            </label>

            <br>

            <select
                id="course_level"
                name="course_level"
                required
            >

                <option value="">
                    -- Choose Course Level --
                </option>

                @foreach($levels as $level)

                    <option
                        value="{{ $level }}"
                        @if($courseLevel === $level)
                            selected
                        @endif
                    >
                        {{ $level }}
                    </option>

                @endforeach

            </select>

        </p>

        <!-- Duration -->

        <p>

            <label for="duration_weeks">
                Duration (Weeks)
            </label>

            <br>

            <input
                type="number"
                id="duration_weeks"
                name="duration_weeks"
                min="1"
                value="{{ $durationWeeks }}"
                required
            >

        </p>

        <!-- Submit Button -->

        <button type="submit">

            {{ $isEditing ? 'Save Changes' : 'Add Course' }}

        </button>

        @if($isEditing)

            <a href="courses.php">Cancel</a>

        @endif

    </form>

    <!-- Existing Courses -->

    <h2 class="course-heading">
        Existing Courses
    </h2>

    <table class="course-table">

        <thead>

            <tr>

                <th>ID</th>
                <th>Course Name</th>
                <th>Description</th>
                <th>Level</th>
                <th>Duration</th>
                <th>Action</th>

            </tr>

        </thead>

        <tbody>

            @forelse($courses as $c)

                <tr>

                    <td>
                        {{ $c['CourseID'] }}
                    </td>

                    <td>
                        {{ $c['CourseName'] }}
                    </td>

                    <td>
                        {{ $c['Description'] ?? '' }}
                    </td>

                    <td>
                        {{ $c['CourseLevel'] ?? '' }}
                    </td>

                    <td>

                        @if($c['DurationWeeks'] !== null)

                            {{ (int)$c['DurationWeeks'] }}

                            {{ (int)$c['DurationWeeks'] === 1 ? 'week' : 'weeks' }}

                        @else

                            Not specified

                        @endif

                    </td>

                    <td>

                        <a href="courses.php?id={{ $c['CourseID'] }}">
                            Edit
                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6">
                        No courses found.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</main>

@endsection
