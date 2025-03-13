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
	   	Purchase Info Record		 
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

	  <form class="" onsubmit="return checkForm(this);" data-toggle="validator" id="invoiceForm" action="{{ route('purchase_store_info') }}" method="post">
	  {{ csrf_field() }}
	  <div class="form-group row">
		 
	  {{--  <div class="col-md-4" id="first_pir_no" >
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> PIR Number:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="text" id="" name="purchase_info_record_number" class="form-control" value="" autocomplete="off" readonly >
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4" id="first_pir_date" >
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> PIR Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="date" id="p_info_date" name="p_info_date" class="form-control" autocomplete="off"  >
	    </div>     <!--position-relative form-group-->
	  </div>	
	 	 --}}

	   
	   
		 <div class="col-md-4">
	      <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="discount_applied_on" class=""> Supplier Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<select class="mb-2 form-control" name="supplier_id" id="supplier_id" > 
			<option value=""></option>  
			@foreach($supplier_name as $supplier)
			<option value="{{$supplier->id}}" >{{ $supplier->supplier_code}} - {{$supplier->supplier_name}}</option>	
			@endforeach
            </select>
			  <input   type="hidden" id="flag_type" name="flag_type" class="form-control" value="" autocomplete="off" required >
         </div>
       </div>	

	   <div class="col-md-4" id="first_address" >
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Address:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input   type="text" id="address" name="address" class="form-control" value="" autocomplete="off" readonly >
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4" id="first_country" >
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Country:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input   type="text" id="country_id" name="" value="" class="form-control" autocomplete="off"  readonly>
		   <input   type="hidden" id="country_store" name="country_id" value="" class="form-control" autocomplete="off" >		  
	    </div>     <!--position-relative form-group-->
	  </div>	

	    <div class="col-md-4" id="first_corrency" >
		<div class="position-relative form-group">
		 <label class="font-weight-bold ml-2"  for="" class=""> Currency<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input  autocomplete="off" maxlength="200" name="" id="currency_first"  type="text" class="form-control" value=""  readonly>
		   <input  autocomplete="off" maxlength="200" name="currency_id" id="currency_ids"  type="hidden" class="form-control" value=""  >
		</div>    <!--position-relative form-group-->
	   </div>

	   <div class="col-md-4" id="first_infor_type" >
	      <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="info_record_type" class=""> Info Record Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<select class="mb-2 form-control" name="info_record_type" id="info_record_type_first"   >										
	         @if(request()->route('id')) 												
	            <option>   </option>
	            <option {{ $get_data->info_record_type == 'Standard' ? 'selected' : '' }} value ="Standard">Standard</option>
	            <option {{ $get_data->info_record_type == 'Sub-Contractor' ? 'selected' : '' }}   value="Sub-Contractor">Sub-Contractor</option>                                            
	            <option {{ $get_data->info_record_type == 'Service' ? 'selected' : '' }}   value="Service">Service</option>                                            
	         @else 
	            <option>   </option>
	            <option value ="Standard">Standard</option>
	            <option value="Sub-Contractor">Sub-Contractor</option>
	            <option value="Service">Service</option>
	         @endif	
	       </select>
         </div>
       </div>	 
	  
	   <div class="col-md-4 " id="first_remark" >
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input  autocomplete="off" maxlength="200" name="comment" id="comment"  type="text" class="form-control" value=""  >		
		</div>     <!--position-relative form-group--> 
	   </div>  

	    {{-- all ready supplier store start code   --}}
		
	   <div class="col-md-4" id="second_address" style="display:none">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Address:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input   type="text" id="address_second" name="address1" class="form-control" value="" autocomplete="off" readonly >
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4" id="second_country" style="display:none">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Country:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input   type="text" id="country_second" name="" value="" class="form-control" autocomplete="off"  readonly>
		   <input   type="hidden" id="country_second_store" name="country_id1" value="" class="form-control" autocomplete="off" >		  
	    </div>     <!--position-relative form-group-->
	  </div>

	    <div class="col-md-4" id="second_currency" style="display:none">
		<div class="position-relative form-group">
		 <label class="font-weight-bold ml-2"  for="" class=""> Currency<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input  autocomplete="off" maxlength="200" name="" id="currency_show"  type="text" class="form-control" value=""  readonly>
		   <input  autocomplete="off" maxlength="200" name="currency_id1" id="currency_id_second"  type="hidden" class="form-control" value=""  >
		</div>    <!--position-relative form-group-->
	   </div>	

	   <div class="col-md-4" id="second_infortype" style="display:none">
	      <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="info_record_type" class=""> Info Record Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input  autocomplete="off" maxlength="200" name="info_record_type1" id="info_record_type_second"  type="text" class="form-control" value=""  readonly> 
         </div>
       </div>		
	     
	   <div class="col-md-4 " id="second_remark" style="display:none">
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input  autocomplete="off" maxlength="200" name="comment1" id="remark_second"  type="text" class="form-control" value="" readonly >		
		</div>     <!--position-relative form-group--> 
	   </div>

	    <div class="col-md-4 " id="" >
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Currency Price<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input  autocomplete="off" maxlength="200" name="" id="converson_details"  type="text" class="form-control" value="" readonly >		
		</div>     <!--position-relative form-group--> 
	   </div>
 {{-- all ready supplier store end code   --}}
