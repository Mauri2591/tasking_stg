<?php

class timesummary extends Conexion
{

    public function get_tareas($usu_id = null)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT
                    t.id,
                    t.fecha,
                    t.hora_desde,
                    t.hora_hasta,
                    CASE WHEN es_telecom = 'Telecom' THEN 'TELECOM' ELSE p.titulo END AS titulo_proyecto,
                    t.descripcion,
                    t.id_proyecto_gestionado,
                    t.id_producto,
                    tareas.id AS id_tarea,
                    tareas.nombre AS nombre_tarea,
                    t.id_pm_calidad,
                    tm_categoria.cat_nom AS producto,
                    t.es_telecom
                FROM timesummary_carga t
                LEFT JOIN proyecto_gestionado p ON t.id_proyecto_gestionado = p.id
                LEFT JOIN tm_categoria ON t.id_producto = tm_categoria.cat_id
                LEFT JOIN tareas ON t.id_tarea = tareas.id
                WHERE t.usu_id = :usu_id AND t.est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":usu_id", $usu_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function validarHora($hora)
    {
        return preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $hora);
    }

    public static function validarDatosVacios($datos)
    {
        foreach ($datos as $key => $val) {
            if (empty($val) && !in_array($key, ['proyecto', 'es_telecom'])) {
                return false;
            }
        }
        return true;
    }
    public static function validar_horas_minutos($hora_desde, $hora_hasta)
    {
        // Validar formato HH:MM
        if (!self::validarHora($hora_desde) || !self::validarHora($hora_hasta)) {
            return [
                "success" => false,
                "error" => "Formato no válido. Debe ser HH:MM"
            ];
        }

        // Convertir a timestamp
        $inicio = strtotime($hora_desde);
        $fin = strtotime($hora_hasta);

        if ($inicio >= $fin) {
            return [
                "success" => false,
                "error" => "La hora de inicio debe ser menor que la hora de finalización"
            ];
        }

        $diferencia_seg = $fin - $inicio;
        $horas = floor($diferencia_seg / 3600);
        $minutos = floor(($diferencia_seg % 3600) / 60);

        // Formatear salida tipo HH:MM
        $duracion = sprintf('%02d:%02d', $horas, $minutos);

        // Retornar validación exitosa y duración calculada
        return [
            "success" => true,
            "duracion" => $duracion
        ];
    }

    public function insert_tarea($usu_id, $id_proyecto_gestionado, $id_producto, $id_tarea, $es_telecom, $id_pm_calidad, $fecha, $hora_desde, $hora_hasta, $descripcion, $horas_consumidas)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO timesummary_carga
        (usu_id, id_proyecto_gestionado, id_producto,id_tarea, es_telecom, id_pm_calidad, fecha, hora_desde, hora_hasta, descripcion,horas_consumidas)
        VALUES (:usu_id, :id_proyecto_gestionado, :id_producto,:id_tarea, :es_telecom, :id_pm_calidad, :fecha, :hora_desde, :hora_hasta, :descripcion,:horas_consumidas)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":usu_id", $usu_id, PDO::PARAM_INT);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(":id_producto", $id_producto, PDO::PARAM_INT);
        $stmt->bindValue(":id_tarea", $id_tarea, PDO::PARAM_INT);
        $stmt->bindValue(":es_telecom", $es_telecom, PDO::PARAM_STR);
        $stmt->bindValue(":id_pm_calidad", $id_pm_calidad, PDO::PARAM_INT);
        $stmt->bindValue(":fecha", trim($fecha), PDO::PARAM_STR);
        $stmt->bindValue(":hora_desde", trim($hora_desde), PDO::PARAM_STR);
        $stmt->bindValue(":hora_hasta", trim($hora_hasta), PDO::PARAM_STR);
        $stmt->bindValue(":descripcion", trim($descripcion), PDO::PARAM_STR);
        $stmt->bindValue(":horas_consumidas", $horas_consumidas, PDO::PARAM_STR);
        $stmt->execute();
    }

       public function delete_tarea($id)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE timesummary_carga SET est = 0 WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function es_carga_del_usuario($id, $usu_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT COUNT(*) FROM timesummary_carga WHERE id = :id AND usu_id = :usu_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", (int) $id, PDO::PARAM_INT);
        $stmt->bindValue(":usu_id", (int) $usu_id, PDO::PARAM_INT);
        $stmt->execute();
        return (bool) $stmt->fetchColumn();
    }

    public function delete_tareas_por_ids($usu_id, array $ids)
    {
        $conn = parent::get_conexion();
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "UPDATE timesummary_carga SET est = 0 WHERE usu_id = ? AND est = 1 AND id IN ($placeholders)";
        $stmt = $conn->prepare($sql);
        $stmt->execute(array_merge([(int) $usu_id], $ids));
        return $stmt->rowCount();
    }

    public function get_fecha_carga($id)
    {
        $conn = parent::get_conexion();
        $stmt = $conn->prepare("SELECT fecha FROM timesummary_carga WHERE id = :id");
        $stmt->bindValue(":id", (int) $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    public function updateTarea($id, $hora_desde, $hora_hasta, $id_tarea, $descripcion)
    {
        $conn = parent::get_conexion();

        $validacion = self::validar_horas_minutos(substr($hora_desde, 0, 5), substr($hora_hasta, 0, 5));
        if (!$validacion['success']) {
            error_log("updateTarea rechazado (id={$id}): " . $validacion['error']);
            return false;
        }
        $horasConsumidas = $validacion['duracion'];

        $sql = "UPDATE timesummary_carga 
        SET hora_desde = :hora_desde, 
            hora_hasta = :hora_hasta, 
            id_tarea = :id_tarea,
            descripcion = :descripcion,
            horas_consumidas = :horas_consumidas
        WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", (int)$id, PDO::PARAM_INT);
        $stmt->bindValue(":hora_desde", $hora_desde, PDO::PARAM_STR);
        $stmt->bindValue(":hora_hasta", $hora_hasta, PDO::PARAM_STR);
        $stmt->bindValue(":id_tarea", $id_tarea, PDO::PARAM_STR);
        $stmt->bindValue(":descripcion", $descripcion, PDO::PARAM_STR);
        $stmt->bindValue(":horas_consumidas", $horasConsumidas, PDO::PARAM_STR);
        try {
            $stmt->execute();
            return true; // 0 filas afectadas = sin cambios, no es un error
        } catch (PDOException $e) {
            error_log("Error en updateTarea: " . $e->getMessage());
            return false;
        }
    }

    public function getDatosTelecom()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT client_id, client_rs FROM clientes WHERE clientes.client_id=209";
        $stmt = $conn->prepare($sql);
        try {
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en updateTarea: ");
            return false;
        }
    }

    public function get_titulos_proyectos($usu_asignado)
    {
        $conn = parent::get_conexion();
        $conn->exec("SET lc_time_names = 'es_ES'");

        $estados = [1, 2, 3, 4, 14, 25, 26];

        $placeholders = implode(',', array_fill(0, count($estados), '?'));
        $params = array_merge([$usu_asignado], $estados);

        $sql = "SELECT 
    tse.id AS id_timesummary_estados,
    pg.id AS id_proyecto_gestionado,
    CONCAT(
    COALESCE(DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y'), 'N/A'),
    ' / ',
    COALESCE(DATE_FORMAT(pg.fech_fin, '%d-%m-%Y'), 'N/A')
) AS periodo,
    pg.titulo,
    tm_categoria.cat_nom AS producto,
    IFNULL(dim.total_hs_dimensionadas, 0) AS hs_dimensionadas,
CASE 
    WHEN proyecto_recurrencia.id IS NOT NULL THEN
        CONCAT(
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = proyecto_recurrencia.id_proyecto_cantidad_servicios
               AND prx.est = 1 
               AND prx.id <= proyecto_recurrencia.id),
            '/',
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = proyecto_recurrencia.id_proyecto_cantidad_servicios
               AND prx.est = 1)
        )
    ELSE NULL
END AS posicion_recurrencia,
    -- horas_consumidas (solo las que el usuario actual cargó)
    IFNULL((
        SELECT TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(tc1.horas_consumidas))), '%H:%i')
        FROM timesummary_carga tc1
        WHERE tc1.id_proyecto_gestionado = pg.id
          AND tc1.usu_id = tse.usuario_asignado
          AND tc1.est = 1
    ), '') AS horas_consumidas,

    -- horas_total (suma general según grupo PM o no PM)
    CASE 
        WHEN tse.id_pm_calidad IS NOT NULL THEN 
            IFNULL((
                SELECT TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(tc2.horas_consumidas))), '%H:%i')
                FROM timesummary_carga tc2
                WHERE tc2.id_proyecto_gestionado = pg.id
                  AND tc2.est = 1
                  AND tc2.id_pm_calidad = tse.id_pm_calidad
            ), '')
        ELSE
            IFNULL((
                SELECT TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(tc3.horas_consumidas))), '%H:%i')
                FROM timesummary_carga tc3
                WHERE tc3.id_proyecto_gestionado = pg.id
                  AND tc3.est = 1
                  AND (tc3.id_pm_calidad IS NULL OR tc3.id_pm_calidad = 0)
            ), '')
    END AS horas_total,

    -- comparacion_horas (solo contra el grupo del usuario)
    IF(
        (
            SELECT SUM(TIME_TO_SEC(tc4.horas_consumidas))
            FROM timesummary_carga tc4
            WHERE tc4.id_proyecto_gestionado = pg.id
              AND tc4.est = 1
              AND (
                   (tse.id_pm_calidad IS NOT NULL AND tc4.id_pm_calidad = tse.id_pm_calidad)
                OR (tse.id_pm_calidad IS NULL AND (tc4.id_pm_calidad IS NULL OR tc4.id_pm_calidad = 0))
              )
        ) > (IFNULL(dim.total_hs_dimensionadas,0) * 3600),
        'HORAS_TOTAL_MAYOR_QUE_DIM',
        'HORAS_TOTAL_MENOR_QUE_DIM'
    ) AS comparacion_horas,

    tse.est,
    tse.id_pm_calidad,
    CASE WHEN tse.id_pm_calidad IS NOT NULL THEN 'SI' ELSE 'NO' END AS es_pm

    FROM proyecto_gestionado pg
    LEFT JOIN tm_estados e 
        ON pg.estados_id = e.estados_id
        LEFT JOIN proyecto_recurrencia ON pg.id=proyecto_recurrencia.id_proyecto_gestionado
    LEFT JOIN tm_categoria 
        ON pg.cat_id = tm_categoria.cat_id
    INNER JOIN timesummary_estados tse 
        ON pg.id = tse.id_proyecto_gestionado
    AND tse.usuario_asignado = ?
    AND tse.est = 1
    LEFT JOIN (
        SELECT 
            id_proyecto_gestionado,
            SUM(hs_dimensionadas) AS total_hs_dimensionadas
        FROM dimensionamiento
        GROUP BY id_proyecto_gestionado
    ) AS dim 
        ON dim.id_proyecto_gestionado = pg.id
    WHERE e.estados_id IN ($placeholders)
    GROUP BY 
        tse.id, pg.id, pg.titulo, tm_categoria.cat_nom, dim.total_hs_dimensionadas, tse.est, tse.id_pm_calidad
    ORDER BY pg.titulo";
        $stmt = $conn->prepare($sql);
        $params = array_merge([$usu_asignado], $estados);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_titulos_proyectos_total($usu_asignado, $mostrar_historico = 0)
    {
        $conexion = parent::get_conexion();
        $conexion->exec("SET lc_time_names = 'es_ES'");
        $sql = "SELECT 
        tse.id AS id_timesummary_estados,
        tse.id_pm_calidad,
        pg.id AS id_proyecto_gestionado,
        pg.titulo,
        c.client_rs AS cliente,
        pg.refProy AS referencia,
        tm_categoria.cat_nom AS producto,
        IFNULL(dim.total_hs_dimensionadas, 0) AS hs_dimensionadas,
        tse.est,
        CASE 
    WHEN proyecto_recurrencia.id IS NOT NULL THEN
        CONCAT(
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = proyecto_recurrencia.id_proyecto_cantidad_servicios
               AND prx.est = 1 
               AND prx.id <= proyecto_recurrencia.id),
            '/',
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = proyecto_recurrencia.id_proyecto_cantidad_servicios
               AND prx.est = 1)
        )
    ELSE NULL
