<?php

namespace App\Exports;
use App\user;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; 
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;
use Session;
   
class MaterialCategoryRouteReportExport implements  FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
{	
	protected $material_category1;
	protected $year1;
	protected $month1;
	

   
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
		 function __construct($material_category1,$year1,$month1) 
		 {
		 $this->material_category = $material_category1;
         $this->year = $year1;
         $this->month = $month1; 
	     }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
          { 	 
	 if ($this->month=="all"){ 
	 	$get_datas = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_route_invoice_header.is_counter')
		->where('tbl_route_invoice_header.is_counter','=','0')
		->whereIn('tbl_material_category_new.id',explode(",",$this->material_category))  
		->whereYear('tbl_route_invoice_details.created_at', '=', $this->year) 
		->groupBy ('category_names') 
		->groupBy ('month_name')
		->get()->all(); 
		$get_data = $get_datas;
		//dd($get_datas);
		//$get_datas;
		
		  //dd($get_data); 
		  
		  }
		  else{	
		$get_datas = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_route_invoice_header.is_counter')
		->where('tbl_route_invoice_header.is_counter','=','0')
		->whereIn('tbl_material_category_new.id',explode(",",$this->material_category))  
		->whereYear('tbl_route_invoice_details.created_at', '=', $this->year)
		->whereMonth('tbl_route_invoice_details.created_at', '=', $this->month)
		->groupBy ('month_name') 
		->groupBy ('category_names') 
		->get()->all(); 
		  
		 $get_data = $get_datas;
		 
		 //dd($get_datas);			
					  
					 
		} 	
			  		  
		$month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
			$final=array();	 
	     foreach($get_data as $key=>  $route)  
		  {  
		   
	      $final['material_category_new_id'][$route->material_cat_id] =  $route->category_names;
	      if(isset($final['total'][$route->material_cat_id][$route->month_name])){
	      $final['total'][$route->material_cat_id][$route->month_name] +=  $route->total;
		  }else{
			   $final['total'][$route->material_cat_id][$route->month_name] =  $route->total;
		  } 
		}  
			 	
		   return view('export.report.material_category_performance_route_report_export',compact('final','get_data','month'));
          }		   
}

