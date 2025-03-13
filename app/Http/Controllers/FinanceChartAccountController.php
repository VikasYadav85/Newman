<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\Datatables\Datatables;
use App\Exports\FinanceChartAccountReportExport;



class FinanceChartAccountController extends Controller
{
    public function list()
    {	
     
       return view('Report.finance_chart_account');  
    }



    public function ajax_list(Request $request)
	{ 
       

        if ($request->ajax()) {


        $get_data1 = DB::table('tbl_gl_master as gl')
        ->leftJoin('tbl_account_group','gl.account_group','=','tbl_account_group.id')
        ->leftJoin('tbl_account_sub_group','gl.account_sub_group','=','tbl_account_sub_group.id')
        ->select(
            'gl.gl_code',
            'gl.gl_name',
            'gl.gl_type',
            'gl.status',
            'tbl_account_group.group_name',
            'gl.account_division',
            'tbl_account_sub_group.sub_account_group'
        );
        if($request->status == 2){
        $get_data1->where('gl.status','active');
        }
        if($request->status == 3){
        $get_data1->where('gl.status','inactive');
        }
        if($request->account_division==1 || $request->account_division==2){
            $get_data1->where('gl.account_division',$request->account_division);
            }
        $datas = $get_data1->orderBy('tbl_account_group.id','asc')->get()->all();


        $record=array();
        $i = 1;
        foreach($datas as $key=>$data){

        $record[$key]['sl_no']			    =	$i;
        $record[$key]['gl_code']	        =	$data->gl_code;
        $record[$key]['gl_name']		    = 	$data->gl_name;
        $record[$key]['gl_type']   			=	($data->gl_type == 1 ? 'Profit & Loss' : ($data->gl_type == 2 ? 'Balance Sheet' : ''));
        $record[$key]['group_name'] 		=	ucfirst($data->group_name);
        $record[$key]['sub_account_name'] 	=	ucfirst($data->sub_account_group);
        $record[$key]['account_division']   =	($data->account_division == 1 ? 'Manufacturing' : ($data->account_division == 2 ? 'Export' : ''));
        $record[$key]['status'] 	        =	ucfirst($data->status);
        $i++;
       }
       $i = 1;
       return Datatables::of($record)
       ->rawColumns(['action'])
       ->make(true);
    

    }
    
    }


    public function export(Request $request){         
      
    return Excel::download(new FinanceChartAccountReportExport($request->status1,$request->account_division2), 'finance_chart_account_report.csv');
	}


}
