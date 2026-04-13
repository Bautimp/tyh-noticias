<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">TyH Noticias</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/') ?>">Inicio</a>
                </li>

                <?php if(session()->get('rol') == 'Editor'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/noticias/crear') ?>">Redactar Noticia</a>
                    </li>
                <?php endif; ?>

                <?php if(session()->get('rol') == 'Validador'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/noticias/pendientes') ?>">Validar Contenido</a>
                    </li>
                <?php endif; ?>

                <?php if(session()->get('rol') == 'Admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/usuarios') ?>">Gestión de Usuarios</a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav">
                <?php if(session()->get('logueado')): ?>
                    <li class="nav-item dropdown">
                        <?php if(session()->get('logueado')): ?>
                            <span class="nav-link">Hola, <?= session()->get('nombre_usuario') ?></span>
                        <?php else: ?>
                            <span class="nav-link">Modo Invitado</span>
                            <a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm">Iniciar Sesión</a>
                        <?php endif; ?>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= base_url('logout') ?>">Cerrar Sesión</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('login') ?>">Ingresar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary btn-sm text-white ms-lg-2" href="<?= base_url('registro') ?>">Registrarse</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>