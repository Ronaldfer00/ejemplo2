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
</style>
<body>
    <h1>editar agenda</h1>
<?php foreach($Datos as $fila){ ?>
<form  method="post" action="">
        <label for="">Nombre:</label> <input type="text" id="nombre" name="nombre" VALUE="<?=$fila->nombre?>"><br>
        <br>
        <label for="">Correo:</label> <input type="email" id="gmail" name="gmail"  VALUE="<?=$fila->correo?>"> <br>
        <br>
        <label for="">Telefono:</label> <input type="text" id="telefono" name="telefono"  VALUE="<?=$fila->telefono?>"><br>
         <br> 

        <input class="guardar"  type="submit" id="editar" name="editar" value="editar">

          
        
    </form>

    <?php }?>
</body>
</html>