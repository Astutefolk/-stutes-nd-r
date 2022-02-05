<?php
class dbConnect
{

    private $conn;

    function __construct()
    {
        require_once('config.php');
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
    }

    public function getDb()
    {
        return $this->conn;
    }
}
