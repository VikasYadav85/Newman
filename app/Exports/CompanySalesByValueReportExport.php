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

class CompanySalesByValueReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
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
				 }
        ];
    }
	 
    function __construct($fromdate1,$todate1,$order_type1,$customer1,$warehouse1) {
          // dd($todate1);  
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
		    //dd($customer); 
		if($this->order_type1 ==3){
			
		$final_data  		= array();			$date 				= array();
		$agent_name_cust  	= array(); 			$customers 			= array(); 
		$agent_name     	= array(); 			$status 			= array();  
		$agent_id_cust     	= array(); 			$material_c 		= array();
		$agent_id     		= array(); 			$material_d 		= array();
		$unit 				= array();			$unit_price 		= array();
		$quantity 			= array();			$total 				= array();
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
		
		// $get_data1 = DB::select("SELECT detail.id,  material.material_code, material.material_name, 
		// 	uom.unit_notation , SUM(detail.gross_total) as total ,detail.material_id, detail.quantity,detail.uom,header.created_at, header.total_gross,tbl_currency_type.currency_notation,customer.customer_code as cust_code,
		//     customer.customer_name,customer.id,header.customer
			
		// 	FROM `tbl_company_invoice_header` as header
		// 	LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id  
		// 	LEFT JOIN tbl_currency_type on header.currency = tbl_currency_type.id
		// 	LEFT JOIN tbl_customer as customer on header.customer=customer.id
		// 	LEFT JOIN tbl_material_master as material on detail.material_id = material.id
		// 	LEFT JOIN tbl_unit_of_measurement as uom on detail.uom = uom.id
		// 	WHERE  date(header.created_at) >= '".$this->fromdate1."'
		// 	AND  date(header.created_at) <= '".$this->todate1."' 
		// 	AND header.customer in (".implode(',',$agent_id_cust).")
		// 	AND header.customer_type = '1'
		// 	GROUP BY detail.material_id ");
		$get_data1 = DB::table('tbl_company_invoice_header as header')
    ->select(
        'detail.id',
        'material.material_code',
        'material.material_name',
        'uom.unit_notation',
        DB::raw('SUM(detail.gross_total) as total'),
        'detail.material_id',
        'detail.quantity',
        'detail.uom',
        'header.created_at',
        'header.total_gross',
        'tbl_currency_type.currency_notation',
        'customer.customer_code as cust_code',
        'customer.customer_name',
        'customer.id as customer_id',
        'header.customer'
    )
    ->leftJoin('tbl_company_invoice_details as detail', 'header.id', '=', 'detail.header_id')
    ->leftJoin('tbl_currency_type', 'header.currency', '=', 'tbl_currency_type.id')
    ->leftJoin('tbl_customer as customer', 'header.customer', '=', 'customer.id')
    ->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
    ->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
    ->whereDate('header.created_at', '>=', $this->fromdate1)
    ->whereDate('header.created_at', '<=', $this->todate1)
    ->whereIn('header.customer', $agent_id_cust)
    ->where('header.customer_type', '1')
    ->groupBy('detail.material_id')
    ->get();

		     
			foreach($get_data1 as $key=> $warehous)
			{
			 
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name; 
				$total_gross[$key] = $warehous->total; 
				$currency_notation[$key] = $warehous->currency_notation; 
				$final_total += $warehous->total;  
 
				$agent_id[]=$key;
			}  

        //   dd($dl_details1);
			    
		} //Order Type 3 condition close  
		
		else if($this->order_type1 == 1){
			
			if($this->warehouse1 != 's'){ 
		$final_data  		= array();			$date 				= array();
		$agent_name_cust  	= array(); 			$customers 			= array(); 
		$agent_name     	= array(); 			$status 			= array(); 
		$agent_id_cust     	= array(); 			$material_c 		= array();
		$agent_id     		= array(); 			$material_d 		= array();
		$unit 				= array();			$unit_price 		= array();
		$quantity 			= array();			$total 				= array();
		$final_total 		= 0;
		
			$data= explode(',',$this->warehouse1);   
			 // dd($data);
			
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
		$get_data1 = DB::select("
		SELECT detail.id,  material.material_code, material.material_name, 
			uom.unit_notation ,detail.gross_total,detail.material_id, detail.quantity,detail.uom, SUM(detail.total) as total, header.created_at, header.total_gross,tbl_currency_type.currency_notation,warehouse.warehouse_code as ware_code,
		    warehouse.warehouse_name,warehouse.id,header.warehouse_id
			
			FROM `tbl_invoice_verification_header` as header
			LEFT JOIN tbl_invoice_verification_details as detail on header.id = detail.header_id  
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_warehouse as warehouse on header.warehouse_id=warehouse.id  
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom = uom.id
			WHERE  date(header.created_at) >= '".$this->fromdate1."' AND  date(header.created_at) <= '".$this->todate1."' AND header.warehouse_id in (".implode(',',$agent_id_cust).") AND header.order_type = '1' GROUP BY detail.material_id 
			");
			 // dd($get_data1);     
			foreach($get_data1 as $key=> $warehous) 
			{ 
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name; 
				$total_gross[$key] = $warehous->total;
				$currency_notation[$key] = $warehous->currency_notation; 
				$final_total += $warehous->total;   
				$agent_id[]=$key;
			} 
        //   dd($dl_details1);
			 
			}  //filter by warehouse end 
			
			else{
				//dd($customer);
			$final_data  		= array();			$date 				= array();
			$agent_name_cust  	= array(); 			$customers 			= array(); 
			$agent_name     	= array(); 			$status 			= array(); 
			$agent_id_cust     	= array(); 			$material_c 		= array();
			$agent_id     		= array(); 			$material_d 		= array();
			$unit 				= array();			$unit_price 		= array();
			$quantity 			= array();			$total 				= array();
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
		
		$get_data1 = DB::select("
		SELECT detail.id,  material.material_code, material.material_name, 
			uom.unit_notation ,detail.gross_total,detail.material_id, detail.quantity,detail.uom, SUM(detail.total) as total, header.created_at, header.total_gross,tbl_currency_type.currency_notation,customer.customer_code as cust_code,
		    customer.customer_name,customer.id,header.distributor_id
			
			FROM `tbl_invoice_verification_header` as header
			LEFT JOIN tbl_invoice_verification_details as detail on header.id = detail.header_id  
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_customer as customer on header.distributor_id=customer.id  
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom = uom.id
			WHERE  date(header.created_at) >= '".$this->fromdate1."' 
			AND  date(header.created_at) <= '".$this->todate1."' 
			AND header.distributor_id in (".implode(',',$agent_id_cust).") 
			AND header.order_type = '1'
			GROUP BY detail.material_id 
			");
			   //dd($get_data1);  
			foreach($get_data1 as $key=> $warehous)
			{ 
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name; 
				$total_gross[$key] = $warehous->total;
				$currency_notation[$key] = $warehous->currency_notation; 
				$final_total += $warehous->total;  
 
				$agent_id[]=$key;
			}  
        //   dd($dl_details1);
			 
			} // Distributor Customer Filter end 
		} // distributor filter End
		
			else{
				
			$final_data  		= array();			$date 				= array();
			$agent_name_cust  	= array(); 			$customers 			= array(); 
			$agent_name     	= array(); 			$status 			= array(); 
			$agent_id_cust     	= array(); 			$material_c 		= array();
			$agent_id     		= array(); 			$material_d 		= array();
			$unit 				= array();			$unit_price 		= array();
			$quantity 			= array();			$total 				= array();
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
		
		//Union Query Start  
		$get_data1 = Db::table('detail')->select(
			'details_data.id',
			'details_data.material_id',
			'details_data.mcode',
			'details_data.mname',
			DB::raw('SUM(details_data.total) as total'),
			'details_data.created_at',
			'details_data.for_customer',
			'details_data.currency_notation'
		)
		->from(DB::raw('(SELECT 
				detail.id as id,
				detail.material_id as material_id,
				material.material_code as mcode,
				material.material_name as mname,
				detail.total as total,
				header.created_at as created_at,
				header.customer as for_customer,
				currency.currency_notation as currency_notation 
			FROM tbl_company_invoice_details as detail
			LEFT JOIN tbl_company_invoice_header as header on detail.header_id = header.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			LEFT JOIN tbl_currency_type as currency on header.currency = currency.id
			WHERE header.customer in ('.$this->customer1.') AND header.customer_type = \'1\'
			UNION  
			SELECT 
				detail.id as id,
				detail.material_id as material_id,
				material.material_code as mcode,
				material.material_name as mname,
				detail.total as total,
				header.created_at as created_at,
				header.distributor_id as for_customer, 
				currency.currency_notation as currency_notation     
			FROM tbl_invoice_verification_details as detail
			LEFT JOIN tbl_invoice_verification_header as header on detail.header_id = header.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			LEFT JOIN tbl_currency_type as currency on  header.currency_id = currency.id
			WHERE header.distributor_id in ('.$this->customer1.') AND header.order_type = \'1\'
			) as details_data'))
		->whereRaw('date(details_data.created_at) >= ?', [$this->fromdate1])
		->whereRaw('date(details_data.created_at) <= ?', [$this->todate1])
		->groupBy('details_data.material_id')
		->get();
		//  $get_data1 = DB::select(" 
		 
		//  SELECT 
		// details_data.id,
		// details_data.material_id,
		// details_data.mcode,
		 
		// details_data.mname,
		// SUM(details_data.total)			as 	total,
		// details_data.created_at,
		 
		// details_data.for_customer,
		// details_data.currency_notation     
		 
		// FROM( 
		// SELECT
		// detail.id 							as	id ,
		// detail.material_id 					as	material_id ,
		// material.material_code 				as 	mcode,
		 
		// material.material_name 				as 	mname,
		// detail.total 					as 	total,
		// header.created_at			 		as	created_at,
	 
		// header.customer						as	for_customer,
		// currency.currency_notation			as	currency_notation 
	
		// FROM `tbl_company_invoice_header` as header
		// LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id 
		// LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
		// LEFT JOIN tbl_currency_type as currency on header.currency = currency.id
		
		// WHERE header.customer  in  (".implode(',',$agent_id_cust).")   AND header.customer_type = '1'
		
		// UNION  
		
		// SELECT 
		// detail.id 							as	id ,
		// detail.material_id 					as	material_id ,
		// material.material_code 				as 	mcode,
		 
		// material.material_name 				as 	mname,
		//  detail.total 					as 	total,
		// header.created_at					as	created_at,
		 
		// header.distributor_id				as	for_customer, 
		// currency.currency_notation			as	currency_notation     
		
		// FROM `tbl_invoice_verification_header` as header
		// LEFT JOIN tbl_invoice_verification_details as detail on header.id = detail.header_id 
		// LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
		// LEFT JOIN tbl_currency_type as currency on header.currency_id = currency.id
		
		// WHERE header.distributor_id  in  (".implode(',',$agent_id_cust).")   
		// 	AND header.order_type = '1'
		//  ) 
		// as details_data   
	 
		// WHERE 
		// date(details_data.created_at) >= '".$this->fromdate1."' 
		// AND date(details_data.created_at) <= '".$this->todate1."' 
		//   GROUP BY details_data.material_id 
		  
		//  "); 
			//Union Query End  
			 //dd($get_data1);     
			foreach($get_data1 as $key=> $warehous)
			{ 
				$material_c[$key] = $warehous->mcode;
				$material_d[$key] = $warehous->mname; 
				$total_gross[$key] = $warehous->total;
				$currency_notation[$key] = $warehous->currency_notation; 
				$final_total += $warehous->total;   
				$agent_id[]=$key;
			}  
         //  dd($agent_id);
			 
		} // Select All Order Type 
		     
	 return view('export.report.company_report_export_sales_by_value',compact('material_c','total_gross','currency_notation','material_d','agent_id','final_total'));   
  }
	
 }
   