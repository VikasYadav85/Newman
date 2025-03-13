<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\MasterApiController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\TransactionApiController;
use App\Http\Controllers\MerchandisingApiController;
use App\Http\Controllers\AdvancePaymentController;
use App\Http\Controllers\CustomerCategoryController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\EfrisMaterialMasterController; 
use App\Http\Controllers\RouteOrderController;
use App\Http\Controllers\RouteDeliveryController;
use App\Http\Controllers\EfrisReturnController;
use App\Http\Controllers\EfrisInvoiceController; 
use App\Http\Controllers\EfrisDataDisctionryController; 
use App\Http\Controllers\EfrisStockUploadController; 
use App\Http\Controllers\EfrisAllMaterialMasterController; 
use App\Http\Controllers\EfrisListT107Controller; 
use App\Http\Controllers\EfrisInvoiceListT108Controller; 
use App\Http\Controllers\RouteSuccessRateReportController; 
use App\Http\Controllers\CompanyCounterSalesController; 
use App\Http\Controllers\StockInStore; 
use App\Http\Controllers\testapi; 





 
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

        //GET API //
		
		
		//logout_Api
 Route::get('/salesman_logout/{id}', [MasterApiController::class, 'checkin_checkout'])->name('salesman_logout');
 
 Route::post('salesman_attendance',[MasterApiController::class,'salesman_attendance'])->name('salesman_attendance');
 
 Route::post('set_route',[MasterApiController::class,'set_route'])->name('set_route');
 
 
//login_Api
Route::get('/salesman_login/{user_id}/{password}/{current_app_verion}', [MasterApiController::class, 'salesman_login'])->name('salesman_login');

//login_Api
Route::get('/salesman_login_demo/{user_id}/{password}', [AdvancePaymentController::class, 'salesman_login'])->name('salesman_login');

//Customer_api
Route::get('/customer_details/{type_id}/{route_id}', [MasterApiController::class, 'customer_details'])->name('customer_details');

//route_invoice_delivery_salesman 
Route::get('/route_invoice_delivery_salesman/{invoice_dl_salesman}/{delivery_id}', [MasterApiController::class, 'route_invoice_delivery_salesman'])->name('route_invoice_delivery_salesman');

//Customer_api
Route::get('/pre_sales_delivery/{route_id}', [MasterApiController::class, 'pre_sales_delivery'])->name('pre_sales_delivery');

Route::get('/customer/{customer_type_id}/{route_id}', [MasterApiController::class, 'customer_plan_details'])->name('customer_plan_details');
  
//Material_Api    
Route::get('/material_details/', [MasterApiController::class, 'material_details'])->name('material_details');

//route_visit_plan_details
Route::get('/route_visit_plan_details/', [MasterApiController::class, 'route_visit_plan_details'])->name('route_visit_plan_details');

//reason_type_good_and_bad
Route::get('/reason_type_good_and_bad/', [MasterApiController::class, 'reason_type_good_and_bad'])->name('reason_type_good_and_bad');

//material_category_api
Route::get('materialbrand_details', [MasterApiController::class, 'materialbrand_details'])->name('materialbrand_details');
Route::get('get_comaplaint_type', [MasterApiController::class, 'get_comaplaint_type'])->name('get_comaplaint_type');
Route::get('route_order_list/{route_id}', [MasterApiController::class, 'route_order_list'])->name('route_order_list');

//pricing_api
Route::get('pricing_plan', [MasterApiController::class, 'pricing_plan'])->name('pricing_plan');
Route::post('top_region_sale', [BankController::class, 'top_region_sale'])->name('top_region_sale');
Route::post('top_route_sale', [BankController::class, 'top_route_sale'])->name('top_route_sale');
Route::post('top_moving_product', [BankController::class, 'top_moving_product'])->name('top_moving_product');
Route::post('top_customer_sale', [BankController::class, 'top_customer_sale'])->name('top_customer_sale');
Route::post('top_non_moving_product', [BankController::class, 'top_non_moving_product'])->name('top_non_moving_product');

