<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseViewModel.php';

/**
 * ViewModel untuk mengelola tampilan dan aksi CRUD entitas Guru.
 */
class GuruViewModel extends BaseViewModel
{
    private GuruModel $guruModel;

    public function __construct(GuruModel $guruModel, ?string $viewsDir = null)
    {
        parent::__construct($viewsDir);
        $this->guruModel = $guruModel;
    }

    /**
     * Merender halaman daftar guru.
     *
     * @param array{type: string, message: string}|null $flash
     */
    public function renderList(?array $flash = null): string
    {
        $items = $this->guruModel->getAll();
        $rowsHtml = '';

        if (empty($items)) {
            $rowsHtml = $this->renderEmptyRow(7, 'Belum ada data guru terdaftar.');
        } else {
            foreach ($items as $index => $row) {
                $id = (int) $row['id_guru'];
                $rowsHtml .= '<tr>'
                    . '<td>' . ($index + 1) . '</td>'
                    . '<td><code>' . $this->escape($row['nip']) . '</code></td>'
                    . '<td><strong>' . $this->escape($row['nama_guru']) . '</strong></td>'
                    . '<td><span class="badge badge-indigo">' . $this->escape($row['bidang_studi']) . '</span></td>'
                    . '<td>' . $this->escape($row['no_hp']) . '</td>'
                    . '<td><span class="badge badge-slate">' . $this->escape((string) $row['total_kelas_wali']) . ' Kelas</span></td>'
                    . '<td class="actions-cell">'
                    . '<a class="btn btn-sm btn-edit" href="index.php?entity=guru&action=edit&id=' . $id . '">Edit</a>'
                    . '<form method="POST" action="index.php?entity=guru&action=delete" class="inline-form" onsubmit="return confirm(\'Hapus data guru ini?\')">'
                    . '<input type="hidden" name="id" value="' . $id . '">'
                    . '<button type="submit" class="btn btn-sm btn-delete">Hapus</button>'
                    . '</form>'
                    . '</td>'
                    . '</tr>' . "\n";
            }
        }

        $content = $this->bindTemplate('guru_list.html', [
            '{{TABLE_ROWS}}' => $rowsHtml,
            '{{TOTAL_DATA}}' => $this->escape((string) count($items)),
        ]);

        return $this->renderLayout('Data Guru - SMA Nusantara', 'guru', $content, $flash);
    }

    /**
     * Merender form tambah guru.
     *
     * @param array{type: string, message: string}|null $flash
     * @param array<string, mixed> $oldInput
     */
    public function renderCreateForm(?array $flash = null, array $oldInput = []): string
    {
        $content = $this->bindTemplate('guru_form.html', [
            '{{FORM_TITLE}}' => 'Tambah Guru Baru',
            '{{FORM_SUBTITLE}}' => 'Lengkapi biodata guru dan bidang studi yang diampu.',
            '{{FORM_ACTION}}' => 'index.php?entity=guru&action=store',
            '{{SUBMIT_LABEL}}' => 'Simpan Guru',
            '{{ID_GURU}}' => '',
            '{{NIP}}' => $this->escape($oldInput['nip'] ?? ''),
            '{{NAMA_GURU}}' => $this->escape($oldInput['nama_guru'] ?? ''),
            '{{BIDANG_STUDI}}' => $this->escape($oldInput['bidang_studi'] ?? ''),
            '{{NO_HP}}' => $this->escape($oldInput['no_hp'] ?? ''),
        ]);

        return $this->renderLayout('Tambah Guru - SMA Nusantara', 'guru', $content, $flash);
    }

