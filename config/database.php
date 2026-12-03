<?php

class Database
{
    private $host = 'localhost';
    private $port = '5433';
    private $database = 'mi_db_plantilla';
    private $username = 'admin';
    private $password = '1234';

    // mysql o pgsql
    private $driver = 'pgsql';

    public function connect()
    {
        $connection = null;

        try {

            if ($this->driver === 'pgsql') {
                $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->database}";
            } else {
                $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4";
            }

            $connection = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (PDOException $e) {

            die('Error de conexión: ' . $e->getMessage());

        }

        return $connection;
    }
}