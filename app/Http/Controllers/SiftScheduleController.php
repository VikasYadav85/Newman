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
use App\Models\ShiftScheduleModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\LoginDetailsModels;
use Session;
use Illuminate\Http\Response;

class SiftScheduleController extends Controller
{
    
    public function list(Request $request){
	 
        $role=login_role_info();
          
        return view('Hr_payroll.shift_schedule_list');
    }


	  public function shift_schedule_list_ajax(Request $request)
    {

     if ($request->ajax()) {
        $role = login_role_info();

        $current_date = date("Y-m-d");
        $query = ShiftScheduleModel::query();
        
        if (count($request->all()) < 1) {
            $query->whereBetween(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), [$current_date, $current_date]);
        }
        
        if ($request->fromdate != '') {
            $query->whereBetween(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), [$request->fromdate, $request->todate]);
        }
        
        $get_data = $query->get();
        
 
		 
      $array_data=array();
      foreach($get_data as $key=>$row){
 
          // $array_data[$key]['shift_code']      	= $row->shift_code;
          $array_data[$key]['shift_name']      	= $row->shift_name;
          $array_data[$key]['valid_from']    		= date("d-m-Y",strtotime($row->valid_from));
          $array_data[$key]['valid_to']    		  = date("d-m-Y",strtotime($row->valid_to));
          $array_data[$key]['status'] 	 				= $row->status;
          $array_data[$key]['id']         			= $row->id;
      } 

      return Datatables::of($array_data)
      ->addColumn('action', function ($array_data) {
      $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
       
       <a class="dropdown-item" href="shift_schedule_view/'.$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>  
       <a class="dropdown-item" href="shift_schedule_edit/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> ';
				  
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
        
        $user_id=Session::get('user_id');	  
        $result = ShiftScheduleModel::get()->sortByDesc('id')->first();
          
        if($result=='')
          {
            $getcode = ManageCodeModel::where('id', 1)->first();
            $last_code = $getcode->shift_code;
          }
        else
          {
            $getcode = $result->shift_code; 
            $last_code = ++$getcode;
          }
       			   
			  $login_user = DB::table('tbl_user')
          ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
          ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
          ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
          ->where('tbl_user.id', '=', $user_id)
          ->get()->first();
			  
        return view('Hr_payroll.shift_schedule',compact('last_code'));
    }
 
    public function save(Request $request){

			     $current = Carbon::now();
           
           if($request->updated_id) 
		       {
               DB::beginTransaction();
           try {
             
                  $shiftSchedule =array(
                      'shift_code'    => $request->shift_code,
                      'shift_name'    => $request->shift_name,
                      'description'   => $request->shift_description,
                      'valid_from'    => $request->valid_from,
                      'valid_to'      => $request->valid_to,
                      'status'        => $request->status,
                      'updated_at'    => $current,
                    'updated_user'    => Session::get('user_id'),
                    'company_id'      => Session::get('company_id')


                  );
                
                  $header= DB::table('tbl_shift_schedule')->where('id',$request->updated_id)->update($shiftSchedule);
            
                  $detaildfd= DB::table('tbl_shift_schedule_day')
                      ->where('shift_id', $request->updated_id)
                      ->get()->first();
                    if($detaildfd!='')   
                      {
                        $detaildfd= DB::table('tbl_shift_schedule_day')
                          ->where('shift_id', $request->updated_id)
                          ->delete();   
                      }

                  foreach($request['days'] as $key=>$days)
                  {
                        $data=array(
                              'shift_id'     => $request->updated_id,
                              'days'         => $request->days[$key],
                              'start_times'  => $request->start_times[$key],
                              'end_times'    => $request->end_times[$key],
                              'active'       => $request->active1[$key],
                              'updated_at'   => $current,
                              

                        );
                      DB::table('tbl_shift_schedule_day')->where('header_id', $request->updated_id)->insert($data);

                  }
 
            DB::commit();
 
            return ajax_response(true, [],'','Shift schedule updated successfully', $this->success);
         } catch (\Exception $e) {
            DB::rollBack();
				    return ajax_response(false, [],'', 'Oops!!! Something went wrong, please try again: ', $this->unauthorized);

         }

        }else{
          DB::beginTransaction();
          try {
            
             $shiftSchedule =array(
                 'shift_code'    => $request->shift_code,
                 'shift_name'    => $request->shift_name,
                 'description'   => $request->shift_description,
                 'valid_from'    => $request->valid_from,
                 'valid_to'      => $request->valid_to,
                 'status'        => $request->status,
                 'created_at'    => $current, 
                 'created_user'    => Session::get('user_id'),
                 'company_id'      => Session::get('company_id')
             );
           
              $header= DB::table('tbl_shift_schedule')->insertGetId($shiftSchedule);
           
           foreach($request['days'] as $key=>$days)
            {
                  $data=array(
                        'shift_id'     => $header,
                        'days'         => $request->days[$key],
                        'start_times'  => $request->start_times[$key],
                        'end_times'    => $request->end_times[$key],
                        'active'       => $request->active1[$key],
                        'created_at'   => $current,

                  );
                DB::table('tbl_shift_schedule_day')->insert($data);

            }

           DB::commit();

           return ajax_response(true, [],'','Shift schedule saved successfully', $this->success);
        } catch (\Exception $e) {
           DB::rollBack();
           return ajax_response(false, [],'', 'Oops!!! Something went wrong, please try again: ', $this->unauthorized);

        }
        }

    }
 
    public function edit($id){

      $user_id=Session::get('user_id');


		  $shift =ShiftScheduleModel::where('id',$id)->get()->first();
      
       if (!is_object($shift))
        {
             return redirect(route('shift_schedule_list'))->with('successMessage', "No Record Found");
        } 

        $shift_details =DB::table('tbl_shift_schedule_day')
           ->where('tbl_shift_schedule_day.shift_id',$id)
           ->get();
            
           $login_user = DB::table('tbl_user')
						->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
						->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
						->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
						->where('tbl_user.id', '=', $user_id)
						->get()->first();		   
   
         
        return view('Hr_payroll.shift_schedule_edit',compact('shift','shift_details'));
    }
 
    public function view($id){

      $user_id=Session::get('user_id');


		  $shift =ShiftScheduleModel::where('id',$id)->get()->first();
      
       if (!is_object($shift))
        {
             return redirect(route('shift_schedule_list'))->with('successMessage', "No Record Found");
        } 

        $shift_details =DB::table('tbl_shift_schedule_day')
           ->where('tbl_shift_schedule_day.shift_id',$id)
           ->get();
            
           $login_user = DB::table('tbl_user')
						->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
						->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
						->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
						->where('tbl_user.id', '=', $user_id)
						->get()->first();	

        return view('Hr_payroll.shift_schedule_view',compact('shift','shift_details'));
    }
    
}
