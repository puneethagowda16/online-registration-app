<?php
session_start();

// Check if the session variable for form data is set
if (!isset($_SESSION['form_data'])) {
    echo "No data submitted.";
    exit;
}

// Retrieve the form data from the session
$form_data = $_SESSION['form_data'];

// Clear the session data
unset($_SESSION['form_data']);

// Display the submitted information
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Registration Successful</h1>
        <h2>Your Submitted Information:</h2>
        <ul>
            <li><strong>Name:</strong> <?php echo htmlspecialchars($form_data['name']); ?></li>
            <li><strong>Email:</strong> <?php echo htmlspecialchars($form_data['email']); ?></li>
            <li><strong>Phone:</strong> <?php echo htmlspecialchars($form_data['phone']); ?></li>
            <li><strong>Address:</strong> <?php echo htmlspecialchars($form_data['address']); ?></li>
        </ul>
        <a href="../index.html" class="btn">Go Back</a>
    </div>
</body>
</html>