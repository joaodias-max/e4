  <footer class="rodape-associacao py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <div>&copy; 2026 <?= $nome_associacao ?><br><small>Tema: Associação de Moradores | Aluno(s): <?= $alunos ?></small></div>
      <div><a href="contato.php" class="text-decoration-none">Fale conosco</a></div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php if (!empty($scriptJs)): ?><script src="<?= $scriptJs ?>"></script><?php endif; ?>
</body>
</html>
