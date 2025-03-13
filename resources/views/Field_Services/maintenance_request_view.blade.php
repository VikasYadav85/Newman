@include('theme_layout/header')
@include('theme_layout/nav')	
@php
	$row1 = date("d-m-Y", strtotime($get_viewdata->maintenance_request_date));  
	$row2 = date("d-m-Y", strtotime($get_viewdata->entered_date));  
@endphp

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       
		<div>Maintenance Request View
		</div>
	</div> <!--page-title-heading-->
	
		<div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>   
   </div>     <!--page-title-wrapper-->
 </div>    <!--app-page-title-->       

        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
	       <div class="card-body">
		    <form class="">
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Maintenance Request No. : </label>
               </div>
	         </div>
				<div class="col-md-8">
				<div class="position-relative form-group"> 
				<input name="maintenance_request_no" id="maintenance_request_no" placeholder="" type="text" class="form-control check_req" value="{{$get_viewdata->maintenance_request_no}}" readonly="readonly" autocomplete="off" readonly>  
				</div>
			</div>
			</div>

			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Maintenance Request Date : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="maintenance_request_date" id="maintenance_request_date" type="" class="form-control" value="{{$row1}}"  autocomplete="off" readonly> 
	          </div>
	         </div>
			 </div>	 
			  

			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Maintenance Type :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">  
			<input name="asset_tag" id="asset_tag" placeholder="" type="text" class="form-control" value="{{$get_viewdata->type_code}} - {{ucfirst($get_viewdata->type_description)}}" autocomplete="off" readonly readonly>
	          </div>
	         </div>
			 </div>	

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Description :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				 <input name="asset_tag" id="asset_tag" placeholder="" type="text" class="form-control" value="{{$get_viewdata->asset_code}} - {{ucfirst($get_viewdata->asset_description)}}" autocomplete="off" readonly readonly>
	          </div>
	         </div>
			 </div>	
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Tag :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="asset_tag" id="asset_tag" placeholder="" type="text" class="form-control" value="{{$get_viewdata->asset_tag}}" autocomplete="off" readonly readonly>
	            
			</div>
	         </div>
			 </div>  
             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Location :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				    <input  placeholder="" name="maintenance_request_" id="maintenance_request_" type="" class="form-control" value="{{$get_viewdata->asset_location_code}} - {{$get_viewdata->location_name}}"  autocomplete="off" readonly> 
	          </div>
	         </div>
			 </div>  
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Customer :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input  placeholder="" name="maintenance_request_" id="maintenance_request_" type="" class="form-control" value="{{$get_viewdata->customer_code}} - {{$get_viewdata->customer_name}}"  autocomplete="off" readonly> 
	          </div>  
	         </div>
			 </div>

			 <div class="row">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for="" class="">Priority :</label>
	          </div>
			 </div>   
	    <div class="col-md-8">
	      <div class="position-relative form-group">
	            <input  placeholder="" name="maintenance_request_" id="maintenance_request_" type="" class="form-control" value="{{$get_viewdata->priority}}"  autocomplete="off" readonly> 
         </div>
        </div>
       </div> 

	 <div class="row">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for="" class="">Request Status :</label>
	          </div>
			 </div>  
	    <div class="col-md-8"> 
	      <div class="position-relative form-group">
	          <input  placeholder="" name="maintenance_request_" id="maintenance_request_" type="" class="form-control" value="{{$get_viewdata->status}}"  autocomplete="off" readonly> 
         </div>
        </div>
       </div> 
  
			 <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Technician : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="maintenance_request_" id="maintenance_request_date" type="" class="form-control" value="{{$get_viewdata->emp_code}} - {{ucfirst($get_viewdata->emp_name)}} "  autocomplete="off" readonly> 
                
	          </div>  
	         </div>
			 </div>
   
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Request Note :</label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
                  <textarea name="request_note" id="request_note" rows="5" cols="30" class="form-control" value="" autocomplete="off" readonly>{{$get_viewdata->request_note}} </textarea> 
              </div>
	         </div>
			 </div> 

 		
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered By :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				<input name="" id="" placeholder=""   maxlength="25" class="form-control" value="{{$get_viewdata->first_name}}  {{$get_viewdata->last_name}}" autocomplete="off" readonly readonly> 
	          </div>
	         </div>
			 </div> 
            
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered Date :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				<input name="entered_date" id="entered_date" placeholder="" type="text" class="form-control" value="{{$row2}}" readonly autocomplete="off" readonly> 
			</div>
	         </div>
			 </div>		
	 
		 @if($get_viewdata->image1!='')		
	      
		   <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image1" class="font-weight-bold mb-2">Image1 : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				 <a    class="image-link" href="{{asset('storage/app/'.$get_viewdata->image1)}}">
                 <img src="{{asset('storage/app/'.$get_viewdata->image1)}}" alt="" height="80px" width="70px" class="ml-4"></a>
	          </div>  
	         </div>
			 </div>
	    @else		
         <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image1" class="font-weight-bold mb-2">Image1 Is Not Uploaded: </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                
	          </div>  
	         </div>
			 </div>
	     @endif
        
		 @if($get_viewdata->image2!='')		
	      
		   <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image2" class="font-weight-bold mb-2">Image2 : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				 <a class="image-link" href="{{asset('storage/app/'.$get_viewdata->image2)}}"> <img src="{{asset('storage/app/'.$get_viewdata->image2)}}" alt="" height="80px" width="70px" class="ml-4"></a>
                
	          </div>  
	         </div>
			 </div>
	    @else		
         <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image2" class="font-weight-bold mb-2">Image2 Is Not Uploaded: </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                
	          </div>  
	         </div>
			 </div>
	     @endif
       
	         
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
jq(document).ready(function(){
		 jq("#back").click(function(){
	  window.history.back();
		}) 
});
</script>