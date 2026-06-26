<?php

$host = 'db';
$user = 'che0520';
$pass = 'che670520';
$mydatabase = 'mydb';

$conn = new mysqli($host, $user, $pass, $mydatabase);
$sql = 'SELECT * FROM users';

if ($result = $conn->query($sql)) {
	while ($data = $result->fetch_object()){
		$users[] = $data;
	}
}

foreach($users as $user) {
	echo "<br>";
	echo $user->username . " " . $user->password;
	echo "</br>";
}

?>
