<?php

$students=new Students();
//$students->setSession();

if (isset($_POST['login_student'])){
    $post=['email'=>$_POST['email'],'password'=>$_POST['password']];
    $student_exist=$students->Where($post);

    if (!is_array($student_exist) and $student_exist==false){
        redirect('login');
    }
    else{
        set_session('login','home');
        set_session('id',$student_exist['IDUniversity']);
        set_session('name',$student_exist['name']);
        set_session('photo',$student_exist['photo']);
        redirect('home');
    }
}

die();