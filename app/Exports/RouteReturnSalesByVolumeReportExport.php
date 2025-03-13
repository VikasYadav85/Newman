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

class RouteReturnSalesByVolumeReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $fromdate1;
	protected $todate1;
	protected $region1;
	protected $sub_region1;
	protected $distributor1;
	protected $route1;
	protected $warehouse1;
	protected $sales_type1;
	protected $customer1;
	 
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
                $event-> sheet->mergeCells('A1:C5');
                   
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
	
    function __construct($sales_type1,$customer1,$fromdate1,$todate1,$route1,$region1,$sub_region1) 
    {
          
           $this->fromdate      = $fromdate1 ;
		   $this->todate        = $todate1 ;
           $this->sales_type    = $sales_type1;
           $this->customer      = $customer1;
           $this->route1        = $route1;
           $this->region1       = $region1;
           $this->sub_region1   = $sub_region1;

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
			$material = array();
			$customer = array();
			$region1 = array();
			$sub_region1 = array();
			$warehouses = array();  
			$total = array();
			$status = array();
			$id = array();
			$totali =0; 
         if($this->sales_type)
		   { 

            $query=DB::table("tbl_return_sales_details as d")
            ->select(DB::raw("SUM(d.base_qty) as total"),'item.material_code as mat_code','item.material_name', 'item.id as item_id', 'customer1.id as customer_id','currency.currency_notation','h.id as header_id')
            ->leftjoin('tbl_return_sales_header as h', 'h.id','=','d.header_id')
            ->leftjoin('tbl_material_master as item', 'd.material_id','=','item.id')
            ->leftjoin('tbl_customer as customer1', 'h.customer_id','=','customer1.id')
            ->leftjoin('tbl_currency_type as currency', 'h.currency','=','currency.id')
            ->where('h.status','=', 'approved') 
          ;  
      
            if ( $this->fromdate  && $this->todate  ){$query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[ $this->fromdate , $this->todate ]);}  
             if ($this->region1  ){$query->whereIn('h.region', explode(",",$this->region1));}
             if ($this->sub_region1){$query->whereIn('h.subregion', explode(",",$this->sub_region1));}
             if ($this->route1){$query->whereIn('h.route_id', explode(",",$this->route1));}
            // if ($warehouse){$query->whereIn('h.warehouse_id', explode(",",$warehouse));}
             if ($this->customer){$query->whereIn('h.customer_id', explode(",",$this->customer));}
              $get_sales_material_wise = $query->groupBy('item.id')->get();
	       //  dd($get_sales_material_wise);
        //     $get_sales_material_wise = DB::select("SELECT sum(d.base_qty) as total,item.material_code as mat_code ,item.material_name,item.id,customer1.id as customer_id,currency.currency_notation
		//           FROM `tbl_return_sales_details` as d
		//           left join tbl_return_sales_header as h on d.header_id=h.id 
		//           LEFT JOIN tbl_material_master as item on d.material_id=item.id
		//           LEFT JOIN tbl_customer as customer1 on h.customer_id=customer1.id
		//           LEFT JOIN tbl_currency_type as currency on h.currency=currency.id
	    //           WHERE date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND h.customer_id in (".$this->customer.")group by item.id"); 
        //           //dd($get_sales_material_wise);
		// 		   foreach($get_sales_material_wise as $key=> $customer)
		// 	       {
					    
		// 			   $id[$customer->id]=$customer->id;
		// 			  $order_number[$customer->id] = $customer->mat_code;
		// 			  $material[$customer->id] = $customer->material_name;
		// 			  $customers[$customer->id] = 'PCS';
		// 			  $total[$customer->id] = $customer->total;
		// 			  $agent_id[]=$customer->id;
			   
		// 	         } 
				   
		//      }
		
		//  elseif($this->sales_type ==2)
		//      { 
			 
			 
        //         $get_sales_material_wise = DB::select("SELECT sum(d.base_qty) as total,item.material_code as mat_code ,item.material_name,item.id,customer1.id as customer_id,currency1.currency_notation 
		//           FROM `tbl_return_order_detail` as d
		//           left join tbl_return_order_header as h on d.header_id=h.id 
		//           LEFT JOIN tbl_material_master as item on d.material_id=item.id
		//           LEFT JOIN tbl_customer as customer1 on h.customer_id=customer1.id
		//           LEFT JOIN tbl_currency_type as currency1 on h.currency_id=currency1.id
	    //           WHERE date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND h.customer_id in (".$this->customer.")AND h.customer_type=2 group by item.id "); 
		// 		   //dd($get_sales_material_wise);
		// 		  foreach($get_sales_material_wise as $key=> $customer)
		// 	       {
		// 			   $id[$customer->id]=$customer->id;
		// 			  $order_number[$customer->id] = $customer->mat_code;
		// 			  $material[$customer->id] = $customer->material_name;
		// 			  $customers[$customer->id] = 'PCS';
		// 			  $total[$customer->id] = $customer->total;
		// 			  $agent_id[]=$customer->id;
			   
		// 	         } 
			     
		// 	}
			  
		// else{
			    
        //     $get_sales_material_wise = DB::select("SELECT details_data.mat_code,details_data.material_name,details_data.for_customer,details_data.currency_notation,
        //     SUM(details_data.total) as total,details_data.item_id,details_data.created_at FROM 
        //     (SELECT d.id as id,material.material_code as mat_code,material.material_name as material_name,h.created_at,h.customer_id as for_customer,currency.currency_notation,d.base_qty as total,material.id as item_id
            
        //     FROM `tbl_return_order_header` as h 
        //     LEFT JOIN tbl_return_order_detail as d on h.id = d.header_id 
        //     LEFT JOIN tbl_material_master as material on d.material_id = material.id 
        //     LEFT JOIN tbl_currency_type as currency  on h.currency_id=currency .id
        //      WHERE h.customer_id in (".$this->customer.")AND h.customer_type=2  
             
        //    UNION  
           
        //   SELECT d.id as id,material.material_code as mat_code,material.material_name as material_name,h.created_at, h.customer_id as for_customer,currency.currency_notation,d.base_qty as total,material.id as item_id 
          
        //   FROM `tbl_return_sales_header` as h
        //   LEFT JOIN tbl_return_sales_details as d on h.id = d.header_id 
        //   LEFT JOIN tbl_material_master as material on d.material_id = material.id
        //   LEFT JOIN tbl_currency_type as currency on h.currency=currency.id 
        //   Where h.customer_id in (".$this->customer.")  )  as details_data
        //   WHERE date(details_data.created_at) >= '".$this->fromdate."' AND date(details_data.created_at) <= '".$this->todate."' GROUP BY details_data.item_id");


          // dd($get_sales_material_wise);
          foreach($get_sales_material_wise as $key=> $customer)
             {
                 
                 $id[$key]=$customer->item_id;
                $order_number[$key] = $customer->mat_code;
                $material[$key] = $customer->material_name;
                $customers[$key] = 'PCS';
                $total[$key] = $customer->total;
                 $agent_id[]=$key;
         
               } 
		  
			}
		 
	
	 
	  return view('export.report.route_return_sales_by_volume_report_export11',compact('get_sales_material_wise','order_number','material','customers','total','agent_id','order_number','order_number','order_number'));
					
              
  }
	
 }
