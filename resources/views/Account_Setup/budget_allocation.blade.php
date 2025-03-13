@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 480px;
    height: 325px; 
    
} 
.parent-div{
	display: flex;
	justify-content: center; 
	align-items: center;
	
}
 .noborders > td {
  border: none;
}

</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">  
   <div class="page-title-wrapper">
    <div class="page-title-heading"> 
      
<div>  
{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
Budget Allocation
@php 
$year='';
$month='';
$performance_chart='';

@endphp
@if(Session::has('year'))
@php 
$year  = Session::get('year');
$month = Session::get('month');
$performance_chart = Session::get('get_data_chart');
@endphp
@endif
</div> 
           </div>
		 <div class="page-title-actions"> 
          <div class="d-inline-block dropdown">
		<a href="{{route('budget_allocation_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
      </div>
    </div>  
  </div>
</div>    
        
<div class="tab-content">
 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
  <div class="main-card mb-3 card">
   <div class="card-body">
    <form id="" class=""  onsubmit="return checkForm(this);" action="{{ route('budget_allocation_store') }}" method="post">
{{ csrf_field() }}
     <div class="form-row">
      <div class="col-md-4">
       <div class="position-relative form-group">
        <label class="font-weight-bold mb-2" for="budget_code" class="">Budget Allocation Code</label>
@if(request()->route('id'))
         <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
         <input maxlength="20"name="budget_code" id="budget_code" value="{{$get_data->budget_code}}" type="text" class="form-control" autocomplete="off" required readonly>
@else
         <input maxlength="20"name="budget_code" id="budget_code" value="{{$last_code}}" type="text" class="form-control" autocomplete="off" required readonly> 
@endif

       </div>   <!--position-relative form-group-->
      </div>
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold ml-2" for="year_from" class="">Budget Year<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
@if(request()->route('id')) 
<?php 				 
				$year_value = date('Y', strtotime($get_data->start_date));
				?>
		 <input  autocomplete="off"   required name="year_from" id="year_from" type="text" class="form-control" 
		 value="{{$year_value}}" readonly > 
		 
@else
		<select required name="year_from" id="year_from" class="form-control">
		 <option value=""> </option>
			@foreach($financial_year as $year) 
				<?php 				 
				$year_value = date('Y', strtotime($year->start_date));
				?>
				<option value="{{$year->id}}">{{$year_value}}</option>
			@endforeach
		 
		</select>
@endif

	  </div> 
	 </div> 
  	 
	<div class="col-md-4">
	  	<div class="position-relative form-group">
	   	<label class="font-weight-bold ml-2" for="cost_center" class="">Cost Center</label>
		@if(request()->route('id'))
       	<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">  
		 <input  autocomplete="off"    name="" id="" type="text" class="form-control" 
		 value="{{ucfirst($get_data->cost_center_name)}}" readonly > 
		  <input  autocomplete="off"   required name="cost_center_id" id="cost_center_id" type="hidden" class="form-control" 
		 value="{{ucfirst($get_data->cost_center_id)}}"  >   
		@else
        <select required name="cost_center" id="cost_center" class="form-control cost_center_empty">
		 	<option value=""> </option>
		 	@foreach($costcenter as $deviceName)
         	<option value="{{ $deviceName->id }}">
		 	{{ $deviceName->cost_center_code }} - {{ ucfirst($deviceName->cost_center_name) }}  
		 	</option>
		 	@endforeach
        </select>
		@endif
      	</div>   
	</div> 


	<div class="col-md-4">
	<div class="position-relative form-group">
	<label class="font-weight-bold ml-2" for="gl" class="">GL Name</label>
	@if(request()->route('id'))

		 <input  autocomplete="off"   name="gl" id="gl" type="text" class="form-control" 
		 value="{{$get_data->gl_code}} - {{ucfirst($get_data->gl_name)}}" readonly >  

	@else
	<select  name="gl" id="gl" class="form-control gl_empty">
		<option value=""> </option>
		@foreach($gl as $gl_data)
		<option value="{{ $gl_data->id }}">
		{{ $gl_data->gl_code }} - {{ ucfirst($gl_data->gl_name) }}  
		</option>
		@endforeach
	</select>
	@endif
	</div>   
	</div> 


					 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold ml-2" for="budget_amount" class="">Budget Amount</label>
	   @if(request()->route('id'))  
	   <input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off"   required name="budget_amount" id="budget_amount" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->budget_amount : '' }}"  readonly> 
	   <input autocomplete="off"   required name="budget_amount_hide" id="budget_amount_hide" type="hidden" class="form-control" value="{{ request()->route('id') ? $get_data->budget_amount : '' }}"  >  
	    	@else 
        <input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off"   required name="budget_amount" id="budget_amount" type="text" class="form-control" value=""  > 
	     <input autocomplete="off"   required name="budget_amount_hide" id="budget_amount_hide" type="hidden" class="form-control" value=""  >  
			@endif 	 
	  </div>  
	 </div>  
					 
	 <div class="col-md-4">
      <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status</label>
	    <select class="mb-2 form-control" name="status" id="status" required >
		@if(request()->route('id'))  
         <option value=""> </option>
                    <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
                    <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
					</select> 
					@else 	
				<option> </option>
				<option value ="active">Active</option>
				<option value="inactive">Inactive</option>
				</select>  
			@endif 
	     
	  </div>
     </div>  
     
 <div class="row myModel11 " id="myModel11" style="display:none">
 <div class="col-md-6 " style="text-align: center;">
   
  <table class="table table-bordered" id="myTable" style="width:100%;">
  <tr>
    <th style="min-width:250px; text-align: left; padding-left: 30px;">Month</th>
    <th style="min-width:250px; text-align: left; padding-left: 30px;">Budget</th>  
	  
    <!--<th style="min-width:330px; text-align: center;">Action</th>-->
  </tr>
  <tr  >
    <td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> January</td> 
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="january" id="january" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->january : '' }}"  > 
	</td>
	 
   <!--  <td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit 
	</button>
	</td>-->
  </tr>
  
  <tr  >
    <td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> March</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="march" id="march" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->march : '' }}"  > 
	</td>
	 
     <!--<td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
 
  <tr  >
    <td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> May</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="may" id="may" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->may : '' }}"  > 
	</td>
	 
    <!-- <td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
  
  <tr  >
    <td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> July</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="july" id="july" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->july : '' }}"  > 
	</td>
	 
     <!--<td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
  
  <tr  >
    <td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> September</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="september" id="september" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->september : '' }}"  > 
	</td>
	 
    <!-- <td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
  
  <tr  >
    <td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> November</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="november" id="november" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->november : '' }}"  > 
	</td>
	 
     <!--<td>    
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
  
