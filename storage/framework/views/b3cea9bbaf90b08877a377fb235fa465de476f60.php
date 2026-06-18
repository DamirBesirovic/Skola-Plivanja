

<?php $__env->startSection('sadrzaj'); ?>
<style>
    .stranica-naslov { font-family: 'Bebas Neue', sans-serif; font-size: 2.2rem; color: #03045e; letter-spacing: 1px; margin-bottom: 2rem; }
    .sekcija { margin-bottom: 3rem; }
    .sekcija-naslov { font-size: 1.1rem; font-weight: 500; color: #03045e; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e9ecef; }
    .forma-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    label { display: block; font-size: 0.85rem; font-weight: 500; color: #495057; margin-bottom: 0.4rem; }
    input, select {
        width: 100%; padding: 0.7rem 1rem;
        border: 1.5px solid #dee2e6; border-radius: 8px;
        font-family: inherit; font-size: 0.9rem; outline: none;
        transition: border-color 0.2s;
    }
    input:focus, select:focus { border-color: #0077b6; box-shadow: 0 0 0 3px rgba(0,119,182,0.1); }
    .forma-full { grid-column: 1 / -1; }
    .btn-dodaj {
        padding: 0.75rem 2rem;
        background: #03045e; color: #fff;
        border: none; border-radius: 8px;
        font-family: inherit; font-size: 0.95rem; font-weight: 500;
        cursor: pointer; transition: background 0.2s;
    }
    .btn-dodaj:hover { background: #0077b6; }
    table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    thead tr { background: #f8f9fa; }
    th { text-align: left; padding: 0.75rem 1rem; font-weight: 500; color: #495057; border-bottom: 2px solid #e9ecef; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.5px; }
    td { padding: 0.85rem 1rem; border-bottom: 1px solid #f1f3f5; color: #212529; }
    tr:hover td { background: #f8f9fa; }
    .badge { display: inline-block; padding: 0.2rem 0.65rem; border-radius: 99px; font-size: 0.78rem; font-weight: 500; }
    .badge-admin { background: #caf0f8; color: #03045e; }
    .badge-klijent { background: #e9ecef; color: #495057; }
    .btn-obrisi {
        padding: 0.35rem 0.85rem;
        background: #fff; color: #c1121f;
        border: 1.5px solid #c1121f; border-radius: 6px;
        font-family: inherit; font-size: 0.82rem; font-weight: 500;
        cursor: pointer; transition: all 0.2s;
    }
    .btn-obrisi:hover { background: #ffe0e3; }
    .kartica-forma { background: #fff; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 1.75rem; margin-bottom: 1.5rem; }
    .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 2rem; }
    .stat { background: #fff; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 1.25rem; text-align: center; }
    .stat-broj { font-family: 'Bebas Neue', sans-serif; font-size: 2.5rem; color: #0077b6; line-height: 1; }
    .stat-naziv { font-size: 0.82rem; color: #6c757d; margin-top: 0.25rem; }
</style>

<div class="stranica-naslov">⚙️ Admin Panel</div>

<div class="stats">
    <div class="stat">
        <div class="stat-broj"><?php echo e($casovi->count()); ?></div>
        <div class="stat-naziv">Ukupno časova</div>
    </div>
    <div class="stat">
        <div class="stat-broj"><?php echo e($korisnici->count()); ?></div>
        <div class="stat-naziv">Registrovanih korisnika</div>
    </div>
    <div class="stat">
        <div class="stat-broj"><?php echo e($prijave->count()); ?></div>
        <div class="stat-naziv">Ukupno prijava</div>
    </div>
</div>

<div class="sekcija">
    <div class="sekcija-naslov">Dodaj novi čas</div>
    <div class="kartica-forma">
        <form method="POST" action="/admin/cas">
            <?php echo csrf_field(); ?>
            <div class="forma-grid">
                <div>
                    <label>Naziv časa</label>
                    <input type="text" name="naziv" placeholder="npr. Kurs za početnike" required>
                </div>
                <div>
                    <label>Instruktor</label>
                    <input type="text" name="instruktor" placeholder="Ime instruktora" required>
                </div>
                <div>
                    <label>Datum i vrijeme</label>
                    <input type="datetime-local" name="datum_vrijeme" required>
                </div>
                <div>
                    <label>Maksimalno mjesta</label>
                    <input type="number" name="max_mjesta" min="1" placeholder="npr. 10" required>
                </div>
                <div>
                    <label>Cijena (€)</label>
                    <input type="number" step="0.01" name="cijena" placeholder="npr. 45.00" required>
                </div>
                <div style="display:flex; align-items:flex-end;">
                    <button type="submit" class="btn-dodaj">+ Dodaj čas</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="sekcija">
    <div class="sekcija-naslov">Svi časovi</div>
    <?php if($casovi->isEmpty()): ?>
        <p style="color:#adb5bd; padding:1rem 0;">Nema kreiranih časova.</p>
    <?php else: ?>
        <table>
            <thead><tr>
                <th>Naziv</th><th>Instruktor</th><th>Datum</th><th>Mjesta</th><th>Cijena</th><th>Akcija</th>
            </tr></thead>
            <tbody>
            <?php $__currentLoopData = $casovi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($cas->naziv); ?></td>
                    <td><?php echo e($cas->instruktor); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($cas->datum_vrijeme)->format('d.m.Y. H:i')); ?>h</td>
                    <td><?php echo e($cas->prijave_count); ?> / <?php echo e($cas->max_mjesta); ?></td>
                    <td><?php echo e(number_format($cas->cijena, 2)); ?> €</td>
                    <td>
                        <form method="POST" action="/admin/obrisi/<?php echo e($cas->id); ?>" onsubmit="return confirm('Sigurno obrišeš?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-obrisi">Obriši</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="sekcija">
    <div class="sekcija-naslov">Registrovani korisnici</div>
    <table>
        <thead><tr><th>Ime</th><th>Email</th><th>Rola</th><th>Registrovan</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $korisnici; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($k->name); ?></td>
                <td><?php echo e($k->email); ?></td>
                <td><span class="badge badge-<?php echo e($k->role); ?>"><?php echo e($k->role); ?></span></td>
                <td><?php echo e($k->created_at->format('d.m.Y.')); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<div class="sekcija">
    <div class="sekcija-naslov">Sve prijave</div>
    <?php if($prijave->isEmpty()): ?>
        <p style="color:#adb5bd; padding:1rem 0;">Nema prijava.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Korisnik</th><th>Email</th><th>Čas</th><th>Datum prijave</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $prijave; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($p->korisnik->name); ?></td>
                    <td><?php echo e($p->korisnik->email); ?></td>
                    <td><?php echo e($p->cas->naziv); ?></td>
                    <td><?php echo e($p->created_at->format('d.m.Y. H:i')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\skola_plivanja_intProg\resources\views/admin.blade.php ENDPATH**/ ?>