<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\FinancialYearModel;
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;

class FinancialYearController extends Controller
 {

   public function list()
    {
		$get_data = FinancialYearModel::all()->sortByDesc('id'); 
		return view('Account_Setup.financial_year_list',compact('get_data'));
    }
	
   public function add()
    { 
	  
      return view('Account_Setup.financial_year');
    }
	
   public function edit($id)
	{
		
		$get_data=FinancialYearModel::find($id);
	
		if (!is_object($get_data)) {
			return redirect(route('financial_year_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Account_Setup.financial_year',compact('get_data'));
	}
	
   public function save(Request $request)
	{	
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();

		$resultList = FinancialYearModel::where('financial_book',1)->count();

		if($request->financial_book == '1' && $resultList == 2)
		{
			return redirect(route('financial_year'))->with('Message','Two financial book is already open, you have to choose close option in financial book selection.');
		}

		$data=new FinancialYearModel;		
		if($request->updated_id) 
		  {
			$data = FinancialYearModel::find($request->updated_id);
			$data->start_date=$request->start_date;
			$data->end_date=$request->end_date;
			$data->updated_user= Session::get('user_id');
			$data->financial_book=$request->financial_book;
			$data->updated_user=$user_id;  
            $data->company_id=$login_user->company_id;
			$data->status=$request->status;
			$data->save();
			return redirect(route('financial_year_list'))->with('successMessage',' Financial Year Updated Successfully');		
		  }else{			
				$data->start_date=$request->start_date;
				$data->end_date=$request->end_date;
				$data->updated_user= Session::get('user_id');
				$data->financial_book=$request->financial_book;
				$data->created_user=$user_id;  
                $data->company_id=$login_user->company_id;
				$data->status=$request->status;
				 $data->save();
				 return redirect(route('financial_year_list'))->with('successMessage','Financial Year Added Successfully');		
			  }	   			
    }

	public function list_ajax ()
	{ 
	    
			
	      $get_data = DB::table('tbl_financial_year') 
			->select('tbl_financial_year.*')->get();
			      
			$warehouse_stock=array();
			foreach($get_data as $key=>$get_filter)
			 {
				 

				  $warehouse_stock[$key]['start_date']       = date("d M Y",strtotime($get_filter->start_date));
				  $warehouse_stock[$key]['end_date']         = date("d M Y",strtotime($get_filter->end_date));
				  $warehouse_stock[$key]['financial_book'] = $get_filter->financial_book == '1' ? 'Open' : ($get_filter->financial_book == '0' ? 'Close' : ($get_filter->financial_book === null ? '' : ''));
				  $warehouse_stock[$key]['status']           = $get_filter->status;
				  $warehouse_stock[$key]['id']               = $get_filter->id;
  
			}     

		  return Datatables::of($warehouse_stock)
			  ->addColumn('action', function ($warehouse_stock) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="financial_year/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
				   
				  return $edit_button;  
			  })
		  ->rawColumns(['action'])
		  ->make(true);
			
					

   }

 }
