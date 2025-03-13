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

class RouteMaterialPerformanceExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
{ 
	protected $year1;
	protected $month1;
	protected $brand1;
	protected $material1;
	 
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
                $event-> sheet->mergeCells('A1:O5');
                   
                $event->sheet->getStyle('A6:O6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				]); 
				 
	 }
        ];
    }
	
    function __construct($year1,$month1,$brand1,$material1) {
        $this->year = $year1;
        $this->month = $month1;
        $this->brand  = $brand1;
        $this->material = $material1;
        
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
 
        $where="";
		if($this->year != 'all') 
		{
		  $where = "AND DATE_FORMAT(header.created_at, '%Y') = '".$this->year."' "; 
		} 
		if($this->month != 'all')
		{ 
		  	$where .= "AND DATE_FORMAT(header.created_at, '%m') = '".$this->month."' ";  
		} 
		 //dd($where); 
		 $get_data1 = DB::select("
			SELECT 
			detail.id as id , 
			material.material_code as mcode, 
			material.material_name as mname , 
			header.created_at ,
            date_format(header.created_at, '%M') as months,			
			detail.base_qty as qty,
			detail.total as total, 
			material.id as item_id
			
			FROM `tbl_route_invoice_header` as header 
			LEFT JOIN tbl_route_invoice_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_code = material.id 
			WHERE header.is_counter = '0' 
 
			AND material.id in (".$this->material.") ".$where." 
			GROUP BY  material.id,  date_format(header.created_at, '%M')"); 


      //dd($get_data1);
		$monthKey=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
		$final=array();		 
		// dd($get_data1);

	 	foreach($get_data1 as $key=>  $route)  
	  	{  
	   
		$final['brand'][$route->item_id] =  $route->mcode;
		$final['brand_name'][$route->item_id] =  $route->mname;

		// dd($final);
		if(isset($final['total'][$route->item_id][$route->months])){
		$final['total'][$route->item_id][$route->months] +=  $route->total;
		}else{
			$final['total'][$route->item_id][$route->months] =  $route->total;
		}
	  
		}
 
	    return view('export.report.route_material_performance_export',compact('final','get_data1','monthKey'));			    
     
    } 
	
 }
