<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Data ko "sanitize" karna (taake koi script injection na ho sake)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // 2. Server-side validation (Check karna ke fields khali toh nahi)
    if (empty($name) || empty($email) || empty($message)) {
        echo "Error: All fields are required!";
        echo "<br><a href='contact.html'>Go Back</a>";
        exit();
    }

    // 3. Email format check karna
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Error: Invalid email format!";
        echo "<br><a href='contact.html'>Go Back</a>";
        exit();
    }

    // 4. Data database mein daalna
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        header("Location: thank-you.html");
        exit(); 
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>