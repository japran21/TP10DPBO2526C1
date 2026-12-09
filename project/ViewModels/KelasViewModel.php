<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseViewModel.php';

/**
 * ViewModel untuk mengelola tampilan dan aksi CRUD entitas Kelas.
 */
class KelasViewModel extends BaseViewModel
{
    private KelasModel $kelasModel;
    private GuruModel $guruModel;

    public function __construct(KelasModel $kelasModel, GuruModel $guruModel, ?string $viewsDir = null)
    {
        parent::__construct($viewsDir);
        $this->kelasModel = $kelasModel;
        $this->guruModel = $guruModel;
    }

    /**
     * Merender halaman daftar kelas.
     *
     * @param array{type: string, message: string}|null $flash
     */
    public function renderList(?array $flash = null): string
    {
        $items = $this->kelasModel->getAll();
        $rowsHtml = '';

        if (empty($items)) {
            $rowsHtml = $this->renderEmptyRow(7, 'Belum ada data kelas terdaftar.');
        } else {
            foreach ($items as $index => $row) {
                $id = (int) $row['id_kelas'];
                $rowsHtml .= '<tr>'
                    . '<td>' . ($index + 1) . '</td>'
                    . '<td><strong>' . $this->escape($row['nama_kelas']) . '</strong></td>'
                    . '<td><span class="badge badge-indigo">Kelas ' . $this->escape($row['tingkat']) . '</span></td>'
                    . '<td>' . $this->escape($row['ruangan']) . '</td>'
                    . '<td>' . $this->escape($row['nama_wali_kelas']) . '</td>'
                    . '<td><span class="badge badge-slate">' . $this->escape((string) $row['total_siswa']) . ' Siswa</span></td>'
                    . '<td class="actions-cell">'
                    . '<a class="btn btn-sm btn-edit" href="index.php?entity=kelas&action=edit&id=' . $id . '">Edit</a>'
                    . '<form method="POST" action="index.php?entity=kelas&action=delete" class="inline-form" onsubmit="return confirm(\'Hapus kelas ini?\')">'
                    . '<input type="hidden" name="id" value="' . $id . '">'
                    . '<button type="submit" class="btn btn-sm btn-delete">Hapus</button>'
                    . '</form>'
                    . '</td>'
                    . '</tr>' . "\n";
            }
        }

        $content = $this->bindTemplate('kelas_list.html', [
            '{{TABLE_ROWS}}' => $rowsHtml,
            '{{TOTAL_DATA}}' => $this->escape((string) count($items)),
        ]);

        return $this->renderLayout('Data Kelas - SMA Nusantara', 'kelas', $content, $flash);
    }

    /**
     * Merender form tambah kelas.
     *
     * @param array{type: string, message: string}|null $flash
     * @param array<string, mixed> $oldInput
     */
    public function renderCreateForm(?array $flash = null, array $oldInput = []): string
    {
        $guruList = $this->guruModel->getAll();
        $selectedTingkat = (string) ($oldInput['tingkat'] ?? 'X');

        $content = $this->bindTemplate('kelas_form.html', [
            '{{FORM_TITLE}}' => 'Tambah Kelas Baru',
            '{{FORM_SUBTITLE}}' => 'Tentukan nama kelas, tingkat, ruangan, dan wali kelas.',
            '{{FORM_ACTION}}' => 'index.php?entity=kelas&action=store',
            '{{SUBMIT_LABEL}}' => 'Simpan Kelas',
            '{{ID_KELAS}}' => '',
            '{{NAMA_KELAS}}' => $this->escape($oldInput['nama_kelas'] ?? ''),
            '{{TINGKAT_X_SELECTED}}' => $selectedTingkat === 'X' ? 'selected' : '',
            '{{TINGKAT_XI_SELECTED}}' => $selectedTingkat === 'XI' ? 'selected' : '',
            '{{TINGKAT_XII_SELECTED}}' => $selectedTingkat === 'XII' ? 'selected' : '',
            '{{RUANGAN}}' => $this->escape($oldInput['ruangan'] ?? ''),
            '{{GURU_OPTIONS}}' => $this->buildSelectOptions(
                $guruList,
                'id_guru',
                'nama_guru',
                $oldInput['id_guru'] ?? null,
                static fn(array $g): string => $g['nama_guru'] . ' (' . $g['bidang_studi'] . ')'
            ),
        ]);

        return $this->renderLayout('Tambah Kelas - SMA Nusantara', 'kelas', $content, $flash);
    }

