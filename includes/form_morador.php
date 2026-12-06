<?php
$m = $m ?? [];
?>
<form id="form-cadastro" class="form-associacao" action="<?= e($acao) ?>" method="post" enctype="multipart/form-data" novalidate>
  <?php if (!empty($m["id"])): ?><input type="hidden" name="id" value="<?= (int)$m["id"] ?>"><?php endif; ?>

  <h2 class="h5 titulo-secao">Dados pessoais</h2>
  <div class="row">
    <div class="col-12 mb-3">
      <label for="nome_morador" class="form-label">Nome completo</label>
      <input type="text" class="form-control<?= classeErro($erros, 'nome_morador') ?>" id="nome_morador" name="nome_morador" placeholder="Ex.: Maria da Silva" value="<?= e($m["nome_morador"] ?? "") ?>">
      <?= campoErro($erros, "nome_morador") ?>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label for="cpf_morador" class="form-label">CPF</label>
      <input type="text" class="form-control<?= classeErro($erros, 'cpf_morador') ?>" id="cpf_morador" name="cpf_morador" placeholder="000.000.000-00" value="<?= e($m["cpf_morador"] ?? "") ?>">
      <?= campoErro($erros, "cpf_morador") ?>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label for="data_nascimento" class="form-label">Data de nascimento</label>
      <input type="date" class="form-control<?= classeErro($erros, 'data_nascimento') ?>" id="data_nascimento" name="data_nascimento" value="<?= e($m["data_nascimento"] ?? "") ?>">
      <?= campoErro($erros, "data_nascimento") ?>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label for="telefone_morador" class="form-label">Telefone / WhatsApp</label>
      <input type="tel" class="form-control<?= classeErro($erros, 'telefone_morador') ?>" id="telefone_morador" name="telefone_morador" placeholder="(00) 00000-0000" value="<?= e($m["telefone_morador"] ?? "") ?>">
      <?= campoErro($erros, "telefone_morador") ?>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label for="email_morador" class="form-label">E-mail</label>
      <input type="email" class="form-control<?= classeErro($erros, 'email_morador') ?>" id="email_morador" name="email_morador" placeholder="nome@exemplo.com" value="<?= e($m["email_morador"] ?? "") ?>">
      <?= campoErro($erros, "email_morador") ?>
    </div>
  </div>

  <h2 class="h5 titulo-secao mt-3">Endereço no bairro</h2>
  <div class="row">
    <div class="col-12 col-md-4 mb-3">
      <label for="bloco_residencial" class="form-label">Bloco</label>
      <select class="form-select<?= classeErro($erros, 'bloco_residencial') ?>" id="bloco_residencial" name="bloco_residencial">
        <option value="">Selecione</option>
        <?php foreach (BLOCOS as $b): ?>
          <option value="<?= $b ?>" <?= ($m["bloco_residencial"] ?? "") === $b ? "selected" : "" ?>>Bloco <?= $b ?></option>
        <?php endforeach; ?>
      </select>
      <?= campoErro($erros, "bloco_residencial") ?>
    </div>
    <div class="col-12 col-md-4 mb-3">
      <label for="numero_apartamento" class="form-label">Apartamento</label>
      <input type="text" class="form-control<?= classeErro($erros, 'numero_apartamento') ?>" id="numero_apartamento" name="numero_apartamento" placeholder="Ex.: 302" value="<?= e($m["numero_apartamento"] ?? "") ?>">
      <?= campoErro($erros, "numero_apartamento") ?>
    </div>
    <div class="col-12 col-md-4 mb-3">
      <label for="tempo_moradia" class="form-label">Mora no bairro há</label>
      <select class="form-select<?= classeErro($erros, 'tempo_moradia') ?>" id="tempo_moradia" name="tempo_moradia">
        <option value="">Selecione</option>
        <?php foreach (TEMPOS as $valor => $rotulo): ?>
          <option value="<?= $valor ?>" <?= ($m["tempo_moradia"] ?? "") === $valor ? "selected" : "" ?>><?= $rotulo ?></option>
        <?php endforeach; ?>
      </select>
      <?= campoErro($erros, "tempo_moradia") ?>
    </div>
  </div>

  <div class="mb-3">
    <span class="form-label d-block">Situação da moradia</span>
    <?php foreach (SITUACOES as $valor => $rotulo): ?>
      <div class="form-check form-check-inline">
        <input class="form-check-input<?= classeErro($erros, 'situacao_moradia') ?>" type="radio" name="situacao_moradia" id="situacao_<?= $valor ?>" value="<?= $valor ?>" <?= ($m["situacao_moradia"] ?? "") === $valor ? "checked" : "" ?>>
        <label class="form-check-label" for="situacao_<?= $valor ?>"><?= $rotulo ?></label>
      </div>
    <?php endforeach; ?>
    <?= campoErro($erros, "situacao_moradia") ?>
  </div>

  <div class="mb-3">
    <label for="qtd_moradores" class="form-label">Pessoas que moram na unidade</label>
    <input type="number" class="form-control<?= classeErro($erros, 'qtd_moradores') ?>" id="qtd_moradores" name="qtd_moradores" min="1" max="20" placeholder="Ex.: 4" value="<?= e($m["qtd_moradores"] ?? "") ?>">
    <?= campoErro($erros, "qtd_moradores") ?>
  </div>

  <h2 class="h5 titulo-secao mt-3">Participação</h2>
  <div class="mb-3">
    <span class="form-label d-block">Tenho interesse em (opcional):</span>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="interesse_assembleias" id="interesse_assembleias" value="1" <?= !empty($m["interesse_assembleias"]) ? "checked" : "" ?>>
      <label class="form-check-label" for="interesse_assembleias">Participar das assembleias</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="interesse_eventos" id="interesse_eventos" value="1" <?= !empty($m["interesse_eventos"]) ? "checked" : "" ?>>
      <label class="form-check-label" for="interesse_eventos">Ajudar nos eventos</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="interesse_diretoria" id="interesse_diretoria" value="1" <?= !empty($m["interesse_diretoria"]) ? "checked" : "" ?>>
      <label class="form-check-label" for="interesse_diretoria">Fazer parte da diretoria</label>
    </div>
  </div>

  <div class="mb-3">
    <label for="observacoes" class="form-label">Observações (opcional)</label>
    <textarea class="form-control" id="observacoes" name="observacoes" rows="3" placeholder="Algo que a associação deva saber?"><?= e($m["observacoes"] ?? "") ?></textarea>
  </div>

  <?php if (!empty($comFoto)): ?>
  <div class="mb-3">
    <label for="foto" class="form-label">Foto do morador (opcional)</label>
    <input type="file" class="form-control<?= classeErro($erros, 'foto') ?>" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
    <?= campoErro($erros, "foto") ?>
    <?php if (!empty($m["foto"])): ?>
      <div class="mt-2 d-flex align-items-center gap-3">
        <img src="uploads/<?= e($m["foto"]) ?>" alt="Foto atual" class="foto-grande">
        <small class="text-muted">Foto atual. Envie outra para trocar.</small>
      </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <div class="form-check mb-4">
    <input class="form-check-input<?= classeErro($erros, 'aceite_termos') ?>" type="checkbox" name="aceite_termos" id="aceite_termos" value="1" <?= !empty($m["aceite_termos"]) ? "checked" : "" ?>>
    <label class="form-check-label" for="aceite_termos">Autorizo o uso dos meus dados para fins da associação.</label>
    <?= campoErro($erros, "aceite_termos") ?>
  </div>

  <div class="d-grid d-md-flex justify-content-md-end gap-2">
    <a href="<?= e($voltar ?? 'index.php') ?>" class="btn btn-outline-secondary">Cancelar</a>
    <button type="submit" class="btn btn-associacao"><?= e($textoBotao) ?></button>
  </div>
</form>
