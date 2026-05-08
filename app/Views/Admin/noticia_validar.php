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
            <div class="col-12 mb-4">
                <div class="card shadow-sm border-warning">
                    <div class="card-body">
                        <h4 class="card-title"><?= esc($noticia['titulo']) ?></h4>
                        <p class="card-text text-secondary mb-4">
                            <?= esc(substr($noticia['descripcion'], 0, 1000)) ?>...
                        </p>
                        
                        <?php if (!empty($noticia['imagen'])): ?>
                            <div class="mb-4 text-center">
                                <img src="<?= base_url('uploads/noticias/' . $noticia['imagen']) ?>" 
                                    class="img-fluid rounded shadow-sm" 
                                    alt="<?= esc($noticia['titulo']) ?>"
                                    style="max-height: 500px; width: 100%; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                        
                        <form action="<?= site_url('admin/noticias/procesar-validacion') ?>" method="post" class="bg-light p-3 rounded">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id_noticia" value="<?= $noticia['id_noticia'] ?>">
                            
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold mb-md-0">Acción de Validación:</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="input-group">
                                        <select name="nuevo_estado" class="form-select" required>
                                            <option value="" disabled selected>Seleccionar decisión...</option>
                                            <option value="Publicada">Aprobar y Publicar</option>
                                            <option value="Para Corrección">Para Corrección</option>
                                        </select>
                                        <button type="submit" class="btn btn-dark">Confirmar</button>
                                    </div>
                                </div>
                            </div>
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