<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoutingModel;
use App\Models\WorkCenterModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class RoutingController extends Controller
{
   public function list()
    {
         
        return view('Manufacturing.routing_list');
    }

    public function index()
    {
         
        return view('Manufacturing.bill_of_material_list');
    }
  
    public function routing_ajax_list(Request $request)
    {
    
        header('Content-Type: application/json');  
        
        $page = $_GET['page'];
        
      if(isset($_GET['limit'])){
          $limit = $_GET['limit'];
        }       
        else{
          $limit = 10;
        }
          
            $totalCount = 0;
        $start = $page * $limit;
        
        $filter = '';
    
        if(isset($_GET['filter'])){
          $_filter = urldecode($_GET['filter']);	
          $_filter = json_decode($_filter);
          
          $filterdata = $_filter[0]->value;
        }  else  {
          $filterdata = '';
        }
        
      $get_data = DB::table('tbl_routing_header')
          ->leftJoin('tbl_work_center_header','tbl_routing_header.working_center_id','=','tbl_work_center_header.id')
          ->leftJoin('plants','tbl_work_center_header.plant_id','=','plants.id')
          ->select('tbl_routing_header.*','tbl_work_center_header.work_center_code','tbl_work_center_header.work_center_name','plants.plant_name','plants.plant_code')
          ->where(function($query) use ($filterdata) {
            $query->where('tbl_work_center_header.work_center_code', 'like', '%' . $filterdata . '%'); 
            $query->where('tbl_work_center_header.work_center_name', 'like', '%' . $filterdata . '%'); 
            $query->where('tbl_routing_header.routing_name', 'like', '%' . $filterdata . '%') ;
            $query->where('plants.plant_name', 'like', '%' . $filterdata . '%') ;
            $query->where('plants.plant_code', 'like', '%' . $filterdata . '%') ;
            $query->where('tbl_routing_header.status', 'like', '%' . $filterdata . '%') 
              ->orWhere('tbl_routing_header.routing_code', 'like', '%' . $filterdata . '%') ;
            })
          ->orderBy('tbl_routing_header.id', 'DESC')
          ->take($limit)->skip($start)->get(); 
      
        $responce="";
      
        $data = '[ ';

        foreach($get_data as $row){

        
        $data .= '{ ';
          
          $data .= '"id": '.$row->id. ',"routing_code":"'.$row->routing_code. '","routing_name": "'. $row->routing_name. '","work_center_code": "'.ucfirst($row->work_center_code) .'-'.ucfirst($row->work_center_name). '","plant_name": "'.$row->plant_code.'-'.ucfirst($row->plant_name). '","status": "'. $row->status. '"';

          $data .= '},';
            
          }
            
          $data = substr($data, 0, -1); 
          $totalCount =  DB::table('tbl_routing_header')->count();
       
          $data .= ']'; 
          $responce .= '{"success":true,';
          $responce .= "\"data\": $data,";
          $responce .= "\"totalCount\": $totalCount";
          $responce .= '}';  
        echo $responce;	
  }


  

    public function add()
    {
        $result =RoutingModel::get()->sortByDesc('id')->first();
        if($result=='')
        {
        $getcode = ManageCodeModel::where('id', 1)->first();
        $last_code = $getcode->routing_code; 
        }
        else
        {
        $getcode = $result->routing_code; 
        $last_code = ++$getcode; 
        } 

        /* $work_center=DB::table('tbl_work_center_header')->where('status','=','active')->where('routing_flag','=','1')->get(); */
        $work_center=DB::table('tbl_work_center_header')->where('status','=','active')->get();
         
        return view('Manufacturing.routing',compact('work_center','last_code'));
    }

    public function edit($id)
    {
        $result =RoutingModel::where('id',$id)->first();
        
        $details=DB::table('tbl_routing_details')
             ->select('tbl_routing_details.*')->where('header_id',$id)->get();
		    $work_center=DB::table('tbl_work_center_header')->where('status','=','active')->get();
         
        return view('Manufacturing.routing_edit',compact('work_center','result','details'));
    }

    public function get_workcenter_id($id)
     {
           $work_operation=DB::table('tbl_work_center_opration_details')
               ->select('tbl_work_center_opration_details.*')
               ->where('tbl_work_center_opration_details.header_id',$id)
               ->get();
 
            ?>
              <option  value=""> </option>
           <?php
          foreach($work_operation as $work_operation_data)
            {
            ?>
                <option value="<?php echo $work_operation_data->id ?>"> <?php echo $work_operation_data->operation ?> </option>	
            <?php		
            }

     }

     public function get_workcenter_data($id)
     {
           $work_operation=DB::table('tbl_work_center_header')
               ->select('tbl_work_center_header.*')
               ->where('tbl_work_center_header.id',$id)
              ->first();
            
               return response()->json($work_operation);
     }

     public function get_workcenter_description($operation)
     {
        
         $work_operation=DB::table('tbl_work_center_opration_details')
          ->select('tbl_work_center_opration_details.*')
          ->where('tbl_work_center_opration_details.id',$operation)
          ->first();
          
               return response()->json($work_operation);
     }

     public function get_workcenter_overhead_cost($operation)
     {
       
         $work_operation=DB::table('tbl_work_center_opration_details')
          ->select('tbl_work_center_opration_details.id','tbl_work_center_opration_details.header_id')
          ->where('tbl_work_center_opration_details.id',$operation)
          ->first();
                   
                $overhead_costs=DB::table('tbl_work_center_item_description_details')
                    ->select('tbl_work_center_item_description_details.*')
                    ->where('tbl_work_center_item_description_details.header_id',$work_operation->header_id)
                    ->get();
                     
               foreach($overhead_costs as $overhead_cost)
                 {
                 ?>
                     <option value="<?php echo $overhead_cost->id ?>"> <?php echo $overhead_cost->item_description ?> </option>	
                 <?php		
                 } 
     }
     public function get_workcenter_overhead_cost11($operation)
     {
        
         $work_operation=DB::table('tbl_work_center_opration_details')
          ->select('tbl_work_center_opration_details.id','tbl_work_center_opration_details.header_id')
          ->where('tbl_work_center_opration_details.id',$operation)
          ->first();          
         
                $overhead_costs=DB::table('tbl_work_center_item_description_details')
                    ->select('tbl_work_center_item_description_details.*')
                    ->where('tbl_work_center_item_description_details.header_id',$work_operation->header_id)
                    ->get();
                     
               foreach($overhead_costs as $overhead_cost)
                 {
                 ?>
                     <option value="<?php echo $overhead_cost->id ?>"> <?php echo $overhead_cost->item_description ?> </option>	
                 <?php		
                 } 
     }
     public function get_workcenter_overhead_cost112($workcenter_id)
     { 
                $overhead_costs=DB::table('tbl_work_center_item_description_details')
                    ->select('tbl_work_center_item_description_details.*')
                    ->where('tbl_work_center_item_description_details.header_id',$workcenter_id)
                    ->get();
                    //  dd($overhead_costs);
               foreach($overhead_costs as $overhead_cost)
                 {
                 ?>
                     <option value="<?php echo $overhead_cost->id ?>"> <?php echo $overhead_cost->item_description ?> </option>	
                 <?php		
                 } 
     }
     

     public function save(Request $request)
     {
         //  dd($request);
        $current = Carbon::now();
        $user_id=Session::get('user_id'); 
         
        if($request->updated_id)
         { 
          DB::beginTransaction();
          try {
          
            $data3=array
              ( 
                 
                'routing_code'               =>  $request->routing_code, 
                'routing_name'               =>  $request->routing_name,
                'working_center_id'          =>  $request->workcenter,
                'status'                     =>  $request->status,
                'updated_at'                 =>  $current,
                'updated_user'               =>  $user_id,

                );
               DB::table('tbl_routing_header')->where('id',$request->updated_id)->update($data3);

               $detaildfd= DB::table('tbl_routing_details')
               ->where('header_id', $request->updated_id)
               ->get()->first();

              if($detaildfd!='')   
              {
                $detaildfd= DB::table('tbl_routing_details')
                  ->where('header_id', $request->updated_id)
                  ->delete();   
                
              }

               foreach($request['operation'] as $key => $n)
                {
                
                   
                   $data2=array
                         (
                           'header_id'         => $request->updated_id,
                           'operation_id'      => $request->operation[$key],
                           'work_station_id'   => $request->workstation_id[$key],
                           'sequence_id'       => $request->sequence_id[$key],
                           'description'       => $request->description[$key],
                           'overhead_cost' => implode(',', $request->input('overhead_cost')[$key]),
                           'updated_at'        => $current,
                           
                         );
                          
                      DB::table('tbl_routing_details')->insert($data2); 
                    
                  } 

             DB::commit();
             return redirect(route('routing_list'))->with('successMessage', 'Routing Updated Successfully');
          }
         catch (\Exception $exception)
          {
             
             DB::rollback();
             return redirect(route('routing_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
          }
        }
      else
       { 
         DB::beginTransaction();
        try {
           
             $data3=array
             ( 
               'routing_code'               =>  $request->routing_code, 
               'routing_name'               =>  $request->routing_name,
               'working_center_id'          =>  $request->workcenter,
               'status'                     =>  $request->status,
               'created_at'                 =>  $current,
               'created_user'               =>  $user_id,
   
             );
              
               $header_id =DB::table('tbl_routing_header')->insertGetId($data3);
    
                    foreach($request['operation'] as $key => $n)
                        {
                        
                        $data2=array(
                                        
                                        'header_id'         => $header_id,
                                        'operation_id'      => $request->operation[$key],
                                        'work_station_id'   => $request->workstation_id[$key],
                                        'sequence_id'       => $request->sequence_id[$key],
                                        'description'       => $request->description[$key], 
                                        'overhead_cost' => implode(',', $request->input('overhead_cost')[$key]),
                                        'created_at'        => $current,
                                    ); 
            
                            DB::table('tbl_routing_details')->insert($data2);
                     }  

                     DB::table('tbl_work_center_header')->where('id',$request->workcenter)->update(['routing_flag'=>'1']);

                   DB::commit();
                   return redirect(route('routing_list'))->with('successMessage', 'Routing Save Successfully');
               }
               catch (\Exception $exception)
                {
                  
                   DB::rollback();
                   if ($exception->getCode() == 23000)
                    {
                       return redirect(route('routing_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
                    }
                    else
                    {
                       return redirect(route('routing_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                    }
                  
                }
           }
        }


        public function view($id)
        {
            $result =RoutingModel::where('id',$id)->first();
            
            $details=DB::table('tbl_routing_details')
                ->select('tbl_routing_details.*')->where('header_id',$id)->get();
                $get_id = [];
                foreach ($details as $detail){$get_id[] = $detail->overhead_cost;}
                $mergedArray = [];
                foreach ($get_id as $string) {
                    $values = explode(',', $string);
                    $mergedArray = array_merge($mergedArray, $values);
                }
                $mergedArray = array_unique($mergedArray);
                if (!empty($mergedArray)) {
                    $gtpr_id = DB::table('tbl_work_center_item_description_details')
                        ->whereIn('id', $mergedArray)
                        ->get();
                }
            $work_center=DB::table('tbl_work_center_header')->where('status','=','active')->where('id',$result->working_center_id)->first();
              
            return view('Manufacturing.routing_view',compact('work_center','result','details','gtpr_id'));
        }

}
