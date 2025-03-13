@php
$set_category1='';
@endphp

@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
    <div>    
		{{ request()->route('id') ? 'Edit ' : 'Add ' }} Sales Target
	</div>
    </div>    <!--page-title-heading-->

    <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 
     </div>    <!--d-inline-block dropdown-->
    </div>     <!--page-title-actions-->
   </div>    <!--page-title-wrapper-->
  </div>      <!--app-page-title-->

	@if(request()->route('id'))
	@php
	// $set_category1= explode(",",($result->set_category));
	@endphp	
	@endif 

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body"><h5 class="card-title"></h5>
      <form action="{{route('salesman_target_store')}}" method="post" onsubmit="return checkForm(this);">
       @csrf
	   <div class="page-title-heading"><h4 style="text-decoration: underline;"> Target  Details</h4></div>
      <div class="form-row mb-2">
	  
	  @if($login_details['role']==1)
		  
		  @if(request()->route('id')) 
		     	<input name="target_category_edit" id="target_category_edit" value="{{ $get_data->target_category }}" type="hidden" autocomplete="off"> 
			
		     	<input name="applied_on" id="applied_on" value="{{ $login_details['distributor_id'] }}" type="hidden" autocomplete="off"> 		  
		   @else
			   
		    <input name="applied_on" id="applied_on" value="{{$login_details['distributor_id']}}" type="hidden" autocomplete="off">
			
		    <input name="target_category" id="target_category" value="1" type="hidden" autocomplete="off"> 
			   
		   @endif
	  @else 
		  
	      <div class="col-md-4">
        <div class="position-relative form-group">
	     <label for="select_warehouse" class="font-weight-bold ml-2"> Target Category<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		
		 <select {{ request()->route('id') ? 'disabled': '' }} class="mb-2 form-control" name="target_category" id="target_category" required >
		 @if(request()->route('id')) 
		  <option {{ $get_data->target_category == '6' ? 'selected' : '' }} value ="1">Company</option>									
		    <option {{ $get_data->target_category == '1' ? 'selected' : '' }} value ="1">Distributor</option>
	        <option {{ $get_data->target_category == '2' ? 'selected' : '' }} value="2">Regional Manager</option>
	        <option {{ $get_data->target_category == '3' ? 'selected' : '' }} value="3">Territory supervisor</option>
	        <option {{ $get_data->target_category == '4' ? 'selected' : '' }} value="4"> Salesman </option>
	        <option {{ $get_data->target_category == '5' ? 'selected' : '' }} value="5">Merchandiser</option>
 <input name="target_category_edit" id="target_category_edit" value="{{ $get_data->target_category }}" type="hidden" autocomplete="off"> 
		 @else 
		 <option value=""> </option> 
		    <option  value ="6">Company</option>
		    <option  value ="1">Distributor</option>
	        <option  value="2"> Regional Manager</option>
	        <option  value="3"> Territory supervisor</option>
	        <option  value="4"> Salesman </option>
	        <option  value="5"> Merchandiser</option>
		 @endif
		 </select>
		 <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
	  @if(request()->route('id')) 
		  <input name="applied_on_edit" id="applied_on_edit" value="{{ $get_data->target_category== 1 ? $get_data->apply_on_distributor :($get_data->target_category== 2 ? $get_data->apply_on_rm :($get_data->target_category== 3 ? $get_data->apply_on_territory_supervisor :($get_data->target_category== 4 ? $get_data->apply_on_salesman : $get_data->apply_on_merchandiser ))) }}" type="hidden" autocomplete="off"> 
	 
	      @endif  
	    </div>    <!--position-relative form-group-->
       </div>    <!--col-md-4-->
      	 
	   <div class="col-md-4">
	    <div class="position-relative form-group ">
	     <label class="font-weight-bold ml-2" for="route" class="">Applied On<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		   <select class="mb-2 form-control " name="applied_on" id="applied_on" required > 
		 @if(request()->route('id'))
			
			 @else  
				<select class="mb-2 form-control " name="applied_on" id="applied_on" required >  
			 <option value=""> </option>
			 @endif
	   	 </select>
	    </div>     <!--position-relative form-group-->
       </div>    <!--col-md-4-->
		  
	  @endif
     
	    
	   <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control" name="status" id="status" required >  
			@if(request()->route('id')) 
			 <option> </option>
			 <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
			 <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option> 
			 @else 
			 <option> </option>
			 <option value ="active">Active</option>
			 <option value="inactive">Inactive</option>
			 @endif 
		   </select> 
		  </div>
	    </div>
	   <!--form-row mb-2-->
		
      <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">		
  
	    
	   <div class="col-md-4">
	    <div class="position-relative form-group">
		 <label for="price_applied_on" class="ml-2 font-weight-bold">Year<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="year" id="current_year" required>
		 
		  </select>
	    </div>    <!--position-relative form-group-->
	   </div>     <!--col-md-4--> 
	
	   <div class="col-md-4">
	    <div class="position-relative form-group">
	     <label for="current_month" class="ml-2 font-weight-bold">Month<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <select class="mb-2 form-control" name="month" id="current_month" required>
		
		 @if(request()->route('id')) 
					
		 <option> </option>
		 <option {{ $get_data->month == 'january' ? 'selected' : '' }} value ="january">January</option>
		 <option {{ $get_data->month == 'february' ? 'selected' : '' }} value="february">February</option>
		 <option {{ $get_data->month == 'march' ? 'selected' : '' }} value ="march">March</option>
		 <option {{ $get_data->month == 'april' ? 'selected' : '' }} value="april">April</option>
		 <option {{ $get_data->month == 'may' ? 'selected' : '' }} value="may">May</option>
		 <option {{ $get_data->month == 'june' ? 'selected' : '' }} value="june">June</option>
		 <option {{ $get_data->month == 'july' ? 'selected' : '' }} value="july">July</option>
		 <option {{ $get_data->month == 'august' ? 'selected' : '' }} value="august">August</option>
		 <option {{ $get_data->month == 'september' ? 'selected' : '' }} value="september">September</option>
		 <option {{ $get_data->month == 'october' ? 'selected' : '' }} value="october">October</option>
		 <option {{ $get_data->month == 'november' ? 'selected' : '' }} value="november">November</option>
		 <option {{ $get_data->month == 'december' ? 'selected' : '' }} value="december">December</option>
				@else 
		 <option value=""></option>
		 <option value ="january">January</option>
		 <option  value ="february">February</option>
		 <option  value="march">March</option>
		 <option  value="april">April</option>
		 <option  value="may">May</option>
		 <option  value="june">June</option>
		 <option  value="july">July</option>
		 <option  value="august">August</option>
		 <option  value="september">September</option>
		 <option  value="october">October</option>
		 <option  value="november">November</option>
		 <option  value="december">December</option>
                
				@endif 
		 </select>
	    </div>    <!--position-relative form-group-->
       </div>    <!--col-md-4-->
	   <div class="col-md-4">
        <div class="position-relative form-group">
	     <label for="price_applied_on" class="ml-2 font-weight-bold">Target Based on<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <select class="mb-2 form-control" name="target_based" id="target_based" required >
		 @if(request()->route('id')) 
			<option {{ $get_data->target_based == '1' ? 'selected' : '' }} value ="1">Value</option>
	        <option {{ $get_data->target_based == '2' ? 'selected' : '' }} value="2">Quantity</option>
	      @else 
		    <option value=""> </option> 
		    <option  value ="1">Value</option>
	        <option  value="2"> Quantity</option>
	     @endif
		 </select>
	    </div>    <!--position-relative form-group-->
	   </div> 
	   
     
	    
	   <div class="col-md-4">
	    <div class="position-relative form-group">
		
	     <label for="total_sales" class="ml-2 font-weight-bold">Selection Criteria<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	     <select {{ request()->route('id') ? 'disabled': '' }} class="mb-2 form-control" name="selection_criteria" id="selection_criteria" required >
		 @if(request()->route('id')) 
												
		    <option {{ $get_data->selection_criteria == '1' ? 'selected' : '' }} value ="1">Monthly Target</option>
	        <option {{ $get_data->selection_criteria == '2' ? 'selected' : '' }} value="2">Category</option>
	        <option {{ $get_data->selection_criteria == '3' ? 'selected' : '' }} value="3">Brand</option>
	        <option {{ $get_data->selection_criteria == '4' ? 'selected' : '' }} value="4">Material</option>
	     
		 @else 
		    <option value=""> </option> 
		    <option  value="1">Monthly Target</option>
	        <option  value="2">Category</option>
	        <option  value="3">Brand</option>
	        <option  value="4">Material</option>
		 @endif
		 </select>
		
		<input maxlength="25" name="selection_criteria1" id="selection_criteria1" placeholder=" " type="hidden" value="{{ request()->route('id') ? $get_data->selection_criteria : '' }}" class="form-control" autocomplete="off" required >
	    </div>    <!--position-relative form-group-->
	   </div>
	   <!--col-md-4--> 
	  
	  
	   <div class="col-md-4 monthly_targetdiv" id="monthly_targetdiv" style="display:none">
	    <div class="position-relative form-group">  
	     <label for="total_sales" class="ml-2 font-weight-bold">Monthly Target<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
	       <input maxlength="25" name="monthly_target" id="monthly_target" placeholder=" " type="text" value="{{ request()->route('id') ? $get_data->monthaly_target : '' }}" class="form-control" autocomplete="off" required> 
	    </div>    <!--position-relative form-group-->
	   </div>  
	    
	  </div>    <!--form_row-->
	   
	 <div class="mb-5" > 
	   <h5> @if(request()->route('id')) 
		   
		   <p class="font-weight-bold float-right"><bold>Sales Target Code:  #{{$get_data->salesman_target_code}}</bold></p>
		   @else
	    <p class="font-weight-bold float-right"><bold>Sales Target Code:  #{{$last_code}}</bold></p>
	<input maxlength="25" name="salesman_target_code" id="salesman_target_code" placeholder=" " type="hidden" value="{{$last_code}}" class="form-control" autocomplete="off" required>
	@endif
		
	   </h5>
	  </div>
	<hr style="display:none" id="hr">									  
 <!--Category add row start-->
	<div class="form-row" id="category_wise" style="display:none"> 
	<hr> 
	  <div class="col-md-12">
	     <h4 style="text-decoration: underline;">Manage Commission</h4>
		</div>
	   <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:40%; text-align: center;">Category</th>
			<th style="width:25%; text-align: center;">Target Figure</th>
			<th style="width:25%; text-align: center;">Target Criteria</th>
			<th style="width:10; text-align: center;">Action</th>
          </tr>
		 </thead>
		 
		@if(request()->route('id'))	
		  
			@php $i=0; @endphp
		 <tbody id="dynmic_row">
		 @if($category_id)
		 @foreach($category_id as $key => $details)	 
		  <tr id="row_{{$key}}">
			<td style="width: 30%;" id="mitem_{{$key}}" > 
			 <select type="text" id="get_category{{$key}}" name="get_category[]" class="form-control get_category"   required>
			 <option value=""></option>
			@foreach($category as $category_name)
			 <option {{$details->category_id==$category_name->id ? 'selected':''}} value ="{{$category_name->id}}"> {{$category_name->category_name}}</option>
			 @endforeach
			 </select> 
			</td>
			
			<td id="target_figure{{$key}}">
			  <input autocomplete="off" maxlength="11" value="{{$details->target_figure}}"  id="target_figure_{{$key}}" type="text" name="target_figure[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="target_criteria{{$key}}" style="width: 10%;">
			  <select  id="target_criteria_{{$key}}" name="target_criteria[]" class="form-control" required > 
		        <option> </option>
		        <option {{$details->target_criteria==1 ? 'selected':''}} value ="1">Percentage</option>
		        <option {{$details->target_criteria==2 ? 'selected':''}} value="2">Value</option>
		      </select> 
			</td> 
			
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
		     @php $i=$key; @endphp
		   @endforeach
		   <input autocomplete="off"  value="{{$i}}"  id="new_index" type="hidden" name="new_index" class="form-control quantity" >
		  @endif 
	     </tbody> 
  
        @else	
 
		 <tbody id="dynmic_row">
		  <tr id="row_0">
			<td style="width: 30%;" id="mitem_1" > 
			 <select type="text" id="get_category_0" name="get_category[]" class="form-control get_category" required >
			 <option value=""></option>
			@foreach($category as $category_name)
			 <option value ="{{$category_name->id}}">{{$category_name->category_name}}</option>
			 @endforeach
			 </select> 
			</td>
			<td id="target_figure0">
			  <input autocomplete="off" maxlength="11" value=""  id="target_figure_0" type="text" name="target_figure[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="target_criteria0" style="width: 10%;">
			  <select  id="target_criteria_0" name="target_criteria[]" class="form-control"  required> 
		        <option> </option>
		        <option  value ="1">Percentage</option>
		        <option  value="2">Value</option>
		      </select> 
			</td> 
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
	      </tbody>   
		  
		 @endif 
        </table>
		<td>
			   <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			   <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
	   </td> 
     


