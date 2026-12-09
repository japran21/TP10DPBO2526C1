<?php

declare(strict_types=1);

/**
 * Model untuk mengelola data tabel guru.
 */
class GuruModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Mengambil seluruh data guru beserta jumlah kelas perwalian.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT g.*, COUNT(k.id_kelas) AS total_kelas_wali
                FROM guru g
                LEFT JOIN kelas k ON g.id_guru = k.id_guru
                GROUP BY g.id_guru
                ORDER BY g.id_guru ASC';
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Mengambil satu data guru berdasarkan ID.
     *
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM guru WHERE id_guru = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Menambahkan data guru baru.
     */
    public function create(string $nip, string $namaGuru, string $bidangStudi, string $noHp): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO guru (nip, nama_guru, bidang_studi, no_hp)
             VALUES (:nip, :nama_guru, :bidang_studi, :no_hp)'
        );
        return $stmt->execute([
            'nip' => $nip,
            'nama_guru' => $namaGuru,
            'bidang_studi' => $bidangStudi,
            'no_hp' => $noHp,
        ]);
    }

    /**
     * Memperbarui data guru berdasarkan ID.
     */
    public function update(int $id, string $nip, string $namaGuru, string $bidangStudi, string $noHp): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE guru
             SET nip = :nip,
                 nama_guru = :nama_guru,
                 bidang_studi = :bidang_studi,
                 no_hp = :no_hp
             WHERE id_guru = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'nip' => $nip,
            'nama_guru' => $namaGuru,
            'bidang_studi' => $bidangStudi,
            'no_hp' => $noHp,
        ]);
    }

    /**
     * Menghapus data guru berdasarkan ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM guru WHERE id_guru = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Menghitung total data guru.
     */
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM guru')->fetchColumn();
    }
}
