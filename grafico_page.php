<?php
require_once( 'core.php' );

//access_ensure_project_level( config_get( 'view_summary_threshold' ) );

//Trabajo este es el header
layout_page_header( 'Funciona' );

// Trabajo menu lateral y encabezado en layout_api.php
layout_page_begin( __FILE__ );


$datos_ejecucion = array(
    array(
        'estado' => 'P. Funcionales',
        'total_i' => 0,
        'exitoso' => 85,
        'bloqueado' => 20,
        'fallido' => 44,
        'en_proceso' => 6,
        'desestimado' => 1,
        'no_ejecutado' => 0,
        'total_f' => 0,
        'porcentaje_exitoso' => '55.13',
        'peso' => 3,
        'aporte_ola' => 1.653846154,
        'avance_ola' => '40.77%',
    ),
    array(
        'estado' => 'P. Regresion',
        'total_i' => 0,
        'exitoso' => 0,
        'bloqueado' => 0,
        'fallido' => 0,
        'en_proceso' => 0,
        'desestimado' => 0,
        'no_ejecutado' => 0,
        'total_f' => 0,
        'porcentaje_exitoso' => '30.00',
        'peso' => 4,
        'aporte_ola' => 1.2,
        'avance_ola' => '40.77%',
    ),
    
    array(
        'estado' => 'P. No Funcionales',
        'total_i' => 0,
        'exitoso' => 0,
        'bloqueado' => 0,
        'fallido' => 0,
        'en_proceso' => 0,
        'desestimado' => 0,
        'no_ejecutado' => 0,
        'total_f' => 0,
        'porcentaje_exitoso' => '50.00',
        'peso' => 0,
        'aporte_ola' => 0,
        'avance_ola' => '40.77%',
    ),
    array(
        'estado' => 'P. UX, Control',
        'total_i' => 0,
        'exitoso' => 0,
        'bloqueado' => 0,
        'fallido' => 0,
        'en_proceso' => 0,
        'desestimado' => 0,
        'no_ejecutado' => 0,
        'total_f' => 0,
        'porcentaje_exitoso' => '100.00',
        'peso' => 0,
        'aporte_ola' => 0,
        'avance_ola' => '40.77%',
    ),
    
);

// Función para calcular campos con fórmulas
function calcular_campos(&$dato) {

    //Ejecutado Incio Total && Final    
    $dato['total_f'] = $dato['exitoso'] + $dato['bloqueado'] + $dato['fallido'] + $dato['en_proceso'] + $dato['desestimado'] + $dato['no_ejecutado'];
    $dato['total_i'] = $dato['total_f'];

    // Ejecutado = Total - No Ejecutado - En Proceso
    $dato['ejecutado'] = $dato['total_f'] - $dato['no_ejecutado'] - $dato['en_proceso'];
    
    // % Ejecutado = (Ejecutado / Total) * 100
    $dato['porcentaje_ejecutado'] = ($dato['total_f'] > 0) ? round(($dato['ejecutado'] / $dato['total_f']) * 100, 2) : 0;
    
    // % Exitoso = (Exitosos / Ejecutado) * 100
    //$dato['porcentaje_exitoso'] = ($dato['total_f'] > 0) ? round((($dato['exitoso'] + $dato['desestimado']) / $dato['total_f']) * 100, 2) : 0;
}




// Aplicar cálculos a todos los datos
foreach ($datos_ejecucion as &$dato) {
    calcular_campos($dato);
}
unset($dato);
$datos_para_js = json_encode($datos_ejecucion);



//datos para bugs
$datos_bugs = array(
    array(
        'entidad' => 'KATA',
        'stade' => 'Revalidación',
        'tipo' => 'Abierto',
        'tags' => 'Crítico',
        'alcance' => 'ISSUE',
        'nr' => '',
    ),
    array(
        'entidad' => 'KATA',
        'stade' => 'En revisión',
        'tipo' => 'Abierto',
        'tags' => 'Truncante',
        'alcance' => 'ISSUE',
        'nr' => '',
    ),
    array(
        'entidad' => 'CLA-PTI',
        'stade' => 'Revalidación',
        'tipo' => 'Cerrado',
        'tags' => 'Truncante',
        'alcance' => 'ISSUE',
        'nr' => '',
    ),
    array(
        'entidad' => 'KATA',
        'stade' => 'En revisión',
        'tipo' => 'Abierto',
        'tags' => 'Bajo',
        'alcance' => 'MEJORA',
        'nr' => '',
    ),
);

