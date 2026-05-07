<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Noticia</li>
            </ol>
        </nav>

        <article class="bg-white p-4 p-md-5 shadow-sm rounded">
            <h1 class="display-5 fw-bold mb-3"><?= esc($noticia['titulo']) ?></h1>
            
            <div class="text-muted mb-4">
                <i class="far fa-calendar-alt me-1"></i> 
                Publicado el: <?= date('d/m/Y', strtotime($noticia['fecha_publicacion'])) ?>
            </div>

            <hr class="my-4">

            <?php if (!empty($noticia['imagen'])): ?>
                <div class="mb-4 text-center">
                    <img src="<?= base_url('uploads/noticias/' . $noticia['imagen']) ?>" 
                         class="img-fluid rounded shadow-sm" 
                         alt="<?= esc($noticia['titulo']) ?>"
                         style="max-height: 500px; width: 100%; object-fit: cover;">
                </div>
            <?php endif; ?>

            <div class="noticia-contenido fs-5 lh-base" style="white-space: pre-line;">
                <?= esc($noticia['descripcion']) ?>
            </div>

            <div class="mt-5 pt-4 border-top">
                <a href="<?= base_url('/') ?>" class="btn btn-dark">
                    <i class="fas fa-chevron-left me-2"></i>Volver a las últimas noticias
                </a>
            </div>
        </article>
    </div>
</div>

<?= $this->endSection() ?>