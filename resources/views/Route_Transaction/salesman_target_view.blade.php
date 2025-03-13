@php
$material_category_id1='';
$max_len='';
$max_len1='';
$set_category1='';
 
@endphp
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	 <div>View Salesman Target</div>
	
	</div>       <!--page-title-heading-->
	
	<div class="page-title-actions">
     <div class="d-inline-block dropdown">
	 
	 <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	   
	 </div>       <!--d-inline-block dropdown-->
	</div>        <!--page-title-actions-->
   </div>       <!--page-title-wrapper-->
  </div>        <!--app-page-title-->

  <div class="tab-content"> 
	 
					
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <div class="container">
	  <div class="page-title-heading"><h4 style="text-decoration: underline;"> Target  Details</h4></div>
	   <div class="form-row">
	    
	   <div class="col-md-4"> 
		 <div class="position-relative form-group">
		 
		  <label class="font-weight-bold ml-2" for="target_category" class="">Target Category</label>
		  <input maxlength="20" name="target_category" id="target_category" value="{{$get_data->target_category == 1 ? "Distributor" :($get_data->target_category == 2 ? "Regional Manager" : ($get_data->target_category == 3 ? "Territory supervisor" : ($get_data->target_category == 4 ? "Salesman" : "Merchandiser")))}}"  type="text" class="form-control" readonly required > 
		  </div>       <!--position-relative form-group-->
		</div>       <!--col-md-4"-->
	   @if($get_data->target_category == 1)
	<div class="col-md-4"> 
	 <div class="position-relative form-group"> 
	  <label class="font-weight-bold ml-2" for="applied_on" class="">Applied On</label>
	  <input maxlength="20" name="applied_on" id="applied_on" value="{{$distributor_applied->customer_code}} - {{$distributor_applied->customer_name}}"  type="text" class="form-control" readonly required > 
	  </div>       <!--position-relative form-group-->
	</div>       <!--col-md-4"--> 
		@endif
		@if($get_data->target_category == 2)
	<div class="col-md-4"> 
	 <div class="position-relative form-group"> 
	  <label class="font-weight-bold ml-2" for="applied_on" class="">Applied On</label>
	  <input maxlength="20" name="applied_on" id="applied_on" value="{{$get_data->apply_on_rm}}"  type="text" class="form-control" readonly required > 
	  </div>       <!--position-relative form-group-->
	</div>       <!--col-md-4"--> 
		@endif
		@if($get_data->target_category == 3)
	<div class="col-md-4"> 
	 <div class="position-relative form-group"> 
	  <label class="font-weight-bold ml-2" for="applied_on" class="">Applied On</label>
	  <input maxlength="20" name="applied_on" id="applied_on" value="{{$get_data->apply_on_territory_supervisor}}"  type="text" class="form-control" readonly required > 
	  </div>       <!--position-relative form-group-->
	</div>       <!--col-md-4"--> 
		@endif
		@if($get_data->target_category == 4)
	<div class="col-md-4"> 
	 <div class="position-relative form-group"> 
	  <label class="font-weight-bold ml-2" for="applied_on" class="">Applied On</label>
	  <input maxlength="20" name="applied_on" id="applied_on" value="{{$salesman_applied->salesman_code}} - {{$salesman_applied->salesman_name}}"  type="text" class="form-control" readonly required >  
	  </div>       <!--position-relative form-group-->
	</div>       <!--col-md-4"--> 
		@endif
		@if($get_data->target_category == 5)
	<div class="col-md-4"> 
	 <div class="position-relative form-group"> 
	  <label class="font-weight-bold ml-2" for="applied_on" class="">Applied On</label>
	  <input maxlength="20" name="applied_on" id="applied_on" value="{{$merchandiser_applied->customer_code}} - {{$merchandiser_applied->customer_name}}"  type="text" class="form-control" readonly required > 
	  </div>       <!--position-relative form-group-->
	</div>       <!--col-md-4"--> 
		@endif
		
		
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		 
		  <label class="font-weight-bold ml-2" for="status" class="">Status</label>
		  <input maxlength="20" name="status" id="status" value="{{$get_data->status}}"  type="text" class="form-control" readonly required >
		  
		 </div>       <!--position-relative form-group-->
		</div>       <!--col-md-4-->
		
		<div class="col-md-4"> 
		 <div class="position-relative form-group"> 
		  <label class="font-weight-bold ml-2" for="year" class="">Year </label>
		  <input maxlength="20" name="year" id="year" value=" {{$get_data->year}}"  type="text" class="form-control" required readonly> 
		 </div>       <!--position-relative form-group--> 
		</div>       <!--col-md-4-->
	   
	 
		<div class="col-md-4">
		 <div class="position-relative form-group">
		 
		  <label class="font-weight-bold ml-2" for="current_month" class="">Month</label>
		  <input maxlength="20" name="month" id="current_month" value="{{$get_data->month}} "  type="text" class="form-control" readonly required >
		  
		 </div>       <!--position-relative form-group-->
		</div>        <!--col-md-4-->
		
		<div class="col-md-4">
		 <div class="position-relative form-group"> 
		  <label class="font-weight-bold ml-2" for="target_based" class="">Target Based on</label>
		  <input maxlength="20" name="target_based" id="target_based" value=" {{$get_data->target_based == 1 ? "Value" : "Quantity"}}"  type="text" class="form-control" readonly required > 
		 </div>       <!--position-relative form-group--> 
		</div>       <!--col-md-4-->
		
		<div class="col-md-4">
		 <div class="position-relative form-group"> 
		  <label class="font-weight-bold ml-2" for="selection_criteria" class="">Selection Criteria</label>
		  <input maxlength="20" name="selection_criteria" id="selection_criteria" value=" {{$get_data->selection_criteria == 1 ? "Monthly Target" : ($get_data->selection_criteria == 2 ? "Category" : ($get_data->selection_criteria == 3 ? "Brand" : "Material"))}}"  type="text" class="form-control" readonly required > 
		 </div>       <!--position-relative form-group-->
		</div>       <!--col-md-4-->
		
		@if($get_data->selection_criteria == 1)
		<div class="col-md-4">
		 <div class="position-relative form-group"> 
		  <label class="font-weight-bold ml-2" for="selection_criteria" class="">Monthly Target</label>
		  <input maxlength="20" name="selection_criteria" id="selection_criteria" value="{{$get_data->monthaly_target}} "  type="text" class="form-control" readonly required > 
		 </div>       <!--position-relative form-group-->
		</div>       <!--col-md-4-->
		@endif  
	   </div>       <!--form-row--> 
	   <div><h5><p class="font-weight-bold float-right"><bold>Salesman Target Code:  #{{$get_data->salesman_target_code}}</div>
	   @if($get_data->selection_criteria == 2)
	   <br>
	   <div class="page-title-heading"><h4 style="text-decoration: underline;">Manage Commission</h4></div>
	    <div class="form-row">
		  <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:40%; text-align: center;">Category</th>
			<th style="width:25%; text-align: center;">Target Figure</th>
			<th style="width:25%; text-align: center;">Target Criteria</th> 
		</tr>
		 </thead>
		 	@php $i=0; @endphp
		 <tbody id="dynmic_row"> 
		  @foreach($get_category_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->category_name}}</label>
			</td>
			 <td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->target_figure}} </label>
			</td>
			 <td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->target_criteria == 1 ? "Percentage" : "Value"}} </label>
			</td> 
			</tr>
		     @php $i=$key; @endphp
		   @endforeach 
	     </tbody>  
        </table>  
		 </div><!--form-row-->
	   @endif 
	   
	   @if($get_data->selection_criteria == 3)
	   <br>
	   <div class="page-title-heading"><h4 style="text-decoration: underline;">Manage Commission</h4></div>
	    <div class="form-row">
		  <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:40%; text-align: center;">Brand</th>
			<th style="width:25%; text-align: center;">Target Figure</th>
			<th style="width:25%; text-align: center;">Target Criteria</th> 
		</tr>
		 </thead>
		 	@php $i=0; @endphp
		 <tbody id="dynmic_row"> 
		  @foreach($get_brand_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->brand_name}}</label>
			</td>
			 <td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->target_figure}} </label>
			</td>
			 <td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->target_criteria == 1 ? "Percentage" : "Value"}} </label>
			</td> 
			</tr>
		     @php $i=$key; @endphp
		   @endforeach 
	     </tbody>  
        </table>  
		 </div><!--form-row-->
	   @endif 
	   
	    @if($get_data->selection_criteria == 4)
	   <br>
	   <div class="page-title-heading"><h4 style="text-decoration: underline;">Manage Commission</h4></div>
	    <div class="form-row">
		  <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:40%; text-align: center;">Material</th>
			<th style="width:25%; text-align: center;">Target Figure</th>
			<th style="width:25%; text-align: center;">Target Criteria</th> 
		</tr>
		 </thead>
		 	@php $i=0; @endphp
		 <tbody id="dynmic_row"> 
		  @foreach($get_material_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2">{{$details->material_code}} - {{$details->material_name}}</label>
			</td>
			 <td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->target_figure}} </label>
			</td>
			 <td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->target_criteria == 1 ? "Percentage" : "Value"}} </label>
			</td> 
			</tr>
		     @php $i=$key; @endphp
		   @endforeach 
	     </tbody>  
        </table>  
		 </div><!--form-row-->
	   @endif 
	   
	   
	   
	   
	   <br>
	   <div class="page-title-heading"><h4 style="text-decoration: underline;">Commision Breakdown</h4></div>
	    <div class="form-row">
		  <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:40%; text-align: center;">Lower Range</th>
			<th style="width:25%; text-align: center;">Uper Range</th>
			<th style="width:25%; text-align: center;">Commission Value</th>
		</tr>
		 </thead>
		 	@php $i=0; @endphp
		 <tbody id="dynmic_row"> 
		  @foreach($get_Commision_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->lower_range}}</label>
			</td>
			 <td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->upper_range}} </label>
			</td>
			 <td id="mitem_{{$key}}" > 
			  <label class="lget_material font-weight-bold ml-2"> {{$details->commission_value}} </label>
			</td> 
			</tr>
		     @php $i=$key; @endphp
		   @endforeach 
	     </tbody>  
        </table>  
		 </div><!--form-row--> 
        </div>       <!--container-->
        </div>       <!--card-body-->
        </div>       <!--main-card mb-3 card-->
        </div>       <!--tab-pane tabs-animation fade show active-->
        </div>       <!--tab-content-->
        </div>       <!--app-main__inner-->
         
		@include('theme_layout/footer')
		
<script>
   var jq = $.noConflict();
   jq(document).ready(function(){ 
	   jq("#back").click(function(){
		   window.history.back();
	   })
   });
</script> 