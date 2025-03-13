<?php

namespace App\Http\Controllers;

use App\Models\Samplereport;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use App\Exports\SalesByVolumeReportExport;
use Carbon\Carbon;
use Session;
use PDF;
use QrCode;
use App\Exports\RouteInvoiceExport; 
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Yajra\Datatables\Datatables;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

class SamplereportController extends Controller
{
    public function sample_report ()
	{	
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{	
	        $region =RegionTypeModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->regin_id))->OrderByDesc('id')->get();
		}else{

			$region =RegionTypeModel::where('status', '=', 'active')->where('status', '=', 'active')->OrderByDesc('id')->get();
		}

		
          foreach($region as $key=> $reg){

            $all_region[$key] = $reg->id; 
		 
	     }
     
         $regId=implode(",",$all_region);

	// dd($region);
		return view('Report.sample_report_list',compact('region','regId'));  
	} 

    
    public function get_sample_report(Request $request,$fromdate,$todate,$region,$sub_region,$route,$warehouse,$sales_type) 
    {
    
        $dataArray = json_decode($request->input('customer'), true);
            
        if($sales_type ==1 || $sales_type ==0)
         { 
           
                $query=DB::table("sampleheaders as h")
                   ->select(DB::raw("SUM(d.base_qty) as total"),'item.material_code as mat_code','item.material_name', 'item.id as item_id','h.id as header_id','h.region_id','h.subregion_id','h.route_id','h.warehouse_id','h.customer_id','h.created_at')
                   ->leftjoin('sample_details as d', 'h.id','=','d.header_id')
                   ->leftjoin('tbl_material_master as item', 'd.material_id','=','item.id')
                   ->leftjoin('tbl_customer as customer1', 'h.customer_id','=','customer1.id')
                  // ->leftjoin('tbl_currency_type as currency', 'h.currency_id','=','currency.id')
                   ;
                 if ($fromdate && $todate) {
                        $query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
                   }  
                 if ($region) {
                        $query->whereIn('h.region_id', explode(",",$region));
                   }
                 if ($sub_region) {
                        $query->whereIn('h.subregion_id', explode(",",$sub_region));
                   }
                 if ($route) {
                        $query->whereIn('h.route_id', explode(",",$route));
                   }
                 if ($warehouse) {
                        $query->whereIn('h.warehouse_id', explode(",",$warehouse));
                   }
                if($dataArray != []){
                       $query->whereIn('h.customer_id',$dataArray);
                 }
 
            $get_sales_material_wise = $query->groupBy('d.material_id')->get();
          
                        
        }
    
       $html ="  
         <table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
         <thead class='bg-secondary text-white'> 	
         <tr style='height: 56px;background-color: #00000f;color: white;'>
         <th style='min-width:200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
         <th style='min-width:200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Discription</th> 
         <th style='min-width:190px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>UOM</th> 
         <th style='min-width:220px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Sample Quantity</th>
        
         </tr>";
       
       $i=5;
       $count=count($get_sales_material_wise); 
             
       if($count<1)
       {
       $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
       }
       else
       {
       $html .= "</thead>
       <tbody>";
        
            $alltotal =0;	
            $returntotal =0;	
            $final_data =0;
            $total_sales=array(); 

       foreach($get_sales_material_wise as $key=> $material_data)
        {
           $query=DB::table("sampleheaders as h")
                   ->select(DB::raw("SUM(d.base_qty) as total1"),'item.id','h.region_id','h.subregion_id','h.route_id','h.warehouse_id','h.customer_id') 
                   ->leftjoin('sample_details as d','h.id','=','d.header_id')
                   ->leftjoin('tbl_material_master as item','d.material_id','=','item.id')
                   ->where('item.id',$material_data->item_id)
                   ;
                   
                   if ($fromdate && $todate) {
                     $query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
                     }  
                   if ($region) {
                           $query->whereIn('h.region_id', explode(",",$region));
                     }
                   if ($sub_region) {
                           $query->whereIn('h.subregion_id', explode(",",$sub_region));
                     }
                   if ($route) {
                           $query->whereIn('h.route_id', explode(",",$route));
                     }
                   if ($warehouse) {
                           $query->whereIn('h.warehouse_id', explode(",",$warehouse));
                     }
                  if($dataArray != []){
                         $query->whereIn('h.customer_id',$dataArray);
                   }
                $get_return_sales_material_wise=$query->groupBy('d.material_id')->first();
                
             if($get_return_sales_material_wise!=''){
               
                  $return_qty = $get_return_sales_material_wise->total1;
                 
              }else{
               
                  $return_qty = 0;
                  }
             
            $total_sales= $material_data->total - $return_qty;
            
            $model  =  $material_data->item_id  >  0   ? "modal" : "";
            $data_target  = $material_data->item_id  > 0  ? "#myModal_sales" : "";
            $class= $material_data->item_id  > 0  ? "invoice_value_report_modal" : "";  
            $model1  =  $material_data->item_id  >  0   ? "modal" : "";
            $data_target1  = $material_data->item_id  > 0  ? "#myModal_sales" : "";
            $class1= $material_data->item_id  > 0  ? " report_modal" : "";
            
           $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-customer-id=".$material_data->item_id."> 
               <td class='font-weight-bold  text-left'>".$material_data->mat_code."</td> 
               <td class='font-weight-bold  text-left'>".$material_data->material_name."</td>
               <td class='font-weight-bold  text-left'>PCS</td>
               <td class='font-weight-bold text-justify text-right'>".number_format($material_data->total,2) ."</td>
             
               </tr>"; 
                  
                       $alltotal      += $material_data->total;		
                       $returntotal   += $return_qty;		
                       $final_data     =abs(($returntotal)-($alltotal));		
         } 
           $html .="<tr class='font-weight-bold text-justify text-left ".$class1."' data-toggle=".$model1." data-target=".$data_target1." data-id=".$material_data->item_id.">
              <th colspan='1' class='font-weight-bold  text-left'>Total</th>  
              <th class='font-weight-bold text-right'>".number_format($alltotal,2)."</th> 
              <th class='font-weight-bold text-right'>".number_format($returntotal,2)."</th>
              <th class='font-weight-bold text-right'>".number_format($final_data,2)."</th> 
              </tr></tfoot></tbody></table>"; 
                                  
       }
        
       $return['html'] = $html;
       echo json_encode($return);die;
        
   }			

   public function get_sample_pop(Request $request,$fromdate,$todate,$mat_id,$sales_type,$region,$sub_region,$route,$warehouse)
   {
         $dataArray = json_decode($request->input('customer'), true);
         if($sales_type ==1 || $sales_type ==0) 
          { 
           $query=DB::table("tbl_route_invoice_header as h")
               ->select(DB::raw("SUM(d.base_qty) as total"),'item.material_code as mat_code','item.material_name','item.id',DB::raw('DATE(h.created_at) as created_at'))
               ->leftjoin('tbl_route_invoice_details as d', 'h.id','=','d.header_id')
               ->leftjoin('tbl_material_master as item', 'd.material_code','=','item.id')
               ->where('item.id','=',$mat_id);
   
             if ($fromdate && $todate) {
                   $query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
               }  
             if ($region) {
                   $query->whereIn('h.region_id', explode(",",$region));
               }
             if ($sub_region) {
                   $query->whereIn('h.subregion_id', explode(",",$sub_region));
               }
             if ($route) {
                   $query->whereIn('h.route_id', explode(",",$route));
               }
             if ($warehouse) {
                   $query->whereIn('h.warehouse_id', explode(",",$warehouse));
               }
               if($dataArray != []){
                   $query->whereIn('h.customer_name',$dataArray);
             }
   
          $get_sales_material_wise = $query->groupBy('d.material_code','created_at')->orderBy('created_at', 'desc')->get();
   
         // if($request->all_customer!=null){
         //   $cuts=implode(",",$request->all_customer);
         //   $get_sales_material_wise = DB::select("SELECT  SUM(d.base_qty)  as total,item.material_code as mat_code ,item.material_name,item.id,
         //   DATE(h.created_at) as created_at
         //      FROM `tbl_route_invoice_details` as d
         //      left join tbl_route_invoice_header as h on d.header_id=h.id 
         //      LEFT JOIN tbl_material_master as item on d.material_code=item.id
         //      WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."'
         //      AND h.customer_name IN (".$cuts.") 
         //      AND item.id = '".$mat_id."'
         //      group by item.id, DATE(h.created_at) ORDER BY DATE(h.created_at)");
         // }
         
           foreach($get_sales_material_wise as $row) 
               {
               $date           = date('Y-m-d', strtotime($row->created_at));
               $name           = $row->mat_code.' - '.$row->material_name;
               $value [$date]  = $row->total;
             
               }
          
       }
        
      $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
    
      <thead class='text-white'> 
            <tr style='background-color: #00000f;'>
             <th colspan='2' class='text-center'> ".ucfirst($name)." </th>
           </tr>
           <tr style='background-color: #00000f;'>
            <th> Date </th>
            <th>Total Quantity</th>
           </tr>
           </thead>
           <tbody>";
            $current_date     = date('Y-m-d');
            $first_date       = date($fromdate);
            $last_date        = date($todate);
            $base_item_sales  = 0;
   
      while($first_date <= $last_date) {
                $date_sale_base   = isset($value[$first_date]) ? $value[$first_date] : 0;
                $base_item_sales +=$date_sale_base;
   
        if($date_sale_base!=0)
          {
                $html .= "
                           <tr>
                                <td>".date('d M y', strtotime($first_date))."</td>
                                <td>".$date_sale_base."</td>
                            <tr>
                        ";
          }	
          
   
                $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
            }
      $html .= "
                           <tr>
                               <th class='text-center'>Total</th>
                               <th colspan='2'>".$base_item_sales."</th>
                            <tr>";
              
      $html .= "
                    </tbody>
                </table>";
        $return['html'] = $html;
           echo json_encode($return);die;
         
     }
     
     public function get_sales_total_pop(Request $request,$fromdate,$todate,$mat_id,$sales_type,$region,$sub_region,$route,$warehouse)
     {
          
             $agent_name  = array();  
             $agent_id    = array();
             $final_data  = array(); 
             $dataArray = json_decode($request->input('customer'), true);
          if($sales_type==1 || $sales_type==0){
   
             $query=DB::table("tbl_route_invoice_header as h")
               ->select(DB::raw("SUM(d.base_qty) as base_quantity"),'item.material_code as mat_code','item.material_name','item.id',DB::raw('DATE(h.created_at) as created_date'))
               ->leftjoin('tbl_route_invoice_details as d', 'h.id','=','d.header_id')
               ->leftjoin('tbl_material_master as item', 'd.material_code','=','item.id');
              
             if ($fromdate && $todate) {
                   $query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
               }  
             if ($region) {
                   $query->whereIn('h.region_id', explode(",",$region));
               }
             if ($sub_region) {
                   $query->whereIn('h.subregion_id', explode(",",$sub_region));
               }
             if ($route) {
                   $query->whereIn('h.route_id', explode(",",$route));
               }
             if ($warehouse) {
                   $query->whereIn('h.warehouse_id', explode(",",$warehouse));
               }
               if($dataArray != []){
                   $query->whereIn('h.customer_name',$dataArray);
             }
   
          $get_sales_material_wise = $query->groupBy('item.id','created_date')->orderBy('created_date', 'desc')->get();
              
          foreach($get_sales_material_wise as $row) 
             {
              $final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
             if(isset($final_data['alter'][$row->id]))
                {
                  $final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
               }
             else
               {
                  $final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
               }
             } 
           }
             
          $first_date     = date($fromdate);
          $last_date      = date($todate);
          $date1          = date_create($fromdate);
          $date2          = date_create($todate);
          $diff           = date_diff($date1,$date2);
          $colspan        = $diff->format("%a");
          $colspan        = $colspan+3;
           
       
          $html ="<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
            <thead class='bg-secondary text-white'><tr><th style='height: 56px; background-color: #00000f; color: white;' colspan=". $colspan." class='text-left'> </th></tr>
           <tr style='height: 56px; background-color: #00000f; color: white;'>
           <th style='min-width: 230px;' class='text-justify text-center'>Material</th>";
         while($first_date <= $last_date)
           {
                    $html .="<th style='min-width: 100px;' class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
            $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
                   }
           $html .="<th style='width: 20%;' class='text-justify text-center'>Total Quantity</th>
               </tr>
             </thead>
               <tbody>";
            $total_alter_sales = array();
            $total_base_sales  = array();
            foreach($final_data['item'] as $item_id => $item_name) 
              {
               $total_item_alter   = 0;
               $html .="<tr><td class='font-weight-bold  text-left'>".$item_name."</td>";
               $first_date = date($fromdate);
               $alter_item_sales = 0;
               $base_item_sales  = 0;
               while($first_date <= $last_date)
                {
                  if (!isset($total_base_sales[$first_date])) {
                 $total_base_sales[$first_date] = 0;}
                 $base_item_count = isset($final_data['base'][$first_date][$item_id]) ? $final_data['base'][$first_date][$item_id] : 0;
                 $total_base_sales[$first_date]    += $base_item_count;
                 $base_item_sales +=$base_item_count;
                               $html .="<td class='font-weight-bold  text-right'>".$base_item_count."</td>";
                   $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
                }
             $html .="<th class='font-weight-bold  text-right'>".$base_item_sales."</th></tr>";
                    
             }
             $html .="<tbody><tfoot><tr><th class='font-weight-bold text-left'>Total Quantity</th>";
               
               $first_date     = date($fromdate);
               $total_item_alter_sales    = 0;
               $total_item_base_sales     = 0;
                 while($first_date <= $last_date) 
                 {
                 $item_total_alter_sales = isset($total_alter_sales[$first_date]) ? $total_alter_sales[$first_date] : 0;
                 $item_total_base_sales  = isset($total_base_sales[$first_date]) ? $total_base_sales[$first_date] : 0;
                 $total_item_base_sales  += $item_total_base_sales;
                 
                 $html .="<th class='font-weight-bold  text-right'>". $item_total_base_sales."</th>";
                 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
                 }
                           $html .="<th class='font-weight-bold  text-right'>".$total_item_base_sales."</th></tr>";
             
              $html .="<tfoot></table>";		
             $return['html'] = $html;
                 echo json_encode($return);die;	
   
   
   }
   
     public function export(Request $request)
      {
         
          return Excel::download(new SalesByVolumeReportExport($request->sales_type1,$request->customer1,$request->fromdate1,$request->todate1,$request->region1,$request->subregion1,$request->route1,$request->warehouse1), 'Sales_By_Volume_Report.xlsx');
   
      }	  
}
