<?php

namespace App\Exports;

use App\Models\ShopOrder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use Carbon\Carbon;

class OrdersExport implements WithMultipleSheets
{
    protected $fromDate;
    protected $toDate;
    protected $status;

    public function __construct($fromDate, $toDate, $status = '')
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->status = $status;
    }

    public function sheets(): array
    {
        return [
            'Tóm Tắt' => new SummarySheet($this->fromDate, $this->toDate, $this->status),
            'Chi Tiết Đơn Hàng' => new OrdersDetailSheet($this->fromDate, $this->toDate, $this->status),
        ];
    }
}

// Sheet 1: Tóm tắt KPI
class SummarySheet implements FromCollection, WithTitle, WithStyles, WithEvents, WithColumnWidths
{
    protected $fromDate;
    protected $toDate;
    protected $status;
    protected $summaryData;

    public function __construct($fromDate, $toDate, $status = '')
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->status = $status;
        $this->summaryData = $this->calculateSummary();
    }

    public function title(): string
    {
        return 'Tóm Tắt';
    }

    public function collection()
    {
        $collection = collect([
            ['Chỉ Số', 'Giá Trị', 'So Sánh', 'Ghi Chú'],
            ['Tổng Đơn Hàng', $this->summaryData['ordersCount'], '', ''],
            ['Doanh Thu', $this->summaryData['revenue'], '', ''],
            ['Doanh Thu Hôm Nay', $this->summaryData['todayRevenue'], $this->summaryData['todayVsYesterday'] . '%', 'So với hôm qua'],
            ['Doanh Thu Tháng Này', $this->summaryData['thisMonthRevenue'], $this->summaryData['monthVsLastMonth'] . '%', 'So với tháng trước'],
            ['Doanh Thu Năm Này', $this->summaryData['thisYearRevenue'], $this->summaryData['yearVsLastYear'] . '%', 'So với năm trước'],
            ['', '', '', ''],
            ['Phân Bố Trạng Thái', '', '', ''],
        ]);

        // Thêm dữ liệu trạng thái cho chart (dòng 10+ sau shift)
        $statusLabels = ['Pending', 'Paid', 'Failed', 'Confirmed', 'Shipped', 'Delivered', 'Completed'];
        $statusCountsArray = [
            $this->summaryData['statusCounts']['ordersPending'],
            $this->summaryData['statusCounts']['ordersPaid'],
            $this->summaryData['statusCounts']['ordersFailed'],
            $this->summaryData['statusCounts']['ordersConfirmed'],
            $this->summaryData['statusCounts']['ordersShipped'],
            $this->summaryData['statusCounts']['ordersDelivered'],
            $this->summaryData['statusCounts']['ordersCompleted']
        ];
        
        foreach ($statusLabels as $index => $label) {
            $collection->push(['', $label, $statusCountsArray[$index], '']);
        }

        return $collection;
    }

    protected function calculateSummary()
    {
        $startDate = Carbon::parse($this->fromDate)->startOfDay();
        $endDate = Carbon::parse($this->toDate)->endOfDay();

        $query = ShopOrder::whereBetween('created_at', [$startDate, $endDate]);
        if ($this->status && $this->status !== '') {
            $query->where('status', $this->status);
        }
        $ordersCount = $query->count();

        $revenueQuery = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereBetween('created_at', [$startDate, $endDate]);
        if ($this->status && in_array($this->status, ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])) {
            $revenueQuery->where('status', $this->status);
        }
        $revenue = $revenueQuery->sum('total_amount');

        // Các so sánh
        $todayRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereDate('created_at', Carbon::today())->sum('total_amount');
        $yesterdayRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereDate('created_at', Carbon::yesterday())->sum('total_amount');
        $todayVsYesterday = $yesterdayRevenue > 0 ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 2) : 0;

        $thisMonthRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->sum('total_amount');
        $lastMonthRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)->whereYear('created_at', Carbon::now()->subMonth()->year)->sum('total_amount');
        $monthVsLastMonth = $lastMonthRevenue > 0 ? round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 2) : 0;

        $thisYearRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereYear('created_at', Carbon::now()->year)->sum('total_amount');
        $lastYearRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereYear('created_at', Carbon::now()->subYear()->year)->sum('total_amount');
        $yearVsLastYear = $lastYearRevenue > 0 ? round((($thisYearRevenue - $lastYearRevenue) / $lastYearRevenue) * 100, 2) : 0;

        // Đếm trạng thái
        $statuses = ['pending', 'paid', 'failed', 'confirmed', 'shipped', 'delivered', 'completed'];
        $statusCounts = [];
        foreach ($statuses as $st) {
            $statusCounts['orders' . ucfirst($st)] = ShopOrder::where('status', $st)
                ->whereBetween('created_at', [$startDate, $endDate])->count();
        }

        return compact('ordersCount', 'revenue', 'todayRevenue', 'todayVsYesterday', 
                       'thisMonthRevenue', 'monthVsLastMonth', 'thisYearRevenue', 'yearVsLastYear', 'statusCounts');
    }

    public function styles(Worksheet $sheet)
    {
        // Chỉ style header cơ bản (sẽ expand ở events)
        $sheet->getStyle('A1:D1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F46E5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheetName = $sheet->getTitle();

                // Insert 1 row cho title (data shift xuống row2+)
                $sheet->insertNewRowBefore(1, 1);
                $sheet->setCellValue('A1', 'BÁO CÁO ĐƠN HÀNG');
                $sheet->mergeCells('A1:D1');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '1F2937']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);

                // Headers bây giờ ở row2, data từ row3 (kpi row3-8, phan bo row9, statuses row10-16)
                // Style headers (row2)
                $sheet->getStyle('A2:D2')->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);
                // KPI rows (row3-8)
                $kpiRows = range(3, 8);
                foreach ($kpiRows as $row) {
                    $sheet->getStyle("A$row:B$row")->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    ]);
                    $sheet->getStyle("C$row:D$row")->applyFromArray([
                        'font' => ['italic' => true, 'color' => ['rgb' => '6B7280']],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    ]);
                }
                // Status rows (row10-16)
                $statusRows = range(10, 16);
                foreach ($statusRows as $row) {
                    $sheet->getStyle("A$row:D$row")->applyFromArray([
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    ]);
                }

                // Conditional cho so sánh (C4:C8, sau shift)
                $conditionalGreen = new Conditional();
                $conditionalGreen->setConditionType(Conditional::CONDITION_CELLIS);
                $conditionalGreen->setOperatorType(Conditional::OPERATOR_GREATERTHAN);
                $conditionalGreen->addCondition('0');
                $conditionalGreen->getStyle()->getFont()->getColor()->setRGB('22C55E');
                $sheet->getStyle('C4:C8')->setConditionalStyles([$conditionalGreen]);

                $conditionalRed = new Conditional();
                $conditionalRed->setConditionType(Conditional::CONDITION_CELLIS);
                $conditionalRed->setOperatorType(Conditional::OPERATOR_LESSTHAN);
                $conditionalRed->addCondition('0');
                $conditionalRed->getStyle()->getFont()->getColor()->setRGB('EF4444');
                $sheet->getStyle('C4:C8')->setConditionalStyles(array_merge(
                    $sheet->getStyle('C4:C8')->getConditionalStyles() ?? [], 
                    [$conditionalRed]
                ));

                // Footer
                $lastRow = $sheet->getHighestRow();
                $sheet->setCellValue('A' . ($lastRow + 2), 'Tạo lúc: ' . Carbon::now()->format('d/m/Y H:i'));
                $sheet->getStyle('A' . ($lastRow + 2) . ':D' . ($lastRow + 2))->applyFromArray([
                    'font' => ['italic' => true, 'size' => 10],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                ]);

                // Tạo và thêm chart (sau shift, labels B10:B16? Wait: phan bo row9, statuses row10-16)
                $labels = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $sheetName . '!$B$10:$B$16', null, 7)];
                $values = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, $sheetName . '!$C$10:$C$16', null, 7)];

                $dataSeries = new DataSeries(
                    DataSeries::TYPE_PIECHART,
                    DataSeries::GROUPING_STANDARD,
                    range(0, count($values) - 1),
                    $labels,
                    [],
                    $values
                );

                $plotArea = new PlotArea(null, [$dataSeries]);
                $legend = new Legend();
                $chart = new Chart(
                    'PhânBốTrạngThái',
                    new Title('Phân Bố Đơn Hàng Theo Trạng Thái'),
                    $legend,
                    $plotArea
                );
                $chart->setTopLeftPosition('F3');
                $chart->setBottomRightPosition('K16');
                $sheet->addChart($chart);
            },
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 25,
            'C' => 15,
            'D' => 20,
        ];
    }
}

