<?php
require 'includes/dbconnection.php'; // Include the database connection once

// Retrieve form data
$user_name = $_POST['user_name'];
$email = $_POST['email'];
$phone_number = $_POST['phone_number'];
$visit_date = $_POST['date'];
$ticket_type = $_POST['ticket_type'];
$ticket_count = (int)$_POST['ticket_count'];

// Calculate ticket price
$ticket_price = 0;
switch ($ticket_type) {
    case 'adult': 
        $ticket_price = 20; 
        break;
    case 'child': 
        $ticket_price = 10; 
        break;
    case 'senior': 
        $ticket_price = 15; 
        break;
}
$total_price = $ticket_price * $ticket_count;

// Check if the connection was successful
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Prepare and bind the SQL statement
$stmt = $con->prepare("INSERT INTO ticket_bookings (user_name, email, phone_number, date, ticket_type, ticket_count, total_price, booking_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
if ($stmt === false) {
    die("Preparation failed: " . $con->error);
}
$stmt->bind_param("sssssis", $user_name, $email, $phone_number, $visit_date, $ticket_type, $ticket_count, $total_price);

// Execute and check for success
if ($stmt->execute()) {
    echo "Booking successful!";
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$con->close();
?>
s