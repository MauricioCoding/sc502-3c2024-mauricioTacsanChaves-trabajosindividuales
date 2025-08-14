<?php include 'app/views/layouts/header.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Responder Encuesta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h2 class="mb-4">Responder Encuesta</h2>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div id="preguntasData" style="display:none;">
    <?php foreach ($preguntas as $p): ?>
      <div 
        class="pregunta" 
        data-id="<?= htmlspecialchars($p['id']) ?>" 
        data-texto="<?= htmlspecialchars($p['texto_pregunta'], ENT_QUOTES) ?>">
      </div>
    <?php endforeach; ?>
  </div>

  <form id="encuestaForm" method="POST" action="">
    <div id="preguntasContainer" class="mb-3"></div>

    <button type="submit" class="btn btn-primary">Enviar Respuestas</button>
    <a href="/encuestas/encuestas.php?url=encuestas/propiasEncuestas" class="btn btn-secondary ms-2">Cancelar</a>
  </form>
</div>

<script src="/../encuestas/app/public/js/responderEncuesta.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'app/views/layouts/footer.php'; ?>


