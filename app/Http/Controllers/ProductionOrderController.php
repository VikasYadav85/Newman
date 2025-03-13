<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductionOrderModel;
use App\Models\RoutingModel;
use App\Models\ManageCodeModel;
use App\Models\BillOfMaterial;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use Illuminate\Validation\ValidationException;
use DateTime;
use Illuminate\Http\Response;

class ProductionOrderController extends Controller
{
    public function index()
     {
        $material=MaterialMasterModel::whereIn('material_types_id',['3','18'])->where('status','=','active')
                 ->orderBy('material_name', 'asc')->get();
 
        return view('Manufacturing.production_order_list',compact('material'));
   
     }

    public function production_order_ajax_list(Request $request)
     { 
            
       if ($request->ajax()) {
         $role = login_role_info();
         $current_date=date("Y-m-d"); 
            
           $query = DB::table('tbl_production_order_header as riheader')
               ->select('riheader.*','material_master.material_code', 'material_master.material_name', 'bill_material.bom_code', 'bill_material.bom_name', 'work_center.work_center_code', 'work_center.work_center_name')
               ->leftJoin('tbl_bills_material_header as bill_material', 'riheader.bill_of_material', '=', 'bill_material.id')
               ->leftJoin('tbl_work_center_header as work_center', 'riheader.workcenter', '=', 'work_center.id')
               ->leftJoin('tbl_material_master as material_master', 'riheader.product', '=', 'material_master.id')
               ->whereNotNull('riheader.id')
               ->orderBy('riheader.id', 'DESC');
               if(count($request->all()) < 1)
                {
                   $query->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
                }	
            
               if($request->get('fromdate') != '')
                {
                   $query->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
                }
                if($request->material)
                 {
                   $query->whereIn('product',explode(",",$request->material));
                 }
                
               $get_data=$query->get()->all();
                
            $array_data = array();
            foreach ($get_data as $key => $row)
             {
                $array_data[$key]['production_order']   = $row->production_order;
                $array_data[$key]['production_date']    = date('d-m-Y',strtotime($row->production_date));
                $array_data[$key]['status']             = $row->status;
                $array_data[$key]['fg_status']          = $row->fg_status;
                $array_data[$key]['material_code']      = $row->material_code . ' - ' . ucfirst($row->material_name);
                $array_data[$key]['bom_code']           = $row->bom_code . ' ' . ucfirst($row->bom_name);
                $array_data[$key]['work_center_code']   = $row->work_center_code . ' ' . ucfirst($row->work_center_name);
                $array_data[$key]['id']                 = $row->id;
             } 
       
       return Datatables::of($array_data)
        ->addColumn('action', function ($array_data) {
           $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
            <a class="dropdown-item" href="production_order_edit/'.$array_data['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a> 
           <a class="dropdown-item" href="production_order_view/'.$array_data['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
          </a>';
               
          $edit_button .=' </ul>  </div>';
 
         return $edit_button;
       })
       ->rawColumns(['action'])
       ->make(true); 
 
       }	
      
     }

   public function add()
    {
        $last_code1 =null;
        $result = DB::table('tbl_production_order_header')->select('tbl_production_order_header.production_order','tbl_production_order_header.id')->orderBy('id', 'DESC')->get()->first(); 

        if($result=='') 
          {  
            $getcode = ManageCodeModel::where('id', 1)->first();
            $last_code = $getcode->production_order;
          }
         
        else
          {
             $getcode = $result->production_order; 
             $last_code = ++$getcode; 
          }
          
          $login_data = session()->all(); 
          $login_user = DB::table('tbl_user')
            ->select('tbl_user.*')
            ->where('id',$login_data["user_id"])->get(); 
          
        /* $bill_of_material=DB::table('tbl_bills_material_header')->select('tbl_bills_material_header.product_description')->get();
         
         foreach($bill_of_material as $bill_of_material_data)
          {
             $material =MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=', '3')->where('status', '=', 'active')->where('id', $bill_of_material_data->product_description);
          } */

          $material=DB::table('tbl_bills_material_header')
              ->leftJoin('tbl_material_master', 'tbl_bills_material_header.product_description', '=', 'tbl_material_master.id')
              ->select('tbl_material_master.*')
              ->where('tbl_bills_material_header.status','=','active')
              ->groupBy('tbl_material_master.id')
              ->get();
           
         $unit=DB::table('tbl_unit_of_measurement')->select('tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.id')->where('status','=','active')->whereIn('id',[1,2,3])->get();


         $data = DB::table('tbl_batchsetups_header')
              ->leftJoin('tbl_batchsetups_details', 'tbl_batchsetups_header.id', '=', 'tbl_batchsetups_details.header_id')
               ->select('tbl_batchsetups_header.id as header_id','tbl_batchsetups_header.material_type as mat_type','tbl_batchsetups_header.batch_type','tbl_batchsetups_details.*')
               ->get()->all(); 

	
	     	if(!empty($data))
         {
			
            $result = DB::table('tbl_production_order_header')->select('tbl_production_order_header.batch_number','tbl_production_order_header.id') ->orderBy('id', 'DESC')->get()->first(); 

                  if($result=='') 
                    {  
                      $getcode = DB::table('tbl_batchsetups_details')->select('tbl_batchsetups_details.batch_input_field as batch_number','tbl_batchsetups_details.id') ->orderBy('id', 'asc')->get()->first(); 
                      $last_code1 = $getcode->batch_number;
                    }
                  else
                    {
                      $getcode = $result->batch_number; 
                      $last_code1 = ++$getcode; 
                    }

	      	}
 
        return view('Manufacturing.production_order',compact('login_user','last_code','material','unit','data','last_code1'));

     }

