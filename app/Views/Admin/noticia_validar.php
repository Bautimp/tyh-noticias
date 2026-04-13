<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="border-bottom pb-2 text-warning">Validación de Contenido</h2>
        <p class="text-muted">Noticias en estado "Lista para Validación".</p>
    </div>
</div>

<div class="row">
    <?php if(!empty($noticiasPendientes)): ?>
        <?php foreach($noticiasPendientes as $noticia): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-warning">
                    <div class="card-body">
                        <h4 class="card-title"><?= esc($noticia['titulo']) ?></h4>
                        <p class="card-text text-secondary mb-4">
                            <?= esc(substr($noticia['descripcion'], 0, 150)) ?>...
                        </p>
                        
                        <form action="<?= site_url('admin/noticias/procesar-validacion') ?>" method="post" class="bg-light p-3 rounded">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id_noticia" value="<?= $noticia['id_noticia'] ?>">
                            
                            <label class="form-label fw-bold">Acción de Validación:</label>
                            <div class="input-group mb-2">
                                <select name="nuevo_estado" class="form-select" required>
                                    <option value="" disabled selected>Seleccionar decisión...</option>
                                    <option value="Publicada">✅ Aprobar y Publicar</option>
                                    <option value="Para Corrección">❌ Rechazar (Para Corrección)</option>
                                    </select>
                                <button type="submit" class="btn btn-dark">Confirmar</button>
                            </div>
                            <small class="text-muted">Si se publica, la fecha se asignará automáticamente.</small>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-success">No hay noticias pendientes de validación.</div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>