Route::post('top_salesman', [BankController::class, 'top_salesman'])->name('top_salesman');
Route::post('top_category', [BankController::class, 'top_category'])->name('top_category');
Route::post('product_stock_rate', [BankController::class, 'product_stock_rate'])->name('product_stock_rate');
Route::post('customer_total_outstanding_amount', [MasterApiController::class, 'customer_total_outstanding_amount'])->name('customer_total_outstanding_amount');

Route::post('top_material_group', [BankController::class, 'top_material_group'])->name('top_material_group');
Route::post('get_outstanding_route_wise', [MasterApiController::class, 'get_outstanding_route_wise'])->name('get_outstanding_route_wise');
// load_request_list
Route::get('load_request_list/{route_id}/{salesman_id}', [MasterApiController::class, 'load_request_list'])->name('load_request_list');

//device_configuration_details
Route::get('device_configuration_details/', [MasterApiController::class, 'device_configuration_details'])->name('device_configuration_details');

//trading_center_details
Route::get('trading_center_details/{id}/', [MasterApiController::class, 'trading_center_details'])->name('trading_center_details');

//route_invoice_request
//Route::get('route_invoice_request/{route_id}/{salesman}', [MasterApiController::class, 'route_invoice_request'])->name('route_invoice_request');
 
//customer plan
Route::get('customer_plan_detail',[MasterApiController::class,'customer_plan_detail'])->name('customer_plan_detail');

//customer category api
Route::get('customer_category_detail/{id}',[MasterApiController::class,'customer_category_detail'])->name('customer_category_detail');

//Expense type api
Route::get('expence_type_details',[MasterApiController::class,'expence_type_details'])->name('expence_type_details');
Route::post('expense_request',[MasterApiController::class,'expense_request'])->name('expense_request');
Route::get('route_expense_details',[MasterApiController::class,'route_expense_details'])->name('route_expense_details');

//country_details
Route::get('country_details',[MasterApiController::class,'country_details'])->name('country_details');

//city_details
Route::get('city_details',[MasterApiController::class,'city_details'])->name('city_details');

//uom_details
Route::get('uom_details',[MasterApiController::class,'uom_details'])->name('uom_details');
 
//language api
Route::get('get_language_details/{country_id}',[MasterApiController::class,'get_language_details'])->name('get_language_details');

//expense_route
Route::get('expense_route/{salesman_id}',[MasterApiController::class,'expenseRoute'])->name('expense_route');


//payment term api
Route::get('payment_term_details',[MasterApiController::class,'payment_term_details'])->name('payment_term_details');

// Discount list api
Route::get('discount_list',[MasterApiController::class, 'discount_list'])->name('discount_list');
 
//POST API

//invoice api
Route::post('/save_invoice/', [MasterApiController::class, 'save_invoice'])->name('save_invoice');
Route::post('/collection_on_direct_invoice', [MasterApiController::class, 'save_direct_invoice_collection'])->name('direct_invoice_collection');

//order save api
Route::post('/save_company_order/', [MasterApiController::class, 'save_company_order'])->name('save_company_order');
//save_pending_customer
Route::post('/save_pending_customer/', [MasterApiController::class, 'save_pending_customer'])->name('save_pending_customer');

//sales_return_save
Route::post('/sales_return_save/', [MasterApiController::class, 'sales_return_save'])->name('sales_return_save');

//invoice api
Route::post('/save_saleman_load/', [MasterApiController::class, 'save_saleman_load'])->name('save_saleman_load');

//update_load_status
Route::post('/update_load_status/', [MasterApiController::class, 'update_load_status'])->name('update_load_status');

//testing update_load_status
Route::post('/update_load_status1/', [BankController::class, 'update_load_status'])->name('update_load_status1');

//Shelf Display
Route::get('shelf_display_details/{route_id}/',[MasterApiController::class,'shelf_display_details'])->name('shelf_display_details');

//Planogram Details
Route::get('planogram_details/{route_id}/',[MasterApiController::class,'planogram_details'])->name('planogram_details');

//save_route_unload
Route::post('/save_route_unload/',[MasterApiController::class,'save_route_unload'])->name('save_route_unload');

