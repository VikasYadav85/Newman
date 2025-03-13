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

class SalesInvoiceReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
	protected $fromdate1;
	protected $todate1;
	protected $customer_type1;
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
				  
	 }
        ];
    }
	
    function __construct($fromdate1,$todate1,$customer_type1,$customer1,$warehouse1,$report_type1) {
        $this->fromdate = $fromdate1;
        $this->todate = $todate1;
        $this->customer_type = $customer_type1;
        $this->customer = $customer1;
        $this->warehouse = $warehouse1;
        $this->report_type = $report_type1;
		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
 
        $final_total = 0;

        $report_type = $this->report_type;
        $fromdate = $this->fromdate;
        $todate = $this->todate;
        $customer_type = $this->customer_type;
        $customer = $this->customer;
        $warehouse = $this->warehouse;

		if($report_type == 1)
		{
			 
            if($customer_type ==3){ 

				$query = DB::table('tbl_company_invoice_header as header')
					->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
					->leftJoin('tbl_warehouse', 'header.warehouse', '=', 'tbl_warehouse.id')
					->select(
						'header.id',
						'header.company_invoice_number',
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_warehouse.warehouse_code',
						'tbl_warehouse.warehouse_name'
					);
					if ($fromdate) {
						$query->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query->whereIn('header.customer', explode(",", $customer));
					}
				 $get_data1 =$query->get();
			 
   		}
		elseif($customer_type ==1)
		{ 
			$query = DB::table('tbl_invoice_verification_header as header')
				->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_warehouse', 'header.warehouse_id', '=', 'tbl_warehouse.id')
				->select('header.id', 'header.invoice_code', 'header.created_at', 'header.total_invoice_value',
						'tbl_customer.customer_name', 'tbl_customer.customer_code',
						'tbl_warehouse.warehouse_code', 'tbl_warehouse.warehouse_name');
				  
				if ($fromdate) {
					$query->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query->whereIn('header.distributor_id', explode(",", $customer));
				}
			   $get_data1 =$query->get();
			  
   		}
		
		else{

			$query = DB::table('tbl_company_invoice_header as header')
				->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
				->leftJoin('tbl_warehouse', 'header.warehouse', '=', 'tbl_warehouse.id')
				->select(
					'header.id',
					DB::raw('header.company_invoice_number as invoice_number'),
					'header.created_at',
					'header.total_invoice_value',
					'tbl_customer.customer_name',
					'tbl_customer.customer_code',
					'tbl_warehouse.warehouse_code',
					'tbl_warehouse.warehouse_name'
				);
				if ($fromdate) {
					$query->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query->whereIn('header.customer', explode(",", $customer));
				}

				$query1 = DB::table('tbl_invoice_verification_header as header')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_warehouse', 'header.warehouse_id', '=', 'tbl_warehouse.id')
					->select(
						'header.id',
						DB::raw('header.invoice_code as invoice_number'),
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_warehouse.warehouse_code',
						'tbl_warehouse.warehouse_name'
					);
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query1->whereIn('header.distributor_id', explode(",", $customer));
					}
					 
				$get_data1 = $query->union($query1)->get();
			 
		   }
		 
		}
		elseif($report_type == 2)
		{
 
			$final_total = 0;
			
            if($customer_type ==3){
				$query1 = DB::table('tbl_company_invoice_header as header')
				->leftJoin('tbl_company_invoice_details as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
				->select(
					'detail.id',
					'header.company_invoice_number',
					'material.material_code',
					'material.material_name',
					'uom.unit_notation',
					'detail.unite_price',
					'detail.quantity',
					'detail.total',
					'header.created_at',
					'header.total_invoice_value',
					'tbl_customer.customer_name',
					'tbl_customer.customer_code'
				);
				if ($fromdate) {
					$query1->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query1->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query1->whereIn('header.customer', explode(",", $customer));
				}
			 
				$get_data1 = $query1->get();
			  
		}
		 
	     elseif($customer_type ==1){

				$customerIds = explode(',', $customer);

				$query1 = DB::table('tbl_invoice_verification_header as header')
					->leftJoin('tbl_invoice_verification_details as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
					->select(
						'detail.id',
						'header.invoice_code',
						'material.material_code',
						'material.material_name',
						'uom.unit_notation',
						'detail.unit_price',
						'detail.quantity',
						'detail.total',
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code'
					);
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query1->whereIn('header.distributor_id', explode(",", $customer));
					}
 
					$get_data1 = $query1->get();
 
		}
		else{

			$query1 = DB::table('tbl_company_invoice_header as header')
				->leftJoin('tbl_company_invoice_details as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
				->select(
					'detail.id',
					DB::raw('header.company_invoice_number as invoice_number'),
					'material.material_code',
					'material.material_name',
					'uom.unit_notation',
					DB::raw('detail.unite_price as unit'),
					DB::raw('detail.quantity as qty'),
					'detail.total',
					'header.created_at',
					'header.total_invoice_value',
					'tbl_customer.customer_name',
					'tbl_customer.customer_code'
				);
				if ($fromdate) {
					$query1->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query1->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query1->whereIn('header.customer', explode(",", $customer));
				}
 
				$query2 = DB::table('tbl_invoice_verification_header as header')
					->leftJoin('tbl_invoice_verification_details as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
					->select(
						'detail.id',
						DB::raw('header.invoice_code as invoice_number'),
						'material.material_code',
						'material.material_name',
						'uom.unit_notation',
						DB::raw('detail.unit_price as unit'),
						DB::raw('detail.quantity as qty'),
						'detail.total',
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code'
					);
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query1->whereIn('header.distributor_id', explode(",", $customer));
					}
					 
				 
				$get_data1 = $query1->union($query2)->get();
  
		    }
		 
		}

	    return view('export.report.sales_invoice_report_export',compact('report_type','final_total','get_data1'));			    
    
    
    }
	
 }
