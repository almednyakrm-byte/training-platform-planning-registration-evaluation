**list_courses.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <header class="bg-white shadow-md p-4 mb-4">
            <nav class="flex justify-between">
                <a href="index.php" class="text-emerald-600 hover:text-teal-500">Back to Index</a>
                <div class="flex items-center">
                    <span class="text-emerald-600 mr-2">Welcome, <?= $_SESSION['username'] ?></span>
                    <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">Logout</button>
                </div>
            </nav>
        </header>
        <div class="bg-white shadow-md p-4 mb-4">
            <h2 class="text-emerald-600 font-bold mb-2">Courses</h2>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_courses.php'">Add New Item</button>
            <div class="flex justify-between mt-4">
                <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Search...">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchCourses()">Search</button>
            </div>
            <table class="w-full mt-4">
                <thead>
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="courses-list">
                    <?php
                    // Fetch courses list from backend
                    $courses = json_decode(file_get_contents('../backend/courses.php'), true);
                    foreach ($courses as $course) {
                        ?>
                        <tr>
                            <td class="px-4 py-2"><?= $course['id'] ?></td>
                            <td class="px-4 py-2"><?= $course['name'] ?></td>
                            <td class="px-4 py-2">
                                <a href="edit_courses.php?id=<?= $course['id'] ?>" class="text-emerald-600 hover:text-teal-500">Edit</a>
                                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="deleteCourse(<?= $course['id'] ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function searchCourses() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/courses.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        const coursesList = document.getElementById('courses-list');
                        coursesList.innerHTML = '';
                        data.forEach(course => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${course.id}</td>
                                <td class="px-4 py-2">${course.name}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_courses.php?id=${course.id}" class="text-emerald-600 hover:text-teal-500">Edit</a>
                                    <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="deleteCourse(${course.id})">Delete</button>
                                </td>
                            `;
                            coursesList.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/courses.php')
                    .then(response => response.json())
                    .then(data => {
                        const coursesList = document.getElementById('courses-list');
                        coursesList.innerHTML = '';
                        data.forEach(course => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${course.id}</td>
                                <td class="px-4 py-2">${course.name}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_courses.php?id=${course.id}" class="text-emerald-600 hover:text-teal-500">Edit</a>
                                    <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="deleteCourse(${course.id})">Delete</button>
                                </td>
                            `;
                            coursesList.appendChild(row);
                        });
                    });
            }
        }

        function deleteCourse(id) {
            if (confirm('Are you sure you want to delete this course?')) {
                fetch('../backend/courses.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Course deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting course!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

This code includes:

1. Session validation to ensure the user is logged in.
2. A premium Tailwind UI layout with a custom color palette.
3. A table displaying the list of courses with actions to edit and delete.
4. A search bar that filters the courses list in real-time.
5. AJAX requests to fetch the courses list from the backend and delete a course.
6. A confirmation dialog to delete a course.

Note: This code assumes that the backend API is implemented and returns the courses list in JSON format. The `courses.php` file should be modified to handle the GET and DELETE requests.