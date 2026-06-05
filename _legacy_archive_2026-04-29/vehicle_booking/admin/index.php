<?php
$page_title = 'Admin Dashboard';
$base_path = '../';
require_once '../connection.php';
require_once '../includes/functions.php';
require_once '../includes/admin_auth.php';

$vehicle_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM vehicles"));
$booking_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM bookings"));
$pending_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Pending'"));
$user_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM users"));

$recent_bookings = mysqli_query(
    $con,
    "SELECT bookings.*, users.name AS user_name, vehicles.name AS vehicle_name
     FROM bookings
     INNER JOIN users ON users.id = bookings.user_id
     INNER JOIN vehicles ON vehicles.id = bookings.vehicle_id
     ORDER BY bookings.id DESC
     LIMIT 5"
);

include '../includes/admin_header.php';
?>

<section class="hero-box admin-hero">
    <div>
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></h2>
        <p>Use the admin panel to manage vehicles, review booking requests, and track users.</p>
    </div>
</section>

<section class="stats-grid">
    <div class="stat-card">
        <h3><?php echo (int)$vehicle_count['total']; ?></h3>
        <p>Total Vehicles</p>
    </div>
    <div class="stat-card">
        <h3><?php echo (int)$booking_count['total']; ?></h3>
        <p>Total Bookings</p>
    </div>
    <div class="stat-card">
        <h3><?php echo (int)$pending_count['total']; ?></h3>
        <p>Pending Requests</p>
    </div>
    <div class="stat-card">
        <h3><?php echo (int)$user_count['total']; ?></h3>
        <p>Registered Users</p>
    </div>
</section>

<section>
    <div class="section-heading">
        <h2>Recent Booking Requests</h2>
        <a class="btn small-btn" href="bookings.php">View All Bookings</a>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Vehicle</th>
                    <th>Pickup</th>
                    <th>Return</th>
                    <th>Status</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($recent_bookings && mysqli_num_rows($recent_bookings) > 0) { ?>
                    <?php while ($booking = mysqli_fetch_assoc($recent_bookings)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['vehicle_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['pickup_date']); ?></td>
                            <td><?php echo htmlspecialchars($booking['return_date']); ?></td>
                            <td><span class="status-chip <?php echo booking_badge_class($booking['status']); ?>"><?php echo htmlspecialchars($booking['status']); ?></span></td>
                            <td>Rs. <?php echo (int)$booking['total_amount']; ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6">No bookings found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/admin_footer.php'; ?>
