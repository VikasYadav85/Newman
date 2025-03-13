@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
        <div>  
		 
		 View Promotion 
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
 
		<div class="page-title-heading"><h4 style="text-decoration: underline;"> Promotion  Details</h4></div>		
		
         <div class="form-row">
	      <div class="col-md-4">
	       <div class="position-relative form-group">
		   <label for="promotion_code" class="ml-2 font-weight-bold">Promotion Code</label> 
		   <input maxlength="25" name="promotion_code" id="promotion_code" placeholder="" type="text" value="{{$last_code}}"  class="form-control"  readonly>
	      </div>
         </div>
			
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label for="promotion_name" class="ml-2 font-weight-bold">Promotion Name</label>
		  <input maxlength="20" name="promotion_name" id="promotion_name" placeholder="" type="text" value="{{$get_data->promotion_name}}" class="form-control"  readonly>
	     </div>
	    </div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Status</label>
	  		<input maxlength="18" name="status" id="status" placeholder="" type="text" value="{{$get_data->status == 'active' ? 'Active' : 'InActive'}} " class="form-control"   readonly>

		  </div>
	    </div>
		
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label for="discount_percentage" class="ml-2 font-weight-bold">From Date</label>
		  <input maxlength="25" name="from_date" id="from_date" placeholder=" "  type="text" value="{{  $get_data->from_date}}" class="form-control" autocomplete="off" readonly >
	     </div>
	    </div>
		
		<div class="col-md-4">
	      <div class="position-relative form-group">
           <label for="discount_amount" class="ml-2 font-weight-bold">To Date</label>
		   <input maxlength="18" name="to_date" id="to_date" placeholder="" type="text" value="{{  $get_data->to_date}}" class="form-control" autocomplete="off" readonly>
	    </div>
	  </div>
	   </div><!--form-row-->
		<hr>
		
		<div class="page-title-heading"><h4 style="text-decoration: underline;"> Promotion Based On</h4></div>
        			
	    <div class="form-row">
	     	<div class="col-md-4">
			 	<div class="position-relative form-group">
			  	<label for="promotion_on" class="ml-2 font-weight-bold">Promotion On</label>
			  	<input maxlength="18" name="promotion_on" id="promotion_on" placeholder="" type="hidden" value="{{ $get_data->promotion_on}}" >

			  	@if($get_data->promotion_on == '1')
				<input maxlength="18" name="to_date" id="to_date" placeholder="" type="text" value="Distributor" 		class="form-control"autocomplete="off"readonly>

				@elseif($get_data->promotion_on == '2')

				<input maxlength="18" name="to_date" id="to_date" placeholder="" type="text" value="Route" class="form-control" autocomplete="off" readonly>

				@elseif($get_data->promotion_on == '3')

				<input maxlength="18" name="to_date" id="to_date" placeholder="" type="text" value="Outlet" class="form-control" autocomplete="off" readonly>

				@elseif($get_data->promotion_on == '4')

				<input maxlength="18" name="to_date" id="to_date" placeholder="" type="text" value="Key Account" class="form-control" autocomplete="off" readonly>

				@endif

			</div>
        </div> 
		
		<div class="col-md-4" style="display:none" id="customer">
	    <div class="position-relative form-group">
	      <label for="customer_segment" class="ml-2 font-weight-bold">Customer Segment</label>

		<input maxlength="11" data-target="#productsegment" data-toggle="modal" name="product_customer_segment[]" id="customer_segment" placeholder="" type="text" value="Click For Customer Segment" class="form-control" autocomplete="off" readonly>  

        </div>
       	</div>

		
		<!-- Customer Segment modal -->
		<div class="modal fade mt-5"  id="productsegment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
         	<div class="main-card mb-3 card">
          	<div class="card-body">
           	<table style="width: 100%;"  class="table table-hover table-striped table-bordered">
	        <thead>
	         	<tr> 
		      	<th class="text-left">Customer Segment</th> 
	         	</tr>
	        </thead>  
            <tbody>  

			@php $cust_segment= explode(",",$get_data->customer_segment); @endphp

	        @foreach($customer_category as $cust_cat)
			@if(in_array($cust_cat->id, $cust_segment))
	           	<tr>  
				 	<td class="font-weight-bold  text-dark text-left"> 
						 {{$cust_cat->customer_category_code}} {{$cust_cat->customer_category_name}}
			     	</td>
	           	</tr>
				   @endif
	        @endforeach
            
			</tbody>	      
           	</table>
          	</div>    <!--card-body-->
         	</div>  
       	</div>      <!--modal-dialog mt-5-->
      	</div >      <!--modal fade mt-5--> 




	   
	   	<div class="col-md-4" style="display:none" id="region">
	    <div class="position-relative form-group">
	      <label for="region" class="ml-2 font-weight-bold">Region</label>

			<input maxlength="11" data-target="#productregion" data-toggle="modal" name="product_region[]" id="region1" placeholder="" type="text" value="Click For Region" class="form-control" autocomplete="off" readonly>  



        </div>
       	</div>


		<!-- Region modal -->
		<div class="modal fade mt-5"  id="productregion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
         	<div class="main-card mb-3 card">
          	<div class="card-body">
           	<table style="width: 100%;"  class="table table-hover table-striped table-bordered">
	        <thead>
	         <tr> 
		      <th class="text-left">Region</th> 
	         </tr>
	        </thead>  
             <tbody>  

			@php $cat_reg= explode(",",$get_data->region); @endphp

			@foreach($region as $reg)
			@if(in_array($reg->id, $cat_reg))
	           <tr>  
				 <td class="font-weight-bold  text-dark text-left"> 
				 {{$reg->region_code}}
				- {{$reg->region_name}} 
			     </td>
	           </tr>
			@endif
	        @endforeach
            </tbody>	      
           	</table>
          	</div>    <!--card-body-->
         	</div>  
       	</div>      <!--modal-dialog mt-5-->
      	</div >      <!--modal fade mt-5--> 



	   
	   
	  </div> <!--form-row-->

      <hr>
	    <div class="form-row">
		   <div class="col-md-4">
			<div class="position-relative form-group">
			  	<label for="promotion_on" class="ml-2 font-weight-bold">Filter Promotion Material</label>
				  
			  	@if($get_data->filter_promotion_material == '1')

		   		<input maxlength="18" name="to_date" id="to_date" placeholder="" type="text" value="All Material" class="form-control" autocomplete="off" readonly>

				@elseif($get_data->filter_promotion_material == '2')

				<input maxlength="18" name="to_date" id="to_date" placeholder="" type="text" value="Promotional Material" class="form-control" autocomplete="off" readonly>

				@endif
			 
			</div>
        	</div> 
		
		</div>
		
	<div class="form-row" >
	 <hr>
	  <hr> 
       <div class="col-md-12">
	    <div class="page-title-heading"><h4 style="text-decoration: underline;">Manage Promotion</h4></div>
	   </div>