    /**
     * Merender form edit guru.
     *
     * @param array{type: string, message: string}|null $flash
     * @param array<string, mixed> $oldInput
     */
    public function renderEditForm(int $id, ?array $flash = null, array $oldInput = []): string
    {
        $guru = $this->guruModel->getById($id);
        if ($guru === null) {
            return $this->renderList([
                'type' => 'error',
                'message' => 'Data guru tidak ditemukan.',
            ]);
        }

        $content = $this->bindTemplate('guru_form.html', [
            '{{FORM_TITLE}}' => 'Edit Data Guru',
            '{{FORM_SUBTITLE}}' => 'Perbarui informasi biodata dan bidang studi guru.',
            '{{FORM_ACTION}}' => 'index.php?entity=guru&action=update&id=' . $id,
            '{{SUBMIT_LABEL}}' => 'Perbarui Guru',
            '{{ID_GURU}}' => $this->escape((string) $id),
            '{{NIP}}' => $this->escape($oldInput['nip'] ?? $guru['nip']),
            '{{NAMA_GURU}}' => $this->escape($oldInput['nama_guru'] ?? $guru['nama_guru']),
            '{{BIDANG_STUDI}}' => $this->escape($oldInput['bidang_studi'] ?? $guru['bidang_studi']),
            '{{NO_HP}}' => $this->escape($oldInput['no_hp'] ?? $guru['no_hp']),
        ]);

        return $this->renderLayout('Edit Guru - SMA Nusantara', 'guru', $content, $flash);
    }

    /**
     * Memvalidasi dan menyimpan data guru baru.
     *
     * @param array<string, mixed> $post
     * @return array{ok: bool, message: string}
     */
    public function handleStore(array $post): array
    {
        $nip = trim((string) ($post['nip'] ?? ''));
        $namaGuru = trim((string) ($post['nama_guru'] ?? ''));
        $bidangStudi = trim((string) ($post['bidang_studi'] ?? ''));
        $noHp = trim((string) ($post['no_hp'] ?? ''));

        if ($nip === '' || $namaGuru === '' || $bidangStudi === '' || $noHp === '') {
            return ['ok' => false, 'message' => 'Seluruh field guru wajib diisi.'];
        }

        $this->guruModel->create($nip, $namaGuru, $bidangStudi, $noHp);
        return ['ok' => true, 'message' => 'Data guru berhasil ditambahkan.'];
    }

    /**
     * Memvalidasi dan memperbarui data guru.
     *
     * @param array<string, mixed> $post
     * @return array{ok: bool, message: string}
     */
    public function handleUpdate(int $id, array $post): array
    {
        if ($this->guruModel->getById($id) === null) {
            return ['ok' => false, 'message' => 'Data guru tidak ditemukan.'];
        }

        $nip = trim((string) ($post['nip'] ?? ''));
        $namaGuru = trim((string) ($post['nama_guru'] ?? ''));
        $bidangStudi = trim((string) ($post['bidang_studi'] ?? ''));
        $noHp = trim((string) ($post['no_hp'] ?? ''));

        if ($nip === '' || $namaGuru === '' || $bidangStudi === '' || $noHp === '') {
            return ['ok' => false, 'message' => 'Seluruh field guru wajib diisi.'];
        }

        $this->guruModel->update($id, $nip, $namaGuru, $bidangStudi, $noHp);
        return ['ok' => true, 'message' => 'Data guru berhasil diperbarui.'];
    }

    /**
     * Menghapus data guru dengan penanganan relasi Foreign Key.
     *
     * @return array{ok: bool, message: string}
     */
    public function handleDelete(int $id): array
    {
        if ($id <= 0 || $this->guruModel->getById($id) === null) {
            return ['ok' => false, 'message' => 'Data guru tidak ditemukan.'];
        }

        try {
            $this->guruModel->delete($id);
            return ['ok' => true, 'message' => 'Data guru berhasil dihapus.'];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return [
                    'ok' => false,
                    'message' => 'Guru tidak dapat dihapus karena masih terdaftar sebagai wali kelas atau pengampu nilai.',
                ];
            }
            return ['ok' => false, 'message' => 'Gagal menghapus data guru: ' . $e->getMessage()];
        }
    }
}
