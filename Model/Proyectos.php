<?php
class Proyectos extends Conexion
{
    public function get_paises()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT * FROM tm_pais";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function crear_proyecto(int $usu_crea, int $client_id, int $pais_id, string $recurrencia, string $refPro, string $fechaVantive)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO proyectos (usu_crea,client_id,pais_id,recurrencia,refPro,fechaVantive,est) VALUES (?,?,?,?,?,?,1)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, trim($usu_crea), PDO::PARAM_INT);
        $stmt->bindValue(2, trim($client_id), PDO::PARAM_INT);
        $stmt->bindValue(3, trim($pais_id), PDO::PARAM_INT);
        $stmt->bindValue(4, trim($recurrencia), PDO::PARAM_INT);
        $stmt->bindValue(5, trim($refPro), PDO::PARAM_STR);
        $stmt->bindValue(6, trim($fechaVantive), PDO::PARAM_STR);
        $stmt->execute();
    }

    public function get_client_y_pais_para_proy_borrador($proy_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT clientes.client_rs, tm_pais.pais_nombre, DATE_FORMAT(proyectos.fech_crea,'%d-%m-%Y') AS fech_crea FROM proyectos LEFT JOIN clientes ON proyectos.client_id=clientes.client_id LEFT JOIN tm_pais ON clientes.pais_id=tm_pais.pais_id WHERE proy_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function get_proyecto_gestionado_para_cambiar_a_abier($proy_id, $id_proyecto_cantidad_servicios)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT proyecto_gestionado.id, proyecto_gestionado.proy_id, 
        proyecto_gestionado.estados_id, proyecto_gestionado.id_proyecto_cantidad_servicios, 
        proyecto_gestionado.recurrencia, proyecto_gestionado.estados_id FROM proyecto_gestionado 
        WHERE proy_id=? AND proyecto_gestionado.id_proyecto_cantidad_servicios=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update_estado_proy($id, $estados_id)
    {
        $conn = parent::get_conexion();
        // fecha_cierre_calidad va primero: necesita comparar con el estado anterior
        $sql = "UPDATE proyecto_gestionado
            SET fecha_cierre_calidad = IF(:nuevo_estado = 4 AND estados_id <> 4, NOW(), fecha_cierre_calidad),
                estados_id = :estados_id
            WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':nuevo_estado', $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(':estados_id', $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function eliminar_proy_x_id($proy_id, $id)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_cantidad_servicios SET est=0 WHERE proy_id=? AND id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function cambiar_estado_proyecto_cantidad_servicios($estados_id, $id_proyecto_cantidad_servicios)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_cantidad_servicios SET est=0, estados_id=:estados_id WHERE id=:id_proyecto_cantidad_servicios";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":estados_id", $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(":id_proyecto_cantidad_servicios", $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function cambiar_estado($id, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_gestionado SET estados_id= :estados_id WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":estados_id", $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cambiar_a_abierto($id, $usu_crea)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_gestionado 
            SET usu_crea = :usu_crea, estados_id = 1 
            WHERE id = :id AND est = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->bindValue(":usu_crea", $usu_crea, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }


    public function eliminar_proy_x_numero_servicio_proy_gestionado($id)
    {
        $conn = parent::get_conexion();
        $sql = "DELETE FROM proyecto_gestionado WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function insert_proyecto(int $usu_id, int $client_id, int $cantidad_servicios)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO proyectos (usu_crea, client_id, cantidad_servicios, est) VALUES (?, ?, ?, 1)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $usu_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $client_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $cantidad_servicios, PDO::PARAM_INT);
        $stmt->execute();
        // Devuelvo el ID generado
        return $conn->lastInsertId();
    }
    public function insert_proyectos_tasking(int $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO proyectos_tasking (
            id_proyecto_gestionado,
            fech_habilitacion
        ) VALUES (
            :id_proyecto_gestionado,
            DATE_ADD(CURDATE(), INTERVAL 2 MONTH)
        )";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function update_proyecto_DesarrolloTasking($id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyectos_tasking 
            SET finalizado = 'SI' WHERE id_proyecto_gestionado = :id_proyecto_gestionado";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function inhabilitar_proyectos_DesarrolloTasking($id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyectos_tasking SET est=0 WHERE id_proyecto_gestionado = :id_proyecto_gestionado";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function get_datos_proyectos_tasking()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT fech_crea, fech_habilitacion,finalizado,est FROM proyectos_tasking WHERE est=1 ORDER BY id DESC LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function proyecto_cantidad_servicios(int $proy_id, int $usu_id, $numero_servicio)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO proyecto_cantidad_servicios (proy_id, usu_crea,numero_servicio) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $usu_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $numero_servicio, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function insert_host(int $id_proyecto_gestionado, int $id_proyecto_cantidad_servicios, int $usu_crea, string $tipo, string $valor)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT IGNORE INTO hosts (id_proyecto_gestionado, id_proyecto_cantidad_servicios, usu_crea, tipo, host, fecha_carga, est) VALUES (?, ?, ?, ?, ?, NOW(), 1)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(2, $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->bindValue(3, $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(4, $tipo, PDO::PARAM_STR);
        $stmt->bindValue(5, $valor, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function insert_nuevos_host(int $id_proyecto_gestionado, $id_proyecto_cantidad_servicios, int $usu_id, string $tipo, string $host)
    {
        $conn = parent::get_conexion();

        // Primero verificar si existe un host ACTIVO (est=1)
        $sqlCheck = "SELECT 1 FROM hosts 
                 WHERE id_proyecto_gestionado = ? 
                 AND tipo = ? 
                 AND host = ? 
                 AND est = 1 
                 LIMIT 1";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bindValue(1, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmtCheck->bindValue(2, $tipo, PDO::PARAM_STR);
        $stmtCheck->bindValue(3, $host, PDO::PARAM_STR);
        $stmtCheck->execute();

        // Si ya existe ACTIVO, no insertar
        if ($stmtCheck->fetchColumn()) {
            return false; // Ya existe activo
        }

        // Si no existe activo, insertar nuevo (aunque exista inactivo)
        $sql = "INSERT INTO hosts 
            (id_proyecto_gestionado, id_proyecto_cantidad_servicios, usu_crea, tipo, host, fecha_carga, est) 
            VALUES (?, ?, ?, ?, ?, NOW(), 1)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(2, $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->bindValue(3, $usu_id, PDO::PARAM_INT);
        $stmt->bindValue(4, $tipo, PDO::PARAM_STR);
        $stmt->bindValue(5, $host, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function get_proyectos_nuevos_borrador()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio, 
    p.cantidad_servicios, 
    c.client_rs, 
    pmc.id_pm_calidad AS id_pm_calidad,
    COALESCE(
        pm_concat.pm_calidad_nombres,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                UPPER(LEFT(u.usu_nom, 1)),
                LOWER(SUBSTRING(u.usu_nom, 2))
            )
            SEPARATOR ',<br>'
        )
    ) AS creador_proy,
    s.sector_nombre,
    s.color AS sector_color,
    tc.cat_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.refProy,
    prioridad.prioridad,
    IF(proyecto_rechequeo.id,'SI','NO') AS rechequeo,
    CASE 
        WHEN pg.id_proyecto_recurrencia IS NULL THEN 0 
        ELSE pg.id_proyecto_recurrencia 
    END AS id_proyecto_recurrencia,
    GROUP_CONCAT(
        CONCAT(
            UPPER(LEFT(tmu.usu_nom, 1)),
            LOWER(SUBSTRING(tmu.usu_nom, 2))
        )
        SEPARATOR ',<br>'
    ) AS usu_nom_asignado,

    --  posición calculada dinámicamente
    (
    SELECT CONCAT(
        (SELECT COUNT(*) FROM proyecto_recurrencia prx 
         WHERE prx.id_proyecto_cantidad_servicios = pcs.id 
           AND prx.est = 1 
           AND prx.id <= pg.id_proyecto_recurrencia),
        '/',
        (SELECT COUNT(*) FROM proyecto_recurrencia prx 
         WHERE prx.id_proyecto_cantidad_servicios = pcs.id 
           AND prx.est = 1)
    )
    FROM DUAL
    WHERE pg.id_proyecto_recurrencia IS NOT NULL
) AS posicion_recurrencia

FROM proyecto_cantidad_servicios pcs
JOIN proyectos p ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c ON p.client_id = c.client_id
LEFT JOIN tm_pais tp ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u ON pg.usu_crea = u.usu_id
LEFT JOIN tm_categoria tc ON pg.cat_id = tc.cat_id
LEFT JOIN sectores s ON pg.sector_id = s.sector_id
LEFT JOIN usuario_proyecto AS ua ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario tmu ON ua.usu_asignado = tmu.usu_id
LEFT JOIN prioridad ON pg.prioridad_id = prioridad.id
LEFT JOIN proyecto_rechequeo ON pg.id = proyecto_rechequeo.id_proyecto_gestionado
LEFT JOIN (
    SELECT 
        tse.id_proyecto_gestionado,
        MAX(tse.id_pm_calidad) AS id_pm_calidad,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                UPPER(LEFT(u.usu_nom, 1)),
                LOWER(SUBSTRING(u.usu_nom, 2))
            )
            SEPARATOR ',<br>'
        ) AS pm_calidad_nombres
    FROM timesummary_estados tse
    INNER JOIN tm_usuario u ON u.usu_id = tse.usuario_asignado
    WHERE tse.id_pm_calidad IS NOT NULL AND tse.est = 1
    GROUP BY tse.id_proyecto_gestionado
) pm_concat ON pm_concat.id_proyecto_gestionado = pg.id
LEFT JOIN (
    SELECT id_proyecto_gestionado, MAX(id) AS id_pm_calidad
    FROM pm_calidad
    GROUP BY id_proyecto_gestionado
) pmc ON pmc.id_proyecto_gestionado = pg.id

WHERE pcs.est = 1 
  AND (pg.estados_id IS NULL OR pg.estados_id = 14)

GROUP BY 
    pcs.id, pcs.proy_id, pcs.numero_servicio, pcs.fech_crea, 
    p.cantidad_servicios, c.client_rs, u.usu_nom,
    s.sector_nombre, tc.cat_nom, tp.pais_nombre,
    pg.id, pg.id_proyecto_recurrencia, pmc.id_pm_calidad,
    pg.fech_inicio

ORDER BY pg.fech_inicio IS NULL DESC, pg.fech_inicio DESC, pcs.proy_id ASC, pcs.numero_servicio DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update_proyecto_recurrencia($id, $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_recurrencia SET activo='SI',id_proyecto_gestionado=:id_proyecto_gestionado WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function update_id_proyecto_recurrencia_proyecto_gestionado($id, $id_proyecto_recurrencia)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_gestionado SET id_proyecto_recurrencia=:id_proyecto_recurrencia WHERE id=:id AND estados_id=14 AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":id_proyecto_recurrencia", $id_proyecto_recurrencia, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function get_proyectos_nuevos_x_sector($sector_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
        pcs.id AS id_proyecto_cantidad_servicios,
        pcs.proy_id, 
        pcs.numero_servicio, 
        DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
        DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
        p.cantidad_servicios, 
        c.client_rs, 
        u.usu_nom AS creador_proy,
        s.sector_nombre,
        s.sector_id,
        tc.cat_nom,
        tp.pais_nombre,
        pg.id,
        d.hs_dimensionadas,
        ua.usu_asignado
        FROM proyecto_cantidad_servicios pcs
        JOIN proyectos p ON pcs.proy_id = p.proy_id
        LEFT JOIN clientes c ON p.client_id = c.client_id
        LEFT JOIN tm_pais tp ON c.pais_id = tp.pais_id
        LEFT JOIN tm_usuario u ON p.usu_crea = u.usu_id
        LEFT JOIN proyecto_gestionado pg ON pg.id_proyecto_cantidad_servicios = pcs.id
        LEFT JOIN tm_usuario ug ON pg.usu_crea = ug.usu_id
        LEFT JOIN tm_categoria tc ON pg.cat_id = tc.cat_id
        LEFT JOIN sectores s ON pg.sector_id = s.sector_id
        LEFT JOIN dimensionamiento d ON d.id_proyecto_gestionado = pg.id --  JOIN sin filtro restrictivo
        LEFT JOIN usuario_proyecto AS ua ON pg.id=ua.id_proyecto_gestionado
        WHERE s.sector_id = ? 
        AND pcs.est = 1 
        AND (pg.estados_id IS NULL OR pg.estados_id IN (1))
        ORDER BY pcs.proy_id ASC, pcs.numero_servicio ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Inician servicios ETHICAL HACKING
    //VAS
    public function get_proyectos_eh($sector_id, $cat_id, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tmc.cat_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    CASE 
        WHEN pr.id IS NOT NULL THEN
            CONCAT(
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                AND prx.est = 1 
                AND prx.id <= pr.id),
                '/',
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                AND prx.est = 1)
            )
        ELSE NULL
    END AS posicion_recurrencia,
    CASE 
        WHEN pg.id_proyecto_recurrencia IS NULL THEN 0 
        ELSE pg.id_proyecto_recurrencia 
    END AS id_proyecto_recurrencia,
    IF(proyecto_rechequeo.id IS NOT NULL, 'SI', 'NO') AS rechequeo,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    GROUP_CONCAT(uas.usu_id SEPARATOR ',') AS usu_id_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    tmc.cat_nom AS categoria

FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id             --  cambio clave
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
LEFT JOIN proyecto_recurrencia pr 
    ON pg.id_proyecto_recurrencia = pr.id
LEFT JOIN proyecto_rechequeo 
    ON pg.id = proyecto_rechequeo.id_proyecto_gestionado

WHERE 
    s.sector_id = ? 
    AND pcs.est = 1 
    AND pg.cat_id = ? 
    AND pg.estados_id = ?

GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom,
    pr.id,
    pr.id_proyecto_cantidad_servicios,
    pg.id_proyecto_recurrencia,
    proyecto_rechequeo.id
    ORDER BY 
    id_proyecto_cantidad_servicios ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $cat_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // FINALIZAN servicios ETHICAL HACKING

    // INICIAN SERVICIOS DE FUNCTIONAL SERVICES & DELIVERY
    public function get_proyectos_functional_services_y_delivery($sector_id, $cat_id, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,              --  ahora del proyecto_gestionado
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    CASE 
        WHEN pr.id IS NOT NULL THEN
            CONCAT(
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                AND prx.est = 1 
                AND prx.id <= pr.id),
                '/',
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                AND prx.est = 1)
            )
        ELSE NULL
    END AS posicion_recurrencia,
    CASE 
        WHEN pg.id_proyecto_recurrencia IS NULL THEN 0 
        ELSE pg.id_proyecto_recurrencia 
    END AS id_proyecto_recurrencia,
    IF(proyecto_rechequeo.id IS NOT NULL, 'SI', 'NO') AS rechequeo,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    GROUP_CONCAT(uas.usu_id SEPARATOR ',') AS usu_id_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    tmc.cat_nom AS categoria

FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id             --  cambio clave
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
LEFT JOIN proyecto_recurrencia pr 
    ON pg.id_proyecto_recurrencia = pr.id
LEFT JOIN proyecto_rechequeo 
    ON pg.id = proyecto_rechequeo.id_proyecto_gestionado

WHERE 
    s.sector_id = ? 
    AND pcs.est = 1 
    AND pg.cat_id = ? 
    AND pg.estados_id = ?

GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom,
    pr.id,
    pr.id_proyecto_cantidad_servicios,
    pg.id_proyecto_recurrencia,
    proyecto_rechequeo.id
    ORDER BY 
    id_proyecto_cantidad_servicios ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $cat_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //INICIAN SERVICIOS CONSULTING
    public function get_proyectos_consulting($sector_id, $cat_id, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,              --  ahora del proyecto_gestionado
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    CASE 
    WHEN pr.id IS NOT NULL THEN
        CONCAT(
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
               AND prx.est = 1 
               AND prx.id <= pr.id),
            '/',
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
               AND prx.est = 1)
        )
    ELSE NULL
END AS posicion_recurrencia,
    CASE 
        WHEN pg.id_proyecto_recurrencia IS NULL THEN 0 
        ELSE pg.id_proyecto_recurrencia 
    END AS id_proyecto_recurrencia,
    IF(proyecto_rechequeo.id IS NOT NULL, 'SI', 'NO') AS rechequeo,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    GROUP_CONCAT(uas.usu_id SEPARATOR ',') AS usu_id_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    tmc.cat_nom AS categoria

FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id             --  cambio clave
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
LEFT JOIN proyecto_recurrencia pr 
    ON pg.id_proyecto_recurrencia = pr.id
LEFT JOIN proyecto_rechequeo 
    ON pg.id = proyecto_rechequeo.id_proyecto_gestionado

WHERE 
    s.sector_id = ? 
    AND pcs.est = 1 
    AND pg.cat_id = ? 
    AND pg.estados_id = ?

GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom,
    pr.id,
    pr.id_proyecto_cantidad_servicios,
    pg.id_proyecto_recurrencia,
    proyecto_rechequeo.id

ORDER BY 
    id_proyecto_cantidad_servicios ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $cat_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Inician servicios PLATFORMS & ARCHITECTURE
    public function get_proyectos_platforms_architecture($sector_id, $cat_id, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,              --  ahora del proyecto_gestionado
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    CASE 
        WHEN pr.id IS NOT NULL THEN
            CONCAT(
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                AND prx.est = 1 
                AND prx.id <= pr.id),
                '/',
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                AND prx.est = 1)
            )
        ELSE NULL
    END AS posicion_recurrencia,
    CASE 
        WHEN pg.id_proyecto_recurrencia IS NULL THEN 0 
        ELSE pg.id_proyecto_recurrencia 
    END AS id_proyecto_recurrencia,
    IF(proyecto_rechequeo.id IS NOT NULL, 'SI', 'NO') AS rechequeo,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    GROUP_CONCAT(uas.usu_id SEPARATOR ',') AS usu_id_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    tmc.cat_nom AS categoria

FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id             --  cambio clave
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
LEFT JOIN proyecto_recurrencia pr 
    ON pg.id_proyecto_recurrencia = pr.id
LEFT JOIN proyecto_rechequeo 
    ON pg.id = proyecto_rechequeo.id_proyecto_gestionado

WHERE 
    s.sector_id = ? 
    AND pcs.est = 1 
    AND pg.cat_id = ? 
    AND pg.estados_id = ?

GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom,
    pr.id,
    pr.id_proyecto_cantidad_servicios,
    pg.id_proyecto_recurrencia,
    proyecto_rechequeo.id
    ORDER BY 
    id_proyecto_cantidad_servicios ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $cat_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Inician INCIDENT RESPONSE
    public function get_proyectos_incident_response($sector_id, $estados_id, $cat_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,             
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    CASE 
    WHEN pr.id IS NOT NULL THEN
        CONCAT(
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
               AND prx.est = 1 
               AND prx.id <= pr.id),
            '/',
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
               AND prx.est = 1)
        )
    ELSE NULL
END AS posicion_recurrencia,
    IF(proyecto_rechequeo.id, 'SI', 'NO') AS rechequeo,
    CASE 
        WHEN pg.id_proyecto_recurrencia IS NULL THEN 0 
        ELSE pg.id_proyecto_recurrencia 
    END AS id_proyecto_recurrencia,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    GROUP_CONCAT(uas.usu_id SEPARATOR ',') AS usu_id_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    tmc.cat_nom AS categoria
FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id             --  cambio aquí
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto AS ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
LEFT JOIN proyecto_recurrencia pr 
    ON pg.id_proyecto_recurrencia = pr.id
LEFT JOIN proyecto_rechequeo 
    ON pg.id = proyecto_rechequeo.id_proyecto_gestionado
WHERE pcs.est = 1 
  AND pg.estados_id = :estados_id
  AND (
        s.sector_id = :sector_id
        OR pg.cat_id = :cat_id
      )
  AND pg.cat_id = :cat_id
GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom,
    pr.id,
    pr.id_proyecto_cantidad_servicios,
    pg.id_proyecto_recurrencia,
    rechequeo
ORDER BY id_proyecto_cantidad_servicios ASC";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':sector_id', $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(':estados_id', $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(':cat_id', $cat_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //Finaliza INCIDENT RESPONSE


    // INICIAN servicios SOC
    public function get_proyectos_sase($sector_id, $cat_id, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,            --  ahora desde proyecto_gestionado
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    CASE 
    WHEN pr.id IS NOT NULL THEN
        CONCAT(
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
               AND prx.est = 1 
               AND prx.id <= pr.id),
            '/',
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
               AND prx.est = 1)
        )
    ELSE NULL
END AS posicion_recurrencia,
    IF(proyecto_rechequeo.id, 'SI', 'NO') AS rechequeo,
    CASE 
        WHEN pg.id_proyecto_recurrencia IS NULL THEN 0 
        ELSE pg.id_proyecto_recurrencia 
    END AS id_proyecto_recurrencia,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    tmc.cat_nom AS categoria
FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id              --  cambio clave
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
LEFT JOIN proyecto_recurrencia pr 
    ON pg.id_proyecto_recurrencia = pr.id
LEFT JOIN proyecto_rechequeo 
    ON pg.id = proyecto_rechequeo.id_proyecto_gestionado
WHERE s.sector_id = ?
  AND pcs.est = 1 
  AND pg.cat_id = ?
  AND pg.estados_id = ?
GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom,
    pr.id,
    pr.id_proyecto_cantidad_servicios,
    rechequeo,
    pg.id_proyecto_recurrencia
ORDER BY id_proyecto_cantidad_servicios ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $cat_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //FINALIZA servicios SASE

    // INICIAN servicios SOC
    public function get_proyectos_soc($sector_id, $cat_id, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,              --  ahora el creador del proyecto_gestionado
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    CASE 
    WHEN pr.id IS NOT NULL THEN
        CONCAT(
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
               AND prx.est = 1 
               AND prx.id <= pr.id),
            '/',
            (SELECT COUNT(*) FROM proyecto_recurrencia prx 
             WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
               AND prx.est = 1)
        )
    ELSE NULL
END AS posicion_recurrencia,
    IF(proyecto_rechequeo.id, 'SI', 'NO') AS rechequeo,
    CASE 
        WHEN pg.id_proyecto_recurrencia IS NULL THEN 0 
        ELSE pg.id_proyecto_recurrencia 
    END AS id_proyecto_recurrencia,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    GROUP_CONCAT(ua.usu_asignado SEPARATOR ',') AS usu_id_asignado,  -- ← agregá esta línea
    tmc.cat_nom AS categoria
FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id              --  cambio clave
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
LEFT JOIN proyecto_recurrencia pr 
    ON pg.id_proyecto_recurrencia = pr.id          
LEFT JOIN proyecto_rechequeo 
    ON pg.id = proyecto_rechequeo.id_proyecto_gestionado 
WHERE s.sector_id = ?
  AND pcs.est = 1 
  AND pg.cat_id = ?
  AND pg.estados_id = ?
GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom,
    pr.id,
    pr.id_proyecto_cantidad_servicios,
    rechequeo,
    pg.id_proyecto_recurrencia
ORDER BY id_proyecto_cantidad_servicios ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $cat_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //FINALIZAN servicios SOC

    public function get_usuarios_x_proy_y_sector(int $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT DISTINCT
    tm_usuario.usu_nom,
    usuario_proyecto.usu_asignado,
    sectores.sector_nombre,
    sectores.sector_id,
    proyecto_gestionado.estados_id
FROM proyecto_gestionado
LEFT JOIN usuario_proyecto 
    ON usuario_proyecto.id_proyecto_gestionado = proyecto_gestionado.id
LEFT JOIN tm_usuario 
    ON usuario_proyecto.usu_asignado = tm_usuario.usu_id
LEFT JOIN sectores 
    ON tm_usuario.sector_id = sectores.sector_id
WHERE proyecto_gestionado.id = :id_proyecto_gestionado
";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proyecto_gestionado', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_si_proy_recurrencia_is_null($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT IF(id_proyecto_recurrencia IS NULL,'NULO','NO_NULO') AS id_proyecto_recurrencia FROM proyecto_gestionado WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert_descripciones_proyecto_get_id(int $id_proyecto_cantidad_servicios, int $id_proyecto_gestionado, int $usu_crea, string $descripcion_proyecto, string $captura_imagen): array
    {
        $conn = parent::get_conexion();
        $carpeta_hash = uniqid(md5(rand()), true); // Hash único

        $sql = "INSERT INTO descripciones_proyecto 
        (id_proyecto_cantidad_servicios,id_proyecto_gestionado, usu_crea, descripcion_proyecto, captura_imagen, carpeta_documentos_proy)
        VALUES (:id_proy,:id_proyecto_gestionado,  :usu, :desc, :captura, :carpeta)";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proy', $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->bindValue(':id_proyecto_gestionado', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(':usu', $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(':desc', $descripcion_proyecto, PDO::PARAM_STR);
        $stmt->bindValue(':captura', $captura_imagen, PDO::PARAM_STR);
        $stmt->bindValue(':carpeta', $carpeta_hash, PDO::PARAM_STR);
        $stmt->execute();

        return [
            "id" => $conn->lastInsertId(),
            "hash" => $carpeta_hash
        ];
    }

    public function asociar_documentos_a_descripcion(int $id, string $documentos)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE descripciones_proyecto SET documento = :documentos WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':documentos', $documentos, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function finalizar_proyecto(int $estados_id, int $id)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_gestionado SET estados_id=:estados_id WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':estados_id', $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function finalizar_proyecto_tabla_estados_proyecto(int $id_proyecto_gestionado, int $usu_id, int $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO estados_proyecto(id_proyecto_gestionado,usu_id,estados_id) VALUES (:id_proyecto_gestionado, :usu_id, :estados_id)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proyecto_gestionado', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(':estados_id', $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(':usu_id', $usu_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function get_datos_usuario_finalizador_proyecto(int $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
        tm_usuario.usu_nom, 
        sectores.sector_nombre,
        estados_proyecto.fecha_cierre_proyecto
        FROM estados_proyecto 
        LEFT JOIN tm_usuario ON estados_proyecto.usu_id = tm_usuario.usu_id 
        LEFT JOIN sectores ON tm_usuario.sector_id = sectores.sector_id 
        WHERE estados_proyecto.id_proyecto_gestionado = :id_proyecto_gestionado ORDER BY estados_proyecto.fecha_cierre_proyecto DESC LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proyecto_gestionado', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function get_descripciones_proyecto(int $id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    descripciones_proyecto.id,
    descripciones_proyecto.carpeta_documentos_proy,
    descripciones_proyecto.documento,
    descripciones_proyecto.descripcion_proyecto,
    descripciones_proyecto.captura_imagen,
    descripciones_proyecto.eliminado,
    descripciones_proyecto.usu_crea,
    descripciones_proyecto.fech_crea,
    tm_usuario.usu_nom,
    sectores.sector_nombre,
    proyecto_gestionado.estados_id,
    (SELECT smtp_user FROM envio_correo_cliente 
     WHERE envio_correo_cliente.id_descripciones_proyecto = descripciones_proyecto.id
     ORDER BY id DESC LIMIT 1) AS smtp_user, 
    (SELECT status_envio FROM envio_correo_cliente 
     WHERE envio_correo_cliente.id_descripciones_proyecto = descripciones_proyecto.id
     ORDER BY id DESC LIMIT 1) AS status_envio,
    IF(
        (SELECT COUNT(*) FROM envio_correo_cliente 
         WHERE envio_correo_cliente.id_descripciones_proyecto = descripciones_proyecto.id) > 0,
        'SI', 'NO'
    ) AS envio_correo_cliente
FROM descripciones_proyecto 
LEFT JOIN tm_usuario ON descripciones_proyecto.usu_crea = tm_usuario.usu_id 
LEFT JOIN sectores ON tm_usuario.sector_id = sectores.sector_id 
LEFT JOIN proyecto_gestionado ON descripciones_proyecto.id_proyecto_gestionado = proyecto_gestionado.id 
WHERE proyecto_gestionado.id = :id
GROUP BY descripciones_proyecto.id
ORDER BY descripciones_proyecto.id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_archivos_por_id_descripciones_proyecto(int $id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT tm_categoria.cat_nom AS categoria,
                   descripciones_proyecto.carpeta_documentos_proy,
                   descripciones_proyecto.documento
            FROM descripciones_proyecto
            INNER JOIN proyecto_gestionado ON proyecto_gestionado.id = descripciones_proyecto.id_proyecto_gestionado
            INNER JOIN tm_categoria ON tm_categoria.cat_id = proyecto_gestionado.cat_id
            WHERE descripciones_proyecto.id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function delete_descripciones_proyecto(int $id)
    {
        $conn = parent::get_conexion();
        $sql = "DELETE FROM descripciones_proyecto WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function get_proyectos_nuevos_vista_calidad($sector_id, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,            --  ahora desde proyecto_gestionado
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    tmc.cat_nom
FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id              --  cambio clave
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
WHERE 
    s.sector_id = ?
    AND pcs.est = 1 
    AND pg.estados_id = ?
GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom
    ORDER BY pg.fech_inicio IS NULL, pg.fech_inicio ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function get_proyectos_en_proceso_vista_calidad()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    tm_estados.estados_nombre AS estado,
    tm_estados.CatColor AS color_estado,
    pmc.id_pm_calidad AS id_pm_calidad,

    COALESCE(
        pm_concat.pm_calidad_nombres,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                UPPER(LEFT(u.usu_nom, 1)),
                LOWER(SUBSTRING(u.usu_nom, 2))
            )
            SEPARATOR ',<br>'
        )
    ) AS creador_proy,  

    s.sector_nombre,
    s.color AS sector_color,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.refProy,
    pg.estados_id,
    proyecto_recurrencia.posicion_recurrencia,
    pg.titulo,
    prio.prioridad AS prioridad,
    prio.prioridad AS prioridad_nom,

    CASE 
        WHEN proyecto_rechequeo.id_proyecto_gestionado IS NOT NULL THEN 'SI'
        ELSE 'NO'
    END AS rechequeo,

    GROUP_CONCAT(
        CONCAT(
            UPPER(LEFT(uas.usu_nom, 1)),
            LOWER(SUBSTRING(uas.usu_nom, 2))
        )
        SEPARATOR ',<br>'
    ) AS usu_nom_asignado,

    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,

    tmc.cat_nom

FROM proyecto_cantidad_servicios pcs

JOIN proyectos p 
    ON pcs.proy_id = p.proy_id

LEFT JOIN clientes c 
    ON p.client_id = c.client_id

LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id

LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id

LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id

LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id

LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id

LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id

LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id

LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado

LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id

LEFT JOIN proyecto_rechequeo 
    ON proyecto_rechequeo.id_proyecto_gestionado = pg.id

LEFT JOIN proyecto_recurrencia 
    ON pg.id = proyecto_recurrencia.id_proyecto_gestionado

INNER JOIN tm_estados ON tm_estados.estados_id=pg.estados_id

LEFT JOIN (
    SELECT 
        tse.id_proyecto_gestionado,
        MAX(tse.id_pm_calidad) AS id_pm_calidad,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                UPPER(LEFT(u.usu_nom, 1)),
                LOWER(SUBSTRING(u.usu_nom, 2))
            )
            SEPARATOR ',<br>'
        ) AS pm_calidad_nombres
    FROM timesummary_estados tse
    INNER JOIN tm_usuario u 
        ON u.usu_id = tse.usuario_asignado
    WHERE 
        tse.id_pm_calidad IS NOT NULL
        AND tse.est = 1   --  ACÁ VA
    GROUP BY tse.id_proyecto_gestionado
) pm_concat 
ON pm_concat.id_proyecto_gestionado = pg.id

LEFT JOIN (
    SELECT id_proyecto_gestionado, MAX(id) AS id_pm_calidad
    FROM pm_calidad
    GROUP BY id_proyecto_gestionado
) pmc ON pmc.id_proyecto_gestionado = pg.id

WHERE 
    pcs.est = 1 
    AND (pg.estados_id = 1 OR pg.estados_id = 2)
GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom
ORDER BY id_proyecto_cantidad_servicios ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_proyectos_bitacora($sector_id = '')
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    tm_estados.estados_nombre AS estado,
    tm_estados.CatColor AS color_estado,
    pmc.id_pm_calidad AS id_pm_calidad,
    s.sector_nombre,
    s.color AS sector_color,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.refProy AS referencia,
    pg.estados_id,
    IF(proyecto_rechequeo.id,'SI','NO') AS rechequeo,
(
    SELECT CONCAT(
        (SELECT COUNT(*) FROM proyecto_recurrencia prx 
         WHERE prx.id_proyecto_cantidad_servicios = pcs.id 
           AND prx.est = 1 
           AND prx.id <= pg.id_proyecto_recurrencia),
        '/',
        (SELECT COUNT(*) FROM proyecto_recurrencia prx 
         WHERE prx.id_proyecto_cantidad_servicios = pcs.id 
           AND prx.est = 1)
    )
    FROM DUAL
    WHERE pg.id_proyecto_recurrencia IS NOT NULL
) AS posicion_recurrencia,
 COALESCE(
        pm_concat.pm_calidad_nombres,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                UPPER(LEFT(u.usu_nom, 1)),
                LOWER(SUBSTRING(u.usu_nom, 2))
            )
            SEPARATOR ',<br>'
        )
    ) AS creador_proy,
    pg.titulo,
    prio.prioridad AS prioridad,
    prio.prioridad AS prioridad_nom,
    GROUP_CONCAT(
        CONCAT(
            UPPER(LEFT(uas.usu_nom, 1)),
            LOWER(SUBSTRING(uas.usu_nom, 2))
        )
        SEPARATOR ',<br>'
    ) AS usu_nom_asignado,

    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,

    tmc.cat_nom

