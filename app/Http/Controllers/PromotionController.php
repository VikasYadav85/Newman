<?php

namespace App\Http\Controllers;
use App\Models\MaterialMasterModel;
use App\Models\PromotionModel;
use Illuminate\Support\Facades\DB;
use Session;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;

class PromotionController extends Controller
 {
   public function add()
    {
	   
	   $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   
	   return view('Merchandising.promotion',compact('material'));
	} 
	
   public function list()
	{
		$get_data = DB::table('tbl_promotion')
		
		->leftJoin('tbl_material_master', 'tbl_promotion.material', '=', 'tbl_material_master.id')
		->select('tbl_promotion.*', 'tbl_material_master.material_name','tbl_material_master.material_code')->orderBy('id', 'DESC')->get();
		 
		return view('Merchandising.promotion_list',compact('get_data'));
     }
	 
	 public function promotion_list_ajax(Request $request)
     {
		 
		 	$get_data = DB::table('tbl_promotion as riheader')
            ->select('riheader.*', 'tbl_material_master.material_name', 'tbl_material_master.material_code')
            ->leftJoin('tbl_material_master', 'riheader.material', '=', 'tbl_material_master.id')
            ->whereNotNull('riheader.id')
            ->get();

				$user_id=Session::get('user_id');			
						
				$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
				->where('tbl_user.id', '=', $user_id)
				->get()->first(); 
		 
					$stock_requests = [];
					foreach ($get_data as $key => $get_filters) {
						$stock_requests[$key]['material_code'] = $get_filters->material_code;
						$stock_requests[$key]['material_name'] = ucfirst($get_filters->material_name); // Assuming  
						$stock_requests[$key]['from_date'] =date("d M Y ", strtotime($get_filters->from_date)); // Assuming  
						$stock_requests[$key]['to_date']  =date("d M Y ", strtotime($get_filters->to_date)); // Assuming  
						$stock_requests[$key]['amount']  = $get_filters->amount ; // Assuming  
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
									<a class="dropdown-item" href="promotion/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
			 <a class="dropdown-item" href="promotion_view/'  . $stock_requests['id'] .  '"><i class="fas fa-eye" aria-hidden="true"> View </i> </a>
			 
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
					 
    }
	 
	public function save(Request $request)
	 { 
	   $data=new PromotionModel;	
	   if($request->updated_id)
	     {
	      $data = PromotionModel::find($request->updated_id);         
		  $data->material     =$request->material;
		  $data->from_date    =$request->from_date;
		  $data->to_date      =$request->to_date;
		  $data->amount       =$request->amount;
		  $data->status       =$request->status;
		  $data->company_id   = Session::get('company_id');
          $data->updated_user = Session::get('user_id');
		  $data->save();

		  return redirect(route('promotion_list'))->with('successMessage','Promotion Updated Successfully');
		 }
	   else
		 {
		 
		  $data->material      =$request->material;
		  $data->from_date     =$request->from_date;
		  $data->to_date       =$request->to_date;
		  $data->amount        =$request->amount;
		  $data->status        =$request->status;
		  $data->company_id    = Session::get('company_id');
          $data->created_user  = Session::get('user_id');
		  $data->save();
			 
		  return redirect(route('promotion_list'))->with('successMessage','Promotion Added Successfully');
		 } 
	 }
	
	public function edit($id)
     {
		$get_data=PromotionModel::find($id);
		$material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');

		return view('Merchandising.promotion',compact('get_data','material'));
     }
	
	public function view($id)
	 {    
		$get_data = DB::table('tbl_promotion')
		->leftJoin('tbl_material_master', 'tbl_promotion.material', '=', 'tbl_material_master.id')
		->select('tbl_promotion.*', 'tbl_material_master.material_name','tbl_material_master.material_code')
		->where('tbl_promotion.id', '=', $id)
        ->first();

		$user_id=Session::get('user_id');			
		
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first(); 
		
		return view('Merchandising.promotion_view',compact('get_data','login_user'));
	 }
 }
