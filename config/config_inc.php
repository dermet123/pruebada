<?php
$g_hostname               = 'localhost';
$g_db_type                = 'mysqli';
$g_database_name          = 'bugtrackerv2';
$g_db_username            = 'root';
$g_db_password            = '';

$g_default_timezone       = 'Europe/Berlin';

$g_crypto_master_salt     = 'sJsl2N2jVd+Z9e8tdtBkRESXq1K5UthBM77mlHwfqrg=';

$g_path                   = 'http://localhost/aaa_z/v1/man/';

// SIN access_level - todos los usuarios autenticados lo ven
$g_grafico_view_threshold = REPORTER;  // o VIEWER, DEVELOPER, MANAGER, etc.
$g_default_bug_reproducibility = 90; // 10 = always (ajusta según necesites)
$g_default_bug_severity = 60; # 60: major (mayor)
$g_default_bug_priority = 40; # 40: high (alta)


# Prefijo para el ID del proyecto
// $g_bug_link_tag = 'DFUNC-';

# O si quieres configurarlo por proyecto específico
# (reemplaza PROJECT_NAME con el nombre de tu proyecto)
// $g_bug_link_tag['PROJECT_NAME'] = 'DFUNC-';


# Valores por defecto para el formulario de reportar incidencias
//$g_default_bug_reproducibility = 90; # 90: unable to duplicate (no producible)
// $g_default_bug_severity = 60; # 60: major (mayor)
// $g_default_bug_priority = 40; # 40: high (alta)

// # Prefijo para el resumen de incidencias
// $g_summary_prefix = 'DFUNC-';

// # Campos personalizados para fechas
// $g_custom_field_names = array(
//     'fecha_limite' => 'Fecha Límite',
//     'fecha_compromiso' => 'Fecha de Compromiso'
// );

// # Incluir el archivo de configuración principal
// require_once( dirname( __FILE__ ) . '/config_defaults_inc.php' );

//NUEVOS CAMPOS,
$g_bug_report_page_fields = array(
    'additional_info',
    'attachments',
    'category_id',
    'due_date',
    'fecha_limite',  # 👈 tu nuevo campo personalizado
    'handler',
    'os',
    'os_build',
    'platform',
    'priority',
    'product_build',
    'product_version',
    'reproducibility',
    'severity',
    'steps_to_reproduce',
    'tags',
    'target_version',
    'view_state',
);

$g_bug_update_page_fields = array(
    'additional_info',
    'attachments',
    'category_id',
    'due_date',
    'fecha_limite',  # 👈 también aquí
    'handler',
    'os',
    'os_build',
    'platform',
    'priority',
    'product_build',
    'product_version',
    'reproducibility',
    'severity',
    'steps_to_reproduce',
    'tags',
    'target_version',
    'view_state',
);

