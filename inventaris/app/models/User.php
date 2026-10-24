
<?php



require_once ROOT_PATH . '/core/Model.php';

final class User extends Model
{
    public function findByUsername(string $username): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, name, username, email, password, role
             FROM users
             WHERE username = :username
             LIMIT 1'
        );

        $statement->execute([
            'username' => trim($username),
        ]);

        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, name, username, email, role
             FROM users
             WHERE id = :id
             LIMIT 1'
        );

        $statement->execute(['id' => $id]);

        $user = $statement->fetch();

        return $user === false ? null : $user;
    }
}
