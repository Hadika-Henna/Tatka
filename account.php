<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            $updateLogin = "UPDATE users SET last_login = NOW() WHERE username = ?";
            $updateStmt = $conn->prepare($updateLogin);
            $updateStmt->bind_param("s", $username);
            $updateStmt->execute();

            header("Location: account.php");
            exit();
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "User not found.";
    }
}

if (!isset($_SESSION['username'])) {
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <link rel="stylesheet" href="style1.css">
    </head>
    <body>
        <main>
            <section class="account">
                <h1>Log In</h1>
                <form action="account.php" method="POST">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="login">Log In</button>
                </form>
                <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
                <a href="index.html" class="button">Back to Home Page</a> <!-- Back to Home Page button -->
            </section>
        </main>
    </body>
    </html>
<?php
    exit();
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "Error fetching user data.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <main>
        <section class="account">
            <h1> <?php echo htmlspecialchars($user['username']); ?></h1>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Contact:</strong> <?php echo htmlspecialchars($user['number']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($user['location']); ?></p>
            <p><a href="logout.php">Log Out</a></p>
            <a href="index.html" class="button">Back to Home Page</a> <!-- Back to Home Page button -->
        </section>
    </main>
</body>
</html>
