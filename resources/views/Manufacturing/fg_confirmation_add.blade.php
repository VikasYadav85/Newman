@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }}  FG
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('fg_confirmation_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
			
       @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
		 <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
	   @endif 

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body">  
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('fg_confirmation_save') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}

	 <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">FG Confirmation Code <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <input autocomplete="off"  type="text" id="fg_confirmation_code" name="fg_confirmation_code" class="form-control" value="{{$last_code}}" readonly required>
			</div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	 <select class="form-control" name="production_id12" id="production_id" required>
                   <option value=""></option>
				   @foreach($production as $production_data)
                   <option data-id="{{$production_data->batch_number}}" value="{{$production_data->id}}-{{$production_data->batch_number}}">{{$production_data->production_order}} - {{$production_data->material_name}}</option>

				   @endforeach
                </select>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Product<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <input class="mb-2 form-control" type="text" name="product" id="product" value="" required readonly>  
		         <input class="mb-2 form-control" type="hidden" name="product_id" id="product_id"  value="" required>  
				 <input class="mb-2 form-control" type="hidden" name="batch_number" id="btch_id"  value="" required>  
				 <input class="mb-2 form-control" type="hidden" name="production_id" id="prd_id"  value="" required>  
                 
	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Bill Of Material<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <input class="mb-2 form-control" type="text" name="bill_of_material" id="bill_of_material" value="" required readonly>  
		         <input class="mb-2 form-control" type="hidden" name="bill_of_material_id" id="bill_of_material_id" value="" required readonly>  
                  
	    	</div>       <!--position-relative form-group-->
		</div>
        
		<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Work Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="work_center" name="work_center" class="form-control " value="" required readonly>
		    	<input autocomplete="off"  type="hidden" id="work_center_id" name="work_center_id" class="form-control " value="" required readonly>
				<input autocomplete="off"  type="hidden" id="total_consumed" name="total_consumed" class="form-control " value="">
		   </div>     <!--position-relative form-group-->    
	   </div>
 
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Actual Produced Qty<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="qty_to_produced" name="qty_to_produced" class="form-control " value="" required  readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>
  
 </div> 

     <div class="mb-3 card">

        <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
			  
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="active nav-link">FG Confirmation</a></li>
		<li id="account_details" class="nav-item "><a data-toggle="tab" href="#tab-eg115-2" class=" nav-link">Quality Confirmation
        </a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Batch Details</a></li>
	  
	   </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	   
     <div class="tab-pane active" id="tab-eg115-1" role="tabpanel">
      <section> 
	  <div class="panel panel-footer"> 
       <table class="table table-bordered users " id="myTable1" style="width: 100%;">
        <thead>
         
		 <tr>
			<th>S.No.</th>
			<th style='width: 24%;'>Product</th>
			<th>Unit</th>
			<th style='width: 13%;'>Weight (Gms)</th>
			<th>Confirmed FG</th>
			<th>Consumed Semi-Finshed (Kg)</th>
		</tr>      
		 
	    </thead>
							 
		 <tbody id="dynmic_row">
		 
		 </tbody> 
       </table>
	      <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow1" >
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
 
      </div>
      </section>
       
		 
	  <div class="full-width-box">
       <table class="table  table-bordered float-right auto-width-table">
         <tbody>
			<tr>
				<td class="bg-faded">
				<strong class="float-left">Total Consumed (Kg)</strong>
				</td>
				<td id="" class="font-weight-bold">  
				<span class="font-weight-bold ml-1 float-right" id="footer_total">0.00</span>
				</td> 
			</tr>
          </tbody>
	   </table>
	  </div>
     
     

	 </div>
   
   <div class="tab-pane" id="tab-eg115-2" role="tabpanel">
     <section> 
      
	  <div class="panel panel-footer"> 
       <table class="table table-bordered users " id="myTable2" style="width: 100%;">
        <thead>
         <tr> 
		    <th>S.No.</th>
			<th style="width: 24%;">Product</th>
			<th>Unit</th>
			<th style="width: 13%;">Weight (Gms)</th>
			<th>Confirmed FG</th>
			<th>Consumed Semi-Finshed (Kg)</th>
			<th>Confirm Quantity</th>
			<th>Remark</th>
		         
		 </tr>
	    </thead>
							 
		 <tbody id="dynmic_row_data">
		  
		 </tbody> 
       </table>
	       
      </div>
        </section>
		 
		<div class="full-width-box">
          <table class="table  table-bordered float-right auto-width-table">
            <tbody>
				<tr>
					<td class="bg-faded">
					<strong class="float-left">Total Consumed (Kg)</strong>
					</td>
					<td id="" class="font-weight-bold">  
					<span class="font-weight-bold ml-1 float-right" id="footer_total1">0.00</span>
					</td> 
				</tr> 
			</tbody>
		 </table>
	    </div>

   </div>
  
   <div class="tab-pane  " id="tab-eg115-3" role="tabpanel">
   <section> 
     
   <div class="panel panel-footer"> 
       <table class="table table-bordered users " id="myTable3" style="width: 100%;">
        <thead>
         
		 <tr>
		    <th>S.No.</th>
			<th style='width: 24%;'>Product</th>
			<th>Confirmed FG</th>
			<th>Consumed Semi-Finshed (Kg)</th>
			<th>Batch Number</th>
			<th>Manufacturing Date</th>
			<th>Expiry Date</th>
		</tr>      
		 
	    </thead>
							 
		 <tbody id="dynmic_row1">
		  
		 </tbody> 
       </table>
	       
      </div>
     </section> 
   </div>
 
   <!-- Modal HTML -->
   <div class="modalpopup"> </div>

    <!-- Modal HTML -->
  
  </div>
 </div>
