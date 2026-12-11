<?php

class BucketList
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function getItems(): array
    {
        $sql = 'SELECT id, name, description, priority, created_at
                FROM bucket_items
                ORDER BY priority ASC, created_at DESC, id DESC';

        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
        public function addItem(string $name, string $description, int $priority): void
    {
        $sql = 'INSERT INTO bucket_items (name, description, priority)
                VALUES (?, ?, ?)';

        $statement = $this->db->prepare($sql);
        $statement->bind_param('ssi', $name, $description, $priority);
        $statement->execute();
    }
        public function deleteItem(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM bucket_items WHERE id = ?');
        $statement->bind_param('i', $id);
        $statement->execute();
    }
}