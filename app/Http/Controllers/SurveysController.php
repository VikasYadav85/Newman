<?php

namespace App\Http\Controllers;
use App\Models\SurveysModel;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;

class SurveysController extends Controller
 {
   public function list()
	{		
		$get_data = DB::table('tbl_surveys')
		->select('tbl_surveys.*')
		->orderBy('id', 'DESC')
		->get();
		
		return view('Merchandising.surveys_list',compact('get_data'));
	}


	public function ajax_list()
	{
	 
			
			$get_data = DB::table('tbl_surveys')
			->select('tbl_surveys.*')->get();
 
					$stock_requests = [];
					foreach ($get_data as $key => $get_filters) {
						$stock_requests[$key]['survey_name'] = $get_filters->survey_name;
						$stock_requests[$key]['from_date'] =date("d M Y ", strtotime($get_filters->from_date)); // Assuming  
						$stock_requests[$key]['to_date'] =date("d M Y ", strtotime($get_filters->to_date)); // Assuming  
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
									<a class="dropdown-item" href="surveys/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
 <a class="dropdown-item" href="questions_list/'. $stock_requests['id'] .'"><i class="fa fa-question-circle" aria-hidden="true"> Question</i> </a>
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
					
					 
	}
 
   public function add()
	{ 	
		return view('Merchandising.surveys');
	}
	
   public function save(Request $request)
	{

		$data=new SurveysModel;			
		if($request->updated_id) 
		  {			
			$data = SurveysModel::find($request->updated_id);				
			$data->survey_name    =$request->survey_name;
			$data->from_date      =$request->fromdate;
			$data->to_date        =$request->todate;
			$data->company_id     = Session::get('company_id');
            $data->updated_user   = Session::get('user_id');  
			$data->save();
		
			return redirect(route('surveys_list'))->with('successMessage','Surveys Updated Successfully');
		  } 
		else 
		  {			
			$data->survey_name     =$request->survey_name;
			$data->from_date       =$request->fromdate;
			$data->to_date         =$request->todate;
			$data->company_id      = Session::get('company_id');
            $data->created_user    = Session::get('user_id');  
			$data->save();
					
			$save=$data->id;
			//dd($data);
			return redirect('/questions/'.$save)->with('successMessage','Surveys Added Successfully');
	
		  }	
     }
	
	public function edit($id)
		{
		   $get_data=SurveysModel::find($id);
		
		   return view('Merchandising.surveys',compact('get_data'));
	    }
 }
