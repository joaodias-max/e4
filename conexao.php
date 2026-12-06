<?php
$host    = "localhost";
$banco   = "associacao_jardim";
$usuario = "root";   
$senha   = "";       

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $erro) {
    die("Não foi possível conectar ao banco. Importou o banco.sql e iniciou o MySQL no XAMPP? Detalhe: " . $erro->getMessage());
}
