<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;


function p($array, $exit = true)
{
    echo '<pre>';
    print_r($array);
    echo '</pre>';

    if ($exit) {
        exit();
    }
}
function mobile_login_role_info($login_user_id) 
{
    
    $login_user_id=$login_user_id;
    $login_role_info =DB::table('tbl_login_user_role_info')->select('*')->where('user_id',$login_user_id)->get()->first();
   //  dd($login_role_info);  
    return $login_role_info;
}
function login_role_info()
{
    $login_user_id=Session::get('user_id');
    $login_role_info =DB::table('tbl_login_user_role_info')->select('*')->where('user_id',$login_user_id)->get()->first();
    return $login_role_info;
}

function Company_wise_menu()
{
    $company_id=Session::get('company_id');
    $login_role_info =DB::table('tbl_company')->select('menu_id')->where('id',$company_id)->get()->first();
    return $login_role_info;
}

function Company_details()
{
    $company_id=Session::get('company_id');
    $login_role_info =DB::table('tbl_company')->select('*')->where('id',$company_id)->get()->first();
    return $login_role_info;
}

function ajax_response($status, $data, $errors, $msg, $status_code)
{
    return response(['status' => $status, 'data' => $data, 'message' => $msg, 'errors' => $errors, 'status_code' => $status_code]);
}

function sendNotification()
{
    $current_date = date("Y-m-d");
    $details = DB::table('tbl_route_order_header')
               ->select('*')
               ->where('status', 'approved')
               ->where('is_deliver', '0')
               ->where('route_delivery_date', $current_date)
               ->get();   
		
            
    return $details; 
}

function sendNotificationDelivery()
{
    $current_date = date("Y-m-d");
    $deliverydetails = DB::table('tbl_route_delivery_header')
               ->select('*')
               ->where('status', 'approved')
               ->where('is_invoice', '0') 
               ->where('order_date', $current_date)
               ->get();   
    
    return $deliverydetails; 
}
function financial_year()
 {
        $current_date = Carbon::now();
        $company_id = Session::get('company_id');
        $current_year = $current_date->year;
        $current_month = $current_date->month;
        
        // if ($current_month >= 7) {
        //     $start_date = Carbon::createFromDate($current_year, 7, 1);  
        //     $end_date = Carbon::createFromDate($current_year + 1, 6, 30); 
        // } else {
        //     $start_date = Carbon::createFromDate($current_year - 1, 7, 1); 
        //     $end_date = Carbon::createFromDate($current_year, 6, 30); 
        // }
       
        $finance = DB::table('tbl_financial_year')
            ->select('*')
            ->where('status', 'active')
           /*  ->where('company_id', $company_id) */
            // ->whereBetween('created_at', [$start_date, $end_date])
            ->whereYear('created_at',$current_year)
            ->first();  
        
        return $finance; 
 }