// Submenú de navegación
function print_grafico_submenu() {
    echo '<div class="space-10"></div>';
    echo '<div class="center">';
    echo '<div class="btn-toolbar inline">';
    echo '<div class="btn-group">';
    
    // Botón Ejecución con Modal
    echo '<button type="button" class="btn btn-sm btn-white" data-toggle="modal" data-target="#modalEjecucion">';
    echo '<i class="fa fa-play ace-icon"></i> Ejecución</button>';
    
    // Menú Bugs
    echo '<button type="button" class="btn btn-sm btn-white" data-toggle="modal" data-target="#modalBugs">';
    echo '<i class="fa fa-bug ace-icon"></i> Bugs</button>';
    
    // Menú Datos (con Modal también)
    echo '<button type="button" class="btn btn-sm btn-white" data-toggle="modal" data-target="#datosModal">';
    echo '<i class="fa fa-table ace-icon"></i> Datos</button>';

    echo '<button type="button" class="btn btn-sm btn-white" data-toggle="modal" data-target="#modalGraficos">';
    echo '<i class="fa fa-pie-chart ace-icon"></i> Gráficos</button>';
    
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '<div class="space-10"></div>';
}

print_grafico_submenu();
?>

<script>
// Pasar datos de PHP a JavaScript
var datosEjecucionPHP = <?php echo $datos_para_js; ?>;
</script>

<div class="col-md-12 col-xs-12">
<div class="space-10"></div>

<div class="widget-box widget-color-blue2">
<div class="widget-header widget-header-small">
    <h4 class="widget-title lighter">
        <?php print_icon( 'fa-pie-chart', 'ace-icon' ); ?>
        Gráficos Dinámicos - Inicio
    </h4>
</div>

<div class="widget-body">
<div class="widget-main no-padding">

<div class="col-md-12 col-xs-12">
    <div class="space-10"></div>
    
    <div class="alert alert-info">
        <i class="fa fa-info-circle"></i>
        <strong>Bienvenido al módulo de Gráficos Dinámicos</strong>
        <br><br>
        Selecciona una opción del menú superior:
        <ul>
            <li><strong>Ejecución:</strong> Datos de ejecución con cálculos automáticos (Modal)</li>
            <li><strong>Bugs:</strong> Listado de bugs del sistema</li>
            <li><strong>Datos:</strong> Tabla de datos estáticos (Modal)</li>
            <li><strong>Gráficos:</strong> Visualización de gráficos</li>
        </ul>
    </div>
    
    <div class="space-10"></div>
    
    <!-- Resumen rápido -->
    <div class="row">
        <div class="col-sm-6 col-md-3">
            <div class="widget-box">
                <div class="widget-body">
                    <div class="widget-main">
                        <span class="blue bigger-150">
                            <i class="fa fa-play"></i> <?php echo count($datos_ejecucion); ?>
                        </span>
                        <br>Sprints Totales
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-md-3">
            <div class="widget-box">
                <div class="widget-body">
                    <div class="widget-main">
                        <span class="green bigger-150">
                            <i class="fa fa-check"></i> <?php echo array_sum(array_column($datos_ejecucion, 'exitoso')); ?>
                        </span>
                        <br>Casos Exitosos
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-md-3">
            <div class="widget-box">
                <div class="widget-body">
                    <div class="widget-main">
                        <span class="red bigger-150">
                            <i class="fa fa-times"></i> <?php echo array_sum(array_column($datos_ejecucion, 'fallido')); ?>
                        </span>
                        <br>Casos Fallidos
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-md-3">
            <div class="widget-box">
                <div class="widget-body">
                    <div class="widget-main">
                        <span class="orange bigger-150">
                            <i class="fa fa-clock-o"></i> <?php echo array_sum(array_column($datos_ejecucion, 'en_proceso')); ?>
                        </span>
                        <br>En Proceso
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>

