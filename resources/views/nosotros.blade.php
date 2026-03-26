@extends('layouts.app')

@section('content')

{{-- ==============================================================
     ECOSKIN — Página Nosotros
     Paleta: #E6EADD · #BA9B72 · #A2A58D · #58624A · #2D2D26
============================================================== --}}

<!-- ╔══ HERO NOSOTROS ════════════════════════════════════════════╗ -->
<section class="ns-hero">
    <div class="ns-hero__particles" id="particles"></div>
    <div class="ns-hero__overlay"></div>
    <div class="container ns-hero__inner">
        <div class="ns-hero__badge">
            <span class="ns-hero__badge-dot"></span>
            Conoce a EcoSkin
        </div>
        <h1 class="ns-hero__title">
            Somos más que<br>
            <em>cosméticos naturales</em>
        </h1>
        <p class="ns-hero__subtitle">
            Un equipo con propósito: crear belleza que cuide tu piel y respete el planeta.
        </p>
        <div class="ns-hero__scroll">
            <span>Descubre nuestra historia</span>
            <i class="bi bi-arrow-down-circle"></i>
        </div>
    </div>
    <!-- Forma orgánica decorativa -->
    <div class="ns-hero__wave">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,60 C360,120 1080,0 1440,60 L1440,120 L0,120 Z" fill="#E6EADD"/>
        </svg>
    </div>
</section>

<!-- ╔══ MISIÓN + COUNTERS ═══════════════════════════════════════╗ -->
<section class="ns-mission">
    <div class="container">
        <div class="ns-mission__grid">
            <!-- Misión -->
            <div class="ns-mission__text">
                <span class="ns-label"><i class="bi bi-compass me-2"></i>Nuestra Misión</span>
                <h2 class="ns-heading">Redefinir la belleza<br>con conciencia</h2>
                <p>
                    En EcoSkin creemos que la belleza auténtica surge de ingredientes que la naturaleza
                    lleva siglos perfeccionando. Formulamos cada producto con materias primas certificadas,
                    procesos de producción limpios y empaques 100% eco-amigables.
                </p>
                <p>
                    Nuestro compromiso va más allá de la piel: trabajamos con proveedores locales,
                    apoyamos comunidades agrícolas sustentables y donamos el 2% de cada venta a
                    programas de reforestación.
                </p>
                <a href="{{ route('welcome') }}#productos" class="ns-btn">
                    <i class="bi bi-bag-heart me-2"></i>Ver productos
                </a>
            </div>

            <!-- Stats animados -->
            <div class="ns-stats">
                <div class="ns-stat-card">
                    <div class="ns-stat-card__icon"><i class="bi bi-people-fill"></i></div>
                    <div class="ns-stat-card__num" data-target="2400">0</div>
                    <div class="ns-stat-card__label">Clientes felices</div>
                </div>
                <div class="ns-stat-card">
                    <div class="ns-stat-card__icon"><i class="bi bi-leaf-fill"></i></div>
                    <div class="ns-stat-card__num" data-target="100">0</div>
                    <div class="ns-stat-card__label">% ingredientes naturales</div>
                </div>
                <div class="ns-stat-card">
                    <div class="ns-stat-card__icon"><i class="bi bi-box-seam"></i></div>
                    <div class="ns-stat-card__num" data-target="48">0</div>
                    <div class="ns-stat-card__label">Productos en catálogo</div>
                </div>
                <div class="ns-stat-card">
                    <div class="ns-stat-card__icon"><i class="bi bi-tree"></i></div>
                    <div class="ns-stat-card__num" data-target="320">0</div>
                    <div class="ns-stat-card__label">Árboles plantados</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ╔══ VIDEO PROMOCIONAL Y DECORACIÓN ═════════════════════════════╗ -->
<section class="ns-video-section">
    <div class="container">
        <div class="ns-section-header" style="margin-bottom: 3rem;">
            <span class="ns-label"><i class="bi bi-play-circle me-2"></i>Nuestra Esencia en Acción</span>
            <h2 class="ns-heading">Conoce EcoSkin</h2>
        </div>
        
        <div class="ns-video-showcase">
            <!-- Imagen Decorativa Izquierda -->
            <div class="ns-video-decor ns-video-decor--left">
                <img src="{{ asset('img/productos/decor_balsamos.jpg') }}" alt="Colección de Bálsamos EcoSkin" loading="lazy">
            </div>

            <!-- Video Central -->
            <div class="ns-video-wrapper">
                <video autoplay loop muted playsinline controls class="ns-video">
                    <source src="{{ asset('videos/videoo.mp4') }}" type="video/mp4">
                    Tu navegador no soporta la reproducción de video.
                </video>
            </div>

            <!-- Imagen Decorativa Derecha -->
            <div class="ns-video-decor ns-video-decor--right">
                <img src="{{ asset('img/productos/decor_serums.jpg') }}" alt="Colección de Sérums EcoSkin" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- ╔══ VALORES ══════════════════════════════════════════════════╗ -->
