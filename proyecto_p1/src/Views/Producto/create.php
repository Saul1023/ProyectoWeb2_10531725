<form method="post" action="/producto/save" enctype="multipart/form-data">
  <div class="mb-3">
    <label for="nombre" class="form-label">Nombre del producto</label>
    <input type="text" class="form-control" id="nombre" name="nombre"
      <?php if(isset($producto)) echo "value='".$producto->getNombre()."'"; ?>
      required>
  </div>

  <div class="mb-3">
    <label for="cantidad" class="form-label">Cantidad</label>
    <input type="number" class="form-control" id="cantidad" name="cantidad" min="0"
      <?php if(isset($producto)) echo "value='".$producto->getCantidad()."'"; ?>
      required>
  </div>

  <div class="mb-3">
    <label for="precio" class="form-label">Precio</label>
    <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio"
      <?php if(isset($producto)) echo "value='".$producto->getPrecio()."'"; ?>
      required>
  </div>

  <div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>
    <textarea class="form-control" id="descripcion" name="descripcion"><?php
      if(isset($producto)) echo $producto->getDescripcion();
    ?></textarea>
  </div>

  <div class="mb-3">
    <label for="imagen" class="form-label">Imagen</label><br>
    <?php if(isset($producto)): ?>
      <img src="/uploads/<?= $producto->getImagen(); ?>" width="100" alt="Imagen actual"><br>
    <?php endif; ?>
    <input type="file" class="form-control" id="imagen" name="imagen">
    <?php
      if(isset($producto)) {
        echo "<input type='hidden' name='imagen_actual' value='".$producto->getImagen()."'>";
      }
    ?>
  </div>

  <div class="mb-3">
    <label for="estado" class="form-label">Estado</label>
    <select class="form-control" id="estado" name="estado">
      <option value="Activo" <?php if(isset($producto) && $producto->getEstado() == 'Activo') echo 'selected'; ?>>Activo</option>
      <option value="Inactivo" <?php if(isset($producto) && $producto->getEstado() == 'Inactivo') echo 'selected'; ?>>Inactivo</option>
    </select>
  </div>

  <?php
    if(isset($producto)) {
      echo "<input type='hidden' name='id' value='".$producto->getId()."'>";
    }
  ?>

  <button type="submit" class="btn btn-primary">Guardar</button>
</form>
