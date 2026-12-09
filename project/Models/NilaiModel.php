<?php

declare(strict_types=1);

/**
 * Model untuk mengelola data tabel nilai beserta relasinya ke siswa, kelas, dan guru.
 */
class NilaiModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Mengambil seluruh data nilai dengan join siswa, kelas, dan guru.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT n.*,
                       s.nis,
                       s.nama_siswa,
                       k.nama_kelas,
                       g.nama_guru
                FROM nilai n
                INNER JOIN siswa s ON n.id_siswa = s.id_siswa
                INNER JOIN kelas k ON s.id_kelas = k.id_kelas
                INNER JOIN guru g ON n.id_guru = g.id_guru
                ORDER BY n.id_nilai DESC';
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Mengambil satu data nilai berdasarkan ID.
     *
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM nilai WHERE id_nilai = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Menambahkan data nilai baru.
     */
    public function create(
        int $idSiswa,
        int $idGuru,
        string $mataPelajaran,
        string $semester,
        int $nilaiAngka,
        string $keterangan
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO nilai (id_siswa, id_guru, mata_pelajaran, semester, nilai_angka, keterangan)
             VALUES (:id_siswa, :id_guru, :mata_pelajaran, :semester, :nilai_angka, :keterangan)'
        );
        return $stmt->execute([
            'id_siswa' => $idSiswa,
            'id_guru' => $idGuru,
            'mata_pelajaran' => $mataPelajaran,
            'semester' => $semester,
            'nilai_angka' => $nilaiAngka,
            'keterangan' => $keterangan,
        ]);
    }

    /**
     * Memperbarui data nilai berdasarkan ID.
     */
    public function update(
        int $id,
        int $idSiswa,
        int $idGuru,
        string $mataPelajaran,
        string $semester,
        int $nilaiAngka,
        string $keterangan
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE nilai
             SET id_siswa = :id_siswa,
                 id_guru = :id_guru,
                 mata_pelajaran = :mata_pelajaran,
                 semester = :semester,
                 nilai_angka = :nilai_angka,
                 keterangan = :keterangan
             WHERE id_nilai = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'id_siswa' => $idSiswa,
            'id_guru' => $idGuru,
            'mata_pelajaran' => $mataPelajaran,
            'semester' => $semester,
            'nilai_angka' => $nilaiAngka,
            'keterangan' => $keterangan,
        ]);
    }

    /**
     * Menghapus data nilai berdasarkan ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM nilai WHERE id_nilai = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Menghitung total data nilai.
     */
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM nilai')->fetchColumn();
    }

    /**
     * Menghitung rata-rata nilai seluruh siswa.
     */
    public function getRataRataNilai(): float
    {
        $avg = $this->db->query('SELECT COALESCE(AVG(nilai_angka), 0) FROM nilai')->fetchColumn();
        return round((float) $avg, 1);
    }
}
