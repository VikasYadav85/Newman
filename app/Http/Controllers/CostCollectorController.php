<?php

namespace App\Http\Controllers;

use App\Models\CostCollector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use Illuminate\Validation\ValidationException;
use DateTime;
use Illuminate\Http\Response;
 
class CostCollectorController extends Controller
{
    public function index()
     {
        return view('Manufacturing.cost_collector_list');
  
     }

    public function cost_collector_ajax_list(Request $request)
     { 
 
       if ($request->ajax()) {
         $role = login_role_info();
         $current_date=date("Y-m-d"); 
            
           $query = DB::table('tbl_cost_collector_header as riheader')
               ->select('riheader.*','tbl_production_order_header.production_order','tbl_routing_header.routing_name')
               ->leftJoin('tbl_production_order_header', 'riheader.production_order', '=', 'tbl_production_order_header.id')
               ->leftJoin('tbl_routing_header', 'riheader.routing', '=', 'tbl_routing_header.id')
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
               $get_data=$query->get()->all();
 
            $array_data = array();
            foreach ($get_data as $key => $row)
             {
                $array_data[$key]['production_order']   = $row->production_order;
                $array_data[$key]['production_date']    = date('d-m-Y',strtotime($row->production_date));
                $array_data[$key]['material']           = $row->material;
                $array_data[$key]['routing_name']      = $row->routing_name;
                $array_data[$key]['id']                 = $row->id;
             } 
       
       return Datatables::of($array_data)
        ->addColumn('action', function ($array_data) {
           $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
            <a class="dropdown-item" href="javascript:"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a> 
           <a class="dropdown-item" href="cost_collector_view/'.$array_data['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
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
 
         $production=DB::table('tbl_production_order_header')
            ->select('tbl_production_order_header.id','tbl_production_order_header.production_order')
            ->where('status','=','Complete')->get();

         $routing=DB::table('tbl_routing_header')
            ->select('tbl_routing_header.id','tbl_routing_header.routing_code','tbl_routing_header.routing_name')
            ->where('status','=','Active')->get();

        return view('Manufacturing.cost_collector',compact('production','routing'));

     }

     public function view($id)
     {
        $cost_collection=DB::table('tbl_cost_collector_header')
          ->select('tbl_cost_collector_header.*')
          ->where('id',$id)
          ->first();
    
        $cost_collection_details=DB::table('tbl_cost_collector_details')
           ->leftjoin('tbl_work_center_item_description_details','tbl_cost_collector_details.overhead','=','tbl_work_center_item_description_details.id')
           ->select('tbl_cost_collector_details.*','tbl_work_center_item_description_details.item_description')
           ->where('tbl_cost_collector_details.header_id',$id)
           ->get();
          // dd($cost_collection_details);
         $production=DB::table('tbl_production_order_header')
          ->select('tbl_production_order_header.id','tbl_production_order_header.production_order')
          ->where('status','=','Complete')->get();

         $routing=DB::table('tbl_routing_header')
          ->select('tbl_routing_header.id','tbl_routing_header.routing_code','tbl_routing_header.routing_name')
          ->where('status','=','Active')->get();

        return view('Manufacturing.cost_collector_view',compact('cost_collection','production','routing','cost_collection_details'));

     }
 
    public function save(Request $request)
    {
          $current = Carbon::now();
          $user_id = Session::get('user_id');
            $login_user = DB::table('tbl_user')
            ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
            ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
            ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
            'tbl_company.menu_id','tbl_user.company_id')
            ->where('tbl_user.id', '=', $user_id)
            ->get()->first();
    
         
                DB::beginTransaction();
                try{
                $data3=array
                (
                  'production_order'           => $request->production_order,
                  'production_date'         => $request->production_date,
                  'material'       => $request->material_id,
                  'routing'               => $request->routing_id,
                  'footer_totali'            => $request->footer_totali,
                  'company_id'       => $login_user->company_id,
                  'created_at'       => $current,
                  'created_user'     => $user_id,
                   
                );  
               
             $header_id =DB::table('tbl_cost_collector_header')->insertGetId($data3);
 
           if(count($request->routing_name)>0)
            {
                foreach($request->routing_name as $key => $n)
                 {
                     
                          $data2=array
                             (
                               'routing'       => $request->routing_name[$key ],
                               'header_id'          => $header_id,
                               'overhead'        => $request->overhead_id[$key ],
                               'quantity'             => $request->quantity[$key ],
                               'price'             => $request->price[$key ],
                               'total'             => $request->total[$key ],
                               'created_at'         => $current,
                             );
 
                        DB::table('tbl_cost_collector_details')->insert($data2);
                         
                }
             }
  
                DB::commit();
               return ajax_response(true, [],'', "Cost Collector Store Successfully", $this->success);           
                       
                }
 
                catch (\Exception $exception)
                 {
                     DB::rollback();
                     return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
                 }
                catch (\Throwable $exception) 
                 {
                     DB::rollback();
                     return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
                 }
           

    }
 

    public function get_production_details_data($id)
     {
        $production=DB::table('tbl_production_order_header')
          ->leftjoin('tbl_material_master','tbl_production_order_header.product','=','tbl_material_master.id')
          ->select('tbl_production_order_header.id','tbl_production_order_header.production_date','tbl_material_master.material_code','tbl_material_master.material_name')
          ->where('tbl_production_order_header.id',$id)->first();

          return response()->json(['production_date'=>$production->production_date,'material_code'=>$production->material_code,'material_name'=>$production->material_name]);
     }

     public function get_production_details_materials($id)
      {
        $production=DB::table('tbl_production_order_material_details')
          ->leftjoin('tbl_material_master','tbl_production_order_material_details.material_description','=','tbl_material_master.id')
          ->select('tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id as mat_id')
          ->where('tbl_production_order_material_details.header_id',$id)
          ->get();

          ?>
             <option value=""></option>
          <?php
             foreach($production as $production_data)
             
              {
                ?>

                <option value="<?php echo $production_data->mat_id ?>"><?php echo $production_data->material_code .'-'.$production_data->material_name ?></option>
                   <?php
              }
          
      }

      public function get_routing_details_data($id)
       {
          $routing_details=DB::table('tbl_routing_header')
            ->leftjoin('tbl_routing_details','tbl_routing_header.id','=','tbl_routing_details.header_id')
            ->leftjoin('tbl_work_center_opration_details','tbl_routing_details.operation_id','=','tbl_work_center_opration_details.id')
            ->select('tbl_work_center_opration_details.operation','tbl_routing_details.overhead_cost')
            ->where('tbl_routing_header.id',$id)
            ->get();
           
            $html="";

            foreach($routing_details as $key=>$routing_details_data)
             {

              $overhead=DB::table('tbl_work_center_item_description_details')
                   ->select('tbl_work_center_item_description_details.item_description','tbl_work_center_item_description_details.id')
                  ->whereIn('tbl_work_center_item_description_details.id',explode(",",$routing_details_data->overhead_cost))
                  ->get();
                  
                 foreach($overhead as $key=>$overhead_data)
                  {
                    $html.="<tr>
                            <td>
                              <input class='form-control routing_name' name='routing_name[]' id='routing_name_".$key."' type='text' value='".$routing_details_data->operation."' readonly>
                            </td>
                            <td>
                              <input class='form-control overhead' name='overhead[]' id='overhead_".$key."' type='text' value='".$overhead_data->item_description."' readonly>
                              <input class='form-control overhead_id' name='overhead_id[]' id='overhead_id_".$key."' type='hidden' value='".$overhead_data->id."' readonly>
                            </td>
                            <td>
                              <input class='form-control quantity' name='quantity[]' id='quantity_".$key."' type='text' value=''>
                            </td>
                            <td>
                              <input class='form-control price' name='price[]' id='price_".$key."' type='text' value=''>
                            </td>
                            <td>
                              <input style='text-align:right !important;'class='form-control total' name='total[]' id='total_".$key."' type='hidden' value='' readonly>
                              <label class='ltotal' name='ltotal[]' id='ltotal_".$key."' type='text'></label>

                            </td>
                        </tr>";
                  }
             }

             $return['html'] = $html;
             echo json_encode($return);
             die;
            
       }
  
}
