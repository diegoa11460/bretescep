<?php
$filtrado = array_filter($filtros) !== [];
$enlace   = fn(array $mas = []) => 'historial' . (($datos = array_filter($filtros + $mas)) ? '?' . e(http_build_query($datos)) : '');
$semana   = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

$dias = [];
foreach ($anotado ?? [] as $a) {
    $momento = strtotime($a['fecha']);
    $dias[['Hoy', 'Ayer'][$a['dias']] ?? $semana[date('w', $momento)] . ' ' . date('d/m/Y', $momento)][] = $a;
}
?>
        <div class="titulo">
            <div>
                <h1>Historial</h1>
                <p>Quién hizo qué en el panel y cuándo. Nadie lo puede cambiar ni borrar desde acá. Lo que tiene más de <?= Historial::MESES ?> meses se borra solo.</p>
            </div>
        </div>
        <?php if ($anotado === null): ?>
            <p class="aviso aviso-error" role="alert"><i class="fas fa-exclamation-circle"></i> <span>Falta la tabla del Historial. Hay que importar <strong>base-de-datos/solo-para-actualizar/015_historial.sql</strong> en la base de datos.</span></p>
        <?php else: ?>
        <form method="GET" class="herramientas historial-filtros">
            <label>Quién
                <select name="usuario">
                    <option value="">Todos</option>
                    <?php foreach ($personas as $usuario => $nombre): ?>
                    <option value="<?= e((string) $usuario) ?>"<?= (string) $usuario === $filtros['usuario'] ? ' selected' : '' ?>><?= e($nombre) ?> (<?= e((string) $usuario) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Qué
                <select name="tipo">
                    <option value="">Todo</option>
                    <?php foreach (Historial::TIPOS as $tipo => [$nombre]): ?>
                    <option value="<?= $tipo ?>"<?= $tipo === $filtros['tipo'] ? ' selected' : '' ?>><?= $nombre ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Desde <input type="date" name="desde" value="<?= $filtros['desde'] ?>" max="<?= date('Y-m-d') ?>"></label>
            <label>Hasta <input type="date" name="hasta" value="<?= $filtros['hasta'] ?>" max="<?= date('Y-m-d') ?>"></label>
            <button type="submit" class="boton-suave">Filtrar</button>
            <?php if ($filtrado): ?><a href="historial" class="enlace">Ver todo</a><?php endif; ?>
        </form>
        <?php if (!$anotado): ?>
            <p class="vacio"><?= $filtrado || $viejas ? 'No hay nada anotado con esos filtros.' : 'Todavía no hay nada. Desde ahora, cada cambio que se haga en el panel aparece acá.' ?></p>
        <?php endif; ?>
        <?php foreach ($dias as $dia => $del_dia): ?>
        <section class="grupo">
            <h2><?= $dia ?></h2>
            <ul class="lista historial">
                <?php foreach ($del_dia as $a): ?>
                <li>
                    <span class="icono<?= $a['tipo'] === 'pago' ? ' urgente' : '' ?>" title="<?= e(Historial::TIPOS[$a['tipo']][0] ?? '') ?>"><i class="fas <?= Historial::TIPOS[$a['tipo']][1] ?? 'fa-pen' ?>"></i></span>
                    <span class="lista-nombre">
                        <strong><?= e($a['que']) ?></strong>
                        <?php foreach ($a['detalle'] === null ? [] : explode("\n", $a['detalle']) as $renglon): ?>
                        <small><?= e($renglon) ?></small>
                        <?php endforeach; ?>
                    </span>
                    <span class="historial-quien"><strong title="Usuario: <?= e($a['usuario']) ?>"><?= e($a['nombre']) ?></strong> <time datetime="<?= e($a['fecha']) ?>"><?= date('H:i', strtotime($a['fecha'])) ?></time></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php endforeach; ?>
        <?php if ($hay_mas || $viejas): ?>
        <p class="historial-paginas">
            <?php if ($viejas): ?><a href="<?= $enlace() ?>" class="boton-suave">Volver a lo más nuevo</a><?php endif; ?>
            <?php if ($hay_mas): ?><a href="<?= $enlace(['antes' => end($anotado)['id']]) ?>" class="boton-suave">Ver más viejos</a><?php endif; ?>
        </p>
        <?php endif; ?>
        <?php endif; ?>
