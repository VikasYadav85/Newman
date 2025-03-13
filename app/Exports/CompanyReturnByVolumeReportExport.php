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

class CompanyReturnByVolumeReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
 
	protected $customer_type;
	protected $order_type;
	protected $customer;
	protected $warehouse;
	protected $fromdate;
	protected $todate;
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
                   
                $event->sheet->getStyle('A6:D6')->applyFromArray ([
				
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
	//$request->fromdate1,$request->todate1,$request->report_with1,$request->region1,$request->subregion1,$request->route1
    function __construct($fromdate1,$todate1,$order_type1,$customer1,$warehouse1) {
          // dd($fromdate1,$todate1,$order_type1,$customer1,$warehouse1);  
          $this->fromdate1 = $fromdate1;
		  $this->todate1 = $todate1;
          $this->order_type1 = $order_type1;
          $this->customer1 = $customer1;
          $this->warehouse1 = $warehouse1; 
    } 
    /** 
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {  
	
	if($this->order_type1==3){
			
		$final_data  		= array();
		$agent_name_cust  	= array(); 
		$agent_name     	= array(); 
		$agent_id_cust     	= array(); 
		$agent_id     		= array(); 
		 
		$date 				= array();
		$customers 			= array(); 
		$status 			= array(); 
		$material_c 		= array();
		$material_d 		= array();
		$unit 				= array();
		$unit_price 		= array();
		$base_qty 			= array();
		$total 				= array();
		$final_total 		= 0;
		
		$data= explode(',',$this->customer1);   
			 //dd($data);
			
		$get_data= DB::table('tbl_customer')
		  ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id') 
		  ->where('tbl_customer.status','=','active')
		  ->whereIn('tbl_customer.id',$data)->get(); 
		 // dd($get_data);
		  foreach($get_data as $key=> $tbl_customere)
		{
		  $agent_name_cust[$tbl_customere->id] = $tbl_customere->customer_name;
		  $agent_id_cust[]=$tbl_customere->id; 
		   //dd($agent_id_cust);
		}  
		
		$get_data1 = DB::select("SELECT detail.id,  material.material_code, material.material_name, 
			uom.unit_notation ,detail.gross_total,detail.material_id, detail.uom_id, detail.total, header.created_at, header.total_gross,tbl_currency_type.currency_notation,customer.customer_code as cust_code,
		  customer.customer_name,customer.id,header.customer_id,
			SUM(detail.base_qty) as base_qty
			FROM `tbl_return_order_header` as header
			LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id  
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_customer as customer on header.customer_id=customer.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			WHERE  date(header.created_at) >= '".$this->fromdate1."' AND  date(header.created_at) <= '".$this->todate1."' AND header.customer_type='1' AND header.customer_id in (".implode(',',$agent_id_cust).") GROUP BY detail.material_id");
			 // dd($get_data1);   
			foreach($get_data1 as $key=> $warehous)
			{
			 
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name; 
				$total_gross[$key] = $warehous->base_qty;
				$currency_notation[$key] = $warehous->unit_notation; 
				$final_total += $warehous->base_qty;  
 
				$agent_id[]=$key;
			}   
		} //Order Type 1 condition close  
		
		else if($this->order_type1 == 1){
			if($this->warehouse1 != 's'){ 
			$final_data  		= array();
		$agent_name_cust  	= array(); 
		$agent_name     	= array(); 
		$agent_id_cust     	= array(); 
		$agent_id     		= array(); 
		 
		$date 				= array();
		$customers 			= array(); 
		$status 			= array(); 
		$material_c 		= array();
		$material_d 		= array();
		$unit 				= array();
		$unit_price 		= array();
		$base_qty 			= array();
		$total 				= array();
		$final_total 		= 0;
			$data= explode(',',$this->warehouse1);   
			 //dd($data);
			
		$get_data= DB::table('tbl_warehouse')
		  ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id') 
		  ->where('tbl_warehouse.status','=','active')
		  ->whereIn('tbl_warehouse.id',$data)->get(); 
		 // dd($get_data);
		  foreach($get_data as $key=> $tbl_warehouseee)
		{
		  $agent_name_cust[$tbl_warehouseee->id] = $tbl_warehouseee->warehouse_name;
		  $agent_id_cust[]=$tbl_warehouseee->id; 
		   //dd($agent_id_cust);
		}   
		$get_data1 = DB::select("SELECT detail.id,  material.material_code, material.material_name, 
			uom.unit_notation ,detail.gross_total,detail.material_id, detail.uom_id, detail.total, header.created_at, header.total_gross,tbl_currency_type.currency_notation,warehouse.warehouse_code as ware_code,
		  warehouse.warehouse_name,warehouse.id,header.warehouse_id,
			SUM(detail.base_qty) as base_qty
			FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id  
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_warehouse as warehouse on header.warehouse_id=warehouse.id  
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			WHERE  date(header.created_at) >= '".$this->fromdate1."' AND  date(header.created_at) <= '".$this->todate1."' AND header.order_type='1' AND header.warehouse_id in (".implode(',',$agent_id_cust).") GROUP BY detail.material_id");
			 // dd($get_data1);   
			foreach($get_data1 as $key=> $warehous) 
			{
			 
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name; 
				$total_gross[$key] = $warehous->base_qty;
				$currency_notation[$key] = $warehous->unit_notation; 
				$final_total += $warehous->base_qty;  
 
				$agent_id[]=$key;
			}  
			}  //filter by warehouse end 
			
			else{
		$final_data  		= array();
		$agent_name_cust  	= array(); 
		$agent_name     	= array(); 
		$agent_id_cust     	= array(); 
		$agent_id     		= array(); 
		 
		$date 				= array();
		$customers 			= array(); 
		$status 			= array(); 
		$material_c 		= array();
		$material_d 		= array();
		$unit 				= array();
		$unit_price 		= array();
		$base_qty 			= array();
		$total 				= array();
		$final_total 		= 0;
				$data= explode(',',$this->customer1);   
			 //dd($data);
			
		$get_data= DB::table('tbl_customer')
		  ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id') 
		  ->where('tbl_customer.status','=','active')
		  ->whereIn('tbl_customer.id',$data)->get(); 
		 // dd($get_data);
		  foreach($get_data as $key=> $tbl_customere)
		{
		  $agent_name_cust[$tbl_customere->id] = $tbl_customere->customer_name;
		  $agent_id_cust[]=$tbl_customere->id; 
		   //dd($agent_id_cust);
		}  
		
		$get_data1 = DB::select("SELECT detail.id,  material.material_code, material.material_name, 
			uom.unit_notation ,detail.gross_total,detail.material_id,detail.uom, detail.total, header.created_at, header.total_gross,tbl_currency_type.currency_notation,customer.customer_code as cust_code,
		  customer.customer_name,customer.id,header.customer_id,
			SUM(detail.base_qty) as base_qty 
			FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id  
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_customer as customer on header.customer_id=customer.id  
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			WHERE  date(header.created_at) >= '".$this->fromdate1."' AND  date(header.created_at) <= '".$this->todate1."' AND header.order_type='1' AND header.customer_id in (".implode(',',$agent_id_cust).") GROUP BY detail.material_id");
			   //dd($get_data1);  
			foreach($get_data1 as $key=> $warehous)
			{ 
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name; 
				$total_gross[$key] = $warehous->base_qty;
				$currency_notation[$key] = $warehous->unit_notation; 
				$final_total += $warehous->base_qty;  
 
				$agent_id[]=$key;
			}  
			} // Distributor Customer Filter end 
		} // distributor filter End
		
		else{
			
		$final_data  		= array();
		$agent_name_cust  	= array(); 
		$agent_name     	= array(); 
		$agent_id_cust     	= array(); 
		$agent_id     		= array(); 
		$total_gross     	= array(); 
		$currency_notation  = array();  
		$date 				= array();
		$customers 			= array(); 
		$status 			= array(); 
		$material_c 		= array();
		$material_d 		= array();
		$unit 				= array();
		$unit_price 		= array();
		$base_qty 			= array();
		$total 				= array();
		$final_total 		= 0;
			 $data= explode(',',$this->customer1);   
			  //dd($data); 
		     $get_data= DB::table('tbl_customer')
		  ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id') 
		  ->where('tbl_customer.status','=','active')
		  ->whereIn('tbl_customer.id',$data)->get(); 
		  // dd($get_data);
		  foreach($get_data as $key=> $tbl_customere)
		{
		  $agent_name_cust[$tbl_customere->id] = $tbl_customere->customer_name;
		  $agent_id_cust[]=$tbl_customere->id; 
		   //dd($agent_id_cust);
		 }   
		 
		  $get_data1 = DB::select("SELECT 
			 details_data.material_id,
			 details_data.mcode,
			 details_data.mname,
			 details_data.created_at,
			 details_data.for_customer,
			 details_data.unit_notation,
		     SUM(details_data.qty) as qty
			 FROM
			 (SELECT detail.id as id ,detail.material_id as material_id, material.material_code as mcode, material.material_name as mname , header.created_at , header.customer_id as for_customer, uom.unit_notation as unit_notation, detail.base_qty as qty FROM `tbl_return_order_header` as header LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id LEFT JOIN tbl_material_master as material on detail.material_id = material.id LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id WHERE header.customer_id in (".implode(',',$agent_id_cust).") AND header.customer_type='1' 
				UNION
			SELECT detail.id as id ,detail.material_id as material_id , material.material_code as mcode, material.material_name as mname, header.created_at , header.customer_id as for_customer, uom.unit_notation as unit_notation,detail.base_qty as qty  FROM `tbl_purchase_return_header` as header LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id LEFT JOIN tbl_material_master as material on detail.material_id = material.id LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id Where header.customer_id in (".implode(',',$agent_id_cust).")  AND header.order_type='1')
			
			as details_data WHERE date(details_data.created_at) >= '".$this->fromdate1."' AND date(details_data.created_at) <= '".$this->todate1."' GROUP BY details_data.material_id");
			 
			     
			//Union Query End  
			     
			        //dd($get_data1);  
			foreach($get_data1 as $key=> $warehous)
			{ 
				$material_c[$key] = $warehous->mcode;
				$material_d[$key] = $warehous->mname; 
				$total_gross[$key] = $warehous->qty;
				$currency_notation[$key] = $warehous->unit_notation; 
				$final_total += $warehous->qty;
				 $mat_id[$key] = $warehous->material_id;				
				$agent_id[]=$key;
			}  
         
		} // Select All Order Type
	 
	 return view('export.report.company_return_by_volume_report_export',compact('material_c','total_gross','currency_notation','material_d','agent_id','final_total'));   
  }
	
 }
     