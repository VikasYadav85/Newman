@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }}
			GL Master
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20">
	  </i> Back</a> 
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">

   <div class="main-card mb-3 card">
	<div class="card-body"><h5 class="card-title"></h5> 

	 	<div class="form-group row"> 

		<div class='col-md-4'>
		<div class="position-relative form-group ">	
			<div class="row">
				<div class="col-6">
				<label class="font-weight-bold ml-2" for="customer" class="">General Ledger</label>
				</div><!-- col-6 -->
				<div class="col-6"> 
				@if(request()->route('id'))
					<label class='switch' > 
						<input {{ $gl_data->general_ledger>0 ?  'checked': '0' }} class="general_ledger" type='checkbox' id='checkbox' name='general_ledgers' style='margin-left:100px'  value='1' disabled='true'> 
							<span class='slider round'></span>
					</label> 
					@else
				<label class='switch' > 
						<input  class="general_ledger" type='checkbox' id='checkbox' name='general_ledgers' style='margin-left:100px'  value='1' checked = 'true' >
							<span class='slider round'></span>
					</label> 
					@endif
				</div><!-- col-6 -->
			</div><!--- row-div -->
        </div>
        </div>
      
		<div class='col-md-4'>
		 <div class="position-relative form-group ">
		 <div class="row">
				<div class="col-6">	
		 <label class="font-weight-bold ml-2" for="customer" class="">Bank</label> 
		 </div><!-- col-6 -->
				<div class="col-6">
		 <label class='switch' > 
		         <input {{ request()->route('id') && $gl_data->bank_gl>0 ?  'checked': '0' }} class="bank_gl" type='checkbox' id='checkbox' name='' style='margin-left:100px'  value='1'>
                     <span class='slider round'></span>
              </label> 
			  </div><!-- col-6 -->
			</div><!--- row-div -->
           </div>
        </div>
		 
       <div class='col-md-4'>
		 <div class="position-relative form-group ">	
		 <div class="row">
				<div class="col-6">	
		 <label class="font-weight-bold ml-2" for="customer" class="">Customer</label>
		 </div><!-- col-6 -->
				<div class="col-6">
		 <label class='switch' > 
		         <input {{ request()->route('id') && $gl_data->customer_gl>0 ?  'checked': '0' }} class="customer_gl" type='checkbox' id='checkbox' name='' style='margin-left:100px'  value='1'>
                     <span class='slider round'></span>
              </label> 
			  </div><!-- col-6 -->
			</div><!--- row-div -->
           </div>
        </div>
		  
		<div class='col-md-4'>
			<div class="position-relative form-group ">	
			<div class="row">
				<div class="col-6">	
			<label class="font-weight-bold ml-2" for="customer" class="">Supplier</label> 
			</div><!-- col-6 -->
				<div class="col-6">
			<label class='switch' > 
					<input {{ request()->route('id') && $gl_data->supplier_gl>0 ?  'checked': '0' }} class="supplier_gl" type='checkbox' id='checkbox' name='' style='margin-left:100px'  value='1' >
						<span class='slider round'></span>
				</label> 
				</div><!-- col-6 -->
			</div><!--- row-div -->
			</div>
		</div>
			
	    <div class='col-md-4'>
		 <div class="position-relative form-group ">	
		 <div class="row">
				<div class="col-6">	
		   <label class="font-weight-bold ml-2" for="customer" class="">Material Type</label> 
		   </div><!-- col-6 -->
				<div class="col-6">
		   <label class='switch' > 
		        <input {{ request()->route('id') && $gl_data->material_type_gl>0 ?  'checked': '0' }} class="material_type_gl" type='checkbox' id='checkbox' name='' style='margin-left:100px'  value='1' >
                     <span class='slider round'></span>
              </label> 
			  </div><!-- col-6 -->
			</div><!--- row-div -->
           </div>
          </div>  

		<div class='col-md-4'>
		 <div class="position-relative form-group ">	
		 <div class="row">
				<div class="col-6">	
		   <label class="font-weight-bold ml-2" for="customer" class="">Salesman </label> 
		   </div><!-- col-6 -->
				<div class="col-6">
		   <label class='switch' > 
		        <input {{ request()->route('id') && $gl_data->salesman_gl>0 ?  'checked': '0' }} class="salesman_gl" type='checkbox' id='checkbox' name='' style='margin-left:100px'  value='1' >
                     <span class='slider round'></span>
              </label> 
			  </div><!-- col-6 -->
			</div><!--- row-div -->
           </div>
          </div> 

		</div>	 <!--form-group row-->

	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
	
	<div class="main-card mb-3 card">
	<div class="card-body"><h5 class="card-title"></h5> 
	 
		<form id="assignmaterial_form" class="" action="{{ route('gl_master_store') }}" method="post" onsubmit="return checkForm(this);">

				{{ csrf_field() }}
		<input  class="heddin_customer_gl" type='hidden' id='heddin_customer_gl' name='customer_gl' style='margin-left:100px'  value="{{ request()->route('id') && $gl_data->customer_gl>0 ?  '1': '0' }}" >
		<input  class="heddin_supplier_gl" type='hidden' id='heddin_supplier_gl' name='supplier_gl' style='margin-left:100px'  value="{{ request()->route('id') && $gl_data->supplier_gl>0 ?  '1': '0' }}" >
		<input  class="heddin_material_type_gl" type='hidden' id='heddin_material_type_gl' name='material_type_gl' style='margin-left:100px'  value="{{ request()->route('id') && $gl_data->material_type_gl>0 ?  '1': '0' }}" >

		<input  class="heddin_salesman_gl" type='hidden' id='heddin_salesman_gl' name='salesman_gl' style='margin-left:100px'  value="{{ request()->route('id') && $gl_data->salesman_gl>0 ?  '1': '0' }}" >
		<!-- <input  class="heddin_expense_type_gl" type='hidden' id='heddin_expense_type_gl' name='expense_type_gl' style='margin-left:100px'  value="{{ request()->route('id') && $gl_data->expense_type_gl>0 ?  '1': '0' }}" > -->
		<input  class="heddin_bank_gl" type='hidden' id='heddin_bank_gl' name='bank_gl' style='margin-left:100px'  value="{{ request()->route('id') && $gl_data->bank_gl>0 ?  '1': '0' }}" >
		
	 	@if(request()->route('id'))
		<input  class="heddin_customer_gl" type='hidden' id='edit_customer_gl' name='customer_gl' style='margin-left:100px'  value="{{$gl_data->customer_gl }}" >
		<input  class="heddin_customer_gl" type='hidden' id='edit_supplier_gl' name='customer_gl' style='margin-left:100px'  value="{{ $gl_data->supplier_gl}}" >
		<input  class="heddin_customer_gl" type='hidden' id='edit_material_type_gl' name='customer_gl' style='margin-left:100px'  value="{{$gl_data->material_type_gl}}" >
		<!-- <input  class="edit_expense_type_gl" type='hidden' id='edit_expense_type_gl' name='expense_type_gl' style='margin-left:100px'  value="{{$gl_data->expense_type_gl}}" > -->
		<input  class="heddin_bank_gl" type='hidden' id='edit_bank_gl' name='bank_gl' style='margin-left:100px'  value="{{$gl_data->bank_gl}}" >
        @else
		  <input  class="heddin_general_ledger" type='hidden' id='heddin_general_ledger' name='general_ledger' style='margin-left:100px'  value="1">

		@endif
		<input  class="heddin_budget_check" type='hidden' id='heddin_budget_check' name='budget_check' style='margin-left:100px'  value="0">

		<div class="form-group row"> 

		<div class="col-md-4">  
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="account_division" class="">Account Division<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<input type="hidden" class="form-control" name="account_devision" id="account_division" value="{{ request()->route('id') ? $gl_data->account_division : '' }}" autocomplete="off">  
				<select  class="mb-6 form-control" name="account_division" id="account_division" required > 
				<option> </option>

				@if(request()->route('id'))

				<option {{ $gl_data->account_division == '1' ? 'selected' : ''  }} value="1"> Manufacturing </option>
				<option {{ $gl_data->account_division == '2' ? 'selected' : ''  }} value="2"> Export </option>
			
               @else
			     <option  value="1"> Manufacturing </option>
				 <option  value="2"> Export </option>
				
				@endif  

			</select>
				
			</div>
			</div>
			<div class="col-md-4">  
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="account_group" class="">Account Group<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<input type="hidden" class="form-control" name="account_group_update_id" id="account_group_update_id" value="{{ request()->route('id') ? $gl_data->account_group : '' }}" autocomplete="off">  
				<select  class="mb-6 form-control" name="account_group" id="account_group" required > 
				<option> </option>

				@if(request()->route('id'))

				@foreach($account_data as $data)
				<option {{ $gl_data->account_group == $data->id ? 'selected' : ''  }} value="{{$data->id}}"> {{ucfirst($data->group_name)}} </option>
				@endforeach

				@else

				@foreach($account_data as $data)
				<option value="{{$data->id}}"> {{ucfirst($data->group_name)}} </option>
				@endforeach

				@endif  

				</select>
				
			</div>
			</div>
			
			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="account_sub_group" class="">Account Sub Group<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
				</label>
				<input type="hidden" class="form-control" name="sub_group_update_id" id="sub_group_update_id" value="{{ request()->route('id') ? $gl_data->account_sub_group : '' }}" autocomplete="off">
				@if(request()->route('id')) 
				<select class="mb-6 form-control" name="account_sub_group" id="account_sub_group" required >  
				</select>
				@else
				<select class="mb-6 form-control" name="account_sub_group" id="account_sub_group" required >  
				</select> 
				@endif
			</div>
			</div> 

			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="customer" class="">GL Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label> 
				<select  class="mb-6 form-control" name="gl_type" id="gl_type" required >
				<option value=""> </option>

				@if(request()->route('id'))  
				<option {{ $gl_data->gl_type =='1' ? 'selected' : ''  }} value="1">Profit & Loss </option>
				<option {{ $gl_data->gl_type=='2' ? 'selected' : ''  }} value="2">Balance Sheet </option>

				@else

				<option   value="1">Profit & Loss </option>
				<option  value="2">Balance Sheet </option>
					
				@endif

				</select>
			</div>
			</div>


			<div class="col-md-4" style="display:none" id="customer_div"> 
					<div class="position-relative form-group ">		   		  
						<label class="font-weight-bold ml-2" for="customer" class="">Customer
						</label>
						<select  class="mb-6 form-control" name="customer_drp" id="customer_drp" > 

						</select>
					</div>
				</div>

				<div class="col-md-4" style="display:none" id="supplier_div"> 
					<div class="position-relative form-group ">		   		  
						<label class="font-weight-bold ml-2" for="customer" class="">Supplier
						</label>
						<select  class="mb-6 form-control" name="supplier_drp" id="supplier_drp" > 

						</select>
					</div>
				</div>
				<div class="col-md-4" style="display:none" id="material_type_div"> 
					<div class="position-relative form-group ">		   		  
						<label class="font-weight-bold ml-2" for="customer" class="">Material Type
						</label>
						<select  class="mb-6 form-control" name="material_type_drp" id="material_type_drp" > 

						</select>
					</div>
				</div>

				<div class="col-md-4" style="display:none" id="salesman_div"> 
					<div class="position-relative form-group ">		   		  
						<label class="font-weight-bold ml-2" for="customer" class="">Salesman
						</label>
						<select  class="mb-6 form-control" name="salesman_drp" id="salesman_drp" > 

						</select>
					</div>
				</div>


				<div class="col-md-4" style="display:none" id="expense_type_div"> 
					<div class="position-relative form-group ">		   		  
						<label class="font-weight-bold ml-2" for="customer" class="">Expense Type
						</label>
						<select  class="mb-6 form-control" name="expense_type_drp" id="expense_type_drp" > 

						</select>
					</div>
				</div>

				<div class="col-md-4" style="display:none" id="bank_div"> 
					<div class="position-relative form-group ">		   		  
						<label class="font-weight-bold ml-2" for="bank" class="">Bank
						</label>
						<select  class="mb-6 form-control" name="bank_drp" id="bank_drp" > 

						</select>
					</div>
				</div>

				
			
		<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="customer" class="">GL Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
			</label> 
			 <input  readonly autocomplete="off" maxlength="120" name="gl_code" id="gl_code" placeholder="" type="text" value="{{ request()->route('id') ? $get_data[0]->gl_code : '' }}" class="form-control" required>
			
			</div>
			</div> 
			
			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="customer" class="">GL Name
			</label>
			
				<input type="text" class="form-control" name="gl_name" id="gl_name" value="{{ request()->route('id') ? ucfirst($gl_data->gl_name) : '' }}" autocomplete="off">
				
				<input type="hidden" class="form-control" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" autocomplete="off"> 
			</div>
			</div>  

		<div class='col-md-4'>
		<div class="position-relative form-group ">	
		<div class="row">
				<div class="col-6">	
		      <label class="font-weight-bold ml-2" for="customer" class="">Budget Check</label> 
		      </div>
				<div class="col-6"> 
		     	@if(request()->route('id'))
					<label class='switch' > 
						<input {{ $gl_data->budget_check>0 ?  'checked': '0' }} class="budget_check" type='checkbox' id='checkbox' name='budget_checks' style='margin-left:100px'  value='1'> 
							<span class='slider round'></span>
					</label> 
					@else
				<label class='switch' > 
						<input  class="budget_check" type='checkbox' id='checkbox' name='budget_checks' style='margin-left:100px'  value='0'  >
							<span class='slider round'></span>
					</label> 
					@endif
			</div>
			</div>
		</div>
		</div>
			
			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
				<label class="font-weight-bold ml-2" for="customer" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
				</label>
				<select  class="mb-6 form-control" name="status" id="status" required > 

				@if(request()->route('id')) 

				<option> </option>
				<option {{ $gl_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
				<option {{ $gl_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option> 

				@else   

					<option> </option>
					<option value ="active">Active</option>
					<option value="inactive">Inactive</option>

				@endif 

				</select>
			</div>
			</div>
			</div>

		<div class="full-width-box text-center">
				@if(request()->route('id'))
				<button class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Update</button> 
				@else
				<button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button> 
				@endif
				<a href="{{route('gl_master_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
		</div>      <!--row-->
		</form>
	   
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 <script>
	 function checkForm(form)
			{    
		form.btnsubmit.disabled = true;
		return true;
			}
 
		var jq = $.noConflict();

		jq(document).ready(function(){ 
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			 
		$('#account_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#account_sub_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#gl_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 
        @if(request()->route('id') && $gl_data->customer_gl>0)
				  var cust_id=$("#edit_customer_gl").val();
				   get_customer(cust_id);
		@endif
		@if(request()->route('id') && $gl_data->supplier_gl>0)
				var sup_id=$("#edit_supplier_gl").val();
				    get_supplier(sup_id);
				
		@endif

		@if(request()->route('id') && $gl_data->material_type_gl>0)
				var mat_type_id=$("#edit_material_type_gl").val();
				   get_material_type(mat_type_id);

		@endif

		// @if(request()->route('id') && $gl_data->expense_type_gl>0)
	   	// var exp_type_id=$("#edit_expense_type_gl").val();
		// get_expense_type(exp_type_id);

		// @endif

		@if(request()->route('id') && $gl_data->bank_gl>0)
	   	var bank_id=$("#edit_bank_gl").val();
		get_bank(bank_id);

		@endif



		 @if(request()->route('id'))
			$(".supplier_gl").prop('disabled', true);
			$(".material_type_gl").prop('disabled', true);
			$(".customer_gl").prop('disabled', true);
			// $(".expense_type_gl").prop('disabled', true);
			$(".bank_gl").prop('disabled', true);
			$("#gl_name").prop('readonly', true);

		 @endif	
		var sub_group = 0;
		sub_group= jq('#sub_group_update_id').val();
		var account= jq('#account_group').val();  
		 get_account_group(account,sub_group);


		$("#account_group").change(function(){
		// jq('#account_sub_group').val(account);sub_group_update_id

		var group_id= jq('#account_group').val();
		var account= jq('#account_group').val();
		 get_account_group(account,0);
			 get_code(group_id);     
		   });
		   $(".budget_check").change(function(){
			 
					jq('#heddin_budget_check').val(1);  
				  });
				
		   $(".customer_gl").change(function(){
			    jq('.heddin_customer_gl').val(1);
				if(this.checked){
					$(".general_ledger").prop('checked', false);
					jq('#heddin_general_ledger').val(0);
					//jq('#heddin_budget_check').val(0); 
				  }

				  
				get_customer(0);
				$(".supplier_gl").prop('disabled', true);
				$(".material_type_gl").prop('disabled', true);
				$(".salesman_gl").prop('disabled', true);
				$(".customer_gl").prop('disabled', true);
				// $(".expense_type_gl").prop('disabled', true);
				$(".gl").prop('disabled', true);
				$(".bank_gl").prop('disabled', true);
				$(".gl").prop('checked', false);

				 
		   });

		   $(".supplier_gl").change(function(){
			    jq('.heddin_supplier_gl').val(1);
				if(this.checked){
					$(".general_ledger").prop('checked', false);
					jq('#heddin_general_ledger').val(0);
					//jq('#heddin_budget_check').val(0);
				  }
				  /* if(this.checked){
					$(".budget_check").prop('checked', false); 
					jq('#heddin_budget_check').val(0);  
				  } */
               get_supplier(0);
				$(".supplier_gl").prop('disabled', true);
				$(".material_type_gl").prop('disabled', true);
				$(".salesman_gl").prop('disabled', true);
				$(".customer_gl").prop('disabled', true);
				// $(".expense_type_gl").prop('disabled', true);
				$(".gl").prop('disabled', true);
				$(".bank_gl").prop('disabled', true);
				$(".gl").prop('checked', false);

				 
		   });
           $(".material_type_gl").change(function(){
			    jq('.heddin_material_type_gl').val(1);
				if(this.checked){
					$(".general_ledger").prop('checked', false);
					jq('#heddin_general_ledger').val(0);
					//jq('#heddin_budget_check').val(0);
				  }
				  /* if(this.checked){
					$(".budget_check").prop('checked', false); 
					jq('#heddin_budget_check').val(0);  
				  } */
				get_material_type(0);
				$(".supplier_gl").prop('disabled', true);
				$(".material_type_gl").prop('disabled', true);
				$(".customer_gl").prop('disabled', true);
				// $(".expense_type_gl").prop('disabled', true);
				$(".gl").prop('disabled', true);
				$(".bank_gl").prop('disabled', true);
				$(".salesman_gl").prop('disabled', true);
				$(".gl").prop('checked', false);

			 });

			 $(".salesman_gl").change(function(){
			    jq('.heddin_salesman_gl').val(1);
				if(this.checked){
					$(".general_ledger").prop('checked', false);
					jq('#heddin_general_ledger').val(0);
					//jq('#heddin_budget_check').val(0);
				  }
				  /* if(this.checked){
					$(".budget_check").prop('checked', false); 
					jq('#heddin_budget_check').val(0);  
				  } */
				  get_saleman(0);
				$(".supplier_gl").prop('disabled', true);
				$(".material_type_gl").prop('disabled', true);
				$(".customer_gl").prop('disabled', true);
				// $(".expense_type_gl").prop('disabled', true);
				$(".gl").prop('disabled', true);
				$(".bank_gl").prop('disabled', true);
				$(".gl").prop('checked', false);
				$(".material_type_gl").prop('disabled', true);

			 });

			//  $(".expense_type_gl").change(function(){
			//     jq('.heddin_expense_type_gl').val(1);
			// 	if(this.checked){
			// 		$(".general_ledger").prop('checked', false);
			// 		jq('#heddin_general_ledger').val(0);
			// 	  }
			// 	get_expense_type(0);
			// 	$(".supplier_gl").prop('disabled', true);
			// 	$(".material_type_gl").prop('disabled', true);
			// 	$(".customer_gl").prop('disabled', true);
			// 	$(".expense_type_gl").prop('disabled', true);
			// 	$(".gl").prop('disabled', true);
			// 	$(".bank_gl").prop('disabled', true);
			// 	$(".gl").prop('checked', false);

			//  });

			 $(".gl").change(function(){
			    jq('.heddin_gl').val(1);
				$(".gl").prop('disabled', true);


			 });

			 $(".bank_gl").change(function(){
			    jq('.heddin_bank_gl').val(1);
				  if(this.checked){
					$(".general_ledger").prop('checked', false);
					jq('#heddin_general_ledger').val(0);
					//jq('#heddin_budget_check').val(0);
				  }
				  /* if(this.checked){
					$(".budget_check").prop('checked', false); 
					jq('#heddin_budget_check').val(0);  
				  } */
				get_bank(0);
				$(".supplier_gl").prop('disabled', true);
				$(".material_type_gl").prop('disabled', true);
				$(".customer_gl").prop('disabled', true);
				// $(".expense_type_gl").prop('disabled', true);
				$(".customer_gl").prop('disabled', true);
				$(".gl").prop('disabled', true);
				$(".bank_gl").prop('disabled', true);
				$(".gl").prop('checked', false);
				 
		   });


			 $("#expense_type_drp").change(function(){

				var element = $(this).find('option:selected'); 
				var expense_name = element.attr("data-value");
				jq('#gl_name').val(expense_name); 

			 });

			 $("#customer_drp").change(function(){

			var element = $(this).find('option:selected'); 
			var customer_name = element.attr("data-value");
			jq('#gl_name').val(customer_name); 

			})

			$("#bank_drp").change(function(){

			var element = $(this).find('option:selected'); 
			var bank_name = element.attr("data-value");
			jq('#gl_name').val(bank_name); 

			})


			$("#supplier_drp").change(function(){

			var element = $(this).find('option:selected'); 
			var supplier_name = element.attr("data-value");
			jq('#gl_name').val(supplier_name); 

			})


			$("#material_type_drp").change(function(){

				var element = $(this).find('option:selected'); 
				var material_type_name = element.attr("data-value");
				jq('#gl_name').val(material_type_name); 

			})

			$("#salesman_drp").change(function(){

				var element = $(this).find('option:selected'); 
				var material_type_name = element.attr("data-value");
				jq('#gl_name').val(material_type_name); 
            })

			$("#supplier_drp").change(function(){

		    	var element = $(this).find('option:selected'); 
		    	var material_type_name = element.attr("data-value");
			    jq('#gl_name').val(material_type_name); 

			})

   	});

	   function get_customer(cust_id)
		{
			jq.ajax({
			url: "{{ URL('account_get_customer_gl/') }}"+"/" +cust_id,    
			type:"GET",
			success:function(respons)
			{
				    jq('#customer_drp').html(respons);
					$('#customer_drp').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				    $('#customer_drp')[0].sumo.reload();
					jq('#customer_div').show();
			}
			});
		}


		function get_bank(bank_id)
		{
			jq.ajax({
			url: "{{ URL('account_get_bank_gl/') }}"+"/" +bank_id,    
			type:"GET",
			success:function(respons)
			{
				    jq('#bank_drp').html(respons);
					$('#bank_drp').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				    $('#bank_drp')[0].sumo.reload();
					jq('#bank_div').show();
			}
			});
		}



		function get_material_type(mat_type_id)
		{
			jq.ajax({
			url: "{{ URL('account_get_material_type_gl/') }}"+"/" +mat_type_id,    
			type:"GET",
			success:function(respons)
			{
				    jq('#material_type_drp').html(respons);
					$('#material_type_drp').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				    $('#material_type_drp')[0].sumo.reload();
					jq('#material_type_div').show();
			}
			});
		}

		function get_saleman(salesman_id)
		{
			jq.ajax({
			url: "{{ URL('account_get_salesman_gl/') }}"+"/" +salesman_id,    
			type:"GET",
			success:function(respons)
			{
				    jq('#salesman_drp').html(respons);
					$('#salesman_drp').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				    $('#salesman_drp')[0].sumo.reload();
					jq('#salesman_div').show();
			}
			});
		}

		// function get_expense_type(mat_type_id)
		// {
		// 	jq.ajax({
		// 	url: "{{ URL('account_get_expense_type_gl/') }}"+"/" +mat_type_id,    
		// 	type:"GET",
		// 	success:function(respons)
		// 	{
		// 		    jq('#expense_type_drp').html(respons);
		// 			$('#expense_type_drp').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		// 		    $('#expense_type_drp')[0].sumo.reload();
		// 			jq('#expense_type_div').show();
		// 	}
		// 	});
		// }


		function get_supplier(sup_id)
		{
			jq.ajax({
			url: "{{ URL('account_get_supplier_gl/') }}"+"/" +sup_id,    
			type:"GET",
			success:function(respons)
			{
				    jq('#supplier_drp').html(respons);
					$('#supplier_drp').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				    $('#supplier_drp')[0].sumo.reload();
					jq('#supplier_div').show();
			}
			});
		}
	   
	function get_code(group_id)
		{
			jq.ajax({
			url: "{{ URL('account_sub_group_code_gl/') }}"+"/" +group_id,    
			type:"GET",
			success:function(respons)
			{
				if(respons)
				{ 
					jq('#gl_code').val(respons);
					 
				}
			}
			});
		}
			   function get_account_group(account,sub){
			jq.ajax({
			 url: "{{ URL('get_account_sub_group/') }}" +"/" +account + "/" +sub,
			 type:"GET",
			 success:function(respons){
				  
				jq('#account_sub_group').html(respons);
				$('#account_sub_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#account_sub_group')[0].sumo.reload();
			  
			 }
			});
		   }

		/* function account_sub_group_edit(account_group_update_id,sub_group_update_id){
	    jq.ajax({
         url: "{{ URL('get_account_sub_group_edit/') }}" +"/" +account_group_update_id + "/" +sub_group_update_id,
         type:"GET",
         success:function(respons){
			  
            jq('#account_sub_group').html(respons);
		    $('#account_sub_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#account_sub_group')[0].sumo.reload();
          
         }
        });
       } */




	   
		<!-- Deleting row-->
		function deleteRow(r,row) {

		if(row==0){
			Swal.fire({
				  icon: 'error',
				  title: 'you can not remove first row!',
				})
		
		}
		else{

		var i = r.parentNode.parentNode.rowIndex;
		document.getElementById("myTable4").deleteRow(i);
		}
		calculate();
		}

</script>
       
