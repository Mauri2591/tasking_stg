var tabla;
var VALIDAR_SI_HAY_FECHA_INICIO = false;
const tablas = {};
//***************  Borradores  *****************************
$(document).ready(function () {

    let SECTOR_ID = null;
    let CATEGORIA_ID = null;
    let TITULO_EDITADO_MANUAL = false;

    tabla = $("#table_proyectos_borrador").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        "searching": true,
        lenghtChange: false,
        colReorder: true,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_nuevos_borrador",
            type: "post",
            dataType: "json",
            data: {
                // usu_sector: 1
            },
            error: function (e) {}
        },
        "order": [
            [1, "desc"]
        ], //Ordenar descendentemente
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 7, //cantidad de tuplas o filas a mostrar
        "autoWith": false,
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

    tabla = $("#table_proyectos_total").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        "searching": true,
        lenghtChange: false,
        colReorder: true,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_nuevos_borrador",
            type: "post",
            dataType: "json",
            data: {
                // usu_sector: 1
            },
            error: function (e) {}
        },
        "order": [
            [0, "asc"]
        ], //Ordenar descendentemente
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 7, //cantidad de tuplas o filas a mostrar
        "autoWith": false,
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

    tabla = $("#table_proyectos_total_calidad").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        "ordering": true, //  respetar el ORDER BY del SQL
        "lengthChange": false, //  corregido el typo
        dom: 'Bfrtip',
        "searching": true,
        lenghtChange: false,
        colReorder: true,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_total",
            type: "post",
            dataType: "json",
            data: {
                // usu_sector: 1
            },
            error: function (e) {}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 9, //cantidad de tuplas o filas a mostrar
        "autoWith": false,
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

    tabla = $("#table_proyectos_realizados").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        "ordering": true,
        "order": [], //  respetar el ORDER BY del SQL
        "lengthChange": false,
        dom: 'Bfrtip',
        "searching": true,
        lenghtChange: false,
        colReorder: true,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_realizados_vista_calidad",
            type: "post",
            dataType: "json",
            data: {
                estados_id: 3
            },
            error: function (e) {}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 9, //cantidad de tuplas o filas a mostrar
        "autoWith": false,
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

    tabla = $("#table_cross_sell_sectores").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        "ordering": true, //  respetar el ORDER BY del SQL
        "lengthChange": false, //  corregido el typo
        dom: 'Bfrtip',
        "searching": true,
        lenghtChange: false,
        colReorder: true,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=getClientesConSectorSinContratar",
            type: "post",
            dataType: "json",
            data: {
                estados_id: 3
            },
            error: function (e) {}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 9, //cantidad de tuplas o filas a mostrar
        "autoWith": false,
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

    tabla = $("#table_bitacora").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        "ordering": true,
        "lengthChange": true, // Cambiar a true
        "lengthMenu": [
            [10, 20, 50, -1],
            [10, 20, 50, "Todas"]
        ], // Agregar esto
        dom: 'lBfrtip', // Agregar 'l' al inicio
        "searching": true,
        colReorder: true,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_bitacora",
            type: "post",
            dataType: "json",
            data: {},
            error: function (e) {}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 20,
        "autoWith": false,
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
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending": ":Activar para ordenar la columna de manera ascendiente",
                "sSortDescending": ":Activar para ordenar la columna de manera descendiente"
            }
        }
    });

    tabla = $("#table_proyectos_en_proceso").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        "ordering": true, //  respetar el ORDER BY del SQL
        "lengthChange": false, //  corregido el typo
        dom: 'Bfrtip',
        "searching": true,
        lenghtChange: false,
        colReorder: true,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_en_proceso_vista_calidad",
            type: "post",
            dataType: "json",
            data: {},
            error: function (e) {}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 9, //cantidad de tuplas o filas a mostrar
        "autoWith": false,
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

    tabla = $("#table_proyectos_recurrencia").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        "ordering": true, //  respetar el ORDER BY del SQL
        "lengthChange": false, //  corregido el typo
        dom: 'Bfrtip',
        "searching": true,
        lenghtChange: false,
        colReorder: true,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_recurrentes",
            type: "post",
            dataType: "json",
            data: {},
            error: function (e) {}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 9, //cantidad de tuplas o filas a mostrar
        "autoWith": false,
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

    tabla = $("#table_purga").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        "searching": true,
        lenghtChange: false,
        colReorder: true,
        "columnDefs": [{
            "className": "text-center",
            "targets": [2, 3, 4, 5, 6]
        }],
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_purga",
            type: "post",
            dataType: "json",
            data: {},
            error: function (e) {}
        },
        "order": [],

        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 7, //cantidad de tuplas o filas a mostrar
        "autoWith": false,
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

    const elUsuariosSector = document.getElementById('usuarios_sector');
    if (elUsuariosSector) {
        elUsuariosSector.addEventListener('change', function () {
            const checks = document.querySelectorAll('#combo_usuario_x_sector input[type="checkbox"]');
            checks.forEach(check => check.checked = this.checked);
        });
    }

    const elBtnRechequeo = document.getElementById("btn_rechequeo");
    if (elBtnRechequeo) {
        elBtnRechequeo.addEventListener("click", () => {
            $("#ModalRechequeo").modal("show");
            tabla = $("#table_para_rechequeo").DataTable({
                "aProcessing": true,
                "aServerSide": true,
                "ordering": true, //  respetar el ORDER BY del SQL
                "lengthChange": false, //  corregido el typo
                dom: 'Bfrtip',
                "searching": true,
                lenghtChange: false,
                colReorder: true,
                buttons: [
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5'
                ],
                "ajax": {
                    url: "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_en_proceso_vista_calidad",
                    type: "post",
                    dataType: "json",
                    data: {},
                    error: function (e) {}
                },
                "bDestroy": true,
                "responsive": true,
                "bInfo": true,
                "iDisplayLength": 9, //cantidad de tuplas o filas a mostrar
                "autoWith": false,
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
    }


    $('[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        const target = $(e.target).attr('href');

        const tablaMap = {
            '#tab_borradores': '#table_proyectos_borrador',
            '#tab_recurrencia': '#table_proyectos_recurrencia',
            '#tab_en_proceso': '#table_proyectos_en_proceso',
            '#tab_realizados': '#table_proyectos_realizados',
            '#tab_bitacora': '#table_bitacora',
            '#tab_cross_sell_sectores': '#table_cross_sell_sectores',
            '#tab_total': '#table_proyectos_total_calidad',
            '#eliminar_documentacion': '#table_purga'
        };

        const tablaId = tablaMap[target];
        if (tablaId && $.fn.DataTable.isDataTable(tablaId)) {
            $(tablaId).DataTable().ajax.reload(null, false);
        }
    });

    let btn_modal_eliminar_documentacion = document.getElementById("btn_modal_eliminar_documentacion");
    if (btn_modal_eliminar_documentacion) {
        btn_modal_eliminar_documentacion.addEventListener("click", function () {
            $("#modalProyectosCaducados").modal("show");
        });
    }

    let btn_eliminar_caducados = document.getElementById("btn_eliminar_caducados");
    if (btn_eliminar_caducados) {
        btn_eliminar_caducados.addEventListener("click", function () {
            const anios = $("#anios_caducados").val();
            const url = "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_caducados";

            // 1. Contar
            $.post(url, {
                    anios_caducados: anios,
                    accion: "contar"
                }, null, "json")
                .done(function (res) {
                    if (res.status !== "ok") {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: res.msg || "No se pudo consultar"
                        });
                        return;
                    }
                    if (res.proyectos === 0) {
                        Swal.fire({
                            icon: "info",
                            title: "Sin resultados",
                            text: "No hay proyectos con más de " + anios + " año(s).",
                            timer: 1500,
                            showConfirmButton: false
                        });
                        return;
                    }

                    let txt_bloqueados = res.bloqueados > 0 ?
                        `<br><b>${res.bloqueados}</b> proyecto(s) tienen recurrencias en curso y no se eliminarán.` :
                        "";

                    if (res.con_documentos === 0) {
                        Swal.fire({
                            icon: "info",
                            title: "Sin resultados",
                            html: "No hay proyectos vencidos con documentación para eliminar con más de " + anios + " año(s)." + txt_bloqueados
                        });
                        return;
                    }
                    if (res.con_documentos === 0) {
                        Swal.fire({
                            icon: "info",
                            title: "Sin documentación",
                            html: "Hay <b>" + res.proyectos + "</b> proyecto(s) vencido(s), pero ninguno tiene documentación para eliminar." + txt_bloqueados
                        });
                        return;
                    }

                    // 2. Confirmar
                    Swal.fire({
                        icon: "warning",
                        title: "¿Eliminar documentación?",
                        html: "Se encontraron <b>" + res.con_documentos + "</b> proyecto(s) vencido(s) con documentación de más de " + anios + " año(s)." +
                            txt_bloqueados + "<br>" +
                            "Esta acción no se puede deshacer.",
                        showCancelButton: true,
                        confirmButtonText: "Sí, eliminar",
                        cancelButtonText: "Cancelar",
                        confirmButtonColor: "#d33"
                    }).then((result) => {
                        if (!result.isConfirmed) return;

                        // 3. Eliminar
                        $.post(url, {
                                anios_caducados: anios
                            }, null, "json")
                            .done(function (response) {
                                if (response.status !== "ok") {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Error",
                                        text: response.msg || "No se pudo completar la acción"
                                    });
                                    return;
                                }
                                if ($.fn.DataTable.isDataTable('#table_purga')) {
                                    $('#table_purga').DataTable().ajax.reload(null, false);
                                }
                                Swal.fire({
                                    icon: "success",
                                    title: "Listo",
                                    html: "<b>" + response.purgados + "</b> proyecto(s) purgado(s) correctamente." +
                                        (response.bloqueados > 0 ? "<br>Omitidos por recurrencia en curso: <b>" + response.bloqueados + "</b>" : "")
                                });
                            })
                            .fail(function (xhr) {
                                console.error(xhr.responseText);
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: "Error en la petición"
                                });
                            });
                    });
                })
                .fail(function (xhr) {
                    console.error(xhr.responseText);
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "Error en la petición"
                    });
                });
        });
    }
});

