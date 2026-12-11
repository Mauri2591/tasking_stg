<div class="modal fade" id="mdlDetalleStatus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-casi-full">
        <div class="modal-content">

            <div class="modal-header bg-light d-block">
                <input type="hidden" hidden id="pg_id">
                <h4 class="modal-title">
                    <span id="badge-cliente">CLIENTE - </span>
                    <span id="cliente">
                    </span>
                </h4>

                <?php if ($_SESSION['sector_id'] != 9): ?>
                    <div class="text-end p-0">
                        <span><span class="badge bg-primary fs-12">Reporte</span><i onclick="descargarExcel()" class="ri-file-excel-2-fill text-success fs-22" type="button"></i></span>
                    </div>
                <?php endif; ?>
                <div class="d-grid gap-2" style="grid-template-columns: repeat(2, max-content); justify-items: start;">
                    <span class="badge border border-primary text-primary fs-11" id="badge_titulo" style="grid-column: 1 / -1;">
                        Título: <span class="badge bg-primary text-light fs-11" id="ptitulo"></span>
                    </span>
                    <span class="badge border border-primary text-primary fs-11" id="badge_producto">
                        Producto: <span class="badge bg-primary text-light fs-11" id="productos"></span>
                    </span>

                    <span class="badge border border-primary text-primary fs-11" id="badge_referencia">
                        Referencia: <span class="badge bg-primary text-light fs-11" id="preferencia"></span>
                    </span>
                    <span class="badge border border-primary text-primary fs-11" id="badge_dimensionamiento">
                        Dimensionamiento: <span class="badge bg-primary text-light fs-11" id="dimensionamiento"></span>
                    </span>

                    <span class="badge border border-primary text-primary fs-11" id="badge_horas_total">
                        Horas cargadas total: <span class="badge bg-primary text-light fs-11" id="horas_total"></span>
                    </span>

                    <span class="badge border border-primary text-primary fs-11" id="badge_inicio">
                        Fecha inicio: <span class="badge bg-primary text-light fs-11" id="inicio"></span>
                    </span>

                    <span class="badge border border-primary text-primary fs-11" id="badge_fin">
                        Fecha fin: <span class="badge bg-primary text-light fs-11" id="fin"></span>
                    </span>

                    <span type="button" class="badge border border-primary text-primary fs-11" data-ver-proyecto id="badge_ver_proyecto">
                        Ver Proyecto: <i class="ri-send-plane-fill text-primary fs-16"></i>
                    </span>
                </div>
            </div>

            <div class="modal-body">
                <table id="tableDetalleStatus" class="table table-sm table-hover align-middle text-center" style="width:100%">
                    <thead>
                        <tr>
                            <th>Usuarios Asignado</th>
                            <th>Sector</th>
                            <th>Horas consumidas</th>
                            <th>Ver</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="mdlDetalleRegistro" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content  border border-dark">
            <div class="modal-header">
                <h5 class="modal-title">Detalle de carga <span class="badge bg-primary text-light fs-11" id="usuario_carga_status"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
             <div>
                </div>
            <div class="modal-body">
                <table style="text-align: center;" id="table_get_tareas_x_usuario_status">
                    <thead>
                        <tr>
                            <th style="width: 10%;text-align: center;">FECHA CARGA</th>
                            <th style="width: 5%;text-align: center;">INICIO</th>
                            <th style="width: 5%;text-align: center;">FIN</th>
                            <th style="width: 5%;text-align: center;">CONSUMIDAS</th>
                            <th style="width: 5%;text-align: center;">TAREA</th>
                            <th style="width: 30%;text-align: center;">DESCRIPCION</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>