<?php
function salvarFoto(array $arquivo): ?string {
    if (($arquivo["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($arquivo["error"] !== UPLOAD_ERR_OK) {
        throw new Exception("Erro ao enviar a foto. Tente novamente.");
    }

    $ext = strtolower(pathinfo($arquivo["name"], PATHINFO_EXTENSION));
    if (!in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
        throw new Exception("Use uma imagem JPG, PNG ou WEBP.");
    }
    if ($arquivo["size"] > 2 * 1024 * 1024) {
        throw new Exception("A foto deve ter no máximo 2 MB.");
    }
    if (getimagesize($arquivo["tmp_name"]) === false) {
        throw new Exception("O arquivo enviado não é uma imagem válida.");
    }

    $novoNome = uniqid("morador_") . "." . $ext;
    move_uploaded_file($arquivo["tmp_name"], __DIR__ . "/uploads/" . $novoNome);
    return $novoNome;
}
