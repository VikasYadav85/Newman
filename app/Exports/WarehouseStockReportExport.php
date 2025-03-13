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
class WarehouseStockReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   { 
	protected $material_type;
	protected $brand_id;
	protected $material_id;
	protected $report_selection;
	protected $warehouse;
	
	public $agent_name     = array(); 
	public function drawings()
    {
		$company_details = DB::table('tbl_company')
        ->select('tbl_company.company_logo')->where('tbl_company.id',Session::get('company_id'))->first();
            
        if(isset($company_details->company_logo))
		   {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath('storage/app/'.$company_details->company_logo);
            $drawing->setHeight(100);
            $drawing->setCoordinates('A1');
           }
		   else
		   {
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
                   
                $event->sheet->getStyle('A6:E6')->applyFromArray ([ 
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true, 
							]  
					]);  
				}
        ];
    } 
    function __construct($material_type1,$brand_id1,$material_id1,$report_selection1,$warehouse1) { 
          $this->material_type1 = $material_type1;
          $this->brand_id1 = $brand_id1;
          $this->material_id1 = $material_id1; 
          $this->report_selection1 = $report_selection1; 
          $this->warehouse1 = $warehouse1; 

    }  
    public function view(): View
    { 
		   $final_data  		= array();  
		   $final_total  		= 0; 
		   $agent_name     		= array(); 
		   $agent_id     		= array();
		   $report_selection = $this->report_selection1;
		   $current_purchase_price=null;
		   $new_selling_price=null;

		 if($report_selection==1)
		  { 
   
					$get_data = DB::table('tbl_warehouse_stock')
					->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
					->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
					
					->select(DB::raw('SUM(tbl_warehouse_stock.qty) as sum_qty'),
					DB::raw('SUM(tbl_warehouse_stock.return_stock) as sum_return_stock'),
					'tbl_warehouse_stock.*',
					'tbl_material_master.material_code','tbl_material_master.id as material_id',
					'tbl_material_master.unit_price',
					'tbl_material_master.material_name',
					'tbl_unit_of_measurement.unit_notation') 
					->whereIn('tbl_warehouse_stock.material_id',explode(",",$this->material_id1))
					->where('tbl_warehouse_stock.warehouse_id',$this->warehouse1)
					->GROUPBY('tbl_material_master.material_name')		
					->get()->all();  
		 
		  }
		 else
		  {
				 
				$get_data = DB::table('tbl_warehouse_stock')
					->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
					->leftjoin('tbl_new_price','tbl_warehouse_stock.material_id','=','tbl_new_price.material_id')

					->leftjoin('tbl_material_uom','tbl_material_master.id','=','tbl_material_uom.material_id')
					->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
						
					->select(DB::raw('SUM(tbl_warehouse_stock.qty) as sum_qty'),
					DB::raw('SUM(tbl_warehouse_stock.return_stock) as sum_return_stock'),
					'tbl_material_master.id as material_id',
					'tbl_material_master.material_code',
					'tbl_material_master.material_name',
					'tbl_material_master.unit_price','tbl_new_price.new_price',
					'tbl_material_uom.packing_size',
					'tbl_unit_of_measurement.unit_notation') 
					->whereIn('tbl_warehouse_stock.material_id',explode(",",$this->material_id1))
					->where('tbl_warehouse_stock.warehouse_id',$this->warehouse1)	
					->where('tbl_material_uom.uom_id',1)
					->GROUPBY('tbl_material_master.material_name')		
					->get()->all();
              
          }  
 
		if($report_selection==1)
		 { 
			 
			foreach($get_data as $key=> $row) 
			 {
				$final_data['material_code'][$key]  = $row->material_code;
				$final_data['material_name'][$key]  = $row->material_name ;
				$final_data['unit_notation'][$key]  = $row->unit_notation ;
				$final_data['qty'][$key]   			= $row->sum_qty;
				$final_data['return_stock'][$key]   = $row->sum_return_stock;
				
			 }
	
		 }
		else
		 {
				 
				foreach($get_data as $key=> $row) 
				 {
					$final_data['material_id'][$key]   = $row->material_id;
					$final_data['material_code'][$key] = $row->material_code;
					$final_data['material_name'][$key] = $row->material_name ;
					$final_data['unit_notation'][$key] = $row->unit_notation ;
					$final_data['qty'][$key]   		   = $row->sum_qty;
					$final_data['packing_size'][$key]  = $row->packing_size;
			        $final_data['new_price'][$key]     = $row->new_price;
			        $final_data['unit_price'][$key]    = $row->unit_price;
					$final_data['return_stock'][$key]  = $row->sum_return_stock/$row->packing_size;
				   
				 }
		 }  
	 
	 return view('export.warehouse_stock_report_export',compact('agent_name','agent_id','final_data','final_total','report_selection','current_purchase_price','new_selling_price'));   
  }
	}
 
   