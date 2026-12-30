<?php
require_once __DIR__ . "/../../../../../Config/Conexion.php";
require_once __DIR__ . "/../../../../../Config/Config.php";
if (isset($_SESSION['usu_id'])) {
    require_once __DIR__ . "/../../../../../Model/Clases/Headers.php";
    require_once __DIR__ . "/../../../../../Model/Clases/Openssl.php";
    require_once __DIR__ . "/../../../../../Model/Proyectos.php";
    $proyectos = new Proyectos();
    $sectores = $proyectos->get_sectores();

    Headers::get_cors();
?>
    <?php
    include_once __DIR__ . "/../../../Public/Template/head.php";
    include_once __DIR__ . "/../../../Public/Template/main_content.php";

    ?>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-light">
                        <?php if ($_SESSION['sector_id'] == "4"): ?>
                            <span class="fs-12 badge bg-primary text-light">Gestion de Proyectos<span class="badge bg-dark text-light"
                                    id="client_id_consultar_proyectos"></span>
                            </span>
                        <?php else: ?>
                            <span class="fs-12 badge bg-primary text-light">Proyectos<span class="badge bg-dark text-light"
                                    id="client_id_consultar_proyectos"></span>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- end page title -->
        </div>
        <!-- container-fluid -->

        <?php
        if ($_SESSION['sector_id'] == "4" || $_SESSION['sector_id'] == 9):
        ?>
            <!-- container-fluid -->
            <div class="col-lg-12" style="margin-left: 5px;">
                <div class="card-body p-0">
                    <ul class="nav nav-pills arrow-navtabs nav-success bg-light mb-3" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tab_borradores" role="tab"
                                aria-selected="true">
                                <span class="d-block d-sm-none"><i class="mdi mdi-home-variant"></i></span>
                                <span class="d-none d-sm-block">Borradores</span>
                            </a>
                        </li>
                        <?php if (isset($_SESSION['sector_id']) && $_SESSION['sector_id'] == "4"): ?>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#tab_recurrencia" role="tab" aria-selected="true">
                                    <span class="d-block d-sm-none"><i class="mdi mdi-home-variant"></i></span>
                                    <span class="d-none d-sm-block">Recurrentes</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab_en_proceso" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="mdi mdi-account"></i></span>
                                <span class="d-none d-sm-block">En Curso</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab_bitacora" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="mdi mdi-account"></i></span>
                                <span class="d-none d-sm-block">Bitacora</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab_realizados" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="mdi mdi-account"></i></span>
                                <span class="d-none d-sm-block">Realizados por Sector</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab_cross_sell_sectores" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="mdi mdi-account"></i></span>
                                <span class="d-none d-sm-block">Cross-Sell</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab_total" role="tab" aria-selected="false">
                                <span class="d-block d-sm-none"><i class="mdi mdi-account"></i></span>
                                <span class="d-none d-sm-block">Total Clientes</span>
                            </a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content text-muted">

                        <div class="tab-pane active" id="tab_borradores" role="tabpanel">
                            <div class="card card-body">
                                <table id="table_proyectos_borrador" style="text-align: center; width: 100%;">
                                    <thead style="text-align: center;">
                                        <tr style="text-align: center;">
                                            <th style="width: 100px;text-align: center;">PRIORIDAD</th>
                                            <th style="width: 100px;text-align: center;">INICIO</th>
                                            <th style="width: 300px;text-align: center;">CLIENTE</th>
                                            <th style="width: 100px;text-align: center;">REFERENCIA</th>
                                            <th style="width: 100px;text-align: center;">PM</th>
                                            <th style="width: 20px;text-align: center;">RECURRENCIA</th>
                                            <th style="width: 20px;text-align: center;">RETEST</th>
                                            <th style="width: 20px;text-align: center;">SECTOR</th>
                                            <th style="width: 20px;text-align: center;">PRODUCTO</th>
                                            <th style="width: 20px;text-align: center;">ASIGNADO</th>
                                            <?php if ($_SESSION['sector_id'] != 9): ?>
                                                <th style="width: 10px;text-align: center;">GESTIONAR</th>
                                            <?php endif; ?>
                                            <!-- <th style="width: 30px;text-align: center;"></th> -->
                                        </tr>
                                    </thead>
                                    <tbody style="text-align: center;">
                                        <tr style="text-align: center;">
                                            <td style="width: 100px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <?php if ($_SESSION['sector_id'] != 9): ?>
                                                <td style="width: 30px;"></td>
                                            <?php endif; ?>
                                            <!-- <td style="width: 30px;"></td> -->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <?php if (isset($_SESSION['sector_id']) && $_SESSION['sector_id'] == "4"): ?>
                            <div class="tab-pane" id="tab_recurrencia" role="tabpanel">
                                <div class="card card-body">
                                    <table id="table_proyectos_recurrencia" style="text-align: center; width: 100%;">
                                        <thead style="text-align: center;">
                                            <tr style="text-align: center;">
                                                <th style="width: 400px;text-align: center;">CLIENTE</th>
                                                <th style="width: 20px;text-align: center;">SECTOR</th>
                                                <th style="width: 20px;text-align: center;">PRODUCTO</th>
                                                <th style="width: 20px;text-align: center;">TOTAL</th>
                                                <th style="width: 20px;text-align: center;">UTILIZADAS</th>
                                                <th style="width: 10px;text-align: center;">GESTIONAR</th>
                                                <!-- <th style="width: 30px;text-align: center;"></th> -->
                                            </tr>
                                        </thead>
                                        <tbody style="text-align: center;">
                                            <tr style="text-align: center;">
                                                <td style="width: 30px;"></td>
                                                <td style="width: 30px;"></td>
                                                <td style="width: 30px;"></td>
                                                <td style="width: 30px;"></td>
                                                <td style="width: 30px;"></td>
                                                <td style="width: 30px;"></td>
                                                <!-- <td style="width: 30px;"></td> -->
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        <?php endif; ?>

                        <div class="tab-pane" id="tab_total" role="tabpanel">
                            <div class="card card-body">
                                <ul class="nav nav-pills arrow-navtabs nav-success mb-3" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active py-1 px-2" data-bs-toggle="tab" href="#tab_total_clientes" role="tab" aria-selected="true">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-account"></i></span>
                                            <span class="d-none d-sm-block">Total Clientes</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link py-1 px-2" data-bs-toggle="tab" href="#eliminar_documentacion" role="tab" aria-selected="false">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-account"></i></span>
                                            <span class="d-none d-sm-block">Purgar Proyectos</span>
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <!-- TOTAL CLIENTES -->
                                    <div class="tab-pane active" id="tab_total_clientes" role="tabpanel">
                                        <?php if ($_SESSION['sector_id'] != 9): ?>
                                            <div style="display: flex; justify-content: end; height: 1.5rem;">
                                                <span class="mb-4"><span class="badge bg-primary fs-12">Reporte Clientes</span><i onclick="mdlDescargarExcelProyectosTotal()" class="ri-file-excel-2-fill text-success fs-22" type="button" title="Descargar documento"></i></span>
                                            </div>
                                        <?php endif; ?>
                                        <table id="table_proyectos_total_calidad" style="text-align: center; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 400px;text-align: center;">CLIENTE</th>
                                                    <th style="width: 20px;text-align: center;">PROYECTOS</th>
                                                    <th style="width: 20px;text-align: center;">VER</th>
                                                </tr>
                                            </thead>
                                            <tbody style="text-align: center;"></tbody>
                                        </table>
                                        <p style="font-style: italic;" class="text-center mt-5 mx-3 text-danger">Los proyectos presentes corresponden a la nueva version de <strong>Tasking</strong></p>
                                    </div>

                                    <!-- ELIMINAR DOCUMENTACION -->
                                    <div class="tab-pane border rounded-2 p-2" id="eliminar_documentacion" role="tabpanel">
                                        <div class="d-flex justify-content-end">
                                            <button id="btn_modal_eliminar_documentacion" class="mb-5 mx-3 btn btn-sm btn-danger">Proyectos <i class="ri-delete-bin-2-fill text-light fs-18"></i></button>
                                        </div>
                                        <table id="table_purga" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>USUARIO</th>
                                                    <th>SECTOR</th>
                                                    <th>ESTADO</th>
                                                    <th>AÑOS ANTIGÜEDAD APLICADO</th>
                                                    <th>PROYECTOS</th>
                                                    <th>FECHA</th>
                                                    <th>VER</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                        <p class="text-center mt-5 mx-3 text-danger bg-light py-2 fs-14">Los datos presentes corresponden al historico de acciones de Eliminacion de Documentacion de proyectos realizados a clientes</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab_en_proceso" role="tabpanel">
                            <div class="card card-body">
                                <table id="table_proyectos_en_proceso" style="text-align: center; width: 100%;">
                                    <thead style="text-align: center;">
                                        <tr style="text-align: center;">
                                            <th style="width: 200px;text-align: center;">CLIENTE</th>
                                            <th style="width: 10px;text-align: center;">REFERENCIA</th>
                                            <th style="width: 100px;text-align: center;">PM</th>
                                            <th style="width: 10px;text-align: center;">RECURRENTE</th>
                                            <th style="width: 10px;text-align: center;">RETEST</th>
                                            <th style="width: 10px;text-align: center;">SECTOR</th>
                                            <th style="width: 10px;text-align: center;">PRODUCTO</th>
                                            <th style="width: 10px;text-align: center;">TIPO</th>
                                            <th style="width: 10px;text-align: center;">HS</th>
                                            <th style="width: 10px;text-align: center;">ASIGNADO</th>
                                            <th style="width: 10px; text-align: center;">ESTADO</th>
                                            <?php if ($_SESSION['sector_id'] != 9): ?>
                                                <th style="width: 10px;text-align: center;">VER</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody style="text-align: center;">
                                        <tr style="text-align: center;">
                                            <td style="width: 10px;"></td>
                                            <td style="width: 300px;"></td>
                                            <td style="width: 10px;"></td>
                                            <td style="width: 10px;"></td>
                                            <td style="width: 10px;"></td>
                                            <td style="width: 10px;"></td>
                                            <td style="width: 10px;"></td>
                                            <td style="width: 10px;"></td>
                                            <td style="width: 10px;"></td>
                                            <td style="width: 10px;"></td>
                                            <td style="width: 10px;"></td>
                                            <?php if ($_SESSION['sector_id'] != 9): ?>
                                                <td style="width: 10px;"></td>
                                            <?php endif; ?>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab_realizados" role="tabpanel">
                            <div class="card card-body">
                                <table id="table_proyectos_realizados" style="text-align: center; width: 100%;">
                                    <thead style="text-align: center;">
                                        <tr style="text-align: center;">
                                            <th style="width: 300px;text-align: center;">INICIO</th>
                                            <th style="width: 300px;text-align: center;">FINAL</th>
                                            <th style="width: 300px;text-align: center;">TITULO</th>
                                            <th style="width: 100px;text-align: center;">PM</th>
                                            <th style="width: 100px;text-align: center;">SECTOR</th>
                                            <th style="width: 30px;text-align: center;">PRODUCTO</th>
                                            <th style="width: 30px;text-align: center;">TIPO</th>
                                            <th style="width: 30px;text-align: center;">HS</th>
                                            <th style="width: 30px;text-align: center;">ASIGNADO</th>
                                            <?php if ($_SESSION['sector_id'] != 9): ?>
                                                <th style="width: 30px;text-align: center;">VER</th>
                                                <th style="width: 30px;text-align: center;">ACCION</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody style="text-align: center;">
                                        <tr style="text-align: center;">
                                            <td style="width: 300px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <?php if ($_SESSION['sector_id'] != 9): ?>
                                                <td style="width: 30px;"></td>
                                                <td style="width: 30px;"></td>
                                            <?php endif; ?>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab_cross_sell_sectores" role="tabpanel">
                            <div class="card card-body">
                                <?php if ($_SESSION['sector_id'] != 9): ?>
                                    <div style="display: flex; justify-content: end; height: 1.5rem;">
                                        <span class="mb-4"><span class="badge bg-primary fs-12">Reporte Cross-Sell <i class="ri-exchange-dollar-fill fs-16 fw-normal text-warning"></i> </span><i onclick="mdlDescargarExcelProyectosCrossSell()" class="ri-file-excel-2-fill text-success fs-22" type="button" title="Descargar excel"></i></span>
                                    </div>
                                <?php endif; ?>
                                <table id="table_cross_sell_sectores" style="text-align: center; width: 100%;">
                                    <thead style="text-align: center;">
                                        <tr style="text-align: center;">
                                            <th style="width: 300px;text-align: center;">CLIENTE</th>
                                            <th style="width: 300px;text-align: center;">CUIT</th>
                                            <th style="width: 300px;text-align: center;">SECTORES <br> CONTRATADOS</th>
                                            <th style="width: 30px;text-align: center;">SECTORES <br> SIN CONTRATAR</th>
                                            <th style="width: 15px;text-align: center;">PERIODO</th>
                                        </tr>
                                    </thead>
                                    <tbody style="text-align: center;">
                                        <tr style="text-align: center;">
                                            <td style="width: 300px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 15px;"></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <p style="font-style: italic;" class="text-center mt-5 mx-3 text-danger">Este reporte identifica <strong>Clientes</strong> con servicios contratados en el <strong>año en curso (<?php echo date('Y') ?>) </strong> que aún no tienen cobertura completa en todos los sectores <strong>(Ethical Hacking</strong>, <strong>SOC</strong> y <strong>SASE)</strong>, representando una oportunidad de expansión comercial.</p>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab_bitacora" role="tabpanel">
                            <div class="card card-body">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <!-- Filtro por sector -->
                                    <div class="d-flex align-items-center gap-2">

                                        <label for="filtroSectorBitacora" class="mb-0">
                                            <i class="ri-filter-3-line"></i> Sector:
                                        </label>

                                        <select id="filtroSectorBitacora" class="form-select form-select-sm" style="width: 220px;">
                                            <option value="">TODOS LOS SECTORES</option>
                                            <?php foreach ($sectores as $key => $val): ?>
                                                <option value="<?= $val['sector_id'] ?>">
                                                    <?= $val['sector_nombre'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        
                                    </div>

                                    <!-- Reporte Bitácora -->
                                    <?php if ($_SESSION['sector_id'] != 9): ?>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="badge bg-primary fs-12">
                                                Reporte Bitacora
                                                <i class="ri-exchange-dollar-fill fs-16 fw-normal text-warning"></i>
                                            </span>
                                            <i onclick="mdlDescargarExcelProyectosBitacora()"
                                                class="ri-file-excel-2-fill text-success fs-22"
                                                type="button"
                                                title="Descargar excel"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <table id="table_bitacora" style="text-align: center; width: 100%;">
                                    <thead style="text-align: center;">
                                        <tr style="text-align: center;">
                                            <th style="width: 300px;text-align: center;">INICIO</th>
                                            <th style="width: 300px;text-align: center;">FINAL</th>
                                            <th style="width: 500px;text-align: center;">CLIENTE</th>
                                            <th style="width: 300px;text-align: center;">REFERENCIA</th>
                                            <th style="width: 300px;text-align: center;">PM</th>
                                            <th style="width: 300px;text-align: center;">SECTOR</th>
                                            <th style="width: 300px;text-align: center;">PRODUCTO</th>
                                            <th style="width: 300px;text-align: center;">TIPO</th>
                                            <th style="width: 300px;text-align: center;">HORAS</th>
                                            <th style="width: 300px;text-align: center;">ESTADO</th>

                                            <?php if ($_SESSION['sector_id'] != 9): ?>
                                                <th style="width: 300px;text-align: center;">ACCION</th>
                                            <?php endif; ?>

                                        </tr>
                                    </thead>
                                    <tbody style="text-align: center;">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <?php
                        include_once __DIR__ . "/Modals/ModalAjustarProject.php";
                        include_once __DIR__ . "/Modals/ModalConsultarActivos.php";
                        include_once __DIR__ . "/Modals/ModalAgregarActivos.php";
                        include_once __DIR__ . "/Modals/ModalVerHosts.php";
                        include_once __DIR__ . "/Modals/ModalGestionRecurrencias.php";
                        include_once __DIR__ . "/Modals/ModalRechequeo.php";
                        include_once __DIR__ . "/Modals/ModalHistorialProyectosCalidad.php";
                        include_once __DIR__ . "/Modals/ModalEditarProyectoParcial.php";
                        include_once __DIR__ . "/Modals/ModalDescargarReporteXlsx.php";
                        ?>
                        <div class="tab-pane" id="arrow-contact" role="tabpanel">

                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- container-fluid -->
            <!-- container-fluid -->
            <div class="col-lg-12" style="margin-left: 5px;">
                <div class="card-body">
                    <ul class="nav nav-pills arrow-navtabs nav-success bg-light mb-3" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tab_total" role="tab" aria-selected="true">
                                <span class="d-block d-sm-none"><i class="mdi mdi-account"></i></span>
                                <span class="d-none d-sm-block">Total</span>
                            </a>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content text-muted">
                        <div class="tab-pane fade show active" id="tab_total" role="tabpanel">
                            <div class="card card-body">
                                <table id="table_proyectos_total_calidad" style="text-align: center; width: 100%;">
                                    <div style="display: flex; justify-content: end; height: 1.5rem;">
                                        <span class="mb-4"><span class="badge bg-primary fs-12">Reporte Clientes</span><i onclick="mdlDescargarExcelProyectosTotal()" class="ri-file-excel-2-fill text-success fs-22" type="button" title="Descargar documento"></i></span>
                                    </div>
                                    <thead style="text-align: center;">
                                        <tr>
                                            <th style="width: 400px;text-align: center;">CLIENTE</th>
                                            <th style="width: 20px;text-align: center;">PROYECTOS</th>
                                            <th style="width: 20px;text-align: center;">VER</th>
                                        </tr>
                                    </thead>
                                    <tbody style="text-align: center;">
                                        <tr>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                            <td style="width: 30px;"></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <p style="font-style: italic;" class="text-center mt-5 mx-3 text-danger">
                                    Los proyectos presentes corresponden a la nueva versión de <strong>Tasking</strong>
                                </p>
                            </div>
                        </div>

                        <?php
                        include_once __DIR__ . "/Modals/ModalAjustarProject.php";
                        include_once __DIR__ . "/Modals/ModalConsultarActivos.php";
                        include_once __DIR__ . "/Modals/ModalAgregarActivos.php";
                        include_once __DIR__ . "/Modals/ModalVerHosts.php";
                        include_once __DIR__ . "/Modals/ModalGestionRecurrencias.php";
                        include_once __DIR__ . "/Modals/ModalRechequeo.php";
                        include_once __DIR__ . "/Modals/ModalHistorialProyectosCalidad.php";
                        include_once __DIR__ . "/Modals/ModalDescargarReporteXlsx.php";
                        ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div id="loader_modal_alta_proy" class="loader-global">
        <div class="spinner-border text-light" style="width: 3rem; height: 3rem;" role="status"></div>
        <span class="mt-3 fw-semibold text-light">Cargando datos...</span>
    </div>
    </div>
    <!-- End Page-content -->
    <?php
    include_once __DIR__ . "/../../../Public/Template/footer.php";
    ?>
<?php } else {
    header("Location:" . URL);
    exit;
}
?>

<script src="main.js?sheet=<?php echo rand() ?>"></script>