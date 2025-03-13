<?php
 namespace App\Http\Controllers;

 use Illuminate\Http\Request;
 use App\Models\AssetWorkOrder;
 use App\Models\SparePartMasterModel;
 use App\Models\AssetMasterModel;
 use App\Models\CustomerModel;
 use App\Models\CheckTypeModel;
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
 
use DateTime; 
 
use PDF;
use Illuminate\Http\Response;

class AssetWorkOrderController extends Controller 
 
{
    public function list(){ 
       
        return view('Field_Services.asset_work_order_list');
    }

    public function asset_work_order_list_ajax(Request $request)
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
	/* 	if($request->customer_type!='')
		  {
			$where .= "AND riheader.status = '".$request->statuss."'";
     
       } */
        
		$get_data = DB::select("SELECT riheader.*, 
			customer.customer_code,customer.customer_name,asset_master.asset_code,asset_master.asset_description as asset_name,location_m.location_name,
       location_m.asset_location_code,m_request.maintenance_request_no as main_rquest_code
			FROM tbl_asset_work_order_header as riheader 
			LEFT JOIN tbl_customer as customer on riheader.customer=customer.id 
      LEFT JOIN tbl_asset_master as asset_master on riheader.asset_description=asset_master.id
			LEFT JOIN tbl_asset_location as location_m on riheader.location=location_m.id 
      LEFT JOIN tbl_asset_maintainance_request as m_request on riheader.maintenance_request_no=m_request.id 
			WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC"); 
 
		 
      $array_data=array();
      foreach($get_data as $key=>$row){ 

        $array_data[$key]['work_order_no']      	= $row->work_order_no;
        $array_data[$key]['work_order_date']    		= date("d-m-Y",strtotime($row->work_order_date));
        $array_data[$key]['maintenance_request_no']    = ($row->main_rquest_code);
        $array_data[$key]['asset_master'] 	 			= $row->asset_code.' - '.ucfirst($row->asset_name);
        $array_data[$key]['priority'] 	 			= $row->priority; 
        $array_data[$key]['maintaence_cost_total'] 	 		= number_format($row->maintaence_cost_total,2); 
        $array_data[$key]['status'] 	 				= ($row->status);
        $array_data[$key]['id']         			= $row->id;
      } 

      return Datatables::of($array_data)
      ->addColumn('action', function ($array_data) {
      $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
       <a class="dropdown-item" href="asset_work_order_view/'.$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a><a class="dropdown-item" href="asset_work_order_pdf/'.$array_data['id']. '"><i class="fas fa-download" aria-hidden="true" > PDF</i> </a>';
        if($array_data['status']=='Open' || $array_data['status']=='Pending' || $array_data['status']=='In-progress' || $array_data['status']=='Hold-Part' || $array_data['status']=='Hold-Labour'){
					$edit_button .='<a class="dropdown-item" href="asset_work_order_edit/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> ';
				  } 
				  
				  $edit_button .=' </ul>  </div>';

      return $edit_button;
      })
      ->rawColumns(['action'])
      ->make(true); 

      }	
     
    }
 //href="asset_work_order_pdf/'.$array_data['id']. '"

    public function add(){
       
     
      $result = DB::table('tbl_asset_work_order_header')->select('tbl_asset_work_order_header.work_order_no','tbl_asset_work_order_header.id') ->orderBy('id', 'DESC')->get()->first(); 

            if($result=='') 
              {  
                $getcode = ManageCodeModel::where('id', 1)->first();
                $last_code = $getcode->work_order_no;
              }
              //work_order_no
            else
              {
                 $getcode = $result->work_order_no; 
                 $last_code = ++$getcode; 
              }
             // dd($last_code,$result);
              $login_data = session()->all(); 
              $login_user = DB::table('tbl_user')
                ->select('tbl_user.*')
          ->where('id',$login_data["user_id"])->get(); 
             $customer = CustomerModel::where('customer_type','=','1')->where('status','=','active')->OrderByDesc('id')->get();
             $asset =  AssetMasterModel::where('status','=','available')->OrderByDesc('id')->get();
             $location = AssetLocationModel::where('status','=','active')->OrderByDesc('id')->get();
             $maintance_type = AssetMaintenanceTypeModel::where('status','=','active')->OrderByDesc('id')->get();
             $technician = EmployeesModel::where('status','=','active')->OrderByDesc('id')->get(); 
             $maintance_request =AssetMaintenanceRequestModels::where('status','=','Approved')->where('work_order_flag','=','0')->get();
             $spare_parts = SparePartMasterModel::where('status','=','active')->OrderByDesc('id')->get(); 
              return view('Field_Services.asset_work_order',compact('login_user','last_code','technician','maintance_type','asset','location','maintance_request','spare_parts'));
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

            public function edit($id){
       
              $get_data =   DB::table('tbl_asset_work_order_header')->select('tbl_asset_work_order_header.*') 
              ->where('tbl_asset_work_order_header.id','=',$id)->first();
                  
                    $login_data = session()->all(); 
                    $login_user = DB::table('tbl_user')
                      ->select('tbl_user.*')
                ->where('id',$login_data["user_id"])->get(); 
                   $customer = CustomerModel::where('customer_type','=','1')->where('status','=','active')->OrderByDesc('id')->get();
                   $asset =  AssetMasterModel::where('status','=','available')->OrderByDesc('id')->get();
                   $location = AssetLocationModel::where('status','=','active')->OrderByDesc('id')->get();
                   $maintance_type = AssetMaintenanceTypeModel::where('status','=','active')->OrderByDesc('id')->get();
                   $technician = EmployeesModel::where('status','=','active')->OrderByDesc('id')->get(); 
                   $maintance_request =AssetMaintenanceRequestModels::where('status','=','Approved')->where('work_order_flag','=','0')->get();  
                   $spare_parts = SparePartMasterModel::where('status','=','active')->OrderByDesc('id')->get(); 

                   $get_data_labour_and_service =DB::table('tbl_asset_work_order_labour_details')	  
                    ->select('tbl_asset_work_order_labour_details.*')
                   -> where('tbl_asset_work_order_labour_details.header_id', '=', $id)->get()->all();
                   $get_data_spare_part_details = DB::table('tbl_asset_work_order_spares_details')	  
                   ->select('tbl_asset_work_order_spares_details.*')
                  -> where('tbl_asset_work_order_spares_details.header_id', '=', $id)->get()->all();
                  // dd($get_data);
                    return view('Field_Services.asset_work_order_edit',compact('login_user','get_data','technician','maintance_type','asset','location','customer','maintance_request','spare_parts','get_data_labour_and_service','get_data_spare_part_details'));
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
          public function view($id){

                  $get_data = DB::table('tbl_asset_work_order_header')
                  ->leftJoin('tbl_asset_master', 'tbl_asset_work_order_header.asset_description', '=', 'tbl_asset_master.id')
                  ->leftJoin('tbl_asset_location', 'tbl_asset_work_order_header.location', '=', 'tbl_asset_location.id') 
                  ->leftJoin('tbl_customer', 'tbl_asset_work_order_header.customer', '=', 'tbl_customer.id')
                  ->leftJoin('tbl_employees', 'tbl_asset_work_order_header.technician', '=', 'tbl_employees.id')
                  ->leftJoin('tbl_asset_maintainance_request', 'tbl_asset_work_order_header.maintenance_request_no', '=', 'tbl_asset_maintainance_request.id')
                  ->select('tbl_asset_work_order_header.created_at','tbl_asset_work_order_header.*','tbl_asset_work_order_header.id',
                  'tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_location.location_name',
                  'tbl_asset_location.asset_location_code','tbl_customer.customer_code','tbl_customer.customer_name as c_name',
                 'tbl_employees.emp_code','tbl_employees.emp_name','tbl_asset_maintainance_request.maintenance_request_no as maintance_code') 
                 ->where('tbl_asset_work_order_header.id',$id)
                 ->get()
                 ->first();

                 $get_data_labour_and_service =DB::table('tbl_asset_work_order_labour_details')	  
                 ->select('tbl_asset_work_order_labour_details.*')
                 -> where('tbl_asset_work_order_labour_details.header_id', '=', $id)->get()->all();
                $get_data_spare_part_details = DB::table('tbl_asset_work_order_spares_details')	  
                ->select('tbl_asset_work_order_spares_details.*','tbl_spare_part_master.spare_code','tbl_spare_part_master.spare_name')
                ->leftJoin('tbl_spare_part_master', 'tbl_asset_work_order_spares_details.spare_part', '=', 'tbl_spare_part_master.id') 
                -> where('tbl_asset_work_order_spares_details.header_id', '=', $id)->get()->all();
               
                 return view('Field_Services.asset_work_order_view',compact('get_data','get_data_labour_and_service','get_data_spare_part_details'));

          }
            public function save(Request $request){ 
               //  dd($request);
               
               $user_id=Session::get('user_id'); 
               $current = Carbon::now();

               if($request->updated_id){

                $detail_labour= DB::table('tbl_asset_work_order_labour_details')
                ->where('header_id', $request->updated_id)
                ->get()->first();
              
              if($detail_labour!='')   
                  {
                    $detail_labour= DB::table('tbl_asset_work_order_labour_details')
                    ->where('header_id', $request->updated_id)
                    ->delete();  
                  }

               $detail_spare= DB::table('tbl_asset_work_order_spares_details')
               ->where('header_id', $request->updated_id)
               ->get()->first();
             
             if($detail_spare!='')   
                  {
                   $detail_spare= DB::table('tbl_asset_work_order_spares_details')
                   ->where('header_id', $request->updated_id)
                   ->delete();  
                  }
               
                $data3=array(

                  'work_order_no'                  =>  $request->work_order_no,
                  'maintenance_request_no'         =>  $request->maintenance_request_no,
                  'work_order_date'                =>  $request->work_order_date,
                  'maintenance_request_date'       =>  $request->maintenance_request_date,
                  'next_service_date'              =>  $request->next_service_date,
                  'priority'                       =>  $request->priority,
                  'expected_start_date'            =>  $request->expected_start_date,
                  'asset_description'              =>  $request->asset_description,
                  'expected_end_date'              =>  $request->expected_end_date,
                  'location'                       =>  $request->location,
                  'status'                         =>  $request->status,
                  'customer'                       =>  $request->customer,
                  'technician'                     =>  $request->technician,
                  'request_note'                   =>  $request->request_note,
                  'work_manual'                    =>  $request->work_manual,
                  'work_description'               =>  $request->work_description, 

                  'maintaence_cost_total'          =>  $request->maintaence_cost_totali,
                  'spare_material_total'           =>  $request->spare_material_totali,
                  'service_labour_total'           =>  $request->service_labour_totali, 
                  'created_at'                     =>  $current,
                  'created_user'                   =>  $user_id,
                  'company_id'                     =>  Session::get('company_id'),
                  );
                  DB::table('tbl_asset_work_order_header')->where('id',$request->updated_id)->update($data3);
                
					foreach($request['hours'] as $key => $n){ 

							$data2=array(
							'hours' 	           => $request->hours[$key],
							'header_id'          => $request->updated_id,
							'service_labour'     => $request->service_labour[$key],
							'rate'               => $request->rate[$key],
							'service_amount'     => $request->service_amount[$key], 
							'created_at'         => $current,
							);

							DB::table('tbl_asset_work_order_labour_details')->insert($data2); 
					}

          foreach($request['price_per_unite'] as $key => $n){
 
							$data1=array(
							'price_per_unite' 	           => $request->price_per_unite[$key],
							'header_id'                    => $request->updated_id,
							'spare_amunt'                  => $request->spare_amunt[$key],
							'quantity'                     => $request->quantity[$key],
							'spare_part'                   => $request->spare_part[$key], 
							'created_at'                   => $current,
							);

							DB::table('tbl_asset_work_order_spares_details')->insert($data1);
               
            }
              if($request->status =='Closed'){
                DB::table('tbl_asset_maintainance_request')
                ->where('tbl_asset_maintainance_request.id', $request->maintenance_request_no)
                ->update([ 
                  'work_order_flag'  => '1'
                ]);   
        
               }

               if($request->status =='Completed'){
                DB::table('tbl_asset_maintainance_request')
                ->where('tbl_asset_maintainance_request.id', $request->maintenance_request_no)
                ->update([ 
                  'work_order_flag'  => '1'
                ]);   
        
               }
					 
          return redirect(route('asset_work_order_list'))->with('successMessage','Work Order Updated Successfully'); 
 
            }else{

              DB::beginTransaction();
		         try{
              
          $data3=array(

            'work_order_no'                  =>  $request->work_order_no,
            'maintenance_request_no'         =>  $request->maintenance_request_no,
            'work_order_date'                =>  $request->work_order_date,
            'maintenance_request_date'       =>  $request->maintenance_request_date,
            'next_service_date'              =>  $request->next_service_date,
            'priority'                       =>  $request->priority,
            'expected_start_date'            =>  $request->expected_start_date,
            'asset_description'              =>  $request->asset_description,
            'expected_end_date'              =>  $request->expected_end_date,
            'location'                       =>  $request->location,
            'status'                         =>  $request->status,
            'customer'                       =>  $request->customer,
            'technician'                     =>  $request->technician,
            'request_note'                   =>  $request->request_note,
            'work_manual'                    =>  $request->work_manual,
            'work_description'               =>  $request->work_description, 

            'maintaence_cost_total'          =>  $request->maintaence_cost_totali,
            'spare_material_total'           =>  $request->spare_material_totali,
            'service_labour_total'           =>  $request->service_labour_totali, 
            'created_at'                     =>  $current,
            'created_user'                   =>  $user_id,
            'company_id'                     =>  Session::get('company_id'),
            );
            
          $header_id =DB::table('tbl_asset_work_order_header')->insertGetId($data3);

          
    foreach($request['hours'] as $key => $n){ 

        $data2=array(
        'hours' 	           => $request->hours[$key],
        'header_id'          => $header_id,
        'service_labour'     => $request->service_labour[$key],
        'rate'               => $request->rate[$key],
        'service_amount'     => $request->service_amount[$key], 
        'created_at'         => $current,
        );

        DB::table('tbl_asset_work_order_labour_details')->insert($data2); 
    }

    foreach($request['price_per_unite'] as $key => $n){

        $data1=array(
        'price_per_unite' 	           => $request->price_per_unite[$key],
        'header_id'                    => $header_id,
        'spare_amunt'                  => $request->spare_amunt[$key],
        'quantity'                     => $request->quantity[$key],
        'spare_part'                   => $request->spare_part[$key], 
        'created_at'                   => $current,
        );

        DB::table('tbl_asset_work_order_spares_details')->insert($data1);
     
    }

          if($request->status =='Closed'){
            DB::table('tbl_asset_maintainance_request')
            ->where('tbl_asset_maintainance_request.id', $request->maintenance_request_no)
            ->update([ 
              'work_order_flag'  => '1'
            ]);   

          }

          if($request->status =='Completed'){
            DB::table('tbl_asset_maintainance_request')
            ->where('tbl_asset_maintainance_request.id', $request->maintenance_request_no)
            ->update([ 
              'work_order_flag'  => '1'
            ]);   

          }


          DB::commit();
          return redirect(route('asset_work_order_list'))->with('successMessage','Work Order Added Successfully'); 
           
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
          return redirect(route('asset_work_order_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_work_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_work_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }


  }
      }

      public function work_order_pdf($id){
        $current = Carbon::now();
          $currents = Carbon::now()->format('Y-m-d');  

           $get_data = DB::table('tbl_asset_work_order_header')
                  ->leftJoin('tbl_asset_master', 'tbl_asset_work_order_header.asset_description', '=', 'tbl_asset_master.id')
                  ->leftJoin('tbl_asset_location', 'tbl_asset_work_order_header.location', '=', 'tbl_asset_location.id') 
                  ->leftJoin('tbl_customer', 'tbl_asset_work_order_header.customer', '=', 'tbl_customer.id')
                  ->leftJoin('tbl_employees', 'tbl_asset_work_order_header.technician', '=', 'tbl_employees.id')
                  ->leftJoin('tbl_asset_maintainance_request', 'tbl_asset_work_order_header.maintenance_request_no', '=', 'tbl_asset_maintainance_request.id')
                  ->select('tbl_asset_work_order_header.created_at','tbl_asset_work_order_header.*','tbl_asset_work_order_header.id',
                  'tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_location.location_name',
                  'tbl_asset_location.asset_location_code','tbl_customer.customer_code','tbl_customer.customer_name as c_name',
                 'tbl_employees.emp_code','tbl_employees.emp_name','tbl_asset_maintainance_request.maintenance_request_no as maintance_code') 
                 ->where('tbl_asset_work_order_header.id',$id)
                 ->get()
                 ->first();

                 $get_data_labour_and_service =DB::table('tbl_asset_work_order_labour_details')	  
                 ->select('tbl_asset_work_order_labour_details.*')
                 -> where('tbl_asset_work_order_labour_details.header_id', '=', $id)->get()->all();
                $get_data_spare_part_details = DB::table('tbl_asset_work_order_spares_details')	  
                ->select('tbl_asset_work_order_spares_details.*','tbl_spare_part_master.spare_code','tbl_spare_part_master.spare_name')
                ->leftJoin('tbl_spare_part_master', 'tbl_asset_work_order_spares_details.spare_part', '=', 'tbl_spare_part_master.id') 
                -> where('tbl_asset_work_order_spares_details.header_id', '=', $id)->get()->all();
               
              $pdf=PDF::loadView('Field_Services.asset_work_order_pdf',compact('get_data','get_data_labour_and_service','get_data_spare_part_details'));
              return  $pdf->download('work_order.pdf');   
       }
 
}
