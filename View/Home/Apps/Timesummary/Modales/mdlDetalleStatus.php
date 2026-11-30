<div class="modal fade" id="mdlDetalleStatus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header bg-light d-block">
                <input id="idProyectoDetalle" type="hidden" hidden>
                <h4 class="modal-title" id="cliente"></h4>

                <?php if ($_SESSION['sector_id'] != 9): ?>
                    <div class="text-end p-0">
                        <span><span class="badge bg-primary fs-12">Reporte</span><i onclick="descargarExcel()" class="ri-file-excel-2-fill text-success fs-22" type="button"></i></span>
                    </div>
                <?php endif; ?>
                <div class="d-flex flex-column align-items-start gap-1">

                    <span class="badge border border-primary text-primary fs-12" id="badge_producto">
                        Producto: <span class="badge border border-primary text-primary fs-12" id="productos"></span>
                    </span>

                    <span class="badge border border-primary text-primary fs-12" id="badge_dimensionamiento">
                        Dimensionamiento: <span id="dimensionamiento"></span>
                    </span>

                    <span class="badge border border-primary text-primary fs-12" id="badge_horas_total">
                        Horas cargadas total: <span id="horas_total"></span>
                    </span>

                    <span class="badge border border-primary text-primary fs-12" id="badge_inicio">
                        Fecha inicio: <span id="inicio"></span>
                    </span>

                    <span class="badge border border-primary text-primary fs-12" id="badge_fin">
                        Fecha fin: <span id="fin"></span>
                    </span>
                </div>
            </div>

            <div class="modal-body">
                <table id="tableDetalleStatus" class="table table-sm table-hover align-middle text-center" style="width:100%">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Sector</th>
                            <th>Horas consumidas</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>