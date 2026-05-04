<?php
include "db.php";
try{
    $saudacao = array("Bom dia");
    $conteudo = "Olá" . $saudacao[array_rand($saudacao)];

    $sql = "UPDATE posts SETS conteudo=conteudo ORDER BY id DESC LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":conteudo", $conteudo);

    if ($stmt->execute()) {
        echo "Post atualizado com sucesso!";
    }   else {
    echo "Erro ao atualizar o post.";
    }
} catch (PDOException $e) {
    echo "Erro ao atualizar post: " . $e->getMessage();
}
$conn = null;
?>