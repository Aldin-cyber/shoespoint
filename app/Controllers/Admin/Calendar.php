<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CalendarEventModel;
use DateTimeImmutable;

class Calendar extends BaseController
{
    public function index()
    {
        $month = (string) ($this->request->getGet('month') ?? date('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            return redirect()->to('/admin/calendar')->with('error', 'Bulan kalender tidak valid.');
        }

        $firstDay = DateTimeImmutable::createFromFormat('!Y-m-d', $month . '-01');
        if (!$firstDay || $firstDay->format('Y-m') !== $month) {
            return redirect()->to('/admin/calendar')->with('error', 'Bulan kalender tidak valid.');
        }

        $nextMonth = $firstDay->modify('first day of next month');
        $events = (new CalendarEventModel())
            ->where('start_at >=', $firstDay->format('Y-m-d 00:00:00'))
            ->where('start_at <', $nextMonth->format('Y-m-d 00:00:00'))
            ->orderBy('start_at', 'ASC')
            ->findAll();

        $eventsByDay = [];
        foreach ($events as $event) {
            $day = date('j', strtotime($event['start_at']));
            $eventsByDay[$day][] = $event;
        }

        $days = array_fill(0, (int) $firstDay->format('N') - 1, null);
        for ($day = 1; $day <= (int) $firstDay->format('t'); $day++) {
            $days[] = $day;
        }
        while (count($days) % 7 !== 0) {
            $days[] = null;
        }

        $monthNames = session()->get('language') === 'en'
            ? ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
            : ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return view('admin/calendar', [
            'events' => $events,
            'eventsByDay' => $eventsByDay,
            'days' => $days,
            'month' => $month,
            'monthTitle' => $monthNames[(int) $firstDay->format('n') - 1] . ' ' . $firstDay->format('Y'),
            'previousMonth' => $firstDay->modify('-1 month')->format('Y-m'),
            'nextMonth' => $nextMonth->format('Y-m'),
            'weekdays' => session()->get('language') === 'en'
                ? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
                : ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        ]);
    }

    public function create()
    {
        $data = $this->validatedEventData();
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }

        $data['created_by'] = (int) session()->get('user_id');
        if (!(new CalendarEventModel())->insert($data)) {
            throw new \RuntimeException('Jadwal tidak dapat disimpan.');
        }

        return redirect()->to('/admin/calendar?month=' . substr($data['start_at'], 0, 7))
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function update(int $eventId)
    {
        $model = new CalendarEventModel();
        if (!$model->find($eventId)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = $this->validatedEventData();
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }

        if (!$model->update($eventId, $data)) {
            throw new \RuntimeException('Jadwal tidak dapat diperbarui.');
        }

        return redirect()->to('/admin/calendar?month=' . substr($data['start_at'], 0, 7))
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function delete(int $eventId)
    {
        $model = new CalendarEventModel();
        if (!$model->find($eventId)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (!$model->delete($eventId)) {
            throw new \RuntimeException('Jadwal tidak dapat dihapus.');
        }

        return redirect()->back()->with('success', 'Jadwal berhasil dihapus.');
    }

    private function validatedEventData(): array|\CodeIgniter\HTTP\RedirectResponse
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[150]',
            'description' => 'permit_empty|max_length[2000]',
            'start_at' => 'required',
            'end_at' => 'permit_empty',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('calendar_errors', $this->validator->getErrors());
        }

        $startAt = $this->parseDate((string) $this->request->getPost('start_at'));
        $endValue = trim((string) $this->request->getPost('end_at'));
        $endAt = $endValue === '' ? null : $this->parseDate($endValue);
        if (!$startAt || ($endValue !== '' && !$endAt) || ($endAt && $endAt < $startAt)) {
            return redirect()->back()->withInput()->with('error', 'Tanggal dan waktu jadwal tidak valid.');
        }

        return [
            'title' => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
            'start_at' => $startAt->format('Y-m-d H:i:s'),
            'end_at' => $endAt ? $endAt->format('Y-m-d H:i:s') : null,
        ];
    }

    private function parseDate(string $value): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
        $errors = DateTimeImmutable::getLastErrors();
        if (!$date || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return null;
        }

        return $date;
    }
}