</div>
</div>
</div>
</div>

<!-- MODAL DE EJECUCIÓN -->
<div id="modalEjecucion" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 95%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">
                    <i class="fa fa-play"></i> Datos de Ejecución - Con Fórmulas Automáticas
                </h4>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-condensed">
                        <thead>
                            <tr class="info">
                                <th class="text-center" style="vertical-align: middle;">ESTADO 12dic</th>
                                <th class="text-center" style="vertical-align: middle;">Total</th>
                                <th class="text-center" style="vertical-align: middle;">Exitoso</th>
                                <th class="text-center" style="vertical-align: middle;">Bloqueado</th>
                                <th class="text-center" style="vertical-align: middle;">Fallido</th>
                                <th class="text-center" style="vertical-align: middle;">En Proceso</th>
                                <th class="text-center" style="vertical-align: middle;">Desestimado</th>
                                <th class="text-center" style="vertical-align: middle;">No Ejecutado</th>
                                <th class="text-center" style="vertical-align: middle;">Total</th>

                                <th class="text-center bg-success" style="vertical-align: middle;">
                                    <i class="fa fa-calculator"></i> Ejecutado
                                </th>
                                <th class="text-center bg-success" style="vertical-align: middle;">
                                    <i class="fa fa-calculator"></i> % Ejecutado
                                </th>
                                <th class="text-center bg-success" style="vertical-align: middle;">
                                    <i class="fa fa-calculator"></i> % Exitoso
                                </th>
                                <th class="text-center" style="vertical-align: middle;">Peso</th>
                                <th class="text-center" style="vertical-align: middle;">Aporte Ola</th>
                                <th class="text-center bg-warning" style="vertical-align: middle;">
                                    <i class="fa fa-calculator"></i> Avance Ola
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($datos_ejecucion as $dato): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($dato['estado']); ?></strong></td>
                                <td class="text-center"><?php echo $dato['total_i']; ?></td>
                                <td class="text-center text-success"><strong><?php echo $dato['exitoso']; ?></strong></td>
                                <td class="text-center text-warning"><?php echo $dato['bloqueado']; ?></td>
                                <td class="text-center text-danger"><strong><?php echo $dato['fallido']; ?></strong></td>
                                <td class="text-center text-info"><?php echo $dato['en_proceso']; ?></td>
                                <td class="text-center text-muted"><?php echo $dato['desestimado']; ?></td>
                                <td class="text-center"><?php echo $dato['no_ejecutado']; ?></td>
                                <td class="text-center"><?php echo $dato['total_f']; ?></td>
                                
                                <!-- CAMPOS CALCULADOS -->
                                <td class="text-center bg-success" style="font-weight: bold;">
                                    <?php echo $dato['ejecutado']; ?>
                                </td>
                                <td class="text-center bg-success" style="font-weight: bold;">
                                    <?php echo $dato['porcentaje_ejecutado']; ?>%
                                </td>
                                <td class="text-center bg-success" style="font-weight: bold;">
                                    <?php echo $dato['porcentaje_exitoso']; ?>%
                                </td>
                                <td class="text-center"><?php echo $dato['peso']; ?></td>
                                <td class="text-center"><?php echo $dato['aporte_ola']; ?></td>
                                <td class="text-center bg-warning" style="font-weight: bold;">
                                    <?php echo $dato['avance_ola']; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-info">
                            <tr>
                                <td><strong>TOTALES</strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'total_i')); ?></strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'exitoso')); ?></strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'bloqueado')); ?></strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'fallido')); ?></strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'en_proceso')); ?></strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'desestimado')); ?></strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'no_ejecutado')); ?></strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'total_f')); ?></strong></td>
                                <td class="text-center bg-success"><strong><?php echo array_sum(array_column($datos_ejecucion, 'ejecutado')); ?></strong></td>
                                <td class="text-center bg-success" colspan="2"><strong>Promedios calculados</strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'peso')); ?></strong></td>
                                <td class="text-center"><strong><?php echo array_sum(array_column($datos_ejecucion, 'aporte_ola')); ?></strong></td>
                                <td class="text-center bg-warning"><strong><?php echo round(array_sum(array_column($datos_ejecucion, 'avance_ola')), 2); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div class="space-10"></div>
                
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> <strong>Fórmulas aplicadas automáticamente:</strong>
                    <ul style="margin-top: 10px; margin-bottom: 0;">
                        <li><strong>Ejecutado</strong> = Total - No Ejecutado - En Proceso</li>
                        <li><strong>% Ejecutado</strong> = (Ejecutado / Total) × 100</li>
                        <li><strong>% Exitoso</strong> = (Exitosos / Ejecutado) × 100</li>
                        <li><strong>Avance Ola</strong> = (Aporte Ola × % Exitoso) / 100</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">
                    <i class="fa fa-times"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>


