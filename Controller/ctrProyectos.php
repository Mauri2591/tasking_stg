<?php
require_once __DIR__ . "/../Config/Conexion.php";
require_once __DIR__ . "/../Config/Config.php";
require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../Model/Clases/HtmlPurifier.php";
require_once __DIR__ . "/../Model/Proyectos.php";
require_once __DIR__ . "/../Model/Clases/Validaciones.php";
require_once __DIR__ . "/../Model/Clases/Headers.php";
require_once __DIR__ . "/../Model/Clases/Openssl.php";
require_once __DIR__ . "/../Model/Integraciones.php";
require_once __DIR__ . "/../Model/Auditoria.php";
require_once __DIR__ . "/../Model/Correo.php";

Headers::validar_sesion();

$conexion = new Conexion();
$integracion = new Integraciones();
$proyecto = new Proyectos();
$validacion = new Validaciones();
$audit = new Auditoria();
$correo = new Correo();

Headers::get_csp();

function convertirNombrePipeline($texto, $id)
{
    $texto = trim((string)$texto);
    $id    = trim((string)$id);

    if ($texto === '') {
        return "Cliente-SinNombre_Pg-$id";
    }
    $texto = mb_strtolower($texto, 'UTF-8');
    $texto = preg_replace('/[^\p{L}0-9\s]/u', '', $texto);
    $palabras = preg_split('/\s+/', $texto, -1, PREG_SPLIT_NO_EMPTY);
    $palabras = array_map(function ($p) {
        return mb_convert_case($p, MB_CASE_TITLE, 'UTF-8');
    }, $palabras);
    $camel = implode('', $palabras);
    return "Cliente-{$camel}_Pg-{$id}";
}

