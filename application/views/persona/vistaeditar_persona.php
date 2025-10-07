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
    form, table {
            background-color: #f8f8f8;
            color: #333;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin: 20px;
            text-align: center;
            width: 25%;
    }
    form {
        text-align: center;
        margin: 20px;
    }
    .guardar {
        background-color: green;
        color: white;
        margin-top: 10px;
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
    }
    input[type="text"], input[type="password"], select {
        margin-left: 10px;
        padding: 5px;
    }
</style>
<body>
    <h1>Editar Persona</h1>
    <?php foreach($Datos as $fila) { ?>
    <form method="post" action="<?= base_url('controlador_persona/editar/'.$fila->idPersona) ?>">
        <label for="nombre">Nombre:</label> 
        <input type="text" id="nombre" name="nombre" value="<?= $fila->nombre ?>" required><br><br>
        
        <label for="paterno">Apellido Paterno:</label> 
        <input type="text" id="paterno" name="paterno" value="<?= $fila->paterno ?>" required><br><br>
        
        <label for="materno">Apellido Materno:</label> 
        <input type="text" id="materno" name="materno" value="<?= $fila->materno ?>" required><br><br>
        
        <label for="ci">CI:</label> 
        <input type="text" id="ci" name="ci" value="<?= $fila->ci ?>" required><br><br>
        
        <label for="celular">Celular:</label> 
        <input type="text" id="celular" name="celular" value="<?= $fila->celular ?>" required><br><br>
        
        <label for="usuario">Usuario:</label> 
        <input type="text" id="usuario" name="usuario" value="<?= $fila->usuario ?>" required><br><br>
        
        <label for="password">Contraseña:</label> 
        <input type="password" id="password" name="password" value="<?= $fila->password ?>" required><br><br>
        <label for="">ROL:</label>
        <select name="idRol" required>
    <option value="">Seleccione un rol</option>
    <?php foreach($roles as $rol) { ?>
        <option value="<?= $rol->idRol ?>" <?= ($Datos[0]->idRol == $rol->idRol) ? 'selected' : '' ?>>
            <?= $rol->nombreRol ?>
        </option>
    <?php } ?>
</select><br><br>

<input class="guardar" type="submit" id="editar" name="editar" value="Guardar Cambios">
    </form>
    
    <?php } ?>
</body>
</html>