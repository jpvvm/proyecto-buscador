<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador</title>

    <!---Hay que decirle la versión del jquery que estamos trabajando. Todo lo sacamos de la bilioteca que hemos importado "carpeta: vendor"--->

    <script src="vendor/jquery/jquery-3.2.1.min.js"></script>

    <!---Vamos a trabajar con bootstrap. Pero aquí lo tengo en vendor/DataTables/ Ahora necesito el link de "jquery.dataTables.min.css". --->

    <link rel="stylesheet"  href="vendor/DataTables/jquery.datatables.min.css">	

    <!---Ahora nos traemos la biblioteca de jquery--->

    <script src="vendor/DataTables/jquery.dataTables.min.js" type="text/javascript"></script> 

    <!-- Faltaría traer el estilo CSS con link--->

    <link href="style.css" rel="stylesheet" type="text/css" />

    <!--Traemos las etiquetas CDN de bootstrap para poder copiar y pegar elementos de su web-->

<!--Include via CDN. 

When you only need to include Bootstrap’s compiled CSS or JS, you can use jsDelivr. See it in action with our simple quick start, 
or browse the examples to jumpstart your next project. You can also choose to include Popper and our JS separately. 

-->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


  
    <script>
        $(document).ready(function ()

        /*
       $(document).ready(function)

Es una función de la biblioteca jQuery que asegura que el código JavaScript dentro de ella se ejecute solo después de que el Document Object Model (DOM) de la página esté completamente cargado




        */

        {
            $('#tbl-contact thead th').each(function () {
                var title = $(this).text();
                $(this).html(title+' <input type="text" class="col-search-input" placeholder="Buscar ' + title + '" />');
            });
            
/*
$('#tbl-contact thead th').each(function ()

Esta línea de código, que utiliza una librería como jQuery, significa "seleccionar todos los elementos <th> dentro del <thead> de la tabla con el ID tbl-contact y luego ejecutar una función por cada uno de esos elementos". En esencia, itera sobre los encabezados de la tabla para realizar alguna acción específica en cada uno.
Aquí se desglosa el código:

$('#tbl-contact thead th'): Este es un selector de jQuery que busca en el DOM (Document Object Model) del HTML.

#tbl-contact: Selecciona un elemento por su ID, en este caso, la tabla con el ID "tbl-contact".

thead: Dentro de la tabla seleccionada, busca la etiqueta <thead> (la sección de encabezado de la tabla).

th: Dentro de la sección <thead>, selecciona todas las etiquetas <th> (encabezados de celda). La etiqueta <th> define celdas de encabezado en una tabla.

.each(function () { ... }): Este es un método de jQuery que itera sobre la colección de elementos seleccionados.

function () { ... }: Esta es una función anónima que se ejecutará por cada elemento <th> encontrado.
Dentro de las llaves {...} iría el código que se ejecutará para cada encabezado de celda.

**********************************************************************************************************************************

La línea de código var title = $(this).text() en JavaScript declara una variable llamada title que almacena el texto de un elemento HTML. En concreto: 
var title: Declara una variable llamada title para almacenar un valor. 
$(this): Selecciona el elemento HTML en el que se ha producido un evento, como un clic. 
.text(): Obtiene el contenido de texto de ese elemento seleccionado. 
En resumen: Es una forma común de capturar el texto visible de un elemento (como el de un botón o un enlace) cuando este es interactuado. Por ejemplo, si el código se usa dentro de un manejador de eventos click de un botón con el texto "Ver detalles", la variable title contendrá la cadena "Ver detalles"

*********************************************************************************************************************************


$(this): Se refiere al elemento HTML que desencadenó el evento. En este contexto, es probable que sea el elemento sobre el que se hizo clic o se pasó el cursor.
.html(...): Es un método (común en bibliotecas como jQuery) que se utiliza para establecer o obtener el contenido HTML de un elemento. En este caso, se utiliza para reemplazar el contenido existente. 
title: Es una variable que contiene un texto. Por ejemplo, title podría ser "Nombre del producto" o "Apellido".
<input type="text" class="col-search-input" placeholder="Buscar ' + title + '" />: Este es el nuevo contenido HTML que se insertará.
<input type="text">: Crea un campo de entrada de texto básico. 
class="col-search-input": Asigna una clase CSS al campo de entrada para poder estilizarlo.
`placeholder="Buscar ' + title + '" `: Establece el texto de ejemplo que se muestra dentro del campo de texto hasta que el usuario escribe. En este caso, se construye dinámicamente, por lo que si title es "Producto", el placeholder será "Buscar Producto". 



*/

         var table = $('#tbl-contact').DataTable({
                	"scrollX": true,
            		"pagingType": "numbers",
                "processing": true,
                "serverSide": true,
                "ajax": "server.php",
				"language": {
           		 "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
       			 },
                order: [[2, 'asc']],
                columnDefs: [{
                    targets: "_all",
                    orderable: false
                 }]
            });

/*
***********************************************************************************************************

var table = $('#tbl-contact').DataTable()

Esta línea de código en JavaScript, usada con la librería DataTables, significa que se está creando una instancia de la tabla HTML con el ID tbl-contact y se está guardando en la variable table para poder manipularla posteriormente en el código. El comando .DataTable() inicializa la tabla y le añade todas las funcionalidades avanzadas que ofrece la librería, como paginación, búsqueda y ordenación. 
var table =: Declara una variable llamada table para almacenar la instancia de la tabla.
$('#tbl-contact'): Es una consulta de jQuery que selecciona un elemento HTML por su ID. En este caso, busca el elemento de la tabla con el ID tbl-contact.
.DataTable(): Es el método de la librería DataTables que se llama sobre el elemento seleccionado para convertirlo en una tabla interactiva y con todas sus funcionalidades.



"scrollX": true,
scrollX es una propiedad en programación web y de aplicaciones que representa la posición de desplazamiento horizontal actual de un elemento, como una ventana o una vista


pagingType
pagingType se refiere a un tipo de paginación, que en programación y sistemas informáticos, determina cómo se manejan los datos que se presentan en partes, en lugar de mostrarlo todo a la vez. 

"Processing"
"Processing" puede significar "procesamiento" o "tramitación" en español, refiriéndose a la acción de tratar o procesar información o datos

"ServerSide"
"ServerSide" significa que una acción o proceso se ejecuta en el servidor en lugar del navegador del usuario (cliente)


La expresión "ajax": "server.php" 
generalmente indica que se está utilizando AJAX (JavaScript asíncrono y XML) para enviar una petición a un script llamado server.php. Esto permite actualizar partes de una página web sin recargarla por completo, ya que el script PHP en el servidor procesa la solicitud y devuelve los datos necesarios en segundo plano. 
ajax: Es la tecnología subyacente que permite realizar la comunicación asíncrona entre el navegador del usuario y el servidor.
"server.php": Es el archivo específico en el servidor que será llamado para procesar la petición. Este script, escrito en PHP, contendrá la lógica para manejar la solicitud, interactuar con una base de datos si es necesario y, finalmente, devolver la respuesta al cliente

order: [[2, 'asc']] significa que se deben ordenar los resultados en orden ascendente (asc) basándose en la segunda columna (2) de una tabla. En otras palabras, la consulta ordenará los datos comenzando con el valor más bajo y avanzando hacia el más alto en la segunda columna,. 


columnDefs es una opción en la librería DataTables que se utiliza para definir opciones específicas para una o más columnas de una tabla, lo que permite personalizar el comportamiento y la apariencia de esas columnas. Esta opción se utiliza para aplicar configuraciones como el formato (render), el nombre, la alineación, y otras propiedades a columnas seleccionadas, generalmente a través de su índice o usando selectores CSS. 

event.target (manejo de eventos)
Qué es: La propiedad event.target dentro de un controlador de eventos apunta al elemento HTML que originó el evento (como un clic, un movimiento del ratón, una pulsación de tecla, etc.)

"Orderable" no es un término oficial en JavaScript, sino que se refiere a la capacidad de ordenar elementos, comúnmente a través del método sort() para arreglos o con librerías como jQueryUI para elementos visuales. Se utiliza para ordenar datos en un arreglo, una tabla o una lista según un criterio específico, ya sea numérico, de texto o personalizado



*/
            table.columns().every(function () {
                var table = this;
                $('input', this.header()).on('keyup change', function () {
                    if (table.search() !== this.value) {
                    	   table.search(this.value).draw();
                    }
                });
            });
        });

    </script>










  
   <!--script>

    $(document).ready(function(){

   $('#tbl-contact thead th').each( function (){
    var title = $(this).text();
    $(this).html(title + ' <input type="text" class="col-search-input" placeholder=" Buscar' + title + " />");
   });

   var table =$('#tbl-contact').DataTable({
    "scrollX": true,
    "pagingType":"numbers",
    "processing": true,
    "ajax": "server.php",
    "language":{
     "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
    },
    order:[[2,'asc']],
    columnDefs:[{
        targets: "_all",
        orderable: false
    }]
   });

   table.columns().every(function(){
     var table =this;
     $('input', this.header()).on( 'keyup change' , function (){
        if(table.search() !== this.value){
             table.search(this.value).draw();
        }

     });

   });

    });


   </script-->












