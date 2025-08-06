<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipo Equipos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <h1>Tipo de Equipinhios</h1>

    <!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Agregar Tipo de Equipos tambien llamados acá como Equipinhios
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="agregarEquipo" method="post">
            <label for="" name="" id="" >Equipo ID</label>
            <input type="number" name="txt_equipo_id" id="txt_equipo_id" placeholder="hola">
            <label for="">Equipo</label>
            <input type="text" name="txt_equipo" id="txt_equipo">

        <button type="submit" class="btn btn-primary">Magia, digo, guardado bonito</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        
      </div>
    </div>
  </div>
</div>
    
 <table class="table">
                    <thead>
                        <tr>
                            <th>Equipo Id</th>
                            <th>Nombre</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($datos as $equipo) {  
                    ?>
                        <tr>
                            <td><?php echo($equipo['equipo_id'])?></td>
                            <td><?=$empleado['nombre'];?></td>
                         
                        </tr>
                        <?php
                         }
                    ?>
                    </tbody>
                </table>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>