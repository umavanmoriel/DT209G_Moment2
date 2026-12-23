<?php
// Klassen hanterar bucketlist items i databasen
class BucketList
{
    // Anslutningen sparas
    private $db;

    // Konstruktor tar emot anslutningen från Database klassen
    public function __construct($db)
    {
        $this->db = $db;
    }

    // Hämtar alla items från databasen
    public function getAll()
    {
        // Hämtar alla rader och sorterar på prioritet
        $result = $this->db->query("SELECT * FROM bucketlist ORDER BY priority ASC");

        // Returnerar som en array med associative arrays
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Lägger till ett nytt item
    public function add($name, $description, $priority)
    {
        // Förbereder frågan med platshållare
        $stmt = $this->db->prepare(
            "INSERT INTO bucketlist (name, description, priority) VALUES (?, ?, ?)"
        );

        // Binder parametrar: "ssi" = string, string, integer
        $stmt->bind_param("ssi", $name, $description, $priority);

        // Kör frågan och returnera true/false
        $success = $stmt->execute();

        // Stänger förberedelsen
        $stmt->close();

        return $success;
    }

    // Raderae ett item
    public function delete($id)
    {
        // Förbereder frågan med platshållare
        $stmt = $this->db->prepare("DELETE FROM bucketlist WHERE id = ?");

        // Binder parametern: "i" = integer
        $stmt->bind_param("i", $id);

        // Kör frågan och returnerar true/false
        $success = $stmt->execute();

        // Stänger förberedelsen
        $stmt->close();

        return $success;
    }
}