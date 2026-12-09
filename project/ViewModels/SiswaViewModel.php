<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseViewModel.php';

/**
 * ViewModel untuk mengelola tampilan dan aksi CRUD entitas Siswa.
 */
class SiswaViewModel extends BaseViewModel
{
    private SiswaModel $siswaModel;
    private KelasModel $kelasModel;

    public function __construct(SiswaModel $siswaModel, KelasModel $kelasModel, ?string $viewsDir = null)
    {
        parent::__construct($viewsDir);
        $this->siswaModel = $siswaModel;
        $this->kelasModel = $kelasModel;
    }

    /**
     * Merender halaman daftar siswa.
     *
     * @param array{type: string, message: string}|null $flash
     */
    public function renderList(?array $flash = null): string
    {
        $items = $this->siswaModel->getAll();
        $rowsHtml = '';

        if (empty($items)) {
            $rowsHtml = $this->renderEmptyRow(8, 'Belum ada data siswa terdaftar.');
        } else {
            foreach ($items as $index => $row) {
                $id = (int) $row['id_siswa'];
                $genderLabel = $row['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan';
                $genderBadge = $row['jenis_kelamin'] === 'L' ? 'badge-blue' : 'badge-pink';

                $rowsHtml .= '<tr>'
                    . '<td>' . ($index + 1) . '</td>'
                    . '<td><code>' . $this->escape($row['nis']) . '</code></td>'
                    . '<td><strong>' . $this->escape($row['nama_siswa']) . '</strong></td>'
                    . '<td><span class="badge badge-indigo">' . $this->escape($row['nama_kelas']) . '</span></td>'
                    . '<td><span class="badge ' . $genderBadge . '">' . $this->escape($genderLabel) . '</span></td>'
                    . '<td>' . $this->escape($row['tanggal_lahir']) . '</td>'
                    . '<td>' . $this->escape($row['alamat']) . '</td>'
                    . '<td class="actions-cell">'
                    . '<a class="btn btn-sm btn-edit" href="index.php?entity=siswa&action=edit&id=' . $id . '">Edit</a>'
                    . '<form method="POST" action="index.php?entity=siswa&action=delete" class="inline-form" onsubmit="return confirm(\'Hapus data siswa ini?\')">'
                    . '<input type="hidden" name="id" value="' . $id . '">'
                    . '<button type="submit" class="btn btn-sm btn-delete">Hapus</button>'
                    . '</form>'
                    . '</td>'
                    . '</tr>' . "\n";
            }
        }

        $content = $this->bindTemplate('siswa_list.html', [
            '{{TABLE_ROWS}}' => $rowsHtml,
            '{{TOTAL_DATA}}' => $this->escape((string) count($items)),
        ]);

        return $this->renderLayout('Data Siswa - SMA Nusantara', 'siswa', $content, $flash);
    }

    /**
     * Merender form tambah siswa.
     *
     * @param array{type: string, message: string}|null $flash
     * @param array<string, mixed> $oldInput
     */
    public function renderCreateForm(?array $flash = null, array $oldInput = []): string
    {
        $kelasList = $this->kelasModel->getAll();
        $selectedGender = (string) ($oldInput['jenis_kelamin'] ?? 'L');

        $content = $this->bindTemplate('siswa_form.html', [
            '{{FORM_TITLE}}' => 'Registrasi Siswa Baru',
            '{{FORM_SUBTITLE}}' => 'Lengkapi identitas siswa beserta kelas penempatannya.',
            '{{FORM_ACTION}}' => 'index.php?entity=siswa&action=store',
            '{{SUBMIT_LABEL}}' => 'Simpan Siswa',
            '{{ID_SISWA}}' => '',
            '{{NIS}}' => $this->escape($oldInput['nis'] ?? ''),
            '{{NAMA_SISWA}}' => $this->escape($oldInput['nama_siswa'] ?? ''),
            '{{GENDER_L_SELECTED}}' => $selectedGender === 'L' ? 'selected' : '',
            '{{GENDER_P_SELECTED}}' => $selectedGender === 'P' ? 'selected' : '',
            '{{TANGGAL_LAHIR}}' => $this->escape($oldInput['tanggal_lahir'] ?? ''),
            '{{ALAMAT}}' => $this->escape($oldInput['alamat'] ?? ''),
            '{{KELAS_OPTIONS}}' => $this->buildSelectOptions(
                $kelasList,
                'id_kelas',
                'nama_kelas',
                $oldInput['id_kelas'] ?? null,
                static fn(array $k): string => $k['nama_kelas'] . ' (' . $k['ruangan'] . ')'
            ),
        ]);

        return $this->renderLayout('Tambah Siswa - SMA Nusantara', 'siswa', $content, $flash);
    }

    /**
     * Merender form edit siswa.
     *
     * @param array{type: string, message: string}|null $flash
     * @param array<string, mixed> $oldInput
     */
    public function renderEditForm(int $id, ?array $flash = null, array $oldInput = []): string
    {
        $siswa = $this->siswaModel->getById($id);
        if ($siswa === null) {
            return $this->renderList([
                'type' => 'error',
                'message' => 'Data siswa tidak ditemukan.',
            ]);
        }

        $kelasList = $this->kelasModel->getAll();
        $selectedGender = (string) ($oldInput['jenis_kelamin'] ?? $siswa['jenis_kelamin']);

        $content = $this->bindTemplate('siswa_form.html', [
            '{{FORM_TITLE}}' => 'Edit Data Siswa',
            '{{FORM_SUBTITLE}}' => 'Perbarui biodata dan kelas siswa.',
            '{{FORM_ACTION}}' => 'index.php?entity=siswa&action=update&id=' . $id,
            '{{SUBMIT_LABEL}}' => 'Perbarui Siswa',
            '{{ID_SISWA}}' => $this->escape((string) $id),
            '{{NIS}}' => $this->escape($oldInput['nis'] ?? $siswa['nis']),
            '{{NAMA_SISWA}}' => $this->escape($oldInput['nama_siswa'] ?? $siswa['nama_siswa']),
            '{{GENDER_L_SELECTED}}' => $selectedGender === 'L' ? 'selected' : '',
            '{{GENDER_P_SELECTED}}' => $selectedGender === 'P' ? 'selected' : '',
            '{{TANGGAL_LAHIR}}' => $this->escape($oldInput['tanggal_lahir'] ?? $siswa['tanggal_lahir']),
            '{{ALAMAT}}' => $this->escape($oldInput['alamat'] ?? $siswa['alamat']),
            '{{KELAS_OPTIONS}}' => $this->buildSelectOptions(
                $kelasList,
                'id_kelas',
                'nama_kelas',
                $oldInput['id_kelas'] ?? $siswa['id_kelas'],
                static fn(array $k): string => $k['nama_kelas'] . ' (' . $k['ruangan'] . ')'
            ),
        ]);

        return $this->renderLayout('Edit Siswa - SMA Nusantara', 'siswa', $content, $flash);
    }

    /**
     * Memvalidasi dan menyimpan siswa baru.
     *
     * @param array<string, mixed> $post
     * @return array{ok: bool, message: string}
     */
    public function handleStore(array $post): array
    {
        $nis = trim((string) ($post['nis'] ?? ''));
        $namaSiswa = trim((string) ($post['nama_siswa'] ?? ''));
        $jenisKelamin = trim((string) ($post['jenis_kelamin'] ?? ''));
        $tanggalLahir = trim((string) ($post['tanggal_lahir'] ?? ''));
        $alamat = trim((string) ($post['alamat'] ?? ''));
        $idKelas = (int) ($post['id_kelas'] ?? 0);

        if (
            $nis === ''
            || $namaSiswa === ''
            || !in_array($jenisKelamin, ['L', 'P'], true)
            || $tanggalLahir === ''
            || $alamat === ''
            || $idKelas <= 0
        ) {
            return ['ok' => false, 'message' => 'Seluruh data siswa termasuk kelas wajib diisi dengan benar.'];
        }

        if ($this->kelasModel->getById($idKelas) === null) {
            return ['ok' => false, 'message' => 'Kelas yang dipilih tidak valid.'];
        }

        $this->siswaModel->create($nis, $namaSiswa, $jenisKelamin, $tanggalLahir, $alamat, $idKelas);
        return ['ok' => true, 'message' => 'Data siswa berhasil ditambahkan.'];
    }

    /**
     * Memvalidasi dan memperbarui data siswa.
     *
     * @param array<string, mixed> $post
     * @return array{ok: bool, message: string}
     */
    public function handleUpdate(int $id, array $post): array
    {
        if ($this->siswaModel->getById($id) === null) {
            return ['ok' => false, 'message' => 'Data siswa tidak ditemukan.'];
        }

        $nis = trim((string) ($post['nis'] ?? ''));
        $namaSiswa = trim((string) ($post['nama_siswa'] ?? ''));
        $jenisKelamin = trim((string) ($post['jenis_kelamin'] ?? ''));
        $tanggalLahir = trim((string) ($post['tanggal_lahir'] ?? ''));
        $alamat = trim((string) ($post['alamat'] ?? ''));
        $idKelas = (int) ($post['id_kelas'] ?? 0);

        if (
            $nis === ''
            || $namaSiswa === ''
            || !in_array($jenisKelamin, ['L', 'P'], true)
            || $tanggalLahir === ''
            || $alamat === ''
            || $idKelas <= 0
        ) {
            return ['ok' => false, 'message' => 'Seluruh data siswa termasuk kelas wajib diisi dengan benar.'];
        }

        if ($this->kelasModel->getById($idKelas) === null) {
            return ['ok' => false, 'message' => 'Kelas yang dipilih tidak valid.'];
        }

        $this->siswaModel->update($id, $nis, $namaSiswa, $jenisKelamin, $tanggalLahir, $alamat, $idKelas);
        return ['ok' => true, 'message' => 'Data siswa berhasil diperbarui.'];
    }

    /**
     * Menghapus data siswa dengan penanganan relasi Foreign Key.
     *
     * @return array{ok: bool, message: string}
     */
    public function handleDelete(int $id): array
    {
        if ($id <= 0 || $this->siswaModel->getById($id) === null) {
            return ['ok' => false, 'message' => 'Data siswa tidak ditemukan.'];
        }

        try {
            $this->siswaModel->delete($id);
            return ['ok' => true, 'message' => 'Data siswa berhasil dihapus.'];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return [
                    'ok' => false,
                    'message' => 'Siswa tidak dapat dihapus karena masih memiliki catatan nilai akademik.',
                ];
            }
            return ['ok' => false, 'message' => 'Gagal menghapus data siswa: ' . $e->getMessage()];
        }
    }
}