</table> 
</div>	
<div class="col-md-6 " style="text-align: center;">
   
  <table class="table table-bordered" id="myTable" style="width:100%;">
  <tr>
    <th style="min-width:250px; text-align: left; padding-left: 30px;">Month</th>
    <th style="min-width:250px; text-align: left; padding-left: 30px;">Budget</th> 
	  
    <!--<th style="min-width:330px; text-align: center;">Action</th>-->
  </tr>
  <tr  > 
	 <td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> February</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="february" id="february" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->february : '' }}"  > 
	</td>
   <!--  <td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit 
	</button>
	</td>-->
  </tr>
    
  <tr  >
     
	<td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> April</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="april" id="april" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->april : '' }}"  > 
	</td>
     <!--<td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
 
  <tr  >
     
	<td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> June</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="june" id="june" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->june : '' }}"  > 
	</td>
    <!-- <td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
  
  <tr  >
    
	<td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> August</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="august" id="august" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->august : '' }}"  > 
	</td>
     <!--<td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
  
  <tr  >
    
	<td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> October</td>
    <td>
	<input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="october" id="october" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->october : '' }}"  > 
	</td>
    <!-- <td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
  
  <tr  > 
	<td class="font-weight-bold" style="text-align: left; padding-left: 30px;"> December</td> 
    <td> 
	<input  onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off" required name="december" id="december" type="text" class="form-control result" value="{{ request()->route('id') ? $get_data_detail_edit->december : '' }}"  > 
	</td>
     <!--<td>    
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
  
