<?php
include "../config/db.php";

$sql = "SELECT * FROM polls WHERE status='active'";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<div>
            <a href='#' onclick='loadPoll(".$row["id"].")'>
                ".$row["question"]."
            </a>
          </div><br>";
}
?>