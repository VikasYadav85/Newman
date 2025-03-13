


<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerDashboard;
use App\Http\Controllers\RouteDashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ClientController;  
use App\Http\Controllers\SyncEfrisStockLedgerController; 
use App\Http\Controllers\OrderAnalysisDashboardController; 
use App\Http\Controllers\MRPTypeController; 
use App\Http\Controllers\NotificationController; 
use App\Http\Controllers\CreditNoteinvoice1Controller;  

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\RouteDiscountReportController;
use App\Http\Controllers\SalesAreaController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\SalesmanController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\MaterialMasterController;
use App\Http\Controllers\PricingPlanController;
use App\Http\Controllers\SalesTargetController;
use App\Http\Controllers\TaxationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StockAdjustController;
use App\Http\Controllers\CompanyTypeController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\SubRegionController;
use App\Http\Controllers\CustomerTypeController;
use App\Http\Controllers\CustomerCategoryController;
use App\Http\Controllers\VehicleBrandController;
use App\Http\Controllers\VehicleTypeController;
use App\Http\Controllers\SalesmanTypeController;
use App\Http\Controllers\UnitOfMeasurementController;
use App\Http\Controllers\UnitConversionController;
use App\Http\Controllers\MaterialCategoryController;
use App\Http\Controllers\SalesTargetTypeController;
use App\Http\Controllers\DiscountTypeController;
use App\Http\Controllers\ExpenseTypeController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\BrandTypeController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PaymentTermController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ManageCodeController;
use App\Http\Controllers\TradingCenterController;
use App\Http\Controllers\SupplierTypeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SalesmanInvoiceController;
use App\Http\Controllers\SalesmanUnloadController;
use App\Http\Controllers\SalesmanLoadController;
use App\Http\Controllers\ReturnSalesController;
use App\Http\Controllers\OutstandingController;
use App\Http\Controllers\CreditCollectionController;
use App\Http\Controllers\SalesmanTargetController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\RouteExpensesController;
use App\Http\Controllers\CompanyExpensesController;
use App\Http\Controllers\CompetitorManagementController;
use App\Http\Controllers\CompanyDeliveryController;
use App\Http\Controllers\SurveysController;
use App\Http\Controllers\QuestionsController;
use App\Http\Controllers\SurveysDataController;
use App\Http\Controllers\CompanyInvoiceController;
use App\Http\Controllers\CompanyCreditNoteController;
use App\Http\Controllers\CompanyColletionController;
use App\Http\Controllers\CompanyOutstandingController;
use App\Http\Controllers\CompanyStockTransferController;
use App\Http\Controllers\OutletExpenseController;
use App\Http\Controllers\OutletStockTransferController;
use App\Http\Controllers\CounterSalesController;
use App\Http\Controllers\OutletStockReportController;
use App\Http\Controllers\OutletStockTransferReportController;
use App\Http\Controllers\DataSetupController;
use App\Http\Controllers\DeviceConfigurationController;
use App\Http\Controllers\EmailConfigurationController;
use App\Http\Controllers\CustomerVisitPlanController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\RouteSuccessRateReportController;
use App\Http\Controllers\UserPermissionController;
use App\Http\Controllers\SalesHierarchyController;
use App\Http\Controllers\AdvancePaymentController;
use App\Http\Controllers\SalesmanPerformanceController;
use App\Http\Controllers\RoutePerformanceController;
use App\Http\Controllers\MaterialPerformanceController;
use App\Http\Controllers\ReturnReportController;
use App\Http\Controllers\StockVisibilityController;
use App\Http\Controllers\PendingOrderController;
use App\Http\Controllers\CompanyOutstandingReportController;
use App\Http\Controllers\RouteOutstandingController;
use App\Http\Controllers\CompanyExpensesReportController;
use App\Http\Controllers\RouteExpensesReportController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\ShelfDisplayController;
use App\Http\Controllers\PlanogramController;
use App\Http\Controllers\PlanogramPostController;
use App\Http\Controllers\CommissionRangeController;
use App\Http\Controllers\AssetTrackingController;
use App\Http\Controllers\AssetPostController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PromotionalPostController;
use App\Http\Controllers\AssignInventoryController;
use App\Http\Controllers\WarehoueStockController;
use App\Http\Controllers\ReasonController;
use App\Http\Controllers\BTStructureController; 
use App\Http\Controllers\ImportExportController;  
use App\Http\Controllers\CompanySalesReportController; 
use App\Http\Controllers\AsignMaterialController;
use App\Http\Controllers\CompanyReturnReportController;
use App\Http\Controllers\CreditNoteReportController;
use App\Http\Controllers\RouteReturnSalesReportController;
use App\Http\Controllers\OutletSalesReportController;
use App\Http\Controllers\CompanyCustomerStatementReportController;
use App\Http\Controllers\RouteMaterialPerformanceController;
use App\Http\Controllers\MaterialCategoryNewController;
use App\Http\Controllers\OutletExpenseReportController;
use App\Http\Controllers\OutletReturnsSales;
use App\Http\Controllers\PendingCutomerController;
use App\Http\Controllers\PendingCustomerReportController;
use App\Http\Controllers\OutletReturnSalesReportController;
use App\Http\Controllers\RouteOrderController;
use App\Http\Controllers\RouteDeliveryController;
use App\Http\Controllers\RouteExchangeController;
use App\Http\Controllers\VendorPaymentController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\GoodReceiptNoteController;
use App\Http\Controllers\PurchaseOutstandingController;
use App\Http\Controllers\PurchaseInvoiceVerificationController;
use App\Http\Controllers\PlanogramPostGalleryController;
use App\Http\Controllers\AssetPostGalleryController;
use App\Http\Controllers\AssetCategoryController;
use App\Http\Controllers\AssetMasterController;
use App\Http\Controllers\TrackAssetReportController; 
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\CompetitorController;
use App\Http\Controllers\DistributionOrgStructureController;
use App\Http\Controllers\TripReportController;
use App\Http\Controllers\DeviceEnrollmentController;
use App\Http\Controllers\DeviceAllotmentController;
use App\Http\Controllers\ReturnOrderController;
use App\Http\Controllers\MasterPromotionController;
use App\Http\Controllers\CompanyCounterSalesController;
use App\Http\Controllers\HtmlPageController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\PurchaseDebitNoteController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\SalesOrderReportController;
use App\Http\Controllers\RouteExchangeReportController;
use App\Http\Controllers\CompanyReturnOrderReportController;
use App\Http\Controllers\RouteTransactionSalesInvoiceReportController; 
use App\Http\Controllers\ChartOfAccountController; 
use App\Http\Controllers\GLMasterController; 
use App\Http\Controllers\CostCenterController;
use App\Http\Controllers\AccountGroupController; 
use App\Http\Controllers\AccountSubGroupController; 
use App\Http\Controllers\BudgetAllocationController; 
use App\Http\Controllers\PICountController;
use App\Http\Controllers\AccountTypeController; 
use App\Http\Controllers\OutletCreditNoteController; 
use App\Http\Controllers\SalesInvoiceReportController; 
use App\Http\Controllers\CounterSalesReportController; 
use App\Http\Controllers\CompanyReturnByValueReportController; 
use App\Http\Controllers\CompanyReturnByVolumeReportController; 
use App\Http\Controllers\CompanySalesByValueReportController; 
use App\Http\Controllers\CompanyCreditNoteReportController; 
use App\Http\Controllers\CompanySalesByVolumeReportController;
use App\Http\Controllers\StockRequestReportController; 
use App\Http\Controllers\SalesByValueRouteReportController; 
use App\Http\Controllers\OutletExpensesReportController; 
use App\Http\Controllers\AdminExpensesReportController; 
use App\Http\Controllers\ExpenseBySalesmanController;
use App\Http\Controllers\MonthlyExpenseReportController; 
use App\Http\Controllers\ExpenseByRouteController; 
use App\Http\Controllers\SalesByValueReportController; 
use App\Http\Controllers\SalesByVolumeReportController; 
use App\Http\Controllers\BrandPerformanceReportController; 
use App\Http\Controllers\RouteReturnSalesByValueReportController; 
use App\Http\Controllers\RouteReturnSalesByVolumeReportController; 
use App\Http\Controllers\MaterialCategoryCompanyReportController; 
use App\Http\Controllers\RegionPerformanceReportController;   
use App\Http\Controllers\RouteBrandPerformanceReportController; 
use App\Http\Controllers\SubRegionPerformanceReportController; 
use App\Http\Controllers\MaterialCategoryRouteReportController; 
use App\Http\Controllers\RouteSubRegionPerformanceReportController; 
use App\Http\Controllers\RegionPerformanceRouteReportController; 
use App\Http\Controllers\CustomerSegmentPerformanceRouteReportController; 
use App\Http\Controllers\RoutePerformanceReportController; 
use App\Http\Controllers\MaterialPerformanceReportController;   
use App\Http\Controllers\SalesmanPerformanceRouteReportController; 
use App\Http\Controllers\AssetManageController; 
use App\Http\Controllers\AssetLocationController; 
use App\Http\Controllers\SitesController; 
use App\Http\Controllers\FormCategoryController; 
use App\Http\Controllers\AssetCompanyController;    
use App\Http\Controllers\AssetClassController; 
use App\Http\Controllers\AssetsCategoryController;  
use App\Http\Controllers\AssetDepartmentController;  
use App\Http\Controllers\AssetDepreciatonController;  
use App\Http\Controllers\AssetMaintenanceScheduleController;   
use App\Http\Controllers\AssetMaintenanceTypeController;   
use App\Http\Controllers\MaintenanceChecklistController;   
use App\Http\Controllers\DistributorStockReportController;   
use App\Http\Controllers\DepreciationController;   
use App\Http\Controllers\AssetBinLocationController;   
use App\Http\Controllers\SparePartMasterController;   
use App\Http\Controllers\WarehouseStockReportController;   
use App\Http\Controllers\VanStockReportController;   
use App\Http\Controllers\DiscountPriorityController;
use App\Http\Controllers\StockByRegionReportController; 
use App\Http\Controllers\FastMovingProductController;
use App\Http\Controllers\NonMovingProductController;
use App\Http\Controllers\SlowMovingProductReportController;
use App\Http\Controllers\AssetEmployeeController;  
use App\Http\Controllers\AssetMaintenanceStatusController; 
use App\Http\Controllers\AssetCheckTypeController; 
use App\Http\Controllers\InspectionTypeController; 
use App\Http\Controllers\PmServiceController; 
use App\Http\Controllers\AssetDailyInspectionController; 
use App\Http\Controllers\AssetAssignToLocationController; 
use App\Http\Controllers\CheckOutController; 
use App\Http\Controllers\AssetCheckInController; 
use App\Http\Controllers\AssetReservationController; 
use App\Http\Controllers\AssetTransferController; 
use App\Http\Controllers\AssetsTransfersController; 
use App\Http\Controllers\SendForRepairController; 
use App\Http\Controllers\AssetRepairReturnController; 
use App\Http\Controllers\AssetDisposalCodeController; 
use App\Http\Controllers\AssetDisposalRequestController; 
use App\Http\Controllers\DisposalCheckOutController; 
use App\Http\Controllers\StockReservationController; 
use App\Http\Controllers\IssueReservationController; 
use App\Http\Controllers\ReverseIssuanceController; 
use App\Http\Controllers\AssetDaillyInspectionMaintainanceController; 
use App\Http\Controllers\AssetMaintenanceRequestController; 
use App\Http\Controllers\StockLedgerReportController; 
use App\Http\Controllers\CustomerLedgerReportController; 
use App\Http\Controllers\FinancialYearController; 
use App\Http\Controllers\JournalEntryController; 
use App\Http\Controllers\ReversalJournalEntryController; 
use App\Http\Controllers\DebitNoteCustomerController; 
use App\Http\Controllers\DebitNoteVendorController; 
use App\Http\Controllers\CreditNoteCustomerController; 
use App\Http\Controllers\TestController; 
use App\Http\Controllers\CreditNoteController; 
use App\Http\Controllers\FinanceTrailBalanceController; 
use App\Http\Controllers\FinanceBalanceSheetController; 
use App\Http\Controllers\FinanceChartAccountController; 
use App\Http\Controllers\DisplayGLBalancesController; 
use App\Http\Controllers\OpeningBalanceController; 
use App\Http\Controllers\SquReportController; 
use App\Http\Controllers\FinanceProfitAndLossController; 
use App\Http\Controllers\TaskListController;
use App\Http\Controllers\BankPostingTransaction;
use App\Http\Controllers\AssignTasklistController;
use App\Http\Controllers\ReverseBankPostingController;  
use App\Http\Controllers\FinanceCustomerStatementController;
use App\Http\Controllers\CustomerVisitReportController;
use App\Http\Controllers\FinanceVenderStatementController;
use App\Http\Controllers\FinanceAdvancePaymentController;
use App\Http\Controllers\CashDepositController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\FinanceVatInputOutputController;
use App\Http\Controllers\EfrisController;
use App\Http\Controllers\PurchaseReturnDeliveryNoteController;
use App\Http\Controllers\EfrisInvoiceListController;
use App\Http\Controllers\EfrisInvoiceIdListController;
use App\Http\Controllers\EfrisCreditNoteController;
use App\Http\Controllers\UpdatedCustomerController; 
use App\Http\Controllers\LoadingSheetController; 
use App\Http\Controllers\RouteOrderReportController;
use App\Http\Controllers\RouteSalesSummeryReportController;
use App\Http\Controllers\RouteSalesSummeryReportByTripController;
use App\Http\Controllers\MaterialRequirmentController;
use App\Http\Controllers\TripstockreconcialiationController; 
use App\Http\Controllers\MovingAverageReportController; 
use App\Http\Controllers\TotalInvoiceReportController; 
use App\Http\Controllers\TotalReturnReportController; 
use App\Http\Controllers\TotalSaleReportController; 
use App\Http\Controllers\MaterialWiseSaleReportController;   
use App\Http\Controllers\AssetMasterReportController; 
use App\Http\Controllers\AssetByLocationReportController; 
use App\Http\Controllers\AssetEmployeeReportController; 
use App\Http\Controllers\AssetSitesReportController; 
use App\Http\Controllers\AssetDashboardController; 
use App\Http\Controllers\AssetCheckOutReportController; 
use App\Http\Controllers\PurchaseInfoRecordController; 
use App\Http\Controllers\CurrencyConversionController; 
use App\Http\Controllers\ProjectMasterController; 
use App\Http\Controllers\ProjectTypeController;  
use App\Http\Controllers\MaintenanceRequestController;  
use App\Http\Controllers\AssetWorkOrderClosureController;    
use App\Http\Controllers\AssetWorkOrderController;   
use App\Http\Controllers\ProjectExpnesesController;   
use App\Http\Controllers\ProjectTaskController;   
use App\Http\Controllers\ProjectEmployeesController;   
use App\Http\Controllers\ProjectLocationController;   
use App\Http\Controllers\RoutingController; 
use App\Http\Controllers\WorkCenterController;   
use App\Http\Controllers\BillOfMaterialController;   
use App\Http\Controllers\ProductionOrderController;  
use App\Http\Controllers\PlantController;   
use App\Http\Controllers\FGController;
use App\Http\Controllers\FGStockController;   
use App\Http\Controllers\TargetReportController;   
use App\Http\Controllers\WarehouseStockRequestController;   

use App\Http\Controllers\PurchaseRequisitionController;   
use App\Http\Controllers\AssetProcessController;        
use App\Http\Controllers\AssetPostsController;  
use App\Http\Controllers\BatchsetupController;   
use App\Http\Controllers\BankReconciliationController;   
use App\Http\Controllers\BankReconciliationReportController;   
use App\Http\Controllers\ProjectTaskOverviewController;   
use App\Http\Controllers\ProjectSummeryReportController;   
use App\Http\Controllers\PurchasequotationController;   
use App\Http\Controllers\HrOrgStructureController;   
use App\Http\Controllers\SiftScheduleController;   
use App\Http\Controllers\HRdepartmentController;   
use App\Http\Controllers\DesignationController;   
use App\Http\Controllers\GradeController;   
use App\Http\Controllers\EarningdeductionController;   
use App\Http\Controllers\TaxSetupController;   
use App\Http\Controllers\LeaveTypeController;   
use App\Http\Controllers\LeaveApplicationController;   
use App\Http\Controllers\HolidayCalendarController;   
use App\Http\Controllers\LeaveapplicationSelfController;      
use App\Http\Controllers\LeaveBalanceController;   
use App\Http\Controllers\HrEmployeesController;      
use App\Http\Controllers\ProcessaAttendanceController;      
use App\Http\Controllers\UpdateAttendanceController;      
use App\Http\Controllers\PrintAttendanceController;      
use App\Http\Controllers\PostAttendanceController;      
use App\Http\Controllers\EmployeeSalaryPayrollController;      
use App\Http\Controllers\AdvancePayableController;  
use App\Http\Controllers\CostCollectorController;      
use App\Http\Controllers\TextNfssController;      
use App\Http\Controllers\Sampleproduct;      
use App\Http\Controllers\OrderreportController;      
use App\Http\Controllers\DailyProductionSfgController;      
use App\Http\Controllers\DailyProductionFgController;      
use App\Http\Controllers\DamageCostAnalysisController;      
use App\Http\Controllers\MaterialConsumptionController;      
use App\Http\Controllers\ProductionCostAnalysisController;      
use App\Http\Controllers\SamplereportController;      
use App\Http\Controllers\ProcessSalaryController;        
use App\Http\Controllers\CostcenterwisebugetController;      
use App\Http\Controllers\MonthwisebudgetController;      
use App\Http\Controllers\YearlywisebudgetController;        
use App\Http\Controllers\BudgetSupplementController;        
use App\Http\Controllers\SalesmanAttendanceController;        
use App\Http\Controllers\MRNController;        
use App\Http\Controllers\CustomerAegingReportController; 
use App\Http\Controllers\Aeging1to90ReportController;                  
use App\Http\Controllers\AegingReportController;        
use App\Http\Controllers\VendorAegingReportController;        
use App\Http\Controllers\PurchaseReportController;        
use App\Http\Controllers\RouteWarehoueStockController;        
use App\Http\Controllers\PurchaseRegisterReportController;  
use App\Http\Controllers\ComplaintManagementController;  
use App\Http\Controllers\ComplainttypeController;  
 

use App\Http\Middleware\LoginRolePermisson;
  
 Route::get('/test', [TestController::class, 'test'])->name('test');
/*  
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('login');
});
*/


//Clear route cache
Route::get('/cache-clear', function() {
  \Artisan::call('cache:clear');
  \Artisan::call('view:clear');
  \Artisan::call('optimize:clear');
  return redirect()->back()->with('system-cache-clear', 'System Cache Cleared Successfully !!');
});
 
//login Controller
Route::get('/', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/authenticate', [LoginController::class, 'index'])->name('authenticate');

//Profile Page
Route::get('/profile', [HtmlPageController::class, 'list'])->name('profile');  
Route::post('/reset_password/{id}', [HtmlPageController::class, 'reset'])->name('reset_password');  


Route::middleware([LoginRolePermisson::class])->group(function () {
  // Efris Controller
  Route::get('/efris_invoice_list', [EfrisInvoiceListController::class, 'list'])->name('efris_invoice_list'); 
  Route::get('/list_t107_ifris_details/{fromdate}/{todate}', [EfrisInvoiceListController::class, 'list_t107_ifris_details'])->name('list_t107_ifris_details');
  
  Route::get('/efris_invoice_id_list', [EfrisInvoiceIdListController::class, 'list'])->name('efris_invoice_id_list'); 
  Route::get('/list_t108_ifris_details/{invoice}', [EfrisInvoiceIdListController::class, 'list_t108_ifris_details'])->name('list_t108_ifris_details'); 
  Route::get('/efris_route_invoice_return/{mat_id}', [EfrisInvoiceIdListController::class, 'efris_route_invoice_return'])->name('efris_route_invoice_return'); 
  Route::post('/efris_invoice_id_store', [EfrisInvoiceIdListController::class, 'efris_invoice_id_store'])->name('efris_invoice_id_store'); 
  
  Route::get('/efris_credit_note_list', [EfrisCreditNoteController::class, 'list'])->name('efris_credit_note_list'); 
  Route::get('/crdit_note_t111_ifris_details/{fromdate}/{todate}', [EfrisCreditNoteController::class, 'crdit_note_t111_ifris_details'])->name('crdit_note_t111_ifris_details');
  Route::get('/crdit_note_t114_ifris_details/{mat_id}/{orinvoice}', [EfrisCreditNoteController::class, 'crdit_note_t114_ifris_details'])->name('crdit_note_t114_ifris_details');
  Route::get('/efris_credit_note_pdf/{id}', [EfrisCreditNoteController::class, 'efris_credit_note_pdf'])->name('efris_credit_note_pdf');
  Route::get('/efris_credit_note_view/{id}', [EfrisCreditNoteController::class, 'efris_credit_note_view'])->name('efris_credit_note_view');
  Route::get('/stock_sync_and_finance/{id}/{credit_note_fdn}', [EfrisCreditNoteController::class, 'stock_sync_and_finance'])->name('stock_sync_and_finance');

  //Project Master Controller
  
Route::get('/project_master_list',[ProjectMasterController::class,'list'])->name('project_master_list');  
Route::get('/project_master_list_ajax',[ProjectMasterController::class,'project_master_list_ajax'])->name('project_master_list_ajax');  
Route::post('/project_master_store',[ProjectMasterController::class,'save'])->name('project_master_store');   
Route::get('/project_master',[ProjectMasterController::class,'add'])->name('project_master');  
Route::get('/project_master_edit/{id}',[ProjectMasterController::class,'edit'])->name('project_master_edit');  
Route::get('/project_master_view/{id}',[ProjectMasterController::class,'view'])->name('project_master_view');  

//Project Type Controller
Route::get('/project_type_list',[ProjectTypeController::class,'list'])->name('project_type_list');  
Route::post('/project_type_store',[ProjectTypeController::class,'save'])->name('project_type_store');   
Route::get('/project_type',[ProjectTypeController::class,'add'])->name('project_type');  
Route::get('/project_type/{id}',[ProjectTypeController::class,'edit'])->name('project_type/{id}');   
Route::get('/project_type_list_ajax',[ProjectTypeController::class,'project_type_list_ajax'])->name('project_type_list_ajax');  

  //EfrisController
// stock ledger report SyncEfrisStockLedgerController
Route::get('/get_warehouse_stock_ledger/{all_get_distributors}',[SyncEfrisStockLedgerController::class,'get_warehouse'])->name('get_warehouse_stock_ledger'); 
Route::get('/get_material_type_stock_ledger',[SyncEfrisStockLedgerController::class,'get_material_type'])->name('get_material_type_stock_ledger'); 
   
Route::get('/sync_efris_stock_ledger',[SyncEfrisStockLedgerController::class,'list'])->name('sync_efris_stock_ledger');  
Route::get('/get_stock_ledger_brand/{all_type}',[SyncEfrisStockLedgerController::class,'get_brand'])->name('get_stock_ledger_brand'); 
//Route::get('/get_warehouse_stock_material_group/{all_type}',[SyncEfrisStockLedgerController::class,'get_material_group'])->name('get_warehouse_stock_material_group'); 
Route::get('/get_stock_ledger_material/{all_brand}',[SyncEfrisStockLedgerController::class,'get_material'])->name('get_stock_ledger_material'); 
Route::get('/stock_ledger_reports_lists/{distributor}/{warehouse}/{type}/{brand}/{material}/{fromdate}/{todate}',[SyncEfrisStockLedgerController::class,'stock_ledger_report_lists'])->name('stock_ledger_reports_lists'); 
Route::post('/stock_ledger_report_exports',[SyncEfrisStockLedgerController::class,'stock_ledger_report_exports'])->name('stock_ledger_report_exports'); 
 
  //LoadingSheetController report
  Route::get('/loading_sheet_report', [LoadingSheetController::class, 'list'])->name('loading_sheet_report'); 
  Route::post('/get_loading_sheet_report_export',[LoadingSheetController::class,'loading_export'])->name('get_loading_sheet_report_export');       
  Route::get('/loading_sheet_roport_list/{sales_areas}/{route}/{fromdate}/{todate}', [LoadingSheetController::class, 'loading_sheet_roport_list'])->name('loading_sheet_roport_list'); 
  Route::get('/loading_sheet_roport_pdf/{sales_areas}/{route}/{fromdate}/{todate}', [LoadingSheetController::class, 'loading_sheet_roport_pdf'])->name('loading_sheet_roport_pdf'); 
  Route::post('/loading_sheet_export_pdf',[LoadingSheetController::class,'loading_sheet_export_pdf'])->name('loading_sheet_export_pdf');       
Route::get('/get_loading_report_pop/{route}/{fromdate}/{todate}/{material_id}/{sales_area}',[LoadingSheetController::class,'get_loading_report_pop'])->name('get_loading_report_pop');  
Route::get('/get_routes/{sales_areas}', [LoadingSheetController::class, 'get_routes'])->name('get_routes'); 

// purchase return test route 
Route::get('/purchase_return', [PurchaseReturnController::class, 'add'])->name('purchase_return');
Route::get('/get_distributor_warehouse_list/{distibutor}', [PurchaseReturnController::class, 'get_counter_sells_outlet_warehouse_list'])->name('get_distributor_warehouse_list');  
Route::get('/purchaseorder_get_tin_no/{id}', [PurchaseReturnController::class, 'order_get_supplier_tin'])->name('purchaseorder_get_tin_no'); 
Route::get('/return_get_material_detailsUom/{id}/{row}', [PurchaseReturnController::class, 'get_material_detailsUom1'])->name('return_get_material_detailsUom');
Route::get('/return_get_material_price/{id}/{val}', [PurchaseReturnController::class, 'get_material_price'])->name('return_get_material_price');
Route::get('/return_get_material_alt_packing_size/{id}/{val}', [PurchaseReturnController::class, 'material_alt_packing_size'])->name('return_get_material_alt_packing_size');
Route::get('/return_get_material_p', [PurchaseReturnController::class, 'get_material_purchase'])->name('return_get_material_p');
Route::get('/return_order_get_resion/{id}', [PurchaseReturnController::class, 'get_resions'])->name('return_order_get_resion');
Route::get('/purchase_return_pdf/{id}', [PurchaseReturnController::class, 'purchase_return_pdf'])->name('purchase_return_pdf');
Route::get('/purchase_return_export/{id}', [PurchaseReturnController::class, 'purchase_return_export'])->name('purchase_return_export');

Route::post('/cancel_p_return', [PurchaseReturnController::class, 'cancel_p_return'])->name('cancel_p_return');
Route::get('/p_return_approval/{id}', [PurchaseReturnController::class, 'p_return_approval'])->name('p_return_approval');

Route::post('/purchase_return_store', [PurchaseReturnController::class, 'save'])->name('purchase_return_store');  
Route::get('/purchase_return_list_ajax', [PurchaseReturnController::class, 'purchase_return_list_ajax'])->name('purchase_return_list_ajax');  
Route::get('/purchase_return_list', [PurchaseReturnController::class, 'list'])->name('purchase_return_list');  
Route::get('/purchase_return_view/{id}', [PurchaseReturnController::class, 'view'])->name('purchase_return_view');   
Route::get('/get_supplier_purchase_return/{id}', [PurchaseReturnController::class, 'get_supplier_purchase_return'])->name('get_supplier_purchase_return');   
Route::get('/get_material_purchase_return/{warehouse}', [PurchaseReturnController::class, 'get_material_purchase_return'])->name('get_material_purchase_return');  
Route::get('/get_return_type_material_data/{return_type_id}', [PurchaseReturnController::class, 'get_return_type_material_data'])->name('get_return_type_material_data');
Route::get('/get_available_stock_material_data/{material_id}/{return_type_id}/{warehouse}', [PurchaseReturnController::class, 'get_available_stock_material_data'])->name('get_available_stock_material_data');
Route::get('/check_availbl_stock_purchase_return/{warehouse}/{id}/{val}/{return_type_id}', [PurchaseReturnController::class, 'check_availbl_stock_purchase_return'])->name('check_availbl_stock_purchase_return');
// PurchaseReturnDeliveryNoteController
Route::get('/purchase_return_delivery', [PurchaseReturnDeliveryNoteController::class, 'add'])->name('purchase_return_delivery'); 
Route::get('/purchase_return_delivery_list', [PurchaseReturnDeliveryNoteController::class, 'list'])->name('purchase_return_delivery_list'); 
Route::get('/purchase_return_delivery_list_ajax', [PurchaseReturnDeliveryNoteController::class, 'purchase_return_delivery_list_ajax'])->name('purchase_return_delivery_list_ajax'); 
Route::post('/purchase_return_delivery_store', [PurchaseReturnDeliveryNoteController::class, 'store'])->name('purchase_return_delivery_store');   
//Route::get('/purchase_return_delivery', [PurchaseReturnDeliveryNoteController::class, 'add_purchase_return_delivery'])->name('purchase_return_delivery'); 
//Route::get('/purchase_return_delivery', [PurchaseReturnDeliveryNoteController::class, 'add_purchase_return_delivery'])->name('purchase_return_delivery'); 
//Route::get('/purchase_return_delivery', [PurchaseReturnDeliveryNoteController::class, 'add_purchase_return_delivery'])->name('purchase_return_delivery'); 

//Dashboard URL
// Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Route::get('/analytics', [AnalyticsController::class, 'indexa'])->name('analytics');
//Dashboard URL
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('get_warehouse_for_dashbord/{distID}', [DashboardController::class, 'get_warehouse'])->name('get_warehouse_for_dashbord');
Route::get('/analytics', [AnalyticsController::class, 'indexa'])->name('analytics');
Route::get('/dashboard_variation', [DashboardController::class, 'indexB'])->name('dashboard_variation');
Route::get('/fetch_today_invoice_dashboard/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_today_invoice_dashboard'])->name('fetch_today_invoice_dashboard');
Route::get('/fetch_today_return_dashboard/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_today_return_dashboard'])->name('fetch_today_return_dashboard');

Route::get('/fetch_total_invoice_dashboard/{from_date}/{to_date}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_total_invoice_dashboard'])->name('fetch_total_invoice_dashboard');
Route::get('/fetch_total_return_dashboard/{from_date}/{to_date}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_total_return_dashboard'])->name('fetch_total_return_dashboard');
Route::get('/fetch_total_collection_dashboard/{from_date}/{to_date}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_total_collection_dashboard'])->name('fetch_total_collection_dashboard');
 
Route::get('/fetch_today_collection_dashboard/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_today_collection_dashboard'])->name('fetch_today_collection_dashboard');
Route::get('/fetch_total_brand_dashboard/{from_date}/{to_date}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_total_brand_dashboard'])->name('fetch_total_brand_dashboard'); 
Route::get('/fetch_total_material_group_dashboard/{from_date}/{to_date}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_total_material_group_dashboard'])->name('fetch_total_material_group_dashboard'); 
Route::get('/fetch_total_region_dashboard/{from}/{todate}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_total_region_dashboard'])->name('fetch_total_region_dashboard');  

Route::get('/fetch_total_count_collection_dashboard/{from_date}/{to_date}/{all_distributor}/{all_warehouse}', [DashboardController::class, 'fetch_total_count_collection_dashboard'])->name('fetch_total_count_collection_dashboard'); 
Route::get('/fetch_total_count_pending_collection_dashboard/{from_date}/{to_date}/{all_distributor}/{all_warehouse}', [DashboardController::class, 'fetch_total_count_pending_collection_dashboard'])->name('fetch_total_count_pending_collection_dashboard'); 

Route::get('/sales_year_chart_dashboard/{year}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'sales_year_chart_dashboard'])->name('sales_year_chart_dashboard');  

Route::get('/sales_region_pi_chart_dashboard/{from}/{todate}/{region}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{flag}', [DashboardController::class, 'sales_region_pi_chart_dashboard'])->name('sales_region_pi_chart_dashboard');  

Route::get('/sales_region_month_chart_dashboard/{year}/{region}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{flag}', [DashboardController::class, 'sales_region_month_chart_dashboard'])->name('sales_region_month_chart_dashboard'); 

Route::get('/sales_customer_segment_month_chart_dashboard/{year}/{customer_segment}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{flag}', [DashboardController::class, 'sales_customer_segment_month_chart_dashboard'])->name('sales_customer_segment_month_chart_dashboard'); 

/* Route::get('/sales_region_month_chart_dashboard/{year}/{region}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}', [DashboardController::class, 'sales_region_month_chart_dashboard'])->name('sales_region_month_chart_dashboard'); 
 */
Route::get('/sales_mat_group_month_chart_dashboard/{year}/{mat_group_id}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{flag}', [DashboardController::class, 'sales_mat_group_month_chart_dashboard'])->name('sales_mat_group_month_chart_dashboard'); 

Route::get('/sales_brand_month_chart_dashboard/{year}/{region}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{flag}', [DashboardController::class, 'sales_brand_month_chart_dashboard'])->name('sales_brand_month_chart_dashboard');  

Route::get('/sales_mat_group_pi_chart_dashboard/{from}/{todate}/{mat_group_id}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{flag}', [DashboardController::class, 'sales_mat_group_pi_chart_dashboard'])->name('sales_mat_group_pi_chart_dashboard');   

Route::get('/sales_brand_pi_chart_dashboard/{from}/{todate}/{brand}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{flag}', [DashboardController::class, 'sales_brand_pi_chart_dashboard'])->name('sales_brand_pi_chart_dashboard');  

Route::get('/sales_month_chart_dashboard/{month}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'sales_month_chart_dashboard'])->name('sales_month_chart_dashboard'); 

Route::get('/fetch_total_customer_segment_dashboard/{from_date}/{to_date}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{all_mat_list}', [DashboardController::class, 'fetch_total_customer_segment_dashboard'])->name('fetch_total_customer_segment_dashboard'); 

Route::get('/sales_customer_segment_pi_chart_dashboard/{from_date}/{to_date}/{customer_segment_id}/{all_region}/{all_warehouse}/{all_brand}/{all_mat}/{flag}', [DashboardController::class, 'sales_customer_segment_pi_chart_dashboard'])->name('sales_customer_segment_pi_chart_dashboard'); 

Route::get('/customer_month_chart_dashboard/{month}', [DashboardController::class, 'customer_month_chart_dashboard'])->name('customer_month_chart_dashboard');  

Route::get('/fetch_total_customer_dashboard/{from_date}/{to_date}', [DashboardController::class, 'fetch_total_customer_dashboard'])->name('fetch_total_customer_dashboard');


//order analysis Dashboard
Route::get('order_analysis', [OrderAnalysisDashboardController::class, 'index'])->name('order_analysis');
Route::get('get_order_distributer/{id}', [OrderAnalysisDashboardController::class, 'get_order_distributer'])->name('get_order_distributer');

Route::get('fetch_today_sales_order_dashboard/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_order_dashboard'])->name('fetch_today_sales_order_dashboard');
Route::get('fetch_today_sales_approved_data_dashboard/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_approved_data_dashboard'])->name('fetch_today_sales_approved_data_dashboard');
Route::get('fetch_today_sales_pending_data_dashboard/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_pending_data_dashboard'])->name('fetch_today_sales_pending_data_dashboard');  
Route::get('fetch_today_sales_devilery_data_dashboard/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_devilery_data_dashboard'])->name('fetch_today_sales_devilery_data_dashboard');  
Route::get('fetch_today_sales_invoice_data_dashboard/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_invoice_data_dashboard'])->name('fetch_today_sales_invoice_data_dashboard');

Route::get('fetch_today_sales_order_dashboard_count/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_order_dashboard_count'])->name('fetch_today_sales_order_dashboard_count');
Route::get('fetch_today_sales_approved_data_dashboard_count/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_approved_data_dashboard_count'])->name('fetch_today_sales_approved_data_dashboard_count');
Route::get('fetch_today_sales_pending_data_dashboard_count/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_pending_data_dashboard_count'])->name('fetch_today_sales_pending_data_dashboard_count');  
Route::get('fetch_today_sales_devilery_data_dashboard_count/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_devilery_data_dashboard_count'])->name('fetch_today_sales_devilery_data_dashboard_count');  
Route::get('fetch_today_sales_invoice_data_dashboard_count/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_invoice_data_dashboard_count'])->name('fetch_today_sales_invoice_data_dashboard_count');

Route::get('fetch_today_sales_order_dashboard_list/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_order_dashboard_list'])->name('fetch_today_sales_order_dashboard_list');
Route::get('fetch_today_sales_approved_data_dashboard_list/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_approved_data_dashboard_list'])->name('fetch_today_sales_approved_data_dashboard_list');
Route::get('fetch_today_sales_pending_data_dashboard_list/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_pending_data_dashboard_list'])->name('fetch_today_sales_pending_data_dashboard_list');
Route::get('fetch_today_sales_devilery_data_dashboard_list/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_devilery_data_dashboard_list'])->name('fetch_today_sales_devilery_data_dashboard_list');
Route::get('fetch_today_distributer_pending_data_dashboard_list/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_distributer_pending_data_dashboard_list'])->name('fetch_today_distributer_pending_data_dashboard_list');
   
Route::get('fetch_today_sales_invoice_data_dashboard_list/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_invoice_data_dashboard_list'])->name('fetch_today_sales_invoice_data_dashboard_list');

Route::get('fetch_today_sales_gauge_kpi_dashboard/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_gauge_kpi_dashboard'])->name('fetch_today_sales_gauge_kpi_dashboard');
Route::get('fetch_today_sales_otif_hours_dashboard/{form_date}/{to_date}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_otif_hours_dashboard'])->name('fetch_today_sales_otif_hours_dashboard');

Route::get('fetch_today_sales_order_dashboard_chart/{year}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_order_dashboard_chart'])->name('fetch_today_sales_order_dashboard_chart');
Route::get('fetch_today_sales_approved_dashboard_chart/{year}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_approved_dashboard_chart'])->name('fetch_today_sales_approved_dashboard_chart');
Route::get('fetch_today_sales_pending_dashboard_chart/{year}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_pending_dashboard_chart'])->name('fetch_today_sales_pending_dashboard_chart');
Route::get('fetch_today_sales_devilery_data_dashboard_chart/{year}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_devilery_data_dashboard_chart'])->name('fetch_today_sales_devilery_data_dashboard_chart');
Route::get('fetch_today_sales_invoice_data_dashboard_chart/{year}/{all_order_type}/{all_distributer}', [OrderAnalysisDashboardController::class, 'fetch_today_sales_invoice_data_dashboard_chart'])->name('fetch_today_sales_invoice_data_dashboard_chart');


Route::get('/sales_order_list_ajax_dashboard', [OrderAnalysisDashboardController::class, 'sales_order_list_ajax_dashboard'])->name('sales_order_list_ajax_dashboard'); 
   

//Dashboard URL
Route::get('route_dashboard', [RouteDashboardController::class, 'index'])->name('route_dashboard');
Route::get('route_data/{from_date}/{to_date}/{region}/{warehouse}/{route}', [RouteDashboardController::class, 'route_data'])->name('route_data');
Route::get('sales_data/{from_date}/{to_date}/{region}/{warehouse}/{route}', [RouteDashboardController::class, 'sales_data'])->name('sales_data');
Route::get('outlet_data/{from_date}/{to_date}/{region}/{warehouse}/{route}', [RouteDashboardController::class, 'outlet_data'])->name('outlet_data');
Route::get('customer_data/{from_date}/{to_date}/{region}/{warehouse}/{route}', [RouteDashboardController::class, 'customer_data'])->name('customer_data');
Route::get('sales_route_year_chart_dashboard/{year}/{routes}/{region}/{warehouse}/{route}/{flag}', [RouteDashboardController::class, 'sales_route_year_chart_dashboard'])->name('sales_route_year_chart_dashboard');
Route::get('sales_year_chart_route_dashboard/{from_date}/{to_date}/{route}/{salesman}/{flag}', [RouteDashboardController::class, 'sales_year_chart_route_dashboard'])->name('sales_year_chart_route_dashboard');
Route::get('route_completion_rate_dashboard/{from_date}/{to_date}/{month}/{region}/{route}', [RouteDashboardController::class, 'route_completion_rate_dashboard'])->name('route_completion_rate_dashboard');
Route::get('route_completion_rate_dashboard1/{from_date}/{to_date}/{month}/{region}/{route}', [RouteDashboardController::class, 'route_completion_rate_dashboard1'])->name('route_completion_rate_dashboard1');
Route::get('route_completion_rate_dashboard2/{from_date}/{to_date}/{month}/{region}/{route}', [RouteDashboardController::class, 'route_completion_rate_dashboard2'])->name('route_completion_rate_dashboard2');
Route::get('monthly_comparison_trend_graph_function/{month}/{region}/{warehouse}/{route}', [RouteDashboardController::class, 'monthly_comparison_trend_graph_function'])->name('monthly_comparison_trend_graph_function');
Route::get('date_wise/{from_date}/{to_date}/{region}/{warehouse}/{route}', [RouteDashboardController::class, 'date_wise'])->name('date_wise');
Route::get('fetch_total_route_dashboard/{from_date}/{to_date}/{region}/{warehouse}/{route}', [RouteDashboardController::class, 'fetch_total_route_dashboard'])->name('fetch_total_route_dashboard');
Route::get('fetch_total_salesman_dashboard/{from_date}/{to_date}/{region}/{warehouse}/{route}/{all_salesman}', [RouteDashboardController::class, 'fetch_total_salesman_dashboard'])->name('fetch_total_salesman_dashboard');
Route::get('sales_salesman_year_chart_dashboard/{year}/{salesman}/{region}/{warehouse}/{route}/{all_salesman}/{flag}', [RouteDashboardController::class, 'sales_salesman_year_chart_dashboard'])->name('sales_salesman_year_chart_dashboard');
Route::get('fetch_total_route_expense_dashboard/{from_date}/{to_date}/{region}/{warehouse}/{route}', [RouteDashboardController::class, 'fetch_total_route_expense_dashboard'])->name('fetch_total_route_expense_dashboard');
Route::get('route_expense_year_chart_dashboard/{year}/{route_expense}/{region}/{warehouse}/{route}/{flag}', [RouteDashboardController::class, 'route_expense_year_chart_dashboard'])->name('route_expense_year_chart_dashboard');
Route::get('fetch_route_efficency_overview/{from_date}/{to_date}/{region}/{warehouse}/{route}', [RouteDashboardController::class, 'fetch_route_efficency_overview'])->name('fetch_route_efficency_overview');
Route::get('drop_size_by_revenue_chart/{from_date}/{to_date}/{month}/{region}/{route}', [RouteDashboardController::class, 'drop_size_by_revenue_chart'])->name('drop_size_by_revenue_chart');
Route::get('drop_size_by_volume_chart/{from_date}/{to_date}/{month}/{region}/{route}', [RouteDashboardController::class, 'drop_size_by_volume_chart'])->name('drop_size_by_volume_chart');
Route::get('get_subregion_for_dashbord/{regId}', [RouteDashboardController::class, 'get_subregion'])->name('get_subregion_for_dashbord');

Route::get('/analytics', [AnalyticsController::class, 'indexa'])->name('analytics');
 
//Master->Client
Route::get('/client', [ClientController::class, 'add'])->name('client');

Route::get('/clien_list_ajax', [ClientController::class, 'clien_list_ajax'])->name('clien_list_ajax');

Route::get('/client/{id}', [ClientController::class, 'edit'])->name('client_form_edit');
Route::get('/client_list', [ClientController::class, 'list'])->name('client_list');
Route::post('/client_store', [ClientController::class, 'save'])->name('client_store');
  
//Master->Trading Center

Route::get('/trading_center', [TradingCenterController::class, 'add'])->name('trading_center');
Route::get('/trading_center_list_ajax', [TradingCenterController::class, 'trading_center_list_ajax'])->name('trading_center_list_ajax');
Route::get('/trading_center/{id}', [TradingCenterController::class, 'edit'])->name('trading_center_edit');
Route::get('/trading_center_list', [TradingCenterController::class, 'list'])->name('trading_center_list');
Route::post('/trading_center_store', [TradingCenterController::class, 'save'])->name('trading_center_store');
Route::get('/trading_center_view/{id}', [DiscountController::class, 'view'])->name('trading_center_view');

//Master->Company
Route::get('/company', [CompanyController::class, 'add'])->name('company');
Route::get('/company_list_ajax', [CompanyController::class, 'company_list_ajax'])->name('company_list_ajax');
Route::get('/company/{id}', [CompanyController::class, 'edit'])->name('company_edit');
Route::get('/company_view/{view_id}', [CompanyController::class, 'view'])->name('company_view');
Route::get('/company_list', [CompanyController::class, 'list'])->name('company_list');
Route::post('/company_store', [CompanyController::class, 'save'])->name('company_store');
Route::get('/company/get_country/{id}/{city_id}', [CompanyController::class, 'get_country'])->name('get_country');

//Master->Region
Route::get('/region/{id}', [RegionController::class, 'region_edit'])->name('region_edit');
Route::get('/region', [RegionController::class, 'region'])->name('region_name');

Route::get('/region_list', [RegionController::class, 'region_list'])->name('region_list');
Route::get('/region_list_ajax', [RegionController::class, 'region_list_ajax'])->name('region_list_ajax');
 
//Master->customer
Route::get('/customer', [CustomerController::class, 'add'])->name('customer_name');
Route::get('/customer/{id}', [CustomerController::class, 'edit'])->name('customer_edit');
Route::get('/customer_view/{id}', [CustomerController::class, 'view'])->name('customer_view');
Route::get('/customer_list', [CustomerController::class, 'list'])->name('customer_list');
Route::post('/customer_store', [CustomerController::class, 'save'])->name('customer_store');
Route::get('/customer/get_country/{id}/{city}', [CustomerController::class, 'get_country'])->name('get_country');
Route::get('/customer/get_subregion/{id}/{subregion_id}', [CustomerController::class, 'get_subregion'])->name('get_subregion');
Route::get('/customer/get_route_region/{id}', [CustomerController::class, 'get_region'])->name('get_route_region');
Route::get('/customer/get_trading/{id}/{trading_id}', [CustomerController::class, 'get_trading'])->name('get_trading');
Route::get('customer/get_customer_category/{id}/{customer_category_id}', [CustomerController::class, 'get_customer_category'])->name('get_customer_category'); 
Route::get('/efris_customer_details/{id}', [CustomerController::class, 'efris_customer_details'])->name('efris_customer_details');
Route::get('/customer_list_ajax', [CustomerController::class, 'customer_list_ajax'])->name('customer_list_ajax');
Route::get('customer/get_cutomer_subregion/{customer_region}/{customer_subregion}', [CustomerController::class, 'get_customer_subregion'])->name('get_cutomer_subregion'); 


//Master->warehoouse
Route::get('/warehouse', [WarehouseController::class, 'add'])->name('warehouse_name');
Route::get('/warehouse_list_ajax', [WarehouseController::class, 'warehouse_list_ajax'])->name('warehouse_list_ajax');
Route::get('/warehouse/{id}', [WarehouseController::class, 'edit'])->name('warehouse_edit');
Route::get('/warehouse_view/{id}', [WarehouseController::class, 'view'])->name('warehouse_view');
Route::get('/warehouse_list', [WarehouseController::class, 'list'])->name('warehouse_list');
Route::post('/warehouse_store', [WarehouseController::class, 'save'])->name('warehouse_store');
Route::post('/warehouse_stock_store', [WarehouseController::class, 'stock_save'])->name('warehouse_stock_store');
Route::get('/warehouse_stock', [WarehouseController::class, 'warehousestock'])->name('warehouse_stock');
Route::get('/warehouse_detalis/{id}', [WarehouseController::class, 'get_wareouse'])->name('warehouse_detalis');
Route::get('/get_warehouse_region_filter/{region_id}/{url_region}', [WarehouseController::class, 'get_warehouse_region_filter'])->name('get_warehouse_region_filter');
Route::get('/get_warehouse_customer_filter/{subregion_id}/{url_customer}', [WarehouseController::class, 'get_warehouse_customer_filter'])->name('get_warehouse_customer_filter');
Route::get('/warehouse_view_detalis/{id}', [WarehouseController::class, 'get_wareouse_view'])->name('get_warehouse_view');
Route::get('/getwarehouse_route/{id}', [WarehouseController::class, 'getwarehouse_route'])->name('getwarehouse_route');
Route::get('/check_route_exist/{id}', [WarehouseController::class, 'check_route_exist'])->name('check_route_exist');
Route::get('/getwarehouse_outlet/{id}', [WarehouseController::class, 'getwarehouse_outlet'])->name('getwarehouse_outlet');
Route::get('/check_outlet_exist/{id}', [WarehouseController::class, 'check_outlet_exist'])->name('check_outlet_exist');
Route::get('/get_sub_warehouse_region', [WarehouseController::class, 'get_sub_warehouse_region'])->name('get_sub_warehouse_region');


//Master->Warehouse Stock
Route::get('/warehouse_stock_view', [WarehoueStockController::class, 'warehouse_stock_view'])->name('warehouse_stock_view');
Route::get('/warehouse_stock_list_ajax', [WarehoueStockController::class, 'warehouse_stock_list_ajax'])->name('warehouse_stock_list_ajax');
Route::get('/stock_view_get_mat_cat/{id}', [WarehoueStockController::class, 'stock_view_get_mat_cat'])->name('stock_view_get_mat_cat');
Route::get('/stock_view_get_material/{id}', [WarehoueStockController::class, 'stock_view_get_material'])->name('stock_view_get_material');
Route::get('/get_warehouse_stock_warehouse_details/{warehoouseid}/{materialtype_id}/{material_cat_id}/{material_id}', [WarehoueStockController::class, 'get_warehouse_stock_warehouse_details'])->name('get_warehouse_stock_warehouse_details');
Route::get('/get_route_warehouse_details/{warehoouseid}', [WarehoueStockController::class, 'get_route_warehouse_details'])->name('get_route_warehouse_details');
Route::get('/get_outlet_warehouse_details/{warehoouseid}', [WarehoueStockController::class, 'get_outlet_warehouse_details'])->name('get_outlet_warehouse_details');
Route::get('/get_route_warehouse_stock_data/{warehoouseid}/{route_warehouse_id}', [WarehoueStockController::class, 'get_route_warehouse_stock_data'])->name('get_route_warehouse_stock_data');
Route::get('/get_outlet_warehouse_stock_data/{warehoouseid}/{route_warehouse_id}', [WarehoueStockController::class, 'get_outlet_warehouse_stock_data'])->name('get_outlet_warehouse_stock_data');
Route::get('/get_distibutor_warehouse_stock_view/{warehoouseid}', [WarehoueStockController::class, 'get_distibutor_warehouse_stock_view'])->name('get_distibutor_warehouse_stock_view');
Route::get('/stock_upload_ifris_details/{warehoouseid}/{materialtype_id}', [WarehoueStockController::class, 'stock_upload_ifris_details'])->name('stock_upload_ifris_details');

//Master->vehicle
Route::get('/vehicle', [VehicleController::class, 'add'])->name('vehicle_name');
Route::get('/vehicle_list_ajax1', [VehicleController::class, 'vehicle_list_ajax1'])->name('vehicle_list_ajax1');
Route::get('/vehicle/{id}', [VehicleController::class, 'edit'])->name('vehicle_edit');
Route::get('/vehicle_list', [VehicleController::class, 'list'])->name('vehicle_list');
Route::get('/vehicle_view/{id}', [VehicleController::class, 'vehicle_view'])->name('vehicle_view');
Route::post('/vehicle_store', [VehicleController::class, 'save'])->name('vehicle_store');
Route::get('/get_owner_warehouse_list/{vehicle_owner}/{warehoouse}', [VehicleController::class, 'get_owner_warehouse_list'])->name('get_owner_warehouse_list'); 
// 
Route::get('/get_owner_warehouse_company/{vehicle_owner}', [VehicleController::class, 'get_owner_warehouse_company'])->name('get_owner_warehouse_company'); 
Route::get('/get_owner_warehouse_updated_id/{vehicle_owner}/{updated_id}', [VehicleController::class, 'get_owner_warehouse_updated_id'])->name('get_owner_warehouse_updated_id'); 
// 
//Master->Sales_area
Route::get('/sales_area', [SalesAreaController::class, 'add'])->name('sales_area');
Route::get('/sales_area_list_ajax', [SalesAreaController::class, 'sales_area_list_ajax'])->name('sales_area_list_ajax');
Route::get('/sales_area/{id}', [SalesAreaController::class, 'edit'])->name('sales_area_edit');
Route::get('/sales_area_view/{id}', [SalesAreaController::class, 'view'])->name('sales_area_view');
Route::get('/sales_area_list', [SalesAreaController::class, 'list'])->name('sales_area_list');
Route::post('/sales_area_store', [SalesAreaController::class, 'save'])->name('sales_area_store');
Route::get('/get_warehouse_region/{id}', [SalesAreaController::class, 'get_region'])->name('get_warehouse_region');
Route::get('/get_warehouse_sub_region/{region_visibles}', [SalesAreaController::class, 'get_sub_region'])->name('get_warehouse_sub_region');
Route::get('/get_warehouse_region_edit/{id}/{w_region}', [SalesAreaController::class, 'get_region_edit'])->name('get_warehouse_region_edit');
Route::get('/get_warehouse_sub_region_edit/{w_sub_region}/{w_region}', [SalesAreaController::class, 'get_sub_region_edit'])->name('get_warehouse_sub_region_edit'); 

//Master->route
Route::get('/route', [RouteController::class, 'add'])->name('route_name');
Route::get('/route_list_ajax', [RouteController::class, 'route_list_ajax'])->name('route_list_ajax');
Route::get('/route/{id}', [RouteController::class, 'edit'])->name('route_edit');
Route::get('/route_view/{id}', [RouteController::class, 'view'])->name('route_view');
Route::get('/route_list', [RouteController::class, 'list'])->name('route_list');
Route::post('/route_store', [RouteController::class, 'save'])->name('route_store');

Route::get('/get_warehouse_1/{id}/{edit_id}', [RouteController::class, 'get_warehouse_details'])->name('get_warehouse_1'); 
Route::get('/get_warehouse_edit/{id}', [RouteController::class, 'get_warehouse_edit'])->name('get_warehouse_edit'); 
Route::get('/get_salesarea_1/{id}/{edit_id}', [RouteController::class, 'get_salesarea_details'])->name('get_salesarea_1'); 
Route::get('/get_salesarea_edit/{id}', [RouteController::class, 'get_salesarea_edit'])->name('get_salesarea_edit'); 
Route::get('/get_vehicle_1/{id}/{edit_id}', [RouteController::class, 'get_vehicle_details'])->name('get_vehicle_1'); 
Route::get('/get_vehicle_1_edit/{id}/{vehicle_id}', [RouteController::class, 'get_vehicle_1_edit'])->name('get_vehicle_1_edit');  
Route::get('/get_warehouse_region_subregion/{id}',[RouteController::class, 'get_warehouse_region_subregion'])->name('get_warehouse_region_subregion');
Route::get('/get_warehouse_subregion/{region_visibles}',[RouteController::class, 'get_warehouse_subregion'])->name('get_warehouse_subregion');
Route::get('/route_warehouse_region_edit/{id}/{w_region}', [RouteController::class, 'get_region_edit'])->name('route_warehouse_region_edit');
Route::get('/route_warehouse_sub_region_edit/{w_sub_region}/{w_region}', [RouteController::class, 'get_sub_region_edit'])->name('route_warehouse_sub_region_edit'); 
// 

// 
Route::get('report_customer_list', [RouteController::class, 'report_tran'])->name('report_customer_list');
Route::get('customer_report_ajax_list/{customer_id}', [RouteController::class, 'customer_report_ajax_list'])->name('customer_report_ajax_list');
Route::get('route_report_ajax_list/{route_id}', [RouteController::class, 'route_report_ajax_list'])->name('route_report_ajax_list');

Route::post('/get_route_transaction_customer_report_excelpdf_export',[RouteController::class,'rtssrs_export'])->name('get_route_transaction_customer_report_excelpdf_export');  

// 
// 
//master salesman
Route::get('/salesman', [SalesmanController::class, 'add'])->name('salesman_name');
Route::get('/salesman_list_ajax', [SalesmanController::class, 'salesman_list_ajax'])->name('salesman_list_ajax');
Route::get('/salesman/{id}', [SalesmanController::class, 'edit'])->name('salesman_edit');
Route::get('/salesman_view/{id}', [SalesmanController::class, 'view'])->name('salesman_view');
Route::get('/salesman_list', [SalesmanController::class, 'list'])->name('salesman_list');
Route::post('/salesman_store', [SalesmanController::class, 'save'])->name('salesman_store');
//Route::post('/salesman_store', [SalesmanController::class, 'imagestore'])->name('salesman_store');
Route::get('/get_warehouse_2/{id}', [SalesmanController::class, 'get_warehouse'])->name('get_warehouse_2');
Route::get('/get_warehouse_2_edit/{id}', [SalesmanController::class, 'get_warehouse_edit'])->name('get_warehouse_2_edit');  
Route::get('salesman/get_allocation_customer/{route_id}', [SalesmanController::class, 'get_customer'])->name('get_salesman_customer');  

//master material
Route::get('/material_master/{id}', [MaterialMasterController::class, 'edit'])->name('material_master_edit');
Route::get('/material_master', [MaterialMasterController::class, 'add'])->name('material_master');
Route::get('/material_master_list_ajax', [MaterialMasterController::class, 'material_master_list_ajax'])->name('material_master_list_ajax');

Route::post('/material_store_image', [MaterialMasterController::class, 'material_store_image'])->name('material_store_image');
Route::get('/material_master_list', [MaterialMasterController::class, 'list'])->name('material_master_list');
Route::get('/material_master_view/{id}', [MaterialMasterController::class, 'view'])->name('material_master_view');
Route::post('/material_master_store', [MaterialMasterController::class, 'save'])->name('material_master_store');
Route::get('/getUom', [MaterialMasterController::class, 'getUom'])->name('getUom');
Route::get('/get_material_code/{id}',[MaterialMasterController::class, 'get_material_code'])->name('get_material_code');
Route::get('/get_material_category/{id}',[MaterialMasterController::class, 'get_material_category'])->name('get_material_category');
Route::get('/get_material_cat/{id}/{edit}',[MaterialMasterController::class, 'get_material_cat'])->name('get_material_cat');
Route::get('/get_material_brand/{id}/{edit}',[MaterialMasterController::class, 'get_material_brand'])->name('get_material_brand');
Route::get('/material_ifris_details/{id}',[MaterialMasterController::class, 'material_ifris_details'])->name('material_ifris_details');
Route::get('/all_material_ifris_details', [MaterialMasterController::class, 'all_material_ifris_details'])->name('all_material_ifris_details');

// Master Pricing plan
Route::get('/pricing_plan', [PricingPlanController::class, 'add'])->name('pricing_plan');

Route::get('/pricing_plan_template', [PricingPlanController::class, 'pricing_plan_template'])->name('pricing_plan_template');
Route::post('/pricing_plan_template_save', [PricingPlanController::class, 'pricing_plan_template_save'])->name('pricing_plan_template_save');

Route::get('/pricing_plan_list_ajax', [PricingPlanController::class, 'pricing_plan_list_ajax'])->name('pricing_plan_list_ajax');
Route::get('/pricing_plan_edit/{id}', [PricingPlanController::class, 'edit'])->name('pricing_plan_edit');
Route::get('/pricing_plan_list', [PricingPlanController::class, 'list'])->name('pricing_plan_list');

//
Route::get('/route_pricing_plan_list_report', [PricingPlanController::class, 'route_pricing_plan_list_report'])->name('route_pricing_plan_list_report'); 
Route::get('/route_pricing_plan_view_report/{id}', [PricingPlanController::class, 'route_pricing_plan_view_report'])->name('route_pricing_plan_view_report'); 
//
Route::get('/route_pricing_get_price_plan/{id}/{edt_id}', [PricingPlanController::class, 'route_pricing_get_price_plan'])->name('pricing_get_price_plan');


Route::post('/pricing_plan_store', [PricingPlanController::class, 'save'])->name('pricing_plan_store');     
Route::get('/pricing_plan_details/{id}', [PricingPlanController::class, 'pricing_plan_details'])->name('pricing_plan_details');
Route::get('/edit_details/{id}/{pricing_id}', [PricingPlanController::class, 'edit_details'])->name('edit_details');
Route::get('/pricing_plan_view/{id}', [PricingPlanController::class, 'view'])->name('pricing_plan_view'); 
Route::get('/pricing_plan_material_detailsUom2/{id}/{row}', [PricingPlanController::class, 'pricing_plan_material_detailsUom2'])->name('pricing_plan_material_detailsUom2');
Route::get('/get_material_price2/{id}/{val}', [PricingPlanController::class, 'get_material_price2'])->name('get_material_price2');
Route::get('/get_material_alt_packing_size1/{id}/{val}', [PricingPlanController::class, 'get_material_alt_packing_size1'])->name('get_material_alt_packing_size1');
Route::get('/get_material2', [PricingPlanController::class, 'get_material2'])->name('get_material2');
Route::get('/get_approved1/{id}', [PricingPlanController::class, 'get_approved1'])->name('get_approved');

Route::get('/pricing_get_sub_region/{id}/{edit_id}', [PricingPlanController::class, 'pricing_get_sub_region'])->name('pricing_get_sub_region');

Route::get('/pricing_get_route/{id}/{edit_id}', [PricingPlanController::class, 'pricing_get_route'])->name('pricing_get_route');

Route::get('/download_template_pricing_plan', [PricingPlanController::class, 'download_template_pricing_plan'])->name('download_template_pricing_plan');

Route::get('/pricing_plan_download_row_wise/{id}', [PricingPlanController::class, 'pricing_plan_download_row_wise'])->name('pricing_plan_download_row_wise');

Route::get('/pricing_get_price_plan/{id}/{edt_id}', [PricingPlanController::class, 'pricing_get_price_plan'])->name('pricing_get_price_plan');

Route::get('/view_pricing_get_info/{flag}/{apllied_on}', [PricingPlanController::class, 'view_pricing_get_info'])->name('view_pricing_get_info');
Route::get('/get_cancel_load1/{material_category_id}/{id}', [PricingPlanController::class, 'get_cancel_load1'])->name('get_cancel_load1');

//master bank
Route::get('/bank', [BankController::class, 'add'])->name('bank');
Route::get('/bank_list_ajax', [BankController::class, 'bank_list_ajax'])->name('bank_list_ajax');
Route::get('/bank/{id}', [BankController::class, 'edit'])->name('bank_edit');
Route::get('/bank_view/{id}', [BankController::class, 'view'])->name('bank_view');
Route::get('/bank_list', [BankController::class, 'list'])->name('bank_list');
Route::post('/bank_store', [BankController::class, 'save'])->name('bank_store');
Route::get('/bank/get_country/{id}/{city_id}', [BankController::class, 'get_country'])->name('get_country');

//master user
Route::get('/user_list_ajax', [UserController::class, 'user_list_ajax'])->name('user_list_ajax'); 
Route::get('/user', [UserController::class, 'add'])->name('user');
Route::get('/user/{id}', [UserController::class, 'edit'])->name('user_edit');
Route::get('/user_view/{id}', [UserController::class, 'view'])->name('user_view');
Route::get('/user_export/{id}', [UserController::class, 'user_export'])->name('user_export');
Route::get('/user_list', [UserController::class, 'list'])->name('user_list');
Route::post('/user_store', [UserController::class, 'save'])->name('user_store');
Route::get('/user/get_subregion/{id}/{subregion_id}', [UserController::class, 'get_subregion'])->name('user_get_subregion');
Route::get('/user/get_distibutors/{id}/{distibutors_id}', [UserController::class, 'get_distibutors'])->name('get_distibutors');
Route::get('/user/get_warehouse/{id}/{warehouse_id}/{company_id}/{warehouse_type}', [UserController::class, 'get_warehouse'])->name('get_warehouse');
Route::get('/get_region_user', [UserController::class, 'get_region'])->name('get_region_user');

//master user permission
Route::get('/user_permission', [UserPermissionController::class, 'add'])->name('user_permission');
Route::get('/user_permission_get_submenu/{id}/{role}', [UserPermissionController::class, 'get_submenu'])->name('get_submenu');
Route::post('/user_permission_store', [UserPermissionController::class, 'save'])->name('user_permission_store');       

//master tax
Route::get('/taxation/{id}', [TaxationController::class, 'edit'])->name('taxation_edit');
Route::get('/taxation_view/{id}', [TaxationController::class, 'view'])->name('taxation_view');
Route::get('/taxation', [TaxationController::class, 'add'])->name('taxation');
Route::get('/tax_list_ajax', [TaxationController::class, 'tax_list_ajax'])->name('tax_list_ajax');
Route::get('/taxation_list', [TaxationController::class, 'list'])->name('taxation_list');
Route::post('/taxation_store', [TaxationController::class, 'save'])->name('taxation_store');

// master discount
Route::get('/discount', [DiscountController::class, 'add'])->name('discount');
Route::get('/discount/{id}', [DiscountController::class, 'edit'])->name('discount_edit');
Route::get('/discount_view/{id}', [DiscountController::class, 'view'])->name('discount_view');
Route::get('/discount_list', [DiscountController::class, 'list'])->name('discount_list');
Route::post('/discount_store', [DiscountController::class, 'save'])->name('discount_store');

Route::get('/get_discount_brand', [DiscountController::class, 'get_discount_brand'])->name('get_discount_brand');
Route::get('/get_discount_category', [DiscountController::class, 'get_discount_category'])->name('get_discount_category');

Route::get('/discount_ajax_list', [DiscountController::class, 'ajax_list'])->name('discount_ajax_list');
 
// master Promotion
Route::get('/master_promotion', [MasterPromotionController ::class, 'add'])->name('master_promotion');
Route::get('/master_promotion/{id}', [MasterPromotionController ::class, 'edit'])->name('master_promotion_edit');
Route::get('/master_promotion_view/{id}', [MasterPromotionController ::class, 'view'])->name('master_promotion_view');
Route::get('/master_promotion_list', [MasterPromotionController ::class, 'list'])->name('master_promotion_list');
Route::post('/master_promotion_store', [MasterPromotionController ::class, 'save'])->name('master_promotion_store');

Route::get('/get_promotional_material1', [MasterPromotionController ::class, 'get_material1'])->name('get_promotional_material1');

Route::get('/get_promotional_material_detailsUom1/{id}/{id1}', [MasterPromotionController ::class, 'get_material_detailsUom1'])->name('get_promotional_material_detailsUom1'); 

Route::get('/get_promotional_applied_on/{id}', [MasterPromotionController ::class, 'get_promotional_applied_on'])->name('get_promotional_applied_on');

Route::get('/master_promotion_list_ajax', [MasterPromotionController ::class, 'ajax_list'])->name('master_promotion_list_ajax');
 
// master outlet
Route::get('/outlet_list', [OutletController::class, 'list'])->name('outlet_list');
Route::get('/outlet', [OutletController::class, 'add'])->name('outlet');
Route::get('/outlet/{id}', [OutletController::class, 'edit'])->name('outlet_list_edit');
Route::get('/outlet_view/{id}', [OutletController::class, 'view'])->name('outlet_view');
Route::post('/outlet_store', [OutletController::class, 'save'])->name('outlet_store');
Route::get('/outlet/get_country/{id}/{city_id}', [OutletController::class, 'get_country'])->name('get_country');

Route::get('/outlet_list_ajax', [OutletController::class, 'ajax_list'])->name('outlet_list_ajax');
 
Route::get('/get_outlet_warehouse_12/{distibutor}/{edit_id}', [OutletController::class, 'get_outlet_warehouse_12'])->name('get_outlet_warehouse_12');

//master supplier
Route::get('/supplier', [SupplierController::class, 'add'])->name('supplier');
Route::get('/supplier_view/{id}', [SupplierController::class, 'view'])->name('supplier_view');
Route::get('/supplier_list', [SupplierController::class, 'list'])->name('supplier_list');
Route::get('/supplier/{id}', [SupplierController::class, 'edit'])->name('supplier_edit');
Route::post('/supplier_store', [SupplierController::class, 'save'])->name('supplier_store');
Route::get('/supplier/get_country/{id}/{city_id}', [SupplierController::class, 'get_country'])->name('get_country');

Route::get('/supplier_ajax_list', [SupplierController::class, 'ajax_list'])->name('supplier_ajax_list');
 
//master Data Setup
Route::get('/data_setup', [DataSetupController::class, 'add'])->name('data_setup');
//Route::get('/data_setup', [DataSetupController::class, 'edit'])->name('data_setup');
Route::get('/get_subregion/{id}', [DataSetupController::class, 'get_subregion'])->name('get_subregion');
Route::get('/get_subregion/{id}', [DataSetupController::class, 'get_subregion'])->name('get_subregion');
Route::get('/get_sales_area/{id}', [DataSetupController::class, 'get_sales_area'])->name('get_sales_area1');
Route::get('/get_routename/{id}', [DataSetupController::class, 'get_routename'])->name('get_routename');
Route::get('/get_trading_date/{id}', [DataSetupController::class, 'get_trading_date'])->name('get_trading_date');
Route::post('/save_region', [DataSetupController::class, 'save_region'])->name('save_region');
Route::post('/save_subregion', [DataSetupController::class, 'save_subregion'])->name('save_subregion');
Route::post('/save_route_data', [DataSetupController::class, 'save_route_data'])->name('save_route_data');
Route::post('/save_sales_area', [DataSetupController::class, 'save_sales_area'])->name('save_sales_area');
Route::post('/save_tradding_data', [DataSetupController::class, 'save_tradding_data'])->name('save_tradding_data');
Route::get('/get_subregion_form', [DataSetupController::class, 'get_subregion_form'])->name('get_subregion_form');
Route::get('/get_sales_area_form_body', [DataSetupController::class, 'get_sales_area_form_body'])->name('get_sales_area_form_body');
Route::get('/get_route_form_body', [DataSetupController::class, 'get_route_form_body'])->name('get_route_form_body');
Route::get('/get_tradding_form_body', [DataSetupController::class, 'get_tradding_form_body'])->name('get_tradding_form_body');
Route::get('/edit_region_form/{id}', [DataSetupController::class, 'edit_region_form'])->name('edit_region_form');
Route::get('/edit_subregion_form/{id}', [DataSetupController::class, 'edit_subregion_form'])->name('edit_subregion_form');
Route::get('/edit_sales_area_form_body/{id}', [DataSetupController::class, 'edit_sales_area_form_body'])->name('edit_sales_area_form_body');      
Route::get('/edit_route_form_body/{id}', [DataSetupController::class, 'edit_route_form_body'])->name('edit_route_form_body'); 
Route::get('/edit_tradding_form_body/{id}', [DataSetupController::class, 'edit_tradding_form_body'])->name('edit_tradding_form_body');
Route::get('/move_subregion_form/{id}/{region}', [DataSetupController::class, 'move_subregion_form'])->name('move_subregion_form');   
Route::get('/move_sales_area_form/{id}/{subregion}', [DataSetupController::class, 'move_sales_area_form'])->name('move_sales_area_form');   
Route::get('/move_route_form/{id}/{sales_area}', [DataSetupController::class, 'move_route_form'])->name('move_route_form');   
Route::get('/move_trading_form/{id}/{route_name}', [DataSetupController::class, 'move_trading_form'])->name('move_trading_form');

// Master -> Warehouse
Route::get('/get_category2/{id}', [WarehouseController::class, 'get_category_details1'])->name('get_category2');
Route::get('/get_category4/{id}', [WarehouseController::class, 'get_category_details4'])->name('get_category4');
Route::get('/warehouse_detalis3/{id}/{warehouse_id}',[WarehouseController::class, 'warehouse_material_details3'])->name('warehouse_detalis3');
Route::get('/warehouse_detalis4/{id}/{warehouse_id}',[WarehouseController::class, 'warehouse_material_details4'])->name('warehouse_detalis4');
Route::get('/check_distibutor_exist/{id}',[WarehouseController::class, 'check_distibutor_exist'])->name('check_distibutor_exist');
Route::get('/get_distibutor_region/{id}',[WarehouseController::class, 'get_distibutor_region'])->name('get_distibutor_region');
Route::get('/get_distibutor_region_subregion/{id}',[WarehouseController::class, 'get_distibutor_region_subregion'])->name('get_distibutor_region_subregion');
Route::get('/get_distibutor_subregion/{region_visibles}',[WarehouseController::class, 'get_distibutor_subregion'])->name('get_distibutor_subregion');
Route::get('/get_distibuoters_region_edit/{id}/{w_region}', [WarehouseController::class, 'get_region_edit'])->name('get_distibuoters_region_edit');
Route::get('/get_distibuoters_sub_region_edit/{w_sub_region}/{w_region}', [WarehouseController::class, 'get_sub_region_edit'])->name('get_distibuoters_sub_region_edit'); 

Route::get('/getwarehouse_custmer_route/{id}',[WarehouseController::class, 'getwarehouse_custmer_route'])->name('getwarehouse_custmer_route');
 Route::get('/get_region_subregion_route/{id}',[WarehouseController::class, 'get_region_subregion_route'])->name('get_region_subregion_route');
Route::get('/get_distibutor_subregion_route/{region_routes}', [WarehouseController::class, 'get_distibutor_subregion_route'])->name('get_distibutor_subregion_route');

Route::get('/get_region_subregion_route_edit/{id}/{hidden_region_route}', [WarehouseController::class, 'get_region_subregion_route_edit'])->name('get_region_subregion_route_edit');
Route::get('/get_distibutor_subregion_route_edit/{w_region_route}/{hidden_sub_region_route}', [WarehouseController::class, 'get_distibutor_subregion_route_edit'])->name('get_distibutor_subregion_route_edit'); 
Route::get('/getwarehouse_outlet_edit/{id}/{hidden_outlet}', [WarehouseController::class, 'getwarehouse_outlet_edit'])->name('getwarehouse_outlet_edit');
Route::get('/getwarehouse_route_edit/{id}/{hidden_route}', [WarehouseController::class, 'getwarehouse_route_edit'])->name('getwarehouse_route_edit'); 

Route::get('/get_region_sub_warehouse', [WarehouseController::class, 'get_region_sub_warehouse'])->name('get_region_sub_warehouse');

//Master Configuration -> Customer Visit Plan
Route::get('/customer_visit_plan', [CustomerVisitPlanController::class, 'add'])->name('customer_visit_plan');
Route::get('/route_visit_plan_list_ajax', [CustomerVisitPlanController::class, 'route_visit_plan_list_ajax'])->name('route_visit_plan_list_ajax');

Route::post('/customer_visit_plan_filter', [CustomerVisitPlanController::class, 'addfilter'])->name('customer_visit_plan_filter');

Route::get('/edit_route_visit_plan/{route_id}', [CustomerVisitPlanController::class, 'edit'])->name('edit_route_visit_plan');
Route::get('/customer_visit_plan_view/{header_id}', [CustomerVisitPlanController::class, 'view'])->name('customer_visit_plan_view');

Route::get('/customer_visit_plan_list', [CustomerVisitPlanController::class, 'list'])->name('customer_visit_plan_list');
Route::get('/customer_visit_plan/get_route/{id}', [CustomerVisitPlanController::class, 'get_route'])->name('get_route');
Route::get('/customer_visit_plan/get_route_selected/{id}/{route}', [CustomerVisitPlanController::class, 'get_route_selected'])->name('get_route_selected');


Route::post('/customer_visit_plan_store', [CustomerVisitPlanController::class, 'save'])->name('customer_visit_plan_store');       

//System-> CompanyType
Route::get('/company_type_list_ajax', [CompanyTypeController::class, 'company_type_list_ajax'])->name('company_type_list_ajax');
Route::get('/company_type_list', [CompanyTypeController::class, 'list'])->name('company_type_list');
Route::get('/company_type', [CompanyTypeController::class, 'add'])->name('company_type');
Route::get('/company_type/{id}', [CompanyTypeController::class, 'edit'])->name('company_type_list_edit');
Route::post('/company_type_store', [CompanyTypeController::class, 'save'])->name('company_type_store');

//System-> Currency
Route::get('/currency_list_ajax', [CurrencyController::class, 'currency_list_ajax'])->name('currency_list_ajax');
Route::get('/currency_type_list', [CurrencyController::class, 'list'])->name('currency_type_list');
Route::get('/currency_type', [CurrencyController::class, 'add'])->name('currency_type');
Route::get('/currency_type/{id}', [CurrencyController::class, 'edit'])->name('currency_type_edit');
Route::post('/currency_type_store', [CurrencyController::class, 'save'])->name('currency_type_store');

//System-> Country
Route::get('/country_list_ajax', [CountryController::class, 'country_list_ajax'])->name('country_list_ajax');
Route::get('/country_type_list', [CountryController::class, 'list'])->name('country_type_list');
Route::get('/country_type', [CountryController::class, 'add'])->name('country_type');
Route::get('/country_type/{id}', [CountryController::class, 'edit'])->name('country_type_edit');
Route::post('/country_type_store', [CountryController::class, 'save'])->name('country_type_store');

//System-> Reason
Route::get('/reason_list_ajax', [ReasonController::class, 'reason_list_ajax'])->name('reason_list_ajax');
Route::get('/reason_list', [ReasonController::class, 'list'])->name('reason_list');
Route::get('/reason', [ReasonController::class, 'add'])->name('reason');
Route::get('/reason/{id}', [ReasonController::class, 'edit'])->name('reason_edit'); 
Route::post('/reason_store', [ReasonController::class, 'save'])->name('reason_store');

//Commission Range
Route::get('/commission_range_list_ajax', [CommissionRangeController::class, 'commission_range_list_ajax'])->name('commission_range_list_ajax');
Route::get('/commission_range_list', [CommissionRangeController::class, 'list'])->name('commission_range_list');

Route::get('/commission_range_type', [CommissionRangeController::class, 'add'])->name('commission_range_type');
Route::get('/commission_range_type/{id}', [CommissionRangeController::class, 'edit'])->name('commission_range_edit');
Route::post('/commission_range_store', [CommissionRangeController::class, 'save'])->name('commission_range_store');

//System->city
Route::get('/city_list_ajax', [CityController::class, 'city_list_ajax'])->name('city_list_ajax');
Route::get('/city_list', [CityController::class, 'list'])->name('city_list');
Route::get('/city_type', [CityController::class, 'add'])->name('city_type');
Route::get('/city_type/{id}', [CityController::class, 'edit'])->name('city_type_edit');
Route::post('/city_type_store', [CityController::class, 'save'])->name('city_type_store');

//system->region
Route::get('/region_list', [RegionController::class, 'list'])->name('region_list');
Route::get('/region_type', [RegionController::class, 'add'])->name('region_type');
Route::get('/region_type/{id}', [RegionController::class, 'edit'])->name('region_type_edit');
Route::post('/region_type_store', [RegionController::class, 'save'])->name('region_type_store');

//system->sub region
Route::get('/subregion_list_ajax', [SubRegionController::class, 'subregion_list_ajax'])->name('subregion_list_ajax');
Route::get('/subregion_list', [SubRegionController::class, 'list'])->name('subregion_list');
Route::get('/subregion_type', [SubRegionController::class, 'add'])->name('subregion_type');
Route::get('/subregion_type/{id}', [SubRegionController::class, 'edit'])->name('subregion_type_edit');
Route::post('/sub_region_store', [SubRegionController::class, 'save'])->name('sub_region_store');

//system->customer type
Route::get('/distributor_list', [CustomerTypeController::class, 'list'])->name('distributor_list');
Route::get('/distributor', [CustomerTypeController::class, 'add'])->name('distributor');
Route::get('/distributor/{id}', [CustomerTypeController::class, 'edit'])->name('distributor_edit');
Route::post('/distributor_store', [CustomerTypeController::class, 'save'])->name('distributor_store');
Route::get('distributor_list_ajax', [CustomerTypeController::class, 'list_ajax'])->name('distributor_list_ajax');
//system->customer category 
Route::get('/customer_category_list', [CustomerCategoryController::class, 'list'])->name('customer_category_list');
Route::get('/customer_category_type', [CustomerCategoryController::class, 'add'])->name('customer_category_type');
Route::get('/customer_category_type/{id}', [CustomerCategoryController::class, 'edit'])->name('customer_category_type_edit');
Route::post('/customer_category_store', [CustomerCategoryController::class, 'save'])->name('customer_category_store'); 

Route::get('customer_category_list_ajax', [CustomerCategoryController::class, 'list_ajax'])->name('customer_category_list_ajax');

//system->asset category 
/* Route::get('/assetss_category_list_ajax', [AssetCategoryController::class, 'assetss_category_list_ajax'])->name('assetss_category_list_ajax');
Route::get('/asset_category_list', [AssetCategoryController::class, 'list'])->name('asset_category_list');
Route::get('/asset_category', [AssetCategoryController::class, 'add'])->name('asset_category');
Route::get('/asset_category/{id}', [AssetCategoryController::class, 'edit'])->name('asset_category_edit');
Route::post('/assetss_category_store', [AssetCategoryController::class, 'save'])->name('assetss_category_store'); 
    */
//system->vehicle  brand
Route::get('/vehicle_brand_list_ajax', [VehicleBrandController::class, 'vehicle_brand_list_ajax'])->name('vehicle_brand_list_ajax'); 
Route::get('/vehicle_brand_list', [VehicleBrandController::class, 'list'])->name('vehicle_brand_list');
Route::get('/vehicle_brand_type', [VehicleBrandController::class, 'add'])->name('vehicle_brand_type');
Route::get('/vehicle_brand_type/{id}', [VehicleBrandController::class, 'edit'])->name('vehicle_brand_type_edit');
Route::post('/vehicle_brand_type_store', [VehicleBrandController::class, 'save'])->name('vehicle_brand_type_store');

//system->vehicle type
Route::get('/vehicle_list_ajax', [VehicleTypeController::class, 'vehicle_list_ajax'])->name('vehicle_list_ajax');
Route::get('/vehicle_type_list', [VehicleTypeController::class, 'list'])->name('vehicle_type_list');
Route::get('/vehicle_type', [VehicleTypeController::class, 'add'])->name('vehicle_type');
Route::get('/vehicle_type/{id}', [VehicleTypeController::class, 'edit'])->name('vehicle_type_edit');

Route::post('/vehicle_type_store', [VehicleTypeController::class, 'save'])->name('vehicle_type_store');
 
//system ->salesman type
Route::get('/salesman_type_list', [SalesmanTypeController::class, 'list'])->name('salesman_type_list');
Route::get('/salesman_type_list_ajax', [SalesmanTypeController::class, 'salesman_type_list_ajax'])->name('salesman_type_list_ajax');
Route::get('/salesman_type', [SalesmanTypeController::class, 'add'])->name('salesman_type');
Route::get('/salesman_type/{id}', [SalesmanTypeController::class, 'edit'])->name('salesman_type_edit');
Route::post('/salesman_type_store', [SalesmanTypeController::class, 'save'])->name('salesman_type_store');

//system ->Uom
Route::get('/uom_list_ajax', [UnitOfMeasurementController::class, 'uom_list_ajax'])->name('uom_list_ajax');
Route::get('/unit_of_measurement_list', [UnitOfMeasurementController::class, 'list'])->name('unit_of_measurement_list');
Route::get('/unit_of_measurement_type', [UnitOfMeasurementController::class, 'add'])->name('unit_of_measurement_type');
Route::get('/unit_of_measurement/{id}', [UnitOfMeasurementController::class, 'edit'])->name('unit_of_measurement_edit');
Route::post('/unit_of_measurement_store', [UnitOfMeasurementController::class, 'save'])->name('unit_of_measurement_store');

//system->unit conversion
Route::get('/unit_conversion_list', [UnitConversionController::class, 'list'])->name('unit_conversion_list');
Route::get('/unit_conversion_type', [UnitConversionController::class, 'add'])->name('unit_conversion_type');
Route::get('/unit_conversion_list_ajax', [UnitConversionController::class, 'unit_conversion_list_ajax1'])->name('unit_conversion_list_ajax');
Route::get('/unit_conversion/{id}', [UnitConversionController::class, 'edit'])->name('unit_conversion_edit');
Route::post('/unit_of_conversion_store', [UnitConversionController::class, 'save'])->name('unit_of_conversion_store');

//system->material category
Route::get('/material_category_list_ajax', [MaterialCategoryController::class, 'material_category_list_ajax'])->name('material_category_list_ajax');
Route::get('/material_category_list', [MaterialCategoryController::class, 'list'])->name('material_category_list');
Route::get('/material_category_type', [MaterialCategoryController::class, 'add'])->name('material_category_type');
Route::get('/material_category/{id}', [MaterialCategoryController::class, 'edit'])->name('material_category_edit');
Route::post('/material_category_store', [MaterialCategoryController::class, 'save'])->name('material_category_store');

//system->Type
Route::get('/type_list', [TypeController::class, 'list'])->name('type_list');
Route::get('/type_system', [TypeController::class, 'add'])->name('type_system');
Route::get('/type/{id}', [TypeController::class, 'edit'])->name('type');
Route::post('/type_store', [TypeController::class, 'save'])->name('type_store');

Route::get('/material_type_list_ajax', [TypeController::class, 'ajax_list'])->name('material_type_list_ajax');


//system->sales target type 
Route::get('/sales_target_type_list', [SalesTargetTypeController::class, 'list'])->name('sales_target_type_list');
Route::get('/sales_target_list_ajax', [SalesTargetTypeController::class, 'sales_target_list_ajax'])->name('sales_target_list_ajax');
Route::get('/sales_target_type', [SalesTargetTypeController::class, 'add'])->name('sales_target_type');
Route::get('/sales_target_type/{id}', [SalesTargetTypeController::class, 'edit'])->name('sales_target_type_edit');
Route::post('/sales_target_type_store', [SalesTargetTypeController::class, 'save'])->name('sales_target_type_store');

//system->discount type
Route::get('/discount_type_list', [DiscountTypeController::class, 'list'])->name('discount_type_list');
Route::get('/discount_type', [DiscountTypeController::class, 'add'])->name('discount_type');
Route::get('/discount_type_list_ajax', [DiscountTypeController::class, 'discount_type_list_ajax'])->name('discount_type_list_ajax');
Route::get('/discount_type/{id}', [DiscountTypeController::class, 'edit'])->name('discount_type_edit');
Route::post('/discount_type_store', [DiscountTypeController::class, 'save'])->name('discount_type_store');

//system ->expense type
Route::get('/expense_type_list_ajax', [ExpenseTypeController::class, 'expense_type_list_ajax'])->name('expense_type_list_ajax'); 
Route::get('/expense_type_list', [ExpenseTypeController::class, 'list'])->name('expense_type_list');
Route::get('/expense_type', [ExpenseTypeController::class, 'add'])->name('expense_type');
Route::get('/expense_type/{id}', [ExpenseTypeController::class, 'edit'])->name('expense_type_edit');
Route::post('/expense_type_store', [ExpenseTypeController::class, 'save'])->name('expense_type_store');



//system->user role  

Route::get('/user_role_list_ajax', [UserRoleController::class, 'user_role_list_ajax'])->name('user_role_list_ajax');
Route::get('/user_role_list', [UserRoleController::class, 'list'])->name('user_role_list');
Route::get('/user_role', [UserRoleController::class, 'add'])->name('user_role');
Route::get('/user_role/{id}', [UserRoleController::class, 'edit'])->name('user_role_edit');
Route::post('/user_role_store', [UserRoleController::class, 'save'])->name('user_role_store');
Route::get('/user_role_export', [UserRoleController::class, 'user_role_export'])->name('user_role_export');

//system ->brand type
Route::get('/brand_type_list_ajax', [BrandTypeController::class, 'brand_type_list_ajax'])->name('brand_type_list_ajax');
Route::get('/brand_type_list', [BrandTypeController::class, 'list'])->name('brand_type_list');
Route::get('/brand_type', [BrandTypeController::class, 'add'])->name('brand_type');
Route::get('/brand_type/{id}', [BrandTypeController::class, 'edit'])->name('brand_type_edit');
Route::post('/brand_type_store', [BrandTypeController::class, 'save'])->name('brand_type_store');

// system->location
Route::get('/location_list', [LocationController::class, 'list'])->name('location_list');
Route::get('/storage_location_list_ajax', [LocationController::class, 'storage_location_list_ajax'])->name('storage_location_list_ajax');               
Route::get('/location', [LocationController::class, 'add'])->name('location');
Route::get('/location/{id}', [LocationController::class, 'edit'])->name('location_edit');
Route::post('/location_store', [LocationController::class, 'save'])->name('location_store');

//system->payment term
Route::get('/payment_term', [PaymentTermController::class, 'add'])->name('payment_term');
Route::get('/payment_term/{id}', [PaymentTermController::class, 'edit'])->name('payment_term_edit');
Route::get('/payment_term_list', [PaymentTermController::class, 'list'])->name('payment_term_list');
Route::post('/payment_term_store', [PaymentTermController::class, 'save'])->name('payment_term_store');
Route::get('payment_term_list_ajax', [PaymentTermController::class, 'list_ajax'])->name('payment_term_list_ajax');

//system ->expense_category
Route::get('/expense_category_list_ajax', [ExpenseCategoryController::class, 'expense_category_list_ajax'])->name('expense_category_list_ajax');
Route::get('/expense_category_list', [ExpenseCategoryController::class, 'list'])->name('expense_category_list');
Route::get('/expense_category_type', [ExpenseCategoryController::class, 'add'])->name('expense_category_type');
Route::get('/expense_category_edit/{id}',[ExpenseCategoryController::class, 'edit'])->name('expense_category_edit');
Route::post('/expense_category_store', [ExpenseCategoryController::class, 'save'])->name('expense_category_store');

//Manage Code
Route::get('/manage_code', [ManageCodeController::class, 'manage_code'])->name('manage_code'); 
Route::post('/manage_code_store', [ManageCodeController::class, 'save'])->name('manage_code_store');

//System-> SupplierType
Route::get('/supplier_type_list', [SupplierTypeController::class, 'list'])->name('supplier_type_list');
Route::get('/supplier_type', [SupplierTypeController::class, 'add'])->name('supplier_type');
Route::get('/supplier_type/{id}', [SupplierTypeController::class, 'edit'])->name('supplier_type_list_edit');
Route::get('/supplier_type_list_ajax', [SupplierTypeController::class, 'supplier_type_list_ajax1'])->name('supplier_type_list_ajax');
Route::post('/supplier_type_store', [SupplierTypeController::class, 'save'])->name('supplier_type_store');

//system->material category new
Route::get('/material_category_new_list_ajax', [MaterialCategoryNewController::class, 'material_category_new_list_ajax'])->name('material_category_new_list_ajax');
Route::get('/material_category_new_list', [MaterialCategoryNewController::class, 'list'])->name('material_category_new_list');
Route::get('/material_category_new_type', [MaterialCategoryNewController::class, 'add'])->name('material_category_new_type');
Route::get('/material_category_new/{id}', [MaterialCategoryNewController::class, 'edit'])->name('material_category_new_edit');
Route::post('/material_category_new_store', [MaterialCategoryNewController::class, 'save'])->name('material_category_new_store');

//Route Transaction-> invoice
Route::get('/salesman_invoice_list', [SalesmanInvoiceController::class, 'list'])->name('salesman_invoice_list');
Route::get('/route_invoice_list_ajax', [SalesmanInvoiceController::class, 'route_invoice_list_ajax'])->name('route_invoice_list_ajax');
Route::get('/salesman_invoice', [SalesmanInvoiceController::class, 'add'])->name('salesman_invoice');
Route::get('/material_detalis/{id}', [SalesmanInvoiceController::class, 'material_detalis'])->name('material_detalis');
Route::post('/salesman_invoice_store', [SalesmanInvoiceController::class, 'save'])->name('salesman_invoice_store');
Route::get('/saleman_invoice/get_trading/{id}', [SalesmanInvoiceController::class, 'get_trading'])->name('get_trading');
Route::get('/saleman_invoice/salesman/{id}', [SalesmanInvoiceController::class, 'salesman'])->name('salesman');
Route::get('/get_material', [SalesmanInvoiceController::class, 'get_material'])->name('get_material');
Route::get('/get_material_detailsUom/{id}/{row}', [SalesmanInvoiceController::class, 'get_material_detailsUom'])->name('get_material_detailsUom');
Route::get('/get_material_price/{warehouse}/{id}/{val}', [SalesmanInvoiceController::class, 'get_material_price'])->name('get_material_price');
Route::get('/check_availbl_stock/{warehouse}/{id}/{val}', [SalesmanInvoiceController::class, 'check_availbl_stock'])->name('check_availbl_stock');
 
Route::get('/get_material_alt_packing_size/{id}/{val}', [SalesmanInvoiceController::class, 'get_material_alt_packing_size'])->name('get_material_alt_packing_size');
Route::get('/salesman_invoice_view/{id}', [SalesmanInvoiceController::class, 'view'])->name('salesman_invoice_view');
Route::get('/saleman_invoice/get_customer/{id}', [SalesmanInvoiceController::class, 'get_customer'])->name('get_customer');
Route::get('/get_routename_filter_for_salesInvoice/{id}/{url_route}', [SalesmanInvoiceController::class, 'get_routename_filter_for_salesInvoice'])->name('get_routename_filter_for_salesInvoice');
Route::get('/get_material_vat/{id}', [SalesmanInvoiceController::class, 'get_material_vat'])->name('get_material_vat');
Route::get('/route_invoice_export/{id}', [SalesmanInvoiceController::class, 'route_invoice_export'])->name('route_invoice_export');
Route::get('/route_invoice_pdf/{id}', [SalesmanInvoiceController::class, 'route_invoice_pdf'])->name('route_invoice_pdf');
Route::get('/saleman_invoice/get_getcustor_region_category/{id}', [SalesmanInvoiceController::class, 'get_getcustor_region_category'])->name('get_getcustor_region_category');

Route::get('/salesman_invoice/{type}/{delivery_id}', [SalesmanInvoiceController::class, 'get_delivery_number_details'])->name('salesman_invoice_delivery');

Route::get('/saleman_invoice/get_all_delivery', [SalesmanInvoiceController::class, 'get_all_delivery'])->name('saleman_invoice/get_all_delivery');
Route::get('/route_invoice_get_discount/{dmaterial_id}/{dbrand_id}/{cat_wise_total}/{dcategory_id}/{discount_for}/{quantity}/{customer_segment}/{customer_region}', [SalesmanInvoiceController::class, 'company_get_discount'])->name('company_get_discount');
Route::get('/route_invoice_ifris_details/{id}', [SalesmanInvoiceController::class, 'route_invoice_ifris_details'])->name('route_invoice_ifris_details');
Route::post('/route_invoice_reverse', [SalesmanInvoiceController::class, 'reverse'])->name('route_invoice_reverse');

// Route Transaction-> Return Sales
Route::get('/return_sales_list_ajax', [ReturnSalesController::class, 'return_sales_list_ajax'])->name('return_sales_list_ajax');
Route::get('/return_sales_list', [ReturnSalesController::class, 'list'])->name('return_sales_list');
Route::get('/return_sales', [ReturnSalesController::class, 'add'])->name('return_sales');
Route::get('/return_sales_view/{id}', [ReturnSalesController::class, 'view'])->name('return_sales_view');
Route::get('/return_sales_export/{id}', [ReturnSalesController::class, 'return_sales_export'])->name('return_sales_export');
Route::get('/return_sales_pdf/{id}', [ReturnSalesController::class, 'return_sales_pdf'])->name('return_sales_pdf');
Route::get('/return_sales_sync/{id}', [ReturnSalesController::class, 'return_sales_sync'])->name('return_sales_sync');

Route::get('/get_material_return_alt_packing_size/{id}/{val}', [ReturnSalesController::class, 'get_material_return_alt_packing_size'])->name('get_material_return_alt_packing_size');
//Route::get('/material_detalis/{id}', [ReturnSalesController::class, 'material_detalis'])->name('material_detalis');
Route::post('/return_sales_store', [ReturnSalesController::class, 'save'])->name('return_sales_store');
Route::get('/return_sales/get_trading/{id}', [ReturnSalesController::class, 'get_trading'])->name('return_sales_get_trading');
Route::get('/return_sales/salesman_return/{id}', [ReturnSalesController::class, 'salesman_return'])->name('salesman_return');
Route::get('/return_sales_get_material', [ReturnSalesController::class, 'get_material'])->name('return_sales_get_material');
Route::get('/return_sales_detailsUom/{id}/{row}', [ReturnSalesController::class, 'get_material_detailsUom'])->name('return_sales_detailsUom');
Route::get('/return_sales_material_price/{id}/{val}', [ReturnSalesController::class, 'get_material_price'])->name('return_sales_material_price');
Route::get('/return_sales/get_customer/{id}', [ReturnSalesController::class, 'get_customer'])->name('get_customer');
Route::get('/get_resion/{id}', [ReturnSalesController::class, 'get_resion'])->name('get_resion');
Route::get('/get_material_vat_return_sales/{id}', [ReturnSalesController::class, 'get_material_vat'])->name('get_material_vat_return_sales');
//Route::get('/get_routename_filter/{id}', [ReturnSalesController::class, 'get_routename_filter'])->name('get_routename_filter');
Route::get('/get_return_filter/{id}/{url_return}', [ReturnSalesController::class, 'get_return_filter'])->name('get_return_filter');  
Route::post('/cancel_route_return', [ReturnSalesController::class, 'cancel_route_return'])->name('cancel_route_return');
Route::get('/route_return_approval/{id}', [ReturnSalesController::class, 'approval'])->name('route_return_approval');
Route::post('/route_return_modified', [ReturnSalesController::class, 'route_return_modified'])->name('route_return_modified'); 
Route::get('/return_sales/get_route/{id}', [ReturnSalesController::class, 'get_route'])->name('get_route');
Route::get('/get_material_detailsUom_route_return/{id}/{row}', [ReturnSalesController::class, 'get_material_detailsUom_route_return'])->name('get_material_detailsUom_route_return');

//Route Transaction-> Salesman Unload 
Route::get('/salesman_unload_list', [SalesmanUnloadController::class, 'list'])->name('salesman_unload_list');
Route::get('/stock_unload',[SalesmanUnloadController::class, 'stock_unload'])->name('stock_unload');
Route::get('/salesman_unload',[SalesmanUnloadController::class, 'add'])->name('salesman_unload');
Route::get('/salesman_unload_list_ajax', [SalesmanUnloadController::class, 'salesman_unload_list_ajax'])->name('salesman_unload_list_ajax');
Route::get('/salesman_unload_view/{id}', [SalesmanUnloadController::class, 'view'])->name('salesman_unload_view');
Route::get('/get_filter_data/{date}/{todate}', [SalesmanUnloadController::class, 'get_filter_data'])->name('get_filter_data');
Route::get('/get_route_filter/{id}/{url_route}', [SalesmanUnloadController::class, 'get_route_filter'])->name('get_route_filter');
Route::get('/salesman_unloadexcelexport/{id}', [SalesmanUnloadController::class, 'export'])->name('salesman_unloadexcelexport');
Route::get('/salesman_unloadpdfexport/{id}', [SalesmanUnloadController::class, 'exportpdf'])->name('salesman_unloadpdfexport');
Route::get('/get_route_for_salesman_load/{id}', [SalesmanUnloadController::class, 'get_route'])->name('get_route');
Route::get('/saleman_unload/get_salesmans/{id}', [SalesmanUnloadController::class, 'get_salesmans'])->name('get_salesmans');
Route::get('/get_warehouse_stock_id/{id}', [SalesmanUnloadController::class, 'get_warehouse_stock_id'])->name('get_warehouse_stock_id');
Route::get('/get_salesmans_id/{id}', [SalesmanUnloadController::class, 'get_salesmans_id'])->name('get_salesmans_id');
Route::get('/stock_unload/{route_id}/{warehouse_id}/{salesmans_id}', [SalesmanUnloadController::class, 'get_stock_unload'])->name('stock_unloads');
 
Route::post('/stock_reconciation_save', [SalesmanUnloadController::class, 'save'])->name('stock_reconciation_save');
Route::post('/save_route_unload', [SalesmanUnloadController::class, 'save_route_unload'])->name('save_route_unload');

//Route Transaction-> Salesman Load
Route::get('/salesman_load_list', [SalesmanLoadController::class, 'list'])->name('salesman_load_list');
Route::get('/salesman_load_list_ajax', [SalesmanLoadController::class, 'list_ajax'])->name('salesman_load_list_ajax');
Route::get('/salesman_load', [SalesmanLoadController::class, 'add'])->name('salesman_load');
Route::get('/saleman_load/get_salesman/{id}',[SalesmanLoadController::class, 'get_salesman'])->name('get_salesman');
Route::get('/salesman_load_view/{id}', [SalesmanLoadController::class, 'view'])->name('salesman_load_view');
Route::post('/salesman_load_store', [SalesmanLoadController::class, 'save'])->name('salesman_load_store');
Route::post('/salesman_load_modified', [SalesmanLoadController::class, 'salesman_load_modified'])->name('salesman_load_modified'); 
Route::get('/check_availbl_stocks123/{warehouse}/{id}/{val}', [SalesmanLoadController::class, 'check_availbl_stocks123'])->name('check_availbl_stocks123');
Route::get('/get_load_material_alt_packing_size/{id}/{val}', [SalesmanLoadController::class, 'get_material_alt_packing_size'])->name('get_load_material_alt_packing_size');
Route::get('/get_approved/{id}', [SalesmanLoadController::class, 'get_approved'])->name('get_approved');

Route::get('/reverse_reserve_stock/{id}', [SalesmanLoadController::class, 'reverse_reserve_stock'])->name('reverse_reserve_stock');

Route::post('/get_cancel_load', [SalesmanLoadController::class, 'get_cancel_load'])->name('get_cancel_load');
//Route::get('/get_filter_data/{date}/{todate}', [SalesmanLoadController::class, 'get_filter_data'])->name('get_filter_data');
Route::get('/get_material_detailsUom11/{id}/{row}', [SalesmanLoadController::class, 'get_material_detailsUom11'])->name('get_material_detailsUom11');
Route::get('/get_material_price11/{id}/{val}/{route_id}', [SalesmanLoadController::class, 'get_material_price'])->name('get_material_price11'); 
 
Route::get('/get_material1', [SalesmanLoadController::class, 'get_material1'])->name('get_material1');
Route::get('/get_material_vat_salesman_load/{id}', [SalesmanLoadController::class, 'get_material_vat'])->name('get_material_vat_salesman_load');
Route::get('/get_route_filter/{id}/{url_route}', [SalesmanLoadController::class, 'get_route_filter'])->name('get_route_filter');  

Route::get('/get_route_warehouse_for_salesman_load/{id}', [SalesmanLoadController::class, 'get_route_warehouse'])->name('get_route_warehouse');  
  
Route::get('/salesmanloadexcelexport/{id}', [SalesmanLoadController::class, 'salesmanloadexcelexport'])->name('salesmanloadexcelexport'); 
Route::get('/get_available_stock_material_salesman_stock/{material_id}/{warehouse}', [SalesmanLoadController::class, 'get_available_stock_material_salesman_stock'])->name('get_available_stock_material_salesman_stock'); 

Route::get('/salesmanloadpdfexport/{id}', [SalesmanLoadController::class, 'salesmanloadpdfexport'])->name('salesmanloadpdfexport'); 
 

// Route Transaction->OutStanding
Route::get('/outstanding_list_ajax', [OutstandingController::class, 'outstanding_list_ajax'])->name('outstanding_list_ajax');
Route::get('/outstanding_list', [OutstandingController::class, 'outstanding_view'])->name('outstanding_list');
Route::get('/get_routename_filter1/{id}/{url_route}', [OutstandingController::class, 'get_routename_filter'])->name('get_routename_filter1');
Route::get('/get_outlet_customer_filter/{id}/{url_customer}', [OutstandingController::class, 'get_outlet_customer_filter'])->name('get_outlet_customer_filter');
Route::get('/get_salesman_filter_for_route_outstanding/{id}/{url_salesman}', [OutstandingController::class, 'get_salesman_filter'])->name('get_salesman_filter_for_route_outstanding');

//Route Transaction-> Credit Collection
Route::get('/credit_collection_list', [CreditCollectionController::class, 'list'])->name('credit_collection_list');
Route::get('/credit_collection_list_ajax', [CreditCollectionController::class, 'credit_collection_list_ajax'])->name('credit_collection_list_ajax');
Route::get('/credit_collection_view/{id}', [CreditCollectionController::class, 'view'])->name('credit_collection_view');
Route::get('/route_collection_export/{id}', [CreditCollectionController::class, 'route_collection_export'])->name('route_collection_export');
Route::get('/route_collection_pdf/{id}', [CreditCollectionController::class, 'route_collection_pdf'])->name('route_collection_pdf');

Route::post('/route_collection_store', [CreditCollectionController::class, 'route_collection_save'])->name('route_collection_store');

Route::get('route_collection', [CreditCollectionController::class, 'add'])->name('route_collection');
Route::get('route_collection/get_trading/{route_id}', [CreditCollectionController::class, 'get_trading'])->name('route_collection/get_trading');

Route::get('route_collection/get_customer/{trading_add}', [CreditCollectionController::class, 'get_customer'])->name('route_collection/get_customer');

Route::get('route_collection/{cus_id}/{collection_date}', [CreditCollectionController::class, 'get_outstanding'])->name('route_collection/get_outstanding');
 
//Route Transaction-> Salesman Target
Route::get('/salesman_target', [SalesmanTargetController::class, 'add'])->name('salesman_target');
Route::get('/get_routename_filter2/{id}', [SalesmanTargetController::class, 'get_routename_filter'])->name('get_routename_filter2');
Route::get('/salesman_target_view/{id}', [SalesmanTargetController::class, 'view'])->name('salesman_target_view');
Route::post('/salesman_target_store', [SalesmanTargetController::class, 'save'])->name('salesman_target_store');
Route::get('/salesman_target_list_ajax', [SalesmanTargetController::class, 'salesman_target_list_ajax'])->name('salesman_target_list_ajax');
Route::get('/salesman_target_list', [SalesmanTargetController::class, 'list'])->name('salesman_target_list');
Route::get('/salesman_target/{id}',[SalesmanTargetController::class, 'edit'])->name('salesman_target_edit');
Route::get('/salesman_target_category/{id}/{applied_on}', [SalesmanTargetController::class, 'salesman_target_category'])->name('salesman_target_category');
 
//Company Transaction-> Sales Order
Route::get('/sales_order_list_ajax', [SalesOrderController::class, 'sales_order_list_ajax'])->name('sales_order_list_ajax');
Route::get('/sales_order_list', [SalesOrderController::class, 'list'])->name('sales_order_list');
Route::get('/sales_order', [SalesOrderController::class, 'add'])->name('sales_order');
Route::get('/sales_order_edit/{id}', [SalesOrderController::class, 'edit'])->name('sales_order_edit');
Route::post('/sales_order_store', [SalesOrderController::class, 'save'])->name('sales_order_store');
Route::get('/company_get_material', [SalesOrderController::class, 'get_material'])->name('company_get_material');
Route::get('/company_get_material_detailsUom/{id}/{row}', [SalesOrderController::class, 'get_material_detailsUom1'])->name('company_get_material_detailsUom');
Route::get('/company_get_material_price/{id}/{val}/{pricing_for}/{based_on}', [SalesOrderController::class, 'get_material_price'])->name('company_get_material_price');
Route::get('/sales_order_view/{id}', [SalesOrderController::class, 'view'])->name('company_sales_order_view');
Route::get('/order_get_customer/{id}', [SalesOrderController::class, 'sales_order_get_customer'])->name('order_get_customer');
Route::get('/order_distributer_base_customer/{id}', [SalesOrderController::class, 'order_distributer_base_customer'])->name('order_distributer_base_customer');
Route::get('/get_all_distributer_customer/{id}', [SalesOrderController::class, 'get_all_distributer_customer'])->name('get_all_distributer_customer');
Route::get('/order_get_customer_tin/{id}', [SalesOrderController::class, 'order_get_customer_tin'])->name('order_get_customer_tin');
Route::get('/order_get_warehouse/{id}', [SalesOrderController::class, 'order_get_warehouse'])->name('order_get_warehouse');
Route::get('/order_manufacturer_warehouse/{id}', [SalesOrderController::class, 'order_manufacturer_warehouse'])->name('order_manufacturer_warehouse');
Route::get('/order_get_resion/{id}', [SalesOrderController::class, 'get_resion'])->name('order_get_resion');
Route::post('/sales_order_update', [SalesOrderController::class, 'sales_order_update'])->name('sales_order_update');
Route::get('/salesorderexport/{id}', [SalesOrderController::class, 'export'])->name('salesorderexport');
Route::get('/salesorderexport_pdf/{id}', [SalesOrderController::class, 'sale_order_pdf'])->name('salesorderexport_pdf'); 
Route::get('/get_seles_direct_customer_list/{id}', [SalesOrderController::class, 'get_seles_direct_customer_list'])->name('get_seles_direct_customer_list'); 

Route::get('/company_get_material_excise/{id}', [SalesOrderController::class, 'company_get_material_excise'])->name('company_get_material_excise');
Route::get('/get_return_code/{id}', [SalesOrderController::class, 'get_return_code'])->name('get_return_code');
Route::get('/get_sales_order_material_alt_packing_size/{id}/{val}', [SalesOrderController::class, 'get_material_alt_packing_size'])->name('get_material_alt_packing_size');
Route::get('/company_get_material_vat/{id}', [SalesOrderController::class, 'company_get_material_vat'])->name('company_get_material_vat');
Route::get('/get_warehousename_filter/{id}/{url_warehouse}', [SalesOrderController::class, 'get_warehousename_filter'])->name('get_warehousename_filter');
Route::get('/company_get_discount/{dmaterial_id}/{dbrand_id}/{dcategory_id}/{discount_for}/{quantity}', [SalesOrderController::class, 'company_get_discount'])->name('company_get_discount');

Route::post('/cancel_s_orders', [SalesOrderController::class, 'cancel_s_orders'])->name('cancel_s_orders');
Route::get('/s_order_approval/{id}', [SalesOrderController::class, 'approval'])->name('s_order_approval');

//Company Transaction-> Return Order
Route::get('/company_return_order_list_ajax', [ReturnOrderController::class, 'company_return_order_list_ajax'])->name('company_return_order_list_ajax');
Route::get('/return_order_list', [ReturnOrderController::class, 'list'])->name('return_order_list');
Route::get('/return_order', [ReturnOrderController::class, 'add'])->name('return_order');
Route::get('/return_order_edit/{id}', [ReturnOrderController::class, 'edit'])->name('return_order_edit');
Route::get('/return_order_view/{id}', [ReturnOrderController::class, 'view'])->name('company_return_order_view');
Route::get('/return_order_get_customer/{id}', [ReturnOrderController::class, 'get_customer'])->name('order_get_customer');
Route::get('/return_order_get_customer_tin/{id}', [ReturnOrderController::class, 'get_customer_tin'])->name('return_order_get_customer_tin');
Route::get('/return_order_get_warehouse/{id}', [ReturnOrderController::class, 'get_warehouse'])->name('return_order_get_warehouse');
Route::get('/return_order_get_resion/{id}', [ReturnOrderController::class, 'get_resions'])->name('return_order_get_resion');
Route::get('/return_get_material', [ReturnOrderController::class, 'get_materials'])->name('return_get_material');
Route::get('/return_get_material_detailsUom/{id}/{row}', [ReturnOrderController::class, 'get_material_detailsUom1'])->name('return_get_material_detailsUom');
// Route::get('/return_get_material_price/{id}/{val}', [ReturnOrderController::class, 'get_material_price'])->name('return_get_material_price');
Route::get('/return_get_material_pricess/{id}/{val}/{pricing_for}/{based_on}', [ReturnOrderController::class, 'get_material_price'])->name('return_get_material_pricess');
Route::get('/return_get_material_alt_packing_size/{id}/{val}', [ReturnOrderController::class, 'material_alt_packing_size'])->name('return_get_material_alt_packing_size');
Route::get('/get_return_warehouse_filter/{id}/{url_warehouse}', [ReturnOrderController::class, 'get_list_warehouse'])->name('get_return_warehouse_filter');
Route::get('/company_get_material_excises/{id}', [ReturnOrderController::class, 'company_get_material_excises'])->name('company_get_material_excises');
Route::get('/company_get_material_vatss/{id}', [ReturnOrderController::class, 'company_get_material_vatss'])->name('company_get_material_vatss');
 
Route::post('/return_order_store', [ReturnOrderController::class, 'save'])->name('return_order_store'); 
Route::get('/returnorderexport/{id}', [ReturnOrderController::class, 'export'])->name('returnorderexport');
Route::get('/returnorderexport_pdf/{id}', [ReturnOrderController::class, 'pdf'])->name('returnorderexport_pdf'); 
Route::get('/get_seles_direct_customer_return_list/{id}', [ReturnOrderController::class, 'get_seles_direct_customer_return_list'])->name('get_seles_direct_customer_return_list'); 


Route::post('/cancel_r_orders', [ReturnOrderController::class, 'cancel_r_orders'])->name('cancel_r_orders');
Route::get('/r_order_approval/{id}', [ReturnOrderController::class, 'approval'])->name('r_order_approval');

//Company Transaction-> Company Delivery
Route::get('/company_delivery_list_ajax', [CompanyDeliveryController::class, 'company_delivery_list_ajax'])->name('company_delivery_list_ajax');  
Route::get('/delivery_list', [CompanyDeliveryController::class, 'list'])->name('delivery_list');
Route::get('/delivery_order', [CompanyDeliveryController::class, 'add'])->name('delivery_order');
Route::post('/sales_delivery_store', [CompanyDeliveryController::class, 'save'])->name('sales_delivery_store');
Route::get('/delivery_get_material', [CompanyDeliveryController::class, 'get_material'])->name('delivery_get_material');
Route::get('/deliver_get_material_detailsUom/{id}/{row}', [CompanyDeliveryController::class, 'get_material_detailsUom1'])->name('deliver_get_material_detailsUom');
Route::get('/delivery_get_material_price/{id}/{val}', [CompanyDeliveryController::class, 'get_material_price'])->name('delivery_get_material_price');
Route::get('/get_delevery_material_alt_packing_size/{id}/{val}', [CompanyDeliveryController::class, 'get_material_alt_packing_size'])->name('get_delevery_material_alt_packing_size');
Route::get('/delivery_view/{id}', [CompanyDeliveryController::class, 'view'])->name('delivery_view');
Route::get('/get_order_number/{id}/{cust_id}', [CompanyDeliveryController::class, 'get_order_number'])->name('get_order_number');
Route::get('/delivery_order/{id}/{return}/{cust_type}/{distibutor_id}/{custommer_id}', [CompanyDeliveryController::class, 'get_order_number_details'])->name('get_order_number_details');
//Route::get('/order_get_warehouse/{id}', [SalesOrderController::class, 'order_get_warehouse'])->name('order_get_warehouse');
//Route::get('/order_get_resion/{id}', [SalesOrderController::class, 'get_resion'])->name('order_get_resion');
Route::get('/delevery_get_material_excise/{id}', [CompanyDeliveryController::class, 'company_get_material_excise'])->name('delevery_get_material_excise');
Route::get('/delevery_get_material_vat/{id}', [CompanyDeliveryController::class, 'company_get_material_vat'])->name('delevery_get_material_vat');
Route::get('/get_warehousename_filter_delivery/{id}/{warehoouse_name_filter}', [CompanyDeliveryController::class, 'get_warehousename_filter_delivery'])->name('get_warehousename_filter_delivery');
Route::get('/get_return_code_delevery/{id}', [CompanyDeliveryController::class, 'get_return_code_delevery'])->name('get_return_code_delevery');
Route::get('/get_route_return_number/{id}', [CompanyDeliveryController::class, 'get_return_number'])->name('get_route_return_number');

Route::get('/deliveryexport/{id}', [CompanyDeliveryController::class, 'deliver_export'])->name('deliveryexport');
Route::get('/deliveryexport_pdf/{id}', [CompanyDeliveryController::class, 'deliver_export_pdf'])->name('deliveryexport_pdf');
Route::get('/order_distributer_base_customer_delivery/{id}', [CompanyDeliveryController::class, 'order_distributer_base_customer_delivery'])->name('order_distributer_base_customer_delivery');
Route::get('/sales_order_get_customer_delivery/{id}', [CompanyDeliveryController::class, 'sales_order_get_customer_delivery'])->name('sales_order_get_customer_delivery');
Route::get('/get_all_distributer_customer_delivery/{id}', [CompanyDeliveryController::class, 'get_all_distributer_customer_delivery'])->name('get_all_distributer_customer_delivery');
Route::get('/order_get_warehouse_delivery/{id}', [CompanyDeliveryController::class, 'order_get_warehouse_delivery'])->name('order_get_warehouse_delivery');

Route::get('/approved_status/{id}', [CompanyDeliveryController::class, 'approved_status'])->name('approved_status');
Route::post('/cancle_status', [CompanyDeliveryController::class, 'cancle_status'])->name('cancle_status');

//Route Transaction-> Route Delivery
Route::get('/route_delivery_list', [RouteDeliveryController::class, 'list'])->name('route_delivery_list');
Route::get('/route_delivery_list_ajax', [RouteDeliveryController::class, 'route_delivery_list_ajax'])->name('route_delivery_list_ajax');
Route::get('/route_delivery', [RouteDeliveryController::class, 'add'])->name('route_delivery');
Route::get('/route_delivery_edit/{id}', [RouteDeliveryController::class, 'edit'])->name('route_delivery_edit');
Route::post('/route_sales_delivery_store', [RouteDeliveryController::class, 'save'])->name('route_sales_delivery_store');
Route::get('/route_delivery_get_material', [RouteDeliveryController::class, 'get_material'])->name('route_delivery_get_material');
Route::get('/route_deliver_get_material_detailsUom/{id}/{row}', [RouteDeliveryController::class, 'get_material_detailsUom1'])->name('route_deliver_get_material_detailsUom');
Route::get('/route_delivery_get_material_price/{id}/{val}', [RouteDeliveryController::class, 'get_material_price'])->name('route_delivery_get_material_price');
Route::get('/get_route_delevery_material_alt_packing_size/{id}/{val}', [RouteDeliveryController::class, 'get_material_alt_packing_size'])->name('get_route_delevery_material_alt_packing_size');
Route::get('/route_delivery_view/{id}', [RouteDeliveryController::class, 'view'])->name('route_delivery_view');
Route::get('/get_route_order_number/{id}/{order_date}', [RouteDeliveryController::class, 'get_order_number'])->name('get_route_order_number');
Route::get('/get_route_return_number/{id}', [RouteDeliveryController::class, 'get_return_number'])->name('get_route_return_number');
/* Route::get('/route_delivery_order/{id}/{return}', [RouteDeliveryController::class, 'get_order_number_details'])->name('get_order_number_details'); */
Route::get('/route_delivery_order/{id}/{return}/{order_date}', [RouteDeliveryController::class, 'get_order_number_details'])->name('get_order_number_details');
//Route::get('/route_order_get_warehouse/{id}', [SalesOrderController::class, 'order_get_warehouse'])->name('route_order_get_warehouse');
Route::get('/route_order_get_resion/{id}', [RouteDeliveryController::class, 'get_resion'])->name('route_order_get_resion');
Route::get('/route_delevery_get_material_excise/{id}', [RouteDeliveryController::class, 'company_get_material_excise'])->name('route_delevery_get_material_excise');
Route::get('/route_delevery_get_material_vat/{id}', [RouteDeliveryController::class, 'company_get_material_vat'])->name('route_delevery_get_material_vat');
Route::get('/get_route_warehousename_filter_delivery/{id}/{warehoouse_name_filter}', [RouteDeliveryController::class, 'get_warehousename_filter_delivery'])->name('get_route_warehousename_filter_delivery');
Route::get('/get_route_return_code_delevery/{id}', [RouteDeliveryController::class, 'get_return_code_delevery'])->name('get_route_return_code_delevery'); 
Route::get('/route_delivery_export/{id}', [RouteDeliveryController::class, 'route_delivery_export'])->name('route_delivery_export'); 
Route::get('/route_delivery_pdf/{id}', [RouteDeliveryController::class, 'route_delivery_pdf'])->name('route_delivery_pdf'); 
Route::post('/cancel_route_delivery', [RouteDeliveryController::class, 'cancel_route_delivery'])->name('cancel_route_delivery');
Route::get('/route_delivery_approval/{id}', [RouteDeliveryController::class, 'approval'])->name('route_delivery_approval');
Route::post('/route_delivery_reverse', [RouteDeliveryController::class, 'reverse'])->name('route_delivery_reverse');
Route::get('/load_created_save/{id}', [RouteDeliveryController::class, 'load_created_save'])->name('load_created_save');
Route::get('/delivery_cancel_id/{id}', [RouteDeliveryController::class, 'delivery_cancel_id'])->name('delivery_cancel_id');
Route::post('/delivery_cancel_store_data/{id}/{name}', [RouteDeliveryController::class, 'delivery_cancel_store_data'])->name('delivery_cancel_store_data');
Route::get('/get_material_available_qtydd/{uom_id}/{material_id}', [RouteDeliveryController::class, 'get_material_available_qtydd'])->name('get_material_available_qtydd');
Route::get('/check_availbl_stock_route_delivery/{warehouse}/{id}/{val}', [RouteDeliveryController::class, 'check_availbl_stock_route_delivery'])->name('check_availbl_stock_route_delivery');
Route::get('/get_material_price9_route_delivery/{id}/{val}/{uom}/{reason}', [RouteDeliveryController::class, 'get_material_price9_route_delivery'])->name('get_material_price9_route_delivery');

Route::get('/get_salesman_name_delivery/{order_no}', [RouteDeliveryController::class, 'get_salesman_name_delivery'])->name('get_salesman_name_delivery');

//Company Transaction-> Company Invoice
Route::get('/company_salesinvoice_list_ajax', [CompanyInvoiceController::class, 'company_salesinvoice_list_ajax'])->name('company_salesinvoice_list_ajax');
Route::get('/company_invoice_list', [CompanyInvoiceController::class, 'list'])->name('company_invoice_list');
Route::get('/company_invoice', [CompanyInvoiceController::class, 'add'])->name('company_invoice');
Route::post('/company_invoice_store', [CompanyInvoiceController::class, 'save'])->name('company_invoice_store');
Route::get('/invoice_view/{id}', [CompanyInvoiceController::class, 'view'])->name('invoice_view');
Route::get('/get_delivery_number/{id}/{customer_id}', [CompanyInvoiceController::class, 'get_delivery_number'])->name('get_delivery_number');
Route::get('/company_details/{id}/{return}/{cust_type}/{distibutor_id}/{custommer_id}', [CompanyInvoiceController::class, 'get_delivery_number_details'])->name('company_details');
Route::get('/get_routename_filter_invoice/{id}/{warehouse_filter}', [CompanyInvoiceController::class, 'get_routename_filter_invoice'])->name('get_routename_filter_invoice');

Route::get('/salesinvoiceexport/{id}', [CompanyInvoiceController::class, 'sales_invoice_export'])->name('salesinvoiceexport');
Route::get('/salesinvoiceexport_pdf/{id}', [CompanyInvoiceController::class, 'sales_invoice_export_pdf'])->name('salesinvoiceexport_pdf');

//Company Transaction-> Counter Sales

Route::get('/company_counter_sales_list', [CompanyCounterSalesController::class, 'list'])->name('company_counter_sales_list');
Route::get('/company_countersales_list_ajax', [CompanyCounterSalesController::class, 'company_countersales_list_ajax'])->name('company_countersales_list_ajax');
Route::get('/get_payment_gl_collection_add_row', [CompanyCounterSalesController::class, 'get_payment_gl_collection_add_row'])->name('get_payment_gl_collection_add_row');
Route::get('/get_distiributor_id_hidden/{warehouse_hidden}', [CompanyCounterSalesController::class, 'get_distiributor_id_hidden'])->name('get_distiributor_id_hidden'); 
 

Route::get('/counter_sales_material_detailsUom2/{id}/{row}', [CompanyCounterSalesController::class, 'get_material_detailsUom'])->name('get_material_detailsUom2'); 
Route::get('/company_counter_sales', [CompanyCounterSalesController::class, 'add'])->name('company_counter_sales');
Route::get('/company_counter_sales_edit/{id}', [CompanyCounterSalesController::class, 'edit'])->name('company_counter_sales_edit'); 
Route::post('/company_counter_sales_store', [CompanyCounterSalesController::class, 'save'])->name('company_counter_sales_store');
Route::get('/company_counter_sales_view/{id}', [CompanyCounterSalesController::class, 'view'])->name('company_counter_sales_view');
Route::get('/get_counter_material_alt_packing_s/{id}/{val}', [CompanyCounterSalesController::class, 'get_material_alt_packing_size'])->name('get_counter_material_alt_packing_s');
Route::get('/get_material_outlet_vat/{id}', [CompanyCounterSalesController::class, 'material_vat'])->name('get_material_outlet_vat');
Route::get('/get_material_price_outlets/{uom}/{mat}', [CompanyCounterSalesController::class, 'get_material_price_outlets'])->name('get_material_price_outlets');
  
Route::get('/get_counter_sells_outlet_warehouse_list/{distibutor}', [CompanyCounterSalesController::class, 'get_counter_sells_outlet_warehouse_list'])->name('get_counter_sells_outlet_warehouse_list');

Route::get('/get_counter_sells_cash_customer_list/{distibutor}', [CompanyCounterSalesController::class, 'get_counter_sells_cash_customer_list'])->name('get_counter_sells_cash_customer_list');

Route::get('/get_outlet_warehouse_of_warehouse/{warehouse}', [CompanyCounterSalesController::class, 'get_outlet_warehouse_of_warehouse'])->name('get_outlet_warehouse_of_warehouse');
Route::get('/company_counter_sales_export/{id}', [CompanyCounterSalesController::class, 'counter_sales_export'])->name('company_counter_sales_export');

Route::get('/company_counter_sales_pdf/{id}', [CompanyCounterSalesController::class, 'counter_sales_pdf'])->name('company_counter_sales_pdf');

Route::post('/company_counter_invoice_value', [CompanyCounterSalesController::class, 'company_counter_invoice_value'])->name('company_counter_invoice_value');

Route::get('/get_material_counter', [CompanyCounterSalesController::class, 'get_material_counter'])->name('get_material_counter');
      
Route::get('/company_counter_sales_approved/{id}', [CompanyCounterSalesController::class, 'sales_approved'])->name('company_counter_sales_approved');
Route::get('/company_counter_sales_Rejected/{id}/{reason_name}', [CompanyCounterSalesController::class, 'sales_Rejected'])->name('company_counter_sales_Rejected');
Route::post('/cancel_counter_sales', [CompanyCounterSalesController::class, 'cancel_sales'])->name('cancel_counter_sales');
Route::get('/check_availbl_qty/{warehouse}/{id}/{val}', [CompanyCounterSalesController::class, 'availbl_qty'])->name('check_availbl_qty');
Route::get('/get_available_stock_material_salesman/{warehouse1_id}/{material_id}', [CompanyCounterSalesController::class, 'get_available_stock_material_salesman'])->name('get_available_stock_material_salesman');

//Company Transaction-> Company Colletion finance_colletion_list
Route::get('/company_colletion_list', [CompanyColletionController::class, 'list'])->name('company_colletion_list');
Route::get('/company_collection_list_ajax', [CompanyColletionController::class, 'company_collection_list_ajax'])->name('company_collection_list_ajax');
Route::get('/company_colletion', [CompanyColletionController::class, 'add'])->name('company_colletion');
Route::post('/company_colletion_store', [CompanyColletionController::class, 'save'])->name('company_colletion_store');
Route::get('/company_collection_view/{id}', [CompanyColletionController::class, 'view'])->name('company_collection_view'); 
Route::get('/get_outstanding/{id}', [CompanyColletionController::class, 'get_outstanding'])->name('get_outstanding');
Route::get('/outstanding_details/{cust_type}/{distibutor_id}/{custommer_id}/{warehouse_id}', [CompanyColletionController::class, 'outstanding_details'])->name('outstanding_details');
Route::get('/outstanding_detail/{cust_type}/{distibutor_id}/{custommer_id}/{warehouse_id}', [CompanyColletionController::class, 'outstanding_details'])->name('outstanding_detail');
Route::get('/get_routename_filter_collection/{id}/{warehouse_filter}', [CompanyColletionController::class, 'get_routename_filter_collection'])->name('get_routename_filter_collection');
Route::get('/get_advance_payment_company_collection/{customer}',[CompanyColletionController::class, 'get_advance_payment'])->name('get_advance_payment_company_collection');
Route::get('/order_distributer_base_customer_colle/{id}', [CompanyColletionController::class, 'order_distributer_base_customer_colle'])->name('order_distributer_base_customer_colle');
Route::get('/sales_order_get_customer_s/{id}', [CompanyColletionController::class, 'sales_order_get_customer_s'])->name('sales_order_get_customer_s');
Route::get('/order_get_customer_tin_colle/{id}', [CompanyColletionController::class, 'order_get_customer_tin_colle'])->name('order_get_customer_tin_colle');
Route::get('/order_get_warehouse_colle/{id}', [CompanyColletionController::class, 'order_get_warehouse_colle'])->name('order_get_warehouse_colle');
Route::get('/order_manufacturer_warehouse_colle/{id}', [CompanyColletionController::class, 'order_manufacturer_warehouse_colle'])->name('order_manufacturer_warehouse_colle');
Route::get('/companycollectionexport/{id}', [CompanyColletionController::class, 'company_collection_export'])->name('companycollectionexport');
Route::get('/companycollectionexport_pdf/{id}', [CompanyColletionController::class, 'company_collection_export_pdf'])->name('companycollectionexport_pdf');
Route::get('/finance_colletion_list', [CompanyColletionController::class, 'list'])->name('finance_colletion_list');
Route::get('/finance_colletion', [CompanyColletionController::class, 'add'])->name('finance_colletion');

//Company Transaction-> Company Stock Transfer 
Route::get('/company_stock_transfer_list', [CompanyStockTransferController::class, 'list'])->name('company_stock_transfer_list');
Route::get('/company_stock_transfer_list_ajax', [CompanyStockTransferController::class, 'company_stock_transfer_list_ajax'])->name('company_stock_transfer_list_ajax');
Route::get('/company_stock_transfer', [CompanyStockTransferController::class, 'add'])->name('company_stock_transfer');
Route::get('/warehouse_detalis1/{id}', [CompanyStockTransferController::class, 'warehouse_material_details'])->name('warehouse_detalis1');
Route::get('/get_category/{id}', [CompanyStockTransferController::class, 'get_category_details'])->name('get_category');
Route::get('/get_material_stock_t', [CompanyStockTransferController::class, 'get_material'])->name('get_material_stock_t');
Route::get('/company_stock_transfer_export/{id}', [CompanyStockTransferController::class, 'company_stock_transfer_export'])->name('company_stock_transfer_export');
Route::get('/company_stock_transfer_pdf/{id}', [CompanyStockTransferController::class, 'company_stock_transfer_pdf'])->name('company_stock_transfer_pdf');
Route::get('/warehouse_material_detalis/{id}/{warehouse_id11}', [CompanyStockTransferController::class, 'get_wareouse'])->name('get_warehouse');
Route::get('/transfer_material_detalis/{id}/{header_id}', [CompanyStockTransferController::class, 'get_transfer_details'])->name('transfer_material_detalis');
Route::post('/stock_transfer_save', [CompanyStockTransferController::class, 'save'])->name('stock_transfer_save');
Route::get('/company_transfer_stock_view/{view}', [CompanyStockTransferController::class, 'view'])->name('company_transfer_stock_view');
Route::get('/get_transfer_warehouse_list/{id}', [CompanyStockTransferController::class, 'get_transfer_warehouse_list'])->name('get_transfer_warehouse_list');
Route::get('/get_transfer_material_price2/{id}/{val}/{uom}/{reason_type}', [CompanyStockTransferController::class, 'get_material_price'])->name('get_transfer_material_price2');
Route::get('/get_transfer_material_detailsUom2/{id}/{row}', [CompanyStockTransferController::class, 'get_material_detailsUom'])->name('get_transfer_material_detailsUom2');
Route::get('company_stock_transfer/get_reason/{route}', [CompanyStockTransferController::class, 'get_reason'])->name('company_stock_transfer/get_reason');  
 
//Company Transaction-> PI Count 
Route::get('/pi_count_list', [PICountController::class, 'list'])->name('pi_count_list');
Route::get('/pi_count_list_ajax', [PICountController::class, 'pi_count_list_ajax'])->name('pi_count_list_ajax');
Route::get('/pi_count', [PICountController::class, 'add'])->name('pi_count');
Route::post('/pi_count_store_image', [PICountController::class, 'pi_count_store_image'])->name('pi_count_store_image');
Route::get('/pi_count_edit/{id}',[PICountController::class, 'edit'])->name('pi_count_edit');
Route::get('/pi_count_pdf/{id}', [PICountController::class, 'pdfexport'])->name('pi_count_pdf');
Route::get('/pi_count_export/{id}', [PICountController::class, 'pi_count_export'])->name('pi_count_export');
Route::get('/pi_count_view/{id}', [PICountController::class, 'view'])->name('pi_count_view');
Route::post('/pi_count_store', [PICountController::class, 'save'])->name('pi_count_store');
Route::get('/get_pi_count_warehouse/{distibutor}', [PICountController::class, 'get_pi_count_warehouse'])->name('get_pi_count_warehouse');
Route::get('/get_pi_count_material/{type}/{gl_debit_code}', [PICountController::class, 'get_pi_count_material'])->name('get_pi_count_material');
Route::get('/get_material_of_warehouse9/{id}', [PICountController::class, 'get_material_of_warehouse9'])->name('get_material_of_warehouse9');
Route::get('/get_material_price9/{id}/{val}/{uom}/{reason}', [PICountController::class, 'get_material_price9'])->name('get_material_price9');
Route::get('/get_material_detailsUom9/{id}/{row}', [PICountController::class, 'get_material_detailsUom'])->name('get_material_detailsUom9'); 
Route::get('/get_material_stock_adjustment9', [PICountController::class, 'get_material'])->name('get_material_stock_adjustment9'); 
Route::get('stock_adjust/get_reason/{route}', [PICountController::class, 'get_reason'])->name('stock_adjust/get_reason'); 
Route::get('stock_adjust_excelexport9/{id}', [PICountController::class, 'export'])->name('stock_adjust_excelexport9'); 
Route::get('stock_adjust_pdfexport9/{id}', [PICountController::class, 'pdfexport'])->name('stock_adjust_pdfexport9'); 
Route::get('get_counter_sells_outlet_warehouse_dist/{distibutor}', [PICountController::class, 'get_pi_warehouse_distibutor'])->name('get_counter_sells_outlet_warehouse_dist');    
Route::get('/get_warehouse_filter/{id}', [PICountController::class, 'get_warehouse_filter'])->name('get_warehouse_filter');
Route::post('/cancel_pi_count', [PICountController::class, 'cancel_pi_count'])->name('cancel_pi_count');
Route::get('/pi_count_approval/{id}', [PICountController::class, 'approval'])->name('pi_count_approval');

Route::get('/get_pi_count_warehouse_edit/{distibutor}', [PICountController::class, 'get_pi_count_warehouse_edit'])->name('get_pi_count_warehouse_edit'); 
Route::get('/get_pi_count_material_edit/{type}/{gl_debit_code}', [PICountController::class, 'get_pi_count_material_edit'])->name('get_pi_count_material_edit');
Route::get('/get_pi_count_material_edit1/{type}/{gl_debit_code}', [PICountController::class, 'get_pi_count_material_edit1'])->name('get_pi_count_material_edit1');
Route::get('/get_material_of_warehouse9_edit/{id}', [PICountController::class, 'get_material_of_warehouse9_edit'])->name('get_material_of_warehouse9_edit');
Route::get('/get_material_price9_edit/{id}/{val}/{uom}/{reason}', [PICountController::class, 'get_material_price9_edit'])->name('get_material_price9_edit');
Route::get('/get_material_detailsUom9_edit/{id}/{row}', [PICountController::class, 'get_material_detailsUom_edit'])->name('get_material_detailsUom9_edit'); 
Route::get('/get_material_stock_adjustment9_edit', [PICountController::class, 'get_material_edit'])->name('get_material_stock_adjustment9_edit'); 
Route::get('stock_adjust/get_reason_edit/{route}', [PICountController::class, 'get_reason_edit'])->name('stock_adjust/get_reason_edit'); 
 Route::get('get_counter_sells_outlet_warehouse_dist_edit/{distibutor}', [PICountController::class, 'get_pi_warehouse_distibutor_edit'])->name('get_counter_sells_outlet_warehouse_dist_edit');    


//Company Transaction-> Company OutStanding
Route::get('/company_outstanding_list', [CompanyOutstandingController::class, 'list'])->name('company_outstanding_list');
Route::get('/company_outstanding_list_ajax', [CompanyOutstandingController::class, 'company_outstanding_list_ajax'])->name('company_outstanding_list_ajax');
Route::get('/get_routename_filter4/{id}', [CompanyOutstandingController::class, 'get_route'])->name('get_routename_filter4');
Route::get('/get_warehousename_filter_outstaning/{id}/{warehouse_url}', [CompanyOutstandingController::class, 'get_warehousename_filter_outstaning'])->name('get_warehousename_filter_outstaning');
Route::get('/order_manufacturer_warehouse/{id}', [CompanyOutstandingController::class, 'order_manufacturer_warehouse'])->name('order_manufacturer_warehouse');  

//Company Advance Payment Controller
Route::get('/advance_payment_list', [AdvancePaymentController::class, 'list'])->name('advance_payment_list');
Route::get('/advance_payment_list_ajax', [AdvancePaymentController::class, 'advance_payment_list_ajax'])->name('advance_payment_list_ajax');
Route::get('/advance_payment', [AdvancePaymentController::class, 'add'])->name('advance_payment');
Route::post('/advance_payment_store', [AdvancePaymentController::class, 'save'])->name('advance_payment_store');
Route::get('/advance_payment/{id}',[AdvancePaymentController::class, 'edit'])->name('advance_payment_edit');
Route::get('/advance_payment_view/{id}',[AdvancePaymentController::class, 'view'])->name('advance_payment_view');
Route::get('/order_get_company_bank/{id}',[AdvancePaymentController::class, 'get_bank_name'])->name('order_get_company_bank');
Route::get('/get_company_bank_branch/{id}',[AdvancePaymentController::class, 'get_bank_branch'])->name('get_company_bank_branch');
Route::get('/get_company_bank_ac/{id}',[AdvancePaymentController::class, 'get_bank_ac'])->name('get_company_bank_ac');
Route::get('/get_distributor_bankname/{id}',[AdvancePaymentController::class, 'get_disti_ac_name'])->name('get_distributor_bankname');
Route::get('/get_distributor_bankac/{id}',[AdvancePaymentController::class, 'get_disti_ac_no'])->name('get_distributor_bankac');
  
//Route Transaction-> Expenses
Route::get('/route_expenses_list_ajax', [RouteExpensesController::class, 'route_expenses_list_ajax'])->name('route_expenses_list_ajax'); 
Route::get('/route_expenses_list', [RouteExpensesController::class, 'list'])->name('route_expenses_list'); 
Route::get('/route_expenses_view/{id}', [RouteExpensesController::class, 'view'])->name('route_expenses_view'); 
Route::get('/route_expenses', [RouteExpensesController::class, 'add'])->name('route_expenses');
Route::post('/expenses_store', [RouteExpensesController::class, 'save'])->name('expenses_store');
Route::get('/route_expenses/{id}',[RouteExpensesController::class, 'edit'])->name('route_expenses_edit'); 
Route::get('/get_salesman_name_filter/{id}', [RouteExpensesController::class, 'get_salesman_name_filter'])->name('get_salesman_name_filter');
Route::get('/get_salesman_filter_for_expensesList/{id}/{url_salesman}', [RouteExpensesController::class, 'get_salesman_filter'])->name('get_salesman_filter_for_expensesList'); 
Route::post('/cancel_route', [RouteExpensesController::class, 'cancel_route'])->name('cancel_route');
Route::get('/route_expenses_approval/{id}', [RouteExpensesController::class, 'approval'])->name('route_expenses_approval');

//Company Transaction-> Expenses
Route::get('/company_expenses_list_ajax', [CompanyExpensesController::class, 'company_expenses_list_ajax'])->name('company_expenses_list_ajax');
Route::get('/company_expenses_list', [CompanyExpensesController::class, 'list'])->name('company_expenses_list');
Route::get('/company_expenses', [CompanyExpensesController::class, 'add'])->name('company_expenses');
Route::post('/company_expenses_store', [CompanyExpensesController::class, 'save'])->name('company_expenses_store');
Route::get('/company_expenses/{id}',[CompanyExpensesController::class, 'edit'])->name('company_expenses_edit');
Route::get('/company_expenses_view/{id}',[CompanyExpensesController::class, 'view'])->name('company_expenses_view');
Route::get('/company_expenses_approval/{id}', [CompanyExpensesController::class, 'approval'])->name('company_expenses_approval');
Route::post('/cancel_company_exp', [CompanyExpensesController::class, 'cancel_company_exp'])->name('cancel_company_exp');

Route::get('/get_warehousename_filter_expense/{id}/{warehouse_url}', [CompanyExpensesController::class, 'get_warehousename_filter_expense'])->name('get_warehousename_filter_expense');

//Route Transaction-> Competitor Management
Route::get('/competitor_management_list', [CompetitorManagementController::class, 'list'])->name('competitor_management_list'); 
Route::get('/competitor_management_view/{id}', [CompetitorManagementController::class, 'view'])->name('competitor_management_view'); 
Route::get('/competitor_management_list_ajax', [CompetitorManagementController::class, 'competitor_management_list_ajax'])->name('competitor_management_list_ajax'); 
Route::get('/get_salesman_filter/{id}/{url_salesman}', [CompetitorManagementController::class, 'get_salesman_filter'])->name('get_salesman_filter');
Route::get('/get_routename_filter/{id}/{url_route}', [CompetitorManagementController::class, 'get_routename_filter'])->name('get_routename_filter');
  
//Route Transaction-> Surveys
Route::get('/surveys_list', [SurveysController::class, 'list'])->name('surveys_list');
Route::get('/surveys', [SurveysController::class, 'add'])->name('surveys');
Route::post('/surveys_store', [SurveysController::class, 'save'])->name('surveys_store');
Route::get('/surveys/{id}',[SurveysController::class, 'edit'])->name('surveys_edit');
Route::get('/questions_list/{id}', [QuestionsController::class, 'list'])->name('questions_list');
Route::post('/questions_store', [QuestionsController::class, 'save'])->name('questions_store');
Route::get('/questions/{id}', [QuestionsController::class, 'add'])->name('questions');
Route::get('/questions_edit/{id}/{survey_id}',[QuestionsController::class, 'edit'])->name('questions_edit');

Route::get('/surveys_ajax_list', [SurveysController::class, 'ajax_list'])->name('surveys_ajax_list');
 
//Route Transaction-> Surveys Data
Route::get('/surveys_data_list', [SurveysDataController::class, 'list'])->name('surveys_data_list');
Route::get('/surveys_data_view/{id}', [SurveysDataController::class, 'view'])->name('surveys_data_view');

Route::get('/surveys_data_ajax_list', [SurveysDataController::class, 'list_ajax'])->name('surveys_data_ajax_list');
 
//Route Transaction->Pending Customer 
Route::get('/pending_customer_list_ajax', [PendingCutomerController::class, 'pending_customer_list_ajax'])->name('pending_customer_list_ajax');
Route::get('/pending_customer_list', [PendingCutomerController::class, 'list'])->name('pending_customer_list');
Route::get('/pending_customer1_list/{fromdate}/{todate}/{approval_status}', [PendingCutomerController::class, 'pending_customer_list'])->name('pending_customer1_list');
 Route::get('/pending_customer_view/{id}', [PendingCutomerController::class, 'view'])->name('pending_customer_view');
 Route::get('/pending_customer_view/{id}', [PendingCutomerController::class, 'edit'])->name('pending_customer_view');
Route::get('/get_pending_subregion/{id}', [PendingCutomerController::class, 'get_subregion_data'])->name('get_pending_subregion'); 
Route::get('/get_pending_warehouse/{id}', [PendingCutomerController::class, 'get_warehouse_data'])->name('get_pending_warehouse');
Route::get('/get_approval/{id}', [PendingCutomerController::class, 'get_approval'])->name('get_approval');
Route::get('/get_region_pending/{id}', [PendingCutomerController::class, 'get_region_pending'])->name('get_region_pending');
Route::get('/get_subregion_pending/{id}', [PendingCutomerController::class, 'get_subregion_pending'])->name('get_subregion_pending');
Route::get('/get_trading_pending/{id}/{trading_id}', [PendingCutomerController::class, 'get_trading_pending'])->name('get_trading_pending');
Route::get('/get_country_pending/{id}/{city_id}', [PendingCutomerController::class, 'get_country_pending'])->name('get_country_pending');
Route::post('/get_reject_load', [PendingCutomerController::class, 'get_reject_load'])->name('get_reject_load');
Route::post('/update_data', [PendingCutomerController::class, 'update_data'])->name('update_data');
   
//Route Transaction->updated Customer 
Route::get('/updated_customer_list_ajax', [UpdatedCustomerController::class, 'updated_customer_list_ajax'])->name('updated_customer_list_ajax');
Route::get('/updated_customer_list', [UpdatedCustomerController::class, 'list'])->name('updated_customer_list');
Route::get('/updated_customer1_list/{fromdate}/{todate}/{approval_status}', [UpdatedCustomerController::class, 'updated_customer_list'])->name('updated_customer1_list');
 Route::get('/updated_customer_view/{id}', [UpdatedCustomerController::class, 'view'])->name('updated_customer_view');
  
 Route::get('/get_approvals/{id}', [UpdatedCustomerController::class, 'get_approvals'])->name('get_approvals');
 Route::post('/get_reject_loads', [UpdatedCustomerController::class, 'get_reject_loads'])->name('get_reject_loads');

//Company -> Credit Note
Route::get('/company_credit_note_list', [CompanyCreditNoteController::class, 'list'])->name('company_credit_note_list');
Route::get('/company_credit_note_list_ajax', [CompanyCreditNoteController::class, 'company_credit_note_list_ajax'])->name('company_credit_note_list_ajax');
Route::get('/company_credit_note', [CompanyCreditNoteController::class, 'add'])->name('company_credit_note');
Route::post('/company_credit_note_store', [CompanyCreditNoteController::class, 'save'])->name('company_credit_note_store');
Route::get('/company_credit_note/{id}/{return}/{cust_type}/{distibutor_id}/{custommer_id}', [CompanyCreditNoteController::class, 'get_delivery_number_details2'])->name('get_delivery_number_details2');
Route::get('/get_delivery_number2/{id}/{customer_id}', [CompanyCreditNoteController::class, 'get_delivery_number2'])->name('get_delivery_number2');
Route::get('/company_credit_note_view/{id}', [CompanyCreditNoteController::class, 'view'])->name('company_credit_note_view');
Route::get('/get_warehousename_filter_credit_note/{id}/{warehouse_url}', [CompanyCreditNoteController::class, 'get_warehousename_filter_credit_note'])->name('get_warehousename_filter_credit_note');
Route::get('/credit_report_exportpdf/{id}', [CompanyCreditNoteController::class, 'credit_report_exportpdf'])->name('credit_report_exportpdf'); 
   
 Route::get('/companycreditexport/{id}', [CompanyCreditNoteController::class, 'credit_export'])->name('companycreditexport');
Route::get('/companycreditexport_pdf/{id}', [CompanyCreditNoteController::class, 'company_credit_export_pdf'])->name('companycreditexport_pdf'); 
 
//Outlet Transaction-> Expenses
Route::get('/outlet_expenses_list_ajax', [OutletExpenseController::class, 'outlet_expenses_list_ajax'])->name('outlet_expenses_list_ajax');
Route::get('/outlet_expenses_list', [OutletExpenseController::class, 'list'])->name('outlet_expenses_list');
Route::get('/outlet_expenses', [OutletExpenseController::class, 'add'])->name('outlet_expenses');
Route::post('/outlet_expenses_store', [OutletExpenseController::class, 'save'])->name('outlet_expenses_store');
Route::get('/outlet_expenses/{id}',[OutletExpenseController::class, 'edit'])->name('outlet_expenses_edit');
Route::get('/outlet_expenses_view/{id}',[OutletExpenseController::class, 'view'])->name('outlet_expenses_view');
Route::get('/outlet_expenses_approval/{id}', [OutletExpenseController::class, 'approval'])->name('outlet_expenses_approval');
Route::post('/cancel_outlet_exp', [OutletExpenseController::class, 'cancel_outlet_exp'])->name('cancel_outlet_exp');

//Outlet Transaction-> Outlet Stock Transfer
Route::get('/outlet_stock_transfer_list', [OutletStockTransferController::class, 'list'])->name('outlet_stock_transfer_list');
Route::get('/outlet_stock_transfer', [OutletStockTransferController::class, 'add'])->name('outlet_stock_transfer');
Route::get('/get_category1/{id}', [OutletStockTransferController::class, 'get_category_details'])->name('get_category1');
Route::get('/warehouse_material_detalis1/{id}/{warehouse_id11}', [OutletStockTransferController::class, 'get_wareouse'])->name('warehouse_material_detalis1');
Route::post('/outlet_stock_transfer_save', [OutletStockTransferController::class, 'save'])->name('outlet_stock_transfer_save');
Route::get('/outlet_transfer_stock_view/{view}', [OutletStockTransferController::class, 'view'])->name('outlet_transfer_stock_view');
Route::get('/get_outlet_distibutor_warehouse_list/{id}', [OutletStockTransferController::class, 'get_outlet_distibutor_warehouse_list'])->name('get_outlet_distibutor_warehouse_list');
Route::get('/get_outlet_transfer_warehouse_list/{id}', [OutletStockTransferController::class, 'get_outlet_transfer_warehouse_list'])->name('get_outlet_transfer_warehouse_list');
Route::get('/outlet_transfer_material_detalis/{id}/{header_id}', [OutletStockTransferController::class, 'get_transfer_details'])->name('transfer_material_detalis');
Route::get('outlet_stock_transfer/get_reason/{route}', [OutletStockTransferController::class, 'get_reason'])->name('outlet_stock_transfer/get_reason'); 
Route::get('/get_transfer_material_price2/{id}/{val}/{uom}/{reason}', [OutletStockTransferController::class, 'get_material_price'])->name('get_transfer_material_price2');    

Route::get('/outlet_stock_transfer_export/{id}', [OutletStockTransferController::class, 'outlet_stock_transfer_export'])->name('outlet_stock_transfer_export');

Route::get('/stock_transfer_export_pdf/{id}', [OutletStockTransferController::class, 'stock_transfer_export_pdf'])->name('stock_transfer_export_pdf');

Route::get('/outlet_stock_transfer_ajax_list', [OutletStockTransferController::class, 'list_ajax'])->name('outlet_stock_transfer_ajax_list');
 
//Outlet Transaction-> Outlet Stock Report
Route::get('/outlet_stock_report', [OutletStockReportController::class, 'add'])->name('outlet_stock_report');
Route::get('/transfer_get_category1/{id}', [OutletStockReportController::class, 'get_category_details'])->name('transfer_get_category1');
Route::get('/outlet_warehouse_material_detalis1/{id}/{warehouse_id11}', [OutletStockReportController::class, 'get_wareouse'])->name('outlet_warehouse_material_detalis1');
Route::get('/outlet_transfer_report_export/{id}', [OutletStockReportController::class, 'outlet_transfer_report_export'])->name('outlet_transfer_report_export');
 
//Outlet Transaction-> Outlet Stock Transfer Report
Route::get('/stock_transfer_report_list/', [OutletStockTransferReportController::class, 'list'])->name('stock_transfer_report_list');
Route::get('/outlet_transfer_material_detalis2/{id}/{warehouse_id11}', [OutletStockTransferReportController::class, 'get_transfer_details'])->name('outlet_transfer_material_detalis2');
Route::get('/stock_transfer_report_view/{view}', [OutletStockTransferReportController::class, 'view'])->name('stock_transfer_report_view');

//Outlet Transaction-> Counter Sales 
Route::get('/counter_sales_list', [CounterSalesController::class, 'list'])->name('counter_sales_list');
Route::get('/check_availbl_stock_for_outlet/{warehouse}/{id}/{val}', [CounterSalesController::class, 'check_availbl_stock'])->name('check_availbl_stock');
// Route::get('/counter_sales_material_detailsUom2/{id}/{row}', [CounterSalesController::class, 'get_material_detailsUom'])->name('get_material_detailsUom2'); 
Route::get('/counter_sales', [CounterSalesController::class, 'add'])->name('counter_sales');
Route::post('/counter_sales_store', [CounterSalesController::class, 'save'])->name('counter_sales_store');
Route::get('/counter_sales_view/{id}', [CounterSalesController::class, 'view'])->name('counter_sales_view');
Route::get('/get_counter_material_alt_packing_size/{id}/{val}', [CounterSalesController::class, 'get_material_alt_packing_size'])->name('get_counter_material_alt_packing_size');
// Route::get('/get_material_outlet_vat/{id}', [CounterSalesController::class, 'material_vat'])->name('get_material_outlet_vat');
Route::get('/get_material_price_outlet/{uom}/{mat}', [CounterSalesController::class, 'get_material_price_outlet'])->name('get_material_price_outlet');

// Route::get('/get_counter_sells_outlet_warehouse_list/{distibutor}', [CounterSalesController::class, 'get_counter_sells_outlet_warehouse_list'])->name('get_counter_sells_outlet_warehouse_list');

Route::get('/get_outlet_warehouse_of_warehouse/{warehouse}', [CounterSalesController::class, 'get_outlet_warehouse_of_warehouse'])->name('get_outlet_warehouse_of_warehouse');
Route::get('/counter123_sales_export/{id}', [CounterSalesController::class, 'counter123_sales_export'])->name('counter123_sales_export');

Route::get('/counter_sales_pdf/{id}', [CounterSalesController::class, 'counter_sales_pdf'])->name('counter_sales_pdf');
Route::get('/get_counterpopup_detals_filter/{id}', [CounterSalesController::class, 'get_counterpopup_detals_filter'])->name('get_counterpopup_detals_filter');

Route::post('/counter_invoice_value', [CounterSalesController::class, 'counter_invoice_value'])->name('counter_invoice_value');
Route::get('/counter_sales_ajax_list', [CounterSalesController::class, 'list_ajax'])->name('counter_sales_ajax_list');

Route::get('/get_payment_gl_collection_add_row_counter', [CounterSalesController::class, 'get_payment_gl_collection_add_row_counter'])->name('get_payment_gl_collection_add_row_counter');
 

Route::get('/counter12_sales_material_detailsUom2/{id}/{row}', [CounterSalesController::class, 'get_material_detailsUom_counter'])->name('counter12_sales_material_detailsUom2'); 

Route::get('/get_counter123_material_alt_packing_size/{id}/{val}', [CounterSalesController::class, 'get_material_alt_packing_size_counter123'])->name('get_counter123_material_alt_packing_size');
Route::get('/get_material_outlet_vat_counter/{id}', [CounterSalesController::class, 'material_vat_counter'])->name('get_material_outlet_vat_counter');
Route::get('/get_material_price_outlets_counter/{uom}/{mat}', [CounterSalesController::class, 'get_material_price_outlets_counter'])->name('get_material_price_outlets_counter');

Route::get('/get_counter123_sells_outlet_warehouse_list/{distibutor}', [CounterSalesController::class, 'get_counter123_sells_outlet_warehouse_list'])->name('get_counter123_sells_outlet_warehouse_list');

Route::get('/get_counter123_sells_cash_customer_list/{distibutor}', [CounterSalesController::class, 'get_counter123_sells_cash_customer_list'])->name('get_counter123_sells_cash_customer_list');
 
Route::get('/get_material_counter123/{warehouse}', [CounterSalesController::class, 'get_material_counter123'])->name('get_material_counter123');
      
Route::get('/sales_approved_counter12/{id}', [CounterSalesController::class, 'sales_approved_counter12'])->name('sales_approved_counter12');
Route::get('/sales_rejected_counter12/{id}/{reason_name}', [CounterSalesController::class, 'sales_rejected_counter12'])->name('sales_rejected_counter12');
Route::get('/availbl_qty_counter123/{warehouse}/{id}/{val}', [CounterSalesController::class, 'availbl_qty_counter123'])->name('availbl_qty_counter123');
Route::get('/get_available_stock_material_salesman_counter12/{warehouse1_id}/{material_id}', [CounterSalesController::class, 'get_available_stock_material_salesman_counter12'])->name('get_available_stock_material_salesman_counter12');
  

//Purchase Transaction -> Vendor Payment  

Route::get('/vendor_payment_list_ajax', [VendorPaymentController::class, 'vendor_payment_list_ajax'])->name('vendor_payment_list_ajax');
Route::get('/vendor_payment_list', [VendorPaymentController::class, 'list'])->name('vendor_payment_list');
Route::get('/vendor_payment', [VendorPaymentController::class, 'add'])->name('vendor_payment');
Route::get('/vendor_payment_view/{id}', [VendorPaymentController::class, 'view'])->name('vendor_payment_view');
Route::post('/vendor_payment_store', [VendorPaymentController::class, 'save'])->name('vendor_payment_store');
Route::get('/supplier_outstanding_details/{supplier_id}/{flag}/{vendor_date}', [VendorPaymentController::class, 'supplier_outstanding_details'])->name('supplier_outstanding_details'); 
Route::get('/supplier_outstanding_detail/{supplier_id}/{flag}/{vendor_date}', [VendorPaymentController::class, 'supplier_outstanding_details'])->name('supplier_outstanding_detail'); 

Route::get('/vendor_payment_export/{id}', [VendorPaymentController::class, 'vendor_payment_export'])->name('vendor_payment_export');
Route::get('/vendor_payment_export_pdf/{id}', [VendorPaymentController::class, 'vendor_payment_export_pdf'])->name('vendor_payment_export_pdf'); 
Route::get('/finance_vendor_payment_list', [VendorPaymentController::class, 'list'])->name('finance_vendor_payment_list');
Route::get('/finance_vendor_payment', [VendorPaymentController::class, 'add'])->name('finance_vendor_payment');
Route::get('/get_bank_acount_nu/{bank_acount}', [VendorPaymentController::class, 'get_bank_acount_no'])->name('get_bank_acount_nu');
Route::get('/get_bank_acount_nus/{bank_acount}', [VendorPaymentController::class, 'get_bank_acount_nos'])->name('get_bank_acount_nus');
Route::get('/get_supplier_data/{supplier_type}', [VendorPaymentController::class, 'get_supplier_data'])->name('get_supplier_data');
  
// pruchase outstanding 
Route::get('/vendor_outstanding', [PurchaseOutstandingController::class, 'list'])->name('vendor_outstanding');
Route::get('/vendor_outstanding_list_ajax', [PurchaseOutstandingController::class, 'vendor_outstanding_list_ajax'])->name('vendor_outstanding_list_ajax');
Route::get('/get_purchase_order_type/{order_type}', [PurchaseOutstandingController::class, 'get_purchase_order_type'])->name('get_purchase_order_type');
Route::get('/get_purchase_grne/{supplier_id}', [PurchaseOutstandingController::class, 'get_purchase_grne'])->name('get_purchase_grne');

//Purchase Transanction -> Invoice Verification 
Route::get('/invoice_verification_list',[PurchaseInvoiceVerificationController::class, 'list'])->name('invoice_verification_list');  
Route::get('/invoice_verification',[PurchaseInvoiceVerificationController::class, 'add'])->name('invoice_verification');
Route::get('/invoice_verification_list_ajax',[PurchaseInvoiceVerificationController::class, 'invoice_verification_list_ajax'])->name('invoice_verification_list_ajax');
Route::get('/invoice_verification_view/{id}',[PurchaseInvoiceVerificationController::class, 'view'])->name('invoice_verification_view');
 
Route::post('/invoice_verification_store', [PurchaseInvoiceVerificationController::class, 'save'])->name('invoice_verification_store');
Route::get('/get_purchase_order/{id}/{purchase_id}/{flag}',[PurchaseInvoiceVerificationController::class, 'get_purchase_order'])->name('get_purchase_order');
Route::get('/get_purchase_grn/{id}/{grn_id}',[PurchaseInvoiceVerificationController::class, 'get_purchase_grn'])->name('get_purchase_grn');

Route::get('/invoice_verification_export/{id}', [PurchaseInvoiceVerificationController::class, 'invoice_verification_export'])->name('invoice_verification_export');
Route::get('/invoice_verification_export_pdf/{id}', [PurchaseInvoiceVerificationController::class, 'invoice_verification_export_pdf'])->name('invoice_verification_export_pdf');
Route::get('/get_supplier_type_invoice/{id}', [PurchaseInvoiceVerificationController::class, 'get_supplier_type_invoice'])->name('get_supplier_type_invoice');      

//Enterprise Configuration -> Device Configuration
Route::post('/device_configuration_store', [DeviceConfigurationController::class, 'save'])->name('device_configuration_store');
Route::get('/device_configuration', [DeviceConfigurationController::class, 'add'])->name('device_configuration');

Route::get('/listning', [DeviceConfigurationController::class, 'listning'])->name('listning');
 
//Enterprise Configuration ->Email Configuration 
Route::post('/email_configuration_store', [EmailConfigurationController::class, 'save'])->name('email_configuration_store');
Route::get('/email_configuration', [EmailConfigurationController::class, 'add'])->name('email_configuration');

//Report -> Sales Report 
Route::get('/sales_report_list', [SalesReportController::class, 'list'])->name('sales_report_list'); 
Route::get('/sales_by_volume_report_list', [SalesReportController::class, 'sales_volume_list'])->name('sales_by_volume_report_list'); 
Route::get('/sales_by_value_report_list', [SalesReportController::class, 'sales_value_list'])->name('sales_by_value_report_list'); 
 
Route::get('/get_sales_subregion/{region}', [SalesReportController::class, 'get_sales_subregion'])->name('get_sales_subregion'); 
Route::get('/get_sales_warehouse/{sub_region}', [SalesReportController::class, 'get_sales_warehouse'])->name('get_sales_warehouse');
Route::get('/get_route_sales/{warehouse}', [SalesReportController::class, 'get_route_sales'])->name('get_route_sales'); 
Route::get('/get_salesman/{id}', [SalesReportController::class, 'get_salesman_data'])->name('get_salesman'); 
Route::get('/get_return_sales_report_pop/{fromdate}/{todate}/{region}', [SalesReportController::class, 'get_return_sales_report_pop'])->name('get_return_sales_report_pop');
Route::get('/get_route_regionreturn_quntity_sales_report_pop/{fromdate}/{todate}/{region}', [SalesReportController::class, 'get_regionreturn_quntity_sales_report_pop'])->name('get_route_regionreturn_quntity_sales_report_pop');
Route::get('/get_subregionreturn_sales_report_pop/{fromdate}/{todate}/{subregion}', [SalesReportController::class, 'get_subregionreturn_sales_report_pop'])->name('get_subregionreturn_sales_report_pop'); 
Route::get('/get_route_subregionreturn_quantity_sales_report_pop/{fromdate}/{todate}/{subregion}', [SalesReportController::class, 'get_subregionreturn_quantity_sales_report_pop'])->name('get_route_subregionreturn_quantity_sales_report_pop'); 
Route::get('/get_warehousereturn_sales_report_pop/{fromdate}/{todate}/{warehouse}', [SalesReportController::class, 'get_warehousereturn_sales_report_pop'])->name('get_warehousereturn_sales_report_pop'); 
Route::get('/get_route_warehousereturn_quantity_sales_report_pop/{fromdate}/{todate}/{warehouse}', [SalesReportController::class, 'get_warehousereturn_quantity_sales_report_pop'])->name('get_route_warehousereturn_quantity_sales_report_pop');
  
Route::get('/get_routereturn_sales_report_pop/{fromdate}/{todate}/{route}', [SalesReportController::class, 'get_routereturn_sales_report_pop'])->name('get_routereturn_sales_report_pop'); 
Route::get('/get_route_routereturn_quantity_sales_report_pop/{fromdate}/{todate}/{route}', [SalesReportController::class, 'get_routereturn_quantity_sales_report_pop'])->name('get_route_routereturn_quantity_sales_report_pop');
 
Route::get('/get_route_materialwise_quntity_sales_report_pop/{fromdate}/{todate}/{warehouse}/{material}/{reprt_selection}/{slug}', [SalesReportController::class, 'get_route_materialwise_quntity_sales_report_pop'])->name('get_route_materialwise_quntity_sales_report_pop'); 

Route::get('/get_return_sales_report/{report_with}/{region}/{subregion}/{warehouse}/{route}/{fromdate}/{todate}', [SalesReportController::class, 'get_return_sales_report'])->name('get_return_sales_report');

Route::post('/route_transaction_sales_report_export/', [SalesReportController::class, 'route_transaction_sales_report_export'])->name('route_transaction_sales_report_export'); 
  
//Report -> Route Transanction ->Sales By Volume Report

Route::get('/sales_by_volume_report_list', [SalesByVolumeReportController::class, 'list'])->name('sales_by_volume_report_list'); 
Route::get('/get_sales_by_volume_subregion/{region}', [SalesByVolumeReportController::class, 'get_sales_subregion'])->name('get_sales_by_volume_subregion'); 
Route::get('/get_sales_by_volume_warehouse/{sub_region}/{sales_type}', [SalesByVolumeReportController::class, 'get_sales_warehouse'])->name('get_sales_by_volume_warehouse');
Route::get('/get_sales_by_volume_route/{data}/{sales_type}', [SalesByVolumeReportController::class, 'get_route'])->name('get_sales_by_volume_route'); 
Route::get('/get_sales_by_volume_region', [SalesByVolumeReportController::class, 'get_region'])->name('get_sales_by_volume_region'); 
//Route::get('/get_sales_by_volume_distributor/{sub_region}',[SalesByVolumeReportController::class,'get_distributor'])->name('get_sales_by_volume_distributor'); 
Route::get('/get_sales_by_volume_customer/{route}/{sales_type}/{customeradd}',[SalesByVolumeReportController::class,'get_customer'])->name('get_sales_by_volume_customer');  
Route::post('/get_sales_by_volume_report_list/{fromdate}/{todate}/{region}/{sub_region}/{route}/{warehouse}/{sales_type}',[SalesByVolumeReportController::class,'get_report_list'])->name('get_sales_by_volume_report_list'); 
Route::post('/get_sales_by_volume_pop/{fromdate}/{todate}/{mat_id}/{sales_type}/{region}/{sub_region}/{route}/{warehouse}',[SalesByVolumeReportController::class,'get_sales_pop'])->name('get_sales_by_volume_pop');   
Route::post('/get_total_sales_by_volume_pop/{fromdate}/{todate}/{mat_id}/{sales_type}/{region}/{sub_region}/{route}/{warehouse}',[SalesByVolumeReportController::class,'get_sales_total_pop'])->name('get_total_sales_by_volume_pop'); 
Route::post('/sales_by_volume_report_export', [SalesByVolumeReportController::class, 'export'])->name('sales_by_volume_report_export'); 
 
//Report -> Sales  By Value Route Report
Route::get('/sales_by_value_route_report_list', [SalesByValueRouteReportController::class, 'list'])->name('sales_by_value_route_report_list'); 
  
Route::get('/get_sale_by_value_subregion/{region}', [SalesByValueRouteReportController::class, 'get_sale_by_value_subregion'])->name('get_sale_by_value_subregion'); 

Route::get('/get_sales_by_value_customer/{sub_region}', [SalesByValueRouteReportController::class, 'get_sales_by_value_customer'])->name('get_sales_by_value_customer');

Route::get('/get_route_sales_by_value/{customer}', [SalesByValueRouteReportController::class, 'get_route_sales_by_value'])->name('get_route_sales_by_value'); 
  
Route::get('/get_return_sales_by_value_route_report/{region}/{subregion}/{customer}/{route}/{fromdate}/{todate}', [SalesByValueRouteReportController::class, 'get_return_sales_by_value_route_report'])->name('get_return_sales_by_value_route_report');

Route::post('/sales_by_value_route_report_export/', [SalesByValueRouteReportController::class, 'sales_by_value_route_report_export'])->name('sales_by_value_route_report_export'); 

//Report -> Exchange Report
 
Route::get('/route_exchange_by_value_report_list', [RouteExchangeReportController::class, 'exchange_value_list'])->name('route_exchange_by_value_report_list'); 
Route::get('/get_sales_subregion9/{region}', [RouteExchangeReportController::class, 'get_sales_subregion9'])->name('get_sales_subregion9'); 
Route::get('/get_sales_warehouse9/{sub_region}', [RouteExchangeReportController::class, 'get_sales_warehouse9'])->name('get_sales_warehouse9');
Route::get('/get_route_sales9/{warehouse}', [RouteExchangeReportController::class, 'get_route_sales9'])->name('get_route_sales9'); 
Route::get('/get_salesman9/{id}', [RouteExchangeReportController::class, 'get_salesman_data9'])->name('get_salesman9'); 
Route::get('/get_return_sales_report_pop9/{fromdate}/{todate}/{region}', [RouteExchangeReportController::class, 'get_return_sales_report_pop9'])->name('get_return_sales_report_pop9');
Route::get('/get_route_regionreturn_quntity_sales_report_pop9/{fromdate}/{todate}/{region}', [RouteExchangeReportController::class, 'get_regionreturn_quntity_sales_report_pop9'])->name('get_route_regionreturn_quntity_sales_report_pop9');
Route::get('/get_subregionreturn_sales_report_pop9/{fromdate}/{todate}/{subregion}', [RouteExchangeReportController::class, 'get_subregionreturn_sales_report_pop9'])->name('get_subregionreturn_sales_report_pop9'); 
Route::get('/get_route_subregionreturn_quantity_sales_report_pop9/{fromdate}/{todate}/{subregion}', [RouteExchangeReportController::class, 'get_subregionreturn_quantity_sales_report_pop9'])->name('get_route_subregionreturn_quantity_sales_report_pop9'); 
Route::get('/get_warehousereturn_sales_report_pop9/{fromdate}/{todate}/{warehouse}', [RouteExchangeReportController::class, 'get_warehousereturn_sales_report_pop9'])->name('get_warehousereturn_sales_report_pop9'); 
Route::get('/get_route_warehousereturn_quantity_sales_report_pop9/{fromdate}/{todate}/{warehouse}', [RouteExchangeReportController::class, 'get_warehousereturn_quantity_sales_report_pop9'])->name('get_route_warehousereturn_quantity_sales_report_pop9');
  
Route::get('/get_routereturn_sales_report_pop9/{fromdate}/{todate}/{route}', [RouteExchangeReportController::class, 'get_routereturn_sales_report_pop9'])->name('get_routereturn_sales_report_pop9'); 
Route::get('/get_route_routereturn_quantity_sales_report_pop9/{fromdate}/{todate}/{route}', [RouteExchangeReportController::class, 'get_routereturn_quantity_sales_report_pop9'])->name('get_route_routereturn_quantity_sales_report_pop9');
 
Route::get('/get_route_materialwise_quntity_sales_report_pop9/{fromdate}/{todate}/{warehouse}/{material}/{reprt_selection}/{slug}', [RouteExchangeReportController::class, 'get_route_materialwise_quntity_sales_report_pop9'])->name('get_route_materialwise_quntity_sales_report_pop9'); 

Route::get('/get_return_sales_report9/{report_with}/{region}/{subregion}/{warehouse}/{route}/{fromdate}/{todate}', [RouteExchangeReportController::class, 'get_return_sales_report9'])->name('get_return_sales_report9');

Route::post('/route_transaction_sales_report_export9/', [RouteExchangeReportController::class, 'route_transaction_sales_report_export9'])->name('route_transaction_sales_report_export9'); 
 
//Report -> Return Report
Route::get('/return_report_list', [ReturnReportController::class, 'list'])->name('return_report_list'); 
Route::get('/get_return_subregion/{id}', [ReturnReportController::class, 'get_return_subregion'])->name('get_return_subregion'); 
Route::get('/get_return_warehouse/{id}', [ReturnReportController::class, 'get_return_warehouse'])->name('get_return_warehouse');
Route::get('/get_region_return_report_pop/{fromdate}/{todate}/{region}', [ReturnReportController::class, 'get_region_return_report_pop'])->name('get_region_return_report_pop');
Route::get('/get_region_quntityy_sales_report_pop/{fromdate}/{todate}/{region}', [ReturnReportController::class, 'get_region_quntityy_sales_report_pop'])->name('get_region_quntityy_sales_report_pop');
Route::get('/get_subregion_return_report_pop/{fromdate}/{todate}/{subregion}', [ReturnReportController::class, 'get_subregion_return_report_pop'])->name('get_subregion_return_report_pop'); 
Route::get('/get_subregion_quantityy_sales_report_pop/{fromdate}/{todate}/{subregion}', [ReturnReportController::class, 'get_subregion_quantityy_sales_report_pop'])->name('get_subregion_quantityy_sales_report_pop'); 
Route::get('/get_warehouse_return_report_pop/{fromdate}/{todate}/{warehouse}', [ReturnReportController::class, 'get_warehouse_return_report_pop'])->name('get_warehouse_return_report_pop'); 
Route::get('/get_warehouse_quantityy_sales_report_pop/{fromdate}/{todate}/{warehouse}', [ReturnReportController::class, 'get_warehouse_quantityy_sales_report_pop'])->name('get_warehouse_quantityy_sales_report_pop'); 
Route::get('/get_return_report/{report_with}/{region}/{subregion}/{warehouse}/{fromdate}/{todate}', [ReturnReportController::class, 'get_return_report'])->name('get_return_report');

//Report -> Salesman Performance Report
Route::get('/get_salesman_performance', [SalesmanPerformanceController::class, 'get_salesman_performance'])->name('get_salesman_performance'); 
Route::get('/get_salesman_performance_report', [SalesmanPerformanceController::class, 'salesman_performance'])->name('get_salesman_performance_report');
Route::get('/saleman_performance_report_export/{year}/{month}/{region}/{subregion}', [SalesmanPerformanceController::class, 'saleman_performance_export'])->name('saleman_performance_report_export');  
Route::get('/saleman_performance_report_exportpdf/{year}/{month}/{region}/{subregion}', [SalesmanPerformanceController::class, 'saleman_performance_report_exportpdf'])->name('saleman_performance_report_exportpdf'); 
Route::get('/get_salesman_month_sales/{salesman_id}/{year}/{month}/{region}/{subregion}', [SalesmanPerformanceController::class, 'get_salesman_month_sales'])->name('get_salesman_month_sales');
Route::get('/get_salesman_name_month_sale/{route_id}', [SalesmanPerformanceController::class, 'get_salesman_name_month_sale'])->name('get_salesman_name_month_sale');
Route::get('/get_sales_performance_subregion/{id}', [SalesmanPerformanceController::class, 'get_subregion_data'])->name('get_sales_performance_subregion');


//Report -> Route Performance Report
Route::get('/get_route_performance', [RoutePerformanceController::class, 'get_route_performance'])->name('get_route_performance'); 
Route::get('/route_performance_report', [RoutePerformanceController::class, 'route_performance'])->name('route_performance_report'); 
Route::get('/route_performance_report_export/{year}/{month}/{region}/{subregion}', [RoutePerformanceController::class, 'route_performance_report_export'])->name('route_performance_report_export'); 
Route::get('/route_performance_report_exportpdf/{year}/{month}/{region}/{subregion}', [RoutePerformanceController::class, 'route_performance_report_exportpdf'])->name('route_performance_report_exportpdf');
Route::get('/get_route_month_sales/{route_id}/{year}/{month}/{region1}/{sub_region}', [RoutePerformanceController::class, 'get_route_month_sales'])->name('get_route_month_sales');
Route::get('/get_route_name_month_sale/{route_id}', [RoutePerformanceController::class, 'get_route_name_month_sale'])->name('get_route_name_month_sale');
Route::get('/get_route_performance_subregion/{id}', [RoutePerformanceController::class, 'get_subregion_data'])->name('get_route_performance_subregion');

//Report -> Material Performance Report

Route::get('/get_material_performance', [MaterialPerformanceController::class, 'get_material_performance'])->name('get_material_performance'); 
Route::get('/get_material_performance_report', [MaterialPerformanceController::class, 'material_performance'])->name('get_material_performance_report'); 
Route::get('/material_performance_report_export/{year}/{month}', [MaterialPerformanceController::class, 'material_performance_report_export'])->name('material_performance_report_export'); 
Route::get('/material_performance_report_pdf/{year}/{month}', [MaterialPerformanceController::class, 'material_performance_report_pdf'])->name('material_performance_report_pdf');
 
Route::get('/get_material_performance_material_list/{all_brand}', [MaterialPerformanceController::class, 'get_material'])->name('get_material_performance_material_list'); 
Route::get('/get_material_performance_list/{year}/{month}/{brand}/{material_id}', [MaterialPerformanceController::class, 'get_material_list'])->name('get_material_performance_list'); 

Route::get('/get_material_performance/{year}/{month}/{brand}/{material_id}/{brandAll}/{materialAll}', [MaterialPerformanceController::class, 'get_data'])->name('get_material_performance_reload_list'); 
Route::post('/company_material_performance_export', [MaterialPerformanceController::class, 'company_material_performance_export'])->name('company_material_performance_export'); 
 
//Report ->Route Material Performance Report
Route::get('/get_route_material_performance', [RouteMaterialPerformanceController::class, 'get_material_performance'])->name('get_route_material_performance'); 
Route::get('/get_route_material_performance_report', [RouteMaterialPerformanceController::class, 'material_performance'])->name('get_route_material_performance_report'); 
Route::get('/material_performance_report_exports/{year}/{month}', [RouteMaterialPerformanceController::class, 'material_performance_report_exports'])->name('material_performance_report_exports'); 
Route::get('/material_performance_report_exportpdf/{year}/{month}', [RouteMaterialPerformanceController::class, 'material_performance_report_exportpdf'])->name('material_performance_report_exportpdf');

//Report -> Stock Visibility Report
Route::get('/stock_visibility_list', [StockVisibilityController::class, 'list'])->name('stock_visibility_list'); 
Route::get('/get_stock_visibility_subregion/{id}', [StockVisibilityController::class, 'get_stock_visibility_subregion'])->name('get_stock_visibility_subregion'); 
Route::get('/get_stock_visibility_warehouse/{id}', [StockVisibilityController::class, 'get_stock_visibility_warehouse'])->name('get_stock_visibility_warehouse');
Route::get('/get_stock_visibility_report/{region}/{subregion}/{warehouse}/{fromdate}/{todate}', [StockVisibilityController::class, 'get_stock_report'])->name('get_stock_visibility_report');

//Report -> Pending Order Report
Route::get('/pending_order_list', [PendingOrderController::class, 'list'])->name('pending_order_list'); 
Route::get('/get_pending_order_report_warehouse/{id}', [PendingOrderController::class, 'get_warehouse'])->name('get_pending_order_report_warehouse'); 
Route::get('/get_pendig_order_warehouse/{id}', [PendingOrderController::class, 'get_pendig_order_warehouse'])->name('get_pendig_order_warehouse');
Route::get('/get_pending_order_report/{customer}/{warehouse}/{fromdate}/{todate}', [PendingOrderController::class, 'get_pending_order_report'])->name('get_pending_order_report');
Route::post('/get_pending_order_reportxls/', [PendingOrderController::class, 'get_pending_order_reportxls'])->name('get_pending_order_reportxls');
 
//Report -> Company Credit Notes Report
Route::get('/company_credit_notes_report_list', [CompanyCreditNoteReportController::class, 'list'])->name('company_credit_notes_report_list'); 
Route::get('/get_company_credit_notes_customer/{customer_type}', [CompanyCreditNoteReportController::class, 'get_customer'])->name('get_company_credit_notes_customer'); 
Route::get('/credit_note_report_distributer_customer/{customer_type}', [CompanyCreditNoteReportController::class, 'get_distributer'])->name('credit_note_report_distributer_customer');
Route::get('/get_company_credit_notes_report/{customer}/{fromdate}/{todate}/{customer_type}/{distributor}', [CompanyCreditNoteReportController::class, 'get_company_credit_notes_report'])->name('get_company_credit_notes_report');
Route::get('/credit_notes_report_distributer_customer/{customer_type}', [CompanyCreditNoteReportController::class, 'get_distributer'])->name('credit_notes_report_distributer_customer');
Route::post('/get_company_credit_notes_reportxls/', [CompanyCreditNoteReportController::class, 'get_company_credit_notes_reportxls'])->name('get_company_credit_notes_reportxls');
 
//Report -> Company outstanding Report
Route::get('/get_company_outstanding_list', [CompanyOutstandingReportController::class, 'list'])->name('get_company_outstanding_list'); 
Route::get('/get_company_outstanding_subregion/{id}', [CompanyOutstandingReportController::class, 'get_company_outstanding_subregion'])->name('get_company_outstanding_subregion'); 
Route::get('/get_company_outstanding_warehouse/{id}', [CompanyOutstandingReportController::class, 'get_company_outstanding_warehouse'])->name('get_company_outstanding_warehouse');
Route::get('/get_company_outstanding_report/{region}/{subregion}/{warehouse}/{fromdate}/{todate}', [CompanyOutstandingReportController::class, 'get_company_outstanding_report'])->name('get_company_outstanding_report');
Route::post('/get_company_outstanding_reportxls/', [CompanyOutstandingReportController::class, 'get_company_outstanding_reportxls'])->name('get_company_outstanding_reportxls');

//Report -> Route outstanding Report
Route::get('/get_route_report_outstanding_list', [RouteOutstandingController::class, 'list'])->name('get_route_report_outstanding_list'); 
Route::get('/get_route_report_outstanding_subregion/{id}', [RouteOutstandingController::class, 'get_route_report_outstanding_subregion'])->name('get_route_report_outstanding_subregion'); 
Route::get('/get_route_report_outstanding_warehouse/{id}', [RouteOutstandingController::class, 'get_route_report_outstanding_warehouse'])->name('get_route_report_outstanding_warehouse');
Route::get('/get_route_report_outstanding_route/{id}', [RouteOutstandingController::class, 'get_route_report_outstanding_route'])->name('get_route_report_outstanding_route');
Route::get('/get_route_report_outstanding_salesman/{id}', [RouteOutstandingController::class, 'get_route_report_outstanding_salesman'])->name('get_route_report_outstanding_salesman');
Route::get('/get_route_outstanding_report/{region}/{subregion}/{warehouse}/{route}/{salesman}/{fromdate}/{todate}', [RouteOutstandingController::class, 'get_route_outstanding_report'])->name('get_route_outstanding_report');
Route::post('/get_route_outstanding_reportxls/', [RouteOutstandingController::class, 'get_route_outstanding_reportxls'])->name('get_route_outstanding_reportxls');

//Report -> Company Expenses Report
Route::get('/get_company_expenses_list', [CompanyExpensesReportController::class, 'list'])->name('get_company_expenses_list'); 
Route::get('/get_company_expenses_subregion/{id}', [CompanyExpensesReportController::class, 'get_company_expenses_subregion'])->name('get_company_expenses_subregion'); 
Route::get('/get_company_expenses_warehouse/{id}', [CompanyExpensesReportController::class, 'get_company_expenses_warehouse'])->name('get_company_expenses_warehouse');
Route::get('/get_company_expenses_report/{region}/{subregion}/{warehouse}/{expenses}/{fromdate}/{todate}', [CompanyExpensesReportController::class, 'get_company_expenses_report'])->name('get_company_expenses_report');
Route::post('/get_company_expenses_reportxls/', [CompanyExpensesReportController::class, 'get_company_expenses_reportxls'])->name('get_company_expenses_reportxls');

//Report -> Outlet Expenses Report
Route::get('/get_outlet_expenses_list', [OutletExpenseReportController::class, 'list'])->name('get_outlet_expenses_list'); 
Route::get('/get_outlet_expenses_subregion/{id}', [OutletExpenseReportController::class, 'get_outlet_expenses_subregion'])->name('get_outlet_expenses_subregion'); 
Route::get('/get_outlet_expenses_warehouse/{id}', [OutletExpenseReportController::class, 'get_outlet_expenses_warehouse'])->name('get_outlet_expenses_warehouse');
Route::get('/get_outlet_expenses_report/{region}/{subregion}/{warehouse}/{expenses}/{fromdate}/{todate}', [OutletExpenseReportController::class, 'get_outlet_expenses_report'])->name('get_outlet_expenses_report');
Route::post('/get_outlet_expenses_reportxls/', [OutletExpenseReportController::class, 'get_outlet_expenses_reportxls'])->name('get_outlet_expenses_reportxls');
 
//Report -> Route Expenses Report
Route::get('/get_route_expenses_list', [RouteExpensesReportController::class, 'list'])->name('get_route_expenses_list'); 
Route::get('/get_route_expenses_subregion/{id}', [RouteExpensesReportController::class, 'get_route_expenses_subregion'])->name('get_route_expenses_subregion'); 
Route::get('/get_route_expenses_warehouse/{id}', [RouteExpensesReportController::class, 'get_route_expenses_warehouse'])->name('get_route_expenses_warehouse');
Route::get('/get_route_expenses_route/{id}', [RouteExpensesReportController::class, 'get_route_expenses_route'])->name('get_route_expenses_route');
Route::get('/get_route_expenses_salesman/{id}', [RouteExpensesReportController::class, 'get_route_expenses_salesman'])->name('get_route_expenses_salesman');
Route::get('/get_route_expenses_report/{region}/{subregion}/{warehouse}/{route}/{salesman}/{expenses}/{fromdate}/{todate}', [RouteExpensesReportController::class, 'get_route_expenses_report'])->name('get_route_expenses_report');
Route::post('/get_route_expenses_reportxls/', [RouteExpensesReportController::class, 'get_route_expenses_reportxls'])->name('get_route_expenses_reportxls');

//Report -> Trip Report
Route::get('/trip_report_list', [TripReportController::class, 'list'])->name('trip_report_list'); 
Route::get('/get_trip_subregion/{region}', [TripReportController::class, 'get_trip_subregion'])->name('get_trip_subregion');
Route::get('/get_trip_distributor/{sub_region}', [TripReportController::class, 'get_trip_distributor'])->name('get_trip_distributor'); 
Route::get('/get_trip_route/{distributor}', [TripReportController::class, 'get_trip_route'])->name('get_trip_route');
Route::get('/get_trip_report_list/{fromdate}/{todate}/{region}/{sub_region}/{distributor}/{route}', [TripReportController::class, 'get_trip_report_list'])->name('get_trip_report_list');

Route::get('/get_load_wise_trip_report_pop/{fromdate}/{todate}/{trip_id}', [TripReportController::class, 'get_load_wise_trip_report_pop'])->name('get_load_wise_trip_report_pop');

Route::post('/route_transaction_trip_report_export/', [TripReportController::class, 'route_transaction_trip_report_export'])->name('route_transaction_trip_report_export');
 

//Master->sales_hierarchy
Route::get('/sales_hierarchy', [SalesHierarchyController::class, 'add'])->name('sales_hierarchy');
Route::get('/sales_hierarchy/{id}', [SalesHierarchyController::class, 'edit'])->name('sales_hierarchy_form_edit');
Route::get('/sales_hierarchy_list', [SalesHierarchyController::class, 'list'])->name('sales_hierarchy_list');
Route::get('/sales_hierarchy_list_ajax', [SalesHierarchyController::class, 'sales_hierarchy_list_ajax'])->name('sales_hierarchy_list_ajax');
Route::post('/sales_hierarchy_store', [SalesHierarchyController::class, 'save'])->name('sales_hierarchy_store');
Route::get('/sales_organization_view', [SalesHierarchyController::class, 'graph'])->name('sales_organization_view');
Route::get('/sales_hierarchy_del/{id}', [SalesHierarchyController::class, 'sales_hierarchy_del'])->name('sales_hierarchy_del'); 
 

//Report -> Company Sales Report 
Route::get('/company_sales_report_list', [CompanySalesReportController::class, 'list'])->name('company_sales_report_list'); 
Route::get('/company_sales_by_volume_report_list', [CompanySalesReportController::class, 'sales_by_valume_list'])->name('company_sales_by_valume_report_list'); 
Route::get('/company_sales_by_value_report_list', [CompanySalesReportController::class, 'sales_by_value_list'])->name('company_sales_by_value_report_list'); 
/* Route::get('/get_subregion_datas/{region}', [CompanySalesReportController::class, 'get_subregion_datas'])->name('get_subregion_datas'); 
Route::get('/get_warehouse_datas/{sub_region}', [CompanySalesReportController::class, 'get_warehouse_datas'])->name('get_warehouse_datas');  */
 
 Route::get('/get_company_sales_subregion/{region}', [CompanySalesReportController::class, 'get_subregion_data'])->name('get_company_sales_subregion'); 
Route::get('/get_company_sales_warehouse/{sub_region}', [CompanySalesReportController::class, 'get_warehouse_data'])->name('get_company_sale_warehouse'); 
Route::get('/get_company_route/{id}', [CompanySalesReportController::class, 'get_route_data'])->name('get_company_route');  
Route::get('/get_company_salesman/{id}', [CompanySalesReportController::class, 'get_salesman_data'])->name('get_company_salesman'); 
Route::get('/get_company_return_sales_report_pop/{fromdate}/{todate}/{region}', [CompanySalesReportController::class, 'get_return_sales_report_pop'])->name('get_company_return_sales_report_pop');
Route::get('/get_company_regionreturn_quntity_sales_report_pop/{fromdate}/{todate}/{region}', [CompanySalesReportController::class, 'get_regionreturn_quntity_sales_report_pop'])->name('get_company_regionreturn_quntity_sales_report_pop');
Route::get('/get_company_subregionreturn_sales_report_pop/{fromdate}/{todate}/{subregion}', [CompanySalesReportController::class, 'get_subregionreturn_sales_report_pop'])->name('get_subregionreturn_sales_report_pop'); 
Route::get('/get_company_subregionreturn_quantity_sales_report_pop/{fromdate}/{todate}/{subregion}', [CompanySalesReportController::class, 'get_subregionreturn_quantity_sales_report_pop'])->name('get_company_subregionreturn_quantity_sales_report_pop'); 
Route::get('/get_company_materialwise_quntity_sales_report_pop/{fromdate}/{todate}/{warehouse}/{material}/{reprt_selection}/{slug}', [CompanySalesReportController::class, 'get_company_materialwise_quntity_sales_report_pop'])->name('get_company_materialwise_quntity_sales_report_pop');
Route::get('/get_company_warehousereturn_sales_report_pop/{fromdate}/{todate}/{warehouse}', [CompanySalesReportController::class, 'get_warehousereturn_sales_report_pop'])->name('get_company_warehousereturn_sales_report_pop');  
Route::get('/get_company_warehousereturn_quantity_sales_report_pop/{fromdate}/{todate}/{warehouse}', [CompanySalesReportController::class, 'get_warehousereturn_quantity_sales_report_pop'])->name('get_warehousereturn_quantity_sales_report_pop'); 
 
Route::get('/get_company_return_sales_report/{report_with}/{region}/{subregion}/{warehouse}/{fromdate}/{todate}', [CompanySalesReportController::class, 'get_sales_report'])->name('get_company_return_sales_report');
 
Route::post('/sales_report_export/', [CompanySalesReportController::class, 'sales_report_export'])->name('sales_report_export'); 

//Report -> Outlet Report Sales Report 
Route::get('/outlet_return_sales_report', [OutletReturnSalesReportController::class, 'list'])->name('outlet_return_sales_report'); 
Route::get('/get_outlet_sales_subregion1/{id}', [OutletReturnSalesReportController::class, 'get_subregion_data'])->name('get_outlet_sales_subregion'); 
Route::get('/get_outlet_sales_warehouse1/{id}', [OutletReturnSalesReportController::class, 'get_warehouse_data'])->name('get_outlet_sales_warehouse1');
Route::get('/get_outlet_route/{id}', [OutletReturnSalesReportController::class, 'get_route_data'])->name('get_outlet_route'); 
Route::get('/get_outlet_salesman/{id}', [OutletReturnSalesReportController::class, 'get_salesman_data'])->name('get_outlet_salesman'); 
Route::get('/get_outlet_return_sales_report_pop3/{fromdate}/{todate}/{region}', [OutletReturnSalesReportController::class, 'get_return_sales_report_pop'])->name('get_outlet_return_sales_report_pop3');
Route::get('/get_outlet_regionreturn_quntity_sales_report_pop3/{fromdate}/{todate}/{region}', [OutletReturnSalesReportController::class, 'get_regionreturn_quntity_sales_report_pop'])->name('get_outlet_regionreturn_quntity_sales_report_pop3');
Route::get('/get_outlet_subregionreturn_sales_report_pop3/{fromdate}/{todate}/{subregion}', [OutletReturnSalesReportController::class, 'get_subregionreturn_sales_report_pop'])->name('get_outlet_subregionreturn_sales_report_pop3'); 
Route::get('/get_outlet_subregionreturn_quantity_sales_report_pop3/{fromdate}/{todate}/{subregion}', [OutletReturnSalesReportController::class, 'get_subregionreturn_quantity_sales_report_pop'])->name('get_outlet_subregionreturn_quantity_sales_report_pop3'); 
Route::get('/get_outlet_materialwise_quntity_sales_report_pop3/{fromdate}/{todate}/{warehouse}/{material}/{reprt_selection}/{slug}', [OutletReturnSalesReportController::class, 'get_company_materialwise_quntity_sales_report_pop'])->name('get_outlet_materialwise_quntity_sales_report_pop3');
Route::get('/get_outlet_warehousereturn_sales_report_pop3/{fromdate}/{todate}/{warehouse}', [OutletReturnSalesReportController::class, 'get_warehousereturn_sales_report_pop'])->name('get_outlet_warehousereturn_sales_report_pop3');  
Route::get('/get_outlet_warehousereturn_quantity_sales_report_pop3/{fromdate}/{todate}/{warehouse}', [OutletReturnSalesReportController::class, 'get_warehousereturn_quantity_sales_report_pop'])->name('get_warehousereturn_quantity_sales_report_pop'); 
Route::get('/get_oulet_return_sales_report1/{report_with}/{region}/{subregion}/{warehouse}/{fromdate}/{todate}', [OutletReturnSalesReportController::class, 'get_sales_report'])->name('get_oulet_return_sales_report1');
Route::post('/sales_outlet_report_exportpdf3/', [OutletReturnSalesReportController::class, 'sales_report_exportpdf'])->name('sales_outlet_report_exportpdf3'); 
   
//Report -> Company Customer Statement Report
Route::get('/company_customer_statement_report_list', [CompanyCustomerStatementReportController::class, 'list'])->name('company_customer_statement_report_list'); 
Route::get('/get_company_customer_statement_subregion/{id}', [CompanyCustomerStatementReportController::class, 'get_subregion_data'])->name('get_company_customer_statement_subregion'); 
Route::get('/get_company_customer_statement_warehouse/{id}', [CompanyCustomerStatementReportController::class, 'get_warehouse_data'])->name('get_company_customer_statement_warehouse');

Route::get('/get_company_customer_statement_region_report_pop/{fromdate}/{todate}/{region}', [CompanyCustomerStatementReportController::class, 'get_return_sales_report_pop'])->name('get_company_customer_statement_region_report_pop');
Route::get('/get_company_customer_statement_region_quntity_report_pop/{fromdate}/{todate}/{region}', [CompanyCustomerStatementReportController::class, 'get_regionreturn_quntity_sales_report_pop'])->name('get_company_customer_statement_region_quntity_report_pop');
Route::get('/get_company_customer_statement_subregion_report_pop/{fromdate}/{todate}/{subregion}', [CompanyCustomerStatementReportController::class, 'get_subregionreturn_sales_report_pop'])->name('get_company_customer_statement_subregion_report_pop'); 
Route::get('/get_company_customer_statement_subregion_quantity_sales_report_pop/{fromdate}/{todate}/{subregion}', [CompanyCustomerStatementReportController::class, 'get_subregionreturn_quantity_sales_report_pop'])->name('get_company_customer_statement_subregion_quantity_sales_report_pop'); 
Route::get('/get_company_customer_statement_materialwise_quntity_sales_report_pop/{fromdate}/{todate}/{warehouse}/{material}/{slug}', [CompanyCustomerStatementReportController::class, 'get_company_materialwise_quntity_sales_report_pop'])->name('get_company_customer_statement_materialwise_quntity_sales_report_pop');
Route::get('/get_company_customer_statement_warehouse_report_pop/{fromdate}/{todate}/{warehouse}', [CompanyCustomerStatementReportController::class, 'get_warehousereturn_sales_report_pop'])->name('get_company_customer_statement_warehouse_report_pop');  
Route::get('/get_company_customer_statement_warehouse_quantity_report_pop/{fromdate}/{todate}/{warehouse}', [CompanyCustomerStatementReportController::class, 'get_warehousereturn_quantity_sales_report_pop'])->name('get_company_customer_statement_warehouse_quantity_report_pop'); 
Route::get('/get_company_customer_statement_report/{region}/{subregion}/{warehouse}/{fromdate}/{todate}', [CompanyCustomerStatementReportController::class, 'get_sales_report'])->name('get_company_customer_statement_report');
Route::post('/sales_company_report_exportpdf/', [CompanyCustomerStatementReportController::class, 'sales_report_exportpdf'])->name('sales_company_report_exportpdf'); 
Route::post('/customer_statement_report_export/', [CompanyCustomerStatementReportController::class, 'customer_statement_report_export'])->name('customer_statement_report_export'); 
  
//Report -> Company Return Sales Report
Route::get('/company_return_sales_report_list', [CompanyReturnReportController::class, 'list'])->name('company_return_sales_report_list'); 
Route::get('/company_return_sales_by_volume_report_list', [CompanyReturnReportController::class, 'volume_list'])->name('company_return_sales_by_volume_report_list'); 
Route::get('/company_return_sales_by_value_report_list', [CompanyReturnReportController::class, 'sales_by_value_list'])->name('company_return_sales_by_value_report_list'); 
Route::get('/get_company_return_sales_subregion/{region}', [CompanyReturnReportController::class, 'get_subregion_data'])->name('get_company_return_sales_subregion'); 
Route::get('/get_company_return_sales_warehouse/{id}', [CompanyReturnReportController::class, 'get_warehouse_data'])->name('get_company_return_sales_warehouse');
Route::get('/get_return_company_route/{id}', [CompanyReturnReportController::class, 'get_route_data'])->name('get_return_company_route'); 
Route::get('/get_return_company_salesman/{id}', [CompanyReturnReportController::class, 'get_salesman_data'])->name('get_return_company_salesman'); 
Route::get('/get_company_return_sales_report_pop2/{fromdate}/{todate}/{region}/{return_type}/{reason_type}', [CompanyReturnReportController::class, 'get_return_sales_report_pop'])->name('get_company_return_sales_report_pop2');
Route::get('/get_company_regionreturn_quntity_sales_report_pop2/{fromdate}/{todate}/{region}/{return_type}/{reason_type}', [CompanyReturnReportController::class, 'get_regionreturn_quntity_sales_report_pop'])->name('get_company_regionreturn_quntity_sales_report_pop2');
Route::get('/get_company_subregionreturn_sales_report_pop2/{fromdate}/{todate}/{subregion}/{return_type}/{reason_type}', [CompanyReturnReportController::class, 'get_subregionreturn_sales_report_pop'])->name('get_company_subregionreturn_sales_report_pop2'); 
Route::get('/get_company_subregionreturn_quantity_sales_report_pop2/{fromdate}/{todate}/{subregion}/{return_type}/{reason_type}', [CompanyReturnReportController::class, 'get_subregionreturn_quantity_sales_report_pop'])->name('get_company_subregionreturn_quantity_sales_report_pop2'); 
Route::get('/get_company_materialwise_quntity_sales_report_pop2/{fromdate}/{todate}/{warehouse}/{material}/{reprt_selection}/{slug}/{return_type}/{reason_type}', [CompanyReturnReportController::class, 'get_company_materialwise_quntity_sales_report_pop'])->name('get_company_materialwise_quntity_sales_report_pop2');
Route::get('/get_company_warehousereturn_sales_report_pop2/{fromdate}/{todate}/{warehouse}/{return_type}/{reason_type}', [CompanyReturnReportController::class, 'get_warehousereturn_sales_report_pop'])->name('get_company_warehousereturn_sales_report_pop2');  
Route::get('/get_company_warehousereturn_quantity_sales_report_pop2/{fromdate}/{todate}/{warehouse}/{return_type}/{reason_type}', [CompanyReturnReportController::class, 'get_warehousereturn_quantity_sales_report_pop'])->name('get_warehousereturn_quantity_sales_report_pop2'); 
Route::get('/get_company_return_sales_report2/{report_with}/{region}/{subregion}/{warehouse}/{return_type}/{return_reason}/{fromdate}/{todate}', [CompanyReturnReportController::class, 'get_sales_report'])->name('get_company_return_sales_report2');
Route::post('/sales_company_report_exportpdf2/', [CompanyReturnReportController::class, 'sales_report_exportpdf'])->name('sales_company_report_exportpdf');
Route::get('/get_return_type_for_company/{id}', [CompanyReturnReportController::class, 'get_return_type_for_company'])->name('get_return_type_for_company'); 
Route::post('/return_report_export', [CompanyReturnReportController::class, 'return_report_export'])->name('return_report_export'); 
 
//Report -> Route Return Sales Report
Route::get('/route_return_sales_report_list', [RouteReturnSalesReportController::class, 'list'])->name('route_return_sales_report_list');  
// Route::get('/route_return_sales_by_volume_report_list', [RouteReturnSalesReportController::class, 'route_return_volume_list'])->name('route_return_sales_by_volume_report_list');  
/* Route::get('/route_returns_sales_by_value_report_list', [RouteReturnSalesReportController::class, 'route_return_value_list'])->name('route_returns_sales_by_value_report_list');  */ 
Route::get('/get_route_return_sales_subregion/{sub_region}', [RouteReturnSalesReportController::class, 'get_subregion_data'])->name('get_route_return_sales_subregion'); 
Route::get('/get_route_return_sales_warehouse/{id}', [RouteReturnSalesReportController::class, 'get_warehouse_data'])->name('get_route_return_sales_warehouse');
Route::get('/get_route_return_sales/{id}', [RouteReturnSalesReportController::class, 'get_route_data'])->name('get_route_return_sales');   
Route::get('/get_route_return_sales_report_pop2/{fromdate}/{todate}/{region}/{return_type}/{reason_type}', [RouteReturnSalesReportController::class, 'get_return_sales_report_pop'])->name('get_route_return_sales_report_pop2');
Route::get('/get_route_regionreturn_quntity_sales_report_pop2/{fromdate}/{todate}/{region}/{return_type}/{reason_type}', [RouteReturnSalesReportController::class, 'get_regionreturn_quntity_sales_report_pop'])->name('get_route_regionreturn_quntity_sales_report_pop2');
Route::get('/get_route_subregionreturn_sales_report_pop2/{fromdate}/{todate}/{subregion}/{return_type}/{reason_type}', [RouteReturnSalesReportController::class, 'get_subregionreturn_sales_report_pop'])->name('get_route_subregionreturn_sales_report_pop2'); 
Route::get('/get_route_subregionreturn_quantity_sales_report_pop2/{fromdate}/{todate}/{subregion}/{return_type}/{reason_type}', [RouteReturnSalesReportController::class, 'get_subregionreturn_quantity_sales_report_pop'])->name('get_route_subregionreturn_quantity_sales_report_pop2'); 
Route::get('/get_route_materialwise_quntity_sales_report_pop2/{fromdate}/{todate}/{warehouse}/{material}/{reprt_selection}/{slug}/{return_type}/{reason_type}', [RouteReturnSalesReportController::class, 'get_company_materialwise_quntity_sales_report_pop'])->name('get_route_materialwise_quntity_sales_report_pop2');
Route::get('/get_route_warehousereturn_sales_report_pop2/{fromdate}/{todate}/{warehouse}/{return_type}/{reason_type}', [RouteReturnSalesReportController::class, 'get_warehousereturn_sales_report_pop'])->name('get_route_warehousereturn_sales_report_pop2');  
Route::get('/get_route_routereturn_sales_report_pop2/{fromdate}/{todate}/{route}/{return_type}/{reason_type}', [RouteReturnSalesReportController::class, 'get_routereturn_sales_report_pop'])->name('get_route_routereturn_sales_report_pop2');  
Route::get('/get_route_routereturn_quantity_sales_report_pop2/{fromdate}/{todate}/{route}/{return_type}/{reason_type}', [RouteReturnSalesReportController::class, 'get_routereturn_quantity_sales_report_pop'])->name('get_route_routereturn_quantity_sales_report_pop2');  
Route::get('/get_route_warehousereturn_quantity_sales_report_pop2/{fromdate}/{todate}/{warehouse}/{return_type}/{reason_type}', [RouteReturnSalesReportController::class, 'get_warehousereturn_quantity_sales_report_pop'])->name('get_route_warehousereturn_quantity_sales_report_pop2'); 
Route::get('/get_route_return_sales_report2/{report_with}/{region}/{subregion}/{warehouse}/{route}/{return_type}/{return_reason}/{fromdate}/{todate}', [RouteReturnSalesReportController::class, 'get_sales_report'])->name('get_route_return_sales_report2');
Route::get('/get_return_type_for_route/{id}', [RouteReturnSalesReportController::class, 'get_return_type_for_company'])->name('get_return_type_for_route'); 
Route::post('route_return_report_export/', [RouteReturnSalesReportController::class, 'route_return_report_export'])->name('route_return_report_export');

// Report -> Route Transaction -> Return By Volume
Route::get('/route_return_sales_by_volume_report_list', [RouteReturnSalesByVolumeReportController::class, 'list'])->name('route_return_sales_by_volume_report_list');  
Route::get('/get_route_return_sales_by_volume_region', [RouteReturnSalesByVolumeReportController::class, 'get_region'])->name('get_route_return_sales_by_volume_region'); 
Route::get('/get_route_return_sales_by_volume_subregion/{region}', [RouteReturnSalesByVolumeReportController::class, 'get_subregion'])->name('get_route_return_sales_by_volume_subregion'); 
Route::get('/get_route_return_sales_by_volume_distributor/{sub_region}',[RouteReturnSalesByVolumeReportController::class,'get_distributor'])->name('get_route_return_sales_by_volume_distributor'); 
Route::get('/get_route_return_sales_by_volume_warehouse/{dist}/{sales_type}', [RouteReturnSalesByVolumeReportController::class, 'get_warehouse'])->name('get_route_return_sales_by_volume_warehouse');
Route::get('/get_route_return_sales_by_volume_route/{data}/{sales_type}', [RouteReturnSalesByVolumeReportController::class, 'get_route'])->name('get_route_return_sales_by_volume_route'); 
Route::get('/get_route_return_sales_by_volume_customer/{route}/{sales_type}/{customeradd}',[RouteReturnSalesByVolumeReportController::class,'get_customer'])->name('get_route_return_sales_by_volume_customer'); 
 
Route::post('/get_route_return_sales_by_volume_report_list/{fromdate}/{todate}/{sales_type}/{route}/{all_region}/{all_sub_region}',[RouteReturnSalesByVolumeReportController::class,'get_report_list'])->name('get_route_return_sales_by_volume_report_list');    
Route::post('/get_route_return_sales_by_volume_pop/{fromdate}/{todate}/{mat_id}/{sales_type}/{route}',[RouteReturnSalesByVolumeReportController::class,'get_perticular_pop'])->name('get_route_return_sales_by_volume_pop'); 
Route::post('/get_total_route_return_sales_by_volume_pop/{fromdate}/{todate}/{mat_id}/{sales_type}/{route}',[RouteReturnSalesByVolumeReportController::class,'get_total_pop'])->name('get_total_route_return_sales_by_volume_pop'); 
Route::post('/route_return_sales_by_volume_report_export', [RouteReturnSalesByVolumeReportController::class, 'export'])->name('route_return_sales_by_volume_report_export');    
  
//Report -> Company Credit Note Sales Report
Route::get('/credit_note_report_list', [CreditNoteReportController::class, 'list'])->name('credit_note_report_list'); 
Route::get('/get_company_credit_note_sales_subregion/{id}', [CreditNoteReportController::class, 'get_subregion_data'])->name('get_company_credit_note_sales_subregion'); 
Route::get('/get_company_credit_note_sales_warehouse/{id}', [CreditNoteReportController::class, 'get_warehouse_data'])->name('get_company_credit_note_sales_warehouse');
Route::get('/get_credit_note_company_route/{id}', [CreditNoteReportController::class, 'get_route_data'])->name('get_credit_note_company_route'); 
Route::get('/get_credit_note_company_salesman/{id}', [CreditNoteReportController::class, 'get_salesman_data'])->name('get_credit_note_company_salesman'); 
Route::get('/get_company_return_sales_report_pop3/{fromdate}/{todate}/{region}', [CreditNoteReportController::class, 'get_return_sales_report_pop'])->name('get_company_return_sales_report_pop3');
Route::get('/get_company_regionreturn_quntity_sales_report_pop3/{fromdate}/{todate}/{region}', [CreditNoteReportController::class, 'get_regionreturn_quntity_sales_report_pop'])->name('get_company_regionreturn_quntity_sales_report_pop3');
Route::get('/get_company_subregionreturn_sales_report_pop3/{fromdate}/{todate}/{subregion}', [CreditNoteReportController::class, 'get_subregionreturn_sales_report_pop'])->name('get_company_subregionreturn_sales_report_pop3'); 
Route::get('/get_company_subregionreturn_quantity_sales_report_pop3/{fromdate}/{todate}/{subregion}', [CreditNoteReportController::class, 'get_subregionreturn_quantity_sales_report_pop'])->name('get_company_subregionreturn_quantity_sales_report_pop3'); 
Route::get('/get_company_materialwise_quntity_sales_report_pop3/{fromdate}/{todate}/{warehouse}/{material}/{reprt_selection}/{slug}', [CreditNoteReportController::class, 'get_company_materialwise_quntity_sales_report_pop'])->name('get_company_materialwise_quntity_sales_report_pop3');
Route::get('/get_company_warehousereturn_sales_report_pop3/{fromdate}/{todate}/{warehouse}', [CreditNoteReportController::class, 'get_warehousereturn_sales_report_pop'])->name('get_company_warehousereturn_sales_report_pop3');  
Route::get('/get_company_warehousereturn_quantity_sales_report_pop3/{fromdate}/{todate}/{warehouse}', [CreditNoteReportController::class, 'get_warehousereturn_quantity_sales_report_pop'])->name('get_company_warehousereturn_quantity_sales_report_pop3'); 
Route::get('/get_company_return_sales_report3/{report_with}/{region}/{subregion}/{warehouse}/{fromdate}/{todate}', [CreditNoteReportController::class, 'get_sales_report'])->name('get_company_return_sales_report3');
Route::post('/company_credit_sales_report_export/', [CreditNoteReportController::class, 'company_credit_sales_report_export'])->name('company_credit_sales_report_export'); 
  
 
///stock management->adjustment
Route::get('/stock_adjust', [StockAdjustController::class, 'add'])->name('stock_adjust');
Route::get('/stock_adjust_no/{id}', [StockAdjustController::class, 'get_pi_count_details'])->name('stock_adjust_no');
Route::get('/stock_adjust_pi/{id}/{pi_count_no_id}', [StockAdjustController::class, 'get_pi_count'])->name('stock_adjust_pi');
Route::get('/stock_adjust_list_ajax', [StockAdjustController::class, 'stock_adjust_list_ajax'])->name('stock_adjust_list_ajax');
 

/* 
Route::get('/get_material_of_warehouse/{id}', [StockAdjustController::class, 'get_material_of_warehouse'])->name('get_material_of_warehouse');
Route::get('/get_material_price2/{id}/{val}/{uom}/{reason}', [StockAdjustController::class, 'get_material_price'])->name('get_material_price2');
Route::get('/get_material_detailsUom2/{id}/{row}', [StockAdjustController::class, 'get_material_detailsUom'])->name('get_material_detailsUom2'); */
Route::get('/get_material_stock_adjustment', [StockAdjustController::class, 'get_material'])->name('get_material_stock_adjustment');  
Route::post('/stock_adjust_store', [StockAdjustController::class, 'save'])->name('stock_adjust_store');
Route::get('/stock_adjust_list', [StockAdjustController::class, 'list'])->name('stock_adjust_list');  
Route::get('/stock_adjust_view/{id}', [StockAdjustController::class, 'view'])->name('stock_adjust_view');
 
//Route::get('stock_adjust/get_reason/{route}', [StockAdjustController::class, 'get_reason'])->name('stock_adjust/get_reason'); 
Route::get('stock_adjust_excelexport/{id}', [StockAdjustController::class, 'export'])->name('stock_adjust_excelexport'); 
Route::get('stock_adjust_pdfexport/{id}', [StockAdjustController::class, 'pdfexport'])->name('stock_adjust_pdfexport');  
Route::get('stock_upload_ifris_details/{id}', [StockAdjustController::class, 'stock_upload_ifris_details'])->name('stock_upload_ifris_details');  


//Merchandising -> Shelf Display
Route::get('/shelf_display', [ShelfDisplayController::class, 'add'])->name('shelf_display');
Route::post('/shelf_display_store', [ShelfDisplayController::class, 'save'])->name('shelf_display_store');
Route::get('/shelf_display/get_subregion/{id}/{subregion_id}', [ShelfDisplayController::class, 'get_subregion'])->name('get_subregion');
Route::get('/shelf_display/{id}', [ShelfDisplayController::class, 'edit'])->name('shelf_display_edit');
Route::get('/shelf_display_view/{id}', [ShelfDisplayController::class, 'view'])->name('shelf_display_view');
Route::get('/shelf_display_list', [ShelfDisplayController::class, 'list'])->name('shelf_display_list');
Route::get('/shelf_display/get_customer1/{id}/{customer_id}', [ShelfDisplayController::class, 'get_customer1'])->name('get_customer1');

Route::get('/shelf_display_ajax_list', [ShelfDisplayController::class, 'ajax_list'])->name('shelf_display_ajax_list');
 
//Merchandising -> Planogram Post
Route::get('/planogram_post_list', [PlanogramPostController::class, 'list'])->name('planogram_post_list');
Route::post('/planogram_post_store', [PlanogramPostController::class, 'save'])->name('planogram_post_store');

Route::get('/planogram_post_ajax_list', [PlanogramPostController::class, 'list_ajax'])->name('planogram_post_ajax_list');
 
//Merchandising -> Planogram
Route::get('/planogram', [PlanogramController::class, 'add'])->name('planogram'); 
Route::post('/planogram_store', [PlanogramController::class, 'save'])->name('planogram_store');
Route::get('/planogram/get_shelf_display/{id}/{shelf_display_id}', [PlanogramController::class, 'get_shelf_display'])->name('get_shelf_display');
Route::get('/planogram_list', [PlanogramController::class, 'list'])->name('planogram_list');
Route::get('/planogram_view/{id}', [PlanogramController::class, 'view'])->name('planogram_view');
Route::get('/planogram/{id}', [PlanogramController::class, 'edit'])->name('planogram_edit');
Route::get('planogram/get_customer/{id}', [PlanogramController::class, 'get_customer'])->name('get_customer');
Route::get('/planogram/get_subregion/{id}/{subregion_id}', [PlanogramController::class, 'get_subregion'])->name('get_subregion');

Route::get('/planogram_ajax_list', [PlanogramController::class, 'ajax_list'])->name('planogram_ajax_list');
 
//Merchandising -> Asset tracking
Route::get('/asset_tracking', [AssetTrackingController::class, 'add'])->name('asset_tracking'); 
Route::post('/asset_tracking_store/', [AssetTrackingController::class, 'save'])->name('asset_tracking_store');
Route::get('/asset_tracking/get_subregion/{id}/{subregion_id}', [AssetTrackingController::class, 'get_subregion'])->name('get_subregion');
Route::get('asset_tracking/get_customer/{id}/{customer_id}', [AssetTrackingController::class, 'get_customer'])->name('get_customer');
Route::get('/asset_tracking_list', [AssetTrackingController::class, 'list'])->name('asset_tracking_list');
Route::get('/asset_tracking_view/{id}', [AssetTrackingController::class, 'view'])->name('asset_tracking_view');
Route::get('/asset_tracking/{id}', [AssetTrackingController::class, 'edit'])->name('asset_tracking_edit'); 

Route::get('/asset_tracking_ajax_list', [AssetTrackingController::class, 'ajax_list'])->name('asset_tracking_ajax_list');
 
//Merchandising -> Asset Post
Route::get('/asset_post_list', [AssetPostController::class, 'list'])->name('asset_post_list');
Route::post('/asset_post_store', [AssetPostController::class, 'save'])->name('asset_post_store');
Route::get('/get_customername_filter/{route_id}/{cust_id}', [AssetPostController::class, 'get_customername_filter'])->name('get_customername_filter');

Route::get('/asset_gallery_list', [AssetPostGalleryController::class, 'gallery_list'])->name('asset_gallery_list');
 
Route::get('/asset_post_ajax_list', [AssetPostController::class, 'list_ajax'])->name('asset_post_ajax_list');
 

//Merchandising -> Promotion
Route::get('/promotion', [PromotionController::class, 'add'])->name('promotion');
Route::get('/promotion_list_ajax', [PromotionController::class, 'promotion_list_ajax'])->name('promotion_list_ajax');
Route::post('/promotion_store', [PromotionController::class, 'save'])->name('promotion_store');
Route::get('/promotion_list', [PromotionController::class, 'list'])->name('promotion_list');
Route::get('/promotion_view/{id}', [PromotionController::class, 'view'])->name('promotion_view');
Route::get('/promotion/{id}', [PromotionController::class, 'edit'])->name('promotion_edit');

//Merchandising -> Promotional Post
Route::get('/promotional_post_list', [PromotionalPostController::class, 'list'])->name('promotional_post_list');
Route::get('/promotional_post_list_ajax', [PromotionalPostController::class, 'promotional_post_list_ajax'])->name('promotional_post_list_ajax');
Route::post('/promotional_post_store', [PromotionalPostController::class, 'save'])->name('promotional_post_store');
Route::get('/get_customername_promotional_filter/{route_id}/{cust_id}', [PromotionalPostController::class, 'get_customername_promotional_filter'])->name('get_customername_promotional_filter');

//Merchandising -> Assign Inventory 
Route::get('/assign_inventory', [AssignInventoryController::class, 'add'])->name('assign_inventory');
Route::get('/get_material_detailsUom3/{id}/{row}', [AssignInventoryController::class, 'get_material_detailsUom3'])->name('get_material_detailsUom3');
/* Route::get('/get_material', [AssignInventoryController::class, 'get_material1'])->name('get_material1'); */
Route::get('/get_material_details1', [AssignInventoryController::class, 'get_material_details1'])->name('get_material_details1');
Route::post('/assign_inventory_store', [AssignInventoryController::class, 'save'])->name('assign_inventory_store');
Route::get('/assign_inventory_list', [AssignInventoryController::class, 'list'])->name('assign_inventory_list');
Route::get('/assign_inventory_view/{id}', [AssignInventoryController::class, 'view'])->name('assign_inventory_view');
Route::get('/assign_inventory_edit/{id}', [AssignInventoryController::class, 'edit'])->name('assign_inventory_edit');
Route::get('/get_material_detailsUom4/{id}/{row}', [AssignInventoryController::class, 'get_material_detailsUom4'])->name('get_material_detailsUom4');

Route::get('/assign_inventory_ajax_list', [AssignInventoryController::class, 'list_ajax'])->name('assign_inventory_ajax_list');


//Merchandising -> Assign Material
Route::get('/assign_material', [AsignMaterialController::class, 'add'])->name('assign_material');
Route::get('/merchandising/get_shelf_display1/{id}/{shelf_display_id}', [AsignMaterialController::class, 'get_shelf_display1'])->name('get_shelf_display1');
Route::get('Merchandising/get_customer/{id}/{customer_id}', [AsignMaterialController::class, 'get_customer'])->name('get_customer');
Route::get('/get_material_detailsUom3/{id}/{row}', [AsignMaterialController::class, 'get_material_detailsUom3'])->name('get_material_detailsUom3');
Route::get('/get_material2/{brand_id}', [AsignMaterialController::class, 'get_material2'])->name('get_material2');
Route::get('/get_material_f/{brand_id}', [AsignMaterialController::class, 'get_material_f'])->name('get_material_f');

Route::post('/assign_material_store', [AsignMaterialController::class, 'save'])->name('assign_material_store');
Route::get('/assign_material_list', [AsignMaterialController::class, 'list'])->name('assign_material_list');
Route::get('/assign_material_edit/{id}', [AsignMaterialController::class, 'edit'])->name('assign_material_edit');
Route::get('/assign_material_view/{id}', [AsignMaterialController::class, 'view'])->name('assign_material_view');

Route::get('/assign_material_ajax_list', [AsignMaterialController::class, 'list_ajax'])->name('assign_material_ajax_list');


 //Report -> outlet Sales Report
Route::get('/outlet_sales_report_list', [OutletSalesReportController::class, 'list'])->name('outlet_sales_report_list'); 
Route::get('/outlet_sales_by_volume_report_list', [OutletSalesReportController::class, 'outlet_volume_list'])->name('outlet_sales_by_volume_report_list'); 
Route::get('/outlet_sales_by_value_report_list', [OutletSalesReportController::class, 'outlet_value_list'])->name('outlet_sales_by_value_report_list'); 
 
Route::get('/get_outlet_sales_subregion/{id}', [OutletSalesReportController::class, 'get_subregion_data'])->name('get_company_sales_subregion'); 
Route::get('/get_outlet_sales_warehouse/{id}', [OutletSalesReportController::class, 'get_warehouse_data'])->name('get_company_sale_warehouse');
Route::get('/get_outlet_return_sales_report/{report_with}/{region}/{subregion}/{warehouse}/{fromdate}/{todate}', [OutletSalesReportController::class, 'get_sales_report'])->name('get_outlet_return_sales_report');
Route::get('/get_outlet_return_sales_report_pop/{fromdate}/{todate}/{region}', [OutletSalesReportController::class, 'get_return_sales_report_pop'])->name('get_outlet_return_sales_report_pop');
Route::get('/get_outlet_regionreturn_quntity_sales_report_pop/{fromdate}/{todate}/{region}', [OutletSalesReportController::class, 'get_regionreturn_quntity_sales_report_pop'])->name('get_outlet_regionreturn_quntity_sales_report_pop');
Route::get('/get_outlet_subregionreturn_sales_report_pop/{fromdate}/{todate}/{subregion}', [OutletSalesReportController::class, 'get_subregionreturn_sales_report_pop'])->name('get_outlet_subregionreturn_sales_report_pop'); 
Route::get('/get_outlet_subregionreturn_quantity_sales_report_pop/{fromdate}/{todate}/{subregion}', [OutletSalesReportController::class, 'get_subregionreturn_quantity_sales_report_pop'])->name('get_outlet_subregionreturn_quantity_sales_report_pop'); 
Route::get('/get_outlet_materialwise_quntity_sales_report_pop/{fromdate}/{todate}/{warehouse}/{material}/{reprt_selection}/{slug}', [OutletSalesReportController::class, 'get_company_materialwise_quntity_sales_report_pop'])->name('get_outlet_materialwise_quntity_sales_report_pop');
Route::get('/get_outlet_warehousereturn_sales_report_pop/{fromdate}/{todate}/{warehouse}', [OutletSalesReportController::class, 'get_warehousereturn_sales_report_pop'])->name('get_outlet_warehousereturn_sales_report_pop');  
Route::get('/get_outlet_warehousereturn_quantity_sales_report_pop/{fromdate}/{todate}/{warehouse}', [OutletSalesReportController::class, 'get_warehousereturn_quantity_sales_report_pop'])->name('get_outlet_warehousereturn_quantity_sales_report_pop'); 
Route::post('/sales_report_exportpdf12', [OutletSalesReportController::class, 'sales_report_exportpdf12'])->name('sales_report_exportpdf12');

Route::get('/bt_structure', [BTStructureController::class, 'add'])->name('bt_structure');
Route::get('/btstructure_list_ajax', [BTStructureController::class, 'btstructure_list_ajax'])->name('btstructure_list_ajax'); 
Route::get('/bt_structure_view', [BTStructureController::class, 'graph'])->name('bt_structure_view');

Route::get('/bt_structure_list', [BTStructureController::class, 'list'])->name('bt_structure_list');

Route::post('/btstructure_store', [BTStructureController::class, 'save'])->name('btstructure_store');

Route::get('/bt_structure/{id}', [BTStructureController::class, 'edit'])->name('bt_structure_form_edit');
Route::get('/bt_structure_del/{id}', [BTStructureController::class, 'bt_del'])->name('bt_structure_del'); 


Route::get('/export_data', [ImportExportController::class, 'export_data'])->name('export_data');   
Route::get('/submenu_name/{menu_id}',[ImportExportController::class, 'get_submenu'])->name('submenu_name');  
Route::post('/export',[ImportExportController::class, 'export'])->name('export');  


Route::get('/import_data', [ImportController::class, 'import_data'])->name('import_data');   
Route::get('/submenu_name_impo/{menu_id}',[ImportController::class, 'get_submenu_impo'])->name('submenu_name_impo');  
 Route::post('/import',[ImportController::class, 'save'])->name('import');  
 //Route::post('/import',[ImportController::class, 'store'])->name('import');  

    
 //Pending Customer report   
 Route::get('/pending_customer_report', [PendingCustomerReportController::class, 'report'])->name('pending_customer_list_report');
Route::get('/pending_customer_report/{region}/{subregion}/{warehouse}/{fromdate}/{todate}/{approval_status}', [PendingCustomerReportController::class, 'pending_customer_report'])->name('pending_customer_report');
Route::get('/get_pendingcustomer_subregion/{region}', [PendingCustomerReportController::class, 'get_subregion_data'])->name('get_pending_subregion'); 
Route::get('/get_pendingcustomer_warehouse/{sub_region}', [PendingCustomerReportController::class, 'get_warehouse_data'])->name('get_pending_warehouse');  
Route::post('/get_company_approval', [PendingCustomerReportController::class, 'get_company_approval'])->name('get_company_approval'); 

Route::get('/outlet_return_sales', [OutletReturnsSales::class, 'add'])->name('outlet_return_sales');
Route::get('/outlet_return_sales_list', [OutletReturnsSales::class, 'list'])->name('outlet_return_sales_list');

Route::get('/outlet_return_sales_ajax_list', [OutletReturnsSales::class, 'ajax_list'])->name('outlet_return_sales_ajax_list');


/*  Route::get('/get_outlet_returnsales_warehouse_list/{distibutor_id}', [OutletReturnsSales::class, 'get_outlet_returnsales_warehouse_list'])->name('get_outlet_returnsales_warehouse_list');   */ 
 
/* Route::get('/get_outlet_returnsales_warehouse_of_warehouse/{warehouse}', [OutletReturnsSales::class, 'get_outlet_returnsales_warehouse_of_warehouse'])->name('get_outlet_returnsales_warehouse_of_warehouse');   */

Route::get('/get_counter_sells_outlet_warehouse_list/', [OutletReturnsSales::class, 'get_warehouse'])->name('get_counter_sells_outlet_warehouse_list');
Route::get('/get_outlet_return_warehouse_of_warehouse/{id}', [OutletReturnsSales::class, 'get_outlet_return_warehouse_of_warehouse'])->name('get_outlet_return_warehouse_of_warehouse'); 
Route::get('/outlet_return_sales_get_material', [OutletReturnsSales::class, 'get_material'])->name('outlet_return_sales_get_material');
Route::get('/outlet_return_sales_detailsUom/{id}/{row}', [OutletReturnsSales::class, 'get_material_detailsUom'])->name('outlet_return_sales_detailsUom');
Route::get('/outlet_get_material_return_alt_packing_size/{id}/{val}', [OutletReturnsSales::class, 'get_material_return_alt_packing_size'])->name('outlet_get_material_return_alt_packing_size');

Route::get('/outlet_return_sales_material_price/{id}/{val}', [OutletReturnsSales::class, 'get_material_price'])->name('outlet_return_sales_material_price');
Route::get('/outlet_get_resion/{id}', [OutletReturnsSales::class, 'get_resion'])->name('outlet_get_resion');
Route::get('/outlet_get_material_vat_return_sales/{id}', [OutletReturnsSales::class, 'get_material_vat'])->name('outlet_get_material_vat_return_sales');
Route::post('/outlet_return_sales_store', [OutletReturnsSales::class, 'save'])->name('outlet_return_sales_store'); 
Route::get('/get_outletreturn_filter/{id}/{url_return}', [OutletReturnsSales::class, 'get_return_filter'])->name('get_outletreturn_filter');  
Route::get('/outlet_return_sales_view/{id}', [OutletReturnsSales::class, 'view'])->name('outlet_return_sales_view');   
Route::get('/outlet_return_sales_export/{id}', [OutletReturnsSales::class, 'outlet_return_sales_export'])->name('outlet_return_sales_export');   
Route::get('/outlet_return_sales_pdf/{id}', [OutletReturnsSales::class, 'outlet_return_sales_pdf'])->name('outlet_return_sales_pdf');   

//Route Order
Route::get('/route_order_list', [RouteOrderController::class, 'list'])->name('route_order_list');
Route::get('/route_order_list_ajax', [RouteOrderController::class, 'route_order_list_ajax'])->name('route_order_list_ajax');  
Route::post('/route_order_store', [RouteOrderController::class, 'save'])->name('route_order_store');
Route::get('/route_order_view/{id}', [RouteOrderController::class, 'view'])->name('route_order_view');
Route::get('/route_order_edit/{id}', [RouteOrderController::class, 'edit'])->name('route_order_edit');
Route::get('/route_order_export/{id}', [RouteOrderController::class, 'export'])->name('route_order_export');
Route::get('/route_order_pdf_export/{id}', [RouteOrderController::class, 'exportpdf'])->name('route_order_pdf_export'); 
Route::get('/route_order', [RouteOrderController::class, 'add'])->name('route_order');
Route::get('/route_order_material_detalis/{id}', [RouteOrderController::class, 'material_detalis'])->name('route_order_material_detalis'); 
Route::get('/route_order/route_order_trading/{id}', [RouteOrderController::class, 'get_trading'])->name('route_order_trading');
Route::get('/route_order/salesman_order/{id}', [RouteOrderController::class, 'salesman_order'])->name('salesman_order');
Route::get('/route_order_material', [RouteOrderController::class, 'get_material'])->name('route_order_material');
Route::get('/route_order_material_detailsUom/{id}/{row}', [RouteOrderController::class, 'get_material_detailsUom'])->name('route_order_material_detailsUom');
Route::get('/route_order_material_price/{warehouse}/{id}/{val}', [RouteOrderController::class, 'get_material_price'])->name('route_order_material_price');
Route::get('/route_order_check_availbl_stock/{warehouse}/{id}/{val}', [RouteOrderController::class, 'check_availbl_stock'])->name('route_order_check_availbl_stock');
Route::get('/route_order_material_alt_packing_size/{id}/{val}', [RouteOrderController::class, 'get_material_alt_packing_size'])->name('route_order_material_alt_packing_size');
Route::get('/route_order/route_order_customer/{id}', [RouteOrderController::class, 'get_customer'])->name('route_order_customer');
Route::get('/route_order_routename_filter/{id}/{url_route}', [RouteOrderController::class, 'get_routename_filter'])->name('route_order_routename_filter');
Route::get('/route_order_material_vat/{id}', [RouteOrderController::class, 'get_material_vat'])->name('route_order_material_vat');
Route::post('/cancel_route_orders', [RouteOrderController::class, 'cancel_route_orders'])->name('cancel_route_orders');
Route::get('/route_order_approval/{id}', [RouteOrderController::class, 'approval'])->name('route_order_approval');

//Route Exchange 
Route::get('/route_exchange_list_ajax', [RouteExchangeController::class, 'route_exchange_list_ajax'])->name('route_exchange_list_ajax');
Route::get('/route_exchange_list', [RouteExchangeController::class, 'list'])->name('route_exchange_list');
Route::get('/route_exchange_view/{id}', [RouteExchangeController::class, 'view'])->name('route_exchange_view');
Route::get('/get_route_exchange_filter/{id}/{url_route}', [RouteExchangeController::class, 'get_return_filter'])->name('get_route_exchange_filter');
Route::get('/route_exchange_excel/{id}', [RouteExchangeController::class, 'routeexchangeexcelexport'])->name('route_exchange_excel');
Route::get('/route_exchange_pdf/{id}', [RouteExchangeController::class, 'routeexchangepdfexport'])->name('route_exchange_pdf');



//Purchase Transaction 

Route::get('/purchase_order', [PurchaseOrderController::class, 'add'])->name('purchase_order');
Route::get('/purchase_order_edit/{id}', [PurchaseOrderController::class, 'edit'])->name('purchase_order_edit');
Route::post('/purchase_store_order', [PurchaseOrderController::class, 'save'])->name('purchase_store_order');
Route::get('/purchase_order_list_ajax', [PurchaseOrderController::class, 'purchase_order_list_ajax'])->name('purchase_order_list_ajax');
Route::get('/purchase_order_list', [PurchaseOrderController::class, 'list'])->name('purchase_order_list');
Route::get('/purchase_order_view/{id}', [PurchaseOrderController::class, 'view'])->name('purchase_order_view'); 
Route::post('/get_cancel_purchase_order/', [PurchaseOrderController::class, 'close_pop'])->name('get_cancel_purchase_order');   
Route::get('/purchase_quatation_data/{quatation_id}', [PurchaseOrderController::class, 'purchase_quatation_data'])->name('purchase_quatation_data');
Route::get('/get_rfq_details_basedon_rfq/{id}/{refrence}', [PurchaseOrderController::class, 'get_rfq_details_basedon_rfq'])->name('get_rfq_details_basedon_rfq');

Route::get('/purchaseorder_get_tin_noss/{id}', [PurchaseOrderController::class, 'order_get_supplier_tinss'])->name('purchaseorder_get_tin_noss'); 
Route::get('/get_supplier_type/{id}', [PurchaseOrderController::class, 'get_supplier_type'])->name('get_supplier_type'); 
Route::get('/get_supplier_type_rfq/{id}', [PurchaseOrderController::class, 'get_supplier_type_rfq'])->name('get_supplier_type_rfq'); 
Route::get('/get_supplier_data_edit/{id}', [PurchaseOrderController::class, 'get_supplier_data_edit'])->name('get_supplier_data_edit'); 

Route::get('/purchase_material_alt_packing_size/{id}/{val}', [PurchaseOrderController::class, 'get_material_alt_packing_size'])->name('purchase_material_alt_packing_size');
Route::get('/purchase_material_vat/{id}', [PurchaseOrderController::class, 'material_vat'])->name('purchase_material_vat');

Route::get('/purchase_material_excise/{id}', [PurchaseOrderController::class, 'company_get_material_excise'])->name('purchase_material_excise');

 Route::get('/purchase_material_prices/{uom}/{mat}/{dist_id}', [PurchaseOrderController::class, 'get_material_price'])->name('purchase_material_prices');
 Route::get('/purchase_material_detailsUom/{id}/{row}', [PurchaseOrderController::class, 'get_material_detailsUom'])->name('purchase_material_detailsUom');
 Route::get('/purchase_export/{id}', [PurchaseOrderController::class, 'purchase_export'])->name('purchase_export'); 
 Route::get('/purchase_export_pdf1/{id}', [PurchaseOrderController::class, 'purchase_export_pdf1'])->name('purchase_export_pdf1');
 Route::post('/cancel_p_orders', [PurchaseOrderController::class, 'cancel_p_orders'])->name('cancel_p_orders');
 Route::get('/p_order_approval/{id}', [PurchaseOrderController::class, 'approval'])->name('p_order_approval');
 Route::get('/get_material_purchase_order', [PurchaseOrderController::class, 'get_material_order'])->name('get_material_purchase_order');
 Route::get('/purchase_order/{requisition}/{flag}', [PurchaseOrderController::class, 'get_requisition_details'])->name('purchase_orderss');

//GRN  
Route::get('/good_receipt_note', [GoodReceiptNoteController::class, 'add'])->name('good_receipt_note');
Route::get('/good_receipt_note_list_ajax/', [GoodReceiptNoteController::class, 'good_receipt_note_list_ajax'])->name('good_receipt_note_list_ajax');
Route::get('/good_receipt_note_list/', [GoodReceiptNoteController::class, 'list'])->name('good_receipt_note_list');
Route::get('/good_receipt_note_view/{id}', [GoodReceiptNoteController::class, 'view'])->name('good_receipt_note_view');
Route::post('/good_receipt_note_store/', [GoodReceiptNoteController::class, 'save'])->name('good_receipt_note_store');
Route::get('/get_good_receipt_note_order/{id}/{flag}', [GoodReceiptNoteController::class, 'get_order_number'])->name('get_good_receipt_note_order');
Route::get('/good_receipt_note/{id}/{order}/{flag}', [GoodReceiptNoteController::class, 'get_order_number_details'])->name('good_receipt_note_delivery');
Route::get('/good_receipt_note_price/{id}/{val}', [GoodReceiptNoteController::class, 'get_material_price'])->name('good_receipt_note_price');
Route::get('/good_receipt_note_material/', [GoodReceiptNoteController::class, 'get_material'])->name('good_receipt_note_material');
Route::get('/good_receipt_note_get_material_detailsUom/{id}/{row}', [GoodReceiptNoteController::class, 'get_material_detailsUom1'])->name('good_receipt_note_get_material_detailsUom');
Route::get('/get_good_receipt_note_material_alt_packing_size/{id}/{val}', [GoodReceiptNoteController::class, 'get_material_alt_packing_size'])->name('get_good_receipt_note_material_alt_packing_size');
Route::get('/get_good_receipt_note_return_code_delevery/{id}', [GoodReceiptNoteController::class, 'get_good_receipt_note_return_code_delevery'])->name('get_good_receipt_note_return_code_delevery');

Route::get('/stock_upload_grn_ifris_details/{id}', [GoodReceiptNoteController::class, 'stock_upload_grn_ifris_details'])->name('stock_upload_grn_ifris_details'); 

Route::get('/good_receipt_note_export/{id}', [GoodReceiptNoteController::class, 'good_receipt_note_export'])->name('good_receipt_note_export'); 
Route::get('/good_receipt_note_export_pdf/{id}', [GoodReceiptNoteController::class, 'good_receipt_note_export_pdf'])->name('good_receipt_note_export_pdf');
  
//purchase Debit Note 

Route::get('/purchase_debit_note', [PurchaseDebitNoteController::class, 'add'])->name('purchase_debit_note');
Route::get('/purchase_debit_note_list/', [PurchaseDebitNoteController::class, 'list'])->name('purchase_debit_note_list');
Route::get('/purchase_debit_note_list_ajax/', [PurchaseDebitNoteController::class, 'purchase_debit_note_list_ajax'])->name('purchase_debit_note_list_ajax');
Route::get('/purchase_debit_note_view/{id}', [PurchaseDebitNoteController::class, 'view'])->name('purchase_debit_note_view');
Route::post('/purchase_debit_note_store/', [PurchaseDebitNoteController::class, 'save'])->name('purchase_debit_note_store');
Route::get('/get_good_receipt_note_order1/{id}/{flag}', [PurchaseDebitNoteController::class, 'get_order_number'])->name('get_good_receipt_note_order1');
Route::get('/purchase_debit_note/{id}/{order}/{flag}', [PurchaseDebitNoteController::class, 'get_order_number_details'])->name('good_receipt_note_delivery');
Route::get('/good_receipt_note_price/{id}/{val}', [PurchaseDebitNoteController::class, 'get_material_price'])->name('good_receipt_note_price');
Route::get('/good_receipt_note_material/', [PurchaseDebitNoteController::class, 'get_material'])->name('good_receipt_note_material');
Route::get('/good_receipt_note_get_material_detailsUom/{id}/{row}', [PurchaseDebitNoteController::class, 'get_material_detailsUom1'])->name('good_receipt_note_get_material_detailsUom');
Route::get('/get_good_receipt_note_material_alt_packing_size/{id}/{val}', [PurchaseDebitNoteController::class, 'get_material_alt_packing_size'])->name('get_good_receipt_note_material_alt_packing_size');
Route::get('/get_good_receipt_note_return_code_delevery/{id}', [PurchaseDebitNoteController::class, 'get_good_receipt_note_return_code_delevery'])->name('get_good_receipt_note_return_code_delevery');

Route::get('/purchase_debit_note_export/{id}', [PurchaseDebitNoteController::class, 'purchase_debit_note_export'])->name('purchase_debit_note_export'); 
Route::get('/purchase_debit_note_pdf/{id}', [PurchaseDebitNoteController::class, 'purchase_debit_note_pdf'])->name('purchase_debit_note_pdf');
Route::get('/get_supplier_debit_note/{id}', [PurchaseDebitNoteController::class, 'get_supplier_debit_note'])->name('get_supplier_debit_note');
  
//Planogram_Post_Gallery

	Route::get('/planogram_gallery_list/', [PlanogramPostGalleryController::class, 'gallerylist'])->name('planogram_gallery_list');
	
//Competitor 
 Route::get('/competitor_list', [CompetitorController::class, 'list'])->name('competitor_list');
 Route::get('/competitor_list_ajax', [CompetitorController::class, 'competitor_list_ajax'])->name('competitor_list_ajax');
 
//complaint 

 Route::get('/complaint_list', [ComplaintController::class, 'list'])->name('complaint_list');
 Route::get('/complaint_list_ajax', [ComplaintController::class, 'complaint_list_ajax'])->name('complaint_list_ajax'); 
 Route::post('/complaint_store', [ComplaintController::class, 'save'])->name('complaint_store'); 
 Route::post('/assign_complaint_store', [ComplaintController::class, 'complaint_save'])->name('assign_complaint_store'); 
 Route::post('/assign_complaint_store1', [ComplaintController::class, 'complaint_save1'])->name('assign_complaint_store1'); 
  Route::get('/get_feedbak_details_complaint_type/{feedback_id}', [ComplaintController::class, 'get_feedbak_details_complaint_type'])->name('get_feedbak_details_complaint_type'); 

// Asset Master

Route::get('/asset_master', [AssetMasterController::class, 'add'])->name('asset_master');
Route::get('/asset_master/{id}', [AssetMasterController::class, 'edit'])->name('asset_master/{id}');
Route::post('/asset_master_save', [AssetMasterController::class, 'save'])->name('asset_master_save');
Route::get('/asset_master_list_ajax', [AssetMasterController::class, 'asset_master_list_ajax'])->name('asset_master_list_ajax');
Route::get('/get_asset_category/{asset_class}/{asset_cat_select}', [AssetMasterController::class, 'get_asset_category'])->name('get_asset_category');
Route::get('/asset_master_list', [AssetMasterController::class, 'list'])->name('asset_master_list');
Route::get('/asset_master_view/{id}', [AssetMasterController::class, 'view'])->name('asset_master_view');
Route::get('/asset_manage_module', [AssetManageController::class, 'view'])->name('asset_manage_module');


// Asset Company
Route::get('/get_asset_company_country', [AssetCompanyController::class, 'get_country'])->name('get_asset_company_country');
// Route::get('/get_asset_company_state', [AssetCompanyController::class, 'get_country'])->name('get_asset_company_state');
 
//Track Asset
Route::get('/track_asset_report_list',[TrackAssetReportController::class,'list'])->name('track_asset_report_list');
 
// Distribotion Organization Structure

Route::get('/distribution_org_structure_list', [DistributionOrgStructureController::class, 'list'])->name('distribution_org_structure_list');  
Route::get('/distribution_org_structure', [DistributionOrgStructureController::class, 'add'])->name('distribution_org_structure'); 
Route::post('/distribution_org_structure_store', [DistributionOrgStructureController::class, 'save'])->name('distribution_org_structure_store'); 
Route::get('/distribution_org_structure/{id}', [DistributionOrgStructureController::class, 'edit'])->name('distribution_org_structure_form_edit'); 
Route::get('/distribution_org_structure_del/{id}', [DistributionOrgStructureController::class, 'do_del'])->name('distribution_org_structure_del'); 
Route::get('/distribution_org_structure_view', [DistributionOrgStructureController::class, 'graph'])->name('distribution_org_structure_view'); 
Route::get('/distribution_org_list_ajax', [DistributionOrgStructureController::class, 'distribution_org_list_ajax1'])->name('distribution_org_list_ajax');
	 
// Language url

Route::get('/language_list', [LanguageController::class, 'list'])->name('language_list');  
Route::get('/language', [LanguageController::class, 'add'])->name('language'); 
Route::post('/language_store', [LanguageController::class, 'save'])->name('language_store'); 
Route::get('/language/{id}', [LanguageController::class, 'edit'])->name('language'); 
Route::get('/language_list_ajax', [LanguageController::class, 'language_list_ajax'])->name('language_list_ajax');
  
// device management-

Route::get('/device_enrollment_list',[DeviceEnrollmentController::class,'list'])->name('device_enrollment_list');
Route::get('/device_enrollment_list_ajax',[DeviceEnrollmentController::class,'device_enrollment_list_ajax'])->name('device_enrollment_list_ajax'); 
Route::get('/device_enrollment', [DeviceEnrollmentController::class,'add'])->name('device_enrollment_add'); 
Route::get('/device_enrollment_view/{id}', [DeviceEnrollmentController::class,'view'])->name('device_enrollment_view'); 
Route::get('/device_enrollment/{id}', [DeviceEnrollmentController::class,'edit'])->name('device_enrollment'); 
Route::post('/device_enrollment_store',[DeviceEnrollmentController::class,'save'])->name('device_enrollment_store');

 // Return Order Report 

Route::get('/company_return_order_report_list',[CompanyReturnOrderReportController::class,'list'])->name('company_return_order_report_list');
Route::get('/company_return_report_get_customer/{customer_type}/{distributer_id}',[CompanyReturnOrderReportController::class,'get_customer'])->name('company_return_report_get_customer');
Route::get('/company_return_report_distributer_customer/{id}',[CompanyReturnOrderReportController::class,'get_distributer'])->name('company_return_report_distributer_customer'); 

Route::get( '/get_company_return_report/{customer_type}/{distributor}/{customer}/{report_type}/{fromdate}/{todate}', [CompanyReturnOrderReportController::class, 'get_report'])->name('get_company_return_report');
Route::post('company_return_report_export/', [CompanyReturnOrderReportController::class, 'company_return_report_export'])->name('company_return_report_export');      

Route::get('/return_order_report_get_all_customer',[CompanyReturnOrderReportController::class,'get_all_customer'])->name('return_order_report_get_all_customer');
Route::get('/return_order_report_get_warehouse/{id}',[CompanyReturnOrderReportController::class,'get_warehouse'])->name('return_order_report_get_warehouse');
Route::get('/get_return_report_p/{fromdate}/{todate}/{tabl_id}',[CompanyReturnOrderReportController::class,'modal_popup'])->name('get_return_report_p');
  
// DeviceAllotment
Route::get('/device_allotment_list_ajax',[DeviceAllotmentController::class,'device_allotment_list_ajax'])->name('device_allotment_list_ajax');
Route::get('/device_allotment_list',[DeviceAllotmentController::class,'list'])->name('device_allotment_list'); 
Route::get('/device_allotment',[DeviceAllotmentController::class,'add'])->name('device_allotment_name');
Route::post('/device_allotment_store',[DeviceAllotmentController::class,'save'])->name('device_allotment_store'); 
Route::get('/device_allotment_view/{id}',[DeviceAllotmentController::class,'view'])->name('device_allotment_view');
Route::get('/device_allotment/{id}', [DeviceAllotmentController::class, 'edit'])->name('device_allotment'); 
Route::get('/user_name/{user_id}/{user_name}', [DeviceAllotmentController::class, 'get_username'])->name('user_name');
	 
// Sales Order Report  


Route::get('/sales_order_report_list',[SalesOrderReportController::class,'list'])->name('sales_order_report_list');
Route::get('/sales_order_report_get_customer/{customer_type}',[SalesOrderReportController::class,'get_customer'])->name('sales_order_report_get_customer');
Route::get('/sales_order_report_distributer_customer/{id}',[SalesOrderReportController::class,'get_distributer'])->name('sales_order_report_distributer_customer'); 
Route::get('/sales_order_report_get_all_customer',[SalesOrderReportController::class,'get_all_customer'])->name('sales_order_report_get_all_customer');
Route::get('/sales_order_report_get_warehouse/{id}',[SalesOrderReportController::class,'get_warehouse'])->name('sales_order_report_get_warehouse');
Route::get('/get_sales_order_report/{customer_type}/{distributor}/{customer}/{report_type}/{fromdate}/{todate}', [SalesOrderReportController::class, 'get_report'])->name('get_sales_order_report');
Route::post('/get_sales_order_report_export', [SalesOrderReportController::class, 'export'])->name('get_sales_order_report_export'); 
Route::get('/get_sales_order_report_pop/{fromdate}/{todate}/{tabl_id}',[SalesOrderReportController::class,'modal_popup'])->name('get_sales_order_report_pop'); 

// Sales Invoice Report 

Route::get('/sales_invoice_report_list',[SalesInvoiceReportController::class,'list'])->name('sales_invoice_report_list');
Route::get('/sales_invoice_report_get_customer/{customer_type}',[SalesInvoiceReportController::class,'get_customer'])->name('sales_invoice_report_get_customer');
Route::get('/sales_invoice_report_get_warehouse/{id}',[SalesInvoiceReportController::class,'get_warehouse'])->name('sales_invoice_report_get_warehouse');
Route::get('/get_sales_invoice_warehouse/{warehouse_type}/{distributor_id}',[SalesInvoiceReportController::class,'get_sales_invoice_warehouse'])->name('get_sales_invoice_warehouse');
Route::get('/sales_invoice_report_distributer_customer/{id}',[SalesInvoiceReportController::class,'get_distributer'])->name('sales_invoice_report_distributer_customer'); 
Route::get('/sales_invoice_report_all_customer',[SalesInvoiceReportController::class,'get_all_customer'])->name('sales_invoice_report_all_customer'); 

Route::get('/get_sales_invoice_report/{customer_type}/{customer}/{warehouse}/{report_type}/{fromdate}/{todate}', [SalesInvoiceReportController::class, 'get_report'])->name('get_sales_invoice_report');
Route::get('/get_invoice_value_report_pop/{fromdate}/{todate}/{customer}/{customer_type}', [SalesInvoiceReportController::class, 'get_invoice_value_report_pop'])->name('get_invoice_value_report_pop');
Route::post('/get_sales_invoice_report_export', [SalesInvoiceReportController::class, 'export'])->name('get_sales_invoice_report_export'); 
 
//Route Transaction Report Url 

Route::get('/route_transaction_sales_invoice_report',[RouteTransactionSalesInvoiceReportController::class,'list'])->name('route_transaction_sales_invoice_report');
Route::get('/get_route_transaction_sales_invoice_subregion/{id}',[RouteTransactionSalesInvoiceReportController::class,'get_subregion_data'])->name('get_route_transaction_sales_invoice_subregion');  

Route::get('/get_route_transaction_sales_invoice_warehouse/{id}',[RouteTransactionSalesInvoiceReportController::class,'get_warehouse_data'])->name('get_route_transaction_sales_invoice_warehouse');     

Route::get('/get_route_transaction_sales_invoice_customer/{id}/{customeradd}',[RouteTransactionSalesInvoiceReportController::class,'get_customer_data'])->name('get_route_transaction_sales_invoice_customer');  
 
Route::post('/get_route_transaction_sales_report/{report_with}/{region}/{subregion}/{route}/{fromdate}/{todate}', [RouteTransactionSalesInvoiceReportController::class, 'get_route_transaction_sales_report'])->name('get_route_transaction_sales_report');   
 
 Route::post('/get_route_transaction_sales_report_excelpdf_export',[RouteTransactionSalesInvoiceReportController::class,'rtsr_export'])->name('get_route_transaction_sales_report_excelpdf_export');       
Route::post('/get_sales_invioce_report_pop/{invoice_no}/{fromdate}/{todate}',[RouteTransactionSalesInvoiceReportController::class,'get_sales_invioce_report_pop'])->name('get_sales_invioce_report_pop');  

//Route Sales Summery Report 
Route::get('route_sales_summery_report',[RouteSalesSummeryReportController::class,'list'])->name('route_sales_summery_report');
Route::get('/get_route_sales_summery_report/{fromdate}/{todate}/{sales_area}/{route}', [RouteSalesSummeryReportController::class, 'get_route_sales_summery_report'])->name('get_route_sales_summery_report'); 
Route::get('/get_route_data/{sales_areas}', [RouteSalesSummeryReportController::class, 'get_route_data'])->name('get_route_data'); 
Route::post('/get_route_sales_summery_report_export',[RouteSalesSummeryReportController::class,'rtsr_export2'])->name('get_route_sales_summery_report_export'); 
Route::get('/get_route_transaction_report_list/{fromdate}/{todate}/{sales_area}/{route}', [RouteSalesSummeryReportController::class, 'get_route_transaction_report_list'])->name('get_route_transaction_report_list'); 
   
//Route Sales Summery Report Trip 
Route::get('route_sales_summery_report_by_trip',[RouteSalesSummeryReportByTripController::class,'list'])->name('route_sales_summery_report_by_trip');
Route::get('/get_route_sales_summery_report_by_trip/{route}/{trip_id}', [RouteSalesSummeryReportByTripController::class, 'get_route_sales_summery_report_by_trip'])->name('get_route_sales_summery_report_by_trip'); 
Route::get('/get_trip_summery_all_data/{route}/{trip_id}', [RouteSalesSummeryReportByTripController::class, 'get_trip_summery_all_data'])->name('get_trip_summery_all_data'); 
Route::get('/get_route_data_by_trip/{sales_areas}', [RouteSalesSummeryReportByTripController::class, 'get_route_data_by_trip'])->name('get_route_data_by_trip'); 
Route::get('/get_trip_data/{id}', [RouteSalesSummeryReportByTripController::class, 'get_trip_data'])->name('get_trip_data'); 
Route::post('/get_route_sales_summery_report_export_by_trip',[RouteSalesSummeryReportByTripController::class,'rtsr_export2_by_trip'])->name('get_route_sales_summery_report_export_by_trip'); 
//Route Discount Report Url 

Route::get('/route_transaction_discount_report',[RouteDiscountReportController::class,'list'])->name('route_transaction_discount_report');
Route::get('/get_route_transaction_discount_report_subregion/{id}',[RouteDiscountReportController::class,'get_subregion_data'])->name('get_route_transaction_discount_report_subregion');  

Route::get('/get_route_transaction_discount_report_warehouse/{id}',[RouteDiscountReportController::class,'get_warehouse_data'])->name('get_route_transaction_discount_report_warehouse');  

Route::get('/get_route_transaction_discount_report_customer/{id}',[RouteDiscountReportController::class,'get_customer_data'])->name('get_route_transaction_discount_report_customer');  
 
Route::post('/get_route_transaction_discount_reports/{report_with}/{region}/{subregion}/{route}/{fromdate}/{todate}', [RouteDiscountReportController::class, 'get_route_transaction_discount_reports'])->name('get_route_transaction_discount_reports');   
 
 Route::post('/get_route_transaction_discount_report_export',[RouteDiscountReportController::class,'rtsr_export'])->name('get_route_transaction_discount_report_export');       
Route::post('/get_route_transaction_discount_reports_pop/{invoice_no}/{fromdate}/{todate}',[RouteDiscountReportController::class,'get_route_transaction_discount_reports_pop'])->name('get_route_transaction_discount_reports_pop');  
    
 //Account Chart
Route::get('chart_account_list', [ChartOfAccountController::class, 'list'])->name('chart_account_list');
 
//GL Master
Route::get('gl_master_list', [GLMasterController::class, 'list'])->name('gl_master_list');
Route::get('gl_master', [GLMasterController::class, 'add'])->name('gl_master');
Route::get('gl_master/{id}', [GLMasterController::class, 'edit'])->name('gl_master_edit');
Route::get('get_account_sub_group/{id}/{sub}', [GLMasterController::class, 'get_account_sub_group'])->name('get_account_sub_group');
Route::get('get_account_sub_group_edit/{account_group_update_id}/{sub_group_update_id}', [GLMasterController::class, 'get_account_sub_group_edit'])->name('get_account_sub_group_edit'); 
 
Route::post('gl_master_store', [GLMasterController::class, 'save'])->name('gl_master_store');
Route::get('gl_master_list_ajax', [GLMasterController::class, 'gl_master_list_ajax'])->name('gl_master_list_ajax');
Route::get('account_sub_group_code_gl/{id}', [GLMasterController::class, 'code'])->name('account_sub_group_code_gl');
Route::get('gl_master_view/{id}', [GLMasterController::class, 'view'])->name('gl_master_view');
Route::get('account_get_customer_gl/{cust_id}', [GLMasterController::class, 'account_get_customer_gl'])->name('account_get_customer_gl');
Route::get('account_get_supplier_gl/{sup_id}', [GLMasterController::class, 'account_get_supplier_gl'])->name('account_get_supplier_gl');
Route::get('account_get_material_type_gl/{mat_type}', [GLMasterController::class, 'account_get_material_type_gl'])->name('account_get_material_type_gl');
Route::get('account_get_salesman_gl/{saleman_id}', [GLMasterController::class, 'account_get_salesman_gl'])->name('account_get_salesman_gl');
Route::get('account_get_expense_type_gl/{exp_type}', [GLMasterController::class, 'account_get_expense_type_gl'])->name('account_get_expense_type_gl');
Route::get('account_get_bank_gl/{bank_id}', [GLMasterController::class, 'account_get_bank_gl'])->name('account_get_bank_gl');
 
// Cost Center

 Route::get('/cost_center', [CostCenterController::class, 'add'])->name('cost_center');
 Route::get('/cost_center_list_ajax', [CostCenterController::class, 'cost_center_list_ajax'])->name('cost_center_list_ajax');
 Route::get('/cost_center_list', [CostCenterController::class, 'list'])->name('cost_center_list');
 Route::post('/cost_center_store',[CostCenterController::class,'save'])->name('cost_center_store');
 Route::get('/cost_center/{id}', [CostCenterController::class,'edit'])->name('cost_center_edit');
 
// Account Group
Route::get('account_group_list', [AccountGroupController::class, 'list'])->name('account_group_list');
Route::get('account_group_list_ajax',[AccountGroupController::class,'ajax_list'])->name('account_group_list_ajax'); 
Route::get('account_group', [AccountGroupController::class, 'add'])->name('account_group');
Route::get('account_group/{id}', [AccountGroupController::class, 'edit'])->name('account_group_edit');
Route::post('account_group_store', [AccountGroupController::class, 'store'])->name('account_group_store');


// Account Sub Group
Route::get('account_sub_group_list', [AccountSubGroupController::class, 'list'])->name('account_sub_group_list');
Route::get('account_sub_group_list_ajax',[AccountSubGroupController::class,'ajax_list'])->name('account_sub_group_list_ajax'); 
Route::get('account_sub_group', [AccountSubGroupController::class, 'add'])->name('account_sub_group');
Route::get('account_sub_group/{id}', [AccountSubGroupController::class, 'edit'])->name('account_sub_group_edit');
Route::post('account_sub_group_store', [AccountSubGroupController::class, 'store'])->name('account_sub_group_store');
Route::get('account_sub_group_code/{id}', [AccountSubGroupController::class, 'code'])->name('account_sub_group_code');
Route::get('account_sub_group_type/{id}/{j}', [AccountSubGroupController::class, 'get_type'])->name('account_sub_group_type');

 
// Budget Allocation 
Route::get('budget_allocation_list', [BudgetAllocationController::class, 'list'])->name('budget_allocation_list');
Route::get('budget_allocation', [BudgetAllocationController::class, 'add'])->name('budget_allocation');
Route::post('budget_allocation_store', [BudgetAllocationController::class, 'save'])->name('budget_allocation_store');
Route::get('/budget_allocation_list_ajax', [BudgetAllocationController::class, 'budget_allocation_list_ajax'])->name('budget_allocation_list_ajax');  
Route::get('budget_allocation/{id}', [BudgetAllocationController::class, 'edit'])->name('budget_allocation_edit'); 
Route::get('budget_allocation_view/{id}', [BudgetAllocationController::class, 'view'])->name('budget_allocation_view');
Route::get('check_data_budget_allocation/{budget_year}/{cost_center}', [BudgetAllocationController::class, 'check_data'])->name('check_data_budget_allocation');  

// Account Type
Route::get('account_type_list', [AccountTypeController::class, 'list'])->name('account_type_list');
Route::get('account_type_list_ajax',[AccountTypeController::class,'ajax_list'])->name('account_type_list_ajax'); 
Route::get('account_type', [AccountTypeController::class, 'add'])->name('account_type');
Route::get('account_type/{id}', [AccountTypeController::class, 'edit'])->name('account_type_edit');
Route::post('account_type_store', [AccountTypeController::class, 'store'])->name('account_type_store');

// Account Balance 
Route::get('opening_balance_list', [OpeningBalanceController::class, 'list'])->name('opening_balance_list');
Route::get('opening_balance', [OpeningBalanceController::class, 'add'])->name('opening_balance');
Route::post('opening_balance_store', [OpeningBalanceController::class, 'store'])->name('opening_balance_store');
Route::get('opening_balance_list_ajax', [OpeningBalanceController::class, 'ajax_list'])->name('opening_balance_list_ajax');
Route::get('opening_balance/{id}', [OpeningBalanceController::class, 'edit'])->name('opening_balance_edit');
 
//Account->Financial Year
Route::get('/financial_year_ajax', [FinancialYearController::class, 'list_ajax'])->name('financial_year_ajax');
Route::get('/financial_year_list', [FinancialYearController::class, 'list'])->name('financial_year_list');
Route::get('/financial_year', [FinancialYearController::class, 'add'])->name('financial_year');
Route::get('/financial_year/{id}', [FinancialYearController::class, 'edit'])->name('financial_year_edit');
Route::post('/financial_year_store', [FinancialYearController::class, 'save'])->name('financial_year_store');

// Outlet Credit Note 

Route::get('outlet_credit_note_list', [OutletCreditNoteController::class, 'list'])->name('outlet_credit_note_list');
Route::get('outlet_credit_note_list_ajax',[OutletCreditNoteController::class,'ajax_list'])->name('outlet_credit_note_list_ajax'); 
Route::get('outlet_credit_note', [OutletCreditNoteController::class, 'add'])->name('outlet_credit_note');
Route::get('outlet_credit_note/{id}', [OutletCreditNoteController::class, 'edit'])->name('outlet_credit_note_edit');
Route::post('outlet_credit_note_store', [OutletCreditNoteController::class, 'store'])->name('outlet_credit_note_store');

Route::get('outlet_credit_note_order_no/{get_ord}/{dist}', [OutletCreditNoteController::class, 'order_number'])->name('outlet_credit_note_order_no');
Route::get('outlet_credit_note_details/{dis}/{order_no}', [OutletCreditNoteController::class, 'details'])->name('outlet_credit_note_details');

Route::get('/outlet_credit_note_view/{id}', [OutletCreditNoteController::class, 'view'])->name('outlet_credit_note_view');   
Route::get('/outlet_credit_note_export/{id}', [OutletCreditNoteController::class, 'export'])->name('outlet_credit_note_export');   
Route::get('/outlet_credit_note_pdf/{id}', [OutletCreditNoteController::class, 'pdf'])->name('outlet_credit_note_pdf');   

// Counter Sales Report 

Route::get('/counter_sales_report_list',[CounterSalesReportController::class,'list'])->name('counter_sales_report_list');

Route::get('/counter_sales_report_get_warehouse/{customer_id}/{warehouse_id}',[CounterSalesReportController::class,'get_warehouse'])->name('counter_sales_report_get_warehouse');

Route::get('/get_counter_sales_report/{customer_id}/{warehouse_id}/{customer}/{report_type}/{fromdate}/{todate}', [CounterSalesReportController::class, 'get_report'])->name('get_counter_sales_report');

Route::post('/company_counter_sales_report_export', [CounterSalesReportController::class, 'company_counter_sales_report_export'])->name('company_counter_sales_report_export'); 

Route::get( '/get_counter_sales_order/{report_type}/{customer}/{warehouse}/{fromdate}/{todate}', [CounterSalesReportController::class, 'get_report'])->name('get_counter_sales_order');
 
 Route::get('/get_material_report_pop/{fromdate}/{todate}/{mate_id}',[CounterSalesReportController::class,'material_popup'])->name('get_material_report_pop');
  
//Company return by value reports

Route::get('/company_return_by_value_report_list',[CompanyReturnByValueReportController::class,'list'])->name('company_return_by_value_report_list'); 

Route::get('/company_report_return_by_value_get_customer/{customer_type}/{distributer_id}',[CompanySalesByValueReportController::class,'get_customer'])->name('company_report_return_by_value_get_customer');  
Route::get('/company_report_return_by_value_get_distributer_customer/{id}',[CompanySalesByValueReportController::class,'get_distributer'])->name('company_report_return_by_value_get_distributer_customer');  
Route::get('/company_report_return_by_value_get_all_customer ',[CompanySalesByValueReportController::class,'get_all_customer'])->name('company_report_return_by_value_get_all_customer');   
Route::get('/company_report_return_by_value_get_all_customers/{id}',[CompanyReturnByValueReportController::class,'get_all_customers'])->name('company_report_return_by_value_get_all_customers'); 
Route::get('/company_report_return_by_value_get_warehouse/{id}',[CompanySalesByValueReportController::class,'get_warehouse'])->name('company_report_return_by_value_get_warehouse');   
Route::get('/get_company_report/{all_order_type}/{all_customer}/{all_warehouse}/{fromdate}/{todate}', [CompanyReturnByValueReportController::class, 'get_report'])->name('get_company_report');  
 
Route::get('/get_company_report_list_returnByValue_pop/{fromdate}/{todate}/{material_id}/{customer}', [CompanyReturnByValueReportController::class, 'get_key_account_popup'])->name('get_company_report_list_returnByValue_pop'); 

Route::get('/get_company_report_list_returnByValue_distributor_warehouse_pop/{fromdate}/{todate}/{material_id}/{customer}', [CompanyReturnByValueReportController::class, 'get_distributor_ware_popup'])->name('get_company_report_list_returnByValue_distributor_warehouse_pop'); 

Route::get('/get_company_report_list_returnByValue_distributor_customer_pop/{fromdate}/{todate}/{material_id}/{customer}', [CompanyReturnByValueReportController::class, 'get_distributor_popup'])->name('get_company_report_list_returnByValue_distributor_customer_pop'); 

Route::get('/get_company_report_list_returnByValue_all_ordertype_pop/{fromdate}/{todate}/{material_id}/{customer}', [CompanyReturnByValueReportController::class, 'get_all_order_type_popup'])->name('get_company_report_list_returnByValue_all_ordertype_pop'); 

Route::get('/get_returnByValue_key_account_material_quantity_modal_pop/{fromdate}/{todate}/{customer}', [CompanyReturnByValueReportController::class, 'key_account_customer_total_pop_up'])->name('get_returnByValue_key_account_material_quantity_modal_pop');  

Route::get('/get_returnByValue_distributor_cust_material_quantity_modal_pop/{fromdate}/{todate}/{customer}', [CompanyReturnByValueReportController::class, 'distributor_customer_total_pop_up'])->name('get_returnByValue_distributor_cust_material_quantity_modal_pop');  

Route::get('/get_returnByValue_distributor_ware_material_quantity_modal_pop/{fromdate}/{todate}/{customer}', [CompanyReturnByValueReportController::class, 'distributor_warehouse_total_pop_up'])->name('get_returnByValue_distributor_ware_material_quantity_modal_pop');  

Route::get('/get_returnByValue_selcted_all_order_type_quantity_modal_quantity_modal_pop/{fromdate}/{todate}/{customer}', [CompanyReturnByValueReportController::class, 'select_all_order_type_total_pop_up'])->name('get_returnByValue_selcted_all_order_type_quantity_modal_quantity_modal_pop');   


Route::post('/get_company_return_by_value_report_export', [CompanyReturnByValueReportController::class, 'export'])->name('get_company_return_by_value_report_export');      
  

//Company return by volume reports
Route::get('/company_return_by_volume_report_list',[CompanyReturnByVolumeReportController::class,'list'])->name('company_return_by_volume_report_list'); 
  
Route::post('/get_company_return_by_volume_report_export', [CompanyReturnByVolumeReportController::class, 'export'])->name('get_company_return_by_volume_report_export');   
  
 Route::get('/company_report_sales_by_volume_get_customer1/{customer_type}/{distributer_id}',[CompanyReturnByVolumeReportController::class,'get_customer'])->name('company_report_sales_by_volume_get_customer1');  
  Route::get('/company_report_sales_by_volume_get_distributer_customer1/{id}',[CompanyReturnByVolumeReportController::class,'get_distributer'])->name('company_report_sales_by_volume_get_distributer_customer1');  
  Route::get('/company_report_sales_by_volume_get_all_customer1/{customer_type}',[CompanyReturnByVolumeReportController::class,'get_all_customer'])->name('company_report_sales_by_volume_get_all_customer1');   
  Route::get('/company_report_sales_by_volume_get_warehouse1/{id}',[CompanyReturnByVolumeReportController::class,'get_warehouse'])->name('company_report_sales_by_volume_get_warehouse1'); 
  
Route::get('/get_company_report_sales_by_volume_report1/{order_type}/{customer}/{warehouse}/{fromdate}/{todate}', [CompanyReturnByVolumeReportController::class, 'get_report'])->name('get_company_report_sales_by_volume_report1');   
   
Route::get('/get_company_customre_report_pop1/{fromdate}/{todate}/{material_id}/{customer}/{flag}', [CompanyReturnByVolumeReportController::class, 'get_report_pop'])->name('get_company_customre_report_pop1'); 

Route::get('/get_material_total_quantity_company_report_pop1/{fromdate}/{todate}/{customer}/{flag}', [CompanyReturnByVolumeReportController::class, 'get_material_quantity_company_report_pop'])->name('get_material_total_quantity_company_report_pop1');       
 
//Company sales by value reports

Route::get('/company_report_list_sales_by_value',[CompanySalesByValueReportController::class,'list'])->name('company_report_list_sales_by_value'); 

Route::get('/company_report_sales_by_value_get_customer/{customer_type}/{distributer_id}',[CompanySalesByValueReportController::class,'get_customer'])->name('company_report_sales_by_value_get_customer');  
Route::get('/company_report_sales_by_value_get_distributer_customer/{id}',[CompanySalesByValueReportController::class,'get_distributer'])->name('company_report_sales_by_value_get_distributer_customer');  
Route::get('/company_report_sales_by_value_get_all_customer',[CompanySalesByValueReportController::class,'get_all_customer'])->name('company_report_sales_by_value_get_all_customer');   
Route::get('/company_report_sales_by_value_get_warehouse/{id}',[CompanySalesByValueReportController::class,'get_warehouse'])->name('company_report_sales_by_value_get_warehouse');  
Route::get('/get_company_report_sales_by_value_report/{order_type}/{customer}/{warehouse}/{fromdate}/{todate}', [CompanySalesByValueReportController::class, 'get_report'])->name('get_company_report_sales_by_value_report'); 
    
Route::post('/get_company_report_list_sales_by_value_export', [CompanySalesByValueReportController::class, 'export'])->name('get_company_report_list_sales_by_value_export');       
  
Route::get('/get_company_report_list_salesByValue_pop/{fromdate}/{todate}/{material_id}/{customer}', [CompanySalesByValueReportController::class, 'get_key_account_popup'])->name('get_company_report_list_salesByValue_pop'); 

Route::get('/get_company_report_list_salesByValue_distributor_customer_pop/{fromdate}/{todate}/{material_id}/{customer}', [CompanySalesByValueReportController::class, 'get_distributor_popup'])->name('get_company_report_list_salesByValue_distributor_customer_pop'); 

Route::get('/get_company_report_list_salesByValue_distributor_warehouse_pop/{fromdate}/{todate}/{material_id}/{customer}', [CompanySalesByValueReportController::class, 'get_distributor_ware_popup'])->name('get_company_report_list_salesByValue_distributor_warehouse_pop'); 

Route::get('/get_company_report_list_salesByValue_all_ordertype_pop/{fromdate}/{todate}/{material_id}/{customer}', [CompanySalesByValueReportController::class, 'get_all_order_type_popup'])->name('get_company_report_list_salesByValue_all_ordertype_pop'); 

Route::get('/get_company_report_list_salesByValue_distributor_ware_material_quantity_modal_pop/{fromdate}/{todate}/{customer}', [CompanySalesByValueReportController::class, 'distributor_warehouse_total_pop_up'])->name('get_company_report_list_salesByValue_distributor_ware_material_quantity_modal_pop');  

Route::get('/get_company_report_list_salesByValue_distributor_cust_material_quantity_modal_pop/{fromdate}/{todate}/{customer}', [CompanySalesByValueReportController::class, 'distributor_customer_total_pop_up'])->name('get_company_report_list_salesByValue_distributor_cust_material_quantity_modal_pop');  

Route::get('/get_company_report_list_salesByValue_key_account_material_quantity_modal_pop/{fromdate}/{todate}/{customer}', [CompanySalesByValueReportController::class, 'key_account_customer_total_pop_up'])->name('get_company_report_list_salesByValue_key_account_material_quantity_modal_pop');  
Route::get('/get_company_report_list_salesByValue_selcted_all_order_type_quantity_modal_quantity_modal_pop/{fromdate}/{todate}/{customer}', [CompanySalesByValueReportController::class, 'select_all_order_type_total_pop_up'])->name('get_company_report_list_salesByValue_selcted_all_order_type_quantity_modal_quantity_modal_pop');  

//Company sales by volume reports

Route::get('/company_report_list_sales_by_volume',[CompanySalesByVolumeReportController::class,'list'])->name('company_report_list_sales_by_volume');    
 Route::get('/company_report_sales_by_volume_get_customer/{customer_type}',[CompanySalesByVolumeReportController::class,'get_customer'])->name('company_report_sales_by_volume_get_customer');  
  Route::get('/company_report_sales_by_volume_get_distributer_customer/{id}',[CompanySalesByVolumeReportController::class,'get_distributer'])->name('company_report_sales_by_volume_get_distributer_customer');  
  Route::get('/company_report_sales_by_volume_get_all_customer',[CompanySalesByVolumeReportController::class,'get_all_customer'])->name('company_report_sales_by_volume_get_all_customer');   
  Route::get('/company_report_sales_by_volume_get_warehouse/{id}',[CompanySalesByVolumeReportController::class,'get_warehouse'])->name('company_report_sales_by_volume_get_warehouse');   
 
Route::get('/get_company_report_sales_by_volume_report/{order_type}/{customer}/{warehouse}/{fromdate}/{todate}', [CompanySalesByVolumeReportController::class, 'get_report'])->name('get_company_report_sales_by_volume_report');   
   
Route::get('/get_company_customre_report_pop/{fromdate}/{todate}/{material_id}/{customer}/{flag}', [CompanySalesByVolumeReportController::class, 'get_report_pop'])->name('get_company_customre_report_pop'); 

Route::get('/get_material_total_quantity_company_report_pop/{fromdate}/{todate}/{customer}/{flag}', [CompanySalesByVolumeReportController::class, 'get_material_quantity_company_report_pop'])->name('get_material_total_quantity_company_report_pop');       
    
Route::post('/get_company_report_list_sales_by_volume_export', [CompanySalesByVolumeReportController::class, 'export'])->name('get_company_report_list_sales_by_volume_export');        
        
// Stock Request Report List
Route::get('/stock_request_report_list',[StockRequestReportController::class,'list'])->name('stock_request_report_list'); 

Route::post('/stock_request_report_export', [StockRequestReportController::class, 'export'])->name('stock_request_report_export');

Route::get('/get_stock_request_report/{all_route}/{report_type}/{fromdate}/{todate}', [StockRequestReportController::class, 'get_report'])->name('get_stock_request_report'); 

// Outlet Expense Report List
Route::get('/outlet_expenses_list_report',[OutletExpensesReportController::class,'list'])->name('outlet_expenses_list_report'); 
Route::get('/get_return_expenses_report/{expense_type}/{fromdate}/{todate}',[OutletExpensesReportController::class,'get_return_expenses_report'])->name('get_return_expenses_report'); 
Route::post('/outlet_expenses_report_export',[OutletExpensesReportController::class,'outlet_expenses_report_export'])->name('outlet_expenses_report_export'); 

// Admin Expenses Report List  
Route::get('/admin_expenses_list_report',[AdminExpensesReportController::class,'list'])->name('admin_expenses_list_report'); 
Route::get('/get_admin_expenses_report/{expense_type}/{fromdate}/{todate}',[AdminExpensesReportController::class,'get_report'])->name('get_admin_expenses_report'); 
Route::post('/admin_expenses_report_export',[AdminExpensesReportController::class,'export'])->name('admin_expenses_report_export'); 

//Expenses report by salesman
Route::get('/expense_by_salesman_list_report', [ExpenseBySalesmanController::class, 'list'])->name('expense_by_salesman_list_report');
Route::get('/get_warehousebase_salesman/{id}', [ExpenseBySalesmanController::class, 'get_salesman_data_by_warehouse'])->name('get_warehousebase_salesman');
Route::get('/get_expenses_by_salesman_report/{warehouse}/{salesman}/{fromdate}/{todate}', [ExpenseBySalesmanController::class, 'get_expenses_by_salesman_report'])->name('get_expenses_by_salesman_report');

Route::post('/expense_by_salesman_list_report_export', [ExpenseBySalesmanController::class, 'expense_by_salesman_list_report_export'])->name('expense_by_salesman_list_report_export');

//Expenses report by Route
Route::get('/expense_by_route_list_report', [ExpenseByRouteController::class, 'list'])->name('expense_by_route_list_report');
Route::get('/get_warehousebase_route/{id}', [ExpenseByRouteController::class, 'get_route_data_by_warehouse'])->name('get_warehousebase_route'); 
Route::get('/get_expenses_by_route_report/{warehouse}/{route}/{fromdate}/{todate}', [ExpenseByRouteController::class, 'get_expenses_by_route_report'])->name('get_expenses_by_route_report');  
Route::post('/expense_by_route_list_report_export', [ExpenseByRouteController::class, 'expense_by_route_list_report_export'])->name('expense_by_route_list_report_export');

// Admin Expenses Report List  
Route::get('/monthly_expense_summary_list_report',[MonthlyExpenseReportController::class,'list'])->name('monthly_expense_summary_list_report'); 
Route::get('/get_monthly_expense_report/{expense_type}/{fromdate}/{todate}',[MonthlyExpenseReportController::class,'get_report'])->name('get_monthly_expense_report'); 
Route::get('/get_monthly_expense_year_report/{year}',[MonthlyExpenseReportController::class,'get_monthly_expense_year_report'])->name('get_monthly_expense_year_report'); 
Route::post('/monthly_expense_report_export',[MonthlyExpenseReportController::class,'export'])->name('monthly_expense_report_export'); 
 
//Sales By Value in Route transaction
Route::get('/sales_by_values_report_list',[SalesByValueReportController::class,'list'])->name('sales_by_values_report_list'); 
Route::get('/get_sales_by_values_subregion/{region}',[SalesByValueReportController::class,'get_subregion'])->name('get_sales_by_values_subregion'); 
Route::get('/get_sales_by_values_region/{id}',[SalesByValueReportController::class,'get_region'])->name('get_sales_by_values_region'); 
//Route::get('/get_sales_by_values_distributor/{sub_region}',[SalesByValueReportController::class,'get_distributor'])->name('get_sales_by_values_distributor'); 
Route::get('/get_sales_by_values_route/{customer}/{sales_type}',[SalesByValueReportController::class,'get_route'])->name('get_sales_by_values_route'); 
Route::get('/get_sales_by_values_warehouse/{sub_region}/{sales_type}',[SalesByValueReportController::class,'get_warehouse'])->name('get_sales_by_values_warehouse'); 
Route::get('/get_sales_by_values_customer/{route}/{sales_type}/{customeradd}',[SalesByValueReportController::class,'get_customer'])->name('get_sales_by_values_customer'); 
Route::get('/get_all_customer_sales_by_values',[SalesByValueReportController::class,'get_all_customer'])->name('get_all_customer_sales_by_values'); 
Route::post('/get_values_report_list/{fromdate}/{todate}/{region}/{sub_region}/{route}/{warehouse}/{sales_type}',[SalesByValueReportController::class,'get_report_list'])->name('get_values_report_list'); 
Route::post('/get_sales_by_value_report_pop/{fromdate}/{todate}/{sales_type}/{material_id}/{route}',[SalesByValueReportController::class,'get_sales_by_value_report_pop'])->name('get_sales_by_value_report_pop'); 
Route::post('/get_total_report_pop/{fromdate}/{todate}/{sales_type}/{material_id}/{route}',[SalesByValueReportController::class,'get_total_report_pop'])->name('get_total_report_pop');  
Route::post('/route_transaction_sales_by_value_report_export',[SalesByValueReportController::class,'route_transaction_sales_by_value_report_export'])->name('route_transaction_sales_by_value_report_export'); 

// FOR BRAND PERFORMANCE REPORT

Route::get('/brand_performance_report_list',[BrandPerformanceReportController::class,'list'])->name('brand_performance_report_list'); 
Route::get('/get_d/{all_brand}/{year}/{month}', [BrandPerformanceReportController::class, 'abc'])->name('get_d');
Route::get('/brand_performance_report_list/{all_brand}/{year}/{month}/{brandAll}', [BrandPerformanceReportController::class, 'reloaded_data'])->name('brand_performance_report_list');    
Route::post('/brand_performance_export', [BrandPerformanceReportController::class, 'brand_performance_export'])->name('brand_performance_export');    
   
//Route Return Sales By Value in Route transaction
Route::get('/route_return_sales_by_value_report_list',[RouteReturnSalesByValueReportController::class,'list'])->name('route_return_sales_by_value_report_list'); 
  Route::get('/get_route_return_sales_by_values_subregion/{region}',[RouteReturnSalesByValueReportController::class,'get_subregion'])->name('get_route_return_sales_by_values_subregion'); 
Route::get('/get_route_return_sales_by_values_region/{id}',[RouteReturnSalesByValueReportController::class,'get_region'])->name('get_route_return_sales_by_values_region'); 
//Route::get('/get_route_return_sales_by_values_distributor/{sub_region}',[RouteReturnSalesByValueReportController::class,'get_distributor'])->name('get_route_return_sales_by_values_distributor'); 
Route::get('/get_route_return_sales_by_values_route/{customer}/{sales_type}',[RouteReturnSalesByValueReportController::class,'get_route'])->name('get_route_return_sales_by_values_route'); 
Route::get('/get_route_return_sales_by_values_warehouse/{sub_region}/{sales_type}',[RouteReturnSalesByValueReportController::class,'get_warehouse'])->name('get_route_return_sales_by_values_warehouse'); 
Route::get('/get_route_return_sales_by_values_customer/{route}/{sales_type}/{customeradd}',[RouteReturnSalesByValueReportController::class,'get_customer'])->name('get_route_return_sales_by_values_customer'); 
Route::get('/get_all_customer_sales_by_values',[RouteReturnSalesByValueReportController::class,'get_all_customer'])->name('get_all_customer_sales_by_values');  
Route::post('/get_route_return_values_report_list/{fromdate}/{todate}/{region}/{sub_region}/{route}/{warehouse}/{sales_type}',[RouteReturnSalesByValueReportController::class,'get_route_return_values_report_list'])->name('get_route_return_values_report_list'); 
Route::post('/get_route_return_sales_by_value_report_pop/{fromdate}/{todate}/{sales_type}/{material_id}/{route}',[RouteReturnSalesByValueReportController::class,'get_route_return_sales_by_value_report_pop'])->name('get_route_return_sales_by_value_report_pop');      
Route::post('/get_route_return_total_report_pop/{fromdate}/{todate}/{sales_type}/{material_id}/{route}',[RouteReturnSalesByValueReportController::class,'get_route_return_total_report_pop'])->name('get_route_return_total_report_pop'); 
Route::post('/route_transaction_return_sales_by_value_report_export',[RouteReturnSalesByValueReportController::class,'route_transaction_return_sales_by_value_report_export'])->name('route_transaction_return_sales_by_value_report_export'); 

//material category company porformance MaterialCategoryCompanyReportController

Route::get('/material_category_company_report_list',[MaterialCategoryCompanyReportController::class,'list'])->name('material_category_company_report_list'); 

//Route::get('/get_material_category_company_report/{all_material_category}/{year}/{month}',[MaterialCategoryCompanyReportController::class,'get_material_category_company_report'])->name('get_material_category_company_report'); 
  
Route::get('/get_material_category/{all_material_category}/{year}/{month}',[MaterialCategoryCompanyReportController::class, 'material_performance'])->name('get_material_category'); 
 
 Route::get('/material_category_company_report_list/{all_material_category}/{year}/{month}/{material_categoryAll}', [MaterialCategoryCompanyReportController::class, 'get_data_details'])->name('material_category_company_report_list');  
 
 Route::post('/material_category_company_report_export', [MaterialCategoryCompanyReportController::class, 'material_category_company_report_export'])->name('material_category_company_report_export');  
  
//material category Route porformance MaterialCategoryRouteReportController

Route::get('/material_category_route_report_list',[MaterialCategoryRouteReportController::class,'list'])->name('material_category_route_report_list');  
Route::get('/get_material_category9/{all_material_category}/{year}/{month}',[MaterialCategoryRouteReportController::class, 'material_performance9'])->name('get_material_category9');  
 Route::get('/material_category_route_report_list/{all_material_category}/{year}/{month}/{material_categoryAll}', [MaterialCategoryRouteReportController::class, 'get_data_details9'])->name('material_category_route_report_list');   
 Route::post('/material_category_route_report_export', [MaterialCategoryRouteReportController::class, 'material_category_route_report_export'])->name('material_category_route_report_export'); 
 
 // Region porformance Route  

Route::get('/region_performance_route_report_list',[RegionPerformanceRouteReportController::class,'list'])->name('region_performance_route_report_list');  
Route::get('/get_region9/{all_region}/{year}/{month}',[RegionPerformanceRouteReportController::class, 'material_performance9'])->name('get_region9');  
 Route::get('/region_performance_route_report_list/{all_region}/{year}/{month}/{regionAll}', [RegionPerformanceRouteReportController::class, 'get_data_details9'])->name('region_performance_route_report_list');
 Route::post('/route_region_performance_export', [RegionPerformanceRouteReportController::class, 'route_region_performance_export'])->name('route_region_performance_export');

 //  customer segment porformance Route  

Route::get('/customer_segment_performance_route_report_list',[CustomerSegmentPerformanceRouteReportController::class,'list'])->name('customer_segment_performance_route_report_list');  
Route::get('/get_customer_segment9/{all_customer_segment}/{year}/{month}',[CustomerSegmentPerformanceRouteReportController::class, 'material_performance9'])->name('get_customer_segment9');  
  Route::get('/customer_segment_performance_route_report_list/{all_customer_segment}/{year}/{month}/{customer_segmentAll}', [CustomerSegmentPerformanceRouteReportController::class, 'get_data_details9'])->name('customer_segment_performance_route_report_list');    
 Route::post('/customer_segment_performance_export', [CustomerSegmentPerformanceRouteReportController::class, 'customer_segment_performance_export'])->name('customer_segment_performance_export'); 
 
 //  Salesman porformance Route  

Route::get('/salesman_performance_route_report_list',[SalesmanPerformanceRouteReportController::class,'list'])->name('salesman_performance_route_report_list');  
Route::get('/get_salesman9/{all_salesman_id}/{year}/{month}',[SalesmanPerformanceRouteReportController::class, 'material_performance9'])->name('get_salesman9');  
  Route::get('/salesman_performance_route_report_list/{all_salesman_id}/{year}/{month}/{salesman_idAll}', [SalesmanPerformanceRouteReportController::class, 'get_data_details9'])->name('salesman_performance_route_report_list');       
 //Route::post('/material_category_company_report_export9', [SalesmanPerformanceRouteReportController::class, 'material_category_company_report_export9'])->name('material_category_company_report_export9'); 
 Route::post('/salesman_performance_route_report_export', [SalesmanPerformanceRouteReportController::class, 'export'])->name('salesman_performance_route_report_export'); 
 
  // FOR REGION PERFORMANCE REPORT

Route::get('/region_performance_report_list',[RegionPerformanceReportController::class,'list'])->name('region_performance_report_list'); 
Route::get('/get_region/{region}/{year}/{month}', [RegionPerformanceReportController::class, 'get_region'])->name('get_region');
Route::get('/region_performance_report_list/{region}/{year}/{month}/{regionAll}', [RegionPerformanceReportController::class, 'chart'])->name('chart');
Route::post('/region_performance_export', [RegionPerformanceReportController::class, 'region_performance_export'])->name('region_performance_export');
 
  // FOR ROUTE TRANSACTION BRAND PERFORMANCE REPORT

Route::get('/route_brand_performance_report_list',[RouteBrandPerformanceReportController::class,'list'])->name('route_brand_performance_report_list'); 
Route::get('/route_get_d/{all_brand}/{year}/{month}', [RouteBrandPerformanceReportController::class, 'abc'])->name('route_get_d');
Route::get('/route_brand_performance_report_list/{all_brand}/{year}/{month}/{brandAll}', [RouteBrandPerformanceReportController::class, 'reloaded_data'])->name('route_brand_performance_report_list');     
Route::post('/route_brand_performance_export', [RouteBrandPerformanceReportController::class, 'route_brand_performance_export'])->name('route_brand_performance_export');     

// FOR SUB REGION PERFORMANCE REPORT

Route::get('/sub_region_performance_report_list',[SubRegionPerformanceReportController::class,'list'])->name('sub_region_performance_report_list'); 
Route::get('/get_subregion_of_subregion_performance_report_list/{all_region}', [SubRegionPerformanceReportController::class, 'get_subregion'])->name('get_subregion_of_subregion_performance_report_list'); 
Route::get('/sub_region_performance_report_list/{year}/{month}/{all_region}/{all_subregion}/{regionAll}/{subregionAll}',[SubRegionPerformanceReportController::class,'reload_list'])->name('sub_region_performance_report_reload_list'); 
Route::get('/get_sub_region_performance_report_list/{year}/{month}/{all_region}/{all_subregion}', [SubRegionPerformanceReportController::class, 'get_subregion_list'])->name('get_sub_region_performance_report_list');
Route::post('/subregion_performance_export', [SubRegionPerformanceReportController::class, 'subregion_performance_export'])->name('subregion_performance_export');
 
// Route::get('/get_region/{region}/{year}/{month}', [RegionPerformanceReportController::class, 'get_region'])->name('get_region');
// Route::get('/region_performance_report_list/{region}/{year}/{month}/{regionAll}', [RegionPerformanceReportController::class, 'chart'])->name('chart');
 

//FOR ROUTE TRANSACTION SUBREGION PERFORMANCE REPORT
Route::get('/route_subregion_performance_report_list',[RouteSubRegionPerformanceReportController::class,'list'])->name('route_subregion_performance_report_list');  
Route::get('/get_subregions/{all_region}',[RouteSubRegionPerformanceReportController::class,'get_subregions'])->name('get_subregions');  
Route::get('/route_subregion_performance_report_list/{year}/{month}/{all_region}/{all_subregion}/{regionAll}/{subregionAll}',[RouteSubRegionPerformanceReportController::class,'reloaded_data'])->name('route_subregion_performance_report_list'); 
Route::get('/route_sub_region_performance_report_list/{year}/{month}/{all_region}/{all_subregion}',[RouteSubRegionPerformanceReportController::class,'abc'])->name('route_sub_region_performance_report_list');  
Route::post('/route_subregion_performance_export', [RouteSubRegionPerformanceReportController::class, 'route_subregion_performance_export'])->name('route_subregion_performance_export'); 

//FOR ROUTE PERFORMANCE REPORT
Route::get('/route_performance_report_list',[RoutePerformanceReportController::class,'list'])->name('route_performance_report_list');  
Route::get('/route_get_data/{all_route}/{year}/{month}',[RoutePerformanceReportController::class,'route_table'])->name('route_get_data'); 
Route::get('/route_performance_report_list/{all_route}/{year}/{month}/{routeAll}',[RoutePerformanceReportController::class,'reloaded_data'])->name('route_performance_report_list'); 
Route::post('/route_performance_report_export', [RoutePerformanceReportController::class, 'route_performance_report_export'])->name('route_performance_report_export'); 

//FOR ROUTE MATERIAL PERFORMANCE
Route::get('/route_material_performance_report',[MaterialPerformanceReportController::class,'list'])->name('route_material_performance_report'); 
Route::get('/material_performance/{all_brand}',[MaterialPerformanceReportController::class,'get_material'])->name('material_performance'); 
Route::get('/route_material_performance_list/{year}/{month}/{brand}/{material}',[MaterialPerformanceReportController::class,'route_material_list'])->name('route_material_performance_list');   
Route::get('/route_material_performance_report/{year}/{month}/{brand}/{material_id}/{brandAll}/{materialAll}',[MaterialPerformanceReportController::class,'get_graph_data'])->name('route_material_performance_report');      
Route::post('/route_material_performance_export',[MaterialPerformanceReportController::class,'route_material_performance_export'])->name('route_material_performance_export');      
 
//Asset Location 
Route::get('/asset_location_list',[AssetLocationController::class, 'list'])->name('asset_location_list');
Route::post('/location_save',[AssetLocationController::class, 'save'])->name('location_save');
Route::get('/asset_location',[AssetLocationController::class, 'add'])->name('asset_location');
Route::get('/asset_location/{id}', [AssetLocationController::class, 'edit'])->name('asset_location/{id}');
Route::get('/location_ajax_list',[AssetLocationController::class, 'location_ajax_list'])->name('location_ajax_list');
//Route::get('/location_delete/{id}',[AssetLocationController::class, 'del'])->name('location_delete');
 
//Sites  
Route::get('/sites_list',[SitesController::class, 'list'])->name('sites_list');
Route::get('/sites',[SitesController::class, 'add'])->name('sites');
Route::get('/sites/{id}',[SitesController::class, 'edit'])->name('sites/{id}'); 
Route::get('/sites_view/{id}',[SitesController::class, 'view'])->name('sites_view/{id}'); 
Route::post('/save_site',[SitesController::class, 'save'])->name('save_site');
Route::get('/sites_list_ajax',[SitesController::class, 'sites_list_ajax'])->name('sites_list_ajax');
Route::get('/get_country_city/{country}/{city_select}',[SitesController::class, 'get_country_city'])->name('get_country_city');

//CATEGORY FORM
Route::get('/categories_form',[FormCategoryController::class, 'list'])->name('categories_form'); 
/* Route::get('/categories_form/{id}',[FormCategoryController::class, 'edit'])->name('categories_form');      */
Route::get('/category_ajax_list',[FormCategoryController::class, 'category_ajax_list'])->name('category_ajax_list');
Route::post('/category_save',[FormCategoryController::class, 'category_save'])->name('category_save');  
Route::get('/category_del/{id}',[FormCategoryController::class, 'del'])->name('category_del');  


//Asset Class
Route::get('/asset_class', [AssetClassController::class, 'add'])->name('asset_class');
Route::get('/asset_class/{id}', [AssetClassController::class, 'edit'])->name('asset_class/{id}');
Route::post('/asset_class_save', [AssetClassController::class, 'save'])->name('asset_class_save');
Route::get('/asset_class_list_ajax', [AssetClassController::class, 'asset_class_list_ajax'])->name('asset_class_list_ajax');
Route::get('/asset_class_list', [AssetClassController::class, 'list'])->name('asset_class_list');
//Route::get('/asset_class_view/{id}', [AssetClassController::class, 'view'])->name('asset_class_view');
//Route::get('/asset_class_module', [AssetClassController::class, 'view'])->name('asset_class_module');


// ASSETS CATEGORY 
Route::get('/asset_categories_list',[AssetsCategoryController::class, 'list'])->name('asset_categories_list'); 
Route::get('/add_asset_category',[AssetsCategoryController::class, 'add'])->name('add_asset_category'); 
Route::get('/add_asset_category/{id}',[AssetsCategoryController::class, 'edit'])->name('add_asset_category_edit'); 
Route::get('/asset_category_list_ajax',[AssetsCategoryController::class, 'asset_category_list_ajax'])->name('asset_category_list_ajax'); 
Route::get('/assets_category_view/{id}',[AssetsCategoryController::class, 'view'])->name('assets_category_view'); 
Route::get('/assets_category_del/{id}',[AssetsCategoryController::class, 'del'])->name('assets_category_del');  
Route::post('/asset_category_store', [AssetsCategoryController::class, 'save'])->name('asset_category_store');  
 
//Asset Department
Route::get('/asset_department', [AssetDepartmentController::class, 'add'])->name('asset_department');
Route::get('/asset_department/{id}', [AssetDepartmentController::class, 'edit'])->name('asset_department/{id}');
Route::post('/department_save', [AssetDepartmentController::class, 'save'])->name('department_save');
Route::get('/department_ajax_list', [AssetDepartmentController::class, 'department_ajax_list'])->name('department_ajax_list');
Route::get('/asset_department_list', [AssetDepartmentController::class, 'list'])->name('asset_department_list');

//distributor_stock_report_list stock report

Route::get('/distributor_stock_report_list',[DistributorStockReportController::class,'list'])->name('distributor_stock_report_list'); 
Route::get('/get_warehouse_stock/{all_get_distributor}',[DistributorStockReportController::class,'get_warehouse'])->name('get_warehouse_stock'); 
Route::get('/get_stock_material_type',[DistributorStockReportController::class,'get_material_type'])->name('get_stock_material_type'); 
Route::get('/get_warehouse_material_group/{all_type}',[DistributorStockReportController::class,'get_warehouse_material_group'])->name('get_warehouse_material_group'); 
Route::get('/get_warehouse_brand/{all_type}',[DistributorStockReportController::class,'get_warehouse_brand'])->name('get_warehouse_brand'); 
Route::get('/get_warehoue_material/{all_brand}/{all_group}',[DistributorStockReportController::class,'get_warehoue_material'])->name('get_warehoue_material'); 
Route::get('/all_stock_report_list/{get_distributor}/{warehoouse}/{type}/{brand}/{material}/{report_selection}',[DistributorStockReportController::class,'all_stock_report_list'])->name('all_stock_report_list'); 
Route::post('/distributor_stock_export',[DistributorStockReportController::class,'distributor_stock_export'])->name('distributor_stock_export'); 
 
// ASSETS DEPRECIATION 
Route::get('/asset_depreciation_list',[AssetDepreciatonController::class, 'list'])->name('asset_depreciation_list'); 
Route::get('/add_asset_depreciation',[AssetDepreciatonController::class, 'add'])->name('add_asset_depreciation'); 
Route::get('/add_asset_depreciation/{id}',[AssetDepreciatonController::class, 'edit'])->name('update_asset_depreciation'); 
Route::get('/asset_depreciation_list_ajax',[AssetDepreciatonController::class, 'asset_depreciation_list_ajax'])->name('asset_depreciation_list_ajax');  
Route::get('/get_category_data/{asset_class}/{selcted_cat}',[AssetDepreciatonController::class, 'get_category_data'])->name('get_category_data');  
Route::get('/assets_depreciation_del/{id}',[AssetDepreciatonController::class, 'del'])->name('assets_depreciation_del');  
Route::post('/asset_depreciation_store',[AssetDepreciatonController::class, 'save'])->name('asset_depreciation_store');  
 
//Asset Maintenance  Schedule
Route::get('/asset_maintenance_schedule', [AssetMaintenanceScheduleController::class, 'add'])->name('asset_maintenance_schedule');
Route::get('/asset_maintenance_schedule/{id}', [AssetMaintenanceScheduleController::class, 'edit'])->name('asset_maintenance_schedule/{id}');
Route::post('/maintenance_schedule_save', [AssetMaintenanceScheduleController::class, 'save'])->name('maintenance_schedule_save');
Route::get('/asset_maintenance_schedule_list_ajax', [AssetMaintenanceScheduleController::class, 'asset_maintenance_schedule_list_ajax'])->name('asset_maintenance_schedule_list_ajax');
Route::get('/asset_maintenance_schedule_list', [AssetMaintenanceScheduleController::class, 'list'])->name('asset_maintenance_schedule_list');

//Asset Maintenance  Type
Route::get('/asset_maintenance_type', [AssetMaintenanceTypeController::class, 'add'])->name('asset_maintenance_type');
Route::get('/asset_maintenance_type/{id}', [AssetMaintenanceTypeController::class, 'edit'])->name('asset_maintenance_type/{id}');
Route::post('/maintenance_type_save', [AssetMaintenanceTypeController::class, 'save'])->name('maintenance_type_save');
Route::get('/asset_maintenance_type_list_ajax', [AssetMaintenanceTypeController::class, 'asset_maintenance_type_list_ajax'])->name('asset_maintenance_type_list_ajax');
Route::get('/asset_maintenance_type_list', [AssetMaintenanceTypeController::class, 'list'])->name('asset_maintenance_type_list');
 
//Maintenance Checklist 
Route::get('/maintenance_checklist_list',[MaintenanceChecklistController::class, 'list'])->name('maintenance_checklist_list'); 
Route::post('/maintenance_checklist_store',[MaintenanceChecklistController::class, 'save'])->name('maintenance_checklist_store'); 
Route::get('/add_maintenance_checklist',[MaintenanceChecklistController::class, 'add'])->name('add_maintenance_checklist'); 
Route::get('/add_maintenance_checklist/{id}',[MaintenanceChecklistController::class, 'edit'])->name('update_maintenance_checklist'); 
Route::get('/maintenance_checklist_list_ajax',[MaintenanceChecklistController::class, 'maintenance_checklist_list_ajax'])->name('maintenance_checklist_list_ajax'); 
Route::get('/maintenance_checklist_del/{id}', [MaintenanceChecklistController::class, 'del'])->name('maintenance_checklist_del');
 
//Asset Depreciation
Route::get('/depreciation', [DepreciationController::class, 'add'])->name('depreciation');
Route::get('/depreciation/{id}', [DepreciationController::class, 'edit'])->name('depreciation/{id}');
Route::post('/depreciation_save', [DepreciationController::class, 'save'])->name('depreciation_save');
Route::get('/depreciation_ajax_list', [DepreciationController::class, 'depreciation_ajax_list'])->name('depreciation_ajax_list');
Route::get('/depreciation_list', [DepreciationController::class, 'list'])->name('depreciation_list');

//AssetBin Location
Route::get('/asset_bin_location', [AssetBinLocationController::class, 'add'])->name('asset_bin_location');
Route::get('/asset_bin_location/{id}', [AssetBinLocationController::class, 'edit'])->name('asset_bin_location/{id}');
Route::post('/bin_location_save', [AssetBinLocationController::class, 'save'])->name('bin_location_save');
Route::get('/asset_bin_type_list_ajax', [AssetBinLocationController::class, 'asset_bin_type_list_ajax'])->name('asset_bin_type_list_ajax');
Route::get('/asset_bin_location_list', [AssetBinLocationController::class, 'list'])->name('asset_bin_location_list');

//Spare Part Master 
Route::get('/spare_part_master_list', [SparePartMasterController::class, 'list'])->name('spare_part_master_list');
Route::get('/spare_part_master_list_ajax', [SparePartMasterController::class, 'spare_part_master_list_ajax'])->name('spare_part_master_list_ajax');
Route::get('/add_spare_part_master', [SparePartMasterController::class, 'add'])->name('add_spare_part_master');
Route::get('/add_spare_part_master/{id}', [SparePartMasterController::class, 'edit'])->name('edit_spare_part_master');
Route::post('/spare_part_master_store', [SparePartMasterController::class, 'save'])->name('spare_part_master_store');
Route::get('/spare_part_master_del/{id}', [SparePartMasterController::class, 'del'])->name('spare_part_master_del'); 
Route::get('/spare_part_master_view/{id}', [SparePartMasterController::class, 'view'])->name('spare_part_master_view');
Route::get('/get_bin_number/{location}/{bin_no_select}', [SparePartMasterController::class, 'get_bin_number'])->name('get_bin_number');


//warehouse stock report
Route::get('/warehouse_stock_report',[WarehouseStockReportController::class,'list'])->name('warehouse_stock_report'); 
Route::get('/get_warehouse_stock_brand/{all_type}',[WarehouseStockReportController::class,'get_brand'])->name('get_warehouse_stock_brand'); 
Route::get('/get_warehouse_stock_material_group/{all_type}',[WarehouseStockReportController::class,'get_material_group'])->name('get_warehouse_stock_material_group'); 
Route::get('/get_warehoue_material_stock/{all_brand}/{all_group}',[WarehouseStockReportController::class,'get_material'])->name('get_warehoue_material_stock'); 
Route::get('/warehouse_stock_report_list/{type}/{brand}/{material}/{report_selection}/{warehouses}',[WarehouseStockReportController::class,'stock_report_list'])->name('warehouse_stock_report_list'); 
Route::post('/warehouse_stock_report_export_url',[WarehouseStockReportController::class,'warehouse_stock_report_export'])->name('warehouse_stock_report_export_url'); 

// stock ledger report
Route::get('/get_warehouse_stock_ledger/{all_get_distributors}',[StockLedgerReportController::class,'get_warehouse'])->name('get_warehouse_stock_ledger'); 
Route::get('/get_material_type_stock_ledger',[StockLedgerReportController::class,'get_material_type'])->name('get_material_type_stock_ledger'); 
   
Route::get('/stock_ledger_report',[StockLedgerReportController::class,'list'])->name('stock_ledger_report');  
Route::get('/get_stock_ledger_brand/{all_type}',[StockLedgerReportController::class,'get_brand'])->name('get_stock_ledger_brand'); 
//Route::get('/get_warehouse_stock_material_group/{all_type}',[StockLedgerReportController::class,'get_material_group'])->name('get_warehouse_stock_material_group'); 
Route::get('/get_stock_ledger_material/{all_brand}',[StockLedgerReportController::class,'get_material'])->name('get_stock_ledger_material'); 
Route::get('/stock_ledger_reports_list/{distributor}/{warehouse}/{type}/{brand}/{material}/{fromdate}/{todate}',[StockLedgerReportController::class,'stock_ledger_report_list'])->name('stock_ledger_reports_list'); 
Route::post('/stock_ledger_report_export',[StockLedgerReportController::class,'stock_ledger_report_export'])->name('stock_ledger_report_export'); 
 
//Customer  Ledger  Report
Route::get('/customer_ledger_report_list',[CustomerLedgerReportController::class,'list'])->name('customer_ledger_report_list');  
Route::get('/get_warehouse_ledger/{all_get_distributor}',[CustomerLedgerReportController::class,'get_warehouse'])->name('get_warehouse_ledger'); 
Route::get('/get_warehoue_customer_ledgers/{all_warehouse}',[CustomerLedgerReportController::class,'get_warehoue_customer'])->name('get_warehoue_customer_ledgers'); 
//Route::get('/get_stock_ledger_brand/{all_type}',[CustomerLedgerReportController::class,'get_brand'])->name('get_stock_ledger_brand'); 
//Route::get('/get_warehouse_stock_material_group/{all_type}',[CustomerLedgerReportController::class,'get_material_group'])->name('get_warehouse_stock_material_group'); 
//Route::get('/get_stock_ledger_material/{all_brand}',[CustomerLedgerReportController::class,'get_material'])->name('get_stock_ledger_material'); 
 Route::post('/all_customer_ledger_report/{warehouse}/{fromdate}/{todate}',[CustomerLedgerReportController::class,'all_customer_ledger_report'])->name('all_customer_ledger_report'); 
//Route::post('/stock_ledger_report_export',[CustomerLedgerReportController::class,'stock_ledger_report_export'])->name('stock_ledger_report_export'); 
 
// Van Stock Report 

Route::get('/van_stock_list',[VanStockReportController::class,'list'])->name('van_stock_list');
Route::get('/get_van_stock_route/{all_distributor}',[VanStockReportController::class,'get_route'])->name('get_van_stock_route');
Route::get('/get_van_stock_brand',[VanStockReportController::class,'get_brand'])->name('get_van_stock_brand');
Route::get('/get_van_stock_material_group',[VanStockReportController::class,'get_material_group'])->name('get_van_stock_material_group');
Route::get('/get_van_stock_material/{all_brand}/{all_material_group}',[VanStockReportController::class,'get_material'])->name('get_van_stock_material');
Route::get('/get_van_stock_report/{distributor}/{route}/{brand}/{material}/{material_group}/{report_selection}',[VanStockReportController::class,'van_stock_report'])->name('get_van_stock_report');
Route::post('/get_van_stock_report_excel',[VanStockReportController::class,'van_stock_export'])->name('get_van_stock_report_excel');

// Discount Priority
Route::get('discount_priority', [DiscountPriorityController::class, 'add'])->name('discount_priority');
Route::post('discount_priority_store', [DiscountPriorityController::class, 'save'])->name('discount_priority_store');

  // Stock By Region Report
Route::get('/stock_by_region_report',[StockByRegionReportController::class,'list'])->name('stock_by_region_report');
Route::get('/get_subregion_of_stock_by_region_report/{all_region}',[StockByRegionReportController::class,'get_subregion_of_stock_by_region_report'])->name('get_subregion_of_stock_by_region_report');
Route::get('/get_material_of_stock_by_region_report',[StockByRegionReportController::class,'get_material_type'])->name('get_material_of_stock_by_region_report');
 
Route::get('/stock_by_region_data_list/{all_region}/{all_subregion}/{type}/{report_selection}',[StockByRegionReportController::class,'stock_by_region_function'])->name('stock_by_region_data_list');
Route::post('/stock_by_region_export', [StockByRegionReportController::class, 'export'])->name('stock_by_region_export');
 
 // Fast Moving Products Report 

Route::get('/fast_moving_products_list',[FastMovingProductController::class,'list'])->name('fast_moving_products_list');
Route::get('/get_fast_product_subregion/{all_region}',[FastMovingProductController::class,'get_subregion'])->name('get_fast_product_subregion');
Route::get('/get_fast_product_warehouse/{all_subregion}',[FastMovingProductController::class,'get_warehouse'])->name('get_fast_product_warehouse');
Route::get('/get_fast_moving_products_report/{region}/{subregion}/{warehouse}/{fromdate}/{todate}',[FastMovingProductController::class,'fast_moving_products_report'])->name('get_fast_moving_products_report');
Route::post('/get_fast_moving_products_excel',[FastMovingProductController::class,'fast_moving_product_export'])->name('get_fast_moving_products_excel');

//Non Moving Products
Route::get('/non_moving_products_list',[NonMovingProductController::class,'list'])->name('non_moving_products_list');
Route::get('/get_non_product_subregion/{all_region}',[NonMovingProductController::class,'get_subregion'])->name('get_non_product_subregion');
Route::get('/get_non_product_warehouse/{all_subregion}',[NonMovingProductController::class,'get_warehouse'])->name('get_non_product_warehouse');
Route::get('/get_non_moving_products_report/{region}/{subregion}/{warehouse}/{fromdate}/{todate}',[NonMovingProductController::class,'non_moving_products_report'])->name('get_non_moving_products_report');
Route::post('/get_non_moving_products_excel',[NonMovingProductController::class,'non_moving_product_export'])->name('get_non_moving_products_excel');

   
// Slow Moving Products Report
Route::get('slow_moving_products_list',[SlowMovingProductReportController::class,'list'])->name('slow_moving_products_list');
Route::get('get_slow_moving_product_sub_region/{all_region}',[SlowMovingProductReportController::class,'get_sub_region'])->name('get_slow_moving_product_sub_region');
Route::get('get_slow_moving_product_warehouse/{all_sub_region}',[SlowMovingProductReportController::class,'get_warehouse'])->name('get_slow_moving_product_warehouse');
Route::get('slow_moving_product_report_list/{region}/{subregion}/{warehouse}/{fromdate}/{todate}',[SlowMovingProductReportController::class,'report_list'])->name('slow_moving_product_report_list');
Route::post('slow_moving_product_report_export',[SlowMovingProductReportController::class,'export'])->name('slow_moving_product_report_export'); 

//Asset Employees Form 
Route::get('asset_employees_list',[AssetEmployeeController::class,'list'])->name('asset_employees_list');
Route::get('add_asset_employees',[AssetEmployeeController::class,'add'])->name('add_asset_employees');
Route::get('add_asset_employees/{id}',[AssetEmployeeController::class,'edit'])->name('edit_asset_employees');
Route::get('employees_master_list_ajax',[AssetEmployeeController::class,'employees_master_list_ajax'])->name('employees_master_list_ajax');
Route::get('get_emp_city/{id}/{for_edit}',[AssetEmployeeController::class,'get_emp_city'])->name('get_emp_city');
Route::post('emp_store',[AssetEmployeeController::class,'save'])->name('emp_store');
Route::get('asset_employees_del/{id}',[AssetEmployeeController::class,'del'])->name('asset_employees_del');
Route::get('asset_employees_view/{id}',[AssetEmployeeController::class,'view'])->name('asset_employees_view');
  
 //Asset Maintenance Status
Route::get('/asset_maintenance_status_list',[AssetMaintenanceStatusController::class, 'list'])->name('asset_maintenance_status_list');
Route::post('/maintenance_status_save',[AssetMaintenanceStatusController::class, 'save'])->name('maintenance_status_save');
Route::get('/add_maintenance_status',[AssetMaintenanceStatusController::class, 'add'])->name('add_maintenance_status');
Route::get('/add_maintenance_status/{id}', [AssetMaintenanceStatusController::class, 'edit'])->name('add_maintenance_status/{id}');
Route::get('/maintenance_status_ajax_list',[AssetMaintenanceStatusController::class, 'maintenance_status_ajax_list'])->name('maintenance_status_ajax_list');

//Asset Check Type
Route::get('/asset_check_type_list',[AssetCheckTypeController::class, 'list'])->name('asset_check_type_list');
Route::post('/check_type_save',[AssetCheckTypeController::class, 'save'])->name('check_type_save');
Route::get('/add_asset_check_type',[AssetCheckTypeController::class, 'add'])->name('add_asset_check_type');
Route::get('/add_asset_check_type/{id}', [AssetCheckTypeController::class, 'edit'])->name('add_asset_check_type/{id}');
Route::get('/check_type_ajax_list',[AssetCheckTypeController::class, 'check_type_ajax_list'])->name('check_type_ajax_list');

//Asset Inspection Type
Route::get('/pm_inspection_type_list',[InspectionTypeController::class, 'list'])->name('pm_inspection_type_list');
Route::post('/inspection_type_save',[InspectionTypeController::class, 'save'])->name('inspection_type_save');
Route::get('/add_pm_inspection_type',[InspectionTypeController::class, 'add'])->name('add_pm_inspection_type');
Route::get('/add_pm_inspection_type/{id}', [InspectionTypeController::class, 'edit'])->name('add_pm_inspection_type/{id}');
Route::get('/inspection_type_ajax_list',[InspectionTypeController::class, 'inspection_type_ajax_list'])->name('inspection_type_ajax_list');
Route::get('/pm_inspection_type_view/{id}', [InspectionTypeController::class, 'view'])->name('pm_inspection_type_view/{id}');

//PM Services
Route::get('/asset_pm_service_list',[PmServiceController::class, 'list'])->name('asset_pm_service_list'); 
Route::get('/asset_pm_list/{cat_id}',[PmServiceController::class, 'asset_pm_list'])->name('asset_pm_list'); 
Route::get('/get_dailly_inspection/{cat_id}',[PmServiceController::class, 'get_dailly_inspection'])->name('get_dailly_inspection'); 
Route::get('/pm_service_list_ajax',[PmServiceController::class, 'pm_service_list_ajax'])->name('pm_service_list_ajax'); 
Route::get('/pm_service_view/{id}',[PmServiceController::class, 'view'])->name('pm_service_view');   
Route::get('/add_asset_pm_service',[PmServiceController::class, 'add'])->name('add_asset_pm_service');  
Route::get('/edit_asset_pm_service/{id}',[PmServiceController::class, 'edit'])->name('edit_asset_pm_service');  
Route::get('/get_detail_cate_ast/{id}',[PmServiceController::class, 'get_detail_cate_ast'])->name('get_detail_cate_ast');  
Route::get('/get_part',[PmServiceController::class, 'get_parts_row'])->name('get_part');   

Route::post('/pm_services_store',[PmServiceController::class, 'save'])->name('pm_services_store');  

//Asset Daily Inspection
Route::get('/daily_inspection_list',[AssetDailyInspectionController::class, 'list'])->name('daily_inspection_list');
Route::post('/daily_inspection_save',[AssetDailyInspectionController::class, 'save'])->name('daily_inspection_save');
Route::get('/add_daily_inspection',[AssetDailyInspectionController::class, 'add'])->name('add_daily_inspection');
Route::get('/add_daily_inspection/{id}', [AssetDailyInspectionController::class, 'edit'])->name('add_daily_inspection/{id}');
Route::get('/daily_inspection_ajax_list',[AssetDailyInspectionController::class, 'daily_inspection_ajax_list'])->name('daily_inspection_ajax_list');

//Maintanance-> asset dailly Inspections   
Route::get('/asset_daily_inspection_list', [AssetDaillyInspectionMaintainanceController::class, 'list'])->name('asset_daily_inspection_list');
Route::get('/add_asset_daily_inspection',[AssetDaillyInspectionMaintainanceController::class, 'add'])->name('add_asset_daily_inspection');
Route::post('/asset_daily_inspection_store',[AssetDaillyInspectionMaintainanceController::class, 'save'])->name('asset_daily_inspection_store');
Route::get('/asset_daily_inspections_view/{id}',[AssetDaillyInspectionMaintainanceController::class, 'view'])->name('asset_daily_inspections_view');   
Route::get('/asset_daily_inspection_list_ajax',[AssetDaillyInspectionMaintainanceController::class, 'asset_daily_inspection_list_ajax'])->name('asset_daily_inspection_list_ajax');
Route::get('/get_customer_asset_data/{customer_id}',[AssetDaillyInspectionMaintainanceController::class, 'get_customer_asset_data'])->name('get_customer_asset_data');
Route::get('/get_bd_ticket/{id}',[AssetDaillyInspectionMaintainanceController::class, 'get_bd_ticket'])->name('get_bd_ticket');



//AssetWorkOrderController
Route::get('/asset_work_order_list', [AssetWorkOrderController::class, 'list'])->name('asset_work_order_list');
Route::get('/asset_work_order_list_ajax', [AssetWorkOrderController::class, 'asset_work_order_list_ajax'])->name('asset_work_order_list_ajax'); 
Route::get('/asset_work_order',[AssetWorkOrderController::class, 'add'])->name('asset_work_order');
Route::get('/asset_work_order_edit/{id}',[AssetWorkOrderController::class, 'edit'])->name('asset_work_order_edit');
Route::post('/asset_work_order_store',[AssetWorkOrderController::class, 'save'])->name('asset_work_order_store');
Route::get('/asset_work_order_view/{id}',[AssetWorkOrderController::class, 'view'])->name('asset_work_order_view');   
Route::get('/get_maintnace_request_data/{id}',[AssetWorkOrderController::class, 'get_maintnace_request_data'])->name('get_maintnace_request_data');   
Route::get('/get_spare_part_work_order',[AssetWorkOrderController::class, 'get_spare_part_work_order'])->name('get_spare_part_work_order'); 
Route::get('/asset_work_order_pdf/{id}',[AssetWorkOrderController::class, 'work_order_pdf'])->name('asset_work_order_pdf');   

//PlantController
Route::get('/add_plant',[PlantController::class, 'add'])->name('add_plant');
Route::get('/plant_list', [PlantController::class, 'list'])->name('plant_list');
Route::get('/plant_list_ajax', [PlantController::class, 'plant_list_ajax'])->name('plant_list_ajax');
Route::get('/edit_plant/{id}',[PlantController::class, 'edit'])->name('edit_plant');
Route::post('/plant_store',[PlantController::class, 'save'])->name('plant_store');

//WorkCenterController
Route::get('/work_center_list', [WorkCenterController::class, 'list'])->name('work_center_list');
Route::get('/work_center_list_ajax', [WorkCenterController::class, 'work_center_list_ajax'])->name('work_center_list_ajax'); 
Route::get('/work_center',[WorkCenterController::class, 'add'])->name('work_center');
Route::get('/work_center_edit/{id}',[WorkCenterController::class, 'edit'])->name('work_center_edit');
Route::post('/work_center_store',[WorkCenterController::class, 'save'])->name('work_center_store');
Route::get('/work_center_view/{id}',[WorkCenterController::class, 'view'])->name('work_center_view');   
Route::get('/get_maintnace_request_data/{id}',[WorkCenterController::class, 'get_maintnace_request_data'])->name('get_maintnace_request_data');   
Route::get('/get_spare_part_work_order',[WorkCenterController::class, 'get_spare_part_work_order'])->name('get_spare_part_work_order'); 
Route::get('/work_center_pdf/{id}',[WorkCenterController::class, 'work_order_pdf'])->name('work_center_pdf');   


//MaintenanceRequestController
Route::get('/maintenance_request_list', [MaintenanceRequestController::class, 'list'])->name('maintenance_request_list');
Route::get('/maintenance_request_list_ajax', [MaintenanceRequestController::class, 'maintenance_request_list_ajax'])->name('maintenance_request_list_ajax'); 
Route::get('/maintenance_request',[MaintenanceRequestController::class, 'add'])->name('maintenance_request');
Route::get('/maintenance_request/{id}',[MaintenanceRequestController::class, 'edit'])->name('maintenance_request/{id}');
Route::post('/maintenance_request_store',[MaintenanceRequestController::class, 'save'])->name('maintenance_request_store');
Route::get('/maintenance_request_view/{id}',[MaintenanceRequestController::class, 'view'])->name('maintenance_request_view');   
Route::get('/get_maintnance_request_data/{id}',[MaintenanceRequestController::class, 'get_maintnance_request_data'])->name('get_maintnance_request_data');   


//Maintanance->   Asset Maintenance  Request  Controller   
Route::get('/asset_maintenance_request_list', [AssetMaintenanceRequestController::class, 'list'])->name('asset_maintenance_request_list');
Route::get('/asset_maintenance_request',[AssetMaintenanceRequestController::class, 'add'])->name('asset_maintenance_request');
Route::post('/asset_maintenance_request_store',[AssetMaintenanceRequestController::class, 'save'])->name('asset_maintenance_request_store');
Route::get('/asset_maintenance_request_view/{id}',[AssetMaintenanceRequestController::class, 'view'])->name('asset_maintenance_request_view');   
Route::get('/asset_maintenance_request_list_ajax',[AssetMaintenanceRequestController::class, 'asset_maintenance_request_list_ajax'])->name('asset_maintenance_request_list_ajax');
Route::get('/get_customer_asset_request/{customer_id}',[AssetMaintenanceRequestController::class, 'get_customer_asset_request'])->name('get_customer_asset_request');
Route::get('/get_bd_ticket/{id}',[AssetMaintenanceRequestController::class, 'get_bd_ticket'])->name('get_bd_ticket');
 
//Assign to location
Route::get('/assign_to_location_list',[AssetAssignToLocationController::class, 'list'])->name('assign_to_location_list');
Route::post('/assign_to_location_save',[AssetAssignToLocationController::class, 'save'])->name('assign_to_location_save');
Route::get('/add_assign_to_location',[AssetAssignToLocationController::class, 'add'])->name('add_assign_to_location');
Route::get('/add_assign_to_location/{id}', [AssetAssignToLocationController::class, 'edit'])->name('add_assign_to_location/{id}');
Route::get('/assign_to_location_ajax_list',[AssetAssignToLocationController::class, 'assign_to_location_ajax_list'])->name('assign_to_location_ajax_list');
Route::get('assign_to_location_view/{id}', [AssetAssignToLocationController::class, 'view'])->name('assign_to_location_view');
Route::get('assign_to_location_delete/{id}',[AssetAssignToLocationController::class,'del'])->name('assign_to_location_delete');
Route::get('get_ast_tag_no/{id}',[AssetAssignToLocationController::class,'get_ast_tag_no'])->name('get_ast_tag_no');

//Check Out 
Route::get('add_asset_check_out',[CheckOutController::class,'add'])->name('add_asset_check_out');
Route::get('add_asset_check_out/{id}',[CheckOutController::class,'edit'])->name('add_asset_check_outedit/{id}');
Route::get('/get_reserve_data/{id}',[CheckOutController::class, 'get_reserve_data'])->name('get_reserve_data');
Route::post('/asset_check_out_save',[CheckOutController::class, 'save'])->name('asset_check_out_save');
Route::get('/asset_check_out_list',[CheckOutController::class, 'list'])->name('asset_check_out_list');
Route::get('/ajax_asset_check_out_list',[CheckOutController::class, 'ajax'])->name('ajax_asset_check_out_list');
Route::get('/view_asset_check_out/{id}',[CheckOutController::class, 'view'])->name('view_asset_check_out');
Route::get('/get_asset_tags/{id}',[CheckOutController::class, 'get_asset_tags'])->name('get_asset_tags');
Route::get('/checkout_approved/{id}',[CheckOutController::class, 'checkout_approved'])->name('checkout_approved');
Route::post('/rejected_checkout',[CheckOutController::class, 'rejected_checkout'])->name('rejected_checkout');
Route::get('/print_check_out/{id}',[CheckOutController::class, 'print_check_out'])->name('print_check_out');
Route::get('/asset_check_out_print/{id}',[CheckOutController::class, 'asset_check_out_print'])->name('asset_check_out_print');


  
//asset_check_in_view  AssetCheckInController

Route::get('asset_check_in',[AssetCheckInController::class,'add'])->name('asset_check_in');
Route::get('asset_check_in/{id}',[AssetCheckInController::class,'edit'])->name('asset_check_inedit/{id}');
Route::get('/get_reserve_data_in/{id}',[AssetCheckInController::class, 'get_reserve_data_in'])->name('get_reserve_data_in');
Route::post('/asset_check_in_save',[AssetCheckInController::class, 'save'])->name('asset_check_in_save');
Route::get('/asset_check_in_list',[AssetCheckInController::class, 'list'])->name('asset_check_in_list');
Route::get('/ajax_asset_check_in_list',[AssetCheckInController::class, 'ajax'])->name('ajax_asset_check_in_list');
Route::get('/asset_check_in_view/{id}',[AssetCheckInController::class, 'view'])->name('asset_check_in_view');

// AssetWorkOrderClosureController
Route::get('asset_work_order_closure',[AssetWorkOrderClosureController::class,'add'])->name('asset_work_order_closure');
Route::get('asset_work_order_closure/{id}',[AssetWorkOrderClosureController::class,'edit'])->name('asset_work_order_closureedit/{id}');
// Route::get('/get_reserve_data_in/{id}',[AssetWorkOrderClosureController::class, 'get_reserve_data_in'])->name('get_reserve_data_in');
Route::post('/asset_work_order_closure_save',[AssetWorkOrderClosureController::class, 'save'])->name('asset_work_order_closure_save');
Route::get('/asset_work_order_closure_list',[AssetWorkOrderClosureController::class, 'list'])->name('asset_work_order_closure_list');  
Route::get('/asset_work_order_closure_list_ajax',[AssetWorkOrderClosureController::class, 'asset_work_order_closure_list_ajax'])->name('asset_work_order_closure_list_ajax');
Route::get('/asset_work_order_closure_view/{id}',[AssetWorkOrderClosureController::class, 'view'])->name('asset_work_order_closure_view');
Route::get('/get_work_order_no_data/{id}',[AssetWorkOrderClosureController::class, 'get_work_order_no_data'])->name('get_work_order_no_data');

//Asset Daily Inspection 
Route::get('/asset_reservation_list',[AssetReservationController::class, 'list'])->name('asset_reservation_list');
Route::post('/asset_reservation_save',[AssetReservationController::class, 'save'])->name('asset_reservation_save');
Route::get('/asset_reservation',[AssetReservationController::class, 'add'])->name('asset_reservation');
Route::get('/asset_reservation_view/{id}',[AssetReservationController::class, 'view'])->name('asset_reservation_view');
Route::get('/asset_reservation/{id}', [AssetReservationController::class, 'edit'])->name('asset_reservation/{id}');
Route::get('/asset_reservation_list_ajax',[AssetReservationController::class, 'asset_reservation_list_ajax'])->name('asset_reservation_list_ajax');
Route::get('/get_site_data/{id}',[AssetReservationController::class, 'get_site'])->name('get_site_data');
Route::get('/get_employee_data/{id}',[AssetReservationController::class, 'get_employee'])->name('get_employee_data');
Route::get('/get_customer_data/{id}',[AssetReservationController::class, 'get_customer'])->name('get_customer_data');
Route::get('/get_asset_data/{id}',[AssetReservationController::class, 'get_asset'])->name('get_asset_data');
Route::get('get_duration_data/{outdate}/{indate}',[AssetReservationController::class, 'get_duration'])->name('get_duration_data');
Route::post('rejected_resveration',[AssetReservationController::class, 'rejected_resveration'])->name('rejected_resveration');
Route::get('/reservation_approved/{id}',[AssetReservationController::class, 'reservation_approved'])->name('reservation_approved');

 //Asset Transfer 
Route::get('asset_transfer_list',[AssetsTransfersController::class,'list'])->name('asset_transfer_list');  
Route::post('/asset_transfer_save',[AssetsTransfersController::class, 'save'])->name('asset_transfer_save');
Route::get('/add_asset_transfer',[AssetsTransfersController::class, 'add'])->name('add_asset_transfer'); 
Route::get('/add_asset_transfer/{id}',[AssetsTransfersController::class, 'edit'])->name('edit_asset_transfer'); 
Route::get('/asset_transfer_view/{id}',[AssetsTransfersController::class, 'view'])->name('asset_transfer_view'); 
Route::get('/assets_transfers_list_ajax',[AssetsTransfersController::class, 'assets_transfers_list_ajax'])->name('assets_transfers_list_ajax');
Route::get('get_assign_to_loaction_detils/{id}',[AssetsTransfersController::class,'get_assign_to_loaction_detils'])->name('get_assign_to_loaction_detils');
  
//Asset Disposal Code 
Route::get('asset_disposal_code_list',[AssetDisposalCodeController::class,'list'])->name('asset_disposal_code_list');  
Route::post('/asset_disposal_code_save',[AssetDisposalCodeController::class, 'save'])->name('asset_disposal_code_save');
Route::get('/asset_disposal_code',[AssetDisposalCodeController::class, 'add'])->name('asset_disposal_code'); 
Route::get('/asset_disposal_code/{id}',[AssetDisposalCodeController::class, 'edit'])->name('asset_disposal_codes'); 
Route::get('/asset_disposal_code_list_ajax',[AssetDisposalCodeController::class, 'asset_disposal_code_list_ajax'])->name('asset_disposal_code_list_ajax');
 
 //Asset Disposal Request 
Route::get('asset_disposal_request_list',[AssetDisposalRequestController::class,'list'])->name('asset_disposal_request_list');  
Route::post('/asset_disposal_request_save',[AssetDisposalRequestController::class, 'save'])->name('asset_disposal_request_save');
Route::get('/asset_disposal_request',[AssetDisposalRequestController::class, 'add'])->name('asset_disposal_request'); 
//Route::get('/asset_disposal_request/{id}',[AssetDisposalRequestController::class, 'edit'])->name('asset_disposal_request'); 
Route::get('/asset_disposal_request_list_ajax',[AssetDisposalRequestController::class, 'asset_disposal_request_list_ajax'])->name('asset_disposal_request_list_ajax');
Route::get('/get_asset_all/{id}/{row}', [AssetDisposalRequestController::class, 'get_asset_all'])->name('get_asset_all'); 
Route::get('/get_asset_detil', [AssetDisposalRequestController::class, 'get_asset'])->name('get_asset_detil');
Route::get('/get_dispose_condition', [AssetDisposalRequestController::class, 'get_dispose_condition'])->name('get_dispose_condition');
Route::get('/get_dispose_condition2', [AssetDisposalRequestController::class, 'get_dispose_condition2'])->name('get_dispose_condition2'); 
Route::get('/get_dispose_condition3', [AssetDisposalRequestController::class, 'get_dispose_condition3'])->name('get_dispose_condition3');
Route::get('/asset_disposal_request_view/{id}', [AssetDisposalRequestController::class, 'view'])->name('asset_disposal_request_view');
Route::get('/asset_disposal_request_edit/{id}', [AssetDisposalRequestController::class, 'edit'])->name('asset_disposal_request_edits');
Route::get('/get_asset_alls/{id}/{row}', [AssetDisposalRequestController::class, 'get_asset_alls'])->name('get_asset_alls'); 
Route::get('/get_asset_detils', [AssetDisposalRequestController::class, 'get_assets'])->name('get_asset_detils');
Route::get('/get_dispose_conditions', [AssetDisposalRequestController::class, 'get_dispose_conditions'])->name('get_dispose_conditions');
Route::get('/get_dispose_conditions2', [AssetDisposalRequestController::class, 'get_dispose_conditions2'])->name('get_dispose_conditions2'); 
Route::get('/get_dispose_conditions3', [AssetDisposalRequestController::class, 'get_dispose_conditions3'])->name('get_dispose_conditions3');

//asset send for repair  
Route::get('add_send_forrepair',[SendForRepairController::class,'add'])->name('add_send_forrepair'); 
Route::get('add_send_forrepair/{id}',[SendForRepairController::class,'edit'])->name('add_send_forrepair/{id}'); 
Route::post('/send_forrepair_save',[SendForRepairController::class, 'save'])->name('send_forrepair_save'); 
Route::get('/get_forrepair_tag/{id}',[SendForRepairController::class, 'get_forrepair_tag'])->name('get_forrepair_tag');
Route::get('/send_for_repair_list_ajax',[SendForRepairController::class, 'send_for_repair_list_ajax'])->name('send_for_repair_list_ajax');
Route::get('/asset_send_for_repair_list',[SendForRepairController::class, 'list'])->name('asset_send_for_repair_list');
Route::get('/asset_send_for_repair_view/{id}',[SendForRepairController::class, 'view'])->name('asset_send_for_repair_view');
Route::get('/send_for_repair_approved/{id}',[SendForRepairController::class, 'send_for_repair_approved'])->name('send_for_repair_approved');
Route::post('/rejected_send_for_repair',[SendForRepairController::class, 'rejected_send_for_repair'])->name('rejected_send_for_repair'); 
  
 //AssetRepairReturnController  
Route::get('asset_repair_return',[AssetRepairReturnController::class,'add'])->name('asset_repair_return'); 
Route::get('/get_forrepair_detials/{id}',[AssetRepairReturnController::class, 'get_forrepair_detials'])->name('get_forrepair_detials');
Route::post('/asset_repair_return_save',[AssetRepairReturnController::class, 'save'])->name('asset_repair_return_save'); 
Route::get('/asset_repair_return_list_ajax',[AssetRepairReturnController::class, 'asset_repair_return_list_ajax'])->name('asset_repair_return_list_ajax');
Route::get('/asset_repair_return_list',[AssetRepairReturnController::class, 'list'])->name('asset_repair_return_list');
Route::get('/asset_repair_return_view/{id}',[AssetRepairReturnController::class, 'view'])->name('asset_repair_return_view');
//asset disposal checkout
Route::get('asset_disposal_checkout_list',[DisposalCheckOutController::class,'list'])->name('asset_disposal_checkout_list'); 
Route::get('disposal_check_out_list_ajax',[DisposalCheckOutController::class,'disposal_check_out_list_ajax'])->name('disposal_check_out_list_ajax'); 
Route::get('add_disposal_checkout',[DisposalCheckOutController::class,'add'])->name('add_disposal_checkout'); 
Route::get('disposal_request_no_data/{id}',[DisposalCheckOutController::class,'disposal_request_no_data'])->name('disposal_request_no_data'); 
Route::get('disposal_req_no_det/{id}',[DisposalCheckOutController::class,'disposal_req_no_det'])->name('disposal_req_no_det'); 
Route::get('/add_disposal_checkout/{id}', [DisposalCheckOutController::class, 'reloded_data'])->name('add_disposal_checkouts');
Route::get('/asset_disposal_checkout_view/{id}', [DisposalCheckOutController::class, 'view'])->name('asset_disposal_checkout_view');  
Route::post('/disposal_check_out_store', [DisposalCheckOutController::class, 'save'])->name('disposal_check_out_store');
 
//Issue Reservation  
Route::get('issue_reservation_list',[IssueReservationController::class,'list'])->name('issue_reservation_list'); 
Route::get('issue_reservation_list_ajax',[IssueReservationController::class,'issue_reservation_list_ajax'])->name('issue_reservation_list_ajax'); 
Route::get('issue_reservation',[IssueReservationController::class,'add'])->name('issue_reservation'); 
//Route::get('disposal_request_no_data/{id}',[IssueReservationController::class,'disposal_request_no_data'])->name('disposal_request_no_data'); 
//Route::get('disposal_req_no_det/{id}',[IssueReservationController::class,'disposal_req_no_det'])->name('disposal_req_no_det'); 
Route::get('/issue_reservation_view/{id}', [IssueReservationController::class, 'view'])->name('issue_reservation_view');
Route::get('/issue_reservation/{id}', [IssueReservationController::class, 'get_stock_reservation'])->name('issue_reservations');
 
Route::post('/issue_reservation_store', [IssueReservationController::class, 'save'])->name('issue_reservation_store');

//Reverse Issuance 
Route::get('reverse_issuance_list',[ReverseIssuanceController::class,'list'])->name('reverse_issuance_list'); 
Route::get('reverse_issuance_list_ajax',[ReverseIssuanceController::class,'reverse_issuance_list_ajax'])->name('reverse_issuance_list_ajax'); 
Route::get('reverse_issuance',[ReverseIssuanceController::class,'add'])->name('reverse_issuance'); 
//Route::get('disposal_request_no_data/{id}',[IssueReservationController::class,'disposal_request_no_data'])->name('disposal_request_no_data'); 
//Route::get('disposal_req_no_det/{id}',[IssueReservationController::class,'disposal_req_no_det'])->name('disposal_req_no_det'); 
Route::get('/reverse_issuance_view/{id}', [ReverseIssuanceController::class, 'view'])->name('reverse_issuance_view');
Route::get('/reverse_issuance/{id}', [ReverseIssuanceController::class, 'get_reverse_issuance'])->name('reverse_issuances');
 
Route::post('/reverse_issuance_store', [ReverseIssuanceController::class, 'save'])->name('reverse_issuance_store');
 
//Stock Reservation  
Route::get('stock_reservation_list',[StockReservationController::class,'list'])->name('stock_reservation_list'); 
Route::get('stock_reservation',[StockReservationController::class,'add'])->name('stock_reservation'); 
Route::get('stock_reservation_view/{id}',[StockReservationController::class,'view'])->name('stock_reservation_view');  
Route::get('get_material_name/{material_type_id}',[StockReservationController::class,'get_material_name'])->name('get_material_name'); 
Route::get('stock_reservation_list_ajax',[StockReservationController::class,'stock_reservation_list_ajax'])->name('stock_reservation_list_ajax'); 
Route::get('get_material_details_stock_re/{material_id}/{row}',[StockReservationController::class,'get_material_details_stock_re'])->name('get_material_details_stock_re'); 
  
Route::post('/stock_reservation_store', [StockReservationController::class, 'save'])->name('stock_reservation_store');

Route::get('stock_reservation_material_avilable_qty/{warhouse_id}/{material_id}/{row}',[StockReservationController::class,'get_material_available_qty'])->name('stock_reservation_material_avilable_qty'); 

Route::get('get_stock_reservation_warehouse/{distributor_id}',[StockReservationController::class,'get_warehouse'])->name('get_stock_reservation_warehouse'); 
Route::get('get_production_data',[StockReservationController::class,'get_production_data'])->name('get_production_data'); 
Route::get('get_bills_of_material_data/{id}/{warehouse}',[StockReservationController::class,'get_bills_of_material_data'])->name('get_bills_of_material_data'); 
Route::get('approval_stock_revers/{id}',[StockReservationController::class,'approval_stock_revers'])->name('approval_stock_revers'); 
Route::post('/cancel_p_stock_revrs', [StockReservationController::class, 'cancel_p_stock_revrs'])->name('cancel_p_stock_revrs');

// Customer Dashboard
Route::get('customer_dashboard', [CustomerDashboard::class, 'index'])->name('customer_dashboard');
Route::get('/fetch_monthly_trend_graph_function/{all_region}/{all_warehouse}/{all_route}', [CustomerDashboard::class, 'fetch_monthly_trend_graph_function'])->name('fetch_monthly_trend_graph_function');  
Route::get('/customer_by_expense_graph_function/{all_region}/{all_warehouse}/{all_route}', [CustomerDashboard::class, 'customer_by_expense_graph_function'])->name('customer_by_expense_graph_function');  

Route::get('/fetch_today_customer_function/{all_region}/{all_warehouse}/{all_route}', [CustomerDashboard::class, 'fetch_today_customer_function'])->name('fetch_today_customer_function');  
Route::get('/fetch_month_customer_function/{all_region}/{all_warehouse}/{all_route}', [CustomerDashboard::class, 'fetch_month_customer_function'])->name('fetch_month_customer_function');  
Route::get('/fetch_total_customer_function/{all_region}/{all_warehouse}/{all_route}', [CustomerDashboard::class, 'fetch_total_customer_function'])->name('fetch_total_customer_function');  
Route::get('/fetch_pending_approval_function/{all_region}/{all_warehouse}/{all_route}', [CustomerDashboard::class, 'fetch_pending_approval_function'])->name('fetch_pending_approval_function');  
Route::get('get_route_filter_for_dashbord/{routeid}', [CustomerDashboard::class, 'get_route'])->name('get_route_filter_for_dashbord');

Route::get('/fetch_customer_region_function/{region_id}', [CustomerDashboard::class, 'fetch_customer_region_function'])->name('fetch_customer_region_function');  
Route::get('/view_dash/{id}', [CustomerDashboard::class, 'view_dash'])->name('view_dash');  
Route::get('/date_filter/{from_date}/{to_date}', [CustomerDashboard::class, 'date_filter'])->name('date_filter'); 
  
//Finance Transaction-> Journal Entry
Route::get('/finance_journal_entry_list', [JournalEntryController::class, 'list'])->name('finance_journal_entry_list');
Route::get('/journal_entery_list_ajax', [JournalEntryController::class, 'list_ajax'])->name('journal_entery_list_ajax');
Route::get('/journal_entry', [JournalEntryController::class, 'add'])->name('journal_entry');
Route::get('/finance/get_gl/{ac_division}/{gl_array}', [JournalEntryController::class, 'get_gl'])->name('/finance/get_gl');
Route::get('/finance/get_cost_center', [JournalEntryController::class, 'get_cost_center'])->name('finance/get_cost_center');
Route::get('/journal_entery_view/{id}', [JournalEntryController::class, 'view'])->name('journal_entery_view');
Route::get('/journal_entry_edit/{id}', [JournalEntryController::class, 'edit'])->name('journal_entry_edit');
Route::get('/journal_entry_approve/{id}', [JournalEntryController::class, 'get_approved'])->name('journal_entry_approve');
Route::post('/journal_entery_store', [JournalEntryController::class, 'save'])->name('journal_entery_store');
Route::post('/cancel_journal', [JournalEntryController::class, 'cancel_journal'])->name('cancel_journal');
Route::get('/get_gl_division_base/{ac_divisions}', [JournalEntryController::class, 'get_gl_division_base'])->name('/get_gl_division_base');
Route::get('/get_gl_division_base_edit/{ac_divisions}/{gl_items}', [JournalEntryController::class, 'get_gl_division_base_edit'])->name('/get_gl_division_base_edit');

 
//Finance Transaction-> Reversal Journal Entry
Route::get('/finance_reversal_entry_list', [ReversalJournalEntryController::class, 'list'])->name('finance_reversal_entry_list');
Route::get('/reversal_entery_list_ajax', [ReversalJournalEntryController::class, 'list_ajax'])->name('reversal_entery_list_ajax');
Route::get('/reversal_entry', [ReversalJournalEntryController::class, 'add'])->name('reversal_entry');
Route::get('/reversal_entry/{jv_no}/{reversal_date}', [ReversalJournalEntryController::class, 'get_jv_entry']);
Route::get('/reversal_entery_view/{id}', [ReversalJournalEntryController::class, 'view'])->name('reversal_entery_view');
Route::get('/reversal_entry_edit/{id}', [ReversalJournalEntryController::class, 'edit'])->name('reversal_entry_edit');
Route::get('/reversal_entry_approve/{id}', [ReversalJournalEntryController::class, 'get_approved'])->name('reversal_entry_approve');
Route::post('/reversal_entery_store', [ReversalJournalEntryController::class, 'save'])->name('reversal_entery_store');
Route::post('/cancel_reversal', [ReversalJournalEntryController::class, 'cancel_reversal'])->name('cancel_reversal');
 
//Finance Transaction-> Debit Note customer get_gl_debit
Route::get('/finance_debit_note_customer_list', [DebitNoteCustomerController::class, 'list'])->name('finance_debit_note_customer_list');
Route::get('/debit_note_customer_list_ajax', [DebitNoteCustomerController::class, 'list_ajax'])->name('debit_note_customer_list_ajax');
Route::get('/finance_debit_note_customer', [DebitNoteCustomerController::class, 'add'])->name('finance_debit_note_customer');
Route::get('/finance/get_gl_debit/{ac_division}/{gl_code}', [DebitNoteCustomerController::class, 'get_gl'])->name('/finance/get_gl_debit');
Route::get('/finance/get_cost_center', [DebitNoteCustomerController::class, 'get_cost_center'])->name('finance/get_cost_center');
Route::get('/finance_debit_note_customer_view/{id}', [DebitNoteCustomerController::class, 'view'])->name('finance_debit_note_customer_view');
Route::get('/finance_debit_note_customer_edit/{id}', [DebitNoteCustomerController::class, 'edit'])->name('finance_debit_note_customer_edit');
Route::get('/finance_debit_note_customer_approve/{id}', [DebitNoteCustomerController::class, 'get_approved'])->name('finance_debit_note_customer_approve');
Route::post('/finance_debit_note_customer_store', [DebitNoteCustomerController::class, 'save'])->name('finance_debit_note_customer_store');
Route::post('/cancel_debit_note_customer', [DebitNoteCustomerController::class, 'cancel_debit_note_customer'])->name('cancel_debit_note_customer');
Route::get('/get_gl_division_customer/{ac_divisions}', [DebitNoteCustomerController::class, 'get_gl_division_customer'])->name('/get_gl_division_customer');
//Route::get('/get_gl_division_base_edit/{ac_divisions}/{gl_items}', [DebitNoteCustomerController::class, 'get_gl_division_base_edit'])->name('/get_gl_division_base_edit');


//Finance Transaction-> Debit Note Vendor 
Route::get('/finance_debit_note_vendor_list', [DebitNoteVendorController::class, 'list'])->name('finance_debit_note_vendor_list');
Route::get('/debit_note_vendor_list_ajax', [DebitNoteVendorController::class, 'list_ajax'])->name('debit_note_vendor_list_ajax');
Route::get('/finance_debit_note_vendor', [DebitNoteVendorController::class, 'add'])->name('finance_debit_note_vendor');
Route::get('/finance/get_gla/{ac_division}/{gl_debit_code}', [DebitNoteVendorController::class, 'get_gla'])->name('/finance/get_gla');
Route::get('/finance/get_cost_center', [DebitNoteVendorController::class, 'get_cost_center'])->name('finance/get_cost_center');
Route::get('/finance_debit_note_vendor_view/{id}', [DebitNoteVendorController::class, 'view'])->name('finance_debit_note_vendor_view');
Route::get('/finance_debit_note_vendor_edit/{id}', [DebitNoteVendorController::class, 'edit'])->name('finance_debit_note_vendor_edit');
Route::get('/finance_debit_note_vendor_approve/{id}', [DebitNoteVendorController::class, 'get_approved'])->name('finance_debit_note_vendor_approve');
Route::post('/finance_debit_note_vendor_store', [DebitNoteVendorController::class, 'save'])->name('finance_debit_note_vendor_store');
Route::post('/cancel_debit_note_vendor', [DebitNoteVendorController::class, 'cancel_debit_note_vendor'])->name('cancel_debit_note_vendor');

Route::get('/get_gl_division_vendor_debit/{ac_divisions}', [DebitNoteVendorController::class, 'get_gl_division_vendor_debit'])->name('/get_gl_division_vendor_debit');


//Finance Transaction-> Credit Note Customer 
Route::get('/finance_credit_note_customer_list', [CreditNoteCustomerController::class, 'list'])->name('finance_credit_note_customer_list');
Route::get('/credit_note_customer_list_ajax', [CreditNoteCustomerController::class, 'list_ajax'])->name('credit_note_customer_list_ajax');
Route::get('/finance_credit_note_customer', [CreditNoteCustomerController::class, 'add'])->name('finance_credit_note_customer');
Route::get('/finance/get_gl_credit/{ac_division}/{gl_code_credit}', [CreditNoteCustomerController::class, 'get_gl'])->name('/finance/get_gl_credit');
Route::get('/finance/get_cost_center', [CreditNoteCustomerController::class, 'get_cost_center'])->name('finance/get_cost_center');
Route::get('/finance_credit_note_customer_view/{id}', [CreditNoteCustomerController::class, 'view'])->name('finance_credit_note_customer_view');
Route::get('/finance_credit_note_customer_edit/{id}', [CreditNoteCustomerController::class, 'edit'])->name('finance_credit_note_customer_edit');
Route::get('/finance_credit_note_customer_approve/{id}', [CreditNoteCustomerController::class, 'get_approved'])->name('finance_credit_note_customer_approve');
Route::post('/finance_credit_note_customer_store', [CreditNoteCustomerController::class, 'save'])->name('finance_credit_note_customer_store');
Route::post('/cancel_credit_note_customer', [CreditNoteCustomerController::class, 'cancel_credit_note_customer'])->name('cancel_credit_note_customer');
Route::get('/get_gl_division_customer_credt/{ac_divisions}', [CreditNoteCustomerController::class, 'get_gl_division_customer_credt'])->name('/get_gl_division_customer_credt');
 
//Financial Transaction -> Credit Note Vendor
Route::get('/finance_credit_note_list', [CreditNoteController::class, 'list'])->name('finance_credit_note_list');
Route::get('/credit_note_list_ajax', [CreditNoteController::class, 'list_ajax'])->name('credit_note_list_ajax');
Route::get('/finance_credit_note', [CreditNoteController::class, 'add'])->name('finance_credit_note');
Route::post('/credit_note_store', [CreditNoteController::class, 'save'])->name('credit_note_store');
Route::get('/finance/get_gl_c/{ac_division}/{gl_credit_note}', [CreditNoteController::class, 'get_gl'])->name('/finance/get_gl_c');
Route::get('/get_gl_division_vendor_credt/{ac_divisions}', [CreditNoteController::class, 'get_gl_division_vendor_credt'])->name('/get_gl_division_vendor_credt');

Route::get('/credit_note_list_ajax', [CreditNoteController::class, 'list_ajax'])->name('credit_note_list_ajax');
Route::get('/credit_note_view/{id}', [CreditNoteController::class, 'view'])->name('credit_note_view');
Route::get('/credit_note_edit/{id}', [CreditNoteController::class, 'edit'])->name('credit_note_edit');
Route::post('/cancel_credit_note', [CreditNoteController::class, 'cancel_credit_note'])->name('cancel_credit_note');
Route::get('/credit_note_approve/{id}', [CreditNoteController::class, 'get_approved'])->name('credit_note_approve');
 
// Finance VAt input output  FinanceVatInputOutputController
Route::get('/finance_vat_input_output_report_list', [FinanceVatInputOutputController::class, 'view'])->name('finance_vat_input_output_report_list');
Route::get('/input_output_report/{fromdate}/{todate}/{gl}', [FinanceVatInputOutputController::class, 'input_output_report'])->name('input_output_report');
Route::post('/vat_input_output_report_export', [FinanceVatInputOutputController::class, 'vat_input_output_report_export'])->name('vat_input_output_report_export'); 
  
//Report -> Finance Report ->Balance Sheet 
Route::get('/finance_balance_sheet', [FinanceBalanceSheetController::class, 'view'])->name('finance_balance_sheet');
Route::post('/get_balance_sheet_report', [FinanceBalanceSheetController::class, 'get_balance_sheet_report'])->name('get_balance_sheet_report');
   
Route::get('/get_gl_balance_sheet/{acd}', [FinanceBalanceSheetController::class, 'get_gl_balance_sheet'])->name('get_gl_balance_sheet');

//Report -> Finance Report ->Profit And Loss
Route::get('/finance_profit_and_loss', [FinanceProfitAndLossController::class, 'view'])->name('finance_profit_and_loss');
Route::get('/get_profit_and_loss_report/{report_type}/{fromdate}', [FinanceProfitAndLossController::class, 'get_profit_and_loss_report'])->name('get_profit_and_loss_report');
Route::get('/get_gl_data/{acd}', [FinanceProfitAndLossController::class, 'get_gl'])->name('get_gl_data');
    
//Report -> Finance Report -> Chart Account
Route::get('/finance_chart_account', [FinanceChartAccountController::class, 'list'])->name('finance_chart_account');
Route::post('/finance_chart_account_export', [FinanceChartAccountController::class, 'export'])->name('finance_chart_account_export'); 
Route::get('/finance_chart_account_ajax', [FinanceChartAccountController::class, 'ajax_list'])->name('finance_chart_account_ajax');
 
//Report -> Finance Report ->Balance Sheet
Route::get('/display_gl_balances', [DisplayGLBalancesController::class, 'add'])->name('display_gl_balances');
Route::get('/display_gl_balances-report/{fromdate}/{todate}/{gl}', [DisplayGLBalancesController::class, 'display_gl_balances'])->name('display_gl_balances-report');
Route::post('/display_gl_balances_report_export', [DisplayGLBalancesController::class, 'display_gl_balances_report_export'])->name('display_gl_balances_report_export'); 
Route::get('/display_gl/{acd}', [DisplayGLBalancesController::class, 'display_gl'])->name('display_gl');

//Report -> Finance Report ->Trail Balance  FinanceTrailBalanceController
Route::get('/finance_trail_balance', [FinanceTrailBalanceController::class, 'view'])->name('finance_trail_balance');
Route::post('/get_trial_balance_report', [FinanceTrailBalanceController::class, 'get_trial_balance_report'])->name('get_trial_balance_report');
Route::post('/get_trial_balance_report_export', [FinanceTrailBalanceController::class, 'export'])->name('get_trial_balance_report_export'); 
  
Route::get('/gl_data/{acd}', [FinanceTrailBalanceController::class, 'gl_data'])->name('gl_data');
 
//Report -> Route Transanction -> Squ Report
Route::get('/squ_report_list', [SquReportController::class, 'list'])->name('squ_report_list');
Route::get('/get_squ_warehouse/{distributor}',[SquReportController::class,'get_warehouse'])->name('get_squ_warehouse'); 
Route::get('/get_squ_route/{warehouse}',[SquReportController::class,'get_route'])->name('get_squ_route'); 
Route::get('/get_squ_brand/{value}',[SquReportController::class,'get_brand'])->name('get_squ_brand'); 
Route::get('/get_material_group_brand/{value}',[SquReportController::class,'get_material_group'])->name('get_material_group_brand'); 
Route::get('/squ_report_lists/{all_warehouse}/{route}/{brand}/{material_group}/{fromdate}/{todate}', [SquReportController::class, 'get_squ_report'])->name('squ_report_lists');  
Route::post('/squ_report_export_xls',[SquReportController::class,'squ_report_export_xls'])->name('squ_report_export_xls'); 
 
//system->Task List  
 Route::get('/task_list_ajax', [TaskListController::class, 'task_list_ajax'])->name('task_list_ajax');
 Route::get('/task_list', [TaskListController::class, 'list'])->name('task_list');
 Route::get('/add_task', [TaskListController::class, 'add'])->name('add_task');
 Route::post('/task_store', [TaskListController::class, 'save'])->name('task_store');
 Route::get('/add_task/{id}', [TaskListController::class, 'edit'])->name('task_type'); 

// Finace Bank Posting Transcation ->  BankPostingTransaction

Route::get('/bank_posting_list', [BankPostingTransaction::class, 'list'])->name('bank_posting_list');
Route::get('/bank_posting_list_ajax', [BankPostingTransaction::class, 'list_ajax'])->name('bank_posting_list_ajax');
Route::get('/bank_posting', [BankPostingTransaction::class, 'add'])->name('bank_posting');
Route::get('/bank_financ/get_bank/{ac_division}/{gl_array}', [BankPostingTransaction::class, 'get_bank'])->name('/bank_financ/get_bank');
Route::get('/bank_financ/get_cost_center', [BankPostingTransaction::class, 'get_cost_center'])->name('bank_financ/get_cost_center');
Route::get('/bank_posting_view/{id}', [BankPostingTransaction::class, 'view'])->name('bank_posting_view');
Route::get('/bank_posting_edit/{id}', [BankPostingTransaction::class, 'edit'])->name('bank_posting_edit');
Route::get('/get_gl_division_bank_gl/{ac_divisions}', [BankPostingTransaction::class, 'get_gl_division_bank_gl'])->name('get_gl_division_bank_gl');
Route::get('/bank_posting_approve/{id}', [BankPostingTransaction::class, 'get_approved'])->name('bank_posting_approve');
Route::post('/bank_posting_store', [BankPostingTransaction::class, 'save'])->name('bank_posting_store');
Route::post('/cancel_bank_posting', [BankPostingTransaction::class, 'cancel_bank_posting'])->name('cancel_bank_posting');
 
// Finace Bank Posting Transcation ->  BankReconciliation

Route::get('/bank_reconciliation_list', [BankReconciliationController::class, 'list'])->name('bank_reconciliation_list');
Route::get('/bank_reconciliation_list_ajax', [BankReconciliationController::class, 'reconciliation_list_ajax'])->name('bank_reconciliation_list_ajax');
Route::get('/bank_reconciliation', [BankReconciliationController::class, 'add'])->name('bank_reconciliation');
Route::get('/get_all_transaction/{transaction}/{gl_id}/{from_date}/{to_date}', [BankReconciliationController::class, 'get_all_transaction'])->name('get_all_transaction');
Route::get('/bank_reconciliation_view/{id}', [BankReconciliationController::class, 'view'])->name('bank_reconciliation_view');
Route::post('/bank_reconciliation_store', [BankReconciliationController::class, 'save'])->name('bank_reconciliation_store');


Route::get('/get_report_bank_reconciliation/{transaction}/{gl_id}/{from_date}/{to_date}', [BankReconciliationReportController::class, 'get_report'])->name('get_report_bank_reconciliation');
Route::get('/bank_reconciliation_report', [BankReconciliationReportController::class, 'list'])->name('bank_reconciliation_report');
Route::post('/get_bank_reconciliation_report_export', [BankReconciliationReportController::class, 'export'])->name('get_bank_reconciliation_report_export'); 
 
// Finace Reverse Bank Posting Controller  -> ReverseBankPostingController
Route::get('/reverse_bank_posting_list', [ReverseBankPostingController::class, 'list'])->name('reverse_bank_posting_list');
Route::get('/reverse_bank_posting_list_ajax', [ReverseBankPostingController::class, 'list_ajax'])->name('reverse_bank_posting_list_ajax');
Route::get('/reverse_bank_posting', [ReverseBankPostingController::class, 'add'])->name('reverse_bank_posting');
Route::get('/reverse_bank_posting/{jv_no}/{reversal_date}', [ReverseBankPostingController::class, 'get_bank_posting_entry']);
Route::get('/reverse_bank_posting_view/{id}', [ReverseBankPostingController::class, 'view'])->name('reverse_bank_posting_view');
Route::get('/reverse_bank_posting_edit/{id}', [ReverseBankPostingController::class, 'edit'])->name('reverse_bank_posting_edit');
Route::get('/reverse_bank_posting_approve/{id}', [ReverseBankPostingController::class, 'get_approved'])->name('reverse_bank_posting_approve');
Route::post('/reverse_bank_posting_store', [ReverseBankPostingController::class, 'save'])->name('reverse_bank_posting_store');
Route::post('/cancel_reverse_bank_posting', [ReverseBankPostingController::class, 'cancel_reverse_bank_posting'])->name('cancel_reverse_bank_posting');
 
//Finace -> Customer Statement list
Route::get('/finance_customer_statement', [FinanceCustomerStatementController::class, 'view'])->name('finance_customer_statement');
Route::get('/get_finance_customer_statement/{report_type}/{fromdate}/{todate}', [FinanceCustomerStatementController::class, 'get_finance_customer_statement'])->name('get_finance_customer_statement');
Route::post('/finance_customer_statement_export_pdf', [FinanceCustomerStatementController::class, 'finance_customer_statement_export_pdf'])->name('finance_customer_statement_export_pdf');
Route::post('/finance_customer_statement_pdf', [FinanceCustomerStatementController::class, 'finance_customer_statement_pdf'])->name('finance_customer_statement_pdf');
  
//Finace -> vender Statement list
Route::get('/finance_vender_statement', [FinanceVenderStatementController::class, 'view'])->name('finance_vender_statement');
Route::get('/get_finance_vender_statement/{report_type}/{fromdate}/{todate}', [FinanceVenderStatementController::class, 'get_finance_vender_statement'])->name('get_finance_vender_statement');
Route::post('/finance_vender_statement_export_pdf', [FinanceVenderStatementController::class, 'finance_vender_statement_export_pdf'])->name('finance_vender_statement_export_pdf');
Route::post('/finance_vender_statement_pdf', [FinanceVenderStatementController::class, 'finance_vender_statement_pdf'])->name('finance_vender_statement_pdf');
  
//Assign task list
     
Route::get('/assign_task_list', [AssignTasklistController::class, 'list'])->name('assign_task_list');
Route::get('/assign_task_add', [AssignTasklistController::class, 'add'])->name('assign_task_add');
Route::post('/assign_task_save',[AssignTasklistController::class,'save'])->name('assign_task_save');

Route::get('/get_customer_task/{id}', [AssignTasklistController::class, 'get_customer_task'])->name('get_customer_task');

Route::get('/asset_task_list_ajax', [AssignTasklistController::class, 'asset_task_list_ajax'])->name('asset_task_list_ajax');
Route::get('/assign_task_add/{id}', [AssignTasklistController::class, 'edit'])->name('assign_task_edit');


// Customer visit report
Route::get('/salesman_efficeincy_report', [CustomerVisitReportController::class, 'list'])
->name('salesman_efficeincy_report'); 

Route::get('/customer_visit_report/{fromdate}/{todate}/{region}/{subregion}/{warehouse}/{route}', [CustomerVisitReportController::class, 'customer_visit_report'])
->name('customer_visit_report'); 
 
Route::get('/get_customer_visit_subregion/{region}', [CustomerVisitReportController::class, 'get_subregion'])
->name('get_customer_visit_subregion'); 

//Route::get('/get_customer_visit_distributor/{subregion}', [CustomerVisitReportController::class, 'get_distributor'])->name('get_customer_visit_distributor'); 

Route::get('/get_customer_visit_warehouse/{sub_region}', [CustomerVisitReportController::class, 'get_warehouse'])
->name('get_customer_visit_warehouse');

Route::get('/get_customer_visit_route/{warehouse}', [CustomerVisitReportController::class, 'get_route'])
->name('get_customer_visit_route'); 

Route::post('/customer_visit_report_export', [CustomerVisitReportController::class, 'export'])->name('customer_visit_report_export'); 

//Finance -> Advance Payment
Route::get('/finance_advance_payment_list_ajax', [FinanceAdvancePaymentController::class, 'finance_advance_payment_list_ajax'])->name('finance_advance_payment_list_ajax');
Route::get('/finance_advance_payment_list', [FinanceAdvancePaymentController::class, 'list'])->name('finance_advance_payment_list');
Route::get('/finance_advance_payment', [FinanceAdvancePaymentController::class, 'add'])->name('finance_advance_payment');
Route::post('/finance_advance_payment_store', [FinanceAdvancePaymentController::class, 'save'])->name('finance_advance_payment_store');
Route::get('/finance_advance_payment/{id}',[FinanceAdvancePaymentController::class, 'edit'])->name('finance_advance_payment_edit');
Route::get('/finance_advance_payment_view/{id}',[FinanceAdvancePaymentController::class, 'view'])->name('finance_advance_payment_view');
Route::get('/finance_advance_payment_approval/{id}', [FinanceAdvancePaymentController::class, 'approval'])->name('finance_advance_payment_approval');
Route::post('/cancel_finance_advance_payment', [FinanceAdvancePaymentController::class, 'cancel_finance_advance_payment'])->name('cancel_finance_advance_payment');

//Route::get('/get_warehousename_filter_expense/{id}/{warehouse_url}', [FinanceAdvancePaymentController::class, 'get_warehousename_filter_expense'])->name('get_warehousename_filter_expense');

// Cash Deposit  CashDepositController
Route::get('/list_cash_deposit_ajax', [CashDepositController::class, 'list_cash_deposit_ajax'])->name('list_cash_deposit_ajax');
Route::get('/cash_deposit_list', [CashDepositController::class, 'list'])->name('cash_deposit_list');
Route::get('/myModal_cash/{id}', [CashDepositController::class, 'myModal_cash'])->name('myModal_cash');
Route::get('/modal_cash_approval/{id}', [CashDepositController::class, 'modal_cash_approval'])->name('modal_cash_approval'); 
Route::get('/myModal_cancel/{id}', [CashDepositController::class, 'myModal_cancel'])->name('myModal_cancel');
Route::post('/myModal_cancels', [CashDepositController::class, 'myModal_cancels'])->name('myModal_cancels');

//route order report

//routeorderreport
Route::get('/stock_out_report_list',[RouteOrderReportController::class,'list'])->name('stock_out_report_list');
Route::get('/get_route_order_report_subregions/{id}',[RouteOrderReportController::class,'get_subregion_datas'])->name('get_route_order_report_subregions');  

Route::get('/get_route_order_report_warehouses/{id}',[RouteOrderReportController::class,'get_warehouse_datas'])->name('get_route_order_report_warehouses');  
   
Route::get('/get_route_order_report_customers/{id}/{customeradd}',[RouteOrderReportController::class,'get_customer_datas'])->name('get_route_order_report_customers');  
  
Route::post('/get_route_transaction_sales_reports/{report_with}/{region}/{subregion}/{route}/{fromdate}/{todate}', [RouteOrderReportController::class, 'get_route_transaction_sales_reports'])->name('get_route_transaction_sales_reports');    
 
/* 
Route::post('/get_route_transaction_sales_report/{report_with}/{region}/{subregion}/{route}/{fromdate}/{todate}', [RouteTransactionSalesInvoiceReportController::class, 'get_route_transaction_sales_report'])->name('get_route_transaction_sales_report');   
  */
 Route::post('/route_order_report_excel_export',[RouteOrderReportController::class,'route_order_report_excel_export'])->name('route_order_report_excel_export');     
 Route::post('/get_order_report_pop/{invoice_no}/{fromdate}/{todate}',[RouteOrderReportController::class,'get_order_report_pop'])->name('get_order_report_pop');  
   
//
//

//Report ->   RouteSuccessRateReportController
Route::get('/route_success_rate_report_list', [RouteSuccessRateReportController::class, 'list'])->name('route_success_rate_report_list'); 
// Route::get('/sales_by_volume_report_list', [RouteSuccessRateReportController::class, 'sales_volume_list'])->name('sales_by_volume_report_list'); 
Route::get('/sales_by_value_report_list', [RouteSuccessRateReportController::class, 'sales_value_list'])->name('sales_by_value_report_list'); 
 
Route::get('/get_sales_subregion/{region}', [RouteSuccessRateReportController::class, 'get_sales_subregion'])->name('get_sales_subregion'); 
Route::get('/get_sales_warehouse/{sub_region}', [RouteSuccessRateReportController::class, 'get_sales_warehouse'])->name('get_sales_warehouse');
Route::get('/get_route_sales/{warehouse}', [RouteSuccessRateReportController::class, 'get_route_sales'])->name('get_route_sales'); 
Route::get('/get_salesman/{id}', [RouteSuccessRateReportController::class, 'get_salesman_data'])->name('get_salesman'); 
Route::get('/get_return_sales_report_pop/{fromdate}/{todate}/{region}', [RouteSuccessRateReportController::class, 'get_return_sales_report_pop'])->name('get_return_sales_report_pop');
Route::get('/get_route_regionreturn_quntity_sales_report_pop/{fromdate}/{todate}/{region}', [RouteSuccessRateReportController::class, 'get_regionreturn_quntity_sales_report_pop'])->name('get_route_regionreturn_quntity_sales_report_pop');
Route::get('/get_subregionreturn_sales_report_pop/{fromdate}/{todate}/{subregion}', [RouteSuccessRateReportController::class, 'get_subregionreturn_sales_report_pop'])->name('get_subregionreturn_sales_report_pop'); 
Route::get('/get_route_subregionreturn_quantity_sales_report_pop/{fromdate}/{todate}/{subregion}', [RouteSuccessRateReportController::class, 'get_subregionreturn_quantity_sales_report_pop'])->name('get_route_subregionreturn_quantity_sales_report_pop'); 
Route::get('/get_warehousereturn_sales_report_pop/{fromdate}/{todate}/{warehouse}', [RouteSuccessRateReportController::class, 'get_warehousereturn_sales_report_pop'])->name('get_warehousereturn_sales_report_pop'); 
Route::get('/get_route_warehousereturn_quantity_sales_report_pop/{fromdate}/{todate}/{warehouse}', [RouteSuccessRateReportController::class, 'get_warehousereturn_quantity_sales_report_pop'])->name('get_route_warehousereturn_quantity_sales_report_pop');
  
Route::get('/get_routereturn_sales_report_pop/{fromdate}/{todate}/{route}', [RouteSuccessRateReportController::class, 'get_routereturn_sales_report_pop'])->name('get_routereturn_sales_report_pop'); 
Route::get('/get_route_routereturn_quantity_sales_report_pop/{fromdate}/{todate}/{route}', [RouteSuccessRateReportController::class, 'get_routereturn_quantity_sales_report_pop'])->name('get_route_routereturn_quantity_sales_report_pop');
 
Route::get('/get_route_materialwise_quntity_sales_report_pop/{fromdate}/{todate}/{warehouse}/{material}/{reprt_selection}/{slug}', [RouteSuccessRateReportController::class, 'get_route_materialwise_quntity_sales_report_pop'])->name('get_route_materialwise_quntity_sales_report_pop'); 

Route::get('/get_route_success_report/{region}/{subregion}/{warehouse}/{route}/{fromdate}/{todate}', [RouteSuccessRateReportController::class, 'get_route_success_report'])->name('get_route_success_report');

Route::post('/route_success_rate_report_export/', [RouteSuccessRateReportController::class, 'route_success_rate_report_export'])->name('route_success_rate_report_export');
Route::get('/get_data_route_coverage_popup/{fromdate}/{todate}/{cov_id}/{route}/{region}/{subregion}', [RouteSuccessRateReportController::class, 'get_data_route_coverage_popup'])->name('get_data_route_coverage_popup'); 

//Asset Master Report Controller
Route::get('/asset_master_report_list',[AssetMasterReportController::class,'list'])->name('asset_master_report_list');
Route::get('/asset_master_data/{asset_class_id}/{asset_category_id}',[AssetMasterReportController::class,'asset_master_data'])->name('asset_master_data');
Route::get('/asset_master_status/{asset_id}',[AssetMasterReportController::class,'asset_master_status'])->name('asset_master_status');
Route::get('/get_data_asset/{asset_class_id}/{asset_category_id}/{asset_id}/{asset_status_id}',[AssetMasterReportController::class,'get_data_asset'])->name('get_data_asset');
Route::post('/asset_master_export', [AssetMasterReportController::class, 'asset_master_export'])->name('asset_master_export');
Route::post('/asset_master_pdf', [AssetMasterReportController::class, 'asset_master_pdf'])->name('asset_master_pdf');


Route::get('/asset_by_location_report_list',[AssetByLocationReportController::class,'index'])->name('asset_by_location_report_list');
Route::get('/get_data_asset_location/{asset_location_id}/{asset_category_id}',[AssetByLocationReportController::class,'get_data_asset_location'])->name('get_data_asset_location');

Route::get('/asset_employee_report_list',[AssetEmployeeReportController::class,'index'])->name('asset_employee_report_list');
Route::get('/get_data_employee/{asset_location_id}/{asset_category_id}',[AssetEmployeeReportController::class,'get_data_employee'])->name('get_data_employee');

Route::get('/asset_sites_report_list',[AssetSitesReportController::class,'index'])->name('asset_sites_report_list');
Route::get('/get_data_sites/{asset_location_id}/{asset_category_id}',[AssetSitesReportController::class,'get_data_sites'])->name('get_data_sites');

 
Route::get('/asset_dashboard',[AssetDashboardController::class,'index'])->name('asset_dashboard');
Route::get('/asset_by_check_out_report_list',[AssetCheckOutReportController::class,'index'])->name('asset_by_check_out_report_list');
Route::get('/get_assign_name/{id}',[AssetCheckOutReportController::class,'get_assign_name'])->name('get_assign_name');
Route::post('/get_all_reservation_data/{assigned_to_id}',[AssetCheckOutReportController::class,'get_all_reservation_data'])->name('get_all_reservation_data');
 

// Purchase Info Record Controller

Route::get('/purchase_info_record', [PurchaseInfoRecordController::class, 'add'])->name('purchase_info_record');
Route::post('/purchase_store_info', [PurchaseInfoRecordController::class, 'save'])->name('purchase_store_info');
Route::get('/purchase_info_record_list_ajax', [PurchaseInfoRecordController::class, 'purchase_info_record_list_ajax'])->name('purchase_info_record_list_ajax');
Route::get('/purchase_info_record_list', [PurchaseInfoRecordController::class, 'list'])->name('purchase_info_record_list');
Route::get('/purchase_info_record_view/{id}', [PurchaseInfoRecordController::class, 'view'])->name('purchase_info_record_view');  
Route::get('/purchase_info_suppler_details/{id}', [PurchaseInfoRecordController::class, 'purchase_info_suppler_details'])->name('purchase_info_suppler_details'); 


Route::get('/currency_conversion_list', [CurrencyConversionController::class, 'list'])->name('currency_conversion_list');
Route::get('/currency_conversion', [CurrencyConversionController::class, 'add'])->name('currency_conversion');
Route::get('notation/{id}', [CurrencyConversionController::class, 'notation'])->name('notation');
Route::get('/get_currency', [CurrencyConversionController::class, 'get_currency'])->name('get_currency');
Route::get('/currency_list_ajaxss', [CurrencyConversionController::class, 'currency_list_ajaxss'])->name('currency_list_ajaxss');
Route::post('/currency_conversion_store', [CurrencyConversionController::class, 'save'])->name('currency_conversion_store');


//Project Expneses Controller
Route::get('/project_expenses_list_ajax', [ProjectExpnesesController::class, 'project_expenses_list_ajax'])->name('project_expenses_list_ajax'); 
Route::get('/project_expenses_list', [ProjectExpnesesController::class, 'list'])->name('project_expenses_list');
Route::get('/project_expenses', [ProjectExpnesesController::class, 'add'])->name('project_expenses');
Route::get('/project_expenses/{id}', [ProjectExpnesesController::class, 'edit'])->name('project_expenses_edit');
Route::get('/project_expenses_view/{id}', [ProjectExpnesesController::class, 'view'])->name('project_expenses_view');
Route::get('/project_expenses_approval/{id}', [ProjectExpnesesController::class, 'project_expenses_approval'])->name('project_expenses_approval');
Route::post('/project_expenses_store', [ProjectExpnesesController::class, 'save'])->name('project_expenses_store');
Route::post('/cancel_project', [ProjectExpnesesController::class, 'cancel_project'])->name('cancel_project');


Route::get('/project_task_list', [ProjectTaskController::class, 'index'])->name('project_task_list');
Route::get('/project_task', [ProjectTaskController::class, 'add'])->name('project_task');
Route::get('/project_task_edit/{id}', [ProjectTaskController::class, 'edit'])->name('project_task_edit');
Route::get('/project_task_view/{id}', [ProjectTaskController::class, 'view'])->name('project_task_view');
Route::get('/get_phasewise_task/{project}', [ProjectTaskController::class, 'get_phasewise_task'])->name('get_phasewise_task');
Route::get('/get_project_phase/{id}', [ProjectTaskController::class, 'get_project_phase'])->name('get_project_phase');
Route::get('/project_task_list_ajax', [ProjectTaskController::class, 'project_task_list_ajax'])->name('project_task_list_ajax'); 
Route::get('/get_assign_data', [ProjectTaskController::class, 'get_assign_data'])->name('get_assign_data'); 
Route::post('/project_task_store', [ProjectTaskController::class, 'save'])->name('project_task_store');
Route::get('/project_comment_popup/{row_id}/{phase_id}/{detials_id}', [ProjectTaskController::class, 'project_comment_popup'])->name('project_comment_popup');
Route::get('/save_review/{phase_id}/{project_id}/{task_id}/{comment_name}/{user_id}', [ProjectTaskController::class, 'save_review'])->name('save_review');
Route::post('/commentstore', [ProjectTaskController::class, 'commentstore'])->name('commentstore');


//BillOfMaterialController
Route::get('/manufacturing_bomList', [BillOfMaterialController::class, 'list'])->name('manufacturing_bomList');
Route::get('/bill_of_material_list_ajax', [BillOfMaterialController::class, 'bill_of_material_list_ajax'])->name('bill_of_material_list_ajax'); 
Route::get('/manufacturing_bomAdd',[BillOfMaterialController::class, 'add'])->name('manufacturing_bomAdd');
Route::get('/manufacturing_bomEdit/{id}',[BillOfMaterialController::class, 'edit'])->name('manufacturing_bomEdit');
Route::post('/bill_of_material',[BillOfMaterialController::class, 'save'])->name('bill_of_material');
Route::get('/manufacturing_bomView/{id}',[BillOfMaterialController::class, 'view'])->name('manufacturing_bomView');   
Route::get('/get_maintnace_request_data/{id}',[BillOfMaterialController::class, 'get_maintnace_request_data'])->name('get_maintnace_request_data');   
Route::get('/get_spare_part_work_order',[BillOfMaterialController::class, 'get_spare_part_work_order'])->name('get_spare_part_work_order'); 
Route::get('/bill_of_material_pdf/{id}',[BillOfMaterialController::class, 'work_order_pdf'])->name('bill_of_material_pdf'); 
 
Route::get('/get_material_uom/{material_id}',[BillOfMaterialController::class, 'get_material_uom'])->name('get_material_uom'); 
Route::get('/get_routing_data/{id}',[BillOfMaterialController::class, 'routing_details'])->name('get_routing_data'); 
Route::get('/row_bill_of_materials', [BillOfMaterialController::class, 'get_materials'])->name('row_bill_of_materials');
  

//Project Employees Form 
Route::get('project_employees_list',[ProjectEmployeesController::class,'list'])->name('project_employees_list');
Route::get('project_employees',[ProjectEmployeesController::class,'add'])->name('project_employees');
Route::get('project_employees/{id}',[ProjectEmployeesController::class,'edit'])->name('edit_project_employees');
Route::get('employees_master_project_list_ajax',[ProjectEmployeesController::class,'employees_master_project_list_ajax'])->name('employees_master_project_list_ajax');
Route::get('get_emp_project_city/{id}/{for_edit}',[ProjectEmployeesController::class,'get_emp_project_city'])->name('get_emp_project_city');
Route::post('project_emp_store',[ProjectEmployeesController::class,'save'])->name('project_emp_store');
Route::get('project_employees_del/{id}',[ProjectEmployeesController::class,'del'])->name('project_employees_del');
Route::get('project_employees_view/{id}',[ProjectEmployeesController::class,'view'])->name('project_employees_view');

//Project Location 
Route::get('/project_location_list',[ProjectLocationController::class, 'list'])->name('project_location_list');
Route::post('/project_location_save',[ProjectLocationController::class, 'save'])->name('project_location_save');
Route::get('/project_location',[ProjectLocationController::class, 'add'])->name('project_location');
Route::get('/project_location/{id}', [ProjectLocationController::class, 'edit'])->name('project_location/{id}');
Route::get('/location_project_ajax_list',[ProjectLocationController::class, 'location_project_ajax_list'])->name('location_project_ajax_list');



//batch setup
Route::get('/batch_setup',[BatchsetupController::class, 'index'])->name('batch_setup');
Route::post('/batch_setup_save',[BatchsetupController::class, 'save'])->name('batch_setup_save');
Route::get('/batch_setup_list',[BatchsetupController::class, 'list'])->name('batch_setup_list');
Route::get('/batch_setup_ajax_list',[BatchsetupController::class, 'batch_setup_ajax_list'])->name('batch_setup_ajax_list');
Route::get('/add_batch_setup',[BatchsetupController::class, 'create'])->name('add_batch_setup');
Route::get('/edit_batch_setup/{id}',[BatchsetupController::class, 'edit'])->name('edit_batch_setup');
Route::get('/view_batch_setup/{id}',[BatchsetupController::class, 'view_batch_setup'])->name('view_batch_setup');

Route::post('/create_save',[BatchsetupController::class, 'create_save'])->name('create_save');
// Purchase requisition Controller

Route::get('/purchase_requisition', [PurchaseRequisitionController::class, 'add'])->name('purchase_requisition');
Route::get('/purchase_requisition_edit/{id}', [PurchaseRequisitionController::class, 'edit'])->name('purchase_requisition_edit');
Route::post('/purchase_store_requisition', [PurchaseRequisitionController::class, 'save'])->name('purchase_store_requisition');
Route::get('/purchase_requisition_list_ajax', [PurchaseRequisitionController::class, 'purchase_requisition_list_ajax'])->name('purchase_requisition_list_ajax');
Route::get('/purchase_requisition_list', [PurchaseRequisitionController::class, 'list'])->name('purchase_requisition_list');
Route::get('/purchase_requisition_view/{id}', [PurchaseRequisitionController::class, 'view'])->name('purchase_requisition_view'); 
Route::post('/get_cancel_purchase_requisition', [PurchaseRequisitionController::class, 'close_pop'])->name('get_cancel_purchase_requisition');   
Route::get('/purchaserequisition_get_tin_no/{id}', [PurchaseRequisitionController::class, 'requisition_get_supplier_tin'])->name('purchaserequisition_get_tin_no'); 
Route::get('/get_supplier_type/{id}', [PurchaseRequisitionController::class, 'get_supplier_type'])->name('get_supplier_type'); 
Route::get('/get_supplier_data_edit/{id}', [PurchaseRequisitionController::class, 'get_supplier_data_edit'])->name('get_supplier_data_edit'); 
Route::get('/purchase_material_alt_packing_size/{id}/{val}', [PurchaseRequisitionController::class, 'get_material_alt_packing_size'])->name('purchase_material_alt_packing_size');
Route::get('/purchase_material_vat/{id}', [PurchaseRequisitionController::class, 'material_vat'])->name('purchase_material_vat');
Route::get('/purchase_material_excise/{id}', [PurchaseRequisitionController::class, 'company_get_material_excise'])->name('purchase_material_excise');
Route::get('/purchase_material_price/{uom}/{mat}/{dist_id}', [PurchaseRequisitionController::class, 'get_material_price'])->name('purchase_material_price');
Route::get('/purchase_material_detailsUom/{id}/{row}', [PurchaseRequisitionController::class, 'get_material_detailsUom'])->name('purchase_material_detailsUom');
Route::get('/purchase_export/{id}', [PurchaseRequisitionController::class, 'purchase_export'])->name('purchase_export'); 
Route::get('/purchase_export_pdf/{id}', [PurchaseRequisitionController::class, 'purchase_export_pdf'])->name('purchase_export_pdf');
Route::post('/cancel_p_requisitions', [PurchaseRequisitionController::class, 'cancel_p_requisitions'])->name('cancel_p_requisitions');
Route::get('/p_requisition_approval/{id}', [PurchaseRequisitionController::class, 'approval'])->name('p_requisition_approval');
Route::get('/update_details_quation_toggle/{id}/{value}/{rfq_id}', [PurchaseRequisitionController::class, 'update_details_quation_toggle'])->name('update_details_quation_toggle');
Route::get('/get_material_purchase_requisition', [PurchaseRequisitionController::class, 'get_material_requisition'])->name('get_material_purchase_order');
Route::get('/check_stock_availbility_show/{warehouse}/{material_id}/{row}', [PurchaseRequisitionController::class, 'check_stock_availbility_show'])->name('check_stock_availbility_show');
 
//Project Location 
Route::get('/routing_list',[RoutingController::class, 'list'])->name('routing_list');
Route::post('/routing_save',[RoutingController::class, 'save'])->name('routing_save');
Route::get('/routing',[RoutingController::class, 'add'])->name('routing');
Route::get('/routing_edit/{id}', [RoutingController::class, 'edit'])->name('routing_edit/{id}');
Route::get('/routing_view/{id}', [RoutingController::class, 'view'])->name('routing_view/{id}');
Route::get('/get_workcenter_id/{id}', [RoutingController::class, 'get_workcenter_id'])->name('get_workcenter_id/{id}');
Route::get('/get_workcenter_data/{id}', [RoutingController::class, 'get_workcenter_data'])->name('get_workcenter_data/{id}');
Route::get('/routing_ajax_list',[RoutingController::class, 'routing_ajax_list'])->name('routing_ajax_list');
Route::get('/get_workcenter_description/{operation}', [RoutingController::class, 'get_workcenter_description'])->name('get_workcenter_description/{id}');
Route::get('/get_workcenter_overhead_cost/{operation}', [RoutingController::class, 'get_workcenter_overhead_cost'])->name('get_workcenter_overhead_cost');
Route::get('/get_workcenter_overhead_cost112/{operation}', [RoutingController::class, 'get_workcenter_overhead_cost112'])->name('get_workcenter_overhead_cost112');
Route::get('/get_workcenter_overhead_cost11/{operation}', [RoutingController::class, 'get_workcenter_overhead_cost11'])->name('get_workcenter_overhead_cost11');

 
Route::get('/production_order_list',[ProductionOrderController::class, 'index'])->name('production_order_list');
Route::post('/production_order_save',[ProductionOrderController::class, 'save'])->name('production_order_save');
Route::get('/production_order',[ProductionOrderController::class, 'add'])->name('production_order');
Route::get('/production_order_edit/{id}', [ProductionOrderController::class, 'edit'])->name('production_order_edit/{id}');
Route::get('/production_order_view/{id}', [ProductionOrderController::class, 'view'])->name('production_order_view/{id}');
Route::get('/get_bill_of_material/{id}', [ProductionOrderController::class, 'get_bill_of_material'])->name('get_bill_of_material/{id}');
Route::get('/get_shelf_days_of_material/{date}/{id}', [ProductionOrderController::class, 'get_shelf_days_of_material'])->name('get_shelf_days_of_material');
Route::get('/get_work_center_data/{id}', [ProductionOrderController::class, 'get_work_center_data'])->name('get_work_center_data/{id}');
Route::get('/get_materials_data12/{production_unit}/{bill_of_material}/{qty_to_produced}', [ProductionOrderController::class, 'get_materials_data12'])->name('get_materials_data12/{id}');
Route::get('/get_operation_cost_data/{production_unit}/{bill_of_material}/{qty_to_produced}/{work_center_id}', [ProductionOrderController::class, 'get_operation_cost_data'])->name('get_operation_cost_data/{id}');
Route::get('/get_routing_data12/{production_unit}/{bill_of_material}', [ProductionOrderController::class, 'get_routing_data12'])->name('get_routing_data12/{id}');
Route::get('/production_order_ajax_list',[ProductionOrderController::class, 'production_order_ajax_list'])->name('production_order_ajax_list');
Route::post('/status_change_production_order', [ProductionOrderController::class, 'status_change_production_order'])->name('status_change_production_order');
Route::get('/get_bill_material_uom/{product}', [ProductionOrderController::class, 'get_bill_material_uom'])->name('get_bill_material_uom');
Route::get('/Damaged_Percentage/{id}', [ProductionOrderController::class, 'Damaged_Percentage'])->name('Damaged_Percentage');

Route::get('/fg_confirmation_list',[FGController::class, 'index'])->name('fg_confirmation_list');
Route::get('/fg_ajax_list',[FGController::class, 'fg_ajax_list'])->name('fg_ajax_list');
Route::post('/fg_confirmation_save',[FGController::class, 'save'])->name('fg_confirmation_save');
Route::get('/fg_confirmation_add',[FGController::class, 'add'])->name('fg_confirmation_add');
Route::get('/fg_confirmation_view/{id}', [FGController::class, 'view'])->name('fg_confirmation_view');
Route::get('/fg_confirmation_edit/{id}', [FGController::class, 'edit'])->name('fg_confirmation_edit');
Route::get('/get_product_data/{id}', [FGController::class, 'get_product_data'])->name('get_product_data');
Route::get('/get_fg_confirmation/{id}', [FGController::class, 'get_fg_confirmation'])->name('get_fg_confirmation');
Route::get('/get_quality_confirmation/{id}', [FGController::class, 'get_quality_confirmation'])->name('get_quality_confirmation');
Route::get('/get_batch_details/{id}', [FGController::class, 'get_batch_details'])->name('get_batch_details');
Route::get('/get_fg_confirmation_detyail/{id}', [FGController::class, 'get_fg_confirmation_detyail'])->name('get_fg_confirmation_detyail');
Route::get('/get_fg_confirmation_detyail_uom/{id}', [FGController::class, 'get_fg_confirmation_detyail_uom'])->name('get_fg_confirmation_detyail_uom');
Route::get('/get_fg_confirmation_detyail_netweight/{id}', [FGController::class, 'get_fg_confirmation_detyail_netweight'])->name('get_fg_confirmation_detyail_netweight');
Route::get('/get_fg_confirmation_manufacturing/{production_id}/{id}', [FGController::class, 'get_fg_confirmation_manufacturing'])->name('get_fg_confirmation_manufacturing');
Route::get('/get_shelf_days_of_material_confirmation/{production_id}/{id}', [FGController::class, 'get_shelf_days_of_material_confirmation'])->name('get_shelf_days_of_material_confirmation');
Route::get('/get_fg_confirmation_detyail_material/{id}', [FGController::class, 'get_fg_confirmation_detyail_material'])->name('get_fg_confirmation_detyail_material');
Route::get('/get_popup_material_detyail', [FGController::class, 'get_popup_material_detyail'])->name('get_popup_material_detyail');
Route::get('/get_popup_uom_detyail/{id}', [FGController::class, 'get_popup_uom_detyail'])->name('get_popup_uom_detyail');
Route::get('/get_material_popup_data/{id}/{header_id}', [FGController::class, 'get_material_popup_data'])->name('get_material_popup_data');
   

Route::get('/fg_stock_confirmation_list',[FGStockController::class, 'index'])->name('fg_stock_confirmation_list');
Route::get('/fg_stock_ajax_list',[FGStockController::class, 'fg_stock_ajax_list'])->name('fg_stock_ajax_list');
Route::get('/fg_stock_confirmation_view/{id}', [FGStockController::class, 'view'])->name('fg_stock_confirmation_view');
Route::get('/fg_stock_confirmation_approval/{id}', [FGStockController::class, 'approval'])->name('fg_stock_confirmation_approval');
Route::get('/get_material_popup_stock_data/{id}/{header_id}', [FGStockController::class, 'get_material_popup_stock_data'])->name('get_material_popup_stock_data');
Route::post('/cancel_fg_stock_confirmation', [FGStockController::class, 'cancel_fg_stock_confirmation'])->name('cancel_fg_stock_confirmation');
 

Route::get('/project_overview', [ProjectTaskOverviewController::class, 'index'])->name('project_overview');
Route::get('/get_phasewise_taskdata/{project}', [ProjectTaskOverviewController::class, 'get_phasewise_taskdata'])->name('get_phasewise_taskdata');
Route::get('/get_projectdetails_taskdata/{project}', [ProjectTaskOverviewController::class, 'get_projectdetails_taskdata'])->name('get_projectdetails_taskdata');
Route::get('/get_grn_taskdata/{project}', [ProjectTaskOverviewController::class, 'get_grn_taskdata'])->name('get_grn_taskdata');
Route::get('/get_payment_taskdata/{project}', [ProjectTaskOverviewController::class, 'get_payment_taskdata'])->name('get_payment_taskdata');
Route::get('/get_expense_taskdata/{project}', [ProjectTaskOverviewController::class, 'get_expense_taskdata'])->name('get_expense_taskdata');
Route::get('/get_purchase_return_taskdata/{project}', [ProjectTaskOverviewController::class, 'get_purchase_return_taskdata'])->name('get_purchase_return_taskdata');
Route::get('/project_comment_popuptask/{row_id}/{phase_id}/{detials_id}', [ProjectTaskOverviewController::class, 'project_comment_popuptask'])->name('project_comment_popuptask');
Route::get('/get_phasewise_popdatagrn/{id}/{po_id}', [ProjectTaskOverviewController::class, 'get_phasewise_popdatagrn'])->name('get_phasewise_popdatagrn');
Route::get('/save_reviewtask/{phase_id}/{project_id}/{task_id}/{comment_name}/{user_id}', [ProjectTaskOverviewController::class, 'save_reviewtask'])->name('save_reviewtask');

Route::get('/project_summery_report', [ProjectSummeryReportController::class, 'index'])->name('project_summery_report');
Route::get('/get_project_summery_report/{project}', [ProjectSummeryReportController::class, 'get_project_summery_report'])->name('get_project_summery_report');
Route::get('/get_expense_summery_report/{project}', [ProjectSummeryReportController::class, 'get_expense_summery_report'])->name('get_expense_summery_report');
Route::get('/get_summery_report_supplier_payment/{project}', [ProjectSummeryReportController::class, 'get_summery_report_supplier_payment'])->name('get_summery_report_supplier_payment');
Route::get('/get_supplier_payment_overdue/{project}', [ProjectSummeryReportController::class, 'get_supplier_payment_overdue'])->name('get_supplier_payment_overdue');
Route::get('/get_project_cost_overview/{project}', [ProjectSummeryReportController::class, 'get_project_cost_overview'])->name('get_project_cost_overview');
Route::get('/project_summery_report_pdf/{project}', [ProjectSummeryReportController::class, 'project_summery_report_pdf'])->name('project_summery_report_pdf');


//purchase quotation
Route::get('/purchase_quotation_list_ajax', [PurchasequotationController::class, 'purchase_quotation_list_ajax'])->name('purchase_quotation_list_ajax');
Route::get('/purchase_quotation_list', [PurchasequotationController::class, 'index'])->name('purchase_quotation_list');
Route::get('/purchase_quatation', [PurchasequotationController::class, 'add'])->name('purchase_quatation');
Route::get('/purchase_quatation_view/{id}', [PurchasequotationController::class, 'view'])->name('purchase_quatation_view'); 

Route::get('/purchase_quatation_edit/{id}', [PurchasequotationController::class, 'edit'])->name('purchase_quatation_edit'); 
Route::get('/purchase_quatation/{requisition}/{flag}', [PurchasequotationController::class, 'get_requisition_pq'])->name('purchase_quatations');
Route::post('/purchase_store_quatation', [PurchasequotationController::class, 'save'])->name('purchase_store_quatation');
Route::get('/p_quatation_approval/{id}', [PurchasequotationController::class, 'p_quatation_approval'])->name('p_quatation_approval'); 
Route::post('/cancel_p_quatation', [PurchasequotationController::class, 'cancel_p_quatation'])->name('cancel_p_quatation'); 


Route::get('/shift_schedule_list_ajax', [SiftScheduleController::class, 'shift_schedule_list_ajax'])->name('shift_schedule_list_ajax');
Route::get('/shift_schedule_list', [SiftScheduleController::class, 'list'])->name('shift_schedule_list');
Route::get('/shift_schedule', [SiftScheduleController::class, 'add'])->name('shift_schedule');
Route::post('/shift_schedule_post', [SiftScheduleController::class, 'save'])->name('shift_schedule_post');
Route::get('/shift_schedule_edit/{id}', [SiftScheduleController::class, 'edit'])->name('shift_schedule_edit');
Route::get('/shift_schedule_view/{id}', [SiftScheduleController::class, 'view'])->name('shift_schedule_view');
 
//HR org stru
Route::get('/hr_org_structure', [HrOrgStructureController::class, 'add'])->name('hr_org_structure'); 
Route::post('/hr_org_structure_store', [HrOrgStructureController::class, 'store'])->name('hr_org_structure_store'); 
Route::get('/hr_org_structure_list', [HrOrgStructureController::class, 'list'])->name('hr_org_structure_list');  
Route::get('/hr_org_list_ajax', [HrOrgStructureController::class, 'hrOrgListAjax1'])->name('hr_org_list_ajax');
Route::get('/hr_org_structure/{id}', [HrOrgStructureController::class, 'edit'])->name('hr_org_structure_form_edit'); 
Route::get('/hr_org_structure_del/{id}', [HrOrgStructureController::class, 'del'])->name('hr_org_structure_del'); 
 Route::get('/hr_org_structure_view', [HrOrgStructureController::class, 'graph'])->name('hr_org_structure_view'); 


  
//HR Department
Route::get('/hr_department', [HRdepartmentController::class, 'add'])->name('hr_department');
Route::get('/hr_department/{id}', [HRdepartmentController::class, 'edit'])->name('hr_department/{id}');
Route::post('/hr_department_save', [HRdepartmentController::class, 'save'])->name('hr_department_save');
Route::get('/hr_ajax_list', [HRdepartmentController::class, 'hr_ajax_list'])->name('hr_ajax_list');
Route::get('/hr_department_list', [HRdepartmentController::class, 'list'])->name('hr_department_list');

    
//HR Designation
Route::get('/designation', [DesignationController::class, 'add'])->name('designation');
Route::get('/designation/{id}', [DesignationController::class, 'edit'])->name('designation/{id}');
Route::post('/designation_save', [DesignationController::class, 'save'])->name('designation_save');
Route::get('/designation_ajax_list', [DesignationController::class, 'designation_ajax_list'])->name('designation_ajax_list');
Route::get('/designation_department_list', [DesignationController::class, 'list'])->name('designation_department_list');
Route::get('/designation_view/{id}', [DesignationController::class, 'view'])->name('designation_view');



  
//HR Grade
Route::get('/grade', [GradeController::class, 'add'])->name('grade');
Route::get('/grade/{id}', [GradeController::class, 'edit'])->name('grade/{id}');
Route::post('/grade_save', [GradeController::class, 'save'])->name('grade_save');
Route::get('/grade_ajax_list', [GradeController::class, 'grade_ajax_list'])->name('grade_ajax_list');
Route::get('/grade_department_list', [GradeController::class, 'list'])->name('grade_department_list');
Route::get('/grade_view/{id}', [GradeController::class, 'view'])->name('grade_view');


//tax setup
Route::get('/tax_setup_list', [TaxSetupController::class, 'list'])->name('tax_setup_list');
Route::get('/tax_setup_list_ajax', [TaxSetupController::class, 'tax_setup_list_ajax'])->name('tax_setup_list_ajax');
Route::get('/tax_setup_add', [TaxSetupController::class, 'add'])->name('tax_setup_add');
Route::post('/tax_setup_store', [TaxSetupController::class, 'save'])->name('tax_setup_store');
Route::post('/tax_setup_edit_store', [TaxSetupController::class, 'edit_save'])->name('tax_setup_edit_store');
Route::get('/tax_setup_view/{id}', [TaxSetupController::class, 'view'])->name('tax_setup_view');
Route::get('/tax_setup_edit/{id}', [TaxSetupController::class, 'edit'])->name('tax_setup_edit');
  
//Leave Type     
Route::get('/leave_type_list', [LeaveTypeController::class, 'list'])->name('leave_type_list');
Route::get('/leave_type_list_ajax', [LeaveTypeController::class, 'leave_type_list_ajax'])->name('leave_type_list_ajax');
Route::get('/leave_type_add', [LeaveTypeController::class, 'add'])->name('leave_type_add');
Route::get('/leave_type_edit/{id}', [LeaveTypeController::class, 'edit'])->name('leave_type_edit');
Route::post('/leave_type_store', [LeaveTypeController::class, 'save'])->name('leave_type_store');
Route::get('/leave_type_emp/{id}/{emp_id}', [LeaveTypeController::class, 'leave_type_emp'])->name('leave_type_emp');

//Leave Application 
Route::get('/leave_application_list', [LeaveApplicationController::class, 'list'])->name('leave_application_list');
Route::get('/leave_application_list_ajax', [LeaveApplicationController::class, 'leave_application_list_ajax'])->name('leave_application_list_ajax');   
Route::get('/leave_application_add', [LeaveApplicationController::class, 'add'])->name('leave_application_add');
Route::get('/leave_application_edit/{id}', [LeaveApplicationController::class, 'edit'])->name('leave_application_edit');
Route::get('/leave_application_view/{id}', [LeaveApplicationController::class, 'view'])->name('leave_application_view');
Route::post('/leave_application_store', [LeaveApplicationController::class, 'save'])->name('leave_application_store');
Route::get('/get_employee_data_name/{id}', [LeaveApplicationController::class, 'get_employee_data_name'])->name('get_employee_data_name');
Route::get('/get_employee_name_bal/{employee}/{leave_id}', [LeaveApplicationController::class, 'get_employee_name_bal'])->name('get_employee_name_bal');


  //HR Earning Deduction
Route::get('/Earning_Deduction', [EarningdeductionController::class, 'add'])->name('Earning_Deduction');
Route::get('/Earning_Deduction/{id}', [EarningdeductionController::class, 'edit'])->name('Earning_Deduction/{id}');
Route::post('/Earning_Deduction_save', [EarningdeductionController::class, 'save'])->name('Earning_Deduction_save');
Route::get('/Earning_Deduction_ajax_list', [EarningdeductionController::class, 'Earning_Deduction_ajax_list'])->name('Earning_Deduction_ajax_list');
Route::get('/Earning_Deduction_list', [EarningdeductionController::class, 'list'])->name('Earning_Deduction_list');

Route::get('/holiday_calendar_list', [HolidayCalendarController::class, 'list'])->name('holiday_calendar_list');
Route::get('/holiday_calendar_list_ajax', [HolidayCalendarController::class, 'holiday_calendar_list_ajax'])->name('holiday_calendar_list_ajax');
Route::get('/holiday_calendar', [HolidayCalendarController::class, 'add'])->name('holiday_calendar');
Route::post('/holiday_calendar_store', [HolidayCalendarController::class, 'save'])->name('holiday_calendar_store');
Route::get('/holiday_calendar_edit/{id}', [HolidayCalendarController::class, 'edit'])->name('holiday_calendar_edit');
Route::get('/get_holiday_details/{holyday_year}', [HolidayCalendarController::class, 'get_holiday_details'])->name('get_holiday_details');
Route::get('/holiday_calendar_view/{id}', [HolidayCalendarController::class, 'view'])->name('holiday_calendar_view');
Route::get('/getLastCode', [HolidayCalendarController::class, 'getLastCode'])->name('getLastCode');

//Leave Application Self
Route::get('/leave_application_self_list', [LeaveapplicationSelfController::class, 'list'])->name('leave_application_self_list');
Route::get('/leave_application_self_list_ajax', [LeaveapplicationSelfController::class, 'leave_application_self_list_ajax'])->name('leave_application_self_list_ajax');
Route::get('/leave_application_self_add', [LeaveapplicationSelfController::class, 'add'])->name('leave_application_self_add');
Route::get('leave_application_self_edit/{id}', [LeaveapplicationSelfController::class, 'edit'])->name('leave_application_self_edit');
Route::get('/leave_application_seft_view/{id}', [LeaveapplicationSelfController::class, 'view'])->name('leave_application_seft_view');
Route::post('/leave_application_self_save', [LeaveapplicationSelfController::class, 'store'])->name('leave_application_self_save');
Route::get('/get-employee-name/{id}', [LeaveapplicationSelfController::class, 'emp_name'])->name('get-employee-name');
Route::get('/get_employee_name_bal_self/{employee}/{leave_id}', [LeaveapplicationSelfController::class, 'get_employee_name_bal_self'])->name('get_employee_name_bal_self');
Route::get('/leave_balance_list', [LeaveBalanceController::class, 'list'])->name('leave_balance_list');
Route::get('/get_employee_name/{id}', [LeaveBalanceController::class, 'get_employee_name'])->name('get_employee_name');
Route::get('/leave_balence_filter/{emp_id}/{l_id}/{fdate}/{tdate}', [LeaveBalanceController::class, 'leave_balence_filter'])->name('leave_balence_filter');
// Route::get('/leave_balance_store', [LeaveBalanceController::class, 'save'])->name('leave_balance_store');
// Route::get('/leave_balance_edit', [LeaveBalanceController::class, 'edit'])->name('leave_balance_edit');
// Route::get('/leave_balance_view', [LeaveBalanceController::class, 'view'])->name('leave_balance_view');
 
Route::get('hr_employees_list', [HrEmployeesController::class, 'list'])->name('hr_employees_list');
Route::get('add_hr_employees', [HrEmployeesController::class, 'add'])->name('add_hr_employees');
Route::get('employees_edit/{id}', [HrEmployeesController::class, 'edit'])->name('employees_edit');
Route::get('hr_employees_view/{id}', [HrEmployeesController::class, 'view'])->name('hr_employees_view');
Route::get('hr_employees_del/{id}', [HrEmployeesController::class, 'del'])->name('hr_employees_del');

Route::post('hr_emp_store', [HrEmployeesController::class, 'save'])->name('hr_emp_store');
Route::get('hr_employees_master_list_ajax', [HrEmployeesController::class, 'hr_employees_master_list_ajax'])->name('hr_employees_master_list_ajax');
Route::get('hr_get_emp_city/{country}/{for_edit}', [HrEmployeesController::class, 'hr_get_emp_city'])->name('hr_get_emp_city');
Route::get('get_documents', [HrEmployeesController::class, 'get_documents'])->name('get_documents');
Route::get('get_familys', [HrEmployeesController::class, 'get_familys'])->name('get_familys');
Route::get('get_educations', [HrEmployeesController::class, 'get_educations'])->name('get_educations');
Route::get('get_emp_courses/{qualification}', [HrEmployeesController::class, 'get_emp_courses'])->name('get_emp_courses');
Route::get('get_emp_courses_edit/{qualification}/{for_edit}', [HrEmployeesController::class, 'get_emp_courses_edit'])->name('get_emp_courses_edit');
   
//MRPTypeController
Route::get('/mrp_type',[MRPTypeController::class, 'add'])->name('mrp_type');
Route::get('/mrp_type_list', [MRPTypeController::class, 'list'])->name('mrp_type_list');
Route::get('/mrp_type_list_ajax', [MRPTypeController::class, 'mrp_type_list_ajax'])->name('mrp_type_list_ajax');
Route::get('/mrp_type/{id}',[MRPTypeController::class, 'edit'])->name('edit_mrp_type');
Route::post('/mrp_type_store',[MRPTypeController::class, 'save'])->name('mrp_type_store');

//Process Attendance
Route::get('/process_attendance',[ProcessaAttendanceController::class, 'index'])->name('process_attendance');
Route::get('/get_shift_data/{id}/{month}',[ProcessaAttendanceController::class, 'get_shift_data'])->name('get_shift_data');
Route::post('/process_attendance_store',[ProcessaAttendanceController::class, 'store'])->name('process_attendance_store');

//Update Attendance
Route::get('/update_attendance',[UpdateAttendanceController::class, 'index'])->name('update_attendance');
Route::get('/get_shift_data_update/{id}/{month}',[UpdateAttendanceController::class, 'get_shift_data_update'])->name('get_shift_data_update');
Route::post('/update_attendance_store',[UpdateAttendanceController::class, 'store'])->name('update_attendance_store');

//Post Attendance
Route::get('/post_attendance',[PostAttendanceController::class, 'index'])->name('post_attendance');
Route::get('/get_shift_data_post/{id}/{month}',[PostAttendanceController::class, 'get_shift_data_post'])->name('get_shift_data_post');
Route::post('/post_attendance_store',[PostAttendanceController::class, 'store'])->name('post_attendance_store');

//Print Attendance
Route::get('/print_attendance',[PrintAttendanceController::class, 'index'])->name('print_attendance');
Route::get('/get_shift_data_print/{id}/{month}',[PrintAttendanceController::class, 'get_shift_data_print'])->name('get_shift_data_print');
Route::post('/print_attendance_report',[PrintAttendanceController::class, 'print_attendance_report'])->name('print_attendance_report');
Route::post('/get_shift_data_print_pdf',[PrintAttendanceController::class, 'get_shift_data_print_pdf'])->name('get_shift_data_print_pdf');

//MaterialRequirmentController
Route::get('/material_requirment_list',[MaterialRequirmentController::class, 'list'])->name('material_requirment_list');
Route::get('/get_material_groups/{material}',[MaterialRequirmentController::class, 'get_material_groups'])->name('get_material_groups');
Route::get('/get_material_types/{material}',[MaterialRequirmentController::class, 'get_material_types'])->name('get_material_types');
Route::get('/get_material_requirment_lists/{material}/{from_date}/{to_date}/{material_type}/{material_group}',[MaterialRequirmentController::class, 'get_material_requirment_lists'])->name('get_material_requirment_lists');
Route::post('/material_requiriment_export',[MaterialRequirmentController::class, 'material_requiriment_export'])->name('material_requiriment_export');
Route::post('/material_requirment_pdf',[MaterialRequirmentController::class, 'material_requirment_pdf'])->name('material_requirment_pdf');
Route::get('/get_material_requirment_pdfs/{material}/{from_date}/{to_date}/{material_type}/{material_group}',[MaterialRequirmentController::class, 'get_material_requirment_pdfs'])->name('get_material_requirment_pdfs');


Route::get('/employee_salary_payroll_list',[EmployeeSalaryPayrollController::class, 'index'])->name('employee_salary_payroll_list');
Route::get('/employee_salary_payroll',[EmployeeSalaryPayrollController::class, 'add'])->name('employee_salary_payroll');
Route::get('/employee_salary_payroll_view/{id}',[EmployeeSalaryPayrollController::class, 'view'])->name('employee_salary_payroll_view');
Route::get('/employee_salary_payroll_edit/{id}',[EmployeeSalaryPayrollController::class, 'edit'])->name('employee_salary_payroll_edit');
Route::post('/employee_salary_payroll_save',[EmployeeSalaryPayrollController::class, 'save'])->name('employee_salary_payroll_save');
Route::get('/employee_salary_list_ajax',[EmployeeSalaryPayrollController::class, 'employee_salary_list_ajax'])->name('employee_salary_list_ajax');
Route::get('/get_emp_base_data/{id}', [EmployeeSalaryPayrollController::class, 'get_emp_base_data'])->name('get_emp_base_data');
Route::get('/get_status/{status}', [EmployeeSalaryPayrollController::class, 'get_status'])->name('get_status');
Route::get('/get_status12/{status12}', [EmployeeSalaryPayrollController::class, 'get_status12'])->name('get_status12');
Route::get('/get_earning_based_data/{id}', [EmployeeSalaryPayrollController::class, 'get_earning_based_data'])->name('get_earning_based_data');
Route::get('/get_earning_deduction_datas', [EmployeeSalaryPayrollController::class, 'get_earning_deduction_datas'])->name('get_earning_deduction_datas');


Route::get('Advance-payable-list',[AdvancePayableController::class, 'index'])->name('Advance-payable-list');
Route::get('Advance-payable-add',[AdvancePayableController::class, 'add'])->name('Advance-payable-add');

Route::get('/advancepayable_list_ajax', [AdvancePayableController::class, 'advancepayable_list_ajax'])->name('advancepayable_list_ajax');

Route::get('/get-position-depart/{id}', [AdvancePayableController::class, 'get_position_depart'])->name('get-position-depart');
Route::get('/get-position-depart/{id}', [AdvancePayableController::class, 'get_position_depart'])->name('get-position-depart');

Route::post('/advance-payable-save', [AdvancePayableController::class, 'store'])->name('advance-payable-save');

Route::get('/advance-payable-edit/{id}', [AdvancePayableController::class, 'edit'])->name('advance-payable-edit');
Route::get('/advance-payable-view/{id}', [AdvancePayableController::class, 'view'])->name('advance-payable-view');
Route::get('/advance_payment_approval/{id}', [AdvancePayableController::class, 'approvel_payment'])->name('advance_payment_approval');
Route::post('/advance_payment_reject', [AdvancePayableController::class, 'advance_payment_reject'])->name('advance_payment_reject');
 

//CostCollectorController
Route::get('cost_collector_list',[CostCollectorController::class, 'index'])->name('cost_collector_list');
Route::get('cost_collector',[CostCollectorController::class, 'add'])->name('cost_collector');
Route::get('cost_collector_edit/{id}',[CostCollectorController::class, 'edit'])->name('cost_collector_edit');
Route::get('cost_collector_view/{id}',[CostCollectorController::class, 'view'])->name('cost_collector_view/{id}');
Route::get('get_production_details_data/{id}',[CostCollectorController::class, 'get_production_details_data'])->name('get_production_details_data');
Route::get('get_production_details_materials/{id}',[CostCollectorController::class, 'get_production_details_materials'])->name('get_production_details_materials');
Route::get('get_routing_details_data/{id}',[CostCollectorController::class, 'get_routing_details_data'])->name('get_routing_details_data');
Route::post('/cost_collector_save', [CostCollectorController::class, 'save'])->name('cost_collector_save');
Route::get('/cost_collector_ajax_list', [CostCollectorController::class, 'cost_collector_ajax_list'])->name('cost_collector_ajax_list');


// complaint management 
Route::get('complaint_management_view/{id}',[ComplaintManagementController::class, 'complaint_management_view'])->name('complaint_management_view');
Route::get('complaint_management_list_ajax',[ComplaintManagementController::class, 'complaint_management_list_ajax'])->name('complaint_management_list_ajax');
Route::get('complaint_management_list',[ComplaintManagementController::class, 'complaint_management_list'])->name('complaint_management_list');
Route::post('complainet_responsed_submit',[ComplaintManagementController::class, 'complainet_responsed_submit'])->name('complainet_responsed_submit');


//NSSF
Route::get('add_nssf',[TextNfssController::class, 'create'])->name('add_nssf');
Route::get('nssf_list',[TextNfssController::class, 'index'])->name('nssf_list');
Route::post('nssf_save',[TextNfssController::class, 'save'])->name('nssf_save');
Route::get('tax_nssf_list_ajax/{year}',[TextNfssController::class, 'tax_nssf_list_ajax'])->name('tax_nssf_list_ajax');
Route::post('tax_nssf_edit_store',[TextNfssController::class, 'tax_nssf_edit_store'])->name('tax_nssf_edit_store');
Route::get('tax_nssf_edit/{id}',[TextNfssController::class, 'tax_nssf_edit'])->name('tax_nssf_edit');
Route::get('tax_nssf_view/{id}',[TextNfssController::class, 'tax_nssf_view'])->name('tax_nssf_view');

Route::get('sample_view/{id}',[Sampleproduct::class, 'sample_view'])->name('sample_view');
Route::get('sample_list_ajax',[Sampleproduct::class, 'sample_list_ajax'])->name('sample_list_ajax');
Route::get('sample_list',[Sampleproduct::class, 'sample_list'])->name('sample_list');


Route::get('sample_report',[SamplereportController::class, 'sample_report'])->name('sample_report');
Route::post('get_sample_report/{fromdate}/{todate}/{region}/{sub_region}/{route}/{warehouse}/{sales_type}',[SamplereportController::class, 'get_sample_report'])->name('get_sample_report');
Route::post('/get_sample_pop/{fromdate}/{todate}/{mat_id}/{sales_type}/{region}/{sub_region}/{route}/{warehouse}',[SamplereportController::class,'get_sample_pop'])->name('get_sample_pop');   
Route::post('/get_total_sales_by_volume_pop/{fromdate}/{todate}/{mat_id}/{sales_type}/{region}/{sub_region}/{route}/{warehouse}',[SamplereportController::class,'get_sales_total_pop'])->name('get_total_sales_by_volume_pop'); 
Route::post('/sales_by_volume_report_export', [SamplereportController::class, 'export'])->name('sales_by_volume_report_export'); 
//orderreport
Route::get('order_list_report',[OrderreportController::class, 'list'])->name('order_list_report');
Route::get('get_route',[OrderreportController::class, 'get_route'])->name('get_route');
Route::get('get_route_customer/{route}/{customer}',[OrderreportController::class, 'get_route_customer'])->name('get_route_customer');
Route::post('get_route_order_report_2/{report_with}/{route}/{fromdate}/{todate}/{order_number}',[OrderreportController::class, 'get_route_order_report'])->name('get_route_order_report_2');
Route::get('get_customer_order/{customer}',[OrderreportController::class, 'get_customer_order'])->name('get_customer_order');
Route::post('/get_order_report_pop/{invoice_no}/{fromdate}/{todate}',[OrderreportController::class,'get_order_report_pop'])->name('get_order_report_pop'); 
Route::post('order_report_export',[OrderreportController::class, 'order_report_export'])->name('order_report_export');

Route::get('/daily_production_sfg',[DailyProductionSfgController::class, 'index'])->name('daily_production_sfg');
Route::get('/get_daily_production_sfg/{from_date}/{to_date}/{material}',[DailyProductionSfgController::class, 'get_daily_production_sfg'])->name('get_daily_production_sfg');
Route::post('/get_daily_production_sfg_export',[DailyProductionSfgController::class, 'get_daily_production_sfg_export'])->name('get_daily_production_sfg_export');
Route::post('/get_daily_production_sfg_pdf',[DailyProductionSfgController::class, 'get_daily_production_sfg_pdf'])->name('get_daily_production_sfg_pdf');

Route::get('/daily_production_fg',[DailyProductionFgController::class, 'index'])->name('daily_production_fg');
Route::get('/get_daily_production_fg/{from_date}/{to_date}/{material}',[DailyProductionFgController::class, 'get_daily_production_fg'])->name('get_daily_production_fg');
Route::post('/get_daily_production_fg_export',[DailyProductionFgController::class, 'get_daily_production_fg_export'])->name('get_daily_production_fg_export');
Route::post('/get_daily_production_fg_pdf',[DailyProductionFgController::class, 'get_daily_production_fg_pdf'])->name('get_daily_production_fg_pdf');

Route::get('/damage_cost_analysis',[DamageCostAnalysisController::class, 'index'])->name('damage_cost_analysis');
Route::get('/get_damage_cost_analysis/{from_date}/{to_date}/{material}',[DamageCostAnalysisController::class, 'get_damage_cost_analysis'])->name('get_damage_cost_analysis');
Route::post('/get_damage_cost_analysis_export',[DamageCostAnalysisController::class, 'get_damage_cost_analysis_export'])->name('get_damage_cost_analysis_export');
Route::get('/material_consumption',[MaterialConsumptionController::class, 'index'])->name('material_consumption');
Route::get('/get_material_data_based_type/{id}',[MaterialConsumptionController::class, 'get_material_data_based_type'])->name('get_material_data_based_type');
Route::post('/get_material_consumption_export',[MaterialConsumptionController::class, 'get_material_consumption_export'])->name('get_material_consumption_export');
 
Route::get('/get_material_consumption/{from_date}/{to_date}/{material_type}/{material}/{production}',[MaterialConsumptionController::class, 'get_material_consumption'])->name('get_material_consumption');
Route::get('/production_cost_analysis',[ProductionCostAnalysisController::class, 'index'])->name('production_cost_analysis');
Route::get('/get_production_cost_analysis/{from_date}/{to_date}/{material}/{production}',[ProductionCostAnalysisController::class, 'get_production_cost_analysis'])->name('get_production_cost_analysis');
Route::get('/get_production_header_data/{from_date}/{to_date}/{material}/{production}',[ProductionCostAnalysisController::class, 'get_production_header_data'])->name('get_production_header_data');
Route::get('/get_popup_data_show_overhead_cost/{from_date}/{to_date}/{material}/{production}/{id}',[ProductionCostAnalysisController::class, 'get_popup_data_show_overhead_cost'])->name('get_popup_data_show_overhead_cost');
Route::get('/get_popup_data_show_raw_material/{from_date}/{to_date}/{material}/{production}/{id}',[ProductionCostAnalysisController::class, 'get_popup_data_show_raw_material'])->name('get_popup_data_show_raw_material');
Route::get('/get_popup_data_show_packaging_material/{from_date}/{to_date}/{material}/{production}/{id}',[ProductionCostAnalysisController::class, 'get_popup_data_show_packaging_material'])->name('get_popup_data_show_packaging_material');
Route::post('/get_production_cost_analysis_export',[ProductionCostAnalysisController::class, 'get_production_cost_analysis_export'])->name('get_production_cost_analysis_export');
Route::post('/get_production_cost_analysis_pdf',[ProductionCostAnalysisController::class, 'get_production_cost_analysis_pdf'])->name('get_production_cost_analysis_pdf');


//
Route::get('/process_salary',[ProcessSalaryController::class, 'index'])->name('process_salary');
Route::get('/get_process_salary_data/{id}/{month}',[ProcessSalaryController::class, 'get_process_salary_data'])->name('get_process_salary_data');
Route::post('/process_salary_store',[ProcessSalaryController::class, 'store'])->name('process_salary_store');

//NotificationController
//Route::get('/header',[NotificationController::class, 'showNotification'])->name('header');



//CostcenterwisebugetController
Route::get('/cost-center-budget',[CostcenterwisebugetController::class, 'index'])->name('cost-center-budget');
Route::get('/get_report_all_data/{costcentre}/{month_id}',[CostcenterwisebugetController::class, 'get_report_all_data'])->name('get_report_all_data');
Route::post('/cost_center_wise_report_export', [CostcenterwisebugetController::class, 'cost_center_wise_report_export'])->name('cost_center_wise_report_export');

//CostcenterwisebugetController

Route::get('/month-wise-budget',[MonthwisebudgetController::class, 'index'])->name('month-wise-budget');
Route::get('/get_month_wise_data/{costcentre}/{month_id}',[MonthwisebudgetController::class, 'get_month_wise_data'])->name('get_month_wise_data');
Route::get('/get_month_wise_data_details/{costcentre}/{month_id}',[MonthwisebudgetController::class, 'get_month_wise_data_details'])->name('get_month_wise_data_details');
Route::post('/month_wise_report_export', [MonthwisebudgetController::class, 'month_wise_report_export'])->name('month_wise_report_export');

//

Route::get('/yearly-wise-budget',[YearlywisebudgetController::class, 'index'])->name('yearly-wise-budget');
Route::get('/get_yearly_wise_data/{costcentre}/{month_id}',[YearlywisebudgetController::class, 'get_yearly_wise_data'])->name('get_yearly_wise_data');
Route::post('/yearly_wise_report_export', [YearlywisebudgetController::class, 'yearly_wise_report_export'])->name('yearly_wise_report_export');

// BudgetSupplementController
Route::get('/budget_supplement_list',[BudgetSupplementController::class, 'list'])->name('budget_supplement_list');
Route::get('/budget_supplement_list_ajax',[BudgetSupplementController::class, 'budget_supplement_list_ajax'])->name('budget_supplement_list_ajax');
Route::get('/budget_supplement',[BudgetSupplementController::class, 'add'])->name('budget_supplement');
Route::get('/budget_supplement/{id}',[BudgetSupplementController::class, 'edit'])->name('budget_supplement/{id}');
Route::get('/budget_supplement_view/{id}',[BudgetSupplementController::class, 'view'])->name('budget_supplement_view');
Route::get('/suppliment_approval/{id}',[BudgetSupplementController::class, 'suppliment_approval'])->name('suppliment_approval');
Route::post('/get_cancel_budget_supplement', [BudgetSupplementController::class, 'get_cancel_budget_supplement'])->name('get_cancel_budget_supplement');
Route::post('/suppliment_cancel', [BudgetSupplementController::class, 'suppliment_cancel'])->name('suppliment_cancel');
Route::post('/budget_supplement_store', [BudgetSupplementController::class, 'save'])->name('budget_supplement_store');

Route::get('Tripstockreconcialiation',[TripstockreconcialiationController::class, 'index'])->name('Tripstockreconcialiation');
Route::get('trip_stock',[TripstockreconcialiationController::class, 'trip_stock'])->name('trip_stock');
Route::get('get_trip_date/{trip_number}',[TripstockreconcialiationController::class, 'get_trip_date'])->name('get_trip_date');
Route::get('get_trip_report_all_data/{trip_number}/{trip_date}/{route}/{salesman_id}',[TripstockreconcialiationController::class, 'get_trip_report_all_data'])->name('get_trip_report_all_data');
Route::post('/get_export_trip_stock_data', [TripstockreconcialiationController::class, 'get_export_trip_stock_data'])->name('get_export_trip_stock_data'); 

Route::get('/mrn_report_list',[MRNController::class, 'index'])->name('mrn_report_list');
Route::get('/get_MRN_report/{Material}/{Department}/{fromdate}/{todate}',[MRNController::class, 'get_MRN_report'])->name('get_MRN_report');
Route::post('/get_MRN_report_export',[MRNController::class, 'get_MRN_report_export'])->name('get_MRN_report_export');

Route::get('/Salesman_Attendance_report_list',[SalesmanAttendanceController::class, 'index'])->name('Salesman_Attendance_report_list');
Route::get('/get_Salesman_Attendance/{salesman}/{fromdate}/{todate}',[SalesmanAttendanceController::class, 'get_Salesman_Attendance'])->name('get_Salesman_Attendance');
Route::post('/get_Salesman_Attendancet_export',[SalesmanAttendanceController::class, 'get_Salesman_Attendancet_export'])->name('get_Salesman_Attendancet_export');

Route::get('/customer_aging_report',[CustomerAegingReportController::class, 'list'])->name('customer_aeging_report');
Route::post('/get_report_customer_aeging',[CustomerAegingReportController::class, 'get_report_customer_aeging'])->name('get_report_customer_aeging');
Route::post('/get_customer_aeging_report_export',[CustomerAegingReportController::class, 'get_customer_aeging_report_export'])->name('get_customer_aeging_report_export');

Route::get('/aeging_report_list',[AegingReportController::class, 'list'])->name('aeging_report_list');
Route::post('/get_report_aeging_data',[AegingReportController::class, 'get_report_aeging_data'])->name('get_report_aeging_data');
Route::post('/get_aeging_report_export_data',[AegingReportController::class, 'get_aeging_report_export_data'])->name('get_aeging_report_export_data');

Route::get('/aeging1to90_report_list',[Aeging1to90ReportController::class, 'list'])->name('aeging1to90_report_list');
Route::post('/get_report_aeging1to90_data',[Aeging1to90ReportController::class, 'get_report_aeging1to90_data'])->name('get_report_aeging1to90_data');
Route::post('/get_aeging1to90_report_export_data',[Aeging1to90ReportController::class, 'get_aeging1to90_report_export_data'])->name('get_aeging1to90_report_export_data');
   
Route::get('/vendor_aging_report',[VendorAegingReportController::class, 'list'])->name('vendor_aeging_report');
Route::post('/get_report_vendor_aeging',[VendorAegingReportController::class, 'get_report_vendor_aeging'])->name('get_report_vendor_aeging');
Route::post('/get_vendor_aeging_report_export',[VendorAegingReportController::class, 'get_vendor_aeging_report_export'])->name('get_vendor_aeging_report_export');
Route::get('/get_supplier_aeging/{vender_type}',[VendorAegingReportController::class, 'get_supplier_aeging'])->name('get_supplier_aeging');
   
Route::get('/purchase_report_list',[PurchaseReportController::class, 'list'])->name('purchase_report_list');
Route::get('/get_report_material_data/{material_type}',[PurchaseReportController::class, 'get_report_material_data'])->name('get_report_material_data');
Route::post('/get_report_purchase_data',[PurchaseReportController::class, 'get_report_purchase_data'])->name('get_report_purchase_data');
Route::post('/get_purchase_report_export',[PurchaseReportController::class, 'get_purchase_report_export'])->name('get_purchase_report_export');

Route::get('/purchase_register_report',[PurchaseRegisterReportController::class, 'list'])->name('purchase_register_report');
Route::post('/get_report_purchase_register_data',[PurchaseRegisterReportController::class, 'get_report_purchase_register_data'])->name('get_report_purchase_register_data');
Route::post('/get_purchase_register_report_export',[PurchaseRegisterReportController::class, 'get_purchase_register_report_export'])->name('get_purchase_register_report_export');
Route::get('/get_popup_purchase_register_report/{purchase}/{mat}',[PurchaseRegisterReportController::class, 'get_popup_purchase_register_report'])->name('get_popup_purchase_register_report');

Route::get('/asset_process_list',[AssetProcessController::class, 'index'])->name('asset_process_list');
Route::get('/get_asset_process_data/{asset}/{asset_master}/{month_id}',[AssetProcessController::class, 'get_asset_process_data'])->name('get_asset_process_data');  
Route::get('/get_asset_master_data/{id}',[AssetProcessController::class, 'get_asset_master_data'])->name('get_asset_master_data');
Route::post('/asset_process_store',[AssetProcessController::class, 'store'])->name('asset_process_store');

Route::get('/asset_posts_list',[AssetPostsController::class, 'index'])->name('asset_posts_list');
Route::get('/get_asset_posts_data/{asset}/{asset_master}/{month_id}',[AssetPostsController::class, 'get_asset_posts_data'])->name('get_asset_posts_data');  
Route::get('/get_asset_master_posts_data/{id}',[AssetPostsController::class, 'get_asset_master_posts_data'])->name('get_asset_master_posts_data');
Route::post('/asset_posts_store',[AssetPostsController::class, 'store'])->name('asset_posts_store');

Route::get('/moving_average_report_list',[MovingAverageReportController::class, 'list'])->name('moving_average_report_list');
Route::post('/get_moving_average_report_data',[MovingAverageReportController::class, 'get_moving_average_report_data'])->name('get_moving_average_report_data');
Route::post('/get_moving_average_report_export_data',[MovingAverageReportController::class, 'get_moving_average_report_export_data'])->name('get_moving_average_report_export_data');


//
Route::get('/complaint-type',[ComplainttypeController::class, 'list'])->name('complaint-type');
Route::get('/complaint-type-add',[ComplainttypeController::class, 'add'])->name('complaint-type-add');
Route::get('/compalint_list_ajax', [ComplainttypeController::class, 'compalint_list_ajax'])->name('compalint_list_ajax');
Route::get('/compalint_edit/{id}', [ComplainttypeController::class, 'edit'])->name('compalint_edit');
Route::post('/compalint_save', [ComplainttypeController::class, 'save'])->name('compalint_save');

  
Route::get('/total_invoice_report_list',[TotalInvoiceReportController::class, 'list'])->name('total_invoice_report_list');
Route::get('/get_total_invoice_report/{fromdate}/{todate}/{type}/{v_type}',[TotalInvoiceReportController::class, 'get_total_invoice_report'])->name('get_total_invoice_report');
Route::get('/get_popup_data_show_total_invoice_details/{type}/{inv_id}',[TotalInvoiceReportController::class, 'get_popup_data_show_total_invoice_details'])->name('get_popup_data_show_total_invoice_details');
Route::post('/total_invoice_report_export',[TotalInvoiceReportController::class, 'total_invoice_report_export'])->name('total_invoice_report_export');

Route::get('/total_return_report_list',[TotalReturnReportController::class, 'list'])->name('total_return_report_list');
Route::get('/get_total_return_report/{fromdate}/{todate}/{type}/{v_type}',[TotalReturnReportController::class, 'get_total_return_report'])->name('get_total_return_report');
Route::get('/get_popup_data_show_total_return_details/{type}/{inv_id}',[TotalReturnReportController::class, 'get_popup_data_show_total_return_details'])->name('get_popup_data_show_total_return_details');
Route::post('/total_return_report_export',[TotalReturnReportController::class, 'total_return_report_export'])->name('total_return_report_export');

Route::get('/total_sale_report_list',[TotalSaleReportController::class, 'list'])->name('total_sale_report_list');
Route::get('/get_total_sale_report/{fromdate}/{todate}/{type}/{v_type}',[TotalSaleReportController::class, 'get_total_sale_report'])->name('get_total_sale_report');
Route::get('/get_popup_data_show_total_sale_details/{type}/{inv_id}',[TotalSaleReportController::class, 'get_popup_data_show_total_sale_details'])->name('get_popup_data_show_total_sale_details');
Route::post('/total_sale_report_export',[TotalSaleReportController::class, 'total_sale_report_export'])->name('total_sale_report_export');
    
Route::get('/material_wise_sale_report_list',[MaterialWiseSaleReportController::class, 'list'])->name('material_wise_sale_report_list');
Route::get('/get_material_wise_sale_report/{fromdate}/{todate}/{type}/{v_type}/{group_type}/{brand_type}/{material_type}/{category_type}',[MaterialWiseSaleReportController::class, 'get_material_wise_sale_report'])->name('get_material_wise_sale_report');
Route::get('/get_popup_data_show_material_wise_sale_details/{type}/{inv_id}/{inv_type}',[MaterialWiseSaleReportController::class, 'get_popup_data_show_material_wise_sale_details'])->name('get_popup_data_show_material_wise_sale_details');
Route::post('/material_wise_sale_report_export',[MaterialWiseSaleReportController::class, 'material_wise_sale_report_export'])->name('material_wise_sale_report_export');

Route::get('/route_warehouse_stock_list',[RouteWarehoueStockController::class, 'index'])->name('route_warehouse_stock_list');
Route::get('/get_route_warehouse_stock_pdf/{route}',[RouteWarehoueStockController::class, 'get_route_warehouse_stock_pdf'])->name('get_route_warehouse_stock_pdf');
Route::get('/get_route_warehouse_stock_pdf_list/{route}',[RouteWarehoueStockController::class, 'get_route_warehouse_stock_pdf_list'])->name('get_route_warehouse_stock_pdf_list');

Route::get('target_report',[TargetReportController::class,'index'])->name('target_report');
Route::get('get_target_customer/{id}',[TargetReportController::class,'get_target_customer'])->name('get_target_customer');
Route::get('get_target_regional/{id}',[TargetReportController::class,'get_target_regional'])->name('get_target_regional');
Route::get('get_target_salesman/{id}',[TargetReportController::class,'get_target_salesman'])->name('get_target_salesman');
Route::get('get_target_report_all_data/{month}/{year}/{target_category}/{target_based_on}/{customer}/{salesman}',[TargetReportController::class,'get_target_report_all_data'])->name('get_target_report_all_data');
Route::post('/get_target_report_export',[TargetReportController::class,'get_target_report_export'])->name('get_target_report_export'); 
  

Route::get('warehouse_stock_request_list',[WarehouseStockRequestController::class,'list'])->name('warehouse_stock_request_list');
Route::get('warehouse_stock_request_list_ajax',[WarehouseStockRequestController::class,'warehouse_stock_request_list_ajax'])->name('warehouse_stock_request_list_ajax');
Route::get('warehouse_stock_request',[WarehouseStockRequestController::class,'add'])->name('warehouse_stock_request');
Route::get('warehouse_stock_request_view/{id}',[WarehouseStockRequestController::class,'view'])->name('warehouse_stock_request_view/{id}');
Route::get('warehouse_stock_request_edit/{id}',[WarehouseStockRequestController::class,'edit'])->name('warehouse_stock_request_edit/{id}');


Route::get('/warehouse_stock_request_detalis1/{id}', [WarehouseStockRequestController::class, 'warehouse_stock_request_detalis1'])->name('warehouse_stock_request_detalis1');
Route::get('/get_warehouse_stock_request_category/{id}', [WarehouseStockRequestController::class, 'get_warehouse_stock_request_category'])->name('get_warehouse_stock_request_category');
Route::post('/warehouse_stock_request_save', [WarehouseStockRequestController::class, 'save'])->name('warehouse_stock_request_save');
Route::post('/warehouse_stock_request_updated', [WarehouseStockRequestController::class, 'update'])->name('warehouse_stock_request_updated');
Route::get('/get_material_warehouse_stock_request', [WarehouseStockRequestController::class, 'get_material_warehouse_stock_request'])->name('get_material_warehouse_stock_request');
Route::get('/get_transfer_warehouse_stock_request_list/{id}', [WarehouseStockRequestController::class, 'get_transfer_warehouse_stock_request_list'])->name('get_transfer_warehouse_stock_request_list');
Route::get('/warehouse_stock_request_approved/{id}', [WarehouseStockRequestController::class, 'warehouse_stock_request_approved'])->name('warehouse_stock_request_approved');
Route::post('/warehouse_stock_request_cancel', [WarehouseStockRequestController::class, 'warehouse_stock_request_cancel'])->name('warehouse_stock_request_cancel');

Route::get('/warehouse_stock_request_download_pdf/{id}', [WarehouseStockRequestController::class, 'warehouse_stock_request_download_pdf'])->name('warehouse_stock_request_download_pdf');


Route::get('/credit_note_invoice_list', [CreditNoteinvoice1Controller::class, 'list'])->name('credit_note_invoice_list');
Route::get('/credit_note_invoice_add', [CreditNoteinvoice1Controller::class, 'add'])->name('credit_note_invoice_add');
Route::get('/get_customer_data1/{route}', [CreditNoteinvoice1Controller::class, 'get_customer_data'])->name('get_customer_data1');
Route::get('/get_invoice_data1/{customer}/{date}', [CreditNoteinvoice1Controller::class, 'get_invoice_data'])->name('get_invoice_data1');
Route::get('/credit_note_invoice_add/{route_ids2}/{order_date}/{customer_ids1}/{id}', [CreditNoteinvoice1Controller::class, 'get_order_number_details'])->name('get_order_number_details');
Route::get('/get_route_invoice_data/{invoice}', [CreditNoteinvoice1Controller::class, 'get_route_invoice_data'])->name('get_route_invoice_data');
Route::post('/credit_note_invoice_save', [CreditNoteinvoice1Controller::class, 'save'])->name('credit_note_invoice_save');
Route::get('/credit_note_list_ajax', [CreditNoteinvoice1Controller::class, 'credit_note_list_ajax'])->name('credit_note_list_ajax');
Route::get('/credit_note_view_details/{id}', [CreditNoteinvoice1Controller::class, 'view_data'])->name('credit_note_view_details');
Route::get('/credit_note_pdf/{id}', [CreditNoteinvoice1Controller::class, 'credit_note_pdf'])->name('credit_note_pdf');
Route::get('/approvel_credit_note/{id}', [CreditNoteinvoice1Controller::class, 'approvel_credit_note'])->name('approvel_credit_note');
 
Route::post('/rejection_credit_note', [CreditNoteinvoice1Controller::class, 'rejection_credit_note'])->name('rejection_credit_note');
});    
