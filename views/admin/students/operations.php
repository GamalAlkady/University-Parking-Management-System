<?php
$item = new Students();

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    $res = $item->Update();
    echo json_encode(['response' => $res]);
    die();
}
?>