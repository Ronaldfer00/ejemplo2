<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>  
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #121212;
            color: #ffffff;
            font-family: Arial, sans-serif;
        }
        form, table {
            text-align: center;
            margin: 20px;
        }
        a {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .guardar {
            background-color: green;
            color: white;
            margin-top: 10px;
            
            
        }
        .editar {
            background-color: yellow;
            color: black;
            margin-bottom: 15px;
        }
        .eliminar {
            background-color: red;
            color: white;
        }
        h1 {
            margin-bottom: 20px;
        }
        table {
            width: 80%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid white;
        }
        th, td {
            padding: 10px;
        }
</style>
<body>
    <h1>AGENDA 2024</h1>
    <form  method="post" action="<?=base_url('controlador_contacto/adicionar')?>">
        <label for="">Nombre:</label> <input type="text" id="nombre" name="nombre"><br>
        <br>
        <label for="">Correo:</label> <input type="email" id="gmail" name="gmail"> <br>
        <br>
        <label for="">Telefono:</label> <input type="text" id="telefono" name="telefono"><br>
         <br> 
        </label><input class="guardar" type="submit" value="guardar"><br><br>
        <td><a href="<?= base_url('controlador_contacto/imprimir/' )?>" class="editar">imprimir</a></td>  
    </form>
    <h1>Lista contactos</h1>
 <table border=1>
    <tr>
        <td>id </td>
        <td>Nombre</td>
        <td>Correo</td>
        <td>Telefono</td>
        <td></td>
        <td></td>
    </tr>
    <?php foreach($ver As $fila){ ?>
    <tr>
        <td><?= $fila->idContacto ?></td>
        <td><?= $fila->nombre ?></td>
        <td><?= $fila->correo ?></td>
        <td><?= $fila->telefono ?></td>
        <td><a href="<?= base_url('controlador_contacto/editar/' .$fila->idContacto)?>" class="editar">Editar</a></td>
        <td><a href="<?= base_url('controlador_contacto/eliminar/' .$fila->idContacto)?>" class="eliminar">Eliminar</a></td> 
        
        
    </tr>
    <?php }?>
 </table>
</body>
</html>