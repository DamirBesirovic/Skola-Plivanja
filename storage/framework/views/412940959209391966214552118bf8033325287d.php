<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijava — Škola Plivanja</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            background: #03045e;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .wave-bg {
            position: fixed; inset: 0; z-index: 0; overflow: hidden;
        }
        .wave-bg svg { width: 100%; height: 100%; }
        .card {
            position: relative; z-index: 1;
            background: rgba(255,255,255,0.97);
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%; max-width: 400px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        }
        .logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem; color: #03045e;
            letter-spacing: 2px; margin-bottom: 0.25rem;
        }
        .logo span { color: #0077b6; }
        .subtitle { color: #6c757d; font-size: 0.9rem; margin-bottom: 2rem; }
        h2 { font-size: 1.3rem; font-weight: 500; margin-bottom: 1.5rem; color: #212529; }
        label { display: block; font-size: 0.85rem; font-weight: 500; color: #495057; margin-bottom: 0.4rem; }
        input {
            width: 100%; padding: 0.75rem 1rem;
            border: 1.5px solid #dee2e6; border-radius: 8px;
            font-family: inherit; font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            margin-bottom: 1.1rem; outline: none;
        }
        input:focus { border-color: #0077b6; box-shadow: 0 0 0 3px rgba(0,119,182,0.15); }
        .btn {
            width: 100%; padding: 0.85rem;
            background: #03045e; color: #fff;
            border: none; border-radius: 8px;
            font-family: inherit; font-size: 1rem; font-weight: 500;
            cursor: pointer; transition: background 0.2s, transform 0.1s;
            margin-top: 0.5rem;
        }
        .btn:hover { background: #0077b6; }
        .btn:active { transform: scale(0.98); }
        .link { text-align: center; margin-top: 1.2rem; font-size: 0.9rem; color: #6c757d; }
        .link a { color: #0077b6; text-decoration: none; font-weight: 500; }
        .greska {
            background: #ffe0e3; color: #c1121f;
            border-left: 4px solid #c1121f;
            padding: 0.75rem 1rem; border-radius: 6px;
            margin-bottom: 1rem; font-size: 0.9rem;
        }
    </style>
</head>
<body>
<div class="wave-bg">
    <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <rect width="1440" height="900" fill="#03045e"/>
        <path d="M0 600 Q360 500 720 600 Q1080 700 1440 600 L1440 900 L0 900Z" fill="#023e8a" opacity="0.7"/>
        <path d="M0 700 Q360 620 720 700 Q1080 780 1440 700 L1440 900 L0 900Z" fill="#0077b6" opacity="0.5"/>
        <path d="M0 800 Q360 740 720 800 Q1080 860 1440 800 L1440 900 L0 900Z" fill="#90e0ef" opacity="0.25"/>
    </svg>
</div>
<div class="card">
    <div class="logo">🏊 <span>Škola</span> Plivanja</div>
    <div class="subtitle">Dobrodošli nazad!</div>
    <h2>Prijava na sistem</h2>

    <?php if(session('greska')): ?>
        <div class="greska"><?php echo e(session('greska')); ?></div>
    <?php endif; ?>

    <form method="POST" action="/login">
        <?php echo csrf_field(); ?>
        <label>Email adresa</label>
        <input type="email" name="email" placeholder="vasa@email.com" required value="<?php echo e(old('email')); ?>">

        <label>Lozinka</label>
        <input type="password" name="password" placeholder="••••••••" required>

        <button type="submit" class="btn">Prijavi se</button>
    </form>
    <div class="link">Nemate nalog? <a href="/register">Registrujte se</a></div>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\skola_plivanja_intProg\resources\views/login.blade.php ENDPATH**/ ?>