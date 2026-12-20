<?php

function render($view, $data = []) {
    extract($data, EXTR_SKIP);

    ob_start();
    include "views/$view.php";
    $content = ob_get_clean();

    include 'views/layouts/header.php';
    echo $content;
    include 'views/layouts/footer.php';
}
