@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Stock Reconciation
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white">
	  </i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form action="{{ route('salesman_unload') }}" method="get">  
			
	  <div class="form-group row"> 	
	 
	    
	   <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="route" class="">Trip No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
            <select class="mb-2 form-control country1" name="trip_no" id="trip_no" required >  
			<option value=""> </option>
			
			@if(isset($_GET['trip_no']))
				 @foreach($trip_no as $routename)
				   <option {{$_GET['trip_no']==$routename->id ? 'selected':''}} value ="{{$routename->id}}">{{$routename->trip_code}}</option>
				 @endforeach
			 @else
				 @foreach($trip_no as $routename)
				   <option value ="{{$routename->id}}">{{$routename->trip_code}}</option>
				 @endforeach
             @endif				 
			</select>
			 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" class="form-control " autocomplete="off"> 
		 
		 </div>       <!--position-relative form-group-->
		</div>       
							   
		<div class="col-md-4">
		 <div class="position-relative form-group ">
		 
			<label class="font-weight-bold ml-2" for="salesman" class="">Salesman<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
			
		   @if(isset($_GET['trip_no']))
			  <input readonly class="mb-2 form-control" value="{{$get_data->salesman_code}} - {{$get_data->salesman_name}}" type="text" name="" id="salesman_add" placeholder=""  required>
		  
			 			  
			@else
               <input readonly class="mb-2 form-control" type="text" name="" id="salesman_add" placeholder=""  required>  
			  <input class="mb-2 form-control" type="hidden" name="salesman_name1" id="salesman_add1" placeholder=""  required> 
            @endif				
		 </div>      <!--position-relative form-group-->
	    </div> 
        <div class="col-md-4">
		 <div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="salesman" class="">Route No <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			@if(isset($_GET['trip_no']))
	            <input readonly class="mb-2 form-control" value="{{$get_data->route_code}} - {{$get_data->route_name}}" type="text" name="" id="route_id" placeholder=""  required>
			
	             
			@else
				<input readonly class="mb-2 form-control" value="" type="text" name="" id="route_id" placeholder=""  required> 
			
	           <input class="mb-2 form-control" type="hidden" value="" name="route_name1" id="route_id1" placeholder=""  required> 
            @endif				
		 </div>      <!--position-relative form-group-->
	    </div>	
		
	   </div>      <!--form-group row-->
							  
	   <div class="form-group row">
         
		<div class="col-md-4">
		 <div class="position-relative form-group">
		 
		   <label  class="font-weight-bold" for="customer_type" class="">Trip Start Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  @if(isset($_GET['trip_no']))
		     <input readonly type="text" id="load_date" value="{{$get_data->start_time}}" name="" class="form-control" autocomplete="off" required> 
		     
		  @else
             <input readonly type="text" id="load_date" name="" class="form-control" autocomplete="off" required> 
		     <input  type="hidden" id="load_date1" name="load_date1" class="form-control" autocomplete="off" required>
          @endif			  
		 </div>      <!--position-relative form-group-->
	    </div>   
          
		  
		
		 <div class="col-md-8">
		  <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input  maxlength="100" name="comment" id="comment"  type="text" class="form-control" value="" autocomplete="off" >
		</div>     <!--position-relative form-group-->
	    </div>  
		
	   </div>      <!--form-group row-->
	   <div class="form-group row">
	    <div class="full-width-box text-center">
        	 <button  onkeypress="return checkForm(this);"  class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Filter</button>
         </div>
	    </div>
	    </form>
