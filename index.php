<?php
//llamar a todos los controladores
require_once "controladores/ctrlPrincipal.php";
require_once "controladores/ctrlMascotas.php";


//llamar a todos los modelos
require_once "modelos/mdlMascotas.php";

$objPrincipal = new Principal();
$objPrincipal->ctrlPrincipal();
