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
        background-color: #f8f8f8;
            color: #333;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin: 20px;
            text-align: center;
            width: 20%;
        }
    .guardar {
        background-color: green;
        color: white;
        margin-top: 10px;
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
    }
</style>
<body>
<h1>Editar Roles</h1>
    <?php foreach($Datos as $fila){ ?>
        <form  method="post" action="">
        <label for="">Nombre del Rol:</label> <input type="text" id="nombreRol" name="nombreRol" VALUE="<?=$fila->nombreRol?>"required><br>
        <br>
        <label for="">Descripción:</label> <input type="text" id="descripcion" name="descripcion"  VALUE="<?=$fila->descripcion?>"required> <br>
        <br>
        <input class="guardar"  type="submit" id="editar" name="editar" value="Guardar Cambios">

          
        
    </form>

    <?php }?>

</body>
</html>