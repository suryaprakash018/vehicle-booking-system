<?php
$page_title = 'Vehicles';
$base_path = '';
require_once 'connection.php';
require_once 'includes/functions.php';

$search = '';
$where = "WHERE 1=1";

if (isset($_GET['search']) && $_GET['search'] !== '') {
    $search = mysqli_real_escape_string($con, clean_input($_GET['search']));
    $where .= " AND (name LIKE '%$search%' OR brand LIKE '%$search%' OR type LIKE '%$search%')";
}

$vehicles = mysqli_query($con, "SELECT * FROM vehicles $where ORDER BY id DESC");

include 'includes/header.php';
?>

<section class="hero-box slim-hero">
    <div>
        <span class="eyebrow">Choose your next ride</span>
        <h2>Browse the fleet with richer visuals and quick search.</h2>
        <p>Filter by brand, type, or name and jump directly into booking.</p>
    </div>
</section>

<section class="form-card search-card">
    <h2>Search Vehicles</h2>
    <form action="" method="get" class="search-form-inline">
        <div>
            <label for="search">Search by name, brand or type</label>
            <input type="text" name="search" id="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="SUV, Honda, Swift...">
        </div>
        <input type="submit" value="Search">
    </form>
</section>

<section>
    <div class="section-heading">
        <h2>Vehicle List</h2>
        <p class="helper-text">Visual catalog of currently available and managed vehicles.</p>
    </div>
    <div class="card-grid">
        <?php if ($vehicles && mysqli_num_rows($vehicles) > 0) { ?>
            <?php while ($vehicle = mysqli_fetch_assoc($vehicles)) { ?>
                <?php $vehicle_image = vehicle_image_details($vehicle['name'], $vehicle['brand'], $vehicle['type'], $base_path); ?>
                <article class="info-card vehicle-card">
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
                        <span class="status-chip"><?php echo htmlspecialchars($vehicle['availability_status']); ?></span>
                    </div>
                    <div class="meta-grid">
                        <span><strong>Brand:</strong> <?php echo htmlspecialchars($vehicle['brand']); ?></span>
                        <span><strong>Vehicle No:</strong> <?php echo htmlspecialchars($vehicle['vehicle_no']); ?></span>
                        <span><strong>Type:</strong> <?php echo htmlspecialchars($vehicle['type']); ?></span>
                        <span><strong>Seats:</strong> <?php echo (int)$vehicle['seats']; ?></span>
                    </div>
                    <p class="price-line">Rs. <?php echo (int)$vehicle['price_per_day']; ?> per day</p>
                    <p><?php echo htmlspecialchars($vehicle['description']); ?></p>
                    <a class="btn small-btn" href="book.php?vehicle_id=<?php echo (int)$vehicle['id']; ?>">Book This Vehicle</a>
                </article>
            <?php } ?>
        <?php } else { ?>
            <p class="message-box">No vehicles found.</p>
        <?php } ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
