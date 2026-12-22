<?php
// Klassen hanterar anslutning till MySQL databas med objektorienterad mysqli
class Database
{
    // anslutning sparas
    private $db;

    // Skapar ny mysqli anslutning 
    public function __construct(array $config)
    {
        $this->db = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['dbname'],
            $config['port']
        );

         // Kontrolerar om anslutningen misslyckades
        if ($this->db->connect_errno > 0) {
            die('Fel vid anslutning [' . $this->db->connect_error . ']');
        }
    }

    // Returnerar anslutning
    public function getConnection()
    {
        return $this->db;
    }
}