$("#combo_sector_proy_nuevo").change(function (e) {
    // e.preventDefault();

    switch (this.value) {
        case '1': //EH
            document.getElementById('container_ips_urls').innerHTML =
                `<div class="col-sm-3 mr-1">
                <div class="mb-3">
                    <span class="badge bg-light fs-10 mb-1 text-dark">Ip's</span>
                    <input type="hidden" hidden value="IP">
                    <textarea class="form-control" id="ips_proy_nuevo_eh" rows="3"
                        placeholder="Ingrese las Ips"></textarea>
                </div>
                    <div id="mje_ips_proy_nuevo_eh">

                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Url's</span>
                        <input type="hidden" hidden value="URL">
                        <textarea class="form-control" id="urls_proy_nuevo_eh" rows="3"
                            placeholder="Ingrese las URL's"></textarea>
                    </div>
                    <div id="mje_urls_proy_nuevo_eh">
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="OTROS">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Otros activos</span>

                        <textarea class="form-control" id="otros_proy_nuevo" rows="3"
                            placeholder="Otros"></textarea>
                    </div>
                    <div id="mje_urls_proy_nuevo_otros">
                    </div>
                </div>`;
            activarValidacionTextarea(
                "ips_proy_nuevo_eh",
                "mje_ips_proy_nuevo_eh",
                "IP"
            );

            activarValidacionTextarea(
                "urls_proy_nuevo_eh",
                "mje_urls_proy_nuevo_eh",
                "URL"
            );
            break;

        case '2': //SOC
            document.getElementById('container_ips_urls').innerHTML =
                `<div class="col-sm-3 mr-1">
                <div class="mb-3">
                    <span class="badge bg-light fs-10 mb-1 text-dark">Dispositivos</span>
                    <input type="hidden" hidden value="DISPOSITIVOS">
                    <textarea class="form-control" id="dispositivos_proy_nuevo_soc" rows="3"
                        placeholder="Engrese dispositivos"></textarea>
                </div>
                    <div id="mje_dispositivos_proy_nuevo_soc">

                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Agentes</span>
                        <input type="hidden" hidden value="AGENTES">
                        <textarea class="form-control" id="agentes_proy_nuevo_soc" rows="3"
                            placeholder="Ingrese los agentes"></textarea>
                    </div>
                    <div id="mje_agentes_proy_nuevo_soc">
                    </div>
                </div>
               <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="OTROS">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Otros activos</span>

                        <textarea class="form-control" id="otros_proy_nuevo" rows="3"
                            placeholder="Otros"></textarea>
                    </div>
                    <div id="mje_urls_proy_nuevo_otros">
                </div>
            `;
            break;

        case '3': //SASE
            document.getElementById('container_ips_urls').innerHTML =
                `<div class="col-sm-3 mr-1">
                <div class="mb-3">
                    <span class="badge bg-light fs-10 mb-1 text-dark">Ip's</span>
                    <input type="hidden" hidden value="IP">
                    <textarea class="form-control" id="ips_proy_nuevo_eh" rows="3"
                        placeholder="Engrese las Ips"></textarea>
                </div>
                    <div id="mje_ips_proy_nuevo_eh">

                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Equipos</span>
                        <input type="hidden" hidden value="EQUIPOS">
                        <textarea class="form-control" id="equipos_proy_nuevo_sase" rows="3"
                            placeholder="Ingrese los equipos"></textarea>
                    </div>
                    <div id="mje_equipos_proy_nuevo_sase">
                    </div>
                </div>
               <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="OTROS">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Otros activos</span>

                        <textarea class="form-control" id="otros_proy_nuevo" rows="3"
                            placeholder="Otros"></textarea>
                    </div>
                    <div id="mje_urls_proy_nuevo_otros">
                </div>`;
            break;

        case '4': //CALIDAD
            document.getElementById('container_ips_urls').innerHTML =
                `<div class="col-sm-3 mr-1">
           
                </div>`;
            break;

        case '5': //IR
            document.getElementById('container_ips_urls').innerHTML =
                `<div class="col-sm-3 mr-1">
                <div class="mb-3">
                    <span class="badge bg-light fs-10 mb-1 text-dark">Ip's</span>
                    <input type="hidden" hidden value="IP">
                    <textarea class="form-control" id="ips_proy_nuevo_eh" rows="3"
                        placeholder="Engrese las Ips"></textarea>
                </div>
                    <div id="mje_ips_proy_nuevo_eh">

                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Url's</span>
                        <input type="hidden" hidden value="URL">
                        <textarea class="form-control" id="urls_proy_nuevo_eh" rows="3"
                            placeholder="Ingrese las URL's"></textarea>
                    </div>
                    <div id="mje_urls_proy_nuevo_eh">
                    </div>
                </div>

                <div class="col-sm-3">
                 <div class="mb-3">
                    <span class="badge bg-light fs-10 mb-1 text-dark">Dispositivos</span>
                    <input type="hidden" hidden value="DISPOSITIVOS">
                    <textarea class="form-control" id="dispositivos_proy_nuevo_soc" rows="3"
                        placeholder="Engrese dispositivos"></textarea>
                </div>
                    <div id="mje_dispositivos_proy_nuevo_soc">

                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Agentes</span>
                        <input type="hidden" hidden value="AGENTES">
                        <textarea class="form-control" id="agentes_proy_nuevo_soc" rows="3"
                            placeholder="Ingrese los agentes"></textarea>
                    </div>
                    <div id="mje_agentes_proy_nuevo_soc">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Equipos</span>
                        <input type="hidden" hidden value="EQUIPOS">
                        <textarea class="form-control" id="equipos_proy_nuevo_sase" rows="3"
                            placeholder="Ingrese los equipos"></textarea>
                    </div>
                    <div id="mje_equipos_proy_nuevo_sase">
                    </div>
                </div>
                <div class="col-sm-3 mr-1">
                <div class="mb-3">
                    <span class="badge bg-light fs-10 mb-1 text-dark">Servidores On-prem</span>
                    <input type="hidden" hidden value="SERVIDOR_ON_PREM">
                    <textarea class="form-control" id="servidores_on_prem_proy_nuevo" rows="3"
                        placeholder="Engrese los Servidores On-prem"></textarea>
                </div>
  
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Servidores Cloud</span>
                        <input type="hidden" hidden value="SERVIDOR_CLOUD">
                        <textarea class="form-control" id="servidores_cloud_proy_nuevo" rows="3"
                            placeholder="Ingrese los Servidores Cloud"></textarea>
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="LICENCIAS_ON_PREM">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Licencias On-prem</span>

                        <textarea class="form-control" id="licencias_on_prem_proy_nuevo" rows="3"
                            placeholder="Licencias on-prem"></textarea>
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="LICENCIAS_CLOUD">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Licencias Cloud</span>

                        <textarea class="form-control" id="licencias_cloud_proy_nuevo" rows="3"
                            placeholder="Licencias cloud"></textarea>
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="MODULOS_ON_PREM">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Modulos On-prem</span>

                        <textarea class="form-control" id="modulos_on_prem_proy_nuevo" rows="3"
                            placeholder="Modulos on-prem"></textarea>
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="MODULOS_CLOUD">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Modulos Cloud</span>

                        <textarea class="form-control" id="modulos_cloud_proy_nuevo" rows="3"
                            placeholder="Modulos cloud"></textarea>
                    </div>
                </div>
                 <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="OTROS">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Otros activos</span>

                        <textarea class="form-control" id="otros_proy_nuevo" rows="3"
                            placeholder="Otros"></textarea>
                    </div>
                    <div id="mje_urls_proy_nuevo_otros">
                </div>`;
            activarValidacionTextarea(
                "ips_proy_nuevo_eh",
                "mje_ips_proy_nuevo_eh",
                "IP"
            );

            activarValidacionTextarea(
                "urls_proy_nuevo_eh",
                "mje_urls_proy_nuevo_eh",
                "URL"
            );
            break;

        case '6': //CONSULTING
            document.getElementById('container_ips_urls').innerHTML =
                `<div class="col-sm-3 mr-1">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Casillas</span>
                        <input type="hidden" hidden value="CASILLAS">
                        <textarea class="form-control" id="casillas_proy_nuevo" rows="3"
                            placeholder="Ingrese las Casillas"></textarea>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Tematicas</span>
                        <input type="hidden" hidden value="TEMATICAS">
                        <textarea class="form-control" id="tematicas_proy_nuevo" rows="3"
                            placeholder="Ingrese las Tematicas"></textarea>
                    </div>
                </div>
                
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="CAMPANIAS">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Campañas</span>

                        <textarea class="form-control" id="campanias_proy_nuevo" rows="3"
                            placeholder="Ingrese las Campañas"></textarea>
                    </div>
                </div>

                <div class="col-sm-3 mr-1">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Transacciones</span>
                        <input type="hidden" hidden value="TRANSACCIONES">
                        <textarea class="form-control" id="transacciones_proy_nuevo" rows="3"
                            placeholder="Ingrese las Transacciones"></textarea>
                    </div>
                </div>

                <div class="col-sm-3 mr-1">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Adicionales</span>
                        <input type="hidden" hidden value="ADICIONALES">
                        <textarea class="form-control" id="adicionales_proy_nuevo" rows="3"
                            placeholder="Ingrese las Adicionales"></textarea>
                    </div>
                </div>
                `;
            break;

        case '7': //FUNCTIONAL SERVICES
            document.getElementById('container_ips_urls').innerHTML =
                `<div class="col-sm-3 mr-1">
                <div class="mb-3">
                    <span class="badge bg-light fs-10 mb-1 text-dark">Servidores On-prem</span>
                    <input type="hidden" hidden value="SERVIDOR_ON_PREM">
                    <textarea class="form-control" id="servidores_on_prem_proy_nuevo" rows="3"
                        placeholder="Engrese los Servidores On-prem"></textarea>
                </div>
  
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Servidores Cloud</span>
                        <input type="hidden" hidden value="SERVIDOR_CLOUD">
                        <textarea class="form-control" id="servidores_cloud_proy_nuevo" rows="3"
                            placeholder="Ingrese los Servidores Cloud"></textarea>
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="LICENCIAS_ON_PREM">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Licencias On-prem</span>

                        <textarea class="form-control" id="licencias_on_prem_proy_nuevo" rows="3"
                            placeholder="Licencias on-prem"></textarea>
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="LICENCIAS_CLOUD">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Licencias Cloud</span>

                        <textarea class="form-control" id="licencias_cloud_proy_nuevo" rows="3"
                            placeholder="Licencias cloud"></textarea>
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="MODULOS_ON_PREM">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Modulos On-prem</span>

                        <textarea class="form-control" id="modulos_on_prem_proy_nuevo" rows="3"
                            placeholder="Modulos on-prem"></textarea>
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="MODULOS_CLOUD">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Modulos Cloud</span>

                        <textarea class="form-control" id="modulos_cloud_proy_nuevo" rows="3"
                            placeholder="Modulos cloud"></textarea>
                    </div>
                </div>
                `;

            break;

        case '8': //PLATFORMS Y ARCHITECTURE
            document.getElementById('container_ips_urls').innerHTML =
                `<div class="col-sm-3 mr-1">
                <div class="mb-3">
                    <span class="badge bg-light fs-10 mb-1 text-dark">Ip's</span>
                    <input type="hidden" hidden value="IP">
                    <textarea class="form-control" id="ips_proy_nuevo_eh" rows="3"
                        placeholder="Engrese las Ips"></textarea>
                </div>
                    <div id="mje_ips_proy_nuevo_eh">

                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Url's</span>
                        <input type="hidden" hidden value="URL">
                        <textarea class="form-control" id="urls_proy_nuevo_eh" rows="3"
                            placeholder="Ingrese las URL's"></textarea>
                    </div>
                    <div id="mje_urls_proy_nuevo_eh">
                    </div>
                </div>
                <div class="col-sm-3 ml-1">
                    <div class="mb-3">
                        <input type="hidden" hidden value="OTROS">
                        <span class="badge bg-light fs-10 mb-1 text-dark">Otros activos</span>

                        <textarea class="form-control" id="otros_proy_nuevo" rows="3"
                            placeholder="Otros"></textarea>
                    </div>
                    <div id="mje_urls_proy_nuevo_otros">
                    </div>
                </div>`;
            activarValidacionTextarea(
                "ips_proy_nuevo_eh",
                "mje_ips_proy_nuevo_eh",
                "IP"
            );

            activarValidacionTextarea(
                "urls_proy_nuevo_eh",
                "mje_urls_proy_nuevo_eh",
                "URL"
            );
            break;
        default:
            break;
    }
});

function validarIP(ip) {
    const regexIP = /^(25[0-5]|2[0-4][0-9]|1?[0-9]{1,2})(\.(25[0-5]|2[0-4][0-9]|1?[0-9]{1,2})){3}$/;
    return regexIP.test(ip);
}

function validarURL(url) {
    return url.startsWith("http://") || url.startsWith("https://");
}

function activarValidacionTextarea(textareaId, mensajeId, tipo) {
    const textarea = document.getElementById(textareaId);
    if (!textarea) return;
    textarea.addEventListener("input", function () {
        if (this.value.trim() === "") {
            document.getElementById(mensajeId).innerHTML = "";
            return;
        }
        const items = this.value
            .split(/[\s,]+/)
            .map(x => x.trim())
            .filter(x => x.length > 0);
        this.value = items.join('\n');
        let invalidos = [];
        if (tipo === "IP") {
            invalidos = items.filter(i => !validarIP(i));
        }
        if (tipo === "URL") {
            invalidos = items.filter(i => !validarURL(i));
        }
        if (invalidos.length > 0) {
            const lista = invalidos.map(i => `<li>${i}</li>`).join('');
            document.getElementById(mensajeId).innerHTML =
                `<div class="alert alert-warning text-center">
                <strong>Formato inválido</strong>
                <ul class="mb-0">${lista}</ul>
            </div>`;
        } else {
            document.getElementById(mensajeId).innerHTML = "";
        }
    });
}

function validar_combo_prioridad(valorInicial) {
    const $combo = $("#combo_prioridad_proy_nuevo");

    const aplicarColor = (valor) => {
        valor = valor.toString();
        $combo.removeClass("border border-success border-warning border-danger");
        switch (valor) {
            case '1':
                $combo.addClass("border border-success");
                break;
            case '2':
                $combo.addClass("border border-warning");
                break;
            case '3':
                $combo.addClass("border border-danger");
                break;
            default:
                $combo.addClass("border border-success");
        }
    };
    aplicarColor(valorInicial);
    $combo.off("change").on("change", function () {
        aplicarColor(this.value);
    });
}

