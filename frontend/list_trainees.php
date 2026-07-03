**list_trainees.php**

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
    <title>Trainees Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 { color: #008E73; }
        .teal-500 { color: #0097A7; }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <p class="mr-2">Welcome, <?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Trainees Management</h1>
        <div class="flex justify-between mb-4">
            <a href="create_trainees.php" class="bg-emerald-600 hover:bg-emerald-800 text-white font-bold py-2 px-4 rounded">Add New Item</a>
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="Search...">
        </div>
        <table class="w-full table-auto border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="trainees-list">
                <?php
                // Fetch trainees list from backend
                $trainees = json_decode(file_get_contents('../backend/trainees.php'), true);
                foreach ($trainees as $trainee) {
                    ?>
                    <tr>
                        <td class="px-4 py-2"><?= $trainee['name'] ?></td>
                        <td class="px-4 py-2"><?= $trainee['email'] ?></td>
                        <td class="px-4 py-2 flex justify-between">
                            <a href="edit_trainees.php?id=<?= $trainee['id'] ?>" class="text-teal-500 hover:text-teal-800">Edit</a>
                            <button class="text-red-600 hover:text-red-800" onclick="deleteTrainee(<?= $trainee['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const traineesList = document.getElementById('trainees-list');
        searchInput.addEventListener('input', () => {
            const searchQuery = searchInput.value.toLowerCase();
            const trainees = document.querySelectorAll('#trainees-list tr');
            trainees.forEach((trainee) => {
                const name = trainee.cells[0].textContent.toLowerCase();
                const email = trainee.cells[1].textContent.toLowerCase();
                if (name.includes(searchQuery) || email.includes(searchQuery)) {
                    trainee.style.display = 'table-row';
                } else {
                    trainee.style.display = 'none';
                }
            });
        });

        // Delete trainee via AJAX
        function deleteTrainee(id) {
            fetch('../backend/trainees.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting trainee');
                }
            })
            .catch((error) => console.error(error));
        }
    </script>
</body>
</html>

**trainees.php** (backend)

<?php
// Fetch trainees list from database
$trainees = array();
// Replace with your database query
$trainees = array(
    array('id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'),
    array('id' => 2, 'name' => 'Jane Doe', 'email' => 'jane@example.com'),
    // ...
);
echo json_encode($trainees);
?>

Note: This code assumes you have a `trainees.php` file in the `../backend` directory that returns a JSON-encoded list of trainees. You'll need to replace the `trainees.php` file with your actual backend code.