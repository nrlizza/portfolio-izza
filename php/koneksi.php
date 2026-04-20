<?php
$conn = pg_connect("host=localhost dbname=portfolio_db user=postgres password=1224");

if (!$conn) {
    die(json_encode([
        "success" => false, 
        "message" => "Database connection failed"
    ]));
}
?>