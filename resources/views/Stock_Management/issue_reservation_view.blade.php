@include('theme_layout/header')
@include('theme_layout/nav')


	@php
	$row1 = date("d M Y", strtotime($get_data->issue_date));
	$row2 = date("d M Y", strtotime($get_data->reservation_date));
 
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
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Issue No</label>
		
			<input class="mb-2 form-control country1" type="text" name="reservation_no" id="reservation_no" value="{{$get_data->issue_no}}" required readonly>  
			 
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
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Reservation No</label>
		
			<input class="mb-2 form-control country1" type="text" name="reservation_no" id="reservation_no" value="{{$get_data->stock_r_no}}" required readonly>  
			 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off" readonly>
		 
		 </div>       <!--position-relative form-group-->
		</div>  
		
		 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_date" class="">Reservation Date</label>
		 	<input class="mb-2 form-control country1" type="" name="reservation_date" id="reservation_date" required value="{{$row2}} " readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		
		 
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reserve_for" class="">Reserve For</label> 
			<input class="mb-2 form-control country1" type="text" value="{{($get_data->reserve_for== '1' ? 'Department':($get_data->reserve_for== '2' ? 'Production':($get_data->reserve_for== '3' ? 'Service Ticket Number':($get_data->reserve_for== '4' ? 'Sampling':($get_data->reserve_for== '5' ? 'Charity':($get_data->reserve_for== '6' ? 'Others': ''))))))}}" name="reserve_for" id="reserve_for" required   readonly>
		    
		 </div>       <!--position-relative form-group-->
		</div>  
		@if($get_data->reserve_for==1)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Department</label>
		 	<input class="mb-2 form-control country1"  name="department" id="department" value="{{$get_data->department_code}} - {{$get_data->name}}" readonly> 
		 
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==2)
		<div class="col-md-4" > 
		<div class="position-relative form-group " >
		 	<label class="font-weight-bold ml-2" for="production" class="">Production</label> 
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="production" id="production" value="{{ucfirst($get_data->production_order)}} - ({{ucfirst($get_data->material_code)}} - {{ucfirst($get_data->material_name)}})" readonly>   
		 </div>       <!--position-relative form-group-->
		</div> 
		@endif
		@if($get_data->reserve_for==3)
	 <div class="col-md-4" > 
		<div class="position-relative form-group " >
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Service Ticket No</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="service_ticket_no" id="service_ticket_no" value="{{$get_data->service_ticket_no}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==4)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Sampling</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="sampling" id="sampling"  value="{{$get_data->sampling}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==5)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Charity</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="charity" id="charity" value="{{$get_data->charity}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==6)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Others</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="others" id="others"  value="{{$get_data->others}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		 <!--
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Reference Field</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="reference_field" id="reference_field" required value="{{$get_data->reference_field}}" readonly>   
		 </div>       
		</div>  -->
		 
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="entered_by" class="">Issued By</label>
		
			<input class="mb-2 form-control country1" type="text" value="{{$get_data->issued_by}}" name="" id="" required readonly> 
			 
		 </div>       <!--position-relative form-group-->
		</div> 
		 
		 
	   </div>      <!--form-group row-->
		 
<!--  add row -->
		<section> 
		<div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr> 
		   <th style="min-width:50px; text-align: center;">S.No.</th>
		   <th style="min-width:570px; text-align: left;">Material</th>
		   <th style="text-align: left;">UOM</th>
		   <th style="min-width: 150px; text-align: right;">Available Qty</th>
		   <th style="min-width: 150px; text-align: right;">Requested Qty</th>
		   <th style="min-width: 150px; text-align: right;">Issued Qty</th>
		     </tr>
	    </thead> 
	   		
		 <tbody id="dynmic_row">
		   @php($count=0)
		@foreach($get_data_details as $key=> $details)
		@php($count++)
		  <tr id="row_{{$key}}"> 
			<td> {{$count}}	</td> 
		  
			<td style="width: 30%; text-align:left;" id="mitem_1" > 
			 <label type="text" id="get_material_1" name="material_name[]" class="form-control-bold ml2 get_material" >{{$details->material_code}} - {{$details->material_name}}</label>
			 
			</td>
			
			<td id="uitem_1" style="width: 15%; text-align:left;">
			 <label  id="uom_1" name="uom[]" class="form-control-bold ml2 get_uom" > {{$details->unit_notation}} </label>
			 
			</td> 

			<td id="aitem_1" style="width: 15%; text-align:right;">
			 <label autocomplete="off"  value=""  id="aqty_1" type="text" name="aquantity[]" class="form-control-bold ml2 aquantity"  > {{number_format($details->available_qty)}} </label>
			</td>

			<td id="qitem_1" style="width: 15%; text-align:right;">
			 <label autocomplete="off"  value=""  id="qty_1" type="text" name="quantity[]" class="form-control-bold ml2 quantity"  > {{number_format($details->requested_qty)}} </label>
			</td>

			<td id="qitem_1" style="width: 15%; text-align:right;">
			 <label autocomplete="off"  value=""  id="qty_1" type="text" name="quantity[]" class="form-control-bold ml2 quantity"  >{{number_format($details->issue_qty)}} </label> 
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