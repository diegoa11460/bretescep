<?php
$sin_foto = array_filter($productos, fn($p) => !Imagenes::existe($p['imagen']));
$ocultos  = array_filter($productos, fn($p) => !$p['activo'] || !$p['categoria_activa']);
$agotados = array_filter($productos, fn($p) => $tienda && $p['stock'] === 0);
$rebajas  = array_filter($productos, fn($p) => $tienda && $p['descuento']);
$filtros  = array_filter(['sin-foto' => ['Sin foto', count($sin_foto)], 'agotado' => ['Agotados', count($agotados)], 'rebaja' => ['Con descuento', count($rebajas)], 'oculto' => ['Ocultos', count($ocultos)]], fn($f) => $f[1]);
$grupos   = [];
foreach ($productos as $clave => $p) {
    $grupos[$p['categoria']][$clave] = $p;
}
?>
        <div class="titulo">
            <div>
                <h1><?= $tienda ? 'Tienda' : 'Equipamientos' ?> <small><?= count($productos) ?></small></h1>
                <p><?= $tienda ? 'Lo que está listo para vender, con precio. Va al carrito.' : 'Lo que la empresa puede hacer. No muestra precio: el cliente consulta por WhatsApp.' ?></p>
            </div>
            <a href="producto<?= $tienda ? '?tienda=1' : '' ?>" class="boton"><i class="fas fa-plus"></i> <?= $tienda ? 'Agregar a la tienda' : 'Agregar equipamiento' ?></a>
        </div>
        <?php if (!$productos): ?>
            <p class="vacio"><?= $tienda ? 'La tienda está vacía. Agregá un producto, o editá un equipamiento y ponele precio.' : 'Todavía no hay equipamientos. Agregá el primero.' ?></p>
        <?php else: ?>
        <div class="herramientas" data-filtrar=".grupo li">
            <label class="busqueda"><i class="fas fa-search"></i><input type="search" placeholder="Buscar por nombre" aria-label="Buscar por nombre"></label>
            <?php if ($filtros): ?>
            <div class="filtros" role="group" aria-label="Mostrar">
                <button type="button" aria-pressed="true" data-ver="">Todos</button>
                <?php foreach ($filtros as $clave => [$nombre, $cantidad]): ?>
                <button type="button" aria-pressed="false" data-ver="<?= $clave ?>"><?= $nombre ?> <span><?= $cantidad ?></span></button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php if ($sin_foto): $con = count($productos) - count($sin_foto); ?>
            <p class="progreso"><?= $con ?> de <?= count($productos) ?> con foto <span class="avance" aria-hidden="true"><span style="width: <?= round($con / count($productos) * 100) ?>%"></span></span></p>
            <?php endif; ?>
        </div>
        <?php foreach ($grupos as $categoria => $lista): ?>
        <section class="grupo">
            <h2><?= e($categoria) ?> <small><?= count($lista) ?></small><?php if (!reset($lista)['categoria_activa']): ?> <span class="estado">Categoría oculta</span><?php endif; ?></h2>
            <ul class="fichas">
                <?php foreach ($lista as $clave => $p): ?>
                <?php $visible = !isset($ocultos[$clave]); $falta = isset($sin_foto[$clave]); ?>
                <li id="producto-<?= (int) $p['id'] ?>" data-es="<?= $falta ? 'sin-foto ' : '' ?><?= isset($agotados[$clave]) ? 'agotado ' : '' ?><?= isset($rebajas[$clave]) ? 'rebaja ' : '' ?><?= $visible ? '' : 'oculto' ?>"<?= $visible ? '' : ' class="oculta"' ?>>
                    <a href="producto?id=<?= (int) $p['id'] ?><?= $falta ? '#foto' : '' ?>">
                        <?php if ($falta): ?>
                            <span class="ficha-foto vacia"><i class="fas fa-camera"></i> Subir foto</span>
                        <?php else: ?>
                            <img class="ficha-foto" src="../assets/img/productos/<?= e(rawurlencode($p['imagen'])) ?>" alt="" loading="lazy">
                        <?php endif; ?>
                        <span class="lista-nombre">
                            <strong><?= e($p['nombre']) ?></strong>
                            <?php if ($p['descripcion']): ?><small><?= e($p['descripcion']) ?></small><?php endif; ?>
                        </span>
                        <span class="ficha-pie">
                            <?php if ($tienda): ?>
                            <span class="venta">
                                <strong><?= guaranies(Catalogo::conDescuento($p['precio'], $p['descuento'])) ?></strong>
                                <?php if ($p['descuento']): ?><small><s><?= guaranies($p['precio']) ?></s></small> <span class="rebaja"><?= (int) $p['descuento'] ?> % menos</span><?php endif; ?>
                                <?php if ($p['stock'] !== null): ?><small<?= $p['stock'] ? '' : ' class="agotado"' ?>><?= $p['stock'] ? 'Quedan ' . $p['stock'] : 'Agotado' ?></small><?php endif; ?>
                            </span>
                            <?php elseif ($visible): ?>
                            <span class="punto visible">Visible</span>
                            <?php endif; ?>
                            <?php if (!$visible): ?><span class="estado"><i class="fas fa-eye-slash"></i> Oculto</span><?php endif; ?>
                        </span>
                        <span class="ficha-editar" title="Editar"><i class="fas fa-pen"></i><span>Editar</span></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php endforeach; ?>
        <p class="vacio sin-resultados" hidden>Ningún producto coincide con la búsqueda.</p>
        <?php endif; ?>