<!--  add row -->
      @if(isset($_GET['trip_no']))
		  
	          
	  
	 <form id="material_form" class="" action="{{route('stock_reconciation_save')}}" method="post" onsubmit="return checkForm(this);">  
	    {{ csrf_field() }}	
	          <input class="mb-2 form-control" type="hidden" value="{{$get_data->salesman_id}}" name="salesman_name1" id="salesman_add1" placeholder=""  required>
			  
              <input class="mb-2 form-control" value="{{$get_data->route_id}}" type="hidden" name="route_name1" id="route_id1" placeholder=""  required>

              <input  type="hidden" id="load_date1" value="{{$get_data->start_time}}"  name="load_date1" class="form-control" autocomplete="off" required> 
			  
              <input  type="hidden" value="{{$request->trip_no}}"  name="trip_id1" class="form-control" autocomplete="off" required> 
			  
              <input  type="hidden" value="{{$last_code}}"  name="reconciation_code" class="form-control" autocomplete="off" required> 
			  
              <input  type="hidden" value="{{$last_code}}"  id="remark" name="remark" class="form-control" autocomplete="off" required> 
			   
		 <section> 
		 
		 <div class="mb-5" >
		 <h5>
		  <p class="font-weight-bold float-right">Stock Reconciation Number:  #{{$last_code}}</p>
		 </h5>
	    </div>
	   <div class="panel panel-footer">
       <table class="table table-bordered" id="myTable" style="width:100%;">
       <thead>
			<th style="min-width:330px; text-align: left;">Material </th>
			
			<th style="min-width:150px; text-align: left;">Loaded Unit</th>
			<th style="min-width:150px; text-align: left;">Loaded Qty</th>
			<th style="min-width:150px; text-align: left;">Sold Qty</th>
			<th style="min-width:150px; text-align: left;">Sold Value</th>
			<th style="min-width:150px; text-align: left;">Bad Return Unit</th>
			<th style="min-width:150px; text-align: left;">Bad Return Qty</th>
			<th style="min-width:150px; text-align: left;">Exchange Unit</th>
			<th style="min-width:150px; text-align: left;">Exchange Qty</th>
			
			<th style="min-width:150px; text-align: left;">Variance Unit</th>
			<th style="min-width:150px; text-align: left;">Variance Qty</th>
			<th style="min-width:150px; text-align: left;">Unload Unit</th>
			<th style="min-width:150px; text-align: left;">Unload Qty</th>
			<th style="min-width:10px;">Action</th>
			
          </tr>
		 </thead>
		 	  
		 <tbody id="dynmic_row">
		 @php $i=0; @endphp
		 @foreach($get_details as $key => $details)
		   
		  <tr id="row_1">
		  
			<td style="text-align:left;" id="mitem_1" > 
			  <label   class="lmaterial font-weight-bold ml-2"  for="comment"> {{$details->material_code}} - {{$details->material_name}}
				</label>
				<input autocomplete="off" value="{{$details->mat_id}}"  id="material_{{$key}}" type="hidden" name="material[]" class="form-control material">
			</td>
			
			<?php 
             
			 $material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation  FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, t1.alt_uom) WHERE t1.`id`='.$details->mat_id.'');
			 
			 ?>
			 
			<td style="text-align:left;" id="qitem_1">
			    <label  style="text-align:center;" class="lloaded_unit font-weight-bold ml-2"  for="comment"> {{$details->unit_notation}}
				</label>
				<input autocomplete="off" value="{{$details->uom_id1}}"  id="loadedunit_{{$key}}" type="hidden" name="loadedunit[]" class="form-control loadedunit">
			</td> 
			
			<td id="pitem_1">
			   <label  style="text-align:center;" class="lloaded_qty font-weight-bold ml-2"  for="comment"> 
				{{$details->quantity}}</label>
				<input autocomplete="off" value="{{$details->quantity}}"  id="loadedqty_{{$key}}" type="hidden" name="loadedqty[]" class="form-control loadedqty">
			</td> 
			
			<td id="pitem_1">
			    <input autocomplete="off" value=""  id="sold_qty_{{$key}}" type="text" name="sold_qty[]" class="form-control sold_qty">
			</td> 
			
			<td id="pitem_1">
			   <input  autocomplete="off" value=""  id="sold_value_{{$key}}" type="text" name="sold_value[]" class="form-control sold_value">
			</td> 
			
			<td id="pitem_1">
					<select placeholder="" id="bad_return_unit_{{$key}}" name="bad_return_unit[]" class="form-control bad_return_unit">
					  @foreach($material_master2 as $uom_name)
									
					   <option  value="{{$uom_name->id}}">
						{{$uom_name->unit_notation}}
					   </option> 			
					  @endforeach
					</select>
			</td> 
			
			<td id="pitem_1">
			     <input  autocomplete="off" value=""  id="bad_return_qty_{{$key}}" type="text" name="bad_return_qty[]" class="form-control bad_return_qty">
			</td> 
			
			<td id="pitem_1">
			   <select placeholder="" id="exchange_unit_{{$key}}" name="exchange_unit[]" class="form-control exchange_unit">
			   
				   @foreach($material_master2 as $uom_name)
										
				   <option  value="{{$uom_name->id}}">
					{{$uom_name->unit_notation}}
				   </option> 			
				  @endforeach
			  
				</select>
			</td> 
			
			<td id="pitem_1">
			   <input  autocomplete="off" value=""  id="exchange_qty_{{$key}}" type="text" name="exchange_qty[]" class="form-control exchange_qty">
			</td> 
			
			<td id="pitem_1">
			       <select placeholder="" id="variance_unit_{{$key}}" name="variance_unit[]" class="form-control variance_unit">
				     @foreach($material_master2 as $uom_name)
									
					   <option   value="{{$uom_name->id}}">
						{{$uom_name->unit_notation}}
					   </option> 			
					  @endforeach
				   </select>
			</td> 
			
			<td id="pitem_1">
			      <input  autocomplete="off" value=""  id="variance_qty_{{$key}}" type="text" name="variance_qty[]" class="form-control variance_qty">
			</td> 
			
			
			<td id="pitem_1">
			       <select placeholder="" id="unload_unit_{{$key}}" name="unload_unit[]" class="form-control unload_unit">
				   
				   @foreach($material_master2 as $uom_name)
					<option  value="{{$uom_name->id}}">
					{{$uom_name->unit_notation}}
				    </option> 			
				   @endforeach
				   
				   </select>
			</td> 
			
			<td id="pitem_1">
			      <input  autocomplete="off" value=""  id="unload_qty_{{$key}}" type="text" name="unload_qty[]" class="form-control unload_qty">
			</td> 
			
			
			
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
		    @php $i=$key; @endphp
		   @endforeach
		   <input autocomplete="off"  value="{{$i}}"  id="new_index" type="hidden" name="new_index" class="form-control quantity" >
	      </tbody> 
        </table>
			 		 
		    <td>
			   <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			   <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		    </td> 
			
       </div>      <!--panel panel-footer-->
	   
        </section>
		<input  autocomplete="off" value="" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">


