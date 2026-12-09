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
     * Merender halaman dashboard dengan statistik seluruh tabel dan nilai terbaru.
     *
     * @param array{type: string, message: string}|null $flash
     */
    public function renderIndex(?array $flash = null): string
    {
        $recentNilai = array_slice($this->nilaiModel->getAll(), 0, 5);
        $rowsHtml = '';

        if (empty($recentNilai)) {
            $rowsHtml = $this->renderEmptyRow(6, 'Belum ada data nilai siswa.');
        } else {
            foreach ($recentNilai as $item) {
                $angka = (int) $item['nilai_angka'];
                $rowsHtml .= '<tr>'
                    . '<td><strong>' . $this->escape($item['nama_siswa']) . '</strong></td>'
                    . '<td><span class="badge badge-indigo">' . $this->escape($item['nama_kelas']) . '</span></td>'
                    . '<td>' . $this->escape($item['mata_pelajaran']) . '</td>'
                    . '<td>' . $this->escape($item['nama_guru']) . '</td>'
                    . '<td>' . $this->escape($item['semester']) . '</td>'
                    . '<td class="text-right"><strong>' . $this->escape((string) $angka) . '</strong> '
                    . $this->formatPredikatBadge($angka) . '</td>'
                    . '</tr>' . "\n";
            }
        }

        $content = $this->bindTemplate('dashboard.html', [
            '{{TOTAL_GURU}}' => $this->escape((string) $this->guruModel->countAll()),
            '{{TOTAL_KELAS}}' => $this->escape((string) $this->kelasModel->countAll()),
            '{{TOTAL_SISWA}}' => $this->escape((string) $this->siswaModel->countAll()),
            '{{TOTAL_NILAI}}' => $this->escape((string) $this->nilaiModel->countAll()),
            '{{RATA_RATA_NILAI}}' => $this->escape((string) $this->nilaiModel->getRataRataNilai()),
            '{{RECENT_ROWS}}' => $rowsHtml,
        ]);

        return $this->renderLayout('Dashboard - SMA Nusantara', 'dashboard', $content, $flash);
    }
}
