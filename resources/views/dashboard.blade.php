<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel principal | Café BLCK CO</title>
    <style>
        :root { --dark:#241914; --dark-soft:#38271f; --cream:#f5f0e8; --gold:#d6a66a; --brown:#8d603d; --muted:#786b60; }
        * { box-sizing:border-box; margin:0; padding:0; }
        body { min-height:100vh; background:var(--cream); color:#30251e; font-family:Arial,sans-serif; }
        header { background:var(--dark); color:white; padding:20px 6%; display:flex; justify-content:space-between; align-items:center; gap:20px; }
        header h1 { color:var(--gold); font-size:1.2rem; letter-spacing:.16em; }
        .header-actions { display:flex; align-items:center; gap:18px; }
        .header-actions a { color:#eadfd4; text-decoration:none; font-size:.88rem; }
        .logout button { background:var(--gold); color:var(--dark); border:0; padding:11px 16px; border-radius:4px; cursor:pointer; font-weight:700; }
        main { width:min(1180px, 90%); margin:0 auto; padding:42px 0 55px; }
        .welcome { margin-bottom:30px; }.eyebrow { color:var(--brown); font-size:.72rem; letter-spacing:.2em; font-weight:700; text-transform:uppercase; }
        .welcome h2 { margin:10px 0 12px; font-family:Georgia,serif; font-size:clamp(1.8rem,4vw,2.6rem); font-weight:500; }
        .welcome p { color:var(--muted); line-height:1.7; font-size:.92rem; }
        .user-data { display:flex; gap:9px 22px; flex-wrap:wrap; margin-top:15px; font-size:.84rem; color:#62554b; }
        .user-data strong { color:#34271f; }
        .section-heading { display:flex; justify-content:space-between; align-items:end; gap:15px; margin:34px 0 17px; }
        .section-heading h3 { font-family:Georgia,serif; font-size:1.55rem; font-weight:500; }
        .section-heading p { color:var(--muted); font-size:.83rem; }
        .modules { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; }
        .module { min-height:170px; padding:22px; background:#fffdfa; border:1px solid #e6d9cb; border-top:3px solid var(--gold); border-radius:7px; box-shadow:0 7px 20px #30251e0a; }
        .module .index { color:#a77b52; font-size:.75rem; letter-spacing:.12em; }
        .module h4 { margin:15px 0 9px; color:#553a28; font-family:Georgia,serif; font-size:1.2rem; font-weight:500; }
        .module p { color:var(--muted); font-size:.84rem; line-height:1.65; }
        .notice { margin-top:24px; padding:19px 21px; border-left:4px solid var(--gold); border-radius:5px; background:#efe3d4; color:#59432f; line-height:1.6; font-size:.9rem; }
        footer { padding:24px; text-align:center; color:#8b7c70; font-size:.78rem; }
        @media(max-width:900px){.modules{grid-template-columns:repeat(2,minmax(0,1fr));}}
        @media(max-width:560px){header{align-items:flex-start;flex-direction:column}.header-actions{width:100%;justify-content:space-between;flex-wrap:wrap}main{width:92%;padding-top:30px}.modules{grid-template-columns:1fr}.section-heading{align-items:flex-start;flex-direction:column}}
    </style>
</head>
<body>
<header><h1>CAFÉ BLCK CO</h1><div class="header-actions">
    <a href="{{ route('acerca') }}">Acerca del sistema</a>
    <form class="logout" action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Cerrar sesión</button></form>
</div></header>
<main>
    <section class="welcome">
        <span class="eyebrow">Sistema de gestión comercial</span>
        <h2>Bienvenido, {{ auth()->user()->name }}</h2>
        <p>Este es el espacio de trabajo de Café BLCK CO. Desde aquí se organizan las áreas principales de la operación.</p>
        <div class="user-data">
            <span>Rol: <strong>{{ auth()->user()->role?->nombre ?? 'Sin rol asignado' }}</strong></span>
            <span>Correo: <strong>{{ auth()->user()->email }}</strong></span>
            <span>Último acceso: <strong>{{ auth()->user()->ultimo_acceso?->format('d/m/Y H:i') ?? 'Primer acceso' }}</strong></span>
            <span>Teléfono: <strong>{{ auth()->user()->telefono ?? 'Sin registrar' }}</strong></span>
        </div>
    </section>
    <section aria-labelledby="modules-title">
        <div class="section-heading"><h3 id="modules-title">Áreas de gestión</h3><p>Módulos contemplados en el sistema de la cafetería</p></div>
        <div class="modules">
            <article class="module"><span class="index">01 / EQUIPO</span><h4>Usuarios y roles</h4><p>Organización del personal, perfiles de acceso y responsabilidades.</p></article>
            <article class="module"><span class="index">02 / OFERTA</span><h4>Menú y productos</h4><p>Administración de bebidas, cafés, acompañamientos y categorías.</p></article>
            <article class="module"><span class="index">03 / SERVICIO</span><h4>Mesas</h4><p>Distribución del espacio y seguimiento de la atención en mesa.</p></article>
            <article class="module"><span class="index">04 / OPERACIÓN</span><h4>Pedidos</h4><p>Registro y seguimiento de los pedidos de los clientes.</p></article>
            <article class="module"><span class="index">05 / CONTROL</span><h4>Inventario</h4><p>Organización de insumos y control de existencias.</p></article>
            <article class="module"><span class="index">06 / CAJA</span><h4>Cuentas y pagos</h4><p>Consulta de cuentas y registro de pagos realizados.</p></article>
            <article class="module"><span class="index">07 / RESULTADOS</span><h4>Ventas y reportes</h4><p>Consulta de resultados y apoyo al seguimiento comercial.</p></article>
            <article class="module"><span class="index">08 / COMUNIDAD</span><h4>Eventos</h4><p>Planeación y organización de actividades del establecimiento.</p></article>
        </div>
    </section>
    @if(auth()->user()->esAdministrador())
        <aside class="notice"><strong>Vista de administrador.</strong> Tu rol tiene acceso a la supervisión general del sistema. Los módulos que todavía no cuentan con desarrollo funcional se presentan como áreas previstas, no como operaciones habilitadas.</aside>
    @endif
</main>
<footer>© {{ date('Y') }} Café BLCK CO · Sistema de gestión comercial</footer>
</body>
</html>
