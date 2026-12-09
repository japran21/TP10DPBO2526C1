<?php

declare(strict_types=1);

/**
 * BaseViewModel menyediakan utilitas data binding template HTML murni
 * menggunakan file_get_contents(), str_replace(), dan sanitasi htmlspecialchars().
 */
abstract class BaseViewModel
{
    protected string $viewsDir;

    /** @var array{guru: string, kelas: string, siswa: string, nilai: string, rata_rata: string} */
    protected array $sidebarStats = [
        'guru' => '0',
        'kelas' => '0',
        'siswa' => '0',
        'nilai' => '0',
        'rata_rata' => '0',
    ];

    public function __construct(?string $viewsDir = null)
    {
        $this->viewsDir = $viewsDir ?? dirname(__DIR__) . DIRECTORY_SEPARATOR . 'Views';
    }

    /**
     * Mengatur ringkasan statistik untuk panel kanan di seluruh halaman.
     *
     * @param array<string, mixed> $stats
     */
    public function setSidebarStats(array $stats): void
    {
        $this->sidebarStats = [
            'guru' => (string) ($stats['guru'] ?? '0'),
            'kelas' => (string) ($stats['kelas'] ?? '0'),
            'siswa' => (string) ($stats['siswa'] ?? '0'),
            'nilai' => (string) ($stats['nilai'] ?? '0'),
            'rata_rata' => (string) ($stats['rata_rata'] ?? '0'),
        ];
    }

    /**
     * Sanitasi string agar aman dari XSS saat dirender ke HTML.
     */
    protected function escape(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Membaca file template .html murni dan melakukan binding placeholder {{KEY}}.
     *
     * @param array<string, string> $bindings
     */
    protected function bindTemplate(string $templateName, array $bindings): string
    {
        $path = $this->viewsDir . DIRECTORY_SEPARATOR . $templateName;
        if (!is_file($path)) {
            throw new RuntimeException('Template view tidak ditemukan: ' . $templateName);
        }

        $html = file_get_contents($path);
        if ($html === false) {
            throw new RuntimeException('Gagal membaca template view: ' . $templateName);
        }

        return str_replace(array_keys($bindings), array_values($bindings), $html);
    }

    /**
     * Membungkus konten view ke dalam layout utama (Views/layout.html).
     *
     * @param array{type: string, message: string}|null $flash
     */
    protected function renderLayout(
        string $pageTitle,
        string $activeNav,
        string $contentHtml,
        ?array $flash = null
    ): string {
        $flashHtml = '';
        if ($flash !== null && !empty($flash['message'])) {
            $typeClass = ($flash['type'] ?? 'success') === 'error' ? 'alert-error' : 'alert-success';
            $flashHtml = '<div class="alert ' . $typeClass . '">' . $this->escape($flash['message']) . '</div>';
        }

        return $this->bindTemplate('layout.html', [
            '{{PAGE_TITLE}}' => $this->escape($pageTitle),
            '{{NAV_DASHBOARD_ACTIVE}}' => $activeNav === 'dashboard' ? 'active' : '',
            '{{NAV_NILAI_ACTIVE}}' => $activeNav === 'nilai' ? 'active' : '',
            '{{NAV_SISWA_ACTIVE}}' => $activeNav === 'siswa' ? 'active' : '',
            '{{NAV_KELAS_ACTIVE}}' => $activeNav === 'kelas' ? 'active' : '',
            '{{NAV_GURU_ACTIVE}}' => $activeNav === 'guru' ? 'active' : '',
            '{{CURRENT_DATE}}' => $this->escape(date('d F Y, l')),
            '{{SIDEBAR_TOTAL_GURU}}' => $this->escape($this->sidebarStats['guru']),
            '{{SIDEBAR_TOTAL_KELAS}}' => $this->escape($this->sidebarStats['kelas']),
            '{{SIDEBAR_TOTAL_SISWA}}' => $this->escape($this->sidebarStats['siswa']),
            '{{SIDEBAR_TOTAL_NILAI}}' => $this->escape($this->sidebarStats['nilai']),
            '{{SIDEBAR_RATA_RATA}}' => $this->escape($this->sidebarStats['rata_rata']),
            '{{FLASH_MESSAGE}}' => $flashHtml,
            '{{CONTENT}}' => $contentHtml,
        ]);
    }

    /**
     * Menyusun opsi <option> HTML untuk elemen <select> secara aman.
     *
     * @param array<int, array<string, mixed>> $items
     * @param callable(array<string, mixed>): string|null $labelFormatter
     */
    protected function buildSelectOptions(
        array $items,
        string $valueKey,
        string $labelKey,
        int|string|null $selectedValue = null,
        ?callable $labelFormatter = null
    ): string {
        $options = '';
        foreach ($items as $item) {
            $val = (string) $item[$valueKey];
            $label = $labelFormatter !== null ? $labelFormatter($item) : (string) $item[$labelKey];
            $isSelected = ($selectedValue !== null && (string) $selectedValue === $val) ? ' selected' : '';
            $options .= '<option value="' . $this->escape($val) . '"' . $isSelected . '>'
                . $this->escape($label)
                . '</option>' . "\n";
        }
        return $options;
    }

    /**
     * Menghasilkan baris kosong ketika tabel belum memiliki data.
     */
    protected function renderEmptyRow(int $colspan, string $message): string
    {
        return '<tr><td colspan="' . $colspan . '" class="empty-state">' . $this->escape($message) . '</td></tr>';
    }

    /**
     * Mengambil inisial 1-2 huruf dari nama untuk avatar ringkas.
     */
    protected function getInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            if ($part !== '') {
                $initials .= strtoupper(substr($part, 0, 1));
            }
        }
        return $initials !== '' ? $initials : 'S';
    }

    /**
     * Menghasilkan badge predikat bergaya status dot pill berdasarkan nilai angka.
     */
    protected function formatPredikatBadge(int $nilai): string
    {
        if ($nilai >= 85) {
            return '<span class="status-pill status-done"><span class="status-dot"></span>Sangat Baik</span>';
        }
        if ($nilai >= 75) {
            return '<span class="status-pill status-good"><span class="status-dot"></span>Tuntas</span>';
        }
        return '<span class="status-pill status-pending"><span class="status-dot"></span>Bimbingan</span>';
    }
}