<!--  add row -->
         <section>  
	  <div class="panel panel-footer "  >
	  <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	 
       <table class="table table-bordered users " id="myTable" style="width: 102%;">
        <thead>
         <tr>
		 
		   <th id="mt" style="min-width:440px; text-align: center;">Material</th>
		   <th  id="um" style="min-width: 110px; text-align: center;">UOM</th>
		   <th  id="qt" style="min-width:160px; text-align: center;">Current Base Price</th>
		   <th style="min-width:120px; text-align: center;">Currenct Specific Currency Price</th> 
		   <th style="text-align: center; min-width:120px;">Price in Base Currency</th>  
		   <th style="min-width: 120px; text-align: left;">New Price in Transaction</th>
		   <th style="text-align: center; min-width:120px;">Effective From</th> 
		   <th id="del"></th>       
		 </tr> 
	    </thead>
							 
		<tbody id="dynmic_row">
		 <tr id="row_0">
		  <td style="" id="mitem_0" > 
		   <select type="text" id="get_material_0" name="material_name[]" class="form-control get_material" required="" >
		   <option value=""></option>
			@foreach($material as $material_name)
		   <option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			@endforeach
		   </select>
		     <input autocomplete="off" value=""  id="get_brand_0" type="hidden" name="" class="form-control brand">
			 <input autocomplete="off" value=""  id="get_material_category_0" type="hidden" name="" class="form-control material_category"> 
		  </td>
		  <td id="uitem_0">
		   <select  id="uom_0" name="uom[]" class="form-control get_uom"> 
		    <option value=""></option> </select> 
		  </td> 
		 
		  <td id="pitem_0"> 
		    <input autocomplete="off" value=""  id="lprice_0" type="text" name="" class="form-control lprice" readonly>   
		   <input autocomplete="off" value=""  id="price_0" type="hidden" name="price[]" class="form-control price" required=""> 
		   <input autocomplete="off" value=""  id="packing_size_0" type="hidden" name="" class="form-control packing_size">
		   <input autocomplete="off" value=""  id="begpacking_size_0" type="hidden" name="" class="form-control begpacking_size">
		  </td>
		  <td id="ditem_0">
		   <label   class="ldiscount font-weight-bold ml-4 " id="ldiscount_0" for="comment">     </label>
		   <input autocomplete="off" value=""  id="discount_0" type="hidden" name="discount[]" class="form-control discount">  
		  </td> 
		  <td id="vitem_0" style="text-align: center;">
		   <label  class="lvat font-weight-bold" id="lvat_0" for="comment">     </label>
		   <input autocomplete="off" value=""  id="vat_0" type="hidden" name="vat[]" class="form-control vat" required="">  
		  </td>
		  <td id="naitem_0" > 
		   <input autocomplete="off" value=""  id="price_in_transction_0" type="text" name="price_in_transction[]" class="form-control price_in_transction" required>  
		     <input autocomplete="off" value=""  id="revised_rate_specific_0" type="hidden" name="revised_rate_specific[]" class="form-control revised_rate_specific revise_rate_specific"> 
		  </td> 
		   <td id="naitem_0">
		   <input autocomplete="off" value=""  id="formdate_0" type="date" name="date[]" class="form-control date" required> 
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
					 
					<br><br><br> 
	  <div class="row ">
       <div class="col-md-5 ml-5">
	   </div>
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('purchase_order_list')}}" class="mt-3 btn btn-danger ml-2  btn-lg">Cancel</a> 
		
	   </div>  </div>    <!--row--> 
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
    $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#info_record_type_first').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#payment_term_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 

	
	          $("#distributor").change(function(){
				  var distibutor_id= jq('#distributor').val();
				  get_outlet_warehouse(distibutor_id);
			 
		         });
		   
		          @if(count($distibutor)<=1)
		            var distibutor_id= jq('#distributor').val();
				 	get_outlet_warehouse(distibutor_id);
		          @endif
	
  
  
	
	 
	   
  $("#supplier_id").change(function(){
		//alert('hello');
	var supplier_id = jq('#supplier_id').val();
	$('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#supplier_id')[0].sumo.reload();
	
	get_supplier_tin(supplier_id);
	});
  function get_supplier_tin(supplier_id){

	jq.ajax({
    url: "{{ URL('purchase_info_suppler_details/') }}"+"/" +supplier_id,       
    type:"GET",
    success:function(respons){
           
            if(respons){
				  
			   var result=respons.split("-");
			    if(result[8]){
					//alert("d");
				jq('#address_second').val(result[0]);
				jq('#country_second').val(result[2]+' - '+result[3]); 
				jq('#country_second_store').val(result[1]); 				 
				jq('#currency_show').val(result[5]); 
				jq('#remark_second').val(result[7]); 
				jq('#info_record_type_second').val(result[10]); 
				jq('#currency_id_second').val(result[8]); 
				jq('#converson_details').val(result[9]); 
				jq('.revise_rate_specific').val(result[9]); 
				jq('#flag_type').val(result[6]);	
				
				jq('#second_pir_no').show(); 
				jq('#second_pir_date').show();
				jq('#second_country').show();
				jq('#second_address').show();
				jq('#second_infortype').show();
				jq('#second_currency').show();
				jq('#second_remark').show();
				 
				jq('#first_address').hide();
				jq('#first_country').hide();
				jq('#first_infor_type').hide();
				jq('#first_corrency').hide();
				jq('#first_remark').hide();
				jq('#first_pir_date').hide();
				jq('#first_pir_no').hide();

			}	else{
					//alert("l");
				jq('#address').val(result[0]);
				jq('#country_id').val(result[2]+' - '+result[3]); 
				jq('#country_store').val(result[1]); 
				jq('#currency_ids').val(result[6]); 
				jq('#currency_first').val(result[4]); 
			    jq('#converson_details').val(result[7]); 
				jq('.revise_rate_specific').val(result[7]); 	
				jq('#flag_type').val(result[5]);

				jq('#second_country').hide();
				jq('#second_address').hide();
				jq('#second_infortype').hide();
				jq('#second_currency').hide();
				jq('#second_remark').hide();
				 
				jq('#first_address').show();
				jq('#first_country').show();
				jq('#first_infor_type').show();
				jq('#first_corrency').show();
				jq('#first_remark').show();
			 
				}
  				 var datasss=respons.split("-");
				 if(datasss[8]){ 
			 
				jq('#second_country').show();
				jq('#second_address').show();
				jq('#second_infortype').show();
				jq('#second_currency').show();
				jq('#second_remark').show();
				 
				jq('#first_address').hide();
				jq('#first_country').hide();
				jq('#first_infor_type').hide();
				jq('#first_corrency').hide();
				jq('#first_remark').hide();
				 

			}	else{
				 
				jq('#second_pir_no').hide();
				jq('#second_pir_date').hide();
				jq('#second_country').hide();
				jq('#second_address').hide();
				jq('#second_infortype').hide();
				jq('#second_currency').hide();
				jq('#second_remark').hide();
				 
				jq('#first_address').show();
				jq('#first_country').show();
				jq('#first_infor_type').show();
				jq('#first_corrency').show();
				jq('#first_remark').show();
				jq('#first_pir_date').show();
				jq('#first_pir_no').show();
				}

				 						
			}
         
          }
       });
     }
 
	 
 });
