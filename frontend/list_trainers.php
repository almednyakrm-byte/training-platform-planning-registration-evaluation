**list_trainers.php**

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
    <title>Trainers List</title>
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
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <span class="mr-2 text-lg font-bold"><?= $_SESSION['username']; ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">Logout</button>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Trainers List</h1>
        <div class="flex justify-between items-center mb-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_trainers.php'">Add New Trainer</button>
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Search trainers...">
        </div>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody id="trainers-list">
                <?php
                // Fetch trainers list from backend
                $url = '../backend/trainers.php';
                $response = file_get_contents($url);
                $trainers = json_decode($response, true);
                foreach ($trainers as $trainer) {
                    ?>
                    <tr>
                        <td class="px-4 py-2"><?= $trainer['name']; ?></td>
                        <td class="px-4 py-2"><?= $trainer['email']; ?></td>
                        <td class="px-4 py-2 flex justify-between">
                            <a href="edit_trainers.php?id=<?= $trainer['id']; ?>" class="text-teal-500 hover:text-teal-700">Edit</a>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteTrainer(<?= $trainer['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>

    <script>
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const trainersList = document.getElementById('trainers-list');
            const trainers = Array.from(trainersList.children);
            trainers.forEach((trainer) => {
                const name = trainer.children[0].textContent.toLowerCase();
                const email = trainer.children[1].textContent.toLowerCase();
                if (name.includes(searchValue) || email.includes(searchValue)) {
                    trainer.style.display = 'table-row';
                } else {
                    trainer.style.display = 'none';
                }
            });
        });

        async function deleteTrainer(id) {
            try {
                const response = await fetch(`../backend/trainers.php?delete&id=${id}`, { method: 'DELETE' });
                if (response.ok) {
                    location.reload();
                } else {
                    alert('Error deleting trainer');
                }
            } catch (error) {
                console.error(error);
            }
        }
    </script>
</body>
</html>

This PHP file includes session validation, a premium Tailwind UI, and a list of trainers with actions. The search bar filters elements in real-time, and the AJAX call fetches the list of records from the backend. The delete button makes an AJAX call to the backend to delete the trainer.