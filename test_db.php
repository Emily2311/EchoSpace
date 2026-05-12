<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "academico_net");
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$res = $mysqli->query("SELECT postagens.*, usuarios.nome FROM postagens JOIN usuarios ON usuarios.id = postagens.usuario_id");
$row = $res->fetch_assoc();
print_r($row);
