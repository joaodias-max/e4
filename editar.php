<?php
require_once __DIR__ . "/config.php";
require __DIR__ . "/conexao.php";
require __DIR__ . "/funcoes.php";
require __DIR__ . "/upload.php";

$id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM moradores WHERE id = :id");
$stmt->execute([":id" => $id]);
$atual = $stmt->fetch();               
if (!$atual) {
    header("Location: moradores.php");
    exit;
}

$erros = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $m = lerFormulario();
    $m["id"]   = $id;
    $m["foto"] = $atual["foto"];         
    $erros = validarMorador($m, $pdo, $id);

    $foto = $atual["foto"];
    if (!$erros) {
        try {
            $nova = salvarFoto($_FILES["foto"] ?? ["error" => UPLOAD_ERR_NO_FILE]);
            if ($nova !== null) {
                if ($atual["foto"] && file_exists(__DIR__ . "/uploads/" . $atual["foto"])) {
                    unlink(__DIR__ . "/uploads/" . $atual["foto"]);
                }
                $foto = $nova;
            }
        } catch (Exception $ex) {
            $erros["foto"] = $ex->getMessage();
        }
    }

    if (!$erros) {
        atualizarMorador($pdo, $id, $m, $foto);
        header("Location: moradores.php?msg=editado");
        exit;
    }
} else {
    $m = $atual;
    $m["cpf_morador"]   = formatarCpf($atual["cpf_morador"]);
    $m["aceite_termos"] = 1;           
}

$pagina = "moradores";
$titulo = "Editar morador";
$heroTitulo = "Editar morador";
$heroTexto  = "Altere os dados e salve.";
$scriptJs   = "js/validacao.js";
$acao = "editar.php?id=" . $id; $textoBotao = "Salvar alterações"; $comFoto = true; $voltar = "moradores.php";
include __DIR__ . "/includes/cabecalho.php";
?>
  <section class="secao">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">
          <?php if ($erros): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Corrija os campos indicados abaixo.</div>
          <?php endif; ?>
          <?php include __DIR__ . "/includes/form_morador.php"; ?>
        </div>
      </div>
    </div>
  </section>
<?php include __DIR__ . "/includes/rodape.php"; ?>
