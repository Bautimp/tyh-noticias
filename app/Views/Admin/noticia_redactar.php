<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="mb-0">Mis Noticias (Editor)</h2>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="<?= site_url('admin/noticias/crear') ?>" class="btn btn-success fw-bold">
            <i class="fas fa-plus"></i> Crear Nueva Noticia
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-warning text-dark fw-bold">
        Noticias Pendientes de Acción (Para Corrección / Borrador)
    </div>
    <div class="card-body p-0">
        <ul class="list-group list-group-flush">
            <?php if(!empty($noticiasEditor)): ?>
                <?php foreach($noticiasEditor as $noticia): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                        <div>
                            <h5 class="mb-1"><?= esc($noticia['titulo']) ?></h5>
                            <small class="text-muted">Estado actual: </small>
                            <span class="badge <?= $noticia['estado_actual'] == 'Para Corrección' ? 'bg-danger' : 'bg-secondary' ?>">
                                <?= esc($noticia['estado_actual']) ?>
                            </span>
                        </div>
                        <div>
                            <a href="<?= site_url('admin/noticias/editar/' . $noticia['id_noticia']) ?>" class="btn btn-outline-primary btn-sm">
                                Modificar
                            </a>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="list-group-item p-4 text-center text-muted">No tienes noticias pendientes de corrección. ¡Buen trabajo!</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?= $this->endSection() ?>