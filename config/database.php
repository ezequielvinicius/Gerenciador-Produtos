<?php
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        // Usar um array em memória como alternativa ao SQLite
        $this->pdo = null; // Não usaremos PDO para SQLite
        $this->createTable();
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    private function createTable() {
        // Simular criação de tabela com array global
        if (!isset($_SESSION['products'])) {
            $_SESSION['products'] = [];
        }
    }

    // Métodos para simular operações do banco
    public function query($sql) {
        if (strpos($sql, 'SELECT * FROM products') !== false) {
            return new FakeStatement($_SESSION['products']);
        }
        return new FakeStatement([]);
    }

    public function prepare($sql) {
        return new FakeStatement($_SESSION['products'], $sql);
    }
}

class FakeStatement {
    private $data;
    private $sql;

    public function __construct($data, $sql = '') {
        $this->data = $data;
        $this->sql = $sql;
    }

    public function execute($params = []) {
        if (strpos($this->sql, 'INSERT INTO products') !== false) {
            $id = count($_SESSION['products']) + 1;
            $_SESSION['products'][] = [
                'id' => $id,
                'name' => $params[0],
                'description' => $params[1],
                'quantity' => $params[2],
                'price' => $params[3]
            ];
            return true;
        } elseif (strpos($this->sql, 'UPDATE products') !== false) {
            foreach ($_SESSION['products'] as &$product) {
                if ($product['id'] == $params[4]) {
                    $product['name'] = $params[0];
                    $product['description'] = $params[1];
                    $product['quantity'] = $params[2];
                    $product['price'] = $params[3];
                    break;
                }
            }
            return true;
        } elseif (strpos($this->sql, 'DELETE FROM products') !== false) {
            $_SESSION['products'] = array_filter($_SESSION['products'], function($product) use ($params) {
                return $product['id'] != $params[0];
            });
            return true;
        }
        return false;
    }

    public function fetchAll($mode = null) {
        return array_values($_SESSION['products']);
    }

    public function fetch($mode = null) {
        return array_shift($this->data);
    }
}

// Iniciar sessão se não estiver ativa
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>