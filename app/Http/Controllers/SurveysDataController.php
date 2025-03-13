<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\SalesmanModel; 
use Yajra\Datatables\Datatables;
class SurveysDataController extends Controller
 {
   public function list(Request $request)
	{ 
	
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
	    
		 if($request->salesman!='')
         {
            $where .= "AND salesman_id = '".$request->salesman."'";
         }  
	     $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   
		 $get_data = DB::select("SELECT riheader.*,
		 surveys.survey_name,cust.customer_name,cust.customer_code,sales.salesman_name,salesman_code
		 FROM tbl_survey_answer_header as riheader
		 LEFT JOIN tbl_surveys as surveys on riheader.survey_id=surveys.id 
		 LEFT JOIN tbl_customer as cust on riheader.customer_id=cust.id 
		 LEFT JOIN tbl_salesman as sales on riheader.salesman_id=sales.id 
		 WHERE riheader.id IS NOT NULL ".$where." ORDER BY ID DESC ");
		//dd($get_data);
		
		return view('Merchandising.surveys_data_list',compact('get_data','salesman'));
	}


	public function list_ajax(Request $request)
    {
		
		if ($request->ajax()) {
   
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
	    
		 if($request->salesman!='')
         {
            $where .= "AND salesman_id = '".$request->salesman."'";
         } 
  
			$salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
	
			$get_data = DB::select("SELECT riheader.*,
			surveys.survey_name,cust.customer_name,cust.customer_code,sales.salesman_name,salesman_code
			FROM tbl_survey_answer_header as riheader
			LEFT JOIN tbl_surveys as surveys on riheader.survey_id=surveys.id 
			LEFT JOIN tbl_customer as cust on riheader.customer_id=cust.id 
			LEFT JOIN tbl_salesman as sales on riheader.salesman_id=sales.id 
		
			WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC"); 
 
			  $warehouse_stock=array();
			 	foreach($get_data as $key=>$get_filter){
					 
                 $warehouse_stock[$key]['survey_name']=ucfirst($get_filter->survey_name);
				 $warehouse_stock[$key]['salesman_name']=$get_filter->salesman_code.'-'.$get_filter->salesman_name;
                 $warehouse_stock[$key]['customer_code']    = $get_filter->customer_code .'-'.ucfirst($get_filter->customer_name);
                 $warehouse_stock[$key]['phone_no'] = $get_filter->phone_no ;
				 $warehouse_stock[$key]['created_at'] = date('d-M-Y',strtotime($get_filter->created_at));
                 $warehouse_stock[$key]['id'] = $get_filter->id ; 
				}
				 
			  return Datatables::of($warehouse_stock)
			  ->addColumn('action', function ($warehouse_stock) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="surveys_data_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="purchase_export/' .$warehouse_stock['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="purchase_export_pdf/'.$warehouse_stock['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
				    

				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
			 
					 
				  }
				 
		
    }
 
   public function view($id)
	{
		$get_data = DB::table('tbl_survey_answer_details')
		->leftjoin('tbl_questions', 'tbl_survey_answer_details.question_id', '=', 'tbl_questions.id')
		->leftjoin('tbl_survey_answer_header', 'tbl_survey_answer_details.header_id', '=', 'tbl_survey_answer_header.id')
		
		->select('tbl_survey_answer_details.*','tbl_questions.*','tbl_survey_answer_header.*')
		
		->where('tbl_survey_answer_header.id', '=', $id)
	   ->get();
	
		//dd($get_data);
		return view('Merchandising.surveys_data_view',compact('get_data'));
    }
 }
