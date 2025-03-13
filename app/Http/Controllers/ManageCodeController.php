<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ManageCodeModel;
use App\Models\CompanyModel;
use App\Models\WarehouseModel; 
use App\Models\CustomerModel;
use App\Models\VehicleModel;
use App\Models\SalesAreaModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use App\Models\BankModel;
use App\Models\TaxModel;
use App\Models\DiscountModel;
use App\Models\SupplierModel;
use App\Models\OutletModel;
use App\Models\CompanyTypeModel;
use App\Models\CurrencyTypeModel;
use App\Models\CountryTypeModel;
use App\Models\CityTypeModel;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\CustomerTypeModel;
use App\Models\AssetCategoryModel;
use App\Models\CustomerCategoryModel;
use App\Models\VehicleBrandModel;
use App\Models\VehicleTypeModel;
use App\Models\SalesmanTypeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\MaterialCategoryModel;
use App\Models\BrandTypeModel;
use App\Models\ExpenseTypeModel;
use App\Models\SalesTargetTypeModel;
use App\Models\LocationModel;
use App\Models\PaymentTermModel;
use App\Models\ExpenseTypeCategorymModel;
use App\Models\SupplierTypeModel;
use App\Models\TradingCenterModel;
use App\Models\UserRoleModel;
use App\Models\UserModel;
use App\Models\SalesmanUnloadModel;
use App\Models\SalesmanLoadModel;
use App\Models\RouteExpensesModel;
use App\Models\CompanyExpensesModel;
use App\Models\CompanyDeliveryModel;
use App\Models\CompanyInvoiceModel;
use App\Models\CompanyCreditNoteModel;
use App\Models\CounterSalesModel;
use App\Models\TypeModel;
use App\Models\ReasonModel;
use App\Models\RouteOrderModel;
use App\Models\MaterialCategoryNewModel;
use App\Models\PurchaseOrderModel;
use App\Models\DeviceEnrollmentModel;
use App\Models\GoodReceiptNoteController;
use App\Models\AssetTrackingController;
use App\Models\SalesmanInvoiceModel;
use App\Models\PurchaseReturnModel;
use App\Models\PurchaseDebitNoteModel;
use App\Models\UnitOfConversionModel;
use App\Models\OutletStockTransferModel;
use App\Models\OutletReturnModel;
use App\Models\GLMasterModel;
use App\Models\CostCenterModel;
use App\Models\PICountModel;
use App\Models\AccountSubGroupModel;
use App\Models\SitesModels;
use App\Models\AssetClassModel;
use App\Models\AssetsCategoryModel;
use App\Models\AssetLocationModel;
use App\Models\AssetMaintenanceScheduleModel;
use App\Models\SparePartMasterModel; 
use App\Models\EmployeesModel; 
use App\Models\AssetDisposalCodeModels; 
use App\Models\AssetDisposalRequestModels; 
use App\Models\DisposalCheckOutModels; 
use App\Models\StockReservationModels; 
use App\Models\IssueReservationModels; 
use App\Models\ReverseIssuanceModels; 
use App\Models\AssetDaillyInspectionMaintainanceModel; 
use App\Models\AssetMaintenanceRequestModels; 
use App\Models\BankPostingTransaction; 
use App\Models\ReverseBankPosting; 
use App\Models\FinanceAdvancePayment; 
use App\Models\PurchaseReturnDeliveryNote;  
use App\Models\SendforRepairModel;  
use App\Models\RepairReturnModel; 
use App\Models\CheckOutModel; 
use App\Models\AssetCheckInModel; 
use App\Models\AssignToLocationModel; 
use App\Models\ProjectType;  
use App\Models\AssetWorkOrderClosureModel;  
use App\Models\ProjectExpneses;  
  
use Illuminate\Support\Facades\DB;
use Session;

