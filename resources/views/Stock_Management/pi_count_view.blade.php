@include('theme_layout/header')
@include('theme_layout/nav')
@php

$row1 = date("d-m-Y", strtotime($get_data->pi_count_date));

@endphp
@php
	$row3 = date('d M Y H:i:s ', strtotime($get_data->cancel_date));
	$row2 = date('d M Y H:i:s', strtotime($get_data->approved_date));
	@endphp
	<style>

  	    
.data-table

{
width: 100% !important;
}
@media only screen and (max-width:480px) {

.overflow-x-auto
{
overflow: scroll;
}
.data-table

{
width: 100% !important;
}
}
.addbtn{
margin-right: 14% !important; 
}
.align_left{
text-align: left !important; 
}
@media only screen and (max-width:480px) {
				.mobile_side
				{
					width: 100% !important;

				}
			.card-header-tab-animation {
				margin-left: -0.625rem;
				height: 100%;
				width: -11% !important;
			}
				.app-page-title .btn {
               margin: -20px 0 !important;
}
          .dropdown-menu

			{
			margin-left:40px!important;
			width:70% !important;
			}
}
</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>  
	
         
		 PI Count View 
	</div> 
	</div>      <!--page-title-heading-->
	
	    
	
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	 
	   <a class="mt-3 btn btn-primary btn-lg text-white" id="back"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white"> </i>  Back </a>

	   @if($get_data->status=="pending") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('pi_count_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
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

	  <!--start reson-->					
	  <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
									   <!--start region form-->
                                
		  <div class="container" id="region_body_id">
		  
		  <form id="" class="" action="{{ route('cancel_pi_count') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="pi_id" name="pi_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason</label>
			  <Textarea required maxlength="120" name="reason_name" id="reason_name" placeholder="" type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->	
	
	 <h5 class="card-title"></h5> 
	 <form onsubmit="return checkForm(this);" id="material_form" class="" action=" " method="post">
	    {{ csrf_field() }}
	 
	    <div class="form-row">  
			 
		  <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">Warehouse</label>
            <input required autocomplete="off" maxlength="25"  name="warehouse" id="warehouse_id"  type="text" class="form-control" value="{{$get_data->warehouse_name}}" readonly >
          </div>     <!--position-relative form-group-->
         </div>
		 <div class="col-md-4">
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2"  for="comment" class="">Material Type*</label>
	     
			<input required autocomplete="off" maxlength="200" value="{{$get_data->type}}" name="remark" id="remark"  type="text" class="form-control"  readonly>
		 </div>    <!--position-relative form-group-->
	    </div> 
	 <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">PI Count No</label>
            <input required autocomplete="off" maxlength="25"  name="pi_count_no" id="pi_count_no"  type="text" class="form-control" value="{{$get_data->pi_count_no}}" readonly >
          </div>     <!--position-relative form-group-->
         </div>
			   
	     <div class="col-md-4">
		  <div class="position-relative form-group">
			 <label  class="font-weight-bold" for="customer_type" class="">PI Count Date</label>
			  <input required autocomplete="off"  id="pi_count_date" name="pi_count_date" class="form-control" value="{{$row1}}" readonly>
		  </div>    <!--position-relative form-group-->
		 </div>
			   
		 
	     <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">Created By</label>
            <input required autocomplete="off" maxlength="25"  name="entered_by" id="entered_by"  type="text" class="form-control" value="{{ucfirst($get_data->user_code)}} - {{ucfirst($get_data->user_name)}}" readonly> 
          </div>     <!--position-relative form-group-->
         </div> 


		 <div class="col-md-4">
			<div class="position-relative form-group">
			   <label  class="font-weight-bold" for="customer_type" class="">Opration Type</label>
			   <select class="mb-2 form-control" name="ura_opration_type" id="ura_opration_type" readonly> 			
							
					<option value="101"  {{ $get_data->ura_opration_type == 101 ? 'selected' : '' }} >Increase inventory</option>			
					<option value="102"  {{ $get_data->ura_opration_type == 102 ? 'selected' : '' }} >Inventory reduction</option>			
				
				</select> 
			</div>    <!--position-relative form-group-->
		</div>
		<div class="col-md-4 ura_stock_type">
			<div class="position-relative form-group">
			   <label  class="font-weight-bold" for="customer_type" class="">Stock Type</label>
			   <select class="mb-2 form-control ura_stock_type" name="ura_stock_type" readonly> 
					<option  value=""> </option>				
					<option value="101" {{ $get_data->ura_stock_type == 101 ? 'selected' : '' }}>Local Purchase </option>			
					<option value="102" {{ $get_data->ura_stock_type == 102 ? 'selected' : '' }}>Opening Stock</option>			
				
				</select> 
			</div>    <!--position-relative form-group-->
		</div>			
		@php
		$ura_argest_type = explode(",",$get_data->ura_adjust_type);	
		@endphp
		<div class="col-md-4 ura_argest_type">
			<div class="SumoSelect position-relative form-group">	
				<label  class="font-weight-bold" for="customer_type" class="">Adjustment Type</label>		
			   <select class="mb-2 SumoUnder " name="ura_argest_type[]" id="ura_argest_type" multiple readonly> 								
					<option value="101"  {{ in_array(101 ,$ura_argest_type) ? 'selected' : '' }} >Expired Goods</option>			
					<option value="102"  {{ in_array(102 ,$ura_argest_type) ? 'selected' : '' }} >Damaged Goods</option>			
					<option  value="103" {{ in_array(103 ,$ura_argest_type) ? 'selected' : '' }} >Personal Uses</option>				
					<option id="ura_argest_remark" value="104" {{ in_array(104 ,$ura_argest_type) ? 'selected' : '' }}>Raw Material(s)</option>			
					<option value="105" {{in_array(105 ,$ura_argest_type) ? 'selected' : '' }}>Others. (Please specify)</option>
				</select> 				
			</div>    <!--position-relative form-group-->
		</div>
		<div class="col-md-4 ura_remark"> 
			<div class="position-relative form-group">
			   <label class="font-weight-bold ml-2"  for="ura_remark" class="">EFRIS Remark</label>			
			   <input autocomplete="off" maxlength="200" value="{{ $get_data->ura_remark }} " name="ura_remark" id="ura_remark"  type="text" class="form-control" value="" >
			</div>    <!--position-relative form-group-->
		</div>



    @if($get_data->approved_by > 0)
		 <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">Approved By</label>
            <input required autocomplete="off" maxlength="25"  name="entered_by" id="entered_by"  type="text" class="form-control" value="{{ucfirst($get_data->f_name)}} " readonly> 
          </div>     <!--position-relative form-group-->
         </div> 
		 <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">Approved Date</label>
            <input required autocomplete="off"   name="" id=""  type="text" class="form-control" value="{{ucfirst($row2)}} " readonly> 
          </div>     <!--position-relative form-group-->
         </div> 
    @endif

	@if($get_data->cancel_by > 0)
		 <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">Cancel By</label>
            <input required autocomplete="off" maxlength="25"  name="entered_by" id="entered_by"  type="text" class="form-control" value="{{ucfirst($get_data->use_name)}}" readonly> 
          </div>     <!--position-relative form-group-->
         </div> 
		 <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">Reason Rejection By</label>
            <input required autocomplete="off" maxlength="25"  name="entered_by" id="entered_by"  type="text" class="form-control" value="{{ucfirst($get_data->rejected_reason)}}" readonly> 
          </div>     <!--position-relative form-group-->
         </div> 
		 <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">Cancel Date</label>
            <input required autocomplete="off"  name="" id="entered_by"  type="text" class="form-control" value="{{$row3}}" readonly> 
          </div>     <!--position-relative form-group-->
         </div> 
		 @endif
		<div class="col-md-4">
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2"  for="comment" class=""> Remark</label>
	     
			<input required autocomplete="off" maxlength="200" value="{{$get_data->remark}}" name="remark" id="remark"  type="text" class="form-control"  readonly>
		 </div>    <!--position-relative form-group-->
	    </div> 
       </div>       <!--form-group row-->
	  <br>
	  <br>
<!--  add row -->
	<section> 
<div class="overflow-visible overflow-x-auto">

	 <div class="panel panel-footer" >

	  <table class="table table-bordered" id="myTable">
	   <thead>
          <tr>
		  <th style="width:10%; text-align: left;">Material Code</th>
		  <th style="width:30%; text-align: left;">Material Name</th>
		  <th style="width:10%; text-align: left;">Available Unit</th>
    	  <th style="width:15%; text-align: right;">Available Qty</th>
		  <th style="width:15%; text-align: right;">Onhand Qty</th>
		   <th style="width:15%; text-align: right;">Variance in Qty</th>
		   
		  </tr>
		 </thead>
	 
	   <tbody id="dynmic_row">
	 @foreach($get_data_details as $details)
		<tr id="row_0">
			<td style="text-align: left;" id="mitem_0" > 
			 <label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_code}}
			 </label> 
			</td>

			<td style="text-align: left;" id="mitem_0" > 
			 <label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_name}} 
			 </label> 
			</td>
			
			<td style="text-align: left;" id="uitem_0" style="width: 10%;">
			
			<!-- <input readonly id="uom_0" name="uom[]" class="form-control"> -->
			
			 <label   class="luom_0 font-weight-bold ml-4 " id="uom_0" >     </label>
			{{$details->unit_notation}}
			</td>
			
		 
			<td style="text-align: right;" id="pitem_0">
			 <label  style="word-break: break-all;"  class="lprice font-weight-bold ml-4 " id="lprice_0" for="comment">     </label>
			{{number_format($details->available_qty,2) }}
			</td>
			
			<td style="text-align: right;" id="qitem_0"> 
			 <label  style="word-break: break-all;"  class="lprice font-weight-bold ml-4 " id="lprice_0" for="comment">     </label>
			{{ number_format($details->onhand_qty,2) }}
			 
			</td>
			
			<td style="text-align: right;" id="ditem_0">
			 <label  style="word-break: break-all;" class="ldiscount font-weight-bold ml-4 " id="ldiscount_0" for="comment">     </label>
			{{ number_format($details->variance_qty,2)}}
			</td> 
		</tr> 
		@endforeach  
       </tbody> 
      </table> 
	 </div>      <!--panel panel-footer-->
	 </div>      <!--panel panel-footer-->
    </section>
      <!--container-->
	 </form>
	</div>      <!--card-body-->
   </div>       <!--main-card mb-3 card-->
  </div>       <!--tab-pane tabs-animation fade show active-->
 </div>      <!--tab-content-->
</div>       <!--app-main__inner-->
  
@include('theme_layout/footer')

<script>

var jq = $.noConflict();

   jq(document).ready(function(){
	$(".ura_argest_type").hide();
    $(".ura_stock_type").hide();
	$(".ura_remark").hide();
	// alert("hii");
		jq("#back").click(function(){
			window.history.back();
		}) 
			


		$('#ura_argest_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   

		
        var ura_opration = $('#ura_opration_type').val(); 
			if(ura_opration == 101){
				$(".ura_stock_type").show();
				$(".ura_argest_type").hide();
			}
			else{
				$(".ura_stock_type").hide();
				$(".ura_argest_type").show();
			}
			var ura_argest_type =$('#ura_argest_type'). val();
			if(jQuery.inArray("104", ura_argest_type) !== -1){
				$(".ura_remark").show();
			}
			else{
				$(".ura_remark").hide();
			}

		jq("#submit").click(function(){  
			var reason_name = jq('#reason_name').val(); 
			if(reason_name == null || reason_name == ''){
				Swal.fire({
					icon: 'error',
					title: 'Please Enter Rejection Reason !', 
					})
			}  
		});

	
		
 	
	});
</script> 