<section class="ns-values">
    <div class="container">
        <div class="ns-section-header">
            <span class="ns-label ns-label--light"><i class="bi bi-stars me-2"></i>Lo que nos define</span>
            <h2 class="ns-heading ns-heading--light">Nuestros Valores</h2>
        </div>

        <div class="ns-values__grid">
            <div class="ns-value-card">
                <div class="ns-value-card__glow"></div>
                <div class="ns-value-card__icon"><i class="bi bi-shield-check"></i></div>
                <h4>Transparencia</h4>
                <p>Lista de ingredientes clara, sin términos confusos. Sabes exactamente qué aplicas en tu piel.</p>
            </div>
            <div class="ns-value-card">
                <div class="ns-value-card__glow"></div>
                <div class="ns-value-card__icon"><i class="bi bi-heart-pulse"></i></div>
                <h4>Bienestar real</h4>
                <p>Formulaciones dermatológicamente probadas. Sin sulfatos, parabenos ni colorantes artificiales.</p>
            </div>
            <div class="ns-value-card">
                <div class="ns-value-card__glow"></div>
                <div class="ns-value-card__icon"><i class="bi bi-recycle"></i></div>
                <h4>Eco-responsabilidad</h4>
                <p>Empaques biodegradables, tintas naturales y cadena de suministro con huella de carbono mínima.</p>
            </div>
            <div class="ns-value-card">
                <div class="ns-value-card__glow"></div>
                <div class="ns-value-card__icon"><i class="bi bi-globe-americas"></i></div>
                <h4>Impacto social</h4>
                <p>Apoyamos a productores locales y comunidades rurales que cultivan nuestras materias primas.</p>
            </div>
        </div>
    </div>
</section>

