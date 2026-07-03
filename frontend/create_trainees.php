<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Module slug
$mod_slug = 'trainees';

// Page title
$page_title = 'Create Trainee';

// Include header
include 'header.php';
?>

<!-- Content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
    <div class="flex justify-center">
        <div class="w-full xl:w-4/5 p-8 mt-4 mb-16 bg-white rounded-lg shadow-lg">
            <h1 class="text-3xl text-emerald-600 font-bold mb-4">Create Trainee</h1>
            <form id="create-trainee-form">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" id="name" name="name" class="block mt-1 w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" class="block mt-1 w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required>
                </div>
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                    <input type="text" id="phone" name="phone" class="block mt-1 w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required>
                </div>
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                    <textarea id="address" name="address" class="block mt-1 w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
                </div>
                <div class="mb-4">
                    <label for="course" class="block text-sm font-medium text-gray-700">Course</label>
                    <select id="course" name="course" class="block mt-1 w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required>
                        <option value="">Select Course</option>
                        <option value="Course 1">Course 1</option>
                        <option value="Course 2">Course 2</option>
                        <option value="Course 3">Course 3</option>
                    </select>
                </div>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">Create Trainee</button>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
    $(document).ready(function() {
        $('#create-trainee-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/trainees.php',
                data: $(this).serialize(),
                success: function(data) {
                    window.location.href = 'list_trainees.php';
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>