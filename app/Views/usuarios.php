<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
</head>

<body>
    <h1>Usuaritos</h1>

    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    Agregar Esclavo
                </button>

                <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Agrega al infeliz aca:</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="agregarUsuario" method="post">ID</label>
                                    <input type="number" name="txt_id" id="txt_id" class="form-control">
                                    <form action="agregarUsuario" method="post">Usuario</label>
                                        <input type="text" name="txt_usuario" id="txt_usuario" class="form-control">
                                        <form action="agregarUsuario" method="post">Correo</label>
                                            <input type="text" name="txt_correo" id="txt_correo"
                                                class="form-control">
                                            <form action="agregarUsuario" method="post">Password</label>
                                                <input type="password" name="txt_password" id="txt_password"
                                                    class="form-control">
                                                <form action="agregarUsuario" method="post">Estado</label>
                                                    <input type="text" name="txt_estado" id="txt_estado"
                                                        class="form-control">
                                                    <form action="agregarUsuario" method="post">Rol</label>
                                                        <input type="number" name="txt_rol" id="txt_rol"
                                                            class="form-control">





                                                        <button type="submit" class="btn btn-primary" name="btn_guardar"
                                                            id="btn_guardar">Guardar Cambios Bonitos</button>

                                                    </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar esta
                                    cosa</button>

                            </div>
                        </div>
                    </div>
                </div>

<div class="container">
    <div class="row">
        <div class="col">
            <table class="table">
                <thead>
                    <tr>
                        <th>Usuario ID</th>
                        <th>Usuario</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Estado</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos as $usuario): ?>
                    <tr>
                        <td><?=$usuario['usuarios_id'];?></td>
                        <td><?=$usuario['usuario'];?></td>
                        <td><?=$usuario['email'];?></td>
                        <td><?=$usuario['password'];?></td>
                        <td><?=$usuario['estado'];?></td>
                        <td><?=$usuario['rol_id'];?></td>
                        <td>
                            <a href="<?=base_url('eliminar_usuario/').$usuario['usuarios_id'];?>">Liberar esclavo</a>

                        <a href="<?=base_url('buscar_usuario/').$usuario['usuarios_id'];?>">Editar</a>


                        </td>
                    </tr>
                   <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>

</html>