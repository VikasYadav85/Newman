<?php
namespace App\Http\Controllers; 
use App\Models\RouteModel;
use App\Models\WarehouseModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use Session;

use Illuminate\Http\Response;
class ComplaintManagementController extends Controller
{
    /**    
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */  
    public function complaint_management_list()
    {
        return view('Route_Transaction.complaint_management_list');
    }


    
	public function complaint_management_list_ajax(Request $request)
	{ 
		ini_set('memory_limit', -1);
		if ($request->ajax()) {
			$currentDate = now()->toDateString(); 
			$query = DB::table('tbl_complaint_management_api')
				->leftJoin('tbl_brand_type', 'tbl_complaint_management_api.brand', '=', 'tbl_brand_type.id')
				 ->leftJoin('tbl_material_master', 'tbl_complaint_management_api.item', '=', 'tbl_material_master.id')
				 ->leftJoin('complainttypes', 'tbl_complaint_management_api.complaint_type', '=', 'complainttypes.id')
				->select('tbl_complaint_management_api.*', 'tbl_brand_type.brand_name','tbl_material_master.material_name','complainttypes.code','complainttypes.name')
				->orderBy('tbl_complaint_management_api.id', 'desc');
			if (empty($request->all())) {
				$query->whereDate('tbl_complaint_management_api.created_at', '>=', $currentDate); 
			}
			if ($request->fromdate) {
				$query->whereDate('tbl_complaint_management_api.created_at', '>=', $request->fromdate);
			}
			if ($request->todate) {
				$query->whereDate('tbl_complaint_management_api.created_at', '<=', $request->todate);
			}
			$getData = $query->get();
	
			$stockRequests = [];
			foreach ($getData as $key => $getFilters) {
				$stockRequests[$key]['complaint_no']     = ucfirst($getFilters->complaint_no);
				$stockRequests[$key]['complaint_type']   = $getFilters->code.' - '.$getFilters->name;
				$stockRequests[$key]['brand_name']       = ucfirst($getFilters->brand_name);
				 $stockRequests[$key]['material_name']   = ucfirst($getFilters->material_name);
				$stockRequests[$key]['status']           = ucfirst($getFilters->status); 
				$stockRequests[$key]['id']               = $getFilters->id;
			}
			return Datatables::of($stockRequests)
				->addColumn('action', function ($stockRequest) {
					return '<div class="dropdown">
								<button type="button" class="mb-2 mr-2 btn btn-outline-primary" data-toggle="dropdown">
									<i class="fas fa-ellipsis-v"></i>
								</button>
								<div class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
									<a class="dropdown-item" href="complaint_management_view/' . $stockRequest['id'] . '">
										<i class="fas fa-eye" aria-hidden="true"> View</i>
									</a>
								</div>
							</div>';
				})
				->rawColumns(['action'])
				->make(true);
		}
	}
	
	public function complaint_management_view($id)
	 {

			$getdata = DB::table('tbl_complaint_management_api')
				->leftJoin('tbl_brand_type', 'tbl_complaint_management_api.brand', '=', 'tbl_brand_type.id')
				->leftJoin('tbl_material_master', 'tbl_complaint_management_api.item', '=', 'tbl_material_master.id')
				->leftJoin('tbl_salesman', 'tbl_complaint_management_api.salesman_id', '=', 'tbl_salesman.id')
				->leftJoin('tbl_user', 'tbl_complaint_management_api.responsed_by', '=', 'tbl_user.id')
				->leftJoin('complainttypes', 'tbl_complaint_management_api.complaint_type', '=', 'complainttypes.id')
                ->select('tbl_complaint_management_api.*', 'tbl_brand_type.brand_name', 'tbl_material_master.material_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_user.first_name','complainttypes.code','complainttypes.name')
				
				->where('tbl_complaint_management_api.id', $id)
				->first();
				 
			if ($getdata) {
				return view('Route_Transaction.complaint_management_view', compact('getdata'));
			} else {
				// Handle the case where no record is found for the given $id
				return redirect()->back()->with('error', 'Complaint not found');
			}
	 }

		public function complainet_responsed_submit(Request $request)
		{
		   DB::beginTransaction();
		   try{
   
			$current = Carbon::now();
			$user_id=Session::get('user_id'); 
			  
			  DB::table('tbl_complaint_management_api')->where('id',$request->complainet_id)->update(['status'=>'responded','responsed_message'=>$request->reason_name,'responsed_date'=>$current,'responsed_by'=>$user_id]);
     
			  DB::commit();
			  return redirect(route('complaint_management_list'))->with('successMessage','Compaint Responed Successfully');
   
		   }catch (\Exception $exception) {
			   DB::rollback();
			   return redirect(route('complaint_management_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);
	   
			   }catch (\Throwable $exception) {
			   DB::rollback();
			   return redirect(route('complaint_management_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");
	   
			   } 
		}

}
