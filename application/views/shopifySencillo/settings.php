<div class="Polaris-Page">
    <!-- Page Header -->
    <div class="Polaris-Page-Header">
        <h1 class="Polaris-DisplayText">⚙️ Configuración</h1>
        <p class="Polaris-Text--subdued">Administra las opciones de tu aplicación</p>
    </div>

    <!-- Layout -->
    <div class="Polaris-Layout">

        <!-- Sección 1: Datos de la tienda -->
        <div class="Polaris-Layout__Section Polaris-Layout__Section--oneThird">
            <div class="Polaris-Card">
                <div class="Polaris-Card__Header">
                    <h2 class="Polaris-Subheading">Información de la tienda</h2>
                </div>
                <div class="Polaris-Card__Section">
                    <?php if ($shopDetails): ?>
                        <p><strong>Dominio:</strong> <?= $shopDetails->domain ?></p>
                        <p><strong>Email:</strong> <?= $shopDetails->email ?></p>
                        <p><strong>Propietario:</strong> <?= $shopDetails->shop_owner ?></p>
                    <?php else: ?>
                        <div class="Polaris-EmptyState">
                            <h2>No se encontró información</h2>
                            <p>Conecta tu tienda para ver detalles aquí.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sección 2: Preferencias -->
        <div class="Polaris-Layout__Section Polaris-Layout__Section--twoThirds">
            <form method="post" action="<?= site_url('shopify/saveSettings') ?>">
                <div class="Polaris-Card">
                    <div class="Polaris-Card__Header">
                        <h2 class="Polaris-Subheading">Preferencias</h2>
                    </div>
                    <div class="Polaris-Card__Section">

                        <!-- Opción 1: Notificaciones -->
                        <div class="mb-3">
                            <label class="form-label">Notificaciones</label>
                            <select name="notifications" class="form-select">
                                <option value="enabled" selected>Activadas</option>
                                <option value="disabled">Desactivadas</option>
                            </select>
                            <p class="Polaris-Text--subdued">Recibirás alertas por cambios en los pedidos</p>
                        </div>

                        <!-- Opción 2: Idioma -->
                        <div class="mb-3">
                            <label class="form-label">Idioma</label>
                            <select name="language" class="form-select">
                                <option value="es" selected>Español</option>
                                <option value="en">Inglés</option>
                            </select>
                        </div>

                        <!-- Opción 3: Modo Sandbox -->
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="sandbox" id="sandboxCheck">
                            <label class="form-check-label" for="sandboxCheck">
                                Activar modo Sandbox
                            </label>
                            <p class="Polaris-Text--subdued">Usar el entorno de pruebas para integraciones</p>
                        </div>

                    </div>
                    <div class="Polaris-Card__Section text-end">
                        <button type="submit" class="Polaris-Button Polaris-Button--primary">Guardar cambios</button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>