<?php
// Session validation
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get trainee ID from URL
$trainee_id = $_GET['id'];

// Include database connection
require_once '../backend/db.php';

// Query to get trainee details
$query = "SELECT * FROM trainees WHERE id = '$trainee_id'";
$result = mysqli_query($conn, $query);
$trainee = mysqli_fetch_assoc($result);

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Trainee</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-emerald-600 mb-4">Edit Trainee</h2>
        <form id="edit-trainee-form">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text" id="name" name="name" class="block w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" value="<?php echo $trainee['name']; ?>">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" class="block w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" value="<?php echo $trainee['email']; ?>">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">Phone</label>
                <input type="text" id="phone" name="phone" class="block w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" value="<?php echo $trainee['phone']; ?>">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-teal-500 text-white font-bold py-2 px-4 rounded-lg">Update Trainee</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch existing record details via GET
            // $.ajax({
            //     type: 'GET',
            //     url: '../backend/trainees.php?id=<?php echo $trainee_id; ?>',
            //     success: function(data) {
            //         var trainee = JSON.parse(data);
            //         $('#name').val(trainee.name);
            //         $('#email').val(trainee.email);
            //         $('#phone').val(trainee.phone);
            //     }
            // });

            // Submit form using AJAX PUT request
            $('#edit-trainee-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/trainees.php',
                    data: formData,
                    success: function(data) {
                        window.location.href = 'list_trainees.php';
                    }
                });
            });
        });
    </script>
</body>
</html>