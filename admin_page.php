<?php
session_start();


if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}


if ($_SESSION["role"] !== "admin") {
    echo "<h2>Access Denied! Admins only.</h2>";
    exit;
}
?>

<h2>Admin Dashboard</h2>
<p>Only admin users can see this content.</p>