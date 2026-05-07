<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$esEdicion = isset($noticia);

$idNoticia = $esEdicion ? $noticia['id_noticia'] : '';
$titulo    = old('titulo', $esEdicion ? $noticia['titulo'] : '');
$descripcion = old('descripcion', $esEdicion ? $noticia['descripcion'] : '');
$estado    = old('estado_actual', $esEdicion ? $noticia['estado_actual'] : 'Borrador');
?>

<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="mb-0">
            <?= $esEdicion ? 'Editar Noticia' : 'Redactar Nueva Noticia' ?>
        </h2>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="<?= site_url('admin/noticias/redactar') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Volver al Panel
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 mb-5">
    <div class="card-body p-4">
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($estado == 'Para Corrección'): ?>
            <div class="alert alert-warning border-warning">
                <strong><i class="fas fa-exclamation-triangle"></i> Atención:</strong> Esta noticia fue devuelta para su corrección. Realiza los cambios necesarios y vuelve a enviarla a validar.
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/noticias/guardar') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <?php if($esEdicion): ?>
                <input type="hidden" name="id_noticia" value="<?= $idNoticia ?>">
            <?php endif; ?>

            <div class="mb-4">
                <label for="titulo" class="form-label fw-bold">Título de la Noticia <span class="text-danger">*</span></label>
                <input type="text" name="titulo" id="titulo" class="form-control form-control-lg" 
                       value="<?= esc($titulo) ?>" required 
                       minlength="10" maxlength="100"
                       placeholder="Escribe un título llamativo...">
                <div class="form-text">Debe tener entre 10 y 100 caracteres.</div>
            </div>

            <div class="mb-4">
                <label for="descripcion" class="form-label fw-bold">Descripción de la Noticia <span class="text-danger">*</span></label>
                <textarea name="descripcion" id="descripcion" class="form-control" rows="10" 
                          required minlength="50"
                          placeholder="Desarrolla el contenido aquí..."><?= esc($descripcion) ?></textarea>
                <div class="form-text d-flex justify-content-between">
                    <span>Mínimo 50 caracteres para una descripción válida.</span>
                </div>
            </div>

            <div class="mb-4">
                <label for="imagen" class="form-label fw-bold">Imagen de la noticia</label>
                <input type="file" name="imagen" id="imagen" class="form-control">
                <div class="form-text">Formatos permitidos: JPG, PNG. Tamaño máximo: 2MB.</div>
                
                <?php if($esEdicion && !empty($noticia['imagen'])): ?>
                    <div class="mt-2">
                        <small class="text-muted">Imagen actual:</small><br>
                        <img src="<?= base_url('uploads/noticias/' . $noticia['imagen']) ?>" alt="Vista previa" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                <?php endif; ?>
            </div>

            <div class="row mt-5">
                <div class="col-12 text-end bg-light p-3 rounded">
                    <?php if($esEdicion): ?>
                        <button type="submit" name="estado" value="Anulada" class="btn btn-outline-danger btn-lg me-2" onclick="return confirm('¿Estás seguro de anular esta noticia?')">
                            <i class="fas fa-trash me-1"></i> Anular noticia
                        </button>
                    <?php endif; ?>

                    <button type="submit" name="estado" value="Borrador" class="btn btn-secondary btn-lg me-2">
                        <i class="fas fa-save me-1"></i> Guardar Borrador
                    </button>
                    
                    <button type="submit" name="estado" value="Lista para Validación" class="btn btn-success btn-lg fw-bold">
                        <i class="fas fa-paper-plane me-1"></i> Listo para Validar
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>