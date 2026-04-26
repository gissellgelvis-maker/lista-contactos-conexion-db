<?php
/**
 * contactos/editar.php — Editar un contacto
 *
 * TODO 20: Valida el id (GET o POST). Si inválido, redirige a index.php.
 *
 * TODO 21: Carga el contacto desde la BD con SELECT ... WHERE id = ?
 *           Si no existe, redirige a index.php.
 *
 * TODO 22: Si es POST:
 *           a) Recoge y valida los datos igual que en crear.php
 *           b) Ejecuta el UPDATE:
 *                UPDATE contactos
 *                SET nombre=:nombre, email=:email, telefono=:telefono,
 *                    categoria=:categoria, notas=:notas
 *                WHERE id=:id
 *           c) Redirige a ver.php?id={id}&ok=edit
 */

require_once __DIR__ . '/../config/db.php';

// TODO 20: Valida $id
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) 
   ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$titulo        = 'Editar Contacto';
$nivel         = 2;
$archivoActual = 'practica_app/contactos/editar.php';

$categorias = ['Amigo', 'Familiar', 'Trabajo', 'Otro'];
$errores    = [];
$contacto   = null;

// TODO 21 y 22:
try {
    $pdo = DB::conectar();
    // TODO 21: Cargar contacto actual
$stmt = $pdo->prepare('SELECT * FROM contactos WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$contacto = $stmt->fetch();

if (!$contacto) {
    header('Location: index.php');
    exit;
}

// TODO 22: Si es POST, validar y ejecutar UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre']   ?? '');
    $email    = trim($_POST['email']    ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $notas    = trim($_POST['notas']    ?? '');

    if (empty($nombre))   $errores[] = 'El nombre es obligatorio.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
                          $errores[] = 'El email no es válido.';
    if (empty($categoria)) $errores[] = 'La categoría es obligatoria.';

    if (empty($errores)) {
        $sql = 'UPDATE contactos
                SET nombre=:nombre, email=:email, telefono=:telefono,
                    categoria=:categoria, notas=:notas
                WHERE id=:id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'    => $nombre,
            ':email'     => $email,
            ':telefono'  => $telefono ?: null,
            ':categoria' => $categoria,
            ':notas'     => $notas,
            ':id'        => $id
        ]);
        header("Location: ver.php?id={$id}&ok=edit");
        exit;
    }

    // Repoblar $contacto con los valores enviados si hay errores
    $contacto = array_merge($contacto, compact('nombre','email','telefono','categoria','notas'));
}
} catch (PDOException $e) {
    $errores[] = 'Error de base de datos.';
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- TODO 23: Igual que crear.php pero:
     - El título dice "Editar Contacto"
     - El action del form apunta a editar.php?id={$id}
     - Hay un input hidden name="id" con el valor de $id
     - Los campos se pre-llenan con los valores actuales del $contacto
     - El botón dice "Guardar cambios" -->
<div class="container mt-4">
    <div class="card bg-dark text-white border-secondary">
        <div class="card-body">
            <h3 class="card-title mb-4">Editar Contacto</h3>

            <?php if (!empty($errores)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errores as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="editar.php?id=<?= $id ?>">
                <input type="hidden" name="id" value="<?= $id ?>">

                <div class="mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre" class="form-control bg-secondary text-white border-0"
                           value="<?= htmlspecialchars($contacto['nombre']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control bg-secondary text-white border-0"
                           value="<?= htmlspecialchars($contacto['email']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control bg-secondary text-white border-0"
                           value="<?= htmlspecialchars($contacto['telefono'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoría *</label>
                    <select name="categoria" class="form-select bg-secondary text-white border-0">
                        <option value="">-- Selecciona --</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>"
                                <?= $contacto['categoria'] === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" rows="3"
                              class="form-control bg-secondary text-white border-0"><?= htmlspecialchars($contacto['notas'] ?? '') ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">Guardar cambios</button>
                    <a href="ver.php?id=<?= $id ?>" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
