<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة التدريب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-emerald-600">
        <h1 class="text-3xl text-white">منصة إدارة التدريب</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="container mx-auto p-4">
        <div class="glassmorphism p-4">
            <h2 class="text-2xl text-white">مرحباً بكم في منصة إدارة التدريب</h2>
        </div>
        <div class="glassmorphism p-4 mt-4">
            <h2 class="text-2xl text-white">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg text-gray-600">عدد المدربين</h3>
                    <p id="trainers-count" class="text-3xl text-gray-900"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg text-gray-600">عدد المتدربين</h3>
                    <p id="trainees-count" class="text-3xl text-gray-900"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg text-gray-600">عدد الدورات</h3>
                    <p id="courses-count" class="text-3xl text-gray-900"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism p-4 mt-4">
            <h2 class="text-2xl text-white">روابط سريعة</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
                <a href="trainers.php" class="bg-white rounded-lg shadow-md p-4 hover:bg-gray-100">
                    <h3 class="text-lg text-gray-600">إدارة المدربين</h3>
                </a>
                <a href="trainees.php" class="bg-white rounded-lg shadow-md p-4 hover:bg-gray-100">
                    <h3 class="text-lg text-gray-600">إدارة المتدربين</h3>
                </a>
                <a href="courses.php" class="bg-white rounded-lg shadow-md p-4 hover:bg-gray-100">
                    <h3 class="text-lg text-gray-600">إدارة الدورات</h3>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        axios.get('/api/trainers-count')
            .then(response => {
                document.getElementById('trainers-count').innerText = response.data;
            })
            .catch(error => {
                console.error(error);
            });

        axios.get('/api/trainees-count')
            .then(response => {
                document.getElementById('trainees-count').innerText = response.data;
            })
            .catch(error => {
                console.error(error);
            });

        axios.get('/api/courses-count')
            .then(response => {
                document.getElementById('courses-count').innerText = response.data;
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>


This code assumes you have a backend API set up to handle the requests for the stats. The API should return the counts of trainers, trainees, and courses in the response.

You will also need to create a `logout.php` file to handle the logout functionality.

You can customize the design and layout as per your requirements.

Please note that this is a basic implementation and you should consider implementing proper error handling and security measures in your production environment.