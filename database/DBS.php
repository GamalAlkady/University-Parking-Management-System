<?php
require_once 'config/config.php';
require_once 'vendor' . DS . 'autoload.php';

class DBS
{
    protected $fluent;
    protected $table = '';

    public function __construct($table = '')
    {
        $pdo = new PDO('mysql:dbname=' . DATABASE_DB_NAME, DATABASE_USER_NAME, DATABASE_PASSWORD);
        $this->fluent = new \Envms\FluentPDO\Query($pdo);
        $this->table = $table;
    }
    /**
     * @param $column_name
     * @param $condition
     * @param $id
     * @param $conditions_id
     * @return array|PDOStatement|string|null
     */
    // With fetchPairs() you can retrieve results as an associative array. like [column1_value] => "column2_value"
    public function getIdAndValue($column_name, $condition = '', $id = 'id',$conditions_id='')
    {
        try {
            $query = $this->fluent->from($this->table);
            if ($conditions_id!=''){
                $query=$query->where($conditions_id,$condition);
            }
            elseif ($condition != '') {
                $query = $query->where($condition);
            }
            $query = $query->fetchPairs($id, $column_name);
            return $query;
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    /**
     * @param int $id the number of id you want update it
     * @param string $column_name the name of column id
     * @return mixed
     */
    public function whereId($id, $table = '', $column_name = 'id')
    {
        try {
            if ($table == '') $table = $this->table;
            return $this->fluent->from($table)->where($column_name, $id)->fetch();
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    /**
     * @param array $conditions
     * @return mixed
     */
    public function where($condition,$parameters = [])
    {
        try {
            $query =  $this->fluent->from($this->table);
            if ($parameters===[])
                $query=$query->where($condition);
            else $query=$query->where($condition,$parameters);
            return $query->fetch();
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    /**
     * @param array $conditions
     * @return mixed
     */
    public function whereAll($conditions)
    {
        try {
            return $this->fluent->from($this->table)->where($conditions)->fetchAll();
//            return $this->fluent->from($this->table)->where('name',$conditions)->fetch('name');
        } catch (\Exception $ex) {
            var_dump($ex->getMessage());

            return $ex->getMessage();
        }
    }

    /**
     * @param array $conditions
     * @return mixed
     */
    public function whereOr($conditions = [], $table = ''): mixed
    {
        try {
            if ($table == '') $table = $this->table;
            return $this->fluent->from($table)->whereOr($conditions)->fetch();
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    /**
     * @return mixed
     */
    public function getAll()
    {
        try {
            return $this->fluent->from($this->table)->fetchAll();
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    /**
     * @throws \Envms\FluentPDO\Exception
     */
    public function count($where = ''): int
    {
        $query = $this->fluent->from($this->table);
        if (!empty($where)) $query = $query->where($where);
        return $query->count();
    }

    /**
     * @return mixed
     */
    public function getAllWith($tables=[], $condition = '')
    {
        try {
            $query = $this->fluent->from($this->table);
            if (!empty($condition)) $query = $query->where($condition);
            foreach ($tables as $table) {
                $query = $query->leftJoin($table['table']);
                if (isset($table['select']))
                    $query = $query->select($table['select']);
            }
            $query = $query->fetchAll();
            return $query;
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    /**
     * get table like associative array like array(2) { [1]=> array(3) { ["id"]=> string(1) "1" ["username"]=> string(9) "Francesco" ["email"]=> string(9) "g@gmail.com" }}
     * @param string $columns the columns you want return .  as example 'username,email'
     * @param string $column_id the name of column id
     * @return mixed
     */
    public function getQuery($condition='')
    {
        try {
            $query = $this->fluent->from($this->table);
            if (!empty($condition))
                $query=$query->where($condition);
            return $query;
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    /**
     * @param $array_values like ['username'=>'mohammed','email'=>'ali@gmail.com']
     * @return string|int|bool primary key
     */
    public function Insert($array_values, $table = ''): string|int|bool
    {
        try {
            if ($table == '') $table = $this->table;
            $query = $this->fluent->insertInto($table)->values($array_values);
            return $query->execute();
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    /**
     * @param $array_values like ['username'=>'mohammed','email'=>'ali@gmail.com']
     * @param mixed $value_condition the value you want update it
     * @param string $column_id the name of column id
     * @return void
     */
    public function update($array_values, $value_condition,$column_id = 'id')
    {
        try {
            $query = $this->fluent->update($this->table)->set($array_values)->where($column_id, $value_condition);
            return $query->execute();
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    /**
     * @param int $id the number of id you want update it
     * @param string $column_id the name of column id
     * @return string|void
     */

    public function delete($id, $column_id = 'id')
    {
        try {
            $query = $this->fluent->deleteFrom($this->table)->where($column_id, $id);
            // or        $query = $this->fluent->deleteFrom('users', 3);
            return $query->execute();
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function close()
    {
        $this->fluent->close();
    }
}

