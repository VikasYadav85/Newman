<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CityTypeModel;
use App\Models\AccountGroupModel;
use App\Models\ManageCodeModel;
use Session;

class ChartOfAccountController extends Controller
{
     public function list()
    {
	  $account_group = AccountGroupModel::all()->where('status', '=', 'active');
      //dd($account_group);
	  return view('Account_Setup.account_chart_list',compact('account_group'));
    }
}
