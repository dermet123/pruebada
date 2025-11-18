<?php
class GraficosPlugin extends MantisPlugin {

    public function register() {
        $this->name = 'Gráficos Dinámicos';
        $this->description = 'Sistema de gráficos para seguimiento de pruebas';
        $this->page = 'install';
        
        $this->version = '1.0.0';
        $this->requires = array(
            'MantisCore' => '2.0.0'
        );
        
        $this->author = 'Tu Nombre';
        $this->contact = 'tu@email.com';
        $this->url = 'https://tusitio.com';
    }

    public function schema() {
        return array(
            array( 'CreateTableSQL', 
                array( plugin_table( 'tipos_prueba' ), "
                    id I UNSIGNED NOTNULL AUTOINCREMENT PRIMARY,
                    nombre C(100) NOTNULL DEFAULT '' '',
                    peso I UNSIGNED NOTNULL DEFAULT 0,
                    activo I UNSIGNED NOTNULL DEFAULT 1
                " )
            ),
            array( 'CreateTableSQL', 
                array( plugin_table( 'ejecucion' ), "
                    id I UNSIGNED NOTNULL AUTOINCREMENT PRIMARY,
                    tipo_prueba_id I UNSIGNED NOTNULL DEFAULT 0,
                    fecha T NOTNULL,
                    exitoso I UNSIGNED NOTNULL DEFAULT 0,
                    bloqueado I UNSIGNED NOTNULL DEFAULT 0,
                    fallido I UNSIGNED NOTNULL DEFAULT 0,
                    en_proceso I UNSIGNED NOTNULL DEFAULT 0,
                    desestimado I UNSIGNED NOTNULL DEFAULT 0,
                    no_ejecutado I UNSIGNED NOTNULL DEFAULT 0
                " )
            ),
            array( 'CreateIndexSQL', 
                array( 'idx_tipo_prueba', plugin_table( 'ejecucion' ), 'tipo_prueba_id' )
            ),
            array( 'CreateIndexSQL', 
                array( 'idx_fecha', plugin_table( 'ejecucion' ), 'fecha' )
            )
        );
    }

    public function install() {
        return $this->insert_default_data();
    }

    private function insert_default_data() {
        $tipos_prueba = array(
            array('P. Funcionales', 3),
            array('P. Regresión', 4),
            array('P. No Funcionales', 0),
            array('P. UX, Control', 0)
        );

        foreach ($tipos_prueba as $tipo) {
            $query = "INSERT INTO " . plugin_table( 'tipos_prueba' ) . " 
                     (nombre, peso) VALUES (" . db_param() . ", " . db_param() . ")";
            db_query( $query, array( $tipo[0], $tipo[1] ) );
        }

        // Insertar datos de ejemplo
        $datos_ejemplo = array(
            array(1, 85, 20, 44, 6, 1, 0),
            array(2, 0, 0, 0, 0, 0, 0),
            array(3, 0, 0, 0, 0, 0, 0),
            array(4, 0, 0, 0, 0, 0, 0)
        );

        foreach ($datos_ejemplo as $datos) {
            $query = "INSERT INTO " . plugin_table( 'ejecucion' ) . " 
                     (tipo_prueba_id, fecha, exitoso, bloqueado, fallido, en_proceso, desestimado, no_ejecutado) 
                     VALUES (" . db_param() . ", " . db_param() . ", " . db_param() . ", " . db_param() . ", 
                     " . db_param() . ", " . db_param() . ", " . db_param() . ", " . db_param() . ")";
            db_query( $query, array( $datos[0], date('Y-m-d'), $datos[1], $datos[2], $datos[3], $datos[4], $datos[5], $datos[6] ) );
        }

        return true;
    }

    public function hooks() {
        return array(
            'EVENT_MENU_MAIN' => 'menu_principal'
        );
    }

    public function menu_principal() {
        return array(
            '<a href="' . plugin_page( 'grafico_page' ) . '">Gráficos</a>'
        );
    }
}
?>