<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Škola Plivanja</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --plava:    #0077b6;
            --svijetla: #90e0ef;
            --tamna:    #03045e;
            --bijela:   #f8f9fa;
            --siva:     #e9ecef;
            --tekst:    #212529;
            --uspjeh:   #2d6a4f;
            --greska:   #c1121f;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bijela);
            color: var(--tekst);
            min-height: 100vh;
        }

        nav {
            background: var(--tamna);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
        }

        .nav-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            color: var(--svijetla);
            letter-spacing: 2px;
            text-decoration: none;
        }

        .nav-logo span { color: #fff; }

        .nav-links { display: flex; align-items: center; gap: 0.5rem; }

        .nav-links a {
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            padding: 0.4rem 1rem;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-links a:hover { color: #fff; background: rgba(255,255,255,0.1); }
        .nav-links a.aktivan { color: var(--svijetla); }

        .nav-links .btn-logout {
            background: rgba(193,18,31,0.2);
            color: #ff8fa3;
            border: 1px solid rgba(193,18,31,0.3);
        }

        .nav-links .btn-logout:hover { background: rgba(193,18,31,0.35); color: #fff; }

        .nav-links .btn-admin {
            background: rgba(144,224,239,0.15);
            color: var(--svijetla);
            border: 1px solid rgba(144,224,239,0.3);
        }

        .container { max-width: 1100px; margin: 0 auto; padding: 2.5rem 1.5rem; }

        .poruka-uspjeh {
            background: #d8f3dc; color: var(--uspjeh);
            border-left: 4px solid var(--uspjeh);
            padding: 0.85rem 1.2rem; border-radius: 6px; margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .poruka-greska {
            background: #ffe0e3; color: var(--greska);
            border-left: 4px solid var(--greska);
            padding: 0.85rem 1.2rem; border-radius: 6px; margin-bottom: 1.5rem;
            font-weight: 500;
        }
    </style>
</head>
<body>

<?php if(auth()->guard()->check()): ?>
<nav>
    <a href="/casovi" class="nav-logo">🏊 <span>Škola</span> Plivanja</a>
    <div class="nav-links">
        <a href="/casovi" class="<?php echo e(request()->is('casovi') ? 'aktivan' : ''); ?>">Časovi</a>
        <?php if(Auth::user()->role === 'admin'): ?>
            <a href="/admin" class="btn-admin <?php echo e(request()->is('admin') ? 'aktivan' : ''); ?>">Admin panel</a>
        <?php endif; ?>
        <span style="color:rgba(255,255,255,0.4); font-size:0.85rem;"><?php echo e(Auth::user()->name); ?></span>
        <a href="/logout" class="btn-logout">Odjava</a>
    </div>
</nav>
<?php endif; ?>

<div class="container">
    <?php if(session('uspjeh')): ?>
        <div class="poruka-uspjeh"><?php echo e(session('uspjeh')); ?></div>
    <?php endif; ?>
    <?php if(session('greska')): ?>
        <div class="poruka-greska"><?php echo e(session('greska')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('sadrzaj'); ?>
</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\skola_plivanja_intProg\resources\views/layout.blade.php ENDPATH**/ ?>