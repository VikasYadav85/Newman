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

class ExpensesBySalesmanReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
 
	protected $customer_type;
	protected $distribution_type;
	protected $customer;
	protected $fromdate;
	protected $todate;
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
            AfterSheet::class=> function(AfterSheet $event) {
                $event-> sheet->mergeCells('A1:E5');
                   
                $event->sheet->getStyle('A6:H6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]  
				]); 
				
				
			/* 	$event->sheet->getStyle('A11:K11')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        'color' => ['argb' => '#000000'],
                    ],
					'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'dff0d8',
                         ],           
                    ]
				 
				    
				]); */
				 
            
	 }
        ];
    }
	//$request->fromdate1,$request->todate1,$request->report_with1,$request->region1,$request->subregion1,$request->route1
    function __construct($fromdate1,$todate1,$warehouse1,$salesman1) {
           // dd($todate1);  
          $this->warehouse1 = $warehouse1;
		  $this->salesman1 = $salesman1;
          
          $this->fromdate1 = $fromdate1;
          $this->todate1 = $todate1; 
    } 
    /** 
    * @return \Illuminate\Support\Collection
    */
     public function view(): View
    { 
		    $agent_id  = array();
		  $final_total1 = 0;
		  $final_total2 = 0;
		  $final_total3 = 0; 
		  $final_data  = array();
			   
		//   $get_data= DB::select("
		//   SELECT  h.*,tbl_expense_type.expense_name
		  
		//   FROM `tbl_route_expenses` as h
		//   LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		//  where h.salesman_name in (".$this->salesman1.") AND h.warehouse_id in (".$this->warehouse1.")
		//   ") ;
        $get_data = DB::table('tbl_route_expenses')->select('tbl_route_expenses.*', 'tbl_expense_type.expense_name')
    ->leftJoin('tbl_expense_type', 'tbl_route_expenses.expense_type', '=', 'tbl_expense_type.id')
    ->whereDate('tbl_route_expenses.created_at', '>=',  $this->fromdate1)
    ->whereDate('tbl_route_expenses.created_at', '<=',  $this->todate1)
    ->whereIn('tbl_route_expenses.salesman_name', explode(',', $this->salesman1))
    ->whereIn('tbl_route_expenses.warehouse_id', explode(',', $this->warehouse1))
    ->get();
 
		//   $get_total1= DB::select("
		//   SELECT  h.*,tbl_expense_type.expense_name
		  
		//   FROM `tbl_route_expenses` as h
		//   LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		//   where h.expense_type = '8' AND h.salesman_name in (".$this->salesman1.") AND h.warehouse_id in (".$this->warehouse1.")
		 
		//   ") ;
        $get_total1 = DB::table('tbl_route_expenses')->select('tbl_route_expenses.*', 'tbl_expense_type.expense_name')
    ->leftJoin('tbl_expense_type', 'tbl_route_expenses.expense_type', '=', 'tbl_expense_type.id')
    ->where('tbl_route_expenses.expense_type', '=', 8)
    ->whereIn('tbl_route_expenses.salesman_name', explode(',', $this->salesman1))
    ->whereIn('tbl_route_expenses.warehouse_id', explode(',', $this->warehouse1))
    ->get();
		//   $get_total2= DB::select("
		//   SELECT  h.*,tbl_expense_type.expense_name
		  
		//   FROM `tbl_route_expenses` as h
		//   LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		//   where h.expense_type = '11' AND h.salesman_name in (".$this->salesman1.") AND h.warehouse_id in (".$this->warehouse1.")
		 
		//   ") ;
        $get_total2 = DB::table('tbl_route_expenses')->select('tbl_route_expenses.*', 'tbl_expense_type.expense_name')
    ->leftJoin('tbl_expense_type', 'tbl_route_expenses.expense_type', '=', 'tbl_expense_type.id')
    ->where('tbl_route_expenses.expense_type', '=', 11)
    ->whereIn('tbl_route_expenses.salesman_name', explode(',', $this->salesman1))
    ->whereIn('tbl_route_expenses.warehouse_id', explode(',', $this->warehouse1))
    ->get();

		//   $get_total3= DB::select("
		//   SELECT  h.*,tbl_expense_type.expense_name   
		  
		//   FROM `tbl_route_expenses` as h
		//   LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		//   where h.expense_type != '11' AND h.expense_type != '8'
		//   AND h.salesman_name in (".$this->salesman1.") AND h.warehouse_id in (".$this->warehouse1.")
		 
		//   ") ;
        $get_total3 = DB::table('tbl_route_expenses')->select('tbl_route_expenses.*', 'tbl_expense_type.expense_name')
    ->leftJoin('tbl_expense_type', 'tbl_route_expenses.expense_type', '=', 'tbl_expense_type.id')
    ->whereNotIn('tbl_route_expenses.expense_type', [8, 11])
    ->whereIn('tbl_route_expenses.salesman_name', explode(',', $this->salesman1))
    ->whereIn('tbl_route_expenses.warehouse_id', explode(',', $this->warehouse1))
    ->get();
		   //dd($get_data);
		  foreach($get_total1 as $key => $route) {
				  $final_total1  += $route->expense_amount;
				  }
				  foreach($get_total2 as $key => $route) {
				  $final_total2  += $route->expense_amount;
				  }
				  foreach($get_total3 as $key => $route) {
				  $final_total3  += $route->expense_amount;
				  }
		   
		     
	 return view('export.report.expenses_by_salesman_report_exprt',compact('get_data','get_total1','get_total2','get_total3','final_total2','final_total3','final_total1'));     
  }
	
 }
   