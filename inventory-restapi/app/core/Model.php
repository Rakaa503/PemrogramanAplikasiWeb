<?php

declare(strict_types=1);

abstract class Model
{
    protected PDO $db;

    protected string $table;

    protected string $primaryKey = 'id';

    protected array $fillable = [];

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    public function all(): array
    {
        $sql = sprintf(
            'SELECT * FROM `%s`',
            $this->getTable()
        );

        return $this->db
            ->query($sql)
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = sprintf(
            'SELECT * FROM `%s` WHERE `%s` = :id LIMIT 1',
            $this->getTable(),
            $this->getPrimaryKey()
        );

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch();

        return $result === false ? null : $result;
    }

    public function create(array $data): int
    {
        $data = $this->filterFillable($data);

        if ($data === []) {
            throw new InvalidArgumentException(
                'No valid fields provided.'
            );
        }

        $columns = array_keys($data);

        $columnSql = implode(
            ', ',
            array_map(
                static fn (string $column): string => "`{$column}`",
                $columns
            )
        );

        $placeholderSql = implode(
            ', ',
            array_map(
                static fn (string $column): string => ":{$column}",
                $columns
            )
        );

        $sql = sprintf(
            'INSERT INTO `%s` (%s) VALUES (%s)',
            $this->getTable(),
            $columnSql,
            $placeholderSql
        );

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $data = $this->filterFillable($data);

        if ($data === []) {
            throw new InvalidArgumentException(
                'No valid fields provided.'
            );
        }

        $assignments = [];

        foreach (array_keys($data) as $column) {
            $assignments[] = "`{$column}` = :{$column}";
        }

        $sql = sprintf(
            'UPDATE `%s` SET %s WHERE `%s` = :_id',
            $this->getTable(),
            implode(', ', $assignments),
            $this->getPrimaryKey()
        );

        $data['_id'] = $id;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $sql = sprintf(
            'DELETE FROM `%s` WHERE `%s` = :id',
            $this->getTable(),
            $this->getPrimaryKey()
        );

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    protected function filterFillable(array $data): array
    {
        return array_intersect_key(
            $data,
            array_flip($this->fillable)
        );
    }

    protected function getTable(): string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $this->table)) {
            throw new LogicException('Invalid model table name.');
        }

        return $this->table;
    }

    protected function getPrimaryKey(): string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $this->primaryKey)) {
            throw new LogicException('Invalid primary key name.');
        }

        return $this->primaryKey;
    }
}
