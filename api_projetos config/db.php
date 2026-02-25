<?php
class Database{
    private $host = "localhost";
    private $dbname = "bcd";
    private $username= "root";
    private $password = "12345678";
    private $pdo;


    public_function __construct(){
        try{
            //código
            $this->pdo = NEW PDO(
                "mysql:host={$this-> host}; dbname={$this->dbname}, charset=utf8mb4"
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO:: ERRMODE_EXECEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO:: FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        }

    }   catch (PDOException $error){
        //código
    }
}

?>

