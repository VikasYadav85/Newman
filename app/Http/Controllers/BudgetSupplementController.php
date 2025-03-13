<?php

namespace App\Http\Controllers;

use App\Models\cr;
use Illuminate\Http\Request;
use Session;
use App\Models\BudgetAllocationModel;
use App\Models\ManageCodeModel;
use App\Models\BudgetAllocationDetailModel;
use Yajra\Datatables\Datatables;
use DB;
use Illuminate\Http\Response;
use Carbon\Carbon;

class BudgetSupplementController extends Controller
{
    public function list()
    {   
       return view('Account_Setup.budget_supplement_list'); 
    }  
   public function add()
    {    
        $result = DB::table('tbl_budget_supplement')
		 ->select('tbl_budget_supplement.budget_supplement_code','tbl_budget_supplement.id')->get()->sortByDesc('id')->first();
       
       if($result=='')
        {
               $getcode = ManageCodeModel::where('id', 1)->first();
               $last_code = $getcode->budget_supplement_code;
        }
       else
        {
               $getcode = $result->budget_supplement_code; 
               $last_code = ++$getcode;
        }

         $costcenter =  DB::table('tbl_cost_center')
           ->select('tbl_cost_center.*')
           ->where('status', '=', 'active') 
           ->orderBy('id','desc')
           ->get()->all(); 

         return view('Account_Setup.budget_supplement',compact('costcenter','last_code')); 
    } 
   public function save(Request $request)
    {   
           $current = Carbon::now();
           $user_id=Session::get('user_id');
           $login_user = DB::table('tbl_user')
           ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
           ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
           ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
           'tbl_company.menu_id','tbl_user.company_id')
           ->where('tbl_user.id', '=', $user_id)
           ->get()->first();
           
           
       if($request->updated_id) 
           {  
            $data3 = array( 
                'month'		            => $request->monthss,  
                'cost_center_id' 		=> $request->cost_center_id, 
                'year' 				    => $request->year, 
                'budget_amount' 		=> $request->budget_amount, 
               // 'status' 				=> $request->status, 
                'updated_user'          => $user_id,
                'company_id'			=> $login_user->company_id,						 
                'updated_at'                =>  $current,	 
             );
             //dd($data3);
             DB::table('tbl_budget_supplement')->where('id',$request->updated_id)->update($data3); 
           
             DB::commit();
             return redirect(route('budget_supplement_list'))->with('successMessage','Budget Supplement Updated Successfully'); 
           }
       else
       {
           DB::beginTransaction();
           try{
               $data3 = array(
                   'budget_supplement_code'		 	=> $request->budget_supplement_code, 
                   'month'		                    => $request->monthss,  
                   'cost_center_id' 		        => $request->cost_center_id, 
                   'year' 				            => $request->year, 
                   'budget_amount' 		            => $request->budget_amount, 
                  // 'status' 				        => $request->status, 
                   'created_user'                   => $user_id,
                   'company_id'			            => $login_user->company_id,
                   'created_at'                     =>  $current,	
                 );
                // dd($data3);
             DB::table('tbl_budget_supplement')->insertGetId($data3);
             
             DB::commit();
            return redirect(route('budget_supplement_list'))->with('successMessage','Budget Supplement Save Successfully');
               
   }

   catch (\Exception $exception)
    {
       
       DB::rollback();

       if ($exception->getCode() == 23000)
        {
           return redirect(route('budget_supplement_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
        }
       else
        {
           return redirect(route('budget_supplement_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
        }
       
    }
   catch (\Throwable $exception)
    {
           
        DB::rollback();
        return redirect(route('budget_supplement_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
    }
    }
   } 
     public function edit($id)   
    {
       $get_data = DB::table('tbl_budget_supplement')
       ->leftjoin('tbl_cost_center','tbl_budget_supplement.cost_center_id','=','tbl_cost_center.id')
        ->select(
           'tbl_budget_supplement.*','tbl_cost_center.cost_center_name' ,'tbl_cost_center.cost_center_code'          
           )
       ->where('tbl_budget_supplement.id', '=', $id)
       ->first();
      
         // dd($get_data);   
       return view('Account_Setup.budget_supplement',compact('get_data')); 
   } 

   public function view($id)   
   {
      $get_data = DB::table('tbl_budget_supplement')
      ->leftjoin('tbl_cost_center','tbl_budget_supplement.cost_center_id','=','tbl_cost_center.id')
      ->leftJoin('tbl_user', 'tbl_budget_supplement.approved_by', '=', 'tbl_user.id')
      ->leftJoin('tbl_user as u', 'tbl_budget_supplement.cancel_by', '=', 'u.id')
    
       ->select(
          'tbl_budget_supplement.*','tbl_cost_center.cost_center_name' ,'tbl_cost_center.cost_center_code','tbl_user.first_name','u.first_name as name'          
          )
      ->where('tbl_budget_supplement.id', '=', $id)
      ->first();
     
        // dd($get_data);   
      return view('Account_Setup.budget_supplement_view',compact('get_data')); 
  } 

   

   public function budget_supplement_list_ajax(Request $request)
   {
     
    if ($request->ajax()) {
         
       
        $current_date=date("Y-m-d");	
         
        $get_data = DB::table('tbl_budget_supplement')
        ->leftjoin('tbl_cost_center','tbl_budget_supplement.cost_center_id','=','tbl_cost_center.id')
         ->select(
            'tbl_budget_supplement.*','tbl_cost_center.cost_center_name' ,'tbl_cost_center.cost_center_code'          
            )
            ->orderBy('id', 'DESC');

           
           $get_filtered_data=$get_data->get()->all();
           
           $warehouse_stock=array();
             foreach($get_filtered_data as $key=>$get_filter){
             $warehouse_stock[$key]['cost_center_name']=$get_filter->cost_center_code .' - '.$get_filter->cost_center_name;
             $warehouse_stock[$key]['month'] = date('F',strtotime($get_filter->month));
             $warehouse_stock[$key]['year'] = date('Y',strtotime($get_filter->year));
             $warehouse_stock[$key]['budget_supplement_code']=$get_filter->budget_supplement_code;
             $warehouse_stock[$key]['budget_amount']=number_format($get_filter->budget_amount,2);         
             $warehouse_stock[$key]['status']=ucfirst($get_filter->status); 
             $warehouse_stock[$key]['id'] = $get_filter->id ; 
            }
         
          return Datatables::of($warehouse_stock)
          ->addColumn('action', function ($warehouse_stock) {
              $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> ';
              if($warehouse_stock['status']=='Pending')
               { 
                $edit_button .= '<a class="dropdown-item" href="budget_supplement/' .$warehouse_stock['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a> <a class="dropdown-item" href="budget_supplement_view/' .$warehouse_stock['id']. '"><i class="fas fa-eye" aria-hidden="true"> View </i> </a>';
               }else { 
                $edit_button .= ' <a class="dropdown-item" href="budget_supplement_view/' .$warehouse_stock['id']. '"><i class="fas fa-eye" aria-hidden="true"> View </i> </a>';
               }
             
              return $edit_button;
          })
          ->rawColumns(['action'])
          ->make(true);
   }
  
}
    public function suppliment_approval($id){
        $current = Carbon::now();
        $user_id=Session::get('user_id');
        $login_user = DB::table('tbl_user')
         ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
         ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
         ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
         'tbl_company.menu_id','tbl_user.company_id')
         ->where('tbl_user.id', '=', $user_id)
         ->get()->first();

         
                DB::beginTransaction();
                try{
           
                    $get_data = DB::table('tbl_budget_supplement')
                    ->where('tbl_budget_supplement.id', '=', $id)
                    ->update([  'status'         => 'Approved',
                                'approved_date'  => $current,
                                'approved_by'    => $user_id 
                            ]);  
           
                            $current_show = Carbon::now(); 
           
                            $check_budget = DB::table('tbl_budget_supplement')
                            ->select('tbl_budget_supplement.*','tbl_budget_supplement.budget_amount','tbl_budget_supplement.cost_center_id')
                            ->where('tbl_budget_supplement.id', '=', $id)->first();
                             
                            $monthName = strtolower($check_budget->month);
                            $check_start_end_date = DB::table('tbl_budget_allocation')
                                ->select('tbl_budget_allocation.*', 'tbl_budget_allocation.financial_year_id', 'tbl_financial_year.start_date', 'tbl_financial_year.end_date','tbl_budget_allocation.status')
                                ->leftJoin('tbl_financial_year', 'tbl_budget_allocation.financial_year_id', '=', 'tbl_financial_year.id')
                                ->where('tbl_budget_allocation.cost_center_id', '=', $check_budget->cost_center_id) 
                                ->where(DB::raw('YEAR(tbl_financial_year.start_date)'), '=', $check_budget->year)
                                ->first();  
                               // dd($check_budget,$check_start_end_date); //strtolower 
                              // dd($check_start_end_date);
                                $current_date = Carbon::now();
                            if ($check_start_end_date !== null) { 
                                if ($check_start_end_date->status == 'active'){
                                   
                                    $updated_details = DB::table('tbl_budget_allocation_detail')
                                    ->select('tbl_budget_allocation_detail.'. $monthName , $monthName)
                                    ->where('tbl_budget_allocation_detail.header_id', '=', $check_start_end_date->id)
                                    ->first();
                                   
                                   // tbl_budget_allocation start
                                   $total_budget_header = 0;
                                  $total_budget_header = ($check_start_end_date->budget_amount) + ( $check_budget->budget_amount);

                                    $data9=array( 							 
                                        'budget_amount'                    =>  $total_budget_header, 						 
                                       );
                                      //  dd($data9);
                                  DB::table('tbl_budget_allocation')->where('id',$check_start_end_date->id)->update($data9);
                                  $total_budget_month = 0;
                                  $total_budget_month = ($updated_details->$monthName) + ( $check_budget->budget_amount);
                                  $data8=array( 							 
                                    $monthName                    =>  $total_budget_month,
                                   									 
                                   );
                                   // dd($data8);
                              DB::table('tbl_budget_allocation_detail')->where('header_id',$check_start_end_date->id)->update($data8);
                             

                              //tbl_budget_allocation_detail end

                                    $check_budget_order = DB::table('tbl_budget_check_purchase_order')
                                    ->select('tbl_budget_check_purchase_order.*')
                                    ->where('tbl_budget_check_purchase_order.cost_center_id', '=', $check_budget->cost_center_id)
                                    ->where('tbl_budget_check_purchase_order.month', '=', $monthName)
                                    ->where('tbl_budget_check_purchase_order.year', '=', $check_budget->year)
                                    ->first();
                                    if ($check_budget_order !== null) { 
                                             //dd($check_budget_order->available_budget, $check_budget->total_invoice_value);
                                            $avilable_budget =($check_budget_order->available_budget) + ($check_budget->budget_amount);
                                            $total_budget =($check_budget_order->total_budget) + ($check_budget->budget_amount);
                                            $data3=array( 							 
                                             'available_budget'         =>  $avilable_budget,
                                             'total_budget'             => $total_budget,                                               									 
                                               );
                                               // dd($data3);
                                          DB::table('tbl_budget_check_purchase_order')->where('id',$check_budget_order->id)->update($data3);
                                          DB::commit();
                                          return redirect(route('budget_supplement_list'))->with('successMessage','Budget Supplement Approved Successfully');
                                         
                                    }	
                                    DB::commit();
                                    return redirect(route('budget_supplement_list'))->with('successMessage','Budget Supplement Approved Successfully');
                                    
           
                            } else {
                                //inactive
                                DB::rollback(); 
                                return redirect(route('budget_supplement_list'))->with('alertMessage','Status not active please activate then aprroved budget supplement.');					 
                            } 	
           
           
                            } else {
                                DB::rollback(); 
                                return redirect(route('budget_supplement_list'))->with('alertMessage','The budget has not been created');						 
                            } 	
                            
                        }catch (\Exception $exception) {
                                 DB::rollback(); 
                                 return redirect(route('budget_supplement_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");		
           
                        }catch (\Throwable $exception) {
                            DB::rollback();
                           return redirect(route('budget_supplement_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.", $this->unauthorized); 
                        }

        }

   

                public function suppliment_cancel(Request $request)
                      { 
                            $current = Carbon::now()->format('Y-m-d H:i:s'); 
                            $user_id=Session::get('user_id');
                            $get_data = DB::table('tbl_budget_supplement')
                            ->where('tbl_budget_supplement.id', '=', $request->route_id)
                            ->update([  'status'       		 => 'Rejected',
                                        'cancel_by'    		 => $user_id,
                                        'cancel_date'  		 => $current,
                                        'reject_reson'       => $request->reason_name
                                    ]);  
                    return redirect(route('budget_supplement_list'))->with('successMessage','Status 
                    Rejected Successfully');
                    
                    }

}
