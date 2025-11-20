<?php
session_start();
include("PhP/db.php");
include ("PhP/obtener-gasto.php");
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
  <title>Registrar gasto</title>
</head>
<body>
  <h1 class="text-center">Gestión de Gastos</h1>
  <form id="form-gasto" action="" method="post" class="forma" novalidate>
  <?php
    include("PhP/nuevo-gasto.php")
  ?>
    <div class="field">
      <label for="fecha">Fecha a Pagar</label>
      <input id="fecha" name="fecha_limite" type="date" required>
    </div>

    <div class="field">
      <label for="categoria">Categoría</label>
      <select id="categoria" name="categoria" required>
        <option value="" disabled selected>Selecciona una categoría</option>
        <option value="alimentos">Alimentos</option>
        <option value="transporte">Transporte</option>
        <option value="servicios">Servicios</option>
        <option value="salud">Salud</option>
        <option value="educacion">Educación</option>
        <option value="entretenimiento">Entretenimiento</option>
        <option value="otros">Otros</option>
      </select>
    </div>

    <div class="field">
      <label for="monto">Monto</label>
      <input id="monto" name="monto" type="number" step="0.01" min="0" inputmode="decimal" placeholder="0.00" required>
      <small>Usa punto como separador decimal (ej. 1234.56).</small>
    </div>

    <div class="field">
      <fieldset>
        <legend>Pagado</legend>
        <label><input type="radio" name="pagado" value="si" required> Sí</label>
        <label><input type="radio" name="pagado" value="no" required> No</label>
      </fieldset>
    </div>

    <div class="field">
      <label for="forma_pago">Forma de pago</label>
      <select id="forma_pago" name="forma_pago" required>
        <option value="" disabled selected>Selecciona una forma de pago</option>
        <option value="efectivo">Efectivo</option>
        <option value="tarjeta_debito">Tarjeta de débito</option>
        <option value="transferencia">Transferencia</option>
        <option value="pago_movil">Pago móvil</option>
        <option value="otro">Otro</option>
      </select>
    </div>

    <div class="field">
      <label for="descripcion">Descripción</label>
      <textarea id="descripcion" name="descripcion" rows="3.5" cols="50" maxlength="140" placeholder="Detalle del Gasto" required></textarea>
    </div>
    <div class="field inline">
      <button type="submit" class="btn btn-primary">Guardar</button>
      <button type="reset" class="btn btn-secondary">Limpiar</button>
    </div>
  </form>
  <script>
    const form = document.getElementById('form-gasto');
    form.addEventListener('submit', (e) => {
      const monto = document.getElementById('monto');
      if (Number(monto.value) <= 0) {
        e.preventDefault();
        alert('El monto debe ser mayor a 0.');
        monto.focus();
      }
    });
  </script>
<?php

include("PhP/foot.php");
?>
</body>

</html>