<div class="panel panel-footer" style=" overflow-x: auto; width: 100%;" >
<table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="min-width:100px; text-align: center;">Material Code</th>
			<th style="min-width:330px;  text-align: center;">Material Name</th>

			<th style="min-width:110px; text-align: center;">Uom</th>
			<th style="min-width:170px; text-align: center;">Lower Range</th>
			<th style="min-width:170px; text-align: center;">Upper Range</th>
			<th style="min-width:170px; text-align: center;">Free Qty</th>
			<th style="min-width:110px; text-align: center;">Free Unit</th>
			<th style="width:210px; text-align: center;">Applied on</th>
			<th style="width:330px; text-align: center;">Applied  Item</th>

          </tr>
		 </thead>
		 
		@if(request()->route('id'))	
			@php $i=0; @endphp
		 <tbody id="dynmic_row">
		 @if($get_material_details)
		
		 @foreach($get_material_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td style="width: 15%;" id="mitem_{{$key}}" > 
			
			<label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> {{$details->material_code}} </label>
			
			</td>

			<td style="width: 15%;" id="mitem_{{$key}}" > 
			
			<label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" ">{{$details->material_name}} </label>
			
			</td>

			<td id="uitem_{{$key}}" >
			<label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> {{$details->unit_notation}} </label>
			</td>
			
			<td id="lowerrange_{{$key}}">
			<label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> {{$details->lower_unit}} </label>

			</td>
			 <td id="upperrange_{{$key}}">
			<label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> {{$details->upper_unit}} </label>

			</td> 
			
			<td id="free_qty_{{$key}}">
			<label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> {{$details->free_qty}} </label>

			</td>
			
			<td id="freeuitem_{{$key}}" >
			<label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> {{$details->f_unit_notation}} </label>
			</td>
			
			<td style="min-width:210px;" id="applieditem_{{$key}}" >  
			@if($details->applied_on==1)
			<label maxlength="110" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> Material Category </label>

			@elseif($details->applied_on==2)

			<label maxlength="110" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> Material Brand </label>

			@elseif($details->applied_on==3)

			<label maxlength="110" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> Material </label>

			@endif	
 
			</td>
			
			<td id="app_item_{{$key}}" style="min-width:210px;" >

			@if($details->applied_on==1)
			
			<label maxlength="110" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> {{$details->category_name}} </label>

			@elseif($details->applied_on==2)

			<label maxlength="110" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> {{$details->brand_name}} </label>

			@elseif($details->applied_on==3)

			<label maxlength="110" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value=" "> {{$details->f_material_name}} - {{$details->f_material_code}} </label>


			@endif	

			</td>
			
		   </tr>
		     @php $i=$key; @endphp
		   	@endforeach
		   <input autocomplete="off"  value="{{$i}}"  id="new_index" type="hidden" name="new_index" class="form-control quantity" >
		  @endif 
	     </tbody> 
		 
		  
		 @endif 
        </table>
</div



</div><!-- form row-->

<!--Category Ends-->
	
	
		 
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
		 

$('#applied_on_item_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 	
$('#customer_segment').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	

$('#region1').SumoSelect({selectAll:true,search: true,triggerChangeCombined :true});		
$('#discount_on').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});				
 $('#promotion_on').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	 