// Sheet 2: Chi tiết đơn hàng
class OrdersDetailSheet implements FromCollection, WithTitle, WithHeadings, WithMapping, WithStyles, WithEvents, WithColumnWidths, WithColumnFormatting
{
    protected $fromDate;
    protected $toDate;
    protected $status;

    public function __construct($fromDate, $toDate, $status = '')
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->status = $status;
    }

    public function title(): string
    {
        return 'Chi Tiết Đơn Hàng';
    }

    public function headings(): array
    {
        return [
            'STT',
            'Mã Đơn',
            'Khách Hàng',
            'Số Sản Phẩm',
            'Tổng Tiền (VNĐ)',
            'Trạng Thái',
            'Ngày Đặt',
            'Ghi Chú',
        ];
    }

    public function map($order): array
    {
        // ✅ Fix: Concat first_name + last_name, với check null
        $user = $order->customer?->user;
        $customerName = ($user && $user->first_name && $user->last_name) 
            ? trim($user->first_name . ' ' . $user->last_name) 
            : ($user?->first_name ?? $user?->last_name ?? 'N/A');
        
        $itemsCount = $order->items_count ?? ($order->relationLoaded('items') ? $order->items->count() : 0);
        
        return [
            $order->id,
            $order->order_code,
            $customerName,
            $itemsCount,
            $order->total_amount, // Number cho SUM
            ucfirst($order->status),
            $order->created_at->format('d/m/Y H:i'),
            '',
        ];
    }

    public function collection()
    {
        $startDate = Carbon::parse($this->fromDate)->startOfDay();
        $endDate = Carbon::parse($this->toDate)->endOfDay();

        // ✅ Đảm bảo load đầy đủ: customer -> user, và items
        $query = ShopOrder::with(['customer.user', 'items'])
            ->whereBetween('created_at', [$startDate, $endDate]);
        if ($this->status && $this->status !== '') {
            $query->where('status', $this->status);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function styles(Worksheet $sheet)
    {
        // Chỉ style header (expand ở events)
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F46E5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Insert 1 row cho title (headings shift xuống row2, data row3+)
                $sheet->insertNewRowBefore(1, 1);
                $sheet->setCellValue('A1', 'Chi Tiết Đơn Hàng Từ ' . Carbon::parse($this->fromDate)->format('d/m/Y') . ' Đến ' . Carbon::parse($this->toDate)->format('d/m/Y'));
                $sheet->mergeCells('A1:H1');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);

                // Headers bây giờ row2
                $sheet->getStyle('A2:H2')->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);

                $lastRow = $sheet->getHighestRow();
                // Borders cho data (row3+)
                $sheet->getStyle("A3:H$lastRow")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);

                // Conditional cho trạng thái (F3:F$lastRow, exact match "Completed")
                $conditional = new Conditional();
                $conditional->setConditionType(Conditional::CONDITION_CELLIS); // ✅ Fix: Không dùng CONDITION_TEXTSTRING
                $conditional->setOperatorType(Conditional::OPERATOR_EQUAL);
                $conditional->addCondition('Completed');
                $conditional->getStyle()->getFont()->getColor()->setRGB('22C55E');
                $sheet->getStyle('F3:F' . $lastRow)->setConditionalStyles([$conditional]);

                // Tổng cộng (sau data, sum từ E3)
                $totalRow = $lastRow + 2;
                $sheet->setCellValue('D' . $totalRow, 'TỔNG CỘNG');
                $sheet->setCellValue('E' . $totalRow, '=SUM(E3:E' . $lastRow . ')');
                $sheet->getStyle('D' . $totalRow . ':E' . $totalRow)->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);

                // Auto-fit columns
                foreach (range('A', 'H') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
            },
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 15,
            'C' => 25,
            'D' => 12,
            'E' => 18,
            'F' => 15,
            'G' => 18,
            'H' => 20,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => '#,##0', // Format số tiền tự động (thêm " VNĐ" nếu cần ở events)
        ];
    }
}