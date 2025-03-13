@include('theme_layout/header')
@include('theme_layout/nav')
<style>
	#qty
	{
		 text-align: center;
		 width:8% !important;
	}
	</style>
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	
     <div>  
	 {{ request()->route('id') ? 'Edit ' : 'Add '}} Return Order 
	   
     </div>
    </div> <!-- end page title heading -->
    @php 
	$role=login_role_info();
	@endphp
    <div class="page-title-actions">
     <div class="d-inline-block dropdown">
	    <a  id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>
    </div> <!-- end page title action -->  
   </div> <!-- end page title wrapper -->
  </div>  <!-- end page app title -->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <h5 class="card-title"></h5>
	  <form id="material_form" class="" onsubmit="return checkForm(this);" action="{{ route('return_order_store') }}" method="post">
		 {{ csrf_field() }}
      <div class="form-group row">

	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>
	 
	  
	  <div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		 <label  class="font-weight-bold ml-2" for="distribution_type" class="">Customer Type:  </label>
		  <select required class="mb-2 form-control" name="customer_types" id="distribution_type" >
		  <option value=""></option>  
		     @foreach($distribution_type as $c_type)
			<option  value="{{$c_type->id}}">{{$c_type->customer_type_name}}</option>  
            @endforeach   
			</select>
			<input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
			<input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>
			
		 <input  maxlength="120" name="order_typehidden" id="order_type" type="hidden" class="form-control" value="1" autocomplete="off" required>
		 
		 <input  maxlength="120" name="customer_type" id="customer_type" type="hidden" class="form-control" value="1" autocomplete="off" required>
			<input  name="vat_flag_store" id="vat_flag_store"  type="hidden" class="form-control" value=""  required>
		  
			<input  maxlength="120" name="updated_id" id="updated_id" type="hidden" class="form-control" value="" autocomplete="off" required>
	    </div>     <!--position-relative form-group-->
	   </div>
	  

	   <!--direct customer warehouse start-->
	    <div class="col-md-4  " style="" id=""> 
		   <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route" class="">Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control" name="warehouses_hidden_store" id="warehouses_hidden_store" required>   
                     <option value=""> </option>
                        @foreach($warehouse_direct as $warehouses)
                        <option value ="{{$warehouses->id}}">{{$warehouses->warehouse_code}} - {{ucfirst($warehouses->warehouse_name)}}</option>
                        @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
