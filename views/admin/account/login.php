<?php

$emp=new Emp();
$emp->setSession();

if (isset($_POST['login_admin'])){
    $post=['email'=>$_POST['email'],'password'=>$_POST['password']];
    $emp_exist=$emp->Where($post);

    if (!is_array($emp_exist)){
        set_session(Toaster::ERROR->name,"Email is incorrect");
        redirect('login');
    }
    else{
        set_session('login','admin');
        set_session('emp_id',$emp_exist['id']);
        set_session('emp_name',$emp_exist['full_name']);
        set_session('role',$emp_exist['role']);

        // get all permissions for current user
        $permissions=(new Permission())->GetName(['role'=>$emp_exist['role']]);
        set_permissions($permissions);
        redirect('dashboard');
    }
}

die();