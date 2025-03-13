<?php
namespace App\Http\Controllers;
use App\Models\TaxSetup;
use App\Models\TaxSetup_details;
use Illuminate\Http\Request;
use App\Models\ManageCodeModel;
use App\Models\CustomerModel;
use App\Models\UserModel;
use App\Models\LoginDetailsModels;
use App\Models\HolydayCalendar;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class HolidayCalendarController extends Controller
{
    public function list(Request $request)
	  { 
		  $role=login_role_info();

     $HolydayCalendar=HolydayCalendar::get();

		  return view('Hr_payroll.holiday_calendar_list',compact('HolydayCalendar'));
	  }
	  // public function holiday_calendar_list_ajax(Request $request)
    // { 

		// ini_set('memory_limit',-1);
		// if ($request->ajax()) {
       
		// 	$role = login_role_info();
		// 	$currentDate = now()->toDateString();
       
    //       $query = DB::table('tbl_holyday_calendars');
        
    //       if ($request->HolydayCalendar)
    //         {
    //             $query->where('tbl_holyday_calendars.calendar_year', $request->HolydayCalendar);
    //         }
      
    //       $getData = $query->get();
        
			  
		// 	$stockRequests=array();
  
		// 	foreach ($getData as $key => $getFilters) 
		// 	 {
		// 		$stockRequests[$key]['calendar_code'] = ucfirst($getFilters->calendar_code);
		// 		$stockRequests[$key]['calendar_year'] = $getFilters->calendar_year;
		// 		$stockRequests[$key]['status'] = ucfirst($getFilters->status);
		// 		$stockRequests[$key]['id'] = $getFilters->id;
		// 	 }
		// 		return Datatables::of($stockRequests)

		// 		->addColumn('action', function ($stockRequests) {
					// Your action column logic here
					// $edit_button =   '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
					// <a class="dropdown-item" href="holiday_calendar_view/' .$stockRequests['id'].  '">
					// <i class="fas fa-eye" aria-hidden="true"> View</i> </a><a class="dropdown-item" href="holiday_calendar_edit/' .$stockRequests['id'].  '">
					// <i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>
					// ';
   
		// 			return $edit_button;
		// 		})
		// 		->rawColumns(['action'])
		// 		->make(true);
			
	  //  }
	
    // }

    public function get_holiday_details($holyday_year)
     {

         $currentDate = now()->toDateString();
       
         $query = DB::table('tbl_holyday_calendars')->select('tbl_holyday_calendars.id','tbl_holyday_calendars_details.holiday_code','tbl_holyday_calendars_details.holiday_name','tbl_holyday_calendars_details.holiday_day','tbl_holyday_calendars_details.holiday_status','tbl_holyday_calendars_details.id as details_id')
              ->leftjoin('tbl_holyday_calendars_details','tbl_holyday_calendars.id','=','tbl_holyday_calendars_details.header_id');
       
         if ($holyday_year)
           {
               $query->where('tbl_holyday_calendars.calendar_year', $holyday_year);
           }
         
         $getData = $query->orderBy('tbl_holyday_calendars_details.id', 'desc')->get();
         $html="";
         foreach ($getData as $key => $getFilters)
           {
               $html .="<tr>
                      <td>".ucfirst($getFilters->holiday_code)."</td>
                      <td>".ucfirst($getFilters->holiday_name)."</td>
                      <td>".ucfirst($getFilters->holiday_day)."</td>
                      <td>".ucfirst($getFilters->holiday_status)."</td>
                      <td><div class='dropdown'>
                       <button type='button' aria-haspopup='true' aria-expanded='false' data-toggle='dropdown' class='mb-2 mr-2 btn btn-outline-primary '><i class='fas fa-ellipsis-v'></i></button>
                       <ul class='dropdown-menu ' style='min-width: 0px;' aria-labelledby='dropdownMenuButton1'>
                      <a class='dropdown-item' href='holiday_calendar_view/" .$getFilters->id."'>
                      <i class='fas fa-eye' aria-hidden='true'> View</i> </a>
                      <a class='dropdown-item' href='holiday_calendar_edit/".$getFilters->id."'>
                      <i class='fas fa-edit' aria-hidden='true'> Edit</i> </a></div>
                      '</td>
                      </tr>";
           }

           return response($html); 
   
     }
    public function add()
	 { 
        
		  $role=login_role_info();

          $user_id=Session::get('user_id');	  
          $result = HolydayCalendar::get()->sortByDesc('id')->first();
            
          if($result=='')
           {
              $getcode = ManageCodeModel::where('id', 1)->first();
              $last_code = $getcode->calendar_code;
           }
          else
           {
              $getcode = $result->calendar_code; 
              $last_code = ++$getcode;
           }

          $result1 = DB::table('tbl_holyday_calendars_details')->orderBy('id', 'desc')->first();

if ($result1 == null) {
    // If no records are found, use the default code from ManageCodeModel
    $getcode1 = ManageCodeModel::where('id', 1)->first();
    $last_code1 = $getcode1->holyday_code;
} else {
    // If records are found, increment the last code
    $getcode1 = $result1->holiday_code;
    $last_code1 = ++$getcode1;
}
// dd($getcode1,$getcode);
// Now, $last_code1 contains the correct value
        


           
              $login_user = DB::table('tbl_user')
                ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
                ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
                ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
                ->where('tbl_user.id', '=', $user_id)
                ->get()->first();
		  
    	  return view('Hr_payroll.holiday_calendar',compact('last_code','last_code1'));
	 }
    
    
    public function save(Request $request)
    {
		  $current = Carbon::now();
         if($request->updated_id)
          {

            DB::beginTransaction();
            try {
                   $data = HolydayCalendar::where('id', $request->updated_id)->first();

                    if ($data) {
                        $data->calendar_code = $request->input('calendar_code');
                        $data->calendar_year = $request->input('calendar_year');
                        $data->status        = $request->input('status');
                        $data->updated_user  = Session::get('user_id');
                        $data->company_id  =  Session::get('company_id');
                        $data->save();
 
                    }
                   
                  $holiday_code    = explode(',',$request->input('holiday_code'));
                  $holiday_name    = explode(',',$request->input('holiday_name'));
                  $holiday_day     = explode(',',$request->input('holiday_day'));
                  $holiday_status  = explode(',',$request->input('holiday_status'));
                  
                  $details=DB::table('tbl_holyday_calendars_details')->where('header_id',$request->updated_id)->delete();

                  foreach ($holiday_code as $key => $details) {   
                      $data=array(
                          'header_id'       => $request->updated_id,
                          'holiday_code'    => $holiday_code[$key],
                          'holiday_name'    => $holiday_name[$key],  
                          'holiday_day'     => $holiday_day[$key],
                          'holiday_status'  => $holiday_status[$key],
                          'updated_at'      => $current,
  
                       );
                       DB::table('tbl_holyday_calendars_details')->insert($data);
                  }
              
             
                  DB::commit();
  
                  return ajax_response(true, [],'','Holiday Calendar Updated successfully', $this->success);
               } catch (\Exception $e) {
                   
                  DB::rollBack();
                  return ajax_response(false, [],'', 'Oops!!! Something went wrong, please try again: ', $this->unauthorized);
       
               }

          }
        else
         {
          DB::beginTransaction();
		  try {
                $data = new HolydayCalendar();
                $data->calendar_code = $request->input('calendar_code');
                $data->calendar_year = $request->input('calendar_year');
                $data->status        = $request->input('status');
                $data->created_user  = Session::get('user_id');
                $data->company_id  =  Session::get('company_id');

                $data->save();

                $header_id = $data->id;
                 
                $holiday_code    = explode(',',$request->input('holiday_code'));
                $holiday_name    = explode(',',$request->input('holiday_name'));
                $holiday_day     = explode(',',$request->input('holiday_day'));
                $holiday_status  = explode(',',$request->input('holiday_status'));
                
                foreach ($holiday_code as $key => $details) {   
                    $data=array(
                        'header_id'       => $header_id,
                        'holiday_code'    => $holiday_code[$key],
                        'holiday_name'    => $holiday_name[$key],  
                        'holiday_day'     => $holiday_day[$key],
                        'holiday_status'  => $holiday_status[$key],
                        'created_at'      => $current,

                     );
                     DB::table('tbl_holyday_calendars_details')->insert($data);
                }
            
		   
                DB::commit();

                return ajax_response(true, [],'','Holiday Calendar saved successfully', $this->success);
             } catch (\Exception $e) {
                 
                DB::rollBack();
                return ajax_response(false, [],'', 'Oops!!! Something went wrong, please try again: ', $this->unauthorized);
     
             }
            }
         
    }
 
    public function view($id)
    {
      
        $role=login_role_info();

        $user_id=Session::get('user_id');	  
        $result = HolydayCalendar::get()->sortByDesc('id')->where('id',$id)->first();
                  
        $details = DB::table('tbl_holyday_calendars_details')
                ->where('tbl_holyday_calendars_details.header_id',$id)->get();

        $login_user = DB::table('tbl_user')
          ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
          ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
          ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
          ->where('tbl_user.id', '=', $user_id)
          ->get()->first();


        return view('Hr_payroll.holiday_calendar_view',compact('result','details'));
    }
 
    public function edit($id)
    {
        $role=login_role_info();

          $user_id=Session::get('user_id');	  
          $result = HolydayCalendar::get()->sortByDesc('id')->where('id',$id)->first();
                    
          $details = DB::table('tbl_holyday_calendars_details')
                  ->where('tbl_holyday_calendars_details.header_id',$id)->get();

          $login_user = DB::table('tbl_user')
            ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
            ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
            ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
            ->where('tbl_user.id', '=', $user_id)
            ->get()->first();

        return view('Hr_payroll.holiday_calendar_edit',compact('result','details'));
    }
  
    public function getLastCode()
    {
      $getlastcode = DB::table('tbl_holyday_calendars_details')->select('holiday_code')
      ->orderBy('id', 'DESC')
    ->first();

return response()->json(['data' => $getlastcode]);
    }
}
