<?php
namespace App\Http\Controllers;
use App\Models\TaxSetup;
use App\Models\TaxSetup_details;
use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\RouteModel;
use App\Models\TransactionInvoiceMaster;
use App\Models\UserModel;
use App\Models\OutstandingModel;
use App\Models\TradingCenterModel;
use App\Models\LoginDetailsModels;
use Carbon\Carbon;
use Session;
use PDF;
use QrCode;
use App\Exports\RouteInvoiceExport; 
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class TaxSetupController extends Controller
{
    public function list(Request $request)
	  { 
		$role=login_role_info();
     
       
		if($role->is_route_access==1)
		{
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			 $warehouse=WarehouseModel::OrderByDesc('id')->where('status', '=', 'active')->whereNotIn('warehouse_type', [0,2])->WhereIn('id', explode(",",$role->warehouse_id))->get();
		}
		else{
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$warehouse=WarehouseModel::OrderByDesc('id')->whereNotIn('warehouse_type', [0,2])->where('status', '=', 'active')->get();
		}
        $startYear = 1900;
        $endYear = date('Y');
        $years = range($endYear, $startYear);
		  return view('Hr_payroll.tax_setup_list',compact('route','warehouse','years'));
	  }
	  public function tax_setup_list_ajax(Request $request)
    { 
        
		ini_set('memory_limit',-1);
     
		if ($request->ajax()) {
			$role = login_role_info();
			$currentDate = now()->toDateString(); 
            $currentYear = Carbon::now()->year;
			$query = DB::table('tax_setups')->orderBy('tax_setups.id', 'desc');
			if ($request->year=='') {
               
				$query->whereYear('tax_setups.created_at','=', $currentYear);
                
			}
	
			if ($request->year) {
				 
				$query->whereYear('tax_setups.created_at', '=',$request->year);
			}
		
	
			$getData = $query->OrderBy('tax_setups.id','Desc')->get();
		
			$stockRequests=array();
  
			foreach ($getData as $key => $getFilters) 
			 {
				$stockRequests[$key]['Tax_Type']   = ucfirst($getFilters->Tax_Type);
				$stockRequests[$key]['Valid_from'] = date('d-m-Y',strtotime($getFilters->Valid_from));
				$stockRequests[$key]['Valid_to']   = date('d-m-Y',strtotime($getFilters->Valid_to));
				$stockRequests[$key]['status']     = ucfirst($getFilters->status);
				$stockRequests[$key]['applied_by'] = ucfirst($getFilters->applied_by);
				$stockRequests[$key]['id']         = $getFilters->id;
			 }
				return Datatables::of($stockRequests)

				->addColumn('action', function ($stockRequests) {
					// Your action column logic here
					$edit_button =   '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
					<a class="dropdown-item" href="tax_setup_view/' .$stockRequests['id'].  '">
					<i class="fas fa-eye" aria-hidden="true"> View</i> </a><a class="dropdown-item" href="tax_setup_edit/' .$stockRequests['id'].  '">
					<i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>
					';
  
					
					   
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
			
	   }
	
    }
    public function add()
	 { 
        
		$role=login_role_info();
		 
			     
 
    	  return view('Hr_payroll.add_taxsetup');
	 }
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function save(Request $request)
    {
       
		try {
            $data = new TaxSetup();
            $data->Tax_Type     = $request->input('Tax_Type');
            $data->Valid_from   = $request->input('Valid_from');
            $data->Valid_to     = $request->input('Valid_to');
            $data->status       = $request->input('status');
            $data->applied_by   = $request->input('applied_by');
            $data->created_user = Session::get('user_id');
            $data->company_id   = 1;
            $data->save();

            $candidateSignupId = $data->id;
        
            $experienceData = [];
            $lowerRangeInputs = explode(',',$request->input('Lower_range'));
            $upperRangeInputs = explode(',',$request->input('Upper_range'));
            $taxAmountInputs  = explode(',',$request->input('tax_amount'));
            
            foreach ($lowerRangeInputs as $key => $lowerRange) {   
                $experienceData[] = [

                    'Lower_range' => $lowerRange,
                    'Upper_range' => $upperRangeInputs[$key], // Adjust the key for Upper_range
                    'tax_amount'  => $taxAmountInputs[$key],   // Adjust the key for tax_amount
                    'header_id'   => $candidateSignupId,
                ];

            }
           TaxSetup_details::insert($experienceData);
		   $isSuccess = true;
           $successMessage = 'Tax Setup  save successfully';

		   if ($isSuccess) 
           {
             return response()->json(['success' => true, 'successMessage' => $successMessage]);
           }
         else 
          {
             return response()->json(['success' => false, 'errorMessage' => 'An error occurred.']); // Add an appropriate error message
          }
     } 
    catch (\Exception $e)
     {
        return response()->json(['success' => false, 'errorMessage' => $e->getMessage()]);
     }
         
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TaxSetup  $taxSetup
     * @return \Illuminate\Http\Response
     */
    public function view($id)
    {
      
      $getdata=TaxSetup::where('id',$id)->first();

	  $getdatadetail=TaxSetup_details::where('header_id',$getdata->id)->get();

return view('Hr_payroll.tax_seup_view',compact('getdata','getdatadetail'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TaxSetup  $taxSetup
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $getdata=TaxSetup::where('id',$id)->first();

        $getdatadetail=TaxSetup_details::where('header_id',$getdata->id)->get();
  
  return view('Hr_payroll.edit_taxsetup',compact('getdata','getdatadetail'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TaxSetup  $taxSetup
     * @return \Illuminate\Http\Response
     */
    public function edit_save(Request $request)
    {
        try {  
      
            $data = TaxSetup::findOrFail($request->updated_id); // Assuming $id is the ID of the record you want to edit
            $data->Tax_Type     = $request->input('Tax_Type');
            $data->Valid_from   = $request->input('Valid_from');
            $data->Valid_to     = $request->input('Valid_to');
            $data->status       = $request->input('status');
            $data->applied_by   = $request->input('applied_by');
            $data->updated_user = Session::get('user_id');
            $data->company_id   = 1;
            $data->save(); 
        
            $experienceData   = [];
            $lowerRangeInputs = explode(',', $request->input('Lower_range'));
            $upperRangeInputs = explode(',', $request->input('Upper_range'));
            $taxAmountInputs  = explode(',', $request->input('tax_amount'));
      
            foreach ($lowerRangeInputs as $key => $lowerRange) {
                $experienceData[] = [
                    'Lower_range' => $lowerRange,
                    'Upper_range' => $upperRangeInputs[$key],
                    'tax_amount'  => $taxAmountInputs[$key],
                    'header_id'   => $data->id,
                ];
            }
            TaxSetup_details::where('header_id', $data->id)->whereNotIn('Lower_range', $lowerRangeInputs)->delete();
            foreach ($experienceData as $experience) {
                TaxSetup_details::updateOrInsert(
                    ['header_id' => $data->id, 'Lower_range' => $experience['Lower_range']],
                    $experience
                );
            }

               $isSuccess = true;
               $successMessage = 'Tax Setup  Update successfully';
    
               if ($isSuccess) {
                return response()->json(['success' => true, 'successMessage' => $successMessage]);
            } else {
                return response()->json(['success' => false, 'errorMessage' => 'An error occurred.']); // Add an appropriate error message
            }
        } catch (\Exception $e) {
            // Handle exceptions if needed
            return response()->json(['success' => false, 'errorMessage' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TaxSetup  $taxSetup
     * @return \Illuminate\Http\Response
     */
    public function destroy(TaxSetup $taxSetup)
    {
        //
    }
}
