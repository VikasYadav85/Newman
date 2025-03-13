<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; 
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use PDF;
use Illuminate\Support\Facades\DB;
use Session;
class SquReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
{ 
    
	protected $distributor1;
	protected $warehouse1;
	protected $brand1;
	protected $route1;
    protected $material_group1;
    protected $fromdate1;
    protected $todate1; 
	public $final_data     = array(); 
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
                $event-> sheet->mergeCells('A1:Z5');
                   
                $event->sheet->getStyle('A6:Z6')->applyFromArray ([ 
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true, 
							]  
					]);  
				}
        ];
    } 
  
    function __construct($fromdate1,$todate1,$distributor1,$warehouse1,$route1,$brand1,$material_group1) { 
          $this->all_distributor = $distributor1;
          $this->all_warehouse = $warehouse1;
          $this->route = $route1; 
          $this->brand = $brand1; 
          $this->material_group = $material_group1; 
          $this->fromdate = $fromdate1; 
          $this->todate = $todate1;
          //dd($all_distributor,$all_warehouse,$route,$brand,$material_group,$fromdate,$todate);
    }  
    public function view(): View
    { 
		//public function get_squ_report($all_distributor,$all_warehouse,$brand,$route,$material_group,$fromdate,$todate)
 
    $get_data = DB::table('tbl_transaction_invoice_master as transcation_customer')
    ->leftJoin('tbl_customer', 'transcation_customer.customer_name', '=', 'tbl_customer.id')
    ->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
    ->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
    ->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
    ->leftJoin('tbl_material_master', 'transcation_customer.material_code', '=', 'tbl_material_master.id')  
    ->select('transcation_customer.customer_name as customer_id', DB::raw('SUM(transcation_customer.base_qty) as total_base_qty'),
    'tbl_customer.customer_name',
    'tbl_customer.address','tbl_customer.contact_no','tbl_customer.owner_name','tbl_region.region_name',
    'tbl_sub_region.sub_region_name','tbl_customer_category.customer_category_name','transcation_customer.material_code',
    'tbl_material_master.brand','tbl_material_master.material_category_id')
     ->whereBetween(DB::raw("(STR_TO_DATE(transcation_customer.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate]) 
     ->whereIn('transcation_customer.warehouse_id',explode(",",$this->all_warehouse)) 
     ->whereIn('tbl_material_master.brand',explode(",",$this->brand)) 
     ->whereIn('tbl_material_master.material_category_id',explode(",",$this->material_group)) 
     ->groupBy('transcation_customer.customer_name')
     ->get();
     $get_data_group = DB::table('tbl_transaction_invoice_master as transcation_customer') 
     ->leftJoin('tbl_material_master', 'transcation_customer.material_code', '=', 'tbl_material_master.id') 
     ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id') 
     
     ->select('transcation_customer.customer_name as customer_id','transcation_customer.material_code',
     'tbl_material_master.brand','tbl_material_master.material_category_id','tbl_material_category.category_name')
      ->whereBetween(DB::raw("(STR_TO_DATE(transcation_customer.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate]) 
      ->whereIn('transcation_customer.warehouse_id',explode(",",$this->all_warehouse)) 
      ->whereIn('tbl_material_master.brand',explode(",",$this->brand)) 
      ->whereIn('tbl_material_master.material_category_id',explode(",",$this->material_group)) 
      ->groupBy('tbl_material_master.material_category_id') 
      ->get();
           // dd($get_data); 
     $get_data_material = DB::table('tbl_material_master as material')
     ->select('material.id','material.material_name' )
     ->where('status', '=', 'active')
     ->get();
     // dd($get_data_material);  
	 return view('export.squ_report_export_xls',compact('get_data','get_data_material','get_data_group'));   
  }
}
 
   