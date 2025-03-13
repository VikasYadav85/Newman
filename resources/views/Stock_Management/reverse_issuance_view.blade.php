@include('theme_layout/header')
@include('theme_layout/nav')


	@php
	$row1 = date("d M Y", strtotime($get_data->issue_date));
	$row2 = date("d M Y", strtotime($get_data->document_date));
	 
	@endphp
<div class="app-main__outer"> 
 <div class="app-main__inner"> 
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>  
			 
			Issue Reservation View
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	  <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	   <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	  </div>    <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="material_form" class=""  method="post" onsubmit="return checkForm(this);">
		 
			
	  <div class="form-group row"> 
	   <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Document No</label>
		
			<input class="mb-2 form-control country1" type="text" name="reservation_no" id="reservation_no" value="{{$get_data->document_no}}" required readonly>  
			 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off" readonly>
		 
		 </div>       <!--position-relative form-group-->
		</div>  
		
		 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Document Date</label>
		
			<input class="mb-2 form-control country1" type="text" name="reservation_no" id="reservation_no" value=" {{$row2}}" required readonly>  
			 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off" readonly>
		 
		 </div>       <!--position-relative form-group-->
		</div>  
		
		 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Issue No</label>
		
			<input class="mb-2 form-control country1" type="text" name="reservation_no" id="reservation_no" value="{{$get_data->issue_r_no}}" required readonly>  
			 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off" readonly>
		 
		 </div>       <!--position-relative form-group-->
		</div>  

		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Issue Date</label>
		
			<input class="mb-2 form-control country1" type="text" name="reservation_no" id="reservation_no" value="{{$row1}}" required readonly>  
			 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off" readonly>
		 
		 </div>       <!--position-relative form-group-->
		</div>  
		 
		  <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="entered_by" class="">Reversed By</label>
		
			<input class="mb-2 form-control country1" type="text" value="{{ucfirst($get_data->reversed_by)}}" name="" id="" required readonly> 
			 
		 </div>       <!--position-relative form-group-->
		</div> 
		
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="entered_by" class="">Remark</label>
		
			<input class="mb-2 form-control country1" type="text" value="{{ucfirst($get_data->reversed_remark)}}" name="" id="" required readonly> 
			 
		 </div>       <!--position-relative form-group-->
		</div> 
		 
	   </div>      <!--form-group row-->
		 
<!--  add row -->
		<section> 
		<div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr> 
		   <th style="min-width:70px; text-align: center;">S.No.</th>
		   <th style="min-width:566px; text-align: left;">Material </th>
		   <th style="text-align: left;">UOM</th>
		   <th style="min-width: 220px; text-align: right;">Requested Qty</th>
		   <th style="min-width: 220px; text-align: right;">Issued Qty</th>
		     </tr>
	    </thead> 
	   		
		 <tbody id="dynmic_row">
		   @php($count=0)
		@foreach($get_data_details as $key=> $details)
		@php($count++)
		  <tr id="row_{{$key}}"> 
			<td > {{$count}}	</td> 
		  
			<td style="width: 30%; text-align: left;" id="mitem_1" > 
			 <label type="text" id="get_material_1" name="material_name[]" class="form-control-bold ml-2 get_material" >{{$details->material_code}} - {{$details->material_name}}</label>
			 
			</td>
			

			<td id="uitem_1" style="width: 15%; text-align: left;">
			 <label  id="uom_1" name="uom[]" class="form-control-bold ml-2 get_uom"  > {{$details->unit_notation}}</label>
			 
			</td> 
			<td id="qitem_1" style="width: 15%; text-align: right;">
			 <label autocomplete="off"  id="qty_1" type="text" name="quantity[]" class="form-control-bold ml-2 quantity" >{{number_format($details->issue_qty)}} </label>
			</td>

			<td id="qitem_1" style="width: 15%; text-align: right;">
			 <label autocomplete="off"  id="qty_1" type="text" name="quantity[]" class="form-control-bold ml-2 quantity" > {{number_format($details->reversed_qty)}}</label>
			</td>  
		   </tr>
		   @endforeach
	      </tbody> 
        </table>
					 
		    
			
       </div>      <!--panel panel-footer-->
        </section>
 
<!--  End add row -->	
		 
	  
	 </form>
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->

@include('theme_layout/footer')
				
<script> 
		var jq = $.noConflict();
		 
		jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }); 
			  
 });
	 
 </script>