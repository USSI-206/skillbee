<?php
// Connect to your database
$conn = mysqli_connect("localhost", "root", "", "skillbee"); // Replace with your DB credentials

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle search
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
    $search = mysqli_real_escape_string($conn, $_POST['query']);

    $result = mysqli_query($conn, "SELECT id, name FROM services WHERE name LIKE '%$search%' LIMIT 10");

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="suggestion-item" data-id="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</div>';
        }
    } else {
        echo '<div class="suggestion-item">No matching services found</div>';
    }
}
?>