function gestionar_proy_borrador(proy_id, id_proyecto_cantidad_servicios, id) {

    // ===============================
    // FIX A: reset + ids ANTES de cualquier $.post
    // ===============================
    document.getElementById("form_alta_proyecto").reset();
    $("#mdl_id_proyecto_gestionado").val(id);
    $("#id_proyecto_gestionado").val(id);
    $("#id_proyecto_cantidad_servicios").val(id_proyecto_cantidad_servicios);
    $("#proy_id").val(proy_id);

    // Loader: se muestra ya y se oculta cuando terminan todas las peticiones
    $("#loader_modal_alta_proy").css("display", "flex");
    $(document).off("ajaxStop.loaderAlta").one("ajaxStop.loaderAlta", function () {
        $("#loader_modal_alta_proy").fadeOut(200);
        const elRefPro = document.getElementById("client_refPro_proy_nuevo");
        if (elRefPro) elRefPro.focus();
    });

    // Seguridad: si algo queda colgado, se libera a los 15 s
    setTimeout(() => $("#loader_modal_alta_proy").fadeOut(200), 15000);

    // Placeholder mientras cargan los combos (evita ver ETHICAL HACKING por default)
    if (id) {
        const cargando = '<option value="">Cargando...</option>';
        $("#combo_sector_proy_nuevo, #combo_categoria_proy_nuevo, #combo_subcategoria_proy_nuevo, #combo_prioridad_proy_nuevo").html(cargando);
        $("#combo_usuario_x_sector").html('<small class="text-muted">Cargando...</small>');
    }

    function actualizarTitulo() {

        if (TITULO_EDITADO_MANUAL) return;

        const client_rs = $("#client_rs_alta_proy").val() || "";
        const ref = $("#client_refPro_proy_nuevo").val()?.trim() || "";
        const recurrencia = $("#combo_recurrente_proy_nuevo").val()?.trim().toUpperCase() || "";

        let base = $("#titulo_client_rs_alta_proy").data("base") || client_rs;

        let extra = "";
        let tituloActual = $("#titulo_client_rs_alta_proy").val();

        if (tituloActual.includes(" - ")) {
            extra = " - " + tituloActual.split(" - ")[1];
        }

        let nuevoTitulo = base;

        if (ref) nuevoTitulo += `_Ref ${ref}`;
        if (recurrencia && recurrencia !== "NO" && recurrencia !== "0") {
            nuevoTitulo += `_Recurrente SI`;
        }

        nuevoTitulo += extra;

        $("#titulo_client_rs_alta_proy").val(nuevoTitulo);
    }

    $.ajax({
        type: "POST",
        url: "../../../../../Controller/ctrProyectos.php?proy=get_sector_x_proy",
        data: {
            id: id
        },
        dataType: "json",
        success: function (response) {

            let sector_id = parseInt(response.sector_id);

            console.log("sector:", sector_id);

            if (sector_id === 4) {
                $("#icon_activos").hide();
                $("#span_activos").hide();
            } else {
                $("#icon_activos").show();
                $("#span_activos").show();
            }

        }
    });

    if (!id) {
        $("#cont_activos_ips_urls_otros").show();
        $("#cont_archivo").show();
        $("#cont_activos").hide();
        $("#recurrencia").show();
        $("#cont_combo_workshop").hide();
    } else {
        $("#cont_activos").show();
        $("#recurrencia").hide();
        $("#cont_combo_workshop").show();
        $("#mdl_id_proyecto_gestionado_nuevos_hosts").val(id); //id para modificar hosts de un proeycto creado
    }

    // FIX: ahora #id_proyecto_gestionado ya tiene el id correcto
    $.post("../../../../../Controller/ctrProyectos.php?proy=get_workshop", {
            id_proyecto_gestionado: $("#id_proyecto_gestionado").val()
        },
        function (data, textStatus, jqXHR) {

            if (data === false || data == null) {
                $("#combo_workshop").val("NO");
            } else {
                if (data.est == 1) {
                    $("#combo_workshop").val("SI");
                } else {
                    $("#combo_workshop").val("NO");
                }
            }
        },
        "json"
    );

    let UPDATE_PROY_RECURRENCIA = false;

    $.post("../../../../../Controller/ctrProyectos.php?proy=validar_si_es_recurrente", {
            id_proyecto_cantidad_servicios: id_proyecto_cantidad_servicios
        },

        function (data, textStatus, jqXHR) {
            if (data.validacion_recurrente == "SI_RECURRENTE") {
                UPDATE_PROY_RECURRENCIA = true;
                $.post("../../../../../Controller/ctrProyectos.php?proy=get_id_proyecto_recurrencia", {
                        id: id
                    },
                    function (data, textStatus, jqXHR) {
                        if (data.id_proyecto_recurrencia != null) {
                            UPDATE_PROY_RECURRENCIA = true; // tiene valor
                        } else {
                            UPDATE_PROY_RECURRENCIA = false; // no tiene valor
                        }

                        if (UPDATE_PROY_RECURRENCIA == false) {
                            $.post("../../../../../Controller/ctrProyectos.php?proy=get_primer_id_proyecto_recurrencia", {
                                    id_proyecto_cantidad_servicios: id_proyecto_cantidad_servicios
                                },
                                function (data, textStatus, jqXHR) {
                                    console.log(data);

                                    const ACTIVO = data.activo;
                                    const ID = data.id;

                                    if (ACTIVO == 'NO') {
                                        $.when(
                                            $.post("../../../../../Controller/ctrProyectos.php?proy=update_proyecto_recurrencia", {
                                                id: ID,
                                                id_proyecto_gestionado: $("#id_proyecto_gestionado").val()
                                            }),
                                            $.post("../../../../../Controller/ctrProyectos.php?proy=update_id_proyecto_recurrencia_proyecto_gestionado", {
                                                id: id,
                                                id_proyecto_recurrencia: ID
                                            })
                                        ).done(function () {
                                            Toastify({
                                                text: "Proyecto agregado a la recurrencia correctamente",
                                                duration: 1000,
                                                gravity: "top",
                                                position: "right",
                                                backgroundColor: "#0ab39c",
                                            }).showToast();

                                            if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                                                $("#table_proyectos_borrador").DataTable().ajax.reload(null, false);
                                            }
                                            if ($.fn.DataTable.isDataTable('#table_proyectos_recurrencia')) {
                                                $('#table_proyectos_recurrencia').DataTable().ajax.reload(null, false);
                                            }
                                        }).fail(function (xhr) {
                                            console.error("Error al actualizar recurrencia:", xhr.responseText);
                                        });
                                    }
                                },
                                "json"
                            );

                            $.post("../../../../../Controller/ctrProyectos.php?proy=get_datos_proyecto_creado", {
                                    id: $("#mdl_id_proyecto_gestionado").val()
                                },
                                function (data, textStatus, jqXHR) {
                                    $("#titulo_client_rs_alta_proy")
                                        .val(data.titulo)
                                        .data("base", data.titulo.split("_Ref")[0]); // CLAVE
                                },
                                "json"
                            );
                        }
                    },
                    "json"
                );
            } else {
                UPDATE_PROY_RECURRENCIA = false;
                return;
            }
        },
        "json"
    );

    // ===============================
    // FIX B: no pisar el id cuando se edita un proyecto existente
    // ===============================
    $.post("../../../../../Controller/ctrProyectos.php?proy=get_primer_id_proyecto_gestionado", {
            id_proyecto_cantidad_servicios: id_proyecto_cantidad_servicios
        },
        function (data, textStatus, jqXHR) {
            if (!id) {
                $("#mdl_id_proyecto_gestionado").val(data.id_proyecto_gestionado);
            }
        },
        "json"
    );

    $("#ModalAltaProject").modal("show");
    $("#btn_crear_proyecto").show();
    $("#btn_cambiar_estado_proyecto").hide();
    $("#btn_cambiar_estado_proyecto_pre_nuevo").hide();
    $("#btn_eliminar_proyecto").show();
    $("#btn_finalizar_estado_proyecto").hide();
    $("#btn_editar_proyecto").hide();
    $("#combo_recurrente_proy_nuevo").show();

    function get_data_editar_proyecto() {

        let formData = new FormData();

        let checkboxes = document.querySelectorAll('#combo_usuario_x_sector input[name="usu_asignado[]"]:checked');
        checkboxes.forEach(check => {
            formData.append('usu_asignado[]', check.value);
        });

        let hs_dimensionadas = document.getElementById('hs_dimensionadas').value.trim();


        if (isNaN(hs_dimensionadas) || hs_dimensionadas === "" || parseFloat(hs_dimensionadas) <= 0) {
            Swal.fire({
                icon: "warning",
                title: "Error",
                text: "El campo 'hs_dimensionadas' debe ser un número positivo.",
                timer: 1500
            });
            return null;
        }

        // Aseguro que el ID venga del campo correcto
        let idProyecto = $("#id_proyecto_gestionado").val() || id || null;
        if (!idProyecto) {
            console.error("No se encontró el id_proyecto_gestionado");
            return null;
        }
        formData.append('id', idProyecto);
        formData.append('id_proyecto_gestionado', idProyecto);
        formData.append('cat_id', $("#combo_categoria_proy_nuevo").val());
        formData.append('cats_id', $("#combo_subcategoria_proy_nuevo").val());
        formData.append('sector_id', $("#combo_sector_proy_nuevo").val());
        formData.append('usu_id', $("#combo_usuario_x_sector").val());
        formData.append('prioridad_id', $("#combo_prioridad_proy_nuevo").val());
        formData.append('titulo', $("#titulo_client_rs_alta_proy").val());
        formData.append('descripcion', $("#descripcion_proy").val());
        formData.append('refProy', $("#client_refPro_proy_nuevo").val());
        formData.append('correo_envio_cliente', $("#correo_envio_cliente").val());
        formData.append('correo_envio_cliente_copias', $("#correo_envio_cliente_copias").val());
        formData.append('recurrencia', $("#combo_recurrente_proy_nuevo").val() || 0);
        formData.append('fech_inicio', $("#fech_ini_proy_nuevo").val());
        formData.append('fech_fin', $("#fech_fin_proy_nuevo").val());
        formData.append('fech_vantive', $("#fech_vantive").val());
        formData.append('hs_dimensionadas', hs_dimensionadas);
        formData.append('fecha_contrato', $("#fecha_contrato").val());
        formData.append('plazo_meses', $("#plazo_meses").val());
        formData.append('posee_licencias', $("#posee_licencias").val());
        formData.append('fecha_vencimiento_licencias', $("#fecha_vencimiento_licencias").val());
        return formData;
    }

    $.post("../../../../../Controller/ctrProyectos.php?proy=get_client_y_pais_para_proy_borrador", {
        proy_id: proy_id
    }, function (data) {
        const client_rs = data.client_rs;
        const tituloDefault = `${client_rs}`; //  Sin fecha de creación

        // Asigna los valores base
        $("#client_rs_alta_proy").val(client_rs);
        $("#pais_id_carga_proy").val(data.pais_nombre);

        // ===============================
        // FIX C: título por defecto solo para proyecto nuevo
        // ===============================
        if (!id) {
            $("#titulo_client_rs_alta_proy")
                .val(tituloDefault)
                .data("base", client_rs);
        }

        TITULO_EDITADO_MANUAL = false;

        $("#proy_cliente_periodo").text(data.titulo);
        // Registrar eventos
        $("#client_refPro_proy_nuevo").off("input").on("input", actualizarTitulo);
        $("#combo_recurrente_proy_nuevo").off("change").on("change", actualizarTitulo);
        $("#titulo_client_rs_alta_proy").off("input").on("input", function () {
            TITULO_EDITADO_MANUAL = true;
        });
    }, "json");

    $("#combo_categoria_proy_nuevo").prop("disabled", false);
    $("#combo_subcategoria_proy_nuevo").prop("disabled", false);
    $("#combo_sector_proy_nuevo").prop("disabled", false);
    // $("#client_refPro_proy_nuevo").prop("disabled", false);

    $.post("../../../../../Controller/ctrProyectos.php?proy=get_datos_proyecto_creado", {
        id: $("#mdl_id_proyecto_gestionado").val()
    }, function (data, textStatus, jqXHR) {

        SECTOR_ID = data.sector_id;
        CATEGORIA_ID = data.cat_id;

        $("#contenedor_cont_activos").show();

        if (data.cat_id == 78) {
            $("#cont_combo_workshop").hide();
            $("#contenedor_cont_activos").hide();
        } else {
            $("#cont_combo_workshop").show();
            $("#contenedor_cont_activos").show();
        }

        // Proyecto existente: sector y categoría (producto) siempre bloqueados
        if (data) {
            $("#combo_categoria_proy_nuevo").prop("disabled", true);
            $("#combo_sector_proy_nuevo").prop("disabled", true);
        }

        VALIDAR_SI_HAY_FECHA_INICIO = !!data.fech_inicio;

        if (data) {
            $("#combo_recurrente_proy_nuevo").hide();

            $("#cont_activos").show();
            $("#cont_activos_ips_urls_otros").hide();
            $("#btn_crear_proyecto").hide();
            $("#btn_cambiar_estado_proyecto").show();
            $("#btn_cambiar_estado_proyecto_pre_nuevo").show();
            $("#btn_eliminar_proyecto").show();
            $("#btn_finalizar_estado_proyecto").show();
            $("#btn_editar_proyecto").show();

            let img = `<img src="${URL + "/View/Home/Public/Uploads/Calidad/" + data.archivo}" width="100%" height="100%" alt="Imagen Proyecto cargado">`;

            $("#descripcion_proy").val(data.descripcion);
            $("#hs_dimensionadas").val(data.hs_dimensionadas);
            $("#client_refPro_proy_nuevo").val(data.refProy);
            $("#correo_envio_cliente").val(data.correo_envio_cliente);
            $("#correo_envio_cliente_copias").val(data.correo_envio_cliente_copias);

            $("#combo_recurrente_proy_nuevo").val(data.recurrencia);
            $("#fech_ini_proy_nuevo").val(data.fech_inicio);

            $("#fecha_contrato").val(data.fecha_contrato);
            $("#plazo_meses").val(data.plazo_meses);
            $("#posee_licencias").val(data.posee_licencias);
            $("#fecha_vencimiento_licencias").val(data.fecha_vencimiento_licencias);
            $("#fecha_contrato").val(data.fecha_contrato);

            $("#titulo_client_rs_alta_proy")
                .val(data.titulo)
                .data("base", data.titulo.split("_Ref")[0]);

            // Combos en paralelo (antes estaban anidados dentro de get_sectores)
            $.post("../../../../../Controller/ctrProyectos.php?proy=get_sectores", function (res) {
                $("#combo_sector_proy_nuevo").html(res);
                $("#combo_sector_proy_nuevo").val(data.sector_id);
            });

            $.post("../../../../../Controller/ctrProyectos.php?proy=get_combo_categorias_x_sector", {
                sector_id: data.sector_id
            }, function (res) {
                $("#combo_categoria_proy_nuevo").html(res);
                $("#combo_categoria_proy_nuevo").val(data.cat_id);
            });

            $.post("../../../../../Controller/ctrProyectos.php?proy=get_combo_productos_tipos", {
                producto_id: data.cat_id
            }, function (res) {
                $("#combo_subcategoria_proy_nuevo").html(res);
                $("#combo_subcategoria_proy_nuevo").val(data.cats_id);
            });

            $.post("../../../../../Controller/ctrProyectos.php?proy=get_usuarios_x_sector", {
                sector_id: data.sector_id,
                id_proyecto_gestionado: id
            }, function (res) {
                $("#combo_usuario_x_sector").html(res);
            });

            $.post("../../../../../Controller/ctrProyectos.php?proy=get_combo_prioridad_proy_nuevo_eh", function (res) {
                $("#combo_prioridad_proy_nuevo").html(res);
                $("#combo_prioridad_proy_nuevo").val(data.prioridad_id);
                validar_combo_prioridad(data.prioridad_id);
            });

            $("#fech_fin_proy_nuevo").val(data.fech_fin);
            $("#fech_vantive").val(data.fech_vantive);

            $("#cont_img_proy_cargado").html(img);
            $("#cont_archivo").hide();


            $("#btn_cambiar_estado_proyecto").off().on("click", function (e) {
                e.preventDefault();

                if ($("#fech_ini_proy_nuevo").val() == '' || VALIDAR_SI_HAY_FECHA_INICIO == false) {
                    Swal.fire({
                        icon: "warning",
                        title: "Error",
                        text: "Debe seleccionar una fecha inicio",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    return;
                }

                Swal.fire({
                    icon: "question",
                    title: "Atención!",
                    text: "¿Desea pasar el proyecto a Nuevo?",
                    showCancelButton: true,
                    showConfirmButtonText: true
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.post("../../../../../Controller/ctrProyectos.php?proy=cambiar_a_abierto", {
                            id: $("#id_proyecto_gestionado").val()
                        },
                        "json"
                    );

                    $.post(
                        "../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                            id_proyecto_gestionado: $("#id_proyecto_gestionado").val(),
                            estados_id: 1
                        }
                    );

                    setTimeout(() => {
                        if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                            $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                        }
                        if ($.fn.DataTable.isDataTable('#table_proyectos_nuevos_eh_vas')) {
                            $('#table_proyectos_nuevos_eh_vas').DataTable().ajax.reload(null, false);
                        }
                        if ($.fn.DataTable.isDataTable('#table_proyectos_en_proceso')) {
                            $('#table_proyectos_en_proceso').DataTable().ajax.reload(null, false);
                        }
                        if ($.fn.DataTable.isDataTable('#table_proyectos_recurrencia')) {
                            $('#table_proyectos_recurrencia').DataTable().ajax.reload(null, false);
                        }
                        if ($.fn.DataTable.isDataTable('#table_proyectos_total_calidad')) {
                            $('#table_proyectos_total_calidad').DataTable().ajax.reload(null, false);
                        }
                    }, 500);

                    Swal.fire({
                        icon: "success",
                        title: "Bien",
                        text: "Proyecto pasado a Nuevo!",
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $("#ModalAltaProject").modal("hide");
                });
            });


            $("#btn_cambiar_estado_proyecto_pre_nuevo").off().on("click", function (e) {
                e.preventDefault();

                if ($("#fech_ini_proy_nuevo").val() == '' || VALIDAR_SI_HAY_FECHA_INICIO == false) {
                    Swal.fire({
                        icon: "warning",
                        title: "Error",
                        text: "Debe seleccionar una fecha inicio",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    return;
                }

                Swal.fire({
                    icon: "question",
                    title: "Atención!",
                    text: "¿Desea pasar el proyecto a Pre-Nuevo?",
                    showCancelButton: true,
                    showConfirmButton: true
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.post("../../../../../Controller/ctrProyectos.php?proy=cambiar_estado", {
                            estados_id: 26,
                            id: $("#id_proyecto_gestionado").val()
                        },
                        "json"
                    );

                    $.post(
                        "../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                            id_proyecto_gestionado: $("#id_proyecto_gestionado").val(),
                            estados_id: 26
                        }
                    );

                    const tablas = [
                        "#table_proyectos_borrador",
                        "#table_proyectos_nuevos_eh_vas",
                        "#table_proyectos_en_proceso",
                        "#table_proyectos_recurrencia",
                        "#table_proyectos_total_calidad",
                        "#table_bitacora"
                    ];

                    setTimeout(() => {
                        tablas.forEach(function (tabla) {
                            if ($.fn.DataTable.isDataTable(tabla)) {
                                $(tabla).DataTable().ajax.reload(null, false);
                            }
                        });
                    }, 500);

                    Swal.fire({
                        icon: "success",
                        title: "Bien",
                        text: "Proyecto pasado a Pre-Nuevo!",
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $("#ModalAltaProject").modal("hide");
                });
            });

            // ===============================
            // BOTÓN Editar proyecto
            // ===============================
            $("#btn_editar_proyecto").attr("type", "button").off().on("click", function (e) {
                e.preventDefault();
                e.stopPropagation();

                let sectorActual = $("#combo_sector_proy_nuevo").val();
                let categoriaActual = $("#combo_categoria_proy_nuevo").val();

                if (
                    parseInt(sectorActual) !== parseInt(SECTOR_ID) ||
                    parseInt(categoriaActual) !== parseInt(CATEGORIA_ID)
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "Error",
                        text: "No es posible modificar el sector o la categoría del proyecto. Actualice la página para restaurar los valores originales y continuar"
                    });
                    return;
                }


                let dataForm = get_data_editar_proyecto();

                if (!dataForm) return; // Detiene si hubo error en la validación
                $.ajax({
                    type: "POST",
                    url: "../../../../../Controller/ctrProyectos.php?proy=update_proyecto",
                    data: dataForm,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function (response) {
                        console.log("proyecto completo actualizado", response);

                        if (response.status === "success") {
                            Swal.fire({
                                icon: "success",
                                title: "¡Bien!",
                                text: "Proyecto actualizado correctamente",
                                showCancelButton: false,
                                showConfirmButton: false,
                                timer: 1500
                            });

                            $.post(
                                "../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                                    id_proyecto_gestionado: dataForm.get('id_proyecto_gestionado'),
                                    estados_id: 18
                                }
                            );

                            // Workshop: solo si el update del proyecto salió bien
                            actualizar_workshop();

                            setTimeout(() => {
                                VALIDAR_SI_HAY_FECHA_INICIO = true;
                                if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                                    $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                                }
                            }, 500);
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: response.message || "Hubo un error al actualizar el proyecto",
                                showConfirmButton: true
                            });
                        }
                    },
                    error: function (xhr) {
                        console.error("error al actualizar proyecto", xhr.status, xhr.responseText);
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Datos invalidos (HTTP " + xhr.status + ")",
                            showConfirmButton: true
                        });
                    }
                });
            });

        } else {
            validar_combo_prioridad(1);
            $("#cont_activos").hide();
            $("#cont_activos_ips_urls_otros").show();
            $("#cont_archivo").show();
            $("#cont_descripcion_proy").show();
        }
    }, "json");

    function actualizar_workshop() {
        $.post("../../../../../Controller/ctrProyectos.php?proy=get_workshop", {
                id_proyecto_gestionado: $("#id_proyecto_gestionado").val()
            },
            function (data, textStatus, jqXHR) {

                if (data == false) {
                    if ($("#combo_workshop").val() == "SI") {
                        $.ajax({
                            type: "POST",
                            url: "../../../../../Controller/ctrProyectos.php?proy=insert_workshop",
                            data: {
                                id_proyecto_gestionado: $("#id_proyecto_gestionado").val()
                            },
                            dataType: "json",
                            success: function (response) {},
                            error: function (err) {
                                console.log(err);
                            }
                        });
                    }
                } else {
                    if (data.est == 0 && $("#combo_workshop").val() == "SI") {
                        $.ajax({
                            type: "POST",
                            url: "../../../../../Controller/ctrProyectos.php?proy=update_workshop",
                            data: {
                                id_proyecto_gestionado: $("#id_proyecto_gestionado").val(),
                                est: 1
                            },
                            dataType: "json",
                            success: function (response) {},
                            error: function (err) {
                                console.log(err);
                            }
                        });
                    } else if (data.est == 1 && $("#combo_workshop").val() == "NO") {
                        $.ajax({
                            type: "POST",
                            url: "../../../../../Controller/ctrProyectos.php?proy=update_workshop",
                            data: {
                                id_proyecto_gestionado: $("#id_proyecto_gestionado").val(),
                                est: 0
                            },
                            dataType: "json",
                            success: function (response) {},
                            error: function (err) {
                                console.log(err);
                            }
                        });
                    }
                }
            },
            "json"
        );
    }

    // ===============================
    // FIX D: combos por defecto (sector 1) SOLO para proyecto nuevo
    // ===============================
    if (!id) {
        $.post("../../../../../Controller/ctrProyectos.php?proy=get_combo_categorias_x_sector", {
                sector_id: 1
            },
            function (data) {
                $("#combo_categoria_proy_nuevo").html(data);

                const productoId = $("#combo_categoria_proy_nuevo").val();
                if (productoId) {
                    $.post("../../../../../Controller/ctrProyectos.php?proy=get_combo_productos_tipos", {
                            producto_id: productoId
                        },
                        function (res) {
                            $("#combo_subcategoria_proy_nuevo").html(res);
                        },
                        "html"
                    );
                } else {
                    $("#combo_subcategoria_proy_nuevo").html('<option value="">Seleccione tipo</option>');
                }
            },
            "html"
        );

        $.post("../../../../../Controller/ctrProyectos.php?proy=get_combo_prioridad_proy_nuevo_eh",
            function (data) {
                $("#combo_prioridad_proy_nuevo").html(data);
            },
            "html"
        );

        $.post("../../../../../Controller/ctrProyectos.php?proy=get_sectores",
            function (data) {
                $("#combo_sector_proy_nuevo").html(data);
            },
            "html"
        );

        $.post("../../../../../Controller/ctrProyectos.php?proy=get_usuarios_x_sector", {
                sector_id: 1
            },
            function (data) {
                $("#combo_usuario_x_sector").html(data);
            },
            "html"
        );
    }
    $("#contenedor_validad_proy_Desa_interno_tasking").hide();


    // ===============================
    // FIX F: .off() para no acumular handlers
    // ===============================
    $("#combo_sector_proy_nuevo").off("change.borrador").on("change.borrador", function () {
        const chkUsuariosSector = document.getElementById('usuarios_sector');
        if (chkUsuariosSector) chkUsuariosSector.checked = false;

        $("#combo_subcategoria_proy_nuevo").html('<option value="">Seleccione tipo</option>');

        $.post("../../../../../Controller/ctrProyectos.php?proy=get_combo_categorias_x_sector", {
                sector_id: this.value
            },
            function (data) {
                $("#combo_categoria_proy_nuevo").html(data);

                const productoId = $("#combo_categoria_proy_nuevo").val();
                if (productoId) {
                    $.post("../../../../../Controller/ctrProyectos.php?proy=get_combo_productos_tipos", {
                            producto_id: productoId
                        },
                        function (res) {
                            $("#combo_subcategoria_proy_nuevo").html(res);
                        },
                        "html"
                    );
                }
            },
            "html"
        );
        $.post("../../../../../Controller/ctrProyectos.php?proy=get_usuarios_x_sector", {
                sector_id: this.value
            },
            function (data) {
                $("#combo_usuario_x_sector").html(data);
            },
            "html"
        );
    });

    $("#combo_categoria_proy_nuevo").off("change.borrador").on("change.borrador", function (e) {
        e.preventDefault();

        // Cargar tipos del producto seleccionado
        if (this.value) {
            $.post("../../../../../Controller/ctrProyectos.php?proy=get_combo_productos_tipos", {
                    producto_id: this.value
                },
                function (data) {
                    $("#combo_subcategoria_proy_nuevo").html(data);
                },
                "html"
            );
        } else {
            $("#combo_subcategoria_proy_nuevo").html('<option value="">Seleccione tipo</option>');
        }

        $("#btn_crear_proyecto").show();
        $("#btn_eliminar_proyecto").show();

        if (this.value == 78) {
            $("#combo_recurrente_proy_nuevo").val(0);
            $.post(
                "../../../../../Controller/ctrProyectos.php?proy=get_datos_proyectos_tasking",
                function (data) {

                    // si no hay datos o viene false desde backend
                    if (!data || data === false) {
                        $("#btn_crear_proyecto").show();
                        $("#btn_eliminar_proyecto").show();
                        return;
                    }

                    const hoy = new Date();
                    hoy.setHours(0, 0, 0, 0);

                    const fechaHabilitacion = new Date(
                        data.fech_habilitacion + "T00:00:00"
                    );

                    // VALIDACIÓN REAL
                    if (hoy >= fechaHabilitacion && data.finalizado === "SI") {
                        $("#btn_crear_proyecto").show();
                        $("#btn_eliminar_proyecto").show();
                    } else {
                        $("#btn_crear_proyecto").hide();
                        $("#btn_eliminar_proyecto").hide();
                        Swal.fire({
                            icon: "warning",
                            title: "Error",
                            text: "No es posible cargar un nuevo proyecto de Desarrollo Tasking hasta que el anterior haya finalizado y se haya cumplido el plazo de dos meses",
                            showConfirmButton: true
                        });
                    }
                },
                "json"
            );
        }
    });

    function validarHost(tipo, host) {
        host = host.trim();
        if (tipo === 'IP') {
            // Regex IP v4 estricta
            const ipRegex = /^(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}$/;
            return ipRegex.test(host);
        }
        if (tipo === 'URL') {
            // Debe empezar con http:// o https://
            const urlRegex = /^https?:\/\/.+/i;
            return urlRegex.test(host);
        }
        // OTRO
        return true;
    }

    function data_hosts_nuevos() {
        let formData = new FormData();
        const tipo = document.getElementById('combo_select_activo').value;
        const hostsRaw = document.getElementById('agregar_nuevo_host').value;

        const hosts = hostsRaw
            .split('\n')
            .map(h => h.trim())
            .filter(h => h !== '');

        if (hosts.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "Debe ingresar al menos un activo"
            });
            return null;
        }
        const invalidos = hosts.filter(h => !validarHost(tipo, h));
        if (invalidos.length > 0) {
            Swal.fire({
                icon: "error",
                title: "Formato inválido",
                html: `Los siguientes valores no son válidos:<br><b>${invalidos.join('<br>')}</b>`
            });
            return null;
        }
        formData.append('id_proyecto_gestionado', id);
        formData.append('id_proyecto_cantidad_servicios', id_proyecto_cantidad_servicios);
        formData.append('tipo', tipo);
        hosts.forEach(h => formData.append('hosts[]', h));
        return formData;
    }

    function ajax_insert_host_nuevos(data) {
        $.ajax({
            type: "POST",
            url: "../../../../../Controller/ctrProyectos.php?proy=insert_nuevos_host",
            data: data,
            dataType: "json",
            contentType: false,
            processData: false,
            success: function () {
                Swal.fire({
                    icon: "success",
                    title: "Activos agregados correctamente",
                    showConfirmButton: false,
                    timer: 1500
                });
                if ($.fn.DataTable.isDataTable('#table_container_activos_proy_creado')) {
                    $('#table_container_activos_proy_creado').DataTable().ajax.reload(null, false);
                }
                $("#ModalAgregarActivos").modal("hide");
            }
        });
    }

    $("#btn_agregar_nuevos_hosts_borrador").off().on("click", function () {
        let data = data_hosts_nuevos();
        if (!data) return;

        ajax_insert_host_nuevos(data);
    });

    function limpiar_duplicados(valor) {
        return valor
            .split('\n')
            .map(v => v.trim())
            .filter(v => v.length > 0)
            .filter((v, i, arr) => arr.indexOf(v) === i) // ← Elimina duplicados
            .join('\n');
    }


    function get_datos_insert_proyecto_gestionado() {
        let formData = new FormData();

        let archivoInput = document.getElementById('archivo');
        if (archivoInput.files.length > 0) {
            formData.append('archivo', archivoInput.files[0]);
        }


        let checkboxes = document.querySelectorAll('#combo_usuario_x_sector input[name="usu_asignado[]"]:checked');
        checkboxes.forEach((check, index) => {
            formData.append('usu_asignado[]', check.value);
        })

        formData.append('id_proyecto_cantidad_servicios', id_proyecto_cantidad_servicios);
        formData.append('cat_id', document.getElementById('combo_categoria_proy_nuevo').value);
        formData.append('cats_id', document.getElementById('combo_subcategoria_proy_nuevo').value);
        formData.append('usu_id', document.getElementById('combo_usuario_x_sector').value);
        formData.append('sector_id', document.getElementById('combo_sector_proy_nuevo').value);
        formData.append('prioridad_id', document.getElementById('combo_prioridad_proy_nuevo').value);
        formData.append('titulo', document.getElementById('titulo_client_rs_alta_proy').value);
        formData.append('descripcion', document.getElementById('descripcion_proy').value);
        formData.append('refProy', document.getElementById('client_refPro_proy_nuevo').value);
        formData.append('correo_envio_cliente', document.getElementById('correo_envio_cliente').value);
        formData.append('correo_envio_cliente_copias', document.getElementById('correo_envio_cliente_copias').value);

        formData.append('recurrencia', document.getElementById('combo_recurrente_proy_nuevo').value);
        formData.append('fech_inicio', document.getElementById('fech_ini_proy_nuevo').value);
        formData.append('fech_fin', document.getElementById('fech_fin_proy_nuevo').value);
        formData.append('fech_vantive', document.getElementById('fech_vantive').value);
        formData.append('captura_imagen', document.getElementById('captura_imagen').value);
        formData.append('fecha_contrato', document.getElementById('fecha_contrato').value);

        //Ethical Hacking
        formData.append('ips', document.getElementById("ips_proy_nuevo_eh")?.value || "");
        formData.append('urls', document.getElementById("urls_proy_nuevo_eh")?.value || "");
        //Ethical Hacking

        formData.append('aplicaciones', document.getElementById("aplicaciones_proy_nuevo")?.value || "");

        formData.append('equipos', document.getElementById("equipos_proy_nuevo_sase")?.value || "");

        //SOC
        formData.append('agentes', document.getElementById("agentes_proy_nuevo_soc")?.value || "");
        formData.append('dispositivos', document.getElementById("dispositivos_proy_nuevo_soc")?.value || "");
        //SOC


        //Functional Services
        formData.append('servidores_on_prem', document.getElementById("servidores_on_prem_proy_nuevo")?.value || "");
        formData.append('servidores_cloud', document.getElementById("servidores_cloud_proy_nuevo")?.value || "");
        formData.append('licencias_on_prem', document.getElementById("licencias_on_prem_proy_nuevo")?.value || "");
        formData.append('licencias_cloud', document.getElementById("licencias_cloud_proy_nuevo")?.value || "");
        formData.append('modulos_on_prem', document.getElementById("modulos_on_prem_proy_nuevo")?.value || "");
        formData.append('modulos_cloud', document.getElementById("modulos_cloud_proy_nuevo")?.value || "");
        //Functional Services

        //Consulting
        formData.append('campanias', document.getElementById("campanias_proy_nuevo")?.value || "");
        formData.append('tematicas', document.getElementById("tematicas_proy_nuevo")?.value || "");
        formData.append('casillas', document.getElementById("casillas_proy_nuevo")?.value || "");
        formData.append('transacciones', document.getElementById("transacciones_proy_nuevo")?.value || "");
        formData.append('adicionales', document.getElementById("adicionales_proy_nuevo")?.value || "");
        //Consulting

        formData.append('otros', document.getElementById("otros_proy_nuevo")?.value || "");

        formData.append('hs_dimensionadas', document.getElementById('hs_dimensionadas').value);

        formData.append('fecha_contrato', document.getElementById('fecha_contrato').value);
        formData.append('plazo_meses', document.getElementById('plazo_meses').value);
        formData.append('posee_licencias', document.getElementById('posee_licencias').value);
        formData.append('fecha_vencimiento_licencias', document.getElementById('fecha_vencimiento_licencias').value);

        return formData;
    }

    function ajax_insert_proyecto_gestionado(data) {
        $.ajax({
            type: "POST",
            url: "../../../../../Controller/ctrProyectos.php?proy=insert_proyecto_gestionado",
            data: data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) {
                $("#cont_mje_proy_archivo").html("").hide();
                Swal.fire({
                    icon: "success",
                    title: "Bien",
                    text: "Proyecto creado con exito",
                    showConfirmButton: false,
                    timer: 1300
                });

                $("#ModalAltaProject").modal("hide");
                $("#btn_crear_proyecto").hide();
                $("#btn_cambiar_estado_proyecto").show();
                $("#btn_eliminar_proyecto").show();
                $("#btn_finalizar_estado_proyecto").show();
                $("#btn_editar_proyecto").show();

                // Cada tabla validada por separado para no cortar el resto si una no existe
                setTimeout(() => {
                    [
                        '#table_proyectos_borrador',
                        '#table_proyectos_recurrencia',
                        '#table_proyectos_total_calidad',
                        '#tablelHistorialProyectosCalidad',
                        '#table_cross_sell_sectores'
                    ].forEach(tabla => {
                        if ($.fn.DataTable.isDataTable(tabla)) {
                            $(tabla).DataTable().ajax.reload(null, false);
                        }
                    });
                }, 500);

            },
            error: function (error) {
                let htmlmje = `<div id="extension_no_permitida" class="alert alert-warning text-center" role="alert">
                    <a class="alert-link">Error! <br></a>Extension no permitida
                </div>`;
                $("#cont_mje_proy_archivo").html(htmlmje).show();
                $("#archivo").val("");
                setTimeout(() => {
                    $("#cont_mje_proy_archivo").fadeOut();
                }, 1500);
            }

        });
    }

    // FIX F: paste sin acumular listeners
    $("#captura_imagen").off("paste.borrador").on("paste.borrador", function (e) {
        const input = this;
        let clipboardData = (e.originalEvent.clipboardData || window.clipboardData);
        // Buscar si hay items tipo imagen
        let items = clipboardData.items;
        let foundImage = false;

        for (let i = 0; i < items.length; i++) {
            if (items[i].type.indexOf("image") !== -1) {
                let file = items[i].getAsFile();
                let reader = new FileReader();
                reader.onload = function (event) {
                    // Insertar base64 en el input
                    input.value = event.target.result;
                };
                reader.readAsDataURL(file);
                foundImage = true;
                break;
            }
        }
        if (!foundImage) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: "Error!",
                text: "Solo se permiten imágenes en formato base64",
                showConfirmButton: false,
                showCancelButton: false,
                timer: 1100
            });
        }
    });

    $("#btn_crear_proyecto").off().click(function (e) {
        e.preventDefault();

        let data = get_datos_insert_proyecto_gestionado();
        let hs_dimensionadas = data.get('hs_dimensionadas').trim();

        // Validar campo vacío
        if (hs_dimensionadas === '') {
            Swal.fire({
                icon: "warning",
                title: "Error!",
                text: "Error en el campo Dimensionamiento",
                showConfirmButton: true,
                showCancelButton: false
            });
            return;
        }

        // Validar que sea un número entero positivo (sin decimales, sin signos, sin letras)
        if (!/^[1-9]\d*$/.test(hs_dimensionadas)) {
            Swal.fire({
                icon: "warning",
                title: "Error!",
                text: "Error en el campo Dimensionamiento",
                showConfirmButton: true,
                showCancelButton: false
            });
            return;
        } else if (data.get('fech_inicio') == '' || data.get('fech_inicio') == null) {
            Swal.fire({
                icon: "warning",
                title: "Error!",
                text: "Debe seleccionar una fecha de inicio de proyecto",
                showConfirmButton: true,
                showCancelButton: false
            });
        } else {
            ajax_insert_proyecto_gestionado(data);

        }
    });

    //Comienza validacion de IPS en TEXTAREA (FIX F: .off)
    $("#ips_proy_nuevo_eh").off("input.borrador").on("input.borrador", function () {
        const textarea = this;
        if (textarea.value.trim() === "") {
            document.getElementById("mje_ips_proy_nuevo_eh").innerHTML = "";
            return;
        }
        const todasLasIps = textarea.value
            .split(/[\s,]+/)
            .map(ip => ip.trim())
            .filter(ip => ip.length > 0);
        textarea.value = todasLasIps.join('\n');
        const ipsInvalidas = todasLasIps.filter(ip => !validarIP(ip));
        if (ipsInvalidas.length > 0) {
            mostrarMensajeIpInvalida(ipsInvalidas);
        } else {
            eliminarMensajeIpInvalida();
        }
    });

    function validarIP(ip) {
        const regexIP = /^(25[0-5]|2[0-4][0-9]|1?[0-9]{1,2})(\.(25[0-5]|2[0-4][0-9]|1?[0-9]{1,2})){3}$/;
        return regexIP.test(ip);
    }

    function mostrarMensajeIpInvalida(invalidas) {
        const contenedor = document.getElementById("mje_ips_proy_nuevo_eh");
        const lista = invalidas.map(ip => `<li>${ip}</li>`).join('');
        contenedor.innerHTML = `
        <div id="mje_validar_ips" class="alert alert-warning text-center" role="alert">
            <strong>¡Error!</strong> Las siguientes IPs no son válidas:
            <ul class="mb-0">${lista}</ul>
        </div>`;
    }

    function eliminarMensajeIpInvalida() {
        document.getElementById("mje_ips_proy_nuevo_eh").innerHTML = "";
    }
    //Finaliza validacion de IPS en TEXTAREA

    //Comienza validacion URLS en TEXTAREA (FIX F: .off)
    $("#urls_proy_nuevo_eh").off("input.borrador").on("input.borrador", function () {
        const textarea = this;
        if (textarea.value.trim() === "") {
            document.getElementById("mje_urls_proy_nuevo_eh").innerHTML = "";
            return;
        }
        const todasLasUrls = textarea.value
            .split(/[\s,]+/)
            .map(url => url.trim())
            .filter(url => url.length > 0);
        textarea.value = todasLasUrls.join('\n');
        const urlsInvalidas = todasLasUrls.filter(url => !validarURL(url));
        if (urlsInvalidas.length > 0) {
            mostrarMensajeUrlInvalida(urlsInvalidas);
        } else {
            eliminarMensajeUrlInvalida();
        }
    });

    function validarURL(url) {
        return url.startsWith("http://") || url.startsWith("https://");
    }

    function mostrarMensajeUrlInvalida(invalidas) {
        const contenedor = document.getElementById("mje_urls_proy_nuevo_eh");
        const lista = invalidas.map(url => `<li>${url}</li>`).join('');
        contenedor.innerHTML = `
        <div id="mje_validar_urls" class="alert alert-warning text-center" role="alert">
            <strong>¡Error!</strong> Las siguientes URLs no comienzan con <code>http://</code> o <code>https://</code>:
            <ul class="mb-0">${lista}</ul>
        </div>`;
    }

    function eliminarMensajeUrlInvalida() {
        document.getElementById("mje_urls_proy_nuevo_eh").innerHTML = "";
    }

} // cierra gestionar_proy_borrador

