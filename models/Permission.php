<?php

class Permission
{
    private DBS $dbs;
    public function __construct()
    {
        $this->dbs=new DBS('permission');
    }

    public function GetAll(){
        return $this->dbs->getAll();
    }

    public function GetAllWhere($field,$value,$op='='){
        return $this->dbs->whereAll("$field $op '".$value."'");
    }

    public function GetName($condition = ''){
        return  $this->dbs->getIdAndValue('name', $condition);
    }

    public function setSession(){
//        session_start();
        $_SESSION['old']=$_POST;
    }


    public function Insert(): int
    {
        $role=$_POST['role'];
        $permissions = $_POST['permissions'];
        $this->dbs->delete($role,'role');
        $ids=-1;
        foreach ($permissions as $permission){
            $ids=$this->dbs->Insert(['name'=>$permission,'role'=>$role]);
        }

        $this->dbs->close();
        return $ids;
    }


    public  function  Update(){
        $role=$_POST;
        $role['is_active']=($role['is_active']=="true")?1:0;
        return $this->dbs->update($role,['id'=>$role['id']]);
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