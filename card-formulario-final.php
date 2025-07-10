<?php
/*
Template Name: Formulário Diagnóstico Multimac
*/
get_header();
?>

<style>
.form-section {
  background: linear-gradient(135deg, #2d1b69 0%, #4a1548 50%, #8b2635 100%);
  border-radius: 20px;
  padding: 60px 40px;
  color: white;
  display: flex;
  flex-wrap: wrap;
  gap: 40px;
  align-items: flex-start;
  justify-content: space-between;
}

.form-left {
  flex: 1;
  min-width: 280px;
}

.form-left h2 {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 20px;
  color: white;
}

.form-left p {
  font-size: 16px;
  line-height: 1.6;
  margin-bottom: 15px;
}

.form-right {
  flex: 1;
  min-width: 280px;
}

.form-right form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.form-right label {
  font-size: 14px;
  font-weight: 500;
  color: #fff;
}

.form-right input,
.form-right select,
.form-right textarea {
  padding: 12px 16px;
  border: none;
  border-radius: 10px;
  font-size: 14px;
  width: 100%;
  box-sizing: border-box;
}

.form-right textarea {
  min-height: 100px;
  resize: vertical;
}

.form-submit {
  margin-top: 10px;
  background: linear-gradient(to right, #dc6339);
  color: white;
  padding: 12px 24px;
  font-size: 16px;
  font-weight: bold;
  border: none;
  border-radius: 30px;
  cursor: pointer;
  transition: background 0.3s ease;
}

.form-submit:hover {
  background: linear-gradient(to right, #dc6339);
}
</style>

<section class="form-section">
  <div class="form-left">
    <h2>Peça já o teu diagnóstico de segurança</h2>
    <p>Queres saber como as soluções da Multimac podem proteger a tua empresa? Preenche o formulário abaixo e recebe uma análise personalizada.</p>
    <p>Garantimos total privacidade e uma resposta dentro de 24 horas úteis.</p>
  </div>

  <div class="form-right">
    <form>
      <label for="nome">Nome completo</label>
      <input type="text" id="nome" name="nome" required>

      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" required>

      <label for="telefone">Telefone</label>
      <input type="tel" id="telefone" name="telefone">

      <label for="tipo">Tipo de Negócio</label>
      <select id="tipo" name="tipo">
        <option value="">Selecione</option>
        <option value="saude">Saúde</option>
        <option value="educacao">Educação</option>
        <option value="comercio">Comércio</option>
      </select>

      <label for="mensagem">Mensagem</label>
      <textarea id="mensagem" name="mensagem"></textarea>

      <button type="submit" class="form-submit">Receber Orçamento</button>
    </form>
  </div>
</section>

<?php get_footer(); ?>
