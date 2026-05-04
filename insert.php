<?php
include "db.php";

$usuario = "Vitorio";
$saudacao = array("Bom dia");
$conteudo = "Olá" . $saudacao[array_rand($saudacao)];

$sql = "insert into posts (usuario, conteudo) values (:usuario, :conteudo)";

$stmt = $conn->prepare($sql);
$stmt->bindParam(":usuario", $usuario);
$stmt->bindParam(":conteudo", $conteudo);

if ($stmt->execute()) {
    echo "Novo post inserido com sucesso!";
}   else {
    echo "Erro" . $stmt->errorInfo()[2];
}
?>