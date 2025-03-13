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
class RouteSalesByValueReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $fromdate1;
	protected $todate1;
	protected $region1;
	protected $sub_region1;
	// protected $distributor1;
	protected $route1;
	protected $warehouse1;
	protected $sales_type1;
	protected $customer1;
	 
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
                $event-> sheet->mergeCells('A1:C5');
                   
                $event->sheet->getStyle('A6:D6')->applyFromArray ([
				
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
	
    function __construct($fromdate,$todate,$region,$sub_region,$route,$warehouse,$sales_type,$customer) {
          
          $this->fromdate  = $fromdate ;
		   $this->todate  = $todate ;
          $this->region  = $region ;
         $this->sub_region  = $sub_region ;
        //  $this->distributor  = $distributor ;
         $this->route  = $route ;
         $this->warehouse  = $warehouse ;
         $this->sales_type  = $sales_type ;
         $this->customer   = $customer  ;
		//dd($this->customer);   
    }
	 
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		   
			$agent_name     = array(); 
			$order_number = array();
			$material = array();
			$customers = array();
			$total = array();
			$id = array();
			$agent_id = array();
			$total_return=array(); 
			$total_sales=array(); 
			$customer_data=$this->customer;
			$from=$this->fromdate;
			$to=$this->todate;
			$routes =$this->route;
			 $get_return_sales_material_wise='';
			
			if($this->sales_type)
			{  

					$get_value=DB::table("tbl_route_invoice_details as d")
					->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'item.material_code as mat_code','item.material_name','item.id','currency.currency_notation','h.route_id','customer1.id as cust_id') 
					->leftjoin('tbl_route_invoice_header as h', 'd.header_id','=','h.id')
					->leftjoin('tbl_material_master as item', 'd.material_code','=','item.id')
					->leftjoin('tbl_customer as customer1', 'h.customer_name','=','customer1.id')
					->leftjoin('tbl_currency_type as currency', 'h.currency_id','=','currency.id')
					//->whereIn('h.customer_name',$this->customer)
					->where('h.is_counter','=','0')
					->where('h.reverse_flag','=','0')
					->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$from,$to])
					->groupBy('item.id');				
	
					if($this->region != ''){
						$get_value->WhereIn('h.region_id' ,explode(",",$this->region ));
					}
					if($this->sub_region != ''){
						$get_value->WhereIn('h.subregion_id' ,explode(",",$this->sub_region ));
					}
					
					if($this->route != ''){
						$get_value->WhereIn('h.route_id' ,explode(",",$this->route ));
					}
					
					if($this->customer != ''){
						$get_value->WhereIn('h.customer_name' ,explode(",",$this->customer));

					} 
					
				   $get_sales_material_wise =$get_value->get();  
				   //dd($get_sales_material_wise); 
			  }
		  
	 
	  return view('export.report.route_transaction_sales_by_value_report_export',compact('get_sales_material_wise','order_number','material','customers','total','total_return','agent_id','order_number','order_number','order_number','get_return_sales_material_wise','from','to','total_sales','customer_data','routes'));
				 
  }
	
 }
