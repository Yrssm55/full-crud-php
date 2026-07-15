<?php

$db = mysqli_connect("localhost", "root", "", "crud-php");

if (!$db) {
    die("Database connection failed: " . mysqli_connect_error());
}