</div> <!--mb-3 card-->
		 
	      <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1" >Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1">Save</button> 
			@endif
			<a href="{{route('asset_work_order_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

 <script>
      var jq = $.noConflict();
     
			$(".submit1").click(function(){
				var flag='';
				jq('.check_req').each(function(){
					var check=jq(this).val();
					
					if(!check){
						flag=1;
					
					} 
				
				});
				
				if(flag==1){
					
					Swal.fire({
				
				icon: 'error',
				title: 'Please Fill All Mandatory Fields',
				showConfirmButton: false,
				
				timer: 2000
					})
				}
				
			});
			
			 
   jq(document).ready(function(){

	@if(Session::has('successMessage'))
	   var toster=jq('#toster_id').val();
	    if(toster!='')
		 {
			Swal.fire({
			 
			icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000
			})
		 }
			
			{{ Session::forget('successMessage') }}
			
      @elseif(Session::has('alertMessage'))
		var toster=jq('#toster_id').val();
		 if(toster != '')
		  {
			Swal.fire({
		    icon: 'warning',
			title: ''+toster,
			showConfirmButton: true
			// timer: 3000
			})
		  }
			{{ Session::forget('alertMessage') }}

		@endif

     $('#production_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#get_material12_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#uom_id_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
	  
	 $('#production_id').on('change',function(){
         var production_id=$('#production_id').val().split("-");
         var production_id=$('#production_id').val();

		 jq('#prd_id').val(production_id[0]);
		 jq('#btch_id').val(production_id[1]);

		  var batch_number=production_id[1];
	 
		  get_product_data(production_id[0]);
		  get_fg_confirmation(production_id[0]);
		  get_quality_confirmation(production_id[0]);
		  get_batch_details(production_id[0]);
		 
		  updateSrNo();
	 }); 
  
	 function get_product_data(product)
	  {

			jq.ajax({
				url:"{{URL('get_product_data/')}}"+"/"+product,
				type:"GET",
				success:function(response){
					 
                        jq('#product').val(response.material_code +"-"+ response.material_name);
                        jq('#product_id').val(response.mat_id);
						jq('#bill_of_material').val(response.bom_code +"-"+ response.bom_name);
                        jq('#bill_of_material_id').val(response.bom_id);
						jq('#work_center').val(response.work_center_code +"-"+ response.work_center_name);
                        jq('#work_center_id').val(response.work_id);
                        jq('#qty_to_produced').val(response.produced_qty);
				}

			})
	  }
 
	  function calculate(){
	 
	    var footer_total=0;
	    setTimeout(function(){
			
			jq('.consumed_semi_finisheddata').each(function() {
				var total=jq(this).val()-0;
				footer_total+=total;
			     
			   });
			 var footer_total_value = footer_total.toLocaleString(

			   undefined, 
			   { minimumFractionDigits: 2 }
			  );
			 document.getElementById("footer_total").innerHTML  = footer_total_value;
			 document.getElementById("footer_total1").innerHTML  = footer_total_value;
			 document.getElementById("total_consumed").value  = footer_total_value;
			 document.getElementById("footer_totali").value = footer_total;
		 }, 200);

		} 
  
	 function get_fg_confirmation(product)
	   {

			jq.ajax({
				url:"{{URL('get_fg_confirmation/')}}"+"/"+product,
				type:"GET",
				success:function(response){
					  
					  var data = jQuery.parseJSON(response);
				      $('#dynmic_row').html(data.html);
				      
					  const confirm_fg = document.getElementById("confirm_fg_1");
					  const net_weight = document.getElementById("net_weight_1");
						 
						confirm_fg.addEventListener("focusout", function(event) {
							const firstValue = parseFloat(net_weight.value);
							var secondValueText= event.target.value;
							const secondValue = parseFloat(secondValueText) || 0;
							const result = (firstValue/1000) * secondValue;
							const decimalPlaces1 = 2;  
                            const formattedQty1 = result.toFixed(decimalPlaces1);
							$('#consumed_semi_finisheddata_1').val(result);
							$('#consumed_semi_finished_1').val(formattedQty1);
							$('#confirm_fg1_1').val(secondValue);
							$('#consumed_semi_finished1_1').val(formattedQty1);
							$('#confirm_fg2_1').val(secondValue);
                            $('#consumed_semi_finished2_1').val(formattedQty1);
							calculate()
						  
							const consumed_semi_finished2 = document.getElementById("consumed_semi_finished1_1");
						    const confirm_qty1 = document.getElementById("confirm_qty1_1");
                           
							confirm_qty1.addEventListener("focusout", function(event) {
								const firstValue = parseFloat(consumed_semi_finished2.value);
								const secondValueText = event.target.value;
								const secondValue = parseFloat(secondValueText) || 0;
								
								if (firstValue < secondValue) {
									Swal.fire({
			 
										icon: 'warning',
										title: 'Please Select Equal Or Less than Amount To Consumed Quantity',
										showConfirmButton: true,
										timer: 4000
										})
								}
							});

						});
 
						$('#get_material_1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                        $('#uom_id_1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						var production_id =  jq('#production_id').val();
 

						$('#get_material_1').change(function(){
			 
						var material_id =  jq('#get_material_1').val();
						 
						i=1;
						   
							get_fg_confirmation_detyail_netweight(material_id,i);
							get_fg_confirmation_detyail_netweight1(material_id,i);
							get_fg_confirmation_detyail_netweight2(material_id,i);
							get_shelf_days_of_material_confirmation(production_id,material_id,i)
							get_fg_confirmation_detyail_uom(material_id,i);
							get_fg_confirmation_detyail_uom1(material_id,i);
							get_fg_confirmation_detyail_uom2(material_id,i);
							get_fg_confirmation_detyail1(material_id,i);
							get_fg_confirmation_detyail2(material_id,i);
						// 	var selectedOption = $('#get_material_' + i + ' option:selected');
                        //    var get_materialq_name = selectedOption.text();
						//    console.log(get_materialq_name,selectedOption);
					    }); 
					    var product =  jq('#product_id').val();

					get_fg_confirmation_manufacturing(production_id,product,i);
 
				}
			});
	   }


	 function get_quality_confirmation(product)
	   {

			jq.ajax({
				url:"{{URL('get_quality_confirmation/')}}"+"/"+product,
				type:"GET",
				success:function(response){
					  
					  var data = jQuery.parseJSON(response);
				      $('#dynmic_row_data').html(data.html);
				      
					  const confirm_fg = document.getElementById("confirm_fg1_1");
					  const net_weight = document.getElementById("net_weight1_1");
						
						confirm_fg.addEventListener("focusout", function(event) {
							const firstValue = parseFloat(net_weight.value);
							var secondValueText= event.target.value;
							const secondValue = parseFloat(secondValueText) || 0;
							const result = (firstValue/1000) * secondValue;
							const decimalPlaces1 = 2;  
                            const formattedQty1 = result.toFixed(decimalPlaces1);
							$('#consumed_semi_finished1_1').val(formattedQty1);
						});

						$('#get_material1_1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                        $('#uom_id1_1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						var production_id =  jq('#production_id').val();
						// get_fg_confirmation_detyail1(production_id,1);

						$('#get_material1_1').change(function(){
			 
							var material_id =  jq('#get_material1_1').val();
						 
							i=1;
						get_fg_confirmation_detyail_netweight1(material_id,i);
						get_shelf_days_of_material_confirmation(production_id,material_id,i)
						get_fg_confirmation_detyail_uom1(material_id,i);


					}); 
		           var product =  jq('#product_id').val();

					get_fg_confirmation_manufacturing(production_id,product,i);

				}
			})
	   }



	   function get_batch_details(product)
	    {

			jq.ajax({
				url:"{{URL('get_batch_details/')}}"+"/"+product,
				type:"GET",
				success:function(response){
					  
					  var data = jQuery.parseJSON(response);
				      $('#dynmic_row1').html(data.html);
				      
					  const confirm_fg = document.getElementById("confirm_fg2_1");
					  const net_weight = document.getElementById("net_weight2_1");
						confirm_fg.addEventListener("focusout", function(event) {
							const firstValue = parseFloat(net_weight.value);
							var secondValueText= event.target.value;
							const secondValue = parseFloat(secondValueText) || 0;
							const result = (firstValue/1000) * secondValue;
						 
							const decimalPlaces1 = 2;  
                            const formattedQty1 = result.toFixed(decimalPlaces1);
							$('#consumed_semi_finished2_1').val(formattedQty1);
							 
						});

						$('#get_material2_1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                        $('#uom_id2_1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						var production_id =  jq('#production_id').val();
						// get_fg_confirmation_detyail2(production_id,1);

						$('#get_material2_1').change(function(){
			 
						var material_id =  jq('#get_material2_1').val();
						 
						i=1;
						get_fg_confirmation_detyail_netweight2(material_id,i);
						// get_fg_confirmation_manufacturing(production_id,material_id,i);
						get_shelf_days_of_material_confirmation(production_id,material_id,i)
						get_fg_confirmation_detyail_uom2(material_id,i);


					}); 
		              var product =  jq('#product_id').val();

					get_fg_confirmation_manufacturing(production_id,product,i);

				}
			})
	    }
    

		  const tableBody = $('#myTable1 tbody');
		 
	        let i = 1;
		  
			function updateSrNo()
			 {
					$('#myTable1 tbody tr').each(function(i) {
						$(this).find('td:first').text(i + 1);
					});
					
					$('#myTable2 tbody tr').each(function(i) {
						$(this).find('td:first').text(i + 1);
					});
					$('#myTable3 tbody tr').each(function(i) {
						$(this).find('td:first').text(i + 1);
					});
             }

			$('.addRow1').click(function () {
				 
				var production_id=$('#production_id').val();
				 
				if(production_id!='')
				 {
					 
				    	i++;  
					 
						addRow(i);
						addRow1(i);
						addRow2(i);
						updateSrNo(i);
					  
				 }   
				else{
					Swal.fire({
					icon: 'warning',
					title: 'Please Select The Production',
					showConfirmButton: true,
					timer: 4000
					});
				}
               
			});

		   function addRow(i)
			{
				const rowIdentifier = 'row_' + i;
			    const newRow = $('<tr>').attr('data-row-identifier', rowIdentifier);
			  newRow.html(`
				<td id="spareamunt_${i}" ><label class="spare_amunt_text font-weight-bold ml-4" id="index_${i}" for="comment">${i}</label>
				</td>     
				<td style="width: 15%;" id="mitem_${i}"><select class="form-control get_material" name="material_name[]" id="get_material_${i}"> 
				</select><input autocomplete="off" value="" id="get_material12345_${i}" type="hidden" name="get_material12345[]" class="form-control get_material12345"><input autocomplete="off" value="" id="pachage_uom_${i}" type="hidden" name="pachage_uom[]" class="form-control pachage_uom"><input autocomplete="off" value="" id="pachage_qty_${i}" type="hidden" name="pachage_qty[]" class="form-control pachage_qty">
				</td>
				<td id="uitem_${i}" style="width: 10%;" ><input class="form-control uom" type="text" name="uom[]" id="uom_${i}" readonly><input class="form-control uom_id" type="hidden" name="uom_id[]" id="uom_id_${i}" readonly></td>
				<td id="qitem_${i}" ><input autocomplete="off" value="" id="net_weight_${i}" type="text" name="net_weight[]" class="form-control net_weight" required="" readonly> </td>
				<td id="pqitem_${i}"><input autocomplete="off" value="" id="confirm_fg_${i}" type="text" name="confirm_fg[]" class="form-control confirm_fg" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> </td>
				<td id="titem_${i}" ><input autocomplete="off" value="" id="consumed_semi_finished_${i}" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly> 
				<input autocomplete="off" value="" id="consumed_semi_finisheddata_${i}" type="hidden" name="consumed_semi_finisheddata[]" class="form-control consumed_semi_finisheddata" readonly><input autocomplete="off" value="" id="footer_totali" type="hidden" name="footer_totali" class="form-control"></td><td> <button type="button" class="btn btn-danger font-weight-bold get_row color_change" data-toggle="tooltip" title="Packaging Material">ADD PM
				</button> </td>
				<td> <button type="button" class="btn btn-danger font-weight-bold delete-row"><i class="fa fa-trash" aria-hidden="true" ></i>
				</button> </td>`);
   
                tableBody.append(newRow);
				 
				var production_id=$('#production_id').val();
				var product=$('#product').val();
				get_fg_confirmation_detyail(production_id,i);

				$('#get_material_'+i+'').change(function(){
				 
		          var material_id =  jq('#get_material_'+i+'').val();
				  
			      get_fg_confirmation_detyail_netweight(material_id,i);
				  get_fg_confirmation_detyail_uom(material_id,i);
				  get_fg_confirmation_detyail_netweight1(material_id,i);
				  get_fg_confirmation_detyail_uom1(material_id,i);
				  get_fg_confirmation_detyail1(material_id,i);
				  get_fg_confirmation_detyail2(material_id,i);
				  get_shelf_days_of_material_confirmation(production_id,material_id,i)
 
				                const confirm_fg = document.getElementById("confirm_fg_"+i);
								const net_weight = document.getElementById("net_weight_"+i);
									
								   confirm_fg.addEventListener("focusout", function(event) {
									const firstValue = parseFloat(net_weight.value);
									var secondValueText= event.target.value;
									const secondValue = parseFloat(secondValueText) || 0;
									const result = (firstValue/1000) * secondValue;
									const decimalPlaces1 = 2;  
									const formattedQty1 = result.toFixed(decimalPlaces1);
							        $('#consumed_semi_finisheddata_'+i).val(result);

									$('#consumed_semi_finished_'+i).val(formattedQty1);
									$('#confirm_fg1_'+i).val(secondValue);
							        $('#consumed_semi_finished1_'+i).val(formattedQty1);
									$('#confirm_fg2_'+i).val(secondValue);
							        $('#consumed_semi_finished2_'+i).val(formattedQty1);
									calculate()
  
									const consumed_semi_finished2 = document.getElementById('consumed_semi_finished1_'+i);
									const confirm_qty1 = document.getElementById('confirm_qty1_'+i);
								
									confirm_qty1.addEventListener("focusout", function(event) {
										const firstValue = parseFloat(consumed_semi_finished2.value);
										const secondValueText = event.target.value;
										const secondValue = parseFloat(secondValueText) || 0;
										
										if (firstValue < secondValue) {
											Swal.fire({
					
												icon: 'warning',
												title: 'Please Select Equal Or Less than Amount To Consumed Quantity',
												showConfirmButton: true,
												timer: 4000
												});
										}
									});

								}); 

              });

                  var product =  jq('#product_id').val();
                  get_fg_confirmation_manufacturing(production_id,product,i);
 
			  }
				$(document).on('click', '.delete-row', function () {
				    const row1 = $(this).closest('tr');
					var rowIndex123 = $(this).closest('tr').index() + 1;
					var rowIndex_data = $(this).closest('tr').index();

				    const rowIdentifier = row1.data('row-identifier');
		            row1.remove();
					$('#myTable2 tbody tr[data-row-identifier="' + rowIdentifier + '"]').remove();
					$('#myTable3 tbody tr[data-row-identifier="' + rowIdentifier + '"]').remove();
					$('#myModal_'+ rowIndex123 +' tbody tr[modal_row_' + rowIndex123 + '_' + rowIndex_data + '').remove(); 

				    $('#myTable1 tbody tr').each(function(row1) {
				       $(this).find('td:first').text(row1 + 1);
					});
					
					$('#myTable2 tbody tr').each(function(row1) {
						$(this).find('td:first').text(row1 + 1);
					});

					$('#myTable3 tbody tr').each(function(row1) {
						$(this).find('td:first').text(row1 + 1);
					});

					$('#myModal_'+ rowIndex123 +' tbody tr[modal_row_' + rowIndex123 + '_' + rowIndex_data + '').each(function(row1) {
						$(this).find('td:first').text(row1 + 1);
					});

			 });
 
			 
			    $(document).on('click', '.get_row', function () {
					var rowIndex = $(this).closest('tr').index() + 1;
				    var get_materialq=$('#get_material_'+rowIndex+'').val();
					var selectedOption = $('#get_material_' + rowIndex + ' option:selected');
                    var get_materialq_name = selectedOption.text();
					if(get_materialq!='')
					 {
						var get_material12345_value = $('#get_material12345_' + rowIndex).val();
					 
						modalpopupdata(rowIndex,get_material12345_value,get_materialq_name);
                        
						jq('#myModal_'+rowIndex+'').modal('show');
						
						 if(get_material12345_value.length ===0)
						  {
								  w=0;
                                  get_popup_material_detyail(rowIndex,w);
								 
								$('#myTable_popup_'+rowIndex+'').on('change', '.get_material12', function() {
									var get_materialq12_values = [];
									
									$('#myTable_popup_'+rowIndex+' tr').slice(1).each(function() {
										var materialValue = $(this).find('.get_material12').val();  
										get_materialq12_values.push(materialValue); 
										$('#get_material12345_'+rowIndex+'').val(get_materialq12_values);
										
									}); 
									 
                                 });
 
							   $('#myTable_popup_'+rowIndex+'').on('keyup', '.qty12', function() {
									var get_qty_values = [];

									$('#myTable_popup_'+rowIndex+' tr').slice(1).each(function() {
										var qty12 = $(this).find('.qty12').val();
									    get_qty_values.push(qty12); 
									}); 
                                   
								   $('#pachage_qty_'+rowIndex+'').val(get_qty_values);
								  
								  $('[data-row-identifier="row_'+rowIndex+'"] .color_change').css('color', 'red');
 								
								});
 
						  }
						else
						 {
							 
							$('#myTable_popup_' + rowIndex + '').on('change', '.get_material12', function() {
								var get_materialq12_values = [];

								$('#myTable_popup_' + rowIndex + ' tr').slice(1).each(function() {
									var materialValue = $(this).find('.get_material12').val();
									get_materialq12_values.push(materialValue);
								});

								// Filter out undefined and null values
								get_materialq12_values = get_materialq12_values.filter(function(value) {
									return value !== undefined && value !== null;
								});

								$('#get_material12345_' + rowIndex + '').val(get_materialq12_values);
								 
							});

							$('#myTable_popup_' + rowIndex + '').on('keyup', '.qty12', function() {
								var get_qty_values = [];

								$('#myTable_popup_' + rowIndex + ' tr').slice(1).each(function() {
									var qty12 = $(this).find('.qty12').val();
									if (qty12 !== undefined && qty12.trim() !== '') { // Check if qty12 is defined and not empty
										get_qty_values.push(qty12);
									}
								});
 
								$('#pachage_qty_' + rowIndex + '').val(get_qty_values);
								$('#pachage_qty12_' + rowIndex + '').val(get_qty_values);
								$('[data-row-identifier="row_'+rowIndex+'"] .color_change').css('color', 'red');

							});
 
 
					     }
                       
					 }
					else
					 {
						Swal.fire({
						 icon: 'warning',
						 title: 'Please Select The Product',
						 showConfirmButton: true,
						 timer: 4000
						});     
					 }
				});
     
         var selectedMaterial = '';
				 
       function modalpopupdata(rowIndex,get_material12345_value,get_materialq_name)
		 {
			  $('#myModalLabel').text('');
			  $('#myModalLabel').text('Packaging Material ('+get_materialq_name+')');
			  
		  var modalHtml = `<div class="modal fade" id="myModal_${rowIndex}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="box-shadow: inset 0px 0rem 0rem rgb(255 255 2);"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="myModalLabel">Packaging Material (${get_materialq_name})</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
           <div class="modal-body"><table class="table table-bordered" id="myTable_popup_${rowIndex}"><thead>
                                    <tr>
                                        <th>Material</th>
                                        <th style="width: 130px;">UOM</th>
                                        <th style="width: 164px;">Qty</th>
                                    </tr> 
                                </thead>
                                <tbody>
                                    <tr id="modal_row_${rowIndex}_0">
                                        <td> 
                                            <select class="form-control get_material12" name="material_name12[]" id="get_material12_${rowIndex}_0"></select>
                                            
                                        </td>
                                        <td>
                                            <select class="form-control uom12" name="uom12[]" id="uom12_${rowIndex}_0">
                                            </select>
                                        </td>
                                        <td>
                                            <input autocomplete="off" value="" id="qty12_${rowIndex}_0" type="text" name="qty12[]" class="form-control qty12" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
                                            <input value="" id="pachage_qty12_${rowIndex}_0" type="hidden" name="pachage_qty12[]" class="form-control pachage_qty12">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <button type="button" class="btn btn-primary add-row-btn" id="add-row-btn">Add Row</button>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                             
                        </div>
                    </div>
                </div>
            </div>`;

		     $('.modalpopup').append(modalHtml);
		     
			      var get_uom123_value = [];
 
		            $('#get_material12_'+rowIndex+'_0').on('change',function(){
						var get_material1=$('#get_material12_'+rowIndex+'_0').val();
						
						get_popup_uom_detyail1(get_material1);  
                     });
 
					function get_popup_uom_detyail1(get_material1)
					 {

							jq.ajax({
								url:"{{URL('get_popup_uom_detyail/')}}"+"/"+get_material1,
								type:"GET",
								success:function(response){
									 
									jq('#uom12_'+rowIndex+'_0').html(response);
									$('#uom12_'+rowIndex+'_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
									$('#uom12_'+rowIndex+'_0')[0].sumo.reload(); 
		 
									var get_uom_values = [];

										$('#myTable_popup_' + rowIndex + ' tr').slice(1).each(function() {
											var uomValue = $(this).find('.uom12').val();
											get_uom_values.push(uomValue);
										});

										// Filter out undefined and null values
										get_uom_values = get_uom_values.filter(function(value) {
											return value !== undefined && value !== null;
										});

										$('#pachage_uom_' + rowIndex + '').val(get_uom_values);

								}
							});
					 }
                }
 
	         const zCounts = {};
					 
				$(document).on('click', '.add-row-btn', function() {
					var rowIndex = $(this).closest('.modal').attr('id').split('_').pop();  
					if (!zCounts[rowIndex]) zCounts[rowIndex] = 0;  
					zCounts[rowIndex]++;
 
						var previousQty12Data = '';  
						var pachage_qty12 = '';  
					//    var rowIndex_data = $(this).closest('tr').index() -1;

						$('#myTable_popup_'+rowIndex+' tr').each(function() {
							var qty12_data = $(this).find('.qty12').val();  
							previousQty12Data = qty12_data;  
							var pachage_qty12= $('.pachage_qty12').val();
							console.log(rowIndex,pachage_qty12,qty12_data);

						}); 
 
					if(previousQty12Data)
					 {
						add_row(rowIndex, zCounts[rowIndex]);

					 }
				    else
				     {
					     Swal.fire({
						 icon: 'warning',
						 title: 'Please Fill The Previous Qty',
						 showConfirmButton: true,
						 timer: 4000
						}); 
					 }				
				});
 

		function add_row(rowIndex, z) {  
			var tableBody123 = $('#myTable_popup_' + rowIndex + ' tbody');  
			new_data = $('<tr id="modal_row_' + rowIndex + '_'+z+'"><td><select class="form-control get_material12" name="material_name12[]" id="get_material12_' + rowIndex + '_' + z + '"></select> </td><td><select class="form-control uom12" name="uom12[]" id="uom12_' + rowIndex + '_' + z + '"></select></td><td><input autocomplete="off" value="" id="qty12_' + rowIndex + '_' + z + '" type="text" name="qty12[]" class="form-control qty12" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td></tr>');

			tableBody123.append(new_data);
			get_popup_material_detyail(rowIndex, z);
			
			$('#get_material12_' + rowIndex + '_' + z).on('change', function() {
                 var uom = $(this).val();
				 get_popup_uom_detyail(uom, rowIndex, z);
			});

			$('#myTable_popup_' + rowIndex + '').on('keyup', '.qty12', function() {
				var get_qty_values = [];

				$('#myTable_popup_' + rowIndex + ' tr').slice(1).each(function() {
					var qty12 = $(this).find('.qty12').val();
					if (qty12 !== undefined && qty12.trim() !== '') { // Check if qty12 is defined and not empty
						get_qty_values.push(qty12);
					}
				});
 
				$('#pachage_qty_' + rowIndex + '').val(get_qty_values);
			});
 
		}

		function get_popup_material_detyail(rowIndex, z) {
			jq.ajax({
				url: "{{URL('get_popup_material_detyail')}}",
				type: "GET",
				success: function(response) {
					jq('#get_material12_' + rowIndex + '_' + z).html(response);
					$('#get_material12_' + rowIndex + '_' + z).SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#get_material12_' + rowIndex + '_' + z)[0].sumo.reload(); 
				}
			}); 
		}

			function get_popup_uom_detyail(uom,rowIndex,z)
			{

					jq.ajax({
						url:"{{URL('get_popup_uom_detyail/')}}"+"/"+uom,
						type:"GET",
						success:function(response){
							 
							jq('#uom12_' + rowIndex + '_' + z).html(response);
							$('#uom12_' + rowIndex + '_' + z).SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
							$('#uom12_' + rowIndex + '_' + z)[0].sumo.reload(); 
 
							var get_uom_values = [];

							$('#myTable_popup_' + rowIndex + ' tr').slice(1).each(function() {
								var uomValue = $(this).find('.uom12').val();
								get_uom_values.push(uomValue);
							});

							// Filter out undefined and null values
							get_uom_values = get_uom_values.filter(function(value) {
								return value !== undefined && value !== null;
							});

							$('#pachage_uom_' + rowIndex + '').val(get_uom_values);

						}
					});
			}

		 function get_fg_confirmation_detyail(production_id,i)
			{

					jq.ajax({
						url:"{{URL('get_fg_confirmation_detyail/')}}"+"/"+production_id,
						type:"GET",
						success:function(response){
							
							jq('#get_material_'+i+'').html(response);
							$('#get_material_'+i+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
							$('#get_material_'+i+'')[0].sumo.reload(); 
 
						}
					});
			}

			function get_fg_confirmation_detyail_uom(production_id,i)
			 {

					jq.ajax({
						url:"{{URL('get_fg_confirmation_detyail_uom/')}}"+"/"+production_id,
						type:"GET",
						success:function(response){
							jq('#uom_'+i+'').val(response.unit_notation);
							jq('#uom_id_'+i+'').val(response.id);
							 
						}
					});
			 }

			 function get_fg_confirmation_detyail_netweight(material_id,i)
			  {

					jq.ajax({
						url:"{{URL('get_fg_confirmation_detyail_netweight/')}}"+"/"+material_id,
						type:"GET",
						success:function(response){
							
							jq('#net_weight_'+i+'').val(response.net_weight);
							jq('#self_life_'+i+'').val(response.shelf_life);
 
						}
					});
			  }
 

		   const tableBody1 = $('#myTable2 tbody');
	        let j = 1;
		  
			$('.addRow2').click(function () {
               	j++;
			    addRow1(j);
				updateSrNo(j);

			});

		   function addRow1(j)
			{
			 const rowIdentifier = 'row_' + j;
			const newRow = $('<tr>').attr('data-row-identifier', rowIdentifier);
			newRow.html(`<td id="spareamunt_${j}">
			                <label class="spare_amunt_text font-weight-bold ml-4" id="index_${j}" for="comment"> ${j}</label>
                         </td>
                         <td style="width: 15%;" id="mitem_${j}"> 
						        <label class="font-weight-bold ml-4" id="get_material1${j}" value=""></label>
								<input value="" id="get_material1_${j}" type="hidden" name="material_name1[]" class="form-control get_material" required="">
                         </td>
                        <td id="uitem_${j}" style="width: 10%;">
							<input autocomplete="off" value=" " id="uom1_${j}" type="text" name="uom1[]" class="form-control uom" required="" readonly>
							<input autocomplete="off" value=" " id="uom_id1_${j}" type="hidden" name="uom_id1[]" class="form-control uom_id" required="">
                        </td>
                        <td id="qitem_${j}"> 
                           <input autocomplete="off" value=" " id="net_weight1_${j}" type="text" name="net_weight1[]" class="form-control net_weight" required="" readonly>
                        </td>
                        <td id="pqitem_${j}"> 
                           <input autocomplete="off" value="" id="confirm_fg1_${j}" type="text" name="confirm_fg1[]" class="form-control confirm_fg" required="" readonly>
                        </td>
                        <td id="titem_${j}"> 
                          <input autocomplete="off" value="" id="consumed_semi_finished1_${j}" type="text" name="consumed_semi_finished1[]" class="form-control consumed_semi_finished" readonly>
                        </td>
                        <td id="titem_${j}"> 
                          <input autocomplete="off" value="" id="confirm_qty1_${j}" type="text" name="confirm_qty1[]" class="form-control confirm_qty" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>
                        </td>
                        <td id="titem_${j}"> 
                          <input autocomplete="off" value="" id="remark1_${j}" type="text" name="remark1[]" class="form-control remark" readonly>
                        </td>
						 `);   

                     tableBody1.append(newRow);
			    }
  

		 function get_fg_confirmation_detyail1(production_id,j)
			{

					jq.ajax({
						url:"{{URL('get_fg_confirmation_detyail_material/')}}"+"/"+production_id,
						type:"GET",
						success:function(response){
							  
							jq('#get_material1_'+j+'').val(response.id);
							jq('#get_material1'+j+'').text(response.material_code +'-'+ response.material_name);
						}
					});
			}

			function get_fg_confirmation_detyail_uom1(production_id,j)
			 {

					jq.ajax({
						url:"{{URL('get_fg_confirmation_detyail_uom/')}}"+"/"+production_id,
						type:"GET",
						success:function(response){
							jq('#uom1_'+j+'').val(response.unit_notation);
							jq('#uom_id1_'+j+'').val(response.id);
							 
						}
					});
			 }

			 function get_fg_confirmation_detyail_netweight1(material_id,j)
			  {

					jq.ajax({
						url:"{{URL('get_fg_confirmation_detyail_netweight/')}}"+"/"+material_id,
						type:"GET",
						success:function(response){
							
							jq('#net_weight1_'+j+'').val(response.net_weight);
							jq('#self_life_'+j+'').val(response.shelf_life);
 
						}
					});
			  }



		   const tableBody2 = $('#myTable3 tbody');
	        let k = 1;
		  
			$('.addRow3').click(function () {
               	k++;
			    addRow2(k);
				updateSrNo(k);

			});

		   function addRow2(k)
			{

			  var batch=jq('btch_id').val();	
			 
			  if(batch){
               var batch1=jq('btch_id').val();
			  }else{
				var batch1="";
			  }
			  const rowIdentifier = 'row_' + k;
			const newRow = $('<tr>').attr('data-row-identifier', rowIdentifier);
			newRow.html(`<td id="spareamunt_${k}">
                           <label class="spare_amunt_text font-weight-bold ml-4" id="index_${k}" for="comment">${k} </label>
                         </td>
						 <td style="width: 15%;" id="mitem_${k}"> 
						        <label class="font-weight-bold ml-4" id="get_material2${k}" value=""></label>
								<input value="" id="get_material2_${k}" type="hidden" name="material_name2[]" class="form-control get_material" required="">
                         </td>
                         
                         <td id="pqitem_${k}"> 
                          <input autocomplete="off" value="" id="confirm_fg2_${k}" type="text" name="confirm_fg2[]" class="form-control confirm_fg" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
                         </td>
                         <td id="titem_${k}"> 
                          <input autocomplete="off" value="" id="consumed_semi_finished2_${k}" type="text" name="consumed_semi_finished2[]" class="form-control consumed_semi_finished"  onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>
                         </td>
                         <td id="titem_${k}"> 
                          <input autocomplete="off" value="${batch1}" id="batch_number2_${k}" type="text" name="batch_number2[]" class="form-control batch_number" readonly>

						  <input autocomplete="off" value="" id="self_life_${k}" type="hidden" name="self_life[]" class="form-control self_life">

                         </td>
                         <td id="titem_${k}"> 
                           <input autocomplete="off" value="" id="manufacturing_date2_${k}" type="date" name="manufacturing_date2[]" class="form-control manufacturing_date" readonly>
                         </td>
                         <td id="titem_${k}"> 
                          <input autocomplete="off" value="" id="expiry_date2_${k}" type="date" name="expiry_date2[]" class="form-control expiry_date" readonly>
                         </td>`);

                      tableBody2.append(newRow);
   
			  }
 

		 function get_fg_confirmation_detyail2(production_id,k)
			{

				jq.ajax({
						url:"{{URL('get_fg_confirmation_detyail_material/')}}"+"/"+production_id,
						type:"GET",
						success:function(response){
							  
							jq('#get_material2_'+k+'').val(response.id);
							jq('#get_material2'+k+'').text(response.material_code +'-'+ response.material_name);
						}
					});
			}

			function get_fg_confirmation_detyail_uom2(production_id,k)
			 {

					jq.ajax({
						url:"{{URL('get_fg_confirmation_detyail_uom/')}}"+"/"+production_id,
						type:"GET",
						success:function(response){
							jq('#uom2_'+k+'').val(response.unit_notation);
							jq('#uom_id2_'+k+'').val(response.id);
							 
						}
					});
			 }
			 
			 function get_fg_confirmation_detyail_netweight2(material_id,k)
			  {

					jq.ajax({
						url:"{{URL('get_fg_confirmation_detyail_netweight/')}}"+"/"+material_id,
						type:"GET",
						success:function(response){
							
							jq('#net_weight2_'+k+'').val(response.net_weight);
							jq('#self_life_'+k+'').val(response.shelf_life);
 
						}
					});
			  }

			 function get_fg_confirmation_manufacturing(production_id,product,k)
			  {

					jq.ajax({
						url:"{{URL('get_fg_confirmation_manufacturing/')}}"+"/"+production_id+"/"+product,
						type:"GET",
						success:function(response){
							 
							  jq('#manufacturing_date2_'+k+'').val(response.manufactured_date);
							  jq('#batch_number2_'+k+'').val(response.batch_number);
  
						}
					});
			  }

			  function get_shelf_days_of_material_confirmation(production_id,material_id,k)
			  {
 
					jq.ajax({
						url:"{{URL('get_shelf_days_of_material_confirmation/')}}"+"/"+production_id+"/"+material_id,
						type:"GET",
						success:function(response){
							 
							  jq('#expiry_date2_'+k+'').val(response);
 
						}
					});  
			  }

	 });
                      
</script>   
 