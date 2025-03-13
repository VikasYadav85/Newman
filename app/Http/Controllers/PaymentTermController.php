<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ManageCodeModel;
use App\Models\PaymentTermModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class PaymentTermController extends Controller
 {
   public function add()
    {
	  $result =PaymentTermModel::get()->sortByDesc('id')->first();
	  if($result=='')
        {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->payment_code;
		}
	  else
	    {
		    $getcode = $result->payment_code; 
		    $last_code = ++$getcode;
	    }
		    return view('Parameters_Configuration.payment_term',compact('last_code'));
	 }
	public function edit($id)
	 {
		$get_data=PaymentTermModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('payment_term_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->payment_code;

		return view('Parameters_Configuration.payment_term',compact('get_data','last_code'));
	 }
	
	public function list()
	 {
		$get_data =PaymentTermModel::all()->sortByDesc('id');

		return view('Parameters_Configuration.payment_term_list',compact('get_data'));
	 }
    public function save(Request $request)
	 {
    
		$data=new PaymentTermModel;
			
		if($request->updated_id)
		  {
					
				$data = PaymentTermModel::find($request->updated_id);
				$data->payment_code   = $request->payment_code;
				$data->payment_term   = $request->payment_term;
				$data->condition      = $request->condition;
                $data->updated_user   = Session::get('user_id');
				$data->status         = $request->status;
				$data->save();
				return redirect(route('payment_term_list'))->with('successMessage','Payment Term Updated Successfully');
					
		  } 
		else
		  {
            DB::beginTransaction();
		    try{
					$data->payment_code  = $request->payment_code;
					$data->payment_term  = $request->payment_term;
					$data->condition     = $request->condition;
					$data->created_user  = Session::get('user_id');
					$data->status        = $request->status;
					$data->save();
			
				DB::commit();
				return redirect(route('payment_term_list'))->with('successMessage','Payment Term Added Successfully');
           
			 }

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('payment_term_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('payment_term_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('payment_term_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		 }                  
      }
	  public function list_ajax()
	  {
		
          $get_data = DB::table('tbl_payment_term')
            ->select('tbl_payment_term.*');   
						 
						$get_filtered_datas = $get_data->orderBy('tbl_payment_term.id', 'DESC')->get();
						 
					$stock_requests = [];
					foreach ($get_filtered_datas as $key => $get_filters) {
						$stock_requests[$key]['payment_code'] = $get_filters->payment_code;
						$stock_requests[$key]['payment_term'] = $get_filters->payment_term;
						$stock_requests[$key]['condition_type'] = ucfirst($get_filters->condition); // Assuming  
					 
						$stock_requests[$key]['status'] = ucfirst($get_filters->status);
						$stock_requests[$key]['id'] = $get_filters->id;
					}
					
					return Datatables::of($stock_requests)
						->addColumn('action', function ($stock_requests) {
							$edit_button = '<div class="dropdown">
								<button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
									<i class="fas fa-ellipsis-v"></i>
								</button>
								<ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
									<a class="dropdown-item" href="payment_term/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
				 
				 
								</ul>
							</div>';
				 
				 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
					
				 
					
      }
	 
 }
