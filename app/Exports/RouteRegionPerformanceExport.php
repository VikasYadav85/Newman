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

class RouteRegionPerformanceExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
{ 
	protected $region1;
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
	
    function __construct($region1,$year1,$month1) {
        $this->region = $region1;
        $this->year = $year1;
        $this->month = $month1;
        
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
 
		if ($this->month=="all"){ 
			$get_datas = DB::table('tbl_route_invoice_header') 
			 ->leftjoin('tbl_region','tbl_route_invoice_header.region_id','=','tbl_region.id')
			->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as material_cat_id','tbl_route_invoice_header.is_counter')
			->where('tbl_route_invoice_header.is_counter','=','0')
			->whereIn('tbl_region.id',explode(",",$this->region))  
			->whereYear('tbl_route_invoice_header.created_at', '=', $this->year) 
			->groupBy ('region_name') 
			->groupBy ('month_name')
			->get()->all(); 
			$get_data = $get_datas;
			//dd($get_datas);
			//$get_datas;
			
			  //dd($get_data); 
			  
			  }
			  else{	
			$get_datas = DB::table('tbl_route_invoice_header') 
			 ->leftjoin('tbl_region','tbl_route_invoice_header.region_id','=','tbl_region.id')
			->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as material_cat_id','tbl_route_invoice_header.is_counter')
			->where('tbl_route_invoice_header.is_counter','=','0')
			->whereIn('tbl_region.id',explode(",",$this->region))  
			 ->whereYear('tbl_route_invoice_header.created_at', '=', $this->year)
			->whereMonth('tbl_route_invoice_header.created_at', '=', $this->month)
			->groupBy ('month_name') 
			->groupBy ('region_name') 
			->get()->all(); 
			  
			 $get_data = $get_datas;
			 
			 //dd($get_datas);			
						  
						 
			} 	
				//Session::put('year', '=', $this->year);
			 //Session::put('month', '=', $this->month);
			// Session::put('get_datas', $get_datas);
			// Session::put('get_datas', $get_datas);
			 //Session::put('get_data_chart', $get_data_chart);		
						   
			$month=['January','February','March','April','May','June','July','August','September','October','November','December'];
			  
				$final=array();	 
			 foreach($get_data as $key=>  $route)  
			  {  
			   
			  $final['region'][$route->material_cat_id] =  $route->region_name;
			  if(isset($final['total_invoice_value'][$route->material_cat_id][$route->month_name])){
			  $final['total_invoice_value'][$route->material_cat_id][$route->month_name] +=  $route->total_invoice_value;
			  }else{
				   $final['total_invoice_value'][$route->material_cat_id][$route->month_name] =  $route->total_invoice_value;
			  } 
			}
   
			//dd($month, $final,$get_data);
	    return view('export.report.route_region_performance_export',compact('final','get_data','month'));			    
     
    } 
	
 }
