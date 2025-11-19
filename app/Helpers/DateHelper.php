<?php

if (!function_exists('formatDateIndonesian')) {
    /**
     * Format date to Indonesian format without requiring intl extension
     *
     * @param \Carbon\Carbon|string $date
     * @param string $format
     * @return string
     */
    function formatDateIndonesian($date, $format = 'd F Y')
    {
        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $days = [
            0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'
        ];

        $day = $date->format('d');
        $month = (int)$date->format('n');
        $year = $date->format('Y');
        $dayOfWeek = (int)$date->format('w');

        return str_replace(
            ['d', 'F', 'Y', 'l'],
            [$day, $months[$month], $year, $days[$dayOfWeek]],
            $format
        );
    }
}




