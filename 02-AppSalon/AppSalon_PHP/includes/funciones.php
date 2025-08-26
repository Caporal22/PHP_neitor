<?php
function obtenerServicios(){
    try {
        // Importar las credenciales
        require 'database.php';
        // Consulta SQL
        $sql = "SELECT * FROM servicios;";
        // Realizar la consulta
        $query = mysqli_query($db, $sql);
        // Acceder a los resultados
//        echo "<pre>";
//        var_dump(mysqli_fetch_assoc($query));
//        echo "</pre>";
//      echo __DIR__;
//        echo __File__;
        RETURN $query;
        //Cerrar la conexión (opcional)
        $resultado =mysqli_close($db);
        echo $resultado;
    } catch (PDOException $e) {
        var_dump($e);
    }
}
obtenerServicios();