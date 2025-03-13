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

class CompanyReturnOrderReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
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
 
        $final_data  = array();
		$agent_name     = array(); 
		$agent_id     = array(); 
		$order_number = array();
		$date = array();
		$customers = array();
		//$customer_t = array();
		$total = array();
		$status = array();
		
		
	
        $material_c = array();
        $material_d = array();
        $unit = array();
        $unit_price = array();
        $quantity = array();
        $reason_good = array();
        $currency_n = array();
        $reason_g = array();
        $total = array();
        $final_total = 0;
		$status = array();
	
         $report_type = $this->report_type; 
		 $order_type = $this->order_type; 
		 $todate = $this->todate;
		 $fromdate = $this->fromdate; 
		 $customer = $this->customer;
		 $warehouse = $this->warehouse;


       if($report_type == 1)
		{

			if($order_type == 3){ 
			
			$get_data1 = DB::select("SELECT header.id, header.status,header.created_at,header.return_order_number,header.delevary_date, header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,

			tbl_currency_type.currency_notation	FROM `tbl_return_order_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			// dd($get_data1);
			

		  	foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
			  $order_number[$warehous->id] = $warehous->return_order_number;
			  $date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
			 // $customer_t[$warehous->id] = $warehous->customer_type;
			  $customers[$warehous->id] = $warehous->customer_code .' - '. $warehous->customer_name;
			  $total[$warehous->id] =  number_format($warehous->total_order_value,2);
			  $status[$warehous->id] = $warehous->status;

			  $agent_id[]=$warehous->id;
			} 
			}
			
			else if($order_type == 1){ 
				if($warehouse == 's'){
			$get_data1 = DB::select("SELECT header.id, header.is_deliver,header.created_at,header.purchase_return_code,header.delevary_date, header.total_order_value,tbl_customer.customer_name, tbl_customer.customer_code,tbl_warehouse.warehouse_name, tbl_warehouse.warehouse_code,
			tbl_currency_type.currency_notation FROM `tbl_purchase_return_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_warehouse on header.warehouse_id = tbl_warehouse.id 
			 LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			  //dd($get_data1); 
				}else{
					
					$get_data1 = DB::select("SELECT header.id, header.is_deliver,header.created_at,header.purchase_return_code,header.delevary_date, header.total_order_value,tbl_customer.customer_name, tbl_customer.customer_code,tbl_warehouse.warehouse_name, tbl_warehouse.warehouse_code,
			tbl_currency_type.currency_notation FROM `tbl_purchase_return_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_warehouse on header.warehouse_id = tbl_warehouse.id 
			 LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.") AND header.warehouse_id in (".$warehouse.")");
				}

		  	foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
			  $order_number[$warehous->id] = $warehous->purchase_return_code;
			  $date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
			 // $customer_t[$warehous->id] = $warehous->customer_type;
			  $customers[$warehous->id] = $warehous->customer_code .' - '. $warehous->customer_name;
			  $total[$warehous->id] =  number_format($warehous->total_order_value,2);
			  $status[$warehous->id] = $warehous->is_deliver;

			  $agent_id[]=$warehous->id;
			} 
			} 
			else { 
			
			$get_data1 = DB::select("SELECT header.id, header.status,header.created_at,header.return_order_number as order_number,header.delevary_date, header.total_order_value as total,
			 tbl_customer.customer_name, tbl_customer.customer_code,

			tbl_currency_type.currency_notation	FROM `tbl_return_order_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")
			
			 UNION
			 
			 SELECT header.id, header.is_deliver as status,header.created_at,header.purchase_return_code as order_number,header.delevary_date, header.total_order_value as total,tbl_customer.customer_name, tbl_customer.customer_code,
			tbl_currency_type.currency_notation FROM `tbl_purchase_return_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			 LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");  
			
			     // dd($get_data1); 
		 
			$i = 1;
				foreach($get_data1 as $key=> $warehous)
				{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$i] = $warehous->order_number;
				$date[$i] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				$customers[$i] = $warehous->customer_code .' - '. ucfirst($warehous->customer_name);
				$total[$i] =  $warehous->total;
				$status[$i] = $warehous->status;
				

				$agent_id[]=$i;
				$i++;
				} 
			} 
			
			 
			  
   		}
		else if($report_type == 2)
		{
			 
			$material_c = array();
			$material_d = array();
			$unit = array();
			$unit_price = array();
			$currency_n = array();
			$reason_good = array();
			$reason_g = array(); 
			$quantity = array();
			$total = array();
			$final_total = 0;
					$status = array();
			
			if($order_type == 3){ 

			$get_data1 = DB::select("SELECT detail.id, header.return_order_number,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price,detail.return_type_id, detail.quantity, detail.total, header.delevary_date, header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			tbl_currency_type.currency_notation	FROM `tbl_return_order_header` as header
			LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_customer_type on header.distribution_type_id = tbl_customer_type.id
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			 // dd($get_data1);
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->return_order_number;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				//$customer_t[$key] = $warehous->customer_type;
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
				//$total[$key] = number_format($warehous->total_order_value,2);

				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->return_type_id;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unite_price,2);
				$quantity[$key] = number_format($warehous->quantity);
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$warehous->id] = $warehous->is_deliver;
				$agent_id[]= $key;
			} 
			} 
			
			// dd($final_total);
			// dd($order_number, $date, $customers, $total, $material_c, $material_d, $unit, $unit_price, $quantity, $total, $status, $agent_id, $final_total, $reason_good, $reason_g);

			else if($order_type == 1)
		{
			 if($warehouse == 's'){
				$get_data1 = DB::select("SELECT detail.id, header.purchase_return_code,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price,detail.return_type_id, detail.quantity, detail.total, header.delevary_date,header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			 
			tbl_currency_type.currency_notation	FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			
			     //dd($get_data1);      
			  
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->purchase_return_code;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				//$customer_t[$warehous->id] = $warehous->customer_type;
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
				//$total[$key] = number_format($warehous->total_order_value,2);

				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->return_type_id;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unite_price,2);
				$quantity[$key] = number_format($warehous->quantity);
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$key] = $warehous->is_deliver;
				$agent_id[]= $key;
			} 
			  
			  }
			  else{
				  $get_data1 = DB::select("SELECT detail.id, header.purchase_return_code,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price,detail.return_type_id, detail.quantity, detail.total, header.delevary_date,header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			 
			tbl_currency_type.currency_notation	FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.") AND header.warehouse_id in (".$warehouse.")");
			
			     //dd($get_data1);      
			  
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->purchase_return_code;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				//$customer_t[$warehous->id] = $warehous->customer_type;
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
			//	$total[$key] = number_format($warehous->total_order_value,2);

				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->return_type_id;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unite_price,2);
				$quantity[$key] = number_format($warehous->quantity);
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$key] = $warehous->is_deliver;
				$agent_id[]= $key;
			    } 
			   }
			  
			  }
			   
			  else 
		{
			 
				$get_data1 = DB::select("SELECT detail.id, header.return_order_number as order_number,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price as unit_price,detail.return_type_id as reason_good, detail.quantity, detail.total, header.delevary_date, header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			 tbl_currency_type.currency_notation	FROM `tbl_return_order_header` as header
			LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_customer_type on header.distribution_type_id = tbl_customer_type.id
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.") 
			
				UNION
				
				SELECT detail.id, header.purchase_return_code as order_number,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price as unit_price,detail.return_type_id as reason_good, detail.quantity, detail.total, header.delevary_date,header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			 
			tbl_currency_type.currency_notation	FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			
			        /* dd($get_data1);    */   
			  
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->order_number;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				//$customer_t[$warehous->id] = $warehous->customer_type;
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
				//$total[$key] = number_format($warehous->total_order_value,2);

				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->reason_good;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unit_price,2);
				$quantity[$key] = number_format($warehous->quantity);
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$key] = $warehous->is_deliver;
				$agent_id[]=$key;
			} 
			 
			   
				
			  }
			  
			 
		} 

		  // dd($report_type, $order_number, $date, $customers, $total, $material_c, $material_d, $unit, $unit_price, $quantity, $total, $status, $agent_id, $final_total);

	    return view('export.report.company_return_report_export',compact('report_type','order_number','date','customers','material_c','material_d','unit','unit_price','quantity','total','status','final_total', 'agent_id','reason_good','reason_g','currency_n'));			    
     
    }
	
 }
