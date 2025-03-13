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
class DistributorStockReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   { 
	protected $distributor1;
	protected $material_type1;
	protected $warehouse1;   
	protected $brand_id1;
	protected $material_id1;
	//protected $material_group1;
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
    function __construct($distributor1,$warehouse1,$material_type1,$brand_id1,$material_id1,$report_selection1) {  
          $this->get_distributor  = $distributor1;
          $this->warehouse  = $warehouse1;
          $this->type  = $material_type1;
          $this->brand  = $brand_id1; 
          $this->material  = $material_id1; 
        // $this->material_group  = $material_group1; 
          $this->report_selection  = $report_selection1; 
    }   
    public function view(): View
    { 
		$final_data  		= array();  
		$get_route_w  		= array();  
		$final_total  		= 0; 
		$agent_name     		= array(); 
		$agent_id     		= array();
		// $report_selection     		= array();
		$report_selection=$this->report_selection;
	   // dd($distributor,$route,$brand,$material,$material_group,$report_selection);
  if($this->report_selection==1){ 	   
  
		 $data = explode(',',$this->warehouse);
		    
	     $route_w_data  = array();
	     $final_data  = array();
		 $agent_name  = array(); 
		 $agent_id    = array(); 
	     $get_data1 = DB::table('tbl_warehouse')
		  ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
		    
		  ->where('tbl_warehouse.warehouse_type','=',2)
		  ->where('tbl_warehouse.status','=','active')
	      ->whereIn('tbl_warehouse.route_warehouse',$data)->get();
	    foreach($get_data1 as $key=> $warehous)
		{
		  $agent_name[$warehous->id] = $warehous->warehouse_name;
		  $agent_id[]=$warehous->id;
		}
	   $get_data = DB::table('tbl_warehouse_stock')
	  ->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
	  ->leftjoin('tbl_warehouse','tbl_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
	    ->leftjoin('tbl_material_category','tbl_material_master.material_category_id','=','tbl_material_category.id')
	   ->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id')
	  ->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')	  
	 	  
		->select( DB::raw('SUM(tbl_warehouse_stock.qty) as qty1'),
		DB::raw('SUM(tbl_warehouse_stock.return_stock) as return_stock1'), 
		 'tbl_material_master.material_code','tbl_material_master.id as m_id','tbl_material_category.category_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_brand_type.brand_name','tbl_warehouse.id as w_id')   
		 ->whereIn('tbl_warehouse_stock.warehouse_id',explode(",",$this->warehouse))
		->whereIn('tbl_warehouse_stock.material_id',explode(",",$this->material))
		->GROUPBY('tbl_material_master.material_name')		
		 ->get()->all(); 
		 $get_route_w = DB::select("SELECT sum(qty) as route_w_qty, sum(bad_qty) as bad_q FROM `tbl_route_warehouse_stock` 
	      where item_id and route_warehouse_id group by item_id ");
                   // dd($get_route_w); 
			    $count=count($get_data);
			    $count=count($get_data1);
		}
		else
		{
		  $route_w_data  = array();
		  $final_data  = array();
		  $agent_name  = array(); 
		  $agent_id    = array(); 
		  $data = explode(',',$this->warehouse);
	      $get_data1 = DB::table('tbl_warehouse')
		  ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
		    
		  ->where('tbl_warehouse.warehouse_type','=',2)
		  ->where('tbl_warehouse.status','=','active')
	      ->whereIn('tbl_warehouse.route_warehouse',$data)->get();
	      foreach($get_data1 as $key=> $warehous)
		  {
		  $agent_name[$warehous->id] = $warehous->warehouse_name;
		  $agent_id[]=$warehous->id;
		  }
			
		$get_data = DB::table('tbl_warehouse_stock')
		->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category','tbl_material_master.material_category_id','=','tbl_material_category.id')
		->leftjoin('tbl_new_price','tbl_warehouse_stock.material_id','=','tbl_new_price.material_id')

		->leftjoin('tbl_material_uom','tbl_material_master.id','=','tbl_material_uom.material_id')
		->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id') 
		->leftjoin('tbl_warehouse','tbl_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
	    	    
		->select(DB::raw('SUM(tbl_warehouse_stock.qty) as qty1'),
		DB::raw('SUM(tbl_warehouse_stock.return_stock) as return_stock1'),
		'tbl_material_master.material_code',
		'tbl_material_master.id as m_id',
		'tbl_material_master.material_name',
		'tbl_material_category.category_name','tbl_material_master.unit_price','tbl_new_price.new_price',
		'tbl_material_uom.packing_size',
		'tbl_unit_of_measurement.unit_notation',
		'tbl_brand_type.brand_name',
		'tbl_warehouse.warehouse_code',
		'tbl_warehouse.warehouse_name') 
		->whereIn('tbl_warehouse_stock.warehouse_id',explode(",",$this->warehouse))
		->whereIn('tbl_warehouse_stock.material_id',explode(",",$this->material))
		->where('tbl_material_uom.uom_id',2)
		->GROUPBY('tbl_material_master.material_name')		
		->get()->all(); 
		$get_route_w = DB::select("SELECT sum(qty) as route_w_qty, sum(bad_qty) as bad_q, tbl_material_uom.packing_size FROM `tbl_route_warehouse_stock` 
				 LEFT JOIN tbl_material_uom on tbl_route_warehouse_stock.item_id = tbl_material_uom.material_id 
			     where item_id and tbl_material_uom.uom_id = '2' and route_warehouse_id group by item_id "); 
 $count=count($get_data);
			    $count=count($get_data1);				 
		}
		
	// dd($get_data); 
	if($report_selection==1){
	    foreach($get_data as $key=> $row) 
		 {
			$final_data['material_id'][$key]  			    = 	$row->m_id;
			$final_data['material_code'][$key]  			= 	$row->material_code;
			$final_data['material_name'][$key]  			= 	$row->material_name;
			$final_data['brand_name'][$key]  			    = 	$row->brand_name;
			$final_data['category_name'][$key]  			= 	$row->category_name;
			$final_data['unit_notation'][$key]  			= 	$row->unit_notation ;
		    $final_data['qty1'][$key]   						= 	$row->qty1;
		    $final_data['return_stock1'][$key]   			= 	$row->return_stock1;
		  }
		    
		  //dd($get_data);   
	     }
	     else
		 {
		 foreach($get_data as $key=> $row) 
		  {
			    $final_data['material_id'][$key]    = $row->m_id;
				$final_data['material_code'][$key]  = $row->material_code;
				$final_data['material_name'][$key]  = $row->material_name;
				$final_data['brand_name'][$key]  	= $row->brand_name;
				$final_data['category_name'][$key]  = $row->category_name;
				$final_data['unit_notation'][$key]  = $row->unit_notation ;
				$final_data['qty1'][$key]   		= $row->qty1/$row->packing_size;
				$final_data['qty'][$key]   			= $row->qty1;
				$final_data['unit_price'][$key]   = $row->unit_price;
			    $final_data['new_price'][$key]   = $row->new_price;
				$final_data['return_stock1'][$key]  = $row->return_stock1/$row->packing_size;
		  }
		 
		  
	 }
	  
	 return view('export.report.distributor_stock_export',compact('agent_name','agent_id','final_data','final_total','get_data','route_w_data','get_route_w','report_selection','get_data1'));   
  }
	}
 
   
