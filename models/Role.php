<?php

class Role
{
    private DBS $dbs;
    public function __construct()
    {
        $this->dbs=new DBS('role');
    }

    public function GetAll(){
        return $this->dbs->getAll();
    }

    public function GetAllWhere($field,$value,$op='='){
        return $this->dbs->whereAll("$field $op '".$value."'");
    }

    public function setSession(){
//        session_start();
        $_SESSION['old']=$_POST;
    }


    public function Insert(): int
    {
        $role=['name'=>$_POST['name']];
        $emp_exist=$this->dbs->where(['name'=>$role['name']]);
        if (is_array($emp_exist)){
            set_session(Toaster::ERROR->name, 'role is exist');
            return -1;
        }

        $id = $this->dbs->Insert($role);
        $this->dbs->close();
        return $id;
    }


    public  function  Update(){
        $role=$_POST;
        $role['is_active']=($role['is_active']=="true")?1:0;
        return $this->dbs->update($role,$role['id']);
    }

    public function Delete($id){
        $res =  $this->dbs->delete($id);
        if ($res==1) {
            set_session(Toaster::SUCCESS->name, 'Deleted Successfully');
            return 1;
        }
        else {
            set_session(Toaster::ERROR->name, 'Field Delete '.$res);
            return -1;
        }
    }
}