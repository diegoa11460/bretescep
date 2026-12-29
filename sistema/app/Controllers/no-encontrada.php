<?php
/** Lo que se muestra cuando una dirección no está en routes/web.php. */
http_response_code(404);
// La dirección puede tener carpetas inventadas: los estilos y los enlaces salen siempre desde el sitio
vista('partials/head', ['titulo' => 'No encontramos esa página | Bretes Y Cepos Py', 'base' => RAIZ]);
vista('partials/header');
vista('no-encontrada');
vista('partials/footer');
vista('partials/scripts');
