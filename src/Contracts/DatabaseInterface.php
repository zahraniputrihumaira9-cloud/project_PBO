<?php
// Dikerjakan oleh: Acha
// Materi: Interface & Dependency Inversion Principle (SOLID - D)

namespace KasKu\Contracts;

use PDO;

interface DatabaseInterface
{
    public function getConnection(): PDO;
}
