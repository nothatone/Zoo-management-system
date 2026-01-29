<?php
// Include admin header and database connection file
include 'includes/header.php';  // Common admin header
require 'includes/dbconnection.php';  // Database connection


// Query to fetch all ticket bookings
$query = "SELECT * FROM ticket_bookings ORDER BY booking_date DESC";
$result = $con->query($query);
?>
<link rel="stylesheet" href="admin.css">
<div class="admin-content">
            <!-- sidebar menu area start -->

    <h2>Ticket Bookings</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Visit Date</th>
                <th>Ticket Type</th>
                <th>Ticket Count</th>
                <th>Total Price</th>
                <th>Booking Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                    <td><?php echo htmlspecialchars($row['ticket_type']); ?></td>
                    <td><?php echo htmlspecialchars($row['ticket_count']); ?></td>
                    <td><?php echo htmlspecialchars($row['total_price']); ?></td>
                    <td><?php echo htmlspecialchars($row['booking_date']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>

    </table>        

</div>
<?php

$con->close();
?>

