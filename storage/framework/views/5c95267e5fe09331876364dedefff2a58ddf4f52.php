

<?php $__env->startSection('sadrzaj'); ?>
<style>
    .stranica-naslov {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 2.2rem; color: #03045e; letter-spacing: 1px;
        margin-bottom: 0.25rem;
    }
    .stranica-podnaslov { color: #6c757d; margin-bottom: 2rem; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.25rem; }
    .kartica {
        background: #fff; border-radius: 12px;
        border: 1.5px solid #e9ecef;
        padding: 1.5rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .kartica:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
    .kartica-naziv {
        font-size: 1.15rem; font-weight: 500; color: #03045e; margin-bottom: 0.75rem;
    }
    .kartica-info { font-size: 0.88rem; color: #6c757d; margin-bottom: 0.4rem; display: flex; align-items: center; gap: 0.5rem; }
    .kartica-info span { font-size: 1rem; }
    .kartica-cijena {
        font-size: 1.4rem; font-weight: 700; color: #0077b6;
        margin: 1rem 0 0.75rem;
    }
    .kartica-cijena small { font-size: 0.9rem; font-weight: 400; color: #adb5bd; }
    .mjesta-bar { background: #e9ecef; border-radius: 99px; height: 6px; margin-bottom: 0.4rem; overflow: hidden; }
    .mjesta-bar-fill { height: 100%; border-radius: 99px; background: #0077b6; transition: width 0.4s; }
    .mjesta-bar-fill.puno { background: #c1121f; }
    .mjesta-tekst { font-size: 0.8rem; color: #6c757d; margin-bottom: 1rem; }
    .btn-prijava {
        width: 100%; padding: 0.7rem;
        background: #03045e; color: #fff;
        border: none; border-radius: 8px;
        font-family: inherit; font-size: 0.9rem; font-weight: 500;
        cursor: pointer; transition: background 0.2s;
    }
    .btn-prijava:hover { background: #0077b6; }
    .btn-odjava {
        width: 100%; padding: 0.7rem;
        background: #fff; color: #c1121f;
        border: 1.5px solid #c1121f; border-radius: 8px;
        font-family: inherit; font-size: 0.9rem; font-weight: 500;
        cursor: pointer; transition: all 0.2s;
    }
    .btn-odjava:hover { background: #ffe0e3; }
    .btn-puno {
        width: 100%; padding: 0.7rem;
        background: #e9ecef; color: #adb5bd;
        border: none; border-radius: 8px;
        font-family: inherit; font-size: 0.9rem;
        cursor: not-allowed;
    }
    .badge-prijavljen {
        display: inline-block;
        background: #d8f3dc; color: #2d6a4f;
        font-size: 0.78rem; font-weight: 500;
        padding: 0.2rem 0.65rem; border-radius: 99px;
        margin-bottom: 0.75rem;
    }
    .prazno { text-align: center; padding: 4rem 2rem; color: #adb5bd; }
    .prazno-ikona { font-size: 3rem; margin-bottom: 1rem; }
</style>

<div class="stranica-naslov">🏊 Dostupni časovi</div>
<div class="stranica-podnaslov">Prijavite se na željeni čas plivanja</div>

<?php if($casovi->isEmpty()): ?>
    <div class="prazno">
        <div class="prazno-ikona">🏊</div>
        <p>Trenutno nema dostupnih časova.</p>
        <?php if(Auth::user()->role === 'admin'): ?>
            <p style="margin-top:0.5rem"><a href="/admin" style="color:#0077b6">Dodajte novi čas →</a></p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="grid">
        <?php $__currentLoopData = $casovi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $prijavljen  = in_array($cas->id, $prijave);
                $popunjen    = $cas->prijave_count >= $cas->max_mjesta;
                $procenat    = $cas->max_mjesta > 0 ? ($cas->prijave_count / $cas->max_mjesta) * 100 : 0;
            ?>
            <div class="kartica">
                <?php if($prijavljen): ?>
                    <span class="badge-prijavljen">✓ Prijavljeni ste</span>
                <?php endif; ?>
                <div class="kartica-naziv"><?php echo e($cas->naziv); ?></div>
                <div class="kartica-info"><span>👨‍🏫</span> <?php echo e($cas->instruktor); ?></div>
                <div class="kartica-info"><span>📅</span> <?php echo e(\Carbon\Carbon::parse($cas->datum_vrijeme)->format('d.m.Y. H:i')); ?>h</div>
                <div class="kartica-cijena"><?php echo e(number_format($cas->cijena, 2)); ?> € <small>/ čas</small></div>
                <div class="mjesta-bar">
                    <div class="mjesta-bar-fill <?php echo e($popunjen ? 'puno' : ''); ?>" style="width: <?php echo e($procenat); ?>%"></div>
                </div>
                <div class="mjesta-tekst"><?php echo e($cas->prijave_count); ?> / <?php echo e($cas->max_mjesta); ?> mjesta zauzeto</div>

                <?php if($prijavljen): ?>
                    <form method="POST" action="/odjava/<?php echo e($cas->id); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-odjava">Odjavi se</button>
                    </form>
                <?php elseif($popunjen): ?>
                    <button class="btn-puno" disabled>Nema slobodnih mjesta</button>
                <?php else: ?>
                    <form method="POST" action="/prijava/<?php echo e($cas->id); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-prijava">Prijavi se</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\skola_plivanja_intProg\resources\views/casovi.blade.php ENDPATH**/ ?>