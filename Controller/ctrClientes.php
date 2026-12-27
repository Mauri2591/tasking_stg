<?php
require_once __DIR__ . "/../Config/Conexion.php";
require_once __DIR__ . "/../Config/Config.php";
require_once __DIR__ . "/../Model/Clientes.php";
require_once __DIR__ . "/../Model/Clases/Headers.php";

Headers::validar_sesion();

$clientes = new Clientes();
switch ($_GET['cliente']) {
    case 'total':
        $datos = $clientes->get_clientes();
        $data = array();
        $badge = function ($texto, $ancho, $clase) {
    $texto = (string) $texto; // NULL pasa a ser texto vacío
    $corto = mb_strimwidth($texto, 0, $ancho, '...', 'UTF-8');
    $esc = fn($t) => htmlspecialchars($t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
    return '<span class="badge bg-light ' . $clase . '" data-placement="top" title="' . $esc($texto) . '">' . $esc($corto) . '</span>';
};
$azul = 'text-primary border border-primary';

foreach ($datos as $row) {
    $sub_array = array();
    $sub_array[] = $badge($row['client_rs'], 41, $azul);
    $sub_array[] = $badge($row['pais'], 41, $azul);
    $sub_array[] = $badge($row['client_cuit'], 41, 'text-dark');
    $sub_array[] = $badge($row['client_correo'], 10, 'text-dark');
    $sub_array[] = $badge($row['client_tel'], 15, 'text-dark');
    $sub_array[] = '<span onclick="altaProject(' . (int) $row['client_id'] . ')" type="button" data-placement="top" data-bs-toggle="modal" data-bs-target="#ModalAltaProject"><i class="ri-send-plane-fill text-primary fs-18"></i></span>';
    $sub_array[] = '<span onclick="editCliente(' . (int) $row['client_id'] . ')" type="button" data-placement="top" data-bs-toggle="modal" data-bs-target="#ModalUpdateCliente"><i class="ri-edit-2-fill text-secondary fs-18"></i></span>';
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

    case 'insert_cliente':
        header('Content-Type: application/json');

        $client_rs = trim($_POST['client_rs'] ?? '');

        // 1) Validar vacío
        if ($client_rs === '') {
            http_response_code(400);                       // el code VA antes del echo
            echo json_encode(["messaje" => "Campo vacio"]);
            exit();
        }

        // 2) Si ya existe -> error
        if ($clientes->getClientePorNombre($client_rs)) {
            http_response_code(400);
            echo json_encode(["messaje" => "El cliente ya existe"]);
            exit();
        }

        // 3) Insertar
        $clientes->insert_cliente($client_rs, $_POST['pais_id'], $_POST['client_cuit'], $_POST['client_correo'], $_POST['client_tel']);
        http_response_code(200);
        echo json_encode(["Success" => "OK"]);
        break;

    case 'get_paise_x_id':
        echo json_encode($clientes->get_paise_x_id($_POST['client_id']));
        break;

    case 'get_datos_cliente':
        echo json_encode($clientes->get_datos_cliente($_POST['client_id']));
        break;

    case 'get_paises':
        echo json_encode($clientes->get_paises());
        break;

    case 'update_datos_cliente':
        if (empty($_POST['client_rs'])) {
            http_response_code(400);
            echo json_encode(["messaje" => "Campo vacio"]);
            exit();
        } else {
            $clientes->update_datos_cliente($_POST['client_id'], $_POST['client_rs'], $_POST['pais_id'], $_POST['client_cuit'], $_POST['client_correo'], $_POST['client_tel']);
            http_response_code(200);
        }
        break;

    case 'get_sectores':
        $data = $clientes->get_sectores();
        $option = '';
        foreach ($data as $key => $val) {
            $option .= '<label> <input id="sector_id" type="checkbox" value="' . $val['sector_id'] . '">' . $val['sector_nombre'] . '</label>' . "<br>";
        }
        echo $option;
        break;

    default:
        # code...
        break;
}
