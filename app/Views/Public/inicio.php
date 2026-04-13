<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="border-bottom pb-2">Últimas Noticias</h2>
    </div>
</div>

<div class="row" id="contenedor-noticias">
    <?php if (!empty($noticias) && is_array($noticias)): ?>
        <?php foreach ($noticias as $noticia): ?>
            <div class="col-md-12 mb-4 noticia-item">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body">
                        <h4 class="card-title fw-bold"><?= esc($noticia['titulo']) ?></h4>
                        <p class="card-text text-secondary">
                            <?= esc(substr($noticia['descripcion'], 0, 200)) ?>...
                        </p>
                        <a href="<?= site_url('noticia/' . $noticia['id_noticia']) ?>" class="btn btn-outline-primary btn-sm">Leer nota completa</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Aún no hay noticias publicadas en el portal.</div>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($noticias) && count($noticias) >= 5): ?>
<div class="row mt-2 mb-5">
    <div class="col-12 text-center">
        <button id="btn-cargar-mas" class="btn btn-dark px-4 py-2">Cargar más noticias</button>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>