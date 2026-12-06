<?php
require_once __DIR__ . "/config.php";
require __DIR__ . "/conexao.php";
require __DIR__ . "/funcoes.php";
require __DIR__ . "/upload.php";

$erros = [];
$m = lerFormulario();            

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $erros = validarMorador($m, $pdo);

    $foto = null;
    if (!$erros) {
        try {
            $foto = salvarFoto($_FILES["foto"] ?? ["error" => UPLOAD_ERR_NO_FILE]);
        } catch (Exception $ex) {
            $erros["foto"] = $ex->getMessage();
        }
    }

    if (!$erros) {
        inserirMorador($pdo, $m, $foto);
        header("Location: moradores.php?msg=criado");   
        exit;
    }
}

$pagina = "cadastro";
$titulo = "Cadastro de Moradores";
$heroTitulo = "Cadastro de moradores";
$heroTexto  = "Preencha os dados abaixo para fazer parte da associação.";
$scriptJs   = "js/validacao.js";
$acao = "cadastro.php"; $textoBotao = "Cadastrar morador"; $comFoto = true; $voltar = "moradores.php";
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
