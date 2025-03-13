<?php

namespace App\Http\Controllers;

use App\Models\BillOfMaterial;
use Illuminate\Http\Request;
use App\Models\AssetWorkOrder;
use App\Models\SparePartMasterModel;
use App\Models\AssetMasterModel;
use App\Models\RoutingModel;
use App\Models\CustomerModel;
use App\Models\CheckTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\AssetMaintenanceRequestModels;
use App\Models\AssetDaillyInspectionMaintainanceModel;
use App\Models\DailyInspectionModel;
use App\Models\AssetMaintenanceTypeModel;
use App\Models\AssetLocationModel;
use App\Models\EmployeesModel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use QrCode; 
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

use DateTime; 

use PDF;

class BillOfMaterialController extends Controller
{
    public function list()
     { 
          
        return view('Manufacturing.bill_of_material_list');
     }

    public function bill_of_material_list_ajax(Request $request)
     { 

      if ($request->ajax()) {
        $role = login_role_info();
        $current_date=date("Y-m-d"); 
          $where="";		
        if(count($request->all()) < 1)
          {
            $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
          } 
        if($request->fromdate!='')
          {
            $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
          }
    
        $get_data = DB::select("SELECT riheader.*, 
            routing_header.routing_code,routing_header.routing_name,material_master.material_code,material_master.material_name ,
            c_user.first_name,c_user.last_name,u_user.first_name as u_first_name,u_user.last_name as u_last_name
            FROM tbl_bills_material_header as riheader 
            LEFT JOIN tbl_routing_header as routing_header on riheader.routing_id=routing_header.id 
            LEFT JOIN tbl_material_master as material_master on riheader.product_description=material_master.id 
            LEFT JOIN tbl_user as c_user on riheader.created_by=c_user.id 
            LEFT JOIN tbl_user as u_user on riheader.updated_user=u_user.id  
            WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC"); 

        $array_data=array();
        foreach($get_data as $key=>$row)
         { 

            // $array_data[$key]['bom_code']      	= $row->bom_code;
            $array_data[$key]['bom_name']       = ($row->bom_name);
            $array_data[$key]['routing_code']   = $row->routing_code.' - '.ucfirst($row->routing_name);
            $array_data[$key]['material_code']  = $row->material_code.' - '.ucfirst($row->material_name);
            $array_data[$key]['first_name'] 	  = $row->first_name.' '.ucfirst($row->last_name);
            $array_data[$key]['u_first_name']   = $row->u_first_name.' '.ucfirst($row->u_last_name);  
            $array_data[$key]['id']         	  = $row->id;
         } 

      return Datatables::of($array_data)
       ->addColumn('action', function ($array_data) {
          $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
           <a class="dropdown-item" href="manufacturing_bomEdit/'.$array_data['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a> 
          <a class="dropdown-item" href="manufacturing_bomView/'.$array_data['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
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
       
          $result = DB::table('tbl_bills_material_header')->select('tbl_bills_material_header.bom_code','tbl_bills_material_header.id') ->orderBy('id', 'DESC')->get()->first(); 

            if($result=='') 
              {  
                $getcode = ManageCodeModel::where('id', 1)->first();
                $last_code = $getcode->Bom_code;
              }
            else
              {
                 $getcode = $result->bom_code; 
                 $last_code = ++$getcode; 
              }
              
              
            $login_data = session()->all(); 
            $login_user = DB::table('tbl_user')
              ->select('tbl_user.*')
              ->where('id',$login_data["user_id"])->get(); 
            
            $material =MaterialMasterModel::all()->sortByDesc('id')->WhereIn('material_types_id', [3,18])->where('status', '=', 'active');

            $row_materrial =MaterialMasterModel::all()->sortByDesc('id')->WhereNotIn('material_types_id',[3,13])->where('status', '=', 'active')->where('unit_price', '>', 0);

            $routing_data =RoutingModel::get();

             return view('Manufacturing.bill_of_material',compact('login_user','last_code','material','row_materrial','routing_data'));
     }
     public function get_material_uom($material_id)
     {
     $material_master_uom = DB::table('tbl_material_master')
     ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
     ->select('tbl_material_master.id', 'tbl_material_master.uom_id','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
     ->where('tbl_material_master.id',$material_id)
     ->get()->first();

     echo json_encode($material_master_uom);
     die;
     }
 
     public function routing_details($routing_id)
      {
       
          $result =RoutingModel::where('id',$routing_id)->first();

          $details=DB::table('tbl_routing_details')
            ->select('tbl_routing_details.*')->where('header_id',$routing_id)->get();

          $work_center=DB::table('tbl_work_center_header')->where('status','=','active')->where('id',$result->working_center_id)->first();
          
          $html = "<table class='table table-bordered' id='myTable' style='width:100%;'>
                    <thead>
                        <tr>
                        <th>Sequence Id</th>
                        <th style='width: 24%;'>Operation</th>
                        <th>WorkCenter</th>
                        <th>Description</th>
                        <th>Operation Time</th>
                      </tr>
                    </thead>

                  <tbody>";
			
			  foreach($details as $key => $details_data)
         {

            $work_operation=DB::table('tbl_work_center_opration_details')
               ->select('tbl_work_center_opration_details.*')
               ->where('tbl_work_center_opration_details.id',$details_data->operation_id)
               ->first();
               
			      $work_header=DB::table('tbl_work_center_header')
               ->select('tbl_work_center_header.*')
               ->where('tbl_work_center_header.id',$result->working_center_id)
               ->first();
 
            $html .= "<tr>
              <td> 
                <input value='".$details_data->sequence_id."' id=sequence_id_'".$key."' type='text' name='sequence_id[]' class='form-control sequence_id' autocomplete='off'> 
              </td>
              <td>
                <input value='".$work_operation->operation."' id='operation1'".$key."' type='text' name='operation1[]' class='form-control operation1' autocomplete='off'>
                <input value='".$work_operation->id."' id='operation'".$key."' type='hidden' name='operation[]' class='form-control operation' autocomplete='off'>
              </td>
              <td>
                <input value='".$work_header->work_center_name."' id='workstation_'".$key."' type='text' name='workstation[]' class='form-control workstation' autocomplete='off'>
                <input value='".$work_header->id."' id='workstation_'".$key."' type='hidden' name='workstation_id[]' class='form-control workstation_id' autocomplete='off'>
              </td>
              <td>
               <input value='".$details_data->description."' id='description_'".$key."' type='text' name='description[]' class='form-control description' autocomplete='off'> </td>
              <td>";
              if($details_data->operation_time !=''){
                $html .= "   <input value='".$details_data->operation_time."' id='operation_time_'".$key."' type='text' name='operation_time[]' class='form-control operation_time' autocomplete='off'>";
              }else{
                $html .= "   <input value='0' id='operation_time_'".$key."' type='text' name='operation_time[]' class='form-control operation_time' autocomplete='off'>";
              }
              $html .= "  </td>
              </tr>";
       }
		    
        $html .= "</tbody>
        </table>";

        $return['html'] = $html;
		  	echo json_encode($return);die;    
                      
     }

            public function get_spare_part_work_order()
                    {		 
                $spare_parts = DB::table('tbl_spare_part_master')
                ->select('tbl_spare_part_master.id','tbl_spare_part_master.spare_code','tbl_spare_part_master.spare_name')  
                  ->where('tbl_spare_part_master.status', '=', 'active') 
                  ->orderBy('id','desc')
                  ->get();
                ?>
                <option  value="">     </option>
                <?php
                foreach($spare_parts as $spare)
                {
                  ?>
                  <option value="<?php echo $spare->id ?>" > <?php echo $spare->spare_code.' - '.$spare->spare_name ?> </option>					

                  <?php		
                }
                } 

      public function edit($id)
        {
       
          $user_id=Session::get('user_id');

          $login_user = DB::table('tbl_user')
              ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
              ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
              ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
              ->where('tbl_user.id', '=', $user_id)
              ->get()->first();

           $result =DB::table('tbl_bills_material_header')
                ->leftJoin('tbl_routing_header','tbl_bills_material_header.routing_id','=','tbl_routing_header.id')
                ->leftJoin('tbl_user as user','tbl_bills_material_header.created_user','=','user.id')
                ->leftJoin('tbl_user as user1','tbl_bills_material_header.updated_user','=','user1.id')
                ->leftJoin('tbl_material_master','tbl_bills_material_header.product_description','=','tbl_material_master.id')
                ->select('tbl_bills_material_header.*','tbl_routing_header.routing_code','tbl_routing_header.routing_name','user.first_name','user1.first_name as uname','tbl_material_master.material_code','tbl_material_master.material_name') 
                ->orderBy('tbl_bills_material_header.id', 'DESC')
                ->where('tbl_bills_material_header.id',$id)->first();
            
            $login_data = session()->all(); 
            $login_user = DB::table('tbl_user')
                ->select('tbl_user.*')
                ->where('id',$login_data["user_id"])->get(); 
             
            $material =MaterialMasterModel::all()->sortByDesc('id')->WhereIn('material_types_id', [3,18])->where('status', '=', 'active');

            $row_materrial =MaterialMasterModel::all()->sortByDesc('id')->WhereNotIn('material_types_id',[3,13])->where('status', '=', 'active')->where('unit_price', '>', 0);

            $routing_data =RoutingModel::get();

            $details1=DB::table('tbl_bills_material_details')
            ->leftJoin('tbl_material_master','tbl_bills_material_details.material_description','=','tbl_material_master.id')
            ->leftJoin('tbl_unit_of_measurement','tbl_bills_material_details.uom_id','=','tbl_unit_of_measurement.id')
            ->select('tbl_bills_material_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')->where('tbl_bills_material_details.header_id',$id)->get();

         return view('Manufacturing.bill_of_material_edit',compact('login_user','result','material','row_materrial','routing_data','details1'));

       }

                  public function get_maintnace_request_data($id){
                    $data=explode(',',$id);
                    $get_maintaince = DB::table('tbl_asset_maintainance_request')
                    ->leftJoin('tbl_asset_master', 'tbl_asset_maintainance_request.asset_description', '=', 'tbl_asset_master.id')
                    ->leftJoin('tbl_asset_location', 'tbl_asset_maintainance_request.location', '=', 'tbl_asset_location.id') 
                    ->leftJoin('tbl_customer', 'tbl_asset_maintainance_request.customer', '=', 'tbl_customer.id')
                    ->leftJoin('tbl_employees', 'tbl_asset_maintainance_request.technician', '=', 'tbl_employees.id')
                    ->leftJoin('tbl_maintenance_type', 'tbl_asset_maintainance_request.maintenance_type', '=', 'tbl_maintenance_type.id')
                    ->leftJoin('tbl_user', 'tbl_asset_maintainance_request.entered_by', '=', 'tbl_user.id')
                    ->select('tbl_asset_maintainance_request.created_at','tbl_asset_maintainance_request.*',
                    'tbl_asset_maintainance_request.id',
                    'tbl_asset_master.asset_code','tbl_asset_master.asset_description as asset_name','tbl_asset_location.location_name',
                    'tbl_asset_location.asset_location_code','tbl_customer.customer_code','tbl_customer.customer_name',
                   'tbl_employees.position','tbl_maintenance_type.type_code','tbl_maintenance_type.type_description','tbl_user.first_name','tbl_user.last_name') 
                    ->whereIn('tbl_asset_maintainance_request.id',$data)
                    ->get(); 
                    
                     echo json_encode($get_maintaince[0]);
                       die;
                  }
        
   public function get_materials()
          {
            
        $material =MaterialMasterModel::all()->sortByDesc('id')->WhereNotIn('material_types_id',[3,13])->where('status', '=', 'active')->where('unit_price', '>', 0);
      
        ?>
        <option  value="">     </option>
        <?php
        foreach($material as $material_name)
          {
          ?>
          <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
          <?php		
          }
         
        }

    public function save(Request $request)
      { 
              
          $user_id=Session::get('user_id'); 
          $current = Carbon::now();

          if($request->updated_id)
           {
            DB::beginTransaction();
            try {

              $detail_material= DB::table('tbl_bills_material_details')
                ->where('header_id', $request->updated_id)
                ->get()->first();
              
              if($detail_material!='')   
                  {
                    $detail_material= DB::table('tbl_bills_material_details')
                      ->where('header_id', $request->updated_id)
                      ->delete();  
                  }

               $detail_operation= DB::table('tbl_bills_routing_operation_details')
                ->where('header_id', $request->updated_id)
                ->get()->first();
              
             if($detail_operation!='')   
                  {
                   $detail_operation= DB::table('tbl_bills_routing_operation_details')
                    ->where('header_id', $request->updated_id)
                    ->delete();  
                  }
               
                $data3=array(
                    'bom_code'             =>  $request->bom_number,
                    'standard_damage_qty'  =>  $request->standard_damage_qty,
                    'bom_name'             =>  $request->bom_name,
                    'product_description'  =>  $request->material_id,
                    'routing_id'           =>  $request->routing,
                    'uom_id'               =>  $request->material_uom_id,                    
                    'created_by'           =>  $request->createdby, 
                    'material_total_price' =>  $request->material_total, 
                    'status'               =>  $request->status, 
                    'updated_at'           =>  $current,
                    'updated_user'         =>  $user_id,
                  );
                  DB::table('tbl_bills_material_header')->where('id',$request->updated_id)->update($data3);
                
                  foreach($request['material_name'] as $key => $n)
                   { 

                      $data2=array( 
                        'header_id'             => $request->updated_id,
                        'material_description'  => $request->material_name[$key],
                        'unit_price'            => $request->price[$key],
                        'quantity'              => $request->quantity[$key], 
                        'uom_id'                => $request->uomh[$key], 
                        'total_amount'          => $request->spare_amunt[$key], 
                        'updated_at'            => $current,
                      );
              
                      DB::table('tbl_bills_material_details')->insert($data2); 
                   }
            
                foreach($request['sequence_id'] as $key => $n)
                 {
            
                    $data1=array(
                      'sequence_id' 	   => $request->sequence_id[$key],
                      'operation_id' 	   => $request->operation[$key],
                      'header_id'        => $request->updated_id,
                      'work_station_id'  => $request->workstation_id[$key],
                      'description'      => $request->description[$key],
                      'operation_time'   => $request->operation_time[$key], 
                      'updated_at'       => $current,
                    );
            
                    DB::table('tbl_bills_routing_operation_details')->insert($data1);
                 
                 }
               
               DB::commit();
                return redirect(route('manufacturing_bomList'))->with('successMessage', 'BOM Updated Successfully');
             }
            catch (\Exception $exception)
              {
                  
                DB::rollback();
                return redirect(route('manufacturing_bomList'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
              }

            }
          else
           {
            DB::beginTransaction();
            try {
                  $data3=array(

                    'bom_code'              =>  $request->bom_number,
                    'standard_damage_qty'   =>  $request->standard_damage_qty,
                    'bom_name'              =>  $request->bom_name,
                    'product_description'   =>  $request->material_id,
                    'routing_id'            =>  $request->routing,
                    'uom_id'                =>  $request->material_uom_id, 
                    'created_by'            =>  $request->createdby,
                    'status'                =>  $request->status, 
                    'material_total_price'  =>  $request->material_total, 
                    'created_at'            =>  $current,
                    'created_user'          =>  $user_id,
                    
                    );
            
                $header_id =DB::table('tbl_bills_material_header')->insertGetId($data3);
 
            foreach($request['material_name'] as $key => $n)
             { 

                  $data2=array( 
                    'header_id'            => $header_id,
                    'material_description' => $request->material_name[$key],
                    'unit_price'           => $request->price[$key],
                    'quantity'             => $request->quantity[$key], 
                    'uom_id'               => $request->uomh[$key], 
                    'total_amount'         => $request->spare_amunt[$key], 
                    'created_at'           => $current,
                  );

                  DB::table('tbl_bills_material_details')->insert($data2); 
             }

            foreach($request['sequence_id'] as $key => $n)
             {

                  $data1=array(
                      'sequence_id' 	   => $request->sequence_id[$key],
                      'operation_id' 	   => $request->operation[$key],
                      'header_id'        => $header_id,
                      'work_station_id'  => $request->workstation_id[$key],
                      'description'      => $request->description[$key],
                      'operation_time'   => $request->operation_time[$key], 
                      'created_at'       => $current,
                  );

                  DB::table('tbl_bills_routing_operation_details')->insert($data1);
            
             }
 
               DB::commit();
               return redirect(route('manufacturing_bomList'))->with('successMessage','BOM Added Successfully');
             }
            catch (\Exception $exception)
             {
                  
                DB::rollback();
                if ($exception->getCode() == 23000)
                 {
                  
                    return redirect(route('manufacturing_bomList'))->with('alertMessage', 'Please Reload The Page And Try Again');
                     
                 }
                else
                 {
                    return redirect(route('manufacturing_bomList'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                 }
             }

           }
      }
 

      public function view($id)
       {

              $user_id=Session::get('user_id');

              $login_user = DB::table('tbl_user')
                  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
                  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
                  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
                  ->where('tbl_user.id', '=', $user_id)
                  ->get()->first();

            $result =DB::table('tbl_bills_material_header')
                    ->leftJoin('tbl_routing_header','tbl_bills_material_header.routing_id','=','tbl_routing_header.id')
                    ->leftJoin('tbl_user as user','tbl_bills_material_header.created_user','=','user.id')
                    ->leftJoin('tbl_user as user1','tbl_bills_material_header.updated_user','=','user1.id')
                    ->leftJoin('tbl_material_master','tbl_bills_material_header.product_description','=','tbl_material_master.id')
                    ->select('tbl_bills_material_header.*','tbl_routing_header.routing_code','tbl_routing_header.routing_name','user.first_name','user1.first_name as uname','tbl_material_master.material_code','tbl_material_master.material_name') 
                    ->orderBy('tbl_bills_material_header.id', 'DESC')
                    ->where('tbl_bills_material_header.id',$id)->first();
            
          $details=DB::table('tbl_routing_details')
               ->select('tbl_routing_details.*')->where('header_id',$result->routing_id)->get();
          

         $details1=DB::table('tbl_bills_material_details')
              ->leftJoin('tbl_material_master','tbl_bills_material_details.material_description','=','tbl_material_master.id')
              ->leftJoin('tbl_unit_of_measurement','tbl_bills_material_details.uom_id','=','tbl_unit_of_measurement.id')
              ->select('tbl_bills_material_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')->where('tbl_bills_material_details.header_id',$id)->get();
         
        return view('Manufacturing.bill_of_material_view',compact('result','details','details1'));
    }
 

}
