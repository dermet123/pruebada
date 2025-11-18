<?php
require_once( '../../core.php' );
access_ensure_project_level( DEVELOPER );

layout_page_header( 'Gráficos Dinámicos' );
layout_page_begin();

// Función para obtener datos desde las tablas del plugin
function obtener_datos_ejecucion_bd() {
    $query = "SELECT 
                tp.nombre as estado,
                tp.peso,
                COALESCE(SUM(e.exitoso), 0) as exitoso,
                COALESCE(SUM(e.bloqueado), 0) as bloqueado,
                COALESCE(SUM(e.fallido), 0) as fallido,
                COALESCE(SUM(e.en_proceso), 0) as en_proceso,
                COALESCE(SUM(e.desestimado), 0) as desestimado,
                COALESCE(SUM(e.no_ejecutado), 0) as no_ejecutado
              FROM " . plugin_table( 'tipos_prueba' ) . " tp
              LEFT JOIN " . plugin_table( 'ejecucion' ) . " e ON tp.id = e.tipo_prueba_id
              WHERE tp.activo = 1
              GROUP BY tp.id, tp.nombre, tp.peso
              ORDER BY tp.id";
    
    $result = db_query($query);
    $datos = array();
    
    while ($row = db_fetch_array($result)) {
        $datos[] = array(
            'estado' => $row['estado'],
            'total_i' => 0,
            'exitoso' => (int)$row['exitoso'],
            'bloqueado' => (int)$row['bloqueado'],
            'fallido' => (int)$row['fallido'],
            'en_proceso' => (int)$row['en_proceso'],
            'desestimado' => (int)$row['desestimado'],
            'no_ejecutado' => (int)$row['no_ejecutado'],
            'total_f' => 0,
            'peso' => (int)$row['peso'],
            'aporte_ola' => 0,
            'avance_ola' => '0%'
        );
    }
    
    return $datos;
}

// Función para calcular campos (igual que antes)
function calcular_campos(&$dato) {
    $dato['total_f'] = $dato['exitoso'] + $dato['bloqueado'] + $dato['fallido'] + 
                       $dato['en_proceso'] + $dato['desestimado'] + $dato['no_ejecutado'];
    $dato['total_i'] = $dato['total_f'];

    $dato['ejecutado'] = $dato['total_f'] - $dato['no_ejecutado'] - $dato['en_proceso'];
    
    $dato['porcentaje_ejecutado'] = ($dato['total_f'] > 0) ? 
        round(($dato['ejecutado'] / $dato['total_f']) * 100, 2) : 0;
    
    $dato['porcentaje_exitoso'] = ($dato['ejecutado'] > 0) ? 
        round((($dato['exitoso'] + $dato['desestimado']) / $dato['ejecutado']) * 100, 2) : 0;
}

// Obtener datos desde BD del plugin
$datos_ejecucion = obtener_datos_ejecucion_bd();

// Aplicar cálculos
foreach ($datos_ejecucion as &$dato) {
    calcular_campos($dato);
}
unset($dato);

$datos_para_js = json_encode($datos_ejecucion);

// El resto de tu código HTML y JavaScript igual...
?>

<!-- Pasar datos mediante data attribute -->
<div id="datosEjecucionGlobal" 
     data-ejecucion='<?php echo htmlspecialchars($datos_para_js, ENT_QUOTES, 'UTF-8'); ?>'
     style="display: none;">
</div>

<!-- Tu HTML existente para los modales y gráficos -->
<!-- ... -->