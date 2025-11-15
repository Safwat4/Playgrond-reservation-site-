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
$selected_date = $_POST['selected_date'];
$name = $_POST['name'];
$phone = $_POST['phone'];

// Check if the user already exists in the database
$sql_check_user = "SELECT user_Id FROM users WHERE user_name = '$name' AND user_phone = '$phone'";
$result_check_user = $conn->query($sql_check_user);

if ($result_check_user->num_rows == 0) {
    // If the user does not exist, insert them into the users table
    $sql_insert_user = "INSERT INTO users (user_name, user_phone) VALUES ('$name', '$phone')";
    $conn->query($sql_insert_user);

    // Get the generated user_Id
    $user_Id = $conn->insert_id;
} else {
    // If the user already exists, retrieve their user_Id
    $row = $result_check_user->fetch_assoc();
    $user_Id = $row['user_Id'];
}

// Fetch available hours for the selected date and format the time
$sql_available_hours = "SELECT reservation_id, DATE_FORMAT(time, '%h:%i %p') AS formatted_time FROM reservation WHERE date = '$selected_date' AND is_available = 1";
$result_available_hours = $conn->query($sql_available_hours);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Form</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <style>
        /* Style for the container of available hours */
        form {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 0 auto;
        }

        /* Style for each individual hour label */
        label {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            background-color: #609b65;
            width: 300px;
            height: 40px;
            border-radius: 25px;

        }

        /* Style for the checkbox */
        input[type="checkbox"] {
            margin-right: 90px;

        }
    </style>
</head>

<body>
    <?php
    if ($result_available_hours->num_rows > 0) {
        echo "<h3>Available Hours for $selected_date:</h3>";
        echo "<form action='confirm_reservation.php' method='post'>";
        while ($row = $result_available_hours->fetch_assoc()) {
            $reserve_Id = $row['reservation_id'];
            $formatted_time = $row['formatted_time'];
            echo "<label>";
            echo "<input type='checkbox' name='selected_hours[]' value='$reserve_Id'>";
            echo " $formatted_time";
            echo "</label><br>";
        }
        echo "<input type='hidden' name='user_Id' value='$user_Id'>";
        echo "<input type='hidden' name='selected_date' value='$selected_date'>";
        echo "<input id='hamoksha' type='submit' value='Reserve'>";
        echo "</form>";
    } else {
        echo "<p>No available hours for $selected_date.</p>";
    }


    // Close the database connection
    $conn->close();
    ?>
    <script>
        let sweet_alert = document.getElementById("hamoksha");
        sweet_alert.onclick = function() {
            // Example using SweetAlert to show a basic alert
            Swal.fire('Hello, this is a SweetAlert!');
        }
    </script>
</body>


</html>