$('#brand_distribution').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		
$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		
$('#cat_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		
$('#brand_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		
$('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('.get_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('.get_brand').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#product_distribution').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	
	@if(request()->route('id'))
	var promotion_on = jq('#promotion_on').val();
  
	
		 
		if(promotion_on== 2)
		{
		   jq('#customer').show();
		   jq('#region').show();
		}
     
	
	@endif


	

		
 }); 


       @if(request()->route('id'))
		          var new_index = jq('#new_index').val();
			      var i=parseInt(new_index);
				
            jq('.addRow').on('click',function(){
				   i++;
				  addRow(i);
            });	
          $('#get_material_0').change(function(){
		     var material_id1 = jq('#get_material_0').val();
             var row=0;
		    /* reset_value1(row); */
		     get_material_details(material_id1,row);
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
		'<td  id="mitem_'+value+'"><select type="text" id="get_material_'+value+'" name="get_material[]" class="form-control get_material" required></td>'+

		'<td id="uitem_'+value+'" ><select  id="uom_'+value+'" name="uom[]" class="form-control" required>  <option value=""></option> </select></td>'+

		'<td id="lowerrange_cat'+value+'"><input autocomplete="off" type="text" maxlength="11" value="" id="lower_range_cat'+value+'" name="lower_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required></td>'+

		'<td id="upperrange_cat'+value+'"><input autocomplete="off" type="text" maxlength="11" value="" id="upper_range_cat'+value+'" name="upper_range[]" class="form-control quantity" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required></td>'+
		
        '<td id="free_qty_'+value+'"><input autocomplete="off" maxlength="11" value=""  id="free_qty_'+value+'" type="text" name="free_qty[]" class="form-control free_qty" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required></td>'+
		
		'<td id="freeuitem_'+value+'" ><select  id="freeuom_'+value+'" name="freeuom[]" class="form-control" required><option value=""></option> </select> </td>'+
		
		'<td id="applieditem_'+value+'" ><select  id="applied_on_'+value+'" name="applied_on[]" class="form-control" required><option value=""></option> <option value="1">Material Category </option><option value="2">Material Brand </option>  <option value="3">Material</option> </select> </td>'+
		
		'<td id="app_item_'+value+'"  ><select type="text" id="applied_on_item_'+value+'" name="get_item[]" class="form-control get_item" required></select></td>'+
		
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