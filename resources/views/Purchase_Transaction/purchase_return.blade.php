@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	<div>  
	  {{ request()->route('id') ? 'Edit ' : 'Add '}} Return Order 
	   
     </div>
    </div> <!-- end page title heading -->
           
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
	 <div class="card-body"><h5 class="card-title"></h5> 
	 <div class="loadering" style="display: none;"></div>
	  <form class="" onsubmit="return checkForm(this);" data-toggle="validator" id="invoiceForm" method="post">
	  {{ csrf_field() }}
	  <div class="form-group row"> 
	  
	  <div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Order Type</label>
			<select class="mb-2 form-control" name="order_type" id="order_type" > 
			        <option value=""></option>  
			     @foreach($supliertype as $supliertype_data)
			        <option value="{{$supliertype_data->id}}">{{$supliertype_data->supplier_type_name}}</option>  
                 @endforeach  
			
            </select>
	    </div>     <!--position-relative form-group-->
	   </div>

	   <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Return Number <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="text" id="" name="" class="form-control" autocomplete="off" value="{{$last_code}}" readonly>
		  <input type="hidden" id="purchase_return_code" name="purchase_return_code" class="form-control" value="{{$last_code}}" autocomplete="off">
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class="">  Return Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="date" id="pu_return_date" name="pu_return_date" class="form-control" autocomplete="off"  >
	    </div>     <!--position-relative form-group-->
	  </div>	
	   @include('Common_dropdown.commonDropdown', ['type' => 'distributor', 'distributordata' => $distibutor])

	   
	  <div class="col-md-4">
		<div class="position-relative form-group">
		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>
		   
		   <select class="mb-2 form-control outlet" name="warehouse" id="warehouse" required >  
		         <option value=""></option>
		       @foreach($warehouse as $warehouse_data) 
				 <option value="{{$warehouse_data->id}}">{{$warehouse_data->warehouse_code}} - {{$warehouse_data->warehouse_name}}</option>
               @endforeach
		   </select> 
		</div>       <!--position-relative form-group-->
	   </div> 
 
	   <div class="col-md-4"  style="display:none" id="supplier1">
		<div class="position-relative form-group"  id="distribution_type1">
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Supplier</label>
			<select class="mb-2 form-control" name="supplier_name" id="supplier_add" > 
			<!-- <option value=""></option>  
			@foreach($supplier_name as $supplier)
			<option value="{{$supplier->id}}" >{{ $supplier->supplier_code}} - {{$supplier->supplier_name}}</option>	
			@endforeach -->
            </select>
	    </div>     <!--position-relative form-group-->
	   </div>
	  
	  <div class="col-md-4"  style="display:none" id="supplier_payment">
		<div class="position-relative form-group">
		 <label class="font-weight-bold ml-2"  for="" class=""> Payment Term<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input  maxlength="120" readonly name="payment_term" id="payment_term"  type="text" class="form-control" value="" autocomplete="off" required>
		   
		   <input name="payment_term1" id="payment_term1"  type="hidden" class="form-control" value=""  required onkeypress="return this.value.length < 15;" oninput="if(this.value.length>=15) { this.value = this.value.slice(0,15); }" autocomplete="off"/>
		   <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
		   <input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>
		</div>    <!--position-relative form-group-->
	   </div>

	   <div class="col-md-4" id="hidden_manufuture" style="display:none" >
		<div class="position-relative form-group"> 
		<label  class="font-weight-bold" for="customer_type" class=""> Manufacturer </label> 

		<input type="text"  class="mb-2 form-control outlet" name="supplier_namea" id="supplier_namea" readonly value="{{isset($supplier_manufacturer->supplier_code) ? $supplier_manufacturer->supplier_code : ''}} - {{isset($supplier_manufacturer->supplier_name) ? $supplier_manufacturer->supplier_name : ''}}">  

		 <input type="hidden" class="mb-2 form-control outlet" name="supplier_namea_id" id="supplier_namea_id" value=" {{isset($supplier_manufacturer->id) ? $supplier_manufacturer->id : ''}}"  >  
		</div>       <!--position-relative form-group-->
	   </div> 
      
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Return Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>
		   
		   <select class="mb-2 form-control outlet" name="return_type" id="return_type_id" required>  
			  <option value=""></option>
			  <option value="1">Good Return</option>
			  <option value="2"> Bad Return</option>
		   </select> 
		</div>       <!--position-relative form-group-->
	   </div>

      <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Delivery Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="date" id="delivery_date" name="delivery_date" class="form-control" autocomplete="off"  >
	    </div>     <!--position-relative form-group-->
	  </div>	
	  
	   <div class="col-md-4 ">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 
		   <input required autocomplete="off" maxlength="200" name="comment" id="comment"  type="text" class="form-control" value=""  >
		  
		</div>     <!--position-relative form-group--> 
	   </div>  
    	   
	 