switch ($_GET['proy']) {
    case 'get_paises':
        $htmlOption = '';
        $datos = $proyecto->get_paises();
        foreach ($datos as $key => $val) {
            $htmlOption .= '<option value=' . $val['pais_id'] . '>' . $val['pais_nombre'] . '</option>';
        }
        echo $htmlOption;
        break;

    case 'insert_proyecto':
        if (empty($_POST['client_id']) || empty($_POST['cantidad_servicios'])) {
            echo json_encode(["Status" => "Error", "Messaje" => "Campos obligatorios vacíos"]);
        } else {
            $cantidad_servicios =  $_POST['cantidad_servicios'];
            $iniciador = 1;
            // Insertás el proyecto y obtenés el ID
            $proy_id = $proyecto->insert_proyecto(
                $_SESSION['usu_id'],
                $_POST['client_id'],
                $_POST['cantidad_servicios'],
            );



            while ($iniciador <= $cantidad_servicios) {
                $proyecto->proyecto_cantidad_servicios($proy_id, $_SESSION['usu_id'], $iniciador);
                $iniciador++;
            }
            echo json_encode(["Status" => "Success"]);
        }
        break;

    case 'get_workshop':
        echo json_encode($proyecto->get_workshop($_POST['id_proyecto_gestionado']));
        break;

    case 'insert_workshop':
        $proyecto->insert_workshop($_POST['id_proyecto_gestionado']);
        break;

    case 'update_workshop':
        $proyecto->update_workshop($_POST['id_proyecto_gestionado'], $_POST['est']);
        break;

    case 'insert_nuevos_host':
        header('Content-Type: application/json');
        $idProyecto = (int) $_POST['id_proyecto_gestionado'];
        $idPCS      = (int) ($_POST['id_proyecto_cantidad_servicios'] ?? 0);
        $tipo       = trim($_POST['tipo']);
        $usuId      = (int) $_SESSION['usu_id'];
        $insertados = [];
        $duplicados = [];
        $invalidos  = [];
        foreach ($_POST['hosts'] as $hostRaw) {
            // Normalización
            $host = trim(strtolower($hostRaw));
            $host = rtrim($host, '/');
            if ($host === '') continue;
            // Validación server-side
            if ($tipo === 'IP' && !filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                $invalidos[] = $hostRaw;
                continue;
            }
            if ($tipo === 'URL' && !preg_match('/^https?:\/\//i', $host)) {
                $invalidos[] = $hostRaw;
                continue;
            }
            //  VALIDACIÓN DE DUPLICADO (vía modelo)
            if ($proyecto->hostExiste($idProyecto, $tipo, $host)) {
                $duplicados[] = $host;
                continue;
            }
            // Insertar
            $proyecto->insert_nuevos_host(
                $idProyecto,
                $idPCS,
                $usuId,
                $tipo,
                $host
            );
            $insertados[] = $host;
        }
        echo json_encode([
            'ok'         => true,
            'insertados' => $insertados,
            'duplicados' => $duplicados,
            'invalidos'  => $invalidos
        ]);
        exit;

        //ETHICAL HACKING ---------------------------------
    case 'get_hosts_proy_ip':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $ip = [];
        $sectionIps = '';
        foreach ($data as $key => $val) {
            if ($val['tipo'] == "IP") {
                $ip[] = $val['host'];
            }
        }
        foreach ($ip as $key => $val) {
            $sectionIps .= '<section><span class="badge bg-light text-dark">' . $val . '</span></section>';
        }
        echo $sectionIps;
        break;

    case 'get_hosts_proy_url':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $url = [];
        $sectionUrl = '';
        foreach ($data as $key => $val) {
            if ($val['tipo'] == "URL") {
                $url[] = $val['host'];
            }
        }
        foreach ($url as $key => $val) {
            $sectionUrl .= '<section><span class="badge bg-light text-dark">' . $val . '</span></section>';
        }
        echo $sectionUrl;
        break;
    //ETHICAL HACKING ---------------------------------

    //SOC --------------------------------------------
    case 'get_hosts_proy_agente':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $ip = [];
        $sectionIps = '';
        foreach ($data as $key => $val) {
            if ($val['tipo'] == "AGENTE") {
                $ip[] = $val['host'];
            }
        }
        foreach ($ip as $key => $val) {
            $sectionIps .= '<section><span class="badge bg-light text-dark">' . $val . '</span></section>';
        }
        echo $sectionIps;
        break;

    case 'get_hosts_proy_dispositivo':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $ip = [];
        $sectionIps = '';
        foreach ($data as $key => $val) {
            if ($val['tipo'] == "DISPOSITIVO") {
                $ip[] = $val['host'];
            }
        }
        foreach ($ip as $key => $val) {
            $sectionIps .= '<section><span class="badge bg-light text-dark">' . $val . '</span></section>';
        }
        echo $sectionIps;
        break;
    //SOC --------------------------------------------


    case 'get_hosts_proy_equipo':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $equipos = [];
        $sectionEquipos = '';
        foreach ($data as $key => $val) {
            if ($val['tipo'] == "EQUIPO") {
                $equipos[] = $val['host'];
            }
        }
        foreach ($equipos as $key => $val) {
            $sectionEquipos .= '<section><span class="badge bg-light text-dark">' . $val . '</span></section>';
        }
        echo $sectionEquipos;
        break;

    case 'get_si_proy_recurrencia_is_null':
        echo json_encode($proyecto->get_si_proy_recurrencia_is_null($_POST['id']));
        break;

    //CONSULTING-------------------------------------------------
    case 'get_hosts_proy_casillas':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionCasillas = '';

        foreach ($data as $val) {
            if ($val['tipo'] == "CASILLAS") {
                $sectionCasillas .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionCasillas;
        break;

    case 'get_hosts_proy_transacciones':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionTransacciones = '';

        foreach ($data as $val) {
            if ($val['tipo'] == "TRANSACCIONES") {
                $sectionTransacciones .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionTransacciones;
        break;

    case 'get_hosts_proy_adicionales':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionAdicionales = '';

        foreach ($data as $val) {
            if ($val['tipo'] == "ADICIONALES") {
                $sectionAdicionales .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionAdicionales;
        break;


    case 'get_hosts_proy_tematicas':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionTematicas = '';
        foreach ($data as $val) {
            if ($val['tipo'] == "TEMATICAS") {
                $sectionTematicas .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionTematicas;
        break;
    case 'get_hosts_proy_campanias':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionTematicas = '';
        foreach ($data as $val) {
            if ($val['tipo'] == "CAMPANIAS") {  // CASILLAS con S
                $sectionTematicas .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionTematicas;
        break;
    //CONSULTING-------------------------------------------------


    //FUNCTIONAL SERVICES-------------------------------------------------
    case 'get_hosts_proy_servidores_on_prem':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionServidores_on_prem = '';

        foreach ($data as $val) {
            if ($val['tipo'] == "SERVIDOR_ON_PREM") {
                $sectionServidores_on_prem .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionServidores_on_prem;
        break;
    case 'get_hosts_proy_servidores_cloud':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionServidores_cloud = '';
        foreach ($data as $val) {
            if ($val['tipo'] == "SERVIDOR_CLOUD") {
                $sectionServidores_cloud .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionServidores_cloud;
        break;
    case 'get_hosts_proy_licencias_on_prem':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionLicencias_on_prem = '';
        foreach ($data as $val) {
            if ($val['tipo'] == "LICENCIAS_ON_PREM") {
                $sectionLicencias_on_prem .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionLicencias_on_prem;
        break;
    case 'get_hosts_proy_licencias_cloud':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionLicencias_cloud = '';
        foreach ($data as $val) {
            if ($val['tipo'] == "LICENCIAS_CLOUD") {
                $sectionLicencias_cloud .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionLicencias_cloud;
        break;
    case 'get_hosts_proy_modulos_on_prem':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionModulos_on_prem = '';
        foreach ($data as $val) {
            if ($val['tipo'] == "MODULOS_ON_PREM") {
                $sectionModulos_on_prem .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionModulos_on_prem;
        break;
    case 'get_hosts_proy_modulos_cloud':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $sectionModulos_cloud = '';
        foreach ($data as $val) {
            if ($val['tipo'] == "MODULOS_CLOUD") {
                $sectionModulos_cloud .= '<section><span class="badge bg-light text-dark">' . htmlspecialchars($val['host']) . '</span></section>';
            }
        }
        echo $sectionModulos_cloud;
        break;
    //FUNCTIONAL SERVICES-------------------------------------------------



    case 'get_hosts_proy_aplicacion':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $aplicacion = [];
        $sectionAplicacion = '';
        foreach ($data as $key => $val) {
            if ($val['tipo'] == "APLICACION") {
                $aplicacion[] = $val['host'];
            }
        }
        foreach ($aplicacion as $key => $val) {
            $sectionAplicacion .= '<section><span class="badge bg-light text-dark">' . $val . '</span></section>';
        }
        echo $sectionAplicacion;
        break;

    case 'get_hosts_proy_otro':
        $data = $proyecto->get_hosts_proy($_POST['id_proyecto_gestionado']);
        $otro = [];
        $sectionOtro = '';
        foreach ($data as $key => $val) {
            if ($val['tipo'] == "OTROS") {
                $otro[] = $val['host'];
            }
        }
        foreach ($otro as $key => $val) {
            $sectionOtro .= '<section><span class="badge bg-light text-dark">' . $val . '</span></section>';
        }
        echo $sectionOtro;
        break;

    case 'get_usuarios_x_sector':
        $usuarios = $proyecto->get_usuarios_x_sector($_POST['sector_id']);
        $asignados = [];
        if (!empty($_POST['id_proyecto_gestionado'])) {
            $asignados = $proyecto->get_usuarios_x_proy_y_sector((int) $_POST['id_proyecto_gestionado']);
        }
        $asignados_ids = array_column($asignados, 'usu_asignado');
        $htmlCheckbox = '';
        foreach ($usuarios as $val) {
            $checked = in_array($val['usu_id'], $asignados_ids) ? 'checked' : '';
            $htmlCheckbox .= '<label title="' . $val['sector_nombre'] . '" class="d-block">'
                . '<input type="checkbox" value="' . $val['usu_id'] . '" name="usu_asignado[]" ' . $checked . '> '
                . htmlspecialchars($val['usu_nom'])
                . '</label>';
        }
        echo $htmlCheckbox;
        break;

    case 'insert_proyecto_gestionado':
        $fechas = [
            'fech_inicio'                 => 'fecha de inicio',
            'fech_fin'                    => 'fecha de fin',
            'fech_vantive'                => 'fecha Vantive',
            'fecha_contrato'              => 'fecha de contrato',
            'fecha_vencimiento_licencias' => 'fecha de vencimiento de licencias'
        ];
        foreach ($fechas as $campo => $nombre) {
            $valor = trim($_POST[$campo] ?? '');
            if ($valor !== '' && Validaciones::fecha_valida($valor) === null) {
                echo json_encode(["Status" => "Error", "Message" => "La $nombre es inválida"]);
                exit;
            }
        }

        $archivo_subido = (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === 0)
            ? Validaciones::subida_archivo($_FILES['archivo'])
            : null;
        $id_proyecto_cantidad_servicios = $_POST['id_proyecto_cantidad_servicios']; //  ACÁ asignás el valor
        $cantidad_recurrencias = $_POST['recurrencia']; //Aca traigo la cantidad de recurrencias
        $longitud_usu_asignado = isset($_POST['usu_asignado']) ? count($_POST['usu_asignado']) : null;

        $ips   = $_POST['ips'] ?? '';
        $urls  = $_POST['urls'] ?? '';
        $otros = $_POST['otros'] ?? '';

        $aplicaciones = $_POST['aplicaciones'] ?? '';
        $dispositivos = $_POST['dispositivos'] ?? '';
        $agentes  = $_POST['agentes'] ?? '';
        $equipos = $_POST['equipos'] ?? '';

        $servidores_on_prem = $_POST['servidores_on_prem'] ?? '';
        $servidores_cloud = $_POST['servidores_cloud'] ?? '';
        $licencias_on_prem = $_POST['licencias_on_prem'] ?? '';
        $licencias_cloud = $_POST['licencias_cloud'] ?? '';
        $modulos_on_prem = $_POST['modulos_on_prem'] ?? '';
        $modulos_cloud = $_POST['modulos_cloud'] ?? '';

        $campanias = $_POST['campanias'] ?? '';
        $tematicas = $_POST['tematicas'] ?? '';
        $casillas = $_POST['casillas'] ?? '';

        $transacciones = $_POST['transacciones'] ?? '';
        $adicionales = $_POST['adicionales'] ?? '';

        $hosts = array_merge(
            $validacion->parse_hosts($ips, 'IP'),
            $validacion->parse_hosts($urls, 'URL'),
            $validacion->parse_hosts($otros, 'OTROS'),

            $validacion->parse_hosts($aplicaciones, 'APLICACION'),
            $validacion->parse_hosts($dispositivos, 'DISPOSITIVO'),

            $validacion->parse_hosts($agentes, 'AGENTE'),
            $validacion->parse_hosts($equipos, 'EQUIPO'),

            //Functional Services
            $validacion->parse_hosts($servidores_on_prem, 'SERVIDOR_ON_PREM'),
            $validacion->parse_hosts($servidores_cloud, 'SERVIDOR_CLOUD'),
            $validacion->parse_hosts($licencias_on_prem, 'LICENCIAS_ON_PREM'),
            $validacion->parse_hosts($licencias_cloud, 'LICENCIAS_CLOUD'),
            $validacion->parse_hosts($modulos_on_prem, 'MODULOS_ON_PREM'),
            $validacion->parse_hosts($modulos_cloud, 'MODULOS_CLOUD'),
            //Functional Services

            //CONSULTING
            $validacion->parse_hosts($campanias, 'CAMPANIAS'),
            $validacion->parse_hosts($tematicas, 'TEMATICAS'),
            $validacion->parse_hosts($casillas, 'CASILLAS'),
            $validacion->parse_hosts($transacciones, 'TRANSACCIONES'),
            $validacion->parse_hosts($adicionales, 'ADICIONALES')
            //CONSULTING
        );

        for ($i = 1; $i <= $cantidad_recurrencias; $i++) {
            $proyecto->insert_proyecto_recurrencia($id_proyecto_cantidad_servicios, $_POST['cat_id']);
        }

        $vacioANull = fn($v) => (isset($v) && $v !== '') ? $v : null;
        $plazo_meses = $vacioANull($_POST['plazo_meses'] ?? null);
        $plazo_meses = $plazo_meses !== null ? (int)$plazo_meses : null;

        $id_proyecto_gestionado = $proyecto->insert_proyecto_gestionado(
            $_POST['id_proyecto_cantidad_servicios'],
            $_POST['cat_id'],
            $_POST['cats_id'],
            $_POST['sector_id'],
            $_SESSION['usu_id'],
            $_POST['prioridad_id'],
            14,
            $_POST['titulo'],
            $_POST['descripcion'],
            $_POST['refProy'],
            $_POST['correo_envio_cliente'],
            $_POST['correo_envio_cliente_copias'],
            $_POST['recurrencia'],
            $vacioANull($_POST['fech_inicio'] ?? null),
            $vacioANull($_POST['fech_fin'] ?? null),
            $vacioANull($_POST['fech_vantive'] ?? null),
            $vacioANull($_POST['fecha_contrato'] ?? null),
            $plazo_meses,
            $vacioANull($_POST['posee_licencias'] ?? null),
            $vacioANull($_POST['fecha_vencimiento_licencias'] ?? null),
            $archivo_subido,
            $_POST['captura_imagen']
        );

        if ($_POST['cat_id'] == 78) {
            $proyecto->insert_proyectos_tasking($id_proyecto_gestionado);
        }

        //Insertás los activos con el proy_id
        foreach ($hosts as $host) {
            $proyecto->insert_host($id_proyecto_gestionado, $id_proyecto_cantidad_servicios, $_SESSION['usu_id'], $host['tipo'], $host['valor']);
        }

        $proyecto->insert_dimensionamiento(
            $id_proyecto_gestionado,
            $_POST['hs_dimensionadas'],
            $_SESSION['usu_id']
        );

        if (!empty($_POST['usu_asignado'])) {

            $usuarios = array_unique($_POST['usu_asignado']);

            foreach ($usuarios as $usuario_id) {

                if ($usuario_id == $_SESSION['usu_id']) {
                    continue;
                }

                $proyecto->insert_usuarios_proyecto($id_proyecto_gestionado, $usuario_id);
            }
        }

        echo json_encode(["Status" => "OK", "Message" => "Proyecto insertado correctamente"]);
        http_response_code(200);
        break;

    case 'update_proyecto_DesarrolloTasking':
        $proyecto->update_proyecto_DesarrolloTasking($_POST['id_proyecto_gestionado']);
        break;

    case 'insertar_usuarios_a_recurrente':
        $proyecto->insert_usuarios_proyecto($_POST['id_proyecto_gestionado'], $_POST['usu_asignado']);
        break;

    case 'get_datos_proyectos_tasking':
        echo json_encode($proyecto->get_datos_proyectos_tasking());
        break;

    case 'inhabilitar_proyectos_DesarrolloTasking':
        $id = (int)($_POST['id_proyecto_gestionado'] ?? 0);
        if (!$id) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'ID inválido']);
            break;
        }
        $filas = $proyecto->inhabilitar_proyectos_DesarrolloTasking($id);
        echo json_encode(['status' => 'ok', 'filas' => $filas]);
        break;

    case 'get_sector_x_proy':
        echo json_encode($proyecto->get_sector_x_proy($_POST['id']));
        break;

    case 'get_usuarios_x_sector_agregar_a_proy':
        $sector_id = $_POST['sector_id'];
        error_log("sector_id recibido: " . $sector_id);
        $data = $proyecto->get_usuarios_x_sector($sector_id);
        error_log("cantidad usuarios: " . count($data));
        $htmlOption = '';
        foreach ($data as $key => $val) {
            $htmlOption .= '<option value="' . $val['usu_id'] . '">' . $val['usu_correo'] . '</option>';
        }
        echo $htmlOption;
        break;
    case 'get_usuarios_x_sector_edicion_parcial':
        $es_edicion = !empty($_POST['id_proyecto_gestionado']);
        $usuarios = $proyecto->get_usuarios_x_sector_edicion_parcial($_POST['sector_id'], !$es_edicion);
        $asignados = [];
        if ($es_edicion) {
            $asignados = $proyecto->get_usuarios_x_proy_y_sector((int) $_POST['id_proyecto_gestionado']);
        }
        $asignados_ids = array_column($asignados, 'usu_asignado');
        $htmlCheckbox = '';
        foreach ($usuarios as $val) {
            $checked = in_array($val['usu_id'], $asignados_ids) ? 'checked' : '';
            $htmlCheckbox .= '<label title="' . $val['sector_nombre'] . '" class="d-block">'
                . '<input type="checkbox" value="' . $val['usu_id'] . '" name="usu_asignado[]" ' . $checked . '> '
                . htmlspecialchars($val['usu_nom'])
                . '</label>';
        }
        echo $htmlCheckbox;
        break;

    case 'insert_usuarios_proyecto_abierto':
        $proyecto->insert_usuarios_proyecto($_POST['id_proyecto_gestionado'], $_POST['usu_asignado']);
        break;

    case 'delete_proyecto_a_nuevo':
        $proyecto->delete_proyecto_a_nuevo($_POST['proy_id']);
        break;

    case 'delete_proyecto_a_nuevo_proyectos_contador_recurrencia':
        $proyecto->delete_proyecto_a_nuevo_proyectos_contador_recurrencia($_POST['proy_id']);
        break;

    case 'finalizar_proyecto_sin_implementar_proyecto_gestionado':
        $proyecto->finalizar_proyecto_sin_implementar_proyecto_gestionado($_POST['id_proyecto_gestionado'], $_POST['estados_id']);
        break;

    case 'finalizar_proyecto_sin_implementar_proyecto_cantidad_servicios':
        $proyecto->finalizar_proyecto_sin_implementar_proyecto_cantidad_servicios($_POST['id']);
        break;

    case 'update_proyecto_recurrencia':
        $proyecto->update_proyecto_recurrencia($_POST['id'], $_POST['id_proyecto_gestionado']);
        break;

    case 'get_proyectos_nuevos_borrador':
        $datos = $proyecto->get_proyectos_nuevos_borrador();
        $data = array();
        $colores_prioridad = array("BAJO" => "badge border border-success text-success", "MEDIO" => "badge border border-warning text-warning", "ALTO" => "badge border border-danger text-danger");
        foreach ($datos as $row) {
            $sub_array = array();
            $clase = isset($colores_prioridad[$row['prioridad']])
                ? $colores_prioridad[$row['prioridad']]
                : "badge bg-light text-dark";

            $sub_array[] = '<span class="' . $clase . '">' . $row['prioridad'] . '</span>';

            if ($row['fech_inicio'] == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = DateTime::createFromFormat('d-m-Y', $row['fech_inicio'])->setTime(0, 0);

                if ($fechaRow == $hoy) {
                    $clase = 'border border-3 border-warning';
                } elseif ($fechaRow < $hoy) {
                    $clase = 'border border-3 border-danger';
                } else {
                    $clase = '';
                }

                $sub_array[] = '<span class="badge bg-light text-dark ' . $clase . '">' . $row['fech_inicio'] . '</span>';
            }

            $sub_array[] = mb_strtoupper($row['client_rs'] ?? '', 'UTF-8');
            $sub_array[] = '<p class="text-center p-0 m-0">' . mb_strtoupper($row['refProy'] ?? '', 'UTF-8') . '</p>';
            $sub_array[] = $_SESSION['sector_id'] == "4" ? '<span class="badge bg-light text-dark" title="Asignarme como PM" type="button" onclick="asignarPm(' . $row['id_proyecto_gestionado'] . "," . $row['id_pm_calidad'] . ')">' . $row['creador_proy'] . '</span>' : '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';

            if (!empty($row['posicion_recurrencia'])) {
                $sub_array[] = '<span class="badge bg-success text-light border border-success">' . $row['posicion_recurrencia'] . '</span>';
            } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
            } else {
                $sub_array[] = '-';
            }
            $sub_array[] = $row['rechequeo'] == "SI" ? '<span class="badge bg-danger">SI</span>' : '-';
            $sub_array[] = empty($row['sector_nombre'])
                ? '<span>Sin asignar</span>'
                : '<span style="background-color:' . $row['sector_color'] . '" class="badge">' . $row['sector_nombre'] . '</span>';
            $sub_array[] = isset($row['cat_nom']) == '' ? '<span>Sin asignar</span>' : '<span class="badge bg-light text-dark">' . $row['cat_nom'] . '</span>';
            $sub_array[] = isset($row['usu_nom_asignado']) == '' ? '<span>Sin asignar</span>' : '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
            if ($_SESSION['sector_id'] != 9) {
                $sub_array[] = '<span type="button" onclick="gestionar_proy_borrador(' . $row['proy_id'] . ',' . $row['id_proyecto_cantidad_servicios'] . ',' . $row['id_proyecto_gestionado'] . ')" data-placement="top" title="Gestionar Borrador"><i class="ri-send-plane-fill text-primary fs-16"></i></span>';
            }
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_nuevos_x_sector':
        $datos = $proyecto->get_proyectos_nuevos_x_sector($_POST['sector_id']);
        $data = array();
        $colores = array("ETHICAL HACKING" => "bg-warning text-dark", "SOC" => "bg-dark text-light", "SASE" => "bg-info text-light", "CALIDAD Y PROCESOS" => "bg-light text-dark", "INCIDENT RESPONSE" => "bg-danger text-light");
        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = $row['client_rs'];
            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['fech_inicio'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';
            $sub_array[] = isset($row['cat_nom']) == '' ? '<span>Sin asignar</span>' : '<span class="badge bg-light text-dark">' . $row['cat_nom'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span';
            $color_clase = isset($colores[$row['sector_nombre']]) ? $colores[$row['sector_nombre']] : 'bg-light text-dark';
            $sub_array[] = empty($row['sector_nombre'])
                ? '<span>Sin asignar</span>'
                : '<span class="badge border border-primary ' . $color_clase . '">' . $row['sector_nombre'] . '</span>';
            $sub_array[] = isset($row['usu_nom_asignado']) == '' ? '<span>Sin asignar</span>' : '<span class="badge border border-primary bg-light text-dark">' . $row['usu_nom_asignado'] . '</span>';
            $sub_array[] = '<span type="button" onclick="gestionar_proy_borrador(' . $row['proy_id'] . ',' . $row['id_proyecto_cantidad_servicios'] . ',' . $row['id'] . ')" data-placement="top" title="Gestionar Borrador"><i class="ri-send-plane-fill text-primary fs-16"></i></span>';
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_datos_proyecto_creado':
        if (isset($_POST['id']) && ! empty($_POST['id'])) {
            echo json_encode($proyecto->get_datos_proyecto_creado($_POST['id']));
        }
        break;

    case 'validar_si_es_recurrente':
        echo json_encode($proyecto->validar_si_es_recurrente($_POST['id_proyecto_cantidad_servicios']));
        break;

    case 'get_primer_id_proyecto_recurrencia':  //Con esto traigo el primer id de proyecto_recurrente para actualizar activo='SI' de proyecto_recurrente
        echo json_encode($proyecto->get_primer_id_proyecto_recurrencia($_POST['id_proyecto_cantidad_servicios']));
        break;

    case 'get_primer_id_proyecto_gestionado': //Con esto traigo el primer id de proyecto_gestionado para actualizar el id_proyecto_recurrente de proyecto_gestionado
        echo json_encode($proyecto->get_primer_id_proyecto_gestionado($_POST['id_proyecto_cantidad_servicios']));
        break;

    case 'update_id_proyecto_recurrencia_proyecto_gestionado':
        $proyecto->update_id_proyecto_recurrencia_proyecto_gestionado($_POST['id'], $_POST['id_proyecto_recurrencia']);
        break;

    case 'get_client_y_pais_para_proy_borrador':
        echo json_encode($proyecto->get_client_y_pais_para_proy_borrador($_POST['proy_id']));
        break;

    case 'get_proyecto_gestionado_para_cambiar_a_abier':
        echo json_encode($proyecto->get_proyecto_gestionado_para_cambiar_a_abier($_POST['proy_id'], $_POST['id_proyecto_cantidad_servicios']));
        break;

    case 'eliminar_proy_x_id':
        $proyecto->eliminar_proy_x_id($_POST['proy_id'], $_POST['numero_servicio']);
        break;

    case 'eliminar_proy_x_numero_servicio_proy_gestionado':
        $proyecto->eliminar_proy_x_numero_servicio_proy_gestionado($_POST['id']);
        break;

    case 'cambiar_a_abierto':
        $proyecto->cambiar_a_abierto($_POST['id'], $_SESSION['usu_id']);
        break;

    case 'inactivar_host_x_id':
        $proyecto->inactivar_host_x_id($_SESSION['usu_id'], $_POST['id_proyecto_gestionado'], $_POST['host_id']);
        break;

    case 'inactivar_todos_los_host_x_id_proyecto_cantidad_servicios':
        $proyecto->inactivar_todos_los_host_x_id_proyecto_cantidad_servicios($_SESSION['usu_id'], $_POST['id_proyecto_gestionado']);
        break;

    case 'activar_host_x_id':
        $proyecto->activar_host_x_id($_SESSION['usu_id'], $_POST['id_proyecto_cantidad_servicios'], $_POST['host_id']);
        break;

    case 'update_proyecto':
        /* =====================================================
            * 0. VALIDACIÓN DEL ID
            * ===================================================== */
        $idProyecto = (
            isset($_POST['id_proyecto_gestionado']) &&
            !is_array($_POST['id_proyecto_gestionado'])
        )
            ? (int) $_POST['id_proyecto_gestionado']
            : 0;


        if ($idProyecto <= 0) {
            echo json_encode([
                "status" => "error",
                "message" => "ID de proyecto inválido"
            ]);
            exit;
        }

        $fechas = [
            'fech_inicio'                 => 'fecha de inicio',
            'fech_fin'                    => 'fecha de fin',
            'fech_vantive'                => 'fecha Vantive',
            'fecha_contrato'              => 'fecha de contrato',
            'fecha_vencimiento_licencias' => 'fecha de vencimiento de licencias'
        ];
        foreach ($fechas as $campo => $nombre) {
            $valor = trim($_POST[$campo] ?? '');
            if ($valor !== '' && $valor !== 'null' && Validaciones::fecha_valida($valor) === null) {
                echo json_encode(["status" => "error", "message" => "La $nombre es inválida"]);
                exit;
            }
        }
        /* =====================================================
            * 1. CREAR CONEXIÓN Y ABRIR TRANSACCIÓN
            * ===================================================== */
        $conexion = new Conexion();
        $conn = $conexion->get_conexion();

        try {
            $conn->beginTransaction();

            /* =====================================================
                * 1.1 VALIDAR CAMPOS NO EDITABLES (sector / categoría)
                * ===================================================== */
            $stmtOrig = $conn->prepare(
                "SELECT sector_id, cat_id
                   FROM proyecto_gestionado
                  WHERE id = :id AND est = 1
                  FOR UPDATE"
            );
            $stmtOrig->bindValue(':id', $idProyecto, PDO::PARAM_INT);
            $stmtOrig->execute();
            $original = $stmtOrig->fetch(PDO::FETCH_ASSOC);

            if (!$original) {
                throw new Exception("Proyecto inexistente o inactivo");
            }

            $sectorPost = (int) ($_POST['sector_id'] ?? 0);
            $catPost    = (int) ($_POST['cat_id'] ?? 0);

            if ($sectorPost !== (int) $original['sector_id'] || $catPost !== (int) $original['cat_id']) {

                error_log(sprintf(
                    "[%s] INTENTO DE MODIFICAR CAMPOS BLOQUEADOS | proyecto_id=%d | sector %d->%d | cat %d->%d | usuario=%d | IP=%s\n",
                    date('Y-m-d H:i:s'),
                    $idProyecto,
                    (int) $original['sector_id'],
                    $sectorPost,
                    (int) $original['cat_id'],
                    $catPost,
                    (int) $_SESSION['usu_id'],
                    $_SERVER['REMOTE_ADDR'] ?? 'CLI'
                ), 3, __DIR__ . '/Logs/ctrProyectos/camposBloqueadosUpdateProyecto.log');

                throw new Exception("No es posible modificar el sector o la categoría del proyecto");
            }

            /* =====================================================
                * 2. UPDATE PROYECTO
                * sector_id y cat_id salen de la BD, no del POST
                * ===================================================== */
            $updated_proyecto = $proyecto->update_proyecto(
                $conn,
                $idProyecto,
                (int) $original['cat_id'],
                (int) ($_POST['cats_id'] ?? 0),
                (int) $original['sector_id'],
                (int) ($_POST['usu_id'] ?? 0),
                (int) $_SESSION['usu_id'],
                (int) ($_POST['prioridad_id'] ?? 0),
                trim($_POST['titulo'] ?? ''),
                trim($_POST['descripcion'] ?? ''),
                trim($_POST['refProy'] ?? ''),
                trim($_POST['correo_envio_cliente'] ?? ''),
                trim($_POST['correo_envio_cliente_copias'] ?? ''),
                (string) (int) ($_POST['recurrencia'] ?? 0),
                $_POST['fech_inicio'] ?? '',
                $_POST['fech_fin'] ?? '',
                $_POST['fech_vantive'] ?? '',
                $_POST['fecha_contrato'] ?? null,
                trim($_POST['plazo_meses'] ?? ''),
                $_POST['posee_licencias'] ?? null,
                $_POST['fecha_vencimiento_licencias'] ?? null
            );

            // SOLO PARA TEST el valor en 2 - BORRAR DESPUÉS
            // $updated_proyecto = 2;

            if ($updated_proyecto === false) {
                throw new Exception("Error actualizando el proyecto");
            }

            /* =====================================================
                * BLOQUEO CRÍTICO: MÁS DE 1 FILA
                * ===================================================== */
            if ($updated_proyecto > 1) {

                $log = sprintf(
                    "[%s] UPDATE MULTIPLE BLOQUEADO | proyecto_id=%d | filas=%d | usuario=%d | IP=%s\n",
                    date('Y-m-d H:i:s'),
                    $idProyecto,
                    $updated_proyecto,
                    (int) $_SESSION['usu_id'],
                    $_SERVER['REMOTE_ADDR'] ?? 'CLI'
                );

                error_log(
                    $log,
                    3,
                    __DIR__ . '/Logs/ctrProyectos/filasDuplicadasUpdateProyecto.log'
                );

                throw new Exception(
                    "No se actualizó el proyecto por inconsistencia de datos"
                );
            }

            /* =====================================================
                * 3. VALIDAR Y UPDATE HORAS DIMENSIONADAS
                * ===================================================== */
            if (!isset($_POST['hs_dimensionadas']) || !is_numeric($_POST['hs_dimensionadas'])) {
                throw new Exception("Horas dimensionadas inválidas");
            }

            $updated_horas = $proyecto->update_hs_dimensionadas(
                $conn,
                $idProyecto,
                $_POST['hs_dimensionadas'],
                (int) $_SESSION['usu_id']
            );

            if ($updated_horas === false) {
                throw new Exception("Error actualizando horas dimensionadas");
            }

            /* =====================================================
                * 4. UPDATE USUARIOS ASIGNADOS
                * ===================================================== */
            $usuarios_ids = isset($_POST['usu_asignado']) && is_array($_POST['usu_asignado'])
                ? $_POST['usu_asignado']
                : [];

            $updated_usuarios = $proyecto->update_usuarios_asignados(
                $conn,
                $idProyecto,
                $usuarios_ids
            );

            if ($updated_usuarios === false && !empty($usuarios_ids)) {
                throw new Exception("Error actualizando usuarios asignados");
            }

            /* =====================================================
                * 5. TODO OK → COMMIT
                * ===================================================== */
            $conn->commit();

            echo json_encode([
                "status" => "success",
                "message" => "Proyecto actualizado correctamente"
            ]);
        } catch (Exception $e) {

            /* =====================================================
                * 🔄 ROLLBACK GENERAL
                * ===================================================== */
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            echo json_encode([
                "status" => "error",
                "message" => $e->getMessage()
            ]);
        }
        break;


    case 'get_proyectos_recurrentes':
        $datos = $proyecto->get_proyectos_recurrentes($_SESSION['sector_id']);
        $data = array();
        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = $row['client_rs'];
            $sector = $row['sector'];
            $sub_array[] = '<span style="background-color:' . $row['sector_color'] . '" class="badge">' . $sector . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['cat_nom'] . '</span>';
            $sub_array[] = '<p class="text-center py-0"><span class="badge border border-dark bg-primary fw-bold fs-10 text-light">' . $row['recurrencias_total'] . '</span></p>';
            $sub_array[] = '<p class="text-center py-0"><span class="badge border border-dark bg-success fw-bold fs-10 text-light">' . $row['recurrencias_utilizadas'] . '</span></p>';
            $sub_array[] = $row['estado_recurrencia'] == "SI_TOMADO" ? '<span type="button" onclick="gestionar_proy_recurrente(' . $row['id_proyecto_cantidad_servicios'] . "," . $row['conteo_id_recurrencia'] . ')" data-placement="top" title="Gestionar Recurrente"><i class="ri-send-plane-fill text-primary fs-16"></i></span>' : '<span type="button" disabled data-placement="top" title="Inhabilitado. Debe actualizar en Borradores un proyecto anterior a este"><i style="color:#BFBFBF; text:white" class="ri-send-plane-fill fs-16"></i></span>';
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'inactivar_proyecto_recurrencia':
        $proyecto->inactivar_proyecto_recurrencia((int)$_POST['id']);
        echo json_encode(['status' => 'success']);
        break;

    case 'get_id_proyecto_recurrencia':
        echo json_encode($proyecto->get_id_proyecto_recurrencia($_POST['id']));
        break;

    case 'get_host_proy_borrador':
        $datos = $proyecto->get_host_proy_borrador($_POST['id_proyecto_gestionado']);
        $data = array();
        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = '<p class="text-center py-0">' . $row['tipo'] . '</p>';
            $sub_array[] = '<p class="text-center py-0">' . $row['host'] . '</p>';
            $sub_array[] = $row['est'] == 0 ? '<p class="text-center"><span style="background-color:gray;" class="badge">Inactivo</span></p>' : '<p class="text-center"><span class="badge bg-info">Activo</span></p>';
            $sub_array[] = $row['est'] == 1 ? '<p class="text-center py-0 my-0" style="align-items:center style="margin:0; padding:0>' . '<span type=button onclick=inactivar_host_borrador(' . $row['id_proyecto_gestionado'] . ',' . $row['host_id'] . ') data-placement="top" title="Inactivar Host"><i class=" text-danger ri-delete-bin-fill fs-18"></i></span>' . '</p>' : '<p style="margin:0; padding:0;" class="text-center py-0 my-0" align-items:center">' . '<span type=button onclick=activar_host_borrador(' . $row['id_proyecto_gestionado'] . ',' . $row['host_id'] . ') data-placement="top" title="Activar Host"><i class="text-info ri-add-circle-fill fs-18"></i></span>' . '</p>';
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_sectores':
        $data = $proyecto->get_sectores();
        $htmlOption = '';
        foreach ($data as $key => $val) {
            $htmlOption .= '<option value=' . $val['sector_id'] . '>' . $val['sector_nombre'] . '</option>';
        }
        echo $htmlOption;
        break;

    case 'get_combo_categorias_x_sector':
        $sector_id = $_POST['sector_id'];
        $data = $proyecto->get_combo_categorias_x_sector($sector_id);

        foreach ($data as $row) {
            echo '<option value="' . $row['cat_id'] . '">' . $row['cat_nom'] . '</option>';
        }
        break;

    case 'get_combo_productos_tipos':
        $data = $proyecto->productos_tipos((int)($_POST['producto_id'] ?? 0));
        // echo '<option value="">Seleccione tipo</option>';
        foreach ($data as $row) {
            echo '<option value="' . (int)$row['tipo_id'] . '">' . htmlspecialchars($row['tipo'], ENT_QUOTES, 'UTF-8') . '</option>';
        }
        break;

    case 'get_combo_subcategorias_x_sector':
        // $htmlOption = '';
        $datos = $proyecto->get_combo_subcategorias_x_sector($_POST['sector_id']);
        foreach ($datos as $key => $val) {
            $htmlOption .= '<option value=' . $val['cats_id'] . '>' . $val['cats_nom'] . '</option>';
        }
        echo $htmlOption;
        break;

    case 'get_combo_prioridad_proy_nuevo_eh':
        $htmlOption = '';
        $datos = $proyecto->get_combo_prioridad_proy_nuevo_eh();
        foreach ($datos as $key => $val) {
            $htmlOption .= '<option value=' . $val['id'] . '>' . $val['prioridad'] . '</option>';
        }
        echo $htmlOption;
        break;

    case 'get_datos_proyecto_x_proy_id':
        echo json_encode($proyecto->get_datos_proyecto_x_proy_id($_POST['proy_id'], $_POST['id']));
        break;

    case 'get_primer_recurrencia':
        echo json_encode($proyecto->get_primer_recurrencia($_POST['proy_id']));
        break;

    case 'get_data_proyecto_cantidad_servicios':
        echo json_encode($proyecto->get_data_proyecto_cantidad_servicios($_POST['id']));
        break;

    case 'get_usuarios_x_proy_y_sector':
        $data = $proyecto->get_usuarios_x_proy_y_sector($_POST['id_proyecto_cantidad_servicios']);
        foreach ($data as $key => $val) {
            if (!empty($val['usu_nom'])) {
?>
                <li style="list-style-type: none;" class="mb-1 text-dark fs-12">
                    <?php echo $val['usu_nom'] . '-' . $val['sector_nombre'] ?>
                </li>
            <?php
            }
        }
        break;

    case 'validar_boton_usuario_asignado_y_calidad':
        echo json_encode($proyecto->get_usuarios_x_proy_y_sector($_POST['id_proyecto_gestionado']));
        break;

    case 'validar_boton_mostrar_agregar_usuario_proy':

        $datos = $proyecto->get_usuarios_x_proy_y_sector($_POST['id_proyecto_gestionado']);

        $estado = (int) $datos[0]['estados_id'];

        // 1) El estado manda primero
        $estadoPermitido = in_array($estado, [1, 2]);

        if (!$estadoPermitido) {
            echo json_encode("error");
            break;
        }

        // 2) Permisos
        $esCalidad = ($_SESSION['sector_id'] == 4);

        // usuarios asignados al proyecto
        $usuariosAsignados = array_column($datos, 'usu_asignado');
        $estaAsignado = in_array($_SESSION['usu_id'], $usuariosAsignados);

        $tienePermiso = $esCalidad || $estaAsignado;

        echo json_encode($tienePermiso ? "ok" : "error");
        break;


    case 'get_proyectos_eh':
        $datos = $proyecto->get_proyectos_eh($_POST['sector_id'], $_POST['cat_id'], $_POST['estados_id']);
        $data = array();
        $colores = array(
            "ETHICAL HACKING" => "bg-warning text-dark",
            "SOC" => "bg-dark text-light",
            "SASE" => "bg-info text-light",
            "CALIDAD Y PROCESOS" => "bg-light text-dark",
            "INCIDENT RESPONSE" => "bg-danger text-light",
            "CONSULTING&GRC" => "style='background-color:#912334; color:#FFF;'",
            "FUNCTIONAL SERVICES & DELIVERY" => "style='background-color:#8F6B32; color:#FFF;'"
        );
        foreach ($datos as $row) {
            $sub_array = array();
            $session_usu_id = $_SESSION['usu_id'];
            $session_sector_id = $_SESSION['sector_id'];
            $ids_asignados = explode(',', $row['usu_id_asignado'] ?? '');
            $puede_cambiar_estado = in_array($session_usu_id, $ids_asignados) || $session_sector_id == "4";

            $sub_array[] = $row['titulo'];

            $fecha = $row['fech_inicio'];
            if ($fecha == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = new DateTime($fecha);
                if ($fechaRow == $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge border border-warning text-dark">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } elseif ($fechaRow < $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge text-dark" style="border:.13rem solid red">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } else {
                    $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                }
            }

            $sub_array[] = $row['fech_fin'] == ''
                ? 'Sin fecha'
                : '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';

            // 🔹 Mostrar solo si estado_id = 1 → rechequeo y posicion_recurrencia
            if ($row['estados_id'] == 1) {
                // Posición recurrencia
                if (!empty($row['posicion_recurrencia'])) {
                    $sub_array[] = '<span class="badge bg-success text-light border border-success">'
                        . $row['posicion_recurrencia'] . '</span>';
                } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                    $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
                } else {
                    $sub_array[] = '-';
                }

                // Rechequeo
                $sub_array[] = $row['rechequeo'] == "SI"
                    ? '<span class="badge bg-danger">SI</span>'
                    : '-';
            }

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = strlen($row['cats_nom']) > 20
                ? '<span class="badge bg-light text-dark">' . substr($row['cats_nom'], 0, 17) . '...</span>'
                : '<span class="badge bg-light text-dark">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == ""
                ? "Sin hs"
                : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span>';

            if (!empty($row['usu_nom_asignado'])) {
                $sub_array[] = '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
            } else {
                $sub_array[] = '<span type="button" onclick="asignar_proyecto('
                    . $row['id_proyecto_gestionado']
                    . ')" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>';
            }
            $sub_array[] = '<span type="button" onclick="ver_hosts_eh('
                . $row['id_proyecto_gestionado']
                . ')">
            <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i>
        </span>';

            if ($row['estados_id'] == 4) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if (in_array($row['estados_id'], [2, 3, 4])) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if ($puede_cambiar_estado) {
                switch ($row['estados_id']) {
                    case '1':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '2':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_nuevo('
                            . $row['id_proyecto_gestionado'] . ')">Nuevos</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '3':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                        </ul>
                    </div>';
                        break;
                }
            } else {
                $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                <button class="btn btn-secondary btn-sm py-0" title="Sin permisos" disabled>Pendiente</button>
            </div>';
            }

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_calidad_y_procesos':
        $datos = $proyecto->get_proyectos_eh($_POST['sector_id'], $_POST['cat_id'], $_POST['estados_id']);
        $data = array();
        $colores = array(
            "ETHICAL HACKING" => "bg-warning text-dark",
            "SOC" => "bg-dark text-light",
            "SASE" => "bg-info text-light",
            "CALIDAD Y PROCESOS" => "bg-light text-dark",
            "INCIDENT RESPONSE" => "bg-danger text-light",
            "CONSULTING&GRC" => "style='background-color:#912334; color:#FFF;'",
            "FUNCTIONAL SERVICES & DELIVERY" => "style='background-color:#8F6B32; color:#FFF;'"
        );
        foreach ($datos as $row) {
            $sub_array = array();
            $session_usu_id = $_SESSION['usu_id'];
            $session_sector_id = $_SESSION['sector_id'];
            $ids_asignados = explode(',', $row['usu_id_asignado'] ?? '');
            $puede_cambiar_estado = in_array($session_usu_id, $ids_asignados) || $session_sector_id == "4";

            $sub_array[] = $row['titulo'];

            $fecha = $row['fech_inicio'];
            if ($fecha == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = new DateTime($fecha);
                if ($fechaRow == $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge border border-warning text-dark">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } elseif ($fechaRow < $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge text-dark" style="border:.13rem solid red">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } else {
                    $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                }
            }

            $sub_array[] = $row['fech_fin'] == ''
                ? 'Sin fecha'
                : '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';

            //  Mostrar solo si estado_id = 1 → rechequeo y posicion_recurrencia
            if ($row['estados_id'] == 1) {
                // Posición recurrencia
                if (!empty($row['posicion_recurrencia'])) {
                    $sub_array[] = '<span class="badge bg-success text-light border border-success">'
                        . $row['posicion_recurrencia'] . '</span>';
                } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                    $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
                } else {
                    $sub_array[] = '-';
                }

                // Rechequeo
                $sub_array[] = $row['rechequeo'] == "SI"
                    ? '<span class="badge bg-danger">SI</span>'
                    : '-';
            }

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['cat_nom'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == ""
                ? "Sin hs"
                : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span>';

            if (!empty($row['usu_nom_asignado'])) {
                $sub_array[] = '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
            } else {
                $sub_array[] = '<span type="button" onclick="asignar_proyecto('
                    . $row['id_proyecto_gestionado']
                    . ')" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>';
            };

            if ($row['estados_id'] == 4) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if (in_array($row['estados_id'], [2, 3, 4])) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if ($puede_cambiar_estado) {
                switch ($row['estados_id']) {
                    case '1':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '2':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_nuevo('
                            . $row['id_proyecto_gestionado'] . ')">Nuevos</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '3':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                       <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <li><a class="dropdown-item" type="button" onclick="cerrar_proyecto(' . $row['id_proyecto_gestionado'] . ')">Cerrar proyecto</a></li>
                                    </ul>
                    </div>';
                    case '26':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_nuevo('
                            . $row['id_proyecto_gestionado'] . ')">Nuevo</a></li>
                        </ul>
                    </div>';
                        break;
                }
            } else {
                $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                <button class="btn btn-secondary btn-sm py-0" title="Sin permisos" disabled>Pendiente</button>
            </div>';
            }

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_functional_services_y_delivery':
        $datos = $proyecto->get_proyectos_functional_services_y_delivery($_POST['sector_id'], $_POST['cat_id'], $_POST['estados_id']);
        $data = array();
        $colores = array(
            "ETHICAL HACKING" => "bg-warning text-dark",
            "SOC" => "bg-dark text-light",
            "SASE" => "bg-info text-light",
            "CALIDAD Y PROCESOS" => "bg-light text-dark",
            "INCIDENT RESPONSE" => "bg-danger text-light",
            "CONSULTING&GRC" => "style='background-color:#912334; color:#FFF;'",
            "FUNCTIONAL SERVICES & DELIVERY" => "style='background-color:#8F6B32; color:#FFF;'"
        );
        foreach ($datos as $row) {
            $sub_array = array();
            $session_usu_id = $_SESSION['usu_id'];
            $session_sector_id = $_SESSION['sector_id'];
            $ids_asignados = explode(',', $row['usu_id_asignado'] ?? '');
            $puede_cambiar_estado = in_array($session_usu_id, $ids_asignados) || $session_sector_id == "4";

            $sub_array[] = $row['titulo'];

            $fecha = $row['fech_inicio'];
            if ($fecha == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = new DateTime($fecha);
                if ($fechaRow == $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge border border-warning text-dark">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } elseif ($fechaRow < $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge text-dark" style="border:.13rem solid red">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } else {
                    $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                }
            }

            $sub_array[] = $row['fech_fin'] == ''
                ? 'Sin fecha'
                : '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';

            // 🔹 Mostrar solo si estado_id = 1 → rechequeo y posicion_recurrencia
            if ($row['estados_id'] == 1) {
                // Posición recurrencia
                if (!empty($row['posicion_recurrencia'])) {
                    $sub_array[] = '<span class="badge bg-success text-light border border-success">'
                        . $row['posicion_recurrencia'] . '</span>';
                } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                    $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
                } else {
                    $sub_array[] = '-';
                }

                // Rechequeo
                $sub_array[] = $row['rechequeo'] == "SI"
                    ? '<span class="badge bg-danger">SI</span>'
                    : '-';
            }

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = strlen($row['cats_nom']) > 20
                ? '<span class="badge bg-light text-dark">' . substr($row['cats_nom'], 0, 17) . '...</span>'
                : '<span class="badge bg-light text-dark">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == ""
                ? "Sin hs"
                : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span>';

            if (!empty($row['usu_nom_asignado'])) {
                $sub_array[] = '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
            } else {
                $sub_array[] = '<span type="button" onclick="asignar_proyecto('
                    . $row['id_proyecto_gestionado']
                    . ')" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>';
            }
            $sub_array[] = '<span type="button" onclick="ver_activos('
                . $row['id_proyecto_gestionado']
                . ')">
            <i class="text-secondary fs-18 ri-global-line" title="Ver activos"></i>
        </span>';

            if ($row['estados_id'] == 4) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if (in_array($row['estados_id'], [2, 3, 4])) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if ($puede_cambiar_estado) {
                switch ($row['estados_id']) {
                    case '1':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '2':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_nuevo('
                            . $row['id_proyecto_gestionado'] . ')">Nuevos</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '3':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                        </ul>
                    </div>';
                        break;
                }
            } else {
                $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                <button class="btn btn-secondary btn-sm py-0" title="Sin permisos" disabled>Pendiente</button>
            </div>';
            }

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_consulting':
        $datos = $proyecto->get_proyectos_consulting($_POST['sector_id'], $_POST['cat_id'], $_POST['estados_id']);
        $data = array();
        $colores = array(
            "ETHICAL HACKING" => "bg-warning text-dark",
            "SOC" => "bg-dark text-light",
            "SASE" => "bg-info text-light",
            "CALIDAD Y PROCESOS" => "bg-light text-dark",
            "INCIDENT RESPONSE" => "bg-danger text-light",
            "CONSULTING&GRC" => "style='background-color:#912334; color:#FFF;'",
            "FUNCTIONAL SERVICES & DELIVERY" => "style='background-color:#8F6B32; color:#FFF;'"
        );
        foreach ($datos as $row) {
            $sub_array = array();
            $session_usu_id = $_SESSION['usu_id'];
            $session_sector_id = $_SESSION['sector_id'];
            $ids_asignados = explode(',', $row['usu_id_asignado'] ?? '');
            $puede_cambiar_estado = in_array($session_usu_id, $ids_asignados) || $session_sector_id == "4";

            $sub_array[] = $row['titulo'];

            $fecha = $row['fech_inicio'];
            if ($fecha == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = new DateTime($fecha);
                if ($fechaRow == $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge border border-warning text-dark">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } elseif ($fechaRow < $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge text-dark" style="border:.13rem solid red">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } else {
                    $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                }
            }

            $sub_array[] = $row['fech_fin'] == ''
                ? 'Sin fecha'
                : '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';

            // 🔹 Mostrar solo si estado_id = 1 → rechequeo y posicion_recurrencia
            if ($row['estados_id'] == 1) {
                // Posición recurrencia
                if (!empty($row['posicion_recurrencia'])) {
                    $sub_array[] = '<span class="badge bg-success text-light border border-success">'
                        . $row['posicion_recurrencia'] . '</span>';
                } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                    $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
                } else {
                    $sub_array[] = '-';
                }

                // Rechequeo
                $sub_array[] = $row['rechequeo'] == "SI"
                    ? '<span class="badge bg-danger">SI</span>'
                    : '-';
            }

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = strlen($row['cats_nom']) > 20
                ? '<span class="badge bg-light text-dark">' . substr($row['cats_nom'], 0, 17) . '...</span>'
                : '<span class="badge bg-light text-dark">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == ""
                ? "Sin hs"
                : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span>';

            if (!empty($row['usu_nom_asignado'])) {
                $sub_array[] = '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
            } else {
                $sub_array[] = '<span type="button" onclick="asignar_proyecto('
                    . $row['id_proyecto_gestionado']
                    . ')" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>';
            }
            $sub_array[] = '<span type="button" onclick="ver_activos_consulting('
                . $row['id_proyecto_gestionado']
                . ')">
            <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i>
        </span>';

            if ($row['estados_id'] == 4) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if (in_array($row['estados_id'], [2, 3, 4])) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if ($puede_cambiar_estado) {
                switch ($row['estados_id']) {
                    case '1':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '2':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_nuevo('
                            . $row['id_proyecto_gestionado'] . ')">Nuevos</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '3':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                        </ul>
                    </div>';
                        break;
                }
            } else {
                $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                <button class="btn btn-secondary btn-sm py-0" title="Sin permisos" disabled>Pendiente</button>
            </div>';
            }

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_soc':
        $datos = $proyecto->get_proyectos_soc($_POST['sector_id'], $_POST['cat_id'], $_POST['estados_id']);
        $data = array();
        $colores = array(
            "ETHICAL HACKING" => "bg-warning text-dark",
            "SOC" => "bg-dark text-light",
            "SASE" => "bg-info text-light",
            "CALIDAD Y PROCESOS" => "bg-light text-dark",
            "INCIDENT RESPONSE" => "bg-danger text-light",
            "CONSULTING&GRC" => "style='background-color:#912334; color:#FFF;'",
            "FUNCTIONAL SERVICES & DELIVERY" => "style='background-color:#8F6B32; color:#FFF;'"
        );
        foreach ($datos as $row) {
            $sub_array = array();
            $session_usu_id = $_SESSION['usu_id'];
            $session_sector_id = $_SESSION['sector_id'];
            $ids_asignados = explode(',', $row['usu_id_asignado'] ?? '');
            $puede_cambiar_estado = in_array($session_usu_id, $ids_asignados) || $session_sector_id == "4";

            $sub_array[] = $row['titulo'];

            $fecha = $row['fech_inicio'];
            if ($fecha == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = new DateTime($fecha);
                if ($fechaRow == $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge border border-warning text-dark">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } elseif ($fechaRow < $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge text-dark" style="border:.13rem solid red">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } else {
                    $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                }
            }

            $sub_array[] = $row['fech_fin'] == ''
                ? 'Sin fecha'
                : '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';

            // 🔹 Mostrar solo si estado_id = 1 → rechequeo y posicion_recurrencia
            if ($row['estados_id'] == 1) {
                // Posición recurrencia
                if (!empty($row['posicion_recurrencia'])) {
                    $sub_array[] = '<span class="badge bg-success text-light border border-success">'
                        . $row['posicion_recurrencia'] . '</span>';
                } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                    $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
                } else {
                    $sub_array[] = '-';
                }

                // Rechequeo
                $sub_array[] = $row['rechequeo'] == "SI"
                    ? '<span class="badge bg-danger">SI</span>'
                    : '-';
            }

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = strlen($row['cats_nom']) > 20
                ? '<span class="badge bg-light text-dark">' . substr($row['cats_nom'], 0, 17) . '...</span>'
                : '<span class="badge bg-light text-dark">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == ""
                ? "Sin hs"
                : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span>';

            if (!empty($row['usu_nom_asignado'])) {
                $sub_array[] = '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
            } else {
                $sub_array[] = '<span type="button" onclick="asignar_proyecto('
                    . $row['id_proyecto_gestionado']
                    . ')" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>';
            }
            $sub_array[] = '<span type="button" onclick="ver_hosts_eh('
                . $row['id_proyecto_gestionado']
                . ')">
            <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i>
        </span>';

            if ($row['estados_id'] == 4) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if (in_array($row['estados_id'], [2, 3, 4])) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if ($puede_cambiar_estado) {
                switch ($row['estados_id']) {
                    case '1':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '2':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_nuevo('
                            . $row['id_proyecto_gestionado'] . ')">Nuevos</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '3':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                        </ul>
                    </div>';
                        break;
                }
            } else {
                $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                <button class="btn btn-secondary btn-sm py-0" title="Sin permisos" disabled>Pendiente</button>
            </div>';
            }

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_platforms_architecture':
        $datos = $proyecto->get_proyectos_platforms_architecture($_POST['sector_id'], $_POST['cat_id'], $_POST['estados_id']);
        $data = array();
        $colores = array(
            "ETHICAL HACKING" => "bg-warning text-dark",
            "SOC" => "bg-dark text-light",
            "SASE" => "bg-info text-light",
            "CALIDAD Y PROCESOS" => "bg-light text-dark",
            "INCIDENT RESPONSE" => "bg-danger text-light",
            "CONSULTING&GRC" => "style='background-color:#912334; color:#FFF;'",
            "FUNCTIONAL SERVICES & DELIVERY" => "style='background-color:#8F6B32; color:#FFF;'"
        );
        foreach ($datos as $row) {
            $sub_array = array();
            $session_usu_id = $_SESSION['usu_id'];
            $session_sector_id = $_SESSION['sector_id'];
            $ids_asignados = explode(',', $row['usu_id_asignado'] ?? '');
            $puede_cambiar_estado = in_array($session_usu_id, $ids_asignados) || $session_sector_id == "4";

            $sub_array[] = $row['titulo'];

            $fecha = $row['fech_inicio'];
            if ($fecha == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = new DateTime($fecha);
                if ($fechaRow == $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge border border-warning text-dark">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } elseif ($fechaRow < $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge text-dark" style="border:.13rem solid red">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } else {
                    $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                }
            }

            $sub_array[] = $row['fech_fin'] == ''
                ? 'Sin fecha'
                : '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';

            // 🔹 Mostrar solo si estado_id = 1 → rechequeo y posicion_recurrencia
            if ($row['estados_id'] == 1) {
                // Posición recurrencia
                if (!empty($row['posicion_recurrencia'])) {
                    $sub_array[] = '<span class="badge bg-success text-light border border-success">'
                        . $row['posicion_recurrencia'] . '</span>';
                } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                    $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
                } else {
                    $sub_array[] = '-';
                }

                // Rechequeo
                $sub_array[] = $row['rechequeo'] == "SI"
                    ? '<span class="badge bg-danger">SI</span>'
                    : '-';
            }

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = strlen($row['cats_nom']) > 20
                ? '<span class="badge bg-light text-dark">' . substr($row['cats_nom'], 0, 17) . '...</span>'
                : '<span class="badge bg-light text-dark">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == ""
                ? "Sin hs"
                : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span>';

            if (!empty($row['usu_nom_asignado'])) {
                $sub_array[] = '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
            } else {
                $sub_array[] = '<span type="button" onclick="asignar_proyecto('
                    . $row['id_proyecto_gestionado']
                    . ')" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>';
            }
            $sub_array[] = '<span type="button" onclick="ver_hosts_eh('
                . $row['id_proyecto_gestionado']
                . ')">
            <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i>
        </span>';

            if ($row['estados_id'] == 4) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if (in_array($row['estados_id'], [2, 3, 4])) {
                $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                    . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                    . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                    . '" title="Ver proyecto">
                <i class="ri-send-plane-fill text-primary fs-18"></i>
            </a>';
            }

            if ($puede_cambiar_estado) {
                switch ($row['estados_id']) {
                    case '1':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '2':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_nuevo('
                            . $row['id_proyecto_gestionado'] . ')">Nuevos</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador('
                            . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul>
                    </div>';
                        break;
                    case '3':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto('
                            . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                        </ul>
                    </div>';
                        break;
                }
            } else {
                $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                <button class="btn btn-secondary btn-sm py-0" title="Sin permisos" disabled>Pendiente</button>
            </div>';
            }

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_incident_response':
        $datos = $proyecto->get_proyectos_incident_response($_POST['sector_id'], $_POST['estados_id'], $_POST['cat_id']);
        $data = array();
        $colores = array(
            "ETHICAL HACKING" => "bg-warning text-dark",
            "SOC" => "bg-dark text-light",
            "SASE" => "bg-info text-light",
            "CALIDAD Y PROCESOS" => "bg-light text-dark",
            "INCIDENT RESPONSE" => "bg-danger text-light",
            "CONSULTING&GRC" => "style='background-color:#912334; color:#FFF;'",
            "FUNCTIONAL SERVICES & DELIVERY" => "style='background-color:#8F6B32; color:#FFF;'"
        );
        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = $row['titulo'];

            $fecha = $row['fech_inicio'];
            if ($fecha == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = new DateTime($fecha);
                if ($fechaRow == $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge border border-warning text-dark">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } elseif ($fechaRow < $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge text-dark" style="border:.13rem solid red">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } else {
                    $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                }
            }

            $sub_array[] = $row['fech_fin'] == ''
                ? 'Sin fecha'
                : '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';

            if ($row['estados_id'] == 1) {
                if (!empty($row['posicion_recurrencia'])) {
                    $sub_array[] = '<span class="badge bg-success text-light border border-success">'
                        . $row['posicion_recurrencia'] . '</span>';
                } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                    $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
                } else {
                    $sub_array[] = '-';
                }

                $sub_array[] = $row['rechequeo'] == "SI"
                    ? '<span class="badge bg-danger">SI</span>'
                    : '-';
            }

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == ""
                ? "Sin hs"
                : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span>';

            $sub_array[] = isset($row['usu_nom_asignado']) == ''
                ? '<span type="button" onclick="asignar_proyecto(' . $row['id_proyecto_gestionado'] . ')" data-placement="top" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>'
                : '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';

            if (isset($row['usu_nom_asignado']) && $row['usu_nom_asignado'] != '') {
                switch ($row['estados_id']) {
                    case '1':
                    case '2':
                        //     $sub_array[] = '<span type="button" onclick="ver_hosts_eh(' . $row['id_proyecto_gestionado'] . ' )">
                        //     <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i>
                        // </span>';
                        if ($row['estados_id'] == 2) {
                            $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                                . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg='
                                . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                                . '" rel="noopener noreferrer" title="Ver proyecto">
                            <i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        }
                        break;
                }
            }

            // Validación: solo usuario asignado o sector 4 puede cambiar estado
            $usuario_sesion = $_SESSION['usu_id'] ?? 0;
            $sector_sesion = $_SESSION['sector_id'] ?? 0;
            $asignados = isset($row['usu_id_asignado']) ? array_map('trim', explode(',', $row['usu_id_asignado'])) : [];
            $tiene_permiso = in_array($usuario_sesion, $asignados) || $sector_sesion == 4;

            if (isset($row['usu_nom_asignado']) && $row['usu_nom_asignado'] != '') {
                switch ($row['estados_id']) {
                    case '1':
                    case '2':
                        if ($tiene_permiso) {
                            $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                            <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                Estado
                            </button>
                            <ul class="dropdown-menu">';
                            if ($row['estados_id'] == 1) {
                                $sub_array[count($sub_array) - 1] .= '
                                <li><a class="dropdown-item" onclick="cambiar_a_abierto(' . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                                <li><a class="dropdown-item" onclick="cambiar_a_borrador(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>';
                            } else {
                                $sub_array[count($sub_array) - 1] .= '
                                <li><a class="dropdown-item" onclick="cambiar_a_nuevo(' . $row['id_proyecto_gestionado'] . ')">Nuevos</a></li>
                                <li><a class="dropdown-item" onclick="cambiar_a_borrador(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>';
                            }
                            $sub_array[count($sub_array) - 1] .= '</ul></div>';
                        } else {
                            $sub_array[] = '<button class="btn btn-secondary btn-sm py-0" title="Sin permisos" disabled>Estado</button>';
                        }
                        break;

                    case '3':
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                            . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg='
                            . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                            . '" target="_blank" title="Ver proyecto">
                        <i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        if ($_SESSION['sector_id'] == 4) {
                            $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group" aria-label="Button group with nested dropdown">
                                <div class="btn-group p-0" role="group">
                                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                        Estado
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <li><a class="dropdown-item" type="button" onclick="cerrar_proyecto(' . $row['id_proyecto_gestionado'] . ')">Cerrar proyecto</a></li>
                                    </ul>
                                </div>
                            </div>';
                        } else {
                            $sub_array[] = '';
                        }
                        break;

                    case '4':
                        // $sub_array[] = '<span type="button" onclick="ver_hosts_eh(' . $row['id_proyecto_gestionado'] . ')">
                        // <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i></span>';
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                            . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg='
                            . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                            . '" target="_blank" title="Ver proyecto">
                        <i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                }
            } else {
                // $sub_array[] = '<span type="button" onclick="ver_hosts_eh(' . $row['id_proyecto_gestionado'] . ')">
                // <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i></span>';
                $sub_array[] = '<button class="btn btn-secondary btn-sm py-0" title="Sin permisos" disabled>Pendiente</button>';
            }

            $data[] = $sub_array;
        }

        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ]);
        break;

    case 'cambiar_estado_proyecto_cantidad_servicios':
        $proyecto->cambiar_estado_proyecto_cantidad_servicios($_POST['estados_id'], $_POST['id_proyecto_cantidad_servicios']);
        break;

    case 'cambiar_estado':
        $proyecto->cambiar_estado($_POST['id'], $_POST['estados_id']);
        break;

    case 'get_proyectos_sase':
        $datos = $proyecto->get_proyectos_sase($_POST['sector_id'], $_POST['cat_id'], $_POST['estados_id']);
        $data = array();
        $colores = array(
            "ETHICAL HACKING" => "bg-warning text-dark",
            "SOC" => "bg-dark text-light",
            "SASE" => "bg-info text-light",
            "CALIDAD Y PROCESOS" => "bg-light text-dark",
            "INCIDENT RESPONSE" => "bg-danger text-light",
            "CONSULTING&GRC" => "style='background-color:#912334; color:#FFF;'",
            "FUNCTIONAL SERVICES & DELIVERY" => "style='background-color:#8F6B32; color:#FFF;'"
        );

        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = $row['titulo'];

            $fecha = $row['fech_inicio'];
            if ($fecha == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = new DateTime($fecha);
                if ($fechaRow == $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge border border-warning text-dark">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } elseif ($fechaRow < $hoy) {
                    if ($row['estados_id'] == 1 || $row['estados_id'] == 2) {
                        $sub_array[] = '<span class="badge text-dark" style="border:.13rem solid red">' . $fecha . '</span>';
                    } else {
                        $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                    }
                } else {
                    $sub_array[] = '<span class="badge bg-light text-dark">' . $fecha . '</span>';
                }
            }

            $sub_array[] = $row['fech_fin'] == ''
                ? 'Sin fecha'
                : '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';

            //  Solo mostrar si estados_id = 1
            if ($row['estados_id'] == 1) {
                if (!empty($row['posicion_recurrencia'])) {
                    $sub_array[] = '<span class="badge bg-success text-light border border-success">'
                        . $row['posicion_recurrencia'] . '</span>';
                } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                    $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
                } else {
                    $sub_array[] = '-';
                }

                $sub_array[] = $row['rechequeo'] == "SI"
                    ? '<span class="badge bg-danger">SI</span>'
                    : '-';
            }

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = strlen($row['cats_nom']) > 20
                ? '<span class="badge bg-light text-dark">' . substr($row['cats_nom'], 0, 17) . '...' . '</span>'
                : '<span class="badge bg-light text-dark">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == ""
                ? "Sin hs"
                : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span>';

            $sub_array[] = empty($row['usu_nom_asignado'])
                ? '<span type="button" onclick="asignar_proyecto(' . $row['id_proyecto_gestionado'] . ')" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>'
                : '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';

            // --- Acciones según estado ---
            if (!empty($row['usu_nom_asignado'])) {
                switch ($row['estados_id']) {
                    case '1':
                        $sub_array[] = '<span type="button" onclick="ver_activos(' . $row['id_proyecto_gestionado'] . ')">
                        <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i></span>';
                        break;
                    case '2':
                        $sub_array[] = '<span type="button" onclick="ver_activos(' . $row['id_proyecto_gestionado'] . ')">
                        <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i></span>';
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                            . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                            . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                            . '" target="_blank" title="Ver proyecto">
                        <i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                }
            }

            // --- Dropdown de cambio de estado ---
            if (!empty($row['usu_nom_asignado'])) {
                switch ($row['estados_id']) {
                    case '1':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0"
                            data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_abierto(' . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul></div>';
                        break;
                    case '2':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group">
                        <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0"
                            data-bs-toggle="dropdown" aria-expanded="false">Estado</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" onclick="cambiar_a_nuevo(' . $row['id_proyecto_gestionado'] . ')">Nuevos</a></li>
                            <li><a class="dropdown-item" onclick="cambiar_a_borrador(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                        </ul></div>';
                        break;
                    case '3':
                    case '4':
                        $sub_array[] = '<span type="button" onclick="ver_activos(' . $row['id_proyecto_gestionado'] . ')">
                        <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i></span>';
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p='
                            . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios'])
                            . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado'])
                            . '" target="_blank" title="Ver proyecto">
                        <i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                }
            } else {
                $sub_array[] = '<span type="button" onclick="ver_activos(' . $row['id_proyecto_gestionado'] . ')">
                <i class="text-secondary fs-18 ri-global-line" title="Ver hosts"></i></span>';
                $sub_array[] = '<button class="btn btn-secondary btn-sm py-0" title="Sin permisos" disabled>Pendiente</button>';
            }
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_nuevos_vista_calidad':
        $datos = $proyecto->get_proyectos_nuevos_vista_calidad($_POST['sector_id'], $_POST['estados_id']);
        $data = array();
        $colores = array("ETHICAL HACKING" => "bg-warning text-dark", "SOC" => "bg-dark text-light", "SASE" => "bg-info text-light", "CALIDAD Y PROCESOS" => "bg-light text-dark", "INCIDENT RESPONSE" => "bg-danger text-light", "CONSULTING&GRC" => "style='background-color:#912334; color:#FFF;'", "FUNCTIONAL SERVICES & DELIVERY" => "style='background-color:#8F6B32; color:#FFF;'");
        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = $row['titulo'];
            $sub_array[] = Validaciones::badge_fecha($row['fech_inicio']);
            $sub_array[] = Validaciones::badge_fecha($row['fech_fin']);
            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span';
            $sub_array[] = strlen($row['cat_nom']) > 10
                ? '<span class="badge bg-light text-dark" data-placement="top" title="' . $row['cat_nom'] . '">' . substr($row['cat_nom'], 0, 10) . '...' . '</span>'
                : '<span class="badge bg-light text-dark" data-placement="top" title="' . $row['cat_nom'] . '">' . $row['cat_nom'] . '</span>';
            $sub_array[] = strlen($row['cats_nom']) > 10
                ? '<span class="badge bg-light text-dark" data-placement="top" title="' . $row['cats_nom'] . '">' . substr($row['cats_nom'], 0, 10) . '...' . '</span>'
                : '<span class="badge bg-light text-dark" data-placement="top" title="' . $row['cats_nom'] . '">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == "" ? "Sin hs" : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span';
            switch ($_SESSION['sector_id']) {
                case '1':
                    $sub_array[] = isset($row['usu_nom_asignado']) == '' ? '<span type="button" onclick="asignar_proyecto(' . $row['id'] . ')" data-placement="top" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>' : '<span class="badge bg-light border border-info text-light">' . $row['usu_asignado'] . '</span>';
                    break;
                default:
                    $sub_array[] = isset($row['usu_nom_asignado']) == '' ? '<span class="badge bg-light text-dark">Sin asignar</span>' : '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
                    break;
            }
            switch ($row['estados_id']) {
                case '1':
                    $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group" aria-label="Button group with nested dropdown">
                                <div class="btn-group p-0" role="group">
                                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                        Estado
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <li><a class="dropdown-item" type="button" onclick="cambiar_estado_proy_desde_calidad_a_abierto(' . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                                                                            <li><a class="dropdown-item" type="button" onclick="cambiar_estado_proy_desde_calidad_a_borrador(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                                        </ul>
                                </div>
                            </div>';
                    break;

                case '2':
                    $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '" rel="noopener noreferrer" title="Trabajar"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                    break;

                case '3':
                    $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '" target="_blank" rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                    $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group" aria-label="Button group with nested dropdown">
                                <div class="btn-group p-0" role="group">
                                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                        Estado
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <li><a class="dropdown-item" type="button" onclick="cerrar_proyecto(' . $row['id_proyecto_gestionado'] . ')">Cerrar proyecto</a></li>
                                    </ul>
                                </div>
                            </div>';
                    break;

                case '4':
                    $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '" rel="noopener noreferrer" title="Trabajar"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                    break;
                case '26':
                    $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group" aria-label="Button group with nested dropdown">
                                <div class="btn-group p-0" role="group">
                                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                        Estado
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <li><a class="dropdown-item" type="button" onclick="cambiar_estado_proy_desde_calidad_a_nuevo(' . $row['id_proyecto_gestionado'] . ')">Nuevo</a></li>
                                                                            <li><a class="dropdown-item" type="button" onclick="cambiar_estado_proy_desde_calidad_a_borrador(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                                        </ul>
                                </div>
                            </div>';
                    break;
            }
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_en_proceso_vista_calidad':
        $datos = $proyecto->get_proyectos_en_proceso_vista_calidad();
        $data = array();
        $colores_prioridad = array("BAJO" => "badge border border-success text-success", "MEDIO" => "badge border border-warning text-warning", "ALTO" => "badge border border-danger text-danger");
        foreach ($datos as $row) {
            $sub_array = array();
            $clase = isset($colores_prioridad[$row['prioridad']])
                ? $colores_prioridad[$row['prioridad']]
                : "badge bg-light text-dark";
            $sub_array[] = $row['client_rs'];
            $sub_array[] = $row['refProy'];
            $sub_array[] = $_SESSION['sector_id'] == "4" ? '<span class="badge bg-light text-dark" title="Asignarme como PM" type="button" onclick="asignarPm(' . $row['id_proyecto_gestionado'] . "," . $row['id_pm_calidad'] . ')">' . $row['creador_proy'] . '</span>' : '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';

            $sub_array[] = $row['posicion_recurrencia'] == '' ? '-' : '<span class="badge bg-success">' . $row['posicion_recurrencia'] . '</span>';

            $sub_array[] = $row['rechequeo'] == 'NO' ? '-' : '<span class="badge bg-danger">SI</span>';
            $sub_array[] = empty($row['sector_nombre'])
                ? '<span>Sin asignar</span>'
                : '<span style="background-color:' . $row['sector_color'] . '" class="badge">' . $row['sector_nombre'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark" data-placement="top" title="' . $row['cat_nom'] . '">' . $row['cat_nom'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark" data-placement="top" title="' . $row['cats_nom'] . '">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == "" ? "Sin hs" : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span';
            switch ($_SESSION['sector_id']) {
                case '1':
                    $sub_array[] = isset($row['usu_nom_asignado']) == '' ? '<span type="button" onclick="asignar_proyecto(' . $row['id'] . ')" data-placement="top" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>' : '<span class="badge bg-light border border-info text-light">' . $row['usu_asignado'] . '</span>';
                    break;
                default:
                    $sub_array[] = isset($row['usu_nom_asignado']) == '' ? '<span class="badge bg-light text-dark">Sin asignar</span>' : '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
                    break;
            }
            $sub_array[] = '<span style="background-color:' . $row['color_estado'] . '" class="badge text-light">' . $row['estado'] . '</span>';

            if ($_SESSION['sector_id'] != 9) {
                switch ($row['sector_id']) {
                    case '1':
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '"rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                    case '2':
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '"rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                    case '3':
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '"rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                    case '4':
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '"rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                    case '5':
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '"rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                    default:
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '"rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                }

                $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group" aria-label="Button group with nested dropdown">
                                <div class="btn-group p-0" role="group">
                                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                        Estado
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <li><a class="dropdown-item" type="button" onclick="cambiar_a_borrador(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                                    </ul>
                                </div>
                            </div>';
            }
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_bitacora':
        $sector_id = $_POST['sector_id'] ?? '';
        $datos = $proyecto->get_proyectos_bitacora($sector_id);
        $data = array();
        $colores_prioridad = array("BAJO" => "badge border border-success text-success", "MEDIO" => "badge border border-warning text-warning", "ALTO" => "badge border border-danger text-danger");
        foreach ($datos as $row) {
            $sub_array = array();
            if ($row['fech_inicio'] == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = DateTime::createFromFormat('d-m-Y', $row['fech_inicio'])->setTime(0, 0);

                if ($fechaRow == $hoy) {
                    $clase = 'border border-3 border-warning';
                } elseif ($fechaRow < $hoy) {
                    $clase = 'border border-3 border-danger';
                } else {
                    $clase = '';
                }

                $sub_array[] = '<span class="badge bg-light text-dark ' . $clase . '">' . $row['fech_inicio'] . '</span>';
            }

            if ($row['fech_fin'] == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = DateTime::createFromFormat('d-m-Y', $row['fech_fin'])->setTime(0, 0);

                if ($fechaRow == $hoy) {
                    $clase = 'border border-3 border-warning';
                } elseif ($fechaRow < $hoy) {
                    $clase = 'border border-3 border-danger';
                } else {
                    $clase = '';
                }

                $sub_array[] = '<span class="badge bg-light text-dark ' . $clase . '">' . $row['fech_fin'] . '</span>';
            }
            $sub_array[] = $row['client_rs'];
            $sub_array[] = $row['referencia'];
            $sub_array[] = $_SESSION['sector_id'] == "4" ? '<span class="badge bg-light text-dark" title="Asignarme como PM" type="button" onclick="asignarPm(' . $row['id_proyecto_gestionado'] . "," . $row['id_pm_calidad'] . ')">' . $row['creador_proy'] . '</span>' : '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = empty($row['sector_nombre'])
                ? '<span>Sin asignar</span>'
                : '<span style="background-color:' . $row['sector_color'] . '" class="badge">' . $row['sector_nombre'] . '</span>';

            $sub_array[] = '<span class="badge bg-light text-dark badge-wrap" data-placement="top" title="' . $row['cat_nom'] . '">' . $row['cat_nom'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark badge-wrap" data-placement="top" title="' . $row['cats_nom'] . '">' . $row['cats_nom'] . '</span>';

            $sub_array[] = $row['hs_dimensionadas'] == "" ? "Sin hs" : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span';
            $sub_array[] = '<span style="background-color:' . $row['color_estado'] . '" class="badge text-light">' . $row['estado'] . '</span>';
            $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group" aria-label="Button group with nested dropdown">
                                <div class="btn-group p-0" role="group">
                                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                        Estado
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <li><a class="dropdown-item py-1" type="button" onclick="cambiar_proy_a_borrador(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                                        <li><a class="dropdown-item py-1" type="button" onclick="cambiar_proy_a_pre_nuevo(' . $row['id_proyecto_gestionado'] . ')">Pre-Nuevo</a></li>
                                        <li><a class="dropdown-item py-1" type="button" onclick="cambiar_proy_a_nuevo(' . $row['id_proyecto_gestionado'] . ')">Nuevo</a></li>
                                        <li><a class="dropdown-item py-1" type="button" onclick="cambiar_a_abierto(' . $row['id_proyecto_gestionado'] . ')">Abierto</a></li>
                                        <li><a class="dropdown-item py-1" type="button" onclick="cambiar_a_realizado(' . $row['id_proyecto_gestionado'] . ')">Realizado</a></li>
                                        <li><a class="dropdown-item py-1" type="button" onclick="cambiar_a_pausa(' . $row['id_proyecto_gestionado'] . ')">En Pausa</a></li>
                                        
                                        <li><a class="dropdown-item py-1" type="button" onclick="cambiar_a_fin_sin_imp(' . $row['id_proyecto_gestionado'] . ')">Fin Sin Implementar</a></li>
                                        <li><a class="dropdown-item py-1" type="button" onclick="cambiar_a_cancelar(' . $row['id_proyecto_gestionado'] . ')">Cancelar</a></li>

                                        <li><a class="dropdown-item py-1" type="button" onclick="cerrar_proyecto(' . $row['id_proyecto_gestionado'] . ')">Cerrar proyecto</a></li>
                                        <li><a class="dropdown-item py-1" type="button" onclick="editar_proyecto(' . $row['id_proyecto_gestionado'] . ')">Editar <i class="text-secondary fs-16 ri-edit-2-line align-middle"></i></a></li>
                                        <li><a class="dropdown-item py-1" href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '" target="_blank" rel="noopener noreferrer" title="Ver proyecto">Ver Proyecto <i class="ri-send-plane-fill text-primary fs-16 align-middle"></i></a></li>                                    </ul>
                                </div>
                            </div>';
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'insert_nuevo_pm':
        $ok = $proyecto->insert_nuevo_pm($_POST['id_pm_calidad'], $_SESSION['usu_id'], $_POST['id_proyecto_gestionado']);
        echo json_encode(['status' => $ok ? 'ok' : 'error']);
        break;

    case 'get_proyectos_realizados_vista_calidad':
        $datos = $proyecto->get_proyectos_realizados_vista_calidad($_POST['estados_id']);
        $data = array();
        foreach ($datos as $row) {
            $sub_array = array();

            if ($row['fech_inicio'] == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = DateTime::createFromFormat('d-m-Y', $row['fech_inicio'])->setTime(0, 0);

                if ($fechaRow == $hoy) {
                    $clase = 'border border-3 border-warning';
                } elseif ($fechaRow < $hoy) {
                    $clase = 'border border-3 border-danger';
                } else {
                    $clase = '';
                }

                $sub_array[] = '<span class="badge bg-light text-dark ' . $clase . '">' . $row['fech_inicio'] . '</span>';
            }
            if ($row['fech_fin'] == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = DateTime::createFromFormat('d-m-Y', $row['fech_fin'])->setTime(0, 0);

                if ($fechaRow == $hoy) {
                    $clase = 'border border-3 border-warning';
                } elseif ($fechaRow < $hoy) {
                    $clase = 'border border-3 border-danger';
                } else {
                    $clase = '';
                }

                $sub_array[] = '<span class="badge bg-light text-dark ' . $clase . '">' . $row['fech_fin'] . '</span>';
            }

            $sub_array[] = $row['titulo'];
            $sub_array[] = $_SESSION['sector_id'] == "4" ? '<span class="badge bg-light text-dark" title="Asignarme como PM" type="button" onclick="asignarPm(' . $row['id_proyecto_gestionado'] . "," . $row['id_pm_calidad'] . ')">' . $row['creador_proy'] . '</span>' : '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';
            $sub_array[] = empty($row['sector_nombre'])
                ? '<span>Sin asignar</span>'
                : '<span style="background-color:' . $row['sector_color'] . '" class="badge">' . $row['sector_nombre'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark" data-placement="top" title="' . $row['categoria'] . '">' . $row['categoria'] . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark" data-placement="top" title="' . $row['cats_nom'] . '">' . $row['cats_nom'] . '</span>';
            $sub_array[] = $row['hs_dimensionadas'] == "" ? "Sin hs" : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span';
            switch ($_SESSION['sector_id']) {
                case '1':
                    $sub_array[] = isset($row['usu_nom_asignado']) == '' ? '<span type="button" onclick="asignar_proyecto(' . $row['id'] . ')" data-placement="top" title="Asignarme el proyecto" class="badge bg-light border border-dark text-dark">Sin asignar</span>' : '<span class="badge bg-light border border-info text-light">' . $row['usu_asignado'] . '</span>';
                    break;
                default:
                    $sub_array[] = isset($row['usu_nom_asignado']) == '' ? '<span class="badge bg-light text-dark">Sin asignar</span>' : '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
                    break;
            }
            if ($_SESSION['sector_id'] != 9) {
                // $sub_array[] = '<span type="button" onclick="ver_hosts_eh(' . $row['id_proyecto_gestionado'] . ' )"><i class="text-secondary fs-18 ri-global-line" data-placement="top" title="Ver hosts"></i></span>';
                switch ($row['estados_id']) {
                    case '1':
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group" aria-label="Button group with nested dropdown">
                                <div class="btn-group p-0" role="group">
                                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                        Estado
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <li><a class="dropdown-item" type="button" onclick="cambiar_proy_eh_desde_calidad_pentest(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                                    </ul>
                                </div>
                            </div>';
                        break;

                    case '2':
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '" target="_blank" rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;

                    case '3':
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '" target="_blank" rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group" aria-label="Button group with nested dropdown">
                                <div class="btn-group p-0" role="group">
                                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                        Estado
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <li><a class="dropdown-item" type="button" onclick="cambiar_proy_a_nuevo(' . $row['id_proyecto_gestionado'] . ')">Nuevo</a></li>
                                        <li><a class="dropdown-item" type="button" onclick="cambiar_proy_a_borrador(' . $row['id_proyecto_gestionado'] . ')">Borrador</a></li>
                                        <li><a class="dropdown-item" type="button" onclick="cerrar_proyecto(' . $row['id_proyecto_gestionado'] . ')">Cerrar proyecto</a></li>
                                    </ul>
                                </div>
                            </div>';
                        break;

                    case '4':
                        $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '"rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                        break;
                }
            }
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'insert_descripciones_proyecto':
        Validaciones::$errores_archivos = [];

        $id_proyecto_cantidad_servicios = $_POST['id_proyecto_cantidad_servicios'];
        $id_proyecto_gestionado = $_POST['id_proyecto_gestionado'];
        $usu_crea = $_SESSION['usu_id'];
        $descripcion = $_POST['descripcion_proyecto'];
        $captura = $_POST['captura_imagen'];

        // Paso 1: insertar y obtener ID y HASH
        $result = $proyecto->insert_descripciones_proyecto_get_id(
            $id_proyecto_cantidad_servicios,
            $id_proyecto_gestionado,
            $usu_crea,
            $descripcion,
            $captura
        );

        $id_nota = $result["id"];
        $hash_folder = $result["hash"];

        // Paso 2: procesar archivos
        $archivos_subidos = [];

        if (isset($_FILES['documento'])) {
            foreach ($_FILES['documento']['tmp_name'] as $key => $tmp_name) {
                $archivo = [
                    'name' => $_FILES['documento']['name'][$key],
                    'type' => $_FILES['documento']['type'][$key],
                    'tmp_name' => $_FILES['documento']['tmp_name'][$key],
                    'error' => $_FILES['documento']['error'][$key],
                    'size' => $_FILES['documento']['size'][$key]
                ];

                $nombre_archivo = Validaciones::guardar_archivo_descripcion_proyecto($archivo, $hash_folder);
                if ($nombre_archivo !== null) {
                    $archivos_subidos[] = $nombre_archivo;
                }
            }

            // Si hay errores, devolvemos error
            if (!empty(Validaciones::$errores_archivos)) {
                echo json_encode([
                    "status" => "error",
                    "mensaje" => "Algunos archivos no se pudieron subir.",
                    "errores" => Validaciones::$errores_archivos
                ]);
                exit;
            }
        }

        // Paso 3: asociar archivos a la nota
        $documentos_concatenados = implode(",", $archivos_subidos);
        $proyecto->asociar_documentos_a_descripcion($id_nota, $documentos_concatenados);

        // Éxito final
        echo json_encode([
            "status" => "ok",
            "mensaje" => "Nota guardada correctamente.",
            "archivos_guardados" => $archivos_subidos
        ]);
        exit;

    case 'finalizar_proyecto':
        $proyecto->finalizar_proyecto($_POST['estados_id'], $_POST['id_proyecto_gestionado']);
        break;

    case 'get_total_hosts_proy': //Proximo a configurar para ver total de hosts
        echo json_encode($proyecto->get_total_hosts_proy($_POST['id_proyecto_gestionado']));
        break;

    case 'finalizar_proyecto_tabla_estados_proyecto':
        $proyecto->finalizar_proyecto_tabla_estados_proyecto($_POST['id_proyecto_gestionado'], $_SESSION['usu_id'], $_POST['estados_id']);
        break;

    case 'get_datos_usuario_finalizador_proyecto':
        $datos = $proyecto->get_datos_usuario_finalizador_proyecto($_POST['id_proyecto_gestionado']);
        if ($datos == true) {
            ?>
            <span>Finalizado el <?php echo date('d-m-Y', strtotime($datos->fecha_cierre_proyecto)); ?></span> <span>por <?php echo $datos->usu_nom; ?></span>
            <span>de <?php echo $datos->sector_nombre; ?></span>
        <?php
        }
        break;

    case 'get_descripciones_proyecto':
        $data = $proyecto->get_descripciones_proyecto($_POST['id']);
        $ids_con_resumen = $integracion->obtener_ids_con_resumen_ia(array_column($data, 'id'));
        foreach ($data as $key => $val) {
        ?>
            <div class="d-flex align-items-center mt-4">
                <div class="flex-grow-1 ms-2">
                    <div style="display:flex">
                        <h6 id="colaborador_descripcion" class="mb-1"><a>
                                <i class="ri-add-circle-fill fs-14 text-secondary"></i>
                                <span style="font-weight: 600;"><?php echo $val['usu_nom'] ?></span> <span class="text-muted">(<span id="fecha_descripcion"
                                        class="text-muted fs-12"><?php echo date('d-m-Y H:i', strtotime($val['fech_crea'])) ?></span>)</span></a>
                        </h6>
                        <?php
                        // Estados donde se puede borrar: NUEVO, ABIERTO, BORRADOR, PRE-NUEVO
                        $estadoEditable = in_array((int) $val['estados_id'], [1, 2, 14, 26]);

                        // Usuario que creó la descripción
                        $esAutor = ($_SESSION['usu_id'] == $val['usu_crea']);

                        // Historial: enviada al cliente o ya purgada
                        $enviadaAlCliente = ($val['envio_correo_cliente'] ?? '') === 'SI';
                        $purgada = ($val['eliminado'] ?? 'NO') === 'SI';

                        // Permiso final
                        $tienePermiso = $esAutor && $estadoEditable && !$enviadaAlCliente && !$purgada;

                        $icono_correo_enviado = '';
                        if ($val['envio_correo_cliente'] == 'SI') {
                            if ($val['status_envio'] == 'OK') {
                                $icono_correo_enviado = '<i class="ri-mail-check-fill fs-19 text-info" title="Enviado desde: ' . htmlspecialchars($val['smtp_user']) . '" style="font-size:1rem;"></i>';
                            } elseif ($val['status_envio'] == 'ERROR') {
                                $icono_correo_enviado = '<i class="ri-mail-close-fill fs-19" title="Error al enviar correo" style="font-size:1rem; color:#dc3545;"></i>';
                            }
                        }
                        if ($tienePermiso):
                        ?>
                            <br>
                            <i id="btn_eliminar_descripcion"
                                title="Eliminar"
                                type="button"
                                onclick="eliminar_descripcion(<?php echo $val['id']; ?>)"
                                class="ri-delete-bin-2-fill ms-3 fs-14 text-danger">
                            </i>
                        <?php endif; ?>
                        <span title='Correo enviado al cliente' class="mx-2"><?php echo $icono_correo_enviado; ?></span>

                    </div>
                    <p id="sector_descripcion" class="text-muted fs-11" style="margin-left: 1.5rem;">
                        <span class="badge bg-light text-primary"><?php echo $val['sector_nombre'] ?></span>
                    </p>
                </div>
            </div>
            <div>
                <strong style="margin-left:2rem; white-space:nowrap; color:#495057; font-weight: 500;">Nota:</strong><br>
                <span
                    style="
            display:inline-block;
            max-width:100%;
            white-space:pre-wrap;
            word-break:break-word;
            overflow-wrap:anywhere;
            vertical-align:top;
            margin-left:2rem;
            font-family: monospace;"
                    class="fs-14 fw-bold"><?php echo $val['descripcion_proyecto']; ?></span>
            </div>
            <?php if (isset($val['captura_imagen']) && !empty($val['captura_imagen'])) {
            ?>
                <div style="width: 85%;" class="ms-5">
                    <img src="<?php echo $val['captura_imagen'] ?>" width="100%" height="100%"
                        alt="Imagen de Nota n° <?php echo $val['id'] ?>">
                </div>
            <?php
            }

            if (!empty($val['carpeta_documentos_proy']) && !empty($val['documento'])) {
                $archivos = explode(",", $val['documento']);
                $ruta_base   = URL . "View/Home/Public/Uploads/Proyectos/" . $val['carpeta_documentos_proy'] . "/";
                $ruta_fisica = BASE_PATH . "View/Home/Public/Uploads/Proyectos/" . $val['carpeta_documentos_proy'];

                $existe_carpeta = is_dir($ruta_fisica);

                echo !$existe_carpeta ? '<div class="ms-5 p-2 rounded-2 bg-light" style="border:.1rem solid #f06548">' : '<div class="ms-5">';

                echo '<strong>Archivos subidos:</strong><br>';
                foreach ($archivos as $archivo) {
                    $archivo = trim($archivo);

                    if ($archivo === '') continue;

                    $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
                    $icono = 'ri-file-fill';
                    $color = 'text-dark';

                    switch ($ext) {
                        case 'pdf':
                            $icono = 'ri-file-ppt-fill';
                            $color = 'text-danger';
                            break;
                        case 'doc':
                        case 'docx':
                            $icono = 'ri-file-word-fill';
                            $color = 'text-primary';
                            break;
                        case 'xls':
                        case 'xlsx':
                            $icono = 'ri-file-excel-fill';
                            $color = 'text-success';
                            break;
                        case 'txt':
                            $icono = 'ri-file-text-fill';
                            $color = 'text-secondary';
                            break;
                        case 'jpg':
                        case 'jpeg':
                        case 'png':
                            $icono = 'ri-image-fill';
                            $color = 'text-warning';
                            break;
                        case 'zip':
                            $icono = 'ri-folder-zip-fill';
                            $color = 'text-muted';
                            break;
                        default:
                            $icono = 'ri-file-code-fill';
                            $color = 'text-dark';
                    }

                    $ruta_completa = $ruta_base . $archivo;
                    echo $existe_carpeta == true ? "<div class='d-flex align-items-center mb-1'>
                <i class='me-1 $icono $color fs-16'></i>
                <a href='$ruta_completa' target='_blank'>$archivo</a>
                </div>" : "<div class='d-flex align-items-center mb-1'>
                <i class='me-1 $icono $color fs-16'></i>
                <span>$archivo</span>
                </div>";
                }
                echo $existe_carpeta != true ? '<p style="color:#f06548; margin-top:.5rem; margin-bottom:0">Estos documentos fueron eliminados por la ley de propiedad intelectual</p>' : '';

                $tiene_resumen = in_array($val['id'], $ids_con_resumen);

                $icono_resumen = $tiene_resumen ? '<i class="ri-book-2-fill me-1 text-success mx-2" style="font-size:0.9rem;"></i>' : '';

                if ($_SESSION['usu_id'] == '104') {
                    echo '<span onclick="btnAbrirModalIa(this, \'' . $val['id'] . '\')" class="btn-resumen-ia px-2 border mt-1 rounded-pill d-inline-flex align-items-center shadow-sm" style="background-color: #f0f4ff; border-color: #c7d6fe !important; cursor: pointer;">
                            <i class="ri-bilibili-line fs-5 text-primary me-1"></i>
                            <span class="fw-semibold text-primary">Resumen de Documentos con IA</span> ' . $icono_resumen . '
                         </span>';
                }
                echo '</div>';
            }
            ?>
            <br>
            <br>
        <?php
        }
        break;

    case 'get_archivos_por_id_descripciones_proyecto':
        $data = $proyecto->get_archivos_por_id_descripciones_proyecto((int)$_POST['id']);
        if ($data !== null) {
            http_response_code(200);
            echo json_encode($data);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'No se encontraron archivos']);
        }
        break;

    case 'delete_descripciones_proyecto':
        $proyecto->delete_descripciones_proyecto($_POST['id']);
        break;

    case 'update_estado_proy':
        $id = (int)$_POST['id'];
        $estados_id = (int)$_POST['estados_id'];
        $proyecto->update_estado_proy($id, $estados_id);

        $correo_result = null; // Notifica solo si pasa a estado En Pausa (estado 25)
        if ($estados_id === 25) {
            $correo_result = $correo->notificarProyectoEstado($id);
        }

        echo json_encode([
            "success" => true,
            "correo"  => $correo_result
        ]);
        break;

    case 'tomar_proyecto':
        try {
            $proyecto->tomar_proyecto($_SESSION['usu_id'], $_POST['id_proyecto_gestionado']);
            echo json_encode(['status' => 'ok']);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                echo json_encode(['status' => 'duplicado', 'msg' => 'Ya posee asignado este proyecto como analista o pm.']);
            } else {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'msg' => 'Error al tomar el proyecto.']);
            }
        }
        break;

    case 'get_datos_proyecto_gestionado':
        echo json_encode($proyecto->get_datos_proyecto_gestionado($_POST['id']));
        break;

    case 'grafico_get_total_servicios':
        echo json_encode($proyecto->grafico_get_total_servicios($_SESSION['sector_id']));
        break;

    case 'asignar_fecha_proyecto_finalizado_sin_fecha_fin':
        $proyecto->asignar_fecha_proyecto_finalizado_sin_fecha_fin($_POST['id'], $_POST['fech_fin']);
        break;

    case 'grafico_get_total_servicios_por_sector':
        echo json_encode($proyecto->grafico_get_total_servicios_por_sector());
        break;

    case 'get_sectores_x_sector_id':
        $data = $proyecto->get_sectores_x_sector_id($_SESSION['sector_id']);
        if ($_SESSION['sector_id'] != 4 && $_SESSION['sector_id'] != 9) {
            $button = '<button type="button" onclick="btnPreNuevos(' . $_SESSION['sector_id'] . ')" class="btn btn-sm" value="' . $_SESSION['sector_id'] . '">En Cola <i class="ri-stack-line"></i></button>';
        ?>
            <div class="col d-flex align-items-center justify-content-center" style="min-width: 150px; flex: 0 0 auto;">
                <?= $button; ?>
            </div>
            <?php
            foreach ($data as $val) {
            ?>
                <a type="button" href="<?php echo URL . "View/Home/" . $val['nombre_ruta']; ?>" class="col" id="botonesProductos" style="min-width: 150px; flex: 0 0 auto; text-align: center;">
                    <div class="py-1 border border-light">
                        <h5 class="text-muted text-uppercase fs-13 text-center px-1">
                            <?php echo $val['cat_nom'] ?>
                            <?php if (!empty($val['total'])): ?>
                                <i title="Nuevos para trabajar" class="ri-add-circle-fill text-success fs-16 float-end align-middle"></i>
                            <?php else: ?>
                                <i title="Sin proyectos para trabajar" class="ri-indeterminate-circle-fill text-danger fs-16 float-end align-middle"></i>
                            <?php endif; ?>
                        </h5>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-0">
                                    <span class="counter-value" data-target="<?php echo $val['total'] ?>">
                                        <?php echo $val['total'] ?>
                                    </span>
                                </h5>
                            </div>
                        </div>
                    </div>
                </a>
            <?php
            }
        } else {
            foreach ($data as $val) {
            ?>
                <div class="col" style="min-width: 150px; flex: 0 0 auto; text-align: center;">
                    <div class="py-1 border border-light">
                        <h5 class="text-muted text-uppercase fs-13 text-center px-1">
                            <?php echo $val['cat_nom'] ?>
                            <?php if (!empty($val['total'])): ?>
                                <i title="Nuevos para trabajar" class="ri-add-circle-fill text-success fs-16 float-end align-middle"></i>
                            <?php else: ?>
                                <i title="Sin proyectos para trabajar"
                                    class="ri-indeterminate-circle-fill text-danger fs-16 float-end align-middle"></i>
                            <?php endif; ?>
                        </h5>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-0">
                                    <span class="counter-value" data-target="<?php echo $val['total'] ?>">
                                        <?php echo $val['total'] ?>
                                    </span>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
        }
        break;

    case 'get_proyectos_total':
        if ($_SESSION['sector_id'] == "4" || $_SESSION['sector_id'] == "9") {
            $datos = $proyecto->get_proyectos_total();
            $data = array();
            $colores = array("ETHICAL HACKING" => "bg-warning text-dark", "SOC" => "bg-dark text-light", "SASE" => "bg-info text-light", "CALIDAD Y PROCESOS" => "bg-light text-dark", "INCIDENT RESPONSE" => "bg-danger text-light");
            foreach ($datos as $row) {
                $sub_array = array();
                $sub_array[] = strtoupper($row['client_rs']);
                $sub_array[] = '<p class="text-center m-0 p-0"><span class="badge bg-info border border-dark text-light">' . $row['cantidad_proyectos'] . '</span></p>';
                $sub_array[] = '<span type="button" onclick="verProyPorIdCliente(' . $row['client_id'] . ')" data-placement="top" title="Ver proyectos"><i class="ri-send-plane-fill text-primary fs-16"></i></span>';
                $data[] = $sub_array;
            }
        } else {
            $datos = $proyecto->get_proyectos_total_excel_x_sector($_SESSION['sector_id']);
            $data = array();
            $colores = array("ETHICAL HACKING" => "bg-warning text-dark", "SOC" => "bg-dark text-light", "SASE" => "bg-info text-light", "CALIDAD Y PROCESOS" => "bg-light text-dark", "INCIDENT RESPONSE" => "bg-danger text-light");
            foreach ($datos as $row) {
                $sub_array = array();
                $sub_array[] = strtoupper($row['client_rs']);
                $sub_array[] = '<p class="text-center m-0 p-0"><span class="badge bg-info border border-dark text-light">' . $row['cantidad_proyectos'] . '</span></p>';
                $sub_array[] = '<span type="button" onclick="verProyPorIdCliente(' . $row['client_id'] . ')" data-placement="top" title="Ver proyectos"><i class="ri-send-plane-fill text-primary fs-16"></i></span>';
                $data[] = $sub_array;
            }
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'get_proyectos_total_x_client_id':
        $mostrar_historico = $_POST['mostrar_historico'] ?? 0;
        $datos = $proyecto->get_proyectos_total_x_client_id($_POST['client_id'], $_SESSION['sector_id'], $mostrar_historico);

        $id_to_pos = [];
        foreach ($datos as $index => $fila) {
            $id_to_pos[$fila['id']] = $index + 1;
        }
        $data = [];
        foreach ($datos as $key => $row) {
            $titulo = $row['titulo'] ?? '-';
            $posicion_recurrencia = $row['posicion_recurrencia'] ?? '';
            $rechequeo = $row['rechequeo'] ?? '';
            $rechequeo_de = $row['rechequeo_de'] ?? '';
            $refProy = $row['referencia'] ?? '';
            $sector_nombre = $row['sector_nombre'] ?? '';
            $sector_color = $row['sector_color'] ?? '';
            $producto = $row['producto'] ?? '';
            $dimensionamiento = $row['dimensionamiento'] ?? 0;
            $estado = $row['estado'] ?? '';
            $fech_crea = !empty($row['fech_crea']) ? date('d/m/Y', strtotime($row['fech_crea'])) : 'SIN FECHA';
            $fech_inicio = !empty($row['fech_inicio']) ? date('d/m/Y', strtotime($row['fech_inicio'])) : 'SIN FECHA';
            $fech_fin = !empty($row['fech_fin']) ? date('d/m/Y', strtotime($row['fech_fin'])) : 'SIN FECHA';

            $id_proyecto_cantidad_servicios = (string)($row['id_proyecto_cantidad_servicios'] ?? '0');
            $id = (string)($row['id'] ?? '0');

            $sub_array = [];

            $sub_array[] = '<span class="badge bg-light text-dark">' . ($key + 1) . '</span>';

            $sub_array[] = '<p class="text-center my-0 badge bg-light text-dark fs-10">' . $fech_crea . '</p>';

            $hoy = new DateTime('today');
            $claseFecha = function ($fecha_raw) use ($hoy) {
                if (empty($fecha_raw)) {
                    return '';
                }
                $f = (new DateTime($fecha_raw))->setTime(0, 0);
                if ($f == $hoy) {
                    return 'border border-3 border-warning';
                }
                if ($f < $hoy) {
                    return 'border border-3 border-danger';
                }
                return '';
            };

            $sub_array[] = '<p class="text-center my-0 badge bg-light text-dark fs-10 ' . $claseFecha($row['fech_inicio'] ?? null) . '">' . $fech_inicio . '</p>';
            $sub_array[] = '<p class="text-center my-0 badge bg-light text-dark fs-10 ' . $claseFecha($row['fech_fin'] ?? null) . '">' . $fech_fin . '</p>';

            $sub_array[] = htmlspecialchars($titulo);

            $sub_array[] = '<p class="text-center m-0 p-0">' . htmlspecialchars($refProy) . '</p>';

            $sub_array[] = $posicion_recurrencia === '' ? '-' : '<span class="badge bg-success">' . htmlspecialchars($posicion_recurrencia) . '</span>';

            if ($rechequeo === "SI") {
                $num_rechequeo_de = isset($id_to_pos[$rechequeo_de]) ? $id_to_pos[$rechequeo_de] : $rechequeo_de;
                $sub_array[] = '<span class="mx-1 badge bg-danger">SI</span><span class="badge bg-light text-dark">' . $num_rechequeo_de . '</span>';
            } else {
                $sub_array[] = '-';
            }

            $sub_array[] = '<p class="text-center m-0 p-0"><span class="badge" style="background-color:' . $sector_color . '">' . htmlspecialchars($sector_nombre) . '</span></p>';
            $sub_array[] = '<span class="badge bg-light border border-dark text-dark">' . htmlspecialchars($producto) . '</span>';
            $sub_array[] = '<p class="text-center p-0 m-0"><span class="badge bg-light border border-dark text-dark">' . $dimensionamiento . '</span></p>';
            $sub_array[] = '<p class="badge" style="background-color:' . $row['estado_color'] . '">' . $estado . '</p>';

            if ($_SESSION['sector_id'] == "4") {
                if ($estado != "FIN SIN IMPLEM" && $estado != "ELIMINADO" && $estado != "CANCELADO" && $estado != "BORRADOR" && $rechequeo != "SI") {
                    $sub_array[] = '<span type="button" onclick="crearRechequeo(' . $id . ')" data-placement="top" title="Agregar retest"><i class="ri-add-fill text-danger fs-18"></i></span>';
                } else {
                    $sub_array[] = '<span><i class="ri-subtract-line" style="color:#CCC"></i></span>';
                }
            }

            if ($_SESSION['sector_id'] != 9) {
                if ($_SESSION['sector_id'] == "4" && $estado == "BORRADOR") {
                    $sub_array[] = '<span><i class="ri-subtract-line" style="color:#CCC"></i></span>';
                } elseif ($_SESSION['sector_id'] != "4" && $estado == "BORRADOR") {
                    $sub_array[] = '<span><i class="ri-subtract-line" style="color:#CCC"></i></span>';
                } else {
                    $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' .
                        Openssl::set_ssl_encrypt($id_proyecto_cantidad_servicios) .
                        '&pg=' . Openssl::set_ssl_encrypt($id) .
                        '" target="_blank" rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
                }

                if ($_SESSION['usu_id'] == 104) {
                    $sub_array[] = '<div class="btn-group btn-group-sm p-0" role="group" aria-label="Button group with nested dropdown">
                            <div class="btn-group p-0" role="group">
                                <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle py-0" data-bs-toggle="dropdown" aria-expanded="false">
                                    Estado
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                    <li><a class="dropdown-item" type="button" onclick="cambiar_proy_a_nuevo(' . $id . ')">Nuevo</a></li>
                                    <li><a class="dropdown-item" type="button" onclick="cambiar_proy_a_borrador(' . $id . ')">Borrador</a></li>
                                </ul>
                            </div>
                        </div>';
                }
            }
            $data[] = $sub_array;
        }

        $results = [
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ];

        echo json_encode($results);
        break;

    case 'get_nombre_proyectos_total_x_client_id':
        $datos = $proyecto->get_proyectos_total_x_client_id($_POST['client_id'], $_SESSION['sector_id']);
        echo json_encode($datos);
        break;

    case 'getDatosCliente':
        echo json_encode($proyecto->getDatosCliente($_POST['id']));
        break;

    case "validarContenedorBtnDockerfile":
        $datos = $proyecto->get_datos_proyecto_gestionado($_POST['id']);
        if ($datos->cat_id == 12) { //SAST CI/CD
            ?>
            <span
                class="badge bg-dark py-1 px-2 mx-2 mb-3 d-inline-flex align-items-center gap-2 w-auto"
                style="color: palevioletred; display: none;">
                Descargar pipeline <i onclick="descargarPipeline(<?php echo $datos->id ?>)"
                    type="button" title="Descargar pipeline del cliente" class="ri-code-s-slash-fill fs-16" style="color: palevioletred;"></i>
            </span>
<?php
        }
        break;

    case 'descargarPipeline':
        $id   = $_POST['id_proyecto_gestionado'];
        $ref  = $_POST['refProy'];
        $rs   = $_POST['client_rs'];
        $carpeta = convertirNombrePipeline($rs, $id);
        $nombrePipeline = "SAST Scan – Cliente {$rs} Pg-{$id}";

        $pipeline = <<<YAML
name: "$nombrePipeline"

on:
  push:
    branches: ["main"]
  pull_request:

jobs:
  semgrep-scan:
    runs-on: self-hosted

    steps:
      - name: Checkout del repositorio
        uses: actions/checkout@v4

      - name: Crear carpeta de cliente
        run: |
          mkdir -p $carpeta

      - name: Generar timestamp Argentina (UTC-3)
        id: timestamp
        run: |
          export TZ="America/Argentina/Buenos_Aires"
          echo "stamp=\$(date +'%Y_%m_%d__%H-%M-%S')" >> \$GITHUB_ENV

      - name: Ejecutar Semgrep
        run: |
          semgrep scan --config auto --json > $carpeta/resultados__\${stamp}.json
        env:
          SEMGREP_REDUCE_FP: "1"
          SEMGREP_DISABLE_DEEP_SEMANTIC: "1"
          SEMGREP_EXIT_CODE: "0"
          stamp: \${{ env.stamp }}

      - name: Guardar resultados como artifact
        uses: actions/upload-artifact@v4
        with:
          name: semgrep-report-\${{ env.stamp }}
          path: $carpeta/resultados__\${{ env.stamp }}.json
YAML;

        $tempDir = sys_get_temp_dir() . "/pipeline_" . uniqid();
        mkdir("$tempDir/.github/workflows", 0777, true);

        file_put_contents("$tempDir/.github/workflows/pipeline.yml", $pipeline);

        $zipName = "pipeline-" . convertirNombrePipeline($rs, $id) . ".zip";

        $zipPath = "$tempDir/pipeline.zip";


        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        // Agregar el pipeline YAML dentro de .github
        $zip->addFile("$tempDir/.github/workflows/pipeline.yml", ".github/workflows/pipeline.yml");

        // Crear archivo de instrucciones
        $instrucciones = <<<TXT
Guía de Implementación del Pipeline SAST en GitHub Actions:

    1) Copiar la carpeta .github a la raíz del repositorio.
            Ejemplo: /<repositorio>/.github/workflows/pipeline.yml

    2) Confirmar que el repositorio tenga activado GitHub Actions.

    3) Registrar el runner self-hosted desde:
    Settings → Actions → Runners → New self-hosted runner.

    4) Enviar a EH la URL del repositorio y el token generado a fin de configurar un nuevo Run Scanner.
            Aclaracion: El token tiene una vida útil de 1 hora.

    5) Realizar un push a la rama correspondiente para ejecutar el primer análisis.

    6) Podrán verificar el status de escaneo en cada commit.

Ante cualquier duda o consulta, contactarse por email.
TXT;

        // Guardar el archivo instrucciones.txt en la carpeta temporal
        file_put_contents("$tempDir/instrucciones.txt", $instrucciones);

        // Añadirlo al ZIP en la raíz (NO dentro de .github)
        $zip->addFile("$tempDir/instrucciones.txt", "instrucciones.txt");

        $zip->close();


        header("Content-Type: application/zip");
        header("Content-Disposition: attachment; filename=$zipName");
        header("Content-Length: " . filesize($zipPath));
        readfile($zipPath);
        exit;
        break;

    case 'get_datos_recurrente_para_insert':
        echo json_encode($proyecto->get_datos_recurrente_para_insert($_POST['id_proyecto_cantidad_servicios']));
        break;


    case 'get_datos_ver_recurrente':
        $datos = $proyecto->get_datos_ver_recurrente($_POST['id_proyecto_cantidad_servicios']);
        if (!$datos) {
            echo "<span class='text-muted'>No hay datos</span>";
            exit;
        }
        $html = "<ul class='list-unstyled'>";
        foreach ($datos as $key => $val) {
            $html .= "
            <li class='badge border border-primary py-1 bg-light fs-11 text-primary mb-1'>
                $key : $val
            </li><br>";
        }
        $html .= "</ul>";
        echo $html;
        break;

    case 'insert_recurrente_proy_gestionado':
        $nullSiVacio = function ($key) {
            return (isset($_POST[$key]) && $_POST[$key] !== '') ? $_POST[$key] : null;
        };

        $id_proyecto_gestionado = $proyecto->insert_recurrente_proy_gestionado(
            $_POST['id_proyecto_cantidad_servicios'],
            $_POST['cat_id'],
            $_POST['cats_id'],
            $_POST['sector_id'],
            $_POST['usu_crea'],
            $_POST['prioridad_id'],
            $_POST['estados_id'],
            $_POST['titulo'],
            $_POST['descripcion'],
            $_POST['refProy'],
            $_POST['recurrencia'],
            $_POST['fech_vantive'],
            $_POST['archivo'],
            $_POST['captura_imagen'],
            $_POST['fech_crea'],
            $_POST['est'],
            $nullSiVacio('fecha_contrato'),
            $nullSiVacio('plazo_meses'),
            $nullSiVacio('posee_licencias'),
            $nullSiVacio('fecha_vencimiento_licencias'),
            $nullSiVacio('correo_envio_cliente'),
            $nullSiVacio('correo_envio_cliente_copias')
        );
        echo json_encode([
            "Status" => "success",
            "id_proyecto_gestionado" => $id_proyecto_gestionado
        ]);
        http_response_code(200);
        break;

    case 'insert_dimensionamiento_recurrente_proy_gestionado':
        $proyecto->insert_dimensionamiento_recurrente_proy_gestionado($_POST['id_proyecto_gestionado'], $_POST['hs_dimensionadas'], $_POST['usu_crea']);
        echo json_encode(["Status" => "success"]);
        http_response_code(200);
        break;

    //*************** RECHEQUEO *************** */
    case 'get_datos_para_insert_rechequeo':
        echo json_encode($proyecto->get_datos_para_insert_rechequeo($_POST['id']));
        break;

    case 'insert_rechequeo':
        $id_proyecto_cantidad_servicios = $_POST['id_proyecto_cantidad_servicios'];
        $id_proyecto_recurrencia = $_POST['id_proyecto_recurrencia'];
        $cat_id = $_POST['cat_id'];
        $cats_id = $_POST['cats_id'];
        $sector_id = $_POST['sector_id'];
        $usu_crea = $_POST['usu_crea'];
        $prioridad_id = $_POST['prioridad_id'];
        $estados_id = 14;
        $titulo = $_POST['titulo'];
        $descripcion = $_POST['descripcion'];
        $refProy = $_POST['refProy'];
        $fech_vantive = $_POST['fech_vantive'];
        $archivo = $_POST['archivo'];
        $captura_imagen = $_POST['captura_imagen'];
        $dimensionamiento = $_POST['dimensionamiento'];
        $posicion_recurrencia = $_POST['posicion_recurrencia']; //  ahora lo tomamos del POST

        try {
            // 1️⃣ Insertamos el nuevo proyecto rechequeo
            $id_proyecto_gestionado = $proyecto->insert_rechequeo(
                $id_proyecto_cantidad_servicios,
                $id_proyecto_recurrencia,
                $cat_id,
                $cats_id,
                $sector_id,
                $usu_crea,
                $prioridad_id,
                $estados_id,
                $titulo,
                $descripcion,
                $refProy,
                $fech_vantive,
                $archivo,
                $captura_imagen
            );

            // 2️ Inserto en la tabla de relación
            $proyecto->insert_proyecto_rechequeo($id_proyecto_gestionado, $_POST['id_proyecto_gestionado_origen'], $_POST['tipo_rechequeo']);

            // 3️ Inserto dimensionamiento
            $proyecto->insert_dimensionamiento_de_rechequeo($id_proyecto_gestionado, $dimensionamiento);

            // 4 Inserto en usuario_asignado
            $proyecto->insert_usuarios_proyecto($id_proyecto_gestionado, null);

            // 5 Actualizo posición de recurrencia sobre el NUEVO ID
            $proyecto->update_proyecto_rechequeo_posicion_recurrencia($posicion_recurrencia, $id_proyecto_gestionado);

            echo json_encode([
                'status' => 'success',
                'msg' => 'Retest insertado correctamente'
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'msg' => 'Error al insertar el retest: ' . $e->getMessage()
            ]);
        }
        break;

    case 'getClientesConSectorSinContratar':
        $datos = $proyecto->getClientesConSectorSinContratar();
        $data = array();
        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = '<span>' . strtoupper($row['client_rs']) . '</span>';
            $sub_array[] = '<span>' . $row['cuit'] . '</span>';
            $sub_array[] = '<span style="background-color:' . $row['sector_color'] . '" class="badge">' . $row['sectores_contratados'] . '</span>';

            // Sectores faltantes
            $badges_faltantes = '';
            if (!empty($row['sectores_faltantes'])) {
                $sectores = explode(', ', $row['sectores_faltantes']);
                $colores = explode(', ', $row['sectores_faltantes_colores']);

                foreach ($sectores as $index => $sector) {
                    $sector = trim($sector);
                    $color = trim($colores[$index] ?? '#cccccc');
                    if (!empty($sector)) {
                        $badges_faltantes .= '<span style="background-color:' . $color . '" class="badge">' . $sector . '</span> ';
                    }
                }
            }
            $sub_array[] = $badges_faltantes;
            $sub_array[] = '<p class="text-center align-item-center"><span class="badge bg-light border border-dark text-dark fs-11 fw-bold">' . date('Y', strtotime($row['fech_crea'])) . '</span></p>';
            $data[] = $sub_array;
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'update_envio_correo_interno':
        $datos = $correo->update_envio_correo_interno($_POST['id'], $_POST['status_envio']);
        if ($datos == 'success') {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
        break;

    case 'proyectos_eh':
        $datos = $proyecto->proyectos_eh();
        echo json_encode($datos);
        break;

    case 'get_datos_para_edicion_parcial_de_proyecto':
        $datos = $proyecto->get_datos_para_edicion_parcial_de_proyecto($_POST['id']);
        echo json_encode($datos);
        break;

    case 'update_parcial_de_proyecto':
        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID de proyecto inválido']);
            exit;
        }

        $fechas = [
            'inicio'                      => 'fecha de inicio',
            'fin'                         => 'fecha de fin',
            'fecha_vantive'               => 'fecha Vantive',
            'fecha_contrato'              => 'fecha de contrato',
            'fecha_vencimiento_licencias' => 'fecha de vencimiento de licencias'
        ];
        foreach ($fechas as $campo => $nombre) {
            $valor = trim($_POST[$campo] ?? '');
            if ($valor !== '' && Validaciones::fecha_valida($valor) === null) {
                echo json_encode(['success' => false, 'message' => "La $nombre es inválida"]);
                exit;
            }
        }

        $datos = [
            'fecha_vantive'               => $_POST['fecha_vantive'] ?? null,
            'inicio'                      => $_POST['inicio'] ?? null,
            'fin'                         => $_POST['fin'] ?? null,
            'titulo'                      => trim($_POST['titulo'] ?? ''),
            'referencia'                  => trim($_POST['referencia'] ?? ''),
            'correo_envio_cliente'        => trim($_POST['correo_envio_cliente'] ?? ''),
            'correo_envio_cliente_copias' => trim($_POST['correo_envio_cliente_copias'] ?? ''),
            'descripcion'                 => trim($_POST['descripcion'] ?? ''),
            'tipo'                        => (int) ($_POST['tipo'] ?? 0),
            'hs_dimensionadas'            => $_POST['hs_dimensionadas'] ?? null,

            'fecha_contrato'              => $_POST['fecha_contrato'] ?? null,
            'plazo_meses'                 => $_POST['plazo_meses'] ?? null,
            'posee_licencias'             => $_POST['posee_licencias'] ?? null,
            'fecha_vencimiento_licencias' => $_POST['fecha_vencimiento_licencias'] ?? null
        ];

        $usuarios_ids = isset($_POST['usu_asignado']) && is_array($_POST['usu_asignado'])
            ? $_POST['usu_asignado']
            : [];

        $okPg  = $proyecto->update_parcial_pg($id, $datos);
        $okDim = $proyecto->update_parcial_dimensionamiento($id, $datos);
        $audit->insert_audit_estados_proyecto($id, 24, $_SESSION['usu_id'], $_SESSION['sector_id']);

        // Usuarios asignados (reutiliza el método existente)
        $conexion = new Conexion();
        $conn = $conexion->get_conexion();
        $conn->beginTransaction();
        $okUsu = $proyecto->update_usuarios_asignados($conn, $id, $usuarios_ids);
        $okUsu ? $conn->commit() : $conn->rollBack();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $okPg && $okDim && $okUsu,
            'pg'      => $okPg,
            'dim'     => $okDim,
            'usu'     => $okUsu,
        ]);
        break;

    case 'getProyectosPreNuevos':
        $estados_id = isset($_POST['estados_id']) ? (int) $_POST['estados_id'] : 0;
        $datos = $proyecto->getProyectosPreNuevos($_SESSION['sector_id'], $estados_id);
        $data = array();
        $session_usu_id = $_SESSION['usu_id'];
        $session_sector_id = $_SESSION['sector_id'];

        foreach ($datos as $row) {
            $sub_array = array();
            $ids_asignados = explode(',', $row['usu_id_asignado'] ?? '');

            $sub_array[] = $row['titulo'];

            // INICIO
            if ($row['fech_inicio'] == '') {
                $sub_array[] = 'Sin fecha';
            } else {
                $hoy = new DateTime('today');
                $fechaRow = DateTime::createFromFormat('d-m-Y', $row['fech_inicio'])->setTime(0, 0);

                if ($fechaRow == $hoy) {
                    $clase = 'border border-3 border-warning';
                } elseif ($fechaRow < $hoy) {
                    $clase = 'border border-3 border-danger';
                } else {
                    $clase = '';
                }

                $sub_array[] = '<span class="badge bg-light text-dark ' . $clase . '">' . $row['fech_inicio'] . '</span>';
            }

            $sub_array[] = $row['fech_fin'] == ''
                ? 'Sin fecha'
                : '<span class="badge bg-light text-dark">' . $row['fech_fin'] . '</span>';

            if (!empty($row['posicion_recurrencia'])) {
                $sub_array[] = '<span class="badge bg-success text-light border border-success">'
                    . $row['posicion_recurrencia'] . '</span>';
            } else if (is_null($row['posicion_recurrencia']) && $row['id_proyecto_recurrencia'] > 0) {
                $sub_array[] = '<span class="badge bg-light text-success border border-success">Actualizar<br>Recurrente</span>';
            } else {
                $sub_array[] = '-';
            }

            $sub_array[] = $row['rechequeo'] == "SI"
                ? '<span class="badge bg-danger">SI</span>'
                : '-';

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['creador_proy'] . '</span>';

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['categoria'] . '</span>';

            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['cats_nom'] . '</span>';

            $sub_array[] = $row['hs_dimensionadas'] == ""
                ? "Sin hs"
                : '<span class="badge bg-light text-dark">' . $row['hs_dimensionadas'] . '</span>';
            if (!empty($row['usu_nom_asignado'])) {
                $sub_array[] = '<span class="badge bg-info text-light">' . $row['usu_nom_asignado'] . '</span>';
            } else {
                $sub_array[] = '<span class="badge bg-light border border-dark text-dark">Sin asignar</span>';
            }

            $sub_array[] = '<button onclick="pasarProyectoaNuevo(' . $row['id_proyecto_gestionado'] . ')" class="btn btn-primary btn-sm py-0">Nuevo</button>';

            $data[] = $sub_array;
        }

        echo json_encode(array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ));
        break;

    case 'getProyectosRecurrentesSector':
        $datos = $proyecto->get_proyectos_recurrentes($_SESSION['sector_id']);
        $data = array();

        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = htmlspecialchars($row['client_rs'], ENT_QUOTES, 'UTF-8');
            $sub_array[] = '<span class="badge bg-light text-dark">' . htmlspecialchars($row['cat_nom'], ENT_QUOTES, 'UTF-8') . '</span>';
            $sub_array[] = '<span class="badge bg-light text-dark">' . $row['refProy'] . '</span>';
            $sub_array[] = '<span class="badge bg-primary">' . (int) $row['recurrencias_total'] . '</span>';
            $sub_array[] = '<span class="badge bg-success">' . (int) $row['recurrencias_utilizadas'] . '</span>';
            $data[] = $sub_array;
        }

        echo json_encode(array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ));
        break;

    case 'get_proyectos_caducados':
        $anios = (int) ($_POST['anios_caducados'] ?? 0);

        if ($anios < 1 || $anios > 10) {
            echo json_encode(["status" => "error", "msg" => "Cantidad de años inválida"]);
            break;
        }

        $datos = $proyecto->get_proyectos_caducados($anios);

        if (($_POST['accion'] ?? '') === 'contar') {
            $total = [];
            $con_documentos = [];
            $bloqueados = [];
            foreach ($datos as $row) {
                $total[$row['id']] = true;

                if ($row['recurrencias_en_curso'] > 0) {
                    $bloqueados[$row['id']] = true;
                    continue;
                }

                $existe_carpeta = !empty($row['carpeta_documentos_proy'])
                    && is_dir(BASE_PATH . "View/Home/Public/Uploads/Proyectos/" . $row['carpeta_documentos_proy']);
                $existe_zip = !empty($row['ruta_comprimido'])
                    && is_file(ZIP_PATH . basename($row['ruta_comprimido']));
                $existe_archivo = !empty($row['archivo'])
                    && is_file(BASE_PATH . "View/Home/Public/Uploads/Calidad/" . basename($row['archivo']));

                if (
                    $existe_carpeta || $existe_zip || $existe_archivo
                    || $row['tiene_captura'] || $row['desc_tiene_captura'] || $row['cant_hosts'] > 0
                ) {
                    $con_documentos[$row['id']] = true;
                }
            }
            echo json_encode([
                "status" => "ok",
                "proyectos" => count($total),
                "con_documentos" => count($con_documentos),
                "bloqueados" => count($bloqueados)
            ]);
            break;
        }

        $carpetas_eliminadas = 0;
        $zips_eliminados = 0;
        $archivos_eliminados = 0;
        $hosts_eliminados = 0;
        $id_purga = null;
        $cant_purgados = 0;
        $proyectos_procesados = [];
        $bloqueados = [];

        foreach ($datos as $row) {
            if ($row['recurrencias_en_curso'] > 0) {
                $bloqueados[$row['id']] = true;
                continue;
            }
            if (Validaciones::eliminar_carpeta_proyecto($row['carpeta_documentos_proy'])) {
                $carpetas_eliminadas++;
            }
            if (!empty($row['carpeta_documentos_proy']) && !is_dir(BASE_PATH . "View/Home/Public/Uploads/Proyectos/" . $row['carpeta_documentos_proy'])) {
                $proyecto->marcar_descripcion_eliminada($row['carpeta_documentos_proy']);
            }
            if (Validaciones::eliminar_zip($row['ruta_comprimido'])) {
                $zips_eliminados++;
            }
            if (!empty($row['ruta_comprimido']) && !is_file(ZIP_PATH . basename($row['ruta_comprimido']))) {
                $proyecto->limpiar_clave_comprimido($row['id'], $row['ruta_comprimido']);
            }
            if (!isset($proyectos_procesados[$row['id']])) {
                $hosts_eliminados += $proyecto->delete_hosts_x_proyecto_gestionado($row['id']);

                if (Validaciones::eliminar_archivo_calidad($row['archivo'])) {
                    $archivos_eliminados++;
                }

                $archivo_sigue = !empty($row['archivo'])
                    && is_file(BASE_PATH . "View/Home/Public/Uploads/Calidad/" . basename($row['archivo']));

                if (!$archivo_sigue) {
                    $proyecto->limpiar_archivo_y_captura_proyecto($row['id']);
                    $proyecto->limpiar_capturas_descripciones($row['id']);

                    if ($id_purga === null) {
                        $id_purga = $proyecto->insert_purga($_SESSION['usu_id'], $_SESSION['sector_id'], $anios, 27);
                    }
                    $proyecto->insert_proyecto_purgado($id_purga, $row['id'], [
                        "carpeta" => $row['carpeta_documentos_proy'] ?: null,
                        "zip"     => !empty($row['ruta_comprimido']) ? basename($row['ruta_comprimido']) : null,
                        "clave"   => !empty($row['clave_comprimido']) ? 'SI' : 'NO',
                        "archivo" => !empty($row['archivo']) ? 'SI' : 'NO',
                        "captura" => ($row['tiene_captura'] || $row['desc_tiene_captura']) ? 'SI' : 'NO',
                        "hosts"   => (int) $row['cant_hosts']
                    ]);
                    $audit->insert_audit_estados_proyecto($row['id'], 27, $_SESSION['usu_id'], $_SESSION['sector_id'], [
                        "id_purga" => $id_purga,
                        "anios_caducados" => $anios
                    ]);
                    $cant_purgados++;
                }
                if ($id_purga !== null) {
                    $proyecto->update_cant_purga($id_purga, $cant_purgados);
                }

                $proyectos_procesados[$row['id']] = true;
            }
        }

        echo json_encode([
            "status" => "ok",
            "proyectos" => count($proyectos_procesados),
            "carpetas_eliminadas" => $carpetas_eliminadas,
            "zips_eliminados" => $zips_eliminados,
            "hosts_eliminados" => $hosts_eliminados,
            "archivos_eliminados" => $archivos_eliminados,
            "bloqueados" => count($bloqueados),
            "purgados" => $cant_purgados
        ]);
        break;

    case 'get_purga':
        $datos = $proyecto->get_purga();
        $data = [];
        foreach ($datos as $row) {
            $sub_array = [];
            $sub_array[] = htmlspecialchars($row['usu_correo']);
            $sub_array[] = htmlspecialchars($row['sector_nombre']);
            $sub_array[] = '<span class="badge" style="background-color:' . $row['CatColor'] . '">' . $row['estados_nombre'] . '</span>';
            $sub_array[] = $row['anios'] . ' año(s)';
            $sub_array[] = $row['cant_proyectos'];
            $sub_array[] = date('d-m-Y H:i', strtotime($row['fecha']));
            $sub_array[] = '<span type="button" onclick="verAccion(' . (int) $row['id'] . ')" title="Ver proyectos"><i class="ri-send-plane-fill text-primary fs-16"></i></span>';
            $data[] = $sub_array;
        }
        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ]);
        break;

    case 'get_detalle_purga':
        $id_purga = (int) ($_POST['id_purga'] ?? 0);
        $datos = $proyecto->get_detalle_purga($id_purga);
        $data = [];
        foreach ($datos as $row) {
            $d = json_decode($row['detalle'] ?? '', true) ?: [];
            $sub_array = [];
            $sub_array[] = htmlspecialchars($row['titulo']);
            $sub_array[] = '<span class="text-break fs-11">' . htmlspecialchars($d['carpeta'] ?? '-') . '</span>';
            $sub_array[] = htmlspecialchars($d['zip'] ?? '-');
            $sub_array[] = $d['clave'] ?? '-';
            $sub_array[] = $d['archivo'] ?? '-';
            $sub_array[] = $d['captura'] ?? '-';
            $sub_array[] = $d['hosts'] ?? 0;
            $sub_array[] = '<a href="' . URL . 'View/Home/Gestion/Sectores/GestionarProy/?p=' . Openssl::set_ssl_encrypt($row['id_proyecto_cantidad_servicios']) . '&pg=' . Openssl::set_ssl_encrypt($row['id_proyecto_gestionado']) . '" target="_blank" rel="noopener noreferrer" title="Ver proyecto"><i class="ri-send-plane-fill text-primary fs-18"></i></a>';
            $data[] = $sub_array;
        }
        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ]);
        break;

    case 'grafico_get_total_servicios_comparativo':
        $anio = (int) date('Y');
        header('Content-Type: application/json');
        echo json_encode([
            'anio_actual'   => $anio,
            'anio_anterior' => $anio - 1,
            'datos'         => $proyecto->get_total_servicios_comparativo($anio, (int) $_SESSION['sector_id'])
        ]);
        break;

    default:
        break;
}
