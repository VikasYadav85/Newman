@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Production Order
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('production_order_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body">  
	 <form id="form" class="your-form" onsubmit="return checkForm(this);" action="{{ route('production_order_save') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}

	 <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Order <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="production_order" name="production_order" class="form-control ordernumber" value="{{$last_code}}" readonly required>
				<span id="order_numbers" style="color:red;font-weight: bold;"></span>
		   </div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Order Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="date" id="order_date" name="order_date" class="form-control " value="" required>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Product<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="product" id="product" required >  
                     <option value=""> </option>

						@foreach($material as $material_name)
						<option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
						@endforeach
                      
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Bill Of Material<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="bill_of_material" id="bill_of_material" required >  
                      
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Work Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="work_center" name="work_center" class="form-control " value="" required readonly>
		    	<input autocomplete="off"  type="hidden" id="work_center_id" name="work_center_id" class="form-control " value="" required readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Created By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="createdby1" name="createdby1" class="form-control ordernumber" value="{{$login_user[0]->first_name}}" readonly>
				<input autocomplete="off"  type="hidden" id="createdby" name="createdby" class="form-control ordernumber" value="{{$login_user[0]->id}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Unit<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
				<input autocomplete="off"  type="text" id="material_uom" name="" class="form-control " value="" readonly>		          
				 <input autocomplete="off"  type="hidden" id="production_unit" name="production_unit" class="form-control " value="" >
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Qty. to Produced<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="qty_to_produced" name="qty_to_produced" class="form-control " value="" required onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Damaged Percentage<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="damaged_percentage" name="damaged_percentage" class="form-control " value=""readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="production_remark" name="production_remark" class="form-control " value="" required>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <!-- <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="mb-2 form-control country1" name="status" id="status" required >  
			   <option value=""> </option>
			   <option value="Pending">Pending </option>
			   <option value="Start">Start </option>
			   <option value="In-Progress">In-Progress </option>
			   <option value="Complete">Complete </option>
			   <option value="Cancel">Cancel </option>
                      
			  </select>
		   </div>        
	   </div> -->

 </div> 

     <div class="mb-3 card">

        <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
			
      
	    <li id="account_details" class="nav-item "><a data-toggle="tab" href="#tab-eg115-2" class=" active nav-link">Required Material</a></li>
	    <!-- <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Operation Status</a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Production  Cost</a></li> -->
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-4" class="nav-link">Production Confirmation</a></li>
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	   
     <div class="tab-pane" id="tab-eg115-1" role="tabpanel">
      <section> 
	  <div class="panel panel-footer"> 
       <table class="table table-bordered users " id="myTable2" style="width: 100%;">
        <thead>
         
		 <tr>
			<th>Sequence Id</th>
			<th style='width: 24%;'>Operation</th>
			<th>WorkCenter</th>
			<th style='width: 13%;'>Status</th>
			<th>Description</th>
			<th>Operation Time</th>
		</tr>      
		 
	    </thead>
							 
		 <tbody id="dynmic_row1">
		  
		 </tbody> 
       </table>
		 
      </div>
      </section>
	 </div>
   
   <div class="tab-pane active" id="tab-eg115-2" role="tabpanel">
     <section> 
      
	  <div class="panel panel-footer"> 
       <table class="table table-bordered users " id="myTable1" style="width: 100%;">
        <thead>
         <tr> 
		   <th id="mt" style="min-width:30px; text-align: center;">S.No.</th>
		   <th id="mt" style="min-width:380px; text-align: center;">Material discription</th>
		   <th id="mt" style="min-width:80px; text-align: center;">Unit</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Bom Quantity</th>
		   
		   <th  id="qt" style="min-width:180px; text-align: center;">Required Quantity</th>
		   <th  id="qt" style="min-width:180px; text-align: center;">Transferred Quantity</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Consumed Qty</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Remaining Qty</th>
		         
		 </tr>
	    </thead>
							 
		 <tbody id="dynmic_row">
		  
		 </tbody> 
       </table>
		 
      </div>
        </section>
		 
   </div>
  
   <div class="tab-pane  " id="tab-eg115-3" role="tabpanel">
   <section> 
     
   <div class="form-group row" style="margin: 0% 13% 0% 13%;">
	  <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Planned Operating Cost </label>
		    </div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="planned_operating_cost" name="planned_operating_cost" class="form-control" value="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </div>     <!--position-relative form-group-->    
	   </div> 
	   </div>  

	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">
	   <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Additional Operating Cost </label>
		     
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		      <input autocomplete="off"  type="text" id="additional_operating_cost" name="additional_operating_cost" class="form-control" value="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>


	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">
          <div class="col-md-3"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Total Operating Cost </label>
	    	</div>       <!--position-relative form-group-->
		 </div>

		 <div class="col-md-9"> 
		   <div class="position-relative form-group ">
			  <input autocomplete="off"  type="text" id="total_operating_cost" name="total_operating_cost" class="form-control " value=""  onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
	    	</div>       <!--position-relative form-group-->
		 </div>
		 </div>
		

		 <div class="form-group row" style="margin: 0% 13% 0% 13%;">
           <div class="col-md-3"> 
			<div class="position-relative form-group ">
				<label class="font-weight-bold ml-2" for="route" class="">Actual Operating Cost </label>
			  </div>       <!--position-relative form-group-->
			</div>

			<div class="col-md-9"> 
			<div class="position-relative form-group ">
				<input autocomplete="off"  type="text" id="actual_operating_cost" name="actual_operating_cost" class="form-control " value="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
				</div>       <!--position-relative form-group-->
			</div>
			</div>

	    <div class="form-group row" style="margin: 0% 13% 0% 13%;">
         <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Total Material Cost </label>
		    	
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="total_material_cost" name="total_material_cost" class="form-control " value="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">

	   <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Total Production Cost </label>
				 
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="total_production_cost" name="total_production_cost" class="form-control" value="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
				 
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">

	   <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Per Unit Cost </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="production_per_unit_cost" name="production_per_unit_cost" class="form-control " value=""  onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">

	   <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Remark</label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="remark" name="remark" class="form-control" value="">
		   </div>     <!--position-relative form-group-->    
	   </div>
	    
 </div> 
</section> 


   </div>

   <div class="tab-pane  " id="tab-eg115-4" role="tabpanel">
   <section> 

     <div class="form-group row" style="margin: 0% 12% 0% 12%;">
	  <div class="col-md-2">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Start date </label>
		   </div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4">
		  <div class="position-relative form-group">
		    	<input autocomplete="off"  type="date" id="start_date" name="start_date" class="form-control" value="" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div> 


	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Start Time </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="time" id="start_time" name="start_time" class="form-control " value="" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   </div>

	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Completion Date </label>

	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
			  <input autocomplete="off"  type="date" id="completion_date" name="completion_date" class="form-control " value="" readonly>

	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-2"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Completion Time </label>

	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
			  <input autocomplete="off"  type="time" id="completion_time" name="completion_time" class="form-control " value="" readonly>

	    	</div>       <!--position-relative form-group-->
		</div>

		</div>

		<div class="form-group row" style="margin: 0% 12% 0% 12%;">

		<div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Total Production Hours </label>
		   </div>     <!--position-relative form-group-->    
	    </div>

		<div class="col-md-10">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="total_production_hours" name="total_production_hours" class="form-control " value=""  readonly>
		   </div>     <!--position-relative form-group-->    
	    </div>
	    </div>

		<div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2">
		<div class="position-relative form-group">
		      <label  class="font-weight-bold" for="customer_type" class="">Produced Quantity </label>
		</div>     <!--position-relative form-group-->    
	   </div> 
	   <div class="col-md-10">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="produced_quantity" name="produced_quantity" class="form-control produced_quantity " value=""  >
		</div>     <!--position-relative form-group-->    
	   </div>
	   </div> 

	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">
		<div class="col-md-2">
		<div class="position-relative form-group">
			<label  class="font-weight-bold" for="customer_type" class="">Rejected Quantity </label>
		</div>     <!--position-relative form-group-->    
		</div> 
		<div class="col-md-10">
		<div class="position-relative form-group">
		  <input autocomplete="off"  type="text" id="rejected_quantity" name="rejected_quantity" class="form-control" value=""  readonly>
		</div>     <!--position-relative form-group-->    
		</div>
		</div>

	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Batch Number </label>
		   </div>  
	   </div>

	   <div class="col-md-10">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="batch_number" name="batch_number" class="form-control " value="{{$last_code1}}" readonly="readonly">
		   </div>        
	   </div>
	   </div> 

	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Manufactured Date </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-10">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="date" id="manufactured_date" name="manufactured_date" class="form-control " value="" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Expiry Date </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-10">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="date" id="expiry_date" name="expiry_date" class="form-control " value="" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>
  
 </div> 
</section> 

   </div>

  </div>
 </div>
</div> <!--mb-3 card-->
		 
	      <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1" >Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1">Save</button> 
			@endif
			<a href="{{route('production_order_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 
 <script>
      var jq = $.noConflict();
     
			// $(".submit1").click(function(){
			// 	var flag='';
			// 	jq('.check_req').each(function(){
			// 		var check=jq(this).val();
					
			// 		if(!check){
			// 			flag=1;
					
			// 		} 
				
			// 	});
				
			// 	if(flag==1){
					
			// 		Swal.fire({
				
			// 	icon: 'error',
			// 	title: 'Please Fill All Mandatory Fields',
			// 	showConfirmButton: false,
				
			// 	timer: 2000
			// 		})
			// 	}
				
			// });

			$(".your-form").submit(function (event) {
  var flag = '';
  jq('.check_req').each(function () {
    var check = jq(this).val();

    if (!check) {
      flag = 1;
    }
  });

  if (flag == 1) {
    Swal.fire({
      icon: 'error',
      title: 'Please Fill All Mandatory Fields',
      showConfirmButton: false,
      timer: 2000
    });

    // Prevent the form submission
    event.preventDefault();
  }
});

			
			 
   jq(document).ready(function(){
     $('#product').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#bill_of_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
     $('#production_unit').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
     $('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 

	 $('#product').on('change',function(){
         var product=$('#product').val();
		 get_bill_of_material(product);
		 get_bill_material_uom(product);
	 });

	 $('#manufactured_date').on('change',function(){
         var product=$('#product').val();
		 var date=$('#manufactured_date').val();
		  
		  get_shelf_days_of_material(date,product);
	 });

	 $('#bill_of_material').on('change',function(){
         var bill_of_material=$('#bill_of_material').val();
		 get_work_center_data(bill_of_material);
		 Damaged_Percentage(bill_of_material);
	 });

	 $('#qty_to_produced').on('change',function(){
         var production_unit=$('#production_unit').val();
         var bill_of_material=$('#bill_of_material').val();
         var qty_to_produced=$('#qty_to_produced').val();
         var work_center_id=$('#work_center_id').val();
         get_materials_data12(production_unit,bill_of_material,qty_to_produced);
		 get_routing_data12(production_unit,bill_of_material);
		//get_operation_cost_data(production_unit,bill_of_material,qty_to_produced,work_center_id);

	 });


	 $(document).on('change','.status2',function(){

		var ongoing_sequence=$(this).attr("data-id");

		if(ongoing_sequence!=1){

             var incr=parseInt(ongoing_sequence)-1;
		 	 var prev_status=$('#status2_'+incr).val();
			 if(prev_status=='Pending'){
				$('#status2_'+ongoing_sequence).val('Pending');
			 }

			    jq('.status2').each(function() {
                 
					var new_seq=$(this).attr("data-id");
					var new_incr1=parseInt(ongoing_sequence);
					var new_incr2=parseInt(new_seq);
					  if(new_incr1<new_incr2){
						$('#status2_'+new_seq).val('Pending');
					  }
			 
                });
		}else{

			jq('.status2').each(function() {
                 
				 var new_seq=$(this).attr("data-id");
				 var new_incr1=parseInt(ongoing_sequence);
				 var new_incr2=parseInt(new_seq);
				   if(new_incr1<new_incr2){
					 $('#status2_'+new_seq).val('Pending');
				   }		  
			 });
		}
	
	 });


			$(document).on('keyup', '.produced_quantity', function () {
		 	var qty_to_produced = parseFloat($('#qty_to_produced').val()) || 0;
			var produced_quantity = parseFloat($('#produced_quantity').val()) || 0;
			var rejected_quantity_input = $('#rejected_quantity');
			var submitButton = $('#submit'); 
			  
			if (qty_to_produced > produced_quantity) {   
				
				var rejected_quantity = qty_to_produced - produced_quantity;

				rejected_quantity_input.val(rejected_quantity);
    
				submitButton.prop('disabled', false);
			} else if (qty_to_produced < produced_quantity) {
				 
				Swal.fire({
				icon: 'warning',
				title: 'Please Select Equal Or Less than Quantity',
				showConfirmButton: true,
				timer: 4000
				});

				rejected_quantity_input.val('');

				 submitButton.prop('disabled', true);
			} else {
			 	rejected_quantity_input.val(0);
				submitButton.prop('disabled', false);
			}
			});

	 
	 function get_shelf_days_of_material(date,product)
	  {

			jq.ajax({
				url:"{{URL('get_shelf_days_of_material/')}}"+"/"+date+"/"+product,
				type:"GET",
				success:function(response){
                     $("#expiry_date").val(response);

				}
			})
	  }
	  //damage 
	  //Damaged_Percentage(bill_of_material);

	 function Damaged_Percentage(bill_of_material)
	  {

			jq.ajax({
				url:"{{URL('Damaged_Percentage/')}}"+"/"+bill_of_material,
				type:"GET",
				success:function(response){
                     $("#damaged_percentage").val(response.standard_damage_qty);

				}
			})
	  }
	 //


	 function get_bill_of_material(product)
	  {

			jq.ajax({
				url:"{{URL('get_bill_of_material/')}}"+"/"+product,
				type:"GET",
				success:function(response){
                        jq('#bill_of_material').html(response);
						$('#bill_of_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#bill_of_material')[0].sumo.reload();
				}
			})
	  }

	  
	  function get_bill_material_uom(product){ 
		 
		 jq.ajax({
			  url: "{{ URL('get_bill_material_uom/') }}"+"/" +product,       
			  type:"GET",
			  
		  success:function(respons)
		  {
			if(respons) 
			 {
				 var json = JSON.parse(respons);
				  
				$('#material_uom').val(json.unit_notation);
				$('#production_unit').val(json.uom_id);
				 
			}
		  }
	   });
	 } 

	  function get_work_center_data(bill_of_material)
	   {

			jq.ajax({
				url:"{{URL('get_work_center_data/')}}"+"/"+bill_of_material,
				type:"GET",
				success:function(response){
					
                        jq('#work_center').val(response.work_center_code+"-"+response.work_center_name);
                        jq('#work_center_id').val(response.id);
						  
				}
			})
	   }

	//    function get_operation_cost_data(production_unit,bill_of_material,qty_to_produced,work_center_id)
	//    {

	// 		jq.ajax({
	// 			url:"{{URL('get_operation_cost_data/')}}"+"/"+production_unit+"/"+bill_of_material+"/"+qty_to_produced+"/"+work_center_id,
	// 			type:"GET",
	// 			success:function(response){
					       
    //                     jq('#planned_operating_cost').val(response.item_description_total);
    //                     // jq('#planned_operating_cost_id').val(response.id);
						  
	// 			}
	// 		})
	//    }

	 function get_materials_data12(production_unit,bill_of_material,qty_to_produced)
	   {

			jq.ajax({
				url:"{{URL('get_materials_data12/')}}"+"/"+production_unit+"/"+bill_of_material+"/"+qty_to_produced,
				type:"GET",
				success:function(response){
					  
					  var data = jQuery.parseJSON(response);
				      $('#dynmic_row').html(data.html);
				}
			})
	   }

	   function get_routing_data12(production_unit,bill_of_material)
	    {

			jq.ajax({
				url:"{{URL('get_routing_data12/')}}"+"/"+production_unit+"/"+bill_of_material,
				type:"GET",
				success:function(response){
					  
					  var data = jQuery.parseJSON(response);
					  $('#dynmic_row1').html(data.html);
					  $('.status1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
 
 
				}
			})
	    }
 
			});
                      
</script>   
 