<!-- modal bugs -->
<div id="modalBugs" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 95%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">
                    <i class="fa fa-bug"></i> Listado de Bugs del Sistema
                </h4>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-condensed">
                 <thead>
                            <tr class="info">
                                <th class="text-center" style="vertical-align: middle;">Entidad</th>
                                <th class="text-center" style="vertical-align: middle;">Stade</th>
                                <th class="text-center" style="vertical-align: middle;">Tipo</th>
                                <th class="text-center" style="vertical-align: middle;">Tags</th>
                                <th class="text-center" style="vertical-align: middle;">Alcance</th>
                                <th class="text-center" style="vertical-align: middle;">Nr</th>           
                    </tr>
                </thead>
                <tbody>
                        <?php foreach ($datos_bugs as $bug): ?>
                            <tr>
                                <td class="text-center"><?php echo htmlspecialchars($bug['entidad']);?></td>
                                <td class="text-center"><?php echo htmlspecialchars($bug['stade']);?></td>
                                <td class="text-center"><?php echo htmlspecialchars($bug['tipo']);?></td>
                                <td class="text-center"><?php echo htmlspecialchars($bug['tags']);?></td>
                                <td class="text-center"><?php echo htmlspecialchars($bug['alcance']);?></td>
                                <td class="text-center"><?php echo htmlspecialchars($bug['nr']);?></td>
                            </tr>
                        <?php endforeach; ?>
                </tbody>
                </table>
            </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">
                    <i class="fa fa-times"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>