<!--  add row -->
         <section> 
      
	  <div class="panel panel-footer " >
	  <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	
       <table class="table table-bordered users" id="myTable" >
        <thead>
         <tr>
		 
		   <th  id="mt"style="min-width:350px; text-align: center;">Material</th>
		   <th id="um" style="min-width: 110px; text-align: center;">UOM</th>
		   <th style="min-width: 80px; text-align: center;">Available Stock (Pcs)</th>
           <th id="qt" style="min-width: 90px; text-align: center;">Qty</th>
		   <th style="min-width:90px; text-align: center;">Unit Price</th> 
		   <th style="text-align: center; min-width:90px;">Discount</th>  
		   <th style="min-width: 90px; text-align: left;">Vat</th>
		   <th style="text-align: center; min-width:90px;">Excise</th>
		   <th style="min-width: 110px; text-align: center;">Total</th>     
		   <th id="del"></th>      
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row">
		 <tr id="row_0">
		  <td style="text-align:left;" id="mitem_0" > 
		   <select type="text" style="text-align:left;" id="get_material_0" name="material_name[]" class="form-control get_material"  required="" >
		   </select>

		     <input autocomplete="off" value=""  id="get_brand_0" type="hidden" name="brand[]" class="form-control brand">
			 <input autocomplete="off" value=""  id="get_material_category_0" type="hidden" name="material_category[]" class="form-control material_category"> 

		  </td>
		  <td id="uitem_0">
		   <select style="text-align:left;" id="uom_0" name="uom[]" class="form-control get_uom"> 
		    <option value=""></option> </select> 
		  </td> 
		  <td id="avtem_0">
		   
		      <label  style="text-align:center;"  class=" font-weight-bold ml-2 " id="avuom_0" for="comment"> 
			  </label>
		  </td> 
		  <td id="qitem_0"> 
		   <input autocomplete="off" style="text-align:right;" value=""  id="qty_0" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   <input autocomplete="off" id="rowm_0" type="hidden" name="rowm[]" value="0" class="form-control rowm" required>
		   
		   <input autocomplete="off" id="is_greatter_qty_0" type="hidden" name="is_greatter_qty[]" value="1" class="form-control is_greatter_qty">
		  </td>
		  <td id="pitem_0" style="text-align:right;">
		   <label  style="z-index: 1"  class="lprice font-weight-bold ml-4 " id="lprice_0" for="comment">     </label>
		   <input autocomplete="off" value=""  id="price_0" type="hidden" name="price[]" class="form-control price" required=""> 
		   <input autocomplete="off" value=""  id="packing_size_0" type="hidden" name="packing_size[]" class="form-control packing_size">
		   <input autocomplete="off" value=""  id="begpacking_size_0" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
		  </td>
		  <td id="ditem_0" style="text-align:right;">
		   <label   class="ldiscount font-weight-bold ml-4 " id="ldiscount_0" for="comment">     </label>
		   <input autocomplete="off" value=""  id="discount_0" type="hidden" name="discount[]" class="form-control discount"> 
		   <input value="" id="discount_id0" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off">
			<input value="" id="discount_type0" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off">
		  </td> 
		  <td id="vitem_0" style="text-align: right;">
		   <label  class="lvat font-weight-bold" id="lvat_0" for="comment">     </label>
		   <input autocomplete="off" value=""  id="vat_0" type="hidden" name="vat[]" class="form-control vat" required=""> 
		   <input autocomplete="off" value="0"  id="isvat_0" type="hidden" name="isvat[]" class="form-control isvat" required=""> 
		  </td>
		  <td id="naitem_0" style="text-align:right;">
		   <label class="lexcise font-weight-bold" id="lexcise_0" for="comment">     </label>
		   <input autocomplete="off" value=""  id="excise_0" type="hidden" name="excise[]" class="form-control excise"> 
		   <input value="0" readonly id="isexcise_0" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off">
		  </td>
		  <td id="titem_0" style="text-align:right;">
		   <label   class="ltotal font-weight-bold" id="ltotal_0" for="comment" >     </label>
			<input autocomplete="off" value=""  id="total_0" type="hidden" name="total[]" class="form-control total">
			<input value="" id="gross_0" type="hidden" name="gross[]" class="form-control gross">
			<input autocomplete="off" value="" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="excise_totali" type="hidden" name="excise_totali" class="form-control ">
			<input autocomplete="off" value="" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">
			<input autocomplete="off" value="" id="discount_amount_totali" type="hidden" name="discount_amount_totali" class="form-control ">
		  </td>
									
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
		 </tr> 
		</tbody> 
       </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
      </div>
        </section>
		<!--<input autocomplete="off" value="0" id="check_stock_availbility" type="hidden" name="check_stock_availbility" class="form-control ">-->
