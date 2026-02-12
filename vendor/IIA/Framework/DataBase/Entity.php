<?php

namespace IIA\Framework\Database;

class Entity
{
    protected Database $database;
    protected string $table;
    protected int $id;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAll(): array
    {
        return $this->database->query("SELECT * FROM " . $this->table, static::class);
    }
}

protected static string $table;

    public static function getTable(): string
{
    if (isset(static::$table)) {
        return static::$table;
    }

    $className = (new \ReflectionClass(static::class))->getShortName();

    // Convertir CamelCase → snake_case
    $table = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $className));

    return $table;
}

//methode getOne
public static function getOne(int $id): ?static
{
    $table = static::getTable();
    $pdo = Database::getConnection();

    $stmt = $pdo->prepare("SELECT * FROM $table WHERE id = :id");
    $stmt->execute(['id' => $id]);

    $stmt->setFetchMode(PDO::FETCH_CLASS, static::class);
    $result = $stmt->fetch();

    return $result ?: null;
}

//methode delete
public function delete(): bool
{
    $table = static::getTable();
    $pdo = Database::getConnection();

    $stmt = $pdo->prepare("DELETE FROM $table WHERE id = :id");

    return $stmt->execute(['id' => $this->id]);
}