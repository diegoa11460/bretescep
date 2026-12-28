<?php

class Ajustes
{
    private static ?array $valores = null;

    /** Todos los campos definidos en config/ajustes.php, sin agrupar. */
    public static function campos(): array
    {
        return array_merge(...array_values(require BASE_PATH . '/config/ajustes.php'));
    }

    /** Valor cambiado desde el panel o, si no hay, el original. */
    public static function valor(string $clave): string
    {
        self::$valores ??= self::cargar();
        return self::$valores[$clave];
    }

    /** Datos que hacen falta para vender en línea y siguen vacíos: [clave => etiqueta]. */
    public static function faltan(): array
    {
        $vacios = array_filter(self::campos(), fn($campo, $clave) => !empty($campo['falta']) && self::valor($clave) === '', ARRAY_FILTER_USE_BOTH);
        return array_map(fn($campo) => $campo['etiqueta'], $vacios);
    }

    /** Guarda los cambios. Un valor null vuelve al original. */
    public static function guardar(PDO $pdo, array $cambios): void
    {
        $pdo->beginTransaction();
        foreach ($cambios as $clave => $valor) {
            if ($valor === null) {
                $pdo->prepare('DELETE FROM ajustes WHERE clave = ?')->execute([$clave]);
            } else {
                $pdo->prepare('REPLACE INTO ajustes (clave, valor) VALUES (?, ?)')->execute([$clave, $valor]);
            }
        }
        $pdo->commit();
        Cache::vaciar();
        self::$valores = null;
    }

    private static function cargar(): array
    {
        $campos  = self::campos();
        $valores = array_column(array_map(fn($clave, $campo) => [$clave, $campo['defecto']], array_keys($campos), $campos), 1, 0);

        $guardados = Cache::recordar('ajustes', function () {
            $pdo = Database::conectar();
            try {
                return $pdo ? $pdo->query('SELECT clave, valor FROM ajustes')->fetchAll(PDO::FETCH_KEY_PAIR) : null;
            } catch (PDOException $e) {
                error_log('Error al leer los datos del sitio: ' . $e->getMessage());
                return null;
            }
        });
        $valores = array_merge($valores, array_intersect_key($guardados ?? [], $valores));

        // Si falta el archivo de una foto, se usa la original
        foreach ($campos as $clave => $campo) {
            if ($campo['tipo'] === 'imagen' && !is_file(BASE_PATH . '/public/assets/img/' . $valores[$clave])) {
                $valores[$clave] = $campo['defecto'];
            }
        }
        return $valores;
    }
}