<!--  End add row -->	

	  <div class="container " style="width: 100%;">
    
	   <table class="table  table-bordered float-right " style="width: 30%;">
   
		@php
		$space=" ";
		@endphp
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right" id="gross_amount_total">0.00</span>
			</td> 
        </tr>
        <tr>
            <td class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">VAT Amount:{{$space}} ({{$login_user->currency_notation}} )</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;">   
 			 <span class="font-weight-bold ml-1 float-right"  id="vat_amount_total">0.00 </span>
			</td>
        </tr>
	 
        <tr>
            <td class="bg-faded " style=" background-color: #dfe2e8;">
			 <strong class="float-left">Excise:{{$space}}({{$login_user->currency_notation}} )</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;">
			 <span class="font-weight-bold ml-1 float-right" id="excise_total">0.00</span>
			</td> 
        </tr>
		
        <tr>
            <td class="bg-faded" style="width:35%; background-color: #dfe2e8;">
			 <strong class="float-left">Order Value:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
            <td id="" class="bg-white font-weight-bold" style="width: 20%;"> 
			 <span class="font-weight-bold ml-1 float-right" id="invoice_amount_total">0.00 </span>
			</td>
        </tr>
       </table>
					<br><br><br><br><br><br>
					<br><br><br><br><br><br>
	
	  
	  <div class="row ">
       <div class="col-md-5 ml-5">
	   </div>
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('purchase_order_list')}}" class="mt-3 btn btn-danger ml-2  btn-lg">Cancel</a> 
		
	   </div>     <!--row--> 
	  </div>         <!--container--> 
	 </form>
	 </div>     <!--card-body--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')
       

