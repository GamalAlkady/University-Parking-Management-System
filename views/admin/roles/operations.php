<?php
$item = new Role();

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    $res = $item->Update();
    echo json_encode(['response' => $res]);
    die();
}


if (isset($_POST['add_role'])) {
    $item->setSession();
    $res = $item->Insert();
    if ($res != -1)
        set_session(Toaster::SUCCESS->name, 'role added successfully');

    redirect('roles');
    die();
}
elseif (isset($_POST['delete_role'])){
    $item->Delete($_POST['delete_role']);

    redirect('roles');
    die();
}
redirect('unexpected');
?>