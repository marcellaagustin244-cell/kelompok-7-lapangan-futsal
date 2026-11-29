<?php
namespace Core;

use Config\Database;
use PDO;

abstract class BaseModel {
    protected PDO $db;
    protected ?int $id = null;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): void {
        $this->id = $id;
    }

    abstract public function getTableName(): string;
}
