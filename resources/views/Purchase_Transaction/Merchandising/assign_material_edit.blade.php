@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
     <div>  
	        {{ request()->route('id') ? 'Edit ' : 'Add '}} Assign Product 
     </div>
    </div> <!-- end page title heading -->
       <div class="page-title-actions">
     <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20">
	  </i> Back</a>
     </div>
    </div> <!-- end page title action -->  
   </div> <!-- end page title wrapper -->
  </div>  <!-- end page app title --> 

 <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <h5 class="card-title"></h5>
		<form id="material_form" class="" action="{{ route('assign_material_store')}}" method="post">
		 {{ csrf_field() }} 
		  <div class="form-group row">
		  <input name="updated_id" id="updated_id" value="{{ request()->route('id') ? $get_data->id : '' }}" type="hidden" >	
		  @if(count($customer)>1)
           <div class="col-md-4">
		    <div class="position-relative form-group">
			 <label class="font-weight-bold ml-2" for="customer" class="">Customer
             </label>
			
			<select  class="mb-6 form-control" name="customer" id="customer" required >
		    @foreach($customer as $customername)
            <option {{$get_data->customer_name == $customername->id ? 'selected' : '' }} value ="{{$customername->id}}">{{$customername->customer_code}} - {{$customername->customer_name}}</option>
            @endforeach
			 	</select>
		   </div>    <!--position-relative form-group-->
	      </div>
		  @else  
          <input  maxlength="120" readonly name="customer" id="customer"  type="hidden" class="form-control" value="{{isset($customer[0]->id) ? $customer[0]->id : ''}}" autocomplete="off" required>
	       @endif

	     <div class="col-md-4">
	      <div class="position-relative form-group">
		   <label for="shelf_display_name" class="ml-2 font-weight-bold">
		    Shelf Display
		   </label>                                                 
			<input name="customer_id" id="customer_id" value="{{ request()->route('id') ? $get_data->customer_name : '' }}" type="hidden" >	 			
			  <input name="shelf_display_id" id="shelf_display_id" value="{{ request()->route('id') ? $get_data->shelf_display : '' }}" type="hidden" > 
			  <select class="mb-2 form-control" name="shelf_display[]" id="shelf_display_add"  multiple>
			  </select>
			 </div>
			</div>
			<div class="col-md-4">
			 <div class="position-relative form-group">		
			  <label  class="font-weight-bold" for="category_type" class="">Brand</label>
			  <input type="hidden" name="brand" id="brand" value="0">  
			   <select  class="mb-6 form-control" name="brand_id" id="brand_id" required >
			   
				@if($get_data->brand_code == '')
					<option value="0" selected>All</option>
					@foreach($brands as $brand)
						<option  value ="{{$brand->id}}">{{$brand->brand_code}} - {{$brand->brand_name}}</option>
					@endforeach
				@else
					<option value="0" selected>All</option>
					@foreach($brands as $brand)
					<option {{$get_data->brand_code == $brand->brand_code ? 'selected' : '' }} value ="{{$brand->id}}">{{$brand->brand_code}} - {{$brand->brand_name}}</option>
					@endforeach
              	@endif		
				</select>
			   </div>
		     </div> 
	       </div>   <!--form-group row-->
		<!--  add row -->
		
		<section>
          @php
		  $k='';
		  @endphp	
			 
	  <div id="return_table"  class="panel panel-footer" >
       <table class="table table-bordered" id="myTable1">
		<thead>
         <tr>
		  <th style="width:50%; text-align: center;">Material </th>
			<th style="width:30%; text-align: center;">UOM</th>
			<th style="width:30%; text-align: center;">Qty</th>	
			<th style="width:; text-align: center;">Action</th>
		 </tr>
	    </thead>
		
		<tbody id="dynmic_row">
			
				@foreach($get_data_details as $key=> $details)
				
					<tr id="row_{{$key}}">
						<td style="width: 50%;" id="mitem_0" >
							<select placeholder="{{$key}}" type="text" id="get_material_{{$key}}" name="material_name[]" class="form-control mat material_sumo">
							<option value=""></option>
							@foreach($material as $material_name)
							<option {{$details->material_code==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
							</option>
							@endforeach
							</select>
						</td>
											
						<?php 
							$material_master2 = DB::select('SELECT t2.id, t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_code.'');
						?>
											
						<td id="uitem_{{$key}}" style="width: 20%;">
							<select  placeholder="{{$key}}" id="uom_{{$key}}" name="uom[]" class="form-control oums">
											
							@foreach($material_master2 as $uom_name)
							<option {{$details->uom==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">
							{{$uom_name->unit_notation}}
							</option> 
							@endforeach
							</select>
						</td>

						<td id="qty_{{$key}}" style="width: 20%;">
							<input maxlength="10" name="qty[]" id="qty" type="text" value="{{$details->qty}}" class="form-control" autocomplete="off" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
						</td>

						<td id="delete_{{$key}}">
							<button id="delete_{{$key}}" type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this,{{$key}})">
							<i class="fa fa-trash" aria-hidden="true"></i>
							</button>
						</td>
					</tr>
									
					@php
					$k=$key;
					@endphp
				
				@endforeach
			
		
		    <input value="{{$k}}" id="inc1" type="hidden" name="" class="form-control" autocomplete="off">
		
		</tbody>
		
	   </table>
				 
		<td>
		 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
		 <i class="fa fa-plus  text-white " aria-hidden="true" ></i> 
		  ADD
		 </button>
		</td>
      </div> <!--panel panel-footer-->
	        <!-- hidden fielde-->
      </section>       	
	<!--  End add row -->
	
		<div class="full-width-box text-center">
		@if(request()->route('id'))
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
		@endif 
		<a href="{{route('assign_material_list')}}" class="mt-3 btn btn-danger ml-2  btn-lg">Cancel</a> 

		</div>      <!--row-->


      </form>
     </div>     <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>    <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>     <!--app-main__inner-->
  @include('theme_layout/footer')
 <script>
      function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
		}
		var jq = $.noConflict();
		var i=jq('#inc1').val();

		jq(document).ready(function(){
			jq("#back").click(function(){
				window.history.back();
			}) 
		<!--Trading Center-->


		$('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('.material_sumo').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		@if(count($customer)<=1)
		   var customer = jq('#customer').val();
		   var shelf_display ='0';
           get_shelf_display1(customer, shelf_display);
		  @endif

		var customer = '';
       $("#customer").change(function(){
         var customer = jq('#customer').val();
		 var shelf_display ='0';
         get_shelf_display1(customer, shelf_display);
 
     });
	 $('#shelf_display_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

       

if(customer =='') {
         
        var customer_id =  jq('#customer_id').val();
         var shelf_display_id =  jq('#shelf_display_id').val();
         
         if(!customer_id=='')
         {
             get_shelf_display1(customer_id, shelf_display_id);
         } 
     } 


  function get_shelf_display1(customer_id, shelf_display){
         //alert(city);
         jq.ajax({
              url: "{{ URL('merchandising/get_shelf_display1/') }}" +"/" + customer_id +'/'+shelf_display,
              type:"GET",  
              
          success:function(respons)
          {
            if(respons)
            {
                jq('#shelf_display_add').html(respons);  
				$('#shelf_display_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#shelf_display_add')[0].sumo.reload();  
            }
         
          }
       });
     }


	});
<!-- reset value-->
<!--total calculation-->
<!--end calculation -->
<!--add row -->
		

		var brand_id = jq('#brand_id').val();
		jq('#brand').val(brand_id);
		
		$('#brand_id').change(function(){
			jq('#dynmic_row').empty();
			i=0;
			var brand_id = jq('#brand_id').val();
			jq('#brand').val(brand_id);
			first_row();
			
		});

		$('.mat').change(function(){
		var inc11= jq(this).attr('placeholder');
		
		var material_id =  jq('#get_material_'+inc11+'').val();
		get_material_details(material_id,inc11);
		});


		jq('.addRow').on('click',function(){
		i++;
		addRow(i);
		});


		function first_row(){
			var tr = '<tr id="row_0">'+
			'<td style="width: 50%;" id="mitem_0"><select type="text" id="get_material_0" name="material_name[]" class="form-control get_material" required="" </td>'+

			'<td id="uitem_0" style="width: 20%;"><select type="text" id="uom_0" name="uom[]" class="form-control"><option value=""></option></select> </td>'+

			'<td id="qty_0" style="width: 20%;"><input type="text" id="qty_0"  name="qty[]" class="form-control" required="" autocomplete="off" maxlength="10" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> </td>'+

			' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,0)"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
			'</tr>';
			jq('#dynmic_row').append(tr);

			var brand_id = '';
			
			brand_id = jq('#brand').val();
			get_material(0,brand_id);

			jq('#get_material_0').click(function(){
				
			var material_id = jq('#get_material_0').val();
			get_material_details(material_id,0);

			});

		}


		function addRow(value){
		
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 50%;" id="mitem_"><select type="text" id="get_material_'+value+'" name="material_name[]" class="form-control get_material" required=""></td>'+

		'<td id="uitem_'+value+'" style="width: 20%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control"><option value=""></option></select> </td>'+
		
		'<td id="qty_'+value+'" style="width: 20%;"><input type="text" id="qty_'+value+'"  name="qty[]" class="form-control" required="" autocomplete="off" maxlength="10" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> </td>'+

		' <td id="delete_'+value+'"><button id="delete_'+value+'" type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);
		var brand_id = '';
		brand_id = jq('#brand_id').val();
		get_material(value,brand_id);

		jq('#get_material_'+value+'').click(function(){
			
		var material_id = jq('#get_material_'+value+'').val();
		get_material_details(material_id,value);

		setTimeout(function(){
		var uom_id = jq('#uom_'+value+'').val();

		reset_value1(value);
		calculate();
		get_material_price(uom_id,material_id,value);
		get_material_alt_packing_size(uom_id,material_id,value);

		}, 1000);
		});
		
<!--get_material_price-->
		function get_material_price(uom_id1,material_id1,row){
			
		jq.ajax({
		url: "{{ URL('get_material_price2') }}"+"/" +uom_id1+'/'+material_id1,
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		//document.getElementById('price_'+row+'').value =respons;
		 // document.getElementById('lprice_'+row+'').innerHTML  = new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);
		}
		}
		});
		}
		jq('#uom_'+value+'').change(function(){
			
		var uom_id = jq('#uom_'+value+'').val();
		var material_id = jq('#get_material_'+value+'').val();

		 reset_value1(value);
		 calculate();
		get_material_price(uom_id,material_id,value);
		get_material_alt_packing_size(uom_id,material_id1,value);

		});
		};
<!--end add row -->
<!--get_material_uom-->
	function get_material_details(material_id1,row){
		
		jq.ajax({
		url: "{{ URL('get_material_detailsUom4/') }}"+"/" +material_id1+'/'+row,
		type:"GET",

		success:function(respons)
		{
		if(respons)
		{
		jq('#uom_'+row+'').html(respons);
		
		}
		 }
		  });
		}

<!--get_material_first_time-->

		function get_material_f(brand_id){
		jq.ajax({
		url: "{{ URL('get_material_f/') }}"+"/" +brand_id,
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		jq('#material_0').html(respons);
		$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#get_material_0')[0].sumo.reload();
		}
		 }
		  });
		}	

<!--get_material_name-->
		function get_material(value,brand_id){
		jq.ajax({
		url: "{{ URL('get_material2/') }}"+"/" +brand_id,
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
		document.getElementById("myTable1").deleteRow(i);
		}
		calculate();
		}

</script>	 
 
       	
		