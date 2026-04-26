<?php
/**
 * contactos/index.php — Lista todos los contactos
 *
 * TODO 6: Carga config/db.php con require_once (ruta correcta: __DIR__ . '/../config/db.php')
 * TODO 7: Obtén el filtro de categoría desde $_GET['cat'] (usa '' si no existe)
 * TODO 8: En un bloque try/catch:
 *           a) Conecta con DB::conectar()
 *           b) Obtén la lista de categorías únicas:
 *                SELECT DISTINCT categoria FROM contactos ORDER BY categoria
 *                Usa fetchAll(PDO::FETCH_COLUMN) para tener un array simple
 *           c) Si hay filtro de categoría:
 *                SELECT * FROM contactos WHERE categoria = ? ORDER BY nombre
 *                Usa prepare() y execute([$categoriaFiltro])
 *              Si no hay filtro:
 *                SELECT * FROM contactos ORDER BY nombre
 *                Puedes usar query()
 *           d) Usa fetchAll() para traer todos los contactos a $contactos
 *           e) Si hay PDOException, guarda en $error
 */

// TODO 6: ???
require_once __DIR__ . '/../config/db.php';

$titulo        = 'Mis Contactos';
$nivel         = 2;
$archivoActual = 'practica_app/contactos/index.php';

// TODO 7: ???

$categoriaFiltro = $_GET['cat'] ?? '';
$error           = null;
$contactos       = [];
$categorias      = [];

// TODO 8: ???
try {
    $pdo = DB::conectar();

    // Categorías para los botones de filtro
    $categorias = $pdo
        ->query('SELECT DISTINCT categoria FROM contactos ORDER BY categoria')
        ->fetchAll(PDO::FETCH_COLUMN);

    if ($categoriaFiltro) {
        // Con filtro → prepare() para pasar el parámetro de forma segura
        $stmt = $pdo->prepare('SELECT * FROM contactos WHERE categoria = ? ORDER BY nombre');
        $stmt->execute([$categoriaFiltro]);
    } else {
        // Sin filtro → query() está bien (no hay parámetros de usuario)
        $stmt = $pdo->query('SELECT * FROM contactos ORDER BY nombre');
    }

    $contactos = $stmt->fetchAll();

} catch (PDOException $e) {
    $error = 'Error al consultar la base de datos.';
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- TODO 9: Muestra el título "Mis Contactos" y un botón "Agregar contacto"
     que apunte a crear.php -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fa fa-address-book"></i> Mis Contactos (<?= count($contactos) ?>)</h2>
    <a href="crear.php" class="btn btn-success">
        <i class="fa fa-plus"></i> Agregar contacto
    </a>
</div>

<!-- TODO 10: Muestra botones de filtro por categoría:
     - Botón "Todos" → apunta a index.php (activo si $categoriaFiltro está vacío)
     - Un botón por cada $categoria en $categorias → apunta a ?cat=CATEGORIA
       (activo si $categoriaFiltro === $categoria)
     Tip: urlencode($cat) en el href, htmlspecialchars($cat) en el texto -->
<div class="mb-3">
    <a href="index.php" class="btn btn-sm <?= $categoriaFiltro === '' ? 'btn-primary' : 'btn-outline-primary' ?> me-1">
        Todos
    </a>
    <?php foreach ($categorias as $cat): ?>
        <a href="index.php?cat=<?= urlencode($cat) ?>"
           class="btn btn-sm <?= $categoriaFiltro === $cat ? 'btn-primary' : 'btn-outline-primary' ?> me-1">
            <?= htmlspecialchars($cat) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($error): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php elseif (empty($contactos)): ?>
  <!-- TODO 11: Muestra un mensaje de alerta si no hay contactos -->
 <div class="alert alert-warning">
    No hay contactos<?= $categoriaFiltro ? ' en esta categoría.' : '.' ?>
    <a href="crear.php">¡Agrega el primero!</a>
</div>
<?php else: ?>

<!-- TODO 12: Muestra una cuadrícula de tarjetas (row g-4, col-sm-6 col-lg-4).
     Cada tarjeta debe mostrar:
       - La categoría como badge de color
       - El nombre del contacto (escapado con htmlspecialchars)
       - El email con ícono fa-envelope
       - El teléfono si existe, o "Sin teléfono" en gris si es null
       - Un botón "Ver" → ver.php?id={id}
       - Un botón ícono de editar → editar.php?id={id}
       - Un botón ícono de eliminar → eliminar.php?id={id}
     REGLA: usa htmlspecialchars() en TODOS los valores del usuario -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
    <?php foreach ($contactos as $c): ?>
    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <span class="badge bg-secondary mb-2"><?= htmlspecialchars($c['categoria']) ?></span>
                <h5 class="card-title"><?= htmlspecialchars($c['nombre']) ?></h5>
                <p class="card-text">
                    <i class="fa fa-envelope"></i> <?= htmlspecialchars($c['email']) ?><br>
                    <?php if ($c['telefono']): ?>
                        <i class="fa fa-phone"></i> <?= htmlspecialchars($c['telefono']) ?>
                    <?php else: ?>
                        <span class="text-muted">Sin teléfono</span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="ver.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-info">Ver</a>
                <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
                <a href="eliminar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