<script> 

   var jq = $.noConflict();
		// function checkForm(form)
		// 	{ 
		// 		form.btnsubmit.disabled = true;
		// 		return true;

		//          var finalqty=0;
	    //            jq('.is_greatter_qty').each(function() {
        //               var count_greatter_qty=jq(this).val()-0;
		// 	          finalqty+=count_greatter_qty;
			 
        //              });

		// 			 if(parseInt(finalqty)<=0)
        //              {
		// 				form.btnsubmit.disabled = true;
		// 		        return true;
		// 			 }else{
		// 				Swal.fire({
		// 					icon: 'error',
		// 					title: 'Material Is Out Of Stock!',
		// 					})
						 
		// 				return false; 

		// 			 } 

		// 	}
   jq(document).ready(function(){
      
	   jq("#back").click(function(){
		   window.history.back();
	   });

    $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#return_type_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	        //   $("#distributor").change(function(){
			// 	  var distibutor_id= jq('#distributor').val();
			// 	  get_outlet_warehouse(distibutor_id);
			 
		    //      });
		   
		    //       @if(count($distibutor)<=1)
		    //         var distibutor_id= jq('#distributor').val();
			// 	 	get_outlet_warehouse(distibutor_id);
		    //       @endif
	  
  $("#order_type").change(function(){
		 
	  var order_type = jq('#order_type').val();
	    // if(order_type==1)
		//  {

		// 	$("#supplier1").hide();
		// 	$("#hidden_manufuture").show();
		// 	$("#supplier_payment").hide();
 
		//  }
		// else
		//  {
			$("#supplier1").show();
			$("#hidden_manufuture").hide();
			$("#supplier_payment").show();
			
		//  }
		 get_supplier_purchase_return(order_type);
		 
	});

	$("#warehouse").change(function(){
		var warehouse = jq('#warehouse').val();
		//  get_material(warehouse,0);
	  
	 }); 
	
	 
	function get_supplier_purchase_return(order_type){
       jq.ajax({
            url:"{{URL('get_supplier_purchase_return/')}}"+"/"+order_type,
			type:"GET",
			success:function(respons){
				jq('#supplier_add').html(respons);
		        $('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		        $('#supplier_add')[0].sumo.reload();
			}
	   });
	}

	$('#return_type_id').change(function(){
        var return_type_id=$('#return_type_id').val();
          get_return_type_material_data(return_type_id);
		//   get_available_stock_material_data(0); 

	});

	function get_return_type_material_data(return_type_id){
			jq.ajax({
			url: "{{ URL('get_return_type_material_data/') }}" +"/" +return_type_id,
			type:"GET",
			success:function(respons){
				
				jq('#get_material_0').html(respons);
			    $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#get_material_0')[0].sumo.reload();
			
			}
			});
		}
		

	function get_outlet_warehouse(distibutor){
	    jq.ajax({
         url: "{{ URL('get_counter_sells_outlet_warehouse_list/') }}" +"/" +distibutor,
         type:"GET",
         success:function(respons){
			 
            jq('#warehouse').html(respons);
		    $('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#warehouse')[0].sumo.reload();
          
         }
        });
       }
	   
     $("#supplier_add").change(function(){
	    var supplier_add = jq('#supplier_add').val();
		$('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#supplier_add')[0].sumo.reload();
		get_supplier_tin(supplier_add);
	 });

  function get_supplier_tin(supplier_add){

	jq.ajax({
    url: "{{ URL('purchaseorder_get_tin_no/') }}"+"/" +supplier_add,       
    type:"GET",
    success:function(respons){
           
            if(respons)
			 {
				jq('#payment_term').val(" ");
			   var result=respons.split("-");
				jq('#tin_no').val(result[0]);
				jq('#tin_no1').val(result[0]);
				jq('#payment_term').val(result[3]+' - '+result[2]);
				jq('#payment_term1').val(result[1]);
			 }
           }
       });
     }
	 
 });

<!--row calculation-->
jq('tbody').delegate('.quantity,.price','keyup',function(){
  $('#submit').prop('disabled', true);

}) 
	jq('tbody').delegate('.quantity,.price','focusout',function(){
		jq('#img').show();
		$('.loadering').show();

		var gst=0;
		var exc=0;
		var per=100;
		var discount_for="";
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
		var begpacking_size1=tr.find('.begpacking_size').val();
        var material_id=tr.find('.get_material').val();
        
	    tr.find('.quantity').prop('readonly', true);
		/* This section for discount */
		var dmaterial_id=tr.find('.get_material').val();
		var dbrand_id=tr.find('.brand').val();
		var dcategory_id=tr.find('.material_category').val();
		var customer_type=$('#order_type').val();
		var value=tr.find('.rowm').val();
		var uom_id=tr.find('.get_uom').val();
			
		if(customer_type==1)
		{
			discount_for=4;
		}else{
			discount_for=1;
		}
		
		

		/* End discount section */
		
		if(quantity=='')
		{
			 
			var order_value=0.00;
			var reset =order_value.toLocaleString(
			 undefined, 
			{ minimumFractionDigits: 2 }
		   );
			 
			reset_value();
				function reset_value(){
				tr.find('.total').val('');
			  
		       document.getElementById("invoice_amount_total").innerHTML=reset;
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
		  

	   /* This section for discount */
	     
		/* async  function  get_discount(dmaterial_id,dbrand_id,dcategory_id,discount_for,quantity,value){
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
		} */


		setTimeout(function(){
            
          var discount_value=tr.find('.discount').val();
		  var discount_type=tr.find('.discount_type').val();
	      
          if(discount_applied_on==2)
		    {
				if(discount_type==1){
					
                     var final_total=  discount_value*total/100;
                     total=total-final_total;
					  
                   }else if(discount_type==2){
                         var final_total=  discount_value;
                         total=total-final_total;
                     }

                    if(final_total){
						var ldiscount =  final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");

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
		/* 	else if(discount_applied_on==1)
			{
               if(discount_type==1){
						var final_total=  discount_value*total/100;
				    	var dtotal=total-final_total;
				  }else if(discount_type==2){
                      var final_total=  discount_value;
					  var dtotal=total-final_total;

			     }

			     if(final_total){
						var ldiscount =  final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");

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
 
		  var excise=(total*exc/per);
		
		  var vat=((total+excise)*gst/per);
		
		  var net_amount=total-(vat+excise);
  

		 tr.find('.net_amount').val(net_amount);
		 tr.find('.excise').val(excise);
		 tr.find('.total').val(total);
		 tr.find('.vat').val(vat);
		  
		  var gross=(quantity*price);

		var gross_value1 = gross.toLocaleString(
	    undefined, 
	    { minimumFractionDigits: 2 });
		
		
		 /*  var vat_value1 = vat.toLocaleString(
	      undefined, 
	      { minimumFractionDigits: 2 }
	      ); */
		  var vat_value1 = vat.toFixed(
    2 );
		 tr.find('.gross').val(gross);
		
		<!--for lebel -->
		 tr.find('.lvat').text(vat_value1); 

    var excise_value1 = excise.toLocaleString(
	      undefined, 
	      { minimumFractionDigits: 2 }
	      );
		  
		
		tr.find('.lexcise').text(excise_value1);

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
		  tr.find('.quantity').prop('readonly', false);
		}, 1000);
		 
       
		/* End discount section */ 

         
	
}
		setTimeout(function(){
			
			jq('#img').hide();
		    calculate();  
		}, 1000);

		// total stock check 
		  
		const indexOfAll = (arr, val) => arr.reduce((acc, el, i) => (el === val ? [...acc, i] : acc), []);
				var baseqty = 0;
				var i=0;
				var item_array = [];
				var qty_array = [];
				var packing_size_array = [];

				$('.get_material').each(function() {									
								item_array[i] =$(this).val();						
								i++;
							});
					     
						    var i=0;
							$('.quantity').each(function() {
								qty_array[i] = $(this).val();
								i++;
							});

							var i=0;
							$('.packing_size').each(function() {
								packing_size_array[i] = $(this).val();
								i++;
							});
						 
				            var index=indexOfAll(item_array , dmaterial_id);	
				            const iterator = index.values();				
							var i=0;
							for (const letter of iterator) {
									  baseqty=parseInt(qty_array[letter])*parseInt(packing_size_array[letter]);
								 }
		                          
								var warehouse1_id = jq('#warehouse').val();	
								var return_type_id=$('#return_type_id').val();
								check_availbl_stock_purchase_return(warehouse1_id,uom_id,material_id,return_type_id,value,baseqty);
  
				//   stock check end
	

    });
	
<!-- reset value-->
<!--total calculation-->

   function calculate(){
	 var ftotal=0;
	 var fnet_total=0;
	 var fvat=0;
	 var fgross=0;
	 let ldisc=0;
	 let ovalue=0;
	 let ovat=0;
	 let oexcise=0;
	 var final_total=0;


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
	
//    document.getElementById("discount_amount_total").innerHTML  = total_disc;
   document.getElementById("discount_amount_totali").value = ldisc;
   }, 200);

 		   
<!-- net total-->
    setTimeout(function(){
				
		   jq('.excise').each(function() {
		   var net_total=jq(this).val()-0;
		  fnet_total+=net_total;
	 
			 });
		  var net_total_value = fnet_total.toLocaleString(

			 undefined, 
			 { minimumFractionDigits: 2 }
			  ); 

	/* 		  var net_total_value = fnet_total.toFixed(
    2 ); */
		    document.getElementById("excise_total").innerHTML  = net_total_value;
		    document.getElementById("excise_totali").value = fnet_total;
			// final_total+=fnet_total;
   
		}, 200);
				
<!-- vat total-->
		setTimeout(function(){
                        
		   jq('.vat').each(function() {
		   var vat_total=jq(this).val()-0;
		   fvat+=vat_total;
	        });
/* 			var vat_value = fvat.toFixed(
    2 ); */
		 var vat_value = fvat.toLocaleString(

			 undefined, 
			 { minimumFractionDigits: 2 }
			  ); 
		   document.getElementById("vat_amount_total").innerHTML  = vat_value;
		   document.getElementById("vat_amount_totali").value = fvat;
		//    final_total+=fvat;
   
		}, 200);
				
<!-- gross total-->
   setTimeout(function(){
				
		   jq('.gross').each(function() {
		   var gross_total=jq(this).val()-0;
		   fgross+=gross_total;
	 
			 });
			 var gross_value = fgross.toFixed(2);
	  var gross_value = fgross.toLocaleString(

			 undefined, 
			 { minimumFractionDigits: 2 }
			  ); 
		   document.getElementById("gross_amount_total").innerHTML  = gross_value;
		   document.getElementById("gross_amount_totali").value = fgross;
		  
		}, 200);  
		
		setTimeout(function(){ 
			 final_total=fnet_total+fvat+fgross;
			 
			    var final_totalsss = final_total.toLocaleString(

					undefined, 
					{ minimumFractionDigits: 2 }
					); 
				   	/* var final_totalsss = final_total.toFixed(2);  */
		      document.getElementById("invoice_amount_total").innerHTML = final_totalsss;
		      document.getElementById("invoice_amount_totali").value = final_total;
			 }, 800);  
            
			 setTimeout(function(){			  
				$('.loadering').hide();	
				$('#submit').prop('disabled', false);		  
	        }, 1000);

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
		var dist_id=0;
	    var material_id1 =  jq('#get_material_0').val();
		// jq('#row_0').addClass("stock_itm_"+material_id1);
		// document.getElementById('row_0').style.border = "solid red";
		var warehouse1_id = jq('#warehouse').val();	
    	var return_type_id=$('#return_type_id').val(); 
	    var row=0; 
	   reset_value1(row);
			 calculate(); 
	   get_material_details(material_id1,row);
	   is_vat(material_id1,row);
	   is_excise(material_id1,row);
	   get_available_stock_material_data(material_id1,return_type_id,warehouse1_id,row)
	   
	   setTimeout(function(){
			   var uom_id =  jq('#uom_0').val();     
			   get_material_price(uom_id,material_id1,row, );
			   get_material_alt_packing_size(uom_id,material_id1,row);
	   
			}, 1000);
     });
<!--getting material of first row-->
		 
	 jq('#uom_0').change(function(){
	    	var dist_id=0;
		    var row=0;
		    var uom_id =  jq('#uom_0').val();
            var material_id =  jq('#get_material_0').val();
			var distributor_id =  jq('#distributor').val();
			if(!distributor_id=='')
			{
				dist_id=distributor_id;
			} 
			 reset_value1(row);
			 calculate(); 
		   get_material_price(uom_id,material_id,row,dist_id);
		   get_material_alt_packing_size(uom_id,material_id,row);
		   
		 });
	
    function addRow(value)
    {
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select style="text-align:left;" type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""><input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category"></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select style="text-align:left;" type="text" id="uom_'+value+'" name="uom[]" class="form-control get_uom"><option value=""></option></select> </td>'+
		'<td id="avtem_'+value+'" style="text-align:right;"><label  style="text-align:center;"  class=" font-weight-bold ml-2 " id="avuom_'+value+'" for="comment"></label></td>'+
        '<td id="qitem_'+value+'"><input style="text-align:right;" autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" id="rowm_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control rowm" required=""><input autocomplete="off" id="is_greatter_qty_'+value+'" type="hidden" value="0" class="form-control is_greatter_qty"></td>'+
		
		
        '<td id="pitem_'+value+'" style="text-align:right;"><label   class="lprice font-weight-bold ml-4 " id="lprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"> </td>'+
		
        ' <td id="ditem_'+value+'" style="text-align:right;"><label    class="ldiscount font-weight-bold ml-4 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"></td>'+
		
		
		'<td id="vitem_'+value+'" style="text-align:right;"><label  class="lvat font-weight-bold" id="lvat_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required=""> <input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
		
        '<td id="naitem_'+value+'" style="text-align:right;"><label  class="lexcise font-weight-bold" id="lexcise_'+value+'" for="comment">     </label><input autocomplete="off" value=""  id="excise_'+value+'" type="hidden" name="excise[]" class="form-control excise"> <input value="0" readonly id="isexcise_'+value+'" type="hidden" name="isexcise[]" class="form-control isexcise" autocomplete="off"></td>'+
		
        ' <td id="titem_'+value+'" style="text-align:right;"><label    class="ltotal font-weight-bold" id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);

		var return_type_id=$('#return_type_id').val();
		get_return_type_material_data(value,return_type_id);

		<!--getting material name-->   
		// var warehouse = jq('#warehouse').val();

        //  get_material(warehouse,value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				var dist_id=0;
		       var material_id =  jq('#get_material_'+value+'').val();
			//    jq('#row_'+value+'').addClass("stock_itm_"+material_id);
			// 	 document.getElementById('row_'+value+'').style.border = "solid red";
			//    var distributor_id =  jq('#distributor').val();
			// 	if(!distributor_id=='')
			// 	{
			// 		dist_id=distributor_id;
			// 	}
			   reset_value1(value);
			   calculate();
			   var warehouse1_id = jq('#warehouse').val();	
			   var return_type_id=$('#return_type_id').val();  
			   get_material_details(material_id,value);
			   is_vat(material_id,value);
			   is_excise(material_id,value);
	           get_available_stock_material_data(material_id,return_type_id,warehouse1_id,value)
			   
			    setTimeout(function(){
                   var uom_id =  jq('#uom_'+value+'').val();  
                 				   
				   get_material_price(uom_id,material_id,value,dist_id);
				   get_material_alt_packing_size(uom_id,material_id,value);
           
                }, 1000);
             });
			 
			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){
				var dist_id=0;
		       var uom_id =  jq('#uom_'+value+'').val();
			   var material_id =  jq('#get_material_'+value+'').val();
			//    var distributor_id =  jq('#distributor').val();
			// 	if(!distributor_id=='')
			// 	{
			// 		dist_id=distributor_id;
			// 	}
			     reset_value1(value);
				 calculate(); 
			   
			   get_material_price(uom_id,material_id,value,dist_id);
			   get_material_alt_packing_size(uom_id,material_id,value);
			   
             });
		
    };	
