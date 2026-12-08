<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;
use DateTimeImmutable;

class SalesReport extends BaseController
{
    public function index()
    {
        $report = $this->getReportPeriod();
        if ($report instanceof RedirectResponse) {
            return $report;
        }

        $orders = $this->getOrders($report['start'], $report['end']);
        $summary = $this->getSummary($report['start'], $report['end']);

        return view('admin/sales_report', [
            'period' => $report['period'],
            'date' => $report['date'],
            'periodLabel' => $report['periodLabel'],
            'startDate' => $report['start'],
            'endDate' => $report['end']->modify('-1 day'),
            'orderCount' => (int) ($summary['order_count'] ?? 0),
            'revenue' => (float) ($summary['revenue'] ?? 0),
            'orders' => $orders,
        ]);
    }

    public function download()
    {
        $report = $this->getReportPeriod();
        if ($report instanceof RedirectResponse) {
            return $report;
        }

        $orders = $this->getOrders($report['start'], $report['end']);
        $summary = $this->getSummary($report['start'], $report['end']);
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new \RuntimeException('Tidak dapat menyiapkan file laporan penjualan.');
        }

        fwrite($stream, "\xEF\xBB\xBF");
        fputcsv($stream, ['Laporan Penjualan', $report['periodLabel']], ',', '"', '');
        fputcsv($stream, ['Periode', $report['start']->format('d/m/Y'), $report['end']->modify('-1 day')->format('d/m/Y')], ',', '"', '');
        fputcsv($stream, [], ',', '"', '');
        fputcsv($stream, ['Tanggal', 'Invoice', 'Customer', 'Email', 'Status', 'Total (Rp)'], ',', '"', '');

        foreach ($orders as $order) {
            fputcsv($stream, [
                date('d/m/Y H:i', strtotime($order['created_at'])),
                $this->safeCsvText((string) $order['invoice']),
                $this->safeCsvText((string) $order['customer_name']),
                $this->safeCsvText((string) $order['email']),
                $this->safeCsvText((string) $order['status']),
                $order['total'],
            ], ',', '"', '');
        }

        fputcsv($stream, [], ',', '"', '');
        fputcsv($stream, ['Jumlah pesanan', (int) ($summary['order_count'] ?? 0)], ',', '"', '');
        fputcsv($stream, ['Total omzet (Rp)', (float) ($summary['revenue'] ?? 0)], ',', '"', '');
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        if ($csv === false) {
            throw new \RuntimeException('Tidak dapat membaca file laporan penjualan.');
        }

        $filename = sprintf(
            'laporan-penjualan-%s-%s-sampai-%s.csv',
            $report['period'],
            $report['start']->format('Y-m-d'),
            $report['end']->modify('-1 day')->format('Y-m-d')
        );

        return $this->response->download($filename, $csv, true);
    }

    private function getReportPeriod(): array|RedirectResponse
    {
        $period = (string) ($this->request->getGet('period') ?? 'weekly');
        if (!in_array($period, ['weekly', 'monthly'], true)) {
            return redirect()->to(base_url('admin/reports/sales'))->with('error', 'Periode laporan tidak valid.');
        }

        $dateValue = (string) ($this->request->getGet('date') ?? date('Y-m-d'));
        $selectedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateValue);
        $dateErrors = DateTimeImmutable::getLastErrors();
        if (
            $selectedDate === false
            || $selectedDate->format('Y-m-d') !== $dateValue
            || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
        ) {
            return redirect()->to(base_url('admin/reports/sales'))->with('error', 'Tanggal laporan tidak valid.');
        }

        if ($period === 'weekly') {
            $start = $selectedDate->modify('monday this week');
            $end = $start->modify('+1 week');
            $periodLabel = 'Mingguan';
        } else {
            $start = $selectedDate->modify('first day of this month');
            $end = $start->modify('+1 month');
            $periodLabel = 'Bulanan';
        }

        return [
            'period' => $period,
            'date' => $selectedDate->format('Y-m-d'),
            'periodLabel' => $periodLabel,
            'start' => $start,
            'end' => $end,
        ];
    }

    private function getSummary(DateTimeImmutable $start, DateTimeImmutable $end): array
    {
        return db_connect()->table('orders')
            ->selectCount('id', 'order_count')
            ->selectSum('total', 'revenue')
            ->where('created_at >=', $start->format('Y-m-d 00:00:00'))
            ->where('created_at <', $end->format('Y-m-d 00:00:00'))
            ->where('status !=', 'cancelled')
            ->get()
            ->getRowArray();
    }

    private function getOrders(DateTimeImmutable $start, DateTimeImmutable $end): array
    {
        return db_connect()->table('orders o')
            ->select('o.*, u.name AS customer_name, u.email')
            ->join('users u', 'u.id = o.user_id')
            ->where('o.created_at >=', $start->format('Y-m-d 00:00:00'))
            ->where('o.created_at <', $end->format('Y-m-d 00:00:00'))
            ->where('o.status !=', 'cancelled')
            ->orderBy('o.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    private function safeCsvText(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'" . $value : $value;
    }
}