END AS recurrencia,
       CONCAT(
    'Desde ',
    COALESCE(DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y'), 'NO POSEE'),
    '<br>Hasta ',
    COALESCE(DATE_FORMAT(pg.fech_fin, '%d-%m-%Y'), 'NO POSEE')
) AS inicio_fin,
        CASE 
            WHEN tse.id_pm_calidad IS NOT NULL THEN 'SI'
            ELSE 'NO'
        END AS es_pm
    FROM proyecto_gestionado pg

    LEFT JOIN tm_estados e 
        ON pg.estados_id = e.estados_id

    LEFT JOIN tm_categoria 
        ON pg.cat_id = tm_categoria.cat_id

    INNER JOIN timesummary_estados tse 
        ON pg.id = tse.id_proyecto_gestionado
        AND tse.usuario_asignado = :usuario_asignado

    LEFT JOIN proyecto_cantidad_servicios pcs
        ON pcs.id = pg.id_proyecto_cantidad_servicios

    LEFT JOIN proyectos p
        ON p.proy_id = pcs.proy_id

    LEFT JOIN clientes c
        ON c.client_id = p.client_id

    LEFT JOIN (
        SELECT id_proyecto_gestionado, SUM(hs_dimensionadas) AS total_hs_dimensionadas
        FROM dimensionamiento
        GROUP BY id_proyecto_gestionado
    ) AS dim 
        ON dim.id_proyecto_gestionado = pg.id
	LEFT JOIN proyecto_recurrencia ON proyecto_recurrencia.id_proyecto_gestionado=pg.id
    WHERE e.estados_id IN (1,2,3,4,14)";

        // solo mostrar activos si NO está marcado el checkbox
        if (!$mostrar_historico) {
            $sql .= " AND tse.est = 1";
        }

        $sql .= " ORDER BY tse.est DESC, id_proyecto_gestionado ASC";

        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':usuario_asignado', $usu_asignado, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function get_estado_tarea($id_timesummary_estados)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT timesummary_estados.est AS estado FROM timesummary_estados WHERE 
        timesummary_estados.id=:id_timesummary_estados";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_timesummary_estados", $id_timesummary_estados, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function get_titulos_proyectos_like($usu_asignado, $titulo)
    {
        $conn = parent::get_conexion();
        $conn->exec("SET lc_time_names = 'es_ES'");

        $sql = "SELECT 
        tse.id AS id_timesummary_estados,
        pg.id AS id_proyecto_gestionado,
        CONCAT(
    COALESCE(DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y'), 'N/A'),
    ' / ',
    COALESCE(DATE_FORMAT(pg.fech_fin, '%d-%m-%Y'), 'N/A')
) AS periodo,
        pg.titulo,
        tm_categoria.cat_nom AS producto,
        IFNULL(dim.total_hs_dimensionadas, 0) AS hs_dimensionadas,
        CASE 
    WHEN proyecto_recurrencia.id IS NOT NULL THEN
        CONCAT(
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = proyecto_recurrencia.id_proyecto_cantidad_servicios
               AND prx.est = 1 
               AND prx.id <= proyecto_recurrencia.id),
            '/',
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = proyecto_recurrencia.id_proyecto_cantidad_servicios
               AND prx.est = 1)
        )
    ELSE NULL
END AS posicion_recurrencia,
        -- MIS HORAS
        IFNULL((
            SELECT TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(tc1.horas_consumidas))), '%H:%i')
            FROM timesummary_carga tc1
            WHERE tc1.id_proyecto_gestionado = pg.id
              AND tc1.usu_id = tse.usuario_asignado
              AND tc1.est = 1
        ), '') AS mis_horas,

        -- HORAS TOTAL
        CASE 
            WHEN tse.id_pm_calidad IS NOT NULL THEN 
                IFNULL((
                    SELECT TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(tc2.horas_consumidas))), '%H:%i')
                    FROM timesummary_carga tc2
                    WHERE tc2.id_proyecto_gestionado = pg.id
                      AND tc2.est = 1
                      AND tc2.id_pm_calidad = tse.id_pm_calidad
                ), '')
            ELSE
                IFNULL((
                    SELECT TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(tc3.horas_consumidas))), '%H:%i')
                    FROM timesummary_carga tc3
                    WHERE tc3.id_proyecto_gestionado = pg.id
                      AND tc3.est = 1
                      AND (tc3.id_pm_calidad IS NULL OR tc3.id_pm_calidad = 0)
                ), '')
        END AS horas_total,

        tse.est,
        tse.id_pm_calidad

    FROM proyecto_gestionado pg

    LEFT JOIN tm_estados e 
        ON pg.estados_id = e.estados_id

    LEFT JOIN proyecto_recurrencia 
        ON pg.id = proyecto_recurrencia.id_proyecto_gestionado

    LEFT JOIN tm_categoria 
        ON pg.cat_id = tm_categoria.cat_id

    INNER JOIN timesummary_estados tse 
        ON pg.id = tse.id_proyecto_gestionado
        AND tse.usuario_asignado = ?
        AND tse.est = 1

    LEFT JOIN (
        SELECT 
            id_proyecto_gestionado,
            SUM(hs_dimensionadas) AS total_hs_dimensionadas
        FROM dimensionamiento
        GROUP BY id_proyecto_gestionado
    ) AS dim 
        ON dim.id_proyecto_gestionado = pg.id

    WHERE 
        e.estados_id IN (1,2,3,4,14, 25, 26)
        AND pg.titulo LIKE CONCAT('%', ?, '%')

    GROUP BY 
        tse.id, 
        pg.id, 
        pg.titulo, 
        tm_categoria.cat_nom, 
        dim.total_hs_dimensionadas, 
        tse.est, 
        tse.id_pm_calidad

    ORDER BY pg.titulo";

        // 🔥 ORDEN IMPORTANTE
        $params = [$usu_asignado, $titulo];

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_validar_si_hay_tareas_activas($usu_asignado)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT COUNT(*) AS total
        FROM timesummary_estados
        WHERE usuario_asignado = :usuario_asignado AND est = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":usuario_asignado", $usu_asignado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function get_producto_proyectos($sector_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT *
            FROM tm_categoria
            WHERE (sector_id = :sector_id AND est = 1)
            OR cat_id = 26";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_producto_proyectos_total()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT *
            FROM tm_categoria
            WHERE est = 1
            OR cat_id = 26";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_cat_id_by_proyecto_gestionado($id)
    {
        $conn = parent::get_conexion();
        $conn->exec("SET lc_time_names = 'es_ES'");
        $sql = "SELECT 
                proyecto_gestionado.cat_id,
                proyecto_gestionado.refProy AS referencia,
                DATE_FORMAT(proyecto_gestionado.fech_inicio, '%d-%m-%Y') AS fecha_inicio,
                DATE_FORMAT(proyecto_gestionado.fech_fin, '%d-%m-%Y') AS fecha_fin,
                dimensionamiento.hs_dimensionadas AS dimensionamiento,
                CONCAT(
                COALESCE(DATE_FORMAT(proyecto_gestionado.fech_inicio, '%d-%m-%Y'), 'N/A'),
                ' hasta ',
                COALESCE(DATE_FORMAT(proyecto_gestionado.fech_fin, '%d-%m-%Y'), 'N/A')
            ) AS periodo
            FROM proyecto_gestionado
            LEFT JOIN dimensionamiento 
                ON dimensionamiento.id_proyecto_gestionado = proyecto_gestionado.id
            WHERE proyecto_gestionado.id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cambiar_estado_tarea($id_timesummary_estados, $est, $usuario_asignado)
    {
        try {
            $conexion = parent::get_conexion();
            $query = "UPDATE timesummary_estados 
                  SET est = :est 
                  WHERE id = :id_timesummary_estados 
                  AND usuario_asignado = :usuario_asignado";

            $stmt = $conexion->prepare($query);
            $stmt->bindParam(':est', $est, PDO::PARAM_INT);
            $stmt->bindParam(':id_timesummary_estados', $id_timesummary_estados, PDO::PARAM_INT);
            $stmt->bindParam(':usuario_asignado', $usuario_asignado, PDO::PARAM_INT);
            $stmt->execute();

            //  Validación: asegura que solo actualice la tarea del usuario actual
            if ($stmt->rowCount() === 0) {
                throw new Exception("No se encontró una tarea asociada al usuario actual.");
            }

            return true;
        } catch (PDOException $e) {
            throw new PDOException();
        }
    }

    public function existe_solapamiento($usu_id, $fecha, $hora_desde, $hora_hasta, $excluir_id = 0)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT COUNT(*) FROM timesummary_carga
            WHERE usu_id = :usu_id
              AND fecha = :fecha
              AND est = 1
              AND hora_desde < :hora_hasta
              AND hora_hasta > :hora_desde
              AND id != :excluir_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":usu_id", (int) $usu_id, PDO::PARAM_INT);
        $stmt->bindValue(":fecha", $fecha, PDO::PARAM_STR);
        $stmt->bindValue(":hora_desde", $hora_desde, PDO::PARAM_STR);
        $stmt->bindValue(":hora_hasta", $hora_hasta, PDO::PARAM_STR);
        $stmt->bindValue(":excluir_id", (int) $excluir_id, PDO::PARAM_INT);
        $stmt->execute();
        return (bool) $stmt->fetchColumn();
    }
    public function get_tareas_total()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT id,nombre,definicion FROM tareas";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_tareas_x_id($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT timesummary_carga.id_tarea FROM timesummary_carga WHERE id=:id AND timesummary_carga.est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_sectores()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT sector_id, sector_nombre FROM sectores WHERE est=1 AND sector_id NOT IN (5,9)";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_usuarios_todos_los_sectores()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT usu_id, usu_nom, usu_ape, usu_correo, sectores.sector_id, sectores.sector_nombre FROM tm_usuario INNER JOIN sectores ON tm_usuario.sector_id=sectores.sector_id WHERE tm_usuario.est=1";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_usuarios_por_sector($sector_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    usu_id,
    CONCAT(UPPER(LEFT(usu_nom,1)), LOWER(SUBSTRING(usu_nom,2))) AS usu_nom,
    CONCAT(UPPER(LEFT(usu_ape,1)), LOWER(SUBSTRING(usu_ape,2))) AS usu_ape,
    LOWER(usu_correo) AS usu_correo
        FROM tm_usuario 
        WHERE est = 1 
        AND sector_id = ? 
        AND usu_id NOT IN (82,102,103,104,105,110,112, 127)"; //que no traiga al usuario dev ni Zettler, ni Ari ni testMauricio, pruebaDeliveryLider
        $stmt = $conn->prepare($sql);
        $stmt->execute([$sector_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_tareas_x_usuario($usu_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    tm_categoria.cat_nom AS producto,
    tareas.nombre AS tarea,
    timesummary_carga.fecha,
    TIME_FORMAT(timesummary_carga.hora_desde, '%H:%i') AS hora_desde,
    TIME_FORMAT(timesummary_carga.hora_hasta, '%H:%i') AS hora_hasta,
    TIME_FORMAT(
        TIMEDIFF(timesummary_carga.hora_hasta, timesummary_carga.hora_desde),
        '%H:%i'
    ) AS horas_consumidas,
    ROUND(
        TIME_TO_SEC(TIMEDIFF(timesummary_carga.hora_hasta, timesummary_carga.hora_desde)) / 3600,
        2
    ) AS horas_decimal,
    timesummary_carga.descripcion,
    timesummary_carga.fech_crea AS fecha_carga,

    CASE 
        WHEN timesummary_carga.es_telecom = 'Telecom' THEN 'TELECOM'
        ELSE COALESCE(clientes.client_rs, 'Sin cliente')
    END AS cliente,

    proyecto_gestionado.refProy AS referencia,
    tm_usuario.usu_nom,
    tm_usuario.usu_ape

FROM timesummary_carga
INNER JOIN tm_usuario 
    ON timesummary_carga.usu_id = tm_usuario.usu_id
LEFT JOIN tm_categoria 
    ON timesummary_carga.id_producto = tm_categoria.cat_id
LEFT JOIN tareas 
    ON timesummary_carga.id_tarea = tareas.id
LEFT JOIN proyecto_gestionado 
    ON timesummary_carga.id_proyecto_gestionado = proyecto_gestionado.id
LEFT JOIN proyecto_cantidad_servicios 
    ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id
LEFT JOIN proyectos 
    ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id
LEFT JOIN clientes 
    ON proyectos.client_id = clientes.client_id

WHERE timesummary_carga.usu_id = :usu_id AND timesummary_carga.est=1
ORDER BY timesummary_carga.fecha DESC, timesummary_carga.hora_desde DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":usu_id", $usu_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_tareas_x_usuario_x_usu_id($usu_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
            tm_categoria.cat_nom AS producto,
            tareas.nombre AS tarea,
            timesummary_carga.fecha,
            TIME_FORMAT(timesummary_carga.hora_desde, '%H:%i') AS hora_desde,
            TIME_FORMAT(timesummary_carga.hora_hasta, '%H:%i') AS hora_hasta,
            TIME_FORMAT(
                TIMEDIFF(timesummary_carga.hora_hasta, timesummary_carga.hora_desde),
                '%H:%i'
            ) AS horas_consumidas,
            timesummary_carga.descripcion,
            timesummary_carga.fech_crea AS fecha_carga,

            CASE 
                WHEN timesummary_carga.es_telecom = 'Telecom'
                    THEN 'TELECOM'
                ELSE clientes.client_rs
            END AS cliente,

            proyecto_gestionado.refProy AS referencia,
            tm_usuario.usu_nom,
            tm_usuario.usu_ape

        FROM timesummary_carga

        INNER JOIN tm_usuario 
            ON timesummary_carga.usu_id = tm_usuario.usu_id

        LEFT JOIN tm_categoria 
            ON timesummary_carga.id_producto = tm_categoria.cat_id

        LEFT JOIN tareas 
            ON timesummary_carga.id_tarea = tareas.id

        LEFT JOIN proyecto_gestionado 
            ON timesummary_carga.id_proyecto_gestionado = proyecto_gestionado.id

        LEFT JOIN proyecto_cantidad_servicios 
            ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id

        LEFT JOIN proyectos 
            ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id

        LEFT JOIN clientes 
            ON proyectos.client_id = clientes.client_id

        WHERE timesummary_carga.usu_id = :usu_id AND timesummary_carga.est=1

        ORDER BY timesummary_carga.fecha DESC, timesummary_carga.hora_desde DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":usu_id", $usu_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getNombreCliente($client_rs)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT clientes.client_id AS cliente_id, clientes.client_rs, 
    IF(clientes.est=1,'ACTIVO','INACTIVO') AS estado 
    FROM clientes 
    WHERE clientes.client_rs LIKE :client_rs";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":client_rs", "%$client_rs%", PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDatosReporteSinFiltro($sector_id = null)
    {
        $conn = parent::get_conexion();
        $whereSector = $sector_id ? "AND proyecto_gestionado.sector_id IN (:sector_id, 5)" : "";
        $sql = "SELECT
            clientes.client_id,
            clientes.client_rs,
            clientes.client_cuit AS cuit,
            COUNT(DISTINCT proyecto_gestionado.id) AS proyectos_gestionados,
            COUNT(DISTINCT proyecto_cantidad_servicios.id) AS total_proyectos_cantidad_servicios,
            proyecto_gestionado.fech_inicio,
            proyecto_gestionado.fech_fin,
            proyecto_gestionado.refProy,
            proyecto_gestionado.titulo,
            dimensionamiento.hs_dimensionadas AS dimensionamiento,
            CASE 
                WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) >= dimensionamiento.hs_dimensionadas
                THEN ''
                ELSE CONCAT(
                    LPAD(FLOOR(ROUND((
                        dimensionamiento.hs_dimensionadas - 
                        (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                    ), 2)), 2, '0'), ':',
                    LPAD(ROUND((ROUND((
                        dimensionamiento.hs_dimensionadas - 
                        (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                    ), 2) - FLOOR(ROUND((
                        dimensionamiento.hs_dimensionadas - 
                        (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                    ), 2))) * 60), 2, '0')
                )
            END AS hs_restante,
            CASE 
                WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) > dimensionamiento.hs_dimensionadas
                THEN CONCAT(
                    LPAD(FLOOR(ROUND((
                        (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                    ), 2)), 2, '0'), ':',
                    LPAD(ROUND((ROUND((
                        (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                    ), 2) - FLOOR(ROUND((
                        (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                    ), 2))) * 60), 2, '0')
                )
                ELSE NULL
            END AS hs_resto,
            GROUP_CONCAT(
                DISTINCT CASE WHEN horas_usuarios.es_pm = 1 THEN
                    CONCAT(horas_usuarios.usu_nom, ' ', TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i'))
                END SEPARATOR ', '
            ) AS usuario_pm_calidad,
            TIME_FORMAT(
                SEC_TO_TIME(SUM(CASE WHEN horas_usuarios.es_pm = 1 THEN horas_usuarios.total_segundos ELSE 0 END)),
                '%H:%i'
            ) AS horas_pm,
            TIME_FORMAT(
                SEC_TO_TIME(SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END)),
                '%H:%i'
            ) AS horas_consumidas_total,
            GROUP_CONCAT(
                DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN
                    CONCAT(horas_usuarios.usu_nom, ' ', TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i'))
                END SEPARATOR ', '
            ) AS horas_consumidas_por_usuario,
            GROUP_CONCAT(DISTINCT tm_usuario.usu_nom SEPARATOR ', ') AS usuarios_asignados,
            tm_categoria.cat_nom AS producto,
            sectores.sector_nombre AS sector,
            MAX(proyecto_gestionado.recurrencia) AS recurrencia,
            MAX(tm_estados.estados_nombre) AS estado,
            proyectos.cantidad_servicios
        FROM proyectos
        INNER JOIN clientes ON proyectos.client_id = clientes.client_id
        LEFT JOIN proyecto_cantidad_servicios ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id
        LEFT JOIN proyecto_gestionado ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id
        LEFT JOIN tm_categoria ON proyecto_gestionado.cat_id = tm_categoria.cat_id
        LEFT JOIN sectores ON sectores.sector_id = proyecto_gestionado.sector_id
        LEFT JOIN dimensionamiento ON proyecto_gestionado.id = dimensionamiento.id_proyecto_gestionado
        LEFT JOIN usuario_proyecto ON proyecto_gestionado.id = usuario_proyecto.id_proyecto_gestionado
        LEFT JOIN tm_usuario ON tm_usuario.usu_id = usuario_proyecto.usu_asignado
        LEFT JOIN pm_calidad ON pm_calidad.id_proyecto_gestionado = proyecto_gestionado.id
        LEFT JOIN (
            SELECT 
                tc.id_proyecto_gestionado,
                tc.usu_id,
                tm_usuario.usu_nom,
                SUM(TIME_TO_SEC(tc.horas_consumidas)) AS total_segundos,
                MAX(CASE WHEN tc.id_pm_calidad IS NOT NULL AND tc.id_pm_calidad != 0 THEN 1 ELSE 0 END) AS es_pm
            FROM timesummary_carga tc
            INNER JOIN tm_usuario ON tm_usuario.usu_id = tc.usu_id AND tc.est = 1
            GROUP BY tc.id_proyecto_gestionado, tc.usu_id, tm_usuario.usu_nom
        ) AS horas_usuarios ON horas_usuarios.id_proyecto_gestionado = proyecto_gestionado.id
        LEFT JOIN tm_estados ON proyecto_gestionado.estados_id = tm_estados.estados_id
        WHERE proyecto_gestionado.estados_id IN (1,2,3,4,14,15)
        $whereSector
        GROUP BY 
            clientes.client_id,
            clientes.client_rs,
            tm_categoria.cat_nom,
            sectores.sector_nombre,
            proyecto_gestionado.fech_inicio,
            proyecto_gestionado.fech_fin,
            dimensionamiento.hs_dimensionadas
        ORDER BY clientes.client_rs";
        $stmt = $conn->prepare($sql);
        if ($sector_id) {
            $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDatosReporteConFiltroFechas($fecha_desde, $fecha_hasta, $sector_id = null)
    {
        $conn = parent::get_conexion();
        $whereSector = $sector_id ? "AND proyecto_gestionado.sector_id IN (:sector_id, 5)" : "";
        $sql = "SELECT
        clientes.client_id,
        clientes.client_rs,
        clientes.client_cuit AS cuit,
        COUNT(DISTINCT proyecto_gestionado.id) AS proyectos_gestionados,
        COUNT(DISTINCT proyecto_cantidad_servicios.id) AS total_proyectos_cantidad_servicios,
        proyecto_gestionado.fech_inicio,
        proyecto_gestionado.fech_fin,
        proyecto_gestionado.refProy,
        proyecto_gestionado.titulo,
        dimensionamiento.hs_dimensionadas AS dimensionamiento,
        CASE
            WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) >= dimensionamiento.hs_dimensionadas
            THEN ''
            ELSE CONCAT(
                LPAD(FLOOR(ROUND((
                    dimensionamiento.hs_dimensionadas - (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                ), 2)), 2, '0'), ':',
                LPAD(ROUND((ROUND((
                    dimensionamiento.hs_dimensionadas - (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                ), 2) - FLOOR(ROUND((
                    dimensionamiento.hs_dimensionadas - (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                ), 2))) * 60), 2, '0')
            )
        END AS hs_restante,
        CASE
            WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) > dimensionamiento.hs_dimensionadas
            THEN CONCAT(
                LPAD(FLOOR(ROUND((
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                ), 2)), 2, '0'), ':',
                LPAD(ROUND((ROUND((
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                ), 2) - FLOOR(ROUND((
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                ), 2))) * 60), 2, '0')
            )
            ELSE NULL
        END AS hs_resto,
        
        GROUP_CONCAT(
            DISTINCT CASE WHEN horas_usuarios.id_pm_calidad = pm_calidad.id THEN
                CONCAT(horas_usuarios.usu_nom, ' ', TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i'))
            END SEPARATOR ', '
        ) AS usuario_pm_calidad,

        TIME_FORMAT(
            SEC_TO_TIME(SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad = pm_calidad.id THEN horas_usuarios.total_segundos ELSE 0 END)),
            '%H:%i'
        ) AS horas_pm,
        TIME_FORMAT(
            SEC_TO_TIME(SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END)),
            '%H:%i'
        ) AS horas_consumidas_total,
        GROUP_CONCAT(
            DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN
                CONCAT(horas_usuarios.usu_nom, ' ',
                    TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i')
                )
            END SEPARATOR ', '
        ) AS horas_consumidas_por_usuario,
        GROUP_CONCAT(DISTINCT tm_usuario.usu_nom SEPARATOR ', ') AS usuarios_asignados,
        tm_categoria.cat_nom AS producto,
        sectores.sector_nombre AS sector,
        MAX(proyecto_gestionado.recurrencia) AS recurrencia,
        MAX(tm_estados.estados_nombre) AS estado,
        proyectos.cantidad_servicios
        FROM proyectos
        INNER JOIN clientes ON proyectos.client_id = clientes.client_id
        LEFT JOIN proyecto_cantidad_servicios ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id
        LEFT JOIN proyecto_gestionado ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id
        LEFT JOIN tm_categoria ON proyecto_gestionado.cat_id = tm_categoria.cat_id
        LEFT JOIN sectores ON sectores.sector_id = proyecto_gestionado.sector_id
        LEFT JOIN dimensionamiento ON proyecto_gestionado.id = dimensionamiento.id_proyecto_gestionado
        LEFT JOIN usuario_proyecto ON proyecto_gestionado.id = usuario_proyecto.id_proyecto_gestionado
        LEFT JOIN tm_usuario ON tm_usuario.usu_id = usuario_proyecto.usu_asignado
        LEFT JOIN pm_calidad ON pm_calidad.id_proyecto_gestionado = proyecto_gestionado.id
        LEFT JOIN tm_usuario AS tm_usuario_pm ON tm_usuario_pm.usu_id = pm_calidad.usu_crea
        INNER JOIN (
            SELECT
                tc.id_proyecto_gestionado,
                tc.usu_id,
                tc.id_pm_calidad,
                tm_usuario.usu_nom,
                SUM(TIME_TO_SEC(tc.horas_consumidas)) AS total_segundos
            FROM timesummary_carga tc
            INNER JOIN tm_usuario ON tm_usuario.usu_id = tc.usu_id AND tc.est = 1
            -- WHERE proyecto_gestionado.fech_inicio BETWEEN :fecha_desde AND :fecha_hasta
            GROUP BY tc.id_proyecto_gestionado, tc.usu_id, tc.id_pm_calidad, tm_usuario.usu_nom
            ) AS horas_usuarios ON horas_usuarios.id_proyecto_gestionado = proyecto_gestionado.id
            LEFT JOIN tm_estados ON proyecto_gestionado.estados_id = tm_estados.estados_id
            WHERE proyecto_gestionado.estados_id IN (1,2,3,4,14,15)
            AND proyecto_gestionado.fech_inicio BETWEEN :fecha_desde AND :fecha_hasta
            $whereSector
            $whereSector
            GROUP BY
            clientes.client_id,
            clientes.client_rs,
            tm_categoria.cat_nom,
            sectores.sector_nombre,
            proyecto_gestionado.fech_inicio,
            proyecto_gestionado.fech_fin,
            dimensionamiento.hs_dimensionadas
        ORDER BY clientes.client_rs";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":fecha_desde", $fecha_desde, PDO::PARAM_STR);
        $stmt->bindValue(":fecha_hasta", $fecha_hasta, PDO::PARAM_STR);
        if ($sector_id) {
            $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDatosReporteConFiltroPoriDCliente($client_id, $sector_id = null)
    {
        $conn = parent::get_conexion();
        $whereSector = $sector_id ? "AND proyecto_gestionado.sector_id IN (:sector_id, 5)" : "";
        $sql = "SELECT
        clientes.client_id,
        clientes.client_rs,
        clientes.client_cuit AS cuit,
        COUNT(DISTINCT proyecto_gestionado.id) AS proyectos_gestionados,
        COUNT(DISTINCT proyecto_cantidad_servicios.id) AS total_proyectos_cantidad_servicios,
        proyecto_gestionado.fech_inicio,
        proyecto_gestionado.fech_fin,
        proyecto_gestionado.refProy,
        proyecto_gestionado.titulo,
        dimensionamiento.hs_dimensionadas AS dimensionamiento,
        CASE 
            WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) >= dimensionamiento.hs_dimensionadas
            THEN ''
            ELSE CONCAT(
                LPAD(FLOOR(ROUND((
                    dimensionamiento.hs_dimensionadas - 
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                ), 2)), 2, '0'), ':',
                LPAD(ROUND((ROUND((
                    dimensionamiento.hs_dimensionadas - 
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                ), 2) - FLOOR(ROUND((
                    dimensionamiento.hs_dimensionadas - 
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                ), 2))) * 60), 2, '0')
            )
        END AS hs_restante,
        CASE 
            WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) > dimensionamiento.hs_dimensionadas
            THEN CONCAT(
                LPAD(FLOOR(ROUND((
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                ), 2)), 2, '0'), ':',
                LPAD(ROUND((ROUND((
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                ), 2) - FLOOR(ROUND((
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                ), 2))) * 60), 2, '0')
            )
            ELSE NULL
        END AS hs_resto,
        
        GROUP_CONCAT(
            DISTINCT CASE WHEN horas_usuarios.id_pm_calidad = pm_calidad.id THEN
                CONCAT(horas_usuarios.usu_nom, ' ', TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i'))
            END SEPARATOR ', '
        ) AS usuario_pm_calidad,

        CASE 
            WHEN SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad = pm_calidad.id THEN horas_usuarios.total_segundos ELSE 0 END) = 0 
            THEN NULL
            ELSE TIME_FORMAT(
                SEC_TO_TIME(SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad = pm_calidad.id THEN horas_usuarios.total_segundos ELSE 0 END)),
                '%H:%i'
            )
        END AS horas_pm,
        TIME_FORMAT(
            SEC_TO_TIME(SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END)),
            '%H:%i'
        ) AS horas_consumidas_total,
        GROUP_CONCAT(
            DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN
                CONCAT(horas_usuarios.usu_nom, ' ', TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i'))
            END SEPARATOR ', '
        ) AS horas_consumidas_por_usuario,
        GROUP_CONCAT(DISTINCT tm_usuario.usu_nom SEPARATOR ', ') AS usuarios_asignados,
        tm_categoria.cat_nom AS producto,
        sectores.sector_nombre AS sector,
        MAX(proyecto_gestionado.recurrencia) AS recurrencia,
        MAX(tm_estados.estados_nombre) AS estado,
        proyectos.cantidad_servicios
    FROM proyectos
    INNER JOIN clientes ON proyectos.client_id = clientes.client_id
    LEFT JOIN proyecto_cantidad_servicios ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id
    LEFT JOIN proyecto_gestionado ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id
    LEFT JOIN tm_categoria ON proyecto_gestionado.cat_id = tm_categoria.cat_id
    LEFT JOIN sectores ON sectores.sector_id = proyecto_gestionado.sector_id
    LEFT JOIN dimensionamiento ON proyecto_gestionado.id = dimensionamiento.id_proyecto_gestionado
    LEFT JOIN usuario_proyecto ON proyecto_gestionado.id = usuario_proyecto.id_proyecto_gestionado
    LEFT JOIN tm_usuario ON tm_usuario.usu_id = usuario_proyecto.usu_asignado
    LEFT JOIN pm_calidad ON pm_calidad.id_proyecto_gestionado = proyecto_gestionado.id
    LEFT JOIN tm_usuario AS tm_usuario_pm ON tm_usuario_pm.usu_id = pm_calidad.usu_crea
    LEFT JOIN (
        SELECT 
            tc.id_proyecto_gestionado,
            tc.usu_id,
            tc.id_pm_calidad,
            tm_usuario.usu_nom,
            SUM(TIME_TO_SEC(tc.horas_consumidas)) AS total_segundos
        FROM timesummary_carga tc
        INNER JOIN tm_usuario ON tm_usuario.usu_id = tc.usu_id AND tc.est = 1
        GROUP BY tc.id_proyecto_gestionado, tc.usu_id, tc.id_pm_calidad, tm_usuario.usu_nom
    ) AS horas_usuarios ON horas_usuarios.id_proyecto_gestionado = proyecto_gestionado.id
    LEFT JOIN tm_estados ON proyecto_gestionado.estados_id = tm_estados.estados_id
    WHERE clientes.client_id = :client_id
    AND proyecto_gestionado.estados_id IN(1,2,3,4,14,15)
    $whereSector
    GROUP BY 
        clientes.client_id,
        clientes.client_rs,
        tm_categoria.cat_nom,
        sectores.sector_nombre,
        proyecto_gestionado.fech_inicio,
        proyecto_gestionado.fech_fin,
        dimensionamiento.hs_dimensionadas
    ORDER BY clientes.client_rs";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":client_id", $client_id, PDO::PARAM_STR);

        if ($sector_id) {
            $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getReportePorFechasYCliente($client_id, $fecha_desde, $fecha_hasta, $sector_id = null)
    {
        $conn = parent::get_conexion();
        $whereSector = $sector_id ? "AND proyecto_gestionado.sector_id = :sector_id" : "";
        $sql = "SELECT
        clientes.client_id,
        clientes.client_rs,
        clientes.client_cuit AS cuit,
        COUNT(DISTINCT proyecto_gestionado.id) AS proyectos_gestionados,
        COUNT(DISTINCT proyecto_cantidad_servicios.id) AS total_proyectos_cantidad_servicios,
        proyecto_gestionado.fech_inicio,
        proyecto_gestionado.refProy,
        proyecto_gestionado.fech_fin,
        proyecto_gestionado.titulo,
        dimensionamiento.hs_dimensionadas AS dimensionamiento,
        CASE
            WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) >= dimensionamiento.hs_dimensionadas
            THEN ''
            ELSE CONCAT(
                LPAD(FLOOR(ROUND((
                    dimensionamiento.hs_dimensionadas - (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                ), 2)), 2, '0'), ':',
                LPAD(ROUND((ROUND((
                    dimensionamiento.hs_dimensionadas - (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                ), 2) - FLOOR(ROUND((
                    dimensionamiento.hs_dimensionadas - (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                ), 2))) * 60), 2, '0')
            )
        END AS hs_restante,
        CASE
            WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) > dimensionamiento.hs_dimensionadas
            THEN CONCAT(
                LPAD(FLOOR(ROUND((
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                ), 2)), 2, '0'), ':',
                LPAD(ROUND((ROUND((
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                ), 2) - FLOOR(ROUND((
                    (SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) - dimensionamiento.hs_dimensionadas
                ), 2))) * 60), 2, '0')
            )
            ELSE NULL
        END AS hs_resto,
        
        GROUP_CONCAT(
            DISTINCT CASE WHEN horas_usuarios.id_pm_calidad = pm_calidad.id THEN
                CONCAT(horas_usuarios.usu_nom, ' ', TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i'))
            END SEPARATOR ', '
        ) AS usuario_pm_calidad,

        TIME_FORMAT(
            SEC_TO_TIME(SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad = pm_calidad.id THEN horas_usuarios.total_segundos ELSE 0 END)),
            '%H:%i'
        ) AS horas_pm,
        TIME_FORMAT(
            SEC_TO_TIME(SUM(DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN horas_usuarios.total_segundos ELSE 0 END)),
            '%H:%i'
        ) AS horas_consumidas_total,
        GROUP_CONCAT(
            DISTINCT CASE WHEN horas_usuarios.id_pm_calidad IS NULL OR horas_usuarios.id_pm_calidad = 0 THEN
                CONCAT(horas_usuarios.usu_nom, ' ',
                    TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i')
                )
            END SEPARATOR ', '
        ) AS horas_consumidas_por_usuario,
        GROUP_CONCAT(DISTINCT tm_usuario.usu_nom SEPARATOR ', ') AS usuarios_asignados,
        tm_categoria.cat_nom AS producto,
        sectores.sector_nombre AS sector,
        MAX(proyecto_gestionado.recurrencia) AS recurrencia,
        MAX(tm_estados.estados_nombre) AS estado,
        proyectos.cantidad_servicios
        FROM proyectos
        INNER JOIN clientes ON proyectos.client_id = clientes.client_id
        LEFT JOIN proyecto_cantidad_servicios ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id
        LEFT JOIN proyecto_gestionado ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id
        LEFT JOIN tm_categoria ON proyecto_gestionado.cat_id = tm_categoria.cat_id
        LEFT JOIN sectores ON sectores.sector_id = proyecto_gestionado.sector_id
        LEFT JOIN dimensionamiento ON proyecto_gestionado.id = dimensionamiento.id_proyecto_gestionado
        LEFT JOIN usuario_proyecto ON proyecto_gestionado.id = usuario_proyecto.id_proyecto_gestionado
        LEFT JOIN tm_usuario ON tm_usuario.usu_id = usuario_proyecto.usu_asignado
        LEFT JOIN pm_calidad ON pm_calidad.id_proyecto_gestionado = proyecto_gestionado.id
        LEFT JOIN tm_usuario AS tm_usuario_pm ON tm_usuario_pm.usu_id = pm_calidad.usu_crea
        INNER JOIN (
            SELECT
                tc.id_proyecto_gestionado,
                tc.usu_id,
                tc.id_pm_calidad,
                tm_usuario.usu_nom,
                SUM(TIME_TO_SEC(tc.horas_consumidas)) AS total_segundos
            FROM timesummary_carga tc
            INNER JOIN tm_usuario ON tm_usuario.usu_id = tc.usu_id AND tc.est = 1
            WHERE tc.fecha BETWEEN :fecha_desde AND :fecha_hasta
            GROUP BY tc.id_proyecto_gestionado, tc.usu_id, tc.id_pm_calidad, tm_usuario.usu_nom
        ) AS horas_usuarios ON horas_usuarios.id_proyecto_gestionado = proyecto_gestionado.id
        LEFT JOIN tm_estados ON proyecto_gestionado.estados_id = tm_estados.estados_id
        WHERE clientes.client_id = :client_id
        AND proyecto_gestionado.estados_id IN(1,2,3,4,14,15)
        $whereSector
        GROUP BY
            clientes.client_id,
            clientes.client_rs,
            tm_categoria.cat_nom,
            sectores.sector_nombre,
            proyecto_gestionado.fech_inicio,
            proyecto_gestionado.fech_fin,
            dimensionamiento.hs_dimensionadas
        ORDER BY clientes.client_rs";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":client_id", $client_id, PDO::PARAM_STR);
        $stmt->bindValue(":fecha_desde", $fecha_desde, PDO::PARAM_STR);
        $stmt->bindValue(":fecha_hasta", $fecha_hasta, PDO::PARAM_STR);

        if ($sector_id) {
            $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getDatosParaEventDrop($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT * FROM timesummary_carga WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", (int) $id, PDO::PARAM_INT);
        try {
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            error_log("getDatosParaEventDrop: " . $e->getMessage());
            return ["error" => "No se pudieron obtener los datos"];
        }
    }

    public function verificar_conflictos_rango($fechas, $hora_desde, $hora_hasta, $usu_id)
    {
        $conflictos = [];

        foreach ($fechas as $fecha) {
            $stmt = parent::get_conexion()->prepare("
            SELECT hora_desde, hora_hasta 
            FROM timesummary_carga 
            WHERE usu_id = :usu_id 
              AND fecha = :fecha
              AND est = 1
              AND hora_desde < :hora_hasta 
              AND hora_hasta > :hora_desde
        ");
            $stmt->execute([
                ':usu_id'     => $usu_id,
                ':fecha'      => $fecha,
                ':hora_desde' => $hora_desde,
                ':hora_hasta' => $hora_hasta
            ]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $conflictos[] = [
                    'fecha'      => $fecha,
                    'hora_desde' => substr($row['hora_desde'], 0, 5),
                    'hora_hasta' => substr($row['hora_hasta'], 0, 5)
                ];
            }
        }
        return $conflictos;
    }

    public function get_horas_extras_x_usu($usu_id, $mes, $anio)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
                DATE_FORMAT(tc.fecha, '%d-%m-%Y') AS fecha,
                TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(tc.horas_consumidas))), '%H:%i') AS total_dia,
                TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(tc.horas_consumidas)) - 28800), '%H:%i') AS horas_extras
            FROM timesummary_carga tc
            WHERE tc.usu_id = :usu_id
              AND MONTH(tc.fecha) = :mes
              AND YEAR(tc.fecha) = :anio
              AND tc.est = 1
            GROUP BY tc.fecha
            HAVING SUM(TIME_TO_SEC(tc.horas_consumidas)) > 28800
            ORDER BY tc.fecha ASC";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':usu_id', $usu_id, PDO::PARAM_INT);
        $stmt->bindValue(':mes', $mes, PDO::PARAM_INT);
        $stmt->bindValue(':anio', $anio, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProyectosStatus(int $sector_id = 4)
    {
        $conn = parent::get_conexion();
        $sector_id = $_SESSION['sector_id'];
        if ($sector_id == 4 || $sector_id == 9) {
            $sql = "SELECT
                proyecto_gestionado.id AS id_proyecto_gestionado,
                proyecto_gestionado.id_proyecto_cantidad_servicios AS id_proyecto_cantidad_servicios,
                clientes.client_id,
                clientes.client_rs,
                proyecto_gestionado.fech_inicio,
                proyecto_gestionado.fech_fin,
                dimensionamiento.hs_dimensionadas AS dimensionamiento,
                CASE 
                    WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) >= dimensionamiento.hs_dimensionadas
                    THEN ''
                    ELSE CONCAT(
                        LPAD(FLOOR(ROUND((
                            dimensionamiento.hs_dimensionadas - 
                            (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                        ), 2)), 2, '0'), ':',
                        LPAD(ROUND((ROUND((
                            dimensionamiento.hs_dimensionadas - 
                            (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                        ), 2) - FLOOR(ROUND((
                            dimensionamiento.hs_dimensionadas - 
                            (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                        ), 2))) * 60), 2, '0')
                    )
                END AS hs_restante,
                TIME_FORMAT(
                    SEC_TO_TIME(SUM(CASE WHEN horas_usuarios.es_pm = 1 THEN horas_usuarios.total_segundos ELSE 0 END)),
                    '%H:%i'
                ) AS horas_pm,
                TIME_FORMAT(
                    SEC_TO_TIME(SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END)),
                    '%H:%i'
                ) AS horas_consumidas_total,
                GROUP_CONCAT(
                    DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN
                        CONCAT(horas_usuarios.usu_correo, ' ', TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i'))
                    END SEPARATOR ', '
                ) AS horas_consumidas_por_usuario,
                ROUND(
                        ((SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) 
                        / dimensionamiento.hs_dimensionadas) * 100, 2
                    ) AS porcentaje_avance,
                GROUP_CONCAT(DISTINCT tm_usuario.usu_correo SEPARATOR ', ') AS usuarios_asignados,
                tm_categoria.cat_nom AS producto,
                sectores.sector_nombre AS sector,
                sectores.color AS color_sector,
                tm_estados.estados_nombre AS estado,
                tm_estados.CatColor AS estado_color
            FROM proyectos
            INNER JOIN clientes ON proyectos.client_id = clientes.client_id
            LEFT JOIN proyecto_cantidad_servicios ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id
            LEFT JOIN proyecto_gestionado ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id
            LEFT JOIN tm_categoria ON proyecto_gestionado.cat_id = tm_categoria.cat_id
            LEFT JOIN sectores ON sectores.sector_id = proyecto_gestionado.sector_id
            LEFT JOIN dimensionamiento ON proyecto_gestionado.id = dimensionamiento.id_proyecto_gestionado
            LEFT JOIN usuario_proyecto ON proyecto_gestionado.id = usuario_proyecto.id_proyecto_gestionado
            LEFT JOIN tm_usuario ON tm_usuario.usu_id = usuario_proyecto.usu_asignado
            LEFT JOIN pm_calidad ON pm_calidad.id_proyecto_gestionado = proyecto_gestionado.id
            LEFT JOIN (
                SELECT 
                    tc.id_proyecto_gestionado,
                    tc.usu_id,
                    tm_usuario.usu_correo,
                    SUM(TIME_TO_SEC(tc.horas_consumidas)) AS total_segundos,
                    MAX(CASE WHEN tc.id_pm_calidad IS NOT NULL AND tc.id_pm_calidad != 0 THEN 1 ELSE 0 END) AS es_pm
                FROM timesummary_carga tc
                INNER JOIN tm_usuario ON tm_usuario.usu_id = tc.usu_id AND tc.est = 1
                GROUP BY tc.id_proyecto_gestionado, tc.usu_id, tm_usuario.usu_correo
            ) AS horas_usuarios ON horas_usuarios.id_proyecto_gestionado = proyecto_gestionado.id
            LEFT JOIN tm_estados ON proyecto_gestionado.estados_id = tm_estados.estados_id
            WHERE proyecto_gestionado.estados_id IN (1,2,3,4,14)
            GROUP BY 
                proyecto_gestionado.id,
                clientes.client_id,
                clientes.client_rs,
                tm_categoria.cat_nom,
                sectores.sector_nombre,
                sectores.color,
                proyecto_gestionado.fech_inicio,
                proyecto_gestionado.fech_fin,
                dimensionamiento.hs_dimensionadas
                -- HAVING hs_restante != ''  AND usuarios_asignados != ''
            ORDER BY proyecto_gestionado.fech_inicio DESC";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
        } else {
            $sql = "SELECT
                proyecto_gestionado.id AS id_proyecto_gestionado,
                proyecto_gestionado.id_proyecto_cantidad_servicios AS id_proyecto_cantidad_servicios,
                clientes.client_id,
                clientes.client_rs,
                proyecto_gestionado.fech_inicio,
                proyecto_gestionado.fech_fin,
                dimensionamiento.hs_dimensionadas AS dimensionamiento,
                CASE 
                    WHEN (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) >= dimensionamiento.hs_dimensionadas
                    THEN ''
                    ELSE CONCAT(
                        LPAD(FLOOR(ROUND((
                            dimensionamiento.hs_dimensionadas - 
                            (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                        ), 2)), 2, '0'), ':',
                        LPAD(ROUND((ROUND((
                            dimensionamiento.hs_dimensionadas - 
                            (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                        ), 2) - FLOOR(ROUND((
                            dimensionamiento.hs_dimensionadas - 
                            (SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600)
                        ), 2))) * 60), 2, '0')
                    )
                END AS hs_restante,
                TIME_FORMAT(
                    SEC_TO_TIME(SUM(CASE WHEN horas_usuarios.es_pm = 1 THEN horas_usuarios.total_segundos ELSE 0 END)),
                    '%H:%i'
                ) AS horas_pm,
                TIME_FORMAT(
                    SEC_TO_TIME(SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END)),
                    '%H:%i'
                ) AS horas_consumidas_total,
                GROUP_CONCAT(
                    DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN
                        CONCAT(horas_usuarios.usu_nom, ' ', TIME_FORMAT(SEC_TO_TIME(horas_usuarios.total_segundos), '%H:%i'))
                    END SEPARATOR ', '
                ) AS horas_consumidas_por_usuario,
                ROUND(
                        ((SUM(DISTINCT CASE WHEN horas_usuarios.es_pm = 0 THEN horas_usuarios.total_segundos ELSE 0 END) / 3600) 
                        / dimensionamiento.hs_dimensionadas) * 100, 2
                    ) AS porcentaje_avance,
                GROUP_CONCAT(DISTINCT tm_usuario.usu_correo SEPARATOR ', ') AS usuarios_asignados,
                tm_categoria.cat_nom AS producto,
                sectores.sector_nombre AS sector,
                sectores.color AS color_sector,
                sectores.sector_id,
                tm_estados.estados_nombre AS estado,
                tm_estados.CatColor AS estado_color
            FROM proyectos
            INNER JOIN clientes ON proyectos.client_id = clientes.client_id
            LEFT JOIN proyecto_cantidad_servicios ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id
            LEFT JOIN proyecto_gestionado ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id
            LEFT JOIN tm_categoria ON proyecto_gestionado.cat_id = tm_categoria.cat_id
            LEFT JOIN sectores ON sectores.sector_id = proyecto_gestionado.sector_id
            LEFT JOIN dimensionamiento ON proyecto_gestionado.id = dimensionamiento.id_proyecto_gestionado
            LEFT JOIN usuario_proyecto ON proyecto_gestionado.id = usuario_proyecto.id_proyecto_gestionado
            LEFT JOIN tm_usuario ON tm_usuario.usu_id = usuario_proyecto.usu_asignado
            LEFT JOIN pm_calidad ON pm_calidad.id_proyecto_gestionado = proyecto_gestionado.id
            LEFT JOIN (
                SELECT 
                    tc.id_proyecto_gestionado,
                    tc.usu_id,
                    tm_usuario.usu_nom,
                    SUM(TIME_TO_SEC(tc.horas_consumidas)) AS total_segundos,
                    MAX(CASE WHEN tc.id_pm_calidad IS NOT NULL AND tc.id_pm_calidad != 0 THEN 1 ELSE 0 END) AS es_pm
                FROM timesummary_carga tc
                INNER JOIN tm_usuario ON tm_usuario.usu_id = tc.usu_id AND tc.est = 1
                GROUP BY tc.id_proyecto_gestionado, tc.usu_id, tm_usuario.usu_nom
            ) AS horas_usuarios ON horas_usuarios.id_proyecto_gestionado = proyecto_gestionado.id
            LEFT JOIN tm_estados ON proyecto_gestionado.estados_id = tm_estados.estados_id
            WHERE sectores.sector_id IN (:sector_id,5) AND proyecto_gestionado.estados_id IN (1,2,3,4,14)
            GROUP BY 
                proyecto_gestionado.id,
                clientes.client_id,
                clientes.client_rs,
                tm_categoria.cat_nom,
                sectores.sector_nombre,
                sectores.color,
                proyecto_gestionado.fech_inicio,
                proyecto_gestionado.fech_fin,
                dimensionamiento.hs_dimensionadas
                -- HAVING hs_restante != '' AND usuarios_asignados != ''
            ORDER BY proyecto_gestionado.fech_inicio DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
            $stmt->execute();
        }
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return count($data) > 0 ? $data : [];
    }

    public function horasCargasUsuarios(int $id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT
    clientes.client_rs,
    proyecto_gestionado.refProy AS referencia,
    proyecto_gestionado.titulo,
    tm_usuario.usu_id,
    tm_usuario.usu_nom,
    tm_usuario.usu_correo,
    tm_categoria.cat_nom AS producto,
    sectores.sector_nombre AS sector,
    sectores.color AS color_sector,
    dimensionamiento.hs_dimensionadas AS dimensionamiento,
DATE_FORMAT(proyecto_gestionado.fech_inicio, '%d-%m-%Y') AS inicio,
DATE_FORMAT(proyecto_gestionado.fech_fin, '%d-%m-%Y') AS fin,
TIME_FORMAT(
        SEC_TO_TIME(
            COALESCE(SUM(TIME_TO_SEC(timesummary_carga.horas_consumidas)), 0)
        ),
        '%H:%i'
    ) AS horas_consumidas,
    TIME_FORMAT(
    SEC_TO_TIME(
        SUM(
            COALESCE(SUM(TIME_TO_SEC(timesummary_carga.horas_consumidas)), 0)
        ) OVER ()
    ),
    '%H:%i'
) AS horas_total
FROM proyecto_gestionado
INNER JOIN proyecto_cantidad_servicios
    ON proyecto_cantidad_servicios.id = proyecto_gestionado.id_proyecto_cantidad_servicios
INNER JOIN proyectos
    ON proyectos.proy_id = proyecto_cantidad_servicios.proy_id
INNER JOIN clientes
    ON clientes.client_id = proyectos.client_id
    LEFT JOIN dimensionamiento ON dimensionamiento.id_proyecto_gestionado=proyecto_gestionado.id
INNER JOIN tm_categoria ON tm_categoria.cat_id=proyecto_gestionado.cat_id
LEFT JOIN usuario_proyecto
    ON usuario_proyecto.id_proyecto_gestionado = proyecto_gestionado.id
LEFT JOIN tm_usuario
    ON tm_usuario.usu_id = usuario_proyecto.usu_asignado
LEFT JOIN sectores
    ON sectores.sector_id = tm_usuario.sector_id
LEFT JOIN timesummary_carga
    ON timesummary_carga.usu_id = usuario_proyecto.usu_asignado
    AND timesummary_carga.id_proyecto_gestionado = proyecto_gestionado.id
    AND timesummary_carga.est = 1
WHERE proyecto_gestionado.id = :id AND sectores.sector_id != 9
GROUP BY
    clientes.client_rs,
    tm_usuario.usu_id,
    tm_usuario.usu_nom,
    tm_usuario.usu_correo,
    sectores.sector_nombre,
    sectores.color
ORDER BY
    COALESCE(SUM(TIME_TO_SEC(timesummary_carga.horas_consumidas)), 0) DESC,
    tm_usuario.usu_nom ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function validar_carga($usu_id, $id_proyecto, $id_producto, $id_tarea, $es_telecom)
    {
        $conn = parent::get_conexion();

        $existe = function ($sql, $params) use ($conn) {
            $s = $conn->prepare($sql);
            $s->execute($params);
            return (bool)$s->fetchColumn();
        };

        if (!$existe("SELECT 1 FROM tm_categoria WHERE cat_id = ?", [$id_producto])) {
            return "Producto inexistente";
        }

        if (!$existe("SELECT 1 FROM tareas WHERE id = ?", [$id_tarea])) {
            return "Tarea inexistente";
        }

        if ($id_proyecto === 0) {
            return $es_telecom ? null : "Una carga sin proyecto debe ser computada a Telecom";
        }

        $asignado = $existe(
            "SELECT 1 FROM proyecto_gestionado pg
         WHERE pg.id = ?
           AND (pg.usu_crea = ?
                OR EXISTS (SELECT 1 FROM usuario_proyecto up
                           WHERE up.id_proyecto_gestionado = pg.id
                             AND up.usu_asignado = ?
                             AND up.est = 1)
                OR EXISTS (SELECT 1 FROM timesummary_estados tse
                           WHERE tse.id_proyecto_gestionado = pg.id
                             AND tse.usuario_asignado = ?
                             AND tse.id_pm_calidad IS NOT NULL
                             AND tse.est = 1))",
            [$id_proyecto, $usu_id, $usu_id, $usu_id]
        );

        return $asignado ? null : "Proyecto inexistente o no asignado";
    }

     public function get_tareas_x_usuario_status(int $usu_id, int $id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
            tm_categoria.cat_nom AS producto,
            tareas.nombre AS tarea,
            timesummary_carga.fecha,
            TIME_FORMAT(timesummary_carga.hora_desde, '%H:%i') AS hora_desde,
            TIME_FORMAT(timesummary_carga.hora_hasta, '%H:%i') AS hora_hasta,
            TIME_FORMAT(
                TIMEDIFF(timesummary_carga.hora_hasta, timesummary_carga.hora_desde),
                '%H:%i'
            ) AS horas_consumidas,
            timesummary_carga.descripcion,
            timesummary_carga.fech_crea AS fecha_carga,

            CASE 
                WHEN timesummary_carga.es_telecom = 'Telecom'
                    THEN 'TELECOM'
                ELSE clientes.client_rs
            END AS cliente,

            proyecto_gestionado.refProy AS referencia,
            tm_usuario.usu_nom,
            tm_usuario.usu_ape,
            tm_usuario.usu_correo

        FROM timesummary_carga

        INNER JOIN tm_usuario 
            ON timesummary_carga.usu_id = tm_usuario.usu_id

        LEFT JOIN tm_categoria 
            ON timesummary_carga.id_producto = tm_categoria.cat_id

        LEFT JOIN tareas 
            ON timesummary_carga.id_tarea = tareas.id

        LEFT JOIN proyecto_gestionado 
            ON timesummary_carga.id_proyecto_gestionado = proyecto_gestionado.id

        LEFT JOIN proyecto_cantidad_servicios 
            ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id

        LEFT JOIN proyectos 
            ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id

        LEFT JOIN clientes 
            ON proyectos.client_id = clientes.client_id

        WHERE timesummary_carga.usu_id = :usu_id AND proyecto_gestionado.id=:id AND timesummary_carga.est=1

        ORDER BY timesummary_carga.fecha DESC, timesummary_carga.hora_desde DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":usu_id", $usu_id, PDO::PARAM_INT);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
