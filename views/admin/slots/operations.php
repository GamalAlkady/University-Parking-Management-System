<?php
$item = new Slot();


if (isset($_POST['add_slot'])) {
    $item->setSession();

    $res = $item->Insert();
    if ($res != -1)
        set_session(Toaster::SUCCESS->name, 'Added Successfully');
    redirect('slots');
    die();
}
elseif (isset($_POST['edit_slot'])){
    $item->Update();
    redirect('slots');
    die();
}
elseif (isset($_POST['delete_slot'])) {

    $res = $item->Delete($_POST['delete_slot']);
    if ($res!=-1){
        $photo=$_POST['photo'];
        unlink(ROOTPATH.DS.$photo);
    }
    redirect('slots');
    die();
}
set_session(Toaster::ERROR->name, 'Unrecognized');
redirect('slots');
die();
