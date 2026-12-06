<?php
function colunasMorador(): array {
    return ["nome_morador", "cpf_morador", "data_nascimento", "telefone_morador", "email_morador",
            "bloco_residencial", "numero_apartamento", "tempo_moradia", "situacao_moradia", "qtd_moradores",
            "interesse_assembleias", "interesse_eventos", "interesse_diretoria", "observacoes"];
}

function lerFormulario(): array {
    $pega = fn($campo) => trim($_POST[$campo] ?? ""); 
    $dados = [];
    foreach (colunasMorador() as $campo) {
        $dados[$campo] = $pega($campo);
    }
    foreach (["interesse_assembleias", "interesse_eventos", "interesse_diretoria"] as $campo) {
        $dados[$campo] = isset($_POST[$campo]) ? 1 : 0;
    }
    $dados["aceite_termos"] = isset($_POST["aceite_termos"]) ? 1 : 0;
    return $dados;
}

function validarMorador(array $d, PDO $pdo, int $idIgnorar = 0): array {
    $erros = [];

    if ($d["nome_morador"] === "") {
        $erros["nome_morador"] = "Informe o nome completo.";
    }

    $cpf = preg_replace("/\D/", "", $d["cpf_morador"]);     
    if ($d["cpf_morador"] === "") {
        $erros["cpf_morador"] = "Informe o CPF.";
    } elseif (strlen($cpf) !== 11) {
        $erros["cpf_morador"] = "CPF inválido. Ele deve ter 11 números.";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM moradores WHERE cpf_morador = :cpf AND id <> :id");
        $stmt->execute([":cpf" => $cpf, ":id" => $idIgnorar]);
        if ($stmt->fetchColumn() > 0) {
            $erros["cpf_morador"] = "Já existe um morador cadastrado com este CPF.";
        }
    }

    $data = DateTime::createFromFormat("Y-m-d", $d["data_nascimento"]);
    if ($d["data_nascimento"] === "" || !$data || $data->format("Y-m-d") !== $d["data_nascimento"]) {
        $erros["data_nascimento"] = "Informe a data de nascimento.";
    } elseif ($data > new DateTime()) {
        $erros["data_nascimento"] = "A data de nascimento não pode ser no futuro.";
    }

    $tel = preg_replace("/\D/", "", $d["telefone_morador"]);
    if ($d["telefone_morador"] === "") {
        $erros["telefone_morador"] = "Informe o telefone.";
    } elseif (strlen($tel) !== 10 && strlen($tel) !== 11) {
        $erros["telefone_morador"] = "Telefone inválido. Use DDD + número.";
    }

    if ($d["email_morador"] === "") {
        $erros["email_morador"] = "Informe o e-mail.";
    } elseif (!filter_var($d["email_morador"], FILTER_VALIDATE_EMAIL)) {
        $erros["email_morador"] = "E-mail inválido. Ex.: nome@exemplo.com";
    }

    if (!in_array($d["bloco_residencial"], BLOCOS, true)) {
        $erros["bloco_residencial"] = "Selecione o bloco.";
    }
    if ($d["numero_apartamento"] === "") {
        $erros["numero_apartamento"] = "Informe o apartamento.";
    }
    if (!array_key_exists($d["tempo_moradia"], TEMPOS)) {
        $erros["tempo_moradia"] = "Selecione há quanto tempo mora no bairro.";
    }
    if (!array_key_exists($d["situacao_moradia"], SITUACOES)) {
        $erros["situacao_moradia"] = "Escolha a situação da moradia.";
    }
    if (!ctype_digit($d["qtd_moradores"]) || $d["qtd_moradores"] < 1 || $d["qtd_moradores"] > 20) {
        $erros["qtd_moradores"] = "Digite um número entre 1 e 20.";
    }
    if (empty($d["aceite_termos"])) {
        $erros["aceite_termos"] = "É necessário autorizar o uso dos dados.";
    }
    return $erros;
}

function prepararParaBanco(array $d, ?string $foto): array {
    $params = [];
    foreach (colunasMorador() as $campo) {
        $params[":" . $campo] = $d[$campo];
    }
    $params[":cpf_morador"]  = preg_replace("/\D/", "", $d["cpf_morador"]);
    $params[":observacoes"]  = $d["observacoes"] === "" ? null : $d["observacoes"];
    $params[":foto"]         = $foto;
    return $params;
}

function inserirMorador(PDO $pdo, array $d, ?string $foto): void {
    $colunas = colunasMorador();
    $sql = "INSERT INTO moradores (" . implode(", ", $colunas) . ", foto)
            VALUES (:" . implode(", :", $colunas) . ", :foto)";
    $pdo->prepare($sql)->execute(prepararParaBanco($d, $foto));
}

function atualizarMorador(PDO $pdo, int $id, array $d, ?string $foto): void {
    $partes = [];
    foreach (colunasMorador() as $campo) {
        $partes[] = "$campo = :$campo";                  
    }
    $sql = "UPDATE moradores SET " . implode(", ", $partes) . ", foto = :foto WHERE id = :id";
    $params = prepararParaBanco($d, $foto);
    $params[":id"] = $id;
    $pdo->prepare($sql)->execute($params);
}
function formatarCpf(string $cpf): string {
    if (strlen($cpf) !== 11) { return $cpf; }
    return substr($cpf, 0, 3) . "." . substr($cpf, 3, 3) . "." . substr($cpf, 6, 3) . "-" . substr($cpf, 9, 2);
}
