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
    
<div class="container">
    <div class="row">
        <div class="col-4 offset-4">
           <h1>Actualizar</h1>
                                <form action="agregarUsuario" method="post">ID</label>
                                    <input type="number" name="txt_id" id="txt_id" class="form-control" value="<?=$datos['usuarios_id'];?>" >
                                    <form action="agregarUsuario" method="post">Usuario</label>
                                        <input type="text" name="txt_usuario" id="txt_usuario" class="form-control" value="<?=$datos['usuario'];?>">
                                        <form action="agregarUsuario" method="post">Correo</label>
                                            <input type="text" name="txt_correo" id="txt_correo"
                                                class="form-control" value="<?=$datos['email'];?>">
                                            <form action="agregarUsuario" method="post">Password</label>
                                                <input type="password" name="txt_password" id="txt_password"
                                                    class="form-control" value="<?=$datos['password'];?>">
                                                <form action="agregarUsuario" method="post">Estado</label>
                                                    <input type="text" name="txt_estado" id="txt_estado"
                                                        class="form-control" value="<?=$datos['estado'];?>">
                                                    <form action="agregarUsuario" method="post">Rol</label>
                                                        <input type="number" name="txt_rol" id="txt_rol"
                                                            class="form-control" value="<?=$datos['rol_id'];?>">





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






                </body>
</html>