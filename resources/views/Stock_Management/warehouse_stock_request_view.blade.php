@include('theme_layout/header')
@include('theme_layout/nav')
  @php
	$row3 = date('d M Y H:i:s ', strtotime($get_data->cancel_date));
	$row2 = date('d M Y H:i:s', strtotime($get_data->approved_date));
  @endphp
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
     <div>Warehouse Stock Request View</div>
    </div> <!-- end page title heading -->
				   
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back
	  </a>

	  @if($get_data->status=="pending") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('warehouse_stock_request_approved/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div>
		   
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right-->
		  
				 
		@endif

	 </div>
	</div>  <!-- end page title action -->
   </div>  <!-- end page title wrapper -->
  </div>  <!-- end app page title -->          
		   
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
		  
		  <form id="" class="" action="{{ route('warehouse_stock_request_cancel') }}" method="post">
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
			
			<a href="" class="mt-3 btn btn-danger btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->


      <div class="container">
	   <div class="form-group row">
	   
		<div class="col-md-4" >
         <div class="position-relative form-group">
           <label class="font-weight-bold ml">Warehouse Stock Request Number</label> 
           <input value="{{$get_data->warehouse_stock_number}}" id="warehouse_stock_number" name="warehouse_stock_number" type="text" class="form-control" readonly  >
         </div>    <!--position-relative form-group-->
        </div>
			
		<div class="col-md-4" >
         <div class="position-relative form-group">
           <label for="select_warehouse" class="font-weight-bold ml">From Warehouse</label> 
           <input  value="{{$get_data->warehouse_name}}" id="from_warehouse" name="from_warehouse" type="text" class="form-control" readonly  >
         </div>    <!--position-relative form-group-->
        </div>

		<div class="col-md-4" > 
         <div class="position-relative form-group">
		  <label for="select_warehouse" class="font-weight-bold ml">To Warehouse</label> 
          <input class="mb-2 form-control" value="{{$get_data->t_warehouse_name}}"  name="transfer_warehouse" id="transfer_warehouse" readonly >         
         </div>    <!--position-relative form-group-->
        </div>
<!-- 			   
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  
			<label  class="font-weight-bold" for="" class="">Reason Type</label>
		
		<input maxlength="20" name="trading_name" id="trading_name" value="{{ $get_data->reason_type == '1' ? 'Good Reason'  : 'Bad Reason' }}"  type="text" class="form-control"  readonly>
		
		 </div>	   
		</div> -->
		 
		<!-- <div id=" " class="col-md-4">
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml"  for=" " class="">Transfer Reason</label>
			<input class="mb-2 form-control" value="{{$get_data->reason_code}} - {{$get_data->reason_name}}"  name="transfer_reason" id="transfer_reason" readonly >  
		     
		 </div>      
	    </div>
		 -->
			   
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  
			<label  class="font-weight-bold" for="" class="">Requested Date</label>
		
			<input autocomplete="off" type="" id="transfer_date" value="{{date('d-m-Y',strtotime($get_data->transfer_date))}}" name="transfer_date" class="form-control" readonly>
		
		 </div>	    <!--position-relative form-group-->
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
             <label for="select_warehouse" class="font-weight-bold">Rejection Reason</label>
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
		 <label class="font-weight-bold ml "  for="comment" class="">Remark*</label>
		
			<input required maxlength="20" name="comment" id="comment" value="{{ $get_data->remark}}"  type="text" class="form-control" readonly>
		 </div>    <!--position-relative form-group-->
		</div>	
		
	   </div>	  <!--form-group row-->
	    
<div class="overflow-visible overflow-x-auto">
	   
		<table class="table   table-hover  table-bordered">
		 <thead>
		  <tr>
		  <th style="width:auto; text-align: left;">Material Code</th>
		  <th style="width:auto; text-align: left;">Material Name</th>
		  <th style="width:auto; text-align: left;">UOM</th>
		  <th style="width:auto; text-align: right;">Requested Quantity</th>
		  <th style="width:auto; text-align: right;">Balance Quantity	</th>	
		  </tr>
	  
     	  <tbody id="dynmic_row"> 
	   
	       @foreach($get_data_details as $details)
	       <tr id="row_0">
		   <td  style="text-align: left;" style="width: 15%;" id="mitem_0" >
		   <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " required="" readonly>
		   {{$details->material_code}}
		   </label>
		   </td>

		   <td  style="text-align: left;" style="width: 15%;" id="mitem_0" >
		   <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " required="" readonly>
		   {{$details->material_name}}
		   </label>
		   </td>

		   <td style="text-align: left;" id="uitem_0"   style="width: 13%;">
		   <label  id="uom_0" name="uom[]" class="lget_material font-weight-bold ml-4 " readonly >{{$details->unit_notation}}</label>
		   </td>
		   	
		   <td style="text-align: right;" id="qitem_0">
		   <label readonly    id="qty_0" type="text" name="stock_qty[]" class="lqty font-weight-bold ml-2 " required="">{{number_format($details->stock_qty,2)}}
		   </label>
		   </td> 
		   					
		   <td style="text-align: right;" id="pitem_0">
		   <label   readonly id="balance_qty" type="text" name="balance_qty[]" class="lprice font-weight-bold ml-2">{{number_format($details->balance_qty,2)}}
		   </label>
		   </td>
		   </tr>
		   </tr>
					        
		   @endforeach 
							
		   </tbody>
	      </thead>
		 <tbody >
		 <tr>
	     </tr>
		 </tbody>
        </table>    
</div>             
       </div>      <!--container-->
              <br> <br>
      </div>   <!--card-body-->
     </div>     <!--main-card mb-3 card-->
    </div>     <!--tab-pane tabs-animation fade show active-->
   </div>    <!--tab-content-->
  </div>      <!--app-main__inner-->
    
    @include('theme_layout/footer')
         
</div>    <!--app-main__outer-->
<script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script> 
<style>
	
@media only screen and (max-width:480px) {
	.overflow-visible
{
	width: 100% !important;
	overflow: scroll;
}




}
	</style>