function consultar_activos_borrdor(proy_id, numero_proyecto) {
    $("#ModalConsultarActivos").modal("show")
    tabla = $("#table_container_activos_proy_creado").DataTable({
        "aProcessing": true,
        "aServerSide": true,
        "paging": false, // Esto elimina la paginación
        "searching": true,
        "lengthChange": false,
        "colReorder": true,
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_host_proy_borrador",
            type: "post",
            dataType: "json",
            data: {
                id_proyecto_gestionado: $("#id_proyecto_gestionado").val()
            },
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "order": [
            [0, "desc"]
        ],
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "autoWidth": false,
        "language": {
            "sProcessing": "Procesando..",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados..",
            "sEmptyTable": "Ninguna tarea disponible en esta tabla",
            "sInfo": "",
            "sInfoEmpty": "",
            "sInfoFiltered": "(Filtrado de un total de _MAX_ registros)",
            "sInfoPostFix": "",
            "sSearch": "Buscar: ",
            "sUrl": "",
            "sInfoThousands": ",",
            "sLoadingRecords": "",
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
        }
    });
}



function actualizarComboActivos(valor) {
    valor = valor.toString();

    if (valor === '4') {
        $("#combo_select_activo").html(""); // limpia el select
        return;
    }

    let opciones = "";

    switch (valor) {

        case '1':
            opciones = `
                <option value="IP">IP's</option>
                <option value="URL">URL's</option>
                <option value="OTROS">Otros</option>
            `;
            break;
        case '2':
            opciones = `
                <option value="DISPOSITIVO">Dispositivos</option>
                <option value="AGENTE">Agentes</option>
                <option value="OTROS">Otros</option>
            `;
            break;

        case '3':
            opciones = `
                <option value="IP">IP's</option>
                <option value="EQUIPO">Equipos</option>
                <option value="OTROS">Otros</option>
            `;
            break;
        case '5':
            opciones = `
                <option value="IP">IP's</option>
                <option value="URL">URL's</option>
                <option value="DISPOSITIVO">Dispositivos</option>
                <option value="AGENTE">Agentes</option>
                <option value="EQUIPO">Equipos</option>
                <option value="CAMPANIAS">Campañas</option>
                <option value="TEMATICAS">Tematicas</option>
                <option value="CASILLAS">Casillas</option>
                <option value="OTROS">Otros</option>
            `;

        case '6':
            opciones = `
                <option value="CAMPANIAS">CAMPAÑAS</option>
                <option value="TEMATICAS">TEMATICAS</option>
                <option value="CASILLAS">CASILLAS</option>
                <option value="TRANSACCIONES">TRANSACCIONES</option>
                <option value="ADICIONALES">ADICIONALES</option>
            `;
            break;

        case '7':
            opciones = `
                <option value="SERVIDOR_ON_PREM">Servidor On-prem</option>
                <option value="SERVIDOR_CLOUD">Servidor Cloud</option>
                <option value="LICENCIAS_ON_PREM">Licencias on-prem</option>
                <option value="LICENCIAS_CLOUD">Licencias cloud</option>
                <option value="MODULOS_ON_PREM">Modulos on-prem</option>
                <option value="MODULOS_CLOUD">Modulos cloud</option>
            `;
            break;

        case '8':
            opciones = `
                <option value="IP">IP's</option>
                <option value="URL">URL's</option>
                <option value="OTROS">Otros</option>
            `;
            break;
    }

    $("#combo_select_activo").html(opciones);
}

