<?php
$item = new Students();

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {

    // get vehicle when edit profile
    if (isset($_POST['get_vehicle'])){
        $vehicle=(new Vehicle())->Where(['id'=>$_POST['get_vehicle']]);
        echo json_encode($vehicle);
    }
    die();
}
if (isset($_POST['edit_student'])) {
    $item->setSession();
    $IDUniversity=$_POST['edit_student'];
    unset($_POST['edit_student']);
    $student=$_POST;
    $student['IDUniversity']=$IDUniversity;
    $item_exist=$item->Where('email = '.$student['email'].' AND IDUniversity != '.$student['IDUniversity']);
    if (is_array($item_exist)){
        set_session(Toaster::ERROR->name,"email is exist");
        die();
    }
    $photo=uploadfile('photo',UPLOAD_PATH_STUDENT);
    if ($photo!=false and $photo!='') {
        if ($student['photo']!=null and !empty($student['photo'])){
            unlink(ROOTPATH . DS . $student['photo']);
        }
        $student['photo'] = $photo;
    }
    $res = $item->Update($student);

    if ($res != -1)
        set_session(Toaster::SUCCESS->name, 'your data update successfully');

    redirect('profile');
    die();
}
// edit data vehicle
elseif (isset($_POST['edit_vehicle'])){
    $vehicle_data['id']=$_POST['edit_vehicle'];
    $vehicle_data['name']=$_POST['vehicle_name'];
    $vehicle_data['model']=$_POST['model'];
    $vehicle_data['img']=$_POST['img'];

    $vehicle=new Vehicle();
    $vehicle_id=$vehicle->Update($vehicle_data);
    if (is_numeric($vehicle)){
        set_session(Toaster::SUCCESS->name,"Update vehicle successfully");
    }else{
        set_session(Toaster::ERROR->name,"Update vehicle failed");
    }
    redirect('profile');
}
elseif (isset($_POST['delete_vehicle'])){
    $id=$_POST['delete_vehicle'];
    $vehicle=new Vehicle();
    $res=$vehicle->Delete($id);
    if ($res != -1) {
        $photo = $_POST['img'];
        unlink(ROOTPATH . DS . $photo);
    }
    redirect('profile');
}
//redirect('unexpected');
?>