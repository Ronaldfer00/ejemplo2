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
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin: 20px;
            text-align: center;
            width:80%;
            text-align: left;
        }
        form {
            
            width: 40%;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: left;
        }

        a {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .menu {
            display: flex;
            justify-content: left;
            margin-bottom: 20px;
            width: 100%;
            background-color: blue;
            
            
        }
        .menu a {
            background-color: black;
            color: white;
            margin: 0 10px;
            
        }
        .guardar {
            background-color: #4CAF50;
            color: white;
            margin-top: 10px;
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .guardar:hover {
            background-color: yellow;
        }
        .editar {
            background-color: #e0a800;
            color: black;
        }
        .eliminar {
            background-color: red;
            color: white;
        }
        h1 {
            margin-bottom: 20px;
            
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table, th, td {
            border: 2px solid #ddd;
        }
        th, td {
            padding: 10px;
        }
        input[type="text"], input[type="password"], select {
            width: 60%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: left;
        }
        .label{
            display: block;
            text-align: left;
            margin-top: 10px;
           
            
        }
        .imprimir {
            background-color:yellow;
            color: black;
        }
    </style>
</style>
<body>
<h1 class="men">MENU </h1>
    <div id="men" class="menu">
        <a href="<?= base_url('controlador_roles/principal/') ?>">Rol</a>
            </div>
    <h1>GESTION DE PERSONAS</h1>
  
    <form method="post" action="<?= base_url('controlador_persona/adicionar') ?>">
        <label class="label" for="">Nombre:</label> <input type="text" id="nombre" name="nombre"required placeholder=""><br><br>
        <label class="label"for="">Apellido Paterno:</label> <input type="text" id="paterno" name="paterno"required placeholder=""><br><br>
        <label class="label"for="">Apellido Materno:</label> <input type="text" id="materno" name="materno"required placeholder=""><br><br>
        <label class="label"for="">CI:</label> <input type="text" id="ci" name="ci"required placeholder=""><br><br>
        <label class="label"for="">Celular:</label> <input type="text" id="celular" name="celular"required placeholder=""><br><br>
        <label class="label"for="">Usuario:</label> <input type="text" id="usuario" name="usuario"required placeholder=""><br><br>
        <label class="label"for="">Contraseña:</label> <input type="password" id="password" name="password"required placeholder=""><br><br>
        <label class="label"for="">ROL:</label>
        
        <select name="idRol" required>
            <option value="">Seleccione un rol</option>
            <?php foreach($roles as $rol) { ?>
        <option value="<?= $rol->idRol ?>"><?= $rol->nombreRol ?></option>
            <?php } ?>
        </select>     <br><br>   
        
        <input class="guardar" type="submit" value="Guardar"><br><br>
        

    </form>

    <td><a href="<?= base_url('controlador_persona/imprimir/' )?>" class="imprimir">imprimir</a></td>

    <h1>Lista de Personas</h1>
    <table border=1>
        <tr>
            <td>ID</td>
            <td>Nombre</td>
            <td>Apellido Paterno</td>
            <td>Apellido Materno</td>
            <td>CI</td>
            <td>Celular</td>
            <td>Usuario</td>
            <td>contraseña</td>
            <td>ID Rol</td>
            <td>Eliminar</td>
            <td>Editar</td>
        </tr>
        <?php foreach($ver as $fila) { ?>
        <tr>
            <td><?= $fila->idPersona ?></td>
            <td><?= $fila->nombre ?></td>
            <td><?= $fila->paterno ?></td>
            <td><?= $fila->materno ?></td>
            <td><?= $fila->ci ?></td>
            <td><?= $fila->celular ?></td>
            <td><?= $fila->usuario ?></td>
            <td><?= $fila->password ?></td>
            <td><?= $fila->nombreRol ?></td>

            

            <td><a href="<?= base_url('controlador_persona/editar/' . $fila->idPersona) ?>" class="editar">Editar</a></td>
            <td><a href="<?= base_url('controlador_persona/eliminar/' . $fila->idPersona) ?>" class="eliminar">Eliminar</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>