<!-- ╔══ EQUIPO ═══════════════════════════════════════════════════╗ -->
<section class="ns-team">
    <div class="container">
        <div class="ns-section-header">
            <span class="ns-label"><i class="bi bi-people me-2"></i>Las personas detrás</span>
            <h2 class="ns-heading">Nuestro Equipo</h2>
        </div>

        <div class="ns-team-grid">

            <!-- Card 1 -->
            <div class="ns-team-card">
                <div class="ns-team-card__inner">
                    <div class="ns-team-card__front">
                        <div class="ns-team-card__avatar ns-team-card__avatar--1">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h5 class="ns-team-card__name">Jesús Alejandro Pérez Rodríguez</h5>
                        <span class="ns-team-card__role">Fundador &amp; Director</span>
                        <p class="ns-team-card__hint"><i class="bi bi-arrow-repeat me-1"></i> Voltear</p>
                    </div>
                    <div class="ns-team-card__back ns-team-card__back--1">
                        <h5>Jesús Alejandro Pérez Rodríguez</h5>
                        <p>Emprendedor en el sector de cosméticos naturales. Lidera la visión estratégica y el crecimiento de EcoSkin en México.</p>
                        <div class="ns-team-card__tags">
                            <span>Estrategia</span>
                            <span>Liderazgo</span>
                            <span>Innovación</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="ns-team-card">
                <div class="ns-team-card__inner">
                    <div class="ns-team-card__front">
                        <div class="ns-team-card__avatar ns-team-card__avatar--2">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h5 class="ns-team-card__name">Karen Christal Rodriguez Méndez</h5>
                        <span class="ns-team-card__role">Desarrollador 3D</span>
                        <p class="ns-team-card__hint"><i class="bi bi-arrow-repeat me-1"></i> Voltear</p>
                    </div>
                    <div class="ns-team-card__back ns-team-card__back--2">
                        <h5>Karen Christal Rodriguez Méndez</h5>
                        <p>Diseña cada producto asegurando eficacia, seguridad y pureza de ingredientes.</p>
                        <div class="ns-team-card__tags">
                            <span>Formulación</span>
                            <span>I+D</span>
                            <span>Certificaciones</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="ns-team-card">
                <div class="ns-team-card__inner">
                    <div class="ns-team-card__front">
                        <div class="ns-team-card__avatar ns-team-card__avatar--3">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h5 class="ns-team-card__name">Obed López Gómez</h5>
                        <span class="ns-team-card__role">Diseño &amp; Branding</span>
                        <p class="ns-team-card__hint"><i class="bi bi-arrow-repeat me-1"></i> Voltear</p>
                    </div>
                    <div class="ns-team-card__back ns-team-card__back--3">
                        <h5>Obed López Gómez</h5>
                        <p>Diseñador gráfica con enfoque en sostenibilidad visual. Construye la identidad de EcoSkin desde el packaging hasta la experiencia digital.</p>
                        <div class="ns-team-card__tags">
                            <span>UI/UX</span>
                            <span>Branding</span>
                            <span>Packaging</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="ns-team-card">
                <div class="ns-team-card__inner">
                    <div class="ns-team-card__front">
                        <div class="ns-team-card__avatar ns-team-card__avatar--4">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h5 class="ns-team-card__name">Orquidea Alondra Rodriguez Solorzano</h5>
                        <span class="ns-team-card__role">Logística &amp; Ops</span>
                        <p class="ns-team-card__hint"><i class="bi bi-arrow-repeat me-1"></i> Voltear</p>
                    </div>
                    <div class="ns-team-card__back ns-team-card__back--4">
                        <h5>Orquidea Alondra Rodriguez Solorzano</h5>
                        <p>Experto en cadenas de suministro sostenibles. Garantiza que cada pedido llegue en tiempo y con el menor impacto ambiental posible.</p>
                        <div class="ns-team-card__tags">
                            <span>Supply Chain</span>
                            <span>Sostenibilidad</span>
                            <span>Operaciones</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="ns-team-card">
                <div class="ns-team-card__inner">
                    <div class="ns-team-card__front">
                        <div class="ns-team-card__avatar ns-team-card__avatar--5">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h5 class="ns-team-card__name">Marbel Dayana Peñate López</h5>
                        <span class="ns-team-card__role">Relaciones Públicas</span>
                        <p class="ns-team-card__hint"><i class="bi bi-arrow-repeat me-1"></i> Voltear</p>
                    </div>
                    <div class="ns-team-card__back ns-team-card__back--5">
                        <h5>Marbel Dayana Peñate López</h5>
                        <p>Especialista en comunicación y alianzas estratégicas. Conecta a EcoSkin con comunidades y medios que comparten nuestros valores.</p>
                        <div class="ns-team-card__tags">
                            <span>Comunicación</span>
                            <span>Relaciones</span>
                            <span>Sostenibilidad</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ╔══ TIMELINE ═════════════════════════════════════════════════╗ -->
<section class="ns-timeline">
    <div class="container">
        <div class="ns-section-header">
            <span class="ns-label ns-label--light"><i class="bi bi-clock-history me-2"></i>Nuestra historia</span>
            <h2 class="ns-heading ns-heading--light">Cómo llegamos aquí</h2>
        </div>

        <div class="ns-tl">
            <div class="ns-tl__line"></div>

            <div class="ns-tl__item ns-tl__item--left">
                <div class="ns-tl__dot"><i class="bi bi-rocket-takeoff"></i></div>
                <div class="ns-tl__card">
                    <span class="ns-tl__year">2019</span>
                    <h4>El inicio</h4>
                    <p>Jesús Alejandro formula en casa los primeros bálsamos labiales naturales y los comparte con familiares. La respuesta positiva lo impulsa a dar el salto.</p>
                </div>
            </div>

            <div class="ns-tl__item ns-tl__item--right">
                <div class="ns-tl__dot"><i class="bi bi-shop"></i></div>
                <div class="ns-tl__card">
                    <span class="ns-tl__year">2020</span>
                    <h4>Primera tienda en línea</h4>
                    <p>EcoSkin lanza su primera tienda en línea con 8 productos. En 3 meses alcanza 200 clientes y agota inventario dos veces.</p>
                </div>
            </div>

            <div class="ns-tl__item ns-tl__item--left">
                <div class="ns-tl__dot"><i class="bi bi-people"></i></div>
                <div class="ns-tl__card">
                    <span class="ns-tl__year">2022</span>
                    <h4>El equipo crece</h4>
                    <p>Se integran Karen, Obed, Orquidea y Dayana. Con talento diverso, EcoSkin expande su catálogo a más de 30 productos y certifica sus formulaciones.</p>
                </div>
            </div>

            <div class="ns-tl__item ns-tl__item--right">
                <div class="ns-tl__dot"><i class="bi bi-award"></i></div>
                <div class="ns-tl__card">
                    <span class="ns-tl__year">2024</span>
                    <h4>Premio a la Sostenibilidad</h4>
                    <p>EcoSkin recibe el reconocimiento "Marca Verde del Año" por sus prácticas de empaque 100% reciclable y su programa de reforestación.</p>
                </div>
            </div>

            <div class="ns-tl__item ns-tl__item--left">
                <div class="ns-tl__dot ns-tl__dot--active"><i class="bi bi-stars"></i></div>
                <div class="ns-tl__card ns-tl__card--now">
                    <span class="ns-tl__year">Hoy</span>
                    <h4>Seguimos creciendo</h4>
                    <p>Con más de 2,400 clientes satisfechos y 48 productos, EcoSkin continúa su misión de hacer la belleza natural accesible para todos.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ╔══ CTA ══════════════════════════════════════════════════════╗ -->
