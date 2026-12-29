<?php
require_once __DIR__ . "/../../../../Config/Conexion.php";
require_once __DIR__ . "/../../../../Config/Config.php";
if (isset($_SESSION['usu_id'])) {
    require_once __DIR__ . "/../../../../Model/Clases/Headers.php";
    Headers::get_cors();
    include_once __DIR__ . "/../../Public/Template/head.php";
    include_once __DIR__ . "/../../Public/Template/main_content.php";


?>
    <style>
        .fc-event:hover {
            color: #ebebeb !important;
        }

        table th,
        table td {
            text-align: center !important;
            vertical-align: middle !important;
        }

        table td .cell-scroll {
            max-height: 10rem;
            overflow-y: auto;
            overflow-x: hidden;
        }

        #tableStatus th:nth-child(-n+2),
        #tableStatus td:nth-child(-n+2) {
            white-space: nowrap;
            min-width: 100px;
        }

        #tableStatus td:nth-child(-n+2) .badge {
            white-space: nowrap;
        }

        #tableStatus .usuarios-lista {
            white-space: nowrap;
            max-width: 250px;
            overflow-x: auto;
            font-size: 11px;
        }

        .modal-casi-full {
            max-width: 95vw;
            margin: 2.5vh auto;
        }

        .modal-casi-full .modal-content {
            height: 95vh;
        }
    </style>

    <div class="page-content">
        <div class="container-fluid">

            <!-- Título -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-light">
                        <span class="fs-12 badge bg-primary text-light">
                            Status
                            <span class="badge bg-dark text-light" id="client_id_consultar_proyectos"></span>
                        </span>
                    </div>
                </div>
            </div>
            <!-- Fin título -->

            <!-- Contenido principal -->
            <div class="card p-1">
                <div style="display: flex; justify-content: end;">
                    <div class="btn-group-vertical m-2" role="group">
                        <div class="btn-group" role="group">
                            <?php if ($_SESSION['sector_id'] != 9): ?>
                                <button id="btnGroupVerticalDrop1" type="button"
                                    class="btn btn-primary text-light py-0 px-2 dropdown-toggle"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Reporte
                                </button>
                                <div class="dropdown-menu py-1" aria-labelledby="btnGroupVerticalDrop1">
                                    <!-- <a onclick="mdlDeReporteDocx()" class="dropdown-item" href="#"><i title="Descargar Docx" class="fs-22 text-secondary ri-file-word-fill"></i></a> -->
                                    <a onclick="mdlDeReporteXlsx()" class="dropdown-item" href="#"><i title="Descargar Xlsx" class="fs-22 text-success ri-file-excel-fill"></i></a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <table id="tableStatus" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="text-align: center;">Inicio</th>
                            <th style="text-align: center;">Fin</th>
                            <th style="text-align: center;">Cliente</th>
                            <th style="text-align: center;">Producto</th>
                            <th style="text-align: center;">Sector</th>
                            <th style="text-align: center;">Avances</th>
                            <th style="text-align: center;">Usuarios</th>
                            <th style="text-align: center;">Estado</th>
                            <th style="text-align: center;">Ver</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <!-- Fin contenido principal -->
        </div>
    </div>

    <?php
    include_once __DIR__ . "/Modales/mdlDetalleStatus.php";
    include_once __DIR__ . "/Modales/mdlReportes.php";
    include_once __DIR__ . "/../../Public/Template/footer.php";
    ?>
