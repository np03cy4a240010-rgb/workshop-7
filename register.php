<?php
require "db.php"; 

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1) Take input from form
    $student_id = trim($_POST["student_id"] ?? "");
    $full_name  = trim($_POST["full_name"] ?? "");
    $plain_pass = $_POST["password"] ?? "";

    // 2) Validate inputs
    if ($student_id === "" || $full_name === "" || $plain_pass === "") {
        $msg = "Please fill all the fields.";
    } else {

        // 3) Hash password 
        $password_hash = password_hash($plain_pass, PASSWORD_BCRYPT);

        try {
            // 4) Using Prepared statement (prevents SQL injection)
            $stmt = $pdo->prepare(
                "INSERT INTO students (student_id, full_name, password_hash)
                 VALUES (?, ?, ?)"
            );

            // 5) Execute with values
            $stmt->execute([$student_id, $full_name, $password_hash]);

            // 6) Redirect to login after success
            header("Location: login.php");
            exit;

        } catch (PDOException $e) {
            // Most common: duplicate student_id (UNIQUE constraint)
            $msg = "Registration failed (Student ID may already exist).";
        }
    }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
</head>
<body>

<h2>Register</h2>

<?php if ($msg): ?>
  <p><?php echo htmlspecialchars($msg); ?></p>
<?php endif; ?>

<form method="post">
  <p>Student ID: <input type="text" name="student_id" maxlength="20" required></p>
  <p>Full Name: <input type="text" name="full_name" maxlength="100" required></p>
  <p>Password: <input type="password" name="password" required></p>
  <button type="submit" name="register">Register</button>
</form>

<p><a href="login.php">Go to Login</a></p>

</body>
</html>