    /**
     * Merender form edit kelas.
     *
     * @param array{type: string, message: string}|null $flash
     * @param array<string, mixed> $oldInput
     */
    public function renderEditForm(int $id, ?array $flash = null, array $oldInput = []): string
    {
        $kelas = $this->kelasModel->getById($id);
        if ($kelas === null) {
            return $this->renderList([
                'type' => 'error',
                'message' => 'Data kelas tidak ditemukan.',
            ]);
        }

        $guruList = $this->guruModel->getAll();
        $selectedTingkat = (string) ($oldInput['tingkat'] ?? $kelas['tingkat']);

        $content = $this->bindTemplate('kelas_form.html', [
            '{{FORM_TITLE}}' => 'Edit Data Kelas',
            '{{FORM_SUBTITLE}}' => 'Perbarui informasi ruangan dan wali kelas.',
            '{{FORM_ACTION}}' => 'index.php?entity=kelas&action=update&id=' . $id,
            '{{SUBMIT_LABEL}}' => 'Perbarui Kelas',
            '{{ID_KELAS}}' => $this->escape((string) $id),
            '{{NAMA_KELAS}}' => $this->escape($oldInput['nama_kelas'] ?? $kelas['nama_kelas']),
            '{{TINGKAT_X_SELECTED}}' => $selectedTingkat === 'X' ? 'selected' : '',
            '{{TINGKAT_XI_SELECTED}}' => $selectedTingkat === 'XI' ? 'selected' : '',
            '{{TINGKAT_XII_SELECTED}}' => $selectedTingkat === 'XII' ? 'selected' : '',
            '{{RUANGAN}}' => $this->escape($oldInput['ruangan'] ?? $kelas['ruangan']),
            '{{GURU_OPTIONS}}' => $this->buildSelectOptions(
                $guruList,
                'id_guru',
                'nama_guru',
                $oldInput['id_guru'] ?? $kelas['id_guru'],
                static fn(array $g): string => $g['nama_guru'] . ' (' . $g['bidang_studi'] . ')'
            ),
        ]);

        return $this->renderLayout('Edit Kelas - SMA Nusantara', 'kelas', $content, $flash);
    }

    /**
     * Memvalidasi dan menyimpan kelas baru.
     *
     * @param array<string, mixed> $post
     * @return array{ok: bool, message: string}
     */
    public function handleStore(array $post): array
    {
        $namaKelas = trim((string) ($post['nama_kelas'] ?? ''));
        $tingkat = trim((string) ($post['tingkat'] ?? ''));
        $ruangan = trim((string) ($post['ruangan'] ?? ''));
        $idGuru = (int) ($post['id_guru'] ?? 0);

        if ($namaKelas === '' || !in_array($tingkat, ['X', 'XI', 'XII'], true) || $ruangan === '' || $idGuru <= 0) {
            return ['ok' => false, 'message' => 'Seluruh field kelas termasuk wali kelas wajib diisi.'];
        }

        if ($this->guruModel->getById($idGuru) === null) {
            return ['ok' => false, 'message' => 'Wali kelas yang dipilih tidak valid.'];
        }

        $this->kelasModel->create($namaKelas, $tingkat, $ruangan, $idGuru);
        return ['ok' => true, 'message' => 'Data kelas berhasil ditambahkan.'];
    }

    /**
     * Memvalidasi dan memperbarui data kelas.
     *
     * @param array<string, mixed> $post
     * @return array{ok: bool, message: string}
     */
    public function handleUpdate(int $id, array $post): array
    {
        if ($this->kelasModel->getById($id) === null) {
            return ['ok' => false, 'message' => 'Data kelas tidak ditemukan.'];
        }

        $namaKelas = trim((string) ($post['nama_kelas'] ?? ''));
        $tingkat = trim((string) ($post['tingkat'] ?? ''));
        $ruangan = trim((string) ($post['ruangan'] ?? ''));
        $idGuru = (int) ($post['id_guru'] ?? 0);

        if ($namaKelas === '' || !in_array($tingkat, ['X', 'XI', 'XII'], true) || $ruangan === '' || $idGuru <= 0) {
            return ['ok' => false, 'message' => 'Seluruh field kelas termasuk wali kelas wajib diisi.'];
        }

        if ($this->guruModel->getById($idGuru) === null) {
            return ['ok' => false, 'message' => 'Wali kelas yang dipilih tidak valid.'];
        }

        $this->kelasModel->update($id, $namaKelas, $tingkat, $ruangan, $idGuru);
        return ['ok' => true, 'message' => 'Data kelas berhasil diperbarui.'];
    }

    /**
     * Menghapus data kelas dengan penanganan relasi Foreign Key.
     *
     * @return array{ok: bool, message: string}
     */
    public function handleDelete(int $id): array
    {
        if ($id <= 0 || $this->kelasModel->getById($id) === null) {
            return ['ok' => false, 'message' => 'Data kelas tidak ditemukan.'];
        }

        try {
            $this->kelasModel->delete($id);
            return ['ok' => true, 'message' => 'Data kelas berhasil dihapus.'];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return [
                    'ok' => false,
                    'message' => 'Kelas tidak dapat dihapus karena masih memiliki siswa terdaftar.',
                ];
            }
            return ['ok' => false, 'message' => 'Gagal menghapus data kelas: ' . $e->getMessage()];
        }
    }
}
