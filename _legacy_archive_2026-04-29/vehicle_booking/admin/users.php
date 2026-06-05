<?php
$page_title = 'Users';
$base_path = '../';
require_once '../connection.php';
require_once '../includes/functions.php';
require_once '../includes/admin_auth.php';

$users = mysqli_query(
    $con,
    "SELECT users.*, COUNT(bookings.id) AS total_bookings
     FROM users
     LEFT JOIN bookings ON bookings.user_id = users.id
     GROUP BY users.id
     ORDER BY users.id DESC"
);

include '../includes/admin_header.php';
?>

<section>
    <div class="section-heading">
        <h2>Registered Users</h2>
        <p class="helper-text">Quick overview of account holders and their booking activity.</p>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Total Bookings</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($users && mysqli_num_rows($users) > 0) { ?>
                    <?php while ($user = mysqli_fetch_assoc($users)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td><?php echo (int)$user['total_bookings']; ?></td>
                            <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5">No users found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/admin_footer.php'; ?>
