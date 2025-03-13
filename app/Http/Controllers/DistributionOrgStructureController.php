<?php

namespace App\Http\Controllers;
use App\Models\DistribitionOrgGraphModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;
use Yajra\Datatables\Datatables;

class DistributionOrgStructureController extends Controller
{
	
			
   public function list() 
    {
		 
		  $data_all = DistribitionOrgGraphModel::get()->toArray();
		 
		 $get_data = DB::table('tbl_distorgstructure') 
		
		 ->select('tbl_distorgstructure.*')
		 ->orderBy('id', 'DESC')->get();
		 return view('Parameters_Configuration.distribution_org_structure.distribution_org_structure_list',compact('data_all','get_data'))->with('count',1);
	  }
	
	
   
	 public function add()
	  {	
		$get_data = DistribitionOrgGraphModel::all()->sortByDesc(0);
		//dd($get_data);
		  $result = DB::table('tbl_distorgstructure')
		  ->select('tbl_distorgstructure.*')->get()->sortByDesc('id')->first();			 
		 $parent =DistribitionOrgGraphModel::all()->sortByDesc('id');
		return view('Parameters_Configuration.distribution_org_structure.distribution_org_structure',compact('parent'));
	  }
	
	
	  public function graph() 
    {
	
		  $data_all = DistribitionOrgGraphModel::get()->toArray();
		 
		 $get_data = DB::table('tbl_distorgstructure')
		  
		 ->select('tbl_distorgstructure.*')
		 ->orderBy('id', 'ASC')->get();
		 return view('Parameters_Configuration.distribution_org_structure.distribution_org_structure_view',compact('data_all','get_data'))->with('count',1);
	  }
	
	
	public function edit($id)
	  {
				//dd($id);
		$get_data=DistribitionOrgGraphModel::find($id);
			 
			 $parent =DistribitionOrgGraphModel::all()->sortByDesc('id');
			 
			//dd($get_data);
		 return view('Parameters_Configuration.distribution_org_structure.distribution_org_structure',compact('get_data','parent'));
	  }
	
	 public function save(Request $request)
      { 
		$data=new DistribitionOrgGraphModel;

		if($request->updated_id) 
		  {			
				$data = DistribitionOrgGraphModel::find($request->updated_id);			
				 
				$data->name=$request->name;
				$data->parent=$request->parent;
				 
				$data->updated_user= Session::get('user_id');
				 
				$data->save();
				return redirect(route('distribution_org_structure_list'))->with('successMessage','Distribution Organization Structure Updated Successfully');
			
		   } else 
			     {
				   
					$data->name=$request->name;
					$data->parent=$request->parent;
				    
					$data->created_user= Session::get('user_id');
					 
					$data->save();
				   return redirect(route('distribution_org_structure_list'))->with('successMessage','Distribution Organization Structure Added Successfully');
					
			     }	
    	 
      }
	
	   
	public function do_del($id)
	{
		$result=DistribitionOrgGraphModel::find($id)->delete();
	 return redirect(route('distribution_org_structure_list'))->with('successMessage','Distribution Organization Structure Deleted Successfully');
	} 
	
	public function distribution_org_list_ajax1(Request $request)
	{
	   
	   ini_set('memory_limit',-1);
			   
	   if ($request->ajax())
	   {
		   
		   $get_data = DB::table('tbl_distorgstructure') 
				   ->select('tbl_distorgstructure.*')
				   ->orderBy('id', 'DESC')
				   ->get();
		   
	   $warehouse_stock=array();    
	   foreach($get_data as $key=>$get_filter)
	   {

		   $warehouse_stock[$key]['name']   = $get_filter->name;
		   $warehouse_stock[$key]['parent'] = $get_filter->parent;
		   $warehouse_stock[$key]['status']  = $get_filter->status;
		   $warehouse_stock[$key]['id']     = $get_filter->id;

	   }  
	   return Datatables::of($warehouse_stock)
		   ->addColumn('action', function ($warehouse_stock) {
			   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="distribution_org_structure/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="distribution_org_structure_del/' .$warehouse_stock['id'].'"><i class="fa fa-trash" aria-hidden="true"> Delete</i> </a> </ul> </div>';
			   
			   return $edit_button;  
		   })
	   ->rawColumns(['action'])
	   ->make(true);
	}
   }
	
	
}
