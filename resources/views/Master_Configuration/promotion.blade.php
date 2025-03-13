@include('theme_layout/header')
@include('theme_layout/nav')

<style>
    .text-center {
     text-align: center;
     }
	 
    
	 
	 
	 .scroll_dive{
     max-width: 900px;
     overflow-x: auto !important;
     }
	 
    </style>
	
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
        <div>  
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
		  Promotion 
		</div>
    </div> <!--page-title-heading-->
	
        <div class="page-title-actions">
	     <div class="d-inline-block dropdown">
		  <a href="{{route('master_promotion_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	     </div>
	    </div> 
       </div>  <!--page-title-wrapper-->
     </div><!--app-page-title-->

    <div class="tab-content">
      <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
       <div class="main-card mb-3 card">
       <div class="card-body">
       <form id="" class="" onsubmit="return checkForm(this);"  action="{{ route('master_promotion_store') }}" method="post"> 
	    {{ csrf_field() }} 
		<div class="page-title-heading"><h4 style="text-decoration: underline;"> Promotion  Details</h4></div>		
		
         <div class="form-row">
	      <div class="col-md-4">
	       <div class="position-relative form-group">
		   <label for="promotion_code" class="ml-2 font-weight-bold">Promotion Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="25" name="promotion_code" id="promotion_code" placeholder="" type="text" value="{{$last_code}}" readonly="readonly" class="form-control" autocomplete="off" required>
	        <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
	      </div>
         </div>
			
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label for="promotion_name" class="ml-2 font-weight-bold">Promotion Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="20" name="promotion_name" id="promotion_name" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->promotion_name : '' }}" class="form-control" autocomplete="off" required>
	     </div>
	    </div>
		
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
		
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label for="discount_percentage" class="ml-2 font-weight-bold">From Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="25" name="from_date" id="from_date" placeholder=" " type="date" value="{{ request()->route('id') ? $get_data->from_date : '' }}" class="form-control" autocomplete="off" required >
	     </div>
	    </div>
		
		<div class="col-md-4">
	      <div class="position-relative form-group">
           <label for="discount_amount" class="ml-2 font-weight-bold">To Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="18" name="to_date" id="to_date" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->to_date : '' }}" class="form-control" autocomplete="off" required>
	    </div>
	  </div>
	   </div><!--form-row-->
		<hr>
		
		<div class="page-title-heading"><h4 style="text-decoration: underline;"> Promotion Based On</h4></div>
        			
	    <div class="form-row">
	     <div class="col-md-4">
			 <div class="position-relative form-group">
			  <label for="promotion_on" class="ml-2 font-weight-bold">Promotion On</label>
				  <select class="mb-2 form-control" name="promotion_on" id="promotion_on" {{ request()->route('id') ? '': 'required' }} >  
					@if(request()->route('id')) 
					 <option> </option>
					 <option {{ $get_data->promotion_on == '1' ? 'selected' : '' }} value ="1">Distributor</option>
					 <option {{ $get_data->promotion_on == '2' ? 'selected' : '' }} value="2">Route</option> 
					 <option {{ $get_data->promotion_on == '3' ? 'selected' : '' }} value="3">Outlet</option> 
					 <option {{ $get_data->promotion_on == '4' ? 'selected' : '' }} value="4">Key Account</option> 
					 @else 
					 <option> </option>
					 <option value ="1">  Distributor </option>
					 <option value ="2">  Route</option>
					 <option value ="3">  Outlet</option>
					 <option value ="4">  Key Account</option>
					 @endif 
			    </select> 
			</div>
        </div> 
		
		<div class="col-md-4" style="display:none" id="customer">
	     <div class="position-relative form-group">
	      <label for="customer_segment" class="ml-2 font-weight-bold">Customer Segment</label>
		  <select class="mb-2 form-control" name="customer_segment[]" id="customer_segment"  multiple> 
		
		  @if(request()->route('id'))
			  @php $cust_segment= explode(",",$get_data->customer_segment); @endphp
		  
		    @foreach($customer_category as $cust_cat)
		   <option @if(in_array($cust_cat->id, $cust_segment)) @php echo "selected"; @endphp @endif  value ="{{$cust_cat->id}}">{{$cust_cat->customer_category_code}} {{$cust_cat->customer_category_name}}</option>
				@endforeach					
			   @else 
	       @foreach($customer_category as $cust_cat)
	        
	        <option value ="{{$cust_cat->id}}"> {{$cust_cat->customer_category_code}}
			- {{$cust_cat->customer_category_name}}</option>
	        @endforeach
	      	@endif
	     </select> 
        </div>
       </div>
	   
	   <div class="col-md-4" style="display:none" id="region">
	     <div class="position-relative form-group">
	      <label for="region" class="ml-2 font-weight-bold">Region</label>
		  <select class="mb-2 form-control" name="region[]" id="region1" multiple> 
		
		  @if(request()->route('id'))
			  @php $cat_reg= explode(",",$get_data->region); @endphp
			  @foreach($region as $reg)
		   <option @if(in_array($reg->id, $cat_reg)) @php echo "selected"; @endphp @endif  value ="{{$reg->id}}">{{$reg->region_code}} {{$reg->region_name}}</option>
				@endforeach					
			   @else 
	       @foreach($region as $reg)
	        
	        <option value ="{{$reg->id}}"> {{$reg->region_code}}
			- {{$reg->region_name}}</option>
	        @endforeach
	      	@endif
	     </select> 
        </div>
       </div>
	   
	   
	  </div> <!--form-row-->

      <hr>
	    <div class="form-row">
		   <div class="col-md-4">
			 <div class="position-relative form-group">
			  <label for="promotion_on" class="ml-2 font-weight-bold">Filter Promotion Material</label>
				  <select class="mb-2 form-control" name="filter_promotion_material" id="filter_promotion_material" {{ request()->route('id') ? '': 'required' }} >  
					@if(request()->route('id')) 
					 <option> </option>
					 <option {{ $get_data->filter_promotion_material == 1 ? 'selected' : '' }} value ="1">All Material</option>
					 <option {{ $get_data->filter_promotion_material == 2 ? 'selected' : '' }} value="2">Promotional Material</option> 
					 
					 @else 
					 <option> </option>
					 <option value ="1"> All Material</option>
					 <option value ="2"> Promotional Material</option>
					
					 @endif 
			    </select> 
			</div> 
        </div> 
		
		</div>
	
	<div class="form-row ">
	 <hr>
	  <hr> 
       <div class="col-md-12">
	    <div class="page-title-heading"><h4 style="text-decoration: underline;">Manage Promotion</h4></div>
	   </div>
		
		
		 <div class="panel panel-footer" style=" overflow-x: auto; width: 100%;" >
		<table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="min-width:330px; text-align: center;">Material</th>
			<th style="min-width:110px;  text-align: center;">Uom</th>
			<th style="min-width:170px; text-align: center;">Lower Range</th>
			<th style="min-width:170px; text-align: center;">Upper Range</th>
			<th style="min-width:170px; text-align: center;">Free Qty</th>
			<th style="min-width:110px; text-align: center;">Free Unit</th>
			<th style="min-width:210px; text-align: center;">Applied on</th>   
			<th style="min-width:300px; text-align: center;">Applied  Item</th>  
			<th style="width:4%; text-align: center;">Action</th>
          </tr>
		 </thead>
		 
		@if(request()->route('id'))	
			@php $i=0; @endphp
		 <tbody id="dynmic_row">
		 @if($get_details)
		 @foreach($get_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td  id="mitem_{{$key}}" style="width:20%;" > 
			 <select  placeholder="{{$key}}" type="text" id="get_material_{{$key}}" name="get_material[]" class="form-control get_material"  >
			 <option value=""></option>
			@foreach($material as $material_name)
			 <option {{$details->material_id==$material_name->id ? 'selected':''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			 @endforeach
			 </select> 
			</td>
			 <?php 
	           $material_master2 = DB::select('SELECT t2.id, t2.unit_notation  FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
		     ?>
			<td id="uitem_{{$key}}" style="width:11%;">
			 <select  id="uom_{{$key}}" name="uom[]" class="form-control"> 
			 @foreach($material_master2 as $uom_name)
			<option {{$details->uom_id==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">
			  {{$uom_name->unit_notation}}
			</option> 
			@endforeach
			 </select> 
			</td>
			
			<td id="lowerrange_{{$key}}" style="width:8%;">
			 <input autocomplete="off" maxlength="11" value="{{$details->lower_unit}}"  id="lower_range_{{$key}}" type="text" name="lower_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
			<td id="upperrange_{{$key}}">
			 <input autocomplete="off"  maxlength="11" value="{{$details->upper_unit}}"  id="upper_range_{{$key}}" type="text" name="upper_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"  >
			</td> 
			
			<td id="free_qty_{{$key}}" style="width:8%;">
			   <input autocomplete="off" maxlength="11" value="{{$details->free_qty}}"  id="free_qty_{{$key}}" type="text" name="free_qty[]" class="form-control free_qty" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required >
			</td>
			<?php 
	           $material_master2 = DB::select('SELECT t2.id, t2.unit_notation  FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
		     ?>
			<td id="freeuitem_{{$key}}" style="width:11%;">
			 <select  id="freeuom_{{$key}}" name="freeuom[]" class="form-control" required> 
			 @foreach($material_master2 as $uom_name)
			<option {{$details->free_uom_id==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">
			  {{$uom_name->unit_notation}}
			</option> 
			@endforeach
			 
			 </select> 
			</td>
			
			<td id="applieditem_{{$key}}" style="width:12%;">
			 <select  placeholder="{{$key}}" id="applied_on_{{$key}}" name="applied_on[]" class="form-control applied_item" required> 
				 <option value=""></option> 
				 <option {{$details->applied_on==1 ? 'selected':''}} value="1">Material Category </option> 
				 <option {{$details->applied_on==2 ? 'selected':''}} value="2">Material Brand </option> 
				 <option {{$details->applied_on==3 ? 'selected':''}} value="3">Material</option> 
			 
			 </select> 
			</td>
			
			<td id="app_item_{{$key}}"  style="width:20%;">
			  <select type="text" id="applied_on_item_{{$key}}" name="get_item[]" class="form-control get_item " required >
			     @if($details->applied_on==1)
					 @foreach($category as $category_name)
			            <option {{$details->free_category_id==$category_name->id ? 'selected':''}} value ="{{$category_name->id}}">{{$category_name->category_name}}</option>
			         @endforeach
				 @elseif($details->applied_on==2)
					 @foreach($brand as $brand_name)
			           <option {{$details->free_brand_id==$brand_name->id ? 'selected':''}} value ="{{$brand_name->id}}">{{$brand_name->brand_name}}</option>
			         @endforeach
				 @elseif($details->applied_on==3)
					 @foreach($material as $material_name)
			            <option {{$details->free_material_id==$material_name->id ? 'selected':''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			        @endforeach
				 @endif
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
			<td  id="mitem_1" style="width:20%;"> 
			 <select placeholder="0" id="get_material_0" name="get_material[]" class="form-control get_material" required >
			 <option value=""></option>
			@foreach($material as $material_name)
			 <option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			 @endforeach
			 </select> 
			</td>
			<td id="uitem_0" style="width:11%;">
			 <select  id="uom_0" name="uom[]" class="form-control"> 
			 <option value=""></option> </select> 
			</td>
			
			<td id="lowerrange_0" style="width:8%;">
			 <input autocomplete="off"  maxlength="11" value=""  id="lower_range_0" type="text" name="lower_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required >
			 </td>
			<td id="upperrange_0" style="width:8%;">
			 <input autocomplete="off" maxlength="11" value=""  id="upper_range_0" type="text" name="upper_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>
			</td>
			
			<td id="free_qty_0" style="width:8%;">
			 <input autocomplete="off" maxlength="11" value=""  id="free_qty_0" type="text" name="free_qty[]" class="form-control free_qty" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required >
			</td>

            <td id="freeuitem_0" style="width:11%;" >
			 <select  id="freeuom_0" name="freeuom[]" class="form-control" required> 
			 <option value=""></option> </select> 
			</td> 

            <td id="applieditem_0" style="width:12%;">
			 <select  placeholder="0" id="applied_on_0" name="applied_on[]" class="form-control applied_item" required> 
				 <option value=""></option> 
				 <option value="1">Material Category </option> 
				 <option value="2">Material Brand </option> 
				 <option value="3">Material</option> 
			 
			 </select>  
			</td>

             <td id="app_item_0" style="width:20%;" >
			  <select type="text" id="applied_on_item_0" name="get_item[]" class="form-control get_item" required >
			     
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

</div>
</div>
<!-- form row-->

<!--Category Ends-->

  <div class="text-center full-width-box">
	   @if(request()->route('id'))
		<button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg">Update</button>
		 @else 
		 <button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg submit">Save</button>
		 @endif
		
		 </div>
		 </form>
	
		 
	    </div> <!--card-body-->
	   </div> <!--main-card mb-3 card-->
       </div> <!--tab-pane tabs-animation fade show active-->
      </div> <!--tab-content-->
     </div><!--app-main__inner-->
     @include('theme_layout/footer')
    </div><!--app-main__outer--> 
	
<script>
     var jq = $.noConflict();
	  function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
      jq(document).ready(function(){
		 


	
$('#customer_segment').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	

$('#region1').SumoSelect({selectAll:true,search: true,triggerChangeCombined :true});		
$('#discount_on').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});				
 $('#promotion_on').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	 
$('#brand_distribution').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		
$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		
$('#cat_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		
$('#brand_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		
$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		

$('.get_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('.get_brand').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('.get_item').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

$('#product_distribution').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

@if(request()->route('id'))
	var promotion_on = jq('#promotion_on').val();
  
	
		 
		if(promotion_on== 2)
		{
		   jq('#customer').show();
		   jq('#region').show();
		}
     
	
@endif

      $("#promotion_on").change(function(){
		var promotion_on = jq('#promotion_on').val();
		
		     if(promotion_on==2)
			 {
				  
				 jq('#customer').show();
				 jq('#region').show();
				 
				 jq('#customer_segment').attr("required","required");
		         jq('#region1').attr("required","required");
			 }
			 else
			 {
				 jq('#customer').hide();
				 jq('#region').hide();
				 
				 jq('#customer_segment').removeAttr('required'); 
		         jq('#region1').removeAttr('required');
			 }
	});	
	

		
 }); 


       @if(request()->route('id'))
		          var new_index = jq('#new_index').val();
			      var i=parseInt(new_index);
				
            jq('.addRow').on('click',function(){
				   i++;
				  addRow(i);
            });
			
          $('.get_material').change(function(){
				var row= jq(this).attr('placeholder');
				
				var material_id1 = jq('#get_material_'+row+'').val();
				 get_material_details(material_id1,row);
	        
			});		   
		   
		   $('.applied_item').change(function(){
			   var row= jq(this).attr('placeholder');
			   var applied_on = jq('#applied_on_'+row+'').val();
				
				get_applied_on(applied_on,row);
	        
			});			
		
		@else
		  var i=0;
		    jq('.addRow').on('click',function(){
				 i++;
				 addRow(i);
			});
			
           $('#get_material_0').change(function(){
		     var material_id1 = jq('#get_material_0').val();
             var row=0;
		     get_material_details(material_id1,row);
           }); 
		   
           
			
		  $('#applied_on_0').change(function(){
		     var applied_on = jq('#applied_on_0').val();
             var row=0;
		     get_applied_on(applied_on,row);
           });
        @endif	
		
		
 function addRow(value){
	   
	 
		var tr='<tr id="row_'+value+'">'+
		'<td  id="mitem_'+value+'" style="width:20%;"><select placeholder="'+value+'" type="text" id="get_material_'+value+'" name="get_material[]" class="form-control get_material" required></td>'+

		'<td id="uitem_'+value+'" style="width:11%;"><select  id="uom_'+value+'" name="uom[]" class="form-control" required>  <option value=""></option> </select></td>'+

		'<td id="lowerrange_cat'+value+'" style="width:8%;"><input autocomplete="off" type="text" maxlength="11" value="" id="lower_range_cat'+value+'" name="lower_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required></td>'+

		'<td id="upperrange_cat'+value+'" style="width:8%;"><input autocomplete="off" type="text" maxlength="11" value="" id="upper_range_cat'+value+'" name="upper_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required></td>'+
		
        '<td id="free_qty_'+value+'" style="width:8%;"><input autocomplete="off" maxlength="11" value=""  id="free_qty_'+value+'" type="text" name="free_qty[]" class="form-control free_qty" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required></td>'+
		
		'<td id="freeuitem_'+value+'" style="width:11%;"><select  id="freeuom_'+value+'" name="freeuom[]" class="form-control" required><option value=""></option> </select> </td>'+
		
		'<td id="applieditem_'+value+'" style="width:12%;"><select placeholder="'+value+'" id="applied_on_'+value+'" name="applied_on[]" class="form-control applied_item" required><option value=""></option> <option value="1">Material Category </option><option value="2">Material Brand </option>  <option value="3">Material</option> </select> </td>'+
		
		'<td id="app_item_'+value+'"  style="width:20%;"><select type="text" id="applied_on_item_'+value+'" name="get_item[]" class="form-control get_item" required></select></td>'+
		
       ' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);
		
		
		 get_material(value);
		 
		       $('#get_material_'+value+'').change(function(){
			 
			    var material_id = jq('#get_material_'+value+'').val();
				get_material_details(material_id,value);
              });
			  
			  $('#applied_on_'+value+'').change(function(){
		         var applied_on = jq('#applied_on_'+value+'').val();
                 var row=0;
		         get_applied_on(applied_on,value);
               }); 
		
		
		};

<!--get_material_name-->

		
		 
		function get_material_details(material_id1,row)
		{
			
			jq.ajax({
			url: "{{ URL('get_promotional_material_detailsUom1/') }}"+"/" +material_id1+'/'+row,
			type:"GET",
			success:function(respons)
			{
			  jq('#uom_'+row+'').html(respons);
			  jq('#freeuom_'+row+'').html(respons);
			}
		  });
		}
		
		function get_applied_on(applied_on,value)
		{
			
			jq.ajax({
			url: "{{ URL('get_promotional_applied_on/') }}"+"/" +applied_on,
			type:"GET",
			success:function(respons)
			{
			  jq('#applied_on_item_'+value+'').html(respons);
			  $('#applied_on_item_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			  $('#applied_on_item_'+value+'')[0].sumo.reload(); 
			  
			}
		  });
		}
		 
	   
		 
		 function get_material(value){
			
			jq.ajax({
			url: "{{ URL('get_promotional_material1/') }}",
			type:"GET",

			success:function(respons){
			
			    jq('#get_material_'+value+'').html(respons);
				 $('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				 $('#get_material_'+value+'')[0].sumo.reload(); 
			
			    }
			  });
		 }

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
		calculate();
		}

 
</script>