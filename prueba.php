<?php

require_once __DIR__ . "/src/Tarea.php";
require_once __DIR__ . "/src/TareaUrgente.php";
require_once __DIR__ . "/src/Almacen.php";
require_once __DIR__ . "/src/AlmacenJson.php";

// Creamos una tarea normal y la marcamos como hecha.
$tarea1 = new Tarea(1, "Comprar pan");
$tarea1->marcarHecha();

// Creamos una tarea urgente.
$tarea2 = new TareaUrgente(2, "Pagar la luz");

// Creamos el almacén y guardamos las dos tareas.
$almacen = new AlmacenJson(__DIR__ . "/tareas.json");
$almacen->guardar([$tarea1, $tarea2]);

// Cargamos las tareas guardadas.
$tareas = $almacen->cargar();

// Mostramos el id, la etiqueta y el estado de cada tarea.
foreach ($tareas as $tarea) {
    $estado = $tarea->estaHecha() ? "hecha" : "pendiente";
    echo $tarea->getId() . " - " . $tarea->getEtiqueta()
        . " (" . $estado . ")" . PHP_EOL;
}

// Dejamos tareas.json vacío, como indica el ejercicio.
$almacen->guardar([]);
