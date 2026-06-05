<?php
$page_title = 'My Bookings';
$base_path = '';
require_once 'connection.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$user_id = (int)$_SESSION['user_id'];
$sql = "SELECT bookings.*, vehicles.name AS vehicle_name, vehicles.brand, vehicles.vehicle_no
        FROM bookings
        INNER JOIN vehicles ON vehicles.id = bookings.vehicle_id
        WHERE bookings.user_id = $user_id
        ORDER BY bookings.id DESC";
$bookings = mysqli_query($con, $sql);

include 'includes/header.php';
?>

<section>
    <h2>My Booking History</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Vehicle</th>
                    <th>Vehicle No</th>
                    <th>Pickup</th>
                    <th>Return</th>
                    <th>Location</th>
                    <th>Total Days</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($bookings && mysqli_num_rows($bookings) > 0) { ?>
                    <?php while ($booking = mysqli_fetch_assoc($bookings)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['vehicle_name'] . ' (' . $booking['brand'] . ')'); ?></td>
                            <td><?php echo htmlspecialchars($booking['vehicle_no']); ?></td>
                            <td><?php echo htmlspecialchars($booking['pickup_date']); ?></td>
                            <td><?php echo htmlspecialchars($booking['return_date']); ?></td>
                            <td><?php echo htmlspecialchars($booking['pickup_location']); ?></td>
                            <td><?php echo (int)$booking['total_days']; ?></td>
                            <td>Rs. <?php echo (int)$booking['total_amount']; ?></td>
                            <td><span class="status-chip <?php echo booking_badge_class($booking['status']); ?>"><?php echo htmlspecialchars($booking['status']); ?></span></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="8">No bookings found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
