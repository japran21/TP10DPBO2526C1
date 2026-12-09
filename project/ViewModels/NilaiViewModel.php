<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseViewModel.php';

/**
 * ViewModel untuk mengelola tampilan dan aksi CRUD entitas Nilai Akademik.
 */
class NilaiViewModel extends BaseViewModel
{
    private NilaiModel $nilaiModel;
    private SiswaModel $siswaModel;
    private GuruModel $guruModel;

    public function __construct(
        NilaiModel $nilaiModel,
        SiswaModel $siswaModel,
        GuruModel $guruModel,
        ?string $viewsDir = null
    ) {
        parent::__construct($viewsDir);
        $this->nilaiModel = $nilaiModel;
        $this->siswaModel = $siswaModel;
        $this->guruModel = $guruModel;
    }

    /**
     * Merender halaman daftar nilai siswa.
     *
     * @param array{type: string, message: string}|null $flash
     */
    public function renderList(?array $flash = null): string
    {
        $items = $this->nilaiModel->getAll();
        $rowsHtml = '';

        if (empty($items)) {
            $rowsHtml = $this->renderEmptyRow(9, 'Belum ada data nilai siswa.');
        } else {
            foreach ($items as $index => $row) {
                $id = (int) $row['id_nilai'];
                $angka = (int) $row['nilai_angka'];

                $rowsHtml .= '<tr>'
                    . '<td>' . ($index + 1) . '</td>'
                    . '<td><strong>' . $this->escape($row['nama_siswa']) . '</strong><br><small class="muted-text">NIS: ' . $this->escape($row['nis']) . '</small></td>'
                    . '<td><span class="badge badge-indigo">' . $this->escape($row['nama_kelas']) . '</span></td>'
                    . '<td>' . $this->escape($row['mata_pelajaran']) . '</td>'
                    . '<td>' . $this->escape($row['nama_guru']) . '</td>'
                    . '<td>' . $this->escape($row['semester']) . '</td>'
                    . '<td class="text-right"><strong>' . $this->escape((string) $angka) . '</strong> ' . $this->formatPredikatBadge($angka) . '</td>'
                    . '<td>' . $this->escape($row['keterangan'] ?: '-') . '</td>'
                    . '<td class="actions-cell">'
                    . '<a class="btn btn-sm btn-edit" href="index.php?entity=nilai&action=edit&id=' . $id . '">Edit</a>'
                    . '<form method="POST" action="index.php?entity=nilai&action=delete" class="inline-form" onsubmit="return confirm(\'Hapus data nilai ini?\')">'
                    . '<input type="hidden" name="id" value="' . $id . '">'
                    . '<button type="submit" class="btn btn-sm btn-delete">Hapus</button>'
                    . '</form>'
                    . '</td>'
                    . '</tr>' . "\n";
            }
        }

        $content = $this->bindTemplate('nilai_list.html', [
            '{{TABLE_ROWS}}' => $rowsHtml,
            '{{TOTAL_DATA}}' => $this->escape((string) count($items)),
            '{{RATA_RATA_NILAI}}' => $this->escape((string) $this->nilaiModel->getRataRataNilai()),
        ]);

        return $this->renderLayout('Data Nilai - SMA Nusantara', 'nilai', $content, $flash);
    }

