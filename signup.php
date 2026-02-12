<?php
// signup.php
$conn = null;
$message = "";

try {
    $conn = new PDO("mysql:host=localhost;dbname=test_db", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $message = "Database is unavailable. Please start MySQL in XAMPP and try again.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password_raw = $_POST["password"] ?? "";

    if (empty($username) || empty($email) || empty($password_raw)) {
        $message = "Please fill in all fields.";
    } elseif ($conn) {
        $password = password_hash($password_raw, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$username, $email, $password]);
        $message = "Account created successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>

<div class="container">
    <h2>Sign Up</h2>

    <form method="POST">
        <input class="usernamein" type="text" name="username" placeholder="Username">
        <input class="emailin" type="email" name="email" placeholder="Email">
        <input class="passwordin" type="password" name="password" placeholder="Password">
        <button type="submit">Create Account</button>
    </form>

    <p class="msg"><?php echo htmlspecialchars($message); ?></p>
    <p>Already have an account? <a href="signin.php">Sign In</a></p>
</div>
 
</body>
</html>
