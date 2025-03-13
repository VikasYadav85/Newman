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
		  <input required  type="text" id="" name="" class="form-control" value="{{$last_code1}}" autocomplete="off" readonly >
	    </div>     <!--position-relative form-group-->
	  </div>
	  
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Requisition Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="date" id="requisition_date" name="requisition_date" class="form-control" autocomplete="off"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>">
	    </div>     <!--position-relative form-group-->
	  </div>	
	    
		 <div class="col-md-4">
		<div class="position-relative form-group">
		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Department<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>		   
		   <select class="mb-2 form-control outlet" name="department" id="department" required >
             <option value=""> </option>
			 @foreach($department as $department_data) 
				<option value="{{$department_data->id}}">{{$department_data->department_code}} - {{$department_data->name}}</option>
			 @endforeach
			</select> 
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
		  <input required  type="date" id="required_date" name="required_date" class="form-control" autocomplete="off"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>">
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4">
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>		   
		   <select class="mb-2 form-control outlet" name="warehouse" id="warehouse"  required >
             <option value=""> </option>
			 @foreach($warehouse as $warehouse_data) 
				<option value="{{$warehouse_data->id}}">{{$warehouse_data->warehouse_code}} - {{$warehouse_data->warehouse_name}}</option>
			 @endforeach
			</select> 
		</div>       <!--position-relative form-group-->
	   </div> 

		 <div class="col-md-4" style="display:none" id="project_hide">
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Project<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>		   
		   <select class="mb-2 form-control outlet" name="project" id="project"  >
             <option value=""> </option>
			 @foreach($project as $project_data) 
				<option value="{{$project_data->id}}">{{$project_data->project_no}} - {{$project_data->project_title}}</option>
			 @endforeach
			</select> 
		</div>       <!--position-relative form-group-->
	   </div> 	   
	  
	   <div class="col-md-4 ">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>		 
		   <input  autocomplete="off" maxlength="200" name="comment" id="comment"  type="text" class="form-control" value=""  >		  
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
		 <tr id="row_0">
		  <td style="" id="mitem_0" > 		   
		   <select type="text" id="get_material_0" name="material_name[]" class="form-control get_material" required="" disabled="disabled">
		    <option></option>
		   @foreach($material as $material_name)
		   <option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			@endforeach
		    </select>
		  </td>
		  <td id="uitem_0">
		   <select  id="uom_0" name="uom[]" class="form-control get_uom"> 
		    <option value=""></option> </select> 
		  </td> 
		 
		  <td id="pitem_0">		
		   <input autocomplete="off" value=""  id="unit_price_0" type="text" name="unit_price[]" class="form-control unit_price" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
		    <input autocomplete="off" value=""  id="packing_size_0" type="hidden" name="packing_size[]" class="form-control packing_size">
		   <input autocomplete="off" value=""  id="begpacking_size_0" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
		   </td>  
            
		   <td id="qitem_0"> 
		   <input autocomplete="off" value="" readonly  style="color:#808080" id="requisition_quantity_0" type="text" name="requisition_quantity[]" class="form-control requisition_quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		  </td>

		  <td id="ditem_0">
		    <input autocomplete="off" value=""  id="pruchase_quantity_0" type="text" name="pruchase_quantity[]" class="form-control pruchase_quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">

		    <input autocomplete="off" value=""  id="vat_0" type="hidden" name="vat[]" class="form-control vat" required=""> 			 
			<input autocomplete="off" value=""  id="total_0" type="hidden" name="total[]" class="form-control total">
			<input value="" id="gross_0" type="hidden" name="gross[]" class="form-control gross">

			<input autocomplete="off" value="" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control "> 
			<input autocomplete="off" value="" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control "> 
			<input autocomplete="off" value="" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">
			 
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
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow" id="add_row_disabled" disabled>
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
      </div>
        </section>
		<!--<input autocomplete="off" value="0" id="check_stock_availbility" type="hidden" name="check_stock_availbility" class="form-control ">-->
