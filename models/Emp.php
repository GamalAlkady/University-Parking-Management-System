<?php

class Emp
{
    private DBS $dbs;
    public function __construct()
    {
        $this->dbs=new DBS('employee');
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

    public function Where($conditions,$parameters = []){
        return $this->dbs->where($conditions,$parameters);
    }

    /**
     * @throws \Envms\FluentPDO\Exception
     */
    public  function count(): int
    {
        return $this->dbs->count();
    }
    public function Insert(): int
    {
        $emp=$_POST;
        unset($emp['add_staff']);

        $emp_exist=$this->dbs->whereOr(['email'=>$emp['email'],'username'=>$emp['username']]);

        if (is_array($emp_exist)){
            set_sessions(Toaster::ERROR->name,'email or username is exist');
            return -1;
        }

        $emp['photo']=uploadfile('photo',UPLOAD_PATH_EMP);
        if ($emp['photo']==false){
            $emp['photo']='';
        }

        $emp_id = $this->dbs->Insert($emp);

        $this->dbs->close();
        return $emp_id;
    }

    public function Update($array_values,$conditions){
        if (in_array("photo",array_keys($array_values))){
            $photo=uploadfile('photo1',UPLOAD_PATH_EMP);

            if (!is_null($photo) && $photo!==false) {
                unlink(ROOTPATH . DS . $array_values['photo']);
                $array_values['photo'] = $photo;
            }
        }

       return $this->dbs->update($array_values,$conditions);
    }
    public function Delete($id){
        $res =  $this->dbs->delete($id);
        if ($res==1)
         set_session(Toaster::SUCCESS->name,'Delete Employee Successfully');
        else set_session(Toaster::ERROR->name,'Failed Delete Employee '.$res);
    }
}