<?php

class AlmacenJson implements Almacen
{
    private string $archivo;

    public function __construct(string $archivo)
    {
        $this->archivo = $archivo;
    }

    public function guardar(array $tareas): void
    {
        $datos = [];

        foreach ($tareas as $tarea) {
            $datos[] = $tarea->toArray();
        }

        $json = json_encode(
            $datos,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );

        file_put_contents($this->archivo, $json);
    }

    public function cargar(): array
    {
        if (!file_exists($this->archivo)) {
            return [];
        }

        $texto = file_get_contents($this->archivo);
        $datos = json_decode($texto, true);
        $tareas = [];

        if (!is_array($datos)) {
            return [];
        }

        foreach ($datos as $dato) {
            if (($dato["tipo"] ?? "normal") === "urgente") {
                $tareas[] = new TareaUrgente(
                    (int) $dato["id"],
                    (string) $dato["texto"],
                    (bool) $dato["hecha"]
                );
            } else {
                $tareas[] = new Tarea(
                    (int) $dato["id"],
                    (string) $dato["texto"],
                    (bool) $dato["hecha"]
                );
            }
        }

        return $tareas;
    }
}
