<div class="modal fade" id="ModalEnviarCorreoCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 95vw; margin-top: .5rem;">
        <div class="modal-content">

            <div class="card ribbon-box shadow-none mb-lg-0">
                <div class="card-body" style="position: relative;">

                    <div class="ribbon ribbon-secondary py-0 ribbon-shape d-flex align-items-center">
                        Envio de Correos <i class="ri-mail-send-line fs-18 mx-1"></i>
                    </div>

                    <?php if ($estado_actual): ?>
                        <span class="fs-14 mt-2 mx-2" style="position: absolute; top: 0; right: 0;">
                            <span class="badge" style="background-color: <?= $estado_actual['CatColor'] ?>;">
                                <i class="<?= $estado_actual['icono'] ?>"></i>
                                ESTADO <?= htmlspecialchars($estado_actual['estados_nombre']) ?>
                            </span>
                        </span>
                    <?php endif; ?>
                    <br>
                    <div class="bg-light rounded p-2 border mt-2 text-center">
                        <span class="text-muted fs-16">
                            Los siguientes documentos serán enviados al cliente
                        </span>
                        <strong class="mb-0 fs-16 fw-bold text-dark">
                            <?= htmlspecialchars(strtoupper($client_rs ?? '')) ?>
                        </strong>
                    </div>
                </div>
            </div>
            <div class="modal-body">
                <div class="d-flex gap-3" style="height: 500px;">

                    <!-- Lista de documentos -->
                    <div style="width: 25rem; border-right: 1px solid #ddd; overflow-y: auto; border:.1rem solid #ddd; border-radius: .7rem;">

                        <p class="fw-bold fs-13 px-2 pt-2">Informacion asociada al cliente:</p>

                        <?php if ($_SESSION['sector_id'] == '4'): ?>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-light text-dark fs-11 border-dark mx-2" style="width: 6.5rem;">
                                    <span class="text-danger">*</span> Correo cliente
                                </span>
                                <input type="text" id="correo_envio_email" name="correo_envio_email"
                                    class="form-control form-control-sm" style="width: 16rem;"
                                    value="<?= htmlspecialchars($correo_envio_cliente ?? '') ?>"
                                    autocomplete="new-password">
                            </div>
                            <div class="d-flex align-items-center mt-1">
                                <span class="badge bg-light text-dark fs-11 border-dark mx-2" style="width: 6.5rem;">
                                    <span class="text-danger">*</span> Correos CC
                                </span>
                                <textarea class="form-control form-control-sm" id="correo_envio_email_copias"
                                    name="correo_envio_email_copias"
                                    style="width: 16rem; height: 3rem;"><?= htmlspecialchars($correo_envio_cliente_copias ?? '') ?></textarea>
                            </div>
                            <div class="alert alert-info alert-dismissible fade show" role="alert" style="margin-top: 0.1rem; margin-bottom: 0.1rem; font-size: 0.75rem;">
                                <strong>Múltiples correos se deben separar con coma (,)</strong>
                                <br>
                                <code style="background: rgba(0,0,0,0.1); padding: 2px 6px; border-radius: 3px; font-size: .9rem;">prueba@gmail.com, prueba2@gmail.com</code>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <hr>
                        <?php endif; ?>
                            <?php
                            $archivos = [];
                            $carpeta  = '';
                            $doc      = null;

                            if (!empty($documentos_envio_cliente)) {
                                $doc      = $documentos_envio_cliente[0];
                                $carpeta  = $doc['carpeta_documentos_proy'];
                                $archivos = array_filter(explode(',', $doc['documento']));
                            }
                            $existe_carpeta = $carpeta !== '' && is_dir(BASE_PATH . "View/Home/Public/Uploads/Proyectos/" . $carpeta);
                            ?>

                        <?php if (!empty($archivos) && !$existe_carpeta): ?>
                            
                            <p class="fs-12 px-2 mb-1" style="color:#f06548;">Los Comprimidos y sus claves fueron eliminados por la ley de propiedad intelectual</p> <?php endif; ?>

                        <?php if (!empty($archivos)): ?>
                            <span class="badge bg-light text-dark fs-11 px-2 mb-1 mt-1 mx-2"><span class="text-danger">*</span> Fecha de carga de los Docs: <span class="fs-12 border"><?= htmlspecialchars($doc['fech_crea']) ?></span></span>
                            <?php foreach ($archivos as $archivo): ?>
                                <?php
                                $ext   = strtolower(pathinfo(trim($archivo), PATHINFO_EXTENSION));
                                $icono = match ($ext) {
                                    'pdf'                => 'ri-file-pdf-line text-danger',
                                    'doc', 'docx'        => 'ri-file-word-line text-primary',
                                    'xls', 'xlsx'        => 'ri-file-excel-line text-success',
                                    'jpg', 'jpeg', 'png' => 'ri-image-line text-warning',
                                    'zip'                => 'ri-file-zip-line text-secondary',
                                    default              => 'ri-file-line text-muted'
                                };
                                ?>
                                <div class="d-flex align-items-center gap-2 px-2 py-1">
                                    <i class="<?= $icono ?> fs-16"></i>
                                    <span class="fs-12" style="word-break: break-all;"><?= htmlspecialchars(trim($archivo)) ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted fs-13 px-2">Sin documentos adjuntos</p>
                        <?php endif; ?>

                        <hr>
                        <span class="badge bg-light text-dark fs-11 border-dark mx-2"><span class="text-danger">*</span> Historial de envíos:</span>
                        <div class="card-body" style="width: 100%; overflow-y: auto; padding: 1rem;">

                            <?php if (!empty($datos_envios_agrupados)): ?>
                                <?php foreach ($datos_envios_agrupados as $idx => $val): ?>

                                    <div class="rounded p-2 mb-2" style="background:#fafafa; border:.1rem solid #8d8d8d">
                                        <span class="badge bg-light text-dark fs-10 mb-1">Envío #<?= count($datos_envios_agrupados) - $idx ?></span>
                                        <!-- CORREO AL CLIENTE -->
                                        <div class="fs-13" id="correo_item_<?= intval($val['id']) ?>">
                                            <span class="text-muted fs-11"><strong class="text-dark">Cliente: </strong></span>
                                            <span class="text-muted fs-11"><?= htmlspecialchars($val['correo'] ?? '') ?></span>
                                            <span class="badge_status_<?= intval($val['id']) ?> <?= $val['status_envio'] == 'OK' ? 'badge bg-success text-light' : 'badge bg-danger text-light' ?> ms-1">
                                                <?= htmlspecialchars($val['status_envio']) ?>
                                            </span><br>
                                            <span class="text-muted fs-11"><strong class="text-dark">Remitente: </strong><?= htmlspecialchars($val['smtp_user']) ?></span><br>
                                            <span class="text-muted fs-11"><strong class="text-dark">Send: </strong><?= htmlspecialchars($val['usu_nom']) ?> - <?= htmlspecialchars($val['sector_nombre']) ?></span><br>
                                            <span class="text-muted fs-11"><strong class="text-dark">Fecha: </strong> <?= htmlspecialchars(date('d-m-Y H:i', strtotime($val['fech_crea']))) ?></span><br>

                                            <?php if ($_SESSION['sector_id'] == '4'): ?>
                                                <?php if (!empty($val['ruta_comprimido']) && is_file(ZIP_PATH . basename($val['ruta_comprimido']))): ?>
                                                    <a onclick="ver_id_pg(<?php echo $val['id_proyecto_gestionado'] ?>)" href="<?= htmlspecialchars(ZIP_URL . basename($val['ruta_comprimido'])) ?>" download class="text-decoration-none fs-13">
                                                        <i class="ri-download-2-line"></i> Descargar ZIP
                                                    </a> <i class="fa-solid fa-file-zipper"></i>
                                                    </a><br>
                                                <?php endif; ?>
                                                <?php if (!empty($val['clave_comprimido'])): ?>
                                                    <span class="fs-11"><strong>Clave: </strong><?= htmlspecialchars($val['clave_comprimido']) ?></span><br>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            <?php if (!empty($val['fech_actualizacion'])): ?>
                                                <span class="badge bg-success text-light fs-10 mt-1 d-inline-block">
                                                    <i class="ri-mail-check-line"></i> Enviado por otro medio
                                                </span>
                                                <span class="text-muted fs-10"><?= htmlspecialchars(date("d-m-Y H:i", strtotime($val['fech_actualizacion'])) . " " . date("H:m", strtotime($val['fech_actualizacion'])) . "hs") ?></span> <?php elseif ($_SESSION['sector_id'] == '4' && $val['status_envio'] == 'ERROR'): ?>
                                                <span><strong class="fs-11">Reenviar por otro medio: </strong>
                                                    <i class="ri-mail-send-line"
                                                        type="button"
                                                        onclick='reenviar_correo(<?= intval($val["id"]) ?>)'
                                                        style="font-size:.9rem; color:#0d6efd; cursor:pointer;"
                                                        onmouseover="this.style.filter='brightness(1.2)';"
                                                        onmouseout="this.style.filter='brightness(1)';"></i>
                                                </span>
                                            <?php endif; ?>
                                            <br> <br>
                                        </div>

                                        <!-- COPIAS del mismo envío -->
                                        <?php $copias = $internos_por_desc[$val['id']] ?? []; ?>
                                        <?php if (!empty($copias)): ?>
                                            <div class="mt-1 ps-2 border-start border-secondary">
                                                <?php
                                                // Verificar si TODAS las copias están OK o ya fueron reenviadas
                                                $todas_ok = array_reduce($copias, fn($carry, $c) =>
                                                $carry && ($c['status_envio'] == 'OK' || !empty($c['fech_actualizacion'])), true);

                                                // IDs de copias pendientes/error para el reenvío
                                                $ids_pendientes = array_column(
                                                    array_filter($copias, fn($c) =>
                                                    in_array($c['status_envio'], ['ERROR', 'PENDIENTE']) && empty($c['fech_actualizacion'])),
                                                    'id'
                                                );
                                                ?>
                                                <?php foreach ($copias as $copia): ?>
                                                    <div class="fs-12 my-1" id="correo_interno_item_<?= intval($copia['id']) ?>">
                                                        <strong>Copia:</strong> <?= htmlspecialchars($copia['correo']) ?>
                                                        <span class="badge_status_interno_<?= intval($copia['id']) ?> <?= $copia['status_envio'] == 'OK' ? 'badge bg-success text-light' : ($copia['status_envio'] == 'PENDIENTE' ? 'badge bg-warning text-dark' : 'badge bg-danger text-light') ?> fs-10">
                                                            <?= htmlspecialchars($copia['status_envio']) ?>
                                                        </span><br>
                                                        <span class="text-muted fs-10">Fecha: <?= htmlspecialchars(date('d-m-Y H:i', strtotime($copia['fech_crea']))) ?></span>
                                                    </div>
                                                <?php endforeach; ?>
                                                <?php if ($_SESSION['sector_id'] == '4' && !empty($ids_pendientes)): ?>
                                                    <div class="mt-1">
                                                        <strong class="fs-11">Reenviar copias: </strong>
                                                        <i class="ri-mail-send-line ms-1"
                                                            type="button"
                                                            onclick='reenviar_copias(<?= htmlspecialchars(json_encode($ids_pendientes)) ?>)'
                                                            style="font-size:.9rem; color:#0d6efd; cursor:pointer;"
                                                            onmouseover="this.style.filter='brightness(1.2)';"
                                                            onmouseout="this.style.filter='brightness(1)';"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="fs-13 text-muted">Sin envíos registrados</p>
                            <?php endif; ?>

                        </div>
                    </div>

                    <!-- Previsualizador -->
                    <div class="flex-grow-1" style="overflow-y: auto;">
                        <?php if (!empty($archivos) && $existe_carpeta): ?>
                            <?php foreach ($archivos as $archivo): ?>
                                <?php
                                $ext      = strtolower(pathinfo(trim($archivo), PATHINFO_EXTENSION));
                                $url_arch = URL . "View/Home/Public/Uploads/Proyectos/" . $carpeta . "/" . trim($archivo);
                                ?>
                                <div class="mb-3">
                                    <p class="fs-12 text-muted mb-1"><?= htmlspecialchars(trim($archivo)) ?></p>
                                    <?php if ($ext === 'pdf'): ?>
                                        <iframe src="<?= $url_arch ?>" style="width:100%; height:400px; border:1px solid #ddd; border-radius:5px;"></iframe>
                                    <?php elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                                        <img src="<?= $url_arch ?>" style="max-width:100%; border-radius:5px;">
                                    <?php else: ?>
                                        <div class="d-flex align-items-center gap-2 p-3 border rounded">
                                            <i class="ri-file-line fs-24 text-muted"></i>
                                            <span class="fs-13"><?= htmlspecialchars(trim($archivo)) ?></span>
                                            <a id="btn_descarga_zip()" href="<?= $url_arch ?>" download class="btn btn-sm btn-outline-primary ms-auto">
                                                <i class="ri-download-line"></i> Descargar
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php elseif (!empty($archivos)): ?>
                            <div class="d-flex align-items-center justify-content-center h-100 text-center p-4 rounded bg-light" style="border:.1rem solid #f06548;">
                                <span style="color:#f06548;">Estos documentos fueron eliminados por la ley de propiedad intelectual</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if ($_SESSION['sector_id'] == '4' && !empty($archivos) && $existe_carpeta): ?>
                <div class="modal-footer">
                    <input type="hidden" hidden name="pais_id_valor" id="pais_id_valor" value="<?php echo $pais_id ?? 0 ?>">
                    <button class="btn btn-sm btn-primary" id="btn_enviar_correo_cliente">
                        <span id="btn_enviar_texto">Enviar Correo</span>
                        <span id="btn_enviar_spinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>