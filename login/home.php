<?php
session_start();

// Evita que la página se guarde en caché
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

if (!isset($_SESSION['usuario'])) {
    header("Location: index.html");
    exit;
}
require 'config/conexion.php';

$db = new Database();
$con = $db->conectar();

$comando = $con->prepare("SELECT id_vacante, posicion, anos_experiencia, conocimientos,modalidad,zona_trabajo,horario,salario FROM vacantes");
$comando->execute();
$resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacantes</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <!-- data table js -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.5/css/dataTables.dataTables.min.css">
    <script src="https://cdn.datatables.net/2.0.5/js/dataTables.min.js"></script>
    <!-- data table js -->

</head>
<style>
    .navbar{
        background-color: var(--azul-ait);
        padding: 0 2%;
        height: 70px;
        box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.4);

    }
    .logo{
        width: 60px;
        aspect-ratio: 1/1;
        object-fit: contain;
    }
    .texto_vacante{
        color: #ffffff;
        margin: 0;
        font-size: 18px;
    }
    a{
        text-decoration: none;
    }
    .mas{
        width: 15px;
        aspect-ratio: 1/1;
        margin: 0 30px 0 5px;
    }
    .boton_editar{
        color: #ffffff;
        background-color: #A3DCDD;
        border-color: #A3DCDD;
    }
    #eliminar{
        color: #ffffff;
        background-color: #FF5656;
        border-color: #FF5656;
    }
    .dt-layout-row .dt-layout-table{
        border-radius: 15px !important;
    }
    div.dt-container .dt-search input {
        border-radius: 10px !important;
    }
    div.dt-container select.dt-input {
        border-radius: 10px !important;

    }
    table>thead {
        vertical-align: bottom;
        background-color: var(--azul-claro);
        color: #ffffff;
        
    }
    /* table thead tr th{
        font-size: 1rem !important;
        font-weight: 400 !important;
        line-height: 1.5 !important;
    } */
  table thead tr th{
        font-size: 12px !important;
        font-weight: 400 !important;
        line-height: 1 !important;
    }
    table.dataTable>tbody>tr>td {
        line-height: 1 !important;
        font-size: 14px
        /* background-color: #f1f1f1; */
    }
