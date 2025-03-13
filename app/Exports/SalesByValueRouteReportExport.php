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
class SalesByValueRouteReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {  
 
	protected $region ;
	protected $subregion ; 
	protected $customer ;
	protected $route ;
	protected $fromdate ;
	protected $todate ;
	public $agent_name     = array();
	
	public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('elitesotlab.png'));
        $drawing->setHeight(87);
        $drawing->setCoordinates('A1');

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
    function __construct($region,$subregion,$customer,$route,$fromdate,$todate ) {
             
          $this->region  = $region ;
		  $this->subregion  = $subregion ;
          $this->customer  = $customer ;
          $this->route  = $route ;
          $this->fromdate  = $fromdate ; 
          $this->todate  = $todate ; 
		  
    } 
    /** 
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    { 
	if($this->customer!='s')
	 { 
          $final_data  = array();
		 $data1 = explode(',',$this->customer);
		  $agent_name     = array(); 
		  $agent_id     = array(); 
		  $get_data1 = DB::table('tbl_customer')
		  ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
		   ->where('tbl_customer.customer_type','=',1)
		   ->where('tbl_customer.status','=','active')
		   ->whereIn('tbl_customer.id',$data1)					
		   ->get();
		    
		 foreach($get_data1 as $key=> $customer)
		  {
		   $agent_name[$customer->id] = $customer->customer_name;
		   $agent_id[]=$customer->id;
		  }
	     
		$get_sales_material_wise = DB::select("SELECT sum(d.total) as total,item.material_code as mat_code ,item.material_name,item.id,customer1.id as customer_id,currency.currency_notation
		FROM `tbl_route_invoice_details` as d
		left join tbl_route_invoice_header as h on d.header_id=h.id 
		LEFT JOIN tbl_material_master as item on d.material_code=item.id
		LEFT JOIN tbl_customer as customer1 on h.customer_name=customer1.id
		LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
	    WHERE date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND customer1.id in (".implode(',',$agent_id).") group by item.id,customer_id");
		 
		$count=count($get_sales_material_wise);
	    foreach($get_sales_material_wise as $row) 
		 {
			$final_data['item'][$row->id]  = $row->mat_code;
			$final_data['mat_name'][$row->id]  = $row->material_name ;
			$final_data['amount'][$row->id]  = 'PCS' ;
		    $final_data['sales'][$row->customer_id][$row->id]  = $row->total;
		 }
	 }
	 
	  else if($this->subregion!='s')
	     {
		  $final_data = array();
			 $data1 = explode(',',$this->subregion);
			  $agent_name     = array(); 
			  $agent_id     = array(); 
			  $get_data1 = DB::table('tbl_sub_region')
			  ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
			  ->whereIn('tbl_sub_region.id',$data1)					
				->get();
				 
			  foreach($get_data1 as $key=> $sub_region)
				{
				 $agent_name[$sub_region->id] = $sub_region->sub_region_name;
				 $agent_id[]=$sub_region->id;
				}
			 
				$get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.id,item.material_code as mat_code,sub_region_name.id as sub_region_id,currency.currency_notation FROM `tbl_route_invoice_details` as d
				left join tbl_route_invoice_header as h on d.header_id=h.id 
				LEFT JOIN tbl_material_master as item on d.material_code=item.id
				LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse_id=warehouse1.id
				LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
				LEFT JOIN tbl_sub_region as sub_region_name on warehouse1.sub_region=sub_region_name.id
				WHERE date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND sub_region_name.id in (".implode(',',$agent_id).") group by item.id,sub_region_id");
				$count=count($get_sales_material_wise);
				 foreach($get_sales_material_wise as $row) 
						{
							$final_data['item'][$row->id]  = $row->mat_code;
							$final_data['mat_name'][$row->id]  = $row->material_name ;
							$final_data['amount'][$row->id]  = 'PCS' ;
						    $final_data['sales'][$row->sub_region_id][$row->id]  = $row->total;
						}
		 }
		 
		 else if($this->region!='s')
		 {
	 
		$final_data         = array();
		 $data1 = explode(',',$this->region);
		 $agent_name     = array(); 
		 $agent_id     = array(); 
		 $get_data1 = DB::table('tbl_region')
		->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
		 ->whereIn('tbl_region.id',$data1)->get()->all(); 
		// dd($get_data1);
		 foreach($get_data1 as $key=> $region)
		  {
		   $agent_name[$region->id] = $region->region_name;
		   $agent_id[]=$region->id;
		  }
		 
		 $get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.id,item.material_code as mat_code,region_name.id as region_id,currency.currency_notation FROM `tbl_route_invoice_details` as d
		 left join tbl_route_invoice_header as h on d.header_id=h.id 
		 LEFT JOIN tbl_material_master as item on d.material_code=item.id
		 LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse_id=warehouse1.id
		 LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
		 LEFT JOIN tbl_region as region_name on warehouse1.region=region_name.id
		 WHERE date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND region_id in (".implode(',',$agent_id).") group by item.id,region_id");
		//dd($get_sales_material_wise);
		$count=count($get_sales_material_wise);	
		  foreach($get_sales_material_wise as $row) 
		   {
			$final_data['item'][$row->id]  = $row->mat_code;
            $final_data['mat_name'][$row->id]  = $row->material_name ;
			$final_data['amount'][$row->id]  = 'PCS' ;
			$final_data['sales'][$row->region_id][$row->id]  = $row->total;
		   }
		 }
		 
		 else if($this->route!='s')
	  {
		  
	    $final_data  = array();
	    $data1 = explode(',',$this->route);
		  $agent_name     = array(); 
		  $agent_id     = array(); 
		  $get_data1 = DB::table('tbl_route')
		  ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id')		   
		   ->where('tbl_route.status','=','active')
		   ->whereIn('tbl_route.id',$data1)->get();
		  
		 foreach($get_data1 as $key=> $route)
		  {
		   $agent_name[$route->id] = $route->route_name;
		   $agent_id[]=$route->id;
		  }
	     
		$get_sales_material_wise = DB::select("SELECT sum(d.total) as total,item.material_code as mat_code ,item.material_name,item.id,route1.id as route_id,currency.currency_notation FROM `tbl_route_invoice_details` as d
		left join tbl_route_invoice_header as h on d.header_id=h.id 
		LEFT JOIN tbl_material_master as item on d.material_code=item.id
		LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
		LEFT JOIN tbl_route as route1 on h.route_id=route1.id
	    WHERE date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND route1.id in (".implode(',',$agent_id).") group by item.id,route_id");
		$count=count($get_sales_material_wise);
		
	    foreach($get_sales_material_wise as $row) 
		 {
			$final_data['item'][$row->id]  = $row->mat_code;
			$final_data['mat_name'][$row->id]  = $row->material_name ;
			$final_data['amount'][$row->id]  = 'PCS' ;
		  $final_data['sales'][$row->route_id][$row->id]  = $row->total;
		 }
	  }
	 
		 
	 return view('export.report.sales_by_value_route_report_export',compact('final_data','agent_name','get_sales_material_wise','agent_id'));   
  }
	
 }
   