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

class SubRegionPerformanceExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
{ 
	protected $year1;
	protected $month1;
	protected $region1;
	protected $subregion_id1;
	  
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
                $event-> sheet->mergeCells('A1:N5');
                   
                $event->sheet->getStyle('A6:N6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				]); 
				 
	 }
        ];
    }
	
    function __construct($year1,$month1,$region1,$subregion_id1) {
        $this->year = $year1;
        $this->month = $month1;
        $this->region = $region1;
        $this->subregion_id = $subregion_id1;
        
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		if ($this->month==0)
		{ 
		   
		   $get_datass = DB::table('tbl_company_invoice_details')
				
			   ->leftjoin('tbl_company_invoice_header as header','tbl_company_invoice_details.header_id','=','header.id')
			   ->leftjoin('tbl_warehouse','header.warehouse','=','tbl_warehouse.id')
			   ->leftjoin('tbl_sub_region','tbl_warehouse.sub_region','=','tbl_sub_region.id')
			   ->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_sub_region.sub_region_name as sub_region_name','tbl_sub_region.id as sub_region_id','header.warehouse as warehouse','tbl_company_invoice_details.id')
			   ->whereIn('tbl_sub_region.id',explode(",",$this->subregion_id))  
			   ->whereYear('tbl_company_invoice_details.created_at', '=', $this->year)
			   ->where('header.customer_type', '=', 1)
			   ->GROUPBY ('sub_region_name')
			   ->GROUPBY ('month_name'); 
		  //2nd Table Data
		  $get_datas = DB::table('tbl_invoice_verification_details')
				
			   ->leftjoin('tbl_invoice_verification_header as header','tbl_invoice_verification_details.header_id','=','header.id')
			   ->leftjoin('tbl_warehouse','header.warehouse_id','=','tbl_warehouse.id')
			   ->leftjoin('tbl_sub_region','tbl_warehouse.sub_region','=','tbl_sub_region.id')
			   ->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_sub_region.sub_region_name as sub_region_name','tbl_sub_region.id as sub_region_id','header.warehouse_id as warehouse','tbl_invoice_verification_details.id') 
			   ->whereIn('tbl_sub_region.id',explode(",",$this->subregion_id))  
			   ->whereYear('tbl_invoice_verification_details.created_at', '=', $this->year)
			   ->where('header.order_type', '=', 1)
			   ->GROUPBY ('month_name') 
			   ->GROUPBY ('sub_region_name')  
			   ->union($get_datass) 
			   ->get()->all();  
			   $get_data = $get_datas;
				   //dd($get_data); 
		 }
		 else
		 {
	 
		$get_datass = DB::table('tbl_company_invoice_details')
			
		   ->leftjoin('tbl_company_invoice_header as header','tbl_company_invoice_details.header_id','=','header.id')
		   ->leftjoin('tbl_warehouse','header.warehouse','=','tbl_warehouse.id')
		   ->leftjoin('tbl_sub_region','tbl_warehouse.sub_region','=','tbl_sub_region.id')
		   ->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_sub_region.sub_region_name as sub_region_name','tbl_sub_region.id as sub_region_id','header.warehouse as warehouse','tbl_company_invoice_details.id')
		   ->whereIn('tbl_sub_region.id',explode(",",$this->subregion_id))  
		   ->whereYear('tbl_company_invoice_details.created_at', '=', $this->year)
		   ->whereMonth('tbl_company_invoice_details.created_at', '=', $this->month)
			->where('header.customer_type', '=',1)
		   ->GROUPBY ('sub_region_name')
		   ->GROUPBY ('month_name');
				   
	   /* ->get()->all();  */  
	   
	   //2nd Table Data
				   
	   $get_datas = DB::table('tbl_invoice_verification_details')
			
		   ->leftjoin('tbl_invoice_verification_header as header','tbl_invoice_verification_details.header_id','=','header.id')
		   ->leftjoin('tbl_warehouse','header.warehouse_id','=','tbl_warehouse.id')
		   ->leftjoin('tbl_sub_region','tbl_warehouse.sub_region','=','tbl_sub_region.id')
		   ->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_sub_region.sub_region_name as sub_region_name','tbl_sub_region.id as sub_region_id','header.warehouse_id as warehouse','tbl_invoice_verification_details.id') 
		   ->whereIn('tbl_sub_region.id',explode(",",$this->subregion_id))  
		   ->whereYear('tbl_invoice_verification_details.created_at', '=', $this->year)
		   ->whereMonth('tbl_invoice_verification_details.created_at', '=', $this->month)
		   ->where('header.order_type', '=',1)
		   ->GROUPBY ('month_name') 
		   ->GROUPBY ('sub_region_name')  
		   ->union($get_datass) 
		   ->get()->all(); 
		   $get_data = $get_datas;
		
		} 		
					  
		 $month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		 
		   $final=array();		  
		   // dd($get_data);
			
		foreach($get_data as $key=>  $route)  
		 {  
			  
			 $final['sub_region'][$route->sub_region_id]  =  $route->sub_region_name;
			 
			 if(isset($final['total'][$route->sub_region_id][$route->month_name]))
			 {
			 $final['total'][$route->sub_region_id][$route->month_name] +=  $route->total;
		   
			   }
			   else  
			   {
			   $final['total'][$route->sub_region_id][$route->month_name] =  $route->total;
			  
		 } 
		  
	   }	   

		  // dd($report_type, $order_number, $date, $customers, $total, $material_c, $material_d, $unit, $unit_price, $quantity, $total, $status, $agent_id, $final_total);

	    return view('export.report.subregion_performance_export',compact('month','get_data','final'));			    
     
    }
	
 }
