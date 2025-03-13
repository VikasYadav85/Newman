@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  <div>  FG View </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	   <a href="{{route('fg_stock_confirmation_list')}}" class="mt-3 btn btn-primary btn-lg text-white"><i class="fa fa-arrow-left fa-w-20">
		 </i> Back</a>
	    @if($get_data->status=="Pending")
         <div class="dropdown d-inline-block">
		    <button style="margin: 24px 0px 0px 5px; padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>   
			  <div class="dropdown-menu dropdown">
			   <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-12 col-xl-12"> 
					<a href="{{ URL::to('fg_stock_confirmation_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
				   </div> 
                 </div>
	           </div> 
	          </div> 
	     </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
	    @endif 

	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
	  
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body">  

	@if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 

	 <form id="form" class="" onsubmit="return checkForm(this);" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}

	 <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">FG Confirmation Code</label>
		     <input autocomplete="off"  type="text" id="fg_confirmation_code" name="fg_confirmation_code" class="form-control" value="{{$get_data->fg_code}}" readonly >
			</div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production</label>
			<input autocomplete="off"  type="text" id="fg_confirmation_code" name="fg_confirmation_code" class="form-control" value="{{$get_data->production_order}}" readonly >
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Product</label>
		         <input class="mb-2 form-control" type="text" name="product" id="product" value="{{$material->material_code}}-{{$material->material_name}}" readonly>  
		         
	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Bill Of Material</label>
		         <input class="mb-2 form-control" type="text" name="bill_of_material" id="bill_of_material" value="{{$get_data->bom_code}}-{{$get_data->bom_name}}" readonly>  
		           
	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Work Center</label>
		    	<input autocomplete="off"  type="text" id="work_center" name="work_center" class="form-control " value="{{$get_data->work_center_code}}-{{$get_data->work_center_name}}" readonly>
		    	 
		   </div>     <!--position-relative form-group-->    
	   </div>
 
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Actual Produced Qty</label>
		    	<input autocomplete="off"  type="text" id="qty_to_produced" name="qty_to_produced" class="form-control " value="{{$get_data->qty_to_produced}}" readonly >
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
			<th style='width: 24%;'>Product</th>
			<th>Unit</th>
			<th style='width: 13%;'>Weight (Gms)</th>
			<th>Confirmed FG</th>
			<th>Consumed Semi-Finshed (Kg)</th>
		</tr>      
		 
	    </thead>
							 
		 <tbody id="dynmic_row">
			 @foreach($confirm_details as $key => $confirm_details_data)
		    <tr class="get_row">
			    <td style="width:15%;" id="mitem_{{$key}}">
				   <input class="form-control get_material1" value="{{$confirm_details_data->material_code}}-{{$confirm_details_data->material_name}}" type="text" name="material1[]" id="get_material1_{{$key}}" readonly>
				   <input class="form-control get_material" value="{{$confirm_details_data->product_id}}" type="hidden" name="material[]" id="get_material_{{$key}}" readonly>
				   <input class="form-control header_id" value="{{$confirm_details_data->id}}" type="hidden" name="header_id[]" id="header_id_{{$key}}" readonly>
			    </td>
				<td id="uitem_" style="width: 10%;">
					<input class="form-control uom" value="{{$confirm_details_data->unit_notation}}" type="text" name="uom[]" id="uom_{{$key}}" readonly>
				</td>
				<td id="qitem_">
					<input autocomplete="off" value="{{$confirm_details_data->weight}}" id="net_weight_{{$key}}" type="text" name="net_weight[]" class="form-control net_weight" readonly>
			    </td>
				<td id="pqitem_">
					<input autocomplete="off" value="{{$confirm_details_data->confirmed_fg}}" id="confirm_fg_{{$key}}" type="text" name="confirm_fg[]" class="form-control confirm_fg" readonly>
			    </td>
				<td id="titem_">
					<input autocomplete="off" value="{{$confirm_details_data->consumed_semi_finished}}" id="consumed_semi_finished_{{$key}}" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" readonly>
			    </td>
				 
            </tr>
			@endforeach
		 </tbody> 
       </table>
	     
      </div>
      </section>
	 </div>
   
   <div class="tab-pane" id="tab-eg115-2" role="tabpanel">
     <section> 
      
	  <div class="panel panel-footer"> 
       <table class="table table-bordered users " id="myTable2" style="width: 100%;">
        <thead>
         <tr> 
		   
			<th style='width: 24%;'>Product</th>
			<th>Unit</th>
			<th style='width: 13%;'>Weight (Gms)</th>
			<th>Confirmed FG</th>
			<th>Consumed Semi-Finshed (Kg)</th>
			<th>Confirm Quantity</th>
			<th>Remark</th>
		         
		 </tr>
	    </thead>
							 
		 <tbody id="dynmic_row_data">
		  @foreach($confirm_details as $key => $quality_details_data)
		    <tr>
			    <td style="width:15%;" id="mitem_">
				   <input class="form-control uom" value="{{$quality_details_data->material_code}}-{{$quality_details_data->material_name}}" type="text" name="uom[]" id="uom_" readonly>
			    </td>
				<td id="uitem_" style="width: 10%;">
					<input class="form-control uom" value="{{$quality_details_data->unit_notation}}" type="text" name="uom[]" id="uom_" readonly>
				</td>
				<td id="qitem_">
					<input autocomplete="off" value="{{$quality_details_data->weight}}" id="net_weight_" type="text" name="net_weight[]" class="form-control net_weight" readonly>
			    </td>
				<td id="pqitem_">
					<input autocomplete="off" value="{{$quality_details_data->confirmed_fg}}" id="confirm_fg_" type="text" name="confirm_fg[]" class="form-control confirm_fg" readonly>
			    </td>
				<td id="titem_">
					<input autocomplete="off" value="{{$quality_details_data->consumed_semi_finished}}" id="consumed_semi_finished_" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" readonly>
			    </td>
				<td id="titem_">
					<input autocomplete="off" value="{{$quality_details_data->confirm_qty}}" id="consumed_semi_finished_" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" readonly>
			    </td>
				<td id="titem_">
					<input autocomplete="off" value="{{$quality_details_data->remark}}" id="consumed_semi_finished_" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" readonly>
			    </td>
				 
            </tr>
			@endforeach
		 </tbody> 
       </table>
	         
      </div>
        </section>
		 
   </div>
  
   <div class="tab-pane  " id="tab-eg115-3" role="tabpanel">
   <section> 
     
   <div class="panel panel-footer"> 
       <table class="table table-bordered users " id="myTable3" style="width: 100%;">
        <thead>
         
		 <tr>
		    
			<th style='width: 20%;'>Product</th>
			<th style='width: 10%;'>Unit</th>
			<th style='width: 10%;'>Weight (Gms)</th>
			<th style='width: 9%;'>Confirmed FG</th>
			<th>Consumed Semi-Finshed (Kg)</th>
			<th>Batch Number</th>
			<th>Manufacturing Date</th>
			<th>Expiry Date</th>
		</tr>      
		 
	    </thead>
							 
		 <tbody id="dynmic_row1">
		 @foreach($confirm_details as $key => $batch_details_data)
		    <tr>
			    <td style="width:15%;" id="mitem_">
				   <input class="form-control uom" value="{{$batch_details_data->material_code}}-{{$batch_details_data->material_name}}" type="text" name="uom[]" id="uom_" readonly>
			    </td>
				<td id="uitem_" style="width: 10%;">
					<input class="form-control uom" value="{{$batch_details_data->unit_notation}}" type="text" name="uom[]" id="uom_" readonly>
				</td>
				<td id="qitem_">
					<input autocomplete="off" value="{{$batch_details_data->weight}}" id="net_weight_" type="text" name="net_weight[]" class="form-control net_weight" readonly>
			    </td>
				<td id="pqitem_">
					<input autocomplete="off" value="{{$batch_details_data->confirmed_fg}}" id="confirm_fg_" type="text" name="confirm_fg[]" class="form-control confirm_fg" readonly>
			    </td>
				<td id="titem_">
					<input autocomplete="off" value="{{$batch_details_data->consumed_semi_finished}}" id="consumed_semi_finished_" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" readonly>
			    </td>
				<td id="titem_">
					<input autocomplete="off" value="{{$batch_details_data->batch_number}}" id="consumed_semi_finished_" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" readonly>
			    </td>
				<td id="titem_">
					<input autocomplete="off" value="{{date('d-m-Y',strtotime($batch_details_data->manufucturing_date))}}" id="consumed_semi_finished_" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" readonly>
			    </td>
				<td id="titem_">
					<input autocomplete="off" value="{{date('d-m-Y',strtotime($batch_details_data->expiry_date))}}" id="consumed_semi_finished_" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" readonly>
			    </td>
				 
            </tr>
			@endforeach
		 </tbody> 
       </table>
	 </div>
   </section> 
   </div>
 
   <div class="modalpopup"> </div>
 
  </div>
 </div>
