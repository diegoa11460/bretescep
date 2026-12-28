    <!-- ===================== LA EMPRESA ===================== -->
    <section class="inicio-nosotros">
        <div class="container">
            <div>
                <h2><?= nl2br(e(ajuste('nosotros_titulo'))) ?></h2>
                <p><?= nl2br(e(preg_split('/\R\s*\R/', ajuste('nosotros_texto'))[0])) ?></p>
                <a href="nosotros.php" class="btn btn-verde">Conocé la empresa</a>
            </div>
            <ul class="inicio-datos">
                <li><strong><?= e(ajuste('dato_obras')) ?></strong> Obras realizadas</li>
                <li><strong><?= e(ajuste('dato_experiencia')) ?></strong> Años de experiencia</li>
                <li><strong><?= e(ajuste('dato_departamentos')) ?></strong> Departamentos atendidos</li>
            </ul>
        </div>
    </section>