$(document).ready(function () {

    $("#mdl_id_proyecto_gestionado_nuevos_hosts").on("change", function () {
        actualizarComboActivos($(this).val());
    });

});

function agregar_activos_borrdor() {

    $("#agregar_activos_borrador")[0].reset();

    let idProyecto = $("#mdl_id_proyecto_gestionado_nuevos_hosts").val();

    $.post("../../../../../Controller/ctrProyectos.php?proy=get_sector_x_proy", {
        id: idProyecto
    }, function (data) {

        // Si el sector es 4, no mostrar modal
        if (data.sector_id == 4) {
            return;
        }

        actualizarComboActivos(data.sector_id);

        $("#ModalAgregarActivos").modal("show");

    }, "json");
}

function gestionar_numero_servicio(cantidad_servicios, proy_id) {
    $("#" + proy_id).text(cantidad_servicios);
    $("#valor_cantidad_servicios").val(cantidad_servicios);
}


function validarIP(ip) {
    const regexIP = /^(25[0-5]|2[0-4][0-9]|1?[0-9]{1,2})(\.(25[0-5]|2[0-4][0-9]|1?[0-9]{1,2})){3}$/;
    return regexIP.test(ip);
}

function validarURL(url) {
    return url.startsWith("http://") || url.startsWith("https://");
}

function mostrarMensajeInvalido(lista, tipo) {
    const contenedor = document.getElementById("mje_host_agregar");
    const items = lista.map(item => `<li>${item}</li>`).join('');
    const mensaje = tipo === "IP" ?
        `<strong>¡Error!</strong> Las siguientes IPs no son válidas:` :
        `<strong>¡Error!</strong> Las siguientes URLs no comienzan con <code>http://</code> o <code>https://</code>:`;

    contenedor.innerHTML = `
        <div class="alert alert-warning text-center" role="alert">
            ${mensaje}
            <ul class="mb-0">${items}</ul>
        </div>`;
}

