<?php
session_start();
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: account.php");
    exit();
}

// Fetch user details
$username = $_SESSION['username'];
try {
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult->num_rows > 0) {
        $user = $userResult->fetch_assoc();
    } else {
        throw new Exception("Error: User data not found.");
    }
} catch (Exception $e) {
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit();
}

// Handle incoming cart data securely
$cartItems = [];
$totalAmount = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cart']) && isset($_POST['total_amount'])) {
        $cartItems = json_decode($_POST['cart'], true);
        $totalAmount = floatval($_POST['total_amount']);

        // Validate cart data
        if (!is_array($cartItems) || empty($cartItems)) {
            echo "<p>Invalid cart data.</p>";
            exit();
        }
    } else {
        echo "<p>Error: Missing cart data.</p>";
        exit();
    }
} else {
    echo "<p>Invalid access method.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #E0F7FA; /* Cool light teal background */
            color: #37474F; /* Neutral dark gray for text */
        }
        header {
            background-color: #FF7043; /* Warm orange header */
            color: white;
            text-align: center;
            padding: 1.5rem;
            border-bottom: 4px solid #00796B; /* Cool teal border for contrast */
        }
        main {
            max-width: 800px;
            margin: 2rem auto;
            background: #FFFFFF; /* Neutral white background for content */
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }
        h1, h2, h3 {
            color: #FF7043; /* Warm orange for headings */
        }
        ul {
            list-style: none;
            padding: 0;
        }
        ul li {
            background: #E0F2F1; /* Cool light teal for list items */
            margin: 0.5rem 0;
            padding: 0.75rem;
            border-radius: 4px;
            border-left: 5px solid #FF7043; /* Warm orange accent */
        }
        label {
            margin: 0.5rem 0;
            display: block;
            font-weight: bold;
        }
        input[type="radio"] {
            margin-right: 10px;
        }
        .button {
            background-color: #00796B; /* Cool teal button */
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 1rem;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: #005B4F; /* Darker teal on hover */
        }
        footer {
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
            background: #FFCCBC; /* Warm peach footer background */
            color: #37474F; /* Neutral dark gray for footer text */
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>Order Confirmation</h1>
    </header>

    <main>
        <section class="account">
            <h2>User Details</h2>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Contact:</strong> <?php echo htmlspecialchars($user['number']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($user['location']); ?></p>

            <h2>Order Details</h2>
            <?php if (!empty($cartItems)): ?>
                <ul>
                    <?php foreach ($cartItems as $item): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($item['name']); ?></strong> - 
                            Quantity: <?php echo htmlspecialchars($item['quantity']); ?> - 
                            Price: ৳<?php echo number_format($item['price'], 2); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p><strong>Total Amount:</strong> ৳<?php echo number_format($totalAmount, 2); ?></p>
            <?php else: ?>
                <p>No items in the cart.</p>
            <?php endif; ?>

            <!-- Payment Options and Confirmation -->
            <form method="POST" action="thankyou.html">
                <h3>Choose Payment Method:</h3>
                <label>
                    <input type="radio" name="payment_method" value="bkash" required> Pay by bKash
                </label>
                <label>
                    <input type="radio" name="payment_method" value="visa" required> Pay by Visa
                </label>
                <label>
                    <input type="radio" name="payment_method" value="cod" required> Cash on Delivery
                </label>

                <input type="hidden" name="cart" value='<?php echo json_encode($cartItems); ?>'>
                <input type="hidden" name="total_amount" value="<?php echo htmlspecialchars($totalAmount); ?>">

                <button type="submit" class="button">Confirm Order</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 TatKa by Hadika Henna. All rights reserved.</p>
    </footer>
</body>
</html>
