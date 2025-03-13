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
class VanStockReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   { 
	protected $distributor11;
	protected $route1;
	protected $brand1;
	protected $material1;
	protected $material_group1;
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
                   
                $event->sheet->getStyle('A6:G6')->applyFromArray ([ 
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true, 
							]  
					]);  
				}
        ];
    } 
    function __construct($distributor1,$route1,$brand1,$material1,$material_group1,$report_selection1) { 
          $this->distributor  = $distributor1;
          $this->route  = $route1;
          $this->brand  = $brand1; 
          $this->material  = $material1; 
          $this->material_group  = $material_group1; 
          $this->report_selection  = $report_selection1; 
    }   
    public function view(): View
    { 
		$final_data  		= array();  
		$final_total  		= 0; 
		$agent_name     		= array(); 
		$agent_id     		= array();
		$report_selection     		= array();
		$report_selection=$this->report_selection;
	   // dd($distributor,$route,$brand,$material,$material_group,$report_selection);
  if($this->report_selection==1){ 	   
   $get_data = DB::table('tbl_route_warehouse_stock')
	   ->leftjoin('tbl_material_master','tbl_route_warehouse_stock.item_id','=','tbl_material_master.id')
	   ->leftjoin('tbl_unit_of_measurement','tbl_route_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
	   ->leftjoin('tbl_material_category','tbl_material_master.material_category_id','=','tbl_material_category.id') 
	   ->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id') 
	  
	   ->select(DB::raw('sum(tbl_route_warehouse_stock.qty) as tyyt'),DB::raw('sum(tbl_route_warehouse_stock.bad_qty)as bad_qty'), 'tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_material_category.category_code','tbl_material_category.category_name','tbl_brand_type.brand_name')
	   ->whereIn('tbl_route_warehouse_stock.uom_id',explode(",",$this->report_selection)) 
	   ->whereIn('tbl_route_warehouse_stock.item_id',explode(",",$this->material))
	   ->whereIn('tbl_material_master.material_category_id',explode(",",$this->material_group))
	   ->whereIn('tbl_route_warehouse_stock.route_id',explode(",",$this->route))
	   ->GROUPBY('tbl_material_master.material_name')
	   ->ORDERBY('tbl_route_warehouse_stock.item_id','asc')		
	   ->get()->all(); 
	    //dd( $get_data);
		
	 } 
	 else{ 
	  $get_data = DB::table('tbl_route_warehouse_stock')
	  ->leftjoin('tbl_material_master','tbl_route_warehouse_stock.item_id','=','tbl_material_master.id')
	  ->leftjoin('tbl_material_uom','tbl_material_master.id','=','tbl_material_uom.material_id')
	  ->leftjoin('tbl_unit_of_measurement','tbl_route_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
	  ->leftjoin('tbl_material_category','tbl_material_master.material_category_id','=','tbl_material_category.id') 
	  ->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id') 

	  ->select(DB::raw('(sum(tbl_route_warehouse_stock.qty)  / tbl_material_uom.packing_size) as tyyt'),'tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_material_uom.packing_size','tbl_material_category.category_code','tbl_material_category.category_name','tbl_brand_type.brand_name')
	  ->selectRaw('(sum(tbl_route_warehouse_stock.bad_qty)/ tbl_material_uom.packing_size)  as bad_qty') 
	  ->where('tbl_material_uom.uom_id',2) 
		 ->whereIn('tbl_route_warehouse_stock.item_id',explode(",",$this->material))
		 ->whereIn('tbl_material_master.material_category_id',explode(",",$this->material_group))
		 ->whereIn('tbl_route_warehouse_stock.route_id',explode(",",$this->route))
		 ->GROUPBY('tbl_material_master.material_name') 
		 ->ORDERBY('tbl_route_warehouse_stock.item_id','asc')		
		  ->get()->all();
		//dd($get_data);
	 }
	  
	 
	 foreach($get_data as $key=> $row) 
	  {
		 $final_data['material_code'][$key]  			= 	$row->material_code;
		 $final_data['material_name'][$key]  			= 	$row->material_name ;
		 $final_data['brand_name'][$key]  			= 	$row->brand_name ;
		  $final_data['category_name'][$key]  			=  $row->category_name  ;
		 $final_data['unit_notation'][$key]  			= 	$row->unit_notation ;
		 $final_data['tyyt'][$key]   						= 	$row->tyyt;
		 $final_data['bad_qty'][$key]   			= 	$row->bad_qty;
		  
	  }
	  
	 return view('export.van_stock_report_export',compact('agent_name','agent_id','final_data','final_total','get_data','report_selection'));   
  }
	}
 
   