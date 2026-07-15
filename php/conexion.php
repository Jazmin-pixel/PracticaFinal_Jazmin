<?php
$serverName = "localhost\SQLEXPRESS"; 
$connectionInfo = array(
    "Database" => "SisBecasP",
    "UID" => "", 
    "PWD" => "", 
    "CharacterSet" => "UTF-8"
);

$conn = sqlsrv_connect($serverName, $connectionInfo);

if (!$conn) {
    die(print_r(sqlsrv_errors(), true));
}
?>