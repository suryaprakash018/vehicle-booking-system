<?php
$page_title = 'Admin Login';
$base_path = '../';
require_once '../connection.php';
require_once '../includes/functions.php';

if (is_admin_logged_in()) {
    redirect_to('index.php');
}

$message = '';

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($con, clean_input($_POST['username']));
    $password = $_POST['password'];

    if ($username === '' || $password === '') {
        $message = '<div class="message-box error-box">Username and password are required.</div>';
    } else {
        $result = mysqli_query($con, "SELECT * FROM admins WHERE username = '$username' LIMIT 1");

        if ($result && mysqli_num_rows($result) === 1) {
            $admin = mysqli_fetch_assoc($result);

            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                redirect_to('index.php');
            }
        }

        if ($message === '') {
            $message = '<div class="message-box error-box">Invalid admin credentials.</div>';
        }
    }
}

include '../includes/admin_header.php';
?>

<section class="form-card">
    <h2>Admin Login</h2>
    <?php echo $message; ?>
    <form action="#" method="post">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <input type="submit" value="Login" name="submit">
    </form>
    <p class="helper-text">Default admin: <strong>admin</strong> / <strong>admin123</strong></p>
</section>

<?php include '../includes/admin_footer.php'; ?>
