<?php
/* Template Name: pagina-noticias */
get_header();
?>

 <main>
    <section class="hero">
        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/ImageBellowHeader-ng0uxfQ9k15IyfoKFoM0atBucFiRUC.png" alt="Como a Videovigilância reduz custos operacionais" class="hero-image">
        <div class="hero-content">
            <h1>Como a Videovigilância reduz custos operacionais</h1>
        </div>
        <div class="hero-dots">
            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
    </section>

    <!-- Recent Articles -->
    <section class="container">
        <h2 class="section-title">Artigos recentes</h2>
        
        <div class="recent-articles-layout">
            <!-- Top Row: Large article on left, two smaller on right -->
            <div class="articles-top-row">
                <!-- Large Featured Article -->
                <div class="article-card-large">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/artigos-recentes1.png" alt="Artigo sobre apresentações" class="article-image-large">
                    <div class="article-content-large">
                        <div class="article-date">Autor • 1 Jan 2023</div>
                        <h3 class="article-title">Título Artigo</h3>
                        <p class="article-excerpt">How do you create compelling presentations that wow your colleagues and impress your managers?</p>
                        <div class="article-categories">
                            <span class="category category-orange">Categoria 1</span>
                            <span class="category category-orange">Categoria 2</span>
                            <span class="category category-blue">Categoria 3</span>
                        </div>
                        <a href="#" class="read-more-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Two smaller articles -->
                <div class="articles-right-column">
                    <div class="article-card-small">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/artigos-recentes2.png" alt="Pessoas trabalhando em laptops" class="article-image-small">
                        <div class="article-content-small">
                            <div class="article-date">Autor • 1 Jan 2023</div>
                            <h3 class="article-title">Título Artigo</h3>
                            <p class="article-excerpt">The rise of RESTful APIs has been met by a rise in tools for creating, testing, and manag...</p>
                            <div class="article-categories">
                                <span class="category category-orange">Categoria 1</span>
                                <span class="category category-orange">Categoria 2</span>
                            </div>
                            <a href="#" class="read-more-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M12 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="article-card-small">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/artigos-recentes3.png" alt="Setup de escritório" class="article-image-small">
                        <div class="article-content-small">
                            <div class="article-date">Autor • 1 Jan 2023</div>
                            <h3 class="article-title">Título Artigo</h3>
                            <p class="article-excerpt">The rise of RESTful APIs has been met by a rise in tools for creating, testing, and manag...</p>
                            <div class="article-categories">
                                <span class="category category-orange">Categoria 1</span>
                                <span class="category category-orange">Categoria 2</span>
                            </div>
                            <a href="#" class="read-more-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M12 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Row: Full width article -->
            <div class="article-card-full">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/artigos-recentes4.png" alt="Escritório moderno" class="article-image-full">
                <div class="article-content-full">
                    <div class="article-date">Autor • 1 Jan 2023</div>
                    <h3 class="article-title">Título Artigo</h3>
                    <p class="article-excerpt">A grid system is a design tool used to arrange content on a webpage. It is a series of vertical and horizontal lines that create a matrix of intersecting points, which can be used to align and organize page elements. Grid systems are used to create a consistent look and feel across a website, and can help to make the layout more visually appealing and easier to navigate.</p>
                    <div class="article-categories">
                        <span class="category category-orange">Categoria 1</span>
                        <span class="category category-orange">Categoria 2</span>
                        <span class="category category-blue">Categoria 3</span>
                    </div>
                    <a href="#" class="read-more-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- All Articles -->
    <section class="container">
        <h2 class="section-title">Todos os artigos</h2>
        
        <div class="articles-grid">
            <div class="article-card">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/noticias.png" alt="Montanhas" class="article-image">
                <div class="article-content">
                    <div class="article-date">Autor • 3 Jan 2023</div>
                    <h3 class="article-title">Título Artigo</h3>
                    <p class="article-excerpt">Like to know the secrets of transforming a 2-14 team into a Super Bowl winning Dynasty?</p>
                    <div class="article-categories">
                        <span class="category category-orange">Categoria 1</span>
                        <span class="category category-orange">Categoria 2</span>
                        <span class="category category-blue">Categoria 3</span>
                    </div>
                    <a href="#" class="read-more">+</a>
                </div>
            </div>

            <div class="article-card">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/noticias.png" alt="Montanhas" class="article-image" alt="Montanhas" class="article-image">
                <div class="article-content">
                    <div class="article-date">Autor • 3 Jan 2023</div>
                    <h3 class="article-title">Título Artigo</h3>
                    <p class="article-excerpt">Like to know the secrets of transforming a 2-14 team into a Super Bowl winning Dynasty?</p>
                    <div class="article-categories">
                        <span class="category category-orange">Categoria 1</span>
                        <span class="category category-orange">Categoria 2</span>
                        <span class="category category-blue">Categoria 3</span>
                    </div>
                    <a href="#" class="read-more">+</a>
                </div>
            </div>

            <div class="article-card">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/noticias.png" alt="Montanhas" class="article-image" alt="Montanhas" class="article-image">
                <div class="article-content">
                    <div class="article-date">Autor • 3 Jan 2023</div>
                    <h3 class="article-title">Título Artigo</h3>
                    <p class="article-excerpt">Like to know the secrets of transforming a 2-14 team into a Super Bowl winning Dynasty?</p>
                    <div class="article-categories">
                        <span class="category category-orange">Categoria 1</span>
                        <span class="category category-orange">Categoria 2</span>
                        <span class="category category-blue">Categoria 3</span>
                    </div>
                    <a href="#" class="read-more">+</a>
                </div>
            </div>

            <div class="article-card">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/noticias.png" alt="Montanhas" class="article-image" alt="Montanhas" class="article-image">
                <div class="article-content">
                    <div class="article-date">Autor • 3 Jan 2023</div>
                    <h3 class="article-title">Título Artigo</h3>
                    <p class="article-excerpt">Like to know the secrets of transforming a 2-14 team into a Super Bowl winning Dynasty?</p>
                    <div class="article-categories">
                        <span class="category category-orange">Categoria 1</span>
                        <span class="category category-orange">Categoria 2</span>
                        <span class="category category-blue">Categoria 3</span>
                    </div>
                    <a href="#" class="read-more">+</a>
                </div>
            </div>

            <div class="article-card">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/noticias.png" alt="Montanhas" class="article-image" alt="Montanhas" class="article-image">
                <div class="article-content">
                    <div class="article-date">Autor • 3 Jan 2023</div>
                    <h3 class="article-title">Título Artigo</h3>
                    <p class="article-excerpt">Like to know the secrets of transforming a 2-14 team into a Super Bowl winning Dynasty?</p>
                    <div class="article-categories">
                        <span class="category category-orange">Categoria 1</span>
                        <span class="category category-orange">Categoria 2</span>
                        <span class="category category-blue">Categoria 3</span>
                    </div>
                    <a href="#" class="read-more">+</a>
                </div>
            </div>

            <div class="article-card">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-noticias/noticias.png" alt="Montanhas" class="article-image" alt="Montanhas" class="article-image">
                <div class="article-content">
                    <div class="article-date">Autor • 3 Jan 2023</div>
                    <h3 class="article-title">Título Artigo</h3>
                    <p class="article-excerpt">Like to know the secrets of transforming a 2-14 team into a Super Bowl winning Dynasty?</p>
                    <div class="article-categories">
                        <span class="category category-orange">Categoria 1</span>
                        <span class="category category-orange">Categoria 2</span>
                        <span class="category category-blue">Categoria 3</span>
                    </div>
                    <a href="#" class="read-more">+</a>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <a href="#" class="prev">←</a>
            <a href="#" class="active">1</a>
            <a href="#">2</a>
            <a href="#">3</a>
            <a href="#">...</a>
            <a href="#">9</a>
            <a href="#">10</a>
            <a href="#" class="next">→</a>
        </div>
    </section>
    </main>

<?php get_footer(); ?>