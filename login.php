<?php
//Verify student credentials (PDO SELECT + password_verify), then start a session.
require "db.php";
session_start(); // Needed to store login info in $_SESSION

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Read login inputs
    $student_id = trim($_POST["student_id"] ?? "");
    $password   = $_POST["password"] ?? "";

    if ($student_id === "" || $password === "") {
        $msg = "Please enter Student ID and password.";
    } else {
        // Get user row by student_id
        $stmt = $pdo->prepare(
            "SELECT id, student_id, full_name, password_hash FROM students WHERE student_id = ?"
        );
        $stmt->execute([$student_id]);
        $user = $stmt->fetch(); // one row or false

        // Check if user exists and password matches the stored hash
        if ($user && password_verify($password, $user["password_hash"])) {

            // Store user info in session (so other pages can check login)
            $_SESSION["student_id"] = $user["student_id"];
            $_SESSION["full_name"]  = $user["full_name"];

            // Redirect to protected page
            header("Location: dashboard.php");
            exit;
        } else {
            $msg = "Wrong Student ID or password.";
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
</head>
<body>
  <h2>Login</h2>

  <?php if ($msg): ?>
    <p><?php echo htmlspecialchars($msg); ?></p>
  <?php endif; ?>

  <form method="post">
    <p>
      Student ID:<br>
      <input name="student_id" maxlength="20" required>
    </p>

    <p>
      Password:<br>
      <input type="password" name="password" required>
    </p>

    <button type="submit">Login</button>
  </form>

  <p><a href="register.php">Register</a></p>
</body>
</html>
