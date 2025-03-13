@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer"> 
 <div class="app-main__inner"> 
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>  Stock Reservation View </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	  <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	   <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>

	      <!-- start in apprval-->	
	  @if($get_data->is_stock_res=="0") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('approval_stock_revers/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
		 <!-- End in apprval-->	
	  </div>    <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">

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
		  
		  <form id="" class="" action="{{ route('cancel_p_stock_revrs') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason </label>
			  <Textarea required maxlength="120" name="reason_name" id="reason_name"   placeholder=""  type="text" value="" class="form-control"></Textarea>
			  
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
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="material_form" class=""  method="post" onsubmit="return checkForm(this);">
		 
			
	  <div class="form-group row"> 

	  <div class="col-md-4"> 
		<div class="position-relative form-group">
		 	<label class="font-weight-bold ml-2">Warehouse</label>
		
			<input class="mb-2 form-control" type="text" name="warehouse_names" id="warehouse_names" value="{{$get_data->warehouse_code}} - {{$get_data->warehouse_name}}" readonly>  
		 
		 </div>       <!--position-relative form-group-->
		</div> 

	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		 	<label class="font-weight-bold ml-2">Reservation No</label>
		    <input class="mb-2 form-control" type="text" name="reservation_no" id="reservation_no" value="{{$get_data->reservation_no}}" readonly>  
			  
		 </div>       <!--position-relative form-group-->
		</div>  
		
		 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" >Reservation Date</label>
		 	<input class="mb-2 form-control" type="" name="reservation_date" id="reservation_date" value="{{date('d-m-Y',strtotime($get_data->reservation_date))}} " readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" >Requested By</label>
		 	<input class="mb-2 form-control" type="text" name="requested_by" id="requested_by" value=" {{$get_data->requested_by}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4"> 
		<div class="position-relative form-group">
		 	<label class="font-weight-bold ml-2" >Reserve For</label> 
			<input class="mb-2 form-control" type="text" value="{{ ($get_data->reserve_for == '1') ? 'Department' : (($get_data->reserve_for == '2') ? 'Production': (($get_data->reserve_for == '3') ? 'Service Ticket Number' : (($get_data->reserve_for == '4') ? 'Sampling ': (($get_data->reserve_for == '5') ? 'Charity' : (($get_data->reserve_for == '6') ? 'Others' : ''))))) }}" name="reserve_for" id="reserve_for" readonly>
		    
		 </div>       <!--position-relative form-group-->
		</div>  

		@if($get_data->reserve_for==1)
		<div class="col-md-4" > 
		  <div class="position-relative form-group">
		 	<label class="font-weight-bold ml-2">Department</label>
		 	 <input class="mb-2 form-control"  name="department" id="department" value="{{ucfirst($get_data->department_code)}} - {{$get_data->name}}" readonly> 
		   </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==2)

		<div class="col-md-4" > 
		<div class="position-relative form-group">
		 	<label class="font-weight-bold ml-2">Production</label> 
			<input class="mb-2 form-control" type="text" name="production" id="production" value="{{ucfirst($get_data->production_order)}} - ({{ucfirst($get_data->material_code)}} - {{ucfirst($get_data->material_name)}})" readonly>   
		 </div>       <!--position-relative form-group-->
		</div> 
		@endif
		@if($get_data->reserve_for==3)
	    <div class="col-md-4" > 
		<div class="position-relative form-group " >
		 	<label class="font-weight-bold ml-2" >Service Ticket No</label>
		  
			<input class="mb-2 form-control" type="text" name="service_ticket_no" id="service_ticket_no" value="{{$get_data->service_ticket_no}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==4)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" >Sampling</label>
		
			<input class="mb-2 form-control" type="text" name="sampling" id="sampling"  value="{{$get_data->sampling}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==5)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2">Charity</label>
		
			<input class="mb-2 form-control" type="text" name="charity" id="charity" value="{{$get_data->charity}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==6)
		<div class="col-md-4" > 
		<div class="position-relative form-group">
		 	<label class="font-weight-bold ml-2" >Others</label>
		
			<input class="mb-2 form-control" type="text" name="others" id="others"  value="{{$get_data->others}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		  
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" >Cost Center</label>
		   <input class="mb-2 form-control" type="text" name="cost_center" id="cost_center" value="{{$get_data->cost_center_code}} - {{$get_data->cost_center_name}} " readonly> 
			  
		 </div>       <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2">Entered By</label>
		
			<input class="mb-2 form-control" type="text" value="{{$get_data->first_name}}" name="" id=""  readonly> 
			 
		 </div>       <!--position-relative form-group-->
		</div> 
		 
		<div class="col-md-8"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2">Remarks</label>
		
			<input class="mb-2 form-control" type="text" name="reservation_remark" id="reservation_remark"  value="{{ucfirst($get_data->reservation_remark)}} " readonly>   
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
		   <th style="min-width:615px; text-align: left;">Material</th>
		   <th style="text-align: left;">UOM</th>
		   <th style="min-width: 200px; text-align: right;">Available Qty</th>
		   <th style="min-width: 200px; text-align: right;">Requested Qty</th>
		     </tr>
	    </thead> 
	   		
		 <tbody id="dynmic_row">
		   @php($count=0)
		@foreach($get_data_details as $key=> $details)
		@php($count++)
		  <tr id="row_{{$key}}"> 
			 <td> {{$count}}	</td>  
		   
			<td style="text-align: left;" id="mitem_1" > 
				<label type="text" id="get_material_1" name="material_name[]" class=" font-weight-bold ml-2 get_material ">{{$details->material_code}} - {{$details->material_name}}
				</label> 
			   </td>


			<td id="uitem_1" style="width: 15%; text-align: left;">
			 	<label  id="uom_1" name="uom[]" class="form-control-bold ml-2 get_uom" value="" > {{$details->unit_notation}}</label>
			</td> 

			<td id="a_qty" style="width: 15%; text-align: right;">
			 	<label  id="aqty" name="uom[]" class="form-control-bold ml-2 get_uom" value="" > {{number_format($details->available_qty)}}</label>
			</td> 

			<td id="qitem_1" style="width: 15%; text-align: right;">
			 <label autocomplete="off"  value=""  id="qty_1" type="text" name="quantity[]" class="form-control-bold ml-2 quantity"> {{number_format($details->requested_qty)}}</label>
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