<section class="ns-cta">
    <div class="ns-cta__bg-shape"></div>
    <div class="container ns-cta__inner">
        <div class="ns-cta__icon"><i class="bi bi-bag-heart-fill"></i></div>
        <h2>¿Lista para transformar<br>tu rutina de belleza?</h2>
        <p>Descubre productos formulados con lo mejor de la naturaleza.</p>
        <div class="ns-cta__btns">
            <a href="{{ route('welcome') }}#productos" class="ns-btn ns-btn--primary">
                <i class="bi bi-bag me-2"></i>Explorar productos
            </a>
            <a href="{{ route('login') }}" class="ns-btn ns-btn--outline">
                <i class="bi bi-person me-2"></i>Crear cuenta gratis
            </a>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
/* ══════════════════════════════════════════════════════════════
   ECOSKIN — Página Nosotros
   Paleta: cream #E6EADD · tan #BA9B72 · sage #A2A58D
           forest #58624A · charcoal #2D2D26
══════════════════════════════════════════════════════════════ */

/* ── HERO ─────────────────────────────────────────────────── */
.ns-hero {
    position: relative;
    min-height: 80vh;
    display: flex;
    align-items: center;
    background: var(--color-charcoal);
    overflow: hidden;
    margin: -1.5rem -0.75rem 0;
}

.ns-hero__overlay {
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at 30% 50%, rgba(88,98,74,0.45) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(186,155,114,0.15) 0%, transparent 50%);
}

/* Partículas */
.ns-hero__particles {
    position: absolute;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
}

.ns-particle {
    position: absolute;
    border-radius: 50%;
    background: var(--color-tan);
    opacity: 0.12;
    animation: nsFloat linear infinite;
}

@keyframes nsFloat {
    0%   { transform: translateY(100vh) scale(0); opacity: 0; }
    10%  { opacity: 0.15; }
    90%  { opacity: 0.15; }
    100% { transform: translateY(-20vh) scale(1); opacity: 0; }
}

.ns-hero__inner {
    position: relative;
    z-index: 2;
    text-align: center;
    padding: 6rem 1rem 5rem;
}

.ns-hero__badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(186,155,114,0.15);
    border: 1px solid rgba(186,155,114,0.3);
    color: var(--color-tan);
    border-radius: 50px;
    padding: 0.45rem 1.25rem;
    font-size: 0.82rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 2rem;
    animation: nsFadeUp 0.6s ease both;
}

.ns-hero__badge-dot {
    width: 8px; height: 8px;
    background: var(--color-tan);
    border-radius: 50%;
    animation: nsPulse 2s ease infinite;
}

@keyframes nsPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: 0.5; transform: scale(0.7); }
}

.ns-hero__title {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 400;
    font-size: clamp(2.8rem, 6vw, 5rem);
    color: var(--color-cream);
    line-height: 1.15;
    margin-bottom: 1.5rem;
    animation: nsFadeUp 0.7s ease 0.1s both;
}
.ns-hero__title em {
    font-style: italic;
    color: var(--color-tan);
    position: relative;
}
.ns-hero__title em::after {
    content: '';
    position: absolute;
    left: 0; bottom: -4px;
    width: 100%; height: 2px;
    background: linear-gradient(90deg, var(--color-tan), transparent);
    border-radius: 2px;
}

