<?php
session_start();
$conn = null;
$message = "";

try {
    $conn = new PDO("mysql:host=localhost;dbname=test_db", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $message = "Database is unavailable. Please start MySQL in XAMPP and try again.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        $message = "Please fill in all fields.";
    } elseif ($conn) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user"] = $user["username"];
            $message = "Login successful!";
        } else {
            $message = "Invalid email or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign In</title>
    <link rel="stylesheet" href="signin.css">
</head>
<body>
    

<div class="container">
    <h2>Sign In</h2>

    <form method="POST">
        <input class ="emailin" type="email" name="email" placeholder="Email">
        <input class ="passin" type="password" name="password" placeholder="Password">
        <br><button type="submit">Sign in</button><br>
    </form>

    <p class="msg"><?php echo htmlspecialchars($message); ?></p>
    <p>No account yet? <a href="signup.php">Sign Up</a></p>
</div>

</body>
</html>