<!--  End add row -->	
		 
	   <div class="full-width-box text-center">		
			@if(request()->route('id'))
			<button class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Update</button> 
			@else
			<button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button> 
			@endif
			<a href="{{route('salesman_unload_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div> 
      @endif	   
	   <!--row-->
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
			   <!--Trading Center-->
		$('#trip_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});


          
	  $("#comment").keyup(function(){
		  
		 var j=  $("#comment").val();
		 $("#remark").val(j);
		  
	  });
		  
		$("#trip_no").change(function(){
		 var trip_no = jq('#trip_no').val();
		 
		  trip_information(trip_no);
		  
				 
				/* jq('#dynmic_row').empty();
		
				$(".addRow").removeAttr('disabled');
				$(".get_material_1").removeAttr('disabled');

				$("#invoice_amount_total").html("0.00");

				i = 0;
				$(".addRow").click(); */

		//get_salesman(routename);
		});
		function trip_information(trip_no){
			
		jq.ajax({
		url: "{{ URL('/saleman_unload/get_salesmans/') }}" +"/" + trip_no,
		type:"GET",

			success:function(respons){
			    
				if(respons){
				         var result=respons.split(",");
						 
					jq('#salesman_add').val(result[1]+' - '+result[2]);
					jq('#route_id').val(result[4]+' - '+result[5]);
					jq('#load_date1').val(result[4]);
					jq('#load_date').val(result[6]);
					jq('#salesman_add1').val(result[0]);
					jq('#route_id1').val(result[6]);
					
					  
				}
			}
		});
		}
		 
		 
		function get_route(routename){
			
			jq.ajax({
			url: "{{ URL('get_route_for_salesman_load') }}" +"/" + routename,
			type:"GET",

				success:function(respons){
				 
					if(respons){
					
						jq('#route_id').val(respons);
						 
					}
				}
			});
		}
		 
		 
		 
		 
		});
		<!--row calculation-->
		jq('tbody').delegate('.quantity,.price','keyup',function(){
			
		var gst=18;
		var per=100;
		var tr=jq(this).parent().parent();
		var quantity=tr.find('.quantity').val();
		var begpacking_size1=tr.find('.begpacking_size').val();

		if(quantity==''){
		
		reset_value();
		function reset_value(){

		tr.find('.total').val('');
		tr.find('.gross').val('');
		tr.find('.vat').val('');
		tr.find('.net_amount').val('');
		tr.find('.ltotal').text('');
		tr.find('.lprice').text('');
		}
		}
		
		else{
		var price=tr.find('.price').val();
		var unit_price = price.toLocaleString(
                      undefined, 
                      { minimumFractionDigits: 2 }
                      );
		      tr.find('.lprice').text(unit_price);
		var actual_alt_packing_size=(quantity*begpacking_size1);

		<!--calculate vat for setting in input-->
		var vat=(price*gst/per);
		//var vat1=Math.trunc(vat);
		var total=(quantity*price);
		var gross=(quantity*price);
		tr.find('.total').val(total);
		tr.find('.gross').val(total);
		tr.find('.vat').val(vat);
		tr.find('.packing_size').val(actual_alt_packing_size);
          var gross_value1 = gross.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
			  var vat_value1 = vat.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
			  var total_value1 = total.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
     tr.find('.ltotal').text(total_value1);

<!--getting stored vat-->
		var get_vat=tr.find('.vat').val();
		var net_amount=(price-get_vat);
		tr.find('.net_amount').val(net_amount);
		}

		calculate();
		});

		 function calculate(){
			 var ftotal=0;
			 var fnet_total=0;
	
<!-- total calculation-->
        setTimeout(function(){
                        
                  jq('.total').each(function() {
                  var total=jq(this).val()-0;
			      ftotal+=total;
			 
                     });
                  var total_value = ftotal.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("invoice_amount_total").innerHTML  = total_value;
				   document.getElementById("invoice_amount_totali").value = ftotal;
                   
               }, 200);
    } 

