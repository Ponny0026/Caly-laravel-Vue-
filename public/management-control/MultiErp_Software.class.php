<?php

class MultiErp_Software {
    
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $conn;
    
    public function __construct() {
        $this->host = getenv('DB_HOST') ?: '127.0.0.1';
        $this->db_name = getenv('DB_DATABASE');
        $this->username = getenv('DB_USERNAME');
        $this->password = getenv('DB_PASSWORD');
    }
    
    // Connessione al database
    public function connect() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $e) {
            echo "Connessione fallita: " . $e->getMessage();
            error_log("Errore connessione DB: " . $e->getMessage());
            return null;
        }
    }
    
    // Disconnessione dal database
    public function disconnect() {
        $this->conn = null;
    }
    
    // Funzione per eseguire SELECT
    public function select($query, $params = []) {
        if (!$this->conn) {
            echo "Errore: Connessione al database non stabilita. Chiamare connect() prima di eseguire query.";
            return false;
        }
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Errore nella SELECT: " . $e->getMessage();
            return false;
        }
    }
    
    // Funzione per eseguire UPDATE
    public function update($query, $params = []) {
        if (!$this->conn) {
            echo "Errore: Connessione al database non stabilita. Chiamare connect() prima di eseguire query.";
            return false;
        }
        
        try {
            $stmt = $this->conn->prepare($query);
            return $stmt->execute($params);
        } catch(PDOException $e) {
            echo "Errore nell'UPDATE: " . $e->getMessage();
            return false;
        }
    }
    
    // Funzione per eseguire DELETE
    public function delete($query, $params = []) {
        if (!$this->conn) {
            echo "Errore: Connessione al database non stabilita. Chiamare connect() prima di eseguire query.";
            return false;
        }
        
        try {
            $stmt = $this->conn->prepare($query);
            return $stmt->execute($params);
        } catch(PDOException $e) {
            echo "Errore nel DELETE: " . $e->getMessage();
            return false;
        }
    }
    
    // Funzione per eseguire INSERT
    public function insert($query, $params = []) {
        if (!$this->conn) {
            echo "Errore: Connessione al database non stabilita. Chiamare connect() prima di eseguire query.";
            return false;
        }
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            // Restituisce l'ID dell'ultimo inserimento
            return $this->conn->lastInsertId();
        } catch(PDOException $e) {
            echo "Errore nell'INSERT: " . $e->getMessage();
            return false;
        }
    }
    
}

