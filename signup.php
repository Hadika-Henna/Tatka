<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $email = $_POST['email'];
    $number = $_POST['number'];
    $location = $_POST['location'];
    
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["picture"]["name"]);
    move_uploaded_file($_FILES["picture"]["tmp_name"], $target_file);

    $sql = "INSERT INTO users (username, password, email, number, location, picture) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $username, $password, $email, $number, $location, $target_file);
    
    if ($stmt->execute()) {
        $_SESSION['username'] = $username;
        header("Location: account.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <main>
        <section class="account">
            <h1>Sign Up</h1>
            <form action="signup.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="number" placeholder="Contact Number" required>
                <input type="text" name="location" placeholder="Location" required>
                <button type="submit" name="signup">Sign Up</button>
            </form>
            <a href="index.html" class="button">Back to Home Page</a> <!-- Back to Home Page button -->
        </section>
    </main>
</body>
</html>