function eliminarMensajeInvalido() {
    document.getElementById("mje_host_agregar").innerHTML = "";
}

//  Evento de validación dinámica según opción seleccionada
const inputHost = document.getElementById("agregar_nuevo_host");

if (inputHost) {
    inputHost.addEventListener("input", function () {

        const tipo = document.getElementById("combo_select_activo").value;
        const texto = this.value.trim();

        if (texto === "") {
            eliminarMensajeInvalido();
            return;
        }

        const items = texto
            .split(/[\s,]+/)
            .map(t => t.trim())
            .filter(t => t.length > 0);

        this.value = items.join('\n');

        if (tipo === "IP") {
            const invalidas = items.filter(ip => !validarIP(ip));
            if (invalidas.length > 0) mostrarMensajeInvalido(invalidas, "IP");
            else eliminarMensajeInvalido();
        } else if (tipo === "URL") {
            const invalidas = items.filter(url => !validarURL(url));
            if (invalidas.length > 0) mostrarMensajeInvalido(invalidas, "URL");
            else eliminarMensajeInvalido();
        } else {
            eliminarMensajeInvalido();
        }
    });
}

// Limpiar mensajes al cambiar de tipo
const comboActivo = document.getElementById("combo_select_activo");

if (comboActivo) {
    comboActivo.addEventListener("change", function () {
        eliminarMensajeInvalido();
        document.getElementById("agregar_nuevo_host").value = "";
    });
}

function ver_hosts_eh(id_proyecto_gestionado) {
    $("#ModalVerHosts").modal("show");
    $.post("../../../../../Controller/ctrProyectos.php?proy=get_hosts_proy_ip", {
            id_proyecto_gestionado: id_proyecto_gestionado
        },
        function (data, textStatus, jqXHR) {
            $("#cont_ip").html(data)
        },
        "html"
    );
    $.post("../../../../../Controller/ctrProyectos.php?proy=get_hosts_proy_url", {
            id_proyecto_gestionado: id_proyecto_gestionado
        },
        function (data, textStatus, jqXHR) {
            $("#cont_url").html(data)
        },
        "html"
    );
    $.post("../../../../../Controller/ctrProyectos.php?proy=get_hosts_proy_otro", {
            id_proyecto_gestionado: id_proyecto_gestionado
        },
        function (data, textStatus, jqXHR) {
            $("#cont_otro").html(data)
        },
        "html"
    );
}


function cambiar_a_abierto(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea pasar el proyecto a Abierto?",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 2
            }, null, "json");

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 2
            });

            if ($.fn.DataTable.isDataTable('#table_bitacora')) {
                $('#table_bitacora').DataTable().ajax.reload(null, false);
            }

            Swal.fire({
                icon: "success",
                title: "Bien",
                text: "Proyecto pasado a Abierto!",
                timer: 1500,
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

function cambiar_a_borrador(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea pasar el proyecto a Borrador?",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 14
            }, null, "json");

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 14
            });

            if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
            }
            if ($.fn.DataTable.isDataTable('#table_bitacora')) {
                $('#table_bitacora').DataTable().ajax.reload(null, false);
            }

            Swal.fire({
                icon: "success",
                title: "Bien",
                text: "Proyecto pasado a Borrador!",
                timer: 1500,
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

function cambiar_a_pausa(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea pasar el proyecto a estado En Pausa?",
        text: "Se le enviará por Outlook un correo a los usuarios asignados.",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            const data = await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 25
            }, null, "json");

            if (!data.success) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "No se pudo cambiar el estado"
                });
                return;
            }

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 25
            });

            if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
            }
            if ($.fn.DataTable.isDataTable('#table_bitacora')) {
                $('#table_bitacora').DataTable().ajax.reload(null, false);
            }

            let textoCorreo;
            if (data.correo === true) {
                textoCorreo = "Notificación enviada por Outlook a los usuarios asignados.";
            } else if (data.correo === null) {
                textoCorreo = "";
            } else {
                textoCorreo = "Proyecto actualizado, pero la notificación no se envió: " + data.correo;
            }

            const correoFallo = data.correo !== true && data.correo !== null;

            Swal.fire({
                icon: correoFallo ? "warning" : "success",
                title: "Proyecto pasado a En Pausa",
                text: textoCorreo,
                timer: correoFallo ? undefined : 1500,
                showConfirmButton: correoFallo
            });
        } catch (xhr) {
            console.log("Falló:", xhr.status, xhr.responseText);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Error en el servidor"
            });
        }
    });
}

function cambiar_a_realizado(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea pasar el proyecto a Realizado?",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 3
            }, null, "json");

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 3
            });

            if ($.fn.DataTable.isDataTable('#table_bitacora')) {
                $('#table_bitacora').DataTable().ajax.reload(null, false);
            }

            Swal.fire({
                icon: "success",
                title: "Bien",
                text: "Proyecto pasado a Realizado!",
                timer: 1500,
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

function cambiar_a_fin_sin_imp(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea pasar el proyecto a Fin Sin Implementar?",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 15
            }, null, "json");

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 15
            });

            if ($.fn.DataTable.isDataTable('#table_bitacora')) {
                $('#table_bitacora').DataTable().ajax.reload(null, false);
            }

            Swal.fire({
                icon: "success",
                title: "Bien",
                text: "Proyecto Finalizado Sin Implementar!",
                timer: 1500,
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

function cambiar_a_cancelar(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea pasar el proyecto a Cancelado?",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 17
            }, null, "json");

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 17
            });

            if ($.fn.DataTable.isDataTable('#table_bitacora')) {
                $('#table_bitacora').DataTable().ajax.reload(null, false);
            }

            Swal.fire({
                icon: "success",
                title: "Bien",
                text: "Proyecto Cancelado!",
                timer: 1500,
                showConfirmButton: false
            });
        } catch (err) {
            console.error(err);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo cancelar el proyecto."
            });
        }
    });
}

function inactivar_host_borrador(id_proyecto_gestionado, host_id) {
    Swal.fire({
        title: '¿Estás seguro de dar de baja este host?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si',
    }).then((resul) => {
        if (resul.isConfirmed) {
            $.post("../../../../../Controller/ctrProyectos.php?proy=inactivar_host_x_id", {
                    id_proyecto_gestionado: id_proyecto_gestionado,
                    host_id: host_id
                },
                function (data, textStatus, jqXHR) {
                    Swal.fire({
                        title: 'Host dado de baja con éxito',
                        icon: 'success',
                        showCancelButton: false,
                        showConfirmButton: false,
                        timer: 1300
                    });
                },
                "json"
            );

            Swal.fire({
                title: 'Host eliminado',
                icon: 'success',
                showCancelButton: false,
                showConfirmButton: false,
                timer: 1000
            });
            setTimeout(() => {
                if ($.fn.DataTable.isDataTable('#table_container_activos_proy_creado')) {
                    $('#table_container_activos_proy_creado').DataTable().ajax.reload(null, false);
                }
            }, 500);
        }
    });
}

function activar_host_borrador(id_proyecto_cantidad_servicios, host_id) {
    Swal.fire({
        title: '¿Activar host?',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si',
    }).then((resul) => {
        if (resul.isConfirmed) {
            $.post("../../../../../Controller/ctrProyectos.php?proy=activar_host_x_id", {
                    id_proyecto_cantidad_servicios: id_proyecto_cantidad_servicios,
                    host_id: host_id
                },
                function (data, textStatus, jqXHR) {
                    Swal.fire({
                        title: 'Host activado con exito',
                        icon: 'success',
                        showCancelButton: false,
                        showConfirmButton: false,
                        timer: 1300
                    });
                },
                "json"
            );
            setTimeout(() => {
                if ($.fn.DataTable.isDataTable('#table_container_activos_proy_creado')) {
                    $('#table_container_activos_proy_creado').DataTable().ajax.reload(null, false);
                }
            }, 500);
        }
    })
}
//***************  Borradores  *****************************
function cambiar_proy_a_borrador(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea pasar el proyecto a Borrador?",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 14
            }, null, "json");

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 14
            });

            [
                '#table_proyectos_borrador',
                '#table_proyectos_realizados',
                '#table_proyectos_total',
                '#tablelHistorialProyectosCalidad',
                '#table_bitacora'
            ].forEach((tabla) => {
                if ($.fn.DataTable.isDataTable(tabla)) {
                    $(tabla).DataTable().ajax.reload(null, false);
                }
            });

            Swal.fire({
                icon: "success",
                title: "Bien",
                text: "Proyecto pasado a Borrador!",
                timer: 1500,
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

function cambiar_proy_a_nuevo(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea pasar el proyecto a Nuevo?",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 1
            }, null, "json");

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 1
            });

            [
                '#table_proyectos_en_proceso',
                '#table_proyectos_borrador',
                '#table_proyectos_realizados',
                '#table_proyectos_total',
                '#tablelHistorialProyectosCalidad',
                '#table_bitacora'
            ].forEach((tabla) => {
                if ($.fn.DataTable.isDataTable(tabla)) {
                    $(tabla).DataTable().ajax.reload(null, false);
                }
            });

            Swal.fire({
                icon: "success",
                title: "Bien",
                text: "Proyecto pasado a Nuevo!",
                timer: 1500,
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


function cambiar_proy_a_pre_nuevo(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea pasar el proyecto a Pre-nuevo?",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 26
            }, null, "json");

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 26
            });

            [
                '#table_proyectos_en_proceso',
                '#table_proyectos_borrador',
                '#table_proyectos_realizados',
                '#table_proyectos_total',
                '#tablelHistorialProyectosCalidad',
                '#table_bitacora'
            ].forEach((tabla) => {
                if ($.fn.DataTable.isDataTable(tabla)) {
                    $(tabla).DataTable().ajax.reload(null, false);
                }
            });

            Swal.fire({
                icon: "success",
                title: "Bien",
                text: "Proyecto pasado a Pre-nuevo!",
                timer: 1500,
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


function cerrar_proyecto(id_proyecto_gestionado) {
    Swal.fire({
        icon: "info",
        title: "¿Desea cerrar el proyecto?",
        showConfirmButton: true,
        showCancelButton: true
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        try {
            await $.post("../../../../../Controller/ctrProyectos.php?proy=update_estado_proy", {
                id: id_proyecto_gestionado,
                estados_id: 4
            }, null, "json");

            await $.post("../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                id_proyecto_gestionado: id_proyecto_gestionado,
                estados_id: 4
            });

            [
                '#table_proyectos_realizados',
                '#table_proyectos_borrador',
                '#table_bitacora'
            ].forEach((tabla) => {
                if ($.fn.DataTable.isDataTable(tabla)) {
                    $(tabla).DataTable().ajax.reload(null, false);
                }
            });

            Swal.fire({
                icon: "success",
                title: "Bien",
                text: "Proyecto Cerrado!",
                timer: 1500,
                showConfirmButton: false
            });
        } catch (err) {
            console.error(err);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo cerrar el proyecto."
            });
        }
    });
}

const btnEliminar = document.getElementById("btn_eliminar_proyecto");
if (btnEliminar) {
    btnEliminar.addEventListener("click", (e) => {
        const ID_PROYECTO_GESTIONADO = document.getElementById("mdl_id_proyecto_gestionado").value;

        const ID_PROYECTO_CANTIDAD_SERVICIOS = document.getElementById("id_proyecto_cantidad_servicios").value;
        e.preventDefault();
        if (!ID_PROYECTO_GESTIONADO) {
            Swal.fire({
                icon: "warning",
                title: "Atencion",
                text: "Desea Eliminar este proyecto?",
                showCancelButton: true,
                showConfirmButton: true
            }).then((resutl) => {
                if (resutl.isConfirmed) {
                    $.post("../../../../../Controller/ctrProyectos.php?proy=cambiar_estado_proyecto_cantidad_servicios", {
                            estados_id: 16,
                            id_proyecto_cantidad_servicios: ID_PROYECTO_CANTIDAD_SERVICIOS
                        },
                        function (data, textStatus, jqXHR) {

                        },
                        "json"
                    );

                    Swal.fire({
                        icon: "success",
                        title: "Bien",
                        text: "Proyecto eliminado correctamente",
                        timer: 1100,
                        showCancelButton: false,
                        showConfirmButton: false
                    });
                    setTimeout(() => {
                        $("#ModalAltaProject").modal("hide");
                        if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                            $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                            $('#table_proyectos_total_calidad').DataTable().ajax.reload(null, false);
                        }
                    }, 500);
                }
            })
        } else {
            Swal.fire({
                icon: "warning",
                title: "Atencion",
                text: "Desea eliminar este proyecto?",
                showCancelButton: true,
                showConfirmButton: true
            }).then((resutl) => {
                if (resutl.isConfirmed) {

                    $.post("../../../../../Controller/ctrProyectos.php?proy=inhabilitar_proyectos_DesarrolloTasking", {
                            id_proyecto_gestionado: ID_PROYECTO_GESTIONADO
                        },
                        function (data, textStatus, jqXHR) {

                        },
                        "json"
                    );

                    $.post("../../../../../Controller/ctrProyectos.php?proy=cambiar_estado", {
                            id: ID_PROYECTO_GESTIONADO,
                            estados_id: 16
                        },
                        function (data, textStatus, jqXHR) {

                        },
                        "json"
                    );

                    $.post(
                        "../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                            id_proyecto_gestionado: ID_PROYECTO_GESTIONADO,
                            estados_id: 16
                        }
                    );

                    Swal.fire({
                        icon: "success",
                        title: "Bien",
                        text: "Proyecto eliminado correctamente",
                        timer: 1100,
                        showCancelButton: false,
                        showConfirmButton: false
                    });
                    setTimeout(() => {
                        $("#ModalAltaProject").modal("hide");
                        if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                            $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                        }
                    }, 500);
                }
            })
        }
    })
}

