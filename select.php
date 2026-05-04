<?php
include "db.php";
try {
    $sql = "select id, usuario, conteudo, data_postagem from posts";
    $stmt = $conn->prepare($sql);
    $stmt->execute();


    if ($smts->rowCount() > 0) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "ID: " .$row["id"] . " - Usuario: " . $row["usuario"] . "<br />" . 
                "Conteudo: " . $row["conteudo"] . "<br />" . 
                "Data: " . $row["daa_postagem"] . "<hr /> <br />";
        }
    } else {
        echo "0 resultado";
    }
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
$conn = null;
?>