<?php

class User
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByUsername(string $username): ?array
    {
        return $this->db->fetch(
            'SELECT * FROM users WHERE username = :username LIMIT 1',
            ['username' => $username]
        );
    }
}
