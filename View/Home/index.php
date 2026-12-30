<?php
require_once "../../Config/Conexion.php";
require_once __DIR__ . "/../../Config/Config.php";
if (isset($_SESSION['usu_id'])) {
    require_once __DIR__ . "/../../Model/Clases/Headers.php";
?>
    <?php
    include_once __DIR__ . "/Public/Template/head.php";
    ?>
    <style>
        .scroll-fina {
            overflow-x: auto;
            scrollbar-width: thin;
            /* Firefox */
            scrollbar-color: #bbb transparent;
            /* Firefox */
        }

        /* WebKit (Chrome, Safari, Edge) */
        .scroll-fina::-webkit-scrollbar {
            height: 1px;
            /* grosor de la barra horizontal */
        }

        .scroll-fina::-webkit-scrollbar-track {
            background: transparent;
        }

        .scroll-fina::-webkit-scrollbar-thumb {
            background-color: #bbb;
            border-radius: 5px;
        }

        #botonesProductos:hover {
            background-color: #e5ebffff;
        }

        button[onclick^="btnPreNuevos"] {
            background-color: #3e33ffb8;
            color: #fff;
            transition: all 0.25s ease;
            padding: .5rem 1.5rem;
            font-weight: bold;
        }

        #btnComparativoAnual {
            background-color: #3e33ffb8;
            color: #fff;
            transition: all 0.25s ease;
            padding: 1rem .5rem;
            font-weight: bold;
        }

        #btnComparativoAnual:hover,
        button[onclick^="btnPreNuevos"]:hover {
            background-color: #3e33ff;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(62, 51, 255, 0.4);
        }

        #btnComparativoAnual:hover i,
        button[onclick^="btnPreNuevos"]:hover i {
            display: inline-block;
            animation: enColaBounce 0.6s ease;
        }

        @keyframes enColaBounce {

            0%,
            100% {
                transform: translateY(0);
            }

            30% {
                transform: translateY(-4px);
            }

            60% {
                transform: translateY(2px);
            }
        }
    </style>
    <?php
    include_once __DIR__ . "/Public/Template/main_content.php";
    include_once __DIR__ . "/../Home/Gestion/Usuarios/Modals/mdlEditaPerfil.php";
    ?>
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-light bg-light">
                        <span class="fs-12 badge bg-primary text-light">Inicio</span>
                        <?php if (isset($_SESSION['bienvenido'])): ?>
                            <div id="text_bienvenido" class="alert alert-success text-center justify-content-center"
                                role="alert">
                                <strong><?php echo $_SESSION['bienvenido']; ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- end page title -->
        </div>

        <div class="col-xl-12">
            <div class="card crm-widget">
                <div class="card-body p-0">
                    <p class="text-center"> <span class="badge bg-light text-primary mt-1">Proyectos para trabajar</span>
                    </p>
                    <div class="d-flex flex-row flex-nowrap scroll-fina border" style="gap: 1rem;"
                        id="cont_get_categorias_x_sector">

                        <!-- Las tarjetas se inyectan por AJAX -->
                    </div>
                </div>
            </div>
        </div>

        <?php if ($_SESSION['sector_id'] != "4" && $_SESSION['sector_id'] != "9"): ?>
            <!-- container-fluid -->
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-12 mt-0">
                        <div class="card">
                            <?php if ($_SESSION['sector_id'] == 1): ?>
                                <div class="d-flex justify-content-end m-2">
                                    <button id="btnComparativoAnual" class="btn py-1 btn-sm">Comparativo Anual</button>
                                </div>
                            <?php endif; ?>
                            <div style="position: relative; height: 420px;">
                                <canvas id="barra_servicios"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="col-lg-12">
                <div class="card">
                    <div class="row mt-2">
                        <div class="col-lg-9">
                            <div class="card p-2">
                                <div style="position: relative; height: 520px;">
                                    <canvas id="barra_servicios"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="card p-2">
                                <div style="position: relative; height: 520px;">
                                    <canvas id="pie_servicios"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
    <!-- End Page-content -->
    <?php
    include_once __DIR__ . "/Modals/mdlProyectos.php";
    include_once __DIR__ . "/Modals/mdlProyectosPreNuevos.php";
    include_once __DIR__ . "/Public/Template/footer.php";
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const el = document.getElementById("text_bienvenido");
            if (!el) return;

            setTimeout(() => {
                el.style.display = "none";
            }, 3000);
        });
    </script>
    <?php unset($_SESSION['bienvenido']); ?>

    <script>
        function cargarGraficoBarras() {
            $.post("../../Controller/ctrProyectos.php?proy=grafico_get_total_servicios_comparativo",
                function(res) {
                    const labels = res.datos.map(e => e.cat_nom);
                    const actual = res.datos.map(e => Number(e.total_actual));
                    const anterior = res.datos.map(e => Number(e.total_anterior));

                    const datasets = [{
                        label: `${res.anio_actual}`,
                        data: actual,
                        borderWidth: 1,
                        borderColor: 'rgb(0, 225, 255)',
                        backgroundColor: 'rgb(10, 179, 156)'
                    }];

                    // Solo compara si el año anterior tiene datos
                    if (anterior.some(t => t > 0)) {
                        datasets.unshift({
                            label: `${res.anio_anterior}`,
                            data: anterior,
                            borderWidth: 1,
                            borderColor: 'rgb(130, 140, 150)',
                            backgroundColor: 'rgb(180, 188, 196)'
                        });
                    }

                    new Chart(document.getElementById("barra_servicios").getContext("2d"), {
                        type: 'bar',
                        data: {
                            labels,
                            datasets
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'Proyectos cerrados por servicio',
                                    font: {
                                        size: 14
                                    }
                                },
                                subtitle: {
                                    display: datasets.length > 1,
                                    text: 'Comparativo con el año anterior',
                                    font: {
                                        size: 12
                                    }
                                },
                            },
                            interaction: {
                                mode: 'index',
                                intersect: false
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        precision: 0
                                    }
                                }
                            }
                        }
                    });
                },
                "json"
            );
        }
    </script>

    <?php
    if ($_SESSION['sector_id'] != "4" && $_SESSION['sector_id'] != "9") :
    ?>
        <?php if ($_SESSION['sector_id'] == 1): ?>
            <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
            <script>
                const btnComparativoAnual = document.querySelector("#btnComparativoAnual");
                let datosComparativo = null;

                function obtenerDatosComparativo() {
                    return Promise.all([
                        $.ajax({
                            type: "POST",
                            url: URL + 'VulmaGestion/Controller/ctrProyectos.php?case=proyectos_eh',
                            dataType: "json"
                        }),
                        $.ajax({
                            type: "POST",
                            url: URL + 'TaskingViejo/Controller/ctrProyectos.php?case=proyectos_eh',
                            dataType: "json"
                        }),
                        $.ajax({
                            type: "POST",
                            url: URL + 'Controller/ctrProyectos.php?proy=proyectos_eh',
                            dataType: "json"
                        })
                    ]).then(([datos2023, datos2024, datos2026]) => {
                        datosComparativo = {
                            datos2023,
                            datos2024,
                            datos2026
                        };
                        return datosComparativo;
                    });
                }

                function generarComparativo(datos2023, datos2024, datos2026) {
                    llenarTabla('#proyectosVulmaGestion', datos2023);
                    llenarTabla('#proyectosTaskingViejo', datos2024);
                    llenarTabla('#proyectosTasking', datos2026);

                    const opts = {
                        destroy: true,
                        paging: true,
                        searching: false,
                        info: false,
                        order: [
                            [1, 'desc']
                        ]
                    };
                    $('#proyectosVulmaGestion').DataTable(opts);
                    $('#proyectosTaskingViejo').DataTable(opts);
                    $('#proyectosTasking').DataTable(opts);
                }

                function llenarTabla(selectorTabla, datos) {
                    const tbody = $(selectorTabla + ' tbody');
                    tbody.empty();
                    datos.forEach(item => {
                        tbody.append(`<tr>
                <td>${item.producto}</td>
                <td>${item.mes}</td>
                <td>${item.total}</td>
            </tr>`);
                    });
                }

                function crearHoja(filas, encabezados) {
                    const ws = XLSX.utils.aoa_to_sheet([encabezados, ...filas]);
                    ws['!autofilter'] = {
                        ref: XLSX.utils.encode_range({
                            s: {
                                r: 0,
                                c: 0
                            },
                            e: {
                                r: filas.length,
                                c: encabezados.length - 1
                            }
                        })
                    };
                    ws['!cols'] = encabezados.map(() => ({
                        wch: 25
                    }));
                    return ws;
                }

                function descargarComparativo() {
                    const armarExcel = ({
                        datos2023,
                        datos2024,
                        datos2026
                    }) => {
                        const origenes = [{
                                nombre: 'VulmaGestion',
                                datos: datos2023
                            },
                            {
                                nombre: 'TaskingViejo',
                                datos: datos2024
                            },
                            {
                                nombre: 'Tasking',
                                datos: datos2026
                            }
                        ];

                        const wb = XLSX.utils.book_new();

                        const consolidado = [];
                        origenes.forEach(o => o.datos.forEach(i =>
                            consolidado.push([o.nombre, i.producto, i.mes, Number(i.total) || 0])
                        ));
                        XLSX.utils.book_append_sheet(wb, crearHoja(consolidado, ['Tasking', 'Producto', 'Mes', 'Total']), 'Consolidado');

                        origenes.forEach(o => {
                            const filas = o.datos.map(i => [i.producto, i.mes, Number(i.total) || 0]);
                            XLSX.utils.book_append_sheet(wb, crearHoja(filas, ['Producto', 'Mes', 'Total']), o.nombre);
                        });

                        const fecha = new Date().toISOString().slice(0, 10);
                        const b64 = XLSX.write(wb, {
                            bookType: 'xlsx',
                            type: 'base64'
                        });
                        const a = document.createElement('a');
                        a.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,' + b64;
                        a.download = `Comparativo_Proyectos_${fecha}.xlsx`;
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                    };
                    (datosComparativo ? Promise.resolve(datosComparativo) : obtenerDatosComparativo())
                    .then(armarExcel)
                        .catch(err => console.error("Error al generar Excel:", err));
                }

                if (btnComparativoAnual) {
                    btnComparativoAnual.addEventListener("click", () => {
                        $("#mdlProyectosHistoricos").modal("show");
                        obtenerDatosComparativo()
                            .then(d => generarComparativo(d.datos2023, d.datos2024, d.datos2026))
                            .catch(error => console.error("Error:", error));
                    });
                }
            </script>
        <?php endif; ?>

        <script>
            var tabla;
            document.addEventListener("DOMContentLoaded", function() {
                $.post("../../Controller/ctrProyectos.php?proy=get_sectores_x_sector_id",
                    function(data, textStatus, jqXHR) {
                        $("#cont_get_categorias_x_sector").html(data);

                    },
                    "html"
                );

                cargarGraficoBarras();
            });

            function btnPreNuevos(session_id) {
                $("#mdlProyectosPreNuevos").modal("show");
                bootstrap.Tab.getOrCreateInstance(document.getElementById('tab-pre-nuevos-btn')).show();
                const idioma = {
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
                        "sLast": "Último",
                        "sNext": "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending": ":Activar para ordenar la columna de manera ascendiente",
                        "sSortDescending": ":Activar para ordenar la columna de manera descendiente"
                    }
                };

                tabla = $("#table-proyectos-pre-nuevos").dataTable({
                    "aProcessing": true,
                    "aServerSide": true,
                    "ordering": true,
                    "lengthChange": true,
                    "lengthMenu": [
                        [10, 20, 50, -1],
                        [10, 20, 50, "Todas"]
                    ],
                    dom: 'lBfrtip',
                    "searching": true,
                    colReorder: true,
                    "ajax": {
                        url: URL + "Controller/ctrProyectos.php?proy=getProyectosPreNuevos",
                        type: "post",
                        dataType: "json",
                        data: {
                            sector_id: session_id,
                            estados_id: 26
                        },
                        error: function(e) {}
                    },
                    "columnDefs": [{
                        "className": "text-center align-middle",
                        "targets": "_all"
                    }],
                    "order": [],
                    "bDestroy": true,
                    "responsive": true,
                    "bInfo": true,
                    "iDisplayLength": 20,
                    "autoWith": false,
                    "language": idioma
                });

                $("#table-proyectos-recurrentes-sector").dataTable({
                    "aProcessing": true,
                    "aServerSide": true,
                    "ordering": true,
                    "lengthChange": true,
                    "lengthMenu": [
                        [10, 20, 50, -1],
                        [10, 20, 50, "Todas"]
                    ],
                    dom: 'lfrtip',
                    "searching": true,
                    "ajax": {
                        url: URL + "Controller/ctrProyectos.php?proy=getProyectosRecurrentesSector",
                        type: "post",
                        dataType: "json",
                        error: function(e) {}
                    },
                    "columnDefs": [{
                        "className": "text-center align-middle",
                        "targets": "_all"
                    }],
                    "order": [
                        [0, "asc"]
                    ],
                    "bDestroy": true,
                    "responsive": true,
                    "bInfo": true,
                    "iDisplayLength": 20,
                    "autoWith": false,
                    "language": idioma
                });

                $('#mdlProyectosPreNuevos a[data-bs-toggle="tab"]')
                    .off('shown.bs.tab.prenuevos')
                    .on('shown.bs.tab.prenuevos', function() {
                        $($(this).attr('href')).find('table.dataTable').DataTable().columns.adjust().responsive.recalc();
                    });
            }

            let huboCambiosEnCola = false;

            function pasarProyectoaNuevo(id_proyecto_gestionado) {
                Swal.fire({
                    icon: "info",
                    title: "Atención!",
                    text: '¿Desea pasar a Nuevo este proyecto?',
                    showConfirmButton: true,
                    showCancelButton: true
                }).then(async (result) => {
                    if (!result.isConfirmed) return;
                    try {
                        await $.post(URL + "Controller/ctrProyectos.php?proy=update_estado_proy", {
                            id: id_proyecto_gestionado,
                            estados_id: 1
                        }, null, "json");

                        huboCambiosEnCola = true;
                        $('#table-proyectos-pre-nuevos').DataTable().ajax.reload(null, false);

                        Swal.fire({
                            icon: "success",
                            title: "Bien",
                            text: "Proyecto pasado a Nuevo!",
                            timer: 1200,
                            showConfirmButton: false
                        });
                    } catch (err) {
                        console.error(err);
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "No se pudo actualizar el proyecto."
                        });
                    }
                });
            }

            $("#mdlProyectosPreNuevos").on("hidden.bs.modal", function() {
                if (huboCambiosEnCola) {
                    window.location.reload();
                }
            });

            document.getElementById("idCheckValidarUsuPass2").addEventListener("change", function() {
                if (this.value == "NO") {
                    this.value = "SI";
                    $("#usu_pass2").prop("disabled", false);
                } else if (this.value == "SI") {
                    this.value = "NO"
                    $("#usu_pass2").prop("disabled", true);
                }
            });

            function editarPerfil() {
                let formData = new FormData();
                formData.append('usu_nom', document.getElementById("usu_nom2").value);
                formData.append('usu_ape', document.getElementById("usu_ape2").value);
                formData.append('usu_correo', document.getElementById("usu_correo2").value);
                formData.append('usu_pass', document.getElementById("usu_pass2").value);
                formData.append('idCheckValidarUsuPass2', document.getElementById("idCheckValidarUsuPass2").value);
                return formData;
            }

            function btnEditPerfil() {
                $.post(URL + "Controller/ctrUsuarios.php?usuarios=get_usuario_x_id",
                    function(data, textStatus, jqXHR) {
                        $("#usu_nom").val(data.usu_nom);
                        $("#usu_ape").val(data.usu_ape);
                        $("#usu_correo").val(data.usu_correo);
                    },
                    "json"
                );
                $("#idCheckValidarUsuPass").val("NO")
                document.getElementById("usu_pass").setAttribute("disabled", "");
                $("#modalEditPerfil").modal("show");
                document.getElementById("formEditPerfil").reset();
            }

            function btnFormEditPerfil2() {
                let formData = new FormData();
                formData.append('usu_nom', $("#usu_nom2").val());
                formData.append('usu_ape', $("#usu_ape2").val());
                formData.append('usu_correo', $("#usu_correo2").val());

                const cambiarPass = $("#idCheckValidarUsuPass2").prop("checked");
                formData.append('idCheckValidarUsuPass2', cambiarPass ? "SI" : "NO");

                if (cambiarPass) {
                    formData.append('password', $("#usu_pass2").val());
                }

                $.ajax({
                    type: "POST",
                    url: URL + "Controller/ctrUsuarios.php?usuarios=editarPerfil",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        Swal.fire({
                            icon: "success",
                            title: "Bien",
                            text: response.Success,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        $("#modalEditPerfil2").modal("hide");
                    },
                    error: function(err) {
                        let errorMsg = err.responseJSON?.Error || "Error inesperado.";
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: errorMsg,
                            showConfirmButton: true
                        });
                    }
                });
            }
        </script>
    <?php else: ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                $.post("../../Controller/ctrProyectos.php?proy=get_sectores_x_sector_id",
                    function(data, textStatus, jqXHR) {
                        $("#cont_get_categorias_x_sector").html(data);
                    },
                    "html"
                );

                cargarGraficoBarras();
                $.post("../../Controller/ctrProyectos.php?proy=grafico_get_total_servicios_por_sector",
                    function(data, textStatus, jqXHR) {
                        const labels = data.map(elem => elem.sector_nombre);
                        const values = data.map(elem => elem.total);
                        const ctx = document.getElementById("pie_servicios").getContext("2d");
                        new Chart(ctx, {
                            type: 'pie',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Proyectos cerrados por servicio',
                                    data: values,
                                    // Colores definidos en la tabla sectores
                                    backgroundColor: data.map(elem => elem.sector_color || '#a8b0b8'),
                                    borderColor: '#fff',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    title: {
                                        display: true,
                                        text: 'Total acumulado por sector',
                                        font: {
                                            size: 14
                                        }
                                    },
                                    subtitle: {
                                        display: true,
                                        text: 'A partir de 2026',
                                        padding: {
                                            bottom: 10
                                        }
                                    },
                                    legend: {
                                        position: 'bottom'
                                    }
                                }
                            }
                        });
                    },
                    "json"
                );
            });

            document.getElementById("idCheckValidarUsuPass2").addEventListener("change", function() {
                if (this.value == "NO") {
                    this.value = "SI";
                    $("#usu_pass2").prop("disabled", false);
                } else if (this.value == "SI") {
                    this.value = "NO"
                    $("#usu_pass2").prop("disabled", true);
                }
            });

            function editarPerfil() {
                let formData = new FormData();
                formData.append('usu_nom', document.getElementById("usu_nom2").value);
                formData.append('usu_ape', document.getElementById("usu_ape2").value);
                formData.append('usu_correo', document.getElementById("usu_correo2").value);
                formData.append('usu_pass', document.getElementById("usu_pass2").value);
                formData.append('idCheckValidarUsuPass2', document.getElementById("idCheckValidarUsuPass2").value);
                return formData;
            }

            function btnEditPerfil() {
                $.post(URL + "Controller/ctrUsuarios.php?usuarios=get_usuario_x_id",
                    function(data, textStatus, jqXHR) {
                        $("#usu_nom2").val(data.usu_nom);
                        $("#usu_ape2").val(data.usu_ape);
                        $("#usu_correo2").val(data.usu_correo);
                    },
                    "json"
                );
                $("#idCheckValidarUsuPass2").val("NO")
                document.getElementById("usu_pass2").setAttribute("disabled", "");
                $("#modalEditPerfil2").modal("show");
                document.getElementById("formEditPerfil2").reset();
            }

            function btnFormEditPerfil2() {
                let formData = new FormData();
                formData.append('usu_nom', $("#usu_nom2").val());
                formData.append('usu_ape', $("#usu_ape2").val());
                formData.append('usu_correo', $("#usu_correo2").val());

                const cambiarPass = $("#idCheckValidarUsuPass2").prop("checked");
                formData.append('idCheckValidarUsuPass2', cambiarPass ? "SI" : "NO");

                if (cambiarPass) {
                    formData.append('password', $("#usu_pass2").val());
                }

                $.ajax({
                    type: "POST",
                    url: URL + "Controller/ctrUsuarios.php?usuarios=editarPerfil",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        Swal.fire({
                            icon: "success",
                            title: "Bien",
                            text: response.Success,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        $("#modalEditPerfil2").modal("hide");
                    },
                    error: function(err) {
                        let errorMsg = err.responseJSON?.Error || "Error inesperado.";
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: errorMsg,
                            showConfirmButton: true
                        });
                    }
                });
            }
        </script>
        <div id="loader_modal_alta_proy" class="loader-global">
            <div class="spinner-border text-light" style="width: 3rem; height: 3rem;" role="status"></div>
            <span class="mt-3 fw-semibold text-light">Cargando datos...</span>
        </div>
    <?php endif; ?>

<?php } else {
    header("Location:" . URL);
    exit;
} ?>