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
	 
	 <form id="material_form" class="" action="{{route('save_route_unload')}}" method="post" onsubmit="return checkForm(this);">  
	    {{ csrf_field() }}	
			
	  <div class="form-group row"> 	
	 
	    
	   <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
           
			@if(request()->route('route_id'))
			<input type="text" id=" " name=" " class="form-control" value="{{$get_data->route_name}}" readonly>
			<input type="hidden" id="route_id" name="route_id" class="form-control" value="{{$get_data->route_id}}" autocomplete="off">
			 @else
			 <select class="mb-2 form-control country1" name="route_id" id="route_id" required >  
			<option value=""> </option>
				 @foreach($route_warehouse as $routename)
				   <option value ="{{$routename->route_id}}">{{$routename->route_name}}</option>
				 @endforeach
				 </select>	
             @endif				 
				 
		 </div>       <!--position-relative form-group-->
		</div>       
							   
		
        
		<div class="col-md-4">
	  	<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="warehouse_id" class="">Warehouse <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   @if(request()->route('warehouse_id'))
			<input type="text" id=" " name=" " class="form-control" value="{{$get_data->warehouse_name}}" readonly>
			<input type="hidden" id="warehouse_id" name="warehouse_id" class="form-control" value="{{$get_data->warehouse_id}}" autocomplete="off">
			 @else
			 
			<select class="mb-2 form-control" name="warehouse_id" id="warehouse_id" required > 
		   </select> 
				 
             @endif			
		  
		  
		</div>     <!--position-relative form-group-->
	   </div> 
	   <div class="col-md-4">
    <div class="position-relative form-group">
        <label class="font-weight-bold ml-2" for="salesmans_id">Salesman
            <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px;"></i>
        </label>
		@if(request()->route('salesmans_id'))
			<input type="text" id=" " name=" " class="form-control" value="{{$salesmen->salesman_code}} - {{$salesmen->salesman_name}}" readonly>
			<input type="hidden" id="salesmans_id" name="salesmans_id" class="form-control" value="{{$salesmen->id}}" autocomplete="off">
			 @else		
        <select class="mb-2 form-control" name="salesmans_id" id="salesmans_id" required> 
        </select>
		@endif
    </div>
</div>

	   
	   </div>      <!--form-group row-->
		 
	  
<!--  add row -->
@if(request()->route('salesmans_id'))
	  
	
	         
		 <section> 
		 
		
	   <div class="panel panel-footer">
       <table class="table table-bordered" id="myTable" style="width:100%;">
       <thead>
	   <th style="min-width:100px; text-align: right;">Material Code</th>
			<th style="min-width:280px; text-align: left;">Material Name</th>
			<th style="min-width:100px; text-align: left;">UOM</th> 
			<th style="min-width:100px; text-align: right;">Qty</th> 
          </tr>
		 </thead>
		 	  
		 <tbody id="dynmic_row">
		 @php $i=0; @endphp
		 @foreach($get_details_route_warehouse as $key => $details)
		  
		  <tr id="row_1">
		  
			<td style="text-align:right;" id="mitem_1" > 
			  <label   class="lmaterial font-weight-bold ml-2"  for="comment"> {{$details->material_code}}  
				</label>
				<input autocomplete="off" value="{{$details->item_id}}"  id="material_{{$key}}" type="hidden" name="material[]" class="form-control material">
			</td>
			<td style="text-align:left;" id="mitem_1" > 
			  <label   class="lmaterial font-weight-bold ml-2"  for="comment">   {{$details->material_name}}
				</label> 
			</td>
			
			 
			 
			<td style="text-align:left;" id="qitem_1">
			    <label  style="text-align:center;" class="lloaded_unit font-weight-bold ml-2"  for="comment"> {{$details->unit_notation}}
				</label>
				<input autocomplete="off" value="{{$details->uom_id}}"  id="loadedunit_{{$key}}" type="hidden" name="uom_id[]" class="form-control loadedunit">
			</td> 
			
			<td id="pitem_1">
			   <label  style="text-align:right;" class="lloaded_qty font-weight-bold ml-2"  for="comment"> 
				{{$details->qty}}</label>
				<input autocomplete="off" value="{{$details->qty}}"  id="loadedqty_{{$key}}" type="hidden" name="unloadqty[]" class="form-control loadedqty">
			</td> 
			
		 
		   </tr>
		   
		   @endforeach
		 
	      </tbody> 
        </table>
			 		 
		   
			
       </div>      <!--panel panel-footer-->
	   
        </section>
	 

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
		$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		//$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  
		$("#route_id").change(function(){
		 var route_id = jq('#route_id').val();
		  get_warehouse_stock_id(route_id);
		  get_salesmans_id(route_id);
		});

		$('#salesmans_id').change(function() {
        
        var salesmans_id = $('#salesmans_id').val();
        var warehouse_id = $('#warehouse_id').val();
        var route_id = $('#route_id').val();

        if (salesmans_id && warehouse_id && route_id) {
            location.replace("{{ url('stock_unload') }}/" + route_id + '/' + warehouse_id + '/' + salesmans_id);
        } else {
             
			Swal.fire({
				  icon: 'error',
				  title: 'Please select valid options for all fields!',
				})
        }
    });
 

		function get_warehouse_stock_id(route_id) {
    $.ajax({
        url: "{{ route('get_warehouse_stock_id', '') }}/" + route_id,
        type: "GET",
        success: function(response) {
            var select = $('#warehouse_id');
            select.empty();
            select.append('<option value=""> </option>');
            if (response) {
                response.forEach(function(get_data) {
                    select.append('<option value="' + get_data.warehouse_id + '">' + get_data.warehouse_code + ' - ' + get_data.warehouse_name + '</option>');
                });
                select.SumoSelect({ selectAll: true, search: true, triggerChangeCombined: true });
                select[0].sumo.reload();
            }
        },
        error: function(xhr) {
            console.error("An error occurred: " + xhr.status + " " + xhr.statusText);
        }
    });
}

		function get_salesmans_id(route_id) {
    $.ajax({
        url: "{{ route('get_salesmans_id', '') }}/" + route_id,
        type: "GET",
        success: function(response) {
            var select = $('#salesmans_id');
            select.empty();
            select.append('<option value=""></option>');
            if (response) {
                response.forEach(function(salesman) {
                    select.append('<option value="' + salesman.id + '">' + salesman.salesman_code + ' - ' + salesman.salesman_name + '</option>');
                });
                select.SumoSelect({ selectAll: true, search: true, triggerChangeCombined: true });
                select[0].sumo.reload();
            }
        },
        error: function(xhr) {
            console.error("An error occurred: " + xhr.status + " " + xhr.statusText);
        }
    });
}
		
// jq("#salesmans_id").change(function(){
// 	alert("fdsf");
//    var salesmans_id = jq('#salesmans_id').val();
//    var warehouse_id = jq('#warehouse_id').val();
//    var route_id = jq('#route_id').val();  
// 		 location.replace("{{ URL('stock_unload/') }}"+"/"+route_id+'/'+warehouse_id+'/'+salesmans_id); 
		  
//     });
		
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
       




                