<!--direct customer warehouse end-->

	   <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Return Order Number</label>
                  <input readonly  type="text" id="return_order_number" name="return_order_number" class="form-control" value="{{$last_code}}" autocomplete="off" >
                </div>     <!--position-relative form-group-->
        </div>

		  <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Return Order Date</label>
                <input required type="date" id="delevery_date" name="delevery_date" class="form-control" autocomplete="off"  >
                 </div>     <!--position-relative form-group-->
        </div>
	    @if(count($distibutor)>1)
	    <div class="col-md-4 distributer_div" style="display:none;"> 
		   <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route" class="">Distributor<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control" name="distibutor" id="distibutor">   
                     <option value=""> </option>
                        @foreach($distibutor as $distributor)
                        <option value ="{{$distributor->id}}">{{$distributor->customer_code}} - {{ucfirst($distributor->customer_name)}}</option>
                        @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
     @else  
          <input  maxlength="120" readonly name="distributor" id="distributors"  type="hidden" class="form-control" value="{{isset($distibutor[0]->id) ? $distibutor[0]->id : ''}}" autocomplete="off" required>
       @endif 
	   
	   <div class="col-md-4 warehouse_ops" style="display:none;">
         <div class="position-relative form-group">
          <label  class="font-weight-bold mb-2" for="customer_type" class=""> Warehouse: </label>
           <select class="mb-2 form-control" name="warehouse" id="warehouse" ></select> 
		 </div>      <!--position-relative form-group-->
	    </div>
	   
	   <div class="col-md-4">
		<div class="position-relative form-group" id="customer_div">
		 <label  class="font-weight-bold ml-2" for="customer_type" class="">Customer:</label>
		  <select required class="mb-2 form-control" name="customer_id" id="customer_add"> 
			</select>
		 </div>     <!--position-relative form-group-->
	   </div>
	   
	   <div id="manufacture_w" style="display:none">
	    <input  maxlength="120" name="warehouse" id="warehouse" type="hidden" class="form-control" value="1" autocomplete="off" required>
         </div>
	 
	   <div class="col-md-4" id="hide_tin">
		<div class="position-relative form-group">
		 <label class="font-weight-bold ml-2"  for="" class="">Tin No: </label>
		    <input  maxlength="120" readonly name="tin_no" id="tin_no"  type="text" class="form-control" value="" autocomplete="off">
			<input name="tin_no" id="tin_no1"  type="hidden" class="form-control" value="" onkeypress="return this.value.length < 15;" oninput="if(this.value.length>=15) { this.value = this.value.slice(0,15); }" autocomplete="off"/>
		</div>    <!--position-relative form-group-->
	  </div>

	  <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <select class="mb-2 form-control" name="vat_flagllllll" id="vat_flag" required>  
			   <option value=""></option>
			  <option value="0">Without VAT</option>
			  <option value="1">With VAT</option> 
		    </select>
		 </div>
	    </div> 
	  
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input required maxlength="100" name="comment" id="comment"  type="text" class="form-control" value="" autocomplete="off" >
		 <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
			<input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>
		 	 <input  maxlength="120" name="order_typehidden" id="order_type" type="hidden" class="form-control" value="1" autocomplete="off" required>
		  	<input  maxlength="120" name="updated_id" id="updated_id" type="hidden" class="form-control" value="" autocomplete="off" required>
	    	<input  type="hidden" id="company_order_number" name="company_order_number" class="form-control" value="{{$last_code}}" autocomplete="off" >
	  
		</div>       <!--position-relative form-group-->
	  </div>	
	 </div>        <!--form-group row-->
	   
    <!--  add row --> 
     <section>    
     <!--for distributor-->  
	
	<div class="panel panel-footer" style="width: 100%;">
	 <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	
       <table class="table table-bordered" id="myTable" style="width:100%; overflow-x: auto; ">
        <thead>
         <tr> 
		   <th style="min-width:357px; text-align: center;">Material </th>
		   <th style="min-width: 140px; text-align: center;">UOM</th>
		   <th  id="qty">Qty</th>
		   <th style="min-width: 100px; text-align: center;">Unit Price</th> 
		   <th style="text-align: center;">Discount</th>
		   <th style="min-width: 120px; text-align: left;">Vat</th>
		   <th style="text-align: center;">Excise</th>
		   <th style="min-width: 120px; text-align: center;">Total</th>    
			<th  style="width:4%;"> </th>
		</tr>
	   </thead>

	  		
	   <tbody id="dynmic_row">
		<tr id="row_1">
		<td style="max-width:357px;" id="mitem_1">
		    <select type="text" id="get_material_1" name="material_name[]" class="form-control mat" >
			<option value=""></option>
			@foreach($material as $material_name)
			<option value ="{{$material_name->id}}">
			{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			@endforeach
		    </select>

			<input autocomplete="off" value=""  id="get_brand_1" type="hidden" name="brand[]" class="form-control brand">
			<input autocomplete="off" value=""  id="get_material_category_1" type="hidden" name="material_category[]" class="form-control material_category">
			<input autocomplete="off" value=""  id="base_uom_1" type="hidden" name="base_uom[]" class="form-control base_uom">
		</td>
									
		<td id="uitem_1" >
			<select  id="uom_1" name="uom[]" class="form-control uom" >
			<option value=""></option>
			</select>
		</td>
			
		<td id="qitem_1">
			<input  value="" id="orderqty_1" type="text" name="quantity[]" class="form-control quantity get_qty" autocomplete="off" >

			<input autocomplete="off" id="rowm_1" type="hidden" name="rowm[]" value="1" class="form-control rowm" required>
		</td>
		
		<td id="pitem_1">
			<label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="lprice_1" for="comment"></label>
			<input  value=""  id="price_1" type="hidden" name="price[]" class="form-control price" autocomplete="off">
		  
			<input autocomplete="off" value=""  id="packing_size_1" type="hidden" name="packing_size[]" class="form-control packing_size">
			
			<input autocomplete="off" value=""  id="begpacking_size_1" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
		</td>
									
		<td id="ditem_1">
			<label   class="ldiscount font-weight-bold ml-2 " id="ldiscount_1" for="comment"></label>
			<input value="" id="discount_1" type="hidden" name="discount[]" class="form-control discount" autocomplete="off">
			<input value="" id="discount_id1" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
			<input value="" id="discount_type1" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">
		</td>
			
		<td id="vitem_1">
			<label  class="lvat font-weight-bold ml-2" id="lvat_1" for="comment"></label>
			<input value=""  id="vat_1" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			<input autocomplete="off" value="1"  id="isvat_1" type="hidden" name="isvat[]" class="form-control isvat" required=""> 
		</td>
			
		<td id="eitem_1">
			<label   class="lexcise font-weight-bold ml-2 " id="lexcise_1" for="comment"></label>
			<input value="" readonly id="excise_1" type="hidden" name="excise[]" class="form-control excise" autocomplete="off">
		   
			<input value="0" readonly id="isexcise_1" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off">
		   
			<input value=""  id="net_amount_1" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">
		</td>
									
		<td id="titem_1">
			<label   class="ltotal font-weight-bold ml-2 " id="ltotal_1" for="comment"></label>
			<input value=""  id="total_1" type="hidden" name="total[]" class="form-control total" autocomplete="off">
			<input value="" id="gross_1" type="hidden" name="gross[]" class="form-control gross" autocomplete="off">
		</td>
			
		<td>
			<button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,1)">
			  <i class="fa fa-trash" aria-hidden="true" ></i>
			</button>
		</td>
		</tr>
		</tr>
	   </tbody>
	   </table>
				 
	    <td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow" id="sales_order_addrow">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i>  ADD
			</button>
		</td>
   	  </div> 
			 
	<!--for return order-->		 
	  <div id="return_table" style="display:none;" class="panel panel-footer">
	   <table class="table table-bordered" id="myTable1">
		<thead>
		 <tr>
		   <th style="width:25%; text-align: center;">Material </th>
		   <th style="width:10%; text-align: center;">UOM</th>
		   <th style="width:10%; text-align: center;">Qty</th>
		   <th style="width:10%; text-align: center;">Unit Price</th>
		   <th style="width:15%; text-align: center;">Return Type</th>
		   <th style="width:115%; text-align: center;">Return Reason</th>
		   <th style="width:15%; text-align: center;">Total</th>     
		   <th>Action</th>
		 </tr>
		</thead>
							
		<tbody id="dynmic_row1">
		 <tr id="row_1">
		   <td style="width: 15%;" id="mitem_1" >
			<select type="text" id="orderget_material_1" name="material_name1[]" class="form-control order_material">
			<option value=""></option>
			@foreach($material as $material_name)
			<option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			@endforeach
			</select>
		   </td>
		   <td id="uitem_1" style="width: 11%;">
			<select  id="orderuom_1" name="uom1[]" class="form-control">
			<option value=""></option>
			</select>
		   </td>
		   <td id="qitem_1">
		    <input  value="" id="qty_1" type="text" name="quantity1[]" class="form-control quantity order_get_qty" autocomplete="off">
		   </td>
									
		   <td id="pitem_1">
			<label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="orderlprice_1" for="comment">    
		    </label>
			<input  value=""  id="orderprice_1" type="hidden" name="price1[]" class="form-control price" autocomplete="off">
			<input autocomplete="off" value=""  id="opacking_size_1" type="hidden" name="opacking_size[]" class="form-control opacking_size">
									
			<input autocomplete="off" value=""  id="obegpacking_size_1" type="hidden" name="obegpacking_size[]" class="form-control obegpacking_size">
		   </td>
									
		   <td style="width: 15%;" id="rtitem_1">
		    <select type="text" id="return_type_1" name="return_type[]" class="form-control">
            <option value=""></option>									
			<option value="1">Good Return</option>
			<option value="2">Bad Return</option>
			</select>
		   </td>
		  							
		   <td style="width: 15%;" id="ritem_1">
			<select type="text" id="resion_type_1" name="resion[]" class="form-control"> 
			<option value=""></option>
			</select>
		   </td>
									
		   <td id="titem_1">
			<label   class="ltotal font-weight-bold ml-2 " id="orderltotal_1" for="comment"></label>
			<input value=""  id="ordertotal_1" type="hidden" name="total1[]" class="form-control total" autocomplete="off">
			<input value="" id="gross_1" type="hidden" name="gross1[]" class="form-control gross" autocomplete="off">
		   </td>
		   <td>
			<button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this,1)">
			<i class="fa fa-trash" aria-hidden="true"></i>
			</button>
		   </td>
		   </tr>
		   </tr>
		</tbody>
	   </table>
				        
		   <td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow" id="return_order_addrow">
				<i class="fa fa-plus  text-white " aria-hidden="true" ></i>  ADD
			</button>
		   </td>
      </div>     <!--panel panel-footer-->
			       

   <!-- hidden fielde-->
		<input value="" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">
		
		<input value="" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control" autocomplete="off">
		
		<input value="" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control" autocomplete="off">
		
		<input value="" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control" autocomplete="off">

		<input value="" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control" autocomplete="off">
		
		<input value="" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control" autocomplete="off">
		
		<input value="" id="excise_amount_totali" type="hidden" name="excise_amount_totali" class="form-control" autocomplete="off">

		<input  maxlength="120" name="discount_header_id" id="discount_header_id"  type="hidden" class="form-control" value="" autocomplete="off" required>

		<input  maxlength="120" name="discount_on_header" id="discount_on_header"  type="hidden" class="form-control" value="" autocomplete="off" required>

	 </section>       
              
    <!--  End add row -->	
	
		<div class="full-width-box">    
		<table class="table auto-width-table  table-bordered float-right">
		  
			@php
			$space=" ";
			@endphp
		 <tr>
		 <td  class="bg-faded text-left">
		  	<strong>Gross Amount: {{$space}} ({{$login_user->currency_notation}})</strong>
		 </td>
				            
		 <td id="" class="font-weight-bold text-right"> 
		    <span class="font-weight-bold" id="gross_amount_total">0.00</span>
		 </td>
		 </tr>
				        
		 <tr id="tr_vat">
		 <td  class="bg-faded text-left">
		 <strong>VAT Amount: {{$space}} ({{$login_user->currency_notation}})</strong>
		 </td>
		 		            
		 <td id="" class="bg-white font-weight-bold text-right"> 
		    <span class="font-weight-bold"  id="vat_amount_total">0.00 </span>
		 </td>
		 </tr>
		 <tr id="tr_excise">
		 <td class="bg-faded text-left">
		   	<strong>Excise:{{$space}}  ({{$login_user->currency_notation}})</strong>
		 </td>
		 <td id="" class="bg-white font-weight-bold text-right"> 
		    <span class="font-weight-bold"  id="excise_amount_total">0.00</span>
		 </td>
		 </tr>
		 <tr id="tr_discount">
		 <td class="bg-faded text-left">
		   	<strong>Discount:{{$space}}  ({{$login_user->currency_notation}})</strong>
		 </td>
		             
		 <td class="bg-white font-weight-bold text-right">  
		   	<span class="font-weight-bold" id="discount_amount_total">0.00</span>
		 </td>
		 </tr>
    
	     <tr id="tr_net">
		 <td class="bg-faded text-left">
		   	<strong>Net Amount:{{$space}}  ({{$login_user->currency_notation}})</strong>
		 </td>
				            
		 <td id="" class="bg-white font-weight-bold text-right"> 
		    <span class="font-weight-bold" id="net_amount_total">0.00</span>
		 </td>
		 </tr>
						
		 <tr>
		 <td class="bg-faded text-left">
		   	<strong>Order Value: {{$space}} ({{$login_user->currency_notation}})</strong>
		 </td>
		 <td id="" class="bg-white font-weight-bold text-right">  
		   	<span class="font-weight-bold" id="invoice_amount_total">0.00 </span>
		 </td>
		 
		 </tr>
		</table>
		</div>
       <center>
        <div class="col-md-5 ml-5"></div>
		    @if(request()->route('id'))
			
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
						
			@endif
			  <a href="{{route('return_order_list')}}" class="mt-3 btn btn-danger ml-2 btn-secondary  btn-lg">Cancel</a>   
		</center>
      </form>
     </div>       <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->.
 </div>     <!--app-main__inner-->
                
