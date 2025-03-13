@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>  
	
        {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
		 PI Count  
	</div> 
	</div>      <!--page-title-heading-->
	
	    
	
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	 
	   <a class="mt-3 btn btn-primary btn-lg text-white" id="back"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white"> </i>  Back </a>
	   
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         

  <div class="tab-content">
  <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
   <div class="main-card mb-3 card">
	<div class="card-body">
	
	 <h5 class="card-title"></h5> 
	 <form onsubmit="return checkForm(this);" id="material_form" class="" action="{{ route('pi_count_store') }}" method="post">
	    {{ csrf_field() }}
	 
	 <div class="form-row"> 

	 
	 @include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $get_data])
	
	 <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">PI Count No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
            <input required autocomplete="off" maxlength="25"  name="pi_count_no" id="pi_count_no"  type="text" class="form-control" value="{{$last_code}}" readonly >
            <input required autocomplete="off" maxlength="25"  name="is_adjust" id="is_adjust"  type="hidden" class="form-control" value="0" readonly >
          </div>     <!--position-relative form-group-->
         </div>
			   
	     <div class="col-md-4">
		  <div class="position-relative form-group">
			 <label  class="font-weight-bold" for="customer_type" class="">PI Count Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			  <input required autocomplete="off" type="date" id="pi_count_date" name="pi_count_date" class="form-control" min="<?php echo date("Y-m-d"); ?>">
		  </div>    <!--position-relative form-group-->
		 </div>

		 <div class="col-md-4">
		  <div class="position-relative form-group">
			 <label  class="font-weight-bold" for="customer_type" class="">Created By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			  <input  readonly autocomplete="off" type="text" id="" value="{{$login_user->first_name}}" class="form-control" >
		  </div>    <!--position-relative form-group-->
		 </div>
		 
		<div class="col-md-4">
			<div class="position-relative form-group">			
			<input required autocomplete="off" maxlength="200" value="" name="materialtype" id="materialtype"  type="hidden" class="form-control" value="" >
			<label  class="font-weight-bold mb-2" for="Material Type" class=""> Material Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
			</label>
			<select class="mb-2 form-control material_type" name="material_type" id="material_type"  required> 
			<option  value=""> </option> 	
			 @foreach($material_type as $material_type)
				<option value="{{$material_type->id}}" > {{$material_type->type_code}} - {{$material_type->type}}</option>			
			 @endforeach
			</select> 
			</div>       <!--position-relative form-group-->
		</div>  

		<div class="col-md-4">
			<div class="position-relative form-group">
			   <label  class="font-weight-bold" for="customer_type" class="">Adjustment Type</label>
			   <select class="mb-2 form-control ura_opration_type" name="ura_opration_type" id="ura_opration_type"  required> 
					<option  value=""> </option>				
					<option value="101" >Increase Inventory</option>			
					<option value="102" >Decrease Inventory </option>			
				
				</select> 
			</div>    <!--position-relative form-group-->
		</div>
		<div class="col-md-4 ura_stock_type">
			<div class="position-relative form-group">
			   <label  class="font-weight-bold" for="customer_type" class="">Stock Type</label>
			   <select class="mb-2 form-control ura_stock_type" name="ura_stock_type"  > 
					<option  value=""> </option>				
					<option value="101" >Local Purchase </option>			
					<option value="102" >Opening Stock</option>			
				
				</select> 
			</div>    <!--position-relative form-group-->
		</div>			
		<div class="col-md-4 ura_argest_type">
			<div class="SumoSelect position-relative form-group">		
				<label  class="font-weight-bold" for="customer_type" class="">Adjustment Reason</label>		
			   <select class="mb-2 form-control SumoUnder" name="ura_argest_type[]" id="ura_argest_type" multiple> 								
					<option value="101" >Expired Goods</option>			
					<option value="102" >Damaged Goods</option>			
					<option  value="103">Personal Uses</option>				
					<option id="ura_argest_remark" value="104" >Raw Material(s)</option>			
					<option value="105" >Others. (Please specify)</option>		
				
				</select> 
			</div>    <!--position-relative form-group-->
		</div>
		<div class="col-md-4 ura_remark"> 
			<div class="position-relative form-group">
			   <label class="font-weight-bold ml-2"  for="ura_remark" class="">EFRIS Remark</label>			
			   <input autocomplete="off" maxlength="200" value="" name="ura_remark" id="ura_remark"  type="text" class="form-control" value="" >
			</div>    <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2"  for="comment" class=""> Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	     
			<input required autocomplete="off" maxlength="200" value="" name="remark" id="remark"  type="text" class="form-control" value="" >
		 </div>    <!--position-relative form-group-->
	    </div> 
		
       </div>       <!--form-group row-->
	  <br>
	  <br>
