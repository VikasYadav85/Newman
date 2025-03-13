<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\Models\CurrencyTypeModel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;

class CurrencyConversionController extends Controller
{
     public function list(){

      $user_id=Session::get('user_id');
      $base_currency = DB::table('tbl_user')
      ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
      ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
      ->select('tbl_currency_type.currency_notation','tbl_currency_type.id','tbl_currency_type.currency_name')
      ->where('tbl_user.id', '=', $user_id)
      ->first();
        
        return view('Account_Setup.currency_conversion_list',compact('base_currency'));
     }

     public function currency_list_ajaxss(Request $request)
    {
		$role = login_role_info();
		 
	if($request->ajax()) {
	 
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
		  
		  //  if($request->currency_id!='')
		  // {
			// $where .= "AND riheader.currency_id = '".$request->currency_id."'";
		  // }
		   
		$get_data = DB::select("SELECT riheader.*,currency.currency_code,currency.currency_name
			FROM tbl_currency_conversion_detail as riheader 
		   LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
			WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC "); 
			$array_data=array();
			foreach($get_data as $key=>$row){
 
				$array_data[$key]['currency_code']      	         = $row->currency_code.' - '.ucfirst($row->currency_name);;
				$array_data[$key]['notation']    			         = ($row->notation);
				$array_data[$key]['existing_rate']  					= $row->existing_rate;
				$array_data[$key]['revised_rate_base']  				= $row->revised_rate_base;
				$array_data[$key]['revised_rate_specific'] 	 	   = $row->revised_rate_specific;
        $array_data[$key]['id']         				= $row->id;
			} 
        // dd($array_data);  
			return Datatables::of($array_data)
			->addColumn('action', function ($array_data) {
			$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
			<i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
			 <a class="dropdown-item" href="sales_order_edit/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>';
				  '</ul>  </div>'; 

			return $edit_button;
			 
			})
			->rawColumns(['action'])
			->make(true);

			}	
  
    }

     public function add(){
         $user_id=Session::get('user_id');
         $base_currency = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_currency_type.currency_notation','tbl_currency_type.id','tbl_currency_type.currency_name')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

       $currency=CurrencyTypeModel::where('status','=','active')->get();
       $details=DB::table('tbl_currency_conversion_detail')->select('tbl_currency_conversion_detail.*')->get();
      
        return view('Account_Setup.currency_conversion',compact('base_currency','currency','details'));
     }

     public function notation($id){
       
         $currency=CurrencyTypeModel::select('currency_notation')->where('status','=','active')->where('id',$id)->first();

         return $currency;
     }

     public function get_currency()
      {
       
      $currency=CurrencyTypeModel::where('status','=','active')->get();
    
      ?>
		<option value=""> </option>
		<?php
				foreach($currency as $currency_name)
				{
					?>
	     	<option value="<?php echo $currency_name->id ?>">
			<?php echo $currency_name->currency_code.' - '.$currency_name->currency_name ?></option>
		<?php		
		  }
 
    }

    public function save(Request $request)
     {
  
      DB::beginTransaction();
      try{ 
        $user_id=Session::get('user_id');
          $current = Carbon::now();
             $data=array(
                 'base_currency_id'  =>  $request->base_currency,
                 'change_date'       =>  $request->change_date,
                 'effective_date'    =>  $request->effective_date,
                 'created_at'        =>  $current,
                 'created_user'      =>  $user_id,
					       'company_id'        =>  $user_id,
             );  

            $header_id =DB::table('tbl_currency_conversion_header')->insertGetId($data);
  
            $detaildfd= DB::table('tbl_currency_conversion_detail')
					     ->get()->first();
              if($detaildfd!='')   
              {
                  $detaildfd= DB::table('tbl_currency_conversion_detail')
                     ->delete();   
                
              }

              $get_material= DB::table('tbl_currency_conversion_detail_history')
                ->select('counter','header_id')
                ->orderby('id','desc')
                ->first();

            foreach($request['currency_name'] as $key => $n)
				     {
              //  dd($request->revised_base[$key]);
              if($request->revised_base[$key]==null){
                 
                  $based=$request->revised_base_names[$key];
              }else{
                
                   $based=$request->revised_base[$key];
              }
              if($request->revised_base_specific_name[$key]==null){
                
                $specific=$request->revised_specific_names[$key];
              }else{
                
                $specific=$request->revised_base_specific_name[$key];
              } 
               
                $data2=array
                (
                  'currency_id'            => $request->currency_name[$key],
                  'header_id'              =>$header_id,
                  'notation'               => $request->notation[$key],
                  'existing_rate'          => $request->currect_rate1[$key],
                  'revised_rate_base'      => $based,
                  'revised_rate_specific'  => $specific,
                  'created_at'    => $current,
                );
              DB::table('tbl_currency_conversion_detail')->insert($data2);

              if($get_material==''){
                    $history=array
                    (
                      'currency_id'            => $request->currency_name[$key],
                      'header_id'              =>$header_id,
                      'notation'               => $request->notation[$key],
                      'existing_rate'          => $request->currect_rate1[$key],
                      'revised_rate_base'      => $based,
                      'revised_rate_specific'  => $specific,
                      'created_at'             => $current,
                      'counter'                => 1,
                    );
                
                    DB::table('tbl_currency_conversion_detail_history')->insert($history);
                 }else{
                     $i=$get_material->counter+1;
                    $history=array
                    (
                      'currency_id'            => $request->currency_name[$key],
                      'header_id'              =>$header_id,
                      'notation'               => $request->notation[$key],
                      'existing_rate'          => $request->currect_rate1[$key],
                      'revised_rate_base'      => $based,
                      'revised_rate_specific'  => $specific,
                      'created_at'             => $current,
                      'counter'                => $i,
                    );
                    
                   DB::table('tbl_currency_conversion_detail_history')->insert($history);
                  }

            }

            DB::commit();
            return redirect(route('currency_conversion_list'))->with('successMessage', 'Currency Conversion Saved Successfully');
         
           }catch (\Exception $exception) {
             DB::rollback();
           
             return redirect(route('currency_conversion_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);
         
             }catch (\Throwable $exception) {
             DB::rollback();   
             return redirect(route('currency_conversion_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");
             }

           return redirect(route('currency_conversion_list'))->with('successMessage', 'Currency Conversion Saved Successfully');
     }
}
