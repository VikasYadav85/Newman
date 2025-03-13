<?php

namespace App\Http\Controllers;

use App\Models\textNfss;
use App\Models\textNfssDetails;

use Illuminate\Http\Request;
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
use App\Models\RouteModel;
use App\Models\WarehouseModel;

use Illuminate\Http\Response;
class TextNfssController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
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
        
        return view('Hr_payroll.nssf.tax_nssf_list',compact('years'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    
      return view('Hr_payroll.nssf.add_tax_nssf');
    }

    public function save(Request $request)
    {
       
		try {
            $data = new textNfss();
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
    
            
            foreach ($lowerRangeInputs as $key => $lowerRange) {   
                $experienceData[] = [

                    'Lower_range' => $lowerRange,
                    'Upper_range' => $upperRangeInputs[$key], // Adjust the key for Upper_range
                    'header_id'   => $candidateSignupId,
                ];

            }
            textNfssDetails::insert($experienceData);
		   $isSuccess = true;
           $successMessage = 'Tax NSSF  save successfully';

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
    public function tax_nssf_view($id)
    {
      
      $getdata=textNfss::where('id',$id)->first();
	  $getdatadetail=textNfssDetails::where('header_id',$getdata->id)->get();
      return view('Hr_payroll.nssf.tax_nssf_view',compact('getdata','getdatadetail'));
    }




    public function tax_nssf_list_ajax($year)
    { 
    
      ini_set('memory_limit', -1);
     
     
     
          $currentYear = Carbon::now()->year;
          $query = DB::table('text_nfsses')->orderBy('text_nfsses.id', 'desc');
  
          if ($year == '') {
              $query->whereYear('created_at', '=', $currentYear);
          }
      
          if ($year) {
              $query->whereYear('text_nfsses.created_at', '=', $year);
          }
  
          $getData = $query->first();
      

          if ($getData) {
              $getdatadetail = TextNfssDetails::where('header_id', $getData->id)->get();
          
              $detailsHtml = '';
              foreach ($getdatadetail as $detail) {
                  $detailsHtml .= '<tr>';
                  $detailsHtml .= '<td>'. $detail->Lower_range . '</td>';
                  $detailsHtml .= '<td>'. $detail->Upper_range . '</td>';
                  $detailsHtml .= '</tr>';
              }
     
              $data = [
                  'getData' => $getData,
                  'getdatadetail' => $detailsHtml
              ];
       
              return response()->json($data);
          } else {
              return response()->json(['error' => 'No data found'], 404);
          }
      


    }


    public function tax_nssf_edit($id)
    {
        $getdata=textNfss::where('id',$id)->first();

        $getdatadetail=textNfssDetails::where('header_id',$getdata->id)->get();
  
  return view('Hr_payroll.nssf.edit_tax_nssf',compact('getdata','getdatadetail'));
    }

    public function tax_nssf_edit_store(Request $request)
    {
 
        try {  
      
            $data = textNfss::findOrFail($request->updated_id);
            $data->Tax_Type     = $request->input('Tax_Type');
            $data->Valid_from   = $request->input('Valid_from');
            $data->Valid_to     = $request->input('Valid_to');
            $data->status       = $request->input('status');
            $data->applied_by   = $request->input('applied_by');
            $data->updated_user = Session::get('user_id');
            $data->company_id   = 1;
            $data->save();


            $headerId = $data->id;
            $text=textNfssDetails::where('header_id', $headerId)->get();
             
            if($text) 
             {
                $text->each->delete();
             }
             
            $lowerRangeInputs = explode(',', $request->input('Lower_range'));
            $upperRangeInputs = explode(',', $request->input('Upper_range'));
 
             foreach ($lowerRangeInputs as $key => $lowerRange)
              {
                textNfssDetails::insert([
                          'Lower_range' => $lowerRangeInputs[$key],
                          'Upper_range' => $upperRangeInputs[$key],
                          'header_id'   => $headerId,
                          ]);
              }
 
               $isSuccess = true;
               $successMessage = 'Tax NSSF  Update successfully';
    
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
    public function update(Request $request, textNfss $textNfss)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\textNfss  $textNfss
     * @return \Illuminate\Http\Response
     */
    public function destroy(textNfss $textNfss)
    {
        //
    }
}
