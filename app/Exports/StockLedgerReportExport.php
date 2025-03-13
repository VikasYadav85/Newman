<?php
namespace App\Exports;
use App\user;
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
class StockLedgerReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   { 
  
	protected $material_type1;
	protected $fromdate1;
	protected $todate1;

	protected $brand_id1;
	protected $material_id1;
	protected $warehouse1;

	 //public $agent_name     = array();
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
                $event-> sheet->mergeCells('A1:L5');
                   
                $event->sheet->getStyle('A6:L6')->applyFromArray ([ 
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true, 
							]  
					]);  
				}
        ]; 
    } 
    function __construct($material_type1,$fromdate1,$todate1,$warehouse1,$brand_id1,$material_id1)
    	{ 
			  
		
			
			$this->material_type = $material_type1;
			$this->fromdate = $fromdate1; 
			$this->todate = $todate1; 
		
			$this->warehouse = $warehouse1;  
			$this->brand_id= $brand_id1;
			$this->material = $material_id1; 
		
        }  
		   
    public function view(): View
    { 

		$fromdate 		= 	$this->fromdate;
		$todate			=	$this->todate;

		$warehouse		=	$this->warehouse;
		$material		=	$this->material;

		$final_data  	= 	array();  
		$final_total  	= 	0; 
		$agent_name     = 	array(); 
		$agent_id     	= 	array();
	

		$get_data = DB::select("SELECT  SUM(details.material_stock) as opening_qty, details.id as details_id, details.material_id ,
			details.uom_id,
			details.unite_price,
			material.id,
			material.material_name,
			material.material_code, 
			uom.unit_notation,  
			header.id as ledger_header_id, 
		
			warehouse.id as warehouseids , 
			headers.warehouse_id , 
			DATE(details.created_at) as created_at 
			FROM `tbl_stock_ledger_details` as details     
			LEFT JOIN tbl_stock_ledger_header as header on details.header_id = header.id
			LEFT JOIN tbl_stock_ledger_header as headers on details.header_id = headers.id
		 	LEFT JOIN tbl_material_master as material on details.material_id = material.id
			LEFT JOIN tbl_warehouse as warehouse on header.warehouse_id = warehouse.id 
		    LEFT JOIN tbl_unit_of_measurement as uom on details.uom_id = uom.id
		    WHERE   date(details.created_at) >= '".$fromdate."'  
			AND  date(details.created_at) <= '".$todate."'  
			AND headers.warehouse_id in (".$warehouse.")
			AND details.material_id in (".$material.")  
			AND DATE(details.created_at)  
		    group by details.material_id ORDER BY material_id DESC");


		$get_data_load = DB::select("SELECT load_requests.material_id, 
			SUM(load_requests.base_qty) as issue_qty,  
			DATE(load_requests.created_at) as created_at  
			FROM `tbl_route_salesmanload_details` as load_requests    
			LEFT JOIN tbl_route_salesmanload_header as header on load_requests.header_id = header.id
			WHERE   date(load_requests.created_at) >= '".$fromdate."'  
			AND  date(load_requests.created_at) <= '".$todate."'  
			AND header.warehouse_id in (".$warehouse.") 
			AND load_requests.material_id in (".$material.")  
			group by load_requests.material_id ORDER BY material_id DESC");


		$load_array = array();

		foreach($get_data_load as  $key=>$loadDetails){

			$load_array[$loadDetails->material_id]=$loadDetails->issue_qty;

		}


		$pos_stock_adj = DB::select("SELECT stk_adjust.material_id, 
			SUM(abs(stk_adjust.variance_qty)) as pos_stock,  
			DATE(stk_adjust.created_at) as created_at  

			FROM `tbl_stock_adjust_details` as stk_adjust    
			LEFT JOIN tbl_stock_adjust_header as header on stk_adjust.header_id = header.id
			
			WHERE   date(stk_adjust.created_at) >= '".$fromdate."'  
			AND  date(stk_adjust.created_at) <= '".$todate."'  
			AND header.warehouse_id in (".$warehouse.") 
			AND stk_adjust.material_id in (".$material.")  
			AND header.ura_stock_type =101
			group by stk_adjust.material_id ORDER BY material_id DESC");


		$pos_stock_adj_arr = array();

		foreach($pos_stock_adj as  $key=>$loadDetails){

			$pos_stock_adj_arr[$loadDetails->material_id]=$loadDetails->pos_stock;

		}	



		$neg_stock_adj = DB::select("SELECT stk_adjust.material_id, 
			SUM(abs(stk_adjust.variance_qty)) as neg_stock,  
			DATE(stk_adjust.created_at) as created_at  

			FROM `tbl_stock_adjust_details` as stk_adjust    
			LEFT JOIN tbl_stock_adjust_header as header on stk_adjust.header_id = header.id
			
			WHERE   date(stk_adjust.created_at) >= '".$fromdate."'  
			AND  date(stk_adjust.created_at) <= '".$todate."'  
			AND header.warehouse_id in (".$warehouse.") 
			AND stk_adjust.material_id in (".$material.")  
			AND header.ura_opration_type =102
			group by stk_adjust.material_id ORDER BY material_id DESC");


		$neg_stock_adj_array = array();

		foreach($neg_stock_adj as  $key=>$loadDetails){

			$neg_stock_adj_array[$loadDetails->material_id]=$loadDetails->neg_stock;

		}


		$deliver_stock = DB::select("SELECT dl_delivery.material_id, 
			SUM(dl_delivery.base_qty) as dl_stock,  
			DATE(dl_delivery.created_at) as created_at  
			FROM `tbl_route_delivery_details` as dl_delivery    
			LEFT JOIN tbl_route_delivery_header as header on dl_delivery.header_id = header.id
			WHERE   date(dl_delivery.created_at) >= '".$fromdate."'  
			AND  date(dl_delivery.created_at) <= '".$todate."'  
			AND header.warehouse_id in (".$warehouse.") 
			AND dl_delivery.material_id in (".$material.")  
			AND header.status ='approved'
			group by dl_delivery.material_id ORDER BY material_id DESC");


		$delivery_array = array();

		foreach($deliver_stock as  $key=>$loadDetails){

			$delivery_array[$loadDetails->material_id]=$loadDetails->dl_stock;

		}	

		$good_r_stock = DB::select("SELECT return_d.material_id, 
			SUM(return_d.base_qty) as return_ds,  
			DATE(return_d.created_at) as created_at  
			FROM `tbl_return_sales_details` as return_d    
			LEFT JOIN tbl_return_sales_header as header on return_d.header_id = header.id
			WHERE   date(return_d.created_at) >= '".$fromdate."'  
			AND  date(return_d.created_at) <= '".$todate."'  
			AND header.warehouse_id in (".$warehouse.") 
			AND return_d.material_id in (".$material.")  
			AND return_d.return_type =1
			group by return_d.material_id ORDER BY material_id DESC");


		$return_array = array();
		foreach($good_r_stock as  $key=>$loadDetails){

			$return_array[$loadDetails->material_id]=$loadDetails->return_ds;

		}


		$get_data_grn = DB::select("SELECT grn_details.material_id, 
			SUM(grn_details.base_qty) as ricipt_qty,  
			DATE(grn_details.created_at) as created_at  
			FROM `tbl_good_receipt_note_details` as grn_details    
			LEFT JOIN tbl_good_receipt_note_header as header on grn_details.header_id = header.id
			WHERE   date(grn_details.created_at) >= '".$fromdate."'  
			AND  date(grn_details.created_at) <= '".$todate."'  
			AND header.warehouse_id in (".$warehouse.") 
			AND grn_details.material_id in (".$material.")  
			group by grn_details.material_id ORDER BY material_id DESC");
	 

		$grn_array = array();

		foreach($get_data_grn as  $key=>$loadDetails){

			$grn_array[$loadDetails->material_id]=$loadDetails->ricipt_qty;

		}

	    return view('export.report.stock_ledger_report_export',compact('get_data','get_data_load','get_data_grn','grn_array','pos_stock_adj_arr','return_array','delivery_array','neg_stock_adj_array'));     
   }
	}