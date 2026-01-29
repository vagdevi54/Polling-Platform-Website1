<?php
include("middleware/auth_check.php");
?>

<!DOCTYPE html>
<html>
<head>
    <script src="assets/js/poll.js"></script>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>
<a href="auth/logout.php">Logout</a>

<h3>Active Polls</h3>
<div id="pollList"></div>

<div id="pollView"></div>

<script>
    loadPolls();
</script>

</body>
</html>