@include('theme_layout/footer')
<script>
    var companyVat = {{ Session::get('company_vat') }};
</script>   

<script>

    var jq = $.noConflict();
	function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
    jq(document).ready(function(){

		
	 jq("#back").click(function(){
		   window.history.back();
	 })
	$('#distribution_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#distibutor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouses_hidden_store').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#orderget_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$("#get_material_1").prop("disabled", true);
	 /* THIS IS FOR ROLE */
	 
	$("#warehouse").change(function(){
		
	var order_type = jq('#order_type').val();

	if(order_type == '1'){
		
		jq('#dynmic_row').empty();

	}else{

		jq('#dynmic_row1').empty();
		
	}


	$(".addRow").removeAttr('disabled');

	$("#gross_amount_total").html("0.00");
	$("#vat_amount_total").html("0.00");
	$("#excise_amount_total").html("0.00");
	$("#discount_amount_total").html("0.00");
	$("#net_amount_total").html("0.00");
	$("#invoice_amount_total").html("0.00");


	if(order_type == '1'){

		$("#sales_order_addrow").click();

	}else{

		$("#return_order_addrow").click();

	}
	 
	});
   	
	//@if($role->is_route_access==1)
	//  var distribution_type = $('#distribution_type').val();
	//    get_distributer_customer(distribution_type); 
	//	var distributer_id = $('#distributors').val();
	//    get_warehouse(distributer_id); 
	//	jq('.distributer_div').show();
	//	  jq('#manufacture_w').empty();
	//	  jq('.warehouse_ops').show();
	//	  jq('#distribution_type2').hide();
	 
//	@endif

$('#vat_flag').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	$("#vat_flag").change(function(){
		var vat_flag = $('#vat_flag').val();
		 $('#vat_flag_store').val(vat_flag);
		
	 
		if(vat_flag == '1') {
			$('#session_vat').val(companyVat);
		} else {
			$('#session_vat').val(0);
		}
			$("#vat_flag").prop('disabled', true); 
	        //$("#get_material_1").prop("disabled", false);
		   $(".addRow").removeAttr('disabled');
		  jq('#dynmic_row').empty();
		  $("#sales_order_addrow").click();
	    //  document.getElementById("distributor").val = distribution_type;
        //  document.getElementById("distributor").disabled = true;

	 });  
	
	$("#distribution_type").change(function(){
	  var distribution_type = $('#distribution_type').val();
 
	    get_seles_direct_customer_return_list(distribution_type);
	  if(distribution_type !='')
	   {
		  jq('#warehouses_hidden').show(); 
		   jq('.distributer_div').hide();	 	 
          // get_customer(distribution_type);
		      jq('#hide_tin').hide(); 
	         jq('#hide_tin').empty();	
		   jq('.warehouse_ops').empty();
		//   $(".addRow").removeAttr('disabled');
		 //  jq('#dynmic_row').empty();
		  // $("#sales_order_addrow").click();
	      // document.getElementById("distributor").val = distribution_type;
          // document.getElementById("distributor").disabled = true;
  
	   }
	   else
	    {
        //   get_distributer_customer(distribution_type);  
		   jq('#manufacture_w').empty();
		   jq('.warehouse_ops').show();
		    jq('#warehouses_hidden').hide();
		  jq('#warehouses_hidden').empty();	
		 
	    }	
         
   });
   
    	 

     function get_seles_direct_customer_return_list(distribution_type){
	    jq.ajax({
         url: "{{ URL('get_seles_direct_customer_return_list/') }}" +"/" +distribution_type,
         type:"GET",
         success:function(respons){			 
            jq('#customer_add').html(respons); 
			$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#customer_add')[0].sumo.reload();          
         }
        });
       }

  
   
	
   
	$("#customer_add").change(function(){
	var customer_add = jq('#customer_add').val();
	
	$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#customer_add')[0].sumo.reload();
	//alert(customer_add);
	get_customer_tin(customer_add);
	 
   });
   $("#warehouse").change(function(){
       var warehouse = $('#warehouse').val();
	   get_distributer_base_customer(warehouse);
   });
      
	
	jq("#order_type").change(function(){
    var order_type = jq('#order_type').val();
	get_return_code(order_type);
    document.getElementById("order_typehidden").value = order_type;
    document.getElementById("order_type").disabled = true;
   //get_customer_tin(customer_add);
			
	if(order_type=='2')
	{
		jq('#distributor_table').hide();
		jq('#return_table').show();
		jq('#tr_vat').hide();
		jq('#tr_discount').hide();
		jq('#tr_net').hide();
		jq('#tr_excise').hide();
		jq('.order_material').attr("required","required");
		jq('.order_get_qty').attr("required","required");
		
		jq('.mat').removeAttr('required'); 
		jq('.get_qty').removeAttr('required');
		
		
	}
    if(order_type=='1')
	{
		jq('#distributor_table').show();
		jq('#return_table').hide();
		jq('#tr_vat').show();
		jq('#tr_discount').show();
		jq('#tr_net').show();
		jq('#tr_excise').show();
		jq('.mat').attr("required","required");
		jq('.get_qty').attr("required","required");
		
		jq('.order_material').removeAttr('required'); 
		jq('.order_get_qty').removeAttr('required'); 
	}
 });
		
function get_customer(distribution_type)
{
	  jq.ajax({
      url: "{{ URL('order_get_customer/') }}"+"/" +distribution_type,       
      type:"GET",
      success:function(respons)
      {
	    if(respons)
		{	
			jq('#customer_add').html(respons);
			$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#customer_add')[0].sumo.reload();  
			
		}
     }
  });
}
function get_distributer_base_customer(distribution_id)
{
	  jq.ajax({
      url: "{{ URL('order_distributer_base_customer/') }}"+"/" +distribution_id,       
      type:"GET",
      success:function(respons)
      {
	    if(respons)
		{	
			jq('#customer_add').html(respons);
			$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#customer_add')[0].sumo.reload();  
			
		}
     }
  });
}
function get_distributer_customer(distribution_type)
{
	 
	  jq.ajax({
      url: "{{ URL('get_all_distributer_customer/') }}"+"/" +distribution_type,       
      type:"GET",
      success:function(respons)
      {
		 
	    if(respons)
		{	
			
		jq('#distibutor').html(respons);
		jq('.distributer_div').show();
		$('#distibutor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#distibutor')[0].sumo.reload();
        		 
			
		}
     }
  });
 }
function get_return_code(order_type){
	  jq.ajax({
      url: "{{ URL('get_return_code/') }}"+"/" +order_type,       
      type:"GET",
      success:function(respons){
      
	    if(respons){
			
		   jq('#code').text("Order No:  #"+respons);
		   jq('#company_order_number').val(respons);
		}
     }
  });
}

function get_customer_tin(customer_add){

	jq.ajax({
    url: "{{ URL('order_get_customer_tin/') }}"+"/" +customer_add,       
    type:"GET",
    success:function(respons){
    
            if(respons){
			
				jq('#tin_no').val(respons);
				jq('#tin_no1').val(respons);
				
			}
         
          }
       });
     }
 function get_manufacturer_warehouse(distribution_type){
    
	jq.ajax({
     url: "{{ URL('order_manufacturer_warehouse/') }}"+"/" +distribution_type,       
     type:"GET",
     success:function(respons){
    
            if(respons){
			
				jq('#warehouse').html(respons);
				$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#warehouse')[0].sumo.reload(); 
			}
          }
       });
     }
 function get_warehouse(distributer_id){
 //alert(customer_add);
	jq.ajax({
    url: "{{ URL('order_get_warehouse/') }}"+"/" +distributer_id,       
    type:"GET",
    success:function(respons){
           
            if(respons){
			
				jq('#warehouse').html(respons);
				$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#warehouse')[0].sumo.reload(); 
			}
          }
       });
     } 
});


