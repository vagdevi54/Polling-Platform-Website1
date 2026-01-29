<?php
include "../config/db.php";

$poll_id = $_GET["id"];

$sql = "SELECT * FROM poll_options WHERE poll_id=$poll_id";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<div>
            <button onclick='vote(".$row["id"].")'>
                ".$row["option_text"]."
            </button>
          </div><br>";
}
?>