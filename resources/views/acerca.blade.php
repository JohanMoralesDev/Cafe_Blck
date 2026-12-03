<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acerca del sistema | Café BLCK CO</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{min-height:100vh;background:#f5f0e8;color:#30251f;font-family:Arial,sans-serif}
        header{padding:22px 7%;background:#241914;color:#fff;display:flex;justify-content:space-between;align-items:center;gap:18px}
        header strong{color:#d6a66a;letter-spacing:.16em}
        header a{color:#eadfd4;text-decoration:none;font-size:.9rem}
        main{width:min(850px,88%);margin:65px auto;padding:clamp(25px,6vw,55px);background:#fffdfa;border:1px solid #e6d9cb;border-radius:8px}
        .eyebrow{color:#9b704b;font-size:.72rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase}
        h1{margin:15px 0 20px;font:500 clamp(2rem,5vw,3.1rem) Georgia,serif}
        p{color:#786b60;font-size:.98rem;line-height:1.85;margin-bottom:16px}
        .principles{margin:25px 0 30px;padding-left:20px;color:#5e4b3d;line-height:2}
        .button{display:inline-block;padding:12px 18px;background:#bd895b;color:#241914;text-decoration:none;border-radius:4px;font-weight:700;font-size:.88rem}
        footer{text-align:center;padding:25px;color:#8b7c70;font-size:.78rem}
    </style>
</head>
<body>
<header><strong>CAFÉ BLCK CO</strong><a href="{{ route('dashboard') }}">Volver al panel</a></header>
<main>
    <span class="eyebrow">Acerca del proyecto</span>
    <h1>Una experiencia organizada alrededor del café</h1>
    <p>Café BLCK CO reúne una propuesta de servicio y un sistema de gestión comercial orientado a apoyar las actividades de una cafetería.</p>
    <p>El sistema contempla la organización del equipo de trabajo, los productos del menú, las mesas, los pedidos, el inventario, las cuentas y el seguimiento de las ventas.</p>
    <ul class="principles">
        <li>Acceso al sistema mediante autenticación.</li><li>Perfiles de usuario con roles diferenciados.</li><li>Una estructura preparada para incorporar módulos de operación.</li>
    </ul>
    <a class="button" href="{{ route('dashboard') }}">Regresar al panel principal</a>
</main>
<footer>© {{ date('Y') }} Café BLCK CO</footer>
</body>
</html>
