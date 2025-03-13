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
class Orderreportexport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
	protected $report_with;
	protected $region;
	protected $subregion;
	protected $warehouse;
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
                   
                $event->sheet->getStyle('A6:K6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]  
				]); 
			  
	 }
        ];
    }
    function __construct($fromdate1,$todate1,$report_with1,$order_number1,$route1,$customer1) 
	{
          $this->report_with1 = $report_with1;
          $this->order_number1 = $order_number1;
          $this->route1 = $route1;
          $this->customer1 = $customer1;
          $this->fromdate1 = $fromdate1;
          $this->todate1 = $todate1; 
    } 
    /** 
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		if( $this->report_with1 ==1)
		{ 
			$final_data  = array();
			$agent_name  = array(); 
			$agent_id    = array(); 
			$final_total = 0;
				$query = DB::table("tbl_route_order_header as h")
				->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"), 'currency.currency_notation',
				'h.order_number', 'h.order_date', 'h.id as header_ids',
				'customer1.customer_code as cust_code',
				'customer1.customer_name', 'customer1.id', 'route.route_code',
				'route.route_name', 'route.id', 'h.created_at')
				->leftJoin('tbl_customer as customer1', 'h.customer_id', '=', 'customer1.id')
				->leftJoin('tbl_currency_type as currency', 'h.currency_id', '=', 'currency.id')
				->leftJoin('tbl_route as route', 'h.route_id', '=', 'route.id')
				->whereDate('h.created_at', '>=', $this->fromdate1)
				->whereDate('h.created_at', '<=', $this->todate1)
				->groupBy('h.id');

				if($this->route1  != ''){
					$query->WhereIn('h.route_id' ,explode(",",$this->route1  ));
				}

				if($this->order_number1  != ''){
					$query->WhereIn('h.id' ,explode(",",$this->order_number1));
				}

				if($this->customer1  != ''){
					$query->WhereIn('h.customer_id' ,explode(",",$this->customer1));
				}


					$get_sales_header_data = $query->get();
				
		  
	
   		}
	 elseif( $this->report_with1 ==2)
	 {
		 
		  $final_data  = array();
		  $agent_name  = array(); 
		  $agent_id    = array(); 
		  $final_total = 0;
		  $final_qtys = 0; 
		
		$query = DB::table("tbl_route_order_header as h")
		->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'currency.currency_notation',
		  'h.order_number','h.order_date','h.id as header_ids',
		  'customer1.customer_code as cust_code',
		  'customer1.customer_name','customer1.id','route.route_code',
		  'route.route_name','route.id','h.created_at','item.material_code','item.material_name','d.unite_price','unit.unit_notation','d.quantity') 
			->leftjoin('tbl_route_order_details as d', 'h.id','=','d.header_id')
		 ->leftJoin('tbl_customer as customer1', 'h.customer_id', '=', 'customer1.id')
		 ->leftjoin('tbl_material_master as item', 'd.material_id','=','item.id')
		 ->leftjoin('tbl_unit_of_measurement as unit', 'd.uom_id','=','unit.id')
		  ->leftJoin('tbl_currency_type as currency', 'h.currency_id', '=', 'currency.id')
		  ->leftJoin('tbl_route as route', 'h.route_id', '=', 'route.id')
		  ->whereDate('h.created_at', '>=', $this->fromdate1)
		  ->whereDate('h.created_at', '<=', $this->todate1)
		 ->groupBy('d.id');
		
		 if($this->route1  != ''){
			$query->WhereIn('h.route_id' ,explode(",",$this->route1  ));
		}

		if($this->order_number1  != ''){
			$query->WhereIn('h.id' ,explode(",",$this->order_number1));
		}

		if($this->customer1  != ''){
			$query->WhereIn('h.customer_id' ,explode(",",$this->customer1));
		}


			$get_sales_header_data = $query->get();
		
	
	}		  
				   
	$report_type=$this->report_with1;
		 
	 return view('export.report.order_report_export',compact('get_sales_header_data','report_type')); 
  }
	
 }
   