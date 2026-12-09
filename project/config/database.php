<?php

declare(strict_types=1);

/**
 * Konfigurasi koneksi database PDO untuk Sistem Informasi Sekolah (Sekolah Nusantara).
 */
class Database
{
    private string $host = 'localhost';
    private string $dbName = 'db_sekolah_nusantara';
    private string $username = 'root';
    private string $password = '';
    private ?PDO $connection = null;

    /**
     * Mengembalikan instance PDO yang aktif.
     *
     * @throws PDOException Jika koneksi ke database gagal.
     */
    public function getConnection(): PDO
    {
        if ($this->connection === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=utf8mb4',
                $this->host,
                $this->dbName
            );

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
        }

        return $this->connection;
    }
}
