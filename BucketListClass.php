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
        $sql = 'SELECT name, description, priority, created_at
                FROM bucket_items
                ORDER BY priority ASC, created_at DESC, id DESC';

        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}