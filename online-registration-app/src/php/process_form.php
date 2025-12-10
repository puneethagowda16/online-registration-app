<?php
session_start();

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $address = htmlspecialchars(trim($_POST['address']));

    // Validate form data (basic validation)
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: ../index.html");
        exit();
    }

    // Store data in session to display later
    $_SESSION['formData'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'address' => $address
    ];

    // Redirect to display result page
    header("Location: display_result.php");
    exit();
} else {
    // Redirect to form if accessed directly
    header("Location: ../index.html");
    exit();
}
?>