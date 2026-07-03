**create_courses.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="flex flex-col items-center mb-4">
        <h1 class="text-3xl font-bold text-emerald-600 mb-2">Create New Course</h1>
        <p class="text-gray-600">Fill in the form below to create a new course.</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8">
        <form id="create-course-form">
            <div class="mb-4">
                <label for="course_name" class="block text-gray-600 text-sm font-bold mb-2">Course Name:</label>
                <input type="text" id="course_name" name="course_name" class="block w-full p-2 pl-10 text-sm text-gray-600 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" placeholder="Enter course name">
            </div>

            <div class="mb-4">
                <label for="course_description" class="block text-gray-600 text-sm font-bold mb-2">Course Description:</label>
                <textarea id="course_description" name="course_description" class="block w-full p-2 pl-10 text-sm text-gray-600 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" placeholder="Enter course description"></textarea>
            </div>

            <div class="mb-4">
                <label for="course_price" class="block text-gray-600 text-sm font-bold mb-2">Course Price:</label>
                <input type="number" id="course_price" name="course_price" class="block w-full p-2 pl-10 text-sm text-gray-600 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" placeholder="Enter course price">
            </div>

            <div class="mb-4">
                <label for="course_duration" class="block text-gray-600 text-sm font-bold mb-2">Course Duration:</label>
                <input type="text" id="course_duration" name="course_duration" class="block w-full p-2 pl-10 text-sm text-gray-600 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" placeholder="Enter course duration">
            </div>

            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">Create Course</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-course-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/courses.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_courses.php';
                    } else {
                        alert('Error creating course. Please try again.');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**courses.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['course_name']) && isset($_POST['course_description']) && isset($_POST['course_price']) && isset($_POST['course_duration'])) {
    // Insert data into database
    $course_name = $_POST['course_name'];
    $course_description = $_POST['course_description'];
    $course_price = $_POST['course_price'];
    $course_duration = $_POST['course_duration'];

    $query = "INSERT INTO courses (course_name, course_description, course_price, course_duration) VALUES ('$course_name', '$course_description', '$course_price', '$course_duration')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error creating course. Please try again.';
    }
}
?>


Note: This code assumes you have a `db.php` file that establishes a connection to your database, and a `header.php`, `navigation.php`, and `footer.php` files that include the HTML header, navigation, and footer, respectively. You will need to modify the code to fit your specific database schema and file structure.