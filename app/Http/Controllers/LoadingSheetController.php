<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\WarehouseStockModel;
use App\Models\CustomerModel;
use App\Models\StockLedgerReportModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LoadingSheetReportExport;
use App\Models\MaterialMasterModel;	
use App\Models\BrandTypeModel;
use App\Models\MaterialCategoryModel;
use App\Models\SalesAreaModel;
use App\Models\TypeModel;
use Carbon\Carbon;
use Session;
use PDF;

class LoadingSheetController extends Controller
  {
        public function list()
         {
          //tbl_sales_area
              $get_route= SalesAreaModel::orderByDesc('id')->where('status', '=', 'active')->get();
                
        //dd($get_route);
             return view('Report.loading_sheet_report',compact('get_route'));  
         }
         
     public function get_routes( $sales_areas)
         {
        
         $material_master1=RouteModel::all()->sortByDesc('id')->whereIn('sales_area_id',$sales_areas)->where('status', '=', 'active');
       // dd($material_master1); 
         ?> 
         <option value="">  </option>
         
         <?php
         foreach($material_master1 as $subregionname)
         {
         ?>
         <option value="<?php echo $subregionname->id ?>" ><?php echo $subregionname->route_code." - ".$subregionname->route_name; ?></option>	
         <?php		
         }  
       }
      public function loading_sheet_roport_list($sales_areas ,$route ,$fromdate , $todate)  
             { 
             
                $final_data  		= array();  
                $final_total  		= 0; 
                $agent_name     		= array(); 
                $agent_id     		= array();
             
               $get_routes=RouteModel::all()->sortByDesc('id')->whereIn('sales_area_id',$sales_areas)->where('status', '=', 'active'); 
			    
               $final_data = array();
                foreach($get_routes as $key => $routes){
                  $final_data['route_ids'][$key] = $routes->id;             
                  }
                $get_routesId=implode(",",$final_data['route_ids']); 
            
                  $data = DB::table('tbl_route_delivery_details')
                    ->leftJoin('tbl_route_delivery_header', 'tbl_route_delivery_details.header_id', '=', 'tbl_route_delivery_header.id')
                    ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
                    ->select(DB::raw('sum(tbl_route_delivery_details.base_qty) AS total_qty'),'tbl_route_delivery_details.*','tbl_route_delivery_header.route_id', 'tbl_material_master.material_name','tbl_material_master.unit_price','tbl_material_master.material_code')
                    ->where('tbl_route_delivery_header.reverse_flag', '=', '0') 
                    ->where('tbl_route_delivery_header.status', '=', 'approved') 
                    ->whereDate('tbl_route_delivery_details.created_at', '>=', $fromdate ) 
                    ->whereDate('tbl_route_delivery_details.created_at', '<=', $todate ) ;

                    if($route=='0'){
                      $data->WhereIn('tbl_route_delivery_header.route_id',explode(",",$get_routesId));
                    }else{
                      $data->WhereIn('tbl_route_delivery_header.route_id',explode(",",$route));
                    }
                    $get_data=$data->groupBy('tbl_route_delivery_details.material_id')
                    ->get();
             
                  

                $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
                <table class='table table-bordered' id='myTable' style='width:100%;'>
                 <thead>  
                     <th style='min-width:130px; text-align:left; font-size:13px;' class='text-left'> Material Code</th>
                     <th style='min-width:290px; text-align:left; font-size:13px;' class='text-left'> Material Description</th> 
                     <th style='min-width:80px; text-align:left; font-size:13px;' class='text-left'>  Pieces in a Carton</th>  
                     <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Main Loading in Pcs</th> 
                     <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Selling Price</th> 
                     <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Carton</th> 
                     <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'>Dozen      </th> 
                     <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Pcs</th>  
                     <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Total Value</th>  
                     
                   </thead>
               <tbody>";
                 
                 $i=15;
               // $count = 0;
             $count=count($get_data);	
             if($count<1)
             {
             $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
             }
             else
             { 
             $html .= "</thead>
             <tbody>";
              // dd($get_data);     
                  $footer_total=0; 
                
                 foreach($get_data as $key=> $row) 
                   {
                    $ctn=0; 
                    $ctn_rem=0; 
                    $dzn=0; 
                    $dzn_rem=0; 
                    $pcs=0; 
                    $model  =  $row->material_id  >  0   ? "modal" : "";
                    $data_target  = $row->material_id  > 0  ? "#myModal_sales" : "";
                    $class= $row->material_id  > 0  ? " report_modal" : "";  
                    
                      $get_packing_size=DB::table('tbl_material_uom')->where("material_id",$row->material_id)->where("uom_id",1)->first();
                      $selling_price=DB::table('tbl_pricing_plan')
                                       ->leftJoin('tbl_new_price', 'tbl_new_price.header_id', '=', 'tbl_pricing_plan.id')
                                       ->where('tbl_pricing_plan.status','=','active')
                                       ->where("tbl_new_price.material_id",$row->material_id)->where("tbl_new_price.uom_id",3)->first();

                        $selling=isset($selling_price) ? $selling_price->new_price : $row->unit_price;
                       
                        $total_row=round($selling*$row->total_qty,2);
                        $footer_total+=$total_row;

                        $ctn=intval($row->total_qty/$get_packing_size->packing_size);
                        $ctn_rem=intval($row->total_qty%$get_packing_size->packing_size);
                        if($ctn_rem>=12){
                          $dzn=intval($ctn_rem/12);
                          $dzn_rem=intval($ctn_rem%12);
                          $pcs=$dzn_rem;
                        }else{
                          $pcs=$ctn_rem;

                        }
                        $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$row->material_id." date-id=".$fromdate." dates-id=".$todate." route-id=".$row->route_id." sales-area=".$sales_areas.">
                        <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->material_code."</td>
                        <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->material_name."</td> 
                        <td class='font-weight-bold  text-right' style='font-size:13px;'>".	$get_packing_size->packing_size."</td> 
                        <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($row->total_qty)."</td> 
                        <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($selling)."</td> 
                        <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($ctn)."</td> 
                        <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($dzn)."</td>  
                        <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format( $pcs)."</td>    
                        <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format( $total_row)."</td>  
                        ";
                 
                        }    
                      $html .="<tr>
                      <td class='font-weight-bold  text-left' style='font-size:13px;' colspan='8'>Total Loading Value</td>
                       <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format( $footer_total)."</td></tr>
                      </tbody>
                      <tfoot> 
                       
                      </tfoot> 
                      </table>";
                      }
                      $return['html'] = $html;
                      echo json_encode($return);die;  

      
       } 
      
             public function loading_export(Request $request)
               {    
               // dd($request);
                 return Excel::download(new LoadingSheetReportExport($request->fromdate1,$request->todate1,$request->route_id1,$request->sales_area_id1),'loading_sheet.xlsx');
               } 

      
              public function get_loading_report_pop($fromdate ,$todate , $route,$material_id,$sales_area) 
              { 
                 
               
                $final_data  		= array();  
                $final_total  		= 0; 
                $agent_name     		= array(); 
                $agent_id     		= array();
             
              
                $get_routes=RouteModel::all()->sortByDesc('id')->whereIn('sales_area_id',$sales_area)->where('status', '=', 'active'); 
			    
                $final_data = array();
                 foreach($get_routes as $key => $routes){
                   $final_data['route_ids'][$key] = $routes->id;             
                   }
                 $get_routesId=implode(",",$final_data['route_ids']); 
               

                $data = DB::table('tbl_route_delivery_details')
                ->leftJoin('tbl_route_delivery_header', 'tbl_route_delivery_details.header_id', '=', 'tbl_route_delivery_header.id')
                ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
                ->leftJoin('tbl_route', 'tbl_route_delivery_header.route_id', '=', 'tbl_route.id')
            
                ->select(DB::raw('sum(tbl_route_delivery_details.base_qty) AS total_qty'),'tbl_route_delivery_details.*','tbl_route_delivery_header.route_id', 'tbl_route_delivery_header.route_delivery_number','tbl_material_master.material_name','tbl_material_master.unit_price','tbl_material_master.material_code','tbl_route.route_name')
                ->where('tbl_route_delivery_header.reverse_flag', '=', '0')
                ->where('tbl_route_delivery_header.status', '=', 'approved') 
                ->where('tbl_route_delivery_details.material_id', '=', $material_id)
                ->whereDate('tbl_route_delivery_details.created_at', '>=', $fromdate ) 
                ->whereDate('tbl_route_delivery_details.created_at', '<=', $todate ) ;

                if($route=='0'){
                  $data->WhereIn('tbl_route_delivery_header.route_id',explode(",",$get_routesId));
                }else{
                  $data->WhereIn('tbl_route_delivery_header.route_id',explode(",",$route));
                }
                $get_data=$data->groupBy('tbl_route_delivery_details.material_id','tbl_route_delivery_details.header_id')
                ->get();

               
               
                 
                $final_data_pop = array();
                $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		
                <thead class='text-white'>                        
               <tr style='background-color: #00000f;'>
                <th> Delivery No. </th>
                <th>Delivery Date </th>
                <th> Route </th>
                <th>Qty</th>
               </tr>
               </thead>
               <tbody>";
               $total_qty =0;
                 foreach($get_data as $key=> $row) 
                     {                   
                   
                       $total_qty += $row->total_qty ;
                        $html .= "<tr >
                        <td>".$row->route_delivery_number."</td> 
                        <td>".date('d-M-Y', strtotime($row->created_at))."</td> 
                        <td>".$row->route_name."</td>  
                        <td>".number_format($row->total_qty)."</td>  
                        "; 
                       }
                       $html .= "
                           <tr>
                           <th ></th>
                           <th ></th>
                               <th class='text-center'>Total</th>
                               <th >".number_format($total_qty)."</th>
                            <tr>";
                  $html .= " 
                                </tbody>
                            </table>";
                    $return['html'] = $html;
                       echo json_encode($return);die;
                     
                 } 
                 
            public function loading_sheet_export_pdf(Request $request)
                   { 
                 //  dd($request);
                    $final_data  		= array();  
                    $final_datas  		= array();  

                    $final_total  		= 0; 
                    $agent_name     		= array(); 
                    $agent_id     		= array();
                    $get_routes=RouteModel::all()->sortByDesc('id')->whereIn('sales_area_id',$request->sales_area_id2)->where('status', '=', 'active'); 
			    
                      $final_data = array();
                       foreach($get_routes as $key => $routes){
                         $final_data['route_ids'][$key] = $routes->id;             
                         }
                        $get_routesId=implode(",",$final_data['route_ids']); 
                  
                        $data = DB::table('tbl_route_delivery_details')
                        ->leftJoin('tbl_route_delivery_header', 'tbl_route_delivery_details.header_id', '=', 'tbl_route_delivery_header.id')
                        ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
                    
                        ->select(DB::raw('sum(tbl_route_delivery_details.base_qty) AS total_qty'),'tbl_route_delivery_details.*','tbl_route_delivery_header.route_id', 'tbl_material_master.material_name','tbl_material_master.unit_price','tbl_material_master.material_code')
                        ->where('tbl_route_delivery_header.reverse_flag', '=', '0')
                        ->where('tbl_route_delivery_header.status', '=', 'approved') 
                        ->whereDate('tbl_route_delivery_details.created_at', '>=', $request->fromdate12 ) 
                        ->whereDate('tbl_route_delivery_details.created_at', '<=', $request->todate12 ) ;
      
                        if($request->route_id12=='0'){
                          $data->WhereIn('tbl_route_delivery_header.route_id',explode(",",$get_routesId));
                        }else{
                          $data->WhereIn('tbl_route_delivery_header.route_id',explode(",",$request->route_id12));
                        }
                        $get_data=$data->groupBy('tbl_route_delivery_details.material_id')
                        ->get();
                      
                        $get_route_seller = DB::select("SELECT sales_area.id,
                        sales_area.sales_area_name,sales_area.created_at                      
                        FROM `tbl_sales_area` as sales_area                        
                        WHERE sales_area.id in (".$request->sales_area_id2.") "); 

                      $get_route_pre_order = DB::select("SELECT salesmans.id,
                        salesmans.salesman_name as pre_salesman,salesmans.salesman_type_id                      
                        FROM `tbl_salesman` as salesmans                        
                        WHERE salesmans.salesman_type_id='21' AND salesmans.route_id in (".$get_routesId.") ");
                  
                      $get_route_delivery = DB::select("SELECT salesmans.id,
                        salesmans.salesman_name as delivery_salesman,salesmans.salesman_type_id,salesmans.route_id                        
                        FROM `tbl_salesman` as salesmans                        
                        WHERE salesmans.salesman_type_id='25' AND salesmans.delivery_route in(".$get_routesId.") ");
                         
                          
                    

                  $get_company = DB::table('tbl_company')
                  ->select('tbl_company.*')
                     ->first();
                   // dd($get_company);
                
                   if($request->route_id12=='0'){
                   foreach($get_route_pre_order as $key=> $rows) 
                   {
                    $final_datas['pre_salesman'][$key] 	= (isset($rows->pre_salesman) ? $rows->pre_salesman : '');
                   }
 
                   foreach($get_route_delivery as $keys => $route_d)
                     {                         
                    $get_delivery = DB::table('tbl_salesman')
                    ->select('tbl_salesman.id','tbl_salesman.salesman_type_id','tbl_salesman.salesman_name as delivery_salesman','tbl_salesman.salesman_code as delivery_s_code')                           
                   ->where('tbl_salesman.salesman_type_id', '25')                            
                    ->whereRaw("find_in_set($route_d->route_id ,tbl_salesman.delivery_route)")
                     ->get(); 

                     foreach($get_delivery as $key => $get_deli)
                     { 
                      $final_datas['salesman_ids'][$key] =  $get_deli->id;                                             
                     $final_datas['delivery_salesman'][$key] =  $get_deli->delivery_salesman; 
                    }

                  }
                  }
                    
                    //dd($final_datas);
                   foreach($get_route_seller as $keys=> $rows) 
                   {
                    
                       $final_datas['sales_area_name'] 	= (isset($rows->sales_area_name) ?  $rows->sales_area_name : '');
                       if($request->route_id12=='0'){

                       }else{
                          $final_datas['pre_salesman']  = (isset($get_route_pre_order->pre_salesman) ? $get_route_pre_order->pre_salesman : '');
                          $final_datas['delivery_salesman']	= (isset($get_route_delivery->delivery_salesman) ? $get_route_delivery->delivery_salesman : '');
                      } 
                      $final_datas['fromdate']		            	= 	$request->fromdate12;
                      $final_datas['todate'] 		            	= 	$request->todate12 ; 
                   }
                 //  dd($final_datas);
                 $final_data['request_route_id']   			= 	(isset($request->route_id12) ? $request->route_id12 : '0');
                       // dd($final_data);
                    $pdf=PDF::loadView('export.pdf.loading_sheet_export_pdf',compact('get_data','get_route_seller','final_data','final_datas','get_company'));
                    return $pdf->download('loading_sheet.pdf');
                  
                   }  
                
         } 