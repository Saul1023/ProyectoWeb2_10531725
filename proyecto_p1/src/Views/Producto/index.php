<h2 class="text-center my-4">Lista de Productos</h2>

<div class="container">
  <div class="row justify-content-center">
    <?php foreach($productos as $p): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow">
          <?php if ($p->getImagen()): ?>
            <img src="/uploads/<?= $p->getImagen(); ?>" class="card-img-top" alt="Imagen del producto" style="max-height: 200px; object-fit: cover;">
          <?php else: ?>
            <div class="text-center py-5 bg-light text-muted">Sin imagen</div>
          <?php endif; ?>
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($p->getNombre()); ?></h5>
            <p class="card-text">
              <strong>Precio:</strong> Bs <?= $p->getPrecio(); ?><br>
              <strong>Cantidad:</strong> <?= $p->getCantidad(); ?><br>
              <strong>Estado:</strong> <?= $p->getEstado(); ?><br>
              <strong>Descripción:</strong><br><?= nl2br(htmlspecialchars($p->getDescripcion())); ?>
            </p>
            <div class="mt-auto d-flex justify-content-around">
              <form method="POST" action="edit">
                <input type="hidden" name="id" value="<?= $p->getId(); ?>">
                <button type="submit" class="btn btn-warning btn-sm">Editar</button>
              </form>
              <form method="POST" action="delete" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?');">
                <input type="hidden" name="id" value="<?= $p->getId(); ?>">
                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
