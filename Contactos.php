<?php
include 'Database.php';
/*
 * @author Enrique Marenco
 */

class Contactos {
    private $id;
    private $tarjeta;
    private $fecha;
    private $cvc;
    
    function __construct($id = null, $tarjeta = null, $fecha = null, $cvc = null){
        $this->id = $id;
        $this->tarjeta = $tarjeta;
        $this->fecha = $fecha;
        $this->cvc = $cvc;
    }
    
    public function addContacto(){
        $res = false;
        try {
            $db = DB::conectar();
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stm = $db->prepare('INSERT INTO form_tarjeta (tarjeta, fecha, cvc, fecha_envio) VALUES (:tarjeta, :fecha, :cvc, now())');
            $res = $stm->execute(
                array(
                    'tarjeta'    => $this->tarjeta,
                    'fecha'    => $this->fecha,
                    'cvc'    => $this->cvc
                )
            );
            return $res;
        } catch (PDOException $e) {
            echo "ERROR Solicitud " . $e->getMessage();
        }
    }
}

?>
