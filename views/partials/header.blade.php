
<header>
    <h1>StudyHub</h1>
    <p>Student Learning Resource Platform</p>

    @if($isLoggedIn)
        <p>Welcome, {{ $username }}</p>
    @endif
</header>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="index.php#media">Media</a></li>
        <li><a href="index.php#announcements">Announcements</a></li>

        @if($isLoggedIn)

            <li><a href="add.php">Add Resource</a></li>
            <li><a href="courses.php">Manage Courses</a></li>
            <li><a href="logout.php">Logout</a></li>

        @else

            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>

        @endif
    </ul>
</nav>
