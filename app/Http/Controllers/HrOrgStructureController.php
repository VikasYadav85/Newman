<?php

namespace App\Http\Controllers;
use App\Models\SalesHierarchyModel;

use App\Models\Hr_org_structure;
use Illuminate\Http\Request;
use App\Models\DistribitionOrgGraphModel;
use Illuminate\Support\Facades\DB;
use Session;
 
class HrOrgStructureController extends Controller
{
 
    public function list()
    {
        $data_all = Hr_org_structure::get()->toArray();
		 
        $get_data = DB::table('tbl_distorgstructure') 
       
        ->select('tbl_distorgstructure.*')
        ->orderBy('id', 'DESC')->get();
        return view('Hr_payroll.HR_org_structure_list',compact('data_all','get_data'))->with('count',1);
    }

 
    public function add()
    {
         $get_data = Hr_org_structure::all()->sortByDesc(0);
		 
		 $result = DB::table('designations')
		  ->select('designations.id','designations.Designation_Code','designations.name')
      ->orderBy('designations.name', 'asc') ->get();	

		 $parent =Hr_org_structure::all()->sortByDesc('id');
        //  dd($parent);
        return view('Hr_payroll.HR_org_structure',compact('parent','result'));
    }
    
    public function store(Request $request)
    {
    
        $data=new Hr_org_structure;

		if($request->updated_id) 
		  {			
				$data = Hr_org_structure::find($request->updated_id);			
				 
				 $data->name=$request->name;
				 $data->parent=$request->parent;
				 $data->company_id=Session::get('company_id');
				 $data->updated_user= Session::get('user_id');
				 $data->save();
				return redirect(route('hr_org_structure_list'))->with('successMessage','HR Organization Structure Updated Successfully');
			
		   } else 
			     {
				   
                    $data->name=$request->name;
                    $data->parent=$request->parent;
                    $data->company_id=Session::get('company_id');
                    $data->created_user= Session::get('user_id');
                    $data->status='active';
					$data->save();
				   return redirect(route('hr_org_structure_list'))->with('successMessage','HR Organization Structure Added Successfully');
					
			     }	
    	 
      }
	

    public function edit($id)
    {
        $get_data=Hr_org_structure::find($id);
			 
        $parent =Hr_org_structure::all()->sortByDesc('id');
        $result = DB::table('designations')
        ->select('designations.id','designations.Designation_Code','designations.name')->get();
        return view('Hr_payroll.HR_org_structure',compact('get_data','parent','result'));
    }

  
    public function hrOrgListAjax1()
{
    header('Content-Type: application/json'); 

    $page = request('page', 0);
    $limit = request('limit', 10);
    $start = $page * $limit;
    $filterData = request('filter', '');

    $getData = DB::table('hr_org_structures') 
        ->select('hr_org_structures.id', 'hr_org_structures.status', 'hr_org_structures.parent', 'designations.Designation_Code', 'designations.name')
        ->leftJoin('designations', 'hr_org_structures.name', '=', 'designations.id')
        ->where(function ($query) use ($filterData) {
            $query->where('hr_org_structures.parent', 'like', '%' . $filterData . '%')
                ->orWhere('hr_org_structures.status', 'like', '%' . $filterData . '%')
                ->orWhere('designations.name', 'like', '%' . $filterData . '%');
        })
        ->orderBy('hr_org_structures.id', 'DESC')
        ->take($limit)
        ->skip($start)
        ->get();

    $data = $getData->map(function ($row) {
        return [
            'id' => $row->id,
            'name' => ucfirst($row->name),
            'parent' => ucfirst($row->parent),
            'status' => ucfirst($row->status),
        ];
    });

    $totalCount = DB::table('hr_org_structures')->count();

    $response = [
        'success' => true,
        'data' => $data,
        'totalCount' => $totalCount,
    ];

    return response()->json($response);
}


 
    public function del($id)
    {
        $result=Hr_org_structure::find($id)->delete();
	 return redirect(route('hr_org_structure_list'))->with('successMessage','HR Organization Structure Deleted Successfully');
    }


    public function graph() 
    {
	// DD('SKDHFSDHGJSD');
		  $data_all = Hr_org_structure::
          leftJoin('designations', 'hr_org_structures.name', '=','designations.id') 
          ->select('hr_org_structures.*','designations.name as po_name')
          ->get()->toArray();
		 
		 $get_data = DB::table('hr_org_structures')
		 ->leftJoin('designations', 'hr_org_structures.name', '=','designations.id') 
		
		 ->select('hr_org_structures.*','designations.name as po_name')
		 ->orderBy('id', 'ASC')->get();
     
		 return view('Hr_payroll.hr_organization_view',compact('data_all','get_data'))->with('count',1);
	  }
	  

}