<!--row calculation-->
jq('tbody').delegate('.quantity','focusout',function(){

     jq('#img').show();
	 var gst=0;
	 var exc=0;
	 var per=100;
     var tr=jq(this).parent().parent();
     let quantity=tr.find('.quantity').val();
	var discount_for="";
	var begpacking_size1=tr.find('.begpacking_size').val();

	tr.find('.quantity').prop('readonly', true);

	/* This section for discount */
	var dmaterial_id=tr.find('.get_material').val();
	var dbrand_id=tr.find('.brand').val();
    var dcategory_id=tr.find('.material_category').val();
	var customer_type=$('#distribution_type').val();
	var value=tr.find('.rowm').val();
	
	var discount_header_id=$('#discount_header_id').val();
	if(customer_type==1)
	  {
		discount_for=4;
		
	}else{
		discount_for=1;
		
	  }
	   
	/* End discount section */ 
	
	if(quantity==''){
       
         reset_value();
		  function reset_value(){
		  tr.find('.total').val('');
          tr.find('.gross').val('');
          tr.find('.excise').val('');
	      tr.find('.vat').val('');

		  tr.find('.discount').val('');
		  tr.find('.discount_id').val('');
		  tr.find('.discount_type').val('');

		  tr.find('.ltotal').text('');
		  tr.find('.ldiscount').text('');
		  tr.find('.lprice').text('');
          tr.find('.lvat').text('');
		  tr.find('.lexcise').text('');
		  tr.find('.lnet_amount').text('');
		  tr.find('.packing_size').text(begpacking_size1);
		 //tr.find('.price').val('');
		 
	}
		
}
else
{     

	    var isvat=tr.find('.isvat').val();
		var isexcise=tr.find('.isexcise').val();
		
		if(isvat==1){
		
			gst = jq('#session_vat').val();
		}
		
		if(isexcise!=0){
		
			exc=isexcise;
		}

    	var price=tr.find('.price').val();

		const options = { 
			  minimumFractionDigits: 2,
			  maximumFractionDigits: 2 
			};
		   const formatted = Number(price).toLocaleString('en', options);
			tr.find('.lprice').text(formatted);

			/* Getting total */ 

    	   var total=(quantity*price);
           var discount_applied_on = jq('#discount_applied_on').val();

		    var base_uom=tr.find('.base_uom').val();
        	var uom=tr.find('.uom').val();
    
			if(base_uom==uom){
             }else{
				/* get_discount(dmaterial_id,dbrand_id,dcategory_id,discount_for,quantity,value); */
              }
		
	   /* This section for discount */
	    

		async  function  get_discount(dmaterial_id,dbrand_id,dcategory_id,discount_for,quantity,value){

		  await jq.ajax({
				url: "{{ URL('company_get_discount/') }}"+"/" +dmaterial_id+'/'+dbrand_id+"/" +dcategory_id+'/'+discount_for+'/'+quantity,
				type:"GET",
				success:function(respons){
                     var result=respons.split("-");
					 tr.find('.discount').val(result[2]);
					 tr.find('.discount_id').val(result[0]);
					 tr.find('.discount_type').val(result[1]);

					
					}
				});
		}


		setTimeout(function(){
            
          var discount_value=tr.find('.discount').val();
		  
		  var discount_type=tr.find('.discount_type').val();
	      
          if(discount_applied_on==2)
		    {
				var final_total;
				if(discount_type==1){
					
                      final_total=  discount_value*total/100;
                     total=total-final_total;
                   }else if(discount_type==2){
                          final_total=  discount_value;
                         total=total-final_total;
                     }

                    if(final_total){
						var ldiscount = final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");
					}else{
						ldiscount=0;
					}
                     
					var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

                     tr.find('.ltotal').text(total_value1);
                     tr.find('.ldiscount').text(ldiscount+'.00');
					 tr.find('.total').val(total);
					 tr.find('.discount').val(final_total);
			}
			/* else if(discount_applied_on==1)
			{
               if(discount_type==1){
						var final_total=  discount_value*total/100;
				    	var dtotal=total-final_total;
				  }else if(discount_type==2){
                      var final_total=  discount_value;
					  var dtotal=total-final_total;

			     }

			     if(final_total){
						var ldiscount = final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");

					}else{
						ldiscount=0;
					}
                     
                  var total_value1 = dtotal.toLocaleString(
					   undefined, 
					   { minimumFractionDigits: 2 }
					   );

					tr.find('.ltotal').text(total_value1);
					tr.find('.ldiscount').text(ldiscount+'.00');
					tr.find('.total').val(dtotal);
					tr.find('.discount').val(final_total);

			} */else{

                    var total_value1 = total.toLocaleString(
						undefined, 
						{ minimumFractionDigits: 2 }
						);
                     tr.find('.ltotal').text(total_value1);
					 tr.find('.total').val(total);
					 tr.find('.ldiscount').text('0.00');

			}
         
					var vat=(total*gst/per);
					var excise=(total*exc/per);
					var net_amount=total-(vat+excise);

					tr.find('.net_amount').val(net_amount);
					tr.find('.excise').val(excise);
					tr.find('.total').val(total);
					tr.find('.vat').val(vat);
						
					var gross=(quantity*price);

					var gross_value1 = gross.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 });
					
					var vat_value1 = vat.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);
					
					tr.find('.gross').val(gross);
					
					<!--for lebel -->
					tr.find('.lvat').text(vat_value1);

					var excise_value1 = excise.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);
					
		           tr.find('.lexcise').text(excise_value1);

			}, 1000);
       
		/* End discount section */ 

          /* Calculation of alt pack size */ 
		  var actual_alt_packing_size=(quantity*begpacking_size1);

	    	var order_type = jq('#order_type').val();
			 if(order_type=='1'){
				
				tr.find('.packing_size').val(actual_alt_packing_size);
			}
			 else{
				 tr.find('.opacking_size').val(actual_alt_packing_size);
			 }
		
		/* End Calculation of alt pack size */ 

		
		}
		
		setTimeout(function(){
			tr.find('.quantity').prop('readonly', false);
			jq('#img').hide();
		    calculate();  
		}, 1000);

    });
	
