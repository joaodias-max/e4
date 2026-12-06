<?php
require __DIR__ . "/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);

    $stmt = $pdo->prepare("SELECT foto FROM moradores WHERE id = :id");
    $stmt->execute([":id" => $id]);
    $foto = $stmt->fetchColumn();
    if ($foto && file_exists(__DIR__ . "/uploads/" . $foto)) {
        unlink(__DIR__ . "/uploads/" . $foto);
    }

    $pdo->prepare("DELETE FROM moradores WHERE id = :id")->execute([":id" => $id]);
}
header("Location: moradores.php?msg=excluido");
exit;