class ManageCodeController extends Controller			
 {
   public function manage_code()
	{
		//budget_supplement_code	
		
		$budget_supplement_code_result = DB::table('tbl_budget_supplement')
		->select('tbl_budget_supplement.id','tbl_budget_supplement.budget_supplement_code')->get()->sortByDesc('id')->first();
 
		if($budget_supplement_code_result=='')
		{
			$budget_supplement_code_readonly='';
		}
		else
		{
			$budget_supplement_code_readonly='readonly';
		}

			//mrp_type_code_readonly
			$mrp_type_code_result = DB::table('tbl_mrp_type')
		    ->select('tbl_mrp_type.*')->get()->sortByDesc('id')->first();
   
			//$uroute_invoice_count=$mrp_type_code_result->count();
			
			if($mrp_type_code_result=='')
			{
				$mrp_type_code_readonly='';
			}
			else
			{
				$mrp_type_code_readonly='readonly';
			}

			//purchase_quatation_no
			$purchase_quatation_no_result = DB::table('tbl_purchase_quatation_header')
		    ->select('tbl_purchase_quatation_header.*')->get()->sortByDesc('id')->first();
   
			//$uroute_invoice_count=$purchase_quatation_no_result->count();
			
			if($purchase_quatation_no_result=='')
			{
				$purchase_quatation_no_readonly='';
			}
			else
			{
				$purchase_quatation_no_readonly='readonly';
			}

		//work_center_code
		$work_center_code_result = DB::table('tbl_work_center_header')
		->select('tbl_work_center_header.*')->get()->sortByDesc('id')->first();
   
			//$uroute_invoice_count=$work_center_code_result->count();
			
			if($work_center_code_result=='')
			{
				$work_center_code_readonly='';
			}
			else
			{
				$work_center_code_readonly='readonly';
			}
			

			//project expenses
		$project_expense_code=AssetWorkOrderClosureModel::get();
			$project_expense_code_count=count($project_expense_code);
			
			if($project_expense_code_count=='' || $project_expense_code_count==0 )
			{
				$project_expense_code_readonly='';
			}
			else
			{
				$project_expense_code_readonly='readonly';
			}


		$work_order_no_result = DB::table('tbl_asset_work_order_header')
		->select('tbl_asset_work_order_header.*')->get()->sortByDesc('id')->first();
   
			//$uroute_invoice_count=$work_order_no_result->count();
			
			if($work_order_no_result=='')
			{
				$work_order_no_readonly='';
			}
			else
			{
				$work_order_no_readonly='readonly';
			}
			
			//  AssetWorkOrderClosureModel
			$order_closure_no=AssetWorkOrderClosureModel::get();
			$order_closure_no_count=count($order_closure_no);
			
			if($order_closure_no_count=='' || $order_closure_no_count==0 )
			{
				$order_closure_no_readonly='';
			}
			else
			{
				$order_closure_no_readonly='readonly';
			}

			$project_no_result = DB::table('tbl_project_masters')
		->select('tbl_project_masters.*')->get()->sortByDesc('id')->first();
   
			//$uroute_invoice_count=$project_no_result->count();
			
			if($project_no_result=='')
			{
				$project_no_readonly='';
			}
			else
			{
				$project_no_readonly='readonly';
			}
			
			//  ProjectType
			$project_type_code=ProjectType::get();
			$project_type_code_count=count($project_type_code);
			
			if($project_type_code_count=='' || $project_type_code_count==0 )
			{
				$project_type_codereadonly='';
			}
			else
			{
				$project_type_codereadonly='readonly';
			}


		//  AssignToLocationModel
		$assign_to_location=AssignToLocationModel::get();
		$assign_to_location_count=count($assign_to_location);
		
		if($assign_to_location_count=='' || $assign_to_location_count==0 )
		  {
			$assign_to_locationreadonly='';
		  }
		else
		  {
			$assign_to_locationreadonly='readonly';
		  }


		//CheckOutModel 
		$check_out=CheckOutModel::get();
		$check_out_count=count($check_out);
		
		if($check_out_count=='' || $check_out_count==0 )
		  {
			$check_outreadonly='';
		  }
		else
		  {
			$check_outreadonly='readonly';
		  }

		  //AssetCheckInModel 
		$check_in=AssetCheckInModel::get();
		$check_in_count=count($check_in);
		
		if($check_in_count=='' || $check_in_count==0 )
		  {
			$check_inreadonly='';
		  }
		else
		  {
			$check_inreadonly='readonly';
		  }

		//send_for_repair_code sendforrepairreadonly SendforRepairModel
		$sendforrepair=SendforRepairModel::get();
		$sendforrepair_count=count($sendforrepair);
		
		if($sendforrepair_count=='' || $sendforrepair_count==0 )
		  {
			$sendforrepairreadonly='';
		  }
		else
		  {
			$sendforrepairreadonly='readonly';
		  }

 //RepairReturnModel sendforrepairreadonly SendforRepairModel
		$repairreturn=RepairReturnModel::get();
		$repairreturn_count=count($repairreturn);
		
		if($repairreturn_count=='' || $repairreturn_count==0 )
		  {
			$repairreturnreadonly='';
		  }
		else
		  {
			$repairreturnreadonly='readonly';
		  }

		//company
		$companyresult=CompanyModel::get();
		$comany_count=count($companyresult);
		
		if($comany_count=='' || $comany_count==0 )
		  {
			$comanyreadonly='';
		  }
		else
		  {
			$comanyreadonly='readonly';
		  }
		
		//customer
		$customerresult=CustomerModel::get();
		$customer_count=count($customerresult);
		
		if($customer_count=='' || $customer_count==0 )
		  {
			$customerreadonly='';
		  }
		else
		  {
			$customerreadonly='readonly';
		  }
		
		//warehouse
		$warehouseresult=WarehouseModel::get();
		$warehouse_count=count($warehouseresult);
		
		if($warehouse_count=='' || $warehouse_count==0 )
		  {
			$warehousereadonly='';
		  }
		else
		  {
			$warehousereadonly='readonly';
		  }
		
		//ERP_Asset_code
		$vehicleresult=VehicleModel::get();
		$vehicle_count=count($vehicleresult);
		
		if($vehicle_count=='' || $vehicle_count==0 )
		  {
			$erpassetreadonly='';
		  }
		else
		  {
			$erpassetreadonly='readonly';
		  }
		
		//Sales_Area_code
		$salesarearesult=SalesAreaModel::get();
		$sales_area_count=count($salesarearesult);
		
		if($sales_area_count=='' || $sales_area_count==0 )
		  {
			$salesreadonly='';
		  }
		else
		  {
			$salesreadonly='readonly';
		  }
		
		//Route_code
		$routeresult=RouteModel::get();
		$route_count=count($routeresult);
		
		if($route_count=='' || $route_count==0 )
		  {
			$routereadonly='';
		  }
		else
		  {
			$routereadonly='readonly';
		  }
		
		//Salesman_code
		$salesmanresult=SalesmanModel::get();
		$salesman_count=count($salesmanresult);
		
		if($salesman_count=='' || $salesman_count==0 )
		  {
			$salesmanreadonly='';
		  }
		else
		  {
			$salesmanreadonly='readonly';
		  }
		
		//Material_code
		$materialresult=MaterialMasterModel::get();
		$material_count=count($materialresult);
		
		if($material_count=='' || $material_count==0 )
		  {
		 	$materialreadonly='';
		  }
		else
		  {
			$materialreadonly='readonly';
		  }
		
		//Bank_code
		$bankresult=BankModel::get();
		$bank_count=count($bankresult);
		
		if($bank_count=='' || $bank_count==0 )
		  {
			$bankreadonly='';
		  }
		else
		  {
			$bankreadonly='readonly';
		  }
		
		//Tax_code
		$taxresult=TaxModel::get();
		$tax_count=count($taxresult);
		
		if($tax_count=='' || $tax_count==0 )
		  {
			$taxreadonly='';
		  }
		else
		  {
			$taxreadonly='readonly';
		  }
		
		//Discount_code
		$discountresult=DiscountModel::get();
		$discount_count=count($discountresult);
		
		if($discount_count=='' || $discount_count==0 )
		  {
			$discountreadonly='';
		  }
		else
		  {
			$discountreadonly='readonly';
		  }
		
		//Supplier_code
		$supplierresult=SupplierModel::get();
		$supplier_count=count($supplierresult);
		
		if($supplier_count=='' || $supplier_count==0 )
		  {
		 	$supplierreadonly='';
		  }
		else
		  {
			$supplierreadonly='readonly';
		  }
		
		//Outlet_code
		$outletresult=OutletModel::get();
		$outlet_count=count($outletresult);
		
		if($outlet_count=='' || $outlet_count==0 )
		  {
			$outletreadonly='';
		  }
		else
		  {
			$outletreadonly='readonly';
		  }
		
		//Company_Type_code
		$companytype_result=CompanyTypeModel::get();
		$companytype_count=count($companytype_result);
		
		if($companytype_count=='' || $companytype_count==0 )
		  {
			$companytypereadonly='';
		  }
		else
		  {
			$companytypereadonly='readonly';
		  }
		
		//Currency_code
		$currency_result=CurrencyTypeModel::get();
		$currency_count=count($currency_result);
		
		if($currency_count=='' || $currency_count==0 )
		  {
		 	$currencyreadonly='';
		  }
		else
		  {
			$currencyreadonly='readonly';
		  }
		 
		//Country_code
		$country_result=CountryTypeModel::get();
		$country_count=count($country_result);
		
		if($country_count=='' || $country_count==0 )
		  {
			$countryreadonly='';
		  }
		else
		  {
			$countryreadonly='readonly';
		  }
		
		//City_code
		$city_result=CityTypeModel::get();
		$city_count=count($city_result);
		
		if($city_count=='' || $city_count==0 )
		  {
			$cityreadonly='';
		  }
		else
		  {
			$cityreadonly='readonly';
		  }
		
		//Region_code
		$region_result=RegionTypeModel::get();
		$region_count=count($region_result);
		
		if($region_count=='' || $region_count==0 )
		  {
			$regionreadonly='';
		  }
		else
		  {
			$regionreadonly='readonly';
		  }
		
		//SubRegion_code
		$subregion_result=SubRegionTypeModel::get();
		$subregion_count=count($subregion_result);
		
		if($subregion_count=='' || $subregion_count==0 )
		  {
			$subregionreadonly='';
		  }
		else
		  {
			$subregionreadonly='readonly';
		  }
		
		//CustomerType_code
		$customertype_result=CustomerTypeModel::get();
		$customertype_count=count($customertype_result);
		
		if($customertype_count=='' || $customertype_count==0 )
		  {
			$customertypereadonly='';
		  }
		else
		  {
			$customertypereadonly='readonly';
		  }
		  
		  //AssetCategory_code
		$asset_category_result=AssetCategoryModel::get();
		$asset_category_count=count($asset_category_result);
		
		if($asset_category_count=='' || $asset_category_count==0 )
		  {
			$assetcategoryreadonly='';
		  }
		else
		  {
			$assetcategoryreadonly='readonly';
		  }
		
		//CustomerCategory_Code
		$customercategory_result=CustomerCategoryModel::get();
		$customercategory_count=count($customercategory_result);
		
		if($customercategory_count=='' || $customercategory_count==0 )
		{
			$customercategoryreadonly='';
		}
		else
		{
			$customercategoryreadonly='readonly';
		}
		
		//VehicleBrand_Code
		$vehiclebrand_result=VehicleBrandModel::get();
		$vehiclebrand_count=count($vehiclebrand_result);
		
		if($vehiclebrand_count=='' || $vehiclebrand_count==0 )
		{
			$vehiclebrandreadonly='';
		}
		else
		{
			$vehiclebrandreadonly='readonly';
		}
		
		//Vehicle Type Code
		$vehicletype_result=VehicleTypeModel::get();
		$vehicletype_count=count($vehicletype_result);
		
		if($vehicletype_count=='' || $vehicletype_count==0 )
		{
			$vehicletypereadonly='';
		}
		else
		{
			$vehicletypereadonly='readonly';
		}
		
		//Salesman Type Code
		$salesmantype_result=SalesmanTypeModel::get();
		$salesmantype_count=count($salesmantype_result);
		
		if($salesmantype_count=='' || $salesmantype_count==0 )
		{
			$salesmantypereadonly='';
		}
		else
		{
			$salesmantypereadonly='readonly';
		}
		
		//UOM Code
		$uom_result=UnitOfMeasurementModel::get();
		$uom_count=count($uom_result);
		
		if($uom_count=='' || $uom_count==0 )
		{
			$uomreadonly='';
		}
		else
		{
			$uomreadonly='readonly';
		}
		
		//conversion_code Code
		$conversion_code_result=UnitOfConversionModel::get();
		$conversion_count=count($conversion_code_result);
		
		if($conversion_count=='' || $conversion_count==0 )
		{
			$conversionreadonly='';
		}
		else
		{
			$conversionreadonly='readonly';
		}
		
		//Category Code
		$materialcategory_result=MaterialCategoryModel::get();
		$materialcategory_count=count($materialcategory_result);
		
		if($materialcategory_count=='' || $materialcategory_count==0 )
		{
			$mcategoryreadonly='';
		}
		else
		{
			$mcategoryreadonly='readonly';
		}
		
		//Type Code
		$type_result=TypeModel::get();
		$type_count=count($type_result);
		
		if($type_count=='' || $type_count==0 )
		{
			$typereadonly='';
		}
		else
		{
			$typereadonly='readonly';
		}
		
		//Reason Code
		$reason_result=ReasonModel::get();
		$reason_count=count($reason_result);
		
		if($reason_count=='' || $reason_count==0 )
		{
			$reasonreadonly='';
		}
		else
		{
			$reasonreadonly='readonly';
		}
		
		//Brand Code
		$brandtype_result=BrandTypeModel::get();
		$brandtype_count=count($brandtype_result);
		
		if($brandtype_count=='' || $brandtype_count==0 )
		{
			$brandtypereadonly='';
		}
		else
		{
			$brandtypereadonly='readonly';
		}
		
		//Expense Code
		$expensetype_result=ExpenseTypeModel::get();
		$expensetype_count=count($expensetype_result);
		
		if($expensetype_count=='' || $expensetype_count==0 )
		{
			$expensetypereadonly='';
		}
		else
		{
			$expensetypereadonly='readonly';
		}
		
		//Target Code
		$salestargettype_result=SalesTargetTypeModel::get();
		$salestargettype_count=count($salestargettype_result);
		
		if($salestargettype_count=='' || $salestargettype_count==0 )
		{
			$salestargettype_readonly='';
		}
		else
		{
			$salestargettype_readonly='readonly';
		}
		
		//Location Code
		$location_result=LocationModel::get();
		$location_count=count($location_result);
		
		if($location_count=='' || $location_count==0 )
		{
			$locationreadonly='';
		}
		else
		{
			$locationreadonly='readonly';
		}
		
		//Payment Code
		$payterm_result=PaymentTermModel::get();
		$payterm_count=count($payterm_result);
		
		if($payterm_count=='' || $payterm_count==0 )
		{
			$paytermreadonly='';
		}
		else
		{
			$paytermreadonly='readonly';
		}
		
		//Expense Category Code
		$expensecategory_result=ExpenseTypeCategorymModel::get();
		$expensecategory_count=count($expensecategory_result);
		
		if($expensecategory_count=='' || $expensecategory_count==0 )
		{
			$expensecategoryreadonly='';
		}
		else
		{
			$expensecategoryreadonly='readonly';
		}
		
		//Supplier Type Code
		$suppliertype_result=SupplierTypeModel::get();
		$suppliertype_count=count($suppliertype_result);
		
		if($suppliertype_count=='' || $suppliertype_count==0 )
		{
			$suppliertypereadonly='';
		}
		else
		{
			$suppliertypereadonly='readonly';
		}
		
		//Vehicle Code
		$vehicleresult=VehicleModel::get();
		$vehicle_count=count($vehicleresult);
		
		if($vehicle_count=='' || $vehicle_count==0 )
		{
			$vehiclereadonly='';
		}
		else
		{
			$vehiclereadonly='readonly';
		}
		
		//Trading Center Code
		$tradingcenter_result=TradingCenterModel::get();
		$tradingcenter_count=count($tradingcenter_result);
		
		if($tradingcenter_count=='' || $tradingcenter_count==0 )
		{
			$tradingcenter_readonly='';
		}
		else
		{
			$tradingcenter_readonly='readonly';
		}
		
		//Role Code
		$userrole_result=UserRoleModel::get();
		$userrole_count=count($userrole_result);
		
		if($userrole_count=='' || $userrole_count==0 )
		{
			$userrole_readonly='';
		}
		else
		{
			$userrole_readonly='readonly';
		}
		
		//User Code
		$user_result=UserModel::get();
		$user_count=count($user_result);
		
		if($user_count=='' || $user_count==0 )
		{
			$user_readonly='';
		}
		else
		{
			$user_readonly='readonly';
		}
		
		//Rout Invoice Header
		$route_invice_result = DB::table('tbl_route_invoice_header')
			 ->select('tbl_route_invoice_header.*')->get()->sortByDesc('id')->first();
		
		//$uroute_invoice_count=$route_invice_result->count();
		
		if($route_invice_result=='')
		{
			$uroute_invoice_readonly='';
		}
		else
		{
			$uroute_invoice_readonly='readonly';
		}
		//Route Order Header
		$route_order_result = DB::table('tbl_route_order_header')
			 ->select('tbl_route_order_header.*')->get()->sortByDesc('id')->first();
		
		if($route_order_result=='')
		{
			$uroute_order_readonly='';
		}
		else
		{
			$uroute_order_readonly='readonly';
		}
		//Route delivery header
		$route_delivery_result = DB::table('tbl_route_delivery_header')
			 ->select('tbl_route_delivery_header.*')->get()->sortByDesc('id')->first();
		
		if($route_delivery_result=='')
		{
			$uroute_delivery_readonly='';
		}
		else
		{
			$uroute_delivery_readonly='readonly';
		}
		//Route Collection Header
		    $route_collection = DB::table('tbl_route_collection_header')
			              ->select('tbl_route_collection_header.*')->get()->sortByDesc('id')->first();
		
		if($route_collection=='')
		 {
			$rcollection_route_readonly='';
		 }
		else
		  {
			$rcollection_route_readonly='readonly';
		  }
		  
		  
		  //outlet OutletReturnModel Header
		    $outlet_return_sales = DB::table('tbl_outlet_return_sales_header')
			              ->select('tbl_outlet_return_sales_header.*')->get()->sortByDesc('id')->first();
		
		if($outlet_return_sales=='')
		 {
			$outlet_return_sales_readonly='';
		 }
		else
		  {
			$outlet_return_sales_readonly='readonly';
		  }
		
		
		//Return Sales Header
		$return_sales_result = DB::table('tbl_return_sales_header')
			 ->select('tbl_return_sales_header.*')->get()->sortByDesc('id')->first();
		
		//$uroute_invoice_count=$route_invice_result->count();
		
		if($return_sales_result=='')
		{
			$return_sales_readonly='';
		}
		else
		{
			$return_sales_readonly='readonly';
		}
		
		//company order code
		$compay_order_result = DB::table('tbl_company_order_header')
			 ->select('tbl_company_order_header.*')->get()->sortByDesc('id')->first();
		
		//$uroute_invoice_count=$route_invice_result->count();
		
		if($compay_order_result=='')
		{
			$compay_order_readonly='';
		}
		else
		{
			$compay_order_readonly='readonly';
		}
		
		//Unload Code
		$unload_result=DB::table('tbl_route_unload_header')
			 ->select('tbl_route_unload_header.*')->get()->sortByDesc('id')->first();

		
		if($unload_result=='')
		{
			$unload_readonly='';
		}
		else
		{
			$unload_readonly='readonly';
		}
		
		//Load Code
		$load_result=DB::table('tbl_route_salesmanload_header')
			 ->select('tbl_route_salesmanload_header.*')->get()->sortByDesc('id')->first();

		
		if($load_result=='')
		{
			$load_readonly='';
		}
		else
		{
			$load_readonly='readonly';
		}
		
		//Route Expenses
		
		$route_expenses=DB::table('tbl_route_expenses')
			 ->select('tbl_route_expenses.*')->get()->sortByDesc('id')->first();

		
		if($route_expenses=='')
		{
			$expenses_readonly='';
		}
		else
		{
			$expenses_readonly='readonly';
		}
		
		//Company Expenses
		
		$company_expenses=DB::table('tbl_company_expenses')
			 ->select('tbl_company_expenses.*')->get()->sortByDesc('id')->first();
		if($company_expenses=='')
		{
			$company_expenses_readonly='';
		}
		else
		{
			$company_expenses_readonly='readonly';
		}
		
		//Delivery Order Number 
		$delivery_order_result=DB::table('tbl_company_delivery_header')
			 ->select('tbl_company_delivery_header.*')->where('order_type','=','1')->get()->sortByDesc('id')->first();
 
		if($delivery_order_result=='')
		{
			$delivery_order_readonly='';
		}
		else
		{
			$delivery_order_readonly='readonly';
		}
		
		//Delivery Return Number 
		$delivery_return_result=DB::table('tbl_company_delivery_header')
			 ->select('tbl_company_delivery_header.*')->where('order_type','=','2')->get()->sortByDesc('id')->first();
 
		if($delivery_return_result=='')
		{
			$delivery_return_result_readonly='';
		}
		else
		{
			$delivery_return_result_readonly='readonly';
		}
		
		
		
		
		
		
		
		
		//Company Invoice Number 
		$company_invoice_result=DB::table('tbl_company_invoice_header')
			 ->select('tbl_company_invoice_header.*')->get()->sortByDesc('id')->first();

		
		if($company_invoice_result=='')
		{
			$company_invoice_readonly='';
		}
		else
		{
			$company_invoice_readonly='readonly';
		}
		
		//Company Credit Note 
		$company_credit_note=DB::table('tbl_company_credit_note_header')
			 ->select('tbl_company_credit_note_header.*')->get()->sortByDesc('id')->first();

		
		if($company_credit_note=='')
		{
			$company_credit_readonly='';
		}
		else
		{
			$company_credit_readonly='readonly';
		}
		
		//Company Collection Number 
		$company_collection_result=DB::table('tbl_company_collection_header')
			 ->select('tbl_company_collection_header.*')->get()->sortByDesc('id')->first();

		
		if($company_collection_result=='')
		{
			$company_collection_readonly='';
		}
		else
		{
			$company_collection_readonly='readonly';
		}
		
		//Outlet Expense Number 
		$outlet_expense_result=DB::table('tbl_outlet_expenses')
			 ->select('tbl_outlet_expenses.*')->get()->sortByDesc('id')->first();

		
		if($outlet_expense_result=='')
		{
			$outlet_expense_readonly='';
		}
		else
		{
			$outlet_expense_readonly='readonly';
		}
		
		//Outlet Counter Sales Number 
		$outlet_counter_sales_result=DB::table('tbl_outlet_counter_sales_header')
			 ->select('tbl_outlet_counter_sales_header.*')->get()->sortByDesc('id')->first();

		
		if($outlet_counter_sales_result=='')
		{
			$outlet_countersales_readonly='';
		}
		else
		{
			$outlet_countersales_readonly='readonly';
		}
		
		//Outlet Stock Transfer Number 
		$outlet_stock_transfer_result=DB::table('tbl_outlet_stock_transfer_header')
			 ->select('tbl_outlet_stock_transfer_header.*')->get()->sortByDesc('id')->first();

		
		if($outlet_stock_transfer_result=='')
		{
			$outlet_stock_transfer_readonly='';
		}
		else
		{
			$outlet_stock_transfer_readonly='readonly';
		}
		
		//Master Client
		
		$client_result=DB::table('tbl_client')
			 ->select('tbl_client.*')->get()->sortByDesc('id')->first();

		
		if($client_result=='')
		{
			$client_readonly='';
		}
		else
		{
			$client_readonly='readonly';
		}
		
		//commission range
		
		
		$commission_result=DB::table('tbl_commission_range')
			 ->select('tbl_commission_range.*')->get()->sortByDesc('id')->first();

		
		if($commission_result=='')
		{
			$commission_readonly='';
		}
		else
		{
			$commission_readonly='readonly';
		}
			
//Master Client
		
		$result=DB::table('tbl_material_category_new')
			 ->select('tbl_material_category_new.*')->get()->sortByDesc('id')->first();

		
		if($result=='')
		{
			$category_codes_readonly='';
		}
		else
		{
			$category_codes_readonly='readonly';
		}
 //Purchase Order Number
		
		$purchase=DB::table('tbl_purchase_order_header')
			 ->select('tbl_purchase_order_header.*')->get()->sortByDesc('id')->first();

		
		if($purchase=='')
		{
			$purchase_readonly='';
		}
		else
		{
			$purchase_readonly= 'readonly';
		}

		//	tbl_purchase_requisition_header
		$purchase_requisition_number=DB::table('tbl_purchase_requisition_header')
		 ->select('tbl_purchase_requisition_header.*')->get()->sortByDesc('id')->first();

				if($purchase_requisition_number=='')
				{
					$purchase_requisition_number_readonly='';
				}
				else
				{
					$purchase_requisition_number_readonly= 'readonly';
				}
		 
 //Good Receipt Note
     
        $grn=DB::table('tbl_good_receipt_note_header')
			 ->select('tbl_good_receipt_note_header.*')->get()->sortByDesc('id')->first();

		
		if($grn=='')
		{
			$grn_readonly='';
		}
		else
		{
			$grn_readonly= 'readonly';
		}
		
	//purchase_return Code
     
        $purchase_return1=DB::table('tbl_purchase_return_header')
			 ->select('tbl_purchase_return_header.*')->get()->sortByDesc('id')->first();

		
		if($purchase_return1=='')
		{
			$purchase_return_code_readonly='';
		}
		else
		{
			$purchase_return_code_readonly= 'readonly';
		}
		
		//Debit Note Code
     
        $debit_note_code1=DB::table('tbl_purchase_debit_note_header')
			 ->select('tbl_purchase_debit_note_header.*')->get()->sortByDesc('id')->first();

		
		if($debit_note_code1=='')
		{
			$debit_note_code_readonly='';
		}
		else
		{
			$debit_note_code_readonly= 'readonly';
		}
//Asset Tracking Controller
		
		$asset=DB::table('tbl_asset_tracking')
			 ->select('tbl_asset_tracking.*')->get()->sortByDesc('id')->first();

		
		if($asset=='')
		{
			$asset_readonly='';
		}
		else
		{
			$asset_readonly= 'readonly';
		}
		
		//Device management
		
	             $enroll_code=DB::table('tbl_device_enrollment')
	            ->select('tbl_device_enrollment.*')->get()->sortByDesc('id')->first();
				if($enroll_code=='')
				{
					$enroll_code_readonly='';
				}
				else
				{
					$enroll_code_readonly='readonly';
				}
				
				
			//company counter sales
			
	
			 $company_counter_sales=DB::table('tbl_route_invoice_header')
			->select('tbl_route_invoice_header.*')->get()->sortByDesc('id')->first();
			if($company_counter_sales=='')
			{
				$company_counter_sales_readonly='';
			}
			else
			{
				$company_counter_sales_readonly='readonly';
			}
			
			// stock transfer code
			 $stock_transfer_number=DB::table('tbl_company_stock_transfer_header')
			->select('tbl_company_stock_transfer_header.*')->get()->sortByDesc('id')->first();
			if($stock_transfer_number=='')
			{
				$stock_transfer_number_readonly='';
			}
			else
			{
				$stock_transfer_number_readonly='readonly';
			}
			
			// stock adjustment code
			 $stock_adjustment_number=DB::table('tbl_stock_adjust_header')
			->select('tbl_stock_adjust_header.*')->get()->sortByDesc('id')->first();
			if($stock_adjustment_number=='')
			{
				$stock_adjustment_number_readonly='';
			}
			else
			{
				$stock_adjustment_number_readonly='readonly';
			}
			
			
			//GL Master
			 $gl_master_number=DB::table('tbl_gl_master')
			->select('tbl_gl_master.*')->get()->sortByDesc('id')->first();
			if($gl_master_number=='')
			{
				$gl_master_number_readonly='';
			}
			else
			{
				$gl_master_number_readonly='readonly';
			}
			
			//Cost Center 
			 $cost_center_number=DB::table('tbl_gl_master')
			->select('tbl_gl_master.*')->get()->sortByDesc('id')->first();
			if($cost_center_number=='')
			{
				$cost_center_number_readonly='';
			}
			else
			{
				$cost_center_number_readonly='readonly';
			}
			
			//Material Group Code
			 $material_group_code=DB::table('tbl_material_category')
			->select('tbl_material_category.*')->get()->sortByDesc('id')->first();
			if($material_group_code=='' )
			{
				$material_group_code_readonly='';
			}
			else
			{
				$material_group_code_readonly='readonly';
			}
			
			//Delivery Return Code
			// pending for table confusion
			 /* $delivery_return_code=DB::table('tbl_material_category')
			->select('tbl_material_category.*')->get()->sortByDesc('id')->first();
			if($material_group_code=='' )
			{
				$material_group_code_readonly='';
			}
			else
			{
				$material_group_code_readonly='readonly';
			} */
			
			//Delivery Return Code
			 $purchase_collection_code=DB::table('vendor_payment_header')
			->select('vendor_payment_header.*')->get()->sortByDesc('id')->first();
			if($purchase_collection_code=='' )
			{
				$purchase_collection_code_readonly='';
			}
			else
			{
				$purchase_collection_code_readonly='readonly';
			} 
			
			//Invoice Verification Code
			 
		  $invoice_verification_code=DB::table('tbl_invoice_verification_header')
			->select('tbl_invoice_verification_header.*')->get()->sortByDesc('id')->first();
			if($invoice_verification_code=='' )
			{
				$invoice_verification_code_readonly='';
			}
			else
			{
				$invoice_verification_code_readonly='readonly';
			}   
			 
			//Asset Code 
		    $asset_code=DB::table('tbl_asset_master')
			->select('tbl_asset_master.*')->get()->sortByDesc('id')->first();
			if($asset_code=='' )
			{
				$asset_code_readonly=''; 
			}
			else
			{
				$asset_code_readonly='readonly';
			}   
			 
			//Planogram Code 
		    $planogram_code=DB::table('tbl_planogram')
			->select('tbl_planogram.*')->get()->sortByDesc('id')->first();
			if($planogram_code=='' )
			{
				$planogram_code_readonly=''; 
			}
			else 
			{
				$planogram_code_readonly='readonly';
			}   
			 
			//Trip Code 
		    $trip_code=DB::table('tbl_trip_code')
			->select('tbl_trip_code.*')->get()->sortByDesc('id')->first();
			if($trip_code=='' )
			{
				$trip_code_readonly=''; 
			}
			else 
			{
				$trip_code_readonly='readonly';
			}   
			 
			//Salesman Target Code 
		    $salesman_target=DB::table('tbl_salesman_target_header')
			->select('tbl_salesman_target_header.*')->get()->sortByDesc('id')->first();
			if($salesman_target=='' )
			{
				$salesman_target_readonly=''; 
			}
			else 
			{
				$salesman_target_readonly='readonly';
			}   
			 
			//Master Promotion Code 
		    $master_promotion_code=DB::table('tbl_promotion_header')
			->select('tbl_promotion_header.*')->get()->sortByDesc('id')->first();
			if($master_promotion_code=='' )
			{
				$master_promotion_code_readonly=''; 
			}
			else 
			{
				$master_promotion_code_readonly='readonly';
			}   
			 //Stock Reconciation Code 
		    $stock_recanciation=DB::table('tbl_stock_reconciation_header')
			->select('tbl_stock_reconciation_header.*')->get()->sortByDesc('id')->first();
			if($stock_recanciation=='' )
			{
				$stock_recanciation_readonly=''; 
			}
			else 
			{
				$stock_recanciation_readonly='readonly';
			}   
			 
			 //Budget Allocation  Code 
		    $budget_allocation_code=DB::table('tbl_budget_allocation')
			->select('tbl_budget_allocation.*')->get()->sortByDesc('id')->first();
			if($budget_allocation_code=='' )
			{
				$budget_allocation_code_readonly=''; 
			}
			else 
			{
				$budget_allocation_code_readonly='readonly';
			}   
			 
			 //Pi Count  Code 
		    $pi_count_no=DB::table('tbl_pi_count_header')
			->select('tbl_pi_count_header.*')->get()->sortByDesc('id')->first();
			if($pi_count_no=='' )
			{
				$pi_count_no_readonly=''; 
			} 
			else   
			{
				$pi_count_no_readonly='readonly';
			}   
			 
			 //Company Return Order Number 
		    $company_return_order_code=DB::table('tbl_return_order_header')
			->select('tbl_return_order_header.*')->get()->sortByDesc('id')->first();
			if($company_return_order_code=='' )
			{
				$company_return_order_code_readonly=''; 
			} 
			else   
			{
				$company_return_order_code_readonly='readonly';
			}   
			 
			 
			 
			    //Account Sub Group Number 
		    $account_sub_group_code=DB::table('tbl_account_sub_group')
			->select('tbl_account_sub_group.*')->get()->sortByDesc('id')->first();
			if($account_sub_group_code=='' )
			{
				$account_sub_group_code_readonly=''; 
			} 
			else   
			{
				$account_sub_group_code_readonly='readonly';
			}  

			//Sites form
		    $site_code=DB::table('tbl_sites')
			->select('tbl_sites.*')->get()->sortByDesc('id')->first();
			if($site_code=='' )
			{
				$site_code_readonly=''; 
			} 
			else   
			{
				$site_code_readonly='readonly';
			}   
			
			
			//Asset Class
			$asset_class_code=DB::table('tbl_asset_class')
			->select('tbl_asset_class.*')->get()->sortByDesc('id')->first();
			if($asset_class_code=='' )
			{
				$asset_class_code_readonly=''; 
			} 
			else   
			{
				$asset_class_code_readonly='readonly';
			} 
			
			 
			//Asset Category Code
			$assets_category_code=DB::table('tbl_assets_category')
			->select('tbl_assets_category.*')->get()->sortByDesc('id')->first();
			if($assets_category_code=='' )
			{
				$assets_category_readonly=''; 
			} 
			else   
			{
				$assets_category_readonly='readonly';
			} 
			
			//Asset Location
			$asset_location_code=DB::table('tbl_asset_location')
			->select('tbl_asset_location.*')->get()->sortByDesc('id')->first();
			if($asset_location_code=='' )
			{
				$asset_location_code_readonly=''; 
			} 
			else   
			{
				$asset_location_code_readonly='readonly';
			} 
			 
			//Asset Location
			$asset_maintenance_schedule_code=DB::table('tbl_asset_maintenance_schedule')
			->select('tbl_asset_maintenance_schedule.*')->get()->sortByDesc('id')->first();
			if($asset_maintenance_schedule_code=='' )
			{
				$asset_maintenance_schedule_code_readonly=''; 
			} 
			else   
			{
				$asset_maintenance_schedule_code_readonly='readonly';
			} 
			
			//Spare Part Master 
			$spare_part_master_code=DB::table('tbl_spare_part_master')
			->select('tbl_spare_part_master.*')->get()->sortByDesc('id')->first();
			if($spare_part_master_code=='' )
			{
				$spare_part_master_code_readonly=''; 
			} 
			else   
			{
				$spare_part_master_code_readonly='readonly';
			} 
			
			//Employees Master 
			$employees_master_code=DB::table('tbl_employees')
			->select('tbl_employees.*')->get()->sortByDesc('id')->first();
			if($employees_master_code=='' ) 
			{
				$employees_master_code_readonly=''; 
			} 
			else   
			{
				$employees_master_code_readonly='readonly'; 
			} 
			
			//asset Disposal Code 
			$disposal_code=DB::table('tbl_asset_disposal_code')
			->select('tbl_asset_disposal_code.*')->get()->sortByDesc('id')->first();
			if($disposal_code=='' ) 
			{
				$disposal_code_readonly=''; 
			} 
			else   
			{
				$disposal_code_readonly='readonly'; 
			}

			//asset Disposal Request 
			$disposal_request_no=DB::table('tbl_asset_disposal_request')
			->select('tbl_asset_disposal_request.*')->get()->sortByDesc('id')->first();
			if($disposal_request_no=='' ) 
			{
				$disposal_request_no_readonly=''; 
			} 
			else   
			{
				$disposal_request_no_readonly='readonly'; 
			} 
			
			// Disposal Check Out 
			$disposal_checkout_code=DB::table('tbl_disposal_checkout_header')
			->select('tbl_disposal_checkout_header.*')->get()->sortByDesc('id')->first();
			if($disposal_checkout_code=='' ) 
			{
				$disposal_checkout_code_readonly=''; 
			} 
			else   
			{
				$disposal_checkout_code_readonly='readonly'; 
			} 
			
			// Stock Reservation 
			$reservation_no=DB::table('tbl_stock_reservation_header')
			->select('tbl_stock_reservation_header.*')->get()->sortByDesc('id')->first();
			if($reservation_no=='' ) 
			{
				$reservation_no_readonly=''; 
			} 
			else   
			{
				$reservation_no_readonly='readonly'; 
			}

			// Issue Reservation 
			$issue_no=DB::table('tbl_issue_reservation_header')
			->select('tbl_issue_reservation_header.*')->get()->sortByDesc('id')->first();
			if($issue_no=='' ) 
			{
				$issue_no_readonly=''; 
			} 
			else   
			{
				$issue_no_readonly='readonly'; 
			} 
			
			//   dailly inspection maintainance 
			$daily_inspection_maintainance=DB::table('tbl_asset_dailly_inspection_maintainance')
			->select('tbl_asset_dailly_inspection_maintainance.*')->get()->sortByDesc('id')->first();
			if($daily_inspection_maintainance=='' ) 
			{
				$daily_inspection_maintainance_readonly=''; 
			} 
			else   
			{
				$daily_inspection_maintainance_readonly='readonly'; 
			}

			//   maintainance request
			$maintainance_request=DB::table('tbl_asset_maintainance_request_header')
			->select('tbl_asset_maintainance_request_header.*')->get()->sortByDesc('id')->first();
			if($maintainance_request=='' ) 
			{
				$maintainance_request_readonly=''; 
			} 
			else   
			{
				$maintainance_request_readonly='readonly'; 
			} 

			// Bank Posting Code
			$bank_posting_code=DB::table('tbl_bank_posting_header')
			->select('tbl_bank_posting_header.*')->get()->sortByDesc('id')->first();
			if($bank_posting_code=='' ) 
			{
				$bank_posting_code_readonly=''; 
			} 
			else   
			{
				$bank_posting_code_readonly='readonly'; 
			} 


			//Reserve Bank Posting Code
			$reverse_bp_code=DB::table('tbl_reverse_bank_posting_header')
			->select('tbl_reverse_bank_posting_header.*')->get()->sortByDesc('id')->first();
			if($reverse_bp_code=='' ) 
			{
				$reverse_bp_code_readonly=''; 
			} 
			else   
			{
				$reverse_bp_code_readonly='readonly'; 
			} 
			
			//  reverse_   issuance_ 
			$document_no=DB::table('tbl_reverse_issuance_header')
			->select('tbl_reverse_issuance_header.*')->get()->sortByDesc('id')->first();
			if($document_no=='' ) 
			{
				$document_no_readonly=''; 
			} 
			else   
			{
				$document_no_readonly='readonly'; 
			} 
			
			  //Assign task Code
			$assign_task_code=DB::table('tbl_assign_task_list')
			->select('tbl_assign_task_list.*')->get()->sortByDesc('id')->first();
			if($assign_task_code=='' ) 
			{
				$assign_task_code_readonly=''; 
			} 
			else   
			{
				$assign_task_code_readonly='readonly'; 
			} 

			  //finance advance payment
			  $fin_advance_paym_code=DB::table('tbl_finance_advance_payment')
			  ->select('tbl_finance_advance_payment.*')->get()->sortByDesc('id')->first();
			  if($fin_advance_paym_code=='' ) 
			  {
				  $fin_advance_paym_code_readonly=''; 
			  } 
			  else   
			  {
				  $fin_advance_paym_code_readonly='readonly'; 
			  } 

			   // 
			   $purchase_return_delivery_code=DB::table('tbl_purchase_return_delivery_header')
			   ->select('tbl_purchase_return_delivery_header.*')->get()->sortByDesc('id')->first();
			   if($purchase_return_delivery_code=='' ) 
			   {
				   $purchase_return_delivery_code_readonly=''; 
			   } 
			   else   
			   {
				   $purchase_return_delivery_code_readonly='readonly'; 
			   } 
			//dd($enroll_code);
		
		$data = ManageCodeModel::first();
     	return view('Parameters_Configuration.manage_code',compact('purchase_return_delivery_code','fin_advance_paym_code','reverse_bp_code_readonly','assign_task_code_readonly','bank_posting_code_readonly','employees_master_code_readonly','spare_part_master_code_readonly','assets_category_readonly','account_sub_group_code_readonly','delivery_return_result_readonly','company_return_order_code_readonly','invoice_verification_code_readonly','pi_count_no_readonly','budget_allocation_code_readonly','stock_recanciation_readonly','master_promotion_code_readonly','salesman_target_readonly','trip_code_readonly','planogram_code_readonly','asset_code_readonly','purchase_collection_code_readonly','material_group_code_readonly','cost_center_number_readonly','gl_master_number_readonly','data','comanyreadonly','customerreadonly','warehousereadonly','erpassetreadonly','salesreadonly','routereadonly','salesmanreadonly','materialreadonly','bankreadonly','taxreadonly','discountreadonly','supplierreadonly','outletreadonly','companytypereadonly','currencyreadonly','countryreadonly','cityreadonly','regionreadonly','subregionreadonly','customertypereadonly','assetcategoryreadonly','customercategoryreadonly','vehiclebrandreadonly','vehicletypereadonly','salesmantypereadonly','uomreadonly','conversionreadonly','mcategoryreadonly','typereadonly','brandtypereadonly','expensetypereadonly','salestargettype_readonly','locationreadonly','paytermreadonly','expensecategoryreadonly','suppliertypereadonly','vehiclereadonly','tradingcenter_readonly','userrole_readonly','user_readonly','uroute_invoice_readonly','uroute_order_readonly','unload_readonly','load_readonly','return_sales_readonly','compay_order_readonly','expenses_readonly','company_expenses_readonly','delivery_order_readonly','company_invoice_readonly','company_credit_readonly','company_collection_readonly','outlet_expense_readonly','outlet_countersales_readonly','outlet_stock_transfer_readonly','client_readonly','commission_readonly','purchase_readonly','reasonreadonly','category_codes_readonly','uroute_delivery_readonly','grn_readonly','rcollection_route_readonly','asset_readonly','enroll_code_readonly','company_counter_sales_readonly','purchase_return_code_readonly','debit_note_code_readonly','outlet_return_sales_readonly','site_code_readonly','asset_class_code_readonly','asset_location_code_readonly','asset_maintenance_schedule_code_readonly','disposal_code_readonly','disposal_request_no_readonly','disposal_checkout_code_readonly','reservation_no_readonly','issue_no_readonly','document_no_readonly','daily_inspection_maintainance_readonly','maintainance_request_readonly','sendforrepairreadonly','repairreturnreadonly','check_inreadonly','check_outreadonly','assign_to_locationreadonly','project_no_readonly','project_type_codereadonly','work_order_no_readonly','order_closure_no_readonly','project_expense_code_readonly','work_center_code_readonly','purchase_requisition_number_readonly','purchase_quatation_no_readonly','mrp_type_code_readonly','budget_supplement_code_readonly'));
     }
	 
	  
	  
	public function save(Request $request)
	 {
		// dd($request);
		if($request->updated_id)  
		  {
			$data = ManageCodeModel::find($request->updated_id);			
			$data->company_code=$request->company_code;
			$data->project_no=$request->project_no;
			$data->project_type_code=$request->project_type_code;  
			$data->order_closure_no=$request->order_closure_no;  
			$data->work_order_no=$request->work_order_no; 
			$data->project_expense_code=$request->project_expense_code; 
			$data->work_center_code=$request->work_center_code; 
			$data->purchase_requisition_number=$request->purchase_requisition_number; 
			$data->purchase_quatation_no=$request->purchase_quatation_no; 
			$data->mrp_type_code=$request->mrp_type_code; 
			$data->budget_supplement_code=$request->budget_supplement_code; 
			
			$data->customer_code=$request->customer_code;
			$data->warehouse_code=$request->warehouse_code;
			$data->erp_asset_code=$request->erp_asset_code;
			$data->sales_area_code=$request->sales_area_code;
			$data->route_code=$request->route_code;
			$data->salesman_code=$request->salesman_code;
			$data->erp_employee_code=$request->erp_employee_code;
			$data->material_code= $request->material_code;
			$data->erp_material_code=$request->erp_material_code;
			$data->bank_code=$request->bank_code;
			$data->user_code=$request->user_code;
			$data->tax_code=$request->tax_code;
			$data->discount_code=$request->discount_code;
			$data->supplier_code=$request->supplier_code;
			$data->outlet_code=$request->outlet_code;
			$data->company_type_code=$request->company_type_code;
			$data->currency_code=$request->currency_code;
			$data->country_code= $request->country_code;
			$data->city_code=$request->city_code;
			$data->region_code=$request->region_code;
			$data->sub_region_code=$request->sub_region_code;
			$data->customer_type_code=$request->customer_type_code;
			$data->asset_category_code=$request->asset_category_code;
			$data->customer_category_code=$request->customer_category_code;
			$data->vehicle_brand_code=$request->vehicle_brand_code;
			$data->vehicle_type_code=$request->vehicle_type_code;
			$data->salesman_type_code=$request->salesman_type_code;
			$data->uom_code=$request->uom_code;
			$data->conversion_code=$request->conversion_code;
			$data->category_code=$request->material_group_code; 
			$data->brand_code=$request->brand_code;
			$data->role_code=$request->role_code;
			$data->expense_code=$request->expense_code;
			$data->target_code=$request->target_code;
			$data->location_code= $request->location_code;
			$data->payment_code=$request->payment_code;
			$data->expense_category_code=$request->expense_category_code;
			$data->vehicle_code=$request->vehicle_code;
			$data->supplier_type_code=$request->supplier_type_code;
			$data->invoice_number_code=$request->invoice_number_code;
			$data->order_number=$request->order_number;
			$data->unload_code=$request->unload_code;
			$data->load_code=$request->load_code;
			$data->return_sales_code=$request->return_sales_code;
			$data->company_order_code=$request->company_order_code;
			$data->expense_no=$request->expense_no;
			$data->company_expense_no=$request->company_expense_no;
			$data->delivery_order_no=$request->delivery_order_no;
			$data->company_invoice_no=$request->company_invoice_no;
			$data->company_colletion_number=$request->company_colletion_no;
			$data->outlet_expense_number=$request->outlet_expense_number;
			$data->company_credit_note_number=$request->company_credit_no;
			$data->counter_sales_no=$request->counter_sales_number;
			$data->client_code=$request->client_code;			
			$data->commission_range=$request->commission_range_code;			
			$data->type_code=$request->type_code;			
			$data->reason_code=$request->reason_code;			
			$data->category_codes=$request->category_codes;			
			$data->route_order_delivery=$request->route_order_delivery_no;			
			$data->route_return_delivery=$request->route_return_delivery_no;			
			$data->purchase_order_code=$request->purchase_order_code;			
			$data->grn_code=$request->grn_code;	
			$data->asset_tracking_code=$request->asset_tracking_code;	
			//$data->device_code=$request->device_code;
			$data->route_collection_code=$request->route_collection_no;	
			$data->counter_sales_code=$request->counter_sales_codes;	
			$data->purchase_return_code=$request->purchase_return_code;	
			$data->debit_note_code=$request->debit_note_code;	
			$data->stock_transfer_number=$request->stock_transfer_number;	
			$data->stock_adjustment_number=$request->stock_adjustment_number;	
			$data->outlet_stock_transfer_code=$request->outlet_stock_transfer_code;	
			$data->outlet_return_sales_no=$request->outlet_return_sales_no;	
			$data->gl_master_code=$request->gl_master_code;	
			$data->cost_center_code=$request->cost_center_code;	
			$data->budget_allocation_code=$request->budget_allocation_code;	 
			$data->pi_count_no=$request->pi_count_no;	 
			$data->company_return_order_code=$request->company_return_order_code;	 
			$data->account_subgroup_code=$request->account_subgroup_code;	  
			$data->site_code=$request->site_code;	  
			$data->asset_class_code=$request->asset_class_code;	  
			$data->assets_category_code=$request->assets_category_code;	  
			$data->asset_location_code=$request->asset_location_code;	  
			$data->asset_maintenance_schedule_code=$request->asset_maintenance_schedule_code;	  
			$data->employees_code=$request->employees_code;  
			$data->disposal_code=$request->disposal_code;  
			$data->disposal_request_no=$request->disposal_request_no;  
			$data->disposal_checkout_code=$request->disposal_checkout_code;  
			$data->reservation_no=$request->reservation_no;  
			$data->issue_no=$request->issue_no;  
			$data->document_no=$request->document_no;  
			$data->assign_task_code=$request->assign_task_code;  
			$data->daily_inspection_maintainance=$request->daily_inspection_maintainance;  
			$data->maintainance_request=$request->maintainance_request;  
			$data->bank_posting_code=$request->bank_posting_code;  
			$data->reverse_bp_code=$request->reverse_bp_code;  
			$data->fin_advance_paym_code=$request->fin_advance_paym_code;  
			$data->purchase_return_delivery_code=$request->purchase_return_delivery_code; 
			$data->send_for_repair_code=$request->send_for_repair_code; 
			$data->repair_return_code=$request->repair_return_code;  
			$data->check_out_code=$request->check_out_code;  
			$data->check_in_code=$request->check_in_code;  
			$data->assign_to_location_code=$request->assign_to_location_code;  
			$data->updated_user=Session::get('user_id'); 
			  
			$data->save();
			 
		  }    
    
    	  return redirect(route('manage_code'))->with('successMessage','Code Added Successfully');
	  }
	
 }
