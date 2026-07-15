<?php
require_once 'conexion.php';

// ESTO ES LO QUE SOLUCIONA LOS ERRORES:
// Solo ejecutamos la lógica si el botón 'btnGuardar' fue presionado
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btnGuardar'])) {
    
    // Ahora sí, obtenemos los datos con seguridad
    $dui = $_POST['txtDui'] ?? '';
    $nombres = $_POST['txtNombres'] ?? '';
    $apellidos = $_POST['txtApellidos'] ?? '';
    $fechaNacimiento = $_POST['dtpNacimiento'] ?? ''; // Aquí estaba el error de la línea 16
    $sexo = $_POST['rbSexo'] ?? '';
    $telefono = $_POST['txtTelefono'] ?? '';
    $correo = $_POST['txtCorreo'] ?? '';
    $institucion = $_POST['txtInstitucion'] ?? '';
    $promedio = $_POST['txtPromedio'] ?? '';
    $ingreso = $_POST['txtIngreso'] ?? '';
    $tipoBeca = $_POST['cmbTipoBeca'] ?? '';

    // Validación mínima
    if (!empty($dui) && !empty($nombres)) {
        $sql = "INSERT INTO aspirantes (dui, nombres, apellidos, fecha_nacimiento, sexo, telefono, correo, institucion_estudio, promedio, ingreso_familiar, id_tipo) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = array($dui, $nombres, $apellidos, $fechaNacimiento, $sexo, $telefono, $correo, $institucion, $promedio, $ingreso, $tipoBeca);
        
        $stmt = sqlsrv_query($conn, $sql, $params);
        
        if ($stmt) {
            echo "<script>alert('Registro exitoso');</script>";
        } else {
            echo "Error al guardar.";
            print_r(sqlsrv_errors());
        }
    }

    // ... dentro de tu bloque de procesamiento, donde verificas el resultado:
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt) {
            echo "<script>alert('Registro guardado exitosamente.');</script>";
        } else {
            // Capturamos los errores
            $errors = sqlsrv_errors();
            if ($errors[0]['code'] == 2627 || $errors[0]['code'] == 2601) {
                // Código 2627/2601 es violación de llave única (duplicado)
                echo "<script>alert('Error: Ya existe un aspirante registrado con este DUI.');</script>";
            } else {
                echo "<script>alert('Ocurrió un error al guardar los datos.');</script>";
            }
        }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilo.css">
    <title>Beca Joven Lourdes 2026</title>
</head>
<body>

<div class="card">
    <div class="header">
        <h1>Beca Joven Lourdes 2026</h1>
        <p>Completa tus datos para inscribirte. Todos los campos con * son obligatorios.</p>
    </div>

    <form method="POST" action="index.php">
        <h4 class="section-title">● DATOS PERSONALES</h4>
        <label>DUI *</label>
        <input type="text" name="txtDui" placeholder="00000000-0" required>
        
        <div class="row">
            <div class="col">
                <label>Nombres *</label>
                <input type="text" name="txtNombres" required>
            </div>
            <div class="col">
                <label>Apellidos *</label>
                <input type="text" name="txtApellidos" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Fecha de nacimiento *</label>
                <input type="date" name="dtpFecha" required>
            </div>
            <div class="col">
                <label>Sexo *</label>
                <div class="radio-group">
                    <input type="radio" name="rbSexo" value="F"> Femenino
                    <input type="radio" name="rbSexo" value="M"> Masculino
                </div>
            </div>
        </div>

        <h4 class="section-title">● CONTACTO</h4>
        <div class="row">
            <div class="col">
                <label>Teléfono *</label>
                <input type="tel" name="txtTelefono" required>
            </div>
            <div class="col">
                <label>Correo electrónico</label>
                <input type="email" name="txtCorreo">
            </div>
        </div>

        <h4 class="section-title">● DATOS ACADÉMICOS Y ECONÓMICOS</h4>
        <label>Institución donde estudias *</label>
        <input type="text" name="txtInstitucion" required>

        <div class="row">
            <div class="col">
                <label>Promedio *</label>
                <input type="number" step="0.01" name="txtPromedio" required>
            </div>
            <div class="col">
                <label>Ingreso familiar *</label>
                <input type="number" step="0.01" name="txtIngreso" required>
            </div>
        </div>
        
<label>Tipo de beca *</label>
<select name="cmbTipoBeca" required>
    <option value="">-- Seleccione una opción --</option>
    <?php
    $sql_becas = "SELECT id_tipo, nombre FROM tipos_beca";
    $stmt_becas = sqlsrv_query($conn, $sql_becas);

    if ($stmt_becas === false) {
        // Esto te dirá si hay un error en la tabla o en la conexión
        echo '<option value="">Error en consulta</option>';
        print_r(sqlsrv_errors()); 
    } else {
        $hayDatos = false;
        while ($row = sqlsrv_fetch_array($stmt_becas, SQLSRV_FETCH_ASSOC)) {
            $hayDatos = true;
            echo '<option value="'.$row['id_tipo'].'">'.$row['nombre'].'</option>';
        }
        if (!$hayDatos) {
            echo '<option value="">No hay becas disponibles</option>';
        }
    }
    ?>
</select>

        <div class="form-actions">
            <button type="submit" name="btnGuardar" class="btn-enviar">⚡ Enviar inscripción</button>
            <button type="reset" class="btn-limpiar">Limpiar</button>
        </div>
    </form>
</div>

</body>
</html>