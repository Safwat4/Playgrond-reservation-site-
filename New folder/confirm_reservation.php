<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "playground";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user inputs from the form
$user_Id = $_POST['user_Id'];
$selected_date = $_POST['selected_date'];
$selected_hours = isset($_POST['selected_hours']) ? $_POST['selected_hours'] : [];

// Loop through the selected hours
foreach ($selected_hours as $selected_hour){

// Update the status of the selected hour to unavailable
$sql_update_status = "UPDATE reservation SET is_available = 0 WHERE reservation_id = '$selected_hour'";
$conn->query($sql_update_status);

// Insert a record into the user_reserve table
$sql_insert_user_reserve = "INSERT INTO user_reserve (user_Id, reservation_id) VALUES ('$user_Id', '$selected_hour')";
$conn->query($sql_insert_user_reserve);
}
echo "<p>Reservation successful! Thank you.</p>";


// Close the database connection
$conn->close();
?>