<!-- reset value-->
	
	
<!--total calculation-->
   function calculate(){
	 var ftotal=0;
	 var fnet_total=0;
	 var fvat=0;
	 var fgross=0;
	 var fexcise=0;
	 var fprice=0;
	 let ldisc=0;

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


   <!-- total discount-->
   setTimeout(function(){
   jq('.discount').each(function() {
   let discount=jq(this).val()-0;
   ldisc+=discount;
   });
   let  total_disc = ldisc.toLocaleString(
   undefined, 
     { minimumFractionDigits: 2 }
    );
	

   document.getElementById("discount_amount_total").innerHTML  = total_disc;
   document.getElementById("discount_amount_totali").value = ldisc;
   }, 200);

  <!-- total Excise-->
        setTimeout(function(){
        jq('.excise').each(function() {
        var excise1=jq(this).val()-0;
        fexcise+=excise1;
     });
   var excise_value = fexcise.toLocaleString(
   undefined, 
   { minimumFractionDigits: 2 });
   document.getElementById("excise_amount_total").innerHTML  = excise_value;
   document.getElementById("excise_amount_totali").value = fexcise;
    }, 200);
			   
   <!-- net total-->
	   setTimeout(function(){
       jq('.net_amount').each(function() {
       var net_total=jq(this).val()-0;
       fnet_total+=net_total;
		});
	   var net_total_value = fnet_total.toLocaleString(
       undefined, 
       { minimumFractionDigits: 2 });
       document.getElementById("net_amount_total").innerHTML  = net_total_value;
       document.getElementById("net_amount_totali").value = fnet_total;
       }, 200);
				
  <!-- vat total-->
   setTimeout(function(){
   jq('.vat').each(function() {
   var vat_total=jq(this).val()-0;
   fvat+=vat_total;
	});
	 var vat_value = fvat.toLocaleString(
     undefined, 
     { minimumFractionDigits: 2 });
     document.getElementById("vat_amount_total").innerHTML  = vat_value;
     document.getElementById("vat_amount_totali").value = fvat;
     }, 200);
				
<!-- gross total-->
	setTimeout(function(){
    jq('.gross').each(function() {
    var gross_total=jq(this).val()-0;
    fgross+=gross_total;
	});
   var gross_value = fgross.toLocaleString(
   undefined, 
   { minimumFractionDigits: 2 });
   document.getElementById("gross_amount_total").innerHTML  = gross_value;
   document.getElementById("gross_amount_totali").value = fgross;
}, 200);     

<!-- price total-->
   setTimeout(function(){
   jq('.price').each(function() {
   var price_total=jq(this).val()-0;
   fprice+=price_total;
});
 
 var _value = fgross.toLocaleString(
 undefined, 
 { minimumFractionDigits: 2 });
 
 document.getElementById("price_amount_totali").value = fprice;
 }, 200);  				
} 

