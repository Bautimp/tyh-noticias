<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('inicio') ?>">TyH Noticias</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
        <br>
            <?php 
            $roles = session()->get('roles') ?? [];
            ?>

            <ul class="navbar-nav mx-auto align-items-end">
                <?php if(in_array('Editor', $roles) || in_array('Administrador', $roles)): ?>
                    <li class="nav-item mx-3 my-1 my-lg-0">
                        <a class="btn btn-primary text-white w-auto" href="<?= site_url('admin/noticias/redactar') ?>">Redactar Noticia</a>
                    </li>
                <?php endif; ?>

                <?php if(in_array('Validador', $roles) || in_array('Administrador', $roles)): ?>
                    <li class="nav-item mx-3 my-1 my-lg-0">
                        <a class="btn btn-warning text-dark w-auto" href="<?= site_url('admin/noticias/historial') ?>">Historial Noticias</a>
                    </li>
                <?php endif; ?>

                <?php if(in_array('Validador', $roles) || in_array('Administrador', $roles)): ?>
                    <li class="nav-item mx-3 my-1 my-lg-0">
                        <a class="btn btn-warning text-dark w-auto" href="<?= site_url('admin/noticias/pendientes') ?>">Validar Contenido</a>
                    </li>
                <?php endif; ?>

                <?php if(in_array('Administrador', $roles)): ?>
                    <li class="nav-item mx-3 my-1 my-lg-0">
                        <a class="btn btn-info text-dark w-auto" href="<?= site_url('admin/usuarios') ?>">Gestión de Usuarios</a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto align-items-end">
                <?php if(session()->get('logueado')): ?>
                    
                    <li class="nav-item dropdown d-none d-lg-block">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> Hola, <?= session()->get('nombre_usuario') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">Cerrar Sesión</a></li>
                        </ul>
                    </li>

                    <li class="nav-item d-lg-none mx-3 my-1">
                        <a class="btn btn-danger text-white" href="<?= site_url('logout') ?>">Cerrar Sesión</a>
                    </li>

                <?php else: ?>
                    <span class="navbar-text me-3 d-none d-lg-block">Modo Invitado</span>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('login') ?>">Ingresar</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-outline-light btn-sm px-3" href="<?= site_url('registro') ?>">Registrarse</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>