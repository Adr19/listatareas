<?php
require_once __DIR__ . "/src/Tarea.php";
require_once __DIR__ . "/src/TareaUrgente.php";
require_once __DIR__ . "/src/Almacen.php";
require_once __DIR__ . "/src/AlmacenJson.php";

$almacen = new AlmacenJson(__DIR__ . "/tareas.json");
$tareas = $almacen->cargar();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";
    if ($accion === "nueva") {
        $texto = trim($_POST["texto"] ?? "");
        if ($texto === "") {
            $error = "Escribe el texto de la tarea.";
        } else {
            $mayorId = 0;
            foreach ($tareas as $tarea) { $mayorId = max($mayorId, $tarea->getId()); }
            $nuevoId = $mayorId + 1;
            $tareas[] = isset($_POST["urgente"]) ? new TareaUrgente($nuevoId, $texto) : new Tarea($nuevoId, $texto);
            $almacen->guardar($tareas);
            header("Location: index.php");
            exit;
        }
    } elseif ($accion === "completar") {
        $id = (int)($_POST["id"] ?? 0);
        foreach ($tareas as $tarea) { if ($tarea->getId() === $id) { $tarea->marcarHecha(); break; } }
        $almacen->guardar($tareas);
        header("Location: index.php");
        exit;
    } elseif ($accion === "borrar") {
        $id = (int)($_POST["id"] ?? 0);
        $tareas = array_values(array_filter($tareas, fn($tarea) => $tarea->getId() !== $id));
        $almacen->guardar($tareas);
        header("Location: index.php");
        exit;
    }
}
function escapar(string $texto): string { return htmlspecialchars($texto, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de tareas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 0 20px; }
        li { margin: 12px 0; }
        .hecha { text-decoration: line-through; }
        .urgente { color: red; }
        form { display: inline-block; margin-left: 8px; }
        .formulario-nueva { display: block; margin: 20px 0; }
        .error { color: red; }
        button { cursor: pointer; }
    </style>
</head>
<body>
    <h1>Lista de tareas</h1>
    <form class="formulario-nueva" method="post">
        <input type="hidden" name="accion" value="nueva">
        <input type="text" name="texto" placeholder="Escribe una tarea">
        <label><input type="checkbox" name="urgente"> Urgente</label>
        <button type="submit">Añadir</button>
    </form>
    <?php if ($error !== ""): ?><p class="error"><?= escapar($error) ?></p><?php endif; ?>
    <ul>
        <?php foreach ($tareas as $tarea): ?>
            <?php
                $clases = [];
                if ($tarea->estaHecha()) { $clases[] = "hecha"; }
                if ($tarea->getTipo() === "urgente") { $clases[] = "urgente"; }
                $clase = implode(" ", $clases);
            ?>
            <li>
                <span class="<?= escapar($clase) ?>"><?= escapar($tarea->getEtiqueta()) ?></span>
                <?php if (!$tarea->estaHecha()): ?>
                    <form method="post">
                        <input type="hidden" name="accion" value="completar">
                        <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                        <button type="submit">Hecha</button>
                    </form>
                <?php endif; ?>
                <form method="post">
                    <input type="hidden" name="accion" value="borrar">
                    <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                    <button type="submit">Borrar</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