<!--end calculation	-->	
<!--add row	-->	
	var i=0;


    jq('.addRow').on('click',function(){
		
	i++;
    addRow(i);
  });
	

<!--getting material of first row-->		
	$('#get_material_0').change(function(){

	

		var row=0;
		reset_value1(row);
        calculate(); 
    var material_id1 =  jq('#get_material_0').val();
	var order_type = jq('#order_type').val();
	
	if(order_type!=''){
	  
		get_material_details(material_id1,row);
		is_vat(material_id1,row);
		is_excise(material_id1,row);
		setTimeout(function(){
		var uom_id =  jq('#uom_0').val();     
		get_material_price(uom_id,material_id1,row);
		get_material_alt_packing_size(uom_id,material_id1,row);
		}, 1000);
	}
	else{
		Swal.fire({
				  icon: 'error',
				  title: 'Select Order Type!',
				})
		 
	}
    
 });
	 
	 
 <!--getting for order material of first row-->		
	$('#orderget_material_0').change(function(){
		 var material_id1 =  jq('#orderget_material_0').val();
	     var row=0;
		 get_material_details(material_id1,row);
		 setTimeout(function(){
         var uom_id =  jq('#orderuom_0').val();  
         get_material_price(uom_id,material_id1,row);
		 get_material_alt_packing_size(uom_id,material_id1,row);
     }, 1000);
	  
	   reset_value1(row);
	   calculate(); 
    });
	 