const btnFinSinImplementar = document.getElementById("btn_fin_sin_implementar");
if (btnFinSinImplementar) {
    btnFinSinImplementar.addEventListener("click", (e) => {
        const ID_PROYECTO_GESTIONADO = document.getElementById("mdl_id_proyecto_gestionado").value;
        const ID_PROYECTO_CANTIDAD_SERVICIOS = document.getElementById("id_proyecto_cantidad_servicios").value;
        e.preventDefault();
        if (!ID_PROYECTO_GESTIONADO) {
            Swal.fire({
                icon: "warning",
                title: "Atencion",
                text: "Desea Finalizar Sin Implementar este proyecto?",
                showCancelButton: true,
                showConfirmButton: true
            }).then((resutl) => {
                if (resutl.isConfirmed) {
                    $.post("../../../../../Controller/ctrProyectos.php?proy=cambiar_estado_proyecto_cantidad_servicios", {
                            estados_id: 15,
                            id_proyecto_cantidad_servicios: ID_PROYECTO_CANTIDAD_SERVICIOS,
                        },
                        function (data, textStatus, jqXHR) {},
                        "json"
                    );
                    Swal.fire({
                        icon: "success",
                        title: "Bien",
                        text: "Proyecto Finalizado Sin Implementar correctamente",
                        timer: 1100,
                        showCancelButton: false,
                        showConfirmButton: false
                    });
                    setTimeout(() => {
                        $("#ModalAltaProject").modal("hide");
                        if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                            $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                            $('#table_proyectos_total_calidad').DataTable().ajax.reload(null, false);
                        }
                    }, 500);
                }
            })
        } else {
            Swal.fire({
                icon: "warning",
                title: "Atencion",
                text: "Desea Finalizar Sin Implementar este proyecto?",
                showCancelButton: true,
                showConfirmButton: true
            }).then((resutl) => {
                if (resutl.isConfirmed) {

                    $.post("../../../../../Controller/ctrProyectos.php?proy=cambiar_estado", {
                            id: ID_PROYECTO_GESTIONADO,
                            estados_id: 15
                        },
                        function (data, textStatus, jqXHR) {

                        },
                        "json"
                    );

                    Swal.fire({
                        icon: "success",
                        title: "Bien",
                        text: "Proyecto Finalizado Sin Implementar correctamente",
                        timer: 1100,
                        showCancelButton: false,
                        showConfirmButton: false
                    });
                    setTimeout(() => {
                        $("#ModalAltaProject").modal("hide");
                        if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                            $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                        }
                    }, 500);
                }
            })
        }
    })
}

const btnCancelar = document.getElementById("btn_cancelar_proyecto");
if (btnCancelar) {
    btnCancelar.addEventListener("click", (e) => {
        const ID_PROYECTO_GESTIONADO = document.getElementById("mdl_id_proyecto_gestionado").value;
        const ID_PROYECTO_CANTIDAD_SERVICIOS = document.getElementById("id_proyecto_cantidad_servicios").value;
        e.preventDefault();
        if (!ID_PROYECTO_GESTIONADO) {
            Swal.fire({
                icon: "warning",
                title: "Atencion",
                text: "Desea Cancelar este proyecto?",
                showCancelButton: true,
                showConfirmButton: true
            }).then((resutl) => {
                if (resutl.isConfirmed) {
                    $.post("../../../../../Controller/ctrProyectos.php?proy=cambiar_estado_proyecto_cantidad_servicios", {
                            estados_id: 17,
                            id_proyecto_cantidad_servicios: ID_PROYECTO_CANTIDAD_SERVICIOS,
                        },
                        function (data, textStatus, jqXHR) {},
                        "json"
                    );
                    Swal.fire({
                        icon: "success",
                        title: "Bien",
                        text: "Proyecto Cancelado correctamente",
                        timer: 1100,
                        showCancelButton: false,
                        showConfirmButton: false
                    });
                    setTimeout(() => {
                        $("#ModalAltaProject").modal("hide");
                        if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                            $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                            $('#table_proyectos_total_calidad').DataTable().ajax.reload(null, false);
                        }
                    }, 500);
                }
            })
        } else {
            Swal.fire({
                icon: "warning",
                title: "Atencion",
                text: "Desea Cancelar este proyecto?",
                showCancelButton: true,
                showConfirmButton: true
            }).then((resutl) => {
                if (resutl.isConfirmed) {

                    $.post("../../../../../Controller/ctrProyectos.php?proy=cambiar_estado", {
                            id: ID_PROYECTO_GESTIONADO,
                            estados_id: 17
                        },
                        function (data, textStatus, jqXHR) {

                        },
                        "json"
                    );

                    Swal.fire({
                        icon: "success",
                        title: "Bien",
                        text: "Proyecto cancelado correctamente",
                        timer: 1100,
                        showCancelButton: false,
                        showConfirmButton: false
                    });
                    setTimeout(() => {
                        $("#ModalAltaProject").modal("hide");
                        if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                            $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                        }
                    }, 500);
                }
            })
        }
    })
}

const btnFinalizar = document.getElementById("btn_finalizar_estado_proyecto");
if (btnFinalizar) {
    btnFinalizar.addEventListener("click", (e) => {
        const ID_PROYECTO_GESTIONADO = document.getElementById("mdl_id_proyecto_gestionado").value;
        const ID_PROYECTO_CANTIDAD_SERVICIOS = document.getElementById("id_proyecto_cantidad_servicios").value;
        e.preventDefault();
        Swal.fire({
            icon: "warning",
            title: "Atencion",
            text: "Desea finalizar sin implementar este proyecto?",
            showCancelButton: true,
            showConfirmButton: true
        }).then((resutl) => {
            if (resutl.isConfirmed) {
                $.post("../../../../../Controller/ctrProyectos.php?proy=cambiar_estado", {
                        id: ID_PROYECTO_GESTIONADO,
                        estados_id: 15
                    },
                    function (data, textStatus, jqXHR) {

                    },
                    "json"
                );

                $.post("../../../../../Controller/ctrProyectos.php?proy=inhabilitar_proyectos_DesarrolloTasking", {
                        id_proyecto_gestionado: ID_PROYECTO_GESTIONADO
                    },
                    function (data, textStatus, jqXHR) {

                    },
                    "json"
                );

                $.post(
                    "../../../../../Controller/ctrAuditoria.php?case=insert_audit_estados_proyecto", {
                        id_proyecto_gestionado: ID_PROYECTO_GESTIONADO,
                        estados_id: 15
                    }
                );

                Swal.fire({
                    icon: "success",
                    title: "Bien",
                    text: "Proyecto eliminado correctamente",
                    timer: 1100,
                    showCancelButton: false,
                    showConfirmButton: false
                });
                setTimeout(() => {
                    $("#ModalAltaProject").modal("hide");
                    if ($.fn.DataTable.isDataTable('#table_proyectos_borrador')) {
                        $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                    }
                }, 500);
            }
        })
    })
}

function initTablaHistorial(client_id, mostrar) {
    if ($.fn.DataTable.isDataTable('#tablelHistorialProyectosCalidad')) {
        $('#tablelHistorialProyectosCalidad').DataTable().destroy();
    }

    tabla = $("#tablelHistorialProyectosCalidad").DataTable({
        processing: true,
        serverSide: false,
        paging: true,
        searching: true,
        lengthChange: false,
        colReorder: true,
        responsive: true,
        autoWidth: false,
        dom: 'frtip',
        ajax: {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_proyectos_total_x_client_id",
            type: "POST",
            dataType: "json",
            dataSrc: "aaData",
            data: {
                client_id: client_id,
                mostrar_historico: mostrar
            },
            error: function (e) {
                console.log("response: " + e.responseText);
                console.log("status" + e.status);

            }
        },
        order: [
            [0, "desc"]
        ],
        language: {
            sProcessing: "Procesando..",
            sLengthMenu: "Mostrar _MENU_ registros",
            sZeroRecords: "No se encontraron resultados..",
            sEmptyTable: "Ninguna tarea disponible en esta tabla",
            sInfo: "",
            sInfoEmpty: "",
            sInfoFiltered: "(Filtrado de un total de _MAX_ registros)",
            sSearch: "Buscar: ",
            oPaginate: {
                sFirst: "Primero",
                sLast: "Último",
                sNext: "Siguiente",
                sPrevious: "Anterior"
            }
        }
    });
}

function verProyPorIdCliente(client_id) {
    $("#mostrar_historico").prop("checked", false);
    $("#ModalHistorialProyectosCalidad").modal("show");
    $("#inputHiddenIdCliente").val(client_id);

    $.post("../../../../../Controller/ctrProyectos.php?proy=get_nombre_proyectos_total_x_client_id", {
        client_id: client_id
    }, function (data) {
        $("#idCliente").text(data[0].cliente);
    }, "json");

    initTablaHistorial(client_id, 0);

    $("#mostrar_historico").off("change").on("change", function () {
        initTablaHistorial(client_id, $(this).is(":checked") ? 1 : 0);
    });
}

function crearRechequeo(id) {
    $.post(
        "../../../../../Controller/ctrProyectos.php?proy=get_datos_para_insert_rechequeo", {
            id: id
        },
        function (data) {
            let ID_ORIGINAL = data.id;
            let POSICION_RECURRENCIA = data.posicion_recurrencia;

            Swal.fire({
                icon: "warning",
                title: "¿Desea crear un Retest de este Proyecto?",
                showCancelButton: true,
                confirmButtonText: "Si",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: "question",
                        title: "¿Qué tipo de Retest desea crear?",
                        showCancelButton: true,
                        confirmButtonText: "Retest Completo",
                        cancelButtonText: "Retest sobre Hallazgos",
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#f39c12",
                    }).then((tipoResult) => {

                        let tipo_rechequeo = "";

                        if (tipoResult.isConfirmed) {
                            tipo_rechequeo = "COMPLETO";
                        } else if (tipoResult.isDismissed && tipoResult.dismiss === Swal.DismissReason.cancel) {
                            tipo_rechequeo = "HALLAZGOS";
                        } else {
                            return;
                        }

                        console.log("Tipo seleccionado:", tipo_rechequeo);

                        // Limpieza de datos innecesarios
                        delete data.id;
                        delete data.fech_crea;
                        delete data.est;
                        delete data.fech_inicio;
                        delete data.fech_fin;
                        delete data.recurrencia;

                        if (data.id_proyecto_recurrencia === null) data.id_proyecto_recurrencia = 0;
                        if (data.archivo === null) data.archivo = "";

                        // Agrego lo que el backend necesita
                        data.id_proyecto_gestionado = ID_ORIGINAL;
                        data.posicion_recurrencia = POSICION_RECURRENCIA;
                        data.id_proyecto_gestionado_origen = id;
                        data.tipo_rechequeo = tipo_rechequeo;

                        // Inserto el rechequeo
                        $.post(
                            "../../../../../Controller/ctrProyectos.php?proy=insert_rechequeo",
                            data,
                            function (resp) {
                                console.log("Respuesta insert:", resp);
                                if (resp.status === "success") {
                                    Swal.fire({
                                        icon: "success",
                                        title: "Bien",
                                        text: "Retest creado correctamente",
                                        timer: 1500,
                                        showConfirmButton: false
                                    });

                                    setTimeout(() => {
                                        if ($.fn.DataTable.isDataTable('#tablelHistorialProyectosCalidad')) {
                                            $('#tablelHistorialProyectosCalidad').DataTable().ajax.reload(null, false);
                                            $("#table_proyectos_total_calidad").DataTable().ajax.reload(null, false);
                                            $('#table_proyectos_borrador').DataTable().ajax.reload(null, false);
                                        }
                                    }, 1000);
                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Error",
                                        text: resp.msg
                                    });
                                }
                            },
                            "json"
                        );
                    });
                }
            });
        },
        "json"
    );
}

function descargarExcel(client_id) {
    window.location.href = `../../../../../Controller/ctrReportes.php?case=excel&client_id=${client_id}`;
}

function mdlDescargarExcelProyectosTotal() {
    document.getElementById("formDescargarReporteXlsx").reset();
    $("#modalDescargarExcelProyectosTotal").modal("show");
}

function mdlDescargarExcelProyectosBitacora() {
    const tabla = $('#table_bitacora').DataTable();

    // Saca el HTML (badges, <br>) sin ejecutar nada
    const limpiar = (valor) => {
        const html = String(valor ?? '').replace(/<br\s*\/?>/gi, ', ');
        return new DOMParser().parseFromString(html, 'text/html').body.textContent.trim();
    };

    // Encabezados sin la columna ACCION
    const encabezados = tabla.columns().header().toArray()
        .map(th => th.textContent.trim())
        .slice(0, -1);

    // Solo filas filtradas, en el orden actual
    const filas = tabla.rows({
            search: 'applied',
            order: 'applied'
        }).data().toArray()
        .map(fila => Object.values(fila).slice(0, -1).map(limpiar));

    if (!filas.length) {
        Swal.fire({
            icon: "warning",
            title: "Sin datos",
            text: "No hay registros para exportar",
            timer: 1500,
            showConfirmButton: false
        });
        return;
    }

    const hoja = XLSX.utils.aoa_to_sheet([encabezados, ...filas]);
    hoja['!autofilter'] = {
        ref: hoja['!ref']
    };
    hoja['!cols'] = encabezados.map((h, i) => ({
        wch: Math.min(50, Math.max(h.length, ...filas.map(f => String(f[i] ?? '').length)) + 2)
    }));
    const libro = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(libro, hoja, 'Bitacora');

    const base64 = XLSX.write(libro, {
        bookType: 'xlsx',
        type: 'base64'
    });
    const link = document.createElement('a');
    link.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,' + base64;
    link.download = 'Reporte_Bitacora_' + new Date().toISOString().slice(0, 10) + '.xlsx';
    document.body.appendChild(link);
    link.click();
    link.remove();
}

function mdlDescargarExcelProyectosCrossSell() {
    document.location.href = `../../../../../Controller/ctrReportes.php?case=reporteExcelProyectosCrossSell`;
}

const params = new URLSearchParams(window.location.search);
if (params.get('doc') === "error") {
    Swal.fire({
        icon: "warning",
        title: "Error",
        text: "No se encontraron registros en esa fecha",
        showCancelButton: false,
        showConfirmButton: false,
        timer: 1500
    });

    //  Eliminar el parámetro de la URL sin recargar
    const url = window.location.origin + window.location.pathname;
    history.replaceState({}, document.title, url);
}

//--------------------------------------------------------------------------------//

// Variable global para guardar los datos cargados
let dataRecurrente = null;

//------------------------------ INICIO RECURRENCIAS  -----------------------------------//
// Variable global para el id de proyecto_recurrencia a eliminar
let idProyectoRecurrenciaEliminar = null;

