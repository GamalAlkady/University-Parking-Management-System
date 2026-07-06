<?php

class Booking
{
    private DBS $dbs;

    public function __construct()
    {
        $this->dbs = new DBS('booking');
    }

    public function setSession()
    {
//        session_start();
        $_SESSION['old'] = $_POST;
        if (empty($_FILES['img']['name']) and isset($_SESSION['old_file']['img'])) {
            $_FILES = $_SESSION['old_file'];
        } else {
            $_SESSION['old_file'] = $_FILES;
        }
    }


    public function GetAll()
    {
        return $this->dbs->getAll();
    }

    public function GetAllWhere($condition)
    {
        return $this->dbs->whereAll($condition);
    }

    public function getQuery($condition=''){
        return $this->dbs->getQuery($condition);
    }
    public function GetAllWith($table, $condition = '')
    {
        return $this->dbs->getAllWith($table, $condition);
    }

    public function Select($columns_names, $condition)
    {
        return $this->dbs->getIdAndValue($columns_names, $condition);
    }

    /**
     * @throws \Envms\FluentPDO\Exception
     */
    public function count($where = 'status_booking = "new"'): int
    {
        return $this->dbs->count($where);
    }

    public function Where($post)
    {
        return $this->dbs->where($post);
    }


    public function Insert($item): string|int|bool
    {
        $item_id = $this->dbs->Insert($item);
        $this->dbs->close();
        return $item_id;
    }


    public function Update($item)
    {
        return $this->dbs->update($item, ['id' => $item['id']]);
    }

    public function Delete($id)
    {
        $res = $this->dbs->delete($id);
        if ($res == 1) {
            $_SESSION[Toaster::SUCCESS->name] = 'Deleted Successfully';
            return 1;
        } else {
            $_SESSION[Toaster::ERROR->name] = 'Field Delete ' . $res;
            return -1;
        }
    }

    public function close(){$this->dbs->close();}
}