<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Models\MenuModel;
use App\Models\SubMenuModel;
use App\Exports\ReturnOrderExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Models\CurrencyTypeModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\MaterialCategoryModel;
use App\Models\RouteModel;
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use App\Models\ManageCodeModel;
use App\Models\CustomerTypeModel;
use App\Models\CustomerModel;
use App\Models\WarehouseModel;
use App\Models\ReasonTypeModel;
use App\Models\MaterialMasterModel;
use Yajra\Datatables\Datatables;
use App\Models\UnitOfMeasurementModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\LoginDetailsModels;
use Session;
use Illuminate\Http\Response;

class ReturnOrderController extends Controller
{
    
    public function list(Request $request){
      $role=login_role_info();

      if($role->is_route_access==1)
      { 
        $warehouseIds = explode(',', $role->warehouse_id);
        $warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
        }else{
        $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [1])->OrderByDesc('id')->get();
      } 
	  
        
    return view('Company_Transaction.return_order_list',compact('warehouse'));
    }


	  public function company_return_order_list_ajax(Request $request)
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
	 
		 
		  if($request->customer_id!='')
		  {
			$where .= "AND riheader.customer_id = '".$request->customer_id."'";
		  } 	
		if($request->warehouse!='')
		  {
			$where .= "AND riheader.warehouse_id = '".$request->warehouse."'";
		  } 

      if($role->is_route_access==1)
			{ 
				$where .= "AND riheader.warehouse_id in(".$role->warehouse_id.")";
			}
       
		$get_data = DB::select("SELECT riheader.*, 
			customer.customer_code,customer.customer_name,
			warehouse.warehouse_code,warehouse.warehouse_name, 
			currency.currency_notation ,	customer_typ.customer_type_name
			FROM tbl_return_order_header as riheader 
			LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id 
      LEFT JOIN tbl_customer_type as customer_typ on riheader.customer_type=customer_typ.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
			WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC"); 
    
		 
      $array_data=array();
      foreach($get_data as $key=>$row){

        $approval_status='';
					 
					 if($row->approval_status==0)
					 {
						 $approval_status='Pending'; 
					 }
					 else if($row->approval_status==1)
					 {
						 $approval_status='Approved';
					 }
					 else if($row->approval_status==2)
					 {
						 $approval_status='Rejected';
					 }

        $array_data[$key]['order_code']      	= $row->return_order_number;
        $array_data[$key]['order_date']    		= date("d M Y g:i A",strtotime($row->created_at));
        $array_data[$key]['customer_type']    = ($row->customer_type_name);
        $array_data[$key]['customer']  				= ucfirst($row->customer_name);
        $array_data[$key]['warehouse'] 	 			= ucfirst($row->warehouse_name);
        $array_data[$key]['order_value'] 	 		= $row->currency_notation .' '.number_format($row->total_order_value,2);
        $array_data[$key]['approval_status']  = $approval_status;
        $array_data[$key]['status'] 	 				= ($row->is_deliver == 0 ? 'Pending' : ($row->is_deliver == 1 ? 'Delivered' : ''));
        $array_data[$key]['id']         			= $row->id;
      } 

      return Datatables::of($array_data)
      ->addColumn('action', function ($array_data) {
      $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
       
       <a class="dropdown-item" href="return_order_view/'.$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>  
       <a class="dropdown-item" href="returnorderexport/'.$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> Export</i> </a>  
       <a class="dropdown-item" href="returnorderexport_pdf/'.$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> Pdf</i> </a>
       ';
        if($array_data['approval_status']=='Pending'){
					$edit_button .='<a class="dropdown-item" href="return_order_edit/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> ';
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
      $role=login_role_info();
       
      if($role->is_route_access==1)
      {
        $distibutor=CustomerModel::where('customer_type', '=', 2)->where('status', '=', 'active')->whereIn('id',explode(",",$role->distributor_id))->get();
      }
      else{
        $distibutor=CustomerModel::where('customer_type', '=', 2)->where('status', '=', 'active')->get();
      }

      if($role->is_route_access==1)
				{ 
          $warehouseIds = explode(',', $role->warehouse_id);
					$warehouse_direct=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
						}else{
					$warehouse_direct =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1,4])->OrderByDesc('id')->get();
				} 
		        
    $user_id=Session::get('user_id');	  
		$result = DB::table('tbl_return_order_header')
		->select('tbl_return_order_header.return_order_number','tbl_return_order_header.id')->get()->sortByDesc('id')->first();
			 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->company_return_order_code;
		  }
		else
		  {
			 $getcode = $result->return_order_number; 
			 $last_code = ++$getcode;
		  }
      
			 if($role->is_route_access==1)
        {
          $distribution_type =CustomerTypeModel::where('id','!=', '1')->where('status', '=', 'active')->get();
        }
        else{
          $distribution_type =CustomerTypeModel::where('id','!=', '1')->where('status', '=', 'active')->get();
        }
			  $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('unit_price', '>', 0)->where('material_types_id', '=',3);
								  
			  $login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();
			  
        return view('Company_Transaction.return_order',compact('last_code','distribution_type','material','login_user','distibutor','warehouse_direct'));
    }



    public function save(Request $request){
          // dd($request);
	  if($request->updated_id){
     
          $current = Carbon::now();
          $user_id=Session::get('user_id');			

         $warehouse_id=16;
         $date = str_replace('/', '-', $request->delevery_date);
         $newDate = date("d-m-Y", strtotime($date));
         $salesman_id=2;
          
            $detail= DB::table('tbl_return_order_detail')
            ->where('header_id', $request->updated_id)
            ->get()->first();
          
          if($detail!='')   
          {
                $detail= DB::table('tbl_return_order_detail')
                ->where('header_id', $request->updated_id)
                ->delete();   
             
           }
               $date = str_replace('/', '-', $request->delevery_date);
               $newDate = date("d-m-Y", strtotime($date));

          $data3=array
            ( 
               
              'total_gross'               =>  $request->gross_amount_totali, 
              'total_order_value'         =>  $request->invoice_amount_totali,
              'total_discount'            =>  $request->discount_amount_totali, 
              'net_total_amount'          =>  $request->net_amount_totali,
              'total_excise'              =>  $request->excise_amount_totali,
              'total_vat'                 =>  $request->vat_amount_totali,
              'updated_user'              =>  $user_id,
              'company_id'                =>  $user_id,
              );
		  
             DB::table('tbl_return_order_header')->where('id',$request->updated_id)->update($data3);
             foreach($request['material_name'] as $key => $n)
             {
              if($request->quantity[$key]!='')
                {
                 
                 $data2=array
                       (
                          'material_id'    => $request->material_name[$key],
                          'header_id'      => $request->updated_id,
                          'uom_id'         => $request->uom[$key],
                          'unite_price'    => $request->price[$key],
                          'gross_total'    => $request->gross[$key],
                          'total'          => $request->total[$key],
                          'quantity'       => $request->quantity[$key],
                          'vat'            => $request->vat[$key],
                          'excise'         => $request->excise[$key],
                          'net_amount'     => $request->net_amount[$key], 
                          'discount'       => $request->discount[$key], 
                          'discount_id'    => $request->discount_id[$key], 
                          'base_qty'       => $request->packing_size[$key],
                          'created_at'     => $current,
                         
                       );
                    // dd($data2);
                    DB::table('tbl_return_order_detail')->insert($data2); 
                  } 
               }
          
               return redirect(route('return_order_list'))->with('successMessage',$request->return_order_number.' '.'Order Updated Successfully');
             


      }else{


        DB::beginTransaction();
		    try{

            $get_region_subregion = DB::table('tbl_customer')
              ->select('tbl_customer.id', 'tbl_customer.region','tbl_customer.sub_region')
              ->where('tbl_customer.id', '=', $request->customer_id)
              ->get()->first();
           
            $current = Carbon::now();
            $user_id=Session::get('user_id');			
            $login_user = DB::table('tbl_user')
                    ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
                    ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
                    ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
                    ->where('tbl_user.id', '=', $user_id)
                    ->get()->first();

            $date = str_replace('/', '-', $request->delevery_date);
            $newDate = date("d-m-Y", strtotime($date));
            if($request->customer_type=='3'){
              $warehouse = $request->warehouses_hidden_store;
             }else{
              $warehouse = $request->warehouse;
             }
            $data3=array
            ( 
              'return_order_number'       =>  $request->return_order_number,
              'currency_id'               =>  $login_user->currency_id,
              'region_id'                 =>  $get_region_subregion->region,
              'subregion_id'              =>  $get_region_subregion->sub_region,
              'distribution_type_id'      =>  $request->distibutor,
              'delevary_date'             =>  $newDate,
              'customer_id'               =>  $request->customer_id,
              'customer_type'             =>  $request->customer_type,
              'remark'                    =>  $request->comment,
              'warehouse_id'              =>  $warehouse,
              'total_gross'               =>  $request->gross_amount_totali,
              'tin_no'                    =>  $request->tin_no,
              'total_order_value'         =>  $request->invoice_amount_totali,
              'total_discount'            =>  $request->discount_amount_totali, 
              'net_total_amount'          =>  $request->net_amount_totali,
              'total_excise'              =>  $request->excise_amount_totali,
              'total_vat'                 =>  $request->vat_amount_totali,
              'created_at'                =>  $current,
              'created_user'              =>  $user_id,
              'company_id'                =>  $user_id,
				      'vat_flag'                  =>  $request->vat_flag_store, 

            );
     
        $header_id =DB::table('tbl_return_order_header')->insertGetId($data3);

        if($request->vat[0]!='')
				  {
					 foreach($request['material_name'] as $key => $n)
				     {
						 if($request->quantity[$key ]!='')
						   {
							  $data2=array(
											 'material_id'         => $request->material_name[$key ],
											 'header_id'           => $header_id,
											 'uom_id'              => $request->uom[$key ],
											 'unite_price'         => $request->price[$key ],
											 'gross_total'         => $request->gross[$key ],
											 'vat'                 => $request->vat[$key ],
											 'excise'              => $request->excise[$key ],
											 'total'               => $request->total[$key ],
											 'net_amount'          => $request->net_amount[$key ],
											 'quantity'            => $request->quantity[$key ],
									     'discount'            => $request->discount[$key ],
								       'discount_id'         => $request->discount_id[$key ],
											 'base_qty'            => $request->packing_size[$key ],
											 'created_at'          => $current,
								          );
                      
							   DB::table('tbl_return_order_detail')->insert($data2);
						    } 
					     }  
					 } 
       
        DB::commit();
        return redirect(route('return_order_list'))->with('successMessage',$request->return_order_number.' '.'Order Save Successfully');
          	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();
				

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('return_order_list'))->with('alertMessage',"Please Reload The Page And Try Again" ,'');
         

				 }
				else
				 {
			
					 
					return redirect(route('return_order_list'))->with('alertMessage',"Oops!!! Something went wrong, please try again: " ,'');

				 }
				
			 }
		    catch (\Throwable $exception)
			 {
			
					
				 DB::rollback();
         return redirect(route('return_order_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

			 }
      }

    }

    public function get_seles_direct_customer_return_list($warehouse_id)        
    {
      $warehouse =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',$warehouse_id)->get(); 
      ?>
      <option  value=""> </option>
      <?php 
        foreach($warehouse as $cashcustomer)
        {
          ?>
          <option value="<?php echo $cashcustomer->id ?>"  ><?php echo $cashcustomer->customer_code.' - '.$cashcustomer->customer_name ?></option>	
          <?php		
        }
        
    }
     
 
    public function edit($id){

      $user_id=Session::get('user_id');
      $role=login_role_info();
      if($role->is_route_access==1)
      { 
        $warehouse_direct=WarehouseModel::all()->sortByDesc('id')->whereIn('id', '=', $role->warehouse_id)->where('status', '=', 'active');
      }else{
        $warehouse_direct =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1,4])->OrderByDesc('id')->get();
      } 
          

		  $order_data = DB::table('tbl_return_order_header')
        ->leftJoin('tbl_customer', 'tbl_return_order_header.customer_id', '=', 'tbl_customer.id') 
        ->leftJoin('tbl_customer_type', 'tbl_return_order_header.customer_type', '=', 'tbl_customer_type.id') 
        ->where('tbl_return_order_header.id','=',$id)
        ->select('tbl_return_order_header.*','tbl_customer.customer_code','tbl_customer.customer_name as cust_name','tbl_customer_type.customer_type_name')
        ->get()->first();
      
       if (!is_object($order_data)) {
        return redirect(route('return_order_list'))->with('successMessage', "No Record Found");
          } 
			$distributer = DB::table('tbl_customer')
			  ->where('tbl_customer.id','=',$order_data->distribution_type_id)
			  ->select('tbl_customer.id as cst_id', 'tbl_customer.customer_code','tbl_customer.customer_name')
			  ->get()->first();
			    
		  $warehouse=DB::table('tbl_warehouse')
		  ->where('tbl_warehouse.id','=',$order_data->warehouse_id)  
		  ->select('tbl_warehouse.id', 'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
		  ->get()->first();
			 
           $material =MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('status', '=', 'active');
           $login_user = DB::table('tbl_user')
						->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
						->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
						->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
						->where('tbl_user.id', '=', $user_id)
						->get()->first();		   
                   						
		   $get_data_details =DB::table('tbl_return_order_detail')	  
		     ->leftJoin('tbl_material_master', 'tbl_return_order_detail.material_id', '=', 'tbl_material_master.id')
		     ->leftJoin('tbl_unit_of_measurement', 'tbl_return_order_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
         ->select('tbl_return_order_detail.*','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_material_master.vat as material_vat','tbl_material_master.excise as material_excise','tbl_material_master.material_category_new_id as material_category_id','tbl_material_master.brand as brand_id')
         -> where('tbl_return_order_detail.header_id', '=', $id)
         ->orderBy('tbl_material_master.material_name', 'asc')
         ->get()->all();
        
		    
          // dd($get_data_details);  
		    $reason =ReasonTypeModel::all()->sortByDesc('id');
		    $get_data =DB::table('tbl_return_order_header')		
		    ->select('tbl_return_order_header.*')->where('tbl_return_order_header.id', '=',$id)->get()->first();

        return view('Company_Transaction.return_order_edit',compact('order_data','warehouse','material','login_user','get_data_details','reason','get_data','distributer','warehouse_direct'));
    }
 
    public function view($id){

      $user_id=Session::get('user_id');
      $get_data =DB::table('tbl_return_order_header')  
      ->leftJoin('tbl_customer', 'tbl_return_order_header.customer_id', '=', 'tbl_customer.id')
      ->leftJoin('tbl_warehouse', 'tbl_return_order_header.warehouse_id', '=', 'tbl_warehouse.id')
      ->leftJoin('tbl_customer_type', 'tbl_return_order_header.customer_type', '=', 'tbl_customer_type.id')
      ->leftJoin('tbl_currency_type', 'tbl_return_order_header.currency_id', '=', 'tbl_currency_type.id')
      ->leftJoin('tbl_user', 'tbl_return_order_header.approved_by', '=', 'tbl_user.id')
		->leftJoin('tbl_user as u', 'tbl_return_order_header.cancel_by', '=', 'u.id')
		->leftJoin('tbl_user as us', 'tbl_return_order_header.created_user', '=', 'us.id')
      ->select('tbl_return_order_header.*','tbl_customer.customer_name','tbl_customer.customer_code',
      'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_customer_type.customer_type_name','tbl_customer_type.customer_type_code','tbl_currency_type.currency_notation','tbl_user.first_name','u.first_name as name','us.first_name as f_nam')->where('tbl_return_order_header.id', '=',$id)->get()->first();
     
      if (!is_object($get_data)) {
        return redirect(route('return_order_list'))->with('successMessage', "No Record Found");
          } 
        $distributer = DB::table('tbl_customer')
			 ->where('tbl_customer.id','=',$get_data->distribution_type_id)
			 ->select('tbl_customer.id as cst_id', 'tbl_customer.customer_code','tbl_customer.customer_name')
			  ->get()->first();
       
      $get_data_details =DB::table('tbl_return_order_detail')
        ->leftJoin('tbl_material_master', 'tbl_return_order_detail.material_id', '=', 'tbl_material_master.id')
       ->leftJoin('tbl_unit_of_measurement', 'tbl_return_order_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
       ->leftJoin('tbl_reason_type', 'tbl_return_order_detail.resion_id', '=', 'tbl_reason_type.id')
       ->select('tbl_return_order_detail.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_reason_type.reasion_type as reason_name', 'tbl_unit_of_measurement.unit_notation',)->where('tbl_return_order_detail.header_id', '=', $id)
       ->orderBy('tbl_material_master.material_name', 'asc')
       ->get()->all();
      
     
  
      $login_user = DB::table('tbl_user')
      ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
      ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
      ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
      ->where('tbl_user.id', '=', $user_id)
        ->get()->first();			  
  
      
      $reason =ReasonTypeModel::all()->sortByDesc('id');
        return view('Company_Transaction.return_order_view',compact('get_data','get_data_details','login_user','reason','distributer'));
    }



    public function get_customer($id)
    {
       
       $customer_type =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',3)->where('route_id', '=',null)->where('status', '=', 'active');
	   
 
       ?>
       <option  value="">     </option>
       <?php
       foreach($customer_type as $customer_name)
         {
           ?>
             <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
          <?php		
         }
        
    }


    public function get_warehouse($id)
    {
                
       $warehouse_name =WarehouseModel::all()->sortByDesc('id')->where('distributor', '=', $id)->where('warehouse_type', '=', 1)->where('status', '=', 'active');

       ?>
       <option  value="">     </option>
       <?php
       foreach($warehouse_name as $warehouse)
         {
           ?>
           <option value="<?php echo $warehouse->id ?>"  ><?php echo $warehouse->warehouse_code.' - '.$warehouse->warehouse_name  ?></option>	
            <?php		
         } 
        
       
    }


    public function get_customer_tin($id)
    {
       $customer_tin =CustomerModel::get()->sortByDesc('id')->where('id', '=', $id)->where('status', '=', 'active')->first();
       echo $customer_tin->tin_no;
       
    } 



   public function get_resions($id)
    {
        
       $reason =ReasonTypeModel::all()->sortByDesc('id')->where('return_type', '=', $id);
    
       foreach($reason as $key=>$data)
         {
               
           ?>
           <option   value ="<?php echo $data->id; ?>" ><?php echo $data->reasion_type; ?></option>
           <?php
    
         }
      
    }
    
    

    public function get_material()
    {
      $material = MaterialMasterModel::where('unit_price', '>', 0)
		->where('status', '=', 'active')
		->where('material_types_id', '=', 3)
		->orderBy('material_name', 'asc') // Replace 'asc' with 'desc' for descending order
		->get();  
       ?>
       <option  value="">     </option>
       <?php
       foreach($material as $material_name)
         {
           ?>
           <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
           <?php		
         }
               
        //return response()->json($get_data);
       
    }



    public function get_material_detailsUom1($id,$row)
    {
           $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
           $material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
           t1.alt_uom) WHERE t1.`id`='.$id.'');
           
           $get_material_price=MaterialMasterModel::find($id);
           $alt_unit_price = explode(",",$get_material_price->alt_unit_price);
           
           //dd($alt_unit_price);
           //dd($material_master);
           $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
   
           foreach($material_master as $key=>$data)
             {
   
                ?>
                   <option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
                <?php
    
             }
    }


    public function get_material_price($id,$val)
    {
        
       $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
     
       $alt_uom = explode(",",$material->alt_uom);
      
       $key = array_search($id, $alt_uom);
       
       $alt_unit_price = explode(",",$material->alt_unit_price);

       echo $alt_unit_price[$key];
            
    }

    public function company_get_material_excises($id)
	  {
	 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	

		echo $material_vat->excise;
				
	  }
    
    public function company_get_material_vatss($id)
	  {
 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	
     // dd($material_vat);
		echo $material_vat->vat;
	  }


    public function material_alt_packing_size($id,$val)
    {
   
      $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	

      $alt_uom = explode(",",$material->alt_uom);
     
      $key = array_search($id, $alt_uom);
     
      $alt_alt_packing_size = explode(",",$material->alt_packing_size);

      echo $alt_alt_packing_size[$key];
  
    }



    public function get_list_warehouse($id,$warehouse_url)
    {
      $material =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('distributor', '=', $id)->where('warehouse_type', '=', 1);
      
      ?>
      <option  value="">     </option>
      <?php
      foreach($material as $material_name)
      {
      ?>
      <option <?php if($material_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $material_name->id ?>"  ><?php echo $material_name->warehouse_code.' - '.$material_name->warehouse_name ?></option>	
      <?php		
     }
       
    //return response()->json($get_data);
   
  }

  public function export($id) 
  {
      // dd($id);
      return Excel::download(new ReturnOrderExport($id), 'return_order.xlsx');
  }


	public function pdf($id)
	 {
		  $user_id=Session::get('user_id');
		 $get_data = DB::table('tbl_return_order_header')
            ->leftJoin('tbl_city as city', 'tbl_return_order_header.company_id', '=', 'city.company_id')
            ->leftJoin('tbl_country as country', 'tbl_return_order_header.company_id', '=', 'country.id')
		         ->leftjoin('tbl_customer','tbl_return_order_header.customer_id','=','tbl_customer.id')
		         ->leftjoin('tbl_warehouse','tbl_return_order_header.warehouse_id','=','tbl_warehouse.id')
		         ->leftjoin('tbl_currency_type','tbl_return_order_header.currency_id','=','tbl_currency_type.id')
             ->leftJoin('tbl_company', 'tbl_return_order_header.company_id', '=', 'tbl_company.id')
             ->leftJoin('tbl_user', 'tbl_return_order_header.created_user', '=', 'tbl_user.id') 
             ->leftJoin('tbl_user as app_user', 'tbl_return_order_header.approved_by', '=', 'app_user.id') 
		  
         ->select('tbl_customer.*',
				  'tbl_return_order_header.return_order_number','tbl_return_order_header.created_at','tbl_return_order_header.delevary_date',
				  'tbl_customer.customer_name',
				  'tbl_customer.customer_code','tbl_user.first_name','app_user.first_name as app_name',
				  'tbl_warehouse.warehouse_code','tbl_return_order_header.approved_date',
				  'tbl_warehouse.warehouse_name',
				  'tbl_currency_type.currency_notation',
				  'tbl_return_order_header.total_gross',
          'city.city_name','country.country_name',
				  'tbl_return_order_header.total_discount',
				  'tbl_return_order_header.total_order_value','tbl_return_order_header.total_vat','tbl_return_order_header.net_total_amount',
				  'tbl_return_order_header.remark','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.company_tin_no','tbl_company.contact_no','tbl_company.company_logo'
				  )
				  ->where('tbl_return_order_header.id','=',$id)
				 ->get()->first();
				 
				//  dd($get_data);

			 
			$get_data_details =DB::table('tbl_return_order_detail')

	   ->leftJoin('tbl_material_master', 'tbl_return_order_detail.material_id', '=', 'tbl_material_master.id')
     
	   ->leftJoin('tbl_unit_of_measurement', 'tbl_return_order_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
	   ->leftJoin('tbl_reason_type', 'tbl_return_order_detail.resion_id', '=', 'tbl_reason_type.id')
    
	   ->select('tbl_return_order_detail.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_return_order_detail.quantity','tbl_return_order_detail.unite_price','tbl_return_order_detail.gross_total','tbl_return_order_detail.total','tbl_reason_type.reasion_type','tbl_reason_type.return_type','tbl_return_order_detail.discount',)
	    ->where('tbl_return_order_detail.header_id','=',$id)
	   ->get()
	   ->all();
		
		 $pdf=PDF::loadView('export.pdf.return_order_pdf',compact('get_data','get_data_details'));
		  
		  return $pdf->download('return_order.pdf');
        
	    //return response()->json($get_data);
	 }

   public function approval($id)
   { 
   //dd($id);
    // $current = Carbon::now();
     $current = Carbon::now()->format('Y-m-d H:i:s'); 
   $user_id=Session::get('user_id');
     $login_user = DB::table('tbl_user')
   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
   'tbl_company.menu_id','tbl_user.company_id')
   ->where('tbl_user.id', '=', $user_id)
   ->get()->first();
 
     $get_data = DB::table('tbl_return_order_header')
     ->where('tbl_return_order_header.id', '=', $id)
     ->update([  'approval_status'         => '1',
           'approved_date'  => $current,
           'approved_by'    => $user_id 
         ]); 
    return redirect(route('return_order_list'))->with('successMessage','Return Order Approved Saved Successfully'); 
     } 
     
    
   
  public function cancel_r_orders(Request $request)
   { 
      $current = Carbon::now()->format('Y-m-d H:i:s'); 
      $user_id=Session::get('user_id');	
      DB::table('tbl_return_order_header')
      ->where('id', $request->route_id)
      ->update([
          'approval_status'       		 => '2',
            'cancel_by'    		 => $user_id,
            'cancel_date'  		 => $current,
          'rejected_reason'       => $request->reason_name
          ]);
     return redirect(route('return_order_list'))->with('successMessage','Status 
     Rejected Successfully'); 
   } 


}
