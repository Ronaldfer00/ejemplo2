<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Persona</title>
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
    form {
        text-align: center;
        margin: 20px;
    }
</style>
<body>
    <h1>Editar Persona</h1>
    <?php foreach($Datos as $fila) { ?>
    <form method="post" action="">
        <label for="">Nombre:</label> <input type="text" id="nombre" name="nombre" value="<?= $fila->nombre ?>"><br><br>
        <label for="">Apellido Paterno:</label> <input type="text" id="paterno" name="paterno" value="<?= $fila->paterno ?>"><br><br>
        <label for="">Apellido Materno:</label> <input type="text" id="materno" name="materno" value="<?= $fila->materno ?>"><br><br>
        <label for="">Teléfono:</label> <input type="text" id="ci" name="ci" value="<?= $fila->ci ?>"><br><br>
        <label for="">Celular:</label> <input type="text" id="celular" name="celular" value="<?= $fila->celular ?>"><br><br>
        <label for="">Usuario:</label> <input type="text" id="usuario" name="usuario" value="<?= $fila->usuario ?>"><br><br>
        <label for="">ID Rol:</label> <input type="text" id="idRol" name="idRol" value="<?= $fila->idRol ?>"><br><br>
        <input class="guardar" type="submit" id="editar" name="editar" value="Editar">
    </form>
    <?php } ?>
</body>
</html>