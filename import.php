<?php

$conn = mysqli_connect("localhost","root","","data_api");

$url = "https://jsonplaceholder.typicode.com/users";
$data = json_decode(file_get_contents($url), true);

foreach($data as $row){

    $id = $row['id'];
    $name = mysqli_real_escape_string($conn, $row['name']);
    $username = mysqli_real_escape_string($conn, $row['username']);
    $email = mysqli_real_escape_string($conn, $row['email']);

    $street = mysqli_real_escape_string($conn, $row['address']['street']);
    $suite = mysqli_real_escape_string($conn, $row['address']['suite']);
    $city = mysqli_real_escape_string($conn, $row['address']['city']);
    $zipcode = mysqli_real_escape_string($conn, $row['address']['zipcode']);
    $lat = $row['address']['geo']['lat'];
    $lng = $row['address']['geo']['lng'];

    $phone = mysqli_real_escape_string($conn, $row['phone']);
    $website = mysqli_real_escape_string($conn, $row['website']);

    $company_name = mysqli_real_escape_string($conn, $row['company']['name']);
    $catch_phrase = mysqli_real_escape_string($conn, $row['company']['catchPhrase']);
    $bs = mysqli_real_escape_string($conn, $row['company']['bs']);

    mysqli_query($conn,"INSERT INTO users
    (id,name,username,email,street,suite,city,zipcode,lat,lng,phone,website,company_name,catch_phrase,bs)
    VALUES
    (
    '$id',
    '$name',
    '$username',
    '$email',
    '$street',
    '$suite',
    '$city',
    '$zipcode',
    '$lat',
    '$lng',
    '$phone',
    '$website',
    '$company_name',
    '$catch_phrase',
    '$bs'
    )");
}

echo "Import berhasil";

?>