</div> <!--mb-3 card-->
		 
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
      
      jq(document).ready(function(){
   

		@if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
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
			if(toster != ''){
			Swal.fire({
			 
			icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
 
		
	             $(document).on('click', '.get_row', function () {
                        var rowIndex = $(this).closest('tr').index();
						var get_materialq=$('#get_material_'+rowIndex+'').val();
						var header_id=$('#header_id_'+rowIndex+'').val();
				         modalpopupdata(rowIndex);
						jq('#myModal_'+rowIndex+'').modal('show');
						get_material_popup_stock_data(get_materialq,header_id,rowIndex);
				});
     
  
       function modalpopupdata(rowIndex)
		 {
           
		  var modalHtml = `<div class="modal fade" id="myModal_${rowIndex}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="box-shadow: inset 0px 0rem 0rem rgb(255 255 2);"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="myModalLabel">Product Material</h5>
           </div> 
           <div class="modal-body"><table class="table table-bordered" id="myTable_popup_${rowIndex}"><thead>
                                    <tr>
                                        <th>Material</th>
                                        <th style="width: 130px;">UOM</th>
                                        <th style="width: 164px;">Qty</th>
                                    </tr> 
                                </thead>
                                <tbody>
                                    
                                </tbody>
                            </table>
                           
                        </div>
                        
                    </div>
                </div>
            </div>`;

		    $('.modalpopup').append(modalHtml);

		  }
			
		  
		 function get_material_popup_stock_data(get_materialq,header_id,rowIndex)
		  {
              jq.ajax({
               url:"{{URL('get_material_popup_stock_data')}}"+"/"+get_materialq+"/"+header_id,
			   type:"GET",
			   success:function(response)
			    {
                   
				      var tableBody = $('#myModal_'+rowIndex+' tbody');
						 tableBody.empty();

						$.each(response, function(index, item) {
							var qty=parseFloat(item.qty).toLocaleString(
							undefined, 
							{ minimumFractionDigits: 2 }
							);
							var newRow = $('<tr>');
  
							newRow.append('<td><input class="form-control get_material12" value="'+ item.material_code + '-' + item.material_name +'" name="material_name12[]" id="get_material12_'+rowIndex+'_0" readonly> </td>');
							newRow.append('<td><input class="form-control uom12" value="' + item.unit_notation + '" name="uom12[]" id="uom12_'+rowIndex+'_0" readonly></td>');
							newRow.append('<td> <input autocomplete="off" value="' + qty + '" id="qty12_'+rowIndex+'_0" type="text" name="qty12[]" class="form-control qty12" readonly></td>');
 
							tableBody.append(newRow);
						});
						
				}
			  });
		  }

			jq('.dropdown-toggle').on('click', function () {
				 jq('.dropdown').toggleClass('show');
		     });

	 });
                      
</script>   
 