<!-- MODAL DE DATOS ESTÁTICOS - CORREGIDO -->
<div id="datosModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalDatosLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="width: 95%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="modalDatosLabel">
                    <i class="fa fa-table"></i> Datos Estáticos - Resumen de Bugs
                </h4>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                
                <!-- CONTENIDO DEL MODAL -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h5 class="panel-title text-center"><strong>Abiertos vs Cerrados</strong></h5>
                            </div>
                            <div class="panel-body">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                        <tr class="active">
                                            <th>Tipo</th>
                                            <th class="text-center">Cuenta</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Abierto</td>
                                            <td class="text-center"><span class="badge badge-warning">3</span></td>
                                        </tr>
                                        <tr>
                                            <td>Cerrado</td>
                                            <td class="text-center"><span class="badge badge-success">1</span></td>
                                        </tr>
                                        <tr class="info">
                                            <td><strong>Total general</strong></td>
                                            <td class="text-center"><strong><span class="badge badge-primary">4</span></strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <h5 class="panel-title text-center"><strong>Issues por Impacto</strong></h5>
                            </div>
                            <div class="panel-body">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                        <tr class="active">
                                            <th>Tags</th>
                                            <th class="text-center">Cuenta</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><span class="label label-danger">Crítico</span></td>
                                            <td class="text-center">1</td>
                                        </tr>
                                        <tr>
                                            <td><span class="label label-warning">Truncante</span></td>
                                            <td class="text-center">2</td>
                                        </tr>
                                        <tr>
                                            <td><span class="label label-info">Bajo</span></td>
                                            <td class="text-center">1</td>
                                        </tr>
                                        <tr class="info">
                                            <td><strong>Total general</strong></td>
                                            <td class="text-center"><strong>4</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-warning">
                            <div class="panel-heading">
                                <h5 class="panel-title text-center"><strong>Issues por Entidad</strong></h5>
                            </div>
                            <div class="panel-body">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                        <tr class="active">
                                            <th>Impacto</th>
                                            <th class="text-center">KATA</th>
                                            <th class="text-center">CLA-PTI</th>
                                            <th class="text-center">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Crítico</td>
                                            <td class="text-center">1</td>
                                            <td class="text-center">0</td>
                                            <td class="text-center">1</td>
                                        </tr>
                                        <tr>
                                            <td>Truncante</td>
                                            <td class="text-center">1</td>
                                            <td class="text-center">1</td>
                                            <td class="text-center">2</td>
                                        </tr>
                                        <tr>
                                            <td>Bajo</td>
                                            <td class="text-center">1</td>
                                            <td class="text-center">0</td>
                                            <td class="text-center">1</td>
                                        </tr>
                                        <tr class="info">
                                            <td><strong>Total general</strong></td>
                                            <td class="text-center"><strong>3</strong></td>
                                            <td class="text-center"><strong>1</strong></td>
                                            <td class="text-center"><strong>4</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Alcance -->
                <div class="row">
                    <div class="col-md-8 col-md-offset-2">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <h5 class="panel-title text-center"><strong>Issues por Alcance</strong></h5>
                            </div>
                            <div class="panel-body">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                        <tr class="active">
                                            <th>Alcance</th>
                                            <th class="text-center">CLA-PTI</th>
                                            <th class="text-center">KATA</th>
                                            <th class="text-center">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><span class="label label-default">ISSUE</span></td>
                                            <td class="text-center">1</td>
                                            <td class="text-center">2</td>
                                            <td class="text-center">3</td>
                                        </tr>
                                        <tr>
                                            <td><span class="label label-primary">MEJORA</span></td>
                                            <td class="text-center">0</td>
                                            <td class="text-center">1</td>
                                            <td class="text-center">1</td>
                                        </tr>
                                        <tr class="info">
                                            <td><strong>Total general</strong></td>
                                            <td class="text-center"><strong>1</strong></td>
                                            <td class="text-center"><strong>3</strong></td>
                                            <td class="text-center"><strong>4</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resumen -->
                <div class="alert alert-success">
                    <h4><i class="fa fa-bar-chart"></i> Resumen General</h4>
                    <ul>
                        <li><strong>Total de Bugs:</strong> 4 registros en el sistema</li>
                        <li><strong>Distribución por Entidad:</strong> KATA (3 bugs) vs CLA-PTI (1 bug)</li>
                        <li><strong>Estado:</strong> 3 Abiertos y 1 Cerrado</li>
                        <li><strong>Impacto:</strong> 2 Truncantes, 1 Crítico, 1 Bajo</li>
                        <li><strong>Alcance:</strong> 3 ISSUES y 1 MEJORA</li>
                    </ul>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">
                    <i class="fa fa-check"></i> Entendido
                </button>
            </div>
        </div>
    </div>
</div>



<!-- MODAL PARA GRÁFICOS - LAYOUT CON 5 GRÁFICOS -->
<div id="modalGraficos" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" style="width: 98%; max-width: 1400px;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">
                    <i class="fa fa-pie-chart"></i> Dashboard de Gráficos - Análisis Completo
                </h4>
            </div>

          

                <!-- FILA 1: Dos gráficos de barras grandes -->
                   <div class="modal-body" style="padding: 20px;">
                <div id="datosEjecucionGlobal" 
     data-ejecucion='<?php echo htmlspecialchars($datos_para_js, ENT_QUOTES, 'UTF-8'); ?>'
     style="display: none;">
