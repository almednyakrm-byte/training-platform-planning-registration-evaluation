**edit_courses.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get course ID from URL
$id = $_GET['id'];

// Fetch course details via GET request
$course = json_decode(file_get_contents('../backend/courses.php?id=' . $id), true);

// Check if course exists
if (empty($course)) {
    echo 'Course not found';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit Course';
$mod_slug = 'courses';

// Include header and navigation
include 'header.php';
?>

<!-- Edit Course Form -->
<div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4"><?= $page_title ?></h2>
    <form id="edit-course-form" class="space-y-4">
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
            <input type="text" id="title" name="title" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500" value="<?= $course['title'] ?>">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500"><?= $course['description'] ?></textarea>
        </div>
        <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-emerald-600 border border-emerald-600 rounded-md hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">Update Course</button>
    </form>
</div>

<!-- JavaScript to populate form fields and handle form submission -->
<script>
    // Populate form fields
    const course = <?= json_encode($course) ?>;
    document.getElementById('title').value = course.title;
    document.getElementById('description').value = course.description;

    // Handle form submission
    document.getElementById('edit-course-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        fetch('../backend/courses.php', {
            method: 'PUT',
            body: formData,
        })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                window.location.href = 'list_' + '<?= $mod_slug ?>' + '.php';
            } else {
                console.error(data.error);
            }
        })
        .catch((error) => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**courses.php (backend)**

<?php
// Check if course ID is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo 'Invalid course ID';
    exit;
}

// Get course ID
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('your_host', 'your_username', 'your_password', 'your_database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get course details
$query = "SELECT * FROM courses WHERE id = '$id'";
$result = $conn->query($query);

// Check if course exists
if ($result->num_rows > 0) {
    $course = $result->fetch_assoc();
    echo json_encode($course);
} else {
    http_response_code(404);
    echo 'Course not found';
}

// Close database connection
$conn->close();
?>


**courses.php (PUT request)**

<?php
// Check if course ID is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo 'Invalid course ID';
    exit;
}

// Get course ID
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('your_host', 'your_username', 'your_password', 'your_database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get course data from form
$title = $_POST['title'];
$description = $_POST['description'];

// Update course
$query = "UPDATE courses SET title = '$title', description = '$description' WHERE id = '$id'";
$conn->query($query);

// Check if update was successful
if ($conn->affected_rows > 0) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to update course']);
}

// Close database connection
$conn->close();
?>