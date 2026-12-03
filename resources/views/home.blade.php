<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Café BLCK CO: café, calidad y momentos para compartir.">
    <title>Inicio | Café BLCK CO</title>
    <style>
        :root {
            --coffee: #241914; --coffee-soft: #38271f; --cream: #f5f0e8;
            --cream-deep: #e9dfd2; --caramel: #bd895b; --gold: #dfb77f;
            --ink: #30251f; --muted: #786b60;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: Georgia, 'Times New Roman', serif; background: var(--cream); color: var(--ink); }
        a { color: inherit; }
        .site-header { min-height: 82px; padding: 18px 7%; display: flex; align-items: center; justify-content: space-between; gap: 24px; background: var(--coffee); color: #fff; }
        .brand { text-decoration: none; font-family: Arial, sans-serif; font-size: 1.15rem; font-weight: 800; letter-spacing: .19em; white-space: nowrap; }
        .brand span { color: var(--gold); }
        .nav { display: flex; align-items: center; gap: 28px; flex-wrap: wrap; }
        .nav a { text-decoration: none; font: 500 .9rem Arial, sans-serif; color: #eee5dc; transition: color .2s; }
        .nav a:hover { color: var(--gold); }
        .nav .nav-cta { padding: 11px 17px; border: 1px solid var(--caramel); border-radius: 3px; color: var(--gold); }
        .hero { min-height: 590px; display: grid; place-items: center; text-align: center; padding: 90px 7%; color: #fff; background: radial-gradient(ellipse at 50% 25%, rgba(126,83,53,.35), transparent 55%), linear-gradient(135deg, #1d1511 0%, #39271e 58%, #211712 100%); }
        .hero-inner { max-width: 820px; }
        .eyebrow { color: var(--gold); font: 700 .75rem Arial, sans-serif; letter-spacing: .28em; text-transform: uppercase; }
        .hero h1 { margin: 22px 0; font-size: clamp(2.7rem, 7vw, 5.5rem); line-height: 1.03; font-weight: 500; }
        .hero h1 em { color: var(--gold); font-weight: 400; }
        .hero p { max-width: 620px; margin: 0 auto 32px; color: #e2d7cd; font: 1.05rem/1.8 Arial, sans-serif; }
        .button { display: inline-block; padding: 14px 24px; border: 1px solid var(--caramel); border-radius: 3px; background: var(--caramel); color: #211712; text-decoration: none; font: 700 .85rem Arial, sans-serif; transition: transform .2s, background .2s; }
        .button:hover { transform: translateY(-2px); background: var(--gold); }
        .button-outline { background: transparent; color: var(--gold); margin-left: 9px; }
        .button-outline:hover { color: var(--coffee); }
        .intro { padding: 88px 8%; text-align: center; }
        .section-kicker { color: #9b704b; font: 700 .72rem Arial, sans-serif; letter-spacing: .22em; text-transform: uppercase; }
        .intro h2, .experience h2 { margin: 14px 0 18px; font-size: clamp(2rem, 4vw, 3.1rem); font-weight: 500; }
        .intro p { max-width: 760px; margin: auto; color: var(--muted); font: 1rem/1.9 Arial, sans-serif; }
        .values { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; background: #d9cbbd; }
        .value { padding: 42px 9%; background: #eee6dc; text-align: center; }
        .value .number { color: #a9784d; font-size: 1.5rem; }
        .value h3 { margin: 13px 0 10px; font-size: 1.3rem; font-weight: 500; }
        .value p { color: var(--muted); font: .9rem/1.7 Arial, sans-serif; }
        .experience { padding: 78px 8%; text-align: center; background: var(--coffee-soft); color: #fff; }
        .experience p { max-width: 650px; margin: 0 auto 26px; color: #d8c9bc; font: .98rem/1.8 Arial, sans-serif; }
        .site-footer { padding: 28px 7%; background: var(--coffee); color: #c9b9aa; display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; font: .8rem Arial, sans-serif; }
        .site-footer a { color: var(--gold); text-decoration: none; }
        @media (max-width: 720px) { .site-header { flex-direction: column; padding: 22px 5%; } .nav { justify-content: center; gap: 16px; } .hero { min-height: 520px; } .values { grid-template-columns: 1fr; } .button-outline { margin: 12px 0 0; } .site-footer { justify-content: center; text-align: center; } }
    </style>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('inicio') }}">CAFÉ <span>BLCK</span> CO</a>
        <nav class="nav" aria-label="Navegación principal">
            <a href="{{ route('inicio') }}">Inicio</a><a href="#nosotros">Nosotros</a><a href="#experiencia">Experiencia</a><a href="#contacto">Contacto</a>
            <a class="nav-cta" href="{{ route('login') }}">Acceso al sistema</a>
        </nav>
    </header>
    <main>
        <section class="hero"><div class="hero-inner">
            <p class="eyebrow">Un espacio para disfrutar</p>
            <h1>El café sabe mejor<br>cuando se <em>comparte.</em></h1>
            <p>En Café BLCK CO creemos en los buenos momentos, el sabor y la atención cercana. Queremos que cada visita se convierta en una pausa especial.</p>
            <a class="button" href="#nosotros">Conoce nuestra esencia</a>
            <a class="button button-outline" href="{{ route('login') }}">Ingresar al sistema</a>
        </div></section>
        <section class="intro" id="nosotros">
            <span class="section-kicker">Nuestra esencia</span><h2>Más que una taza de café</h2>
            <p>Café BLCK CO es un espacio pensado para quienes disfrutan detenerse, conversar y compartir. Nuestro propósito es ofrecer una experiencia agradable, acompañada de calidad, buen servicio y atención a cada detalle.</p>
        </section>
        <section class="values" aria-label="Valores de Café BLCK CO">
            <article class="value"><span class="number">01</span><h3>Calidad</h3><p>Cuidamos cada detalle para ofrecer una experiencia que invite a volver.</p></article>
            <article class="value"><span class="number">02</span><h3>Cercanía</h3><p>La atención amable y los momentos compartidos hacen parte de nuestra esencia.</p></article>
            <article class="value"><span class="number">03</span><h3>Pasión</h3><p>Nos mueve crear un lugar donde el café reúna buenas conversaciones.</p></article>
        </section>
        <section class="experience" id="experiencia">
            <span class="section-kicker">Café BLCK CO</span><h2>Tu momento comienza aquí</h2>
            <p>Explora nuestra propuesta y conoce el sistema interno que apoya la organización de las actividades de la cafetería.</p>
            <a class="button" href="{{ route('login') }}">Acceder al sistema</a>
        </section>
    </main>
    <footer class="site-footer" id="contacto"><span>© {{ date('Y') }} Café BLCK CO. Todos los derechos reservados.</span><a href="{{ route('login') }}">Acceso para el equipo</a></footer>
</body>
</html>
