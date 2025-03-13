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
              ->select('riheader.*', 'bill_material.bom_code', 'bill_material.bom_name', 'work_center.work_center_code', 'work_center.work_center_name','order_header.production_order','order_header.fg_status')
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
              $array_data[$key]['fg_status']       = $row->fg_status;
              $array_data[$key]['id'] = $row->id;
           } 
       
      return Datatables::of($array_data)
       ->addColumn('action', function ($array_data) {
          $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
           <a class="dropdown-item" href="fg_confirmation_view/'.$array_data['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
         </a>';
         if($array_data['fg_status']!='Fg Confirmed'){
          $edit_button .='<a class="dropdown-item" href="fg_confirmation_edit/'.$array_data['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i>
          </a>';  
         }
              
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
          
           $material12 =MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=', '1')->where('status', '=', 'active');
            
           $production=DB::table('tbl_production_order_header')
                        ->leftjoin('tbl_material_master','tbl_production_order_header.product','=','tbl_material_master.id')
                        ->select('tbl_production_order_header.production_order','tbl_production_order_header.id','tbl_production_order_header.batch_number','tbl_material_master.material_name')
                        ->where('tbl_production_order_header.status','=','Complete')
                        ->where('tbl_production_order_header.fg_status', '!=', 'Add Fg') 
                        ->get();
             
        return view('Manufacturing.fg_confirmation_add',compact('last_code','bill_of_material','material','production','material12'));
    }
 
    public function edit($id)
    {
        $fg_header = DB::table('tbl_fg_header')
          ->select('tbl_fg_header.id','tbl_fg_header.fg_code','tbl_fg_header.production_id','tbl_fg_header.total_consumed')
          ->where('id', $id)->first(); 
       
          $confirm_details=DB::table('tbl_fg_details')
          ->leftJoin('tbl_material_master', 'tbl_fg_details.product_id', '=', 'tbl_material_master.id')
          ->leftJoin('tbl_unit_of_measurement', 'tbl_fg_details.uom_id', '=', 'tbl_unit_of_measurement.id')
          ->select('tbl_fg_details.*','tbl_material_master.id as mat_id','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.id as uni_id')
          ->where('tbl_fg_details.header_id',$id)->get();
       
          $bill_of_material=DB::table('tbl_bills_material_header')->select('tbl_bills_material_header.product_description')->get();
         
          foreach($bill_of_material as $bill_of_material_data)
            {
              $material =MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=', '3')->where('status', '=', 'active')->where('id', $bill_of_material_data->product_description);
            }
            $material12 =MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=', '1')->where('status', '=', 'active');
            $production=DB::table('tbl_production_order_header')
                        ->leftjoin('tbl_material_master','tbl_production_order_header.product','=','tbl_material_master.id')
           
                        ->select('tbl_production_order_header.production_order','tbl_production_order_header.id','tbl_production_order_header.batch_number','tbl_material_master.material_name')
                        ->where('tbl_production_order_header.id','=',$fg_header->production_id)->get()->first();

        return view('Manufacturing.fg_confirmation_edit',compact('fg_header','bill_of_material','material','production','confirm_details','material12'));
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
                ->select('tbl_material_master.*')
                ->where('tbl_material_master.material_category_id', $billsmaterial_data->mat_group)
                ->where('tbl_material_master.material_types_id', '=', '3')
                ->where('tbl_material_master.status', 'active')
                ->get();
            
            $html .= "<tr data-row-identifier='row_" . ($key + 1) . "' >";
            $html .= "<td id='spareamunt_" . ($key + 1) . "'  >
                        <label class='spare_amunt_text font-weight-bold ml-4' id='index_" . ($key + 1) . "' for='comment'>" . ($key + 1) . "</label>
                        
                    </td>";  
            $html .= "<td style='width: 15%;' id='mitem_" . ($key + 1) . "'> 
                        <select class='form-control get_material' name='material_name[]' id='get_material_" . ($key + 1) . "'>
                        <option value=''></option>";
             
                foreach ($material as $material_data)
                 {
                     
                    $html .= "<option value='" . $material_data->id . "'>" . $material_data->material_code . '-' . $material_data->material_name . "</option>";
                 } 
        
            $html .= "</select><input autocomplete='off' value='' id='get_material12345_". ($key + 1) . "' type='hidden' name='get_material12345[]' class='form-control get_material12345'><input autocomplete='off' value='' id='pachage_uom_". ($key + 1) . "' type='hidden' name='pachage_uom[]' class='form-control pachage_uom'><input autocomplete='off' value='' id='pachage_qty_". ($key + 1) . "' type='hidden' name='pachage_qty[]' class='form-control pachage_qty'>
                    </td>";
            $html .= "<td id='uitem_" . ($key + 1) . "' style='width: 10%;'  >
                        <input autocomplete='off' value='' id='uom_" . ($key + 1) . "' type='text' name='uom[]' class='form-control uom' required='' readonly>
                        <input autocomplete='off' value='' id='uom_id_" . ($key + 1) . "' type='hidden' name='uom_id[]' class='form-control uom_id' required=''>
                     </td>";
            $html .= "<td id='qitem_" . ($key + 1) . "'  > 
                        <input autocomplete='off' value='' id='net_weight_" . ($key + 1) . "' type='text' name='net_weight[]' class='form-control net_weight' required='' readonly>
                    </td>";
            $html .= "<td id='pqitem_" . ($key + 1) . "'> 
                        <input autocomplete='off' value='' id='confirm_fg_" . ($key + 1) . "' type='text' name='confirm_fg[]' class='form-control confirm_fg' required='' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)'>
                    </td>"; 
            $html .= "<td id='titem_" . ($key + 1) . "'  > 
                        <input autocomplete='off' value='' id='consumed_semi_finished_" . ($key + 1) . "' type='text' name='consumed_semi_finished[]' class='form-control consumed_semi_finished' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)' readonly>
                        <input autocomplete='off' value='' id='consumed_semi_finisheddata_" . ($key + 1) . "' type='hidden' name='consumed_semi_finisheddata[]' class='form-control consumed_semi_finisheddata' readonly>
                        <input autocomplete='off' value='' id='footer_totali' type='hidden' name='footer_totali' class='form-control '>
                    </td>";
            $html .= "<td id='titem_" . ($key + 1) . "'><button type='button' class='btn btn-danger font-weight-bold get_row color_change' data-toggle='tooltip' title='Packaging Material'>ADD PM </button>
			              </td>";
            $html .= "<td id='titem_" . ($key + 1) . "'> 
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
                ->where('tbl_material_master.material_types_id', '=', '3')
                ->where('tbl_material_master.status', 'active')
                ->get();
        
            $html .= "<tr data-row-identifier='row_" . ($key + 1) . "'>";
            $html .= "<td id='spareamunt_" . ($key + 1) . "'>
                        <label class='spare_amunt_text font-weight-bold ml-4' id='index_" . ($key + 1) . "' for='comment'>" . ($key + 1) . "</label>
                    </td>";
            $html .= "<td style='width: 15%;' id='mitem_" . ($key + 1) . "'> 
                       
                        <label class=' font-weight-bold ml-4' id='get_material1" . ($key + 1) . "' for='comment'> </label>
                        <input value='' id='get_material1_" . ($key + 1) . "' type='hidden' name='material_name1[]' class='form-control get_material' required=''>
                         
                    </td>";
            $html .= "<td id='uitem_" . ($key + 1) . "' style='width: 10%;'>
                        <input autocomplete='off' value='' id='uom1_" . ($key + 1) . "' type='text' name='uom1[]' class='form-control uom' required='' readonly>
                        <input autocomplete='off' value='' id='uom_id1_" . ($key + 1) . "' type='hidden' name='uom_id1[]' class='form-control uom_id' required=''>
                     </td>";
            $html .= "<td id='qitem_" . ($key + 1) . "'> 
                        <input autocomplete='off' value='' id='net_weight1_" . ($key + 1) . "' type='text' name='net_weight1[]' class='form-control net_weight' required='' readonly>
                    </td>";
            $html .= "<td id='pqitem_" . ($key + 1) . "'> 
                        <input autocomplete='off' value='' id='confirm_fg1_" . ($key + 1) . "' type='text' name='confirm_fg1[]' class='form-control confirm_fg' required='' readonly>
                    </td>";
            $html .= "<td id='titem_" . ($key + 1) . "'> 
                        <input autocomplete='off' value='' id='consumed_semi_finished1_" . ($key + 1) . "' type='text' name='consumed_semi_finished1[]' class='form-control consumed_semi_finished' readonly>
                       
                    </td>";
            $html .= "<td id='titem_" . ($key + 1) . "'> 
                       <input autocomplete='off' value='' id='confirm_qty1_" . ($key + 1) . "' type='text' name='confirm_qty1[]' class='form-control confirm_qty' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)' readonly>
                      </td>";
            $html .= "<td id='titem_" . ($key + 1) . "'> 
                        <input autocomplete='off' value='' id='remark1_" . ($key + 1) . "' type='text' name='remark1[]' class='form-control remark' readonly>
		                   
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
                ->where('tbl_material_master.material_types_id', '=', '3')
                ->where('tbl_material_master.status', 'active')
                ->get();    
          
           $html .= "<tr data-row-identifier='row_" . ($key + 1) . "'>";
           $html .= "<td id='spareamunt_" . ($key + 1) . "'>
                       <label class='spare_amunt_text font-weight-bold ml-4' id='index_" . ($key + 1) . "' for='comment'>" . ($key+ 1) . "</label>
                      
                   </td>";
            $html .= "<td style='width: 15%;' id='mitem_" . ($key + 1) . "'> 
                      <label class=' font-weight-bold ml-4' id='get_material2" . ($key + 1) . "' for='comment'> </label>
                       <input value='' id='get_material2_" . ($key + 1) . "' type='hidden' name='material_name2[]' class='form-control get_material' required=''>
                    
               </td>";
         
           $html .= "<td id='pqitem_" . ($key + 1) . "'> 
                       <input autocomplete='off' value='' id='confirm_fg2_" . ($key + 1) . "' type='text' name='confirm_fg2[]' class='form-control confirm_fg' required='' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)'>
                   </td>";
           $html .= "<td id='titem_" . ($key + 1) . "'> 
                       <input autocomplete='off' value='' id='consumed_semi_finished2_" . ($key + 1) . "' type='text' name='consumed_semi_finished2[]' class='form-control consumed_semi_finished' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)' readonly>
                   </td>";
            $html .= "<td id='titem_" . ($key + 1) . "'> 
                       <input autocomplete='off' value='".$billsmaterial_data->batch_number."' id='batch_number2_" . ($key + 1) . "' type='text' name='batch_number2[]' class='form-control batch_number' readonly>
                     </td>";
            $html .= "<td id='titem_" . ($key + 1) . "'> 
                       <input autocomplete='off' value='".$billsmaterial_data->manufactured_date."' id='manufacturing_date2_" . ($key + 1) . "' type='date' name='manufacturing_date2[]' class='form-control manufacturing_date' readonly>
                      </td>";
            $html .= "<td id='titem_" . ($key + 1) . "'> 
                       <input autocomplete='off' value='".$billsmaterial_data->expiry_date."' id='expiry_date2_" . ($key + 1) . "' type='date' name='expiry_date2[]' class='form-control expiry_date'  readonly>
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
                ->where('tbl_material_master.material_types_id', '=', '3')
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
          $login_user = DB::table('tbl_user')
            ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
            ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
            ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
            'tbl_company.menu_id','tbl_user.company_id')
            ->where('tbl_user.id', '=', $user_id)
            ->first();

             $get_id1=array();
             if($request->updated_id)
              {
                DB::beginTransaction();
                try
                 {

                  $company_details=Company_details();
 
                       $data=array(
                            
                            'updated_at'        => $current,
                            'updated_user'      => $user_id,
                           );
  
                       $header=DB::table('tbl_fg_header')->where("id", $request->updated_id)->update($data);
                       $final_array_finsh_good = []; 
                        if(count($request['material_name'])>0)
                        {
  
                          foreach($request['material_name'] as $key=>$material)
                           {
                              $data1=array(
                                  'confirm_qty'             => $request->confirm_qty1[$key],
                                  'remark'                  => $request->remark1[$key],
                                  'updated_at'              => $current,
                              );
                           
                            
                               DB::table('tbl_fg_details')->where("header_id", $request->updated_id)->where("id", $request->detail_id[$key])->update($data1);
 
                                
                              // $warehouse=DB::table('tbl_warehouse')->where('warehouse_type',0)->first();

                            
                              // $material_gl_gr= DB::table('tbl_material_master')
                              // ->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
                              // ->leftJoin('tbl_gl_master','tbl_type.gl_code','=', 'tbl_gl_master.gl_code')
                              // ->select('tbl_material_master.id','tbl_material_master.uom_id', 'tbl_material_master.material_category_id', 
                              // 'tbl_material_master.material_types_id','tbl_type.gl_code','tbl_gl_master.id as gl_id')
                              // // ->where('tbl_material_master.material_types_id', 3)
                              // ->where('tbl_material_master.id', '=', $request->material_name[$key])
                              // ->get()->first();
        
                              // $material_gl_stock_good= DB::table('tbl_material_master')
                              // ->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
                              // ->leftJoin('tbl_gl_master','tbl_type.gr_ir_gl','=', 'tbl_gl_master.gl_code')
                              // ->select('tbl_material_master.id','tbl_material_master.uom_id',  'tbl_material_master.material_category_id', 
                              // 'tbl_material_master.material_types_id','tbl_gl_master.id as fg_gr_gl_id','tbl_type.gr_ir_gl',)
                              // // ->where('tbl_material_master.material_types_id', 3) 
                              // ->where('tbl_material_master.id','=',$request->material_name[$key]) 
                              // ->get()->first();

                              // $moving_price =  DB::table('tbl_warehouse_stock')
                              // ->select('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id','tbl_warehouse_stock.moving_average_price')
                              // ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse->id)
                              // ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
                              // ->get()->first();
                            
                              // $materil_price = DB::table('tbl_material_master') 
                              // ->select('tbl_material_master.id','tbl_material_master.unit_price')
                              // ->where('tbl_material_master.id','=',$request->material_name[$key])
                              // ->get()->first();
 
                              // if($company_details->moving_average_price=='1'){ 
                                               
                              //   if($moving_price->moving_average_price !=''){
                              //     $current_moving_price=$moving_price->moving_average_price;
                              //   }else{
                              //     $current_moving_price=$materil_price->unit_price;
                              //   }
                              // }else{
                              //   $current_moving_price=$materil_price->unit_price;
                              // }

  
 
                              //       if($company_details->moving_average_price=='1'){  
                              //       $data3=array(
                            
                              //         'gl_id' 	=> $material_gl_stock_good->fg_gr_gl_id,
                              //         'credit'    => $current_moving_price* $request->confirm_qty1[$key],
                              //         'debit'     => 0,
                              //         'mat_id'     => $request->material_name[$key],
                              //       ); 
                                   
                              //       $data4=array(
                            
                              //         'gl_id'    	=> $material_gl_gr->gl_id,
                              //         'debit'    	=> $current_moving_price* $request->confirm_qty1[$key], 
                              //         'credit'   	=> 0,
                              //         'mat_id'     => $request->material_name[$key],
                              //       );  
                                   
                              //       array_push($final_array_finsh_good ,$data3,$data4);
                                                  
                              //     }else{
                              //       $data3=array(
                            
                              //         'gl_id' 	=> $material_gl_stock_good->fg_gr_gl_id,
                              //         'credit'    => $current_moving_price* $request->confirm_qty1[$key],
                              //         'debit'     => 0,
                              //         'mat_id'     => $request->material_name[$key],
                              //       ); 
                                   
                              //       $data4=array(
                            
                              //         'gl_id'    	=> $material_gl_gr->gl_id,
                              //         'debit'    	=> $current_moving_price* $request->confirm_qty1[$key], 
                              //         'credit'   	=> 0,
                              //         'mat_id'     => $request->material_name[$key],
                              //       );  
                                   
                              //       array_push($final_array_finsh_good ,$data3,$data4);
                                    
                              //     }




                              // $stock = DB::table('tbl_warehouse_stock')
                              //   ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse->id)
                              //   ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
                              //   ->get()->all();
                              //   $count=count($stock);
                              //     if($count>0)
                              //      {
                                    
                              //           // increamenting
                              //             $query = DB::table('tbl_warehouse_stock')
                              //             ->where('warehouse_id',$warehouse->id)
                              //             ->where('material_id','=',$request->material_name[$key]); 
                              //             $query->increment('qty',$request->confirm_qty1[$key]);

                              //             $moving_price = DB::table('tbl_warehouse_stock')
                              //             ->where('warehouse_id', $warehouse->id)
                              //             ->where('material_id','=',$request->material_name[$key])->get()->first();
                                        
                              //             $materil_price = DB::table('tbl_material_master') 
                              //             ->select('tbl_material_master.id','tbl_material_master.unit_price')
                              //             ->where('tbl_material_master.id','=',$request->material_name[$key])
                              //             ->get()->first(); 

                              //               $current_inventory=round($materil_price->unit_price*$request->confirm_qty1[$key],2)+$moving_price->inventory_value;
                              //               $current_moving_price=round($current_inventory/$moving_price->qty,2);
                                              
                              //                 if($company_details->moving_average_price=='1'){

                              //                 DB::table('tbl_material_master')
                              //                 ->where('tbl_material_master.id','=',$request->material_name[$key])
                              //                 ->update(
                              //                   [
                              //                     'moving_average_price' => $current_moving_price,
                              //                     'inventory_value' => $current_inventory,
                              //                   ]);

                                                
                              //                   DB::table('tbl_warehouse_stock')
                              //                   ->where('warehouse_id', $warehouse->id)
                              //                   ->where('material_id','=',$request->material_name[$key])
                              //                   ->update(
                              //                     [
                              //                       'moving_average_price' => $current_moving_price,
                              //                       'inventory_value' => $current_inventory,
                              //                     ]);
                                                                            
                              //                     $moving_average_prices=array(
                              //                       'source'                 => 'FGConfirmation',
                              //                       'is_opening_stock'       => '0',
                              //                       'warehouse_id'           => $warehouse->id,
                              //                       'item_id'                => $request->material_name[$key],
                              //                       'qty'                    => $request->confirm_qty1[$key],
                              //                       'current_stock'          => $moving_price->qty,
                              //                       'operation'              => 'increament',
                              //                       'header_id'              => $header,
                              //                       'standard_price'         => $materil_price->unit_price,
                              //                       'last_moving_price'      => $moving_price->moving_average_price,
                              //                       'current_moving_price'   => $current_moving_price,
                              //                       'last_inventory_value'   => $moving_price->inventory_value,
                              //                       'current_inventory_value'=> $current_inventory,
                              //                       'date'                   => $current,
                              //                       'created_at'             => $current,
                              //                       );
                                    
                              //                       DB::table('tbl_moving_average_price')->insert($moving_average_prices);		
                              //                 }
                                      
                              //      }
                              //      else{
                              //             $mater=DB::table('tbl_material_master')->where('id',$request->material_name[$key])->first();
                                        
                              //               $data2=array(
                                                
                              //                   'material_id'             => $request->material_name[$key],
                              //                   'batch_number'            => $request->batch_number2[$key],
                              //                   'manufacturing_date'      => $request->manufacturing_date2[$key],
                              //                   'expiry_date'             => $request->expiry_date2[$key],
                              //                   'qty'                     => $request->confirm_qty1[$key],
                              //                   'region'                  => $warehouse->region,
                              //                   'subregion'               => $warehouse->sub_region,
                              //                   'warehouse_id'            => $warehouse->company_warehouse,
                              //                   'material_category_id'    => $mater->material_category_id,
                              //                   'uom_id'                  => $mater->uom_id,
                              //                   'material_type'           => $mater->material_types_id,
                              //                   'company_id'              => $warehouse->company_id,
                              //                   'created_user'            => $user_id,
                                                
                              //               );
              
                              //               DB::table('tbl_warehouse_stock')->insert($data2);
 
                              //      }
                              //      $final_array = []; 
                              //     $get_details=DB::table('tbl_popup_material_details')
                              //         ->select('tbl_popup_material_details.material_id','tbl_popup_material_details.qty')
                              //         ->where("tbl_popup_material_details.header_id", $request->detail_id[$key])->get();
                               
                              //       if (count($get_details)>0) {
                              
                              //           foreach ($get_details as $key1=>$get_details_material) {
                                        
                              //             $stock1 = DB::table('tbl_warehouse_stock')
                              //               ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse->id)
                              //               ->where('tbl_warehouse_stock.material_id','=',$get_details_material->material_id)
                              //               ->get()->all(); 
                              //               $material_gl_gr= DB::table('tbl_material_master')
                              //               ->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
                              //               ->leftJoin('tbl_gl_master','tbl_type.gl_code','=', 'tbl_gl_master.gl_code')
                              //               ->select('tbl_material_master.id','tbl_material_master.uom_id', 'tbl_material_master.material_category_id', 
                              //               'tbl_material_master.material_types_id','tbl_type.gl_code','tbl_gl_master.id as gl_id')
                              //               // ->where('tbl_material_master.material_types_id', 3)
                              //               ->where('tbl_material_master.id', '=', $get_details_material->material_id)
                              //               ->get()->first();
                      
                              //               $material_gl_stock_good= DB::table('tbl_material_master')
                              //               ->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
                              //               ->leftJoin('tbl_gl_master','tbl_type.gr_ir_gl','=', 'tbl_gl_master.gl_code')
                              //               ->select('tbl_material_master.id','tbl_material_master.uom_id',  'tbl_material_master.material_category_id', 
                              //               'tbl_material_master.material_types_id','tbl_gl_master.id as fg_gr_gl_id','tbl_type.gr_ir_gl',)
                              //               // ->where('tbl_material_master.material_types_id', 3) 
                              //               ->where('tbl_material_master.id','=',$get_details_material->material_id) 
                              //               ->get()->first();

                              //               $moving_price = DB::table('tbl_warehouse_stock')
                              //               ->select('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id','tbl_warehouse_stock.moving_average_price')
                              //               ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse->id)
                              //               ->where('tbl_warehouse_stock.material_id','=',$get_details_material->material_id)
                              //               ->get()->first();
      
                              //               $materil_price = DB::table('tbl_material_master') 
                              //               ->select('tbl_material_master.id','tbl_material_master.unit_price')
                              //               ->where('tbl_material_master.id','=',$get_details_material->material_id)
                              //               ->get()->first();
                              //               if($company_details->moving_average_price=='1'){ 
                                               
                              //                 if($moving_price->moving_average_price !=''){
                              //                   $current_moving_price=$moving_price->moving_average_price;
                              //                 }else{
                              //                   $current_moving_price=$materil_price->unit_price;
                              //                 }
                              //               }else{
                              //                 $current_moving_price=$materil_price->unit_price;
                              //               }

                              //               $moving_average_prices=array(
                              //                 'source'                 => 'FGConfirmation',
                              //                 'is_opening_stock'       => '0',
                              //                 'warehouse_id'           => $warehouse->id,
                              //                 'item_id'                => $get_details_material->material_id,
                              //                 'qty'                    => $get_details_material->qty,
                              //                 'current_stock'          => $get_details_material->qty,
                              //                 'operation'              => 'decrement',
                              //                 'header_id'              => $request->detail_id[$key],
                              //                 'standard_price'         => $materil_price->unit_price,
                              //                 'last_moving_price'      => null,
                              //                 'current_moving_price'   =>$current_moving_price,
                              //                 'last_inventory_value'   => null,
                              //                 'current_inventory_value'=> round($current_moving_price*$get_details_material->qty,2),
                              //                 'date'                   => $current,
                              //                 'created_at'             => $current,
                              //                 );
                              //                 DB::table('tbl_moving_average_price')->insert($moving_average_prices);
                                    
                              //               $data1=array(
                                    
                              //                 'gl_id' 	=> $material_gl_stock_good->fg_gr_gl_id,
                              //                 'credit'    => $current_moving_price* $get_details_material->qty,
                              //                 'debit'     => 0,
                              //                 'mat_id'     => $get_details_material->material_id,
                              //               ); 
                                           
                              //               $data2=array(
                                    
                              //                 'gl_id'    	=> $material_gl_gr->gl_id,
                              //                 'debit'    	=> $current_moving_price* $get_details_material->qty, 
                              //                 'credit'   	=> 0,
                              //                 'mat_id'     => $get_details_material->material_id,
                              //               );  
                                           
                              //               array_push($final_array ,$data2,$data1);
                                             
                              //             $count1=count($stock1);
                              //               if($count1>0)
                              //                {
                              //                   if($stock1[0]->qty >= $request->confirm_qty1[$key])
                              //                    { 
                              //                     // Decrement
                              //                       $query = DB::table('tbl_warehouse_stock')
                              //                       ->where('warehouse_id',$warehouse->id)
                              //                       ->where('material_id','=',$get_details_material->material_id); 
                              //                       $query->decrement('qty',$get_details_material->qty);
                                                   
                              //                    }
                              //                   else
                              //                    {
                              //                       DB::rollback();
                              //                       // return ajax_response(false, [],'', 'Oops!!!, Packaging Stock not available please contact user.', $this->unauthorized );
                              //                       return redirect()->back()->with('alertMessage', 'Oops!!!, Packaging Stock not available please contact user.');
                              //                                     // break;                                 
                              //                    }  
                              //                }
                              //                else{
                              //                        DB::rollback();
                              //                       // return ajax_response(false, [],'', 'Oops!!!, Packaging Stock not available please contact user.', $this->unauthorized );
                              //                       return redirect()->back()->with('alertMessage', 'Oops!!!, Packaging Stock not available please contact user.');
                              //                }   

                              //           }
                                         
                              //       } 
                                } 
                             }
  
                        DB::table('tbl_production_order_header')
                        ->where('id', $request->production_id)
                        ->update(['fg_status'=>'Fg Confirmed']);
                        
      //   //finance data store in explode  Company_wise_menu() 
		  // $finace = explode(',', $login_user->menu_id);  
  
		  // //finance junral entry data store 
		  // if(in_array("22", $finace)){ 
		  // $get_data = DB::table('tbl_fg_header')
		  // ->where('tbl_fg_header.id', '=', $request->updated_id)->first(); 

      // //finsh good finace start

      // $result = DB::table('tbl_journal_entry_header')
      // ->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first();   
      // if($result=='')
      // {
      //   $getcode = ManageCodeModel::where('id', 1)->first();
      //   $last_codess = $getcode->journal_code;
      // }
      // else  
      // {
      //   $getcode = $result->journal_code; 
      //   $last_codess = ++$getcode;
      // }
          
      // $j_e_date=date("Y-m-d");  
      // $date=date_create($j_e_date); 
      // $total_debit 	= 0;
      // $total_credit 	= 0;
      // $total_debitsf 	= 0;
      // $total_creditsf 	= 0;
      // $total_debitfinsh	=  0;
      // $total_creditfinsh =  0;
      
      // foreach($final_array_finsh_good as $k => $final_finsh){ 
      //   $total_debitsf	+=  $final_finsh['debit'];
      //   $total_creditsf	+=  $final_finsh['credit']; 
      // }
      
      // //finance tbl j entery insert  
      //   $data6=array(
      //   'journal_code'      	=>	$last_codess,
      //   'journal_date'      	=>  $j_e_date,				 
      //   'currency'          	=> 	$login_user->currency_id,
      //   'company_id'        	=>  $login_user->company_id, 
      //   'total_dr'       		  =>  $total_debitsf, 
      //   'total_cr'          	=>  $total_creditsf,
      //   'created_at'        	=> 	$current,
      //   'entered_by'        	=> 	$user_id,
      //   'approved_by'     	  =>  $user_id, 
      //   'approved_date'			  =>  $j_e_date,
      //   'status'		          =>	'approved',
      //   'transaction_code'   	=> 	$get_data->fg_code,
      //   'transaction_id'			=>	$get_data->id,
      //   'transaction_source' 	=>	'FG Confirmation', 
      //   ); 
      //   $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
      
      //   //updated in credit tbl 
      //   DB::table('tbl_fg_header')
      //   ->where('id',$get_data->id)  
      //   ->update(['jv_id'          => $header, 
      //   'journal_entry_code'       => $last_codess,
      //   'journal_entry_date'       => $j_e_date]); 
          
      //   foreach($final_array_finsh_good as $k => $finalfinsh){
     
      //     $data88=array( 
      //       'header_id'   	 	=>  $header, 
      //       'gl_id'		 	 	=> 	$finalfinsh['gl_id'] ,
      //       'debit' 		 	=>  $finalfinsh['debit'] ,
      //       'credit' 		 	=>  $finalfinsh['credit'] , 
      //       'created_at'      	=>  $current,
      //       'cost_center_id'  	=> 	'1',
      //       'is_approve' 		=> '1',
      //       'post_reference'  	=> $get_data->fg_code .'/'. $j_e_date .'/'. 'FG Confirmation',
      //     );
          

      //    $total_debitfinsh	+=  $finalfinsh['debit'];
      //    $total_creditfinsh	+=  $finalfinsh['credit'];

      //     DB::table('tbl_journal_entry_details')->insert($data88);
      //   }
      //   if(("$total_debitfinsh")!=("$total_creditfinsh")){
      //     DB::rollback();
      //     return redirect(route('fg_confirmation_list'))->with('alertMessage','FG not save because Debit and Credit value is not same!');	
      
      //   }
      // //finsh good finace end
		 
      // //packaging finance start
		  // //gl master customer id get in data insert   
			//   $result = DB::table('tbl_journal_entry_header')
			//   ->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first();   
			//   if($result=='')
			//   {
			// 	  $getcode = ManageCodeModel::where('id', 1)->first();
			// 	  $last_codess = $getcode->journal_code;
			//   }
			//   else  
			//   {
			// 	  $getcode = $result->journal_code; 
			// 	  $last_codess = ++$getcode;
			//   }
					  
			//   $j_e_date=date("Y-m-d");  
			//   $date=date_create($j_e_date); 
			//   $total_debit 	= 0;
			//   $total_credit 	= 0;
      //   $total_debits 	= 0;
			//   $total_credits 	= 0;

      //   foreach($final_array as $k => $final){ 
      //     $total_debits	+=  $final['debit'];
      //     $total_credits	+=  $final['credit']; 
      //   }
			  
			//   //finance tbl j entery insert  
			// 	  $data6=array(
			// 	  'journal_code'      	=>	$last_codess,
			// 	  'journal_date'      	=>  $j_e_date,				 
			// 	  'currency'          	=> 	$login_user->currency_id,
			// 	  'company_id'        	=>  $login_user->company_id, 
			// 	  'total_dr'       		  =>  $total_debits, 
			// 	  'total_cr'          	=>  $total_credits,
			// 	  'created_at'        	=> 	$current,
			// 	  'entered_by'        	=> 	$user_id,
			// 	  'approved_by'     	  =>  $user_id, 
			// 	  'approved_date'			  =>  $j_e_date,
			// 	  'status'		          =>	'approved',
			// 	  'transaction_code'   	=> 	$get_data->fg_code,
			// 	  'transaction_id'			=>	$get_data->id,
			// 	  'transaction_source' 	=>	'FG Confirmation', 
			// 	  ); 
			// 	  $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
			  
			// 	  //updated in credit tbl 
			// 	  DB::table('tbl_fg_header')
			// 	  ->where('id',$get_data->id)  
			// 	  ->update(['jv_id'          => $header, 
			// 	  'journal_entry_code'       => $last_codess,
			// 	  'journal_entry_date'       => $j_e_date]); 
					  
      //     foreach($final_array as $k => $final){
			 
      //       $data7=array( 
      //         'header_id'   	 	=>  $header, 
      //         'gl_id'		 	 	=> 	$final['gl_id'] ,
      //         'debit' 		 	=>  $final['debit'] ,
      //         'credit' 		 	=>  $final['credit'] , 
      //         'created_at'      	=>  $current,
      //         'cost_center_id'  	=> 	'1',
      //         'is_approve' 		=> '1',
      //         'post_reference'  	=> $get_data->fg_code .'/'. $j_e_date .'/'. 'FG Confirmation',
      //       );
            
  
      //       $total_debit	+=  $final['debit'];
      //       $total_credit	+=  $final['credit'];
  
      //       DB::table('tbl_journal_entry_details')->insert($data7);
      //     }

      //     //packging finance end
      //     if(("$total_debit")==("$total_credit")){
      //       DB::commit();
      //     return redirect(route('fg_confirmation_list'))->with('successMessage','FG Update Successfully');
        
      //     }else{
      //     DB::rollback();
      //     return redirect(route('fg_confirmation_list'))->with('alertMessage','FG not save because Debit and Credit value is not same!');			
      //     }     
    
      //     DB::commit();
      //     return redirect(route('fg_confirmation_list'))->with('successMessage','FG Update Successfully');
           
      //     }else{
      //     DB::commit();
      //       return redirect(route('fg_confirmation_list'))->with('successMessage','FG Update Successfully');  
      //     }
				  
				//finance end
     
                  DB::commit();
                  return redirect(route('fg_confirmation_list'))->with('successMessage','FG Update Successfully');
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
             else
              {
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
                     if(implode(",",($request['material_name']))!='')
                      {
                         
                        foreach($request['material_name'] as $key=>$material)
                         {
                          if ($material !== null && $request->get_material12345[$key] !== null) {
                            
                            $data1=array(
                                'header_id'               => $header,
                                'product_id'              => $request->material_name[$key],
                                'popup_material'          => $request->get_material12345[$key],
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

                            $header_id1 = DB::table('tbl_fg_details')->insertGetId($data1);
                           
                            if ($request['material_name12']) {
                             
                                  $popup_materials = explode(',', $request->get_material12345[$key]);
                                  $pachage_uom = explode(',', $request->pachage_uom[$key]);
                                  $pachage_qty = explode(',', $request->pachage_qty[$key]);
                                      foreach ($popup_materials as $key1=>$popup_material) {
                                       
                                          $dataToInsert = [
                                              'header_id'   => $header_id1,
                                              'material_id' => $popup_materials[$key1],
                                              'uom_id'      => $pachage_uom[$key1],
                                              'qty'         => $pachage_qty[$key1],
                                              'created_at'  => $current,
                                          ];
                                       
                                          DB::table('tbl_popup_material_details')->insertGetId($dataToInsert);
                                      }
                                   
                           }
                          }
                          else{
                      
                            DB::rollback();
                            return redirect(route('fg_confirmation_add'))->with('alertMessage', 'Select Packaging Material On Every Raw Material');

                          }
                         }
 
                         DB::table('tbl_production_order_header')
                         ->where('id', $request->production_id)
                         ->update(['fg_status'=>'Add Fg']);
 
                        DB::commit();
                        return redirect(route('fg_confirmation_list'))->with('successMessage','FG Store Successfully');
                        
                      }else{
                        DB::rollback();
                        return redirect(route('fg_confirmation_add'))->with('alertMessage', 'Select Product Data First');

                      }
                       
                     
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
          }

          public function view($id)
           {
                $get_data=DB::table('tbl_fg_header as riheader')
                    ->select('riheader.*','bill_material.product_description','bill_material.bom_code','bill_material.bom_name', 'work_center.work_center_code', 'work_center.work_center_name','order_header.production_order')
                    ->leftJoin('tbl_bills_material_header as bill_material', 'riheader.bom_id', '=', 'bill_material.id')
                    ->leftJoin('tbl_production_order_header as order_header', 'riheader.production_id', '=', 'order_header.id')
                    ->leftJoin('tbl_work_center_header as work_center', 'riheader.working_center_id', '=', 'work_center.id')
                    ->where('riheader.id',$id)->first();

                $material =MaterialMasterModel::where('status', '=', 'active')->where('id', $get_data->product_description)->first();
                
                $confirm_details=DB::table('tbl_fg_details')
                      ->leftJoin('tbl_material_master', 'tbl_fg_details.product_id', '=', 'tbl_material_master.id')
                      ->leftJoin('tbl_unit_of_measurement', 'tbl_fg_details.uom_id', '=', 'tbl_unit_of_measurement.id')
                      ->select('tbl_fg_details.*','tbl_material_master.material_code','tbl_material_master.material_name', 'tbl_unit_of_measurement.unit_notation')
                      ->where('tbl_fg_details.header_id',$id)->get();
                   
                return view('Manufacturing.fg_confirmation_view',compact('get_data','material','confirm_details'));
           }


     public function get_popup_material_detyail()
       {
            
            $material12 =MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=', '1')->where('status', '=', 'active');
              
                ?>  
                <option  value=""> </option>
                <?php
                foreach($material12 as $material12_data)
                    {
                       ?>
                        <option value="<?php echo $material12_data->id ?>"> <?php echo $material12_data->material_code.'-'.$material12_data->material_name ?> </option>	
                       <?php		
                    }

       }

       public function get_popup_uom_detyail($id)
       {
            
            $material12 =DB::table('tbl_material_master')
                  ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
                  ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
                  ->select('tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.id')
                  ->where('tbl_material_master.id',$id)
                  ->where('tbl_material_master.status','=','active')
                  ->get();
               
                ?>
                
                <?php
                foreach($material12 as $material12_data)
                    {
                       ?>
                        <option value="<?php echo $material12_data->id ?>"> <?php echo $material12_data->unit_notation?> </option>	
                       <?php		
                    }

       }

       public function get_material_popup_data($id,$header_id)
        {
            
          $material12 =DB::table('tbl_popup_material_details')
            ->leftJoin('tbl_fg_details', 'tbl_popup_material_details.header_id', '=', 'tbl_fg_details.id')
            ->leftJoin('tbl_material_master', 'tbl_popup_material_details.material_id', '=', 'tbl_material_master.id')
            ->leftJoin('tbl_unit_of_measurement', 'tbl_popup_material_details.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->select('tbl_popup_material_details.qty','tbl_unit_of_measurement.unit_notation','tbl_material_master.material_code','tbl_material_master.material_name')
            ->where('tbl_fg_details.product_id',$id)
            ->where('tbl_popup_material_details.header_id',$header_id)
            ->get();

            return response($material12);
    
        }
}