</table>
 
</div>	





</div>	
  

 </div>  
	 <div class="full-width-box text-center"> 
@if(request()->route('id'))
     <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
@else
	 <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
@endif				
     <a href="{{route('budget_allocation_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
	 </div>
    </form>
   </div>
  </div>
 </div>
</div>   
</div> 
@include('theme_layout/footer')
			 
 <script>
  
	 var jq = $.noConflict();
	  function checkForm(form)
			 { 
                var finalqty=0;
				jq('.result').each(function() { 
				var count_greatter_qty=jq(this).val()-0;
				finalqty+=count_greatter_qty;  
				});
		    
				var budget_amount = jq('#budget_amount').val();
					if(parseInt(finalqty)<=budget_amount) 
					{
						form.btnsubmit.disabled = true;
	         	        return true;
					}
					else
					{
						Swal.fire({
							icon: 'error',
							title: 'Overall Amount Is Greater Than Budget Amount!',
							}) 

							form.btnsubmit.disabled = true;
	                     	return false;
					}  
	        	
			}  
	    jq(document).ready(function(){ 

			$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
			 
			$('#gl').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#year_from').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
			@if(request()->route('id'))
			 
				var year_from = jq('#year_from').val();
				//alert(year_from);
				if(year_from != ' ')
				{
					jq('#myModel11').show() 
				}else{
					jq('#myModel11').hide() 
				}
			 
			 @endif 
		 
				
			$("#year_from").change(function(){ 
			
				var year_from = jq('#year_from').val();
				 
				if(year_from != '')
				{
					jq('#myModel11').show() 
				}else{
					jq('#myModel11').hide() 
				}
			}) 
			  
				$("#budget_amount").keyup(function(){  
					var budget_amount = jq('#budget_amount').val();
						if(budget_amount != ''){
							var result = parseInt(budget_amount)/12;   
							$('.result').val(Math.trunc(result)); 
						}  
				}); 
            
				$('.result').keyup(function(){ 
					var finalqty=0;
					jq('.result').each(function() { 
					var count_greatter_qty=jq(this).val()-0;
					finalqty+=count_greatter_qty;  
					});
				
					var budget_amount = jq('#budget_amount').val();
						if(parseInt(finalqty)<=budget_amount) 
						{
							jq('#submit').prop("disabled", false);
						}
						else
						{
							jq('#submit').prop("disabled", true);
							Swal.fire({
								icon: 'error',
								title: 'Overall Amount Is Greater Than Budget Amount!',
								})  
						}  
				});
				
				$("#cost_center").change(function(){ 
				var budget_year = jq('#year_from').val();
				var cost_center = jq('#cost_center').val(); 
			      check_data(budget_year,cost_center)	   
	      });  
		    
		 });
		 
		  function check_data(budget_year,cost_center) 
		  { 
		   // alert(budget_year,cost_center) 
			  jq.ajax({
              url: "{{ URL('check_data_budget_allocation/') }}"+"/" +budget_year+"/" +cost_center,       
              type:"GET",
              
          success:function(respons){
			  // alert(respons)
			  if(respons == 0){
				  jq('#submit').prop("disabled", false);
			  }
			  else{ 
				  Swal.fire({  
							icon: 'error',  
							text: 'Budget Allocation is Already Exist Against This Cost Center!',  
							})   
							 jq('#submit').prop("disabled", true);   
							 var dropDown = document.getElementById("year_from");
							 dropDown.selectedIndex = 0;
							 var dropDown = document.getElementById("cost_center"); 
							 dropDown.selectedIndex = 0;
							 
						 
				  }
				} 
			 })
		  }
		    
 </script>
   
                