<?php } else {
    header("Location:" . URL);
    exit;
}
?>
<script>
    var table;
    document.addEventListener('DOMContentLoaded', function() {
        $.ajax({
            type: "POST",
            url: URL + "Controller/ctrTimesummary.php?accion=getProyectosStatus",
            data: "",
            dataType: "json",
            success: function(response) {
                console.log(response);

            },
            error: function(error) {
                console.log(error);
            }
        });

        function resetDetalleStatus() {
            $("#cliente, #ptitulo, #preferencia, #productos, #horas_total, #inicio, #fin, #dimensionamiento").text("");

            $("#badge_inicio, #badge-cliente, #badge_fin, #badge_horas_total, #badge_dimensionamiento, #badge_producto, #badge_titulo, #badge_referencia").hide();

            if ($.fn.DataTable.isDataTable("#tableDetalleStatus")) {
                $("#tableDetalleStatus").DataTable().clear().draw();
            }
        }

        $(document).on("click", ".btn-ver-detalle", (event) => {
            resetDetalleStatus();

            const id = event.currentTarget.dataset.id;
            const urlProyecto = event.currentTarget.dataset.urlProyecto;

            proyectoIdExcel = id;

            $("#pg_id").val(id)

            $("#badge_ver_proyecto").attr("data-url-proyecto", urlProyecto);

            $("#mdlDetalleStatus").modal("show");

            $.ajax({
                type: "POST",
                url: URL + "Controller/ctrTimesummary.php?accion=horasCargasUsuarios",
                data: {
                    id: id
                },
                dataType: "json",
                success: function(response) {

                    const tieneDatos = Boolean(response.client_rs);
                    const titulo = String(response.titulo ?? "").trim();
                    const referencia = String(response.referencia ?? "").trim();
                    const dimensionamiento = String(response.dimensionamiento ?? "").trim();

                    // Asignación de valores
                    $("#cliente").text(String(response.client_rs ?? "").toUpperCase());
                    $("#ptitulo").text(titulo);
                    $("#preferencia").text(referencia || "No posee");
                    $("#productos").text(String(response.producto || "No posee").toUpperCase());
                    $("#horas_total").text(response.horas_total ?? "");
                    $("#dimensionamiento").text(dimensionamiento !== "" ? dimensionamiento + " hs" : "No posee");
                    $("#inicio").text(response.inicio || "No posee");
                    $("#fin").text(response.fin || "No posee");

                    // Visibilidad de badges
                    $("#badge-cliente, #badge_inicio, #badge_fin, #badge_dimensionamiento").toggle(tieneDatos);
                    $("#badge_titulo").toggle(titulo !== "");
                    $("#badge_referencia").toggle(tieneDatos);
                    $("#badge_producto").toggle(Boolean(response.producto));
                    $("#badge_horas_total").toggle(Boolean(response.horas_total));

                    // Tabla de detalle
                    $("#tableDetalleStatus").DataTable({
                        destroy: true,
                        data: response.aaData ?? [],
                        paging: false,
                        searching: false,
                        info: false,
                        ordering: true,
                        order: [],
                        dom: 'Brt',
                        buttons: [{
                            extend: "excelHtml5",
                            className: "d-none",
                            title: "Detalle de horas - " + response.client_rs,
                            filename: "Horas_" + response.client_rs,
                            exportOptions: {
                                columns: ":visible"
                            }
                        }]
                    });
                }
            });
        });

        $(document).on("click", "#badge_ver_proyecto", (event) => {
            const urlProyecto = event.currentTarget.dataset.urlProyecto;
            if (!urlProyecto) return;
            window.open(urlProyecto, "_blank", "noopener,noreferrer");
        });


        tabla = $("#tableStatus").dataTable({
            "aProcessing": true,
            "aServerSide": true,
            dom: 'Blfrtip',
            "lengthChange": true,
            "pageLength": 10,
            "lengthMenu": [10, 20, 50, 100],
            "paging": true,
            "pagingType": "full_numbers",
            "ajax": {
                url: URL + "Controller/ctrTimesummary.php?accion=getProyectosStatus",
                type: "post",
                dataType: "json",
                data: {
                    usu_sector: 1
                },
                error: function(e) {}
            },
            "order": [],
            "bDestroy": true,
            "responsive": false,
            "bInfo": true,
            "iDisplayLength": 10,
            "scrollX": true,
            "autoWidth": true,
            "language": {
                "sProcessing": "Procesando..",
                "sLengthMenu": "Mostrar _MENU_ registros",
                "sZeroRecords": "No se encontraron resultados..",
                "sEmptyTable": "Ninguna tarea disponible en esta tabla",
                "sInfo": "Mostrando un total de _TOTAL_ registros",
                "sInfoEmpty": "Mostrando un total de 0 registros",
                "sInfoFiltered": "(Filtrado de un total de _MAX_ registros)",
                "sInfoPostFix": "",
                "sSearch": "Buscar: ",
                "sUrl": "",
                "sInfoThousands": ",",
                "sLoadingRecords": "Cargando",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Ùltimo",
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                },
                "oAria": {
                    "sSortAscending": ":Activar para ordenar la columna de manera ascendiente",
                    "sSortDescending": ":Activar para ordenar la columna de manera descendiente"
                }
            }
        });
    });

    function descargarExcel() {
        if (!proyectoIdExcel) return;

        window.location.href = URL +
            "Controller/ctrReportes.php?case=descargarExcelTimesummaryPorCliente&id=" +
            encodeURIComponent(proyectoIdExcel);
    }

    function mdlDeReporteDocx() {
        $("#hiddenIdClienteDocx").val('');
        $("#getNombreClienteDocx").val('');
        $("#nombreClienteDocx").val('');
        $("#hiddenDocx").val('Docx');
        $("#idCheckValidarClienteDocx").prop("checked", false);
        $("#nombreClienteDocx").prop("disabled", true);
        $("#mdlReportesDocx").modal("show");
        validaridCheckValidarCliente("#idCheckValidarClienteDocx", "#nombreClienteDocx");
        document.getElementById("nombreClienteDocx").addEventListener("input", inputNombreClienteDocx);
    }


    function inputNombreClienteDocx() {
        let texto = $("#nombreClienteDocx").val().trim();
        if (texto === "") {
            $("#hiddenIdClienteDocx").val('');
            $("#getNombreClienteDocx").val('');
            return;
        }
        $.post(
            "../../../../Controller/ctrTimesummary.php?accion=getNombreCliente", {
                client_rs: texto
            },
            function(data) {
                if (data && data.cliente_id) {
                    $("#getNombreClienteDocx").val(data.client_rs);
                    $("#hiddenIdClienteDocx").val(data.cliente_id);
                } else {
                    $("#getNombreClienteDocx").val('');
                    $("#hiddenIdClienteDocx").val('');
                }
            },
            "json"
        );
    }

    function inputNombreClienteXlsx() {
        let valor = $("#nombreClienteXlsx").val().trim();
        if (valor === "") {
            $("#hiddenIdClienteXlsx").val('');
            $("#getNombreClienteXlsx").val('');
            return;
        }
        $.post(
            "../../../../Controller/ctrTimesummary.php?accion=getNombreCliente", {
                client_rs: valor
            },
            function(data) {
                if (data && data.cliente_id) {
                    $("#getNombreClienteXlsx").val(data.client_rs);
                    $("#hiddenIdClienteXlsx").val(data.cliente_id);
                } else {
                    $("#getNombreClienteXlsx").val('');
                    $("#hiddenIdClienteXlsx").val('');
                }
            },
            "json"
        );
    }

    function validaridCheckValidarCliente(idCheck, idInput) {
        $(idCheck).off("change");
        $(idCheck).on("change", function() {
            const checked = $(this).is(":checked");
            $(this).val(checked ? "SI" : "NO");
            $(idInput).prop("disabled", !checked);
        });
    }

    function mdlDeReporteXlsx() {
        $("#hiddenIdClienteXlsx").val('');
        $("#getNombreClienteXlsx").val('');
        $("#nombreClienteXlsx").val('');
        $("#idCheckValidarClienteXlsx").prop("checked", false);
        $("#nombreClienteXlsx").prop("disabled", true);

        $("#mdlReportesXlsx").modal("show");

        validaridCheckValidarCliente(
            "#idCheckValidarClienteXlsx",
            "#nombreClienteXlsx"
        );

        $("#idCheckValidarClienteXlsx")
            .off("change.resetCliente")
            .on("change.resetCliente", function() {
                $("#hiddenIdClienteXlsx").val('');
                $("#getNombreClienteXlsx").val('');
                $("#nombreClienteXlsx").val('');
            });

        document
            .getElementById("nombreClienteXlsx")
            .addEventListener("input", inputNombreClienteXlsx);
    }

    function verDetalleCarga(usu_id, id) {
        $("#usuario_carga_status").text("");
        $("#mdlDetalleRegistro").modal("show");
        tabla = $("#table_get_tareas_x_usuario_status").DataTable({
            "aProcessing": true,
            "aServerSide": true,
            autoWidth: false,
            order: [

            ],
            dom: 'Bfrtip',
            columns: [{
                    width: "15%"
                }, // FECHA
                {
                    width: "15%"
                }, // INICIO
                {
                    width: "15%"
                }, // FIN
                {
                    width: "15%"
                }, // TAREA
                {
                    width: "20%"
                }, // CONSUMIDAS
                {
                    width: "40%"
                }, // DESCRIPCION
            ],
            "ajax": {
                url: "../../../../Controller/ctrTimesummary.php?accion=get_tareas_x_usuario_status",
                data: {
                    usu_id: usu_id,
                    id: $("#pg_id").val()
                },
                type: "post",
                dataType: "json",
                dataSrc: function(json) {
                    $("#usuario_carga_status").text(json.usu_correo ? "" + json.usu_correo : "");
                    return json.aaData;
                }
            },
            columnDefs: [{
                targets: "_all",
                className: "text-center"
            }],

            "bDestroy": true,
            "responsive": true,
            "bInfo": true,
            "iDisplayLength": 10,
            "language": {
                "sProcessing": "Procesando...",
                "sZeroRecords": "No hay tareas registradas.",
                "sEmptyTable": "Ninguna tarea disponible.",
                "sInfo": "Mostrando _TOTAL_ registros",
                "sSearch": "Buscar:",
                "oPaginate": {
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                }
            }
        });
    }
</script>