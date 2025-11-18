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
 * Schema para la tabla de datos de ejecución
 *
 * @package MantisBT
 * @copyright Copyright 2023 MantisBT Team - mantisbt-dev@lists.sourceforge.net
 * @link http://www.mantisbt.org
 */

/**
 * Array que define la estructura de la tabla de datos de ejecución
 * @global array $g_db_schema_ejecucion
 */
$g_db_schema_ejecucion = array(
    'mantis_ejecucion_table' => array(
        'id' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'autoincrement' => true, 'primary' => true),
        'estado' => array('type' => 'C', 'size' => 50, 'notnull' => true, 'default' => ''),
        'total_i' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'exitoso' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'bloqueado' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'fallido' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'en_proceso' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'desestimado' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'no_ejecutado' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'total_f' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'ejecutado' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'porcentaje_ejecutado' => array('type' => 'F', 'size' => '10,2', 'notnull' => true, 'default' => 0),
        'porcentaje_exitoso' => array('type' => 'F', 'size' => '10,2', 'notnull' => true, 'default' => 0),
        'peso' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'aporte_ola' => array('type' => 'F', 'size' => '10,6', 'notnull' => true, 'default' => 0),
        'avance_ola' => array('type' => 'C', 'size' => 20, 'notnull' => true, 'default' => '0%'),
        'date_created' => array('type' => 'T', 'notnull' => true, 'default' => 'CURRENT_TIMESTAMP'),
'date_updated' => array('type' => 'T', 'notnull' => true, 'default' => 'CURRENT_TIMESTAMP'),

    ),
    'mantis_issues_tipo_table' => array(
        'id' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'autoincrement' => true, 'primary' => true),
        'abierto' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'cerrado' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'date_created' => array('type' => 'T', 'notnull' => true, 'default' => 'CURRENT_TIMESTAMP'),
'date_updated' => array('type' => 'T', 'notnull' => true, 'default' => 'CURRENT_TIMESTAMP'),

    ),
    'mantis_issues_criticidad_table' => array(
        'id' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'autoincrement' => true, 'primary' => true),
        'criticidad' => array('type' => 'C', 'size' => 50, 'notnull' => true, 'default' => ''),
        'total' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'date_created' => array('type' => 'T', 'notnull' => true, 'default' => 'CURRENT_TIMESTAMP'),
'date_updated' => array('type' => 'T', 'notnull' => true, 'default' => 'CURRENT_TIMESTAMP'),

    ),
    'mantis_issues_entidad_table' => array(
        'id' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'autoincrement' => true, 'primary' => true),
        'entidad' => array('type' => 'C', 'size' => 50, 'notnull' => true, 'default' => ''),
        'criticidad' => array('type' => 'C', 'size' => 50, 'notnull' => true, 'default' => ''),
        'total' => array('type' => 'I', 'size' => 10, 'unsigned' => true, 'notnull' => true, 'default' => 0),
        'date_created' => array('type' => 'T', 'notnull' => true, 'default' => 'CURRENT_TIMESTAMP'),
'date_updated' => array('type' => 'T', 'notnull' => true, 'default' => 'CURRENT_TIMESTAMP'),

    ),
);