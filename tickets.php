<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Ticket Booking</title>
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all">
<link href="css/booking-style.css" rel="stylesheet" type="text/css" media="all" />

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.js"></script>
</head>
<body>

    <div class="container">
        <h2 class="page-title">Book Your Zoo Tickets</h2>

        <!-- Display the booking status message -->
        <?php if (!empty($message)): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <!-- Ticket booking form -->
        <form action="process_booking.php" method="post" class="form-container">
            <div class="form-group">
                <label for="name" class="form-label">Name:</label>
                <input type="text" id="user_name" name="user_name" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Phone Number:</label>
                <input type="tel" id="phone" name="phone_number" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="date" class="form-label">Visit Date:</label>
                <input type="date" id="date" name="date" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="ticket_type" class="form-label">Ticket Type:</label>
                <select id="ticket_type" name="ticket_type" class="form-select">
                    <option value="adult">Adult</option>
                    <option value="child">Child</option>
                    <option value="senior">Senior</option>
                </select>
            </div>

            <div class="form-group">
                <label for="ticket_count" class="form-label">Number of Tickets:</label>
                <input type="number" id="ticket_count" name="ticket_count" class="form-input" min="1" required>
            </div>

            <button type="submit" class="btn-primary">Book Now</button>
            <div style="padding-top: 20px">
                                <a href="index.php">Back Home!!</a>
                            </div>
        </form>

    </div>
</body>
</html>
