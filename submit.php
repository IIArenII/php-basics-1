<?php
// Check if the form was actually submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Get the data from the $_POST array
    // 2. htmlspecialchars prevents hackers from injecting script tags
    $name = htmlspecialchars($_POST['user_name']);
    $message = htmlspecialchars($_POST['user_message']);

    // 3. Output the result to the screen
    echo "<h1>Thank you, $name!</h1>";
    echo "<p>We received your message: $message</p>";
    
} else {
    // If someone tries to access submit.php directly, redirect them
    echo "Access denied. Please submit the form.";
}
?>