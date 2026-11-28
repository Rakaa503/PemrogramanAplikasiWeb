<?php

declare(strict_types=1);

final class User
{
    public function __construct(
        private readonly PDO $db
    ) {}

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, username, email, role
             FROM users
             WHERE id = :id
             LIMIT 1'
        );

        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, username, email, role, password
             FROM users
             WHERE username = :username
             LIMIT 1'
        );

        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        return $user ?: null;
    }
}
