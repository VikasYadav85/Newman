@include('theme_layout/header')
@include('theme_layout/nav')

@php
    $row1 = date("d-m-Y", strtotime($get_viewdata->order_closure_date));
    $row2 = date("d-m-Y", strtotime($get_viewdata->work_order_date));
    $row3 = date("d-m-Y", strtotime($get_viewdata->entered_date));
@endphp

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			
	       View	Work Order Closure 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('asset_work_order_closure_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
         <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
	       <div class="card-body">
		    <form class="">
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Order Closure No : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="order_closure_no" id="order_closure_no" value="{{$get_viewdata->order_closure_no }}"  class="form-control">
	          </div>
	         </div>
			 </div>	  
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Order Closure Date : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="order_closure_date" id="order_closure_date" value="{{$row1}}"  class="form-control">
	          </div>
	         </div>
			 </div>	 
			
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Order No :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="work_order_no" id="work_order_no" value="{{$get_viewdata->asset_work_code }}"  class="form-control">
	          </div>
	         </div>
			 </div>	 

			
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Work Order Date :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="work_order_date" id="work_order_date" value="{{$row2}}"  class="form-control">
	          </div>
	         </div>
			 </div>	
			
			 
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Description:</label>
               </div>
	         </div>
			 <div class="col-md-8"> 
		        <div class="position-relative form-group">
                <input readonly="readonly" name="asset_description" id="asset_description" value="{{$get_viewdata->asset_code}} - {{$get_viewdata->asset_name}}"  class="form-control">
	          </div>
	         </div>
			 </div>  

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Work Description:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				<input readonly="readonly" name="work_description" id="work_description" placeholder="" type="text" class="form-control" value="{{ucfirst($get_viewdata->work_description)}}" autocomplete="off" readonly >
	          </div>
	         </div>
			 </div>	

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Total Maintenance Cost:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input  readonly="readonly" name="total_maintenance_cost" type="text" id="total_maintenance_cost" placeholder=""  class="form-control" value="{{number_format($get_viewdata->total_maintenance_cost,2)}}" autocomplete="off" readonly required>
	          </div>
	         </div>
			 </div>  
			 
				 <div class="row">
				<div class="col-md-2">
				<div class="position-relative form-group">
				<label for="work_order_status" class="font-weight-bold mb-2">Work Order Status:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			  </div>
				</div>
				<div class="col-md-8">
				<div class="position-relative form-group">
				<input readonly="readonly" name="work_order_status" id="work_order_status"  class="form-control" value="{{ucfirst($get_viewdata->work_order_status)}}" autocomplete="off" required>


				<!-- <input readonly="readonly" type="" name="work_order_status" id="work_order_status"  class="form-control" value="" autocomplete="off" required> -->
				</div>
		     	</div>
		        </div>

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse"  class="font-weight-bold mb-2">Work Inspected By *:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
		
                  <input name="work_inspected_by" id="work_inspected_by" rows="4" cols="30" class="form-control"  readonly="readonly" value="{{ucfirst($get_viewdata->work_inspected_by)}}" autocomplete="off" required>  
			 
              </div>
	         </div>
			 </div> 

			 	
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Work Inspected Note *:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				
                  <textarea  readonly="readonly" name="work_inspected_note" id="work_inspected_note" rows="4" cols="30" class="form-control" value="" autocomplete="off" required>{{ucfirst($get_viewdata->work_inspected_note)}} </textarea>
			   
              </div>
	         </div>
			 </div> 

			
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered By:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="entered_by" id="entered_by" value="{{$get_viewdata->first_name}} {{$get_viewdata->last_name}}"   class="form-control">
	          </div>
	         </div>
			 </div> 
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input readonly="readonly" name="entered_date" id="entered_date" value="{{$row3}}"  class="form-control">
	          </div>
	         </div>
			 </div>		   
       </form>
      </div> <!--card-body-->
     </div> <!--main-card mb-3 card-->
    </div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer')
</div> <!--app-main__outer-->

 
 <script>
   var jq = $.noConflict();
     
			$(".submit").click(function(){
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
     $('#total_maintenance_cost').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 

     
     @if(request()->route('id'))
	  var reserv_edit = jq('#total_maintenance_cost').val();
		if(reserv_edit!=''){ 
			get_total_maintenance_cost(reserv_edit);
		}
       
	 @endif  
	  $("#total_maintenance_cost").change(function(){
		var maintnace_request = jq('#total_maintenance_cost').val();
		if(maintnace_request!=''){
		    get_total_maintenance_cost(maintnace_request);
		} 
     });	 
			  
		 }
	);

	<script>
     var jq = $.noConflict();
       jq(document).ready(function(){
		 jq("#back").click(function(){
	  window.history.back();
		}) 
    });
</script>
  
	

	