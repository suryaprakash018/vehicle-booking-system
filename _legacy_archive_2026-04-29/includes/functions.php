<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function clean_input($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function is_user_logged_in()
{
    return isset($_SESSION['user_id']);
}

function is_admin_logged_in()
{
    return isset($_SESSION['admin_id']);
}

function redirect_to($path)
{
    header("Location: " . $path);
    exit();
}

function booking_badge_class($status)
{
    if ($status === 'Approved') {
        return 'status-approved';
    }

    if ($status === 'Rejected') {
        return 'status-rejected';
    }

    if ($status === 'Completed') {
        return 'status-completed';
    }

    return 'status-pending';
}

function vehicle_theme_class($type)
{
    $normalized_type = strtolower(trim((string) $type));

    if (strpos($normalized_type, 'scooter') !== false || strpos($normalized_type, 'bike') !== false) {
        return 'vehicle-theme-scooter';
    }

    if (strpos($normalized_type, 'suv') !== false) {
        return 'vehicle-theme-suv';
    }

    return 'vehicle-theme-sedan';
}

function vehicle_image_path($type, $base_path = '')
{
    return vehicle_image_details('', '', $type, $base_path)['image'];
}

function vehicle_image_details($name, $brand, $type, $base_path = '')
{
    $normalized_type = strtolower(trim((string) $type));

    if (strpos($normalized_type, 'suv') !== false) {
        return array(
            'image' => $base_path . 'assets/suv.svg',
            'credit_label' => '',
            'credit_url' => ''
        );
    }

    if (strpos($normalized_type, 'scooter') !== false || strpos($normalized_type, 'bike') !== false) {
        return array(
            'image' => $base_path . 'assets/scooter.svg',
            'credit_label' => '',
            'credit_url' => ''
        );
    }

    return array(
        'image' => $base_path . 'assets/sedan.svg',
        'credit_label' => '',
        'credit_url' => ''
    );
}
?>
