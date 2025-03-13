@include('theme_layout/header')
@include('theme_layout/nav')

@php
	$row1 = date("d M Y", strtotime($get_data->journal_date));
	$reverse = date("d M Y", strtotime($get_data->reversal_jv_date));
@endphp
	
<style>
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
		Reversal Jv Entry
	 </div>      
	</div>      <!--page-title-heading-->

	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	 
	  <a  href="{{route('finance_reversal_entry_list')}}" id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a> 

	  @if($get_data->status=="pending") 
	   <div class="dropdown d-inline-block">
         <button style="margin: 24px 0px 0px 5px;
          padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
           <div style="margin: 0 0px 0px -260px;" tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-lg dropdown-menu">
             <div class="dropdown-menu-header bg-primary">
                    <div  class="dropdown-menu-header-inner bg-primary ">
                    <div class="menu-header-image" style="background-image: url('assets/images/dropdown-header/city2.jpg');"></div>
                    <div class="menu-header-content"><h5 class="menu-header-title">Action</h5></div>
                   </div>
              </div>
               <div class="grid-menu grid-menu-3col">
                <div class="no-gutters row">
                  <div class="col-sm-6 col-xl-6">
				  
                   <a  href="{{URL::to('reversal_entry_approve/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approved</a>
				   
                   </div>
				   
				   <div class="col-sm-6 col-xl-6">
                    <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Reject </button>
                   </div>
                </div>
              </div>
          </div>
      </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right-->
	    <!--dropdown float-right-->
	  @endif
	  
	 </div>      <!--d-inline-block dropdown-->
	</div> 		      <!--page-title-actions-->				
   </div>      <!--page-title-wrapper-->
  </div>       <!--app-page-title-->
					
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <di class="card-body">
	    <!--start-->   
      	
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
		  
		  <form id="" class="" action="{{ route('cancel_reversal') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{$get_data->jv_entry}}" id="journal_id" name="journal_id">
			 <input type="hidden" value="{{request()->route('id')}}" id="reversal_id" name="reversal_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason</label>
			  <Textarea maxlength="120" name="reason_name" id="reason_name" placeholder="" type="text" value="" class="form-control" required></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"   class="mt-3 btn btn-primary btn-lg">Save</button>
										 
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
			<!--end-->                       
	  <div class="form-group row">
		 
	  <div class="col-md-4">
		<div class="position-relative form-group">
		 
		  <label for="" class="ml-2 font-weight-bold">Reverse JV No. </label>
		   <input maxlength="10" name="route_name" id="route_name" placeholder="" type="text" value="{{ $get_data->reversal_jv_code}}" readonly="readonly" class="form-control" >
		</div>		      <!--position-relative form-group-->									
	   </div>	

	                                	 
	   <div class="col-md-4">
		<div class="position-relative form-group">
	 
		   <label for="" class="ml-2 font-weight-bold">Reverse JV Date </label>
		  <input maxlength="10" name="salesman_name" id="salesman_name" placeholder="" type="text" value="{{$reverse}}" readonly="readonly" class="form-control" >
		 </div>		      <!--position-relative form-group-->									
	   </div>	
 
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 
		  <label for="" class="ml-2 font-weight-bold">JV No. </label>
		   <input maxlength="10" name="route_name" id="route_name" placeholder="" type="text" value="{{ $get_data->journal_code}}" readonly="readonly" class="form-control" >
		</div>		      <!--position-relative form-group-->									
	   </div>	      <!--col-md-6-->										
                

	   <div class="col-md-4">
		<div class="position-relative form-group">
	 
		   <label for="" class="ml-2 font-weight-bold">JV Date </label>
		  <input maxlength="10" name="salesman_name" id="salesman_name" placeholder="" type="text" value="{{$row1}}" readonly="readonly" class="form-control" >
		 </div>		      <!--position-relative form-group-->									
	   </div>	
	   	      <!--col-md-6-->									
    
	    <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Status</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{ucfirst($get_data->status)}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div>      <!--col-md-6-->  
	 
	   
	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Reversed By</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{ucfirst($get_data->first_name)}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div>
	   @if($get_data->canceled_user=='')
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Approved By</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{ucfirst($get_data->approve_user)}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div> 
     @endif
	   @if($get_data->approved_date!='')
	   @php
	    $appr_date = date("d M Y g:i a", strtotime($get_data->approved_date));
	   @endphp	
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Approved Date</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{$appr_date}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div> 

	   @endif

	   @if($get_data->canceled_user!='')
	    <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="" class="ml-2 font-weight-bold">Rejected By</label>
		  <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{$get_data->canceled_user}}" readonly="readonly" class="form-control"> 
		 </div>      <!--position-relative form-group-->
       </div> 

	   @endif

	   @if($get_data->cancel_date!='')
	   @php
	    $cancel_date = date("d M Y g:i a", strtotime($get_data->cancel_date));
	   @endphp	
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  
		  <label for="" class="ml-2 font-weight-bold">Rejection Date</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{$cancel_date}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div> 
     @endif
           <!--form-group row-->

	  <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Reason</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{ucfirst($get_data->remark)}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div>

	   @if($get_data->reson!='')
	    <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="" class="ml-2 font-weight-bold">Reason For Rejection</label>
		  <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{ucfirst($get_data->reson)}}" readonly="readonly" class="form-control"> 
		 </div>      <!--position-relative form-group-->
       </div> 

	   @endif
	   </div> 
     
      
	
