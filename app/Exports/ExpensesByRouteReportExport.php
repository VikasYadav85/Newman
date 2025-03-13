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

class ExpensesByRouteReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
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
    function __construct($fromdate1,$todate1,$warehouse1,$route1) {
          // dd($todate1);  
          $this->warehouse1 = $warehouse1;
		  $this->route1 = $route1; 
          
          $this->fromdate1 = $fromdate1;
          $this->todate1 = $todate1; 
    } 
    /** 
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    { 
		    $agent_id  = array();
		  $final_total = 0;
		  $final_total_air = 0;
		  $final_total_etc = 0;
		  
		  $final_data  = array();
			   
		  $get_data= DB::select("
		  SELECT  h.*,tbl_expense_type.expense_name
		  
		  FROM `tbl_route_expenses` as h
		  LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		 where h.route_id in (".$this->route1.") AND h.warehouse_id in (".$this->warehouse1.")
		  ") ;
		  $get_data_car= DB::select("
		  SELECT  h.*,tbl_expense_type.expense_name
		  
		  FROM `tbl_route_expenses` as h
		  LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		  where h.expense_type = '8' AND h.route_id in (".$this->route1.") AND h.warehouse_id in (".$this->warehouse1.")
		 
		  ") ;
		  $get_data_air= DB::select("
		  SELECT  h.*,tbl_expense_type.expense_name
		  
		  FROM `tbl_route_expenses` as h
		  LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		  where h.expense_type = '11' AND h.route_id in (".$this->route1.") AND h.warehouse_id in (".$this->warehouse1.")
		 
		  ") ;
		  $get_data_etc= DB::select("
		  SELECT  h.*,tbl_expense_type.expense_name   
		  
		  FROM `tbl_route_expenses` as h
		  LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		  where h.expense_type != '11' AND h.expense_type != '8'
		  AND h.route_id in (".$this->route1.") AND h.warehouse_id in (".$this->warehouse1.")
		 
		  ") ;
		  foreach($get_data_car as $key => $route) {
				  $final_total  += $route->expense_amount;
				  }
				  foreach($get_data_air as $key => $route) {
				  $final_total_air  += $route->expense_amount;
				  }
				  foreach($get_data_etc as $key => $route) {
				  $final_total_etc  += $route->expense_amount;
				  }
		   
		     
	 return view('export.report.expenses_by_route_report_exprt',compact('get_data','get_data_car','get_data_air','get_data_etc','final_total_air','final_total_etc','final_total'));     
  }
	
 }
   