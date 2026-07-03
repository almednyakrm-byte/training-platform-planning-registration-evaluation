**edit_trainers.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get trainer ID from URL
$id = $_GET['id'];

// Fetch existing trainer details via AJAX
$trainer = json_decode(file_get_contents('../backend/trainers.php?id=' . $id), true);

// Check if trainer exists
if (empty($trainer)) {
    echo 'Trainer not found!';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit Trainer';
$mod_slug = 'trainers';

// Include header and navigation
include '../includes/header.php';
include '../includes/navigation.php';
?>

<!-- Edit Trainer Form -->
<div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4"><?= $page_title ?></h2>
    <form id="edit-trainer-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500" value="<?= $trainer['name'] ?>">
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" id="email" name="email" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500" value="<?= $trainer['email'] ?>">
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
            <input type="tel" id="phone" name="phone" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500" value="<?= $trainer['phone'] ?>">
        </div>
        <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-emerald-600 border border-emerald-600 rounded-md hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">Save Changes</button>
    </form>
</div>

<!-- Include footer -->
<?php include '../includes/footer.php'; ?>

<script>
    // Fetch existing trainer details via AJAX
    fetch('../backend/trainers.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone;
        })
        .catch(error => console.error(error));

    // Handle form submission via AJAX
    document.getElementById('edit-trainer-form').addEventListener('submit', event => {
        event.preventDefault();
        const formData = new FormData(event.target);
        fetch('../backend/trainers.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_trainers.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>


**trainers.php (backend)**

<?php
// Check if trainer ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'Trainer ID not set'));
    exit;
}

// Get trainer ID
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    echo json_encode(array('error' => 'Connection failed'));
    exit;
}

// Query trainer details
$stmt = $conn->prepare("SELECT * FROM trainers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch trainer details
$trainer = $result->fetch_assoc();

// Close connection
$conn->close();

// Output trainer details
echo json_encode($trainer);
?>


**trainers.php (backend) - PUT request handler**

<?php
// Check if trainer ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'Trainer ID not set'));
    exit;
}

// Get trainer ID
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    echo json_encode(array('error' => 'Connection failed'));
    exit;
}

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// Update trainer details
$stmt = $conn->prepare("UPDATE trainers SET name = ?, email = ?, phone = ? WHERE id = ?");
$stmt->bind_param("sssi", $name, $email, $phone, $id);
$stmt->execute();

// Check if update was successful
if ($stmt->affected_rows > 0) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('error' => 'Update failed'));
}

// Close connection
$conn->close();
?>