FROM proyecto_cantidad_servicios pcs

JOIN proyectos p 
    ON pcs.proy_id = p.proy_id

LEFT JOIN clientes c 
    ON p.client_id = c.client_id

LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id

LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id

LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id

LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id

LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id

LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id

LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id

LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado

LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id

LEFT JOIN proyecto_rechequeo 
    ON proyecto_rechequeo.id_proyecto_gestionado = pg.id

LEFT JOIN proyecto_recurrencia 
    ON pg.id = proyecto_recurrencia.id_proyecto_gestionado

INNER JOIN tm_estados ON tm_estados.estados_id=pg.estados_id

LEFT JOIN (
    SELECT 
        tse.id_proyecto_gestionado,
        MAX(tse.id_pm_calidad) AS id_pm_calidad,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                UPPER(LEFT(u.usu_nom, 1)),
                LOWER(SUBSTRING(u.usu_nom, 2))
            )
            SEPARATOR ',<br>'
        ) AS pm_calidad_nombres
    FROM timesummary_estados tse
    INNER JOIN tm_usuario u 
        ON u.usu_id = tse.usuario_asignado
    WHERE 
        tse.id_pm_calidad IS NOT NULL
        AND tse.est = 1   --  ACÁ VA
    GROUP BY tse.id_proyecto_gestionado
) pm_concat 
ON pm_concat.id_proyecto_gestionado = pg.id

