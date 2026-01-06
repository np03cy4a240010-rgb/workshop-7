<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE["theme"] ?? "light";

// No CSS: use old HTML attributes for visible change
if ($theme === "dark") {
    $bg = "#111111";
    $text = "#FFFFFF";
} else {
    $bg = "#FFFFFF";
    $text = "#000000";
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
</head>

<body bgcolor="<?php echo $bg; ?>" text="<?php echo $text; ?>">
<h2>Dashboard</h2>

<p>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?></p>
<p>Student ID: <?php echo htmlspecialchars($_SESSION["student_id"]); ?></p>
<p>Theme: <?php echo ($theme === "dark") ? "Dark" : "Light"; ?></p>

<p>
  <a href="preference.php">Change Theme</a> |
  <a href="logout.php">Logout</a>
</p>
</body>
</html>
