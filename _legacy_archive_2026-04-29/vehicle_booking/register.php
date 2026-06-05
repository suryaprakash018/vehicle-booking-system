<?php
$page_title = 'Register';
$base_path = '';
require_once 'connection.php';
require_once 'includes/functions.php';

$message = '';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($con, clean_input($_POST['name']));
    $email = mysqli_real_escape_string($con, clean_input($_POST['email']));
    $phone = mysqli_real_escape_string($con, clean_input($_POST['phone']));
    $password = $_POST['password'];

    if ($name === '' || $email === '' || $phone === '' || $password === '') {
        $message = '<div class="message-box error-box">All fields are required.</div>';
    } else {
        $check_user = mysqli_query($con, "SELECT id FROM users WHERE email = '$email'");

        if ($check_user && mysqli_num_rows($check_user) > 0) {
            $message = '<div class="message-box error-box">Email already exists.</div>';
        } else {
            $secure_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$secure_password')";

            if (mysqli_query($con, $sql)) {
                $message = '<div class="message-box success-box">Registration successful. Now login to continue.</div>';
            } else {
                $message = '<div class="message-box error-box">Error: ' . mysqli_errno($con) . ' - ' . mysqli_error($con) . '</div>';
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="form-card">
    <h2>Create User Account</h2>
    <?php echo $message; ?>
    <form action="#" method="post">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" required>

        <label for="phone">Phone Number</label>
        <input type="text" name="phone" id="phone" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <input type="submit" value="Register" name="submit">
    </form>
</section>

<?php include 'includes/footer.php'; ?>
