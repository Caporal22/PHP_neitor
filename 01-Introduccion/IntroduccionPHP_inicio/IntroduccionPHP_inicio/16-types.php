<?php include 'includes/header.php';

function usuarioAutenticado($autenticado) {
    if($autenticado) {
        echo "Usuario autenticado";
    } else {
        echo "Usuario no autenticado";
    }
}

$usuario = usuarioAutenticado(false);

echo $usuario;



include 'includes/footer.php';