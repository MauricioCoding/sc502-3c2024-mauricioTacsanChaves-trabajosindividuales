<?php include 'app/views/layouts/header.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Crear Nueva Entrevista</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h1 class="mb-4">Crear Nueva Entrevista</h1>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="/encuestas/encuestas.php?url=encuestas/crearEncuesta">
    <div class="mb-3">
      <label for="titulo" class="form-label">Título:</label>
      <input type="text" id="titulo" name="titulo" class="form-control" value="<?= isset($_POST['titulo']) ? htmlspecialchars($_POST['titulo']) : '' ?>" required>
    </div>

    <div class="mb-3">
      <label for="descripcion" class="form-label">Descripción:</label>
      <textarea id="descripcion" name="descripcion" rows="4" class="form-control"><?= isset($_POST['descripcion']) ? htmlspecialchars($_POST['descripcion']) : '' ?></textarea>
    </div>

    <label class="form-label">Preguntas:</label>
    <div id="preguntas-container" class="mb-3">
      <?php 
      $preguntas = $_POST['preguntas'] ?? ['']; 
      foreach ($preguntas as $i => $pregunta): ?>
        <input 
          type="text" 
          name="preguntas[]" 
          value="<?= htmlspecialchars($pregunta) ?>" 
          placeholder="Escribe la pregunta <?= $i + 1 ?>" 
          class="form-control mb-2" 
          required
        >
      <?php endforeach; ?>
    </div>

    <button type="button" onclick="agregarPregunta()" class="btn btn-secondary mb-3">Agregar pregunta</button><br>

    <button type="submit" class="btn btn-primary">Crear Entrevista</button>
  </form>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/../encuestas/app/public/js/crearEncuesta.js"></script>
</body>
</html>

<?php include 'app/views/layouts/footer.php'; ?>
