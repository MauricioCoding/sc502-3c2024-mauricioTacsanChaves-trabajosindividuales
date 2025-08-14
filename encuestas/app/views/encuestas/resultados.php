<?php include __DIR__ . '/../layouts/header.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Resultados de la Encuesta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h1 class="mb-4">Resultados de la Encuesta</h1>

  <div id="resultados-container"></div>

  <a href="encuestas/encuestas.php?url=encuestas/propiasEncuestas" class="btn btn-secondary mb-3">← Volver a mis encuestas</a>
</div>


<script>
  const resultados = <?php echo json_encode($resultados, JSON_UNESCAPED_UNICODE); ?>;
  const esAutor = <?php echo json_encode($esAutor); ?>;
  const idEncuesta = <?php echo json_encode($_GET['id'] ?? null); ?>;
</script>

<script src="/../encuestas/app/public/js/resultadosEncuesta.js"></script>

<script>
  renderResultados(resultados, esAutor, idEncuesta);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include __DIR__ . '/../layouts/footer.php'; ?>


