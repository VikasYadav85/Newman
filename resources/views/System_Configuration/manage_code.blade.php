@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 <div class="page-title-icon">
	  <i class="pe-7s-medal icon-gradient bg-tempting-azure">
	  </i>
	 </div>
	 
		<div class="center">Manage Code 
		</div>
	</div>
	
		<div class="page-title-actions">
		</div>
   </div>
  </div>   
  
	    <div class="tab-content">
	     <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	      <div class="main-card mb-3 card">
	       <div class="card-body">
	        <form class="" action="{{ route('manage_code_store') }}" method="post">
	         @csrf
	          <div class="form-row">
	           <div class="col-md-4">
		        <div class="position-relative form-group"><label for="company_code" class="">Company Code</label><input autocomplete="off" name="company_code" id="company_code" placeholder="" type="text" value="{{$data->company_code}}" {{$comanyreadonly}} class="form-control" >		
		         <input autocomplete="off" name="updated_id" id="updated_id" value="{{$data->id}}" type="hidden">
		        </div>
	           </div>
			   
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="customer_code" class="">Customer Code</label><input name="customer_code" autocomplete="off" id="customer_code" placeholder="" type="text" value="{{$data->customer_code}}" {{$customerreadonly}} class="form-control"></div>
	    </div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="warehouse_code" class="">Warehouse Code</label><input name="warehouse_code" autocomplete="off" id="warehouse_code" placeholder="" type="text" value="{{$data->warehouse_code}}" {{$warehousereadonly}} class="form-control"></div>
	    </div>

		<div class="col-md-4">
			<div class="position-relative form-group"><label for="erp_asset_code" class="">Erp Asset Code</label><input name="erp_asset_code" autocomplete="off" id="erp_asset_code" placeholder="" type="text" value="{{$data->erp_asset_code}}" {{$erpassetreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="sales_area_code" class="">Sales Area Code</label>
		  <input autocomplete="off" name="sales_area_code" id="sales_area_code" placeholder="" type="text" value="{{$data->sales_area_code}}" {{$salesreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="route_code" class="">Route Code</label><input autocomplete="off" name="route_code" id="route_code" placeholder="" value="{{$data->route_code}}" {{$routereadonly}} type="text" class="form-control"></div>
		</div>
										 
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="salesman_code" class="">Salesman Code</label>
		   <input autocomplete="off" name="salesman_code" id="salesman_code" placeholder="" type="text" value="{{$data->salesman_code}}" {{$salesmanreadonly}} class="form-control"></div>
		</div>
		
	  <!-- <div class="col-md-4">
			<div class="position-relative form-group"><label for="erp_employee_code" class="">Erp Employee Code</label>
				<input autocomplete="off" name="erp_employee_code" id="erp_employee_code" placeholder="" value="{{$data->erp_employee_code}}" type="text" class="form-control"></div>
		 </div>-->
		 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="material_code" class="">Material Code</label>
		  <input autocomplete="off" name="material_code" id="material_code" placeholder="" type="text" value="{{$data->material_code}}" {{$materialreadonly}} class="form-control"></div>
		</div> 
										 
	  <!--  <div class="col-md-4">
			<div class="position-relative form-group"><label for="erp_material_code" class="">Erp Material Code</label>
				<input autocomplete="off" name="erp_material_code" id="erp_material_code" placeholder="" value="{{$data->erp_material_code}}" type="text" class="form-control"></div>
		 </div> -->
		 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="bank_code" class="">Bank Code</label>
		  <input autocomplete="off" name="bank_code" id="bank_code" placeholder="" type="text" value="{{$data->bank_code}}" {{$bankreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="user_code" class="">User Code</label><input autocomplete="off" name="user_code" id="user_code" placeholder="" type="text" value="{{$data->user_code}}" {{$user_readonly}} class="form-control"></div>
		</div>
										 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="tax_code" class="">Tax Code</label><input autocomplete="off" name="tax_code" id="tax_code" placeholder="" type="text" value="{{$data->tax_code}}" {{$taxreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
	     <div class="position-relative form-group"><label for="discount_code" class="">Discount Code</label>
		  <input autocomplete="off" name="discount_code" id="discount_code" placeholder="" value="{{$data->discount_code}}" {{$discountreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="supplier_code" class="">Supplier Code</label>
		  <input autocomplete="off" name="supplier_code" id="supplier_code" placeholder="" value="{{$data->supplier_code}}" {{$supplierreadonly}} type="text" class="form-control"></div>
		</div>
										 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="outlet_code" class="">Outlet Code</label><input autocomplete="off" name="outlet_code" id="outlet_code" placeholder="" type="text" value="{{$data->outlet_code}}" {{$outletreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="company_type_code" class="">Company Type Code</label><input autocomplete="off" name="company_type_code" id="company_type_code" placeholder="" type="text" value="{{$data->company_type_code}}" {{$companytypereadonly}}  class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="currency_code" class="">Currency Code</label><input name="currency_code" autocomplete="off" id="currency_code" placeholder="" type="text" value="{{$data->currency_code}}" {{$currencyreadonly}} class="form-control"></div>
		</div>
										 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="country_code" class="">Country Code</label><input autocomplete="off" name="country_code" id="country_code" placeholder="" type="text" value="{{$data->country_code}}" {{$countryreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="city_code" class="">City Code</label><input autocomplete="off" name="city_code" id="city_code" placeholder="" type="text" value="{{$data->city_code}}" {{$cityreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="region_code" class="">Region Code</label><input autocomplete="off" value="{{$data->region_code}}"  name="region_code" id="region_code" placeholder="" type="text" {{$regionreadonly}} class="form-control"></div>
		</div>
										  
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="sub_region_code" class="">Sub Region Code</label>
		  <input autocomplete="off" name="sub_region_code" id="sub_region_code" placeholder="" value="{{$data->sub_region_code}}" {{$subregionreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="customer_type_code" class="">Customer Type Code
		  </label>
		   <input autocomplete="off" name="customer_type_code" id="customer_type_code" placeholder="" value="{{$data->customer_type_code}}" {{$customertypereadonly}} type="text" class="form-control"></div>
		</div>
											 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="customer_category_code" class="">Customer Category Code</label><input autocomplete="off" name="customer_category_code" id="customer_category_code" placeholder="" value="{{$data->customer_category_code}}" {{$customercategoryreadonly}} type="text" class="form-control"></div>
		</div>
										 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="vehicle_brand_code" class="">Vehicle Brand Code
		  </label><input autocomplete="off" name="vehicle_brand_code" id="vehicle_brand_code" placeholder="" value="{{$data->vehicle_brand_code}}" {{$vehiclebrandreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="vehicle_type_code" class="">Vehicle Type Code</label>
		  <input autocomplete="off" name="vehicle_type_code" id="vehicle_type_code" placeholder="" value="{{$data->vehicle_type_code}}" {{$vehicletypereadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="salesman_type_code" class="">Salesman Type Code
		  </label><input autocomplete="off" name="salesman_type_code" id="salesman_type_code" placeholder="" value="{{$data->salesman_type_code}}" {{$salesmantypereadonly}} type="text" class="form-control"></div>
		</div>
										
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="uom_code" class="">UOM Code</label><input autocomplete="off" name="uom_code" id="uom_code" placeholder="" value="{{$data->uom_code}}" {{$uomreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="type_code" class="">Type Code</label>
		  <input autocomplete="off" name="type_code" id="type_code" placeholder="" type="text" value="{{$data->type_code}}" {{$typereadonly}} readonly class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="reason_code" class="">Reason Code</label>
		  <input autocomplete="off" name="reason_code" id="reason_code" placeholder="" type="text" value="{{$data->reason_code}}" {{$reasonreadonly}} readonly class="form-control"></div>
		</div>
      
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="category_code" class="">Category Code</label>
		  <input autocomplete="off" name="category_code" id="category_code" placeholder="" type="text" value="{{$data->category_code}}" {{$mcategoryreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="brand_code" class="">Brand Code</label>
		  <input autocomplete="off" name="brand_code" id="brand_code" placeholder="" type="text" value="{{$data->brand_code}}" {{$brandtypereadonly}} class="form-control"></div>
		</div>
										 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="role_code" class="">Role Code</label>
		  <input autocomplete="off" name="role_code" id="role_code" placeholder="" type="text" value="{{$data->role_code}}" {{$userrole_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="expense_code" class="">Expense Code</label>
		  <input autocomplete="off" name="expense_code" id="expense_code" placeholder="" type="text" value="{{$data->expense_code}}" {{$expensetypereadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="target_code" class="">Target Code
		  </label>
		   <input autocomplete="off" name="target_code" id="target_code" placeholder="" type="text" value="{{$data->target_code}}" {{$salestargettype_readonly}} class="form-control"></div>
		</div>
										 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="location_code" class="">Location Code</label>
		  <input autocomplete="off" name="location_code" id="location_code" placeholder="" value="{{$data->location_code}}" {{$locationreadonly}} type="text" class="form-control">
		 </div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="payment_code" class="">Payment Code</label>
		  <input autocomplete="off" name="payment_code" id="payment_code" placeholder="" value="{{$data->payment_code}}" {{$paytermreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="expense_category_code" class="">Expense Category Code</label><input autocomplete="off" name="expense_category_code" id="expense_category_code" placeholder="" value="{{$data->expense_category_code}}" {{$expensecategoryreadonly}} type="text" class="form-control"></div>
		</div>
										  
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="vehicle_code" class="">Vehicle Code</label>
		  <input autocomplete="off" name="vehicle_code" id="vehicle_code" placeholder="" type="text" value="{{$data->vehicle_code}}" {{$vehiclereadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="supplier_type_code" class="">Supplier Type Code
		  </label>
		   <input autocomplete="off" name="supplier_type_code" id="supplier_type_code" placeholder="" type="text" value="{{$data->supplier_type_code}}" {{$suppliertypereadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="trading_center_code" class="">Trading Center Code
		  </label><input autocomplete="off" name="trading_center_code" id="trading_center_code" placeholder="" type="text" value="{{$data->trading_center_code}}" {{$tradingcenter_readonly}} class="form-control"></div>
		</div>
										
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="invoice_number_code" class="">Invoice Number Code</label><input autocomplete="off" name="invoice_number_code" id="invoice_number_code" placeholder="" type="text" value="{{$data->invoice_number_code}}" {{$uroute_invoice_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="unload_code" class="">Unload Code</label><input  autocomplete="off" name="unload_code" id="unload_code" placeholder="" type="text" value="{{$data->unload_code}}" {{$unload_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="load_code" class="">Load Code</label><input autocomplete="off" name="load_code" id="load_code" placeholder="" type="text" value="{{$data->load_code}}" {{$load_readonly}} class="form-control"></div>
		</div>
											
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="return_sales_code" class="">Return Number Code</label><input autocomplete="off" name="return_sales_code" id="invoice_number_code" placeholder="" type="text" value="{{$data->return_sales_code}}" {{$return_sales_readonly}} class="form-control"></div>
		</div>
											
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="company_order_code" class="">Company Order Code
		  </label><input autocomplete="off" name="company_order_code" id="company_order_code" placeholder="" type="text" value="{{$data->company_order_code}}" {{$compay_order_readonly}} class="form-control"></div>
		</div>
											
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="expense_no" class="">Route Expense Number</label>
		  <input autocomplete="off" name="expense_no" id="expense_no" placeholder="" type="text" value="{{$data->expense_no}}" {{$expenses_readonly}} class="form-control"></div>
		</div>
										
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="expense_no" class="">Company Expense Number</label>
		  <input autocomplete="off" name="company_expense_no" id="company_expense_no" placeholder="" type="text" value="{{$data->company_expense_no}}" {{$company_expenses_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="order_number" class="">Delivery Order Number</label>
		  <input autocomplete="off" name="delivery_order_no" id="delivery_order_no" placeholder="" type="text" value="{{$data->delivery_order_no}}" {{$delivery_order_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="order_number" class="">Company Invoice Number</label>
		  <input autocomplete="off" name="company_invoice_no" id="company_invoice_no" placeholder="" type="text" value="{{$data->company_invoice_no}}" {{$company_invoice_readonly}} class="form-control"></div>
		</div>
										 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="company_credit_no" class="">Company Credit Note Number</label><input autocomplete="off" name="company_credit_no" id="company_credit_no" placeholder="" type="text" value="{{$data->company_credit_note_number}}" {{$company_credit_readonly}} class="form-control"></div>
		</div> 
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="company_colletion_no" class="">Company Colletion Number</label><input autocomplete="off" name="company_colletion_no" id="company_colletion_no" placeholder="" type="text" value="{{$data->company_colletion_number}}" {{$company_collection_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="outlet_expense_number" class="">Outlet Expense Number</label><input  autocomplete="off" name="outlet_expense_number" id="outlet_expense_number" placeholder="" type="text" value="{{$data->outlet_expense_number}}" {{$outlet_expense_readonly}} class="form-control"></div>
		</div>
										
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="counter_sales_number" class="">Outlet Counter Sales Number</label><input autocomplete="off" name="counter_sales_number" id="counter_sales_number" placeholder="" type="text" value="{{$data->counter_sales_no}}" {{$outlet_countersales_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="client_code" class="">Master Client Number</label>
		  <input autocomplete="off" name="client_code" id="client_code" placeholder="" type="text" value="{{$data->client_code}}" {{$client_readonly}} class="form-control"></div>
		</div> 
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="commission_range_code" class="">Commission Range Code</label><input  autocomplete="off" name="commission_range_code" id="commission_range_code" placeholder="" type="text" value="{{$data->commission_range}}" {{$outlet_expense_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="category_codes" class="">Category Codes</label><input  autocomplete="off" name="category_codes" id="category_codes" placeholder="" type="text" value="{{$data->category_codes}}" {{$category_codes_readonly}} class="form-control" readonly></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="gl_master" class="">GL Master Code</label><input  autocomplete="off" name="gl_master" id="gl_master" placeholder="" type="text" value="{{$data->gl_master_code}}" {{$gl_master_number_readonly}} class="form-control" readonly></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="cost_center" class="">Cost Center Code</label><input  autocomplete="off" name="cost_center" id="cost_center" placeholder="" type="text" value="{{$data->cost_center_code}}" {{$cost_center_number_readonly}} class="form-control" readonly></div>
		</div>
		
	</div>
				
		<div class="form-row">
		 <div class="col-md-5"></div>
		  <button class="mt-3 btn btn-primary btn-lg">Manage Code</button>
		  <!--<div class="col-md-0.5"></div>
		  <button class="mt-3 btn btn-danger  btn-lg">Cancel</button> -->
		</div>
		</form>
	  </div>
    </div>
  </div>
@include('theme_layout/footer')      