//Asset tracking
Route::get('asset_tracking_details/{rouet_id}/',[MasterApiController::class,'asset_tracking_details'])->name('asset_tracking_details');

//comaplaint
Route::post('/complaint_save/',[MasterApiController::class,'complaint_save'])->name('complaint_save');
Route::post('/survey_save/',[MasterApiController::class,'survey_save'])->name('survey_save');

Route::post('upload_sign_delivery',[MasterApiController::class,'upload_sign_delivery'])->name('upload_sign_delivery');

//update_unload_status
Route::post('/update_unload_status/', [MasterApiController::class, 'update_unload_status'])->name('update_unload_status');


//Save route order
Route::post('/save_route_order/',[MasterApiController::class,'save_route_order'])->name('save_route_order');
Route::post('/save_route_order_update/',[MasterApiController::class,'save_route_order_update'])->name('save_route_order_update');

//Route Delivery details
Route::get('delivery_details',[MasterApiController::class,'delivery_details'])->name('delivery_details');

//Route exchange header
Route::post('/save_route_exchange/',[MasterApiController::class,'save_route_exchange'])->name('save_route_exchange');


//Route exxhange details
Route::get('/route_exchange_details/',[MasterApiController::class,'route_exchange_details'])->name('route_exchange_details');

//outstanding details
Route::post('/save_outstanding/',[MasterApiController::class,'save_outstanding'])->name('save_outstanding');

Route::get('route_outstanding_details/{route_id}',[MasterApiController::class,'route_outstanding_details'])->name('route_outstanding_details');

 //Route Collection
Route::post('/route_collection_save/',[MasterApiController::class,'route_collection_save'])->name('route_collection_save');

Route::get('route_collection_list',[MasterApiController::class,'route_collection_list'])->name('route_collection_list');

Route::Post('/customer_outstanding/',[MasterApiController::class,'customer_outstanding_save'])->name('customer_outstanding');

Route::Post('/asset_save/',[MasterApiController::class,'asset_save'])->name('asset_save');

Route::Post('/planogram_save/',[MasterApiController::class,'planogram_save'])->name('planogram_save');

//marchendising competitor
Route::Post('/save_competitor/',[MasterApiController::class,'save_competitor'])->name('save_competitor');

//marchendising Promotion Post
Route::Post('/save_promotion_post/',[MasterApiController::class,'save_promotion_post'])->name('save_promotion_post');

// save cash deposit  
Route::Post('/save_cash_deposit/',[MasterApiController::class,'save_cash_deposit'])->name('save_cash_deposit');

//save  route completion dashboard
Route::Post('/save_route_completion_dashboard/',[MasterApiController::class,'save_route_completion_dashboard'])->name('save_route_completion_dashboard');

//marchendising
Route::Post('/survey_answer_save/',[MasterApiController::class,'survey_answer_save'])->name('survey_answer_save');
Route::get('survey_details',[MasterApiController::class,'survey_details'])->name('survey_details');

//Daily Route Plan Api
Route::post('daily_route_plan',[MasterApiController::class,'daily_route_plan'])->name('daily_route_plan');

Route::post('daily_route_plan_update',[MasterApiController::class,'daily_route_plan_update'])->name('daily_route_plan_update');

// pending_customer_details

Route::get('/pending_customer_details/{type_id}/{route_id}', [MasterApiController::class, 'pending_customer_details'])->name('pending_customer_details');

//Bank Detail
Route::get('get_bank_details',[MasterApiController::class,'get_bank_details'])->name('get_bank_details');

// material master api efreis
Route::get('/material_ifris_details/{id}', [EfrisMaterialMasterController::class, 'material_ifris_details'])->name('material_ifris_details');

// all material master api efreis
Route::get('/all_material_ifris_details/', [EfrisAllMaterialMasterController::class, 'all_material_ifris_details'])->name('all_material_ifris_details');


//route invoice efris
Route::get('/route_invoice_ifris_details/{id}', [EfrisInvoiceController::class, 'route_invoice_ifris_details'])->name('route_invoice_ifris_details');