    /**
     * Merender form tambah nilai.
     *
     * @param array{type: string, message: string}|null $flash
     * @param array<string, mixed> $oldInput
     */
    public function renderCreateForm(?array $flash = null, array $oldInput = []): string
    {
        $siswaList = $this->siswaModel->getAll();
        $guruList = $this->guruModel->getAll();
        $selectedSemester = (string) ($oldInput['semester'] ?? 'Ganjil');

        $content = $this->bindTemplate('nilai_form.html', [
            '{{FORM_TITLE}}' => 'Input Nilai Akademik',
            '{{FORM_SUBTITLE}}' => 'Pilih siswa, guru pengampu, mata pelajaran, semester, dan nilai akhir.',
            '{{FORM_ACTION}}' => 'index.php?entity=nilai&action=store',
            '{{SUBMIT_LABEL}}' => 'Simpan Nilai',
            '{{ID_NILAI}}' => '',
            '{{SISWA_OPTIONS}}' => $this->buildSelectOptions(
                $siswaList,
                'id_siswa',
                'nama_siswa',
                $oldInput['id_siswa'] ?? null,
                static fn(array $s): string => $s['nama_siswa'] . ' — ' . $s['nama_kelas'] . ' (' . $s['nis'] . ')'
            ),
            '{{GURU_OPTIONS}}' => $this->buildSelectOptions(
                $guruList,
                'id_guru',
                'nama_guru',
                $oldInput['id_guru'] ?? null,
                static fn(array $g): string => $g['nama_guru'] . ' — ' . $g['bidang_studi']
            ),
            '{{MATA_PELAJARAN}}' => $this->escape($oldInput['mata_pelajaran'] ?? ''),
            '{{SEMESTER_GANJIL_SELECTED}}' => $selectedSemester === 'Ganjil' ? 'selected' : '',
            '{{SEMESTER_GENAP_SELECTED}}' => $selectedSemester === 'Genap' ? 'selected' : '',
            '{{NILAI_ANGKA}}' => $this->escape((string) ($oldInput['nilai_angka'] ?? '85')),
            '{{KETERANGAN}}' => $this->escape($oldInput['keterangan'] ?? ''),
        ]);

        return $this->renderLayout('Tambah Nilai - SMA Nusantara', 'nilai', $content, $flash);
    }

    /**
     * Merender form edit nilai.
     *
     * @param array{type: string, message: string}|null $flash
     * @param array<string, mixed> $oldInput
     */
    public function renderEditForm(int $id, ?array $flash = null, array $oldInput = []): string
    {
        $nilai = $this->nilaiModel->getById($id);
        if ($nilai === null) {
            return $this->renderList([
                'type' => 'error',
                'message' => 'Data nilai tidak ditemukan.',
            ]);
        }

        $siswaList = $this->siswaModel->getAll();
        $guruList = $this->guruModel->getAll();
        $selectedSemester = (string) ($oldInput['semester'] ?? $nilai['semester']);

        $content = $this->bindTemplate('nilai_form.html', [
            '{{FORM_TITLE}}' => 'Edit Nilai Akademik',
            '{{FORM_SUBTITLE}}' => 'Perbarui nilai mata pelajaran dan keterangan evaluasi siswa.',
            '{{FORM_ACTION}}' => 'index.php?entity=nilai&action=update&id=' . $id,
            '{{SUBMIT_LABEL}}' => 'Perbarui Nilai',
            '{{ID_NILAI}}' => $this->escape((string) $id),
            '{{SISWA_OPTIONS}}' => $this->buildSelectOptions(
                $siswaList,
                'id_siswa',
                'nama_siswa',
                $oldInput['id_siswa'] ?? $nilai['id_siswa'],
                static fn(array $s): string => $s['nama_siswa'] . ' — ' . $s['nama_kelas'] . ' (' . $s['nis'] . ')'
            ),
            '{{GURU_OPTIONS}}' => $this->buildSelectOptions(
                $guruList,
                'id_guru',
                'nama_guru',
                $oldInput['id_guru'] ?? $nilai['id_guru'],
                static fn(array $g): string => $g['nama_guru'] . ' — ' . $g['bidang_studi']
            ),
            '{{MATA_PELAJARAN}}' => $this->escape($oldInput['mata_pelajaran'] ?? $nilai['mata_pelajaran']),
            '{{SEMESTER_GANJIL_SELECTED}}' => $selectedSemester === 'Ganjil' ? 'selected' : '',
            '{{SEMESTER_GENAP_SELECTED}}' => $selectedSemester === 'Genap' ? 'selected' : '',
            '{{NILAI_ANGKA}}' => $this->escape((string) ($oldInput['nilai_angka'] ?? $nilai['nilai_angka'])),
            '{{KETERANGAN}}' => $this->escape($oldInput['keterangan'] ?? ($nilai['keterangan'] ?? '')),
        ]);

        return $this->renderLayout('Edit Nilai - SMA Nusantara', 'nilai', $content, $flash);
    }

