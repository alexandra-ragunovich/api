<?php
require_once "Database.php";

class Auth
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function checkApiKey($apiKey)
    {
        $apiKey = trim($apiKey); 


        $stmt = $this->db->query("SELECT api_key FROM api_keys WHERE is_active = 1");
        $keys = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($keys as $key) {
            if (trim($key) === $apiKey) { 
                return true;
            }
        }

        return false;
    }
}