<!--end add row	-->
  <!--get_material_uom-->
	function get_material_details(material_id1,row){
		 
		 jq.ajax({
		      url: "{{ URL('purchase_material_detailsUom/') }}"+"/" +material_id1+'/'+row,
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
	 
	  function is_vat(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('purchase_material_vat/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons)
          {
				 document.getElementById('isvat_'+row+'').value =respons;
          }
       });
     }
	 
	 function is_excise(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('purchase_material_excise/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons)
          {
				 document.getElementById('isexcise_'+row+'').value =respons;
			
          }
       });
     }
	    <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row,dist_id){
			
		 jq.ajax({
		      url: "{{ URL('purchase_material_price/') }}"+"/" +uom_id1+'/'+material_id1+'/'+dist_id,       
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				 var price_result=respons.split("-");
				 
				 document.getElementById('price_'+row+'').value =price_result[0];
			     document.getElementById('price_amount_totali').value =price_result[1];
                   
			}
         
          }
       });
     }
	 
	 function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('purchase_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				
				var	result=respons.split("-");
		        document.getElementById('begpacking_size_'+row+'').value =result[0];
			    document.getElementById('packing_size_'+row+'').value =result[0];
			    document.getElementById('get_material_category_'+row+'').value =result[1];
			    document.getElementById('get_brand_'+row+'').value =result[2];
			}
         
          }
       });
     }
	
	<!--get_material_name-->
	function get_material(warehouse,value){
				 
		 jq.ajax({
		      url: "{{ URL('get_material_purchase_return/') }}"+"/"+warehouse,
              type:"GET",
              
         success:function(respons)
          {
            if(respons)
			{
				jq('#get_material_'+value+'').html(respons);
				$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
	            $('#get_material_'+value+'')[0].sumo.reload();   
			}
          }
       });
     }
	 

	 function get_return_type_material_data(value,return_type_id){
			jq.ajax({
			url: "{{ URL('get_return_type_material_data/') }}"+"/"+return_type_id,
			type:"GET",
			success:function(respons){
				
				jq('#get_material_'+value+'').html(respons);
	 		    $('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
                $('#get_material_'+value+'')[0].sumo.reload(); 
			
			}
			});
		}

		function get_available_stock_material_data(material_id,return_type_id,warehouse1_id,value){
			jq.ajax({
			url: "{{ URL('get_available_stock_material_data/') }}"+"/"+material_id+"/"+return_type_id+"/"+warehouse1_id,
			type:"GET",
			success:function(respons){
				  
				jq('#avuom_'+value+'').html(respons);
	 		   
			}
			});
		}
	 

		function check_availbl_stock_purchase_return(warehouse1_id,uom_id1,material_id1,return_type_id,row,quantity){
			 jq.ajax({
		      url: "{{ URL('check_availbl_stock_purchase_return/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1+'/'+return_type_id,       
              type:"GET",
              
          success:function(respons){
			   
				if(parseInt(quantity)>parseInt(respons)){
					   
					   jq('#is_greatter_qty_'+row+'').val(1);
					   document.getElementById('row_'+row+'').style.border = "solid red";
				   }
				   else
				   {
					   document.getElementById('row_'+row+'').style.border = "1px solid #e9ecef";
					   /* get_material_price(warehouse1_id,uom_id1,material_id1,row); */
					   jq('#is_greatter_qty_'+row+'').val(0);
				   }	
			
          }
       });
     }

	 <!-- reseting Value-->
    	 function reset_value1(row){
		        document.getElementById('price_'+row+'').value ='';
		        document.getElementById('vat_'+row+'').value ='';
		        document.getElementById('total_'+row+'').value ='';
		        document.getElementById('excise_'+row+'').value ='';
		        document.getElementById('qty_'+row+'').value ='';
		        document.getElementById('discount_'+row+'').value ='';
		        document.getElementById('gross_'+row+'').value ='';
		        <!--for lebel-->
				document.getElementById('lprice_'+row+'').innerHTML='';
		        document.getElementById('ldiscount_'+row+'').innerHTML=''
		        document.getElementById('ltotal_'+row+'').innerHTML='';
				document.getElementById('lexcise_'+row+'').innerHTML='';
		        document.getElementById('lvat_'+row+'').innerHTML='';
		     }
	 
<!-- Deleting row-->
  function deleteRow(r,row) {
	$('#submit').prop('disabled', true);	
	$('.loadering').show();
        if(row==0){
            			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
		$('.loadering').hide();
		$('#submit').prop('disabled', false);	

        }
		else{
	
		var i = r.parentNode.parentNode.rowIndex;
		document.getElementById("myTable").deleteRow(i);

	     calculate();
		}
}
		

		/*  Insert record */			 
	$("#submit").click(function(){
	 
		var finalqty = 0;  
				
				$('.is_greatter_qty').each(function() {
					var count_greatter_qty = $(this).val() - 0;
					finalqty += count_greatter_qty;
				});
	
				if (finalqty > 0) {
					Swal.fire({
						icon: 'error',
						title: 'Material Is Out Of Stock!',
					});
					return false; // Prevent form submission
	
					
				}   else{

	 var token =  $('input[name="csrfToken"]').attr('value'); 
	 
	 const get_material=[];
	 const brand=[]; 
	 const material_category=[];
	 const get_uom=[];
	 const quantity=[];
	 const rowm=[]; 
	 const is_greatter_qty=[];
	 const price=[];
	 const packing_size=[];
	 const begpacking_size=[];
	 const discount=[];
	 const discount_id=[];
	 const discount_type=[];
	 const vat=[];
	 const isvat=[];
	 const excise=[];
	 const isexcise=[];
	 const total=[];
	 const gross=[];
   
	 var order_type=$('#order_type').val();
	 var purchase_return_code=$('#purchase_return_code').val();
	 var pu_return_date=$('#pu_return_date').val();
	 var warehouse=$('#warehouse').val();
	 var return_type_id=$('#return_type_id').val();
	 var delivery_date=$('#delivery_date').val();
	 var comment=$('#comment').val();
	 var gross_amount_totali=$('#gross_amount_totali').val();
	 var price_amount_totali=$('#price_amount_totali').val();
	 var vat_amount_totali=$('#vat_amount_totali').val();
	 var excise_totali=$('#excise_totali').val();
	 var invoice_amount_totali=$('#invoice_amount_totali').val();
	 var discount_amount_totali=$('#discount_amount_totali').val();
	 var payment_term=$('#payment_term').val();
	 var payment_term1=$('#payment_term1').val();
	 var discount_applied_on=$('#discount_applied_on').val();
	 var supplier_add=$('#supplier_add').val();
	 var distributor=$('#distributor').val();
	 var supplier_namea=$('#supplier_namea').val();
	  

	 $.each($(".get_material"), function() {

		 get_material.push($(this).val()); 
	 });

	 $.each($(".brand"), function() {

		 brand.push($(this).val()); 
	 });

	 $.each($(".material_category"), function() {

		 material_category.push($(this).val()); 
	 });

	 $.each($(".get_uom"), function() {

		 get_uom.push($(this).val()); 
	 });

	 $.each($(".quantity"), function() {

		 quantity.push($(this).val()); 
	 });

	 $.each($(".rowm"), function() {

		 rowm.push($(this).val()); 
	 });

	 $.each($(".is_greatter_qty"), function() {

		 is_greatter_qty.push($(this).val()); 
	 });

	 $.each($(".price"), function() {

		 price.push($(this).val()); 
	 });

	 $.each($(".packing_size"), function() {

		 packing_size.push($(this).val()); 
	 });

	 $.each($(".begpacking_size"), function() {

		 begpacking_size.push($(this).val()); 
	 });

	 $.each($(".discount"), function() {

		 discount.push($(this).val()); 
	 });

	 $.each($(".discount_id"), function() {

		 discount_id.push($(this).val()); 
	 });

	 $.each($(".discount_type"), function() {

		 discount_type.push($(this).val()); 
	 });

	 $.each($(".vat"), function() {

		 vat.push($(this).val()); 
	 });

	 $.each($(".isvat"), function() {

		  isvat.push($(this).val()); 
	 });

	 $.each($(".excise"), function() {

		 excise.push($(this).val()); 
	 });

	 $.each($(".isexcise"), function() {

		 isexcise.push($(this).val()); 
	 });

	 $.each($(".total"), function() {
		  total.push($(this).val()); 
	 });

	 $.each($(".gross"), function() {
		 gross.push($(this).val()); 
	 });

			 $('#submit').attr('disabled',true); 
			 let formData = new FormData();

			 formData.append("order_type", order_type); 
			 formData.append("purchase_return_code", purchase_return_code); 
			 formData.append("pu_return_date", pu_return_date);  
			 formData.append("warehouse", warehouse); 
			 formData.append("return_type", return_type_id); 
			 formData.append("delivery_date", delivery_date);
			 formData.append("comment", comment);
			 formData.append("gross_amount_totali", gross_amount_totali);
			 formData.append("price_amount_totali", price_amount_totali);
			 formData.append("vat_amount_totali", vat_amount_totali);
			 formData.append("excise_totali", excise_totali);
			 formData.append("invoice_amount_totali", invoice_amount_totali);
			 formData.append("discount_amount_totali", discount_amount_totali);
			 formData.append("payment_term", payment_term);
			 formData.append("payment_term1", payment_term1);
			 formData.append("discount_applied_on", discount_applied_on);
			 formData.append("supplier_name", supplier_add);
			 formData.append("distributor", distributor);
			 // formData.append("customer_id", customer_id);
			 formData.append("supplier_namea", supplier_namea);
			  
			 formData.append("material_name", get_material);
			 formData.append("brand", brand);
			 formData.append("material_category", material_category);
			 formData.append("uom", get_uom);
			 formData.append("quantity", quantity);
			 formData.append("rowm", rowm);
			 formData.append("price", price);
			 formData.append("packing_size", packing_size); 
			 formData.append("begpacking_size", begpacking_size); 
			 formData.append("discount", discount); 
			 formData.append("discount_id", discount_id); 
			 formData.append("discount_type", discount_type); 
			 formData.append("vat", vat); 
			 formData.append("isvat", isvat); 
			 formData.append("excise", excise); 
			 formData.append("isexcise", isexcise); 
			 formData.append("total", total); 
			 formData.append("gross", gross); 
			   
			 $.ajaxSetup({
			 headers: {
			 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			 }
			 });

	   $.ajax({
		   
			 url:"{{route('purchase_return_store')}}",
			 data: formData,
			 processData: false,
			 contentType: false,
			 type: 'POST',
		  success: function (responce) {
			  
				 if(responce.status==true){
						  Swal.fire({
							 
							 icon: 'success',
							 title: ''+responce.message,
							 showConfirmButton: false,
							 timer: 1000
							 });
							 setTimeout(function(){
								   location.replace("{{ URL('purchase_return_list/') }}");
						 }, 1000); 
							   
						 }else{
							 Swal.fire({
							 icon: 'error',
							 title: ''+responce.message, 
							 showCancelButton: false,
							 confirmButtonText: 'Ok'
							 }) 
							 
						 }
				
			 }
			  
	   });
			 return false;
	}
   });
   
</script>	

<style>
	
	.loadering{
    position: absolute;
    top:0px;
    right:0px;
    width:100%;
    height:100%;
    background-color:#978e8e63;
    background-size:115px;
    background-repeat:no-repeat;
    background-position:center;
    z-index:10000000;
	}
	.users  {
  table-layout: fixed;
  width: 100%;
 
}
.ml-4, .mx-4 {
    margin-left: -9px !important;
}
#qt
	{
		width:100px !important;
	}
	#mt
	{
	width:550px !important;
 
	}
	#del 
	{
	width:40px !important;
	}
	#um
	{
		width:120px !important;
	}
	</style>

    

	

