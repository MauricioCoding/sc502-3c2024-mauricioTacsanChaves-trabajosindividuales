<?php
class Encuesta {
    private $pdo;
    private $userId;

    public function __construct($userId) {
        $this->pdo = getPDOConnection();
        $this->userId = $userId;
    }

    public function crearEncuesta(string $titulo, ?string $descripcion, array $preguntas): bool {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("INSERT INTO encuestas (id_creador, titulo, descripcion) VALUES (?, ?, ?)");
            $stmt->execute([$this->userId, $titulo, $descripcion]);
            $idEncuesta = $this->pdo->lastInsertId();

            $stmtPregunta = $this->pdo->prepare("INSERT INTO preguntas (id_encuesta, texto_pregunta) VALUES (?, ?)");
            foreach ($preguntas as $textoPregunta) {
                if (trim($textoPregunta) === '') continue;
                $stmtPregunta->execute([$idEncuesta, $textoPregunta]);
            }

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function listarEncuestasPropias(): array {
        $stmt = $this->pdo->prepare("SELECT * FROM encuestas WHERE id_creador = ? ORDER BY created_at DESC");
        $stmt->execute([$this->userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPreguntas(int $idEncuesta): array {
        $stmt = $this->pdo->prepare("SELECT * FROM preguntas WHERE id_encuesta = ?");
        $stmt->execute([$idEncuesta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerResultados(int $idEncuesta): array {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM encuestas WHERE id = ? AND id_creador = ?");
        $stmt->execute([$idEncuesta, $this->userId]);
        if ($stmt->fetchColumn() == 0) {
            throw new Exception("No autorizado o encuesta no encontrada");
        }

        $stmt = $this->pdo->prepare("SELECT COUNT(DISTINCT id_usuario) AS total_respuestas FROM respuestas r JOIN preguntas p ON r.id_pregunta = p.id WHERE p.id_encuesta = ?");
        $stmt->execute([$idEncuesta]);
        $totalRespuestas = (int)$stmt->fetchColumn();

        $stmt = $this->pdo->prepare("
            SELECT 
                p.id AS id_pregunta, p.texto_pregunta, r.valor_respuesta, COUNT(*) AS total
            FROM respuestas r
            JOIN preguntas p ON r.id_pregunta = p.id
            WHERE p.id_encuesta = ?
            GROUP BY p.id, r.valor_respuesta
            ORDER BY p.id, r.valor_respuesta
        ");
        $stmt->execute([$idEncuesta]);
        $desgloseRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $desglose = [];
        foreach ($desgloseRaw as $fila) {
            $idPregunta = $fila['id_pregunta'];
            if (!isset($desglose[$idPregunta])) {
                $desglose[$idPregunta] = [
                    'texto_pregunta' => $fila['texto_pregunta'],
                    'respuestas' => []
                ];
            }
            $desglose[$idPregunta]['respuestas'][$fila['valor_respuesta']] = (int)$fila['total'];
        }

        return [
            'total_respuestas' => $totalRespuestas,
            'desglose' => $desglose
        ];
    }

    public function eliminarEncuesta(int $idEncuesta): bool {
        $stmt = $this->pdo->prepare("
            SELECT 
                (SELECT COUNT(*) FROM encuestas WHERE id = ? AND id_creador = ?) AS esCreador,
                (SELECT COUNT(*) FROM respuestas r JOIN preguntas p ON r.id_pregunta = p.id WHERE p.id_encuesta = ?) AS totalRespuestas
        ");
        $stmt->execute([$idEncuesta, $this->userId, $idEncuesta]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$resultado['esCreador']) return false;
        if ($resultado['totalRespuestas'] > 0) return false;

        $stmt = $this->pdo->prepare("DELETE FROM encuestas WHERE id = ?");
        return $stmt->execute([$idEncuesta]);
    }

    public function listarEncuestasOtros(): array {
        $stmt = $this->pdo->prepare("SELECT e.*, u.nombre AS creador FROM encuestas e JOIN usuarios u ON e.id_creador = u.id WHERE e.id_creador != ? ORDER BY e.created_at DESC");
        $stmt->execute([$this->userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function responderEncuesta(int $idEncuesta, array $respuestas): bool {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) FROM respuestas r 
                JOIN preguntas p ON r.id_pregunta = p.id
                WHERE p.id_encuesta = ? AND r.id_usuario = ?
            ");
            $stmt->execute([$idEncuesta, $this->userId]);
            if ($stmt->fetchColumn() > 0) {
                throw new Exception("Encuesta ya respondida");
            }

            $stmt = $this->pdo->prepare("INSERT IGNORE INTO participantes (id_encuesta, id_usuario) VALUES (?, ?)");
            $stmt->execute([$idEncuesta, $this->userId]);

            $stmt = $this->pdo->prepare("INSERT INTO respuestas (id_pregunta, id_usuario, valor_respuesta) VALUES (?, ?, ?)");
            foreach ($respuestas as $idPregunta => $valor) {
                if (!is_numeric($valor) || $valor < 1 || $valor > 5) {
                    throw new Exception("Valor respuesta inválido");
                }
                $stmt->execute([$idPregunta, $this->userId, $valor]);
            }

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function esAutorEncuesta(int $idEncuesta): bool {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM encuestas WHERE id = ? AND id_creador = ?");
        $stmt->execute([$idEncuesta, $this->userId]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
