<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "sistema_bancario";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
