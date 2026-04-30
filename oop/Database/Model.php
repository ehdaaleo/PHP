<?php
namespace App\Database;

class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = new DatabaseHandler();
        if(empty($this->table)) {
            $parts = explode('\\', get_class($this));
            $this->table = strtolower(end($parts)) . 's';
        }
    }

    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM $this->table;");
    }

    public function getById($id) {
        return $this->db->fetchOne("SELECT * FROM $this->table WHERE id = ?;", [$id]);
    }
}