LEFT JOIN (
    SELECT id_proyecto_gestionado, MAX(id) AS id_pm_calidad
    FROM pm_calidad
    GROUP BY id_proyecto_gestionado
) pmc ON pmc.id_proyecto_gestionado = pg.id

WHERE 
    pcs.est = 1 
    AND pg.estados_id IN (1, 2, 3, 4, 14, 15, 17, 25, 26)";

        if ($sector_id !== '') {
            $sql .= " AND pg.sector_id = :sector_id";
        }

        $sql .= " GROUP BY 
            pcs.id,
            pcs.proy_id, 
            pcs.numero_servicio, 
            pg.fech_inicio,
            pg.fech_fin,
            p.cantidad_servicios, 
            c.client_rs, 
            u.usu_nom,
            s.sector_nombre,
            s.sector_id,
            tsc.cats_nom,
            tp.pais_nombre,
            pg.id,
            pg.cat_id,
            pg.estados_id,
            pg.titulo,
            prio.id,
            prio.prioridad,
            tmc.cat_nom
        ORDER BY pg.fech_inicio DESC";

        $stmt = $conn->prepare($sql);

        if ($sector_id !== '') {
            $stmt->bindValue(':sector_id', (int)$sector_id, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert_nuevo_pm($id_pm_calidad, $usuario_asignado, $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO timesummary_estados (id_pm_calidad, usuario_asignado, id_proyecto_gestionado, est)
                VALUES (:id_pm_calidad, :usuario_asignado, :id_proyecto_gestionado, 1)
                ON DUPLICATE KEY UPDATE id_pm_calidad = VALUES(id_pm_calidad), est = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_pm_calidad", $id_pm_calidad, PDO::PARAM_INT);
        $stmt->bindValue(":usuario_asignado", $usuario_asignado, PDO::PARAM_INT);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        return $stmt->execute();
    }
    public function get_proyectos_($estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,               --  ahora desde proyecto_gestionado
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    tmc.cat_nom AS categoria
FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id                --  cambio clave
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
WHERE 
    pcs.est = 1 
    AND pg.estados_id = ?
GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom
ORDER BY 
    id_proyecto_cantidad_servicios ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_proyectos_realizados_vista_calidad($estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 

    pm_concat.id_pm_calidad AS id_pm_calidad,  --  agregado

    COALESCE(
        pm_concat.pm_calidad_nombres,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                UPPER(LEFT(u.usu_nom, 1)),
                LOWER(SUBSTRING(u.usu_nom, 2))
            )
            SEPARATOR ',<br>'
        )
    ) AS creador_proy,

    s.sector_nombre,
    s.color AS sector_color,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,

    GROUP_CONCAT(
        DISTINCT CONCAT(
            UPPER(LEFT(uas.usu_nom, 1)),
            LOWER(SUBSTRING(uas.usu_nom, 2))
        )
        SEPARATOR ',<br>'
    ) AS usu_nom_asignado,

    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,

    tmc.cat_nom AS categoria

FROM proyecto_cantidad_servicios pcs

JOIN proyectos p 
    ON pcs.proy_id = p.proy_id

LEFT JOIN clientes c 
    ON p.client_id = c.client_id

LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id

LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id

LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id

LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id

LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id

LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id

LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id

LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado

LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id

--  SUBQUERY PM (igual que las otras)
LEFT JOIN (
    SELECT 
        tse.id_proyecto_gestionado,
        MAX(tse.id_pm_calidad) AS id_pm_calidad,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                UPPER(LEFT(u.usu_nom, 1)),
                LOWER(SUBSTRING(u.usu_nom, 2))
            )
            SEPARATOR ',<br>'
        ) AS pm_calidad_nombres
    FROM timesummary_estados tse
    INNER JOIN tm_usuario u 
        ON u.usu_id = tse.usuario_asignado
    WHERE 
        tse.id_pm_calidad IS NOT NULL
        AND tse.est = 1
    GROUP BY tse.id_proyecto_gestionado
) pm_concat 
ON pm_concat.id_proyecto_gestionado = pg.id

WHERE 
    pcs.est = 1 
    AND pg.estados_id = ?

GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom,
    pm_concat.id_pm_calidad 
    ORDER BY pg.fech_inicio IS NULL DESC, pg.fech_inicio DESC, pcs.id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, htmlspecialchars($estados_id, ENT_QUOTES), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert_proyecto_gestionado(int $id_proyecto_cantidad_servicios, int $cat_id, int $cats_id, int $sector_id, int $usu_crea, string $prioridad_id, int $estados_id, string $titulo, string $descripcion, string $refProy, string $correo_envio_cliente, string $correo_envio_cliente_copias, string $recurrencia, ?string $fech_inicio, ?string $fech_fin, ?string $fech_vantive, ?string $fecha_contrato, ?int $plazo_meses, ?string $posee_licencias, ?string $fecha_vencimiento_licencias, $archivo, $captura_imagen)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO proyecto_gestionado (
            id_proyecto_cantidad_servicios,
            cat_id,
            cats_id,
            sector_id,
            usu_crea,
            prioridad_id,
            estados_id,
            titulo,
            descripcion,
            refProy,
            correo_envio_cliente,
            correo_envio_cliente_copias,
            recurrencia,
            fech_inicio,
            fech_fin,
            fech_vantive,
            fecha_contrato,
            plazo_meses,
            posee_licencias,
            fecha_vencimiento_licencias,
            archivo,
            captura_imagen,
            est
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->bindValue(2, $cat_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $cats_id, PDO::PARAM_INT);
        $stmt->bindValue(4, $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(5, $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(6, $prioridad_id, PDO::PARAM_INT);
        $stmt->bindValue(7, $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(8, trim($titulo), PDO::PARAM_STR);
        $stmt->bindValue(9, trim($descripcion), PDO::PARAM_STR);
        $stmt->bindValue(10, trim($refProy), PDO::PARAM_STR);
        $stmt->bindValue(11, trim($correo_envio_cliente), PDO::PARAM_STR);
        $stmt->bindValue(12, trim($correo_envio_cliente_copias), PDO::PARAM_STR);
        $stmt->bindValue(13, $recurrencia, PDO::PARAM_STR);
        $stmt->bindValue(14, $fech_inicio, is_null($fech_inicio) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(15, $fech_fin, is_null($fech_fin) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(16, $fech_vantive, is_null($fech_vantive) ? PDO::PARAM_NULL : PDO::PARAM_STR);

        $stmt->bindValue(17, $fecha_contrato, is_null($fecha_contrato) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(18, $plazo_meses, is_null($plazo_meses) ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(19, $posee_licencias, is_null($posee_licencias) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(20, $fecha_vencimiento_licencias, is_null($fecha_vencimiento_licencias) ? PDO::PARAM_NULL : PDO::PARAM_STR);

        $stmt->bindValue(21, $archivo, PDO::PARAM_STR);
        $stmt->bindValue(22, $captura_imagen, PDO::PARAM_STR);
        $stmt->bindValue(23, 1, PDO::PARAM_INT); // est activo por defecto
        $stmt->execute();
        return $conn->lastInsertId();
    }

    public function insert_proyecto_pm(int $id_proyecto_gestionado, $horas_pm, $usu_crea, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO pm_calidad (id_proyecto_gestionado,horas_pm,usu_crea,estados_id) VALUES (:id_proyecto_gestionado,:horas_pm,:usu_crea,:estados_id)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proyecto_gestionado', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(':horas_pm', $horas_pm, PDO::PARAM_STR_CHAR);
        $stmt->bindValue(':usu_crea', $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(':estados_id', $estados_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function insert_proyecto_recurrencia(int $id_proyecto_cantidad_servicios, int $cat_id)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO proyecto_recurrencia (id_proyecto_cantidad_servicios,cat_id) VALUES (:id_proyecto_cantidad_servicios,:cat_id)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proyecto_cantidad_servicios', $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->bindValue(':cat_id', $cat_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function insert_usuarios_proyecto(int $id_proyecto_gestionado, $usu_asignado)
    {
        if (empty($usu_asignado)) {
            return;
        }
        $conn = parent::get_conexion();
        $sql = "INSERT INTO usuario_proyecto (id_proyecto_gestionado, usu_asignado)
        SELECT :id_proyecto_gestionado, :usu_asignado
        WHERE NOT EXISTS (
            SELECT 1
            FROM usuario_proyecto
            WHERE id_proyecto_gestionado = :id_proyecto_gestionado
              AND usu_asignado = :usu_asignado
        )
    ";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proyecto_gestionado', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(':usu_asignado', (int)$usu_asignado, PDO::PARAM_INT);
        $stmt->execute();
    }
    public function insertar_usuarios_a_recurrente(int $id_proyecto_gestionado, $usu_asignado)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO usuario_proyecto (id_proyecto_gestionado, usu_asignado)
            VALUES (:id_proyecto_gestionado, :usu_asignado)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proyecto_gestionado', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(':usu_asignado', $usu_asignado);
        $stmt->execute();
    }

    public function insert_dimensionamiento(int $id_proyecto_gestionado, string $hs_dimensionadas, int $usu_crea)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO dimensionamiento (id_proyecto_gestionado, hs_dimensionadas, usu_crea) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(2, trim($hs_dimensionadas), PDO::PARAM_STR);
        $stmt->bindValue(3, $usu_crea, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function get_datos_proyecto_creado(int $id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pg.*, 
    d.hs_dimensionadas,
    CASE 
        WHEN pr.id IS NOT NULL THEN
            CONCAT(
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                 WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                   AND prx.est = 1 
                   AND prx.id <= pr.id),
                '/',
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                 WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                   AND prx.est = 1)
            )
        ELSE NULL
    END AS posicion_recurrencia
    FROM proyecto_gestionado pg
    LEFT JOIN dimensionamiento d 
        ON pg.id = d.id_proyecto_gestionado
    LEFT JOIN proyecto_recurrencia pr
        ON pg.id_proyecto_recurrencia = pr.id
    WHERE pg.id = ?
    AND pg.est = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function finalizar_proyecto_sin_implementar_proyecto_gestionado(int $id_proyecto_gestionado, int $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_gestionado SET estados_id=?, est=0 WHERE id_proyecto_gestionado=? AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function update_proyecto(
        PDO $conn,              // ← conexión compartida
        int $id,
        int $cat_id,
        int $cats_id,
        int $sector_id,
        int $usu_id,
        int $usu_crea,
        int $prioridad_id,
        string $titulo,
        string $descripcion,
        string $refProy,
        string $correo_envio_cliente,
        string $correo_envio_cliente_copias,
        string $recurrencia,
        string $fech_inicio,
        string $fech_fin,
        string $fech_vantive,
        ?string $fecha_contrato,
        int|string|null $plazo_meses,
        ?string $posee_licencias,
        ?string $fecha_vencimiento_licencias
    ) {
        try {
            // Normalizar valores opcionales ('' o 'null' => NULL)
            $plazo_meses = ($plazo_meses === null || $plazo_meses === '' || $plazo_meses === 'null')
                ? null
                : (int) $plazo_meses;

            $posee_licencias = ($posee_licencias === null || $posee_licencias === '' || $posee_licencias === 'null')
                ? null
                : $posee_licencias;

            $fecha_contrato = ($fecha_contrato === null || $fecha_contrato === '' || $fecha_contrato === 'null')
                ? null
                : $fecha_contrato;

            $fecha_vencimiento_licencias = ($fecha_vencimiento_licencias === null || $fecha_vencimiento_licencias === '' || $fecha_vencimiento_licencias === 'null')
                ? null
                : $fecha_vencimiento_licencias;

            $sql = "UPDATE proyecto_gestionado 
            SET cat_id = :cat_id,
                cats_id = :cats_id,
                sector_id = :sector_id,
                usu_crea = :usu_crea,
                prioridad_id = :prioridad_id,
                titulo = :titulo,
                descripcion = :descripcion,
                refProy = :refProy,
                correo_envio_cliente = :correo_envio_cliente,
                correo_envio_cliente_copias = :correo_envio_cliente_copias,
                recurrencia = :recurrencia,
                fech_inicio = :fech_inicio,
                fech_fin = :fech_fin,
                fech_vantive = :fech_vantive,
                fecha_contrato = :fecha_contrato,
                plazo_meses = :plazo_meses,
                posee_licencias = :posee_licencias,
                fecha_vencimiento_licencias = :fecha_vencimiento_licencias
            WHERE id = :id
              AND est = 1";

            $stmt = $conn->prepare($sql);

            $stmt->bindValue(':cat_id', $cat_id, PDO::PARAM_INT);
            $stmt->bindValue(':cats_id', $cats_id, PDO::PARAM_INT);
            $stmt->bindValue(':sector_id', $sector_id, PDO::PARAM_INT);
            $stmt->bindValue(':usu_crea', $usu_crea, PDO::PARAM_INT);
            $stmt->bindValue(':prioridad_id', $prioridad_id, PDO::PARAM_INT);
            $stmt->bindValue(':titulo', trim($titulo), PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', trim($descripcion), PDO::PARAM_STR);
            $stmt->bindValue(':refProy', trim($refProy), PDO::PARAM_STR);
            $stmt->bindValue(':correo_envio_cliente', trim($correo_envio_cliente), PDO::PARAM_STR);
            $stmt->bindValue(':correo_envio_cliente_copias', trim($correo_envio_cliente_copias), PDO::PARAM_STR);
            $stmt->bindValue(':recurrencia', $recurrencia, PDO::PARAM_STR);
            $stmt->bindValue(':fech_inicio', $fech_inicio ?: null, $fech_inicio ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':fech_fin', $fech_fin ?: null, $fech_fin ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':fech_vantive', $fech_vantive ?: null, $fech_vantive ? PDO::PARAM_STR : PDO::PARAM_NULL);

            $stmt->bindValue(':fecha_contrato', $fecha_contrato, $fecha_contrato === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindValue(':plazo_meses', $plazo_meses, $plazo_meses === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $stmt->bindValue(':posee_licencias', $posee_licencias, $posee_licencias === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindValue(':fecha_vencimiento_licencias', $fecha_vencimiento_licencias, $fecha_vencimiento_licencias === null ? PDO::PARAM_NULL : PDO::PARAM_STR);

            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            $stmt->execute();
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Error en update_proyecto: " . $e->getMessage());
            throw $e;
        }
    }


    public function update_usuarios_asignados(
        PDO $conn,
        int $id_proyecto_gestionado,
        array $usuarios_ids
    ) {
        try {
            // Eliminar todos los usuarios asignados actualmente
            $sqlDelete = "DELETE FROM usuario_proyecto WHERE id_proyecto_gestionado = :id";
            $stmtDelete = $conn->prepare($sqlDelete);
            $stmtDelete->bindValue(':id', $id_proyecto_gestionado, PDO::PARAM_INT);
            $stmtDelete->execute();

            // Insertar los nuevos usuarios asignados (si hay)
            if (!empty($usuarios_ids)) {
                $sqlInsert = "INSERT INTO usuario_proyecto (id_proyecto_gestionado, usu_asignado)
                          VALUES (:id, :usu_id)";
                $stmtInsert = $conn->prepare($sqlInsert);

                foreach ($usuarios_ids as $usu_id) {
                    $stmtInsert->bindValue(':id', $id_proyecto_gestionado, PDO::PARAM_INT);
                    $stmtInsert->bindValue(':usu_id', (int) $usu_id, PDO::PARAM_INT);
                    $stmtInsert->execute();
                }
            }

            return true;
        } catch (PDOException $e) {
            error_log("Error en update_usuarios_asignados: " . $e->getMessage());
            return false;
        }
    }

    public function update_hs_dimensionadas(
        PDO $conn,
        int $id_proyecto_gestionado,
        string $hs_dimensionadas,
        int $usu_crea
    ) {
        try {
            $sql = "UPDATE dimensionamiento 
                SET hs_dimensionadas = :hs_dimensionadas,
                    usu_crea = :usu_crea
                WHERE id_proyecto_gestionado = :id";

            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':hs_dimensionadas', trim($hs_dimensionadas), PDO::PARAM_STR);
            $stmt->bindValue(':usu_crea', $usu_crea, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id_proyecto_gestionado, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("ERROR update_hs_dimensionadas: " . $e->getMessage());
            return false;
        }
    }

    public function finalizar_proyecto_sin_implementar_proyecto_cantidad_servicios(int $id)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_cantidad_servicios SET est=0 WHERE id=? AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, htmlspecialchars($id, ENT_QUOTES), PDO::PARAM_INT);
        $stmt->execute();
    }
    public function get_combo_categorias_x_sector(int $sector_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT cat_id, cat_nom FROM tm_categoria WHERE sector_id = ? AND est = 1 ORDER BY cat_nom";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function get_combo_subcategorias_x_sector(int $sector_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT * FROM tm_subcategoria WHERE sector_id=? AND est=1 ORDER BY cats_nom ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, htmlspecialchars($sector_id, ENT_QUOTES), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_sectores()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT sector_id, sector_nombre, color FROM sectores WHERE sector_id != 9 AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_combo_prioridad_proy_nuevo_eh()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT * FROM prioridad";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_datos_proyecto_x_proy_id($proy_id, $id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT clientes.client_rs, proyectos.refPro, proyectos.recurrencia 
        AS recurrencia_original, proyectos_contador_recurrencia.recurrencia, 
        tm_usuario.usu_nom, sectores.sector_nombre FROM proyectos 
        LEFT JOIN clientes ON proyectos.client_id=clientes.client_id 
        LEFT JOIN proyectos_contador_recurrencia 
        ON proyectos.proy_id=proyectos_contador_recurrencia.proy_id 
        LEFT JOIN tm_usuario ON proyectos.usu_crea=tm_usuario.usu_id 
        LEFT JOIN sectores ON tm_usuario.sector_id=sectores.sector_id 
        WHERE proyectos.proy_id=? 
        AND proyectos_contador_recurrencia.id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function get_primer_recurrencia($proy_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT recurrencia FROM proyectos_contador_recurrencia WHERE proy_id=? ORDER BY id ASC LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function get_data_proyecto_cantidad_servicios($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT * FROM proyecto_cantidad_servicios WHERE id=? AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function inactivar_host_x_id($usu_crea, $id_proyecto_gestionado, $host_id)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE hosts SET est=0, usu_crea=? WHERE id_proyecto_gestionado=? AND host_id=? AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(2, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(3, $host_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function inactivar_todos_los_host_x_id_proyecto_cantidad_servicios($usu_crea, $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE hosts SET est=0, usu_crea=? WHERE id_proyecto_gestionado=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(2, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function activar_host_x_id($usu_crea, $id_proyecto_gestionado, $host_id)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE hosts SET est=1, usu_crea=? WHERE id_proyecto_gestionado=? AND host_id=? AND est=0";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(2, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(3, $host_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function get_host_proy_borrador($id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT * FROM hosts WHERE id_proyecto_gestionado=? AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function hostExiste(
        int $idProyecto,
        string $tipo,
        string $host
    ): bool {
        $conn = parent::get_conexion();

        $sql = "SELECT 1
        FROM hosts
        WHERE id_proyecto_gestionado = ?
          AND tipo = ?
          AND host = ?
          AND est = 1
        LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$idProyecto, $tipo, $host]);
        return (bool) $stmt->fetchColumn();
    }

    public function get_hosts_proy($id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT tipo,host FROM hosts WHERE id_proyecto_gestionado=:id_proyecto_gestionado AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_total_hosts_proy($id_proyecto_gestionado) //Proximo a configurar para ver total de hosts
    {
        $conn = parent::get_conexion();
        $sql = "    SELECT
            SUM(CASE WHEN tipo = 'IP'   THEN 1 ELSE 0 END) AS total_ip,
            SUM(CASE WHEN tipo = 'URL'  THEN 1 ELSE 0 END) AS total_url,
            SUM(CASE WHEN tipo = 'OTROS' THEN 1 ELSE 0 END) AS total_otro,
            SUM(CASE WHEN tipo = 'EQUIPO'  THEN 1 ELSE 0 END) AS total_equipos,
            SUM(CASE WHEN tipo = 'DISPOSITIVO' THEN 1 ELSE 0 END) AS total_dispositivos,
            SUM(CASE WHEN tipo = 'AGENTE' THEN 1 ELSE 0 END) AS total_agentes
            FROM hosts
            WHERE id_proyecto_gestionado = :id_proyecto_gestionado
            AND est = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }



    public function create_proyecto_a_nuevo(int $proy_id, int $sector_id, int $usu_crea, int $contador_id, int $prioridad_id, $documento, string $fecha_ini, string $fecha_fin)
    {
        $conn = parent::get_conexion();
        if ($documento == null) {
            $sql = "INSERT INTO proyecto_iniciado (proy_id, sector_id, usu_crea, contador_id, prioridad_id, documento, fecha_ini, fecha_fin, est)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
            $stmt->bindValue(2, $sector_id, PDO::PARAM_INT);
            $stmt->bindValue(3, $usu_crea, PDO::PARAM_INT);
            $stmt->bindValue(4, $contador_id, PDO::PARAM_INT);
            $stmt->bindValue(5, $prioridad_id, PDO::PARAM_INT);
            $stmt->bindValue(6, null); // Guardás solo la ruta relativa
            $stmt->bindValue(7, $fecha_ini);
            $stmt->bindValue(8, $fecha_fin);
            $stmt->execute();
        } else {
            $hash_doc = md5(uniqid(rand(), true));
            $extension = strtolower(pathinfo($documento['name'], PATHINFO_EXTENSION));
            $nombreArchivo = $hash_doc . '.' . $extension;

            $carpeta = __DIR__ . "/../../View/Home/Public/uploads";
            $rutaRelativa = $nombreArchivo;
            $rutaCompleta = $carpeta . '/' . $nombreArchivo;

            // Crear carpeta si no existe
            if (!file_exists($carpeta)) {
                mkdir($carpeta, 0777, true);
            }

            // Guardar archivo
            if (move_uploaded_file($documento['tmp_name'], $rutaCompleta)) {
                $sql = "INSERT INTO proyecto_iniciado (proy_id, sector_id, usu_crea, contador_id, prioridad_id, documento, fecha_ini, fecha_fin, est)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
                $stmt = $conn->prepare($sql);
                $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
                $stmt->bindValue(2, $sector_id, PDO::PARAM_INT);
                $stmt->bindValue(3, $usu_crea, PDO::PARAM_INT);
                $stmt->bindValue(4, $contador_id, PDO::PARAM_INT);
                $stmt->bindValue(5, $prioridad_id, PDO::PARAM_INT);
                $stmt->bindValue(6, $rutaRelativa); // Guardás solo la ruta relativa
                $stmt->bindValue(7, $fecha_ini);
                $stmt->bindValue(8, $fecha_fin);
                $stmt->execute();
            } else {
                throw new Exception("No se pudo guardar el archivo");
            }
        }
    }

    public function get_sector_x_proy($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT sector_id FROM proyecto_gestionado WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function get_usuarios_x_sector($sector_id)
    {
        $conn = parent::get_conexion();
        $usu_session = $_SESSION['usu_id'];
        if ($sector_id == 5) {
            $sql = "SELECT 
                tm_usuario.usu_id,
                tm_usuario.usu_correo,
                CONCAT(
                    UPPER(LEFT(tm_usuario.usu_nom, 1)),
                    LOWER(SUBSTRING(tm_usuario.usu_nom, 2))
                ) AS usu_nom,
                sectores.sector_nombre
            FROM tm_usuario
            LEFT JOIN sectores 
                ON tm_usuario.sector_id = sectores.sector_id
            WHERE sectores.sector_nombre IS NOT NULL
                AND tm_usuario.usu_id NOT IN (82,105)
                AND tm_usuario.usu_id != ?
                AND tm_usuario.sector_id != 9
                AND tm_usuario.est = 1";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1, $usu_session, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $sql = "SELECT 
            tm_usuario.usu_id,
            tm_usuario.usu_correo,
            CONCAT(
                UPPER(LEFT(tm_usuario.usu_nom, 1)),
                LOWER(SUBSTRING(tm_usuario.usu_nom, 2))
            ) AS usu_nom,
            sectores.sector_nombre
        FROM tm_usuario
        LEFT JOIN sectores 
            ON tm_usuario.sector_id = sectores.sector_id
        WHERE tm_usuario.sector_id = ?
          AND sectores.sector_nombre IS NOT NULL
          AND tm_usuario.usu_id NOT IN(82,102,103,104,105,127) /*usuarios dev, Ari,Dani,Test M, Test Mau Soc*/ 
          AND tm_usuario.usu_id != ?
          AND tm_usuario.est = 1";

            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1, $sector_id, PDO::PARAM_INT);
            $stmt->bindValue(2, $usu_session, PDO::PARAM_INT);
            $stmt->execute();
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_usuarios_x_sector_edicion_parcial($sector_id, $excluir_session = true)
    {
        $conn = parent::get_conexion();
        $usu_session = $_SESSION['usu_id'];
        $filtro_session = $excluir_session ? "AND tm_usuario.usu_id != :usu_session" : "";

        if ($sector_id == 5) {
            $sql = "SELECT 
        tm_usuario.usu_id,
        tm_usuario.usu_correo,
        CONCAT(
            UPPER(LEFT(tm_usuario.usu_nom, 1)),
            LOWER(SUBSTRING(tm_usuario.usu_nom, 2))
        ) AS usu_nom,
        sectores.sector_nombre
    FROM tm_usuario
    LEFT JOIN sectores 
        ON tm_usuario.sector_id = sectores.sector_id
    WHERE sectores.sector_nombre IS NOT NULL
      AND tm_usuario.usu_id NOT IN (82,105) /*usuarios dev, Test Mau Soc*/ 
      $filtro_session
      AND tm_usuario.est = 1";
            $stmt = $conn->prepare($sql);
        } else {
            $sql = "SELECT 
        tm_usuario.usu_id,
        tm_usuario.usu_correo,
        CONCAT(
            UPPER(LEFT(tm_usuario.usu_nom, 1)),
            LOWER(SUBSTRING(tm_usuario.usu_nom, 2))
        ) AS usu_nom,
        sectores.sector_nombre
    FROM tm_usuario
    LEFT JOIN sectores 
        ON tm_usuario.sector_id = sectores.sector_id
    WHERE tm_usuario.sector_id = :sector_id
      AND sectores.sector_nombre IS NOT NULL
      AND tm_usuario.usu_id NOT IN(82,102,103,104,105) /*usuarios dev, Ari,Dani,Test M, Test Mau Soc*/ 
      $filtro_session
      AND tm_usuario.est = 1";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':sector_id', $sector_id, PDO::PARAM_INT);
        }

        if ($excluir_session) {
            $stmt->bindValue(':usu_session', $usu_session, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete_proyecto_a_nuevo($proy_id)
    {
        $conn = parent::get_conexion();
        $sql = "DELETE FROM proyectos WHERE proy_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function delete_proyecto_a_nuevo_proyectos_contador_recurrencia($proy_id)
    {
        $conn = parent::get_conexion();
        $sql = "DELETE FROM proyectos_contador_recurrencia WHERE proy_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $proy_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    function get_pm($usu_crea)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT usu_crea FROM pm_calidad WHERE usu_crea = :usu_crea";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':usu_crea', $usu_crea, PDO::PARAM_INT);
        $stmt->execute();
    }

    function tomar_proyecto($usu_id, $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO usuario_proyecto (id_proyecto_gestionado, usu_asignado) 
        VALUES (:id_proyecto_gestionado, :usu_asignado)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proyecto_gestionado', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(':usu_asignado', $usu_id, PDO::PARAM_INT);
        $stmt->execute();
    }


    public function get_datos_proyecto_gestionado($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT proyecto_gestionado.*, DATE_FORMAT(proyecto_gestionado.fech_inicio, '%d-%m-%Y') AS fech_inicio, DATE_FORMAT(proyecto_gestionado.fech_fin, '%d-%m-%Y') AS fech_fin, 
        proyecto_recurrencia.posicion_recurrencia, 
        tm_categoria.cat_nom, tm_subcategoria.cats_nom, if(proyecto_rechequeo.id, 'SI','NO') AS rechequeo, proyecto_rechequeo.tipo_rechequeo,
        if(workshop.est = 1,'SI','NO') AS workshop, dimensionamiento.hs_dimensionadas AS dimensionamiento, tm_estados.estados_nombre AS estado,
        tm_estados.CatColor AS color_estado FROM proyecto_gestionado 
        LEFT JOIN tm_categoria ON proyecto_gestionado.cat_id = tm_categoria.cat_id 
        LEFT JOIN tm_subcategoria ON proyecto_gestionado.cats_id = tm_subcategoria.cats_id 
        LEFT JOIN proyecto_rechequeo ON proyecto_rechequeo.id_proyecto_gestionado=proyecto_gestionado.id 
        LEFT JOIN proyecto_recurrencia ON proyecto_gestionado.id=proyecto_recurrencia.id_proyecto_gestionado 
        LEFT JOIN workshop ON proyecto_gestionado.id=workshop.id_proyecto_gestionado 
        LEFT JOIN dimensionamiento ON proyecto_gestionado.id=dimensionamiento.id_proyecto_gestionado
        INNER JOIN tm_estados ON tm_estados.estados_id=proyecto_gestionado.estados_id
        WHERE proyecto_gestionado.id = :id AND proyecto_gestionado.est = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }


    public function grafico_get_total_servicios($sector_id)
    {
        $conn = parent::get_conexion();

        if ($sector_id != 4 && $sector_id != 9) {
            $sql = "SELECT 
                    tm_categoria.cat_nom,
                    sectores.sector_nombre,
                    COUNT(pg.id) AS total
                FROM proyecto_gestionado pg
                INNER JOIN tm_categoria ON pg.cat_id = tm_categoria.cat_id
                INNER JOIN sectores ON pg.sector_id = sectores.sector_id
                WHERE pg.estados_id = 4
                AND (pg.sector_id = :sector_id OR pg.cat_id = 26)
                GROUP BY pg.cat_id, pg.sector_id
                ORDER BY total DESC";

            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':sector_id', $sector_id, PDO::PARAM_INT);
        } else {
            // Calidad ve todo
            $sql = "SELECT 
                    tm_categoria.cat_nom,
                    sectores.sector_nombre,
                    COUNT(pg.id) AS total
                FROM proyecto_gestionado pg
                INNER JOIN tm_categoria ON pg.cat_id = tm_categoria.cat_id
                INNER JOIN sectores ON pg.sector_id = sectores.sector_id
                WHERE pg.estados_id = 4
                GROUP BY pg.cat_id, pg.sector_id
                ORDER BY total DESC";

            $stmt = $conn->prepare($sql);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function grafico_get_total_servicios_por_sector()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT COUNT(proyecto_gestionado.id) AS total, 
        sectores.sector_nombre AS sector_nombre,
        sectores.color AS sector_color
        FROM proyecto_gestionado INNER JOIN sectores 
        ON proyecto_gestionado.sector_id=sectores.sector_id 
        WHERE proyecto_gestionado.estados_id=4 
        GROUP BY sectores.sector_id, sectores.sector_nombre, sectores.color";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_proyectos_total()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    c.client_id,
    c.client_rs,
    COUNT(DISTINCT pg.id) AS cantidad_proyectos
FROM clientes c
LEFT JOIN proyectos p 
    ON p.client_id = c.client_id
LEFT JOIN proyecto_cantidad_servicios pcs 
    ON pcs.proy_id = p.proy_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
WHERE pcs.est = 1  AND pg.estados_id NOT IN (16,17)
GROUP BY c.client_id, c.client_rs
ORDER BY cantidad_proyectos DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_proyectos_total_excel_x_sector($sector_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    c.client_id, 
    c.client_rs, 
    COUNT(DISTINCT pg.id) AS cantidad_proyectos
    FROM clientes c
    LEFT JOIN proyectos p ON p.client_id = c.client_id
    LEFT JOIN proyecto_cantidad_servicios pcs ON pcs.proy_id = p.proy_id
    LEFT JOIN proyecto_gestionado pg ON pg.id_proyecto_cantidad_servicios = pcs.id
    LEFT JOIN tm_categoria tc ON pg.cat_id = tc.cat_id
    LEFT JOIN sectores s ON pg.sector_id = s.sector_id
    WHERE (s.sector_id = :sector_id OR tc.cat_id = 26) AND pg.estados_id NOT IN (16,17)
    AND pcs.est = 1
    GROUP BY c.client_id, c.client_rs
    ORDER BY cantidad_proyectos DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_proyectos_total_excel($fecha_desde = null, $fecha_hasta = null)
    {
        $conn = parent::get_conexion();
        $sector_id = $_SESSION['sector_id'] ?? null;
        $sql = "SELECT 
                c.client_id,
                c.client_rs,
                tc.cat_nom AS categoria,
                COUNT(DISTINCT pg.id) AS cantidad_proyectos
            FROM clientes c
            LEFT JOIN proyectos p ON p.client_id = c.client_id
            LEFT JOIN proyecto_cantidad_servicios pcs ON pcs.proy_id = p.proy_id
            LEFT JOIN proyecto_gestionado pg ON pg.id_proyecto_cantidad_servicios = pcs.id
            LEFT JOIN tm_categoria tc ON pg.cat_id = tc.cat_id
            WHERE pcs.est = 1 AND pg.estados_id NOT IN(15,16,17)";
        if (!empty($fecha_desde) && !empty($fecha_hasta)) {
            $sql .= " AND pg.fech_inicio BETWEEN :fecha_desde AND :fecha_hasta";
        }
        if (!empty($sector_id) && $sector_id != 4) {
            $sql .= " AND pg.sector_id = :sector_id";
        }
        $sql .= " GROUP BY c.client_id, c.client_rs, tc.cat_nom
              ORDER BY c.client_rs, tc.cat_nom";
        $stmt = $conn->prepare($sql);
        if (!empty($fecha_desde) && !empty($fecha_hasta)) {
            $stmt->bindValue(":fecha_desde", $fecha_desde, PDO::PARAM_STR);
            $stmt->bindValue(":fecha_hasta", $fecha_hasta, PDO::PARAM_STR);
        }
        if (!empty($sector_id) && $sector_id != 4) {
            $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_proyectos_total_x_client_id($client_id, $sector_id, $mostrar_historico = false)
    {
        $conn = parent::get_conexion();

        $sql = "SELECT  
        pg.id,
        pg.titulo,
        pg.fech_vantive,
        pg.fech_crea,
        pg.refProy AS referencia,
        pg.fech_fin,
        pg.fech_inicio,
        dimensionamiento.hs_dimensionadas AS dimensionamiento,
        s.sector_nombre,
        s.color AS sector_color,
        c.cat_nom AS producto,
        cl.client_cuit AS cuit,
        cl.client_rs AS cliente,
        tm_estados.estados_nombre AS estado,
        tm_estados.CatColor AS estado_color,
        pcs.id AS id_proyecto_cantidad_servicios,
        (
            SELECT CONCAT(
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pcs.id 
                AND prx.est = 1 
                AND prx.id <= prc.id),
                '/',
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pcs.id 
                AND prx.est = 1)
            )
            FROM DUAL
            WHERE prc.id IS NOT NULL
        ) AS posicion_recurrencia,
        IF(pr.id IS NULL, NULL, 'SI') AS rechequeo,
        pr.id_proyecto_gestionado_origen AS rechequeo_de,  
        SUM(CASE WHEN hosts.tipo = 'IP' THEN 1 ELSE 0 END) AS ips,
        SUM(CASE WHEN hosts.tipo = 'URL' THEN 1 ELSE 0 END) AS urls,
        SUM(CASE WHEN hosts.tipo = 'DISPOSITIVO' THEN 1 ELSE 0 END) AS dispositivos,
        SUM(CASE WHEN hosts.tipo = 'AGENTE' THEN 1 ELSE 0 END) AS agentes,
        SUM(CASE WHEN hosts.tipo = 'EQUIPO' THEN 1 ELSE 0 END) AS equipos,
        SUM(CASE WHEN hosts.tipo NOT IN ('IP','URL','DISPOSITIVO','AGENTE','EQUIPO', 'APLICACION') THEN 1 ELSE 0 END) AS otros
    FROM proyecto_gestionado pg
    LEFT JOIN sectores s ON pg.sector_id = s.sector_id
    LEFT JOIN tm_categoria c ON pg.cat_id = c.cat_id
    LEFT JOIN proyecto_cantidad_servicios pcs ON pg.id_proyecto_cantidad_servicios = pcs.id
    LEFT JOIN proyectos p ON pcs.proy_id = p.proy_id
    LEFT JOIN proyecto_recurrencia prc ON pg.id = prc.id_proyecto_gestionado
    LEFT JOIN clientes cl ON p.client_id = cl.client_id
    LEFT JOIN tm_estados ON pg.estados_id = tm_estados.estados_id
    LEFT JOIN proyecto_rechequeo pr ON pg.id = pr.id_proyecto_gestionado
    LEFT JOIN hosts ON pg.id = hosts.id_proyecto_gestionado
    LEFT JOIN dimensionamiento ON dimensionamiento.id_proyecto_gestionado=pg.id
    WHERE cl.client_id = :client_id
    AND (
        (:sector_id = 4) OR (:sector_id = 9) OR (pg.cat_id IN (
            SELECT cat_id FROM tm_categoria WHERE sector_id = :sector_id OR cat_id = 26
        ))
    )";
        if (!$mostrar_historico) {
            $sql .= " AND pg.estados_id NOT IN(16,17)";
        }
        $sql .= " GROUP BY pg.id
              ORDER BY pg.refProy, pg.id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":client_id", $client_id, PDO::PARAM_INT);
        $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getDatosCliente($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT proyecto_gestionado.id, proyecto_gestionado.refProy, clientes.client_rs 
        FROM proyecto_gestionado LEFT JOIN proyecto_cantidad_servicios 
        ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id 
        LEFT JOIN proyectos ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id 
        LEFT JOIN clientes ON proyectos.client_id = clientes.client_id 
        WHERE proyecto_gestionado.id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function get_sectores_x_sector_id($sector_id)
    {
        $conn = parent::get_conexion();

        $ve_todo = in_array((int)$sector_id, [4, 9]);

        $join_pg_sector = !$ve_todo
            ? "AND (pg.sector_id = :sector_id_pg OR tc.cat_id = 26)"
            : "";

        $where_tc_sector = !$ve_todo
            ? "AND (tc.sector_id = :sector_id OR tc.cat_id = 26)"
            : "";

        $sql = "SELECT 
                tc.cat_id,
                tc.cat_nom,
                tc.nombre_ruta,
                s.sector_id,
                COUNT(pg.id) AS total
            FROM tm_categoria tc
            LEFT JOIN sectores s 
                ON tc.sector_id = s.sector_id
            LEFT JOIN proyecto_gestionado pg 
                ON pg.cat_id = tc.cat_id 
                AND pg.estados_id IN (1, 2)
                $join_pg_sector
            WHERE tc.est = 1 
                $where_tc_sector
            GROUP BY 
                tc.cat_id, tc.cat_nom, s.sector_id
            ORDER BY 
                CASE WHEN COUNT(pg.id) > 0 THEN 0 ELSE 1 END,
                COUNT(pg.id) DESC";
        $stmt = $conn->prepare($sql);
        if (!$ve_todo) {
            $stmt->bindValue(':sector_id', $sector_id, PDO::PARAM_INT);
            $stmt->bindValue(':sector_id_pg', $sector_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_proyectos_nuevos_x_sector_inicio($sector_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT COUNT(proyecto_gestionado.id) AS total, tm_categoria.cat_nom FROM proyecto_gestionado LEFT JOIN tm_categoria ON proyecto_gestionado.cat_id = tm_categoria.cat_id WHERE proyecto_gestionado.estados_id = 1 AND proyecto_gestionado.sector_id = :sector_id GROUP BY tm_categoria.cat_nom";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':sector_id', $sector_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function asignar_fecha_proyecto_finalizado_sin_fecha_fin($id, $fech_fin)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_gestionado SET fech_fin=:fech_fin WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':fech_fin', trim($fech_fin), PDO::PARAM_STR);
        $stmt->execute();

        echo json_encode([
            "Status" => $stmt->rowCount() > 0 ? "OK" : "ERROR",
            "rowsAffected" => $stmt->rowCount()
        ]);
    }

    public function get_proyectos_recurrentes($sector_id = null)
    {
        $conn = parent::get_conexion();
        $filtrarSector = ($sector_id !== null && (int) $sector_id !== 4);
        $sql = "SELECT 
                MAX(pg.titulo) AS titulo,
                tc.cat_nom, 
                c.client_rs, 
                sectores.sector_nombre AS sector,
                sectores.color AS sector_color,
                MAX(pg.id) AS id_proyecto_gestionado,  
                pcs.id AS id_proyecto_cantidad_servicios,
                pg.refProy,

                -- Total de recurrencias
                (
                    SELECT COUNT(*)
                    FROM proyecto_recurrencia prx
                    WHERE prx.id_proyecto_cantidad_servicios = pcs.id
                    AND prx.est = 1
                ) AS recurrencias_total,

                -- Utilizadas (activo = 'SI')
                (
                    SELECT COUNT(*)
                    FROM proyecto_recurrencia prx
                    WHERE prx.id_proyecto_cantidad_servicios = pcs.id
                    AND prx.activo = 'SI'
                    AND prx.est = 1
                ) AS recurrencias_utilizadas,

                -- Restantes
                (
                    SELECT COUNT(*)
                    FROM proyecto_recurrencia prx
                    WHERE prx.id_proyecto_cantidad_servicios = pcs.id
                    AND prx.est = 1
                ) -
                (
                    SELECT COUNT(*)
                    FROM proyecto_recurrencia prx
                    WHERE prx.id_proyecto_cantidad_servicios = pcs.id
                    AND prx.activo = 'SI'
                    AND prx.est = 1
                ) AS recurrencias_restantes,

                -- Primer ID pendiente
                (
                    SELECT MIN(pr2.id)
                    FROM proyecto_recurrencia pr2
                    WHERE pr2.id_proyecto_cantidad_servicios = pcs.id
                    AND pr2.activo = 'NO'
                    AND pr2.est = 1
                ) AS conteo_id_recurrencia,

                -- Estado de toma
                CASE 
                    WHEN SUM(CASE WHEN pg.id_proyecto_recurrencia IS NULL THEN 1 ELSE 0 END) > 0 
                        THEN 'NO_TOMADO'
                    ELSE 'SI_TOMADO'
                END AS estado_recurrencia

            FROM proyecto_cantidad_servicios pcs
            JOIN proyectos p 
                ON pcs.proy_id = p.proy_id
            JOIN clientes c 
                ON p.client_id = c.client_id
            LEFT JOIN proyecto_gestionado pg 
                ON pg.id_proyecto_cantidad_servicios = pcs.id
            JOIN tm_categoria tc 
                ON pg.cat_id = tc.cat_id
            JOIN sectores 
                ON pg.sector_id = sectores.sector_id

            -- Solo proyectos y servicios activos
            WHERE pcs.est = 1 
            AND (pg.est = 1 OR pg.est IS NULL)
            " . ($filtrarSector ? "AND pg.sector_id = :sector_id" : "") . "

            GROUP BY tc.cat_nom, c.client_rs, pcs.id
            HAVING recurrencias_total > recurrencias_utilizadas
            ORDER BY pcs.id DESC";
        $stmt = $conn->prepare($sql);
        if ($filtrarSector) {
            $stmt->bindValue(':sector_id', (int) $sector_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function inactivar_proyecto_recurrencia(int $id): void
    {
        $conn = parent::get_conexion();

        // 1. Obtenemos el id_proyecto_gestionado antes de inactivar
        $sqlGet = "SELECT id_proyecto_gestionado FROM proyecto_recurrencia WHERE id = :id AND est = 1";
        $stmtGet = $conn->prepare($sqlGet);
        $stmtGet->bindValue(':id', $id, PDO::PARAM_INT);
        $stmtGet->execute();
        $row = $stmtGet->fetch(PDO::FETCH_ASSOC);

        // 2. Inactivar proyecto_recurrencia
        $sql = "UPDATE proyecto_recurrencia SET est = 0 WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // 3. Si tiene proyecto_gestionado asociado, lo inactivamos también
        if (!empty($row['id_proyecto_gestionado'])) {
            $sqlPG = "UPDATE proyecto_gestionado SET est = 0 WHERE id = :id_pg";
            $stmtPG = $conn->prepare($sqlPG);
            $stmtPG->bindValue(':id_pg', $row['id_proyecto_gestionado'], PDO::PARAM_INT);
            $stmtPG->execute();
        }
    }
    public function get_id_proyecto_recurrencia($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT id_proyecto_recurrencia FROM proyecto_gestionado WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function get_datos_ver_recurrente($id_proyecto_cantidad_servicios)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    COALESCE(NULLIF(TRIM(pg.titulo), ''), 'NO POSEE') AS TITULO,
    COALESCE(NULLIF(TRIM(pg.refProy), ''), 'NO POSEE') AS REFERENCIA,
    COALESCE(NULLIF(TRIM(sectores.sector_nombre), ''), 'NO POSEE') AS SECTOR,
    COALESCE(NULLIF(TRIM(tm_categoria.cat_nom), ''), 'NO POSEE') AS CATEGORIA,
    COALESCE(NULLIF(TRIM(tm_subcategoria.cats_nom), ''), 'NO POSEE') AS TIPO,
    COALESCE(CONCAT(NULLIF(TRIM(d.hs_dimensionadas), ''), 'hs'), 'NO POSEE') AS DIMENSIONAMIENTO,
    COALESCE(NULLIF(TRIM(prioridad.prioridad), ''), 'NO POSEE') AS PRIORIDAD,
    COALESCE(NULLIF(TRIM(creador.usu_correo), ''), 'NO POSEE') AS CREADOR,
    COALESCE(DATE_FORMAT(pg.fech_vantive, '%d-%m-%Y'), 'NO POSEE') AS FECHA_VANTIVE,
    COALESCE(DATE_FORMAT(pg.fech_crea, '%d-%m-%Y'), 'NO POSEE') AS FECHA_CREACION,
    COALESCE(DATE_FORMAT(pg.fecha_contrato, '%d-%m-%Y'), 'NO POSEE') AS FECHA_CONTRATO,
    COALESCE(NULLIF(TRIM(pg.plazo_meses), ''), 'NO POSEE') AS PLAZO_MESES,
    COALESCE(NULLIF(TRIM(pg.posee_licencias), ''), 'NO POSEE') AS POSEE_LICENCIAS,
    COALESCE(DATE_FORMAT(pg.fecha_vencimiento_licencias, '%d-%m-%Y'), 'NO POSEE') AS FECHA_VENCIMIENTO_LICENCIAS,
    COALESCE(NULLIF(GROUP_CONCAT(DISTINCT NULLIF(TRIM(pg.correo_envio_cliente), '') SEPARATOR ','), ''), 'NO POSEE') AS CORREO_ENVIO_CLIENTE,
    COALESCE(NULLIF(GROUP_CONCAT(DISTINCT NULLIF(TRIM(pg.correo_envio_cliente_copias), '') SEPARATOR ','), ''), 'NO POSEE') AS CORREO_ENVIO_CLIENTE_COPIAS,
    CASE 
        WHEN pg.archivo IS NOT NULL AND pg.archivo <> '' 
        THEN 'POSEE' 
        ELSE 'NO POSEE' 
    END AS ARCHIVO,
    CASE 
        WHEN pg.captura_imagen IS NOT NULL AND pg.captura_imagen <> '' 
        THEN 'POSEE' 
        ELSE 'NO POSEE' 
    END AS CAPTURA_IMAGEN
    FROM proyecto_gestionado pg
    LEFT JOIN tm_categoria 
        ON pg.cat_id = tm_categoria.cat_id
    LEFT JOIN tm_subcategoria 
        ON pg.cats_id = tm_subcategoria.cats_id
    LEFT JOIN sectores 
        ON pg.sector_id = sectores.sector_id
    LEFT JOIN tm_usuario AS creador 
        ON pg.usu_crea = creador.usu_id
    LEFT JOIN prioridad 
        ON pg.prioridad_id = prioridad.id
    LEFT JOIN dimensionamiento d
        ON d.id_proyecto_gestionado = pg.id
    WHERE pg.id = (
        SELECT MIN(id)
        FROM proyecto_gestionado
        WHERE id_proyecto_cantidad_servicios = :id_proyecto_cantidad_servicios
    )
    GROUP BY pg.id
    LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_cantidad_servicios", $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Con esto traigo el primer id de proyecto_recurrente para actualizar activo='SI' de proyecto_recurrente
    public function get_primer_id_proyecto_recurrencia($id_proyecto_cantidad_servicios)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT MIN(id) AS id, activo FROM proyecto_recurrencia WHERE id_proyecto_cantidad_servicios =:id_proyecto_cantidad_servicios AND activo='NO' AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_cantidad_servicios", $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function validar_si_es_recurrente($id_proyecto_cantidad_servicios)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
            IF(
                EXISTS(
                    SELECT 1 
                    FROM proyecto_recurrencia 
                    WHERE id_proyecto_cantidad_servicios = :id_proyecto_cantidad_servicios 
                ),
                'SI_RECURRENTE',
                'NO_RECURRENTE'
            ) AS validacion_recurrente";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_cantidad_servicios", $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    //Con esto traigo el primer id de proyecto_gestionado para actualizar el id_proyecto_recurrente de proyecto_gestionado
    public function get_primer_id_proyecto_gestionado($id_proyecto_cantidad_servicios)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT MIN(id) AS id_proyecto_gestionado FROM proyecto_gestionado WHERE id_proyecto_cantidad_servicios=:id_proyecto_cantidad_servicios AND estados_id=14 AND est=1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_cantidad_servicios", $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function get_datos_recurrente_para_insert($id_proyecto_cantidad_servicios)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.cats_id,
    pg.id_proyecto_cantidad_servicios,
    pg.sector_id,
    pg.usu_crea,
    pg.prioridad_id,
    pg.estados_id,
    pg.titulo,
    pg.descripcion,
    pg.refProy,
    pg.recurrencia,
    pg.fech_vantive,
    pg.archivo,
    pg.captura_imagen,
    pg.fech_crea,
    pg.est,
    pg.fecha_contrato,
    pg.plazo_meses,
    pg.posee_licencias,
    pg.fecha_vencimiento_licencias,
    pg.correo_envio_cliente,
    pg.correo_envio_cliente_copias,
    d.hs_dimensionadas,
    pr_first.primer_recurrencia_id
FROM proyecto_gestionado pg
LEFT JOIN (
    SELECT 
        pr.id_proyecto_cantidad_servicios,
        MIN(pr.id) AS primer_recurrencia_id
    FROM proyecto_recurrencia pr
    GROUP BY pr.id_proyecto_cantidad_servicios
) pr_first
    ON pr_first.id_proyecto_cantidad_servicios = pg.id_proyecto_cantidad_servicios
LEFT JOIN dimensionamiento d
    ON d.id_proyecto_gestionado = pg.id
WHERE pg.id_proyecto_cantidad_servicios = :id_proyecto_cantidad_servicios";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_cantidad_servicios", $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert_recurrente_proy_gestionado(
        $id_proyecto_cantidad_servicios,
        $cat_id,
        $cats_id,
        $sector_id,
        $usu_crea,
        $prioridad_id,
        $estados_id,
        $titulo,
        $descripcion,
        $refProy,
        $recurrencia,
        $fech_vantive,
        $archivo,
        $captura_imagen,
        $fech_crea,
        $est,
        $fecha_contrato,
        $plazo_meses,
        $posee_licencias,
        $fecha_vencimiento_licencias,
        $correo_envio_cliente,
        $correo_envio_cliente_copias
    ) {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO proyecto_gestionado (
            id_proyecto_cantidad_servicios,
            cat_id,
            cats_id,
            sector_id,
            usu_crea,
            prioridad_id,
            estados_id,
            titulo,
            descripcion,
            refProy,
            recurrencia,
            fech_vantive,
            archivo,
            captura_imagen,
            fech_crea,
            est,
            fecha_contrato,
            plazo_meses,
            posee_licencias,
            fecha_vencimiento_licencias,
            correo_envio_cliente,
            correo_envio_cliente_copias
        ) VALUES (
            :id_proyecto_cantidad_servicios,
            :cat_id,
            :cats_id,
            :sector_id,
            :usu_crea,
            :prioridad_id,
            :estados_id,
            :titulo,
            :descripcion,
            :refProy,
            :recurrencia,
            :fech_vantive,
            :archivo,
            :captura_imagen,
            :fech_crea,
            :est,
            :fecha_contrato,
            :plazo_meses,
            :posee_licencias,
            :fecha_vencimiento_licencias,
            :correo_envio_cliente,
            :correo_envio_cliente_copias)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_cantidad_servicios", $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->bindValue(":cat_id", $cat_id, PDO::PARAM_INT);
        $stmt->bindValue(":cats_id", $cats_id, PDO::PARAM_INT);
        $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(":usu_crea", $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(":prioridad_id", $prioridad_id, PDO::PARAM_INT);
        $stmt->bindValue(":estados_id", $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(":titulo", $titulo, PDO::PARAM_STR);
        $stmt->bindValue(":descripcion", $descripcion, PDO::PARAM_STR);
        $stmt->bindValue(":refProy", $refProy, PDO::PARAM_STR);
        $stmt->bindValue(":recurrencia", $recurrencia, PDO::PARAM_STR);
        $stmt->bindValue(":fech_vantive", $fech_vantive, PDO::PARAM_STR);
        $stmt->bindValue(":archivo", $archivo, PDO::PARAM_STR);
        $stmt->bindValue(":captura_imagen", $captura_imagen, PDO::PARAM_STR);
        $stmt->bindValue(":fech_crea", $fech_crea, PDO::PARAM_STR);
        $stmt->bindValue(":est", $est, PDO::PARAM_INT);
        $stmt->bindValue(":fecha_contrato", $fecha_contrato, $fecha_contrato === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(":plazo_meses", $plazo_meses, $plazo_meses === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(":posee_licencias", $posee_licencias, $posee_licencias === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(":fecha_vencimiento_licencias", $fecha_vencimiento_licencias, $fecha_vencimiento_licencias === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(":correo_envio_cliente", $correo_envio_cliente, $correo_envio_cliente === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(":correo_envio_cliente_copias", $correo_envio_cliente_copias, $correo_envio_cliente_copias === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->execute();
        return $conn->lastInsertId();
    }
    public function insert_dimensionamiento_recurrente_proy_gestionado($id_proyecto_gestionado, $hs_dimensionadas, $usu_crea)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO dimensionamiento (id_proyecto_gestionado,hs_dimensionadas,usu_crea, est) VALUES (:id_proyecto_gestionado,:hs_dimensionadas, :usu_crea,1)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(":hs_dimensionadas", $hs_dimensionadas, PDO::PARAM_STR);
        $stmt->bindValue(":usu_crea", $usu_crea, PDO::PARAM_INT);
        $stmt->execute();
    }

    //**************************  RECHEQUEOS  ************************************* */

    public function get_datos_para_insert_rechequeo($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT proyecto_gestionado.*, proyecto_recurrencia.posicion_recurrencia, dimensionamiento.hs_dimensionadas as dimensionamiento FROM proyecto_gestionado LEFT JOIN dimensionamiento ON proyecto_gestionado.id=dimensionamiento.id_proyecto_gestionado LEFT JOIN proyecto_recurrencia ON proyecto_gestionado.id=proyecto_recurrencia.id_proyecto_gestionado WHERE proyecto_gestionado.id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert_rechequeo(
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
    ) {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO proyecto_gestionado (
                id_proyecto_cantidad_servicios,
                id_proyecto_recurrencia,
                cat_id,
                cats_id,
                sector_id,
                usu_crea,
                prioridad_id,
                estados_id,
                titulo,
                descripcion,
                refProy,
                fech_vantive,
                archivo,
                captura_imagen
            ) VALUES (
                :id_proyecto_cantidad_servicios,
                :id_proyecto_recurrencia,
                :cat_id,
                :cats_id,
                :sector_id,
                :usu_crea,
                :prioridad_id,
                :estados_id,
                :titulo,
                :descripcion,
                :refProy,
                :fech_vantive,
                :archivo,
                :captura_imagen
            )";
        $stmt = $conn->prepare($sql);
        // 🔹 Bind de todos los valores
        $stmt->bindValue(":id_proyecto_cantidad_servicios", $id_proyecto_cantidad_servicios, PDO::PARAM_INT);
        $stmt->bindValue(":id_proyecto_recurrencia", $id_proyecto_recurrencia, PDO::PARAM_INT);
        $stmt->bindValue(":cat_id", $cat_id, PDO::PARAM_INT);
        $stmt->bindValue(":cats_id", $cats_id, PDO::PARAM_INT);
        $stmt->bindValue(":sector_id", $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(":usu_crea", $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(":prioridad_id", $prioridad_id, PDO::PARAM_INT);
        $stmt->bindValue(":estados_id", $estados_id, PDO::PARAM_INT);
        $stmt->bindValue(":titulo", $titulo, PDO::PARAM_STR);
        $stmt->bindValue(":descripcion", $descripcion, PDO::PARAM_STR);
        $stmt->bindValue(":refProy", $refProy, PDO::PARAM_STR);
        $stmt->bindValue(":fech_vantive", $fech_vantive, PDO::PARAM_STR);
        $stmt->bindValue(":archivo", $archivo, PDO::PARAM_STR);
        $stmt->bindValue(":captura_imagen", $captura_imagen, PDO::PARAM_STR);
        $stmt->execute();
        return $conn->lastInsertId();
    }

    public function update_proyecto_rechequeo_posicion_recurrencia($posicion_recurrencia, $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_rechequeo SET id_proyecto_gestionado=:id_proyecto_gestionado, posicion_recurrencia=:posicion_recurrencia WHERE id_proyecto_gestionado=:id_proyecto_gestionado";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":posicion_recurrencia", $posicion_recurrencia, PDO::PARAM_STR);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function insert_proyecto_rechequeo($id_proyecto_gestionado, $id_proyecto_gestionado_origen, $tipo_rechequeo)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO proyecto_rechequeo (id_proyecto_gestionado,id_proyecto_gestionado_origen, tipo_rechequeo) VALUES (:id_proyecto_gestionado,:id_proyecto_gestionado_origen, :tipo_rechequeo)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(":id_proyecto_gestionado_origen", $id_proyecto_gestionado_origen, PDO::PARAM_INT);
        $stmt->bindValue(":tipo_rechequeo", $tipo_rechequeo, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function get_workshop($id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT * FROM workshop WHERE id_proyecto_gestionado = :id_proyecto_gestionado LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert_workshop($id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO workshop (id_proyecto_gestionado) VALUES (:id_proyecto_gestionado)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function update_workshop($id_proyecto_gestionado, $est)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE workshop SET est=:est WHERE id_proyecto_gestionado=:id_proyecto_gestionado";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":est", $est, PDO::PARAM_INT);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function insert_dimensionamiento_de_rechequeo($id_proyecto_gestionado, $hs_dimensionadas)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO dimensionamiento(id_proyecto_gestionado,hs_dimensionadas) VALUES (:id_proyecto_gestionado,:hs_dimensionadas)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(":hs_dimensionadas", htmlentities($hs_dimensionadas, ENT_QUOTES), PDO::PARAM_STR);
        $stmt->execute();
    }

    public function getClientesConSectorSinContratar() // Clientes con al menos un sector sin contratar (EH, SOC, SASE)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    c.client_id,
    c.client_rs,
    c.client_cuit AS cuit,
    pg.fech_crea,
    s.color AS sector_color,
    GROUP_CONCAT(DISTINCT s.sector_nombre ORDER BY s.sector_nombre SEPARATOR ', ') AS sectores_contratados,
    COUNT(DISTINCT pg.sector_id) AS cantidad_sectores,
    GROUP_CONCAT(DISTINCT sf.sector_nombre ORDER BY sf.sector_nombre SEPARATOR ', ') AS sectores_faltantes,
    GROUP_CONCAT(DISTINCT sf.color ORDER BY sf.sector_nombre SEPARATOR ', ') AS sectores_faltantes_colores
    FROM clientes c
    INNER JOIN proyectos p ON p.client_id = c.client_id
    INNER JOIN proyecto_cantidad_servicios pcs ON pcs.proy_id = p.proy_id
    INNER JOIN proyecto_gestionado pg ON pg.id_proyecto_cantidad_servicios = pcs.id
    INNER JOIN sectores s ON s.sector_id = pg.sector_id
    INNER JOIN sectores sf ON sf.sector_id IN (1,2,3)
        AND sf.sector_id NOT IN (
            SELECT DISTINCT pg2.sector_id
            FROM proyecto_gestionado pg2
            INNER JOIN proyecto_cantidad_servicios pcs2 ON pcs2.id = pg2.id_proyecto_cantidad_servicios
            INNER JOIN proyectos p2 ON p2.proy_id = pcs2.proy_id
            WHERE p2.client_id = c.client_id
            AND pg2.estados_id IN (1,2,3,4,14)
            AND pg2.sector_id IN (1,2,3)
            AND YEAR(pg2.fech_crea) = YEAR(CURDATE())
        )
    WHERE pg.estados_id IN (1,2,3,4,14)
    AND pg.sector_id IN (1,2,3)
    AND YEAR(pg.fech_crea) = YEAR(CURDATE())
    GROUP BY c.client_id, c.client_rs
    HAVING COUNT(DISTINCT pg.sector_id) < 3
    ORDER BY c.client_rs";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_estado_proyecto_gestionado(int $id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT proyecto_gestionado.estados_id FROM proyecto_gestionado WHERE proyecto_gestionado.id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function get_total_estados()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT tm_estados.estados_id, tm_estados.estados_nombre, tm_estados.CatColor, tm_estados.icono FROM tm_estados";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert_envio_correo_cliente(int $id_proyecto_gestionado, int $usu_crea, int $sector_id, string $status_envio)
    {
        $conn = parent::get_conexion();
        $sql = "INSERT INTO envio_correo_cliente (id_proyecto_gestionado, usu_crea, sector_id, status_envio) 
            VALUES (:id_proyecto_gestionado, :usu_crea, :sector_id, :status_envio)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_proyecto_gestionado', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(':usu_crea', $usu_crea, PDO::PARAM_INT);
        $stmt->bindValue(':sector_id', $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(':status_envio', $status_envio, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function get_datos_correo_enviado(int $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT envio_correo_cliente.id,envio_correo_cliente.fech_actualizacion,tm_usuario.usu_correo, sectores.sector_nombre, 
        envio_correo_cliente.status_envio, envio_correo_cliente.ruta_comprimido, 
        envio_correo_cliente.clave_comprimido, 
        DATE_FORMAT(envio_correo_cliente.fech_crea,'%d-%m-%Y %H:%i:%s') AS fech_crea 
        FROM envio_correo_cliente INNER JOIN tm_usuario 
        ON tm_usuario.usu_id = envio_correo_cliente.usu_crea 
        INNER JOIN sectores ON sectores.sector_id = envio_correo_cliente.sector_id 
        WHERE envio_correo_cliente.id_proyecto_gestionado = :id_proyecto_gestionado 
        ORDER BY envio_correo_cliente.id 
        DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_datos_correo_interno_enviado($id_proyecto_gestionado)
    {
        $conn = $this->get_conexion();
        $sql = "SELECT eci.id, eci.id_descripciones_proyecto, eci.id_envio_correo_cliente,
                   eci.correo, eci.status_envio, eci.fech_crea, eci.fech_actualizacion,
                   tu.usu_correo, s.sector_nombre
            FROM envio_correo_interno eci
            LEFT JOIN tm_usuario tu ON tu.usu_id = eci.usu_crea
            LEFT JOIN sectores s ON s.sector_id = eci.sector_id
            WHERE eci.id_proyecto_gestionado = :id
            ORDER BY eci.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_datos_envios_agrupados($id_proyecto_gestionado)
    {
        $conn = $this->get_conexion();
        $sql = "SELECT 
                ecc.id,
                ecc.smtp_user,
                ecc.id_descripciones_proyecto,
                ecc.id_proyecto_gestionado,
                ecc.usu_crea,
                ecc.correo,
                ecc.sector_id,
                ecc.status_envio,
                ecc.ruta_comprimido,
                ecc.clave_comprimido,
                ecc.fech_crea,
                ecc.fech_actualizacion,
                tu.usu_correo,
                s.sector_nombre,
                tu.usu_nom
            FROM envio_correo_cliente ecc
            LEFT JOIN tm_usuario tu ON tu.usu_id = ecc.usu_crea
            LEFT JOIN sectores s ON s.sector_id = ecc.sector_id
            WHERE ecc.id_proyecto_gestionado = :id
            ORDER BY ecc.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_validar_si_tiene_correos_enviados(int $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT COUNT(envio_correo_cliente.id) AS total 
            FROM envio_correo_cliente 
            WHERE envio_correo_cliente.id_proyecto_gestionado = :id_proyecto_gestionado";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function get_documentos_para_envio_correo_cliente(int $id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT descripciones_proyecto.id, 
            envio_correo_cliente.id_descripciones_proyecto,
            descripciones_proyecto.carpeta_documentos_proy, 
            descripciones_proyecto.documento, 
            DATE_FORMAT(descripciones_proyecto.fech_crea, '%d-%m-%Y %H:%i') AS fech_crea 
            FROM descripciones_proyecto 
            LEFT JOIN envio_correo_cliente
    ON envio_correo_cliente.id_proyecto_gestionado = descripciones_proyecto.id_proyecto_gestionado
   AND envio_correo_cliente.id_descripciones_proyecto = descripciones_proyecto.id
            WHERE descripciones_proyecto.id_proyecto_gestionado=:id_proyecto_gestionado 
            AND descripciones_proyecto.documento IS NOT NULL 
            AND TRIM(descripciones_proyecto.documento) != ''
            ORDER BY descripciones_proyecto.id DESC 
            LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id_proyecto_gestionado", $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_datos_cliente_para_envio_correo($id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT proyecto_gestionado.id, proyecto_gestionado.refProy,proyecto_gestionado.correo_envio_cliente,proyecto_gestionado.correo_envio_cliente_copias, clientes.client_rs, tm_pais.pais_id, tm_pais.pais_nombre  
        FROM proyecto_gestionado LEFT JOIN proyecto_cantidad_servicios 
        ON proyecto_gestionado.id_proyecto_cantidad_servicios = proyecto_cantidad_servicios.id 
        LEFT JOIN proyectos ON proyecto_cantidad_servicios.proy_id = proyectos.proy_id 
        LEFT JOIN clientes ON proyectos.client_id = clientes.client_id
        INNER JOIN tm_pais ON tm_pais.pais_id=clientes.pais_id
        WHERE proyecto_gestionado.id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function proyectos_eh()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    tm_categoria.cat_nom AS producto,
    DATE_FORMAT(proyecto_gestionado.fech_crea, '%Y-%m') AS mes,
    COUNT(*) AS total 
FROM proyecto_gestionado
INNER JOIN tm_categoria ON tm_categoria.cat_id = proyecto_gestionado.cat_id 
WHERE proyecto_gestionado.estados_id IN (1,2,3,4) 
AND proyecto_gestionado.sector_id IN (1,5)
AND proyecto_gestionado.fech_crea BETWEEN '2026-01-01' AND '2026-09-30 23:59:59'
AND proyecto_gestionado.est = 1
GROUP BY tm_categoria.cat_id, tm_categoria.cat_nom, DATE_FORMAT(proyecto_gestionado.fech_crea, '%Y-%m')
ORDER BY producto, mes DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return count($datos) > 0 ? $datos : [];
    }

    public function get_datos_para_edicion_parcial_de_proyecto(int $id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT proyecto_gestionado.fech_vantive AS fecha_vantive, 
        proyecto_gestionado.fech_inicio AS inicio, proyecto_gestionado.fech_fin AS fin, 
        proyecto_gestionado.titulo AS titulo, proyecto_gestionado.refProy AS referencia, 
        proyecto_gestionado.correo_envio_cliente AS correo_envio_cliente,
        proyecto_gestionado.cats_id AS tipo, 
        proyecto_gestionado.cat_id AS cat_id,
        proyecto_gestionado.correo_envio_cliente_copias AS correo_envio_cliente_copias, 
        proyecto_gestionado.descripcion,
        proyecto_gestionado.sector_id AS sector_id,
        dimensionamiento.hs_dimensionadas AS dimensionamiento,
        proyecto_gestionado.fecha_contrato AS fecha_contrato,
        proyecto_gestionado.plazo_meses AS plazo_meses,
        proyecto_gestionado.posee_licencias AS posee_licencias,
        DATE_FORMAT(proyecto_gestionado.fech_crea, '%Y-%m-%d') AS fecha_creacion,
        proyecto_gestionado.fecha_vencimiento_licencias AS fecha_vencimiento_licencias
        FROM proyecto_gestionado 
        LEFT JOIN dimensionamiento 
        ON dimensionamiento.id_proyecto_gestionado=proyecto_gestionado.id
        WHERE proyecto_gestionado.id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $datos = $stmt->fetch(PDO::FETCH_ASSOC);
        return $datos ?: [];
    }

    public function update_parcial_pg(int $id, array $datos)
    {
        $conn = parent::get_conexion();
        try {
            $conn->beginTransaction();
            $sql = "UPDATE proyecto_gestionado SET
                    fech_vantive = :fech_vantive,
                    fech_inicio = :fech_inicio,
                    fech_fin = :fech_fin,
                    titulo = :titulo,
                    refProy = :refProy,
                    correo_envio_cliente = :correo_envio_cliente,
                    correo_envio_cliente_copias = :correo_envio_cliente_copias,
                    descripcion = :descripcion,
                    cats_id = :cats_id,
                    
                    fecha_contrato = :fecha_contrato,
                    plazo_meses = :plazo_meses,
                    posee_licencias = :posee_licencias,
                    fecha_vencimiento_licencias = :fecha_vencimiento_licencias
                WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":fech_vantive", $datos['fecha_vantive'] ?: null);
            $stmt->bindValue(":fech_inicio", $datos['inicio'] ?: null);
            $stmt->bindValue(":fech_fin", $datos['fin'] ?: null);
            $stmt->bindValue(":titulo", $datos['titulo']);
            $stmt->bindValue(":refProy", $datos['referencia']);
            $stmt->bindValue(":correo_envio_cliente", $datos['correo_envio_cliente']);
            $stmt->bindValue(":correo_envio_cliente_copias", $datos['correo_envio_cliente_copias']);
            $stmt->bindValue(":descripcion", $datos['descripcion']);
            $stmt->bindValue(":cats_id", $datos['tipo'], PDO::PARAM_INT);

            $stmt->bindValue(":fecha_contrato", $datos['fecha_contrato'] ?: null);
            $stmt->bindValue(":plazo_meses", $datos['plazo_meses'] ?: null);
            $stmt->bindValue(":posee_licencias", $datos['posee_licencias'] ?: null);
            $stmt->bindValue(":fecha_vencimiento_licencias", $datos['fecha_vencimiento_licencias'] ?: null);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $conn->commit();
            return true;
        } catch (PDOException $e) {
            $conn->rollBack();
            error_log($e->getMessage());
            return false;
        }
    }

    public function update_parcial_dimensionamiento(int $id_proyecto, array $datos)
    {
        $conn = parent::get_conexion();
        try {
            $conn->beginTransaction();
            $sql = "UPDATE dimensionamiento SET hs_dimensionadas = :hs_dimensionadas
                WHERE id_proyecto_gestionado = :id_proyecto";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":hs_dimensionadas", $datos['hs_dimensionadas'], PDO::PARAM_STR);
            $stmt->bindValue(":id_proyecto", $id_proyecto, PDO::PARAM_INT);
            $stmt->execute();
            $conn->commit();
            return true;
        } catch (PDOException $e) {
            $conn->rollBack();
            error_log($e->getMessage());
            return false;
        }
    }

    public function getProyectosPreNuevos($sector_id, $estados_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
    pcs.id AS id_proyecto_cantidad_servicios,
    pcs.proy_id, 
    pcs.numero_servicio, 
    DATE_FORMAT(pg.fech_inicio, '%d-%m-%Y') AS fech_inicio,
    DATE_FORMAT(pg.fech_fin, '%d-%m-%Y') AS fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom AS creador_proy,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id AS id_proyecto_gestionado,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id AS prioridad,
    prio.prioridad AS prioridad_nom,
    CASE 
        WHEN pr.id IS NOT NULL THEN
            CONCAT(
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                AND prx.est = 1 
                AND prx.id <= pr.id),
                '/',
                (SELECT COUNT(*) FROM proyecto_recurrencia prx 
                WHERE prx.id_proyecto_cantidad_servicios = pr.id_proyecto_cantidad_servicios
                AND prx.est = 1)
            )
        ELSE NULL
    END AS posicion_recurrencia,
    CASE 
        WHEN pg.id_proyecto_recurrencia IS NULL THEN 0 
        ELSE pg.id_proyecto_recurrencia 
    END AS id_proyecto_recurrencia,
    IF(proyecto_rechequeo.id IS NOT NULL, 'SI', 'NO') AS rechequeo,
    GROUP_CONCAT(uas.usu_nom SEPARATOR ',<br>') AS usu_nom_asignado,
    GROUP_CONCAT(uas.usu_id SEPARATOR ',') AS usu_id_asignado,
    (
        SELECT SUM(d.hs_dimensionadas)
        FROM dimensionamiento d
        WHERE d.id_proyecto_gestionado = pg.id
    ) AS hs_dimensionadas,
    tmc.cat_nom AS categoria
FROM proyecto_cantidad_servicios pcs
JOIN proyectos p 
    ON pcs.proy_id = p.proy_id
LEFT JOIN clientes c 
    ON p.client_id = c.client_id
LEFT JOIN tm_pais tp 
    ON c.pais_id = tp.pais_id
LEFT JOIN proyecto_gestionado pg 
    ON pg.id_proyecto_cantidad_servicios = pcs.id
LEFT JOIN tm_usuario u 
    ON pg.usu_crea = u.usu_id  
LEFT JOIN sectores s 
    ON pg.sector_id = s.sector_id
LEFT JOIN tm_subcategoria tsc 
    ON pg.cats_id = tsc.cats_id
LEFT JOIN tm_categoria tmc 
    ON pg.cat_id = tmc.cat_id
LEFT JOIN prioridad prio 
    ON pg.prioridad_id = prio.id
LEFT JOIN usuario_proyecto ua 
    ON pg.id = ua.id_proyecto_gestionado
LEFT JOIN tm_usuario uas 
    ON ua.usu_asignado = uas.usu_id
LEFT JOIN proyecto_recurrencia pr 
    ON pg.id_proyecto_recurrencia = pr.id
LEFT JOIN proyecto_rechequeo 
    ON pg.id = proyecto_rechequeo.id_proyecto_gestionado

    WHERE s.sector_id = :sector_id
    AND pg.estados_id = :estados_id
    AND pcs.est = 1 

GROUP BY 
    pcs.id,
    pcs.proy_id, 
    pcs.numero_servicio, 
    pg.fech_inicio,
    pg.fech_fin,
    p.cantidad_servicios, 
    c.client_rs, 
    u.usu_nom,
    s.sector_nombre,
    s.sector_id,
    tsc.cats_nom,
    tp.pais_nombre,
    pg.id,
    pg.cat_id,
    pg.estados_id,
    pg.titulo,
    prio.id,
    prio.prioridad,
    tmc.cat_nom,
    pr.id,
    pr.id_proyecto_cantidad_servicios,
    pg.id_proyecto_recurrencia,
    proyecto_rechequeo.id
    ORDER BY pg.fech_inicio IS NULL, pg.fech_inicio ASC, pcs.id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':sector_id', $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(':estados_id', $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return count($datos) > 0 ? $datos : [];
    }

    public function productos_tipos($producto_id)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT productos_tipos.tipo_id,
            tm_categoria.cat_nom AS producto, 
            tm_categoria.est AS producto_estado, tm_subcategoria.cats_nom AS tipo, 
            tm_subcategoria.est AS tipo_estado, productos_tipos.est AS estado_producto_tipo 
            FROM productos_tipos INNER JOIN tm_categoria 
            ON tm_categoria.cat_id=productos_tipos.producto_id 
            INNER JOIN tm_subcategoria 
            ON productos_tipos.tipo_id=tm_subcategoria.cats_id
            WHERE productos_tipos.producto_id = :producto_id
            AND productos_tipos.est = 1 
            AND tm_categoria.est = 1 
            AND tm_subcategoria.est = 1
            ORDER BY tm_categoria.cat_nom, tm_subcategoria.cats_nom";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":producto_id", $producto_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_proyectos_caducados($anios)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT 
                proyecto_gestionado.id,
                proyecto_gestionado.archivo,
                (proyecto_gestionado.captura_imagen IS NOT NULL AND proyecto_gestionado.captura_imagen <> '') AS tiene_captura,
                (descripciones_proyecto.captura_imagen IS NOT NULL AND descripciones_proyecto.captura_imagen <> '') AS desc_tiene_captura,
                (SELECT COUNT(*) FROM hosts WHERE hosts.id_proyecto_gestionado = proyecto_gestionado.id) AS cant_hosts,
                (SELECT COUNT(*)
                    FROM proyecto_recurrencia
                    LEFT JOIN proyecto_gestionado AS pg_rec ON pg_rec.id = proyecto_recurrencia.id_proyecto_gestionado
                    WHERE proyecto_recurrencia.id_proyecto_cantidad_servicios = proyecto_gestionado.id_proyecto_cantidad_servicios
                        AND proyecto_recurrencia.est = 1
                        AND (proyecto_recurrencia.id_proyecto_gestionado IS NULL
                            OR pg_rec.estados_id NOT IN (4, 15, 16, 17))
                ) AS recurrencias_en_curso,
                DATE_FORMAT(
                    IF(YEAR(proyecto_gestionado.fecha_contrato) >= 2000, proyecto_gestionado.fecha_contrato,
                        IF(YEAR(proyecto_gestionado.fech_inicio) >= 2000, proyecto_gestionado.fech_inicio, proyecto_gestionado.fech_crea)
                    ), '%d-%m-%Y') AS fecha_referencia,
                descripciones_proyecto.documento,
                descripciones_proyecto.carpeta_documentos_proy,
                envio_correo_cliente.ruta_comprimido,
                envio_correo_cliente.clave_comprimido
            FROM proyecto_gestionado
            LEFT JOIN descripciones_proyecto 
                ON descripciones_proyecto.id_proyecto_gestionado = proyecto_gestionado.id
            LEFT JOIN envio_correo_cliente 
                ON envio_correo_cliente.id_proyecto_gestionado = proyecto_gestionado.id
            WHERE IF(YEAR(proyecto_gestionado.fecha_contrato) >= 2000, proyecto_gestionado.fecha_contrato,
                    IF(YEAR(proyecto_gestionado.fech_inicio) >= 2000, proyecto_gestionado.fech_inicio, proyecto_gestionado.fech_crea)
                  ) <= DATE_SUB(CURDATE(), INTERVAL ? YEAR)
              AND proyecto_gestionado.estados_id IN (4, 15, 16, 17)
              AND (
                    proyecto_gestionado.eliminado = 'NO'
                 OR (descripciones_proyecto.eliminado = 'NO'
                     AND ((descripciones_proyecto.carpeta_documentos_proy IS NOT NULL AND descripciones_proyecto.carpeta_documentos_proy <> '')
                       OR (descripciones_proyecto.captura_imagen IS NOT NULL AND descripciones_proyecto.captura_imagen <> '')))
                 OR (envio_correo_cliente.clave_comprimido IS NOT NULL AND envio_correo_cliente.clave_comprimido <> '')
              )";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $anios, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function limpiar_clave_comprimido($id_proyecto_gestionado, $ruta_comprimido)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE envio_correo_cliente 
            SET clave_comprimido = NULL 
            WHERE id_proyecto_gestionado = ? 
              AND ruta_comprimido = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(2, $ruta_comprimido, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function marcar_descripcion_eliminada($carpeta_documentos_proy)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE descripciones_proyecto 
            SET eliminado = 'SI' 
            WHERE carpeta_documentos_proy = ? 
              AND eliminado = 'NO'";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $carpeta_documentos_proy, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function delete_hosts_x_proyecto_gestionado($id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "DELETE FROM hosts WHERE id_proyecto_gestionado = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function limpiar_archivo_y_captura_proyecto($id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE proyecto_gestionado 
            SET archivo = NULL, captura_imagen = NULL, eliminado = 'SI' 
            WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function limpiar_capturas_descripciones($id_proyecto_gestionado)
    {
        $conn = parent::get_conexion();
        $sql = "UPDATE descripciones_proyecto 
            SET captura_imagen = NULL, eliminado = 'SI' 
            WHERE id_proyecto_gestionado = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function insert_purga(int $usu_id, int $sector_id, int $anios, int $estados_id)
    {
        $conn = parent::get_conexion();
        $stmt = $conn->prepare("INSERT INTO purgas (usu_id, sector_id, anios, estados_id, fecha) VALUES (?, ?,?, ?, NOW())");
        $stmt->bindValue(1, $usu_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $sector_id, PDO::PARAM_INT);
        $stmt->bindValue(3, $anios, PDO::PARAM_INT);
        $stmt->bindValue(4, $estados_id, PDO::PARAM_INT);
        $stmt->execute();
        return (int) $conn->lastInsertId();
    }
    public function get_purga()
    {
        $conn = parent::get_conexion();
        $sql = "SELECT purgas.id, tm_usuario.usu_correo, sectores.sector_nombre,
                   purgas.anios, purgas.cant_proyectos, purgas.fecha,
                   tm_estados.estados_nombre, tm_estados.CatColor, tm_estados.icono
            FROM purgas
            INNER JOIN tm_usuario ON tm_usuario.usu_id = purgas.usu_id
            INNER JOIN sectores ON sectores.sector_id = purgas.sector_id
            INNER JOIN tm_estados ON tm_estados.estados_id=purgas.estados_id
            ORDER BY purgas.fecha DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return count($data) > 0 ? $data : [];
    }

    public function insert_proyecto_purgado(int $id_purga, int $id_proyecto_gestionado, array $detalle = [])
    {
        $conn = parent::get_conexion();
        $stmt = $conn->prepare("INSERT INTO proyectos_purgados (id_purga, id_proyecto_gestionado, detalle) VALUES (?, ?, ?)");
        $stmt->bindValue(1, $id_purga, PDO::PARAM_INT);
        $stmt->bindValue(2, $id_proyecto_gestionado, PDO::PARAM_INT);
        $stmt->bindValue(3, json_encode($detalle, JSON_UNESCAPED_UNICODE), PDO::PARAM_STR);
        $stmt->execute();
    }

    public function get_detalle_purga(int $id_purga)
    {
        $conn = parent::get_conexion();
        $sql = "SELECT proyectos_purgados.id_proyecto_gestionado,
                   proyecto_gestionado.id_proyecto_cantidad_servicios,
                   proyecto_gestionado.titulo,
                   proyectos_purgados.detalle
            FROM proyectos_purgados
            INNER JOIN proyecto_gestionado ON proyecto_gestionado.id = proyectos_purgados.id_proyecto_gestionado
            WHERE proyectos_purgados.id_purga = ?
            ORDER BY proyectos_purgados.id_proyecto_gestionado";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id_purga, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update_cant_purga(int $id_purga, int $cant)
    {
        $conn = parent::get_conexion();
        $stmt = $conn->prepare("UPDATE purgas SET cant_proyectos = ? WHERE id = ?");
        $stmt->bindValue(1, $cant, PDO::PARAM_INT);
        $stmt->bindValue(2, $id_purga, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function get_total_servicios_comparativo(int $anio, int $sector_id)
    {
        $conn = parent::get_conexion();

        // Calidad (4) y sector 9 ven todo, igual que en grafico_get_total_servicios
        $ve_todo = in_array($sector_id, [4, 9], true);
        $filtro_sector = $ve_todo ? "" : "AND (pg.sector_id = :sector_id OR pg.cat_id = 26)";

        $sql = "SELECT t.cat_nom,
                   t.sector_nombre,
                   SUM(CASE WHEN t.anio = :actual THEN 1 ELSE 0 END) AS total_actual,
                   SUM(CASE WHEN t.anio = :anterior THEN 1 ELSE 0 END) AS total_anterior
            FROM (
                SELECT pg.cat_id,
                       pg.sector_id,
                       tc.cat_nom,
                       s.sector_nombre,
                      YEAR(COALESCE(
                    pg.fecha_cierre_calidad,
                    ep.fecha_cierre,
                    IF(YEAR(pg.fech_fin) >= 2000, pg.fech_fin, NULL),
                    pg.fech_crea
                )) AS anio
                FROM proyecto_gestionado pg
                INNER JOIN tm_categoria tc ON pg.cat_id = tc.cat_id
                INNER JOIN sectores s ON pg.sector_id = s.sector_id
                LEFT JOIN (
                    SELECT id_proyecto_gestionado,
                           MAX(fecha_cierre_proyecto) AS fecha_cierre
                    FROM estados_proyecto
                    WHERE estados_id IN (3, 4)
                    GROUP BY id_proyecto_gestionado
                ) ep ON ep.id_proyecto_gestionado = pg.id
                WHERE pg.estados_id = 4
                $filtro_sector
            ) t
            WHERE t.anio IN (:actual2, :anterior2)
            GROUP BY t.cat_id, t.sector_id, t.cat_nom, t.sector_nombre
            ORDER BY COUNT(*) DESC";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':actual', $anio, PDO::PARAM_INT);
        $stmt->bindValue(':anterior', $anio - 1, PDO::PARAM_INT);
        $stmt->bindValue(':actual2', $anio, PDO::PARAM_INT);
        $stmt->bindValue(':anterior2', $anio - 1, PDO::PARAM_INT);
        if (!$ve_todo) {
            $stmt->bindValue(':sector_id', $sector_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