</head>
<body>


    

 <div class="datatable-container">
        <h2>Buscar Estudiantes</h2>

        <br>

<!-- ========== Start Dark Dropdown (Bootstrap)========== -->

<!---Vamos a la página de Bootstrap - Documentation - Components - Dropdown y copiamos el "Dark Dropdown"--->

    <!--Le vamos tb a incluir un icono de bootstrap en cada opción del menú dropdown:
    
    https://icons.getbootstrap.com/icons/clipboard2-check/
    
    -->

<div class="dropdown">
  <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
    MENÚ
  </button>
  <ul class="dropdown-menu dropdown-menu-dark">
    <li><a class="dropdown-item active" href="#" data-bs-toggle="modal" data-bs-target="#modalId">  <!---Modal 1 (registrar)--->
        

<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard2-check" viewBox="0 0 16 16">
  <path d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z"/>
  <path d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"/>
  <path d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0z"/>
</svg>Registrar

        <!-- Modal trigger button (Lo he cortado del modal de abajo de modal-modificar) y lo personalizo n 
         -->




</a></li>
    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalId2">    <!---Modal 1 (modificar)--->

<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard2-check" viewBox="0 0 16 16">
  <path d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z"/>
  <path d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"/>
  <path d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0z"/>
</svg>Modificar</a></li>

    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalId3">    <!---Modal 1 (eliminar)--->
        
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard2-check" viewBox="0 0 16 16">
  <path d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z"/>
  <path d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"/>
  <path d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0z"/>