//route return efris
Route::get('/route_return_ifris_details/{id}', [EfrisReturnController::class, 'route_return_ifris_details'])->name('route_return_ifris_details');


//route return efris
Route::get('/datadisctionry/', [EfrisDataDisctionryController::class, 'datadisctionry'])->name('datadisctionry');

//stock upload efris  stock_upload_ifris_details
Route::get('/stock_upload_ifris_details/{id}', [EfrisStockUploadController::class, 'stock_upload_ifris_details'])->name('stock_upload_ifris_details');


//stock upload efris  list_t107_ifris_details
Route::get('/list_t107_ifris_details/', [EfrisListT107Controller::class, 'list_t107_ifris_details'])->name('list_t107_ifris_details');
 Route::get('/list_t108_ifris_details', [EfrisInvoiceListT108Controller::class, 'list_t108_ifris_details'])->name('list_t108_ifris_details'); 

   //update_pending_customer
Route::post('/update_pending_customer/', [MasterApiController::class, 'update_pending_customer'])->name('update_pending_customer');

 //update_customer
 Route::post('/updated_customer/', [MasterApiController::class, 'updated_customer'])->name('updated_customer'); 

 Route::get('/get_order_history/{id}', [RouteOrderController::class, 'get_api_history'])->name('get_order_history');
 Route::post('/get_daily_route_order_data', [MasterApiController::class, 'get_daily_route_order_data'])->name('get_daily_route_order_data'); 
 Route::post('/get_weekly_route_order_data', [MasterApiController::class, 'get_weekly_route_order_data'])->name('get_weekly_route_order_data'); 
 Route::post('/get_monthly_route_order_data', [MasterApiController::class, 'get_monthly_route_order_data'])->name('get_monthly_route_order_data'); 
 Route::get('/get_delivery_history/{id}', [RouteDeliveryController::class, 'delivery_history_api'])->name('get_delivery_history');
 Route::post('/get_all_route_order_data', [MasterApiController::class, 'get_all_route_order_data'])->name('get_all_route_order_data '); 
  

 Route::get('/total_daily_sales/', [MasterApiController::class, 'daily_route_wise_sells'])->name('total_daily_sales'); 
 Route::get('/total_sales/', [MasterApiController::class, 'route_wise_sells'])->name('total_sales'); 
 Route::get('/total_weekly_sales/', [MasterApiController::class, 'route_wise_sells_weakly'])->name('total_weekly_sales'); 
 Route::get('/total_monthly_sales/', [MasterApiController::class, 'route_wise_month_data'])->name('total_monthly_sales '); 
 
  

 Route::get('/get_daily_data/{route_id}', [RouteSuccessRateReportController::class, 'get_daily_data'])->name('get_daily_data '); 
 Route::get('/get_weekly_data/{route_id}', [RouteSuccessRateReportController::class, 'get_weekly_data'])->name('get_weekly_data '); 
 Route::get('/get_monthly_data/{route_id}', [RouteSuccessRateReportController::class, 'get_monthly_data'])->name('get_monthly_data ');
 
 
 //
 Route::get('/return_wise_sells_weakly', [testapi::class, 'return_wise_sells_weakly'])->name('return_wise_sells_weakly '); 

 Route::get('/shelfDisplayDetails/{id}', [MasterApiController::class, 'shelfDisplayDetails'])->name('shelfDisplayDetails'); 
 Route::get('/assign_product_Details/{id}', [MasterApiController::class, 'assign_product_Details'])->name('assign_product_Details'); 
 Route::get('/get_assign_inventry_detals/{id}', [MasterApiController::class, 'get_assign_inventry_detals'])->name('get_assign_inventry_detals'); 
 Route::post('/shelf_expiry_details', [MasterApiController::class, 'shelf_expiry_details'])->name('shelf_expiry_details'); 
 Route::post('/shelf_damage_details', [MasterApiController::class, 'shelf_damage_details'])->name('shelf_damage_details'); 
 Route::post('/daily_item_visit', [MasterApiController::class, 'daily_item_visit'])->name('daily_item_visit'); 

 Route::get('/get_route_data', [MasterApiController::class, 'get_route_data'])->name('get_route_data'); 
 
