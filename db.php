<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "eco_tracker"
);

if(!$conn)
{
    die("Connection Failed");
}

?>