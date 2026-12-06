<?php
require_once __DIR__ . "/config.php";
$pagina = "contato";
$titulo = "Contato";
$heroTitulo = "Fale conosco";
$heroTexto  = "Dúvidas, sugestões ou pedidos de reparo? Escreva para a diretoria.";

$assuntos = ["duvida" => "Dúvida", "sugestao" => "Sugestão", "reparo" => "Pedido de reparo", "mediacao" => "Mediação"];

$v = ["nome_contato" => "", "email_contato" => "", "assunto_contato" => "", "mensagem_contato" => ""];
$erros = [];
$recebido = null;   

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($v as $campo => $_) {
        $v[$campo] = trim($_POST[$campo] ?? "");
    }

    if ($v["nome_contato"] === "") {
        $erros["nome_contato"] = "Informe seu nome.";
    }
    if ($v["email_contato"] === "") {
        $erros["email_contato"] = "Informe o e-mail.";
    } elseif (!filter_var($v["email_contato"], FILTER_VALIDATE_EMAIL)) {
        $erros["email_contato"] = "E-mail inválido. Ex.: nome@exemplo.com";
    }
    if (!array_key_exists($v["assunto_contato"], $assuntos)) {
        $erros["assunto_contato"] = "Selecione o assunto.";
    }
    if (strlen($v["mensagem_contato"]) < 10) {
        $erros["mensagem_contato"] = "A mensagem precisa ter pelo menos 10 caracteres.";
    }

    if (count($erros) === 0) {
        $recebido = $v;
        $v = ["nome_contato" => "", "email_contato" => "", "assunto_contato" => "", "mensagem_contato" => ""];
    }
}
include __DIR__ . "/includes/cabecalho.php";
?>
  <section class="secao">
    <div class="container">
      <div class="row g-4">
        <div class="col-12 col-lg-5">
          <h2 class="titulo-secao">Onde encontrar a gente</h2>
          <p><i class="bi bi-geo-alt-fill text-success me-2"></i>Secretaria: <?= $endereco ?></p>
          <p><i class="bi bi-clock-fill text-success me-2"></i><?= $horario ?></p>
          <p><i class="bi bi-telephone-fill text-success me-2"></i><?= $telefone ?></p>
          <p><i class="bi bi-envelope-fill text-success me-2"></i><?= $email ?></p>
        </div>

        <div class="col-12 col-lg-7">

          <?php if ($erros): ?>
            <div class="alert alert-danger" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>Corrija os campos indicados abaixo.
            </div>
          <?php endif; ?>

          <?php if ($recebido): ?>
            <div class="alert alert-success" role="alert">
              <h5 class="alert-heading"><i class="bi bi-check-circle-fill me-2"></i>Mensagem enviada com sucesso!</h5>
              <p class="mb-1"><strong>Nome:</strong> <?= e($recebido["nome_contato"]) ?></p>
              <p class="mb-1"><strong>E-mail:</strong> <?= e($recebido["email_contato"]) ?></p>
              <p class="mb-1"><strong>Assunto:</strong> <?= e($assuntos[$recebido["assunto_contato"]]) ?></p>
              <p class="mb-0"><strong>Mensagem:</strong> <?= nl2br(e($recebido["mensagem_contato"])) ?></p>
            </div>
          <?php endif; ?>

          <form class="form-associacao" action="contato.php" method="post" novalidate>
            <div class="row">
              <div class="col-12 col-md-6 mb-3">
                <label for="nome_contato" class="form-label">Nome</label>
                <input type="text" class="form-control<?= classeErro($erros, 'nome_contato') ?>" id="nome_contato" name="nome_contato" value="<?= e($v["nome_contato"]) ?>">
                <?= campoErro($erros, "nome_contato") ?>
              </div>
              <div class="col-12 col-md-6 mb-3">
                <label for="email_contato" class="form-label">E-mail</label>
                <input type="email" class="form-control<?= classeErro($erros, 'email_contato') ?>" id="email_contato" name="email_contato" value="<?= e($v["email_contato"]) ?>">
                <?= campoErro($erros, "email_contato") ?>
              </div>
              <div class="col-12 mb-3">
                <label for="assunto_contato" class="form-label">Assunto</label>
                <select class="form-select<?= classeErro($erros, 'assunto_contato') ?>" id="assunto_contato" name="assunto_contato">
                  <option value="">Selecione</option>
                  <?php foreach ($assuntos as $valor => $rotulo): ?>
                    <option value="<?= $valor ?>" <?= $v["assunto_contato"] === $valor ? "selected" : "" ?>><?= $rotulo ?></option>
                  <?php endforeach; ?>
                </select>
                <?= campoErro($erros, "assunto_contato") ?>
              </div>
              <div class="col-12 mb-3">
                <label for="mensagem_contato" class="form-label">Mensagem</label>
                <textarea class="form-control<?= classeErro($erros, 'mensagem_contato') ?>" id="mensagem_contato" name="mensagem_contato" rows="5"><?= e($v["mensagem_contato"]) ?></textarea>
                <?= campoErro($erros, "mensagem_contato") ?>
              </div>
            </div>
            <div class="d-grid d-md-flex justify-content-md-end">
              <button type="submit" class="btn btn-associacao">Enviar mensagem</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
<?php include __DIR__ . "/includes/rodape.php"; ?>
