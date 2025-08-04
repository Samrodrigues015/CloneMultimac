<?php

/**
 * Template Part: Secção de Testemunhos com Carousel
 * Uso:
 * get_template_part('template-parts/testemunhos-carousel', null, array(
 *   'title' => 'Por que Escolher a Multimac?',
 *   'show_title' => true, // ou false para esconder
 *   'paragraph' => 'Texto opcional...', // ou null para esconder
 *   'card_bg_color' => '#ffffff' // opcional, define a cor de fundo dos cards
 * ));
 */

$title = $args['title'] ?? 'Por que Escolher a Multimac?';
$show_title = $args['show_title'] ?? true;
$paragraph = $args['paragraph'] ?? null;
$card_bg_color = $args['card_bg_color'] ?? '#ffffff';
?>

<section class="testemunhos-wrapper">
  <div class="testemunhos-left">
    <span class="section-tag"><i class="fa-solid fa-circle"></i> Testemunhos</span>
    <?php if ($show_title): ?>
      <h2><?php echo esc_html($title); ?></h2>
    <?php endif; ?>
    <?php if ($paragraph): ?>
      <p><?php echo esc_html($paragraph); ?></p>
    <?php endif; ?>
    <div class="testemunhos-buttons">
      <button><i class="fa-solid fa-chevron-left"></i></button>
      <button class="active"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
  </div>

  <div class="testemunhos-right-carousel" id="carousel">
    <?php
    $testemunhos = [
      ["testemunha1.png", "James R", "Owner, Bloom & Co.", "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. "],
      ["testemunha2.png", "Maria Silva", "Diretora de TI, Empresa XPTO", "A Multimac trouxe inovação e fiabilidade..."],
      ["testemunha3.png", "Carlos Mendes", "Gestor de Operações, Indústria Z", "A equipa de design da Multimac transformou a identidade visual da nossa empresa. O novo site e as peças gráficas refletem exatamente o que queremos transmitir aos nossos clientes. Estamos extremamente satisfeitos!"],
      ["testemunha4.png", "Carlos Mendes", "Gestor de Operações, Indústria Z", "Desde que adotámos as soluções documentais da Multimac, reduzimos os custos de impressão em 30% e a nossa equipa tornou-se muito mais eficiente. A segurança dos documentos também foi uma enorme mais-valia."],
      ["testemunha5.png", "Carlos Mendes", "Gestor de Operações, Indústria Z", "O suporte técnico é sempre rápido..."],
      ["testemunha7.png", "Carlos Mendes", "Gestor de Operações, Indústria Z", "O suporte técnico é sempre rápido..."],
      ["testemunha8.png", "Carlos Mendes", "Gestor de Operações, Indústria Z", "O suporte técnico é sempre rápido..."],
      ["testemunha9.png", "Carlos Mendes", "Gestor de Operações, Indústria Z", "O suporte técnico é sempre rápido..."],
      ["testemunha10.png", "Carlos Mendes", "Gestor de Operações, Indústria Z", "O suporte técnico é sempre rápido..."],
      // Adicione mais testemunhos conforme necessário
    ];

    $is_first = true;
    foreach ($testemunhos as [$img, $nome, $cargo, $mensagem]) {
      echo '<div class="testemunho-card' . ($is_first ? ' active' : '') . '" style="background:' . esc_attr($card_bg_color) . ';">';
      echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/img/img-testemunhos/' . $img) . '" alt="Foto de ' . esc_attr($nome) . '" class="foto">';
      echo '<div class="testemunhos-text">';
      echo '<div class="quote-icon"><img src="' . esc_url(get_template_directory_uri()) . '/assets/img/img-testemunhos/aspas.svg" alt="icone aspas"></div>';
      echo '<blockquote>' . esc_html($mensagem) . '</blockquote>';
      echo '<cite><strong>' . esc_html($nome) . '</strong><span>' . esc_html($cargo) . '</span></cite>';
      echo '</div></div>';
      $is_first = false;
    }
    ?>
  </div>

</section>

<style>
  .testemunhos-wrapper {
    max-width: 1200px;
    margin: 80px auto;
    padding: 40px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
  }

  .testemunhos-left {
    flex: 1;
    min-width: 280px;
  }

  .section-tag {
    display: inline-block;
    background: #fff;
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 0.9rem;
    color: #1c1c1c;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
  }

  .section-tag i {
    color: #dc6339;
    font-size: 10px;
    margin-right: 6px;
  }

  .testemunhos-left h2 {
    font-size: 2.5rem;
    margin: 20px 0 16px;
  }

  .testemunhos-left p {
    color: #444;
    font-size: 1.1rem;
    line-height: 1.6;
    max-width: 340px;
  }

  .testemunhos-buttons {
    margin-top: 30px;
    display: flex;
    gap: 12px;
  }

  .testemunhos-buttons button {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1.5px solid #ccc;
    background: #fff;
    cursor: pointer;
  }

  .testemunhos-buttons button.active {
    background-color: #dc6339;
    border-color: transparent;
    color: #fff;
  }

  .testemunhos-right-carousel {
    flex: 1.6;
    position: relative;
    min-height: 280px;
    width: 100%;
    max-width: 640px;
  }

  .testemunho-card {
    border-radius: 20px;
    display: none;
    gap: 30px;
    padding: 0;
    box-shadow: 0 6px 30px rgba(0, 0, 0, 0.06);
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 300px;
    align-items: center;
    box-sizing: border-box;
  }

  .testemunho-card.active {
    display: flex;
  }

  .testemunho-card img.foto {
    width: 180px;
    height: 300px;
    object-fit: cover;
    border-radius: 16px;
    flex-shrink: 0;
  }

  .quote-icon {
    position: absolute;
    top: 20px;
    right: 20px;
    opacity: 0.15;
  }

  .testemunhos-text blockquote {
    margin: 0;
    font-size: 1rem;
    line-height: 1.7;
    color: #333;
  }

  .testemunhos-text cite {
    display: block;
    margin-top: 20px;
    font-style: normal;
  }

  .testemunhos-text cite strong {
    font-weight: 600;
  }

  .testemunhos-text cite span {
    display: block;
    font-size: 0.95rem;
    color: #666;
  }

  @media (max-width: 900px) {
    .testemunhos-wrapper {
      flex-direction: column;
      align-items: stretch;
    }

    .testemunho-card {
      flex-direction: column;
      align-items: center;
      text-align: center;
      position: static;
      width: 100%;
      height: auto;
      margin-top: 40px;
    }

    .testemunho-card img.foto {
      width: 100%;
      height: auto;
      border-radius: 20px 20px 0 0;
    }

    .testemunhos-text {
      padding: 20px;
    }

    .quote-icon {
      display: none;
    }

    .testemunhos-left {
      text-align: center;
      display: flex;
      flex-direction: column;
    }

    .testemunhos-buttons {
      justify-content: center;
    }
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.testemunho-card');
    const buttons = document.querySelectorAll('.testemunhos-buttons button');
    let current = 0;

    function showTestemunho(index) {
      cards.forEach(card => card.classList.remove('active'));
      cards[index].classList.add('active');
    }

    buttons[0].addEventListener('click', () => {
      current = (current - 1 + cards.length) % cards.length;
      showTestemunho(current);
    });

    buttons[1].addEventListener('click', () => {
      current = (current + 1) % cards.length;
      showTestemunho(current);
    });

    showTestemunho(current);
  });
</script>