</div>
                <div class="row" style="margin-bottom: 20px;">
                    <!-- GRÁFICO 1: Ejecución de Pruebas -->
                    <div class="col-md-6">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <h5 class="panel-title">
                                    <i class="fa fa-bar-chart"></i> Ejecución de Pruebas
                                </h5>
                            </div>
                            <div class="panel-body" style="height: 350px; padding: 10px;">
                                <canvas id="chartEjecucion"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- GRÁFICO 2: Resultados de Ejecución -->
                    <div class="col-md-6">
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <h5 class="panel-title">
                                    <i class="fa fa-bar-chart"></i> Resultados de Ejecución
                                </h5>
                            </div>
                            <div class="panel-body" style="height: 350px; padding: 10px;">
                                <canvas id="chartResultados"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- FILA 2: Tres gráficos pequeños -->
                <div class="row">
                    <!-- GRÁFICO 3: Issues Abiertos vs Cerrados (Dona) -->
                    <div class="col-md-4">
                        <div class="panel panel-warning">
                            <div class="panel-heading">
                                <h5 class="panel-title">
                                    <i class="fa fa-pie-chart"></i> Issues: Abiertos vs Cerrados
                                </h5>
                            </div>
                            <div class="panel-body" style="padding: 10px;">
                                <!-- Filtro -->
                                <div class="form-group">
                                    <label for="filtroTipo" style="font-size: 11px;">Filtrar por Tipo:</label>
                                    <select class="form-control input-sm" id="filtroTipo" name="filtroTipo">
                                        <option value="">Todos</option>
                                        <option value="abierto">Abierto</option>
                                        <option value="cerrado">Cerrado</option>
                                    </select>
                                </div>
                                <div style="height: 250px;">
                                    <canvas id="chartIssuesEstado"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- GRÁFICO 4: Issues por Criticidad -->
                    <div class="col-md-4">
                        <div class="panel panel-danger">
                            <div class="panel-heading">
                                <h5 class="panel-title">
                                    <i class="fa fa-exclamation-triangle"></i> Issues por Criticidad
                                </h5>
                            </div>
                            <div class="panel-body" style="padding: 10px;">
                                <!-- Filtro -->
                                <div class="form-group">
                                    <label for="filtroCriticidad" style="font-size: 11px;">Filtrar por Criticidad:</label>
                                    <select class="form-control input-sm" id="filtroCriticidad" name="filtroCriticidad">
                                        <option value="">Todos</option>
                                        <option value="critico">Crítico</option>
                                        <option value="truncante">Truncante</option>
                                        <option value="bajo">Bajo</option>
                                    </select>
                                </div>
                                <div style="height: 250px;">
                                    <canvas id="chartIssuesCriticidad"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- GRÁFICO 5: Issues por Entidad -->
                    <div class="col-md-4">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h5 class="panel-title">
                                    <i class="fa fa-building"></i> Issues por Entidad
                                </h5>
                            </div>
                            <div class="panel-body" style="padding: 10px;">
                                <!-- Filtros múltiples -->
                                <div class="form-group">
                                    <label for="filtroTipoEntidad" style="font-size: 11px;">Tipo:</label>
                                    <select class="form-control input-sm" id="filtroTipoEntidad" name="filtroTipoEntidad">
                                        <option value="">Todos</option>
                                        <option value="abierto">Abierto</option>
                                        <option value="cerrado">Cerrado</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="filtroCriticidadEntidad" style="font-size: 11px;">Criticidad:</label>
                                    <select class="form-control input-sm" id="filtroCriticidadEntidad" name="filtroCriticidadEntidad">
                                        <option value="">Todos</option>
                                        <option value="critico">Crítico</option>
                                        <option value="truncante">Truncante</option>
                                        <option value="bajo">Bajo</option>
                                    </select>
                                </div>
                                <div style="height: 200px;">
                                    <canvas id="chartIssuesEntidad"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">
                    <i class="fa fa-times"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<?php
layout_page_end();
?>



<!-- Chart.js LOCAL - NO usar CDN por CSP de MantisBT -->
<script src="js/chart.min.js"></script>

<!-- Script personalizado -->
<script src="js/graficos.js"></script>

