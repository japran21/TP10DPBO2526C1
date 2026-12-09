<?php

declare(strict_types=1);

/**
 * BaseViewModel menyediakan utilitas data binding template HTML murni
 * menggunakan file_get_contents(), str_replace(), dan sanitasi htmlspecialchars().
 */
abstract class BaseViewModel
{
    protected string $viewsDir;

    public function __construct(?string $viewsDir = null)
    {
        $this->viewsDir = $viewsDir ?? dirname(__DIR__) . DIRECTORY_SEPARATOR . 'Views';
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
     * Menghasilkan badge predikat berdasarkan nilai angka.
     */
    protected function formatPredikatBadge(int $nilai): string
    {
        if ($nilai >= 85) {
            return '<span class="badge badge-green">Sangat Baik</span>';
        }
        if ($nilai >= 75) {
            return '<span class="badge badge-indigo">Tuntas</span>';
        }
        return '<span class="badge badge-amber">Perlu Bimbingan</span>';
    }
}