<!--getting material of first row-->		 
	 jq('#uom_0').change(function(){
	var row=0;
   	var uom_id =  jq('#uom_0').val();
    var material_id =  jq('#get_material_0').val();
    get_material_price(uom_id,material_id,row);
	get_material_alt_packing_size(uom_id,material_id,row);
    reset_value1(row);
    calculate(); 
   });
			 
<!--getting order material of first row-->		 
	 jq('#orderuom_0').change(function(){
	 var row=0;
     var uom_id = jq('#orderuom_0').val();
     var material_id =  jq('#orderget_material_0').val();
     get_material_price(uom_id,material_id,row);
	 get_material_alt_packing_size(uom_id,material_id,row);
     reset_value1(row);
	 calculate(); 
   });
	
	<!--getting return type-->
   
   jq('#return_type_0').change(function(){
   var return_type =  jq('#return_type_0').val();
   var row=0;
  // alert(return_type);
  get_resion(return_type,row);
 });		 
 
    function addRow(value){
       var pricing_for='';
	   var keyaccount_cust='';
		var customer_type=$('#distribution_type').val();
		if(customer_type==1)
		{
			pricing_for=2;
			keyaccount_cust=$('#customer_add').val();
			    $('#customer_add').change(function(){
				 keyaccount_cust=$('#customer_add').val();
		     	
				});
		}else{
			pricing_for=4;
			
			var route_wise_cust=$('#customer_add').val();
			if(route_wise_cust){
				/* get_route_cust(route_wise_cust); */
			}
		}

 

      var trm='<tr id="row_'+value+'">'+
        '<td style="max-width:357px;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""> <input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category"><input autocomplete="off" value=""  id="base_uom_'+value+'" type="hidden" name="base_uom[]" class="form-control base_uom"></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control uom"><option value=""></option></select> </td>'+
		
        '<td id="qitem_'+value+'"><input  type="text" value="" id="orderqty_'+value+'" name="quantity[]" class="form-control quantity" autocomplete="off" required=""><input autocomplete="off" id="rowm_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control rowm" required=""></td>'+
		
        '<td id="pitem_'+value+'"><label style="max-width: 100px;"  class="lprice font-weight-bold ml-2 " id="lprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price" autocomplete="off"><input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"></td>'+
		
         ' <td id="ditem_'+value+'"><label  style="max-width: 100px;" class="ldiscount font-weight-bold ml-2 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount" autocomplete="off"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"></td>'+
		
		
		'<td id="vitem_'+value+'" style="max-width: 129px;"><label style="max-width: 100px;"  class="lvat font-weight-bold ml-2" id="lvat_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" autocomplete="off" required=""> <input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
		
		'<td id="eitem_'+value+'"><label style="max-width: 100px;" class="lexcise font-weight-bold ml-2 " id="lexcise_'+value+'" for="comment">     </label><input value="" readonly id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise" autocomplete="off" required=""> <input value="" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off" required=""> <input readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" autocomplete="off" class="form-control net_amount"></td>'+
		
		
        ' <td id="titem_'+value+'" style="max-width: 132px;"><label  style="max-width: 100px;" class="ltotal font-weight-bold ml-2 " id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross" autocomplete="off"></td>'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(trm);
	 
	
	
  	  
		
		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		    $('#get_material_'+value+'').change(function(){
				var pricing_for='';
		    	var keyaccount_cust=0;
				var route_wise_cust=0;
				var customer_type=$('#distribution_type').val();
				if(customer_type==1)
				{
					
					pricing_for=2;
					route_wise_cust=$('#customer_add').val();
						
						
				}else{
					pricing_for=4;
					
					
					 keyaccount_cust=$('#customer_add').val();
					
				}
				
			var material_id =  jq('#get_material_'+value+'').val();
		
		    get_material_details(material_id,value);
			is_vat(material_id,value);
			is_excise(material_id,value);
			setTimeout(function(){
            var uom_id =  jq('#uom_'+value+'').val();  
			if(pricing_for==4){
				get_material_price(uom_id,material_id,value,pricing_for,keyaccount_cust);
			}else{
				get_material_price(uom_id,material_id,value,pricing_for,route_wise_cust);
			}
			
			get_material_alt_packing_size(uom_id,material_id,value);
            }, 1500);
			 reset_value1(value);
		     
		     calculate();
		  });
			 
			 <!--getting for order material uom-->	
		     $('#orderget_material_'+value+'').change(function(){
			 var material_id =  jq('#orderget_material_'+value+'').val();
			  //alert(material_id+' '+value);
			 get_material_details(material_id,value);
			 setTimeout(function(){
             var uom_id =  jq('#orderuom_'+value+'').val();  
             get_material_price(uom_id,material_id,value);
			 get_material_alt_packing_size(uom_id,material_id,value);
              }, 1000);
			 reset_value1(value);
			     
			  calculate();
		     });
			 
			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){

				var pricing_for='';
		    	var keyaccount_cust='';
				var route_wise_cust='';
				var customer_type=$('#distribution_type').val();
				if(customer_type==1)
				{
					pricing_for=2;
				
					route_wise_cust=$('#customer_add').val();
						
				}else{
					pricing_for=4;
					 
					keyaccount_cust=$('#customer_add').val();
					
				}

		     var uom_id =  jq('#uom_'+value+'').val();
			 var material_id =  jq('#get_material_'+value+'').val();

			 if(pricing_for==4){
				 get_material_price(uom_id,material_id,value,pricing_for,keyaccount_cust);
			   }else{
				 get_material_price(uom_id,material_id,value,pricing_for,route_wise_cust);
			   }

			/*  get_material_price(uom_id,material_id,value); */
			 get_material_alt_packing_size(uom_id,material_id,value);
			 reset_value1(value);
			 
			 calculate(); 
			 });
			 
			 <!--getting material price for order-->	
			 jq('#orderuom_'+value+'').change(function(){
		     var uom_id =  jq('#orderuom_'+value+'').val();
			 var material_id =  jq('#orderget_material_'+value+'').val();
			 get_material_price(uom_id,material_id,value);
			 get_material_alt_packing_size(uom_id,material_id,value);
			 reset_value1(value);
			
			 calculate(); 
			   
             });
			 
			<!--getting return type-->
			 jq('#return_type_'+value+'').change(function(){
		     var return_type =  jq('#return_type_'+value+'').val();
	         get_resion(return_type,value);
	     });
	 };	

   <!--end add row	-->
   <!--get_material_uom-->
	
