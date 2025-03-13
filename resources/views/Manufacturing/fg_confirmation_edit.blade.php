@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} FG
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
		     <input autocomplete="off"  type="text" id="fg_confirmation_code" name="fg_confirmation_code" class="form-control" value="{{$fg_header->fg_code}}" readonly required>
			</div>     <!--position-relative form-group-->    
	   </div> 
 
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<input autocomplete="off"  type="text" id="" name="" class="form-control" value="{{$production->production_order}} - {{$production->material_name}}" readonly required>
				 <input autocomplete="off"  type="hidden" id="production_id" name="production_id12" class="form-control" value="{{$fg_header->production_id}}" readonly required>
				 <input autocomplete="off"  type="hidden" id="updated_id" name="updated_id" class="form-control" value="{{$fg_header->id}}" readonly required>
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
		      <label class="font-weight-bold ml-2" for="route" class="">Bill Of Material<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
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
			<th >S.No.</th>
			<th style='width: 24%;'>Product</th>
			<th>Unit</th>
			<th style='width: 13%;'>Weight (Gms)</th>
			<th>Confirmed FG</th>
			<th>Consumed Semi-Finshed (Kg)</th>
		</tr>      
		 
	    </thead>
							 
		 <tbody id="dynmic_rowsdf">
		  
		    @foreach($confirm_details as $key => $confirm_details_data)
			  
			<tr class="get_row">
			    <td id="mitem_{{$key}}">
				   <label >{{$key+1}}</label>
			    </td>
				<td style="width:15%;" id="mitem_{{$key}}">
				   <input class="form-control material_namess" value="{{$confirm_details_data->material_code}}-{{$confirm_details_data->material_name}}" type="text" name="material_namess[]" id="material_namess_{{$key}}" readonly>
				   <input class="form-control material_name" value="{{$confirm_details_data->mat_id}}" type="hidden" name="material_name[]" id="material_name_{{$key}}" readonly>
				   <input class="form-control detail_id" value="{{$confirm_details_data->id}}" type="hidden" name="detail_id[]" id="detail_id_{{$key}}" readonly>   
			    </td>
				<td id="uitem_{{$key}}" style="width: 10%;">
					<input class="form-control uom_idss" value="{{$confirm_details_data->unit_notation}}" type="text" name="uom_idss[]" id="uom_idss_{{$key}}" readonly>
					<input class="form-control uom_id" value="{{$confirm_details_data->uni_id}}" type="hidden" name="uom_id[]" id="uom_id_{{$key}}" readonly>
				</td>
				<td id="qitem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->weight}}" id="net_weight_{{$key}}" type="text" name="net_weight[]" class="form-control net_weight" readonly>
			    </td>
				<td id="pqitem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->confirmed_fg}}" id="confirm_fg_{{$key}}" type="text" name="confirm_fg[]" class="form-control confirm_fg" readonly>
			    </td>
				<td id="titem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->consumed_semi_finished}}" id="consumed_semi_finished_{{$key}}" type="text" name="consumed_semi_finished[]" class="form-control consumed_semi_finished" readonly>
			    </td>
				 
            </tr>
			@endforeach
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
				<span class="font-weight-bold ml-1 float-right" id="footer_total">{{$fg_header->total_consumed}}</span>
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
			<th style="width: 10%;">Weight (Gms)</th>
			<th>Confirmed FG</th>
			<th>Consumed Semi-Finshed (Kg)</th>
			<th>Confirm Quantity</th>
			<th style="width: 16%;">Remark</th>
		         
		 </tr>
	    </thead>
							 
		 <tbody id="dynmic_row_datafgdr">
		 @foreach($confirm_details as $key => $confirm_details_data)
			
			<tr id="condf_{{$key}}">
			    <td id="mitem_{{$key}}">
				   <label >{{$key+1}}</label>
			    </td>
				<td style="width:15%;" id="mitem_{{$key}}">
				  <input class="form-control material_namere" value="{{$confirm_details_data->material_code}}-{{$confirm_details_data->material_name}}" type="text" name="material_namere[]" id="material_namere_{{$key}}" readonly>
				 
			    </td>
				<td id="uitem_{{$key}}" style="width: 10%;">
				    <input class="form-control uom_idrs" value="{{$confirm_details_data->unit_notation}}" type="text" name="uom_idrs[]" id="uom_idrs_{{$key}}" readonly>
					 
				</td>
				<td id="qitem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->weight}}" id="net_weight_{{$key}}" type="text" name="net_weight[]" class="form-control net_weight" readonly>
			    </td>
				<td id="pqitem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->confirmed_fg}}" id="confirm_fgfg_{{$key}}" type="text" name="confirm_fgfg[]" class="form-control confirm_fgfg" readonly>
			    </td>
				<td id="titem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->consumed_semi_finished}}" id="consumed_semi_finisheded_{{$key}}" type="text" name="consumed_semi_finisheded[]" class="form-control consumed_semi_finisheded" readonly>
			    </td>
				<td id="titem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->confirm_qty}}" id="confirm_qty1_{{$key}}" type="text" name="confirm_qty1[]" class="form-control confirm_qty1">
			    </td>
				<td id="titem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->remark}}" id="remark1_{{$key}}" type="text" name="remark1[]" class="form-control remark1">
			    </td> 
            </tr>
			@endforeach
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
					<span class="font-weight-bold ml-1 float-right" id="footer_total1">{{$fg_header->total_consumed}}</span>
					</td> 
				</tr> 
			</tbody>
		 </table>
	    </div>

   </div>
  
   <div class="tab-pane" id="tab-eg115-3" role="tabpanel">
   <section> 
     
   <div class="panel panel-footer"> 
       <table class="table table-bordered users" id="myTable3" style="width: 100%;">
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
							 
		 <tbody id="dynmic_row1fdgr">
		 @foreach($confirm_details as $key => $confirm_details_data)
			
			<tr>
			    <td id="mitem_{{$key}}">
				   <label>{{$key+1}}</label>
			    </td>
				<td style="width:15%;" id="mitem_{{$key}}">
				   <input class="form-control material_nameef" value="{{$confirm_details_data->material_code}}-{{$confirm_details_data->material_name}}" type="text" name="material_nameef[]" id="material_nameef_{{$key}}" readonly>
				  
			    </td>
			    <td id="pqitem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->confirmed_fg}}" id="confirm_fget_{{$key}}" type="text" name="confirm_fget[]" class="form-control confirm_fget" readonly>
			    </td>
				<td id="titem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->consumed_semi_finished}}" id="consumed_semi_finishedet_{{$key}}" type="text" name="consumed_semi_finishedet[]" class="form-control consumed_semi_finishedet" readonly>
			    </td>
				<td id="titem_{{$key}}">
					<input autocomplete="off" value="{{$confirm_details_data->batch_number}}" id="batch_number2_{{$key}}" type="text" name="batch_number2[]" class="form-control batch_number2" readonly>
			    </td>
				<td id="titem_{{$key}}">
					<input autocomplete="off" value="{{date('d-m-Y',strtotime($confirm_details_data->manufucturing_date))}}" id="manufacturing_date2_{{$key}}" type="text" name="manufacturing_date2[]" class="form-control manufacturing_date2" readonly>
			    </td> 
				<td id="titem_{{$key}}">
					<input autocomplete="off" value="{{date('d-m-Y',strtotime($confirm_details_data->expiry_date))}}" id="expiry_date2_{{$key}}" type="text" name="expiry_date2[]" class="form-control expiry_date2" readonly>
			    </td> 
            </tr>
			@endforeach
		 </tbody> 
       </table>
	       
      </div>
    </section> 
 
   </div>
     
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
  
 <script>
      var jq = $.noConflict();
     
			$(".submit1").click(function(){
				var flag='';
				jq('.check_req').each(function(){
					var check=jq(this).val();
					
					if(!check)
					 {
						flag=1;
					 } 
				
				});
				
				if(flag==1)
				 {
					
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
				});
			 }
			
			{{ Session::forget('successMessage') }}
			
        @elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != '')
			 {
				Swal.fire({
				 icon: 'warning',
				 title: ''+toster,
				 showConfirmButton: false,
				 timer: 4000
				});
			 }
			{{ Session::forget('alertMessage') }}

		@endif
  
         var production_id=jq('#production_id').val().split("-");
         var production_id=jq('#production_id').val();

		 jq('#prd_id').val(production_id[0]);
		 jq('#btch_id').val(production_id[1]);
 
		 get_product_data(production_id[0]);
	    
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
							jq('#qty_to_produced').val(response.qty_to_produced);
					}

				});  
		  }

		  
		  $('.confirm_qty1').on('keyup', function() {
			 
				$('.confirm_qty1').each(function(index) {
					var confirm_fgfg = $(this).closest('tr').find('.confirm_fgfg').val();
					var confirm_qty1 = $(this).val();
					 
					if(confirm_fgfg < confirm_qty1)
					 {
						$(this).val('');
						Swal.fire({
							icon: 'warning',
							title: 'Not Select Value Greater Than Confirmed FG',
							showConfirmButton: true,
							timer: 4000
							});
					 }
				});

				
           });
  
	 });
                      
</script>   