</svg>Eliminar</a></li>

    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-in-left" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M10 3.5a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v9a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-2a.5.5 0 0 1 1 0v2A1.5 1.5 0 0 1 9.5 14h-8A1.5 1.5 0 0 1 0 12.5v-9A1.5 1.5 0 0 1 1.5 2h8A1.5 1.5 0 0 1 11 3.5v2a.5.5 0 0 1-1 0z"/>
  <path fill-rule="evenodd" d="M4.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H14.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708z"/>
</svg>Ir atrás</a></li>
  </ul>
</div>



<!-- ========== End Dark Dropdown (Bootstrap)========== -->

        <hr>
        <table name="tbl-contact" id="tbl-contact" class="display" cellspacing="0" width="100%">   

            <thead>
                <tr>
                    
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Fecha Nacimiento</th>

                </tr>
            </thead>
            
        </table>
    </div>

        <!-- ========== Start modal-registrar (bs5-modal-default) ========== -->
        

        
        <!-- Modal Body -->
        <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
        <div
            class="modal fade"
            id="modalId"
            tabindex="-1"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
            
            role="dialog"
            aria-labelledby="modalTitleId"
            aria-hidden="true"
        >
            <div
                class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-ml"
                role="document"
            >
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitleId">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-clipboard" viewBox="0 0 16 16">
  <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z"/>
  <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z"/>