.ns-hero__subtitle {
    color: rgba(230,234,221,0.7);
    font-size: 1.15rem;
    line-height: 1.7;
    max-width: 520px;
    margin: 0 auto 3rem;
    animation: nsFadeUp 0.7s ease 0.2s both;
}

.ns-hero__scroll {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.4rem;
    color: rgba(230,234,221,0.45);
    font-size: 0.78rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    animation: nsFadeUp 0.7s ease 0.4s both;
}
.ns-hero__scroll i {
    font-size: 1.6rem;
    animation: nsBounce 2s ease infinite;
}

@keyframes nsBounce {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(8px); }
}

.ns-hero__wave {
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    z-index: 2;
}
.ns-hero__wave svg { display: block; width: 100%; }

@keyframes nsFadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── MISSION ──────────────────────────────────────────────── */
.ns-mission {
    background: var(--color-cream);
    padding: 5rem 0 4rem;
}

.ns-mission__grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: start;
}

.ns-label {
    display: inline-flex;
    align-items: center;
    font-size: 0.78rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--color-forest);
    font-weight: 600;
    margin-bottom: 0.75rem;
}
.ns-label--light { color: var(--color-tan); }

.ns-heading {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 500;
    font-size: clamp(1.8rem, 3.5vw, 2.6rem);
    color: var(--color-charcoal);
    line-height: 1.2;
    margin-bottom: 1.25rem;
}
.ns-heading--light { color: var(--color-cream); }

.ns-mission__text p {
    color: var(--color-sage);
    line-height: 1.8;
    margin-bottom: 1rem;
    font-size: 0.97rem;
}

.ns-btn {
    display: inline-flex;
    align-items: center;
    margin-top: 1rem;
    padding: 0.75rem 2rem;
    background: var(--color-forest);
    color: var(--color-cream);
    border-radius: 50px;
    font-family: 'Jost', sans-serif;
    font-size: 0.9rem;
    font-weight: 500;
    letter-spacing: 0.04em;
    text-decoration: none;
    border: 2px solid transparent;
    transition: all 0.3s;
}
.ns-btn:hover {
    background: var(--color-charcoal);
    color: var(--color-cream);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(45,45,38,0.2);
}

/* Stat cards en misión */
.ns-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
}

.ns-stat-card {
    background: white;
    border: 1px solid rgba(162,165,141,0.2);
    border-radius: 16px;
    padding: 1.75rem 1.25rem;
    text-align: center;
    box-shadow: 0 4px 20px rgba(45,45,38,0.06);
    transition: transform 0.3s, box-shadow 0.3s;
}
.ns-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 32px rgba(45,45,38,0.1);
}

.ns-stat-card__icon {
    font-size: 1.6rem;
    color: var(--color-forest);
    margin-bottom: 0.6rem;
}

.ns-stat-card__num {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2.6rem;
    font-weight: 600;
    color: var(--color-charcoal);
    line-height: 1;
    margin-bottom: 0.35rem;
}

.ns-stat-card__label {
    font-size: 0.8rem;
    color: var(--color-sage);
    letter-spacing: 0.03em;
}

/* ── VALUES ───────────────────────────────────────────────── */
.ns-values {
    background: var(--color-charcoal);
    padding: 5rem 0 4rem;
    position: relative;
    overflow: hidden;
}
.ns-values::before {
    content: '';
    position: absolute;
    width: 600px; height: 600px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(88,98,74,0.35) 0%, transparent 70%);
    top: -200px; right: -150px;
    pointer-events: none;
}

.ns-section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.ns-values__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.5rem;
}

.ns-value-card {
    position: relative;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(186,155,114,0.15);
    border-radius: 20px;
    padding: 2.25rem 1.75rem;
    text-align: center;
    overflow: hidden;
    transition: transform 0.3s, border-color 0.3s;
}
.ns-value-card:hover {
    transform: translateY(-8px);
    border-color: rgba(186,155,114,0.4);
}

.ns-value-card__glow {
    position: absolute;
    inset: 0;
    border-radius: 20px;
    opacity: 0;
    background: radial-gradient(circle at 50% 0%, rgba(186,155,114,0.15), transparent 70%);
    transition: opacity 0.4s;
    pointer-events: none;
}
.ns-value-card:hover .ns-value-card__glow { opacity: 1; }

