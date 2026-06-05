<?php
$page_title = 'Home';
$base_path = '';
require_once 'connection.php';
require_once 'includes/functions.php';

$vehicle_result = mysqli_query($con, "SELECT * FROM vehicles WHERE availability_status = 'Available' ORDER BY id DESC LIMIT 3");
$booking_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM bookings"));
$vehicle_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM vehicles"));
$user_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM users"));

include 'includes/header.php';
?>

<section class="home-hero">
    <div class="home-hero-copy">
        <span class="eyebrow">Simple and clean booking</span>
        <h2>Find a vehicle and book it without the clutter.</h2>
        <p>
            RideReserve helps users browse available vehicles, submit requests, and
            check booking history in a clean and easy-to-use interface.
        </p>
        <div class="button-group">
            <a class="btn" href="vehicles.php">Browse Vehicles</a>
            <?php if (is_user_logged_in()) { ?>
                <a class="btn btn-light" href="my_bookings.php">My Bookings</a>
            <?php } else { ?>
                <a class="btn btn-light" href="register.php">Create Account</a>
            <?php } ?>
        </div>
    </div>
    <div class="home-hero-card">
        <p class="home-card-label">Booking summary</p>
        <div class="home-card-row">
            <span>Total vehicles</span>
            <strong><?php echo (int)$vehicle_count['total']; ?></strong>
        </div>
        <div class="home-card-row">
            <span>Total bookings</span>
            <strong><?php echo (int)$booking_count['total']; ?></strong>
        </div>
        <div class="home-card-row">
            <span>Registered users</span>
            <strong><?php echo (int)$user_count['total']; ?></strong>
        </div>
        <div class="home-card-note">
            Search vehicles, choose dates, and submit your request in a few steps.
        </div>
    </div>
</section>

<section class="home-stats">
    <div class="home-stat-item">
        <strong><?php echo (int)$vehicle_count['total']; ?></strong>
        <span>Vehicles listed</span>
    </div>
    <div class="home-stat-item">
        <strong><?php echo (int)$booking_count['total']; ?></strong>
        <span>Bookings made</span>
    </div>
    <div class="home-stat-item">
        <strong><?php echo (int)$user_count['total']; ?></strong>
        <span>Users registered</span>
    </div>
</section>

<section class="home-section">
    <div class="home-section-head">
        <div>
            <span class="eyebrow dark">How it works</span>
            <h2>Clear steps for every user</h2>
        </div>
    </div>
    <div class="home-steps">
        <article class="home-step-card">
            <span class="home-step-number">01</span>
            <h3>Browse vehicles</h3>
            <p>Check available cars, scooters, or SUVs and compare details in one place.</p>
        </article>
        <article class="home-step-card">
            <span class="home-step-number">02</span>
            <h3>Send your request</h3>
            <p>Select pickup details and submit a booking request with the dates you want.</p>
        </article>
        <article class="home-step-card">
            <span class="home-step-number">03</span>
            <h3>Track your booking</h3>
            <p>View your booking history and follow the status of each reservation.</p>
        </article>
    </div>
</section>

<section class="home-section">
    <div class="home-section-head">
        <div>
            <span class="eyebrow dark">Featured vehicles</span>
            <h2>Available vehicles right now</h2>
        </div>
        <a class="btn small-btn" href="vehicles.php">View All</a>
    </div>

    <div class="card-grid">
        <?php if ($vehicle_result && mysqli_num_rows($vehicle_result) > 0) { ?>
            <?php while ($vehicle = mysqli_fetch_assoc($vehicle_result)) { ?>
                <?php $vehicle_image = vehicle_image_details($vehicle['name'], $vehicle['brand'], $vehicle['type'], $base_path); ?>
                <article class="info-card vehicle-card home-vehicle-card">
                    <div class="vehicle-image-wrap <?php echo vehicle_theme_class($vehicle['type']); ?>">
                        <img src="<?php echo htmlspecialchars($vehicle_image['image']); ?>" alt="<?php echo htmlspecialchars($vehicle['name']); ?> illustration" class="vehicle-visual-image">
                        <div class="vehicle-cover-content">
                            <span class="vehicle-cover-type"><?php echo htmlspecialchars($vehicle['type']); ?></span>
                            <h3><?php echo htmlspecialchars($vehicle['brand']); ?></h3>
                            <p><?php echo htmlspecialchars($vehicle['name']); ?></p>
                        </div>
                    </div>
                    <div class="vehicle-top">
                        <h3><?php echo htmlspecialchars($vehicle['name']); ?></h3>
                        <span class="price-tag">Rs. <?php echo (int)$vehicle['price_per_day']; ?>/day</span>
                    </div>
                    <div class="meta-grid">
                        <span><strong>Brand:</strong> <?php echo htmlspecialchars($vehicle['brand']); ?></span>
                        <span><strong>Type:</strong> <?php echo htmlspecialchars($vehicle['type']); ?></span>
                        <span><strong>Seats:</strong> <?php echo (int)$vehicle['seats']; ?></span>
                        <span><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['availability_status']); ?></span>
                    </div>
                    <a class="btn small-btn" href="book.php?vehicle_id=<?php echo (int)$vehicle['id']; ?>">Book Now</a>
                </article>
            <?php } ?>
        <?php } else { ?>
            <p class="message-box">No vehicles available right now.</p>
        <?php } ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