//StockInStore
Route::Post('/assign_back_inventory/',[MasterApiController::class,'tbl_assign_back_inventory'])->name('assign_back_inventory');
Route::get('/assign_tasklist/{merchandiser_id}', [MasterApiController::class, 'assign_tasklist'])->name('assign_tasklist '); 

Route::post('/update-task', [MasterApiController::class, 'complete_task'])->name('update-task '); 
Route::post('/planogram_add', [MasterApiController::class, 'planogram_add'])->name('planogram_add'); 
Route::get('/planogram_list/{merchandiser_id}', [MasterApiController::class, 'planogram_list'])->name('planogram_list'); 
 //
Route::get('/assing_task_list/{mer_id}', [MasterApiController::class, 'assing_task_list'])->name('assing_task_list'); 

Route::post('/assing_task_store', [MasterApiController::class, 'assing_task_store'])->name('assing_task_store'); 

 Route::get('/get_region', [MasterApiController::class, 'get_region'])->name('get_region');  





Route::post('/sample_save', [MasterApiController::class, 'sample_save'])->name('sample_save'); 
Route::get('/sample_report', [MasterApiController::class, 'sample_report'])->name('sample_report'); 
Route::post('/save_sample_data', [MasterApiController::class, 'save_sample_data'])->name('save_sample_data'); 
Route::post('/get_administrator_region', [MasterApiController::class, 'get_administrator_region'])->name('get_administrator_region');

Route::post('/get_customer_dashboard_kpi', [MasterApiController::class, 'get_customer_dashboard_kpi'])->name('get_customer_dashboard_kpi'); 
Route::post('/get_productivity_data', [MasterApiController::class, 'get_productivity_data'])->name('get_productivity_data'); 
Route::post('/get_customer_segment_wise', [MasterApiController::class, 'get_customer_segment_wise'])->name('get_customer_segment_wise'); 
Route::post('/active_customer_growth_trend', [MasterApiController::class, 'active_customer_growth_trend'])->name('active_customer_growth_trend'); 
Route::post('/get_daily_route_order_cancel_data', [MasterApiController::class, 'get_daily_route_order_cancel_data'])->name('get_daily_route_order_cancel_data'); 
Route::post('/get_weekly_route_order_cancel_data', [MasterApiController::class, 'get_weekly_route_order_cancel_data'])->name('get_weekly_route_order_cancel_data'); 
Route::post('/get_monthly_route_order_cancel_data', [MasterApiController::class, 'get_monthly_route_order_cancel_data'])->name('get_monthly_route_order_cancel_data'); 
Route::post('/get_all_route_order_cancel_data', [MasterApiController::class, 'get_all_route_order_cancel_data'])->name('get_all_route_order_cancel_data'); 
Route::post('/route_productivity_rate_weakly', [MasterApiController::class, 'route_productivity_rate_weakly'])->name('route_productivity_rate_weakly'); 
Route::post('/route_success_rate_weakly', [MasterApiController::class, 'route_success_rate_weakly'])->name('route_success_rate_weakly'); 
Route::post('/planned_visit_weakly', [MasterApiController::class, 'planned_visit_weakly'])->name('planned_visit_weakly'); 
Route::post('/pending_visit_weakly', [MasterApiController::class, 'pending_visit_weakly'])->name('pending_visit_weakly'); 
Route::post('/outlet_closed_weakly', [MasterApiController::class, 'outlet_closed_weakly'])->name('outlet_closed_weakly'); 
Route::post('/outlet_sold_weakly', [MasterApiController::class, 'outlet_sold_weakly'])->name('outlet_sold_weakly'); 
Route::post('/planned_outlet_weakly', [MasterApiController::class, 'planned_outlet_weakly'])->name('planned_outlet_weakly'); 
 Route::get('/payment_collection_route/{route_id}', [MasterApiController::class, 'payment_collection_route'])->name('payment_collection_route');

