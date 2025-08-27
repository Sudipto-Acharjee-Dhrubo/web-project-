<?php
session_start();

$servername = "localhost";
$username = "root";
$password = '';
$database = "cropcare_db";

$conn = new mysqli($servername, $username, $password, $database);

// Connection check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Booking form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $date = $_POST["choose-date"];
    $time = $_POST["choose-Time"];

    // Validate: All fields
    if (empty($name) || empty($phone) || empty($date) || empty($time)) {
        $_SESSION['message'] = "All fields are required.";
    }
    // Validate: Phone length
    elseif (!preg_match('/^\d{11}$/', $phone)) {
        $_SESSION['message'] = "Phone number must be exactly 11 digits.";
    }
    else {
        // Prevent same user booking multiple slots on same day
        $user_day_sql = "SELECT * FROM bookings WHERE phone='$phone' AND date='$date'";
        $user_day_result = $conn->query($user_day_sql);

        if ($user_day_result->num_rows > 0) {
            $_SESSION['message'] = "You already have a booking on this day.";
        }
        else {
            // Check if time slot already taken
            $slot_sql = "SELECT * FROM bookings WHERE date='$date' AND time='$time'";
            $slot_result = $conn->query($slot_sql);

            if ($slot_result->num_rows > 0) {
                $_SESSION['message'] = "This time slot is already booked. Please choose another.";
            } else {
                // Insert booking
                $insert_sql = "INSERT INTO bookings (name, phone, date, time)
                               VALUES ('$name', '$phone', '$date', '$time')";

                if ($conn->query($insert_sql) === TRUE) {
                    $_SESSION['message'] = "Booking successful! We will contact with you soon.";
                } else {
                    $_SESSION['message'] = "Error: " . $conn->error;
                }
            }
        }
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Form</title>
    <link rel="stylesheet" href="style.css">
    <script>
        <?php
        if (isset($_SESSION['message'])) {
            echo "alert('" . $_SESSION['message'] . "');";
            unset($_SESSION['message']);
        }
        ?>
    </script>
</head>
<body>
    <div class="background">
        <div class="booking-form">
            <h2>Expert's Appointment</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" required>

                <label for="phone">Phone:</label>
                <input type="text" name="phone" id="phone" required maxlength="11" pattern="\d{11}" title="Phone number must be 11 digits">

                <label for="date">Choose Date:</label>
                <input type="date" name="choose-date" id="choose-date" required>

                <label for="time">Choose Time:</label>
                <select name="choose-Time" id="choose-Time" required>
                    <option value="">Select Time</option>
                    <option value="09:00 AM">9:00 AM</option>
                    <option value="10:00 AM">10:00 AM</option>
                    <option value="11:00 AM">11:00 AM</option>
                    <option value="4:00 PM">4:00 PM</option>
                </select>

                <button type="submit">Book Now</button>
            </form>
        </div>
    </div>
</body>
</html>
