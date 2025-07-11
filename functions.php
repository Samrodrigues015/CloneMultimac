<?php

/**
 * Multimac Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Multimac_Theme
 */

if (! defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function multimac_theme_setup()
{
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Multimac Theme, use a find and replace
		* to change 'multimac-theme' to the name of your theme in all the template files.
		*/
	load_theme_textdomain('multimac-theme', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'multimac-theme'),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'multimac_theme_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'multimac_theme_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function multimac_theme_content_width()
{
	$GLOBALS['content_width'] = apply_filters('multimac_theme_content_width', 640);
}
add_action('after_setup_theme', 'multimac_theme_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function multimac_theme_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'multimac-theme'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'multimac-theme'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'multimac_theme_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function multimac_theme_scripts()
{
	wp_enqueue_style('multimac-theme-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('multimac-theme-style', 'rtl', 'replace');

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'multimac_theme_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

function multimac_enqueue_assets()
{
	// Versão do tema para cache busting
	$theme_version = wp_get_theme()->get('Version');

	// 1. CSS Principal
	wp_enqueue_style('multimac-main-style', get_template_directory_uri() . '/assets/css/home.css', array(), $theme_version);
	wp_enqueue_script('multimac-main-js', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), $theme_version, true);


	// 2. Componentes (header/footer)
	wp_enqueue_style('multimac-header', get_template_directory_uri() . '/assets/css/header.css', array(), $theme_version);
	wp_enqueue_style('multimac-footer', get_template_directory_uri() . '/assets/css/footer.css', array('multimac-main-style'), $theme_version);

	// 3. Font Awesome (com fallback)
	wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');

	// 5. Recursos específicos da página de serviços
	if (is_page_template('pagina-servico.php')) {
		wp_enqueue_style('multimac-servico-css', get_template_directory_uri() . '/assets/css/servico.css', array('multimac-main-style'), $theme_version);

	}

	// 6. Recursos específicos da página de notícias
	if (is_page_template('pagina-noticias.php')) {
		wp_enqueue_style('multimac-noticias-css', get_template_directory_uri() . '/assets/css/noticias.css', array('multimac-main-style'), $theme_version);
		
	}
	// 7. Recursos específicos da página de artigos
	if (is_page_template('pagina-artigos.php')) {
		wp_enqueue_style('multimac-artigos-css', get_template_directory_uri() . '/assets/css/artigos.css', array('multimac-main-style'), $theme_version);
	}
	// 8. Recursos específicos da página parcerias sharp
	if (is_page_template('pagina-parceriassharp.php')) {
		wp_enqueue_style('multimac-parceriassharp-css', get_template_directory_uri() . '/assets/css/parceriassharp.css', array('multimac-main-style'), $theme_version);
	}
	// 9. Recursos específicos da página de suporte tecnico
	if (is_page_template('pagina-suporte.php')) {
		wp_enqueue_style('multimac-suporte-css', get_template_directory_uri() . '/assets/css/suporte.css', array('multimac-main-style'), $theme_version);
	}
	// 10. Recursos específicos da página de erro
	if (is_page_template('pagina-erro.php')) {
		wp_enqueue_style('multimac-erro-css', get_template_directory_uri() . '/assets/css/erro.css', array('multimac-main-style'), $theme_version);
		
	}
	// 11. Recursos específicos da página gavetas de dinheiro
	if (is_page_template('pagina-gavetasdedinheiro.php')) {
		wp_enqueue_style('multimac-gavetasdedinheiro-css', get_template_directory_uri() . '/assets/css/gavetasdedinheiro.css', array('multimac-main-style'), $theme_version);
		
	}
	// 12. Recursos específicos da página design
	if (is_page_template('pagina-design.php')) {
		wp_enqueue_style('multimac-design-css', get_template_directory_uri() . '/assets/css/design.css', array('multimac-main-style'), $theme_version);
		
	}
	// 13. Recursos específicos da página controlo de acesso
	if (is_page_template('pagina-controlo.php')) {
		wp_enqueue_style('multimac-controlo-css', get_template_directory_uri() . '/assets/css/controlo.css', array('multimac-main-style'), $theme_version);
		
	}
	// 14. Recursos específicos da página soluções visuais
	if (is_page_template('pagina-solucoes.php')) {
		wp_enqueue_style('multimac-solucoes-css', get_template_directory_uri() . '/assets/css/solucoes.css', array('multimac-main-style'), $theme_version);
		
	}
	// 15. Recursos específicos da página TI & Computing
	if (is_page_template('pagina-computing.php')) {
		wp_enqueue_style('multimac-computing-css', get_template_directory_uri() . '/assets/css/computing.css', array('multimac-main-style'), $theme_version);
		
	}
	// 16. Recursos específicos da página Bilheteria
	if (is_page_template('pagina-bilhetica.php')) {
		wp_enqueue_style('multimac-bilhetica-css', get_template_directory_uri() . '/assets/css/bilhetica.css', array('multimac-main-style'), $theme_version);
		
	}
	// 17. Recursos específicos da página Pos Software
	if (is_page_template('pagina-software.php')) {
		wp_enqueue_style('multimac-software-css', get_template_directory_uri() . '/assets/css/software.css', array('multimac-main-style'), $theme_version);
		
	}
	// 17. Recursos específicos da página Produtos
	if (is_page_template('pagina-produtos.php')) {
		wp_enqueue_style('multimac-produtos-css', get_template_directory_uri() . '/assets/css/produtos.css', array('multimac-main-style'), $theme_version);
		
	}
	// 18. Recursos específicos da página gestão de atendimentos
	if (is_page_template('pagina-gestao.php')) {
		wp_enqueue_style('multimac-gestao-css', get_template_directory_uri() . '/assets/css/gestao.css', array('multimac-main-style'), $theme_version);
		
	}
	// 19. Recursos específicos da página gestão de atendimentos
	if (is_page_template('pagina-paineis.php')) {
		wp_enqueue_style('multimac-paineis-css', get_template_directory_uri() . '/assets/css/paineis.css', array('multimac-main-style'), $theme_version);
		
	}
	// 20. Recursos específicos da página Sistemas de Alarme
	if (is_page_template('pagina-alarme.php')) {
		wp_enqueue_style('multimac-alarme-css', get_template_directory_uri() . '/assets/css/alarme.css', array('multimac-main-style'), $theme_version);
		
	}
	// 21. Recursos específicos da página Video Vigilância
	if (is_page_template('pagina-videovigilancia.php')) {
		wp_enqueue_style('multimac-videovigilancia-css', get_template_directory_uri() . '/assets/css/videovigilancia.css', array('multimac-main-style'), $theme_version);
		
	}

	// 22. Recursos específicos da página Unibind
	if (is_page_template('pagina-unibind.php')) {
		wp_enqueue_style('multimac-unibind-css', get_template_directory_uri() . '/assets/css/unibind.css', array('multimac-main-style'), $theme_version);
		
	}
	// 23. Recursos específicos da página Consultadoria
	if (is_page_template('pagina-consultadoria.php')) {
		wp_enqueue_style('multimac-consultadoria-css', get_template_directory_uri() . '/assets/css/consultadoria.css', array('multimac-main-style'), $theme_version);
		
	}
	// 24. Recursos específicos da página Soluções de Documentais
	if (is_page_template('pagina-solucoesdocumentais.php')) {
		wp_enqueue_style('multimac-solucoesdocumentais-css', get_template_directory_uri() . '/assets/css/solucoesdocumentais.css', array('multimac-main-style'), $theme_version);
		
	}
	// 25. Recursos específicos da página Cibersegurança
	if (is_page_template('pagina-ciberseguranca.php')) {
		wp_enqueue_style('multimac-ciberseguranca-css', get_template_directory_uri() . '/assets/css/ciberseguranca.css', array('multimac-main-style'), $theme_version);
		
	}
	// 25. Recursos específicos da página Sobre Nós
	if (is_page_template('pagina-sobre.php')) {
		wp_enqueue_style('multimac-sobre-css', get_template_directory_uri() . '/assets/css/sobre.css', array('multimac-main-style'), $theme_version);
		
	}
	// 26. Recursos específicos da página Rotulagem
	if (is_page_template('pagina-rotulagem.php')) {
		wp_enqueue_style('multimac-rotulagem-css', get_template_directory_uri() . '/assets/css/rotulagem.css', array('multimac-main-style'), $theme_version);
		
	}
	// CSS do formulário — carregado globalmente
wp_enqueue_style(
  'formulario-multimac-css',
  get_template_directory_uri() . '/assets/css/formulario.css',
  array(),
  $theme_version
);
}
add_action('wp_enqueue_scripts', 'multimac_enqueue_assets', 15);
