<div class="Polaris-Page">
    <div class="Polaris-Page-Header">
        <div class="Polaris-Page-Header__Content">
            <!-- <div class="Polaris-Page-Header__TitleWrapper">
                <h1 class="Polaris-DisplayText Polaris-DisplayText--sizeLarge">⚙️ Configuración de DLTRANS</h1>
            </div>
            <p class="Polaris-Text--root Polaris-Text--subdued">Administra las credenciales para la API.</p> -->
        </div>
    </div>

    <div class="Polaris-Page__Content">
        <div class="Polaris-Layout">

            <div class="Polaris-Layout__Section Polaris-Layout__Section--twoThirds">
                <form id="settings_form" method="post" action="<?= base_url('shopify/saveSettings') ?>">
                    <!-- <form id="settings_form"> -->
                    <!-- <input type="hidden" name="shop_domain" value="<?= $shop->shop_domain ?>"> -->
                    <div class="Polaris-Card">
                        <div class="Polaris-Card__Header">
                            <h2 class="Polaris-Heading">⚙️ Credenciales DLTRANS</h2>
                            <p class="Polaris-Text--root Polaris-Text--subdued">Contacta al administrador para configurar tus credenciales</p>
                        </div>
                        <div class="Polaris-Card__Section">
                            <div class="Polaris-Labelled__LabelWrapper">
                                <div class="Polaris-Label">
                                    <label id="usernameLabel" htmlFor="username" class="Polaris-Label__Text">Usuario</label>
                                </div>
                            </div>
                            <div class="Polaris-TextField">
                                <input id="username" type="text" name="username" class="Polaris-TextField__Input"
                                    value="<?= htmlspecialchars($credentials->username ?? '') ?>" placeholder="Usuario proporcionado por el equipo DLTRANS para tu tienda" required>
                                <div class="Polaris-TextField__Backdrop"></div>
                            </div>
                            <div class="Polaris-Labelled__LabelWrapper mt-4">
                                <div class="Polaris-Label">
                                    <label id="passwordLabel" htmlFor="password" class="Polaris-Label__Text">Contraseña</label>
                                </div>
                            </div>
                            <div class="Polaris-TextField">
                                <input id="password" type="password" name="password" class="Polaris-TextField__Input"
                                    value="<?= htmlspecialchars($credentials->password_hashed ?? '') ?>" placeholder="Contraseña proporcionada por el equipo DLTRANS para tu tienda" required>
                                <div class="Polaris-TextField__Backdrop"></div>
                            </div>
                            <?php if (!empty($credentials->password_hashed)): ?>
                                <p class="Polaris-Text--root Polaris-Text--subdued Polaris-Text--success">Contraseña guardada y cifrada previamente.</p>
                            <?php else : ?>
                                <p class="Polaris-Text--root Polaris-Text--subdued Polaris-Text--success">Ingresa la contraseña que te suministró el administrador.</p>
                            <?php endif; ?>
                        </div>
                        <div class="Polaris-Card__Section Polaris-Card__Section--subdued" style="text-align: right;">
                            <button type="submit" id="btnSaveSettings" class="Polaris-Button Polaris-Button--primary"><?= (empty($credentials)) ? "Guardar" : "Actualizar"; ?></button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="Polaris-Layout__Section Polaris-Layout__Section--oneThird">
                <div class="Polaris-Card">
                    <div class="Polaris-Card__Header">
                        <h2 class="Polaris-Heading">🚀 Información de la tienda</h2>
                    </div>
                    <div class="Polaris-Card__Section">
                        <?php if ($shopDetails): ?>
                            <div class="Polaris-Stack Polaris-Stack--vertical">
                                <div class="Polaris-Stack__Item">
                                    <p class="Polaris-Text--root Polaris-Text--subdued"><strong class="Polaris-DisplayText Polaris-DisplayText--sizeLarge">Dominio: </strong><?= $shopDetails->domain ?? 'No registra' ?></p>
                                </div>
                                <div class="Polaris-Stack__Item">
                                    <p class="Polaris-Text--root Polaris-Text--subdued"><strong class="Polaris-DisplayText Polaris-DisplayText--sizeLarge">Propietario: </strong><?= $shopDetails->shop_owner ?? 'No registra' ?></p>
                                </div>
                                <div class="Polaris-Stack__Item">
                                    <p class="Polaris-Text--root Polaris-Text--subdued"><strong class="Polaris-DisplayText Polaris-DisplayText--sizeLarge">Correo: </strong><?= $shopDetails->email ?? 'No registra' ?></p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="Polaris-EmptyState">
                                <strong class="Polaris-DisplayText Polaris-DisplayText--sizeLarge">No se encontró información</strong>
                                <p class="Polaris-Text--root">Actualiza los datos de tu tienda para ver los detalles aquí</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>