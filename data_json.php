<?php

$conn = mysqli_connect("localhost","root","","data_api");

$query = mysqli_query($conn,"SELECT * FROM users");

$data = array();

while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data, JSON_PRETTY_PRINT);

?>