.ns-value-card__icon {
    width: 64px; height: 64px;
    background: rgba(186,155,114,0.12);
    border: 1.5px solid rgba(186,155,114,0.25);
    border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.65rem;
    color: var(--color-tan);
    margin: 0 auto 1.25rem;
    transition: background 0.3s;
}
.ns-value-card:hover .ns-value-card__icon {
    background: rgba(186,155,114,0.2);
}

.ns-value-card h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.3rem;
    color: var(--color-cream);
    margin-bottom: 0.75rem;
}
.ns-value-card p {
    font-size: 0.87rem;
    color: rgba(230,234,221,0.6);
    line-height: 1.65;
    margin: 0;
}

/* ── TEAM ─────────────────────────────────────────────────── */
.ns-team {
    background: var(--color-cream);
    padding: 5rem 0 4rem;
}

.ns-team-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 2.5rem 1.75rem;
    perspective: 1000px;
}

/* Flip card */
.ns-team-card {
    flex: 0 1 340px;
    height: 380px;
    cursor: pointer;
}
.ns-team-card__inner {
    position: relative;
    width: 100%; height: 100%;
    transition: transform 0.65s cubic-bezier(0.4,0.2,0.2,1);
    transform-style: preserve-3d;
}
.ns-team-card:hover .ns-team-card__inner {
    transform: rotateY(180deg);
}

.ns-team-card__front,
.ns-team-card__back {
    position: absolute;
    inset: 0;
    border-radius: 20px;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 2rem 1.5rem;
    text-align: center;
}

.ns-team-card__front {
    background: white;
    border: 1px solid rgba(162,165,141,0.2);
    box-shadow: 0 4px 24px rgba(45,45,38,0.07);
}

