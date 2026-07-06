<?php
$item = new Permission();


if (isset($_POST['role'])) {
//    $item->setSession();
    $res = $item->Insert();
    if ($res != -1)
        set_session(Toaster::SUCCESS->name, 'added role successfully');

    redirect('roles');
    die();
}
elseif (isset($_POST['delete_role'])){
    $item->Delete($_POST['delete_role']);
    redirect('roles');
    die();
}
//redirect('unexpected');
?>