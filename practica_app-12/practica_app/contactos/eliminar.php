<?php

/**
 * contactos/eliminar.php — Eliminar un contacto
 *
 * TODO 24: Valida el id (GET o POST). Si inválido, redirige a index.php.
 *
 * TODO 25: Carga el contacto para mostrar su nombre en la confirmación.
 *
 * TODO 26: Si es POST y existe $_POST['confirmar']:
 *           a) Ejecuta: DELETE FROM contactos WHERE id = ?
 *           b) Verifica con rowCount() que realmente se eliminó
 *           c) Redirige a index.php?ok=delete
 */

require_once __DIR__ . '/../config/db.php';

// TODO 24: Valida $id
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$titulo        = 'Eliminar Contacto';
$nivel         = 2;
$archivoActual = 'practica_app/contactos/eliminar.php';
$error         = null;
$contacto      = null;

// TODO 25 y 26:
try {
    $pdo = DB::conectar();
    // TODO 25: Cargar nombre del contacto
    $stmt = $pdo->prepare('SELECT id, nombre, categoria FROM contactos WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $contacto = $stmt->fetch();

    if (!$contacto) {
        header('Location: index.php');
        exit;
    }

    // TODO 26: Si confirman, ejecutar DELETE
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
        $stmt = $pdo->prepare('DELETE FROM contactos WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() > 0) {
            header('Location: index.php?ok=delete');
            exit;
        }
    }
} catch (PDOException $e) {
    $error = 'Error de base de datos.';
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- TODO 27: Crea la pantalla de confirmación:
     - Muestra el nombre del contacto que se va a eliminar
     - Un aviso de que la acción no se puede deshacer
     - Botón "Sí, eliminar" (submit de un form POST con hidden id y confirmar=1)
     - Botón "Cancelar" que lleve de vuelta a ver.php?id={$id} -->
<div class="container mt-4">
    <div class="card bg-dark text-white border-danger">
        <div class="card-body text-center">

            <h3 class="card-title text-danger mb-3">⚠️ Eliminar Contacto</h3>

            <p class="fs-5">¿Estás seguro de que deseas eliminar a
                <strong><?= htmlspecialchars($contacto['nombre']) ?></strong>?
            </p>

            <p class="text-warning">
                <small>Esta acción no se puede deshacer.</small>
            </p>

            <form method="POST" action="eliminar.php?id=<?= $id ?>">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="hidden" name="confirmar" value="1">

                <div class="d-flex justify-content-center gap-3 mt-4">
                    <button type="submit" class="btn btn-danger">Sí, eliminar</button>
                    <a href="ver.php?id=<?= $id ?>" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>