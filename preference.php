<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $theme = $_POST["theme"] ?? "light";

    if ($theme !== "light" && $theme !== "dark") {
        $theme = "light";
    }

    // cookie for 30 days, available on all pages
    setcookie("theme", $theme, time() + (86400 * 30), "/");

    header("Location: dashboard.php");
    exit;
}

$current = $_COOKIE["theme"] ?? "light";
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Theme Preference</title>
</head>
<body>
<h2>Theme Preference</h2>

<form method="post">
  <p>
    <select name="theme">
      <option value="light" <?php echo $current === "light" ? "selected" : ""; ?>>Light</option>
      <option value="dark"  <?php echo $current === "dark"  ? "selected" : ""; ?>>Dark</option>
    </select>
    <button type="submit">Save</button>
  </p>
</form>

<p><a href="dashboard.php">Back</a></p>
</body>
</html>
