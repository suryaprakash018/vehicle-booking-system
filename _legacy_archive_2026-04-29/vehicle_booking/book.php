<?php
require_once 'connection.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$page_title = 'Book Vehicle';
$base_path = '';
$message = '';

if (!isset($_GET['vehicle_id']) || !is_numeric($_GET['vehicle_id'])) {
    redirect_to('vehicles.php');
}

$vehicle_id = (int) $_GET['vehicle_id'];
$vehicle_result = mysqli_query($con, "SELECT * FROM vehicles WHERE id = $vehicle_id");

if (!$vehicle_result || mysqli_num_rows($vehicle_result) === 0) {
    redirect_to('vehicles.php');
}

$vehicle = mysqli_fetch_assoc($vehicle_result);

if (isset($_POST['submit'])) {
    $pickup_date = mysqli_real_escape_string($con, clean_input($_POST['pickup_date']));
    $return_date = mysqli_real_escape_string($con, clean_input($_POST['return_date']));
    $pickup_location = mysqli_real_escape_string($con, clean_input($_POST['pickup_location']));
    $message_text = mysqli_real_escape_string($con, clean_input($_POST['message']));

    if ($pickup_date === '' || $return_date === '' || $pickup_location === '') {
        $message = '<div class="message-box error-box">Please fill all required fields.</div>';
    } elseif ($return_date < $pickup_date) {
        $message = '<div class="message-box error-box">Return date must be after pickup date.</div>';
    } else {
        $days = (strtotime($return_date) - strtotime($pickup_date)) / (60 * 60 * 24) + 1;
        $days = max(1, (int)$days);
        $total_amount = $days * (int)$vehicle['price_per_day'];

        $conflict_sql = "SELECT id FROM bookings 
                         WHERE vehicle_id = $vehicle_id
                         AND status IN ('Pending', 'Approved')
                         AND ('$pickup_date' <= return_date AND '$return_date' >= pickup_date)";
        $conflict_result = mysqli_query($con, $conflict_sql);

        if ($conflict_result && mysqli_num_rows($conflict_result) > 0) {
            $message = '<div class="message-box error-box">This vehicle is already booked for the selected dates.</div>';
        } else {
            $user_id = (int)$_SESSION['user_id'];
            $sql = "INSERT INTO bookings (user_id, vehicle_id, pickup_date, return_date, pickup_location, total_days, total_amount, status, message)
                    VALUES ($user_id, $vehicle_id, '$pickup_date', '$return_date', '$pickup_location', $days, $total_amount, 'Pending', '$message_text')";

            if (mysqli_query($con, $sql)) {
                $message = '<div class="message-box success-box">Booking request submitted successfully.</div>';
            } else {
                $message = '<div class="message-box error-box">Error: ' . mysqli_errno($con) . ' - ' . mysqli_error($con) . '</div>';
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="two-column-layout booking-layout">
    <div class="info-card vehicle-card detail-card">
        <div class="vehicle-image-wrap detail-image-wrap <?php echo vehicle_theme_class($vehicle['type']); ?>">
            <img src="<?php echo vehicle_image_path($vehicle['type'], $base_path); ?>" alt="<?php echo htmlspecialchars($vehicle['name']); ?> visual" class="vehicle-visual-image vehicle-visual-detail">
            <div class="vehicle-cover-content detail-cover-content">
                <span class="vehicle-cover-type"><?php echo htmlspecialchars($vehicle['type']); ?></span>
                <h3><?php echo htmlspecialchars($vehicle['brand']); ?></h3>
                <p><?php echo htmlspecialchars($vehicle['name']); ?></p>
            </div>
        </div>
        <div class="vehicle-top">
            <h2><?php echo htmlspecialchars($vehicle['name']); ?></h2>
            <span class="price-tag">Rs. <?php echo (int)$vehicle['price_per_day']; ?>/day</span>
        </div>
        <div class="meta-grid">
            <span><strong>Brand:</strong> <?php echo htmlspecialchars($vehicle['brand']); ?></span>
            <span><strong>Vehicle Number:</strong> <?php echo htmlspecialchars($vehicle['vehicle_no']); ?></span>
            <span><strong>Type:</strong> <?php echo htmlspecialchars($vehicle['type']); ?></span>
            <span><strong>Seats:</strong> <?php echo (int)$vehicle['seats']; ?></span>
        </div>
        <p><?php echo htmlspecialchars($vehicle['description']); ?></p>
        <div class="booking-note">
            <strong>Booking tip:</strong>
            <span>Select your pickup and return dates carefully. The system automatically prevents overlapping approved or pending reservations.</span>
        </div>
    </div>

    <div class="form-card booking-form-card">
        <span class="eyebrow dark">Secure reservation request</span>
        <h2>Booking Form</h2>
        <?php echo $message; ?>
        <form action="#" method="post">
            <label for="pickup_date">Pickup Date</label>
            <input type="date" name="pickup_date" id="pickup_date" required>

            <label for="return_date">Return Date</label>
            <input type="date" name="return_date" id="return_date" required>

            <label for="pickup_location">Pickup Location</label>
            <input type="text" name="pickup_location" id="pickup_location" placeholder="Airport, station, city center..." required>

            <label for="message">Message</label>
            <textarea name="message" id="message" rows="4" placeholder="Any special request?"></textarea>

            <input type="submit" value="Submit Booking" name="submit">
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
