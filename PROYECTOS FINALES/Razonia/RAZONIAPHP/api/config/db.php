<?php

$host = "sql201.infinityfree.com";
$dbname = "if0_42057512_db_users";
$dbuser = "if0_42057512";
$dbpass = "Mami100presabe";

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die(json_encode([
        "ok" => false,
        "msg" => $conn->connect_error
    ]));
}

$conn->set_charset("utf8");