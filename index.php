
<?php

require_once "session_config.php";
require_once "connect.php";
require_once "blade.php";
require_once "functions.php";

// Search and filter
$q = trim($_GET['q'] ?? '');
$courseId = (int) ($_GET['course_id'] ?? 0);

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(r.ResourceTitle LIKE :title
                 OR r.Description LIKE :description)';

    $params['title'] = '%' . $q . '%';
    $params['description'] = '%' . $q . '%';
}

if ($courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSQL = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

// Pagination
$perPage = 4;
$page = max(1, (int) ($_GET['page'] ?? 1));

$count = $pdo->prepare(
    'SELECT COUNT(*)
     FROM SH_Resources r
     INNER JOIN SH_Courses c
     ON r.CourseID = c.CourseID' . $whereSQL
);

$count->execute($params);

$totalResources = (int) $count->fetchColumn();

$totalPages = max(
    1,
    (int) ceil($totalResources / $perPage)
);

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Retrieve resources
$stmt = $pdo->prepare(
    'SELECT r.ResourceID,
            r.ResourceTitle,
            r.Description,
            r.ThumbnailFile,
            c.CourseName
     FROM SH_Resources r
     INNER JOIN SH_Courses c
     ON r.CourseID = c.CourseID'
     . $whereSQL .
    ' ORDER BY r.ResourceID DESC
      LIMIT :limit OFFSET :offset'
);

foreach ($params as $key => $value) {
    $stmt->bindValue(
        ':' . $key,
        $value,
        is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

// Prepare resource images
foreach ($resources as &$resource) {

    $thumbnail = basename(
        $resource['ThumbnailFile'] ?? ''
    );

    $resource['imagePath'] = 'learning-resources.webp';

    if (
        $thumbnail !== '' &&
        is_file(__DIR__ . '/uploads/' . $thumbnail)
    ) {
        $resource['imagePath'] =
            'uploads/' . rawurlencode($thumbnail);
    }
}

unset($resource);

// Retrieve courses for filter
$courses = $pdo->query(
    'SELECT CourseID, CourseName
     FROM SH_Courses
     ORDER BY CourseName'
)->fetchAll();

// Send data to Blade
echo $blade->run('index', [
    'resources' => $resources,
    'courses' => $courses,
    'q' => $q,
    'courseId' => $courseId,
    'page' => $page,
    'totalPages' => $totalPages,
    'totalResources' => $totalResources
]);
