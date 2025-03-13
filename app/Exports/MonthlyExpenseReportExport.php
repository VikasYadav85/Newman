<?php
namespace App\Exports;
use App\user;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
 use PDF;
use Illuminate\Support\Facades\DB;
use Session;

class MonthlyExpenseReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
       
	protected $year;
	protected $todate1;
	protected $expense1;


	public $agent_name     = array();
	
	public function drawings()
    {
        $company_details = DB::table('tbl_company')
        ->select('tbl_company.company_logo')->where('tbl_company.id',Session::get('company_id'))->first();
            
        if(isset($company_details->company_logo)) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath('storage/app/'.$company_details->company_logo);
            $drawing->setHeight(100);
            $drawing->setCoordinates('A1');
           }else{
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath(public_path('elitesotlab.png'));
            $drawing->setHeight(100);
            $drawing->setCoordinates('A1');
           }

        return $drawing;
    }
	
	public function startCell(): string
    {
        return 'A6';

    }
	
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Set column width for columns 'A' to 'N'
                $event->sheet->getColumnDimension('A')->setWidth(15);
                $event->sheet->getColumnDimension('B')->setWidth(20);
                // ... continue setting width for other columns
    
                // Merge cells for header
                $event->sheet->mergeCells('A1:E5');
    
                // Apply style to header row (A6 to N6)
                $event->sheet->getStyle('A6:N6')->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'size' => 13,
                        'bold' => true,
                    ]
                ]);
    
                // You can also set styles for other cells or ranges as needed
                /*
                $event->sheet->getStyle('A11:K11')->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'size' => 13,
                        'bold' => true,
                        'color' => ['argb' => '#000000'],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'dff0d8'],
                    ]
                ]);
                */
            },
        ];
    }
    
	
    function __construct($year) {
    
        $this->year= $year;

		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
 
        $month =array();
 
			$get_data = DB::table('tbl_route_expenses as riheader')
			->select(
				DB::raw('YEAR(riheader.created_at) year, MONTHNAME(riheader.created_at) month'),
				DB::raw("(SUM(riheader.expense_amount)) as count"),
				'riheader.*',
				'route.route_name',
				'route.route_code',
				'expense.expense_code',
				'expense.expense_name',
				'warehouse.warehouse_code',
				'warehouse.warehouse_name',
				'salesman.salesman_name',
				'salesman.salesman_code',
				'currency.currency_notation'
			)
			->leftJoin('tbl_route as route', 'riheader.route_id', '=', 'route.id')
			->leftJoin('tbl_expense_type as expense', 'riheader.expense_type', '=', 'expense.id')
			->leftJoin('tbl_warehouse as warehouse', 'riheader.warehouse_id', '=', 'warehouse.id')
			->leftJoin('tbl_salesman as salesman', 'riheader.salesman_name', '=', 'salesman.id')
			->leftJoin('tbl_currency_type as currency', 'riheader.currency', '=', 'currency.id')
			->whereYear('riheader.created_at',  $this->year)
			->groupBy('expense_type')
			->get();

		$month = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
         
	    return view('export.report.mothly_expense_report_export',compact('get_data','month'));			    
     
	
 }
}