<!--  add row -->
	<section> 
	 <div class="panel panel-footer" >
	  <table class="table table-bordered" id="myTable" style=";">
	   <thead>
          <tr>
		  <th style="width:45%; text-align: center;">Material Name</th>
		  <th style="width:15%; text-align: center;">Available Unit</th>
    	  <th style="width:15%; text-align: center;">Available Qty</th>
		  <th style="width:15%; text-align: center;">Onhand Qty</th>
		   <th style="width:15%; text-align: center;">Variance in Qty</th>
		   <th>Action</th> 
		  </tr>
		 </thead>
	 
	   <tbody id="dynmic_row">
	
		<tr id="row_0" >
			<td style="width: 15%;" id="mitem_0" > 
			 <select type="text" id="get_material_0" name="material_name[]" class="form-control material  get_gl_code get_gl_code" disabled  required>
			 </select> 
			</td>
			
			<td id="uitem_0" style="width: 10%;">
			
			<!-- <input readonly id="uom_0" name="uom[]" class="form-control"> -->
			
			 <label   class="luom_0 font-weight-bold ml-4 " id="uom_0" >     </label>
			 <input type="hidden" id="uomh_0" name="uomh[]" class="form-control uomh">
			</td>
			
			<!--<td style="width: 15%;" id="adjitem_0" > 
			 <select type="text" id="adjs_type_0" name="adjs_type[]" class="form-control adjs_type" required="">
			 <option value=""></option>
			 <option value="add">Add</option>
			 <option value="subtract">Subtract</option>
			 </select> 
			</td> -->
			
			<td id="pitem_0">
			 <label  style="word-break: break-all;"  class="lprice font-weight-bold ml-4 " id="lprice_0" for="comment">     </label>
			 <input autocomplete="off" value=""  id="price_0" type="hidden" name="price[]" class="form-control price"> 
			</td>
			
			<td id="qitem_0"> 
			 <input autocomplete="off" value=""  id="qty_0" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
			 
			 <input autocomplete="off" value=""  id="packing_size_0" type="hidden" name="packing_size[]" class="form-control packing_size">
			 <input autocomplete="off" value=""  id="dis_flag_0" type="hidden"  class="form-control dis_flag">
			 
			</td>
			
			<td id="ditem_0">
			 <label  style="word-break: break-all;" class="ldiscount font-weight-bold ml-4 " id="ldiscount_0" for="comment">     </label>
			 <input autocomplete="off" value=""  id="discount_0" type="hidden" name="discount[]" class="form-control discount"> 
			</td> 
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
			 <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td>
		</tr> 
       </tbody> 
      </table>
	  
		<td>
		    <button type="button" class="btn btn-primary font-weight-bold text-white addRow" disabled id="addRow1" >
		   <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
     
	 </div>      <!--panel panel-footer-->
    </section>
<!--  End add row -->	

     <div class="text-center full-width-box">
		@if(request()->route('id'))
		@else
		<button id="submit" name="btnsubmit"  class="mt-3 btn btn-primary btn-lg">Save</button>
		@endif
		<a href="{{route('pi_count_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
	 </div>      <!--container-->
	 </form>
	</div>      <!--card-body-->
   </div>       <!--main-card mb-3 card-->
  </div>       <!--tab-pane tabs-animation fade show active-->
 </div>      <!--tab-content-->
</div>       <!--app-main__inner-->

@include('theme_layout/footer')


<script>

var jq = $.noConflict();
	 function checkForm(form)
			{ 
				form.btnsubmit.disabled = true;
				return true;
			}
