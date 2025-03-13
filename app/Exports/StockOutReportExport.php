<?php

namespace App\Exports;
 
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

class StockOutReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
{
    /**
    * @return \Illuminate\Support\Collection
    */
        protected $report_with;
        protected $region;
        protected $subregion;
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
                       
                    $event->sheet->getStyle('A6:K6')->applyFromArray ([
                    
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
        function __construct($fromdate1,$todate1,$report_with1,$region1,$subregion1,$route1,$customer1) 
        {
              //dd($customer1);
              $this->report_with1 = $report_with1;
              $this->region1 = $region1;
              $this->subregion1 = $subregion1;
              $this->route1 = $route1;
              $this->customer1 = $customer1;
              $this->fromdate1 = $fromdate1;
              $this->todate1 = $todate1; 
        } 
        /** 
        * @return \Illuminate\Support\Collection
        */
        public function view(): View
        {
            
             $report_with = $this->report_with1;
             $final_data  = array();
             $agent_name  = array(); 
             $agent_id    = array(); 
             $final_total =0;
             if($this->customer1 !='s')
           {
             
            if($report_with==1)
            { 
            $data = explode(',',$this->customer1);
           
           $final_data  = array();
           $agent_name  = array(); 
           $agent_id    = array(); 
             $final_total = 0;
         $get_data= DB::table('tbl_customer')
         ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id') 
         ->where('tbl_customer.status','=','active')
         ->whereIn('tbl_customer.id',$data)->get(); 
         
         foreach($get_data as $key=> $tbl_customere)
          {
         $agent_name[$tbl_customere->id] = $tbl_customere->customer_name;
         $agent_id[]=$tbl_customere->id; 
         //dd($agent_name);
           }  
            
         $get_sales_header_data= DB::select("SELECT h.*, h.total_invoice_value as total_invoice_value,
         h.order_number,h.order_date,h.id as header_ids,
         h.total_invoice_value,
         customer.customer_code as cust_code,
         customer.customer_name,customer.id,route.route_code ,
         route.route_name,route.id,h.created_at,delivery.load_status,delivery.status
         
         FROM `tbl_route_order_header` as h
         LEFT JOIN tbl_customer as customer on h.customer_id=customer.id
         LEFT JOIN tbl_currency_type on h.currency_id = tbl_currency_type.id
         LEFT JOIN tbl_route as route on h.route_id=route.id 
         LEFT JOIN tbl_route_delivery_header as delivery on h.order_number=delivery.order_number  
         WHERE h.status ='approved' /* AND delivery.status='approved' */ AND date(h.created_at) >= '".$this->fromdate1."' AND  date(h.created_at) <= '".$this->todate1."' AND customer.id in (".implode(',',$agent_id).") group by h.id") ;
        
        $count=count($get_sales_header_data);  
          //dd($count);
         foreach($get_sales_header_data as $key=> $route)
           {
                $final_data['header_id'][$key] = $route->header_ids;
                $final_data['in_no'][$key] = $route->order_number;
                $final_data['in_date'][$key] = $route->order_date; 
                $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                $final_data['in_value'][$key] =  $route->total_invoice_value;
                $final_data['load_status'][$key] =  $route->load_status;
                $final_total += $route->total_invoice_value;			  
                $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
             
           } 
             
          }
    elseif($report_with==2)
         {
            // dd($report_with);
              $data = explode(',',$this->customer1);  
              $final_data  = array();
              $agent_name  = array(); 
              $agent_id    = array(); 
              $final_total =0;
              
              $get_data= DB::table('tbl_customer')
              ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id') 
              ->where('tbl_customer.status','=','active')
              ->whereIn('tbl_customer.id',$data)->get(); 
             // dd($get_data);
              foreach($get_data as $key=> $customere)
            {
              $agent_name[$customere->id] = $customere->customer_name;
              $agent_id[]=$customere->id; 
              //dd($agent_name);
            }
            
            $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code ,customer.customer_name,customer.id,item.material_code,item.material_name,item.unit_price,unit.unit_notation,d.quantity, d.net_amount as net_amount ,d.vat as vat ,h.created_at ,h.is_counter 
            FROM `tbl_route_invoice_header` as h
            left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
            LEFT JOIN tbl_material_master as item on d.material_code=item.id
            LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
            LEFT JOIN tbl_customer as customer on h.customer_name=customer.id 
            LEFT JOIN tbl_route as route on h.route_id=route.id  
            
            WHERE h.is_counter = '0' AND date(h.created_at) >= '".$this->fromdate1."' AND  date(h.created_at) <= '".$this->todate1."' AND customer.id in (".implode(',',$agent_id).") group by d.id"); 
            //dd($get_sales_details_data);
            $count=count($get_sales_details_data); 
            
                  foreach($get_sales_details_data as $key=> $route) 
              {
                   $inv_date=str_split($route->created_at,10);
                   
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['m_code'][$key] = $route->material_code;
                  $final_data['m_name'][$key] = $route->material_name;
                  $final_data['unit'][$key] = $route->unit_notation;
                  $final_data['unit_price'][$key] = $route->unit_price;
                  $final_data['qty'][$key] = $route->quantity;
                  $final_data['total_value'][$key] = $route->net_amount + $route->vat;  
                  $final_total += $route->net_amount + $route->vat; 			  
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data;
         }	
         } 
         } 
             //End of customer filter
             
         else if($this->route1!='s')
           {
             // dd($this->report_with1); 
               if($report_with==1)
               {
             $data = explode(',',$this->route1);
                   //dd($data);
             $final_data  = array();
             $agent_name  = array(); 
             $agent_id    = array();
             $final_total =0;		 
                   
              $get_data= DB::table('tbl_route')
              ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id') 
              ->where('tbl_route.status','=','active')
              ->whereIn('tbl_route.id',$data)->get(); 
             // dd($get_data);
              foreach($get_data as $key=> $routee)
            {
              $agent_name[$routee->id] = $routee->route_name;
              $agent_id[]=$routee->id; 
              //dd($agent_name);
            }  
         $get_sales_header_data= DB::select("SELECT h.*,  h.total_invoice_value as total_invoice_value,  h.order_number,h.order_date,h.total_invoice_value,customer.customer_code as cust_code,
         customer.customer_name,customer.id,route.route_code ,route.route_name,route.id,h.created_at,delivery.load_status
         FROM `tbl_route_order_header` as h
         LEFT JOIN tbl_customer as customer on h.customer_id=customer.id
         LEFT JOIN tbl_currency_type on h.currency_id = tbl_currency_type.id
         LEFT JOIN tbl_route as route on h.route_id=route.id  
         LEFT JOIN tbl_route_delivery_header as delivery on h.route_id=delivery.order_number  
         WHERE date(h.created_at) >= '".$this->fromdate1."' AND  date(h.created_at) <= '".$this->todate1."' AND route.id in (".implode(',',$agent_id).") group by h.id");
        //dd($get_sales_header_data);  
        $count=count($get_sales_header_data);  
        //dd($count);
           foreach($get_sales_header_data as $key=> $route)
       {
         //    $inv_date=str_split($route->created_at,10);
           $final_data['header_id'][$key] = $route->header_ids;
           $final_data['in_no'][$key] = $route->order_number;
           $final_data['in_date'][$key] = $route->order_date; 
           $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
           $final_data['in_value'][$key] =  $route->total_invoice_value;
           $final_data['load_status'][$key] =  $route->load_status;
           $final_total += $route->total_invoice_value;			  
           $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
          //  $agent_id[]=$final_data;
          
       } 
       $get_sales_details_data = DB::select("SELECT h.order_number,h.order_date,route.route_code,route.route_name,customer.customer_code as cust_code,
       customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,
       d.quantity, d.net_amount as net_amount,d.vat as vat,h.created_at,d.base_qty  
       FROM `tbl_route_order_header` as h
       left JOIN tbl_route_order_details as d on h.id=d.header_id 
       LEFT JOIN tbl_material_master as item on d.material_id=item.id
       LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
       LEFT JOIN tbl_customer as customer on h.customer_id=customer.id
        
       LEFT JOIN tbl_route as route on h.route_id=route.id  
       WHERE h.id in(".$routes->header_ids.")  ") ; 
      // dd( $get_sales_details_data);
      $count=count($get_sales_details_data); 
      $total_varience = 0; 
      $percentege =0; 
      $i=0;
    foreach($get_sales_details_data as $key=> $route)   
        { 
            $inv_date=str_split($route->created_at,10); 
            $final_data['in_no_d'][$key] = $route->order_number;
          //  $final_data['in_date_d'][$key] = $route->order_date;  
            $final_data['m_code'][$key] = $route->material_code;
            $final_data['m_name'][$key] = $route->material_name;
           // $final_data['unit_d'][$key] = $route->unit_notation;
           // $final_data['unit_price_d'][$key] = $route->unite_price;
            $final_data['qty'][$key] = $route->base_qty; 
         //   $final_data['total_value'][$key] = $route->net_amount; 
          //  $final_data['vat'][$key] = $route->vat; 
           // $final_total += $route->net_amount + $route->vat; 
            $final_data['rr_name_d'][$key] = $route->route_code.'-'.$route->route_name;   
          //  $agent_id[]=$final_data;
        } 
       
        $get_header_delivery = DB::table('tbl_route_delivery_header') 
        ->select('tbl_route_delivery_header.*')
         ->where('tbl_route_delivery_header.order_number', '=', $route->order_number)	
        ->get()->first();
       if(isset($get_header_delivery->id) ?  $get_header_delivery->id : ''){
          //if( $get_header_delivery->id >0){
        $get_details_delivery = DB::table('tbl_route_delivery_details') 
        ->select('tbl_route_delivery_details.*') 		
        ->where('tbl_route_delivery_details.header_id', '=', $get_header_delivery->id)	
        ->get();
           //dd($get_details_delivery[0]->base_qty,$get_details_hist[0]->base_qty );
           
           /*  foreach($get_details_hist as $key=> $mat_ids)   
            { */ 
               foreach($get_details_delivery as $key=> $del_mat_ids)   
               {	
                  $get_details_hist = DB::table('tbl_order_details_histories') 		 
                  ->select('tbl_order_details_histories.*')
                  ->where('tbl_order_details_histories.count','=', 1)			
                  ->where('tbl_order_details_histories.header_id', '=', $routes->header_ids)	
                  ->get()->all();
                  $final_data['initial_qty'][$i] = (isset($get_details_hist[$i]->base_qty) ? $get_details_hist[$i]->base_qty : '0');			
                   $final_data['delivery_qty'][$key] = (isset($del_mat_ids->base_qty) ? $del_mat_ids->base_qty : '0');
                  
                   if($del_mat_ids->base_qty >= $get_details_hist[$i]->base_qty){
                      $total_varience = $get_details_hist[$i]->base_qty - $del_mat_ids->base_qty ;
                  }
                  $i++;
                  $percentege = abs($total_varience) / 100  ;
                   $final_data['total_varience'][$key] = abs($total_varience); 
                   $final_data['percentege'][$key] = $percentege;  
               /* } */					 
          }
      }     else{
            foreach($get_details_hist as $key=> $mat_ids)   
          {
              $final_data['initial_qty'][$key] = (isset($mat_ids->base_qty) ? $mat_ids->base_qty : '0'); 
              $final_data['delivery_qty'][$key] = 0;	
              $percentege = abs($total_varience) / 100  ;
                   $final_data['total_varience'][$key] = $total_varience; 
                   $final_data['percentege'][$key] = $percentege;  		
          }
      }
            // dd($final_data); 
          }  
    elseif($report_with==2)
         {
              $data = explode(',',$this->route1);  
              $final_data  = array();
              $agent_name  = array(); 
              $agent_id    = array(); 
              $final_total =0;
              
              $get_data= DB::table('tbl_route')
              ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id') 
              ->where('tbl_route.status','=','active')
              ->whereIn('tbl_route.id',$data)->get(); 
             // dd($get_data);
              foreach($get_data as $key=> $routee)
            {
              $agent_name[$routee->id] = $routee->route_name;
              $agent_id[]=$routee->id;  
              //dd($agent_name);
            }
            $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code,customer.customer_name,
            item.material_code,item.material_name,item.unit_price,unit.unit_notation,d.quantity, d.net_amount as net_amount ,d.vat as vat ,h.created_at 
            FROM `tbl_route_invoice_header` as h
            left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
            LEFT JOIN tbl_material_master as item on d.material_code=item.id
            LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
            LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
             
            LEFT JOIN tbl_route as route on h.route_id=route.id  
            WHERE h.is_counter = '0' AND  date(h.created_at) >= '".$this->fromdate1."' AND  date(h.created_at) <= '".$this->todate1."' AND route.id in (".implode(',',$agent_id).") group by d.id"); 
            //dd($get_sales_details_data);
            $count=count($get_sales_details_data); 
            
                  foreach($get_sales_details_data as $key=> $route) 
              {
                   $inv_date=str_split($route->created_at,10);
                   
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['m_code'][$key] = $route->material_code;
                  $final_data['m_name'][$key] = $route->material_name;
                  $final_data['unit'][$key] = $route->unit_notation;
                  $final_data['unit_price'][$key] = $route->unit_price;
                  $final_data['qty'][$key] = $route->quantity;
                  $final_data['total_value'][$key] = $route->net_amount + $route->vat;   
                  $final_total += $route->net_amount + $route->vat; 			  
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data;
         }	
         } 
         } 
       else if($this->subregion1!='s')  
         { 
            if($report_with==1)
              {
                $data = explode(',',$this->subregion1);
                 
                $final_data  = array();
                $agent_name  = array(); 
                $agent_id    = array(); 
                $final_total =0;
                $get_data = DB::table('tbl_sub_region')
                    ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
                    ->where('tbl_sub_region.status','=','active')	
                    ->whereIn('tbl_sub_region.id',$data)					
                    ->get();
                    foreach($get_data as $key=> $sub_region)
                      {
                         $agent_name[$sub_region->id] = $sub_region->sub_region_name;
                         $agent_id[]=$sub_region->id;
                      }
                      $get_sales_header_data= DB::select("SELECT h.*, h.total_invoice_value as total_invoice_value,  h.order_number,h.order_date,h.total_invoice_value,customer.customer_code as cust_code,
                      customer.customer_name,customer.id,sub_region_name_t.sub_region_code,sub_region_name_t.sub_region_name,
                      sub_region_name_t.id ,route.route_code,route.route_name,route.id,h.created_at,delivery.load_status
                      FROM `tbl_route_order_header` as h
                      LEFT JOIN tbl_customer as customer on h.customer_id=customer.id
                      LEFT JOIN tbl_sub_region as sub_region_name_t on h.subregion_id=sub_region_name_t.id 
                      LEFT JOIN tbl_route as route on h.route_id=route.id  
                      LEFT JOIN tbl_route_delivery_header as delivery on h.route_id=delivery.order_number  
                      WHERE date(h.created_at) >= '".$this->fromdate1."' AND  date(h.created_at) <= '".$this->todate1."' AND sub_region_name_t.id in (".implode(',',$agent_id).") group by h.id") ; ;
                      
                      //dd($get_sales_header_data);
                      $count=count($get_sales_header_data);  
                      //dd($count);
                         foreach($get_sales_header_data as $key=> $route)
                     {
                       //    $inv_date=str_split($route->created_at,10);
                         $final_data['header_id'][$key] = $route->header_ids;
                         $final_data['in_no'][$key] = $route->order_number;
                         $final_data['in_date'][$key] = $route->order_date; 
                         $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                         $final_data['in_value'][$key] =  $route->total_invoice_value;
                         $final_data['load_status'][$key] =  $route->load_status;
                         $final_total += $route->total_invoice_value;			  
                         $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                        //  $agent_id[]=$final_data;
                        
                     } 
              

              $get_sales_details_data = DB::select("SELECT h.order_number,h.order_date,route.route_code,route.route_name,customer.customer_code as cust_code,
              customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,
              d.quantity, d.net_amount as net_amount,d.vat as vat,h.created_at,d.base_qty  
              FROM `tbl_route_order_header` as h
              left JOIN tbl_route_order_details as d on h.id=d.header_id 
              LEFT JOIN tbl_material_master as item on d.material_id=item.id
              LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
              LEFT JOIN tbl_customer as customer on h.customer_id=customer.id
               
              LEFT JOIN tbl_route as route on h.route_id=route.id  
              WHERE h.id in(".$routes->header_ids.")  ") ; 
             // dd( $get_sales_details_data);
             $count=count($get_sales_details_data); 
             $total_varience = 0; 
             $percentege =0; 
             $i=0;
           foreach($get_sales_details_data as $key=> $route)   
               { 
                   $inv_date=str_split($route->created_at,10); 
                   $final_data['in_no_d'][$key] = $route->order_number;
                 //  $final_data['in_date_d'][$key] = $route->order_date;  
                   $final_data['m_code'][$key] = $route->material_code;
                   $final_data['m_name'][$key] = $route->material_name;
                  // $final_data['unit_d'][$key] = $route->unit_notation;
                  // $final_data['unit_price_d'][$key] = $route->unite_price;
                   $final_data['qty'][$key] = $route->base_qty; 
                //   $final_data['total_value'][$key] = $route->net_amount; 
                 //  $final_data['vat'][$key] = $route->vat; 
                  // $final_total += $route->net_amount + $route->vat; 
                   $final_data['rr_name_d'][$key] = $route->route_code.'-'.$route->route_name;   
                 //  $agent_id[]=$final_data;
               } 
              
               $get_header_delivery = DB::table('tbl_route_delivery_header') 
               ->select('tbl_route_delivery_header.*')
                ->where('tbl_route_delivery_header.order_number', '=', $route->order_number)	
               ->get()->first();
              if(isset($get_header_delivery->id) ?  $get_header_delivery->id : ''){
                 //if( $get_header_delivery->id >0){
               $get_details_delivery = DB::table('tbl_route_delivery_details') 
               ->select('tbl_route_delivery_details.*') 		
               ->where('tbl_route_delivery_details.header_id', '=', $get_header_delivery->id)	
               ->get();
                  //dd($get_details_delivery[0]->base_qty,$get_details_hist[0]->base_qty );
                  
                  /*  foreach($get_details_hist as $key=> $mat_ids)   
                   { */ 
                      foreach($get_details_delivery as $key=> $del_mat_ids)   
                      {	
                         $get_details_hist = DB::table('tbl_order_details_histories') 		 
                         ->select('tbl_order_details_histories.*')
                         ->where('tbl_order_details_histories.count','=', 1)			
                         ->where('tbl_order_details_histories.header_id', '=', $routes->header_ids)	
                         ->get()->all();
                         $final_data['initial_qty'][$i] = (isset($get_details_hist[$i]->base_qty) ? $get_details_hist[$i]->base_qty : '0');			
                          $final_data['delivery_qty'][$key] = (isset($del_mat_ids->base_qty) ? $del_mat_ids->base_qty : '0');
                         
                          if($del_mat_ids->base_qty >= $get_details_hist[$i]->base_qty){
                             $total_varience = $get_details_hist[$i]->base_qty - $del_mat_ids->base_qty ;
                         }
                         $i++;
                         $percentege = abs($total_varience) / 100  ;
                          $final_data['total_varience'][$key] = abs($total_varience); 
                          $final_data['percentege'][$key] = $percentege;  
                      /* } */					 
                 }
             }     else{
                   foreach($get_details_hist as $key=> $mat_ids)   
                 {
                     $final_data['initial_qty'][$key] = (isset($mat_ids->base_qty) ? $mat_ids->base_qty : '0'); 
                     $final_data['delivery_qty'][$key] = 0;	
                     $percentege = abs($total_varience) / 100  ;
                          $final_data['total_varience'][$key] = $total_varience; 
                          $final_data['percentege'][$key] = $percentege;  		
                 }
             }
      } 
      elseif($report_with==2)
            { 
                $data = explode(',',$this->subregion1);
                 
                $final_data  = array();
                $agent_name  = array(); 
                $agent_id    = array(); 
                $final_total =0;
                $get_data = DB::table('tbl_sub_region')
                    ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
                    ->where('tbl_sub_region.status','=','active')	
                    ->whereIn('tbl_sub_region.id',$data)					
                    ->get();
                    foreach($get_data as $key=> $sub_region)
                      {
                         $agent_name[$sub_region->id] = $sub_region->sub_region_name;
                         $agent_id[]=$sub_region->id;
                      }
            $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code,customer.customer_name,
            item.material_code,item.material_name,item.unit_price,unit.unit_notation,d.quantity, d.net_amount as net_amount ,d.vat as vat ,sub_region_name_t.sub_region_code,sub_region_name_t.sub_region_name,sub_region_name_t.id,h.created_at  
            FROM `tbl_route_invoice_header` as h
            left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
            LEFT JOIN tbl_material_master as item on d.material_code=item.id
            LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
            LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
            LEFT JOIN tbl_sub_region as sub_region_name_t on h.subregion_id=sub_region_name_t.id
            LEFT JOIN tbl_route as route on h.route_id=route.id  
            WHERE  h.is_counter = '0' AND date(h.created_at) >= '".$this->fromdate1."' AND  date(h.created_at) <= '".$this->todate1."' AND sub_region_name_t.id in (".implode(',',$agent_id).") group by d.id"); 
            //dd($get_sales_details_data);
            $count=count($get_sales_details_data);   
                  foreach($get_sales_details_data as $key=> $route) 
              {
                   $inv_date=str_split($route->created_at,10);
                   
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['m_code'][$key] = $route->material_code;
                  $final_data['m_name'][$key] = $route->material_name;
                  $final_data['unit'][$key] = $route->unit_notation;
                  $final_data['unit_price'][$key] = $route->unit_price;
                  $final_data['qty'][$key] = $route->quantity;
                  $final_data['total_value'][$key] = $route->net_amount + $route->vat;   
                  $final_total += $route->net_amount + $route->vat; 
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data;
              }
              }
              } 
              else if($this->region1!='s')  
             { 
            if($report_with==1)
              {
                $data = explode(',',$this->region1);
                 
                $final_data  = array();
                $agent_name  = array(); 
                $agent_id    = array(); 
                $final_total =0;
                $get_data = DB::table('tbl_region')
                  ->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
                  ->where('tbl_region.status','=','active')
                  ->whereIn('tbl_region.id',$data)->get()->all();
                    foreach($get_data as $key=> $region)
                      {
                         $agent_name[$region->id] = $region->region_name;
                         $agent_id[]=$region->id;
                      }
              
              $get_sales_header_data= DB::select("SELECT h.*, h.total_invoice_value  as total_invoice_value,  h.order_number,h.order_date,h.total_invoice_value,customer.customer_code as cust_code,
              customer.customer_name,customer.id,sub_region_name_t.sub_region_code,sub_region_name_t.sub_region_name,
              sub_region_name_t.id ,route.route_code,route.route_name,route.id,region_name_t.id ,region_name_t.region_name,h.created_at 
              FROM `tbl_route_order_header` as h
              LEFT JOIN tbl_customer as customer on h.customer_id=customer.id
              LEFT JOIN tbl_region as region_name_t on h.region_id=region_name_t.id 
              LEFT JOIN tbl_sub_region as sub_region_name_t on h.subregion_id=sub_region_name_t.id 
              LEFT JOIN tbl_route as route on h.route_id=route.id  
              WHERE date(h.created_at) >= '".$this->fromdate1."' AND  date(h.created_at) <= '".$this->todate1."' AND region_name_t.id  in (".implode(',',$agent_id).") group by h.id") ;
              
              //dd($get_sales_header_data);
              $count=count($get_sales_header_data);  
              //dd($count);
                 foreach($get_sales_header_data as $key=> $route)
             {
               //    $inv_date=str_split($route->created_at,10);
                 $final_data['header_id'][$key] = $route->header_ids;
                 $final_data['in_no'][$key] = $route->order_number;
                 $final_data['in_date'][$key] = $route->order_date; 
                 $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                 $final_data['in_value'][$key] =  $route->total_invoice_value;
                 $final_data['load_status'][$key] =  $route->load_status;
                 $final_total += $route->total_invoice_value;			  
                 $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                //  $agent_id[]=$final_data;
                
             } 
              $get_sales_details_data = DB::select("SELECT h.order_number,h.order_date,route.route_code,route.route_name,customer.customer_code as cust_code,
              customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,
              d.quantity, d.net_amount as net_amount,d.vat as vat,h.created_at,d.base_qty  
              FROM `tbl_route_order_header` as h
              left JOIN tbl_route_order_details as d on h.id=d.header_id 
              LEFT JOIN tbl_material_master as item on d.material_id=item.id
              LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
              LEFT JOIN tbl_customer as customer on h.customer_id=customer.id
               
              LEFT JOIN tbl_route as route on h.route_id=route.id  
              WHERE h.id in(".$routes->header_ids.")  ") ; 
             // dd( $get_sales_details_data);
             $count=count($get_sales_details_data); 
             $total_varience = 0; 
             $percentege =0; 
             $i=0;
           foreach($get_sales_details_data as $key=> $route)   
               { 
                   $inv_date=str_split($route->created_at,10); 
                   $final_data['in_no_d'][$key] = $route->order_number;
                 //  $final_data['in_date_d'][$key] = $route->order_date;  
                   $final_data['m_code'][$key] = $route->material_code;
                   $final_data['m_name'][$key] = $route->material_name;
                  // $final_data['unit_d'][$key] = $route->unit_notation;
                  // $final_data['unit_price_d'][$key] = $route->unite_price;
                   $final_data['qty'][$key] = $route->base_qty; 
                //   $final_data['total_value'][$key] = $route->net_amount; 
                 //  $final_data['vat'][$key] = $route->vat; 
                  // $final_total += $route->net_amount + $route->vat; 
                   $final_data['rr_name_d'][$key] = $route->route_code.'-'.$route->route_name;   
                 //  $agent_id[]=$final_data;
               } 
              
               $get_header_delivery = DB::table('tbl_route_delivery_header') 
               ->select('tbl_route_delivery_header.*')
                ->where('tbl_route_delivery_header.order_number', '=', $route->order_number)	
               ->get()->first();
              if(isset($get_header_delivery->id) ?  $get_header_delivery->id : ''){
                 //if( $get_header_delivery->id >0){
               $get_details_delivery = DB::table('tbl_route_delivery_details') 
               ->select('tbl_route_delivery_details.*') 		
               ->where('tbl_route_delivery_details.header_id', '=', $get_header_delivery->id)	
               ->get();
                  //dd($get_details_delivery[0]->base_qty,$get_details_hist[0]->base_qty );
                  
                  /*  foreach($get_details_hist as $key=> $mat_ids)   
                   { */ 
                      foreach($get_details_delivery as $key=> $del_mat_ids)   
                      {	
                         $get_details_hist = DB::table('tbl_order_details_histories') 		 
                         ->select('tbl_order_details_histories.*')
                         ->where('tbl_order_details_histories.count','=', 1)			
                         ->where('tbl_order_details_histories.header_id', '=', $routes->header_ids)	
                         ->get()->all();
                         $final_data['initial_qty'][$i] = (isset($get_details_hist[$i]->base_qty) ? $get_details_hist[$i]->base_qty : '0');			
                          $final_data['delivery_qty'][$key] = (isset($del_mat_ids->base_qty) ? $del_mat_ids->base_qty : '0');
                         
                          if($del_mat_ids->base_qty >= $get_details_hist[$i]->base_qty){
                             $total_varience = $get_details_hist[$i]->base_qty - $del_mat_ids->base_qty ;
                         }
                         $i++;
                         $percentege = abs($total_varience) / 100  ;
                          $final_data['total_varience'][$key] = abs($total_varience); 
                          $final_data['percentege'][$key] = $percentege;  
                      /* } */					 
                 }
             }     else{
                   foreach($get_details_hist as $key=> $mat_ids)   
                 {
                     $final_data['initial_qty'][$key] = (isset($mat_ids->base_qty) ? $mat_ids->base_qty : '0'); 
                     $final_data['delivery_qty'][$key] = 0;	
                     $percentege = abs($total_varience) / 100  ;
                          $final_data['total_varience'][$key] = $total_varience; 
                          $final_data['percentege'][$key] = $percentege;  		
                 }
             }
              } 
              elseif($report_with==2)
            { 
                $data = explode(',',$this->region1);
                 
                $final_data  = array();
                $agent_name     = array(); 
                $agent_id     = array(); 
                $final_total  =0;
                $get_data = DB::table('tbl_region')
                  ->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
                  ->where('tbl_region.status','=','active')
                  ->whereIn('tbl_region.id',$data)->get()->all();
                    foreach($get_data as $key=> $region)
                      {
                         $agent_name[$region->id] = $region->region_name;
                         $agent_id[]=$region->id;
                      }  
            $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code,customer.customer_name,item.material_code,item.material_name,item.unit_price,unit.unit_notation,d.quantity,d.net_amount as net_amount ,d.vat as vat ,region_name_t.id,h.created_at  
            FROM `tbl_route_invoice_header` as h
            left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
            LEFT JOIN tbl_material_master as item on d.material_code=item.id
            LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
            LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
            LEFT JOIN tbl_region as region_name_t on h.region_id=region_name_t.id  
            LEFT JOIN tbl_route as route on h.route_id=route.id  
            WHERE h.is_counter = '0' AND  date(h.created_at) >= '".$this->fromdate1."' AND  date(h.created_at) <= '".$this->todate1."' AND region_name_t.id  in (".implode(',',$agent_id).") group by d.id") ; 
         //dd($get_sales_details_data);
            $count=count($get_sales_details_data);   
                  foreach($get_sales_details_data as $key=> $route)   
              {
                   $inv_date=str_split($route->created_at,10);
                  
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['m_code'][$key] = $route->material_code;
                  $final_data['m_name'][$key] = $route->material_name;
                  $final_data['unit'][$key] = $route->unit_notation;
                  $final_data['unit_price'][$key] = $route->unit_price;
                  $final_data['qty'][$key] = $route->quantity;
                  $final_data['total_value'][$key] = $route->net_amount + $route->vat;  
                  $final_total += $route->net_amount + $route->vat; 			  
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data;
              }  
              }  
              }     
              // dd($final_data);
         return view('export.report.route_order_report_excel_export',compact('final_data','agent_id','agent_name','report_with','final_total'));    
      }
        
}
