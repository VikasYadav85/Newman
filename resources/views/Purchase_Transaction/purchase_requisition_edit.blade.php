@include('theme_layout/header')
@include('theme_layout/nav')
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
		</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	 <div> 
 
      {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
	   	Purchase Requisition
		 
	 </div>
    </div>     <!--page-title-heading-->
                            
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white">
	   </i> Back</a>
     </div>
    </div>      <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>       <!--app-page-title-->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 <div class="loadering" style="display: none;"></div>

	  <form class="" onsubmit="return checkForm(this);" data-toggle="validator" id="invoiceForm" action="{{ route('purchase_store_requisition') }}" method="post">
	 
	  {{ csrf_field() }}
	  <div class="form-group row">		   
	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>
     <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Requisition Number:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input readonly  type="text" id="" name="" class="form-control" value="{{$get_data->purchase_requisition_number}}" autocomplete="off" readonly >
		   <input readonly  type="hidden" id="updated_id" name="updated_id" class="form-control" value="{{$get_data->id}}" autocomplete="off" readonly >
	    </div>     <!--position-relative form-group-->
	  </div>
	  
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Requisition Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input readonly  type="" id="requisition_date" value="{{$get_data->requisition_date}}" name="" class="form-control" autocomplete="off"  >
	    </div>     <!--position-relative form-group-->
	  </div>	
	    
	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Department<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>		   
		   	 <input readonly  type="" id="requisition_date" value="{{$get_data->department_code}} - {{$get_data->names}}" name="" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Cost Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>		   
		   <select class="mb-2 form-control outlet" name="cost_center" id="cost_center" required >
             <option value=""> </option>
			 @foreach($cost_center as $cost_center_data) 
				<option {{isset($get_data) && $get_data->cost_center == $cost_center_data->id ?'selected' :''}} value="{{$cost_center_data->id}}">{{$cost_center_data->cost_center_code}} - {{$cost_center_data->cost_center_name}}</option>
			 @endforeach
			</select> 
		</div>       <!--position-relative form-group-->
	   </div> 

	    <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Required Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	     <input readonly  type="" id="requisition_date" value="{{$get_data->required_date}}" name="" class="form-control" autocomplete="off"  >
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4">
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>		   
		    <input readonly  type="" id="requisition_date" value="{{$get_data->warehouse_code}} - {{$get_data->warehouse_name}}" name="" class="form-control" autocomplete="off">
			 <input readonly  type="hidden" id="warehouse" value="{{$get_data->warehouse_id}}" name="" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
	   </div> 
	@if($get_data->department=='1')
		 <div class="col-md-4" >
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Project<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>		   
		       <input readonly  type="" id="requisition_date" value="{{$get_data->project_no}} - {{$get_data->project_description}}" name="" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
	   </div> 	   
	  @endif   
	  
	   <div class="col-md-4 ">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>		 
		   <input readonly autocomplete="off" maxlength="200" name="comment" id="comment"  type="text" class="form-control" value="{{$get_data->remark}}"  >
		   <input autocomplete="off" value="{{$get_data->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control gross_amount_totali">
			<input autocomplete="off" value="{{$get_data->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control vat_amount_totali">
			<input autocomplete="off" value="{{$get_data->total_invoice_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control invoice_amount_totali">		  
		</div>     <!--position-relative form-group--> 
	   </div> 
	 

<!--  add row --> 
	 <section>       
	  <div class=" "  >
	  <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	 
       <table class="table table-bordered users " id="myTable" style="width: 102%;">
        <thead>
         <tr>		 
		   <th id="mt" style="width:600; text-align: center;">Material</th>
		   <th  id="um" style="width: 100px; text-align: center;">UOM</th> 
		   <th style="width:120px; text-align: center;">Unit Price</th> 
		   <th style="text-align: center; width:100px;">Available Qty</th>  
		   <th style="width: 100px; text-align: center;">Required Qty</th> 
		   <th id="del"></th>       
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row">
		@foreach($detail as $key=> $details)
		 <tr id="row_{{$key}}">
		  <td style="" id="mitem_{{$key}}" > 
		   <select  placeholder="{{$key}}" id="get_material_{{$key}}" name="material_name[]" class="form-control get_material" required="" >
		     @foreach($material as $material_name)
			  <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
			 </option>
			 @endforeach
		    </select>
 
		  </td>

		  <?php 
	            $material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_id.'');
			  ?>

		  <td id="uitem_{{$key}}">
		   <select  id="uom_{{$key}}" name="uom[]" class="form-control get_uom"> 
		         @foreach($material_master2 as $uom_name)
				   <option {{$details->uom==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">{{$uom_name->unit_notation}}
				   </option>  
				  @endforeach
		 </select> 
		  </td> 
		 
		  <td id="pitem_{{$key}}">		
		   <input autocomplete="off" value="{{$details->unite_price}}"  id="unit_price_{{$key}}" type="text" name="unit_price[]" class="form-control unit_price" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
		     </td>  

		   <td id="qitem_{{$key}}"> 
		   <input autocomplete="off" value="{{$details->requisition_qty}}"  id="requisition_quantity_{{$key}}" type="text" name="requisition_quantity[]" class="form-control requisition_quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>		   
		  </td> 

		  <td id="ditem_{{$key}}">
		    <input autocomplete="off" value="{{$details->purchase_qty}}"  id="pruchase_quantity_{{$key}}" type="text" name="pruchase_quantity[]" class="form-control pruchase_quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
 
 			<input autocomplete="off" value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" required=""> 
			<input autocomplete="off" value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total">
			<input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross">


			
		  </td> 		  
									
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
		 </tr> 

		    @php
			$j=$key;
		   @endphp		   

		 @endforeach
		 <input value="{{$j}}" id="inc" type="hidden" name="" class="form-control">	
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
					<br><br><br><br><br><br> 

	  <div class="row">
       <div class="col-md-5 ml-5">
	   </div>
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href=" " class="mt-3 btn btn-danger ml-2  btn-lg">Cancel</a> 
		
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
		function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
 
   jq(document).ready(function(){
	//    $('#p_order_date').val(new Date().toJSON().slice(0,10));
	
	   jq("#back").click(function(){
		   window.history.back();
	   });

    $('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#purchase_reference').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#project_master').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	 $('#cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
	
	  $("#purchase_reference").change(function(){
		//alert('hello');
	  var purchase_reference = jq('#purchase_reference').val();
	    if(purchase_reference==1)
		{ 
			$("#project_show").show(); 
        }
		else{
		 $("#project_show").hide(); 
	    }
		  
	});
	
	        
		  var order_type = jq('#order_type').val();
				  if(order_type==1)
					{
						$("#supplier1").hide();
						$("#hidden_manufuture").show();
						$("#supplier_payment").hide();
					}
					else{
						$("#supplier1").show();
						$("#hidden_manufuture").hide();
						$("#supplier_payment").show();
						get_supplier_data_edit(order_type);
					}

  $("#order_type").change(function(){
		 
	  var order_type = jq('#order_type').val();
	    if(order_type==1)
		{
			$("#supplier1").hide();
			$("#hidden_manufuture").show();
			$("#supplier_payment").hide();
        }
		else{
			$("#supplier1").show();
			$("#hidden_manufuture").hide();
			$("#supplier_payment").show();
	    }
		 
		get_supplier_data_edit(order_type);
	});

	$("#warehouse").change(function(){
		 
	var warehouse = jq('#warehouse').val();

	get_material(warehouse,0);
	 
	});

	function get_supplier_data_edit(order_type){
       jq.ajax({
            url:"{{URL('get_supplier_data_edit/')}}"+"/"+order_type,
			type:"GET",
			success:function(respons){
				jq('#supplier_add').html(respons);
		        $('#supplier_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		        $('#supplier_add')[0].sumo.reload();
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
           
            if(respons){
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

	jq('tbody').delegate('.pruchase_quantity,.unit_price','focusout',function(){
		//jq('#img').show();
		//$('.loadering').show(); 
 
		var gst=18;
		var exc=0;
		var per=100;
		var discount_for="";
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.pruchase_quantity').val();
        var price=tr.find('.unit_price').val();
		var begpacking_size1=tr.find('.begpacking_size').val();
        
	    tr.find('.quantity').prop('readonly', true);
		/* This section for discount */
		var dmaterial_id=tr.find('.get_material').val();
		var dbrand_id=tr.find('.brand').val();
		var dcategory_id=tr.find('.material_category').val();
		var value=tr.find('.rowm').val();
			
		
		 
		/* End discount section */
		
		if(price=='')
		 {
			 
			var order_value=0.00;
			var reset =order_value.toLocaleString(
			 undefined, 
			{ minimumFractionDigits: 2 }
		   );
			 
			reset_value();
				function reset_value(){
				tr.find('.total').val(''); 
			    tr.find('.gross').val(''); 
				tr.find('.excise').val('');
				tr.find('.vat').val('');
				tr.find('.unit_price').val('');
				tr.find('.pruchase_quantity').val('');
				tr.find('.gross_amount_totali').val('');
				tr.find('.vat_amount_totali').val('');
				tr.find('.invoice_amount_totali').val('');			
				 
			}
			
         }
  else
   {     

	    var isvat=tr.find('.isvat').val();
		var isexcise=tr.find('.isexcise').val();
		
		if(isvat==1)
		 {
		    gst = jq('#session_vat').val();
		 }
		
		if(isexcise!=0)
		 {
		 	exc=isexcise;
		 }

    	var price=tr.find('.unit_price').val();

	 
			/* Getting total */ 

    	   var total=(quantity*price);
 
           
		  
		setTimeout(function(){
            
          var discount_value=tr.find('.discount').val();
		  var discount_type=tr.find('.discount_type').val();
	    
		  var excise=(total*exc/per);
		  var vat=((total)*gst/per);
		  tr.find('.total').val(total);
		  tr.find('.vat').val(vat);
		  
		  var gross=(quantity*price);

		  var gross_value1 = gross.toLocaleString(
	        undefined, 
	        { minimumFractionDigits: 2 });
		 
		  var vat_value1 = vat.toFixed(2);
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
			 if(order_type=='1')
			  {
				
				 tr.find('.packing_size').val(actual_alt_packing_size);
			  }
			 else
			  {
				 tr.find('.packing_size').val(actual_alt_packing_size);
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
	 let ldisc=0;
	 let ovalue=0;
	 let ovat=0;
	 let oexcise=0;
	 var final_total=0;
   
				
<!-- vat total-->
		setTimeout(function(){
                        
		   jq('.vat').each(function() {
		     var vat_total=jq(this).val()-0;
		     fvat+=vat_total;
	        });
 
		     var vat_value = fvat.toLocaleString(
                undefined, 
			    { minimumFractionDigits: 2 }
			  ); 
		  // document.getElementById("vat_amount_total").innerHTML  = vat_value;
		   document.getElementById("vat_amount_totali").value = fvat;
		 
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
		 //  document.getElementById("gross_amount_total").innerHTML  = gross_value;
		   document.getElementById("gross_amount_totali").value = fgross;
		  
		}, 200);  
		
		setTimeout(function(){ 
			    final_total=fnet_total+fvat+fgross;

			       var final_totalsss = final_total.toLocaleString(
                      undefined, 
					  { minimumFractionDigits: 2 }
					); 
				  
		      // document.getElementById("invoice_amount_total").innerHTML = final_totalsss;
		       document.getElementById("invoice_amount_totali").value = final_total;
			 }, 800);  

			 setTimeout(function(){			  
				$('.loadering').hide();	
				$('#submit').prop('disabled', false);		  
	        }, 1000);
		
	    } 
<!--end calculation	-->	
<!--add row	-->	
    var inc1='';
    inc1 =  jq('#inc').val();
	var i=inc1;
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->		
	$('.get_material').change(function(){
		var inc1= jq(this).attr('placeholder');				
		var material_id1 =  jq('#get_material_'+inc1+'').val();

		var dist_id=0;
		 var warehouse =  jq('#warehouse').val();	 
	   // var material_id1 =  jq('#get_material_'+inc1+'').val();
		//alert(warehouse); 
	    var distributor_id =  jq('#distributor').val();
     if(!distributor_id=='')
	  {
		dist_id=distributor_id;
	  }
	    
	   var row=0; 
	   reset_value1(inc1);
			 calculate(); 
	   get_material_details(material_id1,inc1);
	 //  is_vat(material_id1,inc1);
	  // is_excise(material_id1,inc1);
	   
	   setTimeout(function(){
			   var uom_id =  jq('#uom_'+inc1+'').val();     
			  // get_material_price(uom_id,material_id1,inc1, );
			   get_material_alt_packing_size(uom_id,material_id1,inc1);
			   check_stock_availbility_show(warehouse,material_id1,inc1);

	   
			}, 1000);
     });

<!--getting material of first row-->
		 
	 jq('#uom_'+inc1+'').change(function(){
	    	var dist_id=0;
		    var row=0;
		    var uom_id =  jq('#uom_'+inc1+'').val();
            var material_id =  jq('#get_material_'+inc1+'').val();
			var distributor_id =  jq('#distributor').val();
			if(!distributor_id=='')
			 {
				dist_id=distributor_id;
			 } 
			reset_value1(inc1);
			calculate(); 
		 //  get_material_price(uom_id,material_id,inc1,dist_id);
		   get_material_alt_packing_size(uom_id,material_id,inc1);
		   
		 });
	
    function addRow(value)
    {
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control"><option value=""></option></select> </td>'+
		 
        '<td> <input  type="text" value="" id="unit_price_'+value+'" name="unit_price[]" class="form-control unit_price" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> </td>'+
		
          '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="requisition_quantity_'+value+'" name="requisition_quantity[]" class="form-control requisition_quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly></td>'+		

		  '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="pruchase_quantity_'+value+'" name="pruchase_quantity[]" class="form-control pruchase_quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> <input autocomplete="off" value=""  id="vat_'+value+'" type="hidden" name="vat[]" class="form-control vat" required=""><input autocomplete="off" value=""  id="total_'+value+'" type="hidden" name="total[]" class="form-control total">	<input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+		

        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->   
	 	   get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				var dist_id=0;
		       var material_id =  jq('#get_material_'+value+'').val();
			   var warehouse =  jq('#warehouse').val();	
			   
			   var distributor_id =  jq('#distributor').val();
				if(!distributor_id=='')
				{
					dist_id=distributor_id;
				}
			   reset_value1(value);
			   calculate();
			   
			   get_material_details(material_id,value);
			  // is_vat(material_id,value);
			  // is_excise(material_id,value);
			   check_stock_availbility_show(warehouse,material_id,value);

			    setTimeout(function(){
                   var uom_id =  jq('#uom_'+value+'').val();  
                 				   
				  // get_material_price(uom_id,material_id,value,dist_id);
				   get_material_alt_packing_size(uom_id,material_id,value);
           
                }, 1000);
             });
			 
			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){
				var dist_id=0;
		       var uom_id =  jq('#uom_'+value+'').val();
			   var material_id =  jq('#get_material_'+value+'').val();
			   var distributor_id =  0;
				if(!distributor_id=='')
				{
					dist_id=0;
				}
			     reset_value1(value);
				 calculate(); 
			   
			  // get_material_price(uom_id,material_id,value,dist_id);
			   get_material_alt_packing_size(uom_id,material_id,value);
			   
             });
		
    };
<!--end add row	-->

//check_stock_availbility_show start

	function check_stock_availbility_show(warehouse,material_id1,row){
		//alert(material_id1);
		 jq.ajax({
		      url: "{{ URL('check_stock_availbility_show/') }}"+"/" +warehouse+"/"+material_id1+"/"+row,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				//jq('#requisition_quantity_'+row+'').html(respons);				  				 
				 var total_stocks=respons.split("-");
				 document.getElementById('requisition_quantity_'+row+'').value =total_stocks[0];
			}         
          }
       });
     }
//check_stock_availbility_show end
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
	 
	  
	 
	 
	  
	 

	   function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('purchase_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				
				var	result=respons.split("-");
		       // document.getElementById('begpacking_size_'+row+'').value =result[0];
			  //  document.getElementById('packing_size_'+row+'').value =result[0];
			   // document.getElementById('get_material_category_'+row+'').value =result[1];
			  //  document.getElementById('get_brand_'+row+'').value =result[2];
			}
         
          }
       });
     }
	
	<!--get_material_name-->
	function get_material(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_material_purchase_order/') }}",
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
	 
	 
	 <!-- reseting Value-->
    	 function reset_value1(row){
		        document.getElementById('unit_price_'+row+'').value =''; 
		        document.getElementById('pruchase_quantity_'+row+'').value ='';

		      //  document.getElementById('gross_amount_totali').value ='';
		       // document.getElementById('vat_amount_totali').value ='';
		      //  document.getElementById('invoice_amount_totali').value ='';
 
		     }
	 
<!-- Deleting row-->
  function deleteRow(r,row) {
	$('#submit').prop('disabled', true);	
	$('.loadering').show();
	 
        if(row==0)
		 {
			Swal.fire({
			icon: 'error',
			title: 'You Can Not Remove First Row!',
		    })
		    $('.loadering').hide();
		    $('#submit').prop('disabled', false);	

         }
		else
		 {
	 		var i = r.parentNode.parentNode.rowIndex;
            document.getElementById("myTable").deleteRow(i);
		    calculate();
         }
   }
		
</script>	
 
<style>
	.users  {
  table-layout: fixed;
  width: 100% !important;
 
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
	width:375px !important;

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

	