Route::post('/payment_collection_date', [MasterApiController::class, 'payment_collection_date'])->name('payment_collection_date');
Route::post('/new_daily_route_wise_sells', [MasterApiController::class, 'new_daily_route_wise_sells'])->name('new_daily_route_wise_sells'); 
Route::post('/new_weekly_route_wise_sells', [MasterApiController::class, 'new_weekly_route_wise_sells'])->name('new_weekly_route_wise_sells'); 
Route::post('/new_monthly_route_wise_sells', [MasterApiController::class, 'new_monthly_route_wise_sells'])->name('new_monthly_route_wise_sells'); 
Route::post('/new_defaults_total_sells', [MasterApiController::class, 'new_defaults_total_sells'])->name('new_defaults_total_sells'); 
Route::post('/get_route_delivery_stock_data', [MasterApiController::class, 'get_route_delivery_stock_data'])->name('get_route_delivery_stock_data'); 
Route::post('/comaplaint_management_api', [MasterApiController::class, 'comaplaint_management_api'])->name('comaplaint_management_api'); 

Route::post('/get_administrator_route', [MasterApiController::class, 'get_administrator_route'])->name('get_administrator_route');

Route::post('/get_administrator_customer_list', [MasterApiController::class, 'get_administrator_customer_list'])->name('get_administrator_customer_list');

Route::get('/get_comaplaint_management_api_list', [MasterApiController::class, 'get_comaplaint_management_api_list'])->name('get_comaplaint_management_api_list'); 
Route::post('/get_administrator_route_order_list', [MasterApiController::class, 'get_administrator_route_order_list'])->name('get_administrator_route_order_list'); 
Route::post('/get_administrator_route_collection_list', [MasterApiController::class, 'get_administrator_route_collection_list'])->name('get_administrator_route_collection_list'); 
Route::post('/get_administrator_route_return_order_list', [MasterApiController::class, 'get_administrator_route_return_order_list'])->name('get_administrator_route_return_order_list'); 
Route::post('/get_administrator_route_expense_list', [MasterApiController::class, 'get_administrator_route_expense_list'])->name('get_administrator_route_expense_list'); 
Route::post('/get_administrator_route_order_pagination_list', [MasterApiController::class, 'get_administrator_route_order_pagination_list'])->name('get_administrator_route_order_pagination_list'); 
Route::post('/get_administrator_route_order_details_list', [MasterApiController::class, 'get_administrator_route_order_details_list'])->name('get_administrator_route_order_details_list'); 
Route::post('/get_administrator_route_collection_details_list', [MasterApiController::class, 'get_administrator_route_collection_details_list'])->name('get_administrator_route_collection_details_list'); 
Route::post('/get_brand_wise_dashboard', [MasterApiController::class, 'get_brand_wise_dashboard'])->name('get_brand_wise_dashboard');
Route::post('/get_material_group_wise_dashboard', [MasterApiController::class, 'get_material_group_wise_dashboard'])->name('get_material_group_wise_dashboard');

Route::get('/current_app_version_base', [MasterApiController::class, 'current_app_version_base'])->name('current_app_version_base');
Route::post('/get_daily_sales', [MasterApiController::class, 'get_daily_sales'])->name('get_daily_sales');

Route::post('/get_administrator_route_invoice_list', [MasterApiController::class, 'get_administrator_route_invoice_list'])->name('get_administrator_route_invoice_list');
Route::post('/get_administrator_route_invoice_details_list', [MasterApiController::class, 'get_administrator_route_invoice_details_list'])->name('get_administrator_route_invoice_details_list');
Route::post('/get_administrator_salesman_list', [MasterApiController::class, 'get_administrator_salesman_list'])->name('get_administrator_salesman_list');
Route::post('/get_administrator_vehicle_list', [MasterApiController::class, 'get_administrator_vehicle_list'])->name('get_administrator_vehicle_list');
Route::post('/get_administrator_pricing_plan_list', [MasterApiController::class, 'get_administrator_pricing_plan_list'])->name('get_administrator_pricing_plan_list');
Route::get('discount_list/{country}',[MasterApiController::class, 'discount_list'])->name('discount_list');