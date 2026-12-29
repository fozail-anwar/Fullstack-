
@extends('layout')

@section('title', 'StudyHub')

@section('content')

<main class="container">

    <div class="content">

        <section id="courses">

            <h2>Popular Courses</h2>

            <!-- Search and Filter -->

            <form method="get" action="index.php">

                <p>
                    <label>Search Resources</label>

                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Search resources..."
                    >
                </p>

                <p>
                    <label>Filter by Course</label>

                    <select name="course_id">

                        <option value="0">
                            All Courses
                        </option>

                        @foreach($courses as $course)

                            <option
                                value="{{ $course['CourseID'] }}"
                                @if($courseId == $course['CourseID'])
                                    selected
                                @endif
                            >
                                {{ $course['CourseName'] }}
                            </option>

                        @endforeach

                    </select>
                </p>

                <button type="submit">Search</button>

                <a href="index.php">Reset</a>

            </form>

            <!-- Resource Cards -->

            <div class="cards">

                @forelse($resources as $resource)

                    @include('partials.resource-card', [
                        'resource' => $resource
                    ])

                @empty

                    <p>No resources match your search.</p>

                @endforelse

            </div>

            <!-- Pagination -->

            @if($totalPages > 1)

                <div class="pagination">

                    @if($page > 1)

                        <a href="?page={{ $page - 1 }}&q={{ urlencode($q) }}&course_id={{ $courseId }}#courses">
                            Previous
                        </a>

                    @endif

                    @for($i = 1; $i <= $totalPages; $i++)

                        <a
                            href="?page={{ $i }}&q={{ urlencode($q) }}&course_id={{ $courseId }}#courses"
                            class="{{ $i === $page ? 'active' : '' }}"
                        >
                            {{ $i }}
                        </a>

                    @endfor

                    @if($page < $totalPages)

                        <a href="?page={{ $page + 1 }}&q={{ urlencode($q) }}&course_id={{ $courseId }}#courses">
                            Next
                        </a>

                    @endif

                </div>

            @endif

            <p class="page-info">

                Page {{ $page }} of {{ $totalPages }}

                | Total Resources: {{ $totalResources }}

            </p>

        </section>

        <!-- Learning Resources -->

        <section id="resources">

            <h2>Learning Resources</h2>

            <figure>

                <img
                    src="learning-resources.png"
                    alt="Digital Learning Resources"
                >

                <figcaption>
                    Students using digital learning resources.
                </figcaption>

            </figure>

            <p>
                StudyHub provides learning materials, notes,
                tutorials and practice exercises for students.
            </p>

            <ul>
                <li>Lecture Notes</li>
                <li>Video Tutorials</li>
                <li>Practice Questions</li>
                <li>E-books</li>
            </ul>

        </section>

        <!-- Learning Media -->

        <section id="media">

            <h2>Learning Media</h2>

            <video controls preload="metadata">

                <source
                    src="video-1.mp4"
                    type="video/mp4"
                >

                Your browser does not support video.

            </video>

            <br><br>

            <audio controls preload="metadata">

                <source
                    src="audio-1.mp3"
                    type="audio/mpeg"
                >

                Your browser does not support audio.

            </audio>

        </section>

    </div>

    <!-- Sidebar -->

    <aside id="announcements">

        <h2>Announcements</h2>

        <p>
            Workshop submission due this week.
        </p>

        <h3>Study Tips</h3>

        <ol>
            <li>Revise daily</li>
            <li>Practice coding</li>
            <li>Take short notes</li>
        </ol>

    </aside>

</main>

@endsection
