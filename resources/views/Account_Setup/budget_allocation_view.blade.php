@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 403px;
    height: 278px;
  margin-right: 70%;
   	
}
.parent-div{
	display: flex;
	justify-content: center; 
	align-items: center;
	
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
     
{{ csrf_field() }}
     <div class="form-row">
      <div class="col-md-4">
       <div class="position-relative form-group">
        <label class="font-weight-bold mb-2" for="budget_code" class="">Budget Allocation Code</label>
 
         <input readonly maxlength="20"name="budget_code" id="budget_code" value="{{$get_data_header->budget_code}}" type="text" class="form-control" autocomplete="off" required readonly> 
 
       </div>   <!--position-relative form-group-->
      </div>
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold ml-2" for="year_from" class="">Budget Year </label> 
		<input readonly maxlength="25" name="year_from" id="year_from" placeholder=" " type="text" 
		value="{{date('Y',strtotime($get_data_header->start_date))}} " class="form-control" autocomplete="off" required readonly>
	  </div> 
	 </div>   	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold ml-2" for="cost_center" class="">Cost Center</label>
		<input readonly maxlength="25" name="cost_center" id="cost_center" placeholder=" " type="text" 
		value="{{ucfirst($get_data_header->cost_center_name)}}" class="form-control" autocomplete="off" required readonly>
      </div>   
	 </div>
	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold ml-2" for="gl" class="">GL Name</label>
		<input readonly maxlength="25" name="gl" id="gl" placeholder=" " type="text" 
		value="{{$get_data_header->gl_code}} - {{ucfirst($get_data_header->gl_name)}}" class="form-control" autocomplete="off" required readonly>
      </div>   
	 </div>
					 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold ml-2" for="budget_amount" class="">Budget Amount</label>
	   <input readonly autocomplete="off"   required name="budget_amount" id="budget_amount" type="text" class="form-control" value="{{$get_data_header->budget_amount}}" readonly > 
	  </div>  
	 </div>  
					   
	 <div class="col-md-4">
      <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status</label>
	    <input readonly autocomplete="off"   required name="status" id="status" type="text" class="form-control" 
		value="{{ucfirst($get_data_header->status)}}" readonly >   
	  </div>
     </div>   
     
 <div class="row myModel11 " id="myModel11" >
 <div class="col-md-6 " style="text-align: center;">
  <table class="table table-bordered" id="myTable" style="width:100%;">
  <tr>
    <th style="min-width:250px; text-align: left; padding-left: 30px;">Month</th>
    <th style="min-width:250px; text-align: left; padding-left: 30px;">Budget</th> 
    <!--<th style="min-width:330px; text-align: center;">Action</th>-->
  </tr>
  <tr>
    <td class="font-weight-bold" style="text-align: left;">January</td> 
    <td>
	<input readonly autocomplete="off" required name="january" id="january" type="text" class="form-control result" value="{{ $get_data_detail->january }}"  >  
	</td> 
  </tr>
 
  <tr>
    <td class="font-weight-bold" style="text-align: left;">March</td>
    <td>
	<input readonly autocomplete="off" required name="march" id="march" type="text" class="form-control result" value="{{ $get_data_detail->march }}"  > 
	</td> 
  </tr> 
  <tr>
    <td class="font-weight-bold" style="text-align: left;">May</td>
    <td>
	<input readonly autocomplete="off" required name="may" id="may" type="text" class="form-control result" value="{{ $get_data_detail->may }}"  > 
	</td> 
  </tr>
 
  <tr>
    <td class="font-weight-bold" style="text-align: left;">July</td>
    <td>
	<input readonly autocomplete="off" required name="july" id="july" type="text" class="form-control result" value="{{ $get_data_detail->july }}"  > 
	</td> 
  </tr>
 
  <tr>
    <td class="font-weight-bold" style="text-align: left;">September</td>
    <td>
	<input readonly autocomplete="off" required name="september" id="september" type="text" class="form-control result" value="{{ $get_data_detail->september }}"  > 
	</td> 
  </tr>
   
  <tr>
    <td class="font-weight-bold" style="text-align: left;">November</td>
    <td>
	<input readonly autocomplete="off" required name="november" id="november" type="text" class="form-control result" value="{{ $get_data_detail->november }}"  > 
	</td> 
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
	 <td class="font-weight-bold" style="text-align: left;">February</td>
    <td>
	<input readonly autocomplete="off" required name="february" id="february" type="text" class="form-control result" value="{{ $get_data_detail->february }}"  > 
	</td>
   <!--  <td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit 
	</button>
	</td>-->
  </tr>
  
  <tr>
     
	<td class="font-weight-bold" style="text-align: left;">April</td>
    <td>
	<input readonly autocomplete="off" required name="april" id="april" type="text" class="form-control result" value="{{ $get_data_detail->april }}"  > 
	</td>
     <!--<td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
 
  <tr>
     
	<td class="font-weight-bold" style="text-align: left;">June</td>
    <td>
	<input readonly autocomplete="off" required name="june" id="june" type="text" class="form-control result" value="{{ $get_data_detail->june }}"  > 
	</td>
    <!-- <td> 
	<button type="button" class="btn btn-danger font-weight-bold " id="hidden_data_edit">
	 <i class="fa fa-plus  text-white " aria-hidden="true"></i>  Edit
	</button>
	</td>-->
  </tr>
  
  <tr>
    
	 <td class="font-weight-bold" style="text-align: left;">August</td>
    <td>
	<input readonly autocomplete="off" required name="august" id="august" type="text" class="form-control result" value="{{ $get_data_detail->august }}"  > 
	</td>
     
  </tr>
  
  <tr>
     <td class="font-weight-bold" style="text-align: left;">October</td>
    <td>
	<input readonly autocomplete="off" required name="october" id="october" type="text" class="form-control result" value="{{ $get_data_detail->october }}"  > 
	</td> 
  </tr>
  
  <tr> 
	<td class="font-weight-bold" style="text-align: left;">December</td>
    <td>
	<input readonly autocomplete="off" required name="december" id="december" type="text" class="form-control result" value="{{ $get_data_detail->december }}"  > 
	</td>
     
  </tr>
  
</table>
 
</div>
 
 
</div>	  
 </div>  
	  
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
			$('#cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#year_from').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#year_to').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
			$("#year_from").change(function(){ 
				var year_from = jq('#year_from').val();
				if(year_from != '')
				{
					jq('#myModel11').show() 
				}else{
					jq('#myModel11').hide() 
				}
			});
 
				$("#budget_amount").blur(function(){ 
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
							Swal.fire({
								icon: 'error',
								title: 'Overall Amount Is Greater Than Budget Amount!',
								})  
						}  
				});

	      });   
		  

	   
 </script>
   
                

