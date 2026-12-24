<?php
    class Database {
        private static $instance = null;
        public $pdo;
        private function __construct() {
            $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8";
            try {
                $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::MYSQL_ATTR_LOCAL_INFILE => true,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
                $this->pdo->exec("SET time_zone = '+00:00'");
            } catch (PDOException $e) {
                error_log('DB Connection failed: ' . $e->getMessage());
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                die(json_encode(['status' => false, 'message' => 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้ กรุณาลองใหม่อีกครั้ง'], JSON_UNESCAPED_UNICODE));
            }
        }
        public static function getInstance() {
            if (self::$instance === null) self::$instance = new Database();
            return self::$instance;
        }
    }