@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 403px;
    height: 278px;
  margin-right: 70%;
   	
}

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
			 GL Master View 
		   </div> 
           </div>
		 <div class="page-title-actions"> 
          <div class="d-inline-block dropdown">
	 
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20">
	  </i> Back</a> 
	  
	 </div>      <!--d-inline-block dropdown-->
    </div>  
  </div>
</div>    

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
				 
					<label class='switch' > 
						<input {{ request()->route('id') && $get_data->general_ledger>0 ?  'checked': '0' }} class="general_ledger" type='checkbox' id='checkbox' name='' style='margin-left:100px'  value='1' disabled='true'> 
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
		 <label class="font-weight-bold ml-2" for="customer" class="">Bank</label> 
		 </div><!-- col-6 -->
				<div class="col-6">
		 <label class='switch' > 
		         <input {{ request()->route('id') && $get_data->bank_gl>0 ?  'checked': '0' }} class="bank_gl" type='checkbox' id='checkbox' name='' style='margin-left:100px'  value='1'>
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
	<label class="font-weight-bold ml-2" for="customer" class="">Customer
	</label>
     </div>	
	 <div class="col-6">
	<label class='switch'> 
			<input {{ $get_data->customer_gl>0 ?  'checked': '0' }}  type='checkbox' id='checkbox' style='margin-left:100px' disabled >
				<span class='slider round'></span>
		</label> 
    </div>
    </div>
	</div>
	</div>
	
	<div class='col-md-4'>
	<div class="position-relative form-group ">	
	<div class="row">
	<div class="col-6">
	<label class="font-weight-bold ml-2" for="customer" class="">Supplier
		</label></div> 
		<div class="col-6">
	<label class='switch'> 
			<input {{ $get_data->supplier_gl>0 ?  'checked': '0' }} type='checkbox' id='checkbox'  style='margin-left:100px'  value='1' disabled>
				<span class='slider round'></span>
		</label> 
	</div>
	</div>
	</div>
	</div>
	
	<div class='col-md-4'>
	<div class="position-relative form-group ">
	<div class="row">
	<div class="col-6">	
	<label class="font-weight-bold ml-2" for="customer" class="">Material Type
	</label> </div>
	<div class="col-6">
	<label class='switch'> 
		<input {{ $get_data->material_type_gl>0 ?  'checked': '0' }} class="material_type_gl" type='checkbox' id='checkbox' name='' style='margin-left:100px'  value='1' disabled >
				<span class='slider round'></span>
		</label> 
	</div>
	</div>
	</div>
	</div> 


	<div class='col-md-4'>
	<div class="position-relative form-group ">	
	<div class="row">
	<div class="col-6">
	<label class="font-weight-bold ml-2" for="customer" class="">Expense Type
	</label></div>
	<div class="col-6">
	<label class='switch'> 
	<input {{ $get_data->expense_type_gl>0 ?  'checked': '0' }} class="expense_type_gl" type='checkbox' id='checkbox' name='' style='margin-left:100px'  value='1' disabled>
			<span class='slider round'></span>
	</label> 
	</div>
	</div>
	</div>
	</div> 

	</div>	 <!--form-group row-->

	</div>      <!--card-body-->
</div>      <!--main-card mb-3 card-->
        
		<div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
           <div class="card-body">
             {{ csrf_field() }}
            <div class="form-row">

			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="customer" class="">Account Division
			</label>
			<input  readonly autocomplete="off" maxlength="120" class="form-control" name="account_division" id="account_division" placeholder="" type="text" value="{{$get_data->account_division=='1' ? 'Manufacturing':'Export' }}" readonly> 
			</div>
			</div>  

			 <div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="customer" class="">Account Group
			</label>
			<input  readonly autocomplete="off" maxlength="120" class="form-control" name="account_group" id="account_group" placeholder="" type="text" value="{{$get_data->group_name}}" readonly> 
			</div>
			</div>  

			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="customer" class="">GL Code
			</label>
			 <input  readonly autocomplete="off" class="form-control" name="gl_code" id="gl_code" type="text" value="{{$get_data->gl_code}}" readonly>
			</div>
			</div>  
			 
			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="customer" class="">GL Name
			</label> 
				<input type="text" class="form-control" name="gl_name" id="gl_name" value="{{$get_data->gl_name}}" autocomplete="off" readonly> 
			</div>
			</div>  
			    
			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="account_sub_group" class="">Account Sub Group
				</label>
				<input type="text" class="form-control" name="account_sub_group" id="account_sub_group" value="{{$get_data->sub_account_group}}" autocomplete="off" readonly>
			</div>
			</div>   

			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="customer" class="">GL Type </label> 
			<input type="text" class="form-control" name="gl_type" id="gl_type" value="{{ $get_data->gl_type == '1'  ? "Profit&Loss" : "Balance Sheet"}}" autocomplete="off" readonly>
			</div>  
			</div>


			<div class="col-md-4"> 
			<div class="position-relative form-group ">		   		  
				<label class="font-weight-bold ml-2" for="customer" class="">Status
				</label>
				<input type="text" class="form-control" name="status" id="status" value="{{ucfirst($get_data->status)}}" autocomplete="off" readonly>
			</div>
			</div>


			@if($get_data->customer_gl != null)
			<div class="col-md-4" > 
			<div class="position-relative form-group ">		   		  
				<label class="font-weight-bold ml-2" for="customer" class="">Customer
				</label>
				<input type="text" class="form-control" name="status" id="status" value="{{$get_data->customer_code .' - '.ucfirst($get_data->customer_name)}}" autocomplete="off" readonly>
			</div>
			</div>
			@endif

			@if($get_data->supplier_gl != null)
			<div class="col-md-4" > 
			<div class="position-relative form-group ">		   		  
				<label class="font-weight-bold ml-2" for="customer" class="">Supplier
				</label>
				<input type="text" class="form-control" name="status" id="status" value="{{$get_data->supplier_code .' - '.$get_data->supplier_name}}" autocomplete="off" readonly>
			</div>
			</div>
			@endif

			@if($get_data->material_type_gl != null)
			<div class="col-md-4" > 
			<div class="position-relative form-group ">		   		  
				<label class="font-weight-bold ml-2" for="customer" class="">Material Type
				</label>
				<input type="text" class="form-control" name="status" id="status" value="{{$get_data->type_code .' - '.$get_data->type}}" autocomplete="off" readonly>
			</div>
			</div>
			@endif

			@if($get_data->expense_type_gl != null)
			<div class="col-md-4" > 
			<div class="position-relative form-group ">		   		  
				<label class="font-weight-bold ml-2" for="customer" class="">Expense Type
				</label>
				<input type="text" class="form-control" name="status" id="status" value="{{$get_data->expense_code .' - '.ucfirst($get_data->expense_name)}}" autocomplete="off" readonly>
			</div>
			</div>
			@endif
           
			@if($get_data->bank_gl != null)
			<div class="col-md-4" > 
			<div class="position-relative form-group ">		   		  
				<label class="font-weight-bold ml-2" for="customer" class="">Bank
				</label>
				<input type="text" class="form-control" name="status" id="status" value="{{$get_data->bank_code.'-'.ucfirst($get_data->bank_name)}}" autocomplete="off" readonly>
			</div>     
			</div>
			@endif

            </div>   
           </div>
          </div>
         </div>
        </div>   
       </div> 
 @include('theme_layout/footer') 
 <script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script> 	
 
 