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

class BrandPerformanceExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
{ 
	protected $brand1;
	protected $year1;
	protected $month1;
	 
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
	
    function __construct($brand1,$year1,$month1) {
        $this->brand = $brand1;
        $this->year = $year1;
        $this->month = $month1;
        
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
 
		if ($this->month==0){ 
		   
			$get_datass = DB::table('tbl_company_invoice_details')
		   ->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		   ->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id')
		   ->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		   ->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type') 
		   ->where('tbl_company_invoice_header.customer_type','=','1')
		   ->whereIn('tbl_brand_type.id', explode(",",$this->brand))
		   ->whereYear('tbl_company_invoice_details.created_at', '=', $this->year) 
		   ->GROUPBY ('brand_name') 
		   ->GROUPBY ('month_name')
					;
		   /* ->get()->all();  */ 
		   //2nd Table Data
		   
		   
		   $get_datas = DB::table('tbl_invoice_verification_details')
		   ->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		   ->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		   ->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		   ->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		   ->where('tbl_invoice_verification_header.order_type','=','1')
		   ->whereIn('tbl_brand_type.id',explode(",",$this->brand))  
		   ->whereYear('tbl_invoice_verification_details.created_at', '=', $this->year) 
		   ->GROUPBY ('brand_name') 
		   ->GROUPBY ('month_name') 
		   ->union($get_datass)
		   ->get()->all(); 
			
		   $get_data = $get_datas;
			
			 }
			 else{
		 
			$get_datass = DB::table('tbl_company_invoice_details')
		   ->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		   ->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id') 
		   ->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		   ->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type')
		   ->where('tbl_company_invoice_header.customer_type','=','1')
		   ->whereIn('tbl_brand_type.id',explode(",",$this->brand))  
		   ->whereYear('tbl_company_invoice_details.created_at', '=', $this->year)
		   ->whereMonth('tbl_company_invoice_details.created_at', '=', $this->month)
		   ->GROUPBY ('brand_name')
		   ->GROUPBY ('month_name');
					 
		   /* ->get()->all();  */  
		   // 2nd Table Data
					   
		   $get_datas = DB::table('tbl_invoice_verification_details')
		   ->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		   ->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		   ->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		   ->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		   ->where('tbl_invoice_verification_header.order_type','=','1')
		   ->whereIn('tbl_brand_type.id',explode(",",$this->brand))  
		   ->whereYear('tbl_invoice_verification_details.created_at', '=', $this->year)
		   ->whereMonth('tbl_invoice_verification_details.created_at', '=', $this->month)
		   ->GROUPBY ('month_name') 
		   ->GROUPBY ('brand_name')   
		   ->union($get_datass)     
		   ->get()->all(); 
			 
		   $get_data = $get_datas;
			 
					   }
		   // dd($graph);		  
						 //dd($get_data);
		   $month=['January','February','March','April','May','June','July','August','September','October','November','December'];
			 
		   $final=array();		 //dd($get_data);
			foreach($get_data as $key=>  $route)  
			 {  
				
			 $final['brand'][$route->brand_id] =  $route->brand_name;
			 if(isset($final['total'][$route->brand_id][$route->month_name])){
			 $final['total'][$route->brand_id][$route->month_name] +=  $route->total;
			 }else{
			 $final['total'][$route->brand_id][$route->month_name] =  $route->total;
			 } 
		   }	  
            
		   //dd($month,$get_data,$final);
 
	    return view('export.report.brand_performance_export',compact('final','get_data','month'));			    
     
    } 
	
 }
