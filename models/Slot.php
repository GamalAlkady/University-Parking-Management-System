<?php

class Slot
{
    private DBS $dbs;
    public function __construct()
    {
        $this->dbs=new DBS('slot');
    }

    public function setSession(){
        $_SESSION['old']=$_POST;
        if (empty($_FILES['img']['name']) and isset($_SESSION['old_file']['img'])){
            $_FILES=$_SESSION['old_file'];
        }else{
            $_SESSION['old_file']=$_FILES;
        }
    }


    public function GetAll(){
        return $this->dbs->getAll();
    }
    /**
     * @throws \Envms\FluentPDO\Exception
     */
    public  function count(): int
    {
        return $this->dbs->count();
    }
    public function GetAllWhere($field,$value,$op='='){
        return $this->dbs->whereAll("$field $op '".$value."'");
    }

    public function GetAllWith($table,$select){
        return $this->dbs->getAllWith($table,$select);
    }

    public function Where($post){
        return $this->dbs->where($post);
    }


    public function Insert(): int
    {
        $item=$_POST;
        unset($item['add_slot']);
        $item_exist=$this->dbs->where(['name'=>$item['name'],'parking_name'=>$item['parking_name']]);
        if (is_array($item_exist)){
            set_session(Toaster::ERROR->name, "this slot ".$item['name']." is exist");
            return -1;
        }
        $item['img']=uploadfile('img',UPLOAD_PATH_Slot);
        if ($item['img']==false){
//            set_session(Toaster::ERROR->name, 'failed to save img');
            $item['img']='';
        }

        $item_id = $this->dbs->Insert($item);
        $this->dbs->close();
        return $item_id;
    }


    public function Update(): int
    {
        $this->setSession();
        $item=$_POST;
        $id=$item['edit_slot'];
        unset($item['edit_slot']);

        $item_exist=$this->dbs->where(['name'=>$item['name'],'parking_name'=>$item['parking_name']]);

        if (is_array($item_exist) and empty(old_file('img'))){
            set_sessions(Toaster::ERROR->name, "this slot ".$item['name']." is exist");
            return -1;
        }

        $item['img']=uploadfile('img',UPLOAD_PATH_Slot);

        if ($item['img']===false){
            set_sessions(Toaster::ERROR->name,'failed to save photo');
            unset($item['img']);
        }

        $res = $this->dbs->update($item,['id'=>$id]);
        if ($res==1) set_session(Toaster::SUCCESS->name,"Updated Successfully");
        else set_sessions(Toaster::ERROR->name,$res);
        $this->dbs->close();
        return $res;
    }

    public function ChangeStatus($status,$id){
        $res=$this->dbs->update(['status'=>$status],$id);
        $this->dbs->close();
        return $res;
    }
    public function Delete($id){
        $res =  $this->dbs->delete($id);
        $this->dbs->close();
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