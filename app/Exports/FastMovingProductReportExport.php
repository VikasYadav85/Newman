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

class FastMovingProductReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   { 
	protected $region1;
	protected $subregion1;
	protected $warehouse1;
	protected $fromdate1;
	protected $todate1;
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
            $drawing->setHeight(87);
            $drawing->setCoordinates('A1');
           }else{
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath(public_path('elitesotlab.png'));
            $drawing->setHeight(87);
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
    function __construct($region1,$subregion1,$warehouse1,$fromdate1,$todate1) { 
          $this->region  = $region1;
          $this->subregion  = $subregion1;
          $this->warehouse  = $warehouse1; 
          $this->fromdate  = $fromdate1; 
          $this->todate  = $todate1; 
          
    }   
    public function view(): View
    { 
		$final_data  		= array();  
		  $final_total  		= 0; 
		  $agent_name     		= array(); 
		  $agent_id     		= array();
		    //dd($region,$subregion,$warehouse,$fromdate,$todate);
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
				 WHERE date(header.created_at) >= '".$this->fromdate."' 
				 AND  date(header.created_at) <= '".$this->todate."'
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
				 WHERE date(header.created_at) >= '".$this->fromdate."' 
				 AND  date(header.created_at) <= '".$this->todate."'
				 AND header.warehouse_id in (".$this->warehouse.")
				 AND header.is_counter = 0  
		 
		 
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
				 WHERE date(header.created_at) >= '".$this->fromdate."' 
				 AND  date(header.created_at) <= '".$this->todate."'
				 AND header.warehouse_id in (".$this->warehouse.")
				 AND header.is_counter = 1
		 
			   )
				 as details_data 
				 GROUP BY details_data.id
				 
		 
			 ");
		 
			  arsort($get_data);   
            //    dd( $get_data);
	   foreach($get_data as $key=> $row) 
		{
		   $final_data['mat_code'][$key]  			= 	$row->mat_code;
		   $final_data['material_name'][$key]  			= 	$row->material_name ;
		   $final_data['brand_name'][$key]  			= 	$row->brand_name ;
		    $final_data['category_name'][$key]  			=  $row->category_name  ;
		   $final_data['qty'][$key]  			= 	$row->sum_qty ;
		   
		}
	  
	 return view('export.fast_moving_product_report_export',compact('agent_name','agent_id','final_data','final_total','get_data'));   
  }
	}
 
   