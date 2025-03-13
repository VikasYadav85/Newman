<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FGModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class FGController extends Controller
{
   public function index()
    {
        return view('Manufacturing.fg_confirmation_list');
    }

    public function fg_ajax_list(Request $request)
    { 
 
      if ($request->ajax()) {
        $role = login_role_info();
        $current_date=date("Y-m-d"); 
           
           
          $query = DB::table('tbl_fg_header as riheader')
              ->select('riheader.*', 'bill_material.bom_code', 'bill_material.bom_name', 'work_center.work_center_code', 'work_center.work_center_name','order_header.production_order')
              ->leftJoin('tbl_bills_material_header as bill_material', 'riheader.bom_id', '=', 'bill_material.id')
              ->leftJoin('tbl_production_order_header as order_header', 'riheader.production_id', '=', 'order_header.id')
              ->leftJoin('tbl_work_center_header as work_center', 'riheader.working_center_id', '=', 'work_center.id')
              ->whereNotNull('riheader.id')
              ->orderBy('riheader.id', 'DESC');
              if(count($request->all()) < 1)
              {
                 $query->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
              }	
           
              if($request->get('fromdate') != ''){
                 $query->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
              }
              $get_data=$query->get()->all();
           
           $array_data = array();
           foreach ($get_data as $key => $row) {
              $array_data[$key]['fg_code'] = $row->fg_code;
              $array_data[$key]['production_order'] = $row->production_order;
              $array_data[$key]['bom_code'] = $row->bom_code . ' - ' . ucfirst($row->bom_name);
              $array_data[$key]['work_center_code'] = $row->work_center_code . ' ' . ucfirst($row->work_center_name);
              $array_data[$key]['qty_to_produced'] = $row->qty_to_produced;
              $array_data[$key]['id'] = $row->id;
           } 
       
      return Datatables::of($array_data)
       ->addColumn('action', function ($array_data) {
          $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
           <a class="dropdown-item" href="fg_confirmation_edit/'.$array_data['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i>
         </a>  <a class="dropdown-item" href="fg_confirmation_view/'.$array_data['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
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
        $result = DB::table('tbl_fg_header')->select('tbl_fg_header.fg_code','tbl_fg_header.id')->orderBy('id', 'DESC')->get()->first(); 

        if($result=='') 
          {  
            $getcode = ManageCodeModel::where('id', 1)->first();
            $last_code = $getcode->fg_code;
          }
         
        else
          {
             $getcode = $result->fg_code; 
             $last_code = ++$getcode; 
          }

          $bill_of_material=DB::table('tbl_bills_material_header')->select('tbl_bills_material_header.product_description')->get();
        
          foreach($bill_of_material as $bill_of_material_data)
         {
              $material =MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=', '3')->where('status', '=', 'active')->where('id', $bill_of_material_data->product_description);
            }
          

            $production=DB::table('tbl_production_order_header')
                        ->leftjoin('tbl_material_master','tbl_production_order_header.product','=','tbl_material_master.id')
           
                        ->select('tbl_production_order_header.production_order','tbl_production_order_header.id','tbl_production_order_header.batch_number','tbl_material_master.material_name')
                        ->where('tbl_production_order_header.status','=','Complete')->get();

        return view('Manufacturing.fg_confirmation_add',compact('last_code','bill_of_material','material','production'));
    }


    public function edit($id)
    {
        $fg_header = DB::table('tbl_fg_header')
        ->select('tbl_fg_header.*','tbl_fg_header.id')
        ->where('id', $id)
        ->get()
        ->first(); 

        $fg_details = DB::table('tbl_fg_details')
        ->select('tbl_fg_details.*','tbl_fg_details.id')
        ->where('header_id', $id)
        ->get();

          $bill_of_material=DB::table('tbl_bills_material_header')->select('tbl_bills_material_header.product_description')->get();
         
          foreach($bill_of_material as $bill_of_material_data)
            {
              $material =MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=', '3')->where('status', '=', 'active')->where('id', $bill_of_material_data->product_description);
            }

            $production=DB::table('tbl_production_order_header')
                        ->leftjoin('tbl_material_master','tbl_production_order_header.product','=','tbl_material_master.id')
           
                        ->select('tbl_production_order_header.production_order','tbl_production_order_header.id','tbl_production_order_header.batch_number','tbl_material_master.material_name')
                        ->where('tbl_production_order_header.id','=',$fg_header->production_id)->get()->first();

        return view('Manufacturing.fg_confirmation_edit',compact('fg_header','bill_of_material','material','production'));
    }

    public function get_product_data($id)
     {
            
           $production=DB::table('tbl_production_order_header')
                ->leftjoin('tbl_material_master','tbl_production_order_header.product','=','tbl_material_master.id')
                ->leftjoin('tbl_production_order_confirmation','tbl_production_order_header.id','=','tbl_production_order_confirmation.header_id')
                ->leftjoin('tbl_bills_material_header','tbl_production_order_header.bill_of_material','=','tbl_bills_material_header.id')
                ->leftjoin('tbl_work_center_header','tbl_production_order_header.workcenter','=','tbl_work_center_header.id')
                ->select('tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id as mat_id','tbl_bills_material_header.bom_code','tbl_bills_material_header.bom_name','tbl_bills_material_header.id as bom_id','tbl_work_center_header.id as work_id','tbl_work_center_header.work_center_code','tbl_work_center_header.work_center_name','tbl_production_order_confirmation.produced_qty')
                ->where('tbl_production_order_header.id',$id)
                ->first();
                
           return response()->json($production);
     }

     public function get_fg_confirmation($id)
      {
               
        $production = DB::table('tbl_production_order_header')
        ->leftJoin('tbl_material_master', 'tbl_production_order_header.product', '=', 'tbl_material_master.id')
        ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')

        ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
        ->select('tbl_production_order_header.product', 'tbl_material_category.id as mat_group','tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation')
        ->where('tbl_production_order_header.id', $id)
        ->get();
    
        $html = "";
        
        foreach ($production as $key => $billsmaterial_data) {
            $material = DB::table('tbl_material_master')
                ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
                ->select('tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation')
                ->where('tbl_material_master.material_category_id', $billsmaterial_data->mat_group)
                ->where('tbl_material_master.status', 'active')
                ->get();
        
            $html .= "<tr data-row-identifier='row" . $key . "'>";
            $html .= "<td id='spareamunt_" . $key . "'>
                        <label class='spare_amunt_text font-weight-bold ml-4' id='index_" . $key . "' for='comment'>" . ($key + 1) . "</label>
                    </td>";
            $html .= "<td style='width: 15%;' id='mitem_" . $key . "'> 
                        <select class='form-control get_material' name='material_name[]' id='get_material_" . $key . "'>";
             
                foreach ($material as $material_data)
                 {
                    $html .= "<option value='" . $material_data->id . "'>" . $material_data->material_code . '-' . $material_data->material_name . "</option>";
                 }
        
            $html .= "</select>
                    </td>";
            $html .= "<td id='uitem_" . $key . "' style='width: 10%;'>
                        <input autocomplete='off' value='" . $billsmaterial_data->unit_notation . "' id='uom_" . $key . "' type='text' name='uom[]' class='form-control uom' required='' readonly>
                        <input autocomplete='off' value='" . $billsmaterial_data->uom_id . "' id='uom_id_" . $key . "' type='hidden' name='uom_id[]' class='form-control uom_id' required=''>
                     </td>";
            $html .= "<td id='qitem_" . $key . "'> 
                        <input autocomplete='off' value='" . $billsmaterial_data->net_weight . "' id='net_weight_" . $key . "' type='text' name='net_weight[]' class='form-control net_weight' required='' readonly>
                    </td>";
            $html .= "<td id='pqitem_" . $key . "'> 
                        <input autocomplete='off' value='' id='confirm_fg_" . $key . "' type='text' name='confirm_fg[]' class='form-control confirm_fg' required='' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)'>
                    </td>";
            $html .= "<td id='titem_" . $key . "'> 
                        <input autocomplete='off' value='' id='consumed_semi_finished_" . $key . "' type='text' name='consumed_semi_finished[]' class='form-control consumed_semi_finished' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)' readonly>
                        <input autocomplete='off' value='' id='consumed_semi_finisheddata_" . $key . "' type='hidden' name='consumed_semi_finisheddata[]' class='form-control consumed_semi_finisheddata' readonly>
                        <input autocomplete='off' value='' id='footer_totali' type='hidden' name='footer_totali' class='form-control '>
                    </td>";
            $html .= "<td id='titem_" . $key . "'> 
                       <button type='button' class='btn btn-danger font-weight-bold delete-row'><i class='fa fa-trash' aria-hidden='true' ></i>
                          </button>
                     </td></tr>";
                     
        }
        
                $return['html'] = $html;
                echo json_encode($return);
                die;


      }


      public function get_quality_confirmation($id)
       {
               
         $production = DB::table('tbl_production_order_header')
            ->leftJoin('tbl_material_master', 'tbl_production_order_header.product', '=', 'tbl_material_master.id')
            ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
            ->select('tbl_production_order_header.product', 'tbl_material_category.id as mat_group','tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation')
            ->where('tbl_production_order_header.id', $id)
            ->get();
    
        $html = "";
        
        foreach ($production as $key => $billsmaterial_data) {
            $material = DB::table('tbl_material_master')
                ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
                ->select('tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation')
                ->where('tbl_material_master.material_category_id', $billsmaterial_data->mat_group)
                ->where('tbl_material_master.status', 'active')
                ->get();
        
            $html .= "<tr data-row-identifier='row" . $key . "'>";
            $html .= "<td id='spareamunt_" . $key . "'>
                        <label class='spare_amunt_text font-weight-bold ml-4' id='index_" . $key . "' for='comment'>" . ($key + 1) . "</label>
                    </td>";
            $html .= "<td style='width: 15%;' id='mitem_" . $key . "'> 
                       
                        <label class=' font-weight-bold ml-4' id='get_material1" . $key . "' for='comment'>" .$billsmaterial_data->material_code ."-". $billsmaterial_data->material_name. "</label>
                        <input value='" . $billsmaterial_data->id . "' id='get_material1_" . $key . "' type='hidden' name='material_name1[]' class='form-control get_material' required=''>
                         
                    </td>";
            $html .= "<td id='uitem_" . $key . "' style='width: 10%;'>
                        <input autocomplete='off' value='" . $billsmaterial_data->unit_notation . "' id='uom1_" . $key . "' type='text' name='uom1[]' class='form-control uom' required='' readonly>
                        <input autocomplete='off' value='" . $billsmaterial_data->uom_id . "' id='uom_id1_" . $key . "' type='hidden' name='uom_id1[]' class='form-control uom_id' required=''>
                     </td>";
            $html .= "<td id='qitem_" . $key . "'> 
                        <input autocomplete='off' value='" . $billsmaterial_data->net_weight . "' id='net_weight1_" . $key . "' type='text' name='net_weight1[]' class='form-control net_weight' required='' readonly>
                    </td>";
            $html .= "<td id='pqitem_" . $key . "'> 
                        <input autocomplete='off' value='' id='confirm_fg1_" . $key . "' type='text' name='confirm_fg1[]' class='form-control confirm_fg' required='' readonly>
                    </td>";
            $html .= "<td id='titem_" . $key . "'> 
                        <input autocomplete='off' value='' id='consumed_semi_finished1_" . $key . "' type='text' name='consumed_semi_finished1[]' class='form-control consumed_semi_finished' readonly>
                       
                    </td>";
            $html .= "<td id='titem_" . $key . "'> 
                       <input autocomplete='off' value='' id='confirm_qty1_" . $key . "' type='text' name='confirm_qty1[]' class='form-control confirm_qty' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)' readonly>
                      </td>";
            $html .= "<td id='titem_" . $key . "'> 
                        <input autocomplete='off' value='' id='remark1_" . $key . "' type='text' name='remark1[]' class='form-control remark' readonly>
		                   
                      </td></tr>";
                     
        }
          
                $return['html'] = $html;
                echo json_encode($return);
                die;


      }


      public function get_batch_details($id)
      {
              
        $production = DB::table('tbl_production_order_header')
           ->leftJoin('tbl_material_master', 'tbl_production_order_header.product', '=', 'tbl_material_master.id')
           ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
           ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
           ->leftJoin('tbl_production_order_confirmation', 'tbl_production_order_header.id', '=', 'tbl_production_order_confirmation.header_id')
           ->select('tbl_production_order_header.batch_number','tbl_production_order_header.product', 'tbl_material_category.id as mat_group','tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation','tbl_production_order_confirmation.manufactured_date','tbl_production_order_confirmation.expiry_date')
           ->where('tbl_production_order_header.id', $id)
           ->get();
   
        $html = "";
       
         foreach ($production as $key => $billsmaterial_data) {
            
            $material = DB::table('tbl_material_master')
                ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
                ->select('tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation')
                ->where('tbl_material_master.material_category_id', $billsmaterial_data->mat_group)
                ->where('tbl_material_master.status', 'active')
                ->get();
       
           $html .= "<tr data-row-identifier='row" . $key . "'>";
           $html .= "<td id='spareamunt_" . $key . "'>
                       <label class='spare_amunt_text font-weight-bold ml-4' id='index_" . $key . "' for='comment'>" . ($key + 1) . "</label>
                   </td>";
            $html .= "<td style='width: 15%;' id='mitem_" . $key . "'> 
                      <label class=' font-weight-bold ml-4' id='get_material2" . $key . "' for='comment'>" .$billsmaterial_data->material_code ."-". $billsmaterial_data->material_name. "</label>
                       <input value='" . $billsmaterial_data->id . "' id='get_material2_" . $key . "' type='hidden' name='material_name2[]' class='form-control get_material' required=''>
                    
               </td>";
         
           $html .= "<td id='pqitem_" . $key . "'> 
                       <input autocomplete='off' value='' id='confirm_fg2_" . $key . "' type='text' name='confirm_fg2[]' class='form-control confirm_fg' required='' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)'>
                   </td>";
           $html .= "<td id='titem_" . $key . "'> 
                       <input autocomplete='off' value='' id='consumed_semi_finished2_" . $key . "' type='text' name='consumed_semi_finished2[]' class='form-control consumed_semi_finished' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)' readonly>
                   </td>";
            $html .= "<td id='titem_" . $key . "'> 
                       <input autocomplete='off' value='".$billsmaterial_data->batch_number."' id='batch_number2_" . $key . "' type='text' name='batch_number2[]' class='form-control batch_number' readonly>
                     </td>";
            $html .= "<td id='titem_" . $key . "'> 
                       <input autocomplete='off' value='".$billsmaterial_data->manufactured_date."' id='manufacturing_date2_" . $key . "' type='date' name='manufacturing_date2[]' class='form-control manufacturing_date' readonly>
                      </td>";
            $html .= "<td id='titem_" . $key . "'> 
                       <input autocomplete='off' value='".$billsmaterial_data->expiry_date."' id='expiry_date2_" . $key . "' type='date' name='expiry_date2[]' class='form-control expiry_date'  readonly>
                     </td> </tr>";
                    
       }
         
               $return['html'] = $html;
               echo json_encode($return);
               die;


     }


      public function get_fg_confirmation_detyail($id)
       {
            $production = DB::table('tbl_production_order_header')
                ->leftJoin('tbl_material_master', 'tbl_production_order_header.product', '=', 'tbl_material_master.id')
                ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
                ->select('tbl_production_order_header.product', 'tbl_material_category.id as mat_group','tbl_material_master.*')
                ->where('tbl_production_order_header.id', $id)
                ->first();

                $material = DB::table('tbl_material_master')
                ->select('tbl_material_master.*')
                ->where('tbl_material_master.material_category_id', $production->mat_group)
                ->where('tbl_material_master.status', 'active')
                ->get();

                ?>
                <option  value=""> </option>
                <?php
                foreach($material as $billsmateriual_data)
                    {
                       ?>
                        <option value="<?php echo $billsmateriual_data->id ?>"> <?php echo $billsmateriual_data->material_code.'-'.$billsmateriual_data->material_name ?> </option>	
                       <?php		
                    }

       }

       public function get_fg_confirmation_detyail_material($id)
       {
            $production = DB::table('tbl_material_master')
                ->select('tbl_material_master.*')
                ->where('tbl_material_master.id',$id)
                ->where('tbl_material_master.status','=','active')
                ->first();
             return response()->json($production);
       }

       public function get_fg_confirmation_detyail_uom($id)
        {
            $production = DB::table('tbl_material_master')
                ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
                ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
                ->select('tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.id')
                ->where('tbl_material_master.id',$id)
                ->where('tbl_material_master.status','=','active')
                ->first();

                return response()->json($production);
                
        }


        public function get_fg_confirmation_detyail_netweight($id)
         {
            
            $production = DB::table('tbl_material_master')
                ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
                ->select('tbl_material_master.net_weight','tbl_material_master.shelf_life')
                ->where('tbl_material_master.id',$id)
                ->where('tbl_material_master.status','=','active')
                ->first();

                return response()->json($production);

         }

         public function get_fg_confirmation_manufacturing($production_id,$id)
         { 
              $extractedValue = explode('-', $production_id)[0];
             
              $production = DB::table('tbl_production_order_header')
                ->leftJoin('tbl_material_master', 'tbl_production_order_header.product', '=', 'tbl_material_master.id')
                ->leftJoin('tbl_production_order_confirmation', 'tbl_production_order_header.id', '=', 'tbl_production_order_confirmation.header_id')
                ->select('tbl_production_order_header.batch_number','tbl_production_order_confirmation.manufactured_date','tbl_production_order_confirmation.expiry_date')
                ->where('tbl_material_master.id',$id)
                ->where('tbl_production_order_header.id',$extractedValue)
                ->first(); 

                return response()->json($production);

         }

         public function get_shelf_days_of_material_confirmation($production_id,$id)
          {
            
                $extractedValue = explode('-', $production_id)[0];
              
                $shelf_day=DB::table('tbl_material_master')
                      ->select('tbl_material_master.shelf_life','tbl_material_master.id') 
                      ->where('tbl_material_master.id',$id)->first(); 
            
                $production = DB::table('tbl_production_order_header')
                      ->leftJoin('tbl_production_order_confirmation', 'tbl_production_order_header.id', '=', 'tbl_production_order_confirmation.header_id')
                      ->select('tbl_production_order_header.batch_number','tbl_production_order_confirmation.manufactured_date')
                      ->where('tbl_production_order_header.id',$extractedValue)
                      ->first(); 
                 
                $shelf_life1 = $shelf_day->shelf_life;
                $manufactured_date1 = $production->manufactured_date;
                $shelf_life = (int)str_replace('"', '', $shelf_life1);
                $date = Carbon::parse($manufactured_date1);
                $newDate = $date->addDays($shelf_life);
                $expiry= $newDate->toDateString();
 
                return response()->json($expiry);
          }

         
         public function save(Request $request)
          {
                 
             
             $user_id=Session::get('user_id'); 
             $current = Carbon::now();

              DB::beginTransaction();
              try
               {
                     $data=array(
                          'fg_code'           => $request->fg_confirmation_code,
                          'production_id'     => $request->production_id,
                          'bom_id'            => $request->bill_of_material_id,
                          'working_center_id' => $request->work_center_id,
                          'qty_to_produced'   => $request->qty_to_produced,
                          'total_consumed'    => $request->total_consumed,
                          'created_at'        => $current,
                          'created_user'      => $user_id,
                     );

                     $header=DB::table('tbl_fg_header')->insertGetId($data);


                     if($request['material_name'])
                      {

                        foreach($request['material_name'] as $key=>$material)
                         {
                            $data1=array(
                                'header_id'               => $header,
                                'product_id'              => $request->material_name[$key],
                                'uom_id'                  => $request->uom_id[$key],
                                'weight'                  => $request->net_weight[$key],
                                'confirmed_fg'            => $request->confirm_fg[$key],
                                'consumed_semi_finished'  => $request->consumed_semi_finished[$key],
                                'confirm_qty'             => $request->confirm_qty1[$key],
                                'remark'                  => $request->remark1[$key],
                                'batch_number'            => $request->batch_number2[$key],
                                'manufucturing_date'      => $request->manufacturing_date2[$key],
                                'expiry_date'             => $request->expiry_date2[$key],
                                'created_at'              => $current,
                            );

                            DB::table('tbl_fg_details')->insert($data1);
                         }

                      }

                      
                      if($request['material_name'])
                       {

                        foreach($request['material_name'] as $key=>$material)
                         {
                            $mater=DB::table('tbl_material_master')->where('id',$request->material_name[$key])->first();
                            $warehouse=DB::table('tbl_warehouse')->where('warehouse_type',0)->first();
                          
                              $data2=array(
                                  
                                  'material_id'             => $request->material_name[$key],
                                  'batch_number'            => $request->batch_number2[$key],
                                  'manufacturing_date'      => $request->manufacturing_date2[$key],
                                  'expiry_date'             => $request->expiry_date2[$key],
                                  'qty'                     => $request->confirm_qty1[$key],
                                  'region'                  => $warehouse->region,
                                  'subregion'               => $warehouse->sub_region,
                                  'warehouse_id'            => $warehouse->company_warehouse,
                                  'material_category_id'    => $mater->material_category_id,
                                  'uom_id'                  => $mater->uom_id,
                                  'material_type'           => $mater->material_types_id,
                                  'company_id'              => $warehouse->company_id,
                                  'created_user'            => $user_id,
                                  
                              );

                              DB::table('tbl_warehouse_stock')->insert($data2);
                         }

                       }
 

                DB::commit();
                return redirect(route('fg_confirmation_list'))->with('successMessage','FG Store Successfully');
               }
               catch (\Exception $exception)
               {
                   DB::rollback();
                   \Log::error($exception->getMessage()); // Log the exception message
                   if ($exception->getCode() == 23000)
                    {
                      return redirect(route('fg_confirmation_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
                    }
                    else
                    {
                      return redirect(route('fg_confirmation_list'))->with('alertMessage', 'Something Went Wrong Please Try Again: ' . $exception->getMessage());
                    }
                  
               }
               catch (\Throwable $exception)
               {
                   DB::rollback();
                   \Log::error($exception->getMessage()); // Log the exception message
                   return redirect(route('fg_confirmation_list'))->with('alertMessage', 'Something Went Wrong Please Try Again: ' . $exception->getMessage());
               }
          }

          public function view($id)
           {
                $get_data=DB::table('tbl_fg_header as riheader')
                    ->select('riheader.*','bill_material.product_description','bill_material.bom_code','bill_material.bom_name', 'work_center.work_center_code', 'work_center.work_center_name','order_header.production_order')
                    ->leftJoin('tbl_bills_material_header as bill_material', 'riheader.bom_id', '=', 'bill_material.id')
                    ->leftJoin('tbl_production_order_header as order_header', 'riheader.production_id', '=', 'order_header.id')
                    ->leftJoin('tbl_work_center_header as work_center', 'riheader.working_center_id', '=', 'work_center.id')
                    ->where('riheader.id',$id)->first();
                 
                $material =MaterialMasterModel::where('material_types_id', '=', '3')->where('status', '=', 'active')->where('id', $get_data->product_description)->first();

                $confirm_details=DB::table('tbl_fg_details')
                      ->leftJoin('tbl_material_master', 'tbl_fg_details.product_id', '=', 'tbl_material_master.id')
                      ->leftJoin('tbl_unit_of_measurement', 'tbl_fg_details.uom_id', '=', 'tbl_unit_of_measurement.id')
                      ->select('tbl_fg_details.*','tbl_material_master.material_code','tbl_material_master.material_name', 'tbl_unit_of_measurement.unit_notation')
                      ->where('tbl_fg_details.header_id',$id)->get();
                  
                   
                return view('Manufacturing.fg_confirmation_view',compact('get_data','material','confirm_details'));
           }
}
