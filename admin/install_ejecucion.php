<?php
# MantisBT - Gráficos de Ejecución
# Copyright (C) 2023  MantisBT Team - mantisbt-dev@lists.sourceforge.net
# MantisBT is free software: you can redistribute it and/or modify
# it under the terms of the GNU General Public License as published by
# the Free Software Foundation, either version 2 of the License, or
# (at your option) any later version.
#
# MantisBT is distributed in the hope that it will be useful,
# but WITHOUT ANY WARRANTY; without even the implied warranty of
# MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
# GNU General Public License for more details.
#
# You should have received a copy of the GNU General Public License
# along with MantisBT.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Script de instalación/actualización para las tablas de datos de ejecución
 *
 * @package MantisBT
 * @copyright Copyright 2023 MantisBT Team - mantisbt-dev@lists.sourceforge.net
 * @link http://www.mantisbt.org
 */

require_once( dirname( dirname( __FILE__ ) ) . '/core.php' );
require_once( 'db_ejecucion_schema.php' );

// Verificar permisos de administrador
access_ensure_global_level( config_get_global( 'admin_site_threshold' ) );

layout_page_header( 'Instalación de Tablas de Ejecución' );
layout_page_begin( __FILE__ );

/**
 * Función para crear o actualizar una tabla
 * @param string $p_table_name Nombre de la tabla
 * @param array $p_schema Esquema de la tabla
 * @return boolean True si la operación fue exitosa
 */
function install_table($p_table_name, $p_schema) {
    global $g_db;
    
    $t_exists = db_table_exists($p_table_name);
    
    if ($t_exists) {
        echo '<div class="alert alert-info">La tabla ' . $p_table_name . ' ya existe. Verificando estructura...</div>';
        
        // Verificar y actualizar columnas existentes
        $t_columns = db_field_names($p_table_name);
        foreach ($p_schema as $t_column_name => $t_column_def) {
            if (!in_array($t_column_name, $t_columns)) {
                echo '<div class="alert alert-warning">Agregando columna ' . $t_column_name . ' a la tabla ' . $p_table_name . '...</div>';
                $t_sql = 'ALTER TABLE ' . $p_table_name . ' ADD COLUMN ' . $t_column_name . ' ';
                
                // Determinar tipo de columna
                switch ($t_column_def['type']) {
                    case 'I':
                        $t_sql .= 'INT(' . $t_column_def['size'] . ')';
                        if (isset($t_column_def['unsigned']) && $t_column_def['unsigned']) {
                            $t_sql .= ' UNSIGNED';
                        }
                        break;
                    case 'C':
                        $t_sql .= 'VARCHAR(' . $t_column_def['size'] . ')';
                        break;
                    case 'F':
                        $t_sql .= 'DECIMAL(' . $t_column_def['size'] . ')';
                        break;
                    case 'T':
                        $t_sql .= 'DATETIME';
                        break;
                    default:
                        $t_sql .= 'VARCHAR(250)';
                }
                
                if (isset($t_column_def['notnull']) && $t_column_def['notnull']) {
                    $t_sql .= ' NOT NULL';
                }
                
                if (isset($t_column_def['default'])) {
                    $t_sql .= ' DEFAULT ' . (is_string($t_column_def['default']) ? "'" . $t_column_def['default'] . "'" : $t_column_def['default']);
                }
                
                db_query($t_sql);
            }
        }
    } else {
        echo '<div class="alert alert-success">Creando tabla ' . $p_table_name . '...</div>';
        
        // Crear la tabla desde cero
        $t_sql = 'CREATE TABLE ' . $p_table_name . ' (';
        $t_first = true;
        
        foreach ($p_schema as $t_column_name => $t_column_def) {
            if (!$t_first) {
                $t_sql .= ', ';
            }
            $t_first = false;
            
            $t_sql .= $t_column_name . ' ';
            
            // Determinar tipo de columna
            switch ($t_column_def['type']) {
                case 'I':
                    $t_sql .= 'INT(' . $t_column_def['size'] . ')';
                    if (isset($t_column_def['unsigned']) && $t_column_def['unsigned']) {
                        $t_sql .= ' UNSIGNED';
                    }
                    break;
                case 'C':
                    $t_sql .= 'VARCHAR(' . $t_column_def['size'] . ')';
                    break;
                case 'F':
                    $t_sql .= 'DECIMAL(' . $t_column_def['size'] . ')';
                    break;
                case 'T':
                    $t_sql .= 'DATETIME';
                    break;
                default:
                    $t_sql .= 'VARCHAR(250)';
            }
            
            if (isset($t_column_def['notnull']) && $t_column_def['notnull']) {
                $t_sql .= ' NOT NULL';
            }
            
            if (isset($t_column_def['default'])) {
                $t_sql .= ' DEFAULT ' . (is_string($t_column_def['default']) ? "'" . $t_column_def['default'] . "'" : $t_column_def['default']);
            }
            
            if (isset($t_column_def['autoincrement']) && $t_column_def['autoincrement']) {
                $t_sql .= ' AUTO_INCREMENT';
            }
        }
        
        // Agregar clave primaria
        foreach ($p_schema as $t_column_name => $t_column_def) {
            if (isset($t_column_def['primary']) && $t_column_def['primary']) {
                $t_sql .= ', PRIMARY KEY (' . $t_column_name . ')';
                break;
            }
        }
        
        $t_sql .= ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;';
        
        db_query($t_sql);
    }
    
    return true;
}