     public function edit($id)
      {
         $result = DB::table('tbl_production_order_header')
                  ->select('tbl_production_order_header.*','tbl_work_center_header.id as work_id','tbl_work_center_header.work_center_code','tbl_work_center_header.work_center_name','tbl_user.first_name','tbl_user.id as user_id')
                 ->leftjoin('tbl_work_center_header','tbl_production_order_header.workcenter','=','tbl_work_center_header.id')
                 ->leftjoin('tbl_user','tbl_production_order_header.created_by','=','tbl_user.id')
                 ->where('tbl_production_order_header.id',$id)
                 ->first();  
   
         $bill_of_material12=DB::table('tbl_production_order_header')
                 ->leftjoin('tbl_production_order_material_details as material_details','tbl_production_order_header.id','=','material_details.header_id')
                 ->leftjoin('tbl_material_master','material_details.material_description','=','tbl_material_master.id')
                 ->leftjoin('tbl_unit_of_measurement as uom','material_details.uom','=','uom.id')
                 ->leftjoin('tbl_unit_of_measurement as puom','material_details.production_uom','=','puom.id')
                 ->select('material_details.*','tbl_material_master.material_code','tbl_material_master.material_name','uom.unit_notation','puom.unit_notation as punit_notation')->where('tbl_production_order_header.id',$id)->get();
                 
         $operation_status=DB::table('tbl_production_order_header')
                 ->leftjoin('tbl_production_order_operation_status as operation_details','tbl_production_order_header.id','=','operation_details.header_id')
                 ->leftjoin('tbl_work_center_header','operation_details.work_station_id','=','tbl_work_center_header.id')
                 ->select('operation_details.*','tbl_work_center_header.id')
                 ->where('tbl_production_order_header.id',$id)
                 ->get();
                 
         $order_cost=DB::table('tbl_production_order_header')
                 ->leftjoin('tbl_production_order_cost as order_cost_details','tbl_production_order_header.id','=','order_cost_details.header_id')
                 ->select('order_cost_details.*')->where('tbl_production_order_header.id',$id)->first();
              
         $confirmation=DB::table('tbl_production_order_header')
                 ->leftjoin('tbl_production_order_confirmation as confirmation_details','tbl_production_order_header.id','=','confirmation_details.header_id')
                 ->select('confirmation_details.*')
                 ->where('tbl_production_order_header.id',$id)
                 ->first();
           
         if($confirmation)
          {
            
            // $startDate = \Carbon\Carbon::parse($confirmation->start_date);
            // $completionDate = \Carbon\Carbon::parse($confirmation->completion_date);
            // $start_time = \Carbon\Carbon::parse($confirmation->start_time);
            // $completion_time = \Carbon\Carbon::parse($confirmation->completion_time);
            // $diff = $completionDate->diff($startDate);
            // $diff1 = $completion_time->diff($start_time);
             
            $startDate = new DateTime($confirmation->start_date);
            $completionDate = new DateTime($confirmation->completion_date);
            $start_time = Carbon::parse($confirmation->start_time);
            $completion_time = Carbon::parse($confirmation->completion_time);
              
            $completionDate->modify('+1 day');
            $interval = $startDate->diff($completionDate);

            $timediffrent=$start_time->diff($completion_time);

            $hours = $timediffrent->h;
            $days = $interval->d;
            $minutes = $timediffrent->i;
            $calculation_hours="Days: $days , Hours: $hours  , Minute: $minutes ";
            
          }
         else
          {
            $calculation_hours="";
          }

          $login_data = session()->all(); 
          $login_user = DB::table('tbl_user')
            ->select('tbl_user.*')
            ->where('id',$login_data["user_id"])->get(); 
          
          $bill_of_material=DB::table('tbl_bills_material_header')->select('tbl_bills_material_header.*')->get();
         
          $material=DB::table('tbl_bills_material_header')
              ->leftJoin('tbl_material_master', 'tbl_bills_material_header.product_description', '=', 'tbl_material_master.id')
               ->select('tbl_material_master.*')
               ->where('tbl_bills_material_header.status','=','active')
               ->groupBy('tbl_material_master.id')
               ->get();
          
         $unit=DB::table('tbl_unit_of_measurement')->select('tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.id')->where('status','=','active')->whereIn('id',[1,2,3])->get();

         $data = DB::table('tbl_batchsetups_header')
            ->leftJoin('tbl_batchsetups_details', 'tbl_batchsetups_header.id', '=', 'tbl_batchsetups_details.header_id')
            ->select('tbl_batchsetups_header.id as header_id','tbl_batchsetups_header.material_type as mat_type','tbl_batchsetups_header.batch_type','tbl_batchsetups_details.*')
            ->get()->all(); 
 
        if(!empty($data))
         {
    
            $result1 = DB::table('tbl_production_order_header')->select('tbl_production_order_header.batch_number','tbl_production_order_header.id') ->orderBy('id', 'DESC')->get()->first(); 

                if($result1=='') 
                 {  
                    $getcode = DB::table('tbl_batchsetups_details')->select('tbl_batchsetups_details.batch_input_field as batch_number','tbl_batchsetups_details.id') ->orderBy('id', 'asc')->get()->first(); 
                    $last_code1 = $getcode->batch_number;
                 }
                else
                 {
                    $getcode = $result1->batch_number; 
                    $last_code1 = ++$getcode; 
                 }

          }

        return view('Manufacturing.production_order_edit',compact('login_user','result','material','unit','bill_of_material','bill_of_material12','operation_status','order_cost','confirmation','calculation_hours','data','last_code1'));

     }
     public function Damaged_Percentage($id)
     {
       $material_master_uom = DB::table('tbl_bills_material_header')
       ->select('tbl_bills_material_header.id', 'tbl_bills_material_header.bom_code', 'tbl_bills_material_header.standard_damage_qty')
       ->where('tbl_bills_material_header.id',$id)
       ->get()->first();
    
       if ($material_master_uom) {
         return response()->json(['standard_damage_qty' => $material_master_uom->standard_damage_qty]);
     } else {
         return response()->json(['error' => 'Data not found'], 404); 
     }
     }
     public function get_bill_material_uom($product)
        {
       $material_master_uom = DB::table('tbl_material_master')
     ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
     ->select('tbl_material_master.id', 'tbl_material_master.uom_id','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
     ->where('tbl_material_master.id',$product)
     ->get()->first();

     echo json_encode($material_master_uom);
     die;
     }

   public function get_bill_of_material($id)
    {
         
           $billsmateriual=DB::table('tbl_bills_material_header')
                  ->select('tbl_bills_material_header.*') 
                  ->where('product_description',$id)->get(); 
        
        ?>
          <option  value=""> </option>
        <?php
        foreach($billsmateriual as $billsmateriual_data)
         {
           ?>
              <option value="<?php echo $billsmateriual_data->id ?>"> <?php echo $billsmateriual_data->bom_code.'-'.$billsmateriual_data->bom_name ?> </option>	
           <?php		
         }
   
     }

    public function get_shelf_days_of_material($date,$id)
     {
         
          $shelf_day=DB::table('tbl_material_master')
                  ->select('tbl_material_master.shelf_life','tbl_material_master.id') 
                  ->where('id',$id)->first(); 
  
          $shelf_life = $shelf_day->shelf_life;
          $shelf_life = (int)str_replace('"', '', $shelf_life);
          $date = Carbon::parse($date);
          $newDate = $date->addDays($shelf_life);
          $expiry= $newDate->toDateString();
 
           return response()->json($expiry);
     }

   public function get_work_center_data($id)
    {
             
            $billsmateriual=DB::table('tbl_bills_material_header')
                  ->leftjoin('tbl_routing_header','tbl_bills_material_header.routing_id','=','tbl_routing_header.id')
                  ->leftjoin('tbl_work_center_header','tbl_routing_header.working_center_id','=','tbl_work_center_header.id')
                  ->select('tbl_work_center_header.id','tbl_work_center_header.work_center_code','tbl_work_center_header.work_center_name') 
                  ->where('tbl_bills_material_header.id',$id)->get()->first();
                  
                  return response()->json($billsmateriual);
    }

   public function get_materials_data12($production_unit,$bill_of_material,$qty_to_produced)
    {
       /*  dd($production_unit,$bill_of_material,$qty_to_produced); */

         $billsmateriual=DB::table('tbl_bills_material_header')
            ->leftjoin('tbl_bills_material_details','tbl_bills_material_header.id','=','tbl_bills_material_details.header_id')
            ->leftjoin('tbl_material_master','tbl_bills_material_details.material_description','=','tbl_material_master.id')
            ->leftjoin('tbl_material_master as material','tbl_bills_material_header.product_description','=','material.id')
            ->leftjoin('tbl_unit_of_measurement','tbl_bills_material_details.uom_id','=','tbl_unit_of_measurement.id')
            ->select('tbl_bills_material_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_material_master.id as material_id','material.alt_packing_size','tbl_bills_material_header.product_description') 
            ->where('tbl_bills_material_header.id',$bill_of_material)
            ->OrderBy('tbl_bills_material_details.id','ASC')
            ->get();
 
              if($production_unit==1)
               {
                 $unit="CAR";
               }
              if($production_unit==2)
               {
                  $unit="DZN";
               }
              if($production_unit==3)
               {
                  $unit="PCS";
               }

               if($production_unit==4)
               {
                  $unit="Kgs";
               }

            $html = "";
            $qty="";
            foreach ($billsmateriual as $key => $billsmaterial_data)
             {
               $data= explode(",",$billsmaterial_data->alt_packing_size);
         
               if($production_unit==1)
                {
                  
                  $qty=($qty_to_produced*$data[1])*($billsmaterial_data->quantity);

                }
               if($production_unit==2)
                {
                  $qty=($qty_to_produced*$data[2])*($billsmaterial_data->quantity);

                }
               if($production_unit==3)
                {
                   $qty= ($qty_to_produced*$data[0])*($billsmaterial_data->quantity);

                }

                if($production_unit==4)
                {
                   $qty= ($qty_to_produced*$data[0])*($billsmaterial_data->quantity);

                }
              
                $html .= "<tr>";
                $html .= "<td id='spareamunt_" . $key . "'> 
                             <label class='spare_amunt_text font-weight-bold ml-4' id='index_" . $key . "' for='comment'>" . ($key + 1) . "</label>
                         </td>";
                $html .= "<td style='width: 15%;' id='mitem_" . $key . "'> 
                             <input type='text' id='get_material1_" . $key . "' name='material_name1[]' class='form-control get_material1' value='" . $billsmaterial_data->material_code . '-' . $billsmaterial_data->material_name . "' readonly>
                             <input type='hidden' id='get_material_" . $key . "' name='material_name[]' class='form-control get_material' value='" . $billsmaterial_data->material_id. "' readonly>
                         </td>";
                $html .= "<td id='uitem_" . $key . "' style='width: 10%;'>
                             <label class='luom_" . $key . " font-weight-bold ml-4' id='uom_" . $key . "'>" . $billsmaterial_data->unit_notation . "</label>
                             <input type='hidden' id='uomh_" . $key . "' name='uomh[]' class='form-control uomh' value='" . $billsmaterial_data->uom_id . "'>
                             <input autocomplete='off' value='" . $billsmaterial_data->unit_price . "' id='price_" . $key . "' type='hidden' name='price[]' class='form-control price' required=''> 
                         </td>";
                 
                $html .= "<td id='qitem_" . $key . "'> 
                             <input autocomplete='off' value='" .$billsmaterial_data->quantity. "' id='qty_" . $key . "' type='text' name='quantity[]' class='form-control quantity' required='' readonly>
                             <input autocomplete='off' id='rowm_" . $key . "' type='hidden' name='rowm[]' value='0' class='form-control rowm' required>
                             <input autocomplete='off' id='spare_amunt' type='hidden' name='spare_amunt[]' value='" . $billsmaterial_data->total_amount . "' class='form-control spare_amunt' required>
                             <input type='hidden' id='puomh_" . $key . "' name='puomh[]' class='form-control puomh' value='" . $production_unit . "'>
                         </td>";
             
                $html .= "<td id='pqitem_" . $key . "'> 
                         <input autocomplete='off' value='".$qty."' id='pqty_" . $key . "' type='text' name='pquantity[]' class='form-control pquantity' required='' readonly>
                        </td>";
                $html .= "<td id='titem_" . $key . "'> 
                        <input autocomplete='off' value='' id='transfer_qty_" . $key . "' type='text' name='transfer_qty[]' class='form-control transfer_qty' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)' readonly>
                    </td>";
                $html .= "<td id='qitem_" . $key . "'> 
                             <input autocomplete='off' value='' id='consumed_qty_" . $key . "' type='text' name='consumed_qty[]' class='form-control consumed_qty' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)' >
                         </td>";
                $html .= "<td id='ritem_" . $key . "'> 
                             <input autocomplete='off' value='' id='remaining_qty_" . $key . "' type='text' name='remaining_qty[]' class='form-control remaining_qty' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)' readonly>
                         </td></tr>";
               
            }  
            
            $return['html'] = $html;
            echo json_encode($return);
            die;
     }


     public function get_routing_data12($production_unit,$bill_of_material)
      {
           
            $billsmateriual=DB::table('tbl_bills_routing_operation_details')
                  ->leftjoin('tbl_work_center_header','tbl_bills_routing_operation_details.work_station_id','=','tbl_work_center_header.id')
                  ->leftjoin('tbl_bills_material_header','tbl_bills_routing_operation_details.header_id','=','tbl_bills_material_header.id')
                  ->select('tbl_work_center_header.id','tbl_bills_routing_operation_details.operation_id','tbl_bills_routing_operation_details.sequence_id','tbl_bills_routing_operation_details.description','tbl_bills_routing_operation_details.operation_time','tbl_bills_routing_operation_details.status') 
                  ->where('tbl_bills_routing_operation_details.header_id',$bill_of_material)
                  ->orderBy('tbl_bills_routing_operation_details.sequence_id','asc')
                  ->get();
         
            $html = "";
          foreach($billsmateriual as $key => $details_data)
           {
              
            $work_operation=DB::table('tbl_work_center_opration_details')
               ->select('tbl_work_center_opration_details.*')
               ->where('tbl_work_center_opration_details.id',$details_data->operation_id)
               ->first();
              
			      $work_header=DB::table('tbl_work_center_header')
               ->select('tbl_work_center_header.*')
               ->where('tbl_work_center_header.id',$details_data->id)
               ->first();
 
            $html .= "<tr id='row_".$key."'>
              <td> 
                <input value='".$details_data->sequence_id."' id='sequence_id_".$key."' type='text' name='sequence_id[]' class='form-control sequence_id' autocomplete='off' readonly> 
              </td>
              <td>
                <input value='".$work_operation->operation."' id='operation1_".$key."' type='text' name='operation1[]' class='form-control operation1' autocomplete='off' readonly>
                <input value='".$work_operation->id."' id='operation'".$key."' type='hidden' name='operation[]' class='form-control operation' autocomplete='off'>
              
              </td>
              <td> 
                <input value='".$work_header->work_center_name."' id='workstation_".$key."' type='text' name='workstation[]' class='form-control workstation' autocomplete='off'>
                <input value='".$work_header->id."' id='workstation_".$key."' type='hidden' name='workstation_id[]' class='form-control workstation_id' autocomplete='off' readonly>
              </td> 
              <td>
               
                <select class='form-control status2' name='status2[]' id='status2_".$details_data->sequence_id."' data-id='".$details_data->sequence_id."'>
                   <option value=''></option>
                   <option " . ($details_data->status == 'Pending' ? 'selected' : '') . " value='Pending'>Pending</option>
                   <option " . ($details_data->status == 'Closed' ? 'selected' : '') . " value='Closed'>Closed</option>
   
                </select>
                <input value='Pending' id='status1_".$key."' type='hidden' name='status1[]' class='form-control status1' autocomplete='off' readonly>
               </td>
              
              <td>
               <input value='".$details_data->description."' id='description_".$key."' type='text' name='description[]' class='form-control description' autocomplete='off' readonly> 
               </td>
              <td>
               <input value='".$details_data->operation_time."' id='operation_time_".$key."' type='text' name='operation_time[]' class='form-control operation_time' autocomplete='off' readonly>
              </td>
              </tr>";
        }
            
            $return['html'] = $html;
            echo json_encode($return);
            die;
     }


     public function get_operation_cost_data($production_unit,$bill_of_material,$qty_to_produced,$work_center_id)
      { 
              
             $billsmateriual=DB::table('tbl_work_center_header')
                  ->leftjoin('tbl_routing_header','tbl_work_center_header.id','=','tbl_routing_header.working_center_id')
                  ->leftjoin('tbl_bills_material_header','tbl_routing_header.id','=','tbl_bills_material_header.routing_id')
                  ->select('tbl_work_center_header.item_description_total','tbl_bills_material_header.material_total_price') 
                  ->where('tbl_work_center_header.id',$work_center_id)->get()->first();
             
                  return response()->json($billsmateriual);
      }

     public function save(Request $request)
      { 
              
          $user_id=Session::get('user_id'); 
          $current = Carbon::now();
          $curdate=null;
          if($request->updated_id)
           {
             
               if($request->status=='Complete')
                {
                    
                  if($request->start_date=='' || $request->start_time=='' || $request->completion_date=='' || $request->completion_time=='' ||  $request->produced_quantity=='' || $request->manufactured_date=='' || $request->expiry_date=='')
                   {
                    DB::beginTransaction();
                    try{

                      DB::rollback();
                    
                      return redirect(url("production_order_edit/".$request->updated_id.""))->with('alertMessage', 'Fill All Mandatory Field');
                     
                     }
                     catch (\Exception $exception)
                     {
                        
                         DB::rollback();
                         return redirect(route('production_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                     }

                   } 
                  else
                   {
                    
                     DB::beginTransaction();
                     try {
   
                     $operation_details= DB::table('tbl_production_order_operation_status')
                        ->where('header_id', $request->updated_id)
                        ->get()->first();
                   
                   if($operation_details!='')   
                       {
                         $operation_details= DB::table('tbl_production_order_operation_status')
                            ->where('header_id', $request->updated_id)
                            ->delete();  
                       }
     
                    $material_details= DB::table('tbl_production_order_material_details')
                        ->where('header_id', $request->updated_id)
                        ->get()->first();
                   
                  if($material_details!='')   
                       {
                        $material_details= DB::table('tbl_production_order_material_details')
                           ->where('header_id', $request->updated_id)
                           ->delete();  
                       }
     
                       $order_cost_details= DB::table('tbl_production_order_cost')
                           ->where('header_id', $request->updated_id)
                           ->get()->first();
                     
                    if($order_cost_details!='')   
                         {
                          $order_cost_details= DB::table('tbl_production_order_cost')
                             ->where('header_id', $request->updated_id)
                             ->delete();  
                         }
     
     
                         $order_confirm_details= DB::table('tbl_production_order_confirmation')
                             ->where('header_id', $request->updated_id)
                             ->get()->first();
                       
                      if($order_confirm_details!='')   
                           {
                            $order_confirm_details= DB::table('tbl_production_order_confirmation')
                               ->where('header_id', $request->updated_id)
                               ->delete();  
                           }
 
                         $data1=array(
   
                                'production_order'     =>  $request->production_order,
                                'production_date'      =>  $request->order_date,
                                'product'              =>  $request->product,
                                'bill_of_material'     =>  $request->bill_of_material,
                                'workcenter'           =>  $request->work_center_id,
                                'created_by'           =>  $request->createdby, 
                                'qty_to_produced'      =>  $request->qty_to_produced, 
                                'production_unit'      =>  $request->production_unit, 
                                'damaged_percentage'   =>  $request->damaged_percentage, 
                                'production_remark'    =>  $request->production_remark, 
                                'status'               =>  $request->status, 
                                'updated_at'           =>  $current,
                                'updated_user'         =>  $user_id,
                                'complition_date'      =>  $request->completion_date,
                           
                           );
   
                       $header_id =DB::table('tbl_production_order_header')->where('id',$request->updated_id)->update($data1);
    
                    //  foreach($request['sequence_id'] as $key => $n)
                    //   { 
   
                    //        $data2=array( 
                    //             'header_id'                => $request->updated_id,
                    //             'sequence_id'              => $request->sequence_id[$key],
                    //             'operation_id'             => $request->operation[$key],
                    //             'work_station_id'          => $request->workstation_id[$key], 
                    //             'status'                   => $request->status2_id[$key], 
                    //             'description'              => $request->description[$key], 
                    //             'operation_time'           => $request->operation_time[$key], 
                    //             'updated_at'               => $current,
                    //        );
   
                    //       DB::table('tbl_production_order_operation_status')->insert($data2); 
                    //   }
   
                     foreach($request['material_name'] as $key => $n)
                      {
   
                           $data3=array(
                              'header_id'            => $request->updated_id,
                              'material_description' => $request->material_name[$key],
                              'uom' 	                => $request->uomh[$key],
                              'unit_price'           => $request->price[$key],
                              'quantity'             => $request->quantity[$key],
                              'spare_amunt'          => $request->spare_amunt[$key], 
                              'production_uom'       => $request->puomh[$key], 
                              'production_quantity'  => $request->pquantity[$key], 
                              'consumed_qty'         => $request->consumed_qty[$key], 
                              'transfer_qty'         => $request->transfer_qty[$key], 
                              'remaining_qty'        => $request->remaining_qty[$key], 
                              'updated_at'           => $current,
                           );
                           
                        DB::table('tbl_production_order_material_details')->insert($data3);
                     
                     }
                    
                    //  $data4=array(
                    //         'header_id'                  =>  $request->updated_id,
                    //         'planned_operating_cost'     =>  $request->planned_operating_cost,
                    //         'additional_operating_cost'  =>  $request->additional_operating_cost,
                    //         'total_operating_cost'       =>  $request->total_operating_cost,
                    //         'actual_operating_cost'      =>  $request->actual_operating_cost,
                    //         'total_material_cost'        =>  $request->total_material_cost,
                    //         'total_damaged_cost'         =>  $request->total_damaged_cost, 
                    //         'total_production_cost'      =>  $request->total_production_cost, 
                    //         'production_per_unit_cost'   =>  $request->production_per_unit_cost, 
                    //         'remark'                     =>  $request->remark, 
                    //         'updated_at'                 =>  $current,
                        
                    //     );
                        
                    // $productionheader_id =DB::table('tbl_production_order_cost')->insertGetId($data4);
                       
                    $data5=array(
                        'header_id'               =>  $request->updated_id,
                        'start_date'              =>  $request->start_date,
                        'start_time'              =>  $request->start_time,
                        'completion_date'         =>  $request->completion_date,
                        'completion_time'         =>  $request->completion_time,
                        'total_production_hours'  =>  $request->total_production_hours,
                        'produced_qty'            =>  $request->produced_quantity, 
                        'rejected_qty'            =>  $request->rejected_quantity, 
                        // 'batch_number'            =>  $request->batch_number, 
                        'manufactured_date'       =>  $request->manufactured_date, 
                        'expiry_date'             =>  $request->expiry_date, 
                        'updated_at'              =>  $current,
                     
                     );
            
                    $production_orderheader_id =DB::table('tbl_production_order_confirmation')->insertGetId($data5);
     
                      DB::commit();
                      return redirect(route('production_order_list'))->with('successMessage', 'Production Order Update Successfully');
                   }
                   catch (\Exception $exception)
                    {
                       
                       DB::rollback();
                       return redirect(route('production_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                    }
   
                }

                }
               else if($request->status=='Cancel')
                {
                   
                  if($request->start_date=='' || $request->start_time=='' || $request->completion_date=='' || $request->completion_time=='' ||  $request->produced_quantity=='' || $request->manufactured_date=='' || $request->expiry_date=='')
                   {
                    DB::beginTransaction();
                    try{

                      DB::rollback();
                    
                      return redirect(url("production_order_edit/".$request->updated_id.""))->with('alertMessage', 'Fill All Mandatory Field');
                     
                     }
                     catch (\Exception $exception)
                     {
                        
                         DB::rollback();
                         return redirect(route('production_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                     }

                   } 
                  else
                   {
                    
                     DB::beginTransaction();
                     try {
   
                     $operation_details= DB::table('tbl_production_order_operation_status')
                        ->where('header_id', $request->updated_id)
                        ->get()->first();
                   
                   if($operation_details!='')   
                     {
                         $operation_details= DB::table('tbl_production_order_operation_status')
                           ->where('header_id', $request->updated_id)
                           ->delete();  
                     }
     
                    $material_details= DB::table('tbl_production_order_material_details')
                         ->where('header_id', $request->updated_id)
                         ->get()->first();
                   
                   if($material_details!='')   
                     {
                        $material_details= DB::table('tbl_production_order_material_details')
                           ->where('header_id', $request->updated_id)
                           ->delete();  
                     }
     
                       $order_cost_details= DB::table('tbl_production_order_cost')
                          ->where('header_id', $request->updated_id)
                          ->get()->first();
                     
                    if($order_cost_details!='')   
                      {
                          $order_cost_details= DB::table('tbl_production_order_cost')
                            ->where('header_id', $request->updated_id)
                            ->delete();  
                      }
     
     
                         $order_confirm_details= DB::table('tbl_production_order_confirmation')
                            ->where('header_id', $request->updated_id)
                            ->get()->first();
                       
                      if($order_confirm_details!='')   
                        {
                            $order_confirm_details= DB::table('tbl_production_order_confirmation')
                                ->where('header_id', $request->updated_id)
                                ->delete();  
                        }


    
                         $data1=array(
   
                            'production_order'     =>  $request->production_order,
                            'production_date'      =>  $request->order_date,
                            'product'              =>  $request->product,
                            'bill_of_material'     =>  $request->bill_of_material,
                            'workcenter'           =>  $request->work_center_id,
                            'created_by'           =>  $request->createdby, 
                            'qty_to_produced'      =>  $request->qty_to_produced, 
                            'production_unit'      =>  $request->production_unit, 
                            'damaged_percentage'   =>  $request->damaged_percentage, 
                            'production_remark'    =>  $request->production_remark, 
                            'status'               =>  $request->status, 
                            'updated_at'           =>  $current,
                            'updated_user'         =>  $user_id,
                            'complition_date'      =>  $request->completion_date,
                           
                           );
   
                       $header_id =DB::table('tbl_production_order_header')->where('id',$request->updated_id)->update($data1);
    
                    //  foreach($request['sequence_id'] as $key => $n)
                    //   { 
   
                    //        $data2=array( 
                    //           'header_id'                => $request->updated_id,
                    //           'sequence_id'              => $request->sequence_id[$key],
                    //           'operation_id'             => $request->operation[$key],
                    //           'work_station_id'          => $request->workstation_id[$key], 
                    //           'status'                   => $request->status2_id[$key], 
                    //           'description'              => $request->description[$key], 
                    //           'operation_time'           => $request->operation_time[$key], 
                    //           'updated_at'               => $current,
                    //        );
   
                    //       DB::table('tbl_production_order_operation_status')->insert($data2); 
                    //   }
   
                       
                     foreach($request['material_name'] as $key => $n)
                      {
   
                           $data3=array(
                              'header_id'            => $request->updated_id,
                              'material_description' => $request->material_name[$key],
                              'uom' 	                => $request->uomh[$key],
                              'unit_price'           => $request->price[$key],
                              'quantity'             => $request->quantity[$key],
                              'spare_amunt'          => $request->spare_amunt[$key], 
                              'production_uom'       => $request->puomh[$key], 
                              'production_quantity'  => $request->pquantity[$key], 
                              'consumed_qty'         => $request->consumed_qty[$key], 
                              'transfer_qty'         => $request->transfer_qty[$key], 
                              'remaining_qty'        => $request->remaining_qty[$key], 
                              'updated_at'           => $current,
                           );
                            
   
                        DB::table('tbl_production_order_material_details')->insert($data3);
 
                        $query1 = DB::table('tbl_production_stock')
                          ->where('production_id', $request->updated_id)
                          ->get()->all();

                        foreach($query1 as $key1 => $product)
                         {
                              $query = DB::table('tbl_warehouse_stock')
                                ->where('material_id','=',$request->material_name[$key])
                                ->get()->all();
                          
                              $count=count($query);
                              
                              if($count>0)
                               {
                                  // incrementing main warehouse stock
                                    $query = DB::table('tbl_warehouse_stock')
                                    ->where('material_id','=',$request->material_name[$key]); 
                                    $query->decrement('qty',$product->product_stock);
                                    
                               } 
                         }

                          DB::table('tbl_production_stock')
                            ->where('production_id', $request->updated_id)
                            ->where('material_id','=',$request->material_name[$key])
                            ->delete();
                      
                     
                     }
                    
                    //  $data4=array(
                    //       'header_id'                  =>  $request->updated_id,
                    //       'planned_operating_cost'     =>  $request->planned_operating_cost,
                    //       'additional_operating_cost'  =>  $request->additional_operating_cost,
                    //       'total_operating_cost'       =>  $request->total_operating_cost,
                    //       'actual_operating_cost'      =>  $request->actual_operating_cost,
                    //       'total_material_cost'        =>  $request->total_material_cost,
                    //       'total_damaged_cost'         =>  $request->total_damaged_cost, 
                    //       'total_production_cost'      =>  $request->total_production_cost, 
                    //       'production_per_unit_cost'   =>  $request->production_per_unit_cost, 
                    //       'remark'                     =>  $request->remark, 
                    //       'updated_at'                 =>  $current,
                        
                    //     );
                        
                    // $productionheader_id =DB::table('tbl_production_order_cost')->insertGetId($data4);
                         
                    $data5=array(
                        'header_id'               =>  $request->updated_id,
                        'start_date'              =>  $request->start_date,
                        'start_time'              =>  $request->start_time,
                        'completion_date'         =>  $request->completion_date,
                        'completion_time'         =>  $request->completion_time,
                        'total_production_hours'  =>  $request->total_production_hours,
                        'produced_qty'            =>  $request->produced_quantity, 
                        'rejected_qty'            =>  $request->rejected_quantity, 
                        'manufactured_date'       =>  $request->manufactured_date, 
                        'expiry_date'             =>  $request->expiry_date, 
                        'updated_at'              =>  $current,
                     
                     );
            
                    $production_orderheader_id =DB::table('tbl_production_order_confirmation')->insertGetId($data5);
     
                    DB::commit();
                    return redirect(route('production_order_list'))->with('successMessage', 'Production Order Update Successfully');
                   }
                   catch (\Exception $exception)
                    {
                        
                       DB::rollback();
                       return redirect(route('production_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                    }
   
                 }
 
                }
               else
                {

                  DB::beginTransaction();
                  try{

                  $operation_details= DB::table('tbl_production_order_operation_status')
                    ->where('header_id', $request->updated_id)
                    ->get()->first();
                
                if($operation_details!='')   
                  {
                      $operation_details= DB::table('tbl_production_order_operation_status')
                          ->where('header_id', $request->updated_id)
                          ->delete();  
                  }
  
                 $material_details= DB::table('tbl_production_order_material_details')
                    ->where('header_id', $request->updated_id)
                    ->get()->first();
                
               if($material_details!='')   
                {
                     $material_details= DB::table('tbl_production_order_material_details')
                        ->where('header_id', $request->updated_id)
                        ->delete();  
                }
  
                    $order_cost_details= DB::table('tbl_production_order_cost')
                      ->where('header_id', $request->updated_id)
                      ->get()->first();
                  
                 if($order_cost_details!='')   
                  {
                       $order_cost_details= DB::table('tbl_production_order_cost')
                          ->where('header_id', $request->updated_id)
                          ->delete();  
                  }

                      $ope_status= DB::table('tbl_production_order_operation_status')
                        ->where('header_id', $request->updated_id)
                        ->get()->first();
                  
                 if($ope_status!='')   
                  {
                       DB::table('tbl_production_order_operation_status')
                        ->where('header_id', $request->updated_id)
                        ->delete();  
                  }
  
  
                      $order_confirm_details= DB::table('tbl_production_order_confirmation')
                        ->where('header_id', $request->updated_id)
                        ->get()->first();
                    
                   if($order_confirm_details!='')   
                    {
                         $order_confirm_details= DB::table('tbl_production_order_confirmation')
                            ->where('header_id', $request->updated_id)
                            ->delete();  
                    }


                     if($request->status=='Start')
                      {
                           $curdate=$current;
                         
                      }
 
                      $data1=array(

                          'production_order'     =>  $request->production_order,
                          'production_date'      =>  $request->order_date,
                          'product'              =>  $request->product,
                          'bill_of_material'     =>  $request->bill_of_material,
                          'workcenter'           =>  $request->work_center_id,
                          'created_by'           =>  $request->createdby, 
                          'qty_to_produced'      =>  $request->qty_to_produced, 
                          'production_unit'      =>  $request->production_unit, 
                          'batch_number'         =>  $request->batch_number, 
                          'damaged_percentage'   =>  $request->damaged_percentage, 
                          'production_remark'    =>  $request->production_remark, 
                          'status'               =>  $request->status, 
                          'start_date'           =>  $curdate, 
                          'updated_at'           =>  $current,
                          'updated_user'         =>  $user_id,
                        
                        );

                    $header_id =DB::table('tbl_production_order_header')->where('id',$request->updated_id)->update($data1);
 
                  // foreach($request['sequence_id'] as $key => $n)
                  //  { 

                  //       $data2=array( 
                  //           'header_id'                => $request->updated_id,
                  //           'sequence_id'              => $request->sequence_id[$key],
                  //           'operation_id'             => $request->operation[$key],
                  //           'work_station_id'          => $request->workstation_id[$key], 
                  //           'status'                   => $request->status2[$key], 
                  //           'description'              => $request->description[$key], 
                  //           'operation_time'           => $request->operation_time[$key], 
                  //           'updated_at'               => $current,
                  //       );

                  //      DB::table('tbl_production_order_operation_status')->insert($data2); 
                  //  }

                  foreach($request['material_name'] as $key => $n)
                   {

                        $data3=array(
                            'header_id'            => $request->updated_id,
                            'material_description' => $request->material_name[$key],
                            'uom' 	               => $request->uomh[$key],
                            'unit_price'           => $request->price[$key],
                            'quantity'             => $request->quantity[$key],
                            'spare_amunt'          => $request->spare_amunt[$key], 
                            'production_uom'       => $request->puomh[$key], 
                            'production_quantity'  => $request->pquantity[$key], 
                            'consumed_qty'         => $request->consumed_qty[$key], 
                            'transfer_qty'         => $request->transfer_qty[$key], 
                            'remaining_qty'        => $request->remaining_qty[$key], 
                            'updated_at'           => $current,
                        );
                          
                     DB::table('tbl_production_order_material_details')->insert($data3);
                  
                   }
                 
                //   $data4=array(
                //         'header_id'                  =>  $request->updated_id,
                //         'planned_operating_cost'     =>  $request->planned_operating_cost,
                //         'additional_operating_cost'  =>  $request->additional_operating_cost,
                //         'total_operating_cost'       =>  $request->total_operating_cost,
                //         'actual_operating_cost'      =>  $request->actual_operating_cost,
                //         'total_material_cost'        =>  $request->total_material_cost,
                //         'total_damaged_cost'         =>  $request->total_damaged_cost, 
                //         'total_production_cost'      =>  $request->total_production_cost, 
                //         'production_per_unit_cost'   =>  $request->production_per_unit_cost, 
                //         'remark'                     =>  $request->remark, 
                //         'updated_at'                 =>  $current,
                     
                //      );
                     
                //  $productionheader_id =DB::table('tbl_production_order_cost')->insertGetId($data4);
                      
                 $data5=array(
                      'header_id'               =>  $request->updated_id,
                      'start_date'              =>  $request->start_date,
                      'start_time'              =>  $request->start_time,
                      'completion_date'         =>  $request->completion_date,
                      'completion_time'         =>  $request->completion_time,
                      'total_production_hours'  =>  $request->total_production_hours,
                      'produced_qty'            =>  $request->produced_quantity,
                      'rejected_qty'            =>  $request->rejected_quantity,  
                      // 'batch_number'            =>  $request->batch_number, 
                      'manufactured_date'       =>  $request->manufactured_date, 
                      'expiry_date'             =>  $request->expiry_date, 
                      'updated_at'              =>  $current,
                  
                  );
         
                 $production_orderheader_id =DB::table('tbl_production_order_confirmation')->insertGetId($data5);
  
                 DB::commit();
                 return redirect(route('production_order_list'))->with('successMessage', 'Production Order Update Successfully');
                }
                catch (\Exception $exception)
                 {
                   
                    DB::rollback();
                    return redirect(route('production_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                 }

            }
              
            }
           else
            {
               DB::beginTransaction();
               try {
                     $data1=array(

                        'production_order'     =>  $request->production_order,
                        'production_date'      =>  $request->order_date,
                        'product'              =>  $request->product,
                        'bill_of_material'     =>  $request->bill_of_material,
                        'workcenter'           =>  $request->work_center_id,
                        'created_by'           =>  $request->createdby, 
                        'qty_to_produced'      =>  $request->qty_to_produced, 
                        'production_unit'      =>  $request->production_unit, 
                        'damaged_percentage'   =>  $request->damaged_percentage, 
                        'batch_number'         =>  $request->batch_number, 
                        'production_remark'    =>  $request->production_remark, 
                        'created_at'           =>  $current,
                        'created_user'         =>  $user_id,
                        
                        );
                    $header_id =DB::table('tbl_production_order_header')->insertGetId($data1);
 
                  // foreach($request['sequence_id'] as $key => $n)
                  //  { 

                  //       $data2=array( 
                  //         'header_id'                => $header_id,
                  //         'sequence_id'              => $request->sequence_id[$key],
                  //         'operation_id'             => $request->operation[$key],
                  //         'work_station_id'          => $request->workstation_id[$key], 
                  //         'status'                   => $request->status2[$key], 
                  //         'description'              => $request->description[$key], 
                  //         'operation_time'           => $request->operation_time[$key], 
                  //         'created_at'               => $current,
                  //       );

                  //      DB::table('tbl_production_order_operation_status')->insert($data2); 
                  //  }

                  foreach($request['material_name'] as $key => $n)
                   {

                        $data3=array(
                          'header_id'            => $header_id,
                          'material_description' => $request->material_name[$key],
                          'uom' 	              => $request->uomh[$key],
                          'unit_price'           => $request->price[$key],
                          'quantity'             => $request->quantity[$key],
                          'spare_amunt'          => $request->spare_amunt[$key], 
                          'production_uom'       => $request->puomh[$key], 
                          'production_quantity'  => $request->pquantity[$key], 
                          'consumed_qty'         => $request->consumed_qty[$key], 
                          'transfer_qty'         => $request->transfer_qty[$key], 
                          'remaining_qty'        => $request->remaining_qty[$key], 
                          'created_at'           => $current,
                        );
                         
                     DB::table('tbl_production_order_material_details')->insert($data3);
                  
                   }
                 
                //   $data4=array(
                //         'header_id'                  =>  $header_id,
                //         'planned_operating_cost'     =>  $request->planned_operating_cost,
                //         'additional_operating_cost'  =>  $request->additional_operating_cost,
                //         'total_operating_cost'       =>  $request->total_operating_cost,
                //         'actual_operating_cost'      =>  $request->actual_operating_cost,
                //         'total_material_cost'        =>  $request->total_material_cost,
                //         'total_production_cost'      =>  $request->total_production_cost, 
                //         'production_per_unit_cost'   =>  $request->production_per_unit_cost, 
                //         'remark'                     =>  $request->remark, 
                //         'created_at'                 =>  $current,
                     
                //      );  
                     
                //  $productionheader_id =DB::table('tbl_production_order_cost')->insertGetId($data4);
                       
                 $data5=array(
                      'header_id'               =>  $header_id,
                      'start_date'              =>  $request->start_date,
                      'start_time'              =>  $request->start_time,
                      'completion_date'         =>  $request->completion_date,
                      'completion_time'         =>  $request->completion_time,
                      'total_production_hours'  =>  $request->total_production_hours,
                      'produced_qty'            =>  $request->produced_quantity, 
                      'rejected_qty'            =>  $request->rejected_quantity, 
                      'batch_number'            =>  $request->batch_number, 
                      'manufactured_date'       =>  $request->manufactured_date, 
                      'expiry_date'             =>  $request->expiry_date, 
                      'created_at'              =>  $current,
                  
                  );
         
                 $production_orderheader_id =DB::table('tbl_production_order_confirmation')->insertGetId($data5);
  
                DB::commit();
                  return redirect(route('production_order_list'))->with('successMessage', 'Production Order Save Successfully');
               }
               catch (\Exception $exception)
                {
                   
                  DB::rollback();
                  if ($exception->getCode() == 23000)
                    {
                      return redirect(route('production_order_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
                    }
                    else
                    {
                      return redirect(route('production_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                    }

                 
                }
 
         }
      }

      public function view($id)
       {
           $result = DB::table('tbl_production_order_header')
                ->leftjoin('tbl_user','tbl_production_order_header.created_by','=','tbl_user.id')
                ->leftjoin('tbl_work_center_header','tbl_production_order_header.workcenter','=','tbl_work_center_header.id')
                ->leftjoin('tbl_bills_material_header','tbl_production_order_header.bill_of_material','=','tbl_bills_material_header.id')
                ->select('tbl_production_order_header.*','tbl_user.first_name','tbl_work_center_header.work_center_code','tbl_work_center_header.work_center_name','tbl_bills_material_header.bom_code','tbl_bills_material_header.bom_name')->where('tbl_production_order_header.id',$id)->first(); 
           
           $bill_of_material=DB::table('tbl_production_order_header')
               ->leftjoin('tbl_production_order_material_details as material_details','tbl_production_order_header.id','=','material_details.header_id')
               ->leftjoin('tbl_material_master','material_details.material_description','=','tbl_material_master.id')
               ->leftjoin('tbl_unit_of_measurement as uom','material_details.uom','=','uom.id')
               ->leftjoin('tbl_unit_of_measurement as puom','material_details.production_uom','=','puom.id')
               ->select('material_details.*','tbl_material_master.material_code','tbl_material_master.material_name','uom.unit_notation','puom.unit_notation as punit_notation')->where('tbl_production_order_header.id',$id)->get();
            
           $operation_status=DB::table('tbl_production_order_header')
               ->leftjoin('tbl_production_order_operation_status as operation_details','tbl_production_order_header.id','=','operation_details.header_id')
               ->leftjoin('tbl_work_center_header','operation_details.work_station_id','=','tbl_work_center_header.id')
               ->select('operation_details.*','tbl_work_center_header.id')->where('tbl_production_order_header.id',$id)->get();
          
           $order_cost=DB::table('tbl_production_order_header')
               ->leftjoin('tbl_production_order_cost as order_cost_details','tbl_production_order_header.id','=','order_cost_details.header_id')
               ->select('order_cost_details.*')->where('tbl_production_order_header.id',$id)->first();
         
           $confirmation=DB::table('tbl_production_order_header')
               ->leftjoin('tbl_production_order_confirmation as confirmation_details','tbl_production_order_header.id','=','confirmation_details.header_id')
               ->select('confirmation_details.*')->where('tbl_production_order_header.id',$id)->first();
             
           $material =MaterialMasterModel::where('material_types_id', '=', '3')
                     ->where('status', '=', 'active')->get();
         
           $unit=DB::table('tbl_unit_of_measurement')->select('tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.id')
                   ->where('status','=','active')->whereIn('id',[1,2,3])->get();
  
         return view('Manufacturing.production_order_view',compact('result','material','unit','bill_of_material','operation_status','order_cost','confirmation'));
       }

      public function status_change_production_order(Request $request)
       {
            $current = Carbon::now();
            DB::beginTransaction();

            try {
                 if($request->status1=='Start')
                  {
                     DB::table('tbl_production_order_header')->where('id',$request->updated_id)->update(['status' => $request->status1,'updated_at' => $current,'start_date' => $current]);
                  }
                 else if($request->status1=='Complete')
                  {
                     DB::table('tbl_production_order_header')->where('id',$request->updated_id)->update(['status' => $request->status1,'updated_at' => $current,'complition_date' => $current]);
                  }
                 else
                  {
                     DB::table('tbl_production_order_header')->where('id',$request->updated_id)->update(['status' => $request->status1,'updated_at' => $current]); 
                  }
                  
                  DB::commit();
                  return redirect(route('production_order_list'))->with('successMessage', 'Production order status updated successfully');
               }
               catch (\Exception $exception)
                {
                   
                  DB::rollback();
                  return redirect(route('production_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                }
          }
     
}
