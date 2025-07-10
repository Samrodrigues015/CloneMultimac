<?php
$titulo       = $args['titulo'] ?? 'Peça já o teu diagnóstico de segurança';
$texto1       = $args['texto1'] ?? 'Queres saber como as soluções da Multimac podem proteger a tua empresa?';
$texto2       = $args['texto2'] ?? 'Garantimos total privacidade e uma resposta dentro de 24 horas úteis.';
$botao        = $args['botao'] ?? 'Receber Orçamento';
$select_label = $args['select_label'] ?? 'Tipo de Negócio';
$select_opcoes = $args['select_opcoes'] ?? array('Selecione', 'Saúde', 'Educação', 'Comércio');
?>

<section class="form-section">
  <div class="form-left">
    <h2><?php echo esc_html($titulo); ?></h2>
    <p><?php echo esc_html($texto1); ?></p>
    <p><?php echo esc_html($texto2); ?></p>
  </div>

  <div class="form-right">
    <form>
      <label for="nome">Nome completo</label>
      <input type="text" id="nome" name="nome" required>

      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" required>

      <label for="telefone">Telefone</label>
      <input type="tel" id="telefone" name="telefone">

      <label for="tipo"><?php echo esc_html($select_label); ?></label>
      <select id="tipo" name="tipo">
        <?php foreach ($select_opcoes as $opcao): ?>
          <option value="<?php echo esc_attr(strtolower($opcao)); ?>">
            <?php echo esc_html($opcao); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="mensagem">Mensagem</label>
      <textarea id="mensagem" name="mensagem"></textarea>

      <button type="submit" class="form-submit"><?php echo esc_html($botao); ?></button>
    </form>
  </div>
</section>