<!--  End add row -->	

	  <div class="container " style="width: 100%;"> 
					<br><br><br> 
	  <div class="row ">
       <div class="col-md-5 ml-5">
	   </div>
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('purchase_order_list')}}" class="mt-3 btn btn-danger ml-2  btn-lg">Cancel</a> 
		
	   </div>     <!--row--> 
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
      
	   jq("#back").click(function(){
		   window.history.back();
	   });

    $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#department').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#project').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 $('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
	 $('#cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
	 
     $("#department").change(function(){
		//alert('hello');
	  var department = jq('#department').val();
	    if(department==1)
		{ 
			$("#project_hide").show(); 
        }
		else{
		   $("#project_hide").hide(); 
	    }		  
	});
 
		 $("#warehouse").change(function(){
        var input = document.getElementById('get_material_0');
        var inputs = document.getElementById('add_row_disabled'); 
		
        if (this.value !='') {			 
            input.disabled = false;
            inputs.disabled = false;
		 	
        } else {
            input.disabled = true;
            inputs.disabled = true;
			 
        }
    });


	 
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
        
	   // tr.find('.pruchase_quantity').prop('readonly', true);
		/* This section for discount */
		var dmaterial_id=tr.find('.get_material').val();
		var dbrand_id=tr.find('.brand').val();
		var dcategory_id=tr.find('.material_category').val();
		var customer_type=$('#order_type').val();
		var value=tr.find('.rowm').val();
				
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
			  
		     //  document.getElementById("invoice_amount_total").innerHTML=reset;
			    tr.find('.gross').val(''); 
				tr.find('.excise').val('');
				tr.find('.vat').val(''); 
				tr.find('.packing_size').text('');
				 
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

    	var price=tr.find('.unit_price').val();
 
			/* Getting total */ 

    	   var total=(quantity*price);


          var discount_applied_on = jq('#discount_applied_on').val();
	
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
                     
						
					 
					 tr.find('.total').val(total);
					 
			}
		else{

                var total_value1 = total.toLocaleString(
						undefined, 
						{ minimumFractionDigits: 2 }
						);
                     tr.find('.ltotal').text(total_value1);
					 tr.find('.total').val(total);
					 tr.find('.ldiscount').text('0.00');

			}
 
		  var excise=(total*exc/per);
		
		  var vat=((total)*gst/per);
		
		  var net_amount=total-(vat);  
			 
		 tr.find('.excise').val(excise);
		 tr.find('.total').val(total);
		 tr.find('.vat').val(vat);
		  
		  var gross=(quantity*price);

		var gross_value1 = gross.toLocaleString(
	    undefined, 
	    { minimumFractionDigits: 2 });
		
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
		
		}, 1000);

		/* End discount section */ 

          /* Calculation of alt pack size */ 
		  var actual_alt_packing_size=(quantity*begpacking_size1);

	    	var order_type = jq('#order_type').val();
			 if(order_type=='1'){
				
				tr.find('.packing_size').val(actual_alt_packing_size);
			}
			 else{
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
		   // document.getElementById("excise_total").innerHTML  = net_total_value;
		    document.getElementById("excise_totali").value = fnet_total;
			// final_total+=fnet_total;   
		     }, 200);
				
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
		   //document.getElementById("vat_amount_total").innerHTML  = vat_value;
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
		  // document.getElementById("gross_amount_total").innerHTML  = gross_value;
		   document.getElementById("gross_amount_totali").value = fgross;
		  
		}, 200);  
		
		setTimeout(function(){ 
			 final_total=fnet_total+fvat+fgross;
			 
			    var final_totalsss = final_total.toLocaleString(

					undefined, 
					{ minimumFractionDigits: 2 }
					); 
				   	/* var final_totalsss = final_total.toFixed(2);  */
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
	var i=0;
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->		
	$('#get_material_0').change(function(){
		var dist_id=0;
	 var warehouse =  jq('#warehouse').val();	 
	  var material_id1 =  jq('#get_material_0').val();
	 var distributor_id =  jq('#distributor').val();
     if(!distributor_id=='')
	 {
		dist_id=distributor_id;
	 }
	    
	   var row=0; 
	   reset_value1(row);
			 calculate(); 
	   get_material_details(material_id1,row);
	   is_vat(material_id1,row);
	   is_excise(material_id1,row);	   
	   setTimeout(function(){
			   var uom_id =  jq('#uom_0').val();     
			   get_material_price(uom_id,material_id1,row, );
			   get_material_alt_packing_size(uom_id,material_id1,row);
			   check_stock_availbility_show(warehouse,material_id1,row);
	   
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
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required="" ></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control"><option value=""></option></select> </td>'+
		 
        '<td> <input  type="text" value="" id="unit_price_'+value+'" name="unit_price[]" class="form-control unit_price" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"> </td>'+
		
          '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="requisition_quantity_'+value+'" name="requisition_quantity[]" class="form-control requisition_quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly></td>'+		

		  '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="pruchase_quantity_'+value+'" name="pruchase_quantity[]" class="form-control pruchase_quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" value=""  id="vat_'+value+'" type="hidden" name="vat[]" class="form-control vat" required=""> <input autocomplete="off" value=""  id="total_'+value+'" type="hidden" name="total[]" class="form-control total">	<input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+		

        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->   
	 	   get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				var dist_id=0;
				 
	           var warehouse =  jq('#warehouse').val();
			  // alert(warehouse);
		       var material_id =  jq('#get_material_'+value+'').val();
			   var distributor_id =  jq('#distributor').val();
				if(!distributor_id=='')
				{
					dist_id=distributor_id;
				}
			   reset_value1(value);
			   calculate();
			   
			   get_material_details(material_id,value);
			   is_vat(material_id,value);
			   is_excise(material_id,value);
			   check_stock_availbility_show(warehouse,material_id,value);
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
			   var distributor_id =  0;
				if(!distributor_id=='')
				{
					dist_id=0;
				}
			     reset_value1(value);
				 calculate(); 
			   
			   get_material_price(uom_id,material_id,value,dist_id);
			   get_material_alt_packing_size(uom_id,material_id,value);
			   
             });

			  
		
    };	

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
<!--end add row	-->
  <!--get_material_uom-->
	function get_material_details(material_id1,row){
		//alert(material_id1);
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
			     document.getElementById('pricing_plan_applied').value =price_result[1];                   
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
		         <!--for lebel   pruchase_quantity requisition_quantity-->
				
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

	

