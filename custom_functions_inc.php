<?php
# Funciones personalizadas para MantisBT

/**
 * Formato personalizado para el resumen de incidencias
 * Asegura que el resumen siempre comience con "DFUNC-" en la vista
 * 
 * @param integer $p_issue_id Issue id.
 * @param integer $p_context  Context SUMMARY_CAPTION | SUMMARY_FIELD | SUMMARY_EMAIL.
 * @return string
 */
function format_issue_summary( $p_issue_id, $p_context = 0 ) {
    $t_summary = bug_get_field( $p_issue_id, 'summary' );
    
    // Asegurar que el resumen comience con "DFUNC-"
    if (!empty($t_summary) && strpos($t_summary, 'DFUNC-') !== 0) {
        $t_summary = 'DFUNC-' . $t_summary;
    }
    
    switch( $p_context ) {
        case SUMMARY_CAPTION:
            $t_string = bug_format_id( $p_issue_id ) . ': ' . string_attribute( $t_summary );
            break;
        case SUMMARY_FIELD:
            $t_string = bug_format_id( $p_issue_id ) . ': ' . string_display_line_links( $t_summary );
            break;
        case SUMMARY_EMAIL:
            $t_string = bug_format_id( $p_issue_id ) . ': ' . string_attribute( $t_summary );
            break;
        default:
            $t_string = string_attribute( $t_summary );
            break;
    }
    return $t_string;
}