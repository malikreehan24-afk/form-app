<?php
// Capture form data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// Prepare array
$newData = array(
    "name" => $name,
    "email" => $email,
    "phone" => $phone
);

// File path
$file = 'data.json';

// If file exists, decode existing data
if(file_exists($file)) {
    $data = json_decode(file_get_contents($file), true);
} else {
    $data = array();
}

// Append new data
$data[] = $newData;

// Save back to file
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

echo "Data saved successfully!";
?>
