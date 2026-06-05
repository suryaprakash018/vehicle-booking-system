<?php
$page_title = 'User Login';
$base_path = '';
require_once 'connection.php';
require_once 'includes/functions.php';

$message = '';

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($con, clean_input($_POST['email']));
    $password = $_POST['password'];

    $result = mysqli_query($con, "SELECT * FROM users WHERE email = '$email'");

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            redirect_to('index.php');
        } else {
            $message = '<div class="message-box error-box">Invalid password.</div>';
        }
    } else {
        $message = '<div class="message-box error-box">User not found.</div>';
    }
}

include 'includes/header.php';
?>

<section class="form-card">
    <h2>User Login</h2>
    <?php echo $message; ?>
    <form action="#" method="post">
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <input type="submit" value="Login" name="submit">
    </form>
</section>

<?php include 'includes/footer.php'; ?>
