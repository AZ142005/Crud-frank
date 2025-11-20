<?php
session_start();
include("PhP/db.php");
include("PhP/obtener-gasto.php");
include("PhP/barra.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="Estilos/bootstrap.css">
  <link rel="stylesheet" href="Estilos/MainStyles.css">
  <link rel="icon" href="img/1.jpg">
  <title>Gestión de Gastos</title>
  <style>

  </style>
</head>
<body>

  <h1>Listado de gastos</h1>
  <div>
    Total registros: <?= isset($eventos) && is_array($eventos) ? count($eventos) : 0 ?>
  </div>

  <div class="main-box">
    <div class="box-table">
    <?php
        include("PhP/eliminar-gasto.php")
    ?>
      <?php if (!empty($eventos) && is_array($eventos)): ?>
        <table class="table table-striped" aria-label="Tabla de gastos">
          <thead>
            <tr>
              <th>ID</th>
              <th>Monto</th>
              <th>Pagado</th>
              <th>Forma de pago</th>
              <th>Descripción</th>
              <th>Fecha límite</th>
              <th>Categoría</th>
              <th>Autor</th>
              <th>Fecha de creación</th>
              <?php 
                    if ($rol === "admin") {
            ?>
              <th>Acciones</th>
              <?php } ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($eventos as $gasto): ?>
              <tr>
                <td><?= htmlspecialchars($gasto['id'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format((float)($gasto['monto'] ?? 0), 2) ?></td>
                <td><?= htmlspecialchars($gasto['pagado'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($gasto['forma_pago'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($gasto['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($gasto['fecha_limite'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($gasto['categoria'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($gasto['autor'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($gasto['fecha_creacion'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <?php if ($rol === "admin"): ?>
                <td>
                    <form action="" method="post" class="btn" id="form-eliminar-<?= $gasto['id'] ?>" onsubmit="return confirmarEliminacion(<?= $gasto['id'] ?>);">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($gasto['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="btn btn-danger" title="Eliminar">🗑️</button>
                        </form>
                </td>
                <?php endif; ?>

              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="empty">No hay gastos registrados.</div>
      <?php endif; ?>
    </div>
  </div>


<script>
  function confirmarEliminacion(id) {
    if (!confirm("¿Seguro que deseas eliminar este gasto?")) {
      return false;
    }
  }

  const form = document.getElementById('form-gasto');
  if (form) {
    form.addEventListener('submit', (e) => {
      const monto = document.getElementById('monto');
      if (Number(monto.value) <= 0) {
        e.preventDefault();
        alert('El monto debe ser mayor a 0.');
        monto.focus();
      }
    });
  }

  const msg = localStorage.getItem("msg");
  if (msg) {
    const alerta = document.createElement("div");
    alerta.textContent = msg;
    alerta.className = "alert alert-success";
    document.body.prepend(alerta);
    localStorage.removeItem("msg");
    setTimeout(() => alerta.remove(), 3000);
  }
</script>
<?php

include("PhP/foot.php");
?>
</body>
</html>