</svg> Registrar Estudiantes
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        
                    <!---Trabajamos el body--->

                    <!-- ========== Start form. Va a tener 5 inputs, que son las columnas de la BD: nombres, apellidos, direccion, telefono, fecha_de_naci. Ponerlos en el "name" ========== -->                  
                    
                    <form action="conec/registrar.php" method="post">

                    <!-- ========== Start bs5-input Nombre========== -->

                    <div class="mb-3">
                        <label for="" class="form-label">Nombre</label>
                        <input
                            type="text"
                            class="form-control"
                            name="nombres"      
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    
                    
                    <!-- ========== End bs5-input Nombre========== -->

                    <!-- ========== Start bs5-input 2 ========== -->

                    <div class="mb-3">
                        <label for="" class="form-label">Apellidos</label>
                        <input
                            type="text"
                            class="form-control"
                            name="apellidos"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    
                    
                    <!-- ========== End bs5-input 2 ========== -->

                    <!-- ========== Start bs5-input 3 ========== -->

                    <div class="mb-3">
                        <label for="" class="form-label">Dirección</label>
                        <input
                            type="text"
                            class="form-control"
                            name="direccion"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    
                    
                    <!-- ========== End bs5-input 3 ========== -->

                    <!-- ========== Start bs5-input 4 ========== -->

                    <div class="mb-3">
                        <label for="" class="form-label">Teléfono</label>
                        <input
                            type="text"
                            class="form-control"
                            name="telefono"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    
                    
                    <!-- ========== End bs5-input 4 ========== -->

                    <!-- ========== Start bs5-input 5 ========== -->

                    <div class="mb-3">
                        <label for="" class="form-label">Fecha_de_nacimiento</label>
                        <input
                            type="date"
                            class="form-control"
                            name="fecha_de_naci"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    
                    
                    <!-- ========== End bs5-input 5 ========== -->
                    
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Salir
                        </button>

                        <button type="submit" class="btn btn-primary">Registrar</button> <!-- button type: "submit"--->

                    </form>

                    <!-- ========== End form ========== -->

                    </div>
                </div>
            </div>
        </div>
        
        <!-- Optional: Place to the bottom of scripts -->
        <script>
            const myModal = new bootstrap.Modal(
                document.getElementById("modalId"),
                options,
            );
        </script>
        
        <!-- ========== End modal-registrar (bs5-modal-default)========== -->

        <!-- ========== Start Script Advertencia ========== -->

        <script>


        </script>
        
        <!-- ========== End Script Advertencia ========== -->
        

        <!-- ========== Start modal-modificar. Como es un 2º modal hay que cambiar 3 cositas a modalId2 (data-bs-target, id y el botón) ========== -->
       
        <!-- Modal Body -->
        <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
        <div
            class="modal fade"
            id="modalId2"
            tabindex="-1"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
            
            role="dialog"
            aria-labelledby="modalTitleId"
            aria-hidden="true"
        >
            <div
                class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
                role="document"
            >
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitleId">
                            Modal Title
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        
                    <!-- ========== Start form ========== -->

                    <form action="pagina2.php" method="post">

                    <!-- ========== Start bs5-input 1 ========== -->

                    <div class="mb-3">
                        <label for="" class="form-label">Ingrese Telefono</label>
                        <input
                            type="text"
                            class="form-control"
                            name="telefono"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    
                    
                    <!-- ========== End bs5-input 1 ========== -->
                    





                    



                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Close
                        </button>
                        <button type="submit" class="btn btn-primary">Consultar</button>

                    </form>
                    
                    <!-- ========== End form ========== -->

                    </div>
                </div>
            </div>
        </div>
        
        <!-- Optional: Place to the bottom of scripts -->
        <script>
            const myModal2 = new bootstrap.Modal(
                document.getElementById("modalId"),
                options,
            );
        </script>
        
        
        <!-- ========== End modal-modificar ========== -->

        <!-- ========== Start modal-eliminar. Aqui ponemos modalId3 (lo cambiamos en los 3 sitios) ========== -->
        
        <!-- Modal Body -->
        <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
        <div
            class="modal fade"
            id="modalId3"
            tabindex="-1"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
            
            role="dialog"
            aria-labelledby="modalTitleId"
            aria-hidden="true"
        >
            <div
                class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
                role="document"
            >
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitleId">
                            Modal title
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        
                    <!-- ========== Start form eliminar ========== -->

                    <form action="pagina4.php" method="post">

                    <label for="">Ingrese número a eliminar</label>

                    <input type="text" name="telefono">
                    


                    



                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Close
                        </button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    
                    </form>
                    
                    <!-- ========== End form eliminar ========== -->

                    </div>
                </div>
            </div>
        </div>
        
        <!-- Optional: Place to the bottom of scripts -->
        <script>
            const myModal3 = new bootstrap.Modal(
                document.getElementById("modalId"),
                options,
            );
        </script>
        
        
        <!-- ========== End modal-eliminar ========== -->
        
        
        

</body>
</html>