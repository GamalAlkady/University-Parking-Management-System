<?php
$emp = new Emp();

if (isset($_POST['add_staff'])) {
    $emp->setSession();
    $res = $emp->Insert();

    if ($res != -1) {
        clear_old();
        clear_error();
        set_session(Toaster::SUCCESS->name,'added employee successfully');
        redirect('employees');
    }
    else{
        redirect('add_employee');
    }
}
elseif (isset($_POST['edit_emp'])){
    $emp->setSession();
    $empData=$_POST;
    unset($empData['edit_emp']);

    $emp2=$emp->Where("`email` = :email AND `id` <> :id",[':email'=>$empData['email'],':id'=>get_session('emp_id')]);

    if (is_array($emp2)){
        set_session(Toaster::ERROR->name,"email is exist");
        redirect('edit_profile');
        die();
    }

    $res=$emp->Update($empData,get_session('emp_id'));
    if (is_numeric($res)){
        set_session(Toaster::SUCCESS->name,"Edit Successfully");
        redirect('profile');
    }
    else{
        set_session(Toaster::ERROR->name,"couldn't edit");
        redirect('edit_profile');
    }
}
elseif (isset($_POST['change_role'])) {
    $id=$_POST['change_role'];
    $role=$_POST['role'];

    $res = $emp->Update(['role'=>$role],$id);

   if ($res==1){
        set_session(Toaster::SUCCESS->name,'Change Role Employee successfully');
    }

    redirect('employees');
}
elseif (isset($_POST['delete_emp'])) {
   $res = $emp->Delete($_POST['delete_emp']);
    if ($res != -1) {
        $photo = $_POST['photo'];
        unlink(ROOTPATH . DS . $photo);
    } redirect('employees');
}
die();
?>