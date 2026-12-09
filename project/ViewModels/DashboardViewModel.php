<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseViewModel.php';

/**
 * ViewModel untuk halaman ringkasan (Dashboard) SMA Nusantara.
 */
class DashboardViewModel extends BaseViewModel
{
    private GuruModel $guruModel;
    private KelasModel $kelasModel;
    private SiswaModel $siswaModel;
    private NilaiModel $nilaiModel;

    public function __construct(
        GuruModel $guruModel,
        KelasModel $kelasModel,
        SiswaModel $siswaModel,
        NilaiModel $nilaiModel,
        ?string $viewsDir = null
    ) {
        parent::__construct($viewsDir);
        $this->guruModel = $guruModel;
        $this->kelasModel = $kelasModel;
        $this->siswaModel = $siswaModel;
        $this->nilaiModel = $nilaiModel;
    }

    /**
     * Merender halaman dashboard dengan kartu kelas gradien dan tabel nilai terbaru.
     *
     * @param array{type: string, message: string}|null $flash
     */
    public function renderIndex(?array $flash = null): string
    {
        $totalGuru = $this->guruModel->countAll();
        $totalKelas = $this->kelasModel->countAll();
        $totalSiswa = $this->siswaModel->countAll();
        $totalNilai = $this->nilaiModel->countAll();
        $rataRata = $this->nilaiModel->getRataRataNilai();

        $this->setSidebarStats([
            'guru' => $totalGuru,
            'kelas' => $totalKelas,
            'siswa' => $totalSiswa,
            'nilai' => $totalNilai,
            'rata_rata' => $rataRata,
        ]);

        // Kartu 3 kelas teratas dengan gaya gradien seperti referensi
        $kelasList = array_slice($this->kelasModel->getAll(), 0, 3);
        $classCardsHtml = '';
        $gradients = ['class-card-blue', 'class-card-lavender', 'class-card-coral'];

        if (empty($kelasList)) {
            $classCardsHtml = '<div class="empty-card">Belum ada data kelas terdaftar.</div>';
        } else {
            foreach ($kelasList as $idx => $kelas) {
                $variant = $gradients[$idx % count($gradients)];
                $idKelas = (int) $kelas['id_kelas'];
                $totalSiswaKelas = (int) $kelas['total_siswa'];
                $classCardsHtml .= '<a class="class-card ' . $variant . '" href="index.php?entity=kelas&action=edit&id=' . $idKelas . '">'
                    . '<div class="class-card-title">' . $this->escape($kelas['nama_kelas']) . ' &mdash; Kelas ' . $this->escape($kelas['tingkat']) . '</div>'
                    . '<div class="avatar-stack">'
                    . '<span class="mini-avatar">S1</span>'
                    . '<span class="mini-avatar">S2</span>'
                    . '<span class="mini-avatar mini-count">+' . $this->escape((string) $totalSiswaKelas) . '</span>'
                    . '</div>'
                    . '<div class="class-card-meta">'
                    . '<span>&#127979; ' . $this->escape($kelas['ruangan']) . '</span>'
                    . '<span>&#128100; Wali: ' . $this->escape($kelas['nama_wali_kelas']) . '</span>'
                    . '</div>'
                    . '</a>' . "\n";
            }
        }

        // Tabel ringkasan nilai terbaru
        $recentNilai = array_slice($this->nilaiModel->getAll(), 0, 5);
        $rowsHtml = '';

        if (empty($recentNilai)) {
            $rowsHtml = $this->renderEmptyRow(6, 'Belum ada data nilai siswa.');
        } else {
            foreach ($recentNilai as $item) {
                $angka = (int) $item['nilai_angka'];
                $initials = $this->getInitials((string) $item['nama_siswa']);
                $rowsHtml .= '<tr>'
                    . '<td><span class="badge-class">' . $this->escape($item['nama_kelas']) . '</span></td>'
                    . '<td><div class="user-cell"><span class="table-avatar">' . $this->escape($initials) . '</span><strong>' . $this->escape($item['nama_siswa']) . '</strong></div></td>'
                    . '<td>' . $this->escape($item['mata_pelajaran']) . '</td>'
                    . '<td>' . $this->escape($item['nama_guru']) . '</td>'
                    . '<td><strong>' . $this->escape((string) $angka) . '</strong> (' . $this->escape($item['semester']) . ')</td>'
                    . '<td>' . $this->formatPredikatBadge($angka) . '</td>'
                    . '</tr>' . "\n";
            }
        }

        $content = $this->bindTemplate('dashboard.html', [
            '{{TOTAL_GURU}}' => $this->escape((string) $totalGuru),
            '{{TOTAL_KELAS}}' => $this->escape((string) $totalKelas),
            '{{TOTAL_SISWA}}' => $this->escape((string) $totalSiswa),
            '{{TOTAL_NILAI}}' => $this->escape((string) $totalNilai),
            '{{RATA_RATA_NILAI}}' => $this->escape((string) $rataRata),
            '{{CLASS_CARDS}}' => $classCardsHtml,
            '{{RECENT_ROWS}}' => $rowsHtml,
        ]);

        return $this->renderLayout('Dashboard - SMA Nusantara', 'dashboard', $content, $flash);
    }
}