function get_material_details(material_id1,row){
     
	jq.ajax({
     url: "{{ URL('company_get_material_detailsUom/') }}"+"/" +material_id1+'/'+row,
     type:"GET",
	 success:function(respons) {
	
	    if(respons){
		
			      
			       jq('#uom_'+row+'').html(respons);
				  
		}
         
          }
       });
     }
	 
	 function is_vat(material_id1,row) {
		 jq.ajax({
		      url: "{{ URL('company_get_material_vat/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons) {
			  
				 document.getElementById('isvat_'+row+'').value =respons;
          }
       });
     }
	 
	function is_excise(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('company_get_material_excise/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons)
          {
				 document.getElementById('isexcise_'+row+'').value =respons;
			
          }
       });
     }
	 <!--get_material_price-->

function get_material_price(uom_id1,material_id1,row,pricing_for,based_on){

	jq.ajax({
    url: "{{ URL('company_get_material_price/') }}"+"/" +uom_id1+'/'+material_id1+'/'+pricing_for+'/'+based_on,       
    type:"GET",
    success:function(respons){
    
    if(respons){
	
		      var price_result=respons.split("-");
		      document.getElementById('price_'+row+'').value =price_result[0];
		  
		  
			  document.getElementById('pricing_plan_applied').value =price_result[1];
			
	    }
         
       }
    });
 }
 
function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_sales_order_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
    success:function(respons){
    
    if(respons){
	
	  var	result=respons.split("-");
		      document.getElementById('begpacking_size_'+row+'').value =result[0];
			  document.getElementById('packing_size_'+row+'').value =result[0];
			  document.getElementById('get_material_category_'+row+'').value =result[1];
			  document.getElementById('get_brand_'+row+'').value =result[2];
			  document.getElementById('base_uom_'+row+'').value =result[3];

		  
			
	    }
         
       }
    });
 }
	
<!--get_material_name-->
function get_material(value){

	  jq.ajax({
      url: "{{ URL('company_get_material/') }}",
      type:"GET",
      success:function(respons){
        if(respons){
		
		        jq('#get_material_'+value+'').html(respons);
						  
				$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#get_material_'+value+'')[0].sumo.reload();
			}

			
      }
   });
 }

 /* async  function  get_discount(dmaterial_id,dbrand_id,dcategory_id,discount_for,quantity,value){
            /* console.log(dmaterial_id+' brand ='+dbrand_id+' cat = '+dcategory_id+' dfor = '+discount_for+' qty= ' +quantity+' value = '+value); 
	await jq.ajax({
		url: "{{ URL('company_get_discount/') }}"+"/" +dmaterial_id+'/'+dbrand_id+"/" +dcategory_id+'/'+discount_for+'/'+quantity,
		type:"GET",
		success:function(respons){

			  var result=respons.split("-");
			  document.getElementById('discount_id'+value+'').value =result[0];
			  document.getElementById('discount_'+value+'').value =result[2];
			  document.getElementById('discount_type'+value+'').value =result[1];

			  console.log('Inner Function');
               
             }
		});
		} */

	 
<!-- reseting Value-->
function reset_value1(row){
    
   
    
    document.getElementById('gross_'+row+'').value ='';
  
	 <!--for lebel-->
	
   
	
	var order_type = jq('#order_type').val();
      if(order_type==''){
        }
       if(order_type=='1'){
             document.getElementById('discount_id'+row+'').value ='';
			  
			  document.getElementById('discount_type'+row+'').value ='';
	   
		   document.getElementById('orderqty_'+row+'').value ='';
		   document.getElementById('price_'+row+'').value ='';
		   document.getElementById('lprice_'+row+'').innerHTML='';
		
		   document.getElementById('ltotal_'+row+'').innerHTML='';
		   document.getElementById('net_amount_'+row+'').value ='';
           document.getElementById('discount_'+row+'').value ='';
		   document.getElementById('vat_'+row+'').value ='';
		   document.getElementById('excise_'+row+'').value ='';
		    document.getElementById('ldiscount_'+row+'').innerHTML=''
            document.getElementById('lvat_'+row+'').innerHTML='';
            document.getElementById('lexcise_'+row+'').innerHTML='';
	   }
	   if(order_type=='2'){
	   
		   document.getElementById('qty_'+row+'').value ='';
		   document.getElementById('orderprice_'+row+'').value ='';
		   document.getElementById('orderlprice_'+row+'').innerHTML='';
		   document.getElementById('ordertotal_'+row+'').value ='';
		   document.getElementById('orderltotal_'+row+'').innerHTML='';
	    }
		
}
			 
	<!--get_resion-->
 function get_resion(get_resion,row){	
 	 
		 jq.ajax({
	     url: "{{ URL('order_get_resion/') }}"+"/" +get_resion,
         type:"GET",
         success:function(respons) {
         
            if(respons){
			
				jq('#resion_type_'+row+'').html(respons);
			}
         
          }
       });
     }		 
	 
 <!-- Deleting row-->
 
 function deleteRow(r,row) {
	 
        if(row==1){
				Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
  
        }
		else
		{
       calculate();
      var i = r.parentNode.parentNode.rowIndex;
	  var order_type = jq('#order_type').val();
	  if(order_type==''){
	    }
	  if(order_type=='1')	 
      document.getElementById("myTable").deleteRow(i);
	  if(order_type=='2')
	  document.getElementById("myTable1").deleteRow(i);
	}
}    
		
</script>	


    

	

