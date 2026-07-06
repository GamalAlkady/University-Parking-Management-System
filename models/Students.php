<?php

class Students
{
    private DBS $dbs;

    public function __construct()
    {
        $this->dbs = new DBS('students');
    }

    public function GetAll()
    {
        return $this->dbs->getAll();
    }

    public function setSession()
    {
        $_SESSION['old'] = $_POST;
        if (empty($_FILES['photo']['name']) and isset($_SESSION['old_file']['photo'])) {
            $_FILES = $_SESSION['old_file'];
        } else {
            $_SESSION['old_file'] = $_FILES;
        }
    }

    public function Select($columns_names, $condition, $column_id = 'IDUniversity')
    {
        return $this->dbs->getIdAndValue($columns_names, $condition, $column_id, $column_id);
    }

    public function GetAllWith($table=[], $condition = '')
    {
        return $this->dbs->getAllWith($table, $condition);
    }

    /**
     * @throws \Envms\FluentPDO\Exception
     */
    public function count(): int
    {
        return $this->dbs->count();
    }

    public function Where($post){
        return $this->dbs->where($post);
    }

    public function Insert(): int
    {
        $student = $_POST;
        unset($student['register_student']);

        $student_exist = $this->dbs->where(['email' => $student['email']]);

        if (is_array($student_exist)) {
            set_sessions(Toaster::ERROR->name, 'email is exist');
            return -1;
        }

        $student['photo'] = uploadfile('photo', UPLOAD_PATH_STUDENT);
        if ($student['photo'] == false) {
//            $_SESSION['error_photo']='failed to save photo';
            $student['photo'] = '';
        }

        $student_id = $this->dbs->Insert($student);

        $this->dbs->close();
        if (is_numeric($student_id)) {
            set_session(Toaster::SUCCESS->name,"Added Successfully");
        }
        return $student_id;
    }

    public function Update($items='')
    {
        if ($items=='') {
            $items = $_POST;
            $items['block'] = ($items['block'] == "true") ? 1 : 0;
        }
        return $this->dbs->update($items, $items['IDUniversity'], 'IDUniversity');
    }

    public function Delete($id)
    {
        $res = $this->dbs->delete($id);
        if ($res == 1)
            $_SESSION['success'] = 'Delete Employee Successfully';
        else $_SESSION['error'] = 'Field Delete Employee ' . $res;
    }
}