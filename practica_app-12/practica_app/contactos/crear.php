<?php

/**
 * contactos/crear.php — Formulario de creación e INSERT
 *
 * TODO 16: Recoge los datos del formulario (solo si es POST):
 *           nombre, email, telefono, categoria, notas
 *           Usa trim() para limpiar espacios.
 *
 * TODO 17: Valida los datos:
 *           - nombre: obligatorio, máx 100 caracteres
 *           - email: obligatorio, debe ser email válido (filter_var + FILTER_VALIDATE_EMAIL)
 *           - categoria: debe ser uno de los valores válidos del ENUM
 *           Guarda errores en el array $errores.
 *
 * TODO 18: Si no hay errores, ejecuta el INSERT:
 *           INSERT INTO contactos (nombre, email, telefono, categoria, notas)
 *           VALUES (:nombre, :email, :telefono, :categoria, :notas)
 *           Usa prepare() y execute() con parámetros nombrados.
 *           Después del INSERT exitoso, redirige a ver.php?id={lastInsertId()}&ok=1
 */

require_once __DIR__ . '/../config/db.php';

$titulo        = 'Agregar Contacto';
$nivel         = 2;
$archivoActual = 'practica_app/contactos/crear.php';

$categorias = ['Amigo', 'Familiar', 'Trabajo', 'Otro'];
$errores    = [];
$valores    = ['nombre' => '', 'email' => '', 'telefono' => '', 'categoria' => '', 'notas' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO 16: Recoger datos
    $nombre   = trim($_POST['nombre']   ?? '');
    $email    = trim($_POST['email']    ?? '');
    $telefono = trim($_POST['telefono'] ?? '') ?: null;
    $categoria = trim($_POST['categoria'] ?? '');
    $notas    = trim($_POST['notas']    ?? '') ?: null;

    // TODO 17: Validar
    if (empty($nombre))
        $errores[] = 'El nombre es obligatorio.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errores[] = 'El email no es válido.';
    if (!in_array($categoria, $categorias, true))
        $errores[] = 'Selecciona una categoría válida.';

    if (empty($errores)) {
        try {
            // TODO 18: INSERT con prepared statement
            $stmt = $pdo->prepare(
                'INSERT INTO contactos (nombre, email, telefono, categoria, notas)
     VALUES (:nombre, :email, :telefono, :categoria, :notas)'
            );
            $stmt->execute([
                ':nombre'    => $nombre,
                ':email'     => $email,
                ':telefono'  => $telefono,
                ':categoria' => $categoria,
                ':notas'     => $notas,
            ]);
            $id = $pdo->lastInsertId();
            header("Location: ver.php?id={$id}&ok=1");
            exit;
        } catch (PDOException $e) {
            $errores[] = 'Error al guardar en la base de datos.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- TODO 19: Crea un formulario Bootstrap con:
     - Campo de texto para nombre
     - Campo email para email
     - Campo de texto para telefono (no obligatorio)
     - Select para categoria (con las opciones de $categorias)
     - Textarea para notas
     - Botón "Guardar contacto" (type="submit") y botón "Cancelar" (link a index.php)
     Si hay $errores, muéstralos en un alert-danger antes del formulario.
     Los campos deben repoblarse con los $valores en caso de error.
     Usa htmlspecialchars() en los values. -->
<div class="container mt-4">
    <div class="card bg-dark text-white border-secondary">
        <div class="card-body">
            <h3 class="card-title mb-4">Nuevo Contacto</h3>

            <?php if (!empty($errores)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errores as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre" class="form-control bg-secondary text-white border-0"
                           value="<?= htmlspecialchars($valores['nombre']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control bg-secondary text-white border-0"
                           value="<?= htmlspecialchars($valores['email']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control bg-secondary text-white border-0"
                           value="<?= htmlspecialchars($valores['telefono']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoría *</label>
                    <select name="categoria" class="form-select bg-secondary text-white border-0">
                        <option value="">-- Selecciona --</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>"
                                <?= $valores['categoria'] === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" rows="3"
                              class="form-control bg-secondary text-white border-0"><?= htmlspecialchars($valores['notas']) ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Guardar contacto</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>