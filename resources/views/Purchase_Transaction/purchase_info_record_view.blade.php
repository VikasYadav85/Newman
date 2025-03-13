@include('theme_layout/header')
@include('theme_layout/nav')

	{{--  @php
	$row1 = date("d M Y ", strtotime($get_data->delivery_date));
	$row2 = date("d M Y ", strtotime($get_data->p_order_date));
	@endphp

	@php
	$row11 = date("d M Y H:i:s", strtotime($get_data->approved_date));
	$row22 = date("d M Y H:i:s ", strtotime($get_data->cancel_date));
	@endphp  --}}
	<style>
			@media only screen and (max-width:480px) {
				.mobile_side
				{
					width: 50% !important;
                    margin-left:60% !important;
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
      
     <div>Purchase Order View
     </div>
    </div>        <!--page-title-heading-->
		
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	   <!-- start in apprval-->	
	  {{--  @if($get_data->status=="0") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('p_order_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif  --}}
		 <!-- End in apprval-->	
	 </div>
	</div>         <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>          <!--app-page-title-->
					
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
		  
		  <form id="" class="" action="{{ route('cancel_p_orders') }}" method="post">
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
	  <div class="container">  
	  <div class="form-group row">
		 
		 <div class="col-md-4"> 
		 <div class="position-relative form-group">
		   	<label class="font-weight-bold ml-2" >Supplier Name</label>
		   <input name="supplier_name" id="supplier_id" value="{{$get_data->supplier_code}} - {{$get_data->supplier_name}}"  type="text" class="form-control" readonly  > 
		  </div>        <!--position-relative form-group-->
	    </div> 
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" >Address</label>
		    <input maxlength="20" name="address" id="address" value="{{$get_data->address}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>
		 <div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" >Country</label>
  
			<input maxlength="20" name="country" id="country" value="{{$get_data->country_code}} - {{$get_data->country_name}}"  type="text" class="form-control"  readonly> 
		    
		 </div>        <!--position-relative form-group-->
	    </div>
	    
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   	<label class="font-weight-bold ml-2" >Currency</label>
		   <input name="currency" id="currency" value="{{$get_data->currency_notation}}"  type="text" class="form-control" readonly  > 
		  </div>        <!--position-relative form-group-->
	    </div>         
	       
	    <div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" >Info Record Type</label>
		    <input maxlength="20" name="info_record_type" id="info_record_type" value="{{$get_data->info_record_type}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>
		  
		<div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2">Currency Price</label>
            <input maxlength="20" name="currency_price" id="currency_price" value="{{$get_data->supplier_code}} - {{$get_data->supplier_name}} "  type="text" class="form-control"  readonly> 
		  </div>        <!--position-relative form-group-->
	    </div>  
		 
		 <div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" >Created By</label>
		    <input required maxlength="20" name="create_at" id="create_at" value="{{date('d-M-Y',strtotime($get_data->created_at))}}"  type="date" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 
 
	<div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2">Remark</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->remark}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 
	</div> 
	  
			<div class="card-body">
			<div class="tab-content">
		  
		 <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >
		 <table class="table table-hover  table-bordered"> 
		   <thead> 
		     <tr>
			 <th style="min-width:350px; text-align: left;">Material Code</th>
			 <th style="min-width:40px; text-align: left;">UOM</th>
			 <th style="min-width:100px; text-align: right;">Current Base Price</th>  
			 <th style="min-width:100px; text-align: right;">Currenct Specific Currency Price</th>
             <th style="min-width:100px; text-align: right;">Price in Base Currency</th>             
             <th style="min-width:100px; text-align: right;">New Price in Transaction</th>             
             <th style="min-width:100px; text-align: right;">Effective From</th>             
			</tr> 
		  <tbody>
	       @foreach($get_data_details as $details)
		   <tr> 
            <td style="text-align:left;">  
			 <label type="text" id="material_name" name="material_name[]" class="font-weight-bold ml-2 " > {{$details->mat_code}}-{{$details->material_name}}
			 </label>   
			</td>

			<td style="text-align:left;">  
			 <input type="text" id="material_name" name="material_name[]" value=" {{$details->unit_notation}} " class="font-weight-bold ml-2 form-control"  readonly>
			 
			</td>
			 <td style="text-align:right;" style="width: 15%;" id="ritem_0" > 
			 <input readonly style="text-align:right;" id="resion" value="{{$details->currenct_base_price}}" name="order_qty" class="lresion font-weight-bold ml-2 form-control" >
			   
			</td> 
            <td style="text-align:right;">
			 <input style="text-align:right;" value="{{$details->currenct_specific_currency_price}}"  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 form-control" readonly>  
			</td> 
			<td style="text-align:right;">
			 <label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 " >{{$details->price_in_base_currency}}</label>
			</td> 
			<td style="text-align:right;">
			 <input  style="text-align:right;" value="{{$details->new_price_in_transaction}}"  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 form-control" readonly>  
			</td> 
			<td style="text-align:right;">
			 <input  style="text-align:right;" value="{{$details->effective_from}}"  id="qty_0" type="date" name="quantity[]" class=" font-weight-bold ml-2 form-control" readonly > 
			</td>  
		 
           </tr> 
		   @endforeach  	   
		  </tbody>  
		   </thead>
		   </table>
		   </div>
		 
		 </div><!--tab-pane active--> 
		  
	   </div> 
	  </div> 	  <!--container-->
	 <br><br>
    </div>        <!--card-body-->
   </div>        <!--main-card mb-3 card-->
  </div>        <!--tab-pane tabs-animation fade show active-->
 </div>        <!--tab-content-->
</div>        <!--app-main__inner-->
 
 @include('theme_layout/footer')
 
</div>     <!--app-main__outer--> 

<script>
   var jq = $.noConflict();
    
   jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			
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