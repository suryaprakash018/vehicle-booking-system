<?php
$page_title = 'Manage Vehicles';
$base_path = '../';
require_once '../connection.php';
require_once '../includes/functions.php';
require_once '../includes/admin_auth.php';

$message = '';
$edit_vehicle = null;

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $vehicle_id = (int) $_GET['delete'];
    mysqli_query($con, "DELETE FROM vehicles WHERE id = $vehicle_id");
    redirect_to('vehicles.php');
}

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $edit_result = mysqli_query($con, "SELECT * FROM vehicles WHERE id = $edit_id");

    if ($edit_result && mysqli_num_rows($edit_result) === 1) {
        $edit_vehicle = mysqli_fetch_assoc($edit_result);
    }
}

if (isset($_POST['save_vehicle'])) {
    $vehicle_id = isset($_POST['vehicle_id']) ? (int) $_POST['vehicle_id'] : 0;
    $name = mysqli_real_escape_string($con, clean_input($_POST['name']));
    $brand = mysqli_real_escape_string($con, clean_input($_POST['brand']));
    $vehicle_no = mysqli_real_escape_string($con, clean_input($_POST['vehicle_no']));
    $type = mysqli_real_escape_string($con, clean_input($_POST['type']));
    $seats = (int) $_POST['seats'];
    $price_per_day = (int) $_POST['price_per_day'];
    $availability_status = mysqli_real_escape_string($con, clean_input($_POST['availability_status']));
    $description = mysqli_real_escape_string($con, clean_input($_POST['description']));

    if ($name === '' || $brand === '' || $vehicle_no === '' || $type === '' || $seats <= 0 || $price_per_day <= 0) {
        $message = '<div class="message-box error-box">Please complete all required vehicle fields.</div>';
    } else {
        if ($vehicle_id > 0) {
            $sql = "UPDATE vehicles
                    SET name = '$name', brand = '$brand', vehicle_no = '$vehicle_no', type = '$type',
                        seats = $seats, price_per_day = $price_per_day, availability_status = '$availability_status',
                        description = '$description'
                    WHERE id = $vehicle_id";
            $success_text = 'Vehicle updated successfully.';
        } else {
            $sql = "INSERT INTO vehicles (name, brand, vehicle_no, type, seats, price_per_day, availability_status, description)
                    VALUES ('$name', '$brand', '$vehicle_no', '$type', $seats, $price_per_day, '$availability_status', '$description')";
            $success_text = 'Vehicle added successfully.';
        }

        if (mysqli_query($con, $sql)) {
            $message = '<div class="message-box success-box">' . $success_text . '</div>';
            $edit_vehicle = null;
        } else {
            $message = '<div class="message-box error-box">Error: ' . mysqli_errno($con) . ' - ' . mysqli_error($con) . '</div>';
        }
    }
}

$vehicles = mysqli_query($con, "SELECT * FROM vehicles ORDER BY id DESC");

include '../includes/admin_header.php';
?>

<section class="two-column-layout admin-layout">
    <div class="form-card">
        <h2><?php echo $edit_vehicle ? 'Edit Vehicle' : 'Add Vehicle'; ?></h2>
        <?php echo $message; ?>
        <form action="vehicles.php" method="post">
            <input type="hidden" name="vehicle_id" value="<?php echo $edit_vehicle ? (int)$edit_vehicle['id'] : 0; ?>">

            <label for="name">Vehicle Name</label>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($edit_vehicle['name'] ?? ''); ?>" required>

            <label for="brand">Brand</label>
            <input type="text" name="brand" id="brand" value="<?php echo htmlspecialchars($edit_vehicle['brand'] ?? ''); ?>" required>

            <label for="vehicle_no">Vehicle Number</label>
            <input type="text" name="vehicle_no" id="vehicle_no" value="<?php echo htmlspecialchars($edit_vehicle['vehicle_no'] ?? ''); ?>" required>

            <label for="type">Type</label>
            <input type="text" name="type" id="type" value="<?php echo htmlspecialchars($edit_vehicle['type'] ?? ''); ?>" required>

            <label for="seats">Seats</label>
            <input type="number" name="seats" id="seats" min="1" value="<?php echo (int)($edit_vehicle['seats'] ?? 4); ?>" required>

            <label for="price_per_day">Price Per Day</label>
            <input type="number" name="price_per_day" id="price_per_day" min="1" value="<?php echo (int)($edit_vehicle['price_per_day'] ?? 1000); ?>" required>

            <label for="availability_status">Availability</label>
            <select name="availability_status" id="availability_status">
                <?php $current_status = $edit_vehicle['availability_status'] ?? 'Available'; ?>
                <option value="Available" <?php echo $current_status === 'Available' ? 'selected' : ''; ?>>Available</option>
                <option value="Booked" <?php echo $current_status === 'Booked' ? 'selected' : ''; ?>>Booked</option>
                <option value="Maintenance" <?php echo $current_status === 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
            </select>

            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4"><?php echo htmlspecialchars($edit_vehicle['description'] ?? ''); ?></textarea>

            <input type="submit" value="<?php echo $edit_vehicle ? 'Update Vehicle' : 'Add Vehicle'; ?>" name="save_vehicle">
            <?php if ($edit_vehicle) { ?>
                <a class="btn btn-light inline-btn" href="vehicles.php">Cancel Edit</a>
            <?php } ?>
        </form>
    </div>

    <div>
        <h2>Vehicle Records</h2>
        <div class="card-grid compact-grid">
            <?php if ($vehicles && mysqli_num_rows($vehicles) > 0) { ?>
                <?php while ($vehicle = mysqli_fetch_assoc($vehicles)) { ?>
                    <div class="info-card">
                        <div class="vehicle-top">
                            <h3><?php echo htmlspecialchars($vehicle['name']); ?></h3>
                            <span class="status-chip"><?php echo htmlspecialchars($vehicle['availability_status']); ?></span>
                        </div>
                        <p><strong>Brand:</strong> <?php echo htmlspecialchars($vehicle['brand']); ?></p>
                        <p><strong>Vehicle No:</strong> <?php echo htmlspecialchars($vehicle['vehicle_no']); ?></p>
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($vehicle['type']); ?></p>
                        <p><strong>Seats:</strong> <?php echo (int)$vehicle['seats']; ?></p>
                        <p><strong>Price/Day:</strong> Rs. <?php echo (int)$vehicle['price_per_day']; ?></p>
                        <div class="button-group">
                            <a class="btn small-btn" href="vehicles.php?edit=<?php echo (int)$vehicle['id']; ?>">Edit</a>
                            <a class="btn btn-danger small-btn" href="vehicles.php?delete=<?php echo (int)$vehicle['id']; ?>" onclick="return confirm('Delete this vehicle?');">Delete</a>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p class="message-box">No vehicles added yet.</p>
            <?php } ?>
        </div>
    </div>
</section>

<?php include '../includes/admin_footer.php'; ?>
