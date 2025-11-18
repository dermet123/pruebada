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
 * Generación de datos para gráficos de ejecución
 *
 * @package MantisBT
 * @copyright Copyright 2023 MantisBT Team - mantisbt-dev@lists.sourceforge.net
 * @link http://www.mantisbt.org
 */

// Evitar acceso directo al archivo
if (!defined('MANTIS_DIR')) {
    exit;
}

// Obtener datos de ejecución desde la base de datos
$t_query = 'SELECT * FROM mantis_ejecucion_table ORDER BY estado';
$t_result = db_query($t_query);
$t_datos_ejecucion = array();

while ($t_row = db_fetch_array($t_result)) {
    $t_datos_ejecucion[] = $t_row;
}

// Obtener datos de issues por tipo (abiertos/cerrados)
$t_query = 'SELECT * FROM mantis_issues_tipo_table LIMIT 1';
$t_result = db_query($t_query);
$t_issues_tipo = db_fetch_array($t_result);

// Obtener datos de issues por criticidad
$t_query = 'SELECT * FROM mantis_issues_criticidad_table ORDER BY criticidad';
$t_result = db_query($t_query);
$t_issues_criticidad = array();

while ($t_row = db_fetch_array($t_result)) {
    $t_issues_criticidad[] = $t_row;
}

// Obtener datos de issues por entidad
$t_query = 'SELECT * FROM mantis_issues_entidad_table ORDER BY entidad, criticidad';
$t_result = db_query($t_query);
$t_issues_entidad = array();

while ($t_row = db_fetch_array($t_result)) {
    $t_issues_entidad[] = $t_row;
}

// Generar variables JavaScript con los datos
?>

// Datos de ejecución para los gráficos
var datosEjecucionPHP = <?php echo json_encode($t_datos_ejecucion); ?>;

// Datos para el gráfico de dona (Issues Abiertos y Cerrados)
var datosIssuesTipoPHP = {
    labels: ['Abiertos', 'Cerrados'],
    datasets: [{
        data: [<?php echo $t_issues_tipo['abierto']; ?>, <?php echo $t_issues_tipo['cerrado']; ?>],
        backgroundColor: ['#FF6384', '#36A2EB'],
        hoverBackgroundColor: ['#FF6384', '#36A2EB']
    }]
};

// Datos para el gráfico de barras (Issues por Criticidad)
var datosIssuesCriticidadPHP = {
    labels: [<?php 
        $t_labels = array();
        foreach ($t_issues_criticidad as $t_row) {
            $t_labels[] = "'" . $t_row['criticidad'] . "'";
        }
        echo implode(', ', $t_labels);
    ?>],
    datasets: [{
        label: 'Cantidad de Issues por Criticidad',
        data: [<?php 
            $t_data = array();
            foreach ($t_issues_criticidad as $t_row) {
                $t_data[] = $t_row['total'];
            }
            echo implode(', ', $t_data);
        ?>],
        backgroundColor: [
            '#FF6384',
            '#36A2EB',
            '#FFCE56',
            '#4BC0C0',
            '#9966FF'
        ]
    }]
};

// Datos para el gráfico de barras (Issues por Entidad)
var datosIssuesEntidadPHP = {
    labels: [<?php 
        // Obtener entidades únicas
        $t_entidades = array();
        foreach ($t_issues_entidad as $t_row) {
            if (!in_array($t_row['entidad'], $t_entidades)) {
                $t_entidades[] = $t_row['entidad'];
            }
        }
        
        $t_labels = array();
        foreach ($t_entidades as $t_entidad) {
            $t_labels[] = "'" . $t_entidad . "'";
        }
        echo implode(', ', $t_labels);
    ?>],
    datasets: [
        <?php
        // Obtener criticidades únicas
        $t_criticidades = array();
        foreach ($t_issues_entidad as $t_row) {
            if (!in_array($t_row['criticidad'], $t_criticidades)) {
                $t_criticidades[] = $t_row['criticidad'];
            }
        }
        
        $t_colors = array('#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF');
        $t_datasets = array();
        
        foreach ($t_criticidades as $t_index => $t_criticidad) {
            $t_data = array();
            foreach ($t_entidades as $t_entidad) {
                $t_found = false;
                foreach ($t_issues_entidad as $t_row) {
                    if ($t_row['entidad'] == $t_entidad && $t_row['criticidad'] == $t_criticidad) {
                        $t_data[] = $t_row['total'];
                        $t_found = true;
                        break;
                    }
                }
                if (!$t_found) {
                    $t_data[] = 0;
                }
            }
            
            $t_color = isset($t_colors[$t_index]) ? $t_colors[$t_index] : '#' . substr(md5($t_criticidad), 0, 6);
            
            $t_datasets[] = "{
                label: '" . $t_criticidad . "',
                data: [" . implode(', ', $t_data) . "],
                backgroundColor: '" . $t_color . "'
            }";
        }
        
        echo implode(",\n        ", $t_datasets);
        ?>
    ]
};