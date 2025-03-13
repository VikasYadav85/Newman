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
class SlowMovingProductReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   { 
	protected $region1;
	protected $sub_region1;
	protected $warehouse1;
	protected $from_date1;
	protected $to_date1;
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
    function __construct($region1,$sub_region1,$warehouse1,$from_date1,$to_date1) { 
          $this->region = $region1;
          $this->sub_region = $sub_region1;
          $this->warehouse = $warehouse1;
          $this->from_date = $from_date1;
          $this->to_date = $to_date1; 
    }  
    public function view(): View
    { 
            $data = explode(',',$this->warehouse);
            // $from_date = $this->from_date1;
            // $to_date = $this->to_date1;


		   $final_data  		= array();  
		   $final_total  		= 0; 
		   $agent_name     		= array(); 
		   $agent_id     		= array();

    $get_data  = DB::select("

      SELECT 
      SUM(details_data.base_qty) as sum_qty,
      details_data.id,
      details_data.created_at, 
      details_data.material_name,
      details_data.mat_code,
      details_data.warehouse_code, 
      details_data.warehouse_name,
      details_data.brand_name,
      details_data.category_name

      FROM
      (
        SELECT 
        details.base_qty,
        tbl_material_master.id,
        header.created_at, 
        tbl_material_master.material_name,
        tbl_material_master.material_code as mat_code,
        tbl_warehouse.warehouse_code, 
        tbl_warehouse.warehouse_name,
        tbl_brand_type.brand_name,
        tbl_material_category.category_name
        FROM `tbl_company_invoice_header` as header 
        LEFT JOIN tbl_company_invoice_details as details on header.id = details.header_id 
        LEFT JOIN tbl_warehouse on header.warehouse = tbl_warehouse.id 
        LEFT JOIN tbl_material_master on details.material_id = tbl_material_master.id 
        LEFT JOIN tbl_brand_type on tbl_material_master.brand = tbl_brand_type.id 
        LEFT JOIN tbl_material_category on tbl_material_master.material_category_id = tbl_material_category.id 
        WHERE date(header.created_at) >= '".$this->from_date."' 
        AND  date(header.created_at) <= '".$this->to_date."'
        AND header.warehouse in (".$this->warehouse.")  

        UNION

        SELECT 
        details.base_qty,
        tbl_material_master.id,
        header.created_at, 
        tbl_material_master.material_name,
        tbl_material_master.material_code as mat_code,
        tbl_warehouse.warehouse_code, 
        tbl_warehouse.warehouse_name,
        tbl_brand_type.brand_name,
        tbl_material_category.category_name
    
        FROM `tbl_route_invoice_header` as header 
        LEFT JOIN tbl_route_invoice_details as details on header.id = details.header_id 
        LEFT JOIN tbl_warehouse on header.warehouse_id = tbl_warehouse.id 
        LEFT JOIN tbl_material_master on details.material_code = tbl_material_master.id 
        LEFT JOIN tbl_brand_type on tbl_material_master.brand = tbl_brand_type.id 
        LEFT JOIN tbl_material_category on tbl_material_master.material_category_id = tbl_material_category.id 
        WHERE date(header.created_at) >= '".$this->from_date."' 
        AND  date(header.created_at) <= '".$this->to_date."'
        AND header.warehouse_id in (".$this->warehouse.")
        AND header.is_counter = 0
        AND header.reverse_flag = 0   


        UNION

        SELECT 
        details.base_qty,
        tbl_material_master.id,
        header.created_at, 
        tbl_material_master.material_name,
        tbl_material_master.material_code as mat_code,
        tbl_warehouse.warehouse_code, 
        tbl_warehouse.warehouse_name,
        tbl_brand_type.brand_name,
        tbl_material_category.category_name
        
        FROM `tbl_route_invoice_header` as header 
        LEFT JOIN tbl_route_invoice_details as details on header.id = details.header_id 
        LEFT JOIN tbl_warehouse on header.warehouse_id = tbl_warehouse.id 
        LEFT JOIN tbl_material_master on details.material_code = tbl_material_master.id 
        LEFT JOIN tbl_brand_type on tbl_material_master.brand = tbl_brand_type.id 
        LEFT JOIN tbl_material_category on tbl_material_master.material_category_id = tbl_material_category.id 
        WHERE date(header.created_at) >= '".$this->from_date."' 
        AND  date(header.created_at) <= '".$this->to_date."'
        AND header.warehouse_id in (".$this->warehouse.")
        AND header.is_counter = 1
        AND header.reverse_flag = 0 
      )
        as details_data 
        GROUP BY details_data.id

    ");

    // dd($get_data);
    asort($get_data);      

  
   
   foreach($get_data as $key=> $row) 
    {
       $final_data['material_code'][$key]  			= 	$row->mat_code;
       $final_data['material_name'][$key]  			= 	$row->material_name ;
       $final_data['brand'][$key]  			        = 	$row->brand_name ;
       $final_data['group'][$key]   			    = 	$row->category_name;
       $final_data['qty'][$key]   			        = 	$row->sum_qty;
       
    }
	//   dd($final_data);
	 return view('export.slow_moving_product_report_export',compact('final_data'));   
  }
	}
 
   