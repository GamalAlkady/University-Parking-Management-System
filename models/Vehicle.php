<?php

class Vehicle
{
    private DBS $dbs;
    public function __construct()
    {
        $this->dbs=new DBS('vehicle');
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


    public function Select($columns_names,$condition=''){
        return $this->dbs->getIdAndValue($columns_names,$condition);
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


    public function Insert($item): string|int|bool
    {
        $item_exist=$this->dbs->where(['model'=>$item['model'],'name'=>$item['name'],'students_id'=>$item['students_id']]);

        if (is_array($item_exist)){
            return $item_exist['id'];
        }

        $item['img']=uploadfile('img',UPLOAD_PATH_VEHICLE);
        if ($item['img']==false){
//            set_session(Toaster::ERROR->name, 'failed to save img');
            $item['img']='';
        }

        $item_id = $this->dbs->Insert($item);
        $this->dbs->close();
        return $item_id;
    }


    public function Update($item='')
    {
        $img=uploadfile('photo1',UPLOAD_PATH_VEHICLE);
        if ($img!=false and $img!=null) {
            if ($item['img']!=null){
                unlink(ROOTPATH . DS . $item['img']);
            }
            $item['img'] = $img;
        }

        $res = $this->dbs->update($item,$item['id']);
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