    /**
     * Memvalidasi dan menyimpan data nilai baru.
     *
     * @param array<string, mixed> $post
     * @return array{ok: bool, message: string}
     */
    public function handleStore(array $post): array
    {
        $idSiswa = (int) ($post['id_siswa'] ?? 0);
        $idGuru = (int) ($post['id_guru'] ?? 0);
        $mataPelajaran = trim((string) ($post['mata_pelajaran'] ?? ''));
        $semester = trim((string) ($post['semester'] ?? ''));
        $nilaiAngka = (int) ($post['nilai_angka'] ?? -1);
        $keterangan = trim((string) ($post['keterangan'] ?? ''));

        if (
            $idSiswa <= 0
            || $idGuru <= 0
            || $mataPelajaran === ''
            || !in_array($semester, ['Ganjil', 'Genap'], true)
            || $nilaiAngka < 0
            || $nilaiAngka > 100
        ) {
            return ['ok' => false, 'message' => 'Seluruh field nilai wajib diisi dengan rentang angka 0-100.'];
        }

        if ($this->siswaModel->getById($idSiswa) === null || $this->guruModel->getById($idGuru) === null) {
            return ['ok' => false, 'message' => 'Siswa atau guru yang dipilih tidak valid.'];
        }

        $this->nilaiModel->create($idSiswa, $idGuru, $mataPelajaran, $semester, $nilaiAngka, $keterangan);
        return ['ok' => true, 'message' => 'Data nilai berhasil ditambahkan.'];
    }

    /**
     * Memvalidasi dan memperbarui data nilai.
     *
     * @param array<string, mixed> $post
     * @return array{ok: bool, message: string}
     */
    public function handleUpdate(int $id, array $post): array
    {
        if ($this->nilaiModel->getById($id) === null) {
            return ['ok' => false, 'message' => 'Data nilai tidak ditemukan.'];
        }

        $idSiswa = (int) ($post['id_siswa'] ?? 0);
        $idGuru = (int) ($post['id_guru'] ?? 0);
        $mataPelajaran = trim((string) ($post['mata_pelajaran'] ?? ''));
        $semester = trim((string) ($post['semester'] ?? ''));
        $nilaiAngka = (int) ($post['nilai_angka'] ?? -1);
        $keterangan = trim((string) ($post['keterangan'] ?? ''));

        if (
            $idSiswa <= 0
            || $idGuru <= 0
            || $mataPelajaran === ''
            || !in_array($semester, ['Ganjil', 'Genap'], true)
            || $nilaiAngka < 0
            || $nilaiAngka > 100
        ) {
            return ['ok' => false, 'message' => 'Seluruh field nilai wajib diisi dengan rentang angka 0-100.'];
        }

        if ($this->siswaModel->getById($idSiswa) === null || $this->guruModel->getById($idGuru) === null) {
            return ['ok' => false, 'message' => 'Siswa atau guru yang dipilih tidak valid.'];
        }

        $this->nilaiModel->update($id, $idSiswa, $idGuru, $mataPelajaran, $semester, $nilaiAngka, $keterangan);
        return ['ok' => true, 'message' => 'Data nilai berhasil diperbarui.'];
    }

    /**
     * Menghapus data nilai.
     *
     * @return array{ok: bool, message: string}
     */
    public function handleDelete(int $id): array
    {
        if ($id <= 0 || $this->nilaiModel->getById($id) === null) {
            return ['ok' => false, 'message' => 'Data nilai tidak ditemukan.'];
        }

        $this->nilaiModel->delete($id);
        return ['ok' => true, 'message' => 'Data nilai berhasil dihapus.'];
    }
}