jq(document).ready(function(){

$(".ura_argest_type").hide();
$(".ura_stock_type").hide();
$(".ura_remark").hide();

@if(Session::has('successMessage'))
   var toster=jq('#toster_id').val();
	if(toster!=''){
		Swal.fire({
		  position: 'top',
		  icon: 'success',
		  title: ''+toster,
		  showConfirmButton: false,
		  timer: 2000
			})
		}
 @endif		
			
		jq("#back").click(function(){ 


		
		window.history.back();
	});

	$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#ura_argest_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#ura_opration_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	<!--Trading Center-->
	    @if(count($distibutor)<=1)
			   
		        var distibutor_id= jq('#distributor').val();
				
				get_picount_warehouse(distibutor_id);
		   @endif
	
	     $("#distributor").change(function(){
				 
			    var distibutor_id= jq('#distributor').val();
				
				get_picount_warehouse(distibutor_id);
			 
		   });
		   
			
	$("#material_type").change(function(){
		
		var distibutor_id= jq('#distributor').val();
		var warehouse=jq('#warehouse_id').val();
		var type_id= jq('#material_type').val();
		if(distibutor_id!='' && warehouse!='' && type_id!=''){
			document.getElementById("material_type").disabled = true;
		    document.getElementById("get_material_0").disabled = false;
		    document.getElementById("addRow1").disabled = false;
		}
		   jq('#materialtype').val(type_id);
		   var value="0";
		   get_picount_material(type_id,value);
	});
		
	function get_picount_material(type_id,value){
	    jq.ajax({
         url: "{{ URL('get_pi_count_material/') }}" +"/" +type_id+"/"+value,
         type:"GET",
         success:function(respons){ 
            jq('#get_material_0').html(respons);
		    $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#get_material_0')[0].sumo.reload();
          
         }
        });
       }
		 function get_picount_warehouse(distibutor){
	    jq.ajax({
         url: "{{ URL('get_pi_count_warehouse/') }}" +"/" +distibutor,
         type:"GET",
         success:function(respons){
			 
            jq('#warehouse').html(respons);
		  
			$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#warehouse')[0].sumo.reload();
          
         }
        });
       }
		 
	 
	
	});

	jq('tbody').delegate('.quantity,.price','keyup',function(){
       $('#submit').prop('disabled', true);
	
     })
	<!--row calculation-->
	jq('tbody').delegate('.quantity,.price,.adjs_type','focusout',function(){
	//var gst=18;
	//var per=100;
	var tr=jq(this).parent().parent();
	var quantity=tr.find('.quantity').val();
	var adjs_type=tr.find('.adjs_type').val();

	//alert(quantity);
	if(quantity=='')
		{
			reset_value();
			function reset_value(){
		
		      tr.find('.total').val('');
              tr.find('.gross').val('');
		      tr.find('.vat').val('');
		      tr.find('.net_amount').val('');
			  tr.find('.ltotal').text('');
              tr.find('.lvat').text('');
			  tr.find('.lnet_amount').text('');
			  tr.find('.discount').text('');
  			  
		      //tr.find('.price').val('');
		     }
		
	    }
		else
		{
		var quantity1=tr.find('.quantity').val();
        var price1=tr.find('.price').val();
		var amount=parseInt(price1);
		var qty=parseInt(quantity1); 
		var balance_qty1=0;
		var ura_opration_type=jq('#ura_opration_type').val();
    
		if(parseInt(ura_opration_type)==101){
			 if(parseInt(price1) >  parseInt(quantity1)){
				
				tr.find('.dis_flag').val(1);
				Swal.fire({
					icon: 'error',
					title: 'On-Hand Qty Should be Greater Than Available Qty As Your Stock Opereation is Increase Inventory!',
					})

			 }else{
				tr.find('.dis_flag').val(0);
			 }
       

		}else{
				if(parseInt(price1) <  parseInt(quantity1)){
					tr.find('.dis_flag').val(1);
					Swal.fire({
					icon: 'error',
					title: 'On-Hand Qty Should be Less Than Available Qty As Your Stock Opereation is Decrease Inventory!!',
					})

				}else{
					tr.find('.dis_flag').val(0);
				}

		}
		var balance_qty1= parseInt(price1) - parseInt(quantity1);  
		 //alert(balance_qty);
		 // variance colculation in -
				tr.find('.discount').val(balance_qty1);
				tr.find('.ldiscount').text(balance_qty1);
				
		   
		   
		}
		
        var counter=0;

	setTimeout(function(){
				$('.dis_flag').each(function() {
					counter = parseInt(counter) + parseInt($(this).val());
					
				});
			
				if(parseInt(counter)>0){

					$('#submit').prop('disabled', true);

				}else{
					$('#submit').prop('disabled', false);
				}
	      }, 1000);

	});
	<!-- reset value-->
	<!--total calculation-->

	<!--end calculation	-->	
	<!--add row	-->	
	var i=0;
	jq('.addRow').on('click',function(){
	i++;
	var warehouse=jq('#warehouse_id').val();
	if(warehouse!='')
	{
	addRow(i);

	}
	else
	{
		Swal.fire({
		icon: 'error',
		title: 'Select Warehouse and Adjustment Type First!',
		})
	}
	});


	$('#get_gl_code_1').change(function(){
            var element = $(this).find('option:selected'); 
	    	var gl_name = element.attr("gl_name");
			$('#glname_1').text(gl_name);
		/* reset_value1(i);
		calculate();  */

        });
	<!--getting material of first row-->		
	$('#get_material_0').change(function(){

	var material_id1 =  jq('#get_material_0').val();
	var row=0;
	//alert(material_id1);
	get_material_details(material_id1,row);

	setTimeout(function(){
	var uom_id =  jq('#uomh_0').val();  
	var warehouse=jq('#warehouse_id').val();
	var reason_type=jq('#reason_type').val();
	//alert(reason_type);		   
	get_material_price9(warehouse,material_id1,uom_id,row,reason_type);

	}, 1000);
	reset_value1(row);

	});

	/* jq('#adjs_type_0').change(function(){
	var row=0;
	reset_value12(row);

	}); */
	<!--getting uom of first row-->		 
	jq('#uom_0').change(function(){
	var row=0;
	var uom_id =  jq('#uom_0').val();
	var warehouse=jq('#warehouse_id').val();
    var reason_type=jq('#reason_type').val();
	var material_id =  jq('#get_material_0').val();

	get_material_price9(warehouse,material_id,uom_id,row,reason_type);
	reset_value1(row);

	});  

	function addRow(value)
	{

	var tr='<tr id="row_'+value+'">'+
	'<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control material get_gl_code" required=""></td>'+

	'<td id="uitem_'+value+'" style="width: 10%;"><label   class="luom_0 font-weight-bold ml-4 " id="uom_'+value+'" >     </label> <input type="hidden" id="uomh_'+value+'" name="uomh[]" class="form-control uomh"></td>'+

	/* '<td style="width: 15%;" id="adjitem_'+value+'"><select type="text" id="adjs_type_'+value+'"  name="adjs_type[]" class="form-control adjs_type" required=""><option value=""></option><option value="add">Add</option><option value="subtract">Subtract</option></select></td>'+ */

	'<td id="pitem_'+value+'"><label style="word-break: break-all;" class="lprice font-weight-bold ml-4 " id="lprice_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price"></td>'+

	'<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" value=""  id="packing_size_'+value+'" type="hidden" name="packing_size[]" class="form-control packing_size"><input autocomplete="off" value=""  id="dis_flag_'+value+'" type="hidden"  class="form-control dis_flag"></td>'+

	' <td id="ditem_'+value+'"><label style="word-break: break-all;"  class="ldiscount font-weight-bold ml-4 " id="ldiscount_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount"></td>'+

	' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
	'</tr>';
	jq('#dynmic_row').append(tr);

	// getin row id  

	const gl_debit_code=[];
		   var a=0;
	jq('.get_gl_code').each(function() {
			gl_debit_code[a] =jq(this).val();
			      a++;
			    });
	<!--getting material name-->
	var type_id= jq('#material_type').val();


	get_material(gl_debit_code,value,type_id);


	$('#get_gl_code_'+value+'').change(function(){
			var element = $(this).find('option:selected'); 
	    	var gl_name = element.attr("gl_name");
			$('#glname_'+value+'').text(gl_name);
		
		});
		
// end getin row id

	<!--getting material uom-->	
	$('#get_material_'+value+'').change(function(){
	var material_id =  jq('#get_material_'+value+'').val();
	var warehouse=jq('#warehouse_id').val();

	if(warehouse!='')
	{	

	get_material_details(material_id,value);
	setTimeout(function(){
	 var uom_id =  jq('#uomh_'+value+'').val();  
	 var warehouse=jq('#warehouse_id').val();
	 var reason_type=jq('#reason_type').val();
	 get_material_price9(warehouse,material_id,uom_id,value,reason_type);

	}, 1000);

	reset_value1(value);
	}
	else{
	alert("Please select warehouse");
	document.getElementById('#get_material_'+value+'').selectedIndex = "0";

	}
	});
	<!--getting material price-->	
	jq('#uom_'+value+'').change(function(){
	var uom_id =  jq('#uom_'+value+'').val();
	var warehouse=jq('#warehouse_id').val();
	var material_id =  jq('#get_material_'+value+'').val();
    var reason_type=jq('#reason_type').val();
	get_material_price9(warehouse,material_id,uom_id,value,reason_type);

	reset_value1(value);

	});
/* 
	jq('#adjs_type_'+value+'').change(function(){
	reset_value12(value);

	}); */

	};	
	<!--end add row	-->
	<!--get_material_uom-->
	function get_material_details(material_id1,row)
	{

	jq.ajax({
	url: "{{ URL('get_material_detailsUom9/') }}"+"/" +material_id1+'/'+row,
	type:"GET",

	success:function(respons)
	{
	const uom = respons.split("-");

	//jq('#uom_'+row+'').val(uom[0]);
	
	document.getElementById('uom_'+row+'').innerHTML  = uom[0];
	jq('#uomh_'+row+'').val(uom[1]);
	jq('#packing_size_'+row+'').val(uom[2]);

	}
	});
	}

	<!--get_material_price-->
	function get_material_price9(warehouse,material_id1,uom_id,row,reason_type){

	jq.ajax({
	url: "{{ URL('get_material_price9/') }}"+"/" +warehouse+'/'+material_id1+"/"+uom_id+"/"
	+reason_type,       
	type:"GET",

	success:function(respons)
	{
	if(respons)
	{
		
      var packing_size=jq('#packing_size_'+row+'').val();
	  if(! parseInt(respons)==0)
	  {
	   var calculate_price1=parseInt(respons)/parseInt(packing_size);
	   var calculate_price=Math.trunc(calculate_price1);
	  }
	  else
	  {
	    var calculate_price=respons;  
	  }
	document.getElementById('price_'+row+'').value =calculate_price;
	document.getElementById('lprice_'+row+'').innerHTML  = calculate_price;
	}

	}
	});
	}

	<!--get_material_name-->
	function get_material(gl_debit_code,value,type_id,){
    
	jq.ajax({
	url: "{{ URL('get_pi_count_material/') }}" +"/" +type_id+"/"+gl_debit_code,
	type:"GET",

	success:function(respons)
	{
	if(respons)
	{
		jq('#get_material_'+value+'').html(respons);
		$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,  triggerChangeCombined : true});
		$('#get_material_'+value+'')[0].sumo.reload();
	}
	}

	});
	}
	<!-- reseting Value-->
	function reset_value1(row){
		document.getElementById('price_'+row+'').value ='';
		document.getElementById('qty_'+row+'').value ='';
		document.getElementById('discount_'+row+'').value ='';

		<!--for lebel-->
		document.getElementById('lprice_'+row+'').innerHTML='';
		document.getElementById('ldiscount_'+row+'').innerHTML=''
	}
	function reset_value12(row){

		document.getElementById('qty_'+row+'').value ='';
		document.getElementById('discount_'+row+'').value ='';
		document.getElementById('ldiscount_'+row+'').innerHTML=''
	}
	<!-- Deleting row-->
	function deleteRow(r,row) {

	if(row==0){
		alert("you can not remove first row");
	}
	else{
	//calculate();

	var i = r.parentNode.parentNode.rowIndex;
	document.getElementById("myTable").deleteRow(i);
	}
	}
	

	
	$("#ura_opration_type").change(function(){
		var ura_opration = $('#ura_opration_type').val();

		if(ura_opration == 101){
			$(".ura_stock_type").show();
		 }
		 else{
			$(".ura_stock_type").hide();
			$(".ura_argest_type").show();
		 }
	});
	$("#ura_argest_type").click(function(){
		var ura_argest_type =$('#ura_argest_type'). val();
		if(jQuery.inArray("104", ura_argest_type) !== -1){
			$(".ura_remark").show();
		}
		else{
			$(".ura_remark").hide();
		}
		
	});


	/* $("#reason_type").change(function(){
  var route = jq('#reason_type').val();
  get_reason(route);
        });
		
		
	function get_reason(route){
		jq.ajax({
		url: "{{ URL('stock_adjust/get_reason/') }}"+"/" +route,       
        type:"GET",
        success:function(respons)
        {
              if(respons){
				jq('#reason_add').html(respons);
				$('#reason_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
                $('#reason_add')[0].sumo.reload();
				 }
        }
          });
        } */


	</script>  	