function gestionar_proy_recurrente(id_proyecto_cantidad_servicios, conteo_id_recurrencia) {

    idProyectoRecurrenciaEliminar = conteo_id_recurrencia; // ← guardás el id pendiente

    $("#ModalPasarRecurrenteABorrador").modal("show");

    $.post("../../../../../Controller/ctrProyectos.php?proy=get_datos_ver_recurrente", {
            id_proyecto_cantidad_servicios: id_proyecto_cantidad_servicios
        },
        function (data, textStatus, jqXHR) {
            let tituloCompleto = $(data).find('li').first().text();
            clienteRecurrenteNombre = tituloCompleto.split(':')[1].trim();
            $("#cliente").val(clienteRecurrenteNombre);

            $("#contenido_proyecto_gestionado_para_insert_recurrente").html(data)
        },
        "html"
    );

    $.ajax({
        type: "POST",
        url: "../../../../../Controller/ctrProyectos.php?proy=get_datos_recurrente_para_insert",
        data: {
            id_proyecto_cantidad_servicios: id_proyecto_cantidad_servicios
        },
        dataType: "json",
        success: function (response) {
            dataRecurrente = {
                id_proyecto_gestionado: response.id_proyecto_gestionado,
                id_proyecto_cantidad_servicios: response.id_proyecto_cantidad_servicios,
                cat_id: response.cat_id,
                cats_id: response.cats_id,
                sector_id: response.sector_id,
                usu_crea: response.usu_crea,
                prioridad_id: response.prioridad_id,
                hs_dimensionadas: response.hs_dimensionadas,
                estados_id: 14,
                titulo: response.titulo,
                descripcion: response.descripcion,
                refProy: response.refProy,
                recurrencia: response.recurrencia - 1,
                fech_vantive: response.fech_vantive,
                archivo: response.archivo,
                captura_imagen: response.captura_imagen,
                fech_crea: response.fech_crea,
                est: response.est,
                fecha_contrato: response.fecha_contrato,
                plazo_meses: response.plazo_meses,
                posee_licencias: response.posee_licencias,
                fecha_vencimiento_licencias: response.fecha_vencimiento_licencias,
                correo_envio_cliente: response.correo_envio_cliente,
                correo_envio_cliente_copias: response.correo_envio_cliente_copias
            };
        },
        error: function (xhr, status, error) {
            console.error("Error al obtener datos:", error);
        }
    });
}

function asignarPm(id_proyecto_gestionado, id_pm_calidad) {

    console.log('proyecto:', id_proyecto_gestionado, 'pm:', id_pm_calidad);
    if (!id_pm_calidad || id_pm_calidad === 'null' || id_pm_calidad === 'undefined') {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se puede asignar como PM a este proyecto"
        });
        return;
    }

    Swal.fire({
        icon: "info",
        title: "Atencion",
        text: "Desea asignarse como PM de este proyecto?",
        showConfirmButton: true,
        showCancelButton: true
    }).then((result) => {
        if (!result.isConfirmed) return;

        $.post("../../../../../Controller/ctrProyectos.php?proy=insert_nuevo_pm", {
                id_pm_calidad: id_pm_calidad,
                id_proyecto_gestionado: id_proyecto_gestionado
            }, null, "json")
            .done(function (data) {
                ['#table_proyectos_en_proceso', '#table_proyectos_borrador', '#table_proyectos_realizados', '#table_bitacora']
                .forEach(function (t) {
                    if ($.fn.DataTable.isDataTable(t)) {
                        $(t).DataTable().ajax.reload(null, false);
                    }
                });

                Swal.fire({
                    icon: "success",
                    title: "Bien",
                    text: "Asignado correctamente",
                    timer: 1000,
                    showConfirmButton: false
                });
            })
            .fail(function () {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "No se pudo asignar el PM"
                });
            });
    });
}

$("#btnPasarRecurrenteABorrador").off("click").on("click", function () {
    if (!dataRecurrente) {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "Los datos aún no están listos"
        });
        return;
    } else {
        console.log(dataRecurrente);
    }

    // Insert recurrente
    $.ajax({
        type: "POST",
        url: "../../../../../Controller/ctrProyectos.php?proy=insert_recurrente_proy_gestionado",
        data: dataRecurrente,
        dataType: "json",
        success: function (response) {
            if (response.Status === "success") {
                const idPG = response.id_proyecto_gestionado; // ID real recién creado

                $.post("../../../../../Controller/ctrProyectos.php?proy=insertar_usuarios_a_recurrente", {
                        id_proyecto_gestionado: idPG,
                        usu_asignado: null
                    },
                    function (data, textStatus, jqXHR) {

                    },
                    "json"
                );

                // Insert dimensionamiento
                $.ajax({
                    type: "POST",
                    url: "../../../../../Controller/ctrProyectos.php?proy=insert_dimensionamiento_recurrente_proy_gestionado",
                    data: {
                        id_proyecto_gestionado: idPG,
                        hs_dimensionadas: dataRecurrente.hs_dimensionadas,
                        usu_crea: dataRecurrente.usu_crea
                    },
                    dataType: "json",
                    success: function (res2) {

                        //  Feedback al usuario
                        Swal.fire({
                            icon: "success",
                            title: "Bien",
                            text: "Proyecto pasado a borrador",
                            timer: 1100,
                            showCancelButton: false,
                            showConfirmButton: false
                        });

                        //  Refresco tabla si existe
                        if ($.fn.DataTable.isDataTable('#table_proyectos_recurrencia')) {
                            $('#table_proyectos_recurrencia').DataTable().ajax.reload(null, false);
                        }

                        //  Recarga total de la página
                        setTimeout(() => {
                            window.location.reload();
                        }, 1200);
                    }
                });
            }
        },
        error: function (xhr, status, error) {
            console.error("Error al insertar:", error);
        }
    });
});

$("#btnPasarEliminarHistorico").off("click").on("click", function () {
    if (!idProyectoRecurrenciaEliminar) {
        Swal.fire({
            icon: "warning",
            title: "Error",
            text: "No hay recurrencia seleccionada"
        });
        return;
    }
    Swal.fire({
        icon: "warning",
        title: `¿Desea Eliminar esta recurrencia de ${$("#cliente").val()}?`,
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "../../../../../Controller/ctrProyectos.php?proy=inactivar_proyecto_recurrencia",
                type: "POST",
                data: {
                    id: idProyectoRecurrenciaEliminar
                },
                dataType: "json",
                success: function (data) {
                    if (data.status === "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Eliminado correctamente",
                            timer: 1100,
                            showConfirmButton: false
                        });
                        setTimeout(() => {
                            if ($.fn.DataTable.isDataTable('#table_proyectos_recurrencia')) {
                                $('#table_proyectos_recurrencia').DataTable().ajax.reload(null, false);
                            }
                        }, 500);
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: data.message || "No se pudo eliminar"
                        });
                    }
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        icon: "error",
                        title: "Error de conexión",
                        text: "No se pudo conectar con el servidor"
                    });
                    console.error("Error:", error);
                }
            });
        }
    });
});
//------------------------------ FIN RECURRENCIAS  -----------------------------------//

const btn_update_parcial = document.getElementById("btn_update_parcial");
const modalEditarParcial = document.getElementById("ModalEditarProyectoParcial");
let bloquear_cierre = false;

function editar_proyecto(id_proyecto_gestionado) {
    $.ajax({
        type: "POST",
        url: URL + 'Controller/ctrProyectos.php?proy=get_datos_para_edicion_parcial_de_proyecto',
        data: {
            id: id_proyecto_gestionado
        },
        dataType: "json",
        success: function (proyecto) {
            $('#id_proyecto_gestionadoa_update_parcial').val(id_proyecto_gestionado);
            $('#sector_id_update_parcial').val(proyecto.sector_id);
            $('#titulo').val(proyecto.titulo);
            $('#referencia').val(proyecto.referencia);
            $('#fecha_vantive').val(proyecto.fecha_vantive ? proyecto.fecha_vantive.slice(0, 10) : '');
            $('#inicio').val(proyecto.inicio ? proyecto.inicio.slice(0, 10) : '');
            $('#fin').val(proyecto.fin ? proyecto.fin.slice(0, 10) : '');
            $('#correo_envio_cliente_edicion_parcial').val(proyecto.correo_envio_cliente);
            $('#correo_envio_cliente_copias_edicion_parcial').val(proyecto.correo_envio_cliente_copias);
            $('#descripcion').val(proyecto.descripcion);
            $('#fecha_creacion_update_parcial').val(proyecto.fecha_creacion);
            $('#dimensionamiento_update_parcial').val(proyecto.dimensionamiento);
            $('#fecha_contrato_update_parcial').val(proyecto.fecha_contrato);
            $('#plazo_meses_update_parcial').val(proyecto.plazo_meses);
            $('#posee_licencias_update_parcial').val(proyecto.posee_licencias);
            $('#fecha_vencimiento_licencias_update_parcial').val(proyecto.fecha_vencimiento_licencias);

            $.ajax({
                type: "POST",
                url: URL + 'Controller/ctrProyectos.php?proy=get_combo_productos_tipos',
                data: {
                    producto_id: proyecto.cat_id
                },
                dataType: "html",
                success: function (options) {
                    $('#tipo').html(options);
                    $('#tipo').val(proyecto.tipo);
                }
            });

            // Usuarios del sector
            $('#usuarios_sector_update_parcial').prop('checked', false);
            $.post(URL + "Controller/ctrProyectos.php?proy=get_usuarios_x_sector", {
                sector_id: proyecto.sector_id,
                id_proyecto_gestionado: id_proyecto_gestionado
            }, function (res) {
                $("#combo_usuario_x_sector_update_parcial").html(res);
            });

            $("#ModalEditarProyectoParcial").modal("show");
        }
    });
}

// Checkbox "seleccionar todos" (se registra una sola vez)
$('#usuarios_sector_update_parcial').on('change', function () {
    $('#combo_usuario_x_sector_update_parcial input[type="checkbox"]').prop('checked', this.checked);
});

function validar_campos_update_parcial() {
    // Las claves tienen que coincidir con los ids de los inputs
    const obligatorios = {
        titulo: $('#titulo').val(),
        // referencia: $('#referencia').val(),
        dimensionamiento_update_parcial: $('#dimensionamiento_update_parcial').val(),
        // inicio: $('#inicio').val(),
        // fin: $('#fin').val()
    };

    const vacios = Object.keys(obligatorios).filter(campo => !String(obligatorios[campo] ?? '').trim());

    Object.keys(obligatorios).forEach(campo => {
        $('#' + campo).toggleClass('is-invalid', vacios.includes(campo));
    });

    return vacios;
}

if (modalEditarParcial) {
    // Impide cerrar (click afuera, ESC o botón Cerrar) si hubo error y siguen campos vacíos
    modalEditarParcial.addEventListener('hide.bs.modal', (e) => {
        if (bloquear_cierre && validar_campos_update_parcial().length) {
            e.preventDefault();
            $('#mje_campos_vacios_update_parcial').css('display', 'flex');
        }
    });

    // Al cerrarse, limpia el estado
    modalEditarParcial.addEventListener('hidden.bs.modal', () => {
        bloquear_cierre = false;
        $('#mje_campos_vacios_update_parcial').css('display', 'none');
        $('#mje_update_parcial').css('display', 'none');
        $('#formProyecto .is-invalid').removeClass('is-invalid');
    });
}
$('#btn_cancelar_update_parcial').on('click', function () {
    bloquear_cierre = false;
    $('#ModalEditarProyectoParcial').modal('hide');
});
if (btn_update_parcial) {
    btn_update_parcial.addEventListener("click", (e) => {
        e.preventDefault();

        if (validar_campos_update_parcial().length) {
            bloquear_cierre = true;
            $('#mje_campos_vacios_update_parcial').css('display', 'flex');
            return;
        }

        bloquear_cierre = false;
        $('#mje_campos_vacios_update_parcial').css('display', 'none');
        $.ajax({
            type: "POST",
            url: URL + 'Controller/ctrProyectos.php?proy=update_parcial_de_proyecto',
            data: {
                id: $('#id_proyecto_gestionadoa_update_parcial').val(),
                fecha_vantive: $('#fecha_vantive').val(),
                inicio: $('#inicio').val(),
                fin: $('#fin').val(),
                titulo: $('#titulo').val(),
                referencia: $('#referencia').val(),
                correo_envio_cliente: $('#correo_envio_cliente_edicion_parcial').val(),
                correo_envio_cliente_copias: $('#correo_envio_cliente_copias_edicion_parcial').val(),
                descripcion: $('#descripcion').val(),
                tipo: $('#tipo').val(),
                hs_dimensionadas: $('#dimensionamiento_update_parcial').val(),
                fecha_contrato: $('#fecha_contrato_update_parcial').val(),
                plazo_meses: $('#plazo_meses_update_parcial').val(),
                posee_licencias: $('#posee_licencias_update_parcial').val(),
                fecha_vencimiento_licencias: $('#fecha_vencimiento_licencias_update_parcial').val(),
                usu_asignado: $('#combo_usuario_x_sector_update_parcial input[type="checkbox"]:checked')
                    .map((i, el) => el.value).get()
            },
            dataType: "json",
            success: function (response) {
                if (response.success) {

                    $('#mje_update_parcial').css('display', 'flex');
                    ['#table_bitacora', '#table_proyectos_borrador', '#table_proyectos_en_proceso', '#table_proyectos_realizados']
                    .forEach(tabla => {
                        if ($.fn.DataTable.isDataTable(tabla)) {
                            $(tabla).DataTable().ajax.reload(null, false);
                        }
                    });
                    setTimeout(() => {
                        $('#mje_update_parcial').css('display', 'none');
                    }, 1300);
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: response.message || "No se pudo actualizar el proyecto"
                    });
                    console.error('Error al actualizar', response);
                }
            },
            error: function (xhr) {
                console.error('Error en la petición:', xhr.responseText);
            }
        });
    });
}

$("#modalDetallePurga").on("shown.bs.modal", function () {
    $("#table_detalle_purga").DataTable().columns.adjust().responsive.recalc();
});

function verAccion(id_purga) {
    $("#modalDetallePurga").modal("show");

    $("#table_detalle_purga").DataTable({
        "ajax": {
            url: "../../../../../Controller/ctrProyectos.php?proy=get_detalle_purga",
            type: "post",
            dataType: "json",
            data: {
                id_purga: id_purga
            }
        },
        "order": [],
        "columnDefs": [{
            "className": "text-center",
            "targets": [0, 4, 5, 6, 7]
        }],
        "bDestroy": true,
        "responsive": true,
        "iDisplayLength": 10,
        "autoWidth": false,
        "initComplete": function () {
            this.api().columns.adjust().responsive.recalc();
        },
        "language": {
            "sEmptyTable": "Sin proyectos en esta purga",
            "sSearch": "Buscar: ",
            "sInfo": "Mostrando un total de _TOTAL_ registros",
            "oPaginate": {
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            }
        }
    });
}