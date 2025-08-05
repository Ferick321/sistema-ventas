<div class="container-fluid">
    <div class="row">
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard
                        </a>
                    </li>
                    
                    <?php if (tieneRol(1)): ?>
                        <!-- Menú para Admin -->
                        <li class="nav-item">
                            <a class="nav-link" href="/modulos/admin/usuarios.php">
                                <i class="bi bi-people me-2"></i>
                                Usuarios
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/modulos/admin/productos.php">
                                <i class="bi bi-box-seam me-2"></i>
                                Productos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/modulos/admin/categorias.php">
                                <i class="bi bi-tags me-2"></i>
                                Categorías
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/modulos/admin/asignaciones.php">
                                <i class="bi bi-clipboard-check me-2"></i>
                                Asignaciones
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/modulos/admin/reportes.php">
                                <i class="bi bi-graph-up me-2"></i>
                                Reportes
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if (tieneRol(2)): ?>
                        <!-- Menú para Empleado -->
                        <li class="nav-item">
                            <a class="nav-link" href="/modulos/empleado/ventas.php">
                                <i class="bi bi-cash-coin me-2"></i>
                                Ventas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/modulos/empleado/clientes.php">
                                <i class="bi bi-person-lines-fill me-2"></i>
                                Clientes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/modulos/empleado/pedidos.php">
                                <i class="bi bi-cart-check me-2"></i>
                                Pedidos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/modulos/empleado/inventario.php">
                                <i class="bi bi-clipboard-data me-2"></i>
                                Mi Inventario
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menú común -->
                    <li class="nav-item">
                        <a class="nav-link" href="/modulos/comun/perfil.php">
                            <i class="bi bi-person me-2"></i>
                            Mi Perfil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/modulos/comun/cambiar_password.php">
                            <i class="bi bi-shield-lock me-2"></i>
                            Cambiar Contraseña
                        </a>
                    </li>
                </ul>
            </div>
        </nav>