</style>
<body>
    <nav class="navbar ">
        <div class="container-fluid">
            <a class="navbar-brand">
                <img src="../imagenes/nav/Logo.svg" class="logo" alt="" >
            </a>
            <form class="d-flex">
                <div class="row g-0 ">
                    <div class="col-auto col-lg-auto">
                        <p class="texto_vacante"> Nueva vacante</p>
                    </div>
                    <div class="col-auto col-lg-auto" >
                        <a href="nuevo.php" class="" data-bs-toggle="modal" data-bs-target="#exampleModalNueva">
                            <img src="imagenes/mas-02.svg" class="mas" alt=""> 
                        </a>
                    </div>
                    <div class="col-auto col-lg-auto">
                         <a href="logout.php" >
                            <p class="texto_vacante">Salir </p>
                        </a>
                    </div>
                    <div class="col-auto col-lg-auto">
                        s<img src="imagenes/flecha_roja.svg" class="mas" alt="">
                    </div>
                </div>
            </form>
        </div>
    </nav>
    <!-- <nav class="navbar navbar-light ">
        <div class="container-fluid ">
            <a class="navbar-brand">
                <img src="../imagenes/nav/Logo.svgs" class="logo" alt="" >
            </a>
            <form class="d-flex">
            <div class="row" style="text-align: -webkit-right;">
                <div class="col-6">
                    <a href="nuevo.php" class="" data-bs-toggle="modal" data-bs-target="#exampleModalNueva">
                        <img src="../imagenes/carreras/mas.svg" class="mas" alt="">
                        <p class="texto_vacante"> Nueva vacante</p>
                    </a>
                    
                </div>
                <div class="col-6">
                    <a href="logout.php" >
                        <p class="texto_vacante m-0">Salir </p>
                    </a>
                </div>
               
            </div>
            </form>
        </div>
    </nav> -->
    <main class="container-fluid contenedor">
        <div class="p-3 ">
            <div class="row py-3">
                <div class="col">
                    <table id="mytable" class="table table-border rounded-3">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Posición</th>
                                <th>Años de experiencia</th>
                                <th>Conocimientos</th>
                                <th>Modalidad</th>
                                <th>Zona de trabajo</th>
                                <th>Horario</th>
                                <th>Salario</th>
                                <th>Edición</th>
                                <th>Edición</th>

                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            foreach ($resultado as $row) {
                            ?>
                                <tr>
                                    <td><?php echo $row['id_vacante']; ?></td>
                                    <td><?php echo $row['posicion']; ?></td>
                                    <td><?php echo $row['anos_experiencia']; ?></td>
                                    <td><?php echo $row['conocimientos']; ?></td>
                                    <td><?php echo $row['modalidad']; ?></td>
                                    <td><?php echo $row['zona_trabajo']; ?></td>
                                    <td><?php echo $row['horario']; ?></td>
                                    <td><?php echo $row['salario']; ?></td>
                                    <td>
                                        <a  name="editar" value="<?php echo $row['id_vacante']; ?>" class="btn boton_editar">Editar</a>
                                    </td>
                                    <td>
                                        <a name="eliminar" id="eliminar"  value="<?php echo $row['id_vacante']; ?>"  class="btn btn-danger">Eliminar</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
<!-- notificacion de agregado -->
<div ID="toast_agregado" class="toast" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed;
    bottom: 5%;
    right: 5%;">
        <div class="toast-header">
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Regsitro agregado con exito
        </div>
    </div>
<!-- notificacion de agregado -->
<!-- notificacion de eliminado -->
    <div ID="toast_eliminar" class="toast" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed;
    bottom: 5%;
    right: 5%;">
        <div class="toast-header">
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Regsitro eliminado con exito
        </div>
    </div>
<!-- notificacion de eliminado -->
<!-- notificacion de editado -->
<div ID="toast_editar" class="toast" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed;
    bottom: 5%;
    right: 5%;">
        <div class="toast-header">
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Registro editado con éxito
        </div>
    </div>
<!-- notificacion de editado -->
<!-- Modal editar vacante -->
<div class="modal fade" id="exampleModalEditar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar vacante</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

      <div class="row">
                <div class="col">
                    <form id="form_editar" class="row g-0 g-3 " method="POST"  autocomplete="off">
                    <input type="hidden" id="id_vacante" name="id_vacante" value="">
                        <div class="row g-0 justify-content-center">
                            <div class="col-md-5">
                                <label for="posicion" class="form-label">Posición</label>
                                <input type="text" id="posicion" name="posicion" class="form-control" value="" required>
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-5">
                                <label for="anos_experiencia" class="form-label">Años de experiencia</label>
                                <input type="text" id="anos_experiencia" name="anos_experiencia" class="form-control" value="" required>
                            </div>
                        </div>
                        <div class="row g-0 justify-content-center">
                            <div class="col-md-5">
                                <label for="conocimientos" class="form-label">Conocimientos</label>
                                <textarea type="text" rows="4" cols="50" id="conocimientos" name="conocimientos" class="form-control" required></textarea>
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-5">
                                <label for="modalidad" class="form-label">Modalidad</label>
                                <input type="text" id="modalidad" name="modalidad" class="form-control" value="" required>
                            </div>
                        </div>
                        <div class="row g-0 justify-content-center">
                            <div class="col-md-5">
                                <label for="zona_trabajo" class="form-label">Zona de trabajo</label>
                                <input type="text" id="zona_trabajo" name="zona_trabajo" class="form-control" value="" required>
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-5">
                                <label for="horario" class="form-label">Horario de trabajo</label>
                                <input type="text" id="horario" name="horario" class="form-control" value="" required>
                            </div>
                        </div>
                        <div class="row g-0 justify-content-center">
                            <div class="col-md-5">
                                <label for="salario" class="form-label">Rango salarial</label>
                                <input type="text" id="salario" name="salario" class="form-control" value="" required>
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-5">
                                
                            </div>
                        </div>
                        
                        <div class="col-md-12" style="text-align: -webkit-right;">
                            <a class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</a>
                            <button type="submit" class="btn btn-primary" name="registro">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
      </div>
    
    </div>
  </div>
</div>
<!-- Modal editar vacante -->
<!-- Modal AGREGAR NUEVA VACANTE -->
<div class="modal fade" id="exampleModalNueva" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Nueva vacante</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <div class="row">
                <div class="col">
                    <form id="form_agregar" class="row g-0 g-3 " method="POST"  autocomplete="off">
                        <div class="row g-0 justify-content-center">
                            <div class="col-md-5">
                                <label for="posicion" class="form-label">Posición</label>
                                <input type="text" id="posicion" name="posicion" class="form-control" required>
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-5">
                                <label for="anos_experiencia" class="form-label">Años de experiencia</label>
                                <input type="text" id="anos_experiencia" name="anos_experiencia" class="form-control" required>
                            </div>
                        </div>
                        <div class="row g-0 justify-content-center">
                            <div class="col-md-5">
                                <label for="conocimientos" class="form-label">Conocimientos</label>
                                <textarea type="text" rows="4" cols="50" id="conocimientos" name="conocimientos" class="form-control" required></textarea>
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-5">
                                <label for="modalidad" class="form-label">Modalidad</label>
                                <input type="text" id="modalidad" name="modalidad" class="form-control" required>
                            </div>
                        </div>
                        <div class="row g-0 justify-content-center">
                            <div class="col-md-5">
                                <label for="zona_trabajo" class="form-label">Zona de trabajo</label>
                                <input type="text" id="zona_trabajo" name="zona_trabajo" class="form-control" required>
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-5">
                                <label for="horario" class="form-label">Horario de trabajo</label>
                                <input type="text" id="horario" name="horario" class="form-control" required>
                            </div>
                        </div>
                        <div class="row g-0 justify-content-center">
                            <div class="col-md-5">
                                <label for="salario" class="form-label">Rango salarial</label>
                                <input type="text" id="salario" name="salario" class="form-control" required>
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-5">
                                
                            </div>
                        </div>
                        
                        <div class="col-md-12" style="text-align: -webkit-right;">
                            <a class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</a>
                            <button type="submit" class="btn btn-primary" name="registro">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button submit" class="btn btn-primary">Agregar</button>
      </div> -->
    </div>
  </div>
</div>
<!-- Modal AGREGAR NUEVA VACANTE -->

<div id="respuesta"></div>
</body>
<script>
    //data table
    new DataTable('#mytable', {
        pagingType: 'numbers',
        layout: {
            bottomEnd: {
                paging: {
                    boundaryNumbers: false
                }
            }
        },
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.0.5/i18n/es-MX.json'
        },
    });
    var myModal = new bootstrap.Modal(document.getElementById('exampleModalNueva'));
    //data table
    $("#form_agregar").submit(function(e) {
        e.preventDefault();    
        var formData = new FormData(this);
        $.ajax({
            data: formData,
            url: 'guardar.php',
            type: 'post',
            processData: false,
            contentType: false,
            beforeSend: function () {
                      $("#respuesta").html("Procesando, espere por favor...");
              },
              success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve
                      // $("#respuesta").html(response);
                    //   $('#exampleModalNueva').modal('hide');
                        myModal.hide();

                      makeAjax();
              }

        })
        
    });
    $("#form_editar").submit(function(e) {
        e.preventDefault();    
        var formData = new FormData(this);
        $.ajax({
            data: formData,
            url: 'guardar.php',
            type: 'post',
            processData: false,
            contentType: false,
            beforeSend: function () {
                      $("#respuesta").html("Procesando, espere por favor...");
              },
              success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve
                      $("#respuesta").html(response);
                      $('#exampleModalEditar').modal('hide');
                        makeAjax();
                    //   $('#toast_editar').toast('show');
                      // $("#toast_eliminar").show();
              }

        })
        
    });
    //AJAX ELIMINAR
    $('[name="eliminar"]').on('click', function(e){
        var myToastEl = document.getElementById('toast_eliminar')
        e.preventDefault();
        var parametros = {
                "id_vacante" : $(this).attr('value')
        };
        $.ajax({
                data:  parametros, //datos que se envian a traves de ajax
                url:   'eliminar.php', //archivo que recibe la peticion
                type:  'post', //método de envio
                beforeSend: function () {
                      
                        // $("#respuesta").html("Procesando, espere por favor...");
                },
                success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve
                        // $("#respuesta").html(response);
                        $('#toast_eliminar').toast('show');
                        setTimeout(() => {
                            makeAjax();
                        }, "3000");
                        // $("#toast_eliminar").show();
                }
        });
    });
    //AJAX EDITAR
    $('[name="editar"]').on('click', function(e){
        e.preventDefault();
        var parametros = {
                "id_vacante" : $(this).attr('value')
        };
        $.ajax({
                data:  parametros, //datos que se envian a traves de ajax
                url:   'editar.php', //archivo que recibe la peticion
                type:  'post', //método de envio
                beforeSend: function () {
                        $("#respuesta").html("Procesando, espere por favor...");
                },
                success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve
                        // $("#respuesta").html(response.toString());
                        try {
                            const row = JSON.parse(response);
                            // Resto del código aquí...
                            // console.log(row['posicion']);
                            $('#id_vacante').val(row['id_vacante']);
                            $('#posicion').val(row['posicion']);
                            $('#anos_experiencia').val(row['anos_experiencia']);
                            $('#conocimientos').val(row['conocimientos']);
                            $('#modalidad').val(row['modalidad']);
                            $('#zona_trabajo').val(row['zona_trabajo']);
                            $('#horario').val(row['horario']);
                            $('#salario').val(row['salario']);
                            $('#exampleModalEditar').modal('show');
                            // $('#toast_eliminar').toast('show');
                            // // $("#toast_eliminar").show();
                        } catch (error) {
                            console.error("Error al analizar JSON:", error);
                            // Manejo de errores aquí...
                        }
                        
                }
        });
    });
    function makeAjax() {
        $.ajax({
            url: "",
            context: document.body,
            success: function(s,x){
                $(this).html(s);
            }
        });
    }
    // makeAjax();


</script>

</html>