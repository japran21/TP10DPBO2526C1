<?php

declare(strict_types=1);

/**
 * Model untuk mengelola data tabel kelas beserta relasi wali kelas ke tabel guru.
 */
class KelasModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Mengambil seluruh data kelas beserta nama wali kelas dan jumlah siswa.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT k.*,
                       g.nama_guru AS nama_wali_kelas,
                       COUNT(s.id_siswa) AS total_siswa
                FROM kelas k
                INNER JOIN guru g ON k.id_guru = g.id_guru
                LEFT JOIN siswa s ON k.id_kelas = s.id_kelas
                GROUP BY k.id_kelas
                ORDER BY k.id_kelas ASC';
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Mengambil satu data kelas berdasarkan ID.
     *
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT k.*, g.nama_guru AS nama_wali_kelas
             FROM kelas k
             INNER JOIN guru g ON k.id_guru = g.id_guru
             WHERE k.id_kelas = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Menambahkan data kelas baru.
     */
    public function create(string $namaKelas, string $tingkat, string $ruangan, int $idGuru): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO kelas (nama_kelas, tingkat, ruangan, id_guru)
             VALUES (:nama_kelas, :tingkat, :ruangan, :id_guru)'
        );
        return $stmt->execute([
            'nama_kelas' => $namaKelas,
            'tingkat' => $tingkat,
            'ruangan' => $ruangan,
            'id_guru' => $idGuru,
        ]);
    }

    /**
     * Memperbarui data kelas berdasarkan ID.
     */
    public function update(int $id, string $namaKelas, string $tingkat, string $ruangan, int $idGuru): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE kelas
             SET nama_kelas = :nama_kelas,
                 tingkat = :tingkat,
                 ruangan = :ruangan,
                 id_guru = :id_guru
             WHERE id_kelas = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'nama_kelas' => $namaKelas,
            'tingkat' => $tingkat,
            'ruangan' => $ruangan,
            'id_guru' => $idGuru,
        ]);
    }

    /**
     * Menghapus data kelas berdasarkan ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kelas WHERE id_kelas = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Menghitung total data kelas.
     */
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM kelas')->fetchColumn();
    }
}
