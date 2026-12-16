<?php
// Dikerjakan oleh: Acha
// Materi: Implementasi Interface & Single Responsibility Principle (SOLID - S)

namespace KasKu\Core;

use KasKu\Config\DatabaseConfig;
use KasKu\Contracts\DatabaseInterface;
use KasKu\Exceptions\KasKuException;
use PDO;
use PDOException;

class KoneksiPDO implements DatabaseInterface
{
    private ?PDO $pdo = null;

    public function getConnection(): PDO
    {
        if ($this->pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DatabaseConfig::HOST,
                DatabaseConfig::DB_NAME,
                DatabaseConfig::CHARSET
            );

            try {
                $this->pdo = new PDO($dsn, DatabaseConfig::USERNAME, DatabaseConfig::PASSWORD, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                throw new KasKuException('Gagal terhubung ke database MySQL: ' . $e->getMessage(), 500);
            }
        }

        return $this->pdo;
    }
}
