<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Administración de Mascotas</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                        <li class="breadcrumb-item active">Mascotas</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">

        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#modalMascotas">
                    <i class="fas fa-plus-square"></i> Nueva Mascota
                </button>
            </div>
            <div class="card-body">

                <div class="modal fade" id="modalMascotas" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Registrar Mascota</h4>
                            </div>
                            <form method="post">
                                <div class="modal-body">
                                    <div class="card-body">
                                        <div class="row">

                                            <div class="col-lg-6">
                                                <div class="input-group mb-3">
                                                    <input name="crearNombre" class="form-control" required placeholder="Nombre de la mascota">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fas fa-paw"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="input-group mb-3">
                                                    <input name="crearEspecie" class="form-control" required placeholder="Especie (Ej: Perro, Gato)">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fas fa-dog"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="input-group mb-3">
                                                    <input name="crearRaza" class="form-control" required placeholder="Raza">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fas fa-dna"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="input-group mb-3">
                                                    <input name="crearEdadMeses" class="form-control" required placeholder="Edad (en meses)">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="input-group mb-3">
                                                    <input name="crearPesoKg" class="form-control" required placeholder="Peso (en kg)">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fas fa-weight"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="input-group mb-3">
                                                    <input name="crearNombreDueno" class="form-control" required placeholder="Nombre del Dueño">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                </div>

                                <?php
                                $objMascota = new ControladorMascota();
                                $objMascota->ctrlGuardarMascota();
                                ?>
                            </form>
                        </div>
                    </div>
                </div>

                <table id="tableMascotas" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Especie</th>
                            <th>Raza</th>
                            <th>Edad (Meses)</th>
                            <th>Peso (Kg)</th>
                            <th>Dueño</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $dataMascotas = $objMascota->ctrlCargarDatosMascotas();

                        foreach ($dataMascotas as $key => $value) {
                        ?>
                            <tr>
                                <td><?php echo $value['id_mascotas']; ?></td>
                                <td><?php echo $value['nombre']; ?></td>
                                <td><?php echo $value['especie']; ?></td>
                                <td><?php echo $value['raza']; ?></td>
                                <td><?php echo $value['edad_meses']; ?> meses</td>
                                <td><?php echo $value['peso_kg']; ?> kg</td>
                                <td><?php echo $value['nombre_dueno']; ?></td>
                                <td>
                                    <a href="#" class="btn btn-warning text-dark"><i class="fas fa-edit"></i></a>
                                    <a href="#" class="btn btn-danger text-dark"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Especie</th>
                            <th>Raza</th>
                            <th>Edad (Meses)</th>
                            <th>Peso (Kg)</th>
                            <th>Dueño</th>
                            <th>ACCIONES</th>
                        </tr>
                    </tfoot>
                </table>

            </div>
        </div>
    </section>
</div>