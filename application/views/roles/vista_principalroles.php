<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Roles</title>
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
            width: 80%;
        }
        form {
            width: 40%;
            display: flex;
            flex-direction: column;
            align-items: center;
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
            background-color: black;
        }
        .editar {
            background-color: #e0a800;
            color: black;
        }
        .eliminar {
            background-color: red;
            color: white;
        }
        .imprimir {
            background-color:yellow;
            color: black;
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
        input[type="text"] {
            width: 50%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .men{
           
            
        }
    </style>
</head>
<body>
<h1 class="men ">MENU</h1>
    <div class="menu">
        <a href="<?= base_url('controlador_persona/principalpersona/') ?>">Persona</a>
        
    </div>
    <h1>Gestion de Roles</h1>
    
    <form method="post" action="<?= base_url('controlador_roles/adicionar') ?>">
        <label for="nombreRol">Nombre del Rol:</label> <input type="text" id="nombreRol" name="nombreRol"required placeholder=""><br><br>
        <label for="descripcion">Descripción:</label> <input type="text" id="descripcion" name="descripcion" required    placeholder=""><br><br>
        
        <input class="guardar" type="submit" value="Guardar Rol" placeholder="">
     </form>
     <a href="<?= base_url('controlador_roles/imprimir/') ?>"class="imprimir">Imprimir</a>

    

    <h1>Lista de Roles</h1>
    <table>
        <tr>
            <th>ID Rol</th>
            <th>Nombre del Rol</th>
            <th>Descripción</th>
            <th>Editar</th>
            <th>Eliminar</th>
        </tr>
        <?php foreach($ver as $rol) { ?>
            <tr>
                <td><?= $rol->idRol ?></td>
                <td><?= $rol->nombreRol ?></td>
                <td><?= $rol->descripcion ?></td>
                <td><a href="<?= base_url('controlador_roles/editarRol/' . $rol->idRol) ?>" class="editar">Editar</a></td>
                <td><a href="<?= base_url('controlador_roles/eliminar/' . $rol->idRol) ?>" class="eliminar">Eliminar</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>