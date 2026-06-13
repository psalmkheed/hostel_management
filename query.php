<?php

include_once 'connection/db.php';

$conn = (new Connection)->getConnection();

$stmt = $conn->prepare("TRUNCATE table students");
$stmt->execute();

echo "Records deleted successfully";