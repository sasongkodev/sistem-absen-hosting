<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Http\Controllers;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use WahyuPuji\ThemeAdmin\Models\Attendance;
use WahyuPuji\ThemeAdmin\Models\LeaveRequest;
use WahyuPuji\ThemeAdmin\Services\AttendanceService;

class AdminReportController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function photo(Request $request, Attendance $attendance): StreamedResponse|Response
    {
        $type = $request->query('type', 'in');
        $path = $type === 'out' ? $attendance->clock_out_photo_path : $attendance->clock_in_photo_path;

        if (! is_string($path) || $path === '') {
            abort(404, 'Foto absensi tidak tersedia.');
        }

        $disk = (string) config('theme-admin.photo_disk', 'local');

        if (! Storage::disk($disk)->exists($path)) {
            abort(404, 'Berkas foto tidak ditemukan.');
        }

        return Storage::disk($disk)->response($path);
    }

    public function export(Request $request): StreamedResponse|Response
    {
        $type = (string) $request->query('type', 'daily');
        $format = strtolower((string) $request->query('format', 'csv'));
        $now = $this->attendanceService->now();

        $from = $this->parseDate($request->query('from'));
        $to = $this->parseDate($request->query('to'));

        if ($from && $to && $from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        [$title, $headers, $rows, $period] = $this->buildReportDataset($type, $now, $from, $to);
        $slug = sprintf('laporan-%s-%s', $type, $now->format('Ymd'));

        return match ($format) {
            'xlsx' => $this->downloadExcel($title, $headers, $rows, $period, $slug),
            'pdf' => $this->downloadPdf($title, $headers, $rows, $period, $slug),
            default => $this->downloadCsv($headers, $rows, $slug),
        };
    }

    private function parseDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', trim($value), $this->attendanceService->timezone())->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  list<string>  $headers
     * @param  list<list<string>>  $rows
     */
    private function downloadCsv(array $headers, array $rows, string $slug): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // Emit UTF-8 BOM so Indonesian characters open cleanly in Excel.
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $slug.'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @param  list<string>  $headers
     * @param  list<list<string>>  $rows
     */
    private function downloadExcel(string $title, array $headers, array $rows, string $period, string $slug): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(mb_substr($title, 0, 31));
        $spreadsheet->getProperties()
            ->setCreator((string) config('app.name', 'Absensi'))
            ->setTitle($title);

        $lastColumn = Coordinate::stringFromColumnIndex(count($headers));

        $sheet->setCellValue('A1', $title);
        $sheet->mergeCells("A1:{$lastColumn}1");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $sheet->setCellValue('A2', 'Periode: '.$period);
        $sheet->mergeCells("A2:{$lastColumn}2");
        $sheet->getStyle('A2')->getFont()->setItalic(true);

        $headerRow = 4;
        foreach ($headers as $index => $header) {
            $sheet->setCellValueExplicit(
                Coordinate::stringFromColumnIndex($index + 1).$headerRow,
                $header,
                DataType::TYPE_STRING
            );
        }

        $sheet->getStyle("A{$headerRow}:{$lastColumn}{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E293B']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $rowNumber = $headerRow + 1;
        foreach ($rows as $row) {
            foreach (array_values($row) as $index => $value) {
                $sheet->setCellValueExplicit(
                    Coordinate::stringFromColumnIndex($index + 1).$rowNumber,
                    (string) $value,
                    DataType::TYPE_STRING
                );
            }
            $rowNumber++;
        }

        if ($rows !== []) {
            $sheet->getStyle("A{$headerRow}:{$lastColumn}".($rowNumber - 1))
                ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet->setAutoFilter("A{$headerRow}:{$lastColumn}".($rowNumber - 1));
        }

        foreach (range(1, count($headers)) as $index) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($index))->setAutoSize(true);
        }
        $sheet->freezePane('A'.($headerRow + 1));

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer): void {
            $writer->save('php://output');
        }, $slug.'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * @param  list<string>  $headers
     * @param  list<list<string>>  $rows
     */
    private function downloadPdf(string $title, array $headers, array $rows, string $period, string $slug): Response
    {
        $pdf = Pdf::loadView('theme-admin::reports.pdf', [
            'title' => $title,
            'period' => $period,
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => $this->attendanceService->now()->translatedFormat('d F Y H:i').' WIB',
        ])->setPaper('a4', 'landscape');

        return $pdf->download($slug.'.pdf');
    }

    /**
     * @return array{0: string, 1: list<string>, 2: list<list<string>>, 3: string}
     */
    private function buildReportDataset(string $type, Carbon $now, ?Carbon $from, ?Carbon $to): array
    {
        if ($type === 'employees') {
            $employees = User::query()
                ->with('division')
                ->where('role', 'karyawan')
                ->orderBy('name')
                ->get();

            return [
                'Data Karyawan',
                ['NIK', 'Nama', 'Email', 'Divisi', 'Jabatan', 'Status', 'Bergabung', 'Sisa Cuti'],
                $employees->map(fn (User $user): array => [
                    $user->nik ?? '-',
                    $user->name,
                    $user->email,
                    $user->division?->name ?? '-',
                    $user->job_title ?? '-',
                    $user->status === 'nonaktif' ? 'Nonaktif' : 'Aktif',
                    $user->joined_at?->translatedFormat('d F Y') ?? '-',
                    (string) (int) $user->leave_balance,
                ])->all(),
                'Seluruh karyawan ('.$employees->count().' orang)',
            ];
        }

        if ($type === 'leave') {
            $from ??= $now->copy()->startOfMonth();
            $to ??= $now->copy()->endOfMonth();

            $items = LeaveRequest::query()
                ->with('user.division')
                ->whereBetween('start_date', [$from->toDateString(), $to->toDateString()])
                ->orderByDesc('created_at')
                ->get();

            return [
                'Laporan Cuti dan Izin',
                ['Kode', 'Nama', 'Divisi', 'Jenis', 'Mulai', 'Selesai', 'Hari', 'Status', 'Alasan'],
                $items->map(fn (LeaveRequest $item): array => [
                    $item->request_code,
                    $item->user?->name ?? '-',
                    $item->user?->division?->name ?? '-',
                    strtoupper($item->type),
                    $item->start_date->toDateString(),
                    $item->end_date->toDateString(),
                    (string) $item->days,
                    $item->status,
                    $item->reason,
                ])->all(),
                $this->periodLabel($from, $to),
            ];
        }

        $query = Attendance::query()
            ->with(['user.division', 'shift'])
            ->orderByDesc('work_date');

        $title = 'Rekap Absensi Keseluruhan';

        if ($type === 'daily') {
            $title = 'Rekap Absensi Harian';
            $from = $to = $now->copy()->startOfDay();
            $query->whereDate('work_date', $now->toDateString());
        } elseif ($type === 'monthly') {
            $title = 'Rekap Absensi Bulanan';
            $from = $now->copy()->startOfMonth();
            $to = $now->copy()->endOfMonth();
            $query->whereBetween('work_date', [$from->toDateString(), $to->toDateString()]);
        } elseif ($type === 'late') {
            $title = 'Laporan Keterlambatan';
            $from ??= $now->copy()->startOfMonth();
            $to ??= $now->copy()->endOfMonth();
            $query->where('status', 'terlambat')
                ->whereBetween('work_date', [$from->toDateString(), $to->toDateString()]);
        } elseif ($from && $to) {
            $title = 'Rekap Absensi Periode';
            $query->whereBetween('work_date', [$from->toDateString(), $to->toDateString()]);
        }

        $period = $from && $to ? $this->periodLabel($from, $to) : 'Seluruh periode';

        return [
            $title,
            ['Tanggal', 'NIK', 'Nama', 'Divisi', 'Shift', 'Jam Masuk', 'Jam Keluar', 'Status', 'Jarak Masuk', 'Lembur', 'Foto Masuk', 'Foto Keluar'],
            $query->get()->map(fn (Attendance $item): array => [
                $item->work_date instanceof Carbon ? $item->work_date->toDateString() : (string) $item->work_date,
                $item->user?->nik ?? '-',
                $item->user?->name ?? '-',
                $item->user?->division?->name ?? '-',
                $item->shift?->name ?? '-',
                $this->attendanceService->formatTime($item->clock_in_at) ?? '-',
                $this->attendanceService->formatTime($item->clock_out_at) ?? '-',
                $item->status,
                $item->clock_in_distance_m !== null ? $item->clock_in_distance_m.' m' : '-',
                $this->attendanceService->formatOvertime((int) $item->overtime_minutes),
                $item->clock_in_photo_path !== null ? 'Tersedia' : '-',
                $item->clock_out_photo_path !== null ? 'Tersedia' : '-',
            ])->all(),
            $period,
        ];
    }

    private function periodLabel(Carbon $from, Carbon $to): string
    {
        return $from->toDateString() === $to->toDateString()
            ? $from->translatedFormat('d F Y')
            : $from->translatedFormat('d F Y').' s.d. '.$to->translatedFormat('d F Y');
    }
}
