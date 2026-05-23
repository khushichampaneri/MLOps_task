<?php

$conn = new mysqli(
    "db",
    "root",
    "root",
    "userdb"
);

if($conn->connect_error){
    die("Connection Failed");
}

?>