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
class SalesOrderReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
	protected $fromdate1;
	protected $todate1;
	protected $order_type1;
	protected $customer1;
	protected $warehouse1;
	protected $report_type1;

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
                   
                $event->sheet->getStyle('A6:M6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				]); 
				
				
			/* 	$event->sheet->getStyle('A11:K11')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        'color' => ['argb' => '#000000'],
                    ],
					'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'dff0d8',
                         ],           
                    ]
				 
				    
				]); */
				 
            
	 }
        ];
    }
	
    function __construct($fromdate1,$todate1,$order_type1,$customer1,$warehouse1,$report_type1) {
        $this->fromdate = $fromdate1;
        $this->todate = $todate1;
        $this->order_type = $order_type1;
        $this->customer = $customer1;
        $this->warehouse = $warehouse1;
        $this->report_type = $report_type1;
		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
 
        $final_data   = array();
		$agent_name   = array(); 
		$agent_id     = array(); 
		$order_number = array();
		$date         = array();
		$customers    = array();
		$total        = array();
		$status       = array();
        $material_c   = array();
        $material_d   = array();
        $unit         = array();
        $unit_price   = array();
        $quantity     = array();
        $total        = array();
        $final_total  = 0;
 
        $report_type = $this->report_type;
        $order_type  = $this->order_type;
        $todate      = $this->todate;
		$fromdate    = $this->fromdate;
        $customer    = $this->customer;
		$warehouse   = $this->warehouse;
 
		if($report_type == 1)
		{

			if($order_type == 3){

				$query = DB::table('tbl_company_order_header as header')
					->select(
						'header.id',
						'header.total_order_value',
						'header.status',
						'header.company_order_number',
						'header.created_at',
						'header.is_deliver',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_customer_type.customer_type_name',
						'tbl_customer_type.customer_type_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_customer_type', 'header.distribution_type_id', '=', 'tbl_customer_type.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id');
					if ($fromdate) {
						$query->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query->whereIn('header.customer_id', explode(",", $customer));
					}
					if ($warehouse) {
						$query->whereIn('header.warehouse_id', explode(",", $warehouse));
					}
					$get_data1 =$query->get();   
				 
			}
			else if($order_type == 1)
			{
				  $query = DB::table('tbl_purchase_order_header as header')
						->select(
							'header.id',
							'header.status',
							'header.total_invoice_value',
							'header.purchase_order_number',
							'header.created_at',
							'tbl_customer.customer_name',
							'tbl_customer.customer_code',
							'tbl_currency_type.currency_notation'
						)
						->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
						->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id');
						if ($fromdate) {
							$query->whereDate('header.created_at', '>=', $fromdate);
						}
						if ($todate) {
							$query->whereDate('header.created_at', '<=', $todate);
						}
						if ($customer) {
							$query->whereIn('header.distributor_id', explode(",", $customer));
						}
						if ($warehouse) {
							$query->whereIn('header.warehouse_id', explode(",", $warehouse));
						}
						 
						$get_data1 =$query->get();
				 
			}
			else
			{
 
				$query1 = DB::table('tbl_company_order_header as header')
					->select(
						'header.id',
						'header.total_order_value as total',
						'header.company_order_number as order_number',
						'header.created_at',
						'header.status',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id');
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query1->whereIn('header.customer_id', explode(",", $customer));
					}
					if ($warehouse) {
						$query1->whereIn('header.warehouse_id', explode(",", $warehouse));
					}
								
			   $query2 = DB::table('tbl_purchase_order_header as header')
					->select(
						'header.id',
						'header.total_invoice_value as total',
						'header.purchase_order_number as order_number',
						'header.created_at',
						'header.status',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id');
					if ($fromdate) {
						$query2->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query2->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query2->whereIn('header.distributor_id', explode(",", $customer));
					}
					if ($warehouse) {
						$query2->whereIn('header.warehouse_id', explode(",", $warehouse));
					}

			    $get_data1 = $query1->union($query2)->get();
  
			}
    
   		}
		elseif($report_type == 2)
		{

				$material_c = array();
				$material_d = array();
				$unit = array();
				$unit_price = array();
				$quantity = array();
				$total = array();
				$final_total = 0;
 
			
		if($order_type == 3){

			$query = DB::table('tbl_company_order_header as header')
				->select(
					'detail.id', 
					'header.status', 
					'header.company_order_number', 
					'material.material_code', 
					'material.material_name',
					'uom.unit_notation', 
					'detail.unite_price', 
					'detail.material_id', 
					'detail.quantity', 
					'detail.uom_id', 
					'detail.total', 
					'header.created_at', 
					'header.total_order_value',
					'header.is_deliver', 
					'tbl_customer.customer_name', 
					'tbl_customer.customer_code',
					'tbl_customer_type.customer_type_name', 
					'tbl_customer_type.customer_type_code',
					'tbl_currency_type.currency_notation'
				)
				->leftJoin('tbl_company_order_detail as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_customer_type', 'header.distribution_type_id', '=', 'tbl_customer_type.id')
				->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom_id', '=', 'uom.id');
				if ($fromdate) {
					$query->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query->whereIn('header.customer_id', explode(",", $customer));
				}
				  
			 $get_data1 =$query->get();
			 
		}
		else if($order_type == 1)
		{
			 
				$get_data1 = DB::table('tbl_purchase_order_header as header')
					->select(
						'detail.id',
						'header.purchase_order_number',
						'header.status',
						'material.material_code',
						'material.material_name',
						'uom.unit_notation',
						'detail.unite_price',
						'detail.material_id',
						'detail.quantity',
						'detail.uom',
						'detail.total',
						'header.created_at',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_purchase_order_details as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id');
					if ($fromdate) {
						$query->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query->whereIn('header.distributor_id', explode(",", $customer));
					}
					if ($warehouse) {
						$query->whereIn('header.warehouse_id', explode(",", $warehouse));
					} 
				 $get_data1 =$query->get();
 
		}
		else
		{

			$query1 = DB::table('tbl_company_order_header as header')
				->select([
					'detail.id', 
					'header.status', 
					'header.company_order_number as order_number', 
					'material.material_code', 
					'material.material_name',
					'uom.unit_notation', 
					'detail.unite_price', 
					'detail.material_id', 
					'detail.quantity',
					'detail.uom_id', 
					'detail.total', 
					'header.created_at', 
					'tbl_customer.customer_name', 
					'tbl_customer.customer_code',
					'tbl_currency_type.currency_notation'
				])
				->leftJoin('tbl_company_order_detail as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom_id', '=', 'uom.id');
				if ($fromdate) {
					$query1->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query1->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query1->whereIn('header.customer_id', explode(",", $customer));
				}

		    $query2 = DB::table('tbl_purchase_order_header as header')
				->select([
					'detail.id', 
					'header.status', 
					'header.purchase_order_number as order_number', 
					'material.material_code', 
					'material.material_name',
					'uom.unit_notation', 
					'detail.unite_price', 
					'detail.material_id', 
					'detail.quantity',
					'detail.uom as uom_id',
					'detail.total', 
					'header.created_at', 
					'tbl_customer.customer_name', 
					'tbl_customer.customer_code',
					'tbl_currency_type.currency_notation'
				])
				->leftJoin('tbl_purchase_order_details as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id');
				if ($fromdate) {
					$query2->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query2->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query2->whereIn('header.distributor_id', explode(",", $customer));
				}
				if ($warehouse) {
					$query2->whereIn('header.warehouse_id', explode(",", $warehouse));
				} 
			 
			$get_data1 = $query1->union($query2)->get();
 
		}
	  }
	    return view('export.report.sales_order_report_export',compact('report_type','order_number','date','customers','material_c','material_d','unit','unit_price','quantity','total','status','final_total', 'agent_id','get_data1'));			    
    
    
    }
	
 }
