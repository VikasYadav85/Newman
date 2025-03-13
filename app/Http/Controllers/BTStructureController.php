<?php

namespace App\Http\Controllers;
use App\Models\BTStructureModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;
use Yajra\Datatables\Datatables;

class BTStructureController extends Controller
{
	
			
   public function list() 
    {
		/* $btstructure = BTStructureModel::with('children')->with('parent')->get()->toArray();
		 
		$alldata = [];
		$other = [];
		foreach($hierarchy as $key => $value) 
		  {
			if(!empty($value['children']))
			  {
				foreach($value['children'] as $key1 => $valuea) 
				  {
					$alldata[$value['name']][] = $valuea['name'];
				  }
			  }else{
					array_push($other, $value);
				   }
		  }
			*/
		  $data_all = BTStructureModel::get()->toArray();
		 
		 $get_data = DB::table('tbl_btstructure')
		 //->leftJoin('tbl_country', 'tbl_client.country', '=','tbl_country.id') 
		
		 ->select('tbl_btstructure.*')
		 ->orderBy('id', 'DESC')->get();
		 return view('Parameters_Configuration.bt_structure_list',compact('data_all','get_data'))->with('count',1);
	  }
	
	
   
	 public function add()
	  {	
		$get_data = BTStructureModel::all()->sortByDesc(0);
		//dd($get_data);
		  $result = DB::table('tbl_btstructure')
		  ->select('tbl_btstructure.*')->get()->sortByDesc('id')->first();			 
		 $parent =BTStructureModel::all()->sortByDesc('id');
		return view('Parameters_Configuration.bt_structure',compact('parent'));
	  }
	
	
	  public function graph() 
    {
	
		  $data_all = BTStructureModel::get()->toArray();
		 
		 $get_data = DB::table('tbl_btstructure')
		 //->leftJoin('tbl_country', 'tbl_client.country', '=','tbl_country.id') 
		
		 ->select('tbl_btstructure.*')
		 ->orderBy('id', 'ASC')->get();
		 return view('Parameters_Configuration.bt_structure_view',compact('data_all','get_data'))->with('count',1);
	  }
	
	
	public function edit($id)
	  {
				//dd($id);
		$get_data=BTStructureModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('bt_structure_list'))->with('successMessage', "No Record Found");
			  } 
			//$country =CountryTypeModel::all()->sortByDesc('id');
			//$last_code = $get_data->client_code;
			 $parent =BTStructureModel::all()->sortByDesc('id');
			 
			//dd($get_data);
		 return view('Parameters_Configuration.bt_structure',compact('get_data','parent'));
	  }
	
	 public function save(Request $request)
      {

	    //	dd($request);

		$data=new BTStructureModel;

		if($request->updated_id) 
		  {			
				$data = BTStructureModel::find($request->updated_id);			
				//$data->client_code=$request->client_code;
				//$data->s_no=$request->s_no;
				$data->name=$request->name;
				$data->parent=$request->parent;
				//$data->max_uom=$request->max_uom;
				$data->updated_user= Session::get('user_id');
				//$data->status=$request->status;
				$data->save();
				return redirect(route('bt_structure_list'))->with('successMessage','Business Territory Structure Updated Successfully');
			
		   } else 
			     {
				   //$data->client_code=$request->client_code;
				   //$data->s_no=$request->s_no;
					$data->name=$request->name;
					$data->parent=$request->parent;
				   //$data->max_uom=$request->max_uom;
					$data->created_user= Session::get('user_id');
					//$data->status=$request->status;
					$data->save();
				   return redirect(route('bt_structure_list'))->with('successMessage','Business Territory Structure Added Successfully');
					
			     }	
    	
      }
	
	
	 
	  public function bt_del($id)
	{
		$result=BTStructureModel::find($id)->delete(); 
		
		 return redirect(route('bt_structure_list'))->with('successMessage','Business Territory Structure Deleted Successfully');
		 
	} 
	
	
	public function btstructure_list_ajax()
	{
	   
	
		$query = DB::table('tbl_btstructure') 
		   ->select('tbl_btstructure.*');
		   $get_filtered_datas = $query->orderBy('tbl_btstructure.id', 'DESC')->get();


	   
		   $stock_requests = [];
		   foreach ($get_filtered_datas as $key => $get_filters) {
			   $stock_requests[$key]['name'] = $get_filters->name;
			   $stock_requests[$key]['parent'] = ucfirst($get_filters->parent); // Assuming  			 
			  
			   $stock_requests[$key]['id'] = $get_filters->id;
		   }
		   
		   return Datatables::of($stock_requests)
			   ->addColumn('action', function ($stock_requests) {
				   $edit_button = '<div class="dropdown">
					   <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
						   <i class="fas fa-ellipsis-v"></i>
					   </button>
					   <ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
						   <a class="dropdown-item" href="bt_structure/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
							  <a class="dropdown-item" href="bt_structure_del/' . $stock_requests['id'] . '"><i class="fa fa-trash" aria-hidden="true"> Delete</i></a>
	
					   </ul>
				   </div>';
   
	
				   return $edit_button;
			   })
			   ->rawColumns(['action'])
			   ->make(true);
		   
			

 }
	 
	 
}