/**
 * Función para insertar datos de ejemplo
 */
function insert_sample_data() {
    // Datos de ejecución
    $t_data = array(
        array(
            'estado' => 'P. Funcionales',
            'total_i' => 156,
            'exitoso' => 85,
            'bloqueado' => 20,
            'fallido' => 44,
            'en_proceso' => 6,
            'desestimado' => 1,
            'no_ejecutado' => 0,
            'peso' => 3,
            'aporte_ola' => 1.653846154,
            'avance_ola' => '40.77%'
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
            'peso' => 4,
            'aporte_ola' => 1.2,
            'avance_ola' => '40.77%'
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
            'peso' => 0,
            'aporte_ola' => 0,
            'avance_ola' => '40.77%'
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
            'peso' => 0,
            'aporte_ola' => 0,
            'avance_ola' => '40.77%'
        )
    );
    
    // Calcular campos adicionales
    foreach ($t_data as &$t_row) {
        $t_row['total_f'] = $t_row['exitoso'] + $t_row['bloqueado'] + $t_row['fallido'] + $t_row['en_proceso'] + $t_row['desestimado'] + $t_row['no_ejecutado'];
        $t_row['ejecutado'] = $t_row['total_f'] - $t_row['no_ejecutado'] - $t_row['en_proceso'];
        $t_row['porcentaje_ejecutado'] = ($t_row['total_f'] > 0) ? round(($t_row['ejecutado'] / $t_row['total_f']) * 100, 2) : 0;
        $t_row['porcentaje_exitoso'] = ($t_row['total_f'] > 0) ? round((($t_row['exitoso'] + $t_row['desestimado']) / $t_row['total_f']) * 100, 2) : 0;
        $t_row['date_created'] = date('Y-m-d H:i:s');
        $t_row['date_updated'] = date('Y-m-d H:i:s');
    }
    
    // Insertar datos de ejecución
    foreach ($t_data as $t_row) {
        $t_query = 'INSERT INTO mantis_ejecucion_table 
                   (estado, total_i, exitoso, bloqueado, fallido, en_proceso, desestimado, no_ejecutado, 
                    total_f, ejecutado, porcentaje_ejecutado, porcentaje_exitoso, peso, aporte_ola, avance_ola, 
                    date_created, date_updated) 
                   VALUES 
                   (' . db_param() . ', ' . db_param() . ', ' . db_param() . ', ' . db_param() . ', 
                    ' . db_param() . ', ' . db_param() . ', ' . db_param() . ', ' . db_param() . ', 
                    ' . db_param() . ', ' . db_param() . ', ' . db_param() . ', ' . db_param() . ', 
                    ' . db_param() . ', ' . db_param() . ', ' . db_param() . ', ' . db_param() . ', ' . db_param() . ')';
        
        db_query($t_query, array(
            $t_row['estado'], $t_row['total_i'], $t_row['exitoso'], $t_row['bloqueado'],
            $t_row['fallido'], $t_row['en_proceso'], $t_row['desestimado'], $t_row['no_ejecutado'],
            $t_row['total_f'], $t_row['ejecutado'], $t_row['porcentaje_ejecutado'], $t_row['porcentaje_exitoso'],
            $t_row['peso'], $t_row['aporte_ola'], $t_row['avance_ola'], $t_row['date_created'], $t_row['date_updated']
        ));
    }
    
    // Datos para issues por tipo
    $t_query = 'INSERT INTO mantis_issues_tipo_table (abierto, cerrado, date_created, date_updated) 
               VALUES (' . db_param() . ', ' . db_param() . ', ' . db_param() . ', ' . db_param() . ')';
    db_query($t_query, array(3, 1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')));
    
    // Datos para issues por criticidad
    $t_criticidad_data = array(
        array('criticidad' => 'Crítico', 'total' => 1),
        array('criticidad' => 'Truncante', 'total' => 1),
        array('criticidad' => 'Bajo', 'total' => 1)
    );
    
    foreach ($t_criticidad_data as $t_row) {
        $t_query = 'INSERT INTO mantis_issues_criticidad_table (criticidad, total, date_created, date_updated) 
                   VALUES (' . db_param() . ', ' . db_param() . ', ' . db_param() . ', ' . db_param() . ')';
        db_query($t_query, array($t_row['criticidad'], $t_row['total'], date('Y-m-d H:i:s'), date('Y-m-d H:i:s')));
    }
    
    // Datos para issues por entidad
    $t_entidad_data = array(
        array('entidad' => 'KATA', 'criticidad' => 'Crítico', 'total' => 1),
        array('entidad' => 'CLA-PTI', 'criticidad' => 'Truncante', 'total' => 1),
        array('entidad' => 'KATA', 'criticidad' => 'Bajo', 'total' => 1)
    );
    
    foreach ($t_entidad_data as $t_row) {
        $t_query = 'INSERT INTO mantis_issues_entidad_table (entidad, criticidad, total, date_created, date_updated) 
                   VALUES (' . db_param() . ', ' . db_param() . ', ' . db_param() . ', ' . db_param() . ', ' . db_param() . ')';
        db_query($t_query, array($t_row['entidad'], $t_row['criticidad'], $t_row['total'], date('Y-m-d H:i:s'), date('Y-m-d H:i:s')));
    }
    
    echo '<div class="alert alert-success">Datos de ejemplo insertados correctamente.</div>';
}

?>

<div class="col-md-12 col-xs-12">
<div class="space-10"></div>

<div class="widget-box widget-color-blue2">
<div class="widget-header widget-header-small">
    <h4 class="widget-title lighter">
        <?php print_icon( 'fa-database', 'ace-icon' ); ?>
        Instalación de Tablas de Ejecución
    </h4>
</div>

<div class="widget-body">
<div class="widget-main no-padding">

<div class="table-responsive">
<table class="table table-bordered table-condensed table-striped">
<thead>
    <tr>
        <th>Tabla</th>
        <th>Estado</th>
    </tr>
</thead>
<tbody>
<?php
// Instalar tablas
foreach ($g_db_schema_ejecucion as $t_table_name => $t_schema) {
    echo '<tr>';
    echo '<td>' . $t_table_name . '</td>';
    echo '<td>';
    
    $t_result = install_table($t_table_name, $t_schema);
    
    if ($t_result) {
        echo '<span class="label label-success">OK</span>';
    } else {
        echo '<span class="label label-danger">Error</span>';
    }
    
    echo '</td>';
    echo '</tr>';
}
?>
</tbody>
</table>
</div>

<div class="widget-toolbox padding-8 clearfix">
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <input type="hidden" name="install_sample" value="1">
        <button type="submit" class="btn btn-primary btn-white btn-round">
            <?php print_icon( 'fa-database', 'ace-icon' ); ?>
            Instalar Datos de Ejemplo
        </button>
        <a href="index.php" class="btn btn-default btn-white btn-round">
            <?php print_icon( 'fa-arrow-left', 'ace-icon' ); ?>
            Volver al Panel de Administración
        </a>
    </form>
</div>

<?php
// Instalar datos de ejemplo si se solicita
if (isset($_POST['install_sample'])) {
    echo '<div class="alert alert-info">Instalando datos de ejemplo...</div>';
    insert_sample_data();
}
?>

</div>
</div>
</div>

<?php
layout_page_end();