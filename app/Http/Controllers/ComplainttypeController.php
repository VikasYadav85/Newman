<?php
namespace App\Http\Controllers;
use App\Models\Complainttype;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;


class ComplainttypeController extends Controller
{
    public function list()
    {		
		 
         
		 		
		return view('Parameters_Configuration.complaint_type.complaint_type_list' );
    }
   public function add()
    { 
		$result =Complainttype::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->comaplaint_type_code;
		  }
	    else
		  {
		    $getcode = $result->code; 
		    $last_code = ++$getcode;
		  } 
			return view('Parameters_Configuration.complaint_type.complaint_type',compact('last_code'));
	 }
	 
	
    public function edit($id)
	 {
        
		$get_data=Complainttype::find($id);

		if (!is_object($get_data)) {
			return redirect(route('region_list'))->with('successMessage', "No Record Found");
			  } 

		 $last_code = $get_data->code;	
        
		return view('Parameters_Configuration.complaint_type.complaint_type',compact('get_data','last_code'));
	 }
	
	public function save(Request $request)
	 {		
		 $data=new Complainttype;			
		 if($request->updated_id) 
		   {			
				$data = Complainttype::find($request->updated_id);			
				$data->code   = $request->code;
				$data->name   = $request->name;
				// $data->updated_user  = Session::get('user_id');
				// $data->company_id    = Session::get('company_id');
				$data->status        = $request->status;
				$data->save();
				return redirect(route('complaint-type'))->with('successMessage','Compalaint Type Updated Successfully');
		    } 
		
		  else 
		    {
				DB::beginTransaction();
				try{

			    $data->code   = $request->code;
				$data->name   = $request->name;
				// $data->created_user  = Session::get('user_id');
				// $data->company_id    = Session::get('company_id');
				$data->status        = $request->status;
				$data->save();

				DB::commit();
				return redirect(route('complaint-type'))->with('successMessage','Compalaint Type Added Successfully');
            
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('complaint-type'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('complaint-type'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('complaint-type'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			}	 
      }
	  
	  public function compalint_list_ajax()
	  { 
	    	 
	      $query = DB::table('complainttypes')
			->select('complainttypes.*');
			$get_filtered_datas = $query->orderBy('complainttypes.id', 'DESC')->get();

 
		 
			$stock_requests = [];
			foreach ($get_filtered_datas as $key => $get_filters) {
				$stock_requests[$key]['code'] = $get_filters->code;
				$stock_requests[$key]['name'] = ucfirst($get_filters->name); 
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
							<a class="dropdown-item" href="compalint_edit/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
	 
	 
						</ul>
					</div>';
	
	 
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
			
   }
}