<!--row calculation-->
 jq('tbody').delegate('.price_in_transction,.revised_rate_specific','focusout',function(){
		 
        var tr=jq(this).parent().parent();
        var price_in_transction=tr.find('.price_in_transction').val();
		var begpacking_size1=tr.find('.begpacking_size').val();
        
	    tr.find('.price_in_transction').prop('readonly', true);
		/* This section for discount */
		 
		var value=tr.find('.rowm').val(); 

    	var price=tr.find('.revised_rate_specific').val();
  
    	   var total=(price_in_transction*price);
			 
			 var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

                    tr.find('.lvat').text(total_value1);
                    tr.find('.vat').val(total);
					tr.find('.price').val(total);

					var store_no=tr.find('.price_in_transction').val();
 					tr.find('.discount').val(store_no);
	

		setTimeout(function(){
			tr.find('.price_in_transction').prop('readonly', false); 
		  //  calculate();  
		}, 1000);
		


    });

	 
	
<!-- reset value-->
<!--total calculation-->
 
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
	 var distributor_id =  jq('#distributor').val();
     if(!distributor_id=='')
	 {
		dist_id=distributor_id;
	 }
	    
	   var row=0; 
	   reset_value1(row);
			// calculate(); 
	   get_material_details(material_id1,row);
	 //  is_vat(material_id1,row);
	  // is_excise(material_id1,row);
	   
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
			// calculate(); 
		   get_material_price(uom_id,material_id,row,dist_id);
		   get_material_alt_packing_size(uom_id,material_id,row);
		   
		 });
	
    function addRow(value)
    {
		var conversion=jq('#converson_details').val();
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""><input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="" class="form-control material_category"></td>'+

	    '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control"><option value=""></option></select> </td>'+

        '<td id="pitem_'+value+'"><input readonly type="text" value="" id="lprice_'+value+'" class="form-control lprice"><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="" class="form-control begpacking_size"> </td>'+
		
        ' <td id="ditem_'+value+'"><label    class="ldiscount font-weight-bold ml-4 " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"></td>'+
		
		
		'<td id="vitem_'+value+'"><label  class="lvat font-weight-bold" id="lvat_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required=""> <input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
		
        '<td id="naitem_'+value+'"><input autocomplete="off" value=""  id="price_in_transction_'+value+'" type="text" name="price_in_transction[]" class="form-control price_in_transction" required><input autocomplete="off" value="'+conversion+'"  id="revised_rate_specific_'+value+'" type="hidden" name="revised_rate_specific[]" class="form-control revised_rate_specific"> </td>'+

		 '<td id="naitem_'+value+'"><input autocomplete="off" value=""  id="formdate_'+value+'" type="date" name="date[]" class="form-control date" required> </td>'+
        
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->   
		    get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				var dist_id=0;
		       var material_id =  jq('#get_material_'+value+'').val();
			   var distributor_id =  jq('#distributor').val();
				if(!distributor_id=='')
				{
					dist_id=distributor_id;
				}
			   reset_value1(value);
			  // calculate();
			   
			   get_material_details(material_id,value);
			  // is_vat(material_id,value);
			  // is_excise(material_id,value);
			   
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
			   var distributor_id =  jq('#distributor').val();
				if(!distributor_id=='')
				{
					dist_id=distributor_id;
				}
			     reset_value1(value);
				// calculate(); 
			   
			   get_material_price(uom_id,material_id,value,dist_id);
			   get_material_alt_packing_size(uom_id,material_id,value);
			   
             });
		
    };	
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
	 
	  //function is_vat(material_id1,row){
				 
		// jq.ajax({
		//      url: "{{ URL('purchase_material_vat/') }}"+"/" +material_id1,
       //       type:"GET",
              
       //   success:function(respons)
      //    {
		//		 document.getElementById('isvat_'+row+'').value =respons;
      //    }
      // });
    // }
	 
	// function is_excise(material_id1,row){
				 
		// jq.ajax({
	//	      url: "{{ URL('purchase_material_excise/') }}"+"/" +material_id1,
      //        type:"GET",
              
      //    success:function(respons)
      //    {
		//		 document.getElementById('isexcise_'+row+'').value =respons;
			
       //   }
      // });
   //  }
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
				//  document.getElementById('price_'+row+'').value =price_result[0];
				 document.getElementById('lprice_'+row+'').value =price_result[0];
			  //   document.getElementById('pricing_plan_applied').value =price_result[1];
                   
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
		     //   document.getElementById('price_'+row+'').value ='';
		      //  document.getElementById('vat_'+row+'').value ='';
		       
		       // document.getElementById('excise_'+row+'').value ='';
		      //  document.getElementById('qty_'+row+'').value ='';
		     //   document.getElementById('discount_'+row+'').value ='';
		        <!--for lebel-->
				//document.getElementById('lprice_'+row+'').innerHTML='';
		     //   document.getElementById('ldiscount_'+row+'').innerHTML=''
		       // 	document.getElementById('lexcise_'+row+'').innerHTML='';
		     //   document.getElementById('lvat_'+row+'').innerHTML='';
		     }
	 
<!-- Deleting row-->
  function deleteRow(r,row) {
	//$('#submit').prop('disabled', true);	
	//$('.loadering').show();
	 
        if(row==0){
            			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
		//$('.loadering').hide();
		//$('#submit').prop('disabled', false);	

        }
		else{
	 		var i = r.parentNode.parentNode.rowIndex;
            document.getElementById("myTable").deleteRow(i);
			
     //  calculate();
    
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
		width:150px !important;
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

	

