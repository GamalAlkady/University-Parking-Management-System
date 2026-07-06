<?php
$item = new Parking();


if (isset($_POST['add_parking'])) {
    $item->setSession();

    $res = $item->Insert();
    if ($res != -1) set_session(Toaster::SUCCESS->name, 'Added Successfully');

    redirect('parkings');
    die();
} elseif (isset($_POST['edit_parking'])) {
    $item->setSession();

    $res = $item->Update();
    redirect('parkings');
    die();
} elseif (isset($_POST['delete_parking'])) {
    $res = $item->Delete($_POST['delete_parking']);
    if ($res != -1) {
        $photo = $_POST['photo'];
        unlink(ROOTPATH . DS . $photo);
    }
    redirect('parkings');
    die();
}
set_session(Toaster::ERROR->name, 'unrecognized');
redirect('parkings');
die();