<!--  add row -->
<section>             
<div class="panel panel-footer" >
   <!--current table-->
   <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >	
	   <table class="table table-bordered" id="myTable">
		<thead>
		 <tr>
		 <th style="min-width:100px; text-align: left;">Gl Code</th>
		   <th style="min-width:350px; text-align: left;">Gl Name</th>
	       <th style="min-width: 350px; text-align: left;">Reference</th>
		   <th style="min-width: 170px; text-align: left;">Cost Center</th> 
		   <th style="min-width: 100px; text-align: right;">Debit</th>     
		   <th style="min-width: 100px; text-align: right;">Credit</th>   
		 </tr>
		</thead>					
		<tbody id="dynmic_row">	  
		  @foreach($get_data_details as $key=> $details)
         <tr id="row_0"> 
		 <td id="mitem_0" > 
		   <label style="float: left;" readonly type="text" id="get_material" name="material_nam[]" class="lget_material font-weight-bold ml-2 " > {{$details->gl_code}}  
		   </label>
          </td>
          <td id="mitem_0" >
		   <label style="float:left;" readonly type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " >  {{$details->gl_name}}
		   </label>
          </td>
         <td id="qitem_0">
			
		     <label  style="float:left;" id="qty_0" type="text" name="quantity[]" class="lqty font-weight-bold ml-2 " readonly ="">{{$details->post_reference}}</label>
		   </td> 
		  <td  id="pitem_0">
		    <label style="float: left;" value="" readonly id="price_0" type="text" name="price[]" class="lqty font-weight-bold ml-2 ">{{$details->cost_center_name}}</label>
		  </td>
		  <td   id="titem_0" >
		     <label style="float: right;"  value="" readonly id="total_0" type="text" name="total[]" class="lqty font-weight-bold ml-2 ">{{number_format($details->debit,2)}}</label>
		  </td>
		  <td   id="titem_0" >
		     <label style="float: right;"  value="" readonly id="total_0" type="text" name="total[]" class="lqty font-weight-bold ml-2 ">{{number_format($details->credit,2)}}</label>
		  </td>

	     </tr>
								
		   		@endforeach
		</tbody>
	   </table>
	   </div>
	 </div>      <!--panel panel-footer-->
		</section>
	  <br>
	
	  <div class="full-width-box">	
		<table class="table  table-bordered float-right auto-width-table mobile_side">
			@php
					$space=" ";
					@endphp
		<tr>
			<td class="bg-faded">
			<strong class="float-left"> Total Debit:{{$space}}({{$get_data->currency_notation}} )</strong></td>
			<td class="font-weight-bold ml-1"  class="bg-white font-weight-bold">  
				
				<span class="font-weight-bold ml-1 float-right"  id="invoice_amount_total">{{number_format($get_data->total_dr,2)}}</span></td>
		</tr>  
		<tr>
			<td class="bg-faded">
			<strong class="float-left">Total Credit:{{$space}}({{$get_data->currency_notation}})</strong></td>
			<td class="font-weight-bold ml-1"  class="bg-white font-weight-bold">  
				 
				<span class="font-weight-bold ml-1 float-right"  id="invoice_amount_total">{{number_format($get_data->total_cr,2)}}</span></td>
		</tr>
        </table>
		</div>	
	  </div> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->                        
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 
  @include('theme_layout/footer')  
  <script>
 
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
