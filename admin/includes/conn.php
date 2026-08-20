<?php
	$conn = new mysqli('localhost', 'root', 'mysql', 'apsystem');
$conn = new mysqli('localhost', 'root', '', 'attendance');
	if ($conn->connect_error) {
	    die("Connection failed: " . $conn->connect_error);
	}
	
?>