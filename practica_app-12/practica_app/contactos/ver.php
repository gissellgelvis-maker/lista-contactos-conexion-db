<?php
/**
 * contactos/ver.php — Ver un contacto
 *
 * TODO 13: Valida el parámetro id de la URL con filter_input().
 *           Si es inválido (no es entero o < 1), redirige a index.php.
 * TODO 14: En un bloque try/catch:
 *           a) Conecta con DB::conectar()
 *           b) Prepara y ejecuta: SELECT * FROM contactos WHERE id = :id LIMIT 1
 *           c) Usa fetch() para traer la fila a $contacto
 *           d) Si $contacto es false (no existe), redirige a index.php
 *           e) Captura PDOException → $error
 */

require_once __DIR__ . '/../config/db.php';

// TODO 13: Valida $id
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$titulo        = 'Ver Contacto';
$nivel         = 2;
$archivoActual = 'practica_app/contactos/ver.php';
$error         = null;
$contacto      = null;

// TODO 14: Consulta y fetch()
$stmt = $pdo->prepare('SELECT * FROM contactos WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$contacto = $stmt->fetch();
if (!$contacto) { header('Location: index.php'); exit; }

require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($error): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php elseif ($contacto): ?>

<!-- TODO 15: Muestra los datos completos del contacto:
     - Nombre como h2
     - Email con enlace mailto:
     - Teléfono (o "No registrado" si es null)
     - Categoría como badge
     - Notas
     - Fecha de creación
     - Botones: Editar (editar.php?id=...) y Eliminar (eliminar.php?id=...)
       más un botón "← Volver" a index.php
     Usa htmlspecialchars() en todos los valores -->
<div class="container mt-4">
    <div class="card bg-dark text-white border-secondary">
        <div class="card-body">

            <h2 class="card-title"><?= htmlspecialchars($contacto['nombre']) ?></h2>

            <ul class="list-group list-group-flush mt-3">

                <li class="list-group-item bg-dark text-white">
                    <strong>Email:</strong>
                    <a href="mailto:<?= htmlspecialchars($contacto['email']) ?>">
                        <?= htmlspecialchars($contacto['email']) ?>
                    </a>
                </li>

                <li class="list-group-item bg-dark text-white">
                    <strong>Teléfono:</strong>
                    <?= $contacto['telefono'] ? htmlspecialchars($contacto['telefono']) : 'No registrado' ?>
                </li>

                <li class="list-group-item bg-dark text-white">
                    <strong>Categoría:</strong>
                    <span class="badge bg-primary"><?= htmlspecialchars($contacto['categoria']) ?></span>
                </li>

                <li class="list-group-item bg-dark text-white">
                    <strong>Notas:</strong>
                    <?= htmlspecialchars($contacto['notas']) ?>
                </li>

                <li class="list-group-item bg-dark text-white">
                    <strong>Fecha de creación:</strong>
                    <?= htmlspecialchars($contacto['fecha_creacion']) ?>
                </li>

            </ul>

            <div class="mt-4 d-flex gap-2">
                <a href="editar.php?id=<?= $contacto['id'] ?>" class="btn btn-warning">Editar</a>
                <a href="eliminar.php?id=<?= $contacto['id'] ?>" class="btn btn-danger">Eliminar</a>
                <a href="index.php" class="btn btn-secondary">← Volver</a>
            </div>

        </div>
    </div>
</div>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
