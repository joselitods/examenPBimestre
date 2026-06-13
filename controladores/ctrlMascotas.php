<?php

class ControladorMascota
{
    # Acción para guardar una mascota desde el formulario
    public function ctrlGuardarMascota()
    {
        if (
            isset($_POST['crearNombre']) &&
            isset($_POST['crearEspecie']) &&
            isset($_POST['crearRaza']) &&
            isset($_POST['crearEdadMeses']) &&
            isset($_POST['crearPesoKg']) &&
            isset($_POST['crearNombreDueno'])
        ) {

            $data = array(
                "nombre"       => $_POST['crearNombre'],
                "especie"      => $_POST['crearEspecie'],
                "raza"         => $_POST['crearRaza'],
                "edad_meses"   => $_POST['crearEdadMeses'],
                "peso_kg"      => $_POST['crearPesoKg'],
                "nombre_dueno" => $_POST['crearNombreDueno']
            );

            $res = ModeloMascota::guardarMascota($data);

            if ($res == "OK") {

                echo '<script>
                    Swal.fire({
                        icon:"success",
                        title:"¡Mascota Guardada Correctamente!",
                        showConfirmButton:true,
                        confirmButtonText:"Cerrar"
                    }).then(function(result){
                        if(result.value){
                            window.location="index.php?enlace=mascotas";
                        }
                    });
                </script>';
            } else {

                echo '<script>
                    Swal.fire({
                        icon:"error",
                        title:"¡Error, no se pudo registrar la mascota!",
                        showConfirmButton:true,
                        confirmButtonText:"Cerrar"
                    }).then(function(result){
                        if(result.value){
                            window.location="index.php?enlace=mascotas";
                        }
                    });
                </script>';
            }
        }
    }

    # Acción para preparar datos para la tabla de visualización
    public function ctrlCargarDatosMascotas()
    {
        $res = ModeloMascota::traerDatosMascotas();
        return $res;
    }
}
