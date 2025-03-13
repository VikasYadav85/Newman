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
use Session;

use Illuminate\Support\Facades\DB;
class StockByRegionReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   { 
	protected $region1;
	protected $subregion1;
	protected $type1;
	protected $report_selection1;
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
                   
                $event->sheet->getStyle('A6:J6')->applyFromArray ([ 
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true, 
							]  
					]);  
				}
        ];
    } 
    function __construct($region1,$subregion1,$type1,$report_selection1) { 
          $this->region  = $region1;
          $this->subregion  = $subregion1;
          $this->type  = $type1; 
          $this->report_selection  = $report_selection1; 

    }   
    public function view(): View
    { 
        $report_selection = $this->report_selection;
        $all_region = $this->region;
        $all_subregion = $this->subregion;
        $type = $this->type;

		$final_data  		= array();  
        $final_total  		= 0; 
        $agent_name     		= array(); 
        $agent_id     		= array();

        if($report_selection==1){ 
		 
		$w_stock=DB::table('tbl_warehouse_stock')
		->leftjoin('tbl_warehouse','tbl_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
		->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->leftjoin('tbl_material_category','tbl_warehouse_stock.material_category_id','=','tbl_material_category.id')
	    ->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
		 
		->select(DB::raw('(tbl_warehouse_stock.qty) as qty'),'tbl_warehouse_stock.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_warehouse.warehouse_name','tbl_brand_type.brand_name','tbl_material_category.category_name') 
		->whereIn('tbl_warehouse_stock.region',explode(",",$all_region))
		->whereIn('tbl_warehouse_stock.subregion',explode(",",$all_subregion))
		->whereIn('tbl_warehouse_stock.material_type',explode(",",$type)) 
		->GROUPBY('tbl_material_master.material_name') 	
		 ->get()->all(); 
		 
		 $v_stock=DB::table('tbl_route_warehouse_stock')
		->leftjoin('tbl_warehouse','tbl_route_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
		->leftjoin('tbl_material_master','tbl_route_warehouse_stock.item_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->leftjoin('tbl_unit_of_measurement','tbl_route_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
		 
		->select(DB::raw('(tbl_route_warehouse_stock.qty) as qty') ,'tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_warehouse.warehouse_name','tbl_brand_type.brand_name' ) 
		 ->get()->all()	;
		 

		 }else
		{
			$w_stock=DB::table('tbl_warehouse_stock')
			->leftjoin('tbl_warehouse','tbl_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
			->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
			->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
			->leftjoin('tbl_material_category','tbl_warehouse_stock.material_category_id','=','tbl_material_category.id')
			->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
			 
			->select(DB::raw('(tbl_warehouse_stock.qty) as qty'),'tbl_warehouse_stock.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_warehouse.warehouse_name','tbl_brand_type.brand_name','tbl_material_category.category_name') 
			->whereIn('tbl_warehouse_stock.region',explode(",",$all_region))
			->whereIn('tbl_warehouse_stock.subregion',explode(",",$all_subregion))
			->whereIn('tbl_warehouse_stock.material_type',explode(",",$type)) 
			->GROUPBY('tbl_material_master.material_name') 	
			 ->get()->all(); 
			 
			 $v_stock=DB::table('tbl_route_warehouse_stock')
			->leftjoin('tbl_warehouse','tbl_route_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
			->leftjoin('tbl_material_master','tbl_route_warehouse_stock.item_id','=','tbl_material_master.id')
			->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
			->leftjoin('tbl_unit_of_measurement','tbl_route_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
			 
			->select(DB::raw('(tbl_route_warehouse_stock.qty) as qty') ,'tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_warehouse.warehouse_name','tbl_brand_type.brand_name' ) 
			 ->get()->all()	;

		}
		if($report_selection==1){
	    foreach($w_stock as $key=> $row) 
		 {
			$final_data['material_code'][$key]  			= 	$row->material_code;
			$final_data['material_name'][$key]  			= 	$row->material_name ;
			$final_data['brand'][$key]  					= 	$row->brand_name ;
			$final_data['material_group'][$key]  			= 	$row->category_name ;
			$final_data['uom'][$key]  						= 	$row->unit_notation ; 
			$final_data['v_stock'][$key]  					= 	$row->qty ;
			$final_data['w_stock'][$key]  					= 	$row->qty ;
			$final_data['t_stock'][$key]  					= 	$row->qty ;
			$final_data['total_stock'][$key]  				= 	$row->qty+	$row->qty+	$row->qty; 
		    $final_data['return_stock'][$key]   			= 	$row->return_stock;
		    
		 }
		}else{
			foreach($w_stock as $key=> $row) 
		 {
			$final_data['material_code'][$key]  			= 	$row->material_code;
			$final_data['material_name'][$key]  			= 	$row->material_name ;
			$final_data['brand'][$key]  					= 	$row->brand_name ;
			$final_data['material_group'][$key]  			= 	$row->category_name ;
			$final_data['uom'][$key]  						= 	$row->unit_notation ; 
			$final_data['v_stock'][$key]  					= 	$row->qty ;
			$final_data['w_stock'][$key]  					= 	$row->qty ;
			$final_data['t_stock'][$key]  					= 	$row->qty ;
			$final_data['total_stock'][$key]  				= 	$row->qty+	$row->qty+	$row->qty; 
		    $final_data['return_stock'][$key]   			= 	$row->return_stock;
		    
		 }
		}
	  
	 return view('export.stock_by_region_report_export',compact('agent_name','agent_id','final_data','final_total','w_stock','v_stock','report_selection'));   
  }
}
 
   