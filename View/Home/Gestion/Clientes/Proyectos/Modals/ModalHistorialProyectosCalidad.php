<!-- Modal -->
<div class="modal fade show" id="ModalHistorialProyectosCalidad" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" style="max-width: 95vw;">
        <div class="modal-content">
            <div class="card-body">
                <div class="p-2 border bg-light" style="margin-bottom: .5rem;">
                    <?php if($_SESSION['sector_id'] != 9): ?>
                    <div style="display: flex; justify-content: end; align-items: center;">
                        <span class="badge bg-primary text-light">Reporte Cliente</span> <i onclick="descargarExcel(document.getElementById('inputHiddenIdCliente').value)" class="ri-file-excel-2-fill text-success fs-22" type="button" title="Descargar documento"></i>
                    </div>
                    <?php endif; ?>
                    <span class="badge bg-primary text-light fs-12">Cliente: <span id="idCliente" style="text-transform: uppercase;"></span></span>
                    <input type="hidden" hidden id="inputHiddenIdCliente">
                </div>

                <div style="display: flex; justify-content: end;">
                    <label style="border: .1rem solid #e9ebec" class="form-control-sm text-dark badge bg-light" for="mostrar_historico">Ver historico<input type="checkbox" id="mostrar_historico" class="mx-1"></label>
                </div>

                <?php if ($_SESSION['sector_id'] == "4"  || $_SESSION['sector_id'] == "9"): ?>

                    <div class="card card-body">
                        <div class="table-responsive">
                            <table id="tablelHistorialProyectosCalidad" style="text-align: center; width: 100%;">
                                <thead style="text-align: center;">
                                    <tr style="text-align: center;">
                                        <th style="width: 5%;text-align: center;">ID</th>
                                        <th style="width: 5%px;text-align: center;">CREACION</th>
                                        <th style="width: 15%;text-align: center;">INICIO</th>
                                        <th style="width: 15%;text-align: center;">FINAL</th>
                                        <th style="width: 45%;text-align: center;">TITULO</th>
                                        <th style="width: 5%;text-align: center;">REFERENCIA</th>
                                        <th style="width: 5%;text-align: center;">RECURRENCIA</th>
                                        <th style="width: 5%;text-align: center;">RETEST</th>
                                        <th style="width: 5%px;text-align: center;">SECTOR</th>
                                        <th style="width: 5px;text-align: center;">PRODUCTO</th>
                                        <th style="width: 5px;text-align: center;">HS</th>
                                        <th style="width: 5px;text-align: center;">ESTADO</th>
                                        <?php if ($_SESSION['sector_id'] != 9): ?>
                                            <th style="width: 5px;text-align: center;">AGREGAR <br>RETEST</th>
                                        <?php endif; ?>
                                        <?php if ($_SESSION['sector_id'] != 9): ?>
                                            <th style="width: 5px;text-align: center;">VER</th>
                                        <?php endif; ?>
                                        <?php if ($_SESSION['usu_id'] == 104): ?>
                                            <th style="width: 5px;text-align: center;">ACCION</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody style="text-align: center;">
                                    <tr style="text-align: center;">
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 15%;"></td>
                                        <td style="width: 15%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <?php if ($_SESSION['sector_id'] != 9): ?>
                                            <td style="width: 5%;"></td>
                                        <?php endif; ?> <?php if ($_SESSION['sector_id'] != 9): ?>
                                            <td style="width: 5%;"></td>
                                        <?php endif; ?>
                                        <?php if ($_SESSION['usu_id'] == 104): ?>
                                            <td style="width: 5%;"></td>
                                        <?php endif; ?>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                <?php else: ?>

                    <div class="card card-body">
                        <div class="table-responsive">
                            <table id="tablelHistorialProyectosCalidad" style="text-align: center; width: 100%;">
                                <thead style="text-align: center;">
                                    <tr style="text-align: center;">
                                        <th style="width: 5%;text-align: center;">ID</th>
                                        <th style="width: 5%px;text-align: center;">CREACION</th>
                                        <th style="width: 15%;text-align: center;">INICIO</th>
                                        <th style="width: 15%;text-align: center;">FINAL</th>
                                        <th style="width: 45%;text-align: center;">TITULO</th>
                                        <th style="width: 5%;text-align: center;">REFERENCIA</th>
                                        <th style="width: 5%;text-align: center;">RECURRENCIA</th>
                                        <th style="width: 5%;text-align: center;">RETEST</th>
                                        <th style="width: 5%px;text-align: center;">SECTOR</th>
                                        <th style="width: 5px;text-align: center;">PRODUCTO</th>
                                        <th style="width: 5px;text-align: center;">HS</th>
                                        <th style="width: 5px;text-align: center;">ESTADO</th>
                                        <th style="width: 5px;text-align: center;">VER</th>
                                    </tr>
                                </thead>
                                <tbody style="text-align: center;">
                                    <tr style="text-align: center;">
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 15%;"></td>
                                        <td style="width: 15%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                        <td style="width: 5%;"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                <?php endif; ?>
                <div class="text-center p-2 border bg-light">
                    <small class="text-danger mt-0 fs-14">
                        Este reporte muestra la Informacion de todos los <strong>Proyectos por Cliente.</strong>.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>