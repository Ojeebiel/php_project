<?php

    class Database {
        private $DB_SERVER = 'localhost';
        private $DB_USERNAME = 'root';
        private $DB_PASSWORD = '';
        private $DB_DATABASE = '2300105_group7_a_web_application_database';
        private $conn;

        public function connect() {
            if (!$this->conn) {
                $dsn = "mysql:host={$this->DB_SERVER};dbname={$this->DB_DATABASE}";
                try {
                    $this->conn = new PDO($dsn, $this->DB_USERNAME, $this->DB_PASSWORD);
                    $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                } catch (PDOException $e) {
                    die("Connection failed: " . $e->getMessage());
                }
            }
            return $this->conn;
        }
    }
    
?>