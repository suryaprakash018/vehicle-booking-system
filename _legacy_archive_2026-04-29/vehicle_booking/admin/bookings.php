<?php
$page_title = 'Manage Bookings';
$base_path = '../';
require_once '../connection.php';
require_once '../includes/functions.php';
require_once '../includes/admin_auth.php';

if (isset($_GET['booking_id'], $_GET['status']) && is_numeric($_GET['booking_id'])) {
    $booking_id = (int) $_GET['booking_id'];
    $allowed_statuses = array('Pending', 'Approved', 'Rejected', 'Completed');
    $status = clean_input($_GET['status']);

    if (in_array($status, $allowed_statuses, true)) {
        $status = mysqli_real_escape_string($con, $status);
        mysqli_query($con, "UPDATE bookings SET status = '$status' WHERE id = $booking_id");
    }

    redirect_to('bookings.php');
}

$bookings = mysqli_query(
    $con,
    "SELECT bookings.*, users.name AS user_name, users.email, vehicles.name AS vehicle_name, vehicles.vehicle_no
     FROM bookings
     INNER JOIN users ON users.id = bookings.user_id
     INNER JOIN vehicles ON vehicles.id = bookings.vehicle_id
     ORDER BY bookings.id DESC"
);

include '../includes/admin_header.php';
?>

<section>
    <div class="section-heading">
        <h2>Booking Requests</h2>
        <p class="helper-text">Approve, reject or mark requests as completed from here.</p>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Vehicle</th>
                    <th>Pickup</th>
                    <th>Return</th>
                    <th>Location</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($bookings && mysqli_num_rows($bookings) > 0) { ?>
                    <?php while ($booking = mysqli_fetch_assoc($bookings)) { ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($booking['user_name']); ?><br>
                                <small><?php echo htmlspecialchars($booking['email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($booking['vehicle_name'] . ' (' . $booking['vehicle_no'] . ')'); ?></td>
                            <td><?php echo htmlspecialchars($booking['pickup_date']); ?></td>
                            <td><?php echo htmlspecialchars($booking['return_date']); ?></td>
                            <td><?php echo htmlspecialchars($booking['pickup_location']); ?></td>
                            <td>Rs. <?php echo (int)$booking['total_amount']; ?></td>
                            <td><span class="status-chip <?php echo booking_badge_class($booking['status']); ?>"><?php echo htmlspecialchars($booking['status']); ?></span></td>
                            <td><?php echo htmlspecialchars($booking['message'] ?: 'No message'); ?></td>
                            <td class="action-cell">
                                <a class="table-link" href="bookings.php?booking_id=<?php echo (int)$booking['id']; ?>&status=Approved">Approve</a>
                                <a class="table-link" href="bookings.php?booking_id=<?php echo (int)$booking['id']; ?>&status=Rejected">Reject</a>
                                <a class="table-link" href="bookings.php?booking_id=<?php echo (int)$booking['id']; ?>&status=Completed">Complete</a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="9">No booking records found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/admin_footer.php'; ?>