.ns-team-card__back {
    transform: rotateY(180deg);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    color: var(--color-cream);
}
.ns-team-card__back--1 { background: linear-gradient(135deg, #3d4f34, #2D2D26); }
.ns-team-card__back--2 { background: linear-gradient(135deg, #58624A, #3d4f34); }
.ns-team-card__back--3 { background: linear-gradient(135deg, #7a6b52, #58624A); }
.ns-team-card__back--4 { background: linear-gradient(135deg, #4a5a3f, #2D2D26); }
.ns-team-card__back--5 { background: linear-gradient(135deg, #2D2D26, #58624A); }

.ns-team-card__back h5 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--color-cream);
    margin: 0;
}
.ns-team-card__back p {
    font-size: 0.87rem;
    color: rgba(230,234,221,0.8);
    line-height: 1.65;
    margin: 0;
}

.ns-team-card__tags {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.4rem;
}
.ns-team-card__tags span {
    background: rgba(186,155,114,0.2);
    border: 1px solid rgba(186,155,114,0.35);
    color: var(--color-tan);
    border-radius: 50px;
    padding: 0.2rem 0.75rem;
    font-size: 0.75rem;
    letter-spacing: 0.04em;
}

.ns-team-card__socials {
    display: flex;
    gap: 0.5rem;
}
.ns-team-card__socials a {
    width: 34px; height: 34px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    display: flex; align-items: center; justify-content: center;
    color: var(--color-cream);
    font-size: 0.9rem;
    text-decoration: none;
    transition: all 0.25s;
}
.ns-team-card__socials a:hover {
    background: var(--color-tan);
    border-color: var(--color-tan);
    transform: scale(1.15);
}

.ns-team-card__avatar {
    width: 90px; height: 90px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 3rem;
    margin-bottom: 1rem;
}
.ns-team-card__avatar--1 { background: linear-gradient(135deg, #58624A, #3d4f34); color: var(--color-cream); }
.ns-team-card__avatar--2 { background: linear-gradient(135deg, #BA9B72, #8f7451); color: var(--color-cream); }
.ns-team-card__avatar--3 { background: linear-gradient(135deg, #A2A58D, #6f7260); color: var(--color-cream); }
.ns-team-card__avatar--4 { background: linear-gradient(135deg, #2D2D26, #4a5a3f); color: var(--color-cream); }
.ns-team-card__avatar--5 { background: linear-gradient(135deg, #BA9B72, #A2A58D); color: var(--color-cream); }

.ns-team-card__name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--color-charcoal);
    margin-bottom: 0.3rem;
}
.ns-team-card__role {
    display: inline-block;
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--color-forest);
    background: rgba(88,98,74,0.1);
    border: 1px solid rgba(88,98,74,0.2);
    border-radius: 50px;
    padding: 0.2rem 0.9rem;
    margin-bottom: 1rem;
}
.ns-team-card__hint {
    font-size: 0.77rem;
    color: var(--color-sage);
    margin: 0;
    opacity: 0.7;
}

/* ── VIDEO SHOWCASE (Decoración Lateral) ───────────────────── */
.ns-video-section {
    padding: 1rem 0 6rem;
    background: var(--color-cream);
}
.ns-video-showcase {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 2rem;
    max-width: 1100px;
    margin: 0 auto;
}
.ns-video-decor {
    flex: 1;
    display: none; /* Hide on mobile to keep focus on video */
    border-radius: 24px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}
.ns-video-decor img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    aspect-ratio: 4/5;
    transition: transform 0.5s ease;
    display: block;
}
.ns-video-decor:hover img {
    transform: scale(1.05); /* Soft zoom */
}
@media (min-width: 900px) {
    .ns-video-decor {
        display: block;
    }
}
.ns-video-wrapper {
    flex: 0 0 360px; /* Keep exact size of mobile video */
    margin: 0 auto;
    border-radius: 36px; /* Curvas más pronunciadas estilo iPhone */
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(0,0,0,0.15), 0 0 0 10px rgba(255,255,255,0.6);
    background: var(--color-charcoal);
    position: relative;
    line-height: 0;
    transition: transform 0.3s ease;
}
.ns-video-wrapper:hover {
    transform: translateY(-10px);
}
.ns-video {
    width: 100%;
    height: auto;
    object-fit: cover;
    display: block;
    aspect-ratio: 9/16;
}

/* ── TIMELINE ─────────────────────────────────────────────── */
.ns-timeline {
    background: var(--color-charcoal);
    padding: 5rem 0 4rem;
}

.ns-tl {
    position: relative;
    max-width: 860px;
    margin: 0 auto;
}

.ns-tl__line {
    position: absolute;
    left: 50%;
    top: 0; bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, transparent, rgba(186,155,114,0.4) 10%, rgba(186,155,114,0.4) 90%, transparent);
    transform: translateX(-50%);
}

.ns-tl__item {
    display: flex;
    margin-bottom: 3rem;
    position: relative;
    align-items: flex-start;
}

.ns-tl__item--left  { flex-direction: row-reverse; }
.ns-tl__item--right { flex-direction: row; }

.ns-tl__dot {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    width: 46px; height: 46px;
    border-radius: 50%;
    background: var(--color-charcoal);
    border: 2px solid rgba(186,155,114,0.4);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
    color: var(--color-tan);
    z-index: 2;
    transition: border-color 0.3s, background 0.3s;
}
.ns-tl__item:hover .ns-tl__dot {
    border-color: var(--color-tan);
    background: rgba(186,155,114,0.15);
}
.ns-tl__dot--active {
    border-color: var(--color-tan);
    background: rgba(186,155,114,0.2);
    box-shadow: 0 0 0 6px rgba(186,155,114,0.08);
    animation: nsPulse2 3s ease infinite;
}

@keyframes nsPulse2 {
    0%,100% { box-shadow: 0 0 0 6px rgba(186,155,114,0.08); }
    50%      { box-shadow: 0 0 0 12px rgba(186,155,114,0.04); }
}

.ns-tl__card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(186,155,114,0.15);
    border-radius: 16px;
    padding: 1.5rem 1.75rem;
    width: calc(50% - 50px);
    transition: transform 0.3s, border-color 0.3s, background 0.3s;
}
.ns-tl__item--left  .ns-tl__card { margin-right: auto; }
.ns-tl__item--right .ns-tl__card { margin-left: auto; }

.ns-tl__item:hover .ns-tl__card {
    border-color: rgba(186,155,114,0.35);
    background: rgba(186,155,114,0.06);
    transform: translateY(-4px);
}

.ns-tl__card--now {
    border-color: rgba(186,155,114,0.35);
    background: rgba(186,155,114,0.07);
}

.ns-tl__year {
    display: inline-block;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.6rem;
    font-weight: 600;
    color: var(--color-tan);
    line-height: 1;
    margin-bottom: 0.4rem;
}

.ns-tl__card h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.15rem;
    color: var(--color-cream);
    margin-bottom: 0.5rem;
}
.ns-tl__card p {
    font-size: 0.86rem;
    color: rgba(230,234,221,0.6);
    line-height: 1.65;
    margin: 0;
}

/* ── CTA ──────────────────────────────────────────────────── */
.ns-cta {
    position: relative;
    background: var(--color-forest);
    padding: 5rem 0;
    overflow: hidden;
    text-align: center;
}

.ns-cta__bg-shape {
    position: absolute;
    width: 500px; height: 500px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    top: -150px; right: -150px;
    pointer-events: none;
}

.ns-cta__inner { position: relative; z-index: 1; }

.ns-cta__icon {
    font-size: 3rem;
    color: rgba(230,234,221,0.6);
    margin-bottom: 1.5rem;
}

.ns-cta h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    color: var(--color-cream);
    line-height: 1.2;
    margin-bottom: 1rem;
}

.ns-cta p {
    color: rgba(230,234,221,0.75);
    font-size: 1.05rem;
    margin-bottom: 2.5rem;
}

.ns-cta__btns {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.ns-btn--primary {
    background: var(--color-cream);
    color: var(--color-charcoal);
    border-color: var(--color-cream);
}
.ns-btn--primary:hover {
    background: white;
    color: var(--color-charcoal);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
}

.ns-btn--outline {
    background: transparent;
    color: var(--color-cream);
    border: 2px solid rgba(230,234,221,0.45);
}
.ns-btn--outline:hover {
    background: rgba(230,234,221,0.1);
    border-color: var(--color-cream);
    color: var(--color-cream);
    transform: translateY(-2px);
}

/* ── RESPONSIVE ───────────────────────────────────────────── */
@media (max-width: 900px) {
    .ns-mission__grid { grid-template-columns: 1fr; gap: 2.5rem; }
    .ns-tl__line { left: 24px; }
    .ns-tl__item,
    .ns-tl__item--left,
    .ns-tl__item--right { flex-direction: row !important; }
    .ns-tl__dot { left: 24px; }
    .ns-tl__card { width: calc(100% - 70px); margin-left: auto !important; }
    .ns-team-card { flex: 1 1 280px; height: 340px; }
}

@media (max-width: 600px) {
    .ns-hero { padding: 6rem 0 4rem; } 
    .ns-hero__title { font-size: 2.4rem; }
    .ns-values__grid { grid-template-columns: 1fr; }
    .ns-cta__btns { flex-direction: column; align-items: stretch; }
    .ns-cta__btns .ns-btn { width: 100%; justify-content: center; }
}

@media (max-width: 480px) {
    .ns-stats { grid-template-columns: 1fr; gap: 1rem; }
    .ns-stat-card { padding: 1.25rem; }
    .ns-stat-card__num { font-size: 2.2rem; }
    .ns-heading { font-size: 2rem; }
    .ns-hero__subtitle { font-size: 1.05rem; }
}
</style>
@endpush

@push('scripts')
<script>
// ── Contador animado ───────────────────────────────────────────────
function animateCounters() {
    document.querySelectorAll('.ns-stat-card__num').forEach(el => {
        const target = parseInt(el.dataset.target, 10);
        const duration = 1800;
        const start = performance.now();

        function update(now) {
            const elapsed = now - start;
            const progress = Math.min(elapsed / duration, 1);
            // ease-out
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(eased * target).toLocaleString('es-MX');
            if (progress < 1) requestAnimationFrame(update);
        }
        requestAnimationFrame(update);
    });
}

// Activar con IntersectionObserver
const statsSection = document.querySelector('.ns-stats');
if (statsSection) {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.disconnect();
            }
        });
    }, { threshold: 0.4 });
    observer.observe(statsSection);
}

// ── Partículas flotantes ──────────────────────────────────────────
const particleContainer = document.getElementById('particles');
if (particleContainer) {
    for (let i = 0; i < 22; i++) {
        const p = document.createElement('div');
        p.classList.add('ns-particle');
        const size = Math.random() * 22 + 6;
        p.style.cssText = `
            width: ${size}px;
            height: ${size}px;
            left: ${Math.random() * 100}%;
            animation-duration: ${Math.random() * 14 + 10}s;
            animation-delay: ${Math.random() * 12}s;
        `;
        particleContainer.appendChild(p);
    }
}
</script>
@endpush
