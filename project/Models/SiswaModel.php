<?php

declare(strict_types=1);

/**
 * Model untuk mengelola data tabel siswa beserta relasinya ke tabel kelas.
 */
class SiswaModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Mengambil seluruh data siswa beserta nama kelasnya.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT s.*, k.nama_kelas, k.tingkat
                FROM siswa s
                INNER JOIN kelas k ON s.id_kelas = k.id_kelas
                ORDER BY s.id_siswa ASC';
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Mengambil satu data siswa berdasarkan ID.
     *
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, k.nama_kelas
             FROM siswa s
             INNER JOIN kelas k ON s.id_kelas = k.id_kelas
             WHERE s.id_siswa = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Menambahkan data siswa baru.
     */
    public function create(
        string $nis,
        string $namaSiswa,
        string $jenisKelamin,
        string $tanggalLahir,
        string $alamat,
        int $idKelas
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, tanggal_lahir, alamat, id_kelas)
             VALUES (:nis, :nama_siswa, :jenis_kelamin, :tanggal_lahir, :alamat, :id_kelas)'
        );
        return $stmt->execute([
            'nis' => $nis,
            'nama_siswa' => $namaSiswa,
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => $tanggalLahir,
            'alamat' => $alamat,
            'id_kelas' => $idKelas,
        ]);
    }

    /**
     * Memperbarui data siswa berdasarkan ID.
     */
    public function update(
        int $id,
        string $nis,
        string $namaSiswa,
        string $jenisKelamin,
        string $tanggalLahir,
        string $alamat,
        int $idKelas
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE siswa
             SET nis = :nis,
                 nama_siswa = :nama_siswa,
                 jenis_kelamin = :jenis_kelamin,
                 tanggal_lahir = :tanggal_lahir,
                 alamat = :alamat,
                 id_kelas = :id_kelas
             WHERE id_siswa = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'nis' => $nis,
            'nama_siswa' => $namaSiswa,
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => $tanggalLahir,
            'alamat' => $alamat,
            'id_kelas' => $idKelas,
        ]);
    }

    /**
     * Menghapus data siswa berdasarkan ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE id_siswa = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Menghitung total data siswa.
     */
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM siswa')->fetchColumn();
    }
}