</div><!-- form row-->	
 <!--Category add row End-->
   
 <!--Brand add row Start-->
 <div class="form-row" id="brand_wise" style="display:none">

	  <div class="col-md-12">
	    <div class="page-title-heading"><h4 style="text-decoration: underline;">Manage Commission</h4></div>
	   </div>
	   <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:40%; text-align: center;">Brand</th>
			<th style="width:25%; text-align: center;">Target Figure</th>
			<th style="width:25%; text-align: center;">Target Criteria</th>
			<th style="width:10; text-align: center;">Action</th>
          </tr>
		 </thead>
		 
		@if(request()->route('id'))	
			@php $i=0; @endphp
		 <tbody id="dynmic_row">
		 @if($brand_id)
		 @foreach($brand_id as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td style="width: 30%;" id="mitem_{{$key}}" > 
				 <select type="text" id="get_brand_{{$key}}" name="get_brand[]" class="form-control get_material"  required >
				 <option value=""></option>
				@foreach($brand as $brand_name)
				 <option {{$details->brand_id==$brand_name->id ? 'selected':''}} value ="{{$brand_name->id}}"> {{$brand_name->brand_name}}</option>
				 @endforeach
				 </select> 
			</td>
			
			<td id="target_figure{{$key}}">
			  <input autocomplete="off" maxlength="11" value="{{$details->target_figure}}"  id="target_figure_{{$key}}" type="text" name="target_figure[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="target_criteria{{$key}}" style="width: 10%;">
			  <select  id="target_criteria_{{$key}}" name="target_criteria[]" class="form-control"  > 
		        <option> </option>
		        <option {{$details->target_criteria==1 ? 'selected':''}} value ="1">Percentage</option>
		        <option {{$details->target_criteria==2 ? 'selected':''}} value="2">Value</option>
		      </select> 
			</td> 
			
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
		     @php $i=$key; @endphp
		   @endforeach
		   <input autocomplete="off"  value="{{$i}}"  id="new_index" type="hidden" name="new_index" class="form-control quantity" >
		  @endif 
	     </tbody> 
  
        @else			
		 <tbody id="dynmic_row">
		  <tr id="row_0">
			<td style="width: 30%;" id="mitem_1" > 
			 <select type="text" id="get_brand_0" name="get_brand[]" class="form-control get_brand" required >
			 <option value=""></option>
			@foreach($brand as $brand_name)
			 <option value ="{{$brand_name->id}}">{{$brand_name->brand_name}}</option>
			 @endforeach
			 </select> 
			</td>
			
			<td id="target_figure0"> 
			  <input autocomplete="off" maxlength="11" value=""  id="target_figure_0" type="text" name="target_figure[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="target_criteria0" style="width: 10%;">
			  <select  id="target_criteria_0" name="target_criteria[]" class="form-control" required > 
		        <option> </option>
		        <option  value ="1">Percentage</option>
		        <option  value="2">Value</option>
		      </select> 
			</td> 
			 
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
	      </tbody> 
		  
		 @endif 
        </table>
		<td>
			   <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			   <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		    </td> 
	 


</div><!-- form row-->	
 <!--Brand add row End-->					
<!--Materoal add row start-->
<section>
  <div class="form-row" id="product_wise" style="display:none">

	<hr> 
       <div class="col-md-12">
	    <div class="page-title-heading"><h4 style="text-decoration: underline;">Manage Commission</h4></div>
	   </div>

       <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
		  
			
			<th style="width:40%; text-align: center;">Material</th>
			<th style="width:25%; text-align: center;">Target Figure</th>
			<th style="width:25%; text-align: center;">Target Criteria</th>
			<th style="width:10; text-align: center;">Action</th>
			
			
          </tr>
          </tr>
		 </thead>
		 
		@if(request()->route('id'))	
			@php $i=0; @endphp
		 <tbody id="dynmic_row">
		 @if($material_id)
		 @foreach($material_id as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td style="width: 30%;" id="mitem_{{$key}}" > 
			 <select type="text" id="get_material_{{$key}}" name="material_name[]" class="form-control get_material"  required>
			 <option value=""></option>
			@foreach($material as $material_name)
			 <option {{$details->matreial_id==$material_name->id ? 'selected':''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			 @endforeach
			 </select> 
			</td> 
			
			<td id="target_figure{{$key}}">
			  <input autocomplete="off" maxlength="11" value="{{$details->target_figure}}"  id="target_figure_{{$key}}" type="text" name="target_figure[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="target_criteria{{$key}}" style="width: 10%;">
			  <select  id="target_criteria_{{$key}}" name="target_criteria[]" class="form-control" required > 
		        <option> </option>
		        <option {{$details->target_criteria==1 ? 'selected':''}} value ="1">Percentage</option>
		        <option {{$details->target_criteria==2 ? 'selected':''}} value="2">Value</option>
		      </select> 
			</td> 
			
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
		     @php $i=$key; @endphp
		   @endforeach
		   <input autocomplete="off"  value="{{$i}}"  id="new_index" type="hidden" name="new_index" class="form-control quantity" >
		  @endif 
	     </tbody> 
  
        @else			
		 <tbody id="dynmic_row">
		  <tr id="row_0">
			<td style="width: 30%;" id="mitem_1" > 
			 <select type="text" id="get_material_0" name="material_name[]" class="form-control get_material" required >
			 <option value=""></option>
			@foreach($material as $material_name)
			 <option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			 @endforeach
			 </select> 
			</td>
			<td id="target_figure0">
			  <input autocomplete="off" maxlength="11" value="0"  id="target_figure_0" type="text" name="target_figure[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required >
			</td>
			
			<td id="target_criteria0" style="width: 10%;">
			  <select  id="target_criteria_0" name="target_criteria[]" class="form-control" required> 
		        <option> </option>
		        <option value ="1">Percentage</option>
		        <option value="2">Value</option>
		      </select> 
			</td> 
			
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
	      </tbody>  
		 @endif 
        </table>
		<td>
			   <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			   <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		    </td> 

</div><!-- form row-->
 </section>
 <hr>
 <div class="page-title-heading"><h4 style="text-decoration: underline;"> Commission Breakdown</h4></div>
 <table class="table table-bordered" id="myTable1">
		 <thead>
		  <tr>
			<th style="width:40%; text-align: center;">Lower Range</th>
			<th style="width:25%; text-align: center;">Upper Range</th>
			<th style="width:25%; text-align: center;">Commission Value</th>
			<th style="width:10; text-align: center;">Action</th>
          </tr>    
		 </thead>
		 
		@if(request()->route('id'))	
			@php $i=0; @endphp
		 <tbody id="dynmic_row1">
		 @if($get_commission_details)
		 @foreach($get_commission_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
		  
			<td id="lower_range{{$key}}">
			  <input autocomplete="off" maxlength="11" value="{{$details->lower_range}}"  id="lower_range_{{$key}}" type="text" name="lower_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="uper_range{{$key}}">
			  <input autocomplete="off" maxlength="11" value="{{$details->upper_range}}"  id="uper_range_{{$key}}" type="text" name="uper_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="commission_value{{$key}}">
			  <input autocomplete="off" maxlength="11" value="{{$details->commission_value}}"  id="commission_value_{{$key}}" type="text" name="commission_value[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow1(this,{{$key}})">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
		     @php $i=$key; @endphp
		   @endforeach
		   <input autocomplete="off"  value="{{$i}}"  id="new_index1" type="hidden" name="new_index1" class="form-control quantity" >
		  @endif 
	     </tbody> 
  
        @else			
		 <tbody id="dynmic_row1">
		   <tr id="row_0">
		  
			<td id="lower_range0">
			  <input autocomplete="off" maxlength="11" value=""  id="lower_range_0" type="text" name="lower_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="uper_range0">
			  <input autocomplete="off" maxlength="11" value=""  id="uper_range_0" type="text" name="uper_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="commission_value0">
			  <input autocomplete="off" maxlength="11" value=""  id="commission_value_0" type="text" name="commission_value[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow1(this,0)">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
	      </tbody> 
		  
		 @endif 
        </table>
		<td>
			   <button type="button" class="btn btn-primary font-weight-bold text-white addRow1">
			   <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
	   </td> 
<!--Materoal add row End-->

	 <div class="full-with-box text-center">
		@if(request()->route('id'))
		<button class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Update</button>
		@else 
		<button class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button>
		@endif		
		<a href="{{route('salesman_target_list')}}"  class="mt-3 btn btn-secondary  btn-lg ml-2">Cancel</a>
		
	 </div>    <!---->
     </form>
     </div>    <!--card-body-->
    </div>    <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>    <!--app-main__inner-->

@include('theme_layout/footer')
 <script>
    var currentYear = new Date().getFullYear()
    max = currentYear + 3
    var options = "";
    var selected = "";
    var j = "";
    for (var year = currentYear ; year <= max; year++) {
		if(j==year){ selected="selected";}else{selected="";}
        options += "<option "+selected+" value="+ year + " >" + year + "</option>";
    }
    document.getElementById("current_year").innerHTML = options;
	
</script>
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
	   
	   $('#target_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#selection_criteria').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#current_month').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#current_year').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#comming_range_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       $('.get_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       $('.get_brand').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   
	     
	   @if(request()->route('id'))
		 
		var selection_criteria = jq('#selection_criteria1').val(); 
	
		 if(selection_criteria== 1)
		 {
			 jq('#monthly_targetdiv').show() 
			 jq('#category_wise').empty() 
			  jq('#brand_wise').empty()  
			  jq('#product_wise').empty() 
		 }
		 
		 else if(selection_criteria== 2)
		 {
			 jq('#hr').show() 
			 jq('#category_wise').show() 
			 jq('#monthly_targetdiv').empty() 
			 
			  jq('#brand_wise').empty()  
			  jq('#product_wise').empty() 
		 }
		 
		 else if(selection_criteria== 3)
		 {
			   jq('#hr').show()
			 jq('#brand_wise').show()  
			 jq('#monthly_targetdiv').empty() 
			 jq('#category_wise').empty() 
			  
			  jq('#product_wise').empty() 
		 }
		 
		 else 
		 {
			  jq('#hr').show()
			 jq('#product_wise').show() 
			  jq('#brand_wise').empty()  
			 jq('#monthly_targetdiv').empty() 
			 jq('#category_wise').empty() 
			   
		 } 
		 
		    
		
		@endif
	    
	   @if(request()->route('id'))
        var target_category = jq('#target_category').val();	  
        var applied_on = jq('#applied_on_edit').val();	  
       	
		   get_target(target_category,applied_on); 
	   @endif
	   
	   $("#target_category").change(function(){ 
		  var target_category = jq('#target_category').val();
		     var applied_on = 0 ;
		     get_target(target_category,applied_on); 
		});
	    
	   $("#selection_criteria").change(function(){ 
		var selection_criteria = jq('#selection_criteria').val();
		jq('#selection_criteria1').val(selection_criteria);
		$("#selection_criteria").prop("disabled", true); 
		 if(selection_criteria== 1)
		 {
			 jq('#monthly_targetdiv').show()
			 jq('#category_wise').empty()
			 jq('#brand_wise').empty()
			 jq('#product_wise').empty() 
		 }
		 
		 else if(selection_criteria== 2)
		 {
			 jq('#hr').show()
			 jq('#monthly_targetdiv').empty()
			 jq('#category_wise').show()
			 jq('#brand_wise').empty()
			 jq('#product_wise').empty() 
		 }
		 else if(selection_criteria== 3)
		 {
			  jq('#hr').show()
			  jq('#monthly_targetdiv').empty()
			 jq('#category_wise').empty()
			 jq('#brand_wise').show()
			 jq('#product_wise').empty() 
		 }
		 else
		 {
			  jq('#hr').show()
			 jq('#monthly_targetdiv').empty()
			 jq('#category_wise').empty()
			 jq('#brand_wise').empty()
			 jq('#product_wise').show() 
		 } 
		});
		 
		//// from here
		
		// To here
		
		
		
		 
   	var edit_id =  jq('#salesman_target').val();
    if(edit_id=='Category Based Target')
        {     
          jq('#material_category_id').show(); 
          jq('#total_sales_div').hide();
        }

        if(edit_id=='Total Sales Based')
        {    
          jq('#total_sales_div').show(); 
          jq('#material_category_id').hide();
        }

   jq("#salesman_target").change(function(){
         
   var price_id =  jq('#salesman_target').val();
    
        if(price_id=='Category Based Target')
        {
             
          jq('#material_category_id').show(); 
          jq('#total_sales_div').hide();
        }
        if(price_id=='Total Sales Based')
        {
             jq('#total_sales_div').show();  
             jq('#material_category_id').hide();
        }
     });
        $("#warehouse_stock1").change(function(){
             var warehouse = jq('#warehouse_stock1').val();
            // alert(warehouse);
            get_route(warehouse);
        });
     function get_route(warehouse){
         jq.ajax({
              url: "{{ URL('get_routename_filter2/') }}"+"/" +warehouse,       
              type:"GET",
              
          success:function(respons){
          
            if(respons)
            {
                jq('#salesmanname').html(respons);
				$('#salesmanname').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	             $('#salesmanname')[0].sumo.reload();  
            }
          }
       });
     }
	 
	 <!--add row	-->	
 @if(request()->route('id'))
		  var j=0;        
				  var new_index = jq('#new_index').val();
			   
			      var i=parseInt(new_index);
				  j=i;
            jq('.addRow').on('click',function(){
				
				   j++;
				      
				  addRow(j);
            });				
		
		@else
		  var i=0;
		    jq('.addRow').on('click',function(){
				 i++;
				 addRow(i);
			});	 
        @endif
	
	var i=0;
    jq('.addRow1').on('click',function(){
		i++;
        addRow1(i);
    });
	  function addRow(value){
	
    
        var selection_criteria= jq('#selection_criteria1').val();
		
		if(selection_criteria==2)
		{
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 15%;" id="mitem_'+value+'"><select type="text" id="get_category_'+value+'" name="get_category[]" class="form-control get_category" required></td>'+

		'<td id="target_figure'+value+'"><input autocomplete="off" maxlength="11" value=""  id="target_figure_'+value+'" type="text" name="target_figure[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" ></td>'+

		'<td id="target_criteria'+value+'" style="width: 10%;"><select  id="target_criteria_'+value+'" name="target_criteria[]" class="form-control" required > <option> </option><option value ="1">Percentage</option><option value="2">Value</option></select> </td> '+

		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);
		
		 get_category(value);
		
		}
		else if(selection_criteria==3)
		{ 
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 15%;" id="mitem_'+value+'"><select type="text" id="get_brand_'+value+'" name="get_brand[]" class="form-control get_brand" required></td>'+

		'<td id="target_figure'+value+'"><input autocomplete="off" maxlength="11" value=""  id="target_figure_'+value+'" type="text" name="target_figure[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" ></td>'+

		'<td id="target_criteria'+value+'" style="width: 10%;"><select  id="target_criteria_'+value+'" name="target_criteria[]" class="form-control" required > <option> </option><option value ="1">Percentage</option><option value="2">Value</option></select> </td> '+


		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		
		jq('#dynmic_row').append(tr);
		
		 get_brand(value);
		
		}
		
		else if(selection_criteria==4)
		{
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 15%;" id="mitem_'+value+'"><select type="text" id="get_material_'+value+'" name="material_name[]" class="form-control get_material" required></td>'+

		'<td id="target_figure'+value+'"><input autocomplete="off" maxlength="11" value=""  id="target_figure_'+value+'" type="text" name="target_figure[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" ></td>'+

		'<td id="target_criteria'+value+'" style="width: 10%;"><select  id="target_criteria_'+value+'" name="target_criteria[]" class="form-control" required > <option> </option><option value ="1">Percentage</option><option value="2">Value</option></select> </td> '+

		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);
		  get_material(value);
		
		}
 
    };	
	
	function addRow1(value){
      var tr=
	    '<tr id="row_'+value+'">'+
		'<td id="lower_range'+value+'"><input autocomplete="off" maxlength="11" value=""  id="lower_range_'+value+'" type="text" name="lower_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required ></td>'+
		
		'<td id="uper_range'+value+'"> <input autocomplete="off" maxlength="11" value=""  id="uper_range_'+value+'" type="text" name="uper_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required></td>'+
        '<td id="commission_value'+value+'"><input autocomplete="off" maxlength="11" value=""  id="commission_value_'+value+'" type="text" name="commission_value[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required></td> '+

		'<td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow1(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row1').append(tr); 
	};	
	 
	function get_category(value){ 
		jq.ajax({
		url: "{{ URL('get_discount_category/') }}",
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		jq('#get_category_'+value+'').html(respons);
		 $('#get_category_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#get_category_'+value+'')[0].sumo.reload(); 
		}
		 }
		 });
		 }
		 
	function get_target(target ,applied_on){
			
		jq.ajax({
		url: "{{ URL('salesman_target_category/') }}"+"/" + target+"/" + applied_on, 
		type:"GET", 
		success:function(respons){ 
			jq('#applied_on').html(respons);
			 $('#applied_on').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			 $('#applied_on')[0].sumo.reload();  
		 }
	  });
	}
		 
		 
	   function get_brand(value){
			
		jq.ajax({
		url: "{{ URL('get_discount_brand/') }}",
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		jq('#get_brand_'+value+'').html(respons);
		 $('#get_brand_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#get_brand_'+value+'')[0].sumo.reload(); 
		}
		 }
		  });
		 }
		 
		 function get_material(value){
			
		jq.ajax({
		url: "{{ URL('get_material1/') }}",
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		jq('#get_material_'+value+'').html(respons);
		 $('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#get_material_'+value+'')[0].sumo.reload(); 
		}
		 }
		  });
		 }
   });
   <!-- Deleting row-->
  function deleteRow(r,row) { 
	 
        if(row==0){
           Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
        }
		else{
   var i = r.parentNode.parentNode.rowIndex;
     document.getElementById("myTable").deleteRow(i);
		}
}

  function deleteRow1(r,row) { 
	 
        if(row==0){
           Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
        }
		else{
        var i = r.parentNode.parentNode.rowIndex;
       document.getElementById("myTable1").deleteRow(i);
		}
}
</script>       	