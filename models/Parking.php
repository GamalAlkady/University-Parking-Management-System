<?php

class Parking
{
    private DBS $dbs;
    public function __construct()
    {
        $this->dbs=new DBS('parking');
    }

    public function setSession(){
//        session_start();
        $_SESSION['old']=$_POST;
        if (empty($_FILES['photo']['name']) and isset($_SESSION['old_file']['photo'])){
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



    public function Where($post){
        return $this->dbs->where($post);
    }


    public function Insert(): int
    {
        $item=$_POST;
        unset($item['add_parking']);

        $item_exist=$this->dbs->where(['name'=>$item['name']]);

        if (is_array($item_exist)){
            set_session(Toaster::ERROR->name,"this parking is exist");
            return -1;
        }

        $item['photo']=uploadfile('photo',UPLOAD_PATH_Parking);
        if ($item['photo']==false){
//            set_sessions(Toaster::ERROR->name,'failed to save photo');
            $item['photo']='';
        }

        $item_id = $this->dbs->Insert($item);
        $this->dbs->close();
        return $item_id;
    }


    public function Update(): int
    {
        $item=$_POST;
        $id=$item['edit_parking'];
        unset($item['edit_parking']);

        $item_exist=$this->dbs->where(['name'=>$item['name']]);

        if (is_array($item_exist) and empty(old_file('photo'))){
            set_sessions(Toaster::ERROR->name, 'this parking is exist');
            return -1;
        }

        $item['photo']=uploadfile('photo',UPLOAD_PATH_Parking);

        if ($item['photo']==false){
            set_sessions(Toaster::ERROR->name,'failed to save photo');
            $item['photo']='';
        }
        $res = $this->dbs->update($item,['id'=>$id]);
        if ($res==1) set_session(Toaster::SUCCESS->name,"Updated Successfully");
        else set_sessions(Toaster::ERROR->name,$res);
        $this->dbs->close();
        return $res;
    }

    public function Delete($id){
        $res =  $this->dbs->delete($id);
        if ($res==1) {
            set_session(Toaster::SUCCESS->name, 'Deleted Successfully');
            return 1;
        }
        else {
            set_session(Toaster::ERROR->name, 'Failed Delete '.$res);
            return -1;
        }
    }
}