@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
 <br>
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading"> 
		<div class="center">Manage Code List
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
			 <p class="h3">Company Transaction</p>
	         <div class="form-row"> 
				<div class="col-md-4">
				 <div class="position-relative form-group"><label for="counter_sales_code" class="ml-2 font-weight-bold">Company Counter Sales Number</label><input autocomplete="off" name="counter_sales_codes" id="counter_sales_code" placeholder="" type="text" value="{{$data->counter_sales_code}}" {{$company_counter_sales_readonly}}  class="form-control"></div>
				</div>  
			 
			  <div class="col-md-4">
		       <div class="position-relative form-group"><label for="company_order_code" class="ml-2 font-weight-bold">Company Order Number
		         </label><input autocomplete="off" name="company_order_code" id="company_order_code" placeholder="" type="text" value="{{$data->company_order_code}}" {{$compay_order_readonly}} class="form-control">
			   </div>
		      </div>
			  
			  <div class="col-md-4">
		       <div class="position-relative form-group"><label for="order_number" class="ml-2 font-weight-bold">Delivery Order Number</label>
		       <input autocomplete="off" name="delivery_order_no" id="delivery_order_no" placeholder="" type="text" value="{{$data->delivery_order_no}}" {{$delivery_order_readonly}} class="form-control">
			  </div>
	         </div>
			 
			 <div class="col-md-4">
		      <div class="position-relative form-group"><label for="order_number" class="ml-2 font-weight-bold">Company Invoice Number</label>
		        <input autocomplete="off" name="company_invoice_no" id="company_invoice_no" placeholder="" type="text" value="{{$data->company_invoice_no}}" {{$company_invoice_readonly}} class="form-control">
			  </div>
		     </div>
			 
			 <div class="col-md-4">
		      <div class="position-relative form-group"><label for="company_colletion_no" class="ml-2 font-weight-bold">Company Collection Number</label><input autocomplete="off" name="company_colletion_no" id="company_colletion_no" placeholder="" type="text" value="{{$data->company_colletion_number}}" {{$company_collection_readonly}} class="form-control"></div>
		    </div>
			
			<div class="col-md-4">
		     <div class="position-relative form-group"><label for="company_credit_no" class="ml-2 font-weight-bold">Company Credit Note Number</label><input autocomplete="off" name="company_credit_no" id="company_credit_no" placeholder="" type="text" value="{{$data->company_credit_note_number}}" {{$company_credit_readonly}} class="form-control"  >
			 </div>
		   </div>
		   
		   <div class="col-md-4">
		    <div class="position-relative form-group"><label for="expense_no" class="ml-2 font-weight-bold">Company Expense Number</label>
		     <input autocomplete="off" name="company_expense_no" id="company_expense_no" placeholder="" type="text" value="{{$data->company_expense_no}}" {{$company_expenses_readonly}} class="form-control">
			 </div>
		  </div>
		  
		  <div class="col-md-4">
		    <div class="position-relative form-group"><label for="expense_no" class="ml-2 font-weight-bold">Delivery Return Number</label>
		     <input autocomplete="off" name="delivery_return_code" id="delivery_return_code" placeholder="" type="text" value="{{$data->delivery_return_order_number}}" {{$delivery_return_result_readonly}} class="form-control">
			 </div>
		  </div>
		  
		  <div class="col-md-4">
		    <div class="position-relative form-group"><label for="expense_no" class="ml-2 font-weight-bold">Company Return Order Number</label>
		     <input autocomplete="off" name="company_return_order_code" id="company_return_order_code" placeholder="" type="text" value="{{$data->company_return_order_code}}" {{ $company_return_order_code_readonly }} class="form-control"> 
			 </div>
		  </div>
		  
		  
		  
	   </div>
	   <br>
	   <p class="h3">Stock Management</p> 
	   
	  <div class="form-row">
        <div class="col-md-4">
		 <div class="position-relative form-group"><label for="warehouse_code" class="ml-2 font-weight-bold">Warehouse Code</label><input name="warehouse_code" autocomplete="off" id="warehouse_code" placeholder="" type="text" value="{{$data->warehouse_code}}" {{$warehousereadonly}} class="form-control"></div>
	    </div>	  
  
        <div class="col-md-4">
		 <div class="position-relative form-group"><label for="stock_transfer_number" class="ml-2 font-weight-bold">Stock Transfer Number</label><input name="stock_transfer_number" autocomplete="off" id="stock_transfer_number" placeholder="" type="text" value="{{$data->stock_transfer_number}}" {{$warehousereadonly}} class="form-control"></div>
	    </div>	  
	  
        <div class="col-md-4">
		 <div class="position-relative form-group"><label for="stock_adjustment_number" class="ml-2 font-weight-bold">Stock Adjustment Number</label><input name="stock_adjustment_number" autocomplete="off" id="stock_adjustment_number" placeholder="" type="text" value="{{$data->stock_adjustment_number}}" {{$warehousereadonly}} class="form-control"></div>
	    </div>	
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="pi_count_no" class="ml-2 font-weight-bold">PI Count Number</label><input name="pi_count_no" autocomplete="off" id="pi_count_no" placeholder="" type="text" value="{{$data->pi_count_no}}" {{$pi_count_no_readonly}} class="form-control"></div>
	    </div>	
 
	  </div>  
	   
	   <br>
	  <p class="h3">Route Transaction</p>
      <div class="form-row">
         <div class="col-md-4">
		   <div class="position-relative form-group"><label for="load_code" class="ml-2 font-weight-bold">Salesman Load Number</label><input autocomplete="off" name="load_code" id="load_code" placeholder="" type="text" value="{{$data->load_code}}" {{$load_readonly}} class="form-control">
		   </div>
		 </div>
		 
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="unload_code" class="ml-2 font-weight-bold">Salesman Unload Number</label><input  autocomplete="off" name="unload_code" id="unload_code" placeholder="" type="text" value="{{$data->unload_code}}" {{$unload_readonly}} class="form-control"></div>
		 </div>
		 
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="invoice_number_code" class="ml-2 font-weight-bold">Route Invoice Number</label><input autocomplete="off" name="invoice_number_code" id="invoice_number_code" placeholder="" type="text" value="{{$data->invoice_number_code}}" {{$uroute_invoice_readonly}} class="form-control"></div>
		 </div>
		 
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="return_sales_code" class="ml-2 font-weight-bold">Route Return Number</label><input autocomplete="off" name="return_sales_code" id="invoice_number_code" placeholder="" type="text" value="{{$data->return_sales_code}}" {{$return_sales_readonly}} class="form-control"></div>
		 </div>
		 
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="expense_no" class="ml-2 font-weight-bold">Route Expense Number</label>
		   <input autocomplete="off" name="expense_no" id="expense_no" placeholder="" type="text" value="{{$data->expense_no}}" {{$expenses_readonly}} class="form-control"></div>
		 </div>
		  <div class="col-md-4">
		  <div class="position-relative form-group"><label for="route_order_no" class="ml-2 font-weight-bold">Route Order Number</label>
		   <input autocomplete="off" name="route_order_no" id="route_order_no" placeholder="" type="text" value="{{$data->route_order_no_code}}" {{$uroute_order_readonly}} class="form-control"></div>
		 </div>
		  <div class="col-md-4">
		  <div class="position-relative form-group"><label for="route_order_no" class="ml-2 font-weight-bold">Route Order Delivery Number</label>
		   <input autocomplete="off" name="route_order_delivery_no" id="route_order_delivery_no" placeholder="" type="text" value="{{$data->route_order_delivery}}" {{$uroute_delivery_readonly}} class="form-control"></div>
		 </div>
		  <div class="col-md-4">
		  <div class="position-relative form-group"><label for="route_order_no" class="ml-2 font-weight-bold">Route Return Delivery Number</label>
		   <input autocomplete="off" name="route_return_delivery_no" id="route_return_delivery_no" placeholder="" type="text" value="{{$data->route_return_delivery}}" {{$uroute_delivery_readonly}} class="form-control"></div>
		 </div>
		  <div class="col-md-4">
		  <div class="position-relative form-group"><label for="route_order_no" class="ml-2 font-weight-bold">Route Collection Number</label>
		   <input autocomplete="off" name="route_collection_no" id="route_collection_no" placeholder="" type="text" value="{{$data->route_collection_code}}" {{$rcollection_route_readonly}} class="form-control"></div>
		 </div>
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="trip_code" class="ml-2 font-weight-bold">Trip Number</label>
		   <input autocomplete="off" name="trip_code" id="trip_code" placeholder="" type="text" value="{{$data->trip_code}}" {{$trip_code_readonly}} class="form-control"></div>
		 </div>
		  <div class="col-md-4">
		  <div class="position-relative form-group"><label for="stock_recanciation" class="ml-2 font-weight-bold">Stock Reconciation Number</label>
		   <input autocomplete="off" name="stock_recanciation" id="stock_recanciation" placeholder="" type="text" value="{{$data->stock_recanciation}}" {{$stock_recanciation_readonly}} class="form-control"></div>
		 </div>
		  
		 
	    </div>
		 
	   <br>
	   <p class="h3">Outlet Transaction</p>
       <div class="form-row"> 
	     <div class="col-md-4">
		  <div class="position-relative form-group"><label for="counter_sales_number" class="ml-2 font-weight-bold">Outlet Counter Sales Number</label><input autocomplete="off" name="counter_sales_number" id="counter_sales_number" placeholder="" type="text" value="{{$data->counter_sales_no}}" {{$outlet_countersales_readonly}} class="form-control"></div>
		</div>
		
        <div class="col-md-4">
		  <div class="position-relative form-group"><label for="outlet_expense_number" class="ml-2 font-weight-bold">Outlet Expense Number</label><input  autocomplete="off" name="outlet_expense_number" id="outlet_expense_number" placeholder="" type="text" value="{{$data->outlet_expense_number}}" {{$outlet_expense_readonly}} class="form-control"></div>
		</div> 
		<div class="col-md-4">
		  <div class="position-relative form-group"><label for="outlet_return_sales_no" class="ml-2 font-weight-bold">Outlet Return Number</label><input  autocomplete="off" name="outlet_return_sales_no" id="outlet_return_sales_no" placeholder="" type="text" value="{{$data->outlet_return_sales_no}}" {{$outlet_return_sales_readonly}} class="form-control"></div>
		</div>
		<div class="col-md-4">
		  <div class="position-relative form-group"><label for="outlet_stock_transfer_code" class="ml-2 font-weight-bold">Outlet Stock Transfer Number</label><input  autocomplete="off" name="outlet_stock_transfer_code" id="outlet_stock_transfer_code" placeholder="" type="text" 
		  value="{{$data->outlet_stock_transfer_code}}"{{$outlet_stock_transfer_readonly}} class="form-control"></div>
		</div>
	  </div>
	  
	   <br>
	   <p class="h3">Master Data Configuration</p>
       <div class="form-row"> 
	   
	   <div class="col-md-4">
		 <div class="position-relative form-group"><label for="client_code" class="ml-2 font-weight-bold"> Client Code</label>
		  <input autocomplete="off" name="client_code" id="client_code" placeholder="" type="text" value="{{$data->client_code}}" {{$client_readonly}} class="form-control"></div>
	   </div>
	   
	   <div class="col-md-4">
		 <div class="position-relative form-group"><label for="company_code" class="ml-2 font-weight-bold">Company Code</label><input autocomplete="off" name="company_code" id="company_code" placeholder="" type="text" value="{{$data->company_code}}" {{$comanyreadonly}} class="form-control" >		
		 <input autocomplete="off" name="updated_id" id="updated_id" value="{{$data->id}}" type="hidden">
		 </div>
	   </div>
	   
       <div class="col-md-4">
		 <div class="position-relative form-group"><label for="customer_code" class="ml-2 font-weight-bold">Customer Code</label><input name="customer_code" autocomplete="off" id="customer_code" placeholder="" type="text" value="{{$data->customer_code}}" {{$customerreadonly}} class="form-control"></div>
	   </div>
        
        <div class="col-md-4">
		 <div class="position-relative form-group"><label for="vehicle_code" class="ml-2 font-weight-bold">Vehicle Code</label>
		  <input autocomplete="off" name="vehicle_code" id="vehicle_code" placeholder="" type="text" value="{{$data->vehicle_code}}" {{$vehiclereadonly}} class="form-control"></div>
		</div>
      
         <div class="col-md-4">
		 <div class="position-relative form-group"><label for="sales_area_code" class="ml-2 font-weight-bold">Sales Area Code</label>
		  <input autocomplete="off" name="sales_area_code" id="sales_area_code" placeholder="" type="text" value="{{$data->sales_area_code}}" {{$salesreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="route_code" class="ml-2 font-weight-bold">Route Code</label><input autocomplete="off" name="route_code" id="route_code" placeholder="" value="{{$data->route_code}}" {{$routereadonly}} type="text" class="form-control"></div>
		</div>	  
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="trading_center_code" class="ml-2 font-weight-bold">Trading Center Code
		  </label><input autocomplete="off" name="trading_center_code" id="trading_center_code" placeholder="" type="text" value="{{$data->trading_center_code}}" {{$tradingcenter_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="salesman_code" class="ml-2 font-weight-bold">Salesman Code</label>
		   <input autocomplete="off" name="salesman_code" id="salesman_code" placeholder="" type="text" value="{{$data->salesman_code}}" {{$salesmanreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="material_code" class="ml-2 font-weight-bold">Material Code</label>
		  <input autocomplete="off" name="material_code" id="material_code" placeholder="" type="text" value="{{$data->material_code}}" {{$materialreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="bank_code" class="ml-2 font-weight-bold">Bank Code</label>
		  <input autocomplete="off" name="bank_code" id="bank_code" placeholder="" type="text" value="{{$data->bank_code}}" {{$bankreadonly}} class="form-control"></div>
		</div>
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="tax_code" class="ml-2 font-weight-bold">Tax Code</label><input autocomplete="off" name="tax_code" id="tax_code" placeholder="" type="text" value="{{$data->tax_code}}" {{$taxreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
	     <div class="position-relative form-group"><label for="discount_code" class="ml-2 font-weight-bold">Discount Code</label>
		  <input autocomplete="off" name="discount_code" id="discount_code" placeholder="" value="{{$data->discount_code}}" {{$discountreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="supplier_code" class="ml-2 font-weight-bold">Supplier Code</label>
		  <input autocomplete="off" name="supplier_code" id="supplier_code" placeholder="" value="{{$data->supplier_code}}" {{$supplierreadonly}} type="text" class="form-control"></div>
		</div> 
										 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="outlet_code" class="ml-2 font-weight-bold">Outlet Code</label><input autocomplete="off" name="outlet_code" id="outlet_code" placeholder="" type="text" value="{{$data->outlet_code}}" {{$outletreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="type_code" class="ml-2 font-weight-bold">Material Type Code</label>
		  <input autocomplete="off" name="type_code" id="type_code" placeholder="" type="text" value="{{$data->type_code}}" {{$typereadonly}}   class="form-control"></div>
		</div>
		 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="cost_center" class="">Cost Center Code</label><input  autocomplete="off" name="cost_center_code" id="cost_center" placeholder="" type="text" value="{{$data->cost_center_code}}" {{$cost_center_number_readonly}}  class="form-control" ></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="salesman_target" class="">Salesman Target Code</label><input  autocomplete="off" name="salesman_target" id="salesman_target" placeholder="" type="text" value="{{$data->salesman_target}}" {{$salesman_target_readonly}} class="form-control" ></div>
		</div>
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="master_promotion_code" class="">Master Promotion Code</label><input  autocomplete="off" name="master_promotion_code" id="master_promotion_code" placeholder="" type="text" value="{{$data->master_promotion_code}}" {{$master_promotion_code_readonly}} class="form-control" ></div>
		</div>  
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="budget_allocation_code" class="">Budget Allocation Code</label><input  autocomplete="off" name="budget_allocation_code" id="budget_allocation_code" placeholder="" type="text" value="{{$data->budget_allocation_code}}" {{$budget_allocation_code_readonly}} class="form-control" ></div>
		</div>  
	 </div>
	 <br>
	  
	  <p class="h3">Parameters Configuration</p>
       <div class="form-row"> 
	   
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="company_type_code" class="ml-2 font-weight-bold">Company Type Code</label><input autocomplete="off" name="company_type_code" id="company_type_code" placeholder="" type="text" value="{{$data->company_type_code}}" {{$companytypereadonly}}  class="form-control"></div>
		</div>
		  
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="commission_range_code" class="ml-2 font-weight-bold">Commission Range Code</label><input  autocomplete="off" name="commission_range_code" id="commission_range_code" placeholder="" type="text" value="{{$data->commission_range}}" {{$outlet_expense_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="currency_code" class="ml-2 font-weight-bold">Currency Code</label><input name="currency_code" autocomplete="off" id="currency_code" placeholder="" type="text" value="{{$data->currency_code}}" {{$currencyreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="country_code" class="ml-2 font-weight-bold">Country Code</label><input autocomplete="off" name="country_code" id="country_code" placeholder="" type="text" value="{{$data->country_code}}" {{$countryreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="city_code" class="ml-2 font-weight-bold">City Code</label><input autocomplete="off" name="city_code" id="city_code" placeholder="" type="text" value="{{$data->city_code}}" {{$cityreadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="region_code" class="ml-2 font-weight-bold">Region Code</label><input autocomplete="off" value="{{$data->region_code}}"  name="region_code" id="region_code" placeholder="" type="text" {{$regionreadonly}} class="form-control"></div>
		</div>
										  
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="sub_region_code" class="ml-2 font-weight-bold">Sub Region Code</label>
		  <input autocomplete="off" name="sub_region_code" id="sub_region_code" placeholder="" value="{{$data->sub_region_code}}" {{$subregionreadonly}} type="text" class="form-control"></div>
		</div>
		
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="expense_category_code" class="ml-2 font-weight-bold">Expense Category Code</label><input autocomplete="off" name="expense_category_code" id="expense_category_code" placeholder="" value="{{$data->expense_category_code}}" {{$expensecategoryreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="reason_code" class="ml-2 font-weight-bold">Reason Code</label>
		  <input autocomplete="off" name="reason_code" id="reason_code" placeholder="" type="text" value="{{$data->reason_code}}" {{$reasonreadonly}}   class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="customer_type_code" class="ml-2 font-weight-bold">Customer Type Code
		  </label>
		   <input autocomplete="off" name="customer_type_code" id="customer_type_code" placeholder="" value="{{$data->customer_type_code}}" {{$customertypereadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="asset_category_code" class="ml-2 font-weight-bold">Asset Category Code
		  </label>
		   <input autocomplete="off" name="asset_category_code" id="asset_category_code" placeholder="" value="{{$data->asset_category_code}}" {{$assetcategoryreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		  <div class="position-relative form-group"><label for="customer_category_code" class="ml-2 font-weight-bold">Customer Category Code</label><input autocomplete="off" name="customer_category_code" id="customer_category_code" placeholder="" value="{{$data->customer_category_code}}" {{$customercategoryreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="payment_code" class="ml-2 font-weight-bold">Payment Code</label>
		  <input autocomplete="off" name="payment_code" id="payment_code" placeholder="" value="{{$data->payment_code}}" {{$paytermreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="vehicle_type_code" class="ml-2 font-weight-bold">Vehicle Type Code</label>
		  <input autocomplete="off" name="vehicle_type_code" id="vehicle_type_code" placeholder="" value="{{$data->vehicle_type_code}}" {{$vehicletypereadonly}} type="text" class="form-control"></div>
		</div>
										 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="vehicle_brand_code" class="ml-2 font-weight-bold">Vehicle Brand Code
		  </label><input autocomplete="off" name="vehicle_brand_code" id="vehicle_brand_code" placeholder="" value="{{$data->vehicle_brand_code}}" {{$vehiclebrandreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="brand_code" class="ml-2 font-weight-bold">Material Brand Code</label>
		  <input autocomplete="off" name="brand_code" id="brand_code" placeholder="" type="text" value="{{$data->brand_code}}" {{$brandtypereadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="uom_code" class="ml-2 font-weight-bold">UOM Code</label><input autocomplete="off" name="uom_code" id="uom_code" placeholder="" value="{{$data->uom_code}}" {{$uomreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4"> 
		 <div class="position-relative form-group"><label for="conversion_code" class="ml-2 font-weight-bold">Unit Conversion Code</label><input autocomplete="off" name="conversion_code" id="conversion_code" placeholder="" value="{{$data->conversion_code}}" {{$conversionreadonly}} type="text" class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="category_codes" class="ml-2 font-weight-bold">Material Category Code</label><input  autocomplete="off" name="category_codes" id="category_codes" placeholder="" type="text" value="{{$data->category_codes}}" {{$category_codes_readonly}} class="form-control"  ></div>
		</div>
		
		
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="expense_code" class="ml-2 font-weight-bold">Expense Code</label>
		  <input autocomplete="off" name="expense_code" id="expense_code" placeholder="" type="text" value="{{$data->expense_code}}" {{$expensetypereadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="location_code" class="ml-2 font-weight-bold">Storage Location Code</label>
		  <input autocomplete="off" name="location_code" id="location_code" placeholder="" value="{{$data->location_code}}" {{$locationreadonly}} type="text" class="form-control">
		 </div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="supplier_type_code" class="ml-2 font-weight-bold">Supplier Type Code
		  </label>
		   <input autocomplete="off" name="supplier_type_code" id="supplier_type_code" placeholder="" type="text" value="{{$data->supplier_type_code}}" {{$suppliertypereadonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="supplier_type_code" class="ml-2 font-weight-bold">Material Group Code
		  </label>
		   <input autocomplete="off" name="material_group_code" id="material_group_code" placeholder="" type="text" value="{{$data->category_code}}" {{$material_group_code_readonly}}  class="form-control"></div>
		</div> 
	</div>
	
		 
	  <!-- <div class="col-md-4">
			<div class="position-relative form-group"><label for="erp_asset_code" class="">Erp Asset Code</label><input name="erp_asset_code" autocomplete="off" id="erp_asset_code" placeholder="" type="text" value="{{$data->erp_asset_code}}" {{$erpassetreadonly}} class="form-control"></div>
		  </div>
	  
	  <div class="col-md-4">
			<div class="position-relative form-group"><label for="erp_employee_code" class="">Erp Employee Code</label>
				<input autocomplete="off" name="erp_employee_code" id="erp_employee_code" placeholder="" value="{{$data->erp_employee_code}}" type="text" class="form-control"></div>
		 </div>-->
		 
		 
										 
	  <!--  <div class="col-md-4">
			<div class="position-relative form-group"><label for="erp_material_code" class="">Erp Material Code</label>
				<input autocomplete="off" name="erp_material_code" id="erp_material_code" placeholder="" value="{{$data->erp_material_code}}" type="text" class="form-control"></div>
		 </div> -->
		 
		<!-- <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="target_code" class="">Target Code
		  </label>
		   <input autocomplete="off" name="target_code" id="target_code" placeholder="" type="text" value="{{$data->target_code}}" {{$salestargettype_readonly}} class="form-control"></div>
		</div> 
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="category_code" class="">Category Code</label>
		  <input autocomplete="off" name="category_code" id="category_code" placeholder="" type="text" value="{{$data->category_code}}" {{$mcategoryreadonly}} class="form-control"></div>
		</div>
		-->
		<br>
	   <p class="h3">User & Role Configuration</p>
       <div class="form-row"> 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="user_code" class="ml-2 font-weight-bold">User Code</label><input autocomplete="off" name="user_code" id="user_code" placeholder="" type="text" value="{{$data->user_code}}" {{$user_readonly}} class="form-control"></div>
		</div>
			 						 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="role_code" class="ml-2 font-weight-bold">Role Code</label>
		  <input autocomplete="off" name="role_code" id="role_code" placeholder="" type="text" value="{{$data->role_code}}" {{$userrole_readonly}} class="form-control"></div>
		</div> 
	   </div>
	   
	 <p class="h3">Purchase Transaction</p>
		<div class="form-row"> 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="purchase_order_code" class="ml-2 font-weight-bold">Purchase Order Number</label><input autocomplete="off" name="purchase_order_code" id="purchase_order_code" placeholder="" type="text" value="{{$data->purchase_order_code}}" {{$purchase_readonly}} class="form-control"></div>
		</div>
         
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="grn_code" class="ml-2 font-weight-bold">Good  Receipt Note</label><input autocomplete="off" name="grn_code" id="grn_code" placeholder="" type="text" value="{{$data->grn_code}}" {{$grn_readonly}} class="form-control"></div>
		</div>
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="purchase_return_code" class="ml-2 font-weight-bold">Purchase Return Number</label><input autocomplete="off" name="purchase_return_code" id="purchase_return_code" placeholder="" type="text" value="{{$data->purchase_return_code}}" {{$purchase_return_code_readonly}}   class="form-control"></div>
		</div>
        
		<div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="debit_note_code" class="ml-2 font-weight-bold">Debit Note Number</label>
		 <input autocomplete="off" name="debit_note_code" id="debit_note_code" placeholder="" type="text" value="{{$data->debit_note_code}}" {{$debit_note_code_readonly}} class="form-control"> 
		 </div>
		</div>  
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="purchase_collection_code" class="ml-2 font-weight-bold">Purchase Collection Number</label>
		 <input autocomplete="off" name="purchase_collection_code" id="purchase_collection_code" placeholder="" type="text" value="{{$data->purchase_collection_code}}" {{$purchase_collection_code_readonly}} class="form-control">
		 </div>
		</div> 
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="invoice_verification_code" class="ml-2 font-weight-bold">Invoice Verification Number</label>
		 <input autocomplete="off" name="invoice_verification_code" id="invoice_verification_code" placeholder="" type="text" value="{{$data->invoice_verification_code}}" {{$invoice_verification_code_readonly}} class="form-control">
		 </div>
		</div>  
        
       </div>
		
		<p class="h3">Merchandising</p>
		<div class="form-row"> 
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="asset_tracking_code" class="ml-2 font-weight-bold">Asset Tracking Number</label><input autocomplete="off" name="asset_tracking_code" id="asset_tracking_code" placeholder="" type="text" value="{{$data->asset_tracking_code}}" {{$asset_readonly}} class="form-control"></div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="asset_code" class="ml-2 font-weight-bold">Asset Number</label><input autocomplete="off" name="asset_code" id="asset_code" placeholder="" type="text" value="{{$data->asset_code}}" {{$asset_code_readonly}} class="form-control"></div>
		</div>
		
		 <div class="col-md-4">
		 <div class="position-relative form-group"><label for="planogram_code" class="ml-2 font-weight-bold">Planogram Number</label><input autocomplete="off" name="planogram_code" id="planogram_code" placeholder="" type="text" value="{{$data->planogram_code}}" {{$planogram_code_readonly}} class="form-control"></div>
		</div>
		
		  
        </div>
		
		 <div class="form-row">
         <h3>Asset Management</h3>
		</div>
		<div class="form-row">
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="assets_category_code" class="ml-2 font-weight-bold">Assets Category Code</label><input autocomplete="off" name="assets_category_code" id="assets_category_code" placeholder="" type="text" value="{{$data->assets_category_code}}" {{$assets_category_readonly}} class="form-control"></div>
		</div>  
		
			<div class="col-md-4">
		 <div class="position-relative form-group"><label for="site_code" class="ml-2 font-weight-bold">Site Code</label><input autocomplete="off" name="site_code" id="site_code" placeholder="" type="text" value="{{$data->site_code}}" {{$site_code_readonly}} class="form-control"></div>
		</div>  
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="spare_part_code" class="ml-2 font-weight-bold">Spare Part  Code</label><input autocomplete="off" name="spare_part_code" id="spare_part_code" placeholder="" type="text" value="{{$data->spare_part_code}}" {{$spare_part_master_code_readonly}} class="form-control"></div> 
		</div>  
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="employees_code" class="ml-2 font-weight-bold">Employees  Code</label><input autocomplete="off" name="employees_code" id="employees_code" placeholder="" type="text" value="{{$data->employees_code}}" {{$employees_master_code_readonly}} class="form-control"></div> 
		</div>  
		
		
		
		
	   </div>
		
		<div class="form-row">
         <h3>Device Management</h3>
		</div>
		<div class="form-row">
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="asset_tracking_code" class="ml-2 font-weight-bold">Device Enrollment Number</label><input autocomplete="off" name="asset_tracking_code" id="asset_tracking_code" placeholder="" type="text" value="{{$data->device_enrollment_code}}" {{$enroll_code_readonly}} class="form-control"></div>
		</div>  
	   </div>
	   
	   <div class="form-row">
         <h3>Account Setup</h3>
		</div>
		<div class="form-row">
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="account_subgroup_code" class="ml-2 font-weight-bold">Account Sub Group Code</label><input autocomplete="off" name="account_subgroup_code" id="account_subgroup_code" placeholder="" type="text" value="{{$data->account_subgroup_code}}" {{$account_sub_group_code_readonly}} class="form-control"></div>
		</div>  
	   </div> 
	   
	   <div class="form-row">
         <h3>Assign Task</h3>
		</div>
		<div class="form-row">
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="account_subgroup_code" class="ml-2 font-weight-bold">Assign Task Code</label><input autocomplete="off" name="assign_task_code" id="assign_task_code" placeholder="" type="text" value="{{$data->assign_task_code}}" {{$assign_task_code_readonly}} class="form-control"></div>
		</div>  
	   </div> 
		 
	  </div>
		
		<div class="full-width-box text-center mb-4">		 
		  <button class="mt-3 btn btn-primary btn-lg">Manage Code</button>
		  <!--<div class="col-md-0.5"></div>
		  <button class="mt-3 btn btn-danger  btn-lg">Cancel</button> -->
		</div>
		
		</form>
	  </div>
    </div>
  </div>
@include('theme_layout/footer')      