<!-- reset value-->
<!--total calculation-->
<!--end calculation -->
<!--add row -->
		var i=0;

		
		
		@if(isset($_GET['trip_no']))
		          var new_index = jq('#new_index').val();
			      var i=parseInt(new_index);
				
            jq('.addRow').on('click',function(){
				   i++;
				  addRow(i);
            });
			
          $('.get_material_'+i+'').change(function(){
				var row= jq(this).attr('placeholder');
				
				var material_id1 = jq('#get_material_'+i+'').val();
				 get_material_details(material_id1,i);
	        
			});		   
		   
		@endif

		$('#get_material_0').change(function(){
		var material_id1 = jq('#get_material_0').val();

		var row=0;
		reset_value1(row);
						 
		calculate(); 
		get_material_details(material_id1,row);

		setTimeout(function(){
		var uom_id = jq('#uom_0').val();
		get_material_price(uom_id,material_id1,row);
		get_material_alt_packing_size(uom_id,material_id1,row);

		}, 1000);
		});
		
		jq('#uom_0').change(function(){
		var row=0;
		var uom_id = jq('#uom_0').val();

		var material_id = jq('#get_material_0').val();
						 reset_value1(row);
						 calculate(); 
		
		get_material_price(uom_id,material_id,row);
		get_material_alt_packing_size(uom_id,material_id,row);
		});
		function addRow(value){
			
		
		var tr='<tr id="row_'+value+'">'+
		'<td id="mitem_1" > <select type="text" id="get_material_'+value+'" name="material[]" class="form-control get_material" required=""></td>'+

		'<td id="qitem_1"> <select required placeholder="" id="loadedunit_'+value+'" name="loadedunit[]" class="form-control loadedunit"></select></td>'+

		'<td id="pitem_1"><input required autocomplete="off" value=""  id="loadedqty_'+value+'" type="" name="loadedqty[]" class="form-control loadedqty"></td> '+

		'<td id="pitem_1"> <input required autocomplete="off" value=""  id="sold_qty_'+value+'" type="text" name="sold_qty[]" class="form-control sold_qty"></td> '+

       '<td id="pitem_1"><input required autocomplete="off" value=""  id="sold_value_'+value+'" type="text" name="sold_value[]" class="form-control sold_value"></td>'+
		
		'<td id="pitem_1"><select required placeholder="" id="bad_return_unit_'+value+'" name="bad_return_unit[]" class="form-control bad_return_unit"></select></td> '+
		
		'<td id="pitem_1"><input required autocomplete="off" value=""  id="bad_return_qty_'+value+'" type="text" name="bad_return_qty[]" class="form-control bad_return_qty"></td> '+
		
		'<td id="pitem_1"><select required placeholder="" id="exchange_unit_'+value+'" name="exchange_unit[]" class="form-control exchange_unit"></select></td>'+
		
		'<td id="pitem_1"><input required autocomplete="off" value=""  id="exchange_qty_'+value+'" type="text" name="exchange_qty[]" class="form-control exchange_qty"></td> '+
		
		'<td id="pitem_1"><select required placeholder="" id="variance_unit_'+value+'" name="variance_unit[]" class="form-control variance_unit"></select></td> '+
		
		'<td id="pitem_1"><input required autocomplete="off" value=""  id="variance_qty_'+value+'" type="text" name="variance_qty[]" class="form-control variance_qty"></td>'+
		
		'<td id="pitem_1"><select required placeholder="" id="unload_unit_'+value+'" name="unload_unit[]" class="form-control unload_unit"></select></td> '+
		'<td id="pitem_1"><input required autocomplete="off" value=""  id="unload_qty_'+value+'" type="text" name="unload_qty[]" class="form-control unload_qty"></td> '+


		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		
		'</tr>';
		jq('#dynmic_row').append(tr);


		get_material(value);

		$('#get_material_'+value+'').change(function(){
			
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

		jq('#uom_'+value+'').change(function(){
			
		var uom_id = jq('#uom_'+value+'').val();
		var material_id = jq('#get_material_'+value+'').val();

		 reset_value1(value);
		 calculate();
		get_material_price(uom_id,material_id,value);
		get_material_alt_packing_size(uom_id,material_id,value);

		});
		};
<!--end add row -->
<!--get_material_uom-->
	function get_material_details(material_id1,row){
		
		jq.ajax({
		url: "{{ URL('get_material_detailsUom1/') }}"+"/" +material_id1+'/'+row,
		type:"GET",

		success:function(respons)
		{
		if(respons)
		{
			 jq('#bad_return_unit_'+row+'').html(respons);
			 jq('#exchange_unit_'+row+'').html(respons);
			 jq('#variance_unit_'+row+'').html(respons);
			 jq('#unload_unit_'+row+'').html(respons);
			 jq('#loadedunit_'+row+'').html(respons);
		 
		}
		 }
		  });
		}

 <!-- reseting Value-->
    	 function reset_value1(row){
			document.getElementById('price_'+row+'').value ='';
		
			document.getElementById('total_'+row+'').value ='';
		 
			document.getElementById('qty_'+row+'').value ='';
		   
		 
			<!--for lebel-->
			document.getElementById('lprice_'+row+'').innerHTML='';
		   
			document.getElementById('ltotal_'+row+'').innerHTML='';
				
		     }
<!--get_material_price-->
		function get_material_price(uom_id1,material_id1,row){
			
		jq.ajax({
		url: "{{ URL('get_material_price1') }}"+"/" +uom_id1+'/'+material_id1,
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		document.getElementById('price_'+row+'').value =respons;
		 // document.getElementById('lprice_'+row+'').innerHTML  = new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);
		}
		}
		});
		}
		function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_load_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{	
		         
				 document.getElementById('packing_size_'+row+'').value =respons;
				 document.getElementById('begpacking_size_'+row+'').value =respons;
			}
          }
       });
     }

<!--get_material_name-->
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
       




                

