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

class RouteSubRegionPerformanceExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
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
	
	
    public function view(): View
    {
		if ($this->month==0)
		{ 
		  $get_data = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id') 
		->leftjoin('tbl_sub_region','tbl_route_invoice_header.subregion_id','=','tbl_sub_region.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.subregion_id','tbl_sub_region.sub_region_name')
		->where('tbl_route_invoice_header.is_counter','=', '0' )  
		->where('tbl_route_invoice_header.reverse_flag','=', '0' )
		->whereIn('tbl_route_invoice_header.subregion_id',explode(",",$this->subregion_id))  
		->whereYear('tbl_route_invoice_details.created_at', '=', $this->year) 
		->GROUPBY ('tbl_route_invoice_header.subregion_id') 
		->GROUPBY ('month_name')
		->get()->all();   
		  }
		  else
		  {
		$get_data = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_sub_region','tbl_route_invoice_header.subregion_id','=','tbl_sub_region.id')		
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.subregion_id','tbl_sub_region.sub_region_name')
		->where('tbl_route_invoice_header.is_counter','=','0') 
		->where('tbl_route_invoice_header.reverse_flag','=', '0' ) 
		->whereIn('tbl_route_invoice_header.subregion_id',explode(",",$this->subregion_id))  
		->whereYear('tbl_route_invoice_details.created_at', '=', $this->year) 
		->whereMonth('tbl_route_invoice_details.created_at', '=', $this->month)
		->GROUPBY ('tbl_route_invoice_header.subregion_id')
		->GROUPBY ('month_name') 
		->get()->all();  
		 } 	 		  
		 $month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		 
		   $final=array();		  
		   // dd($get_data);
			
		 foreach($get_data as $key=>  $route)  
		  {   
			$final['sub_region'][$route->subregion_id]  =  $route->sub_region_name; 
			if(isset($final['total'][$route->subregion_id][$route->month_name]))
			{
			$final['total'][$route->subregion_id][$route->month_name] +=  $route->total; 
			}
			else  
			{
			$final['total'][$route->subregion_id][$route->month_name] =  $route->total; 
		    }  
		  }	   
 
	    return view('export.report.route_subregion_performance_export',compact('month','get_data','final'));	 
    }
	
 }
  