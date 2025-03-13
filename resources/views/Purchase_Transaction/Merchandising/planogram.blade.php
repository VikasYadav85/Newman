@php
 $shelf_display1='';
@endphp    
@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">               
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
		<div>  
	     {{ request()->route('id') ? 'Edit ' : 'Add ' }}  
	     Planogram</div>	   
	    </div> <!--page-title-heading-->

	    <div class="page-title-actions">                                
		 <div class="d-inline-block dropdown">
		  <a href="{{route('planogram_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>                                  
		 </div>
	    </div>   
   </div> <!--page-title-wrapper-->
  </div>   <!--app-page-title-->
  
	    <div class="tab-content">	
	     @if(request()->route('id'))
		  @php
			$shelf_display1=explode(",",$get_data->shelf_display_name);
		  @endphp	
	     @endif
		  <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		   <div class="main-card mb-3 card">
			<div class="card-body">
             <form class=""  action="{{ route('planogram_store') }} " method="post" enctype="multipart/form-data" onsubmit="return checkForm(this);" >
	          @csrf
	           <div class="form-row">    

			   <div class="col-md-4">

			    <div class="position-relative form-group">
					<label for="planogram_code" class="ml-2 font-weight-bold">Planogram<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
					<input name="planogram_code" id="planogram_code" placeholder="" type="text" maxlength="25" class="form-control" value="{{request()->route('id') ? $get_data->planogram_code : $last_code}}" autocomplete="off" disabled="true" required></div>
		   			<input name="planogram_code" id="planogram_code" value="{{request()->route('id') ? $get_data->planogram_code : $last_code}}" type="hidden" autocomplete="off">
				</div>

		        <div class="col-md-4">
			     <div class="position-relative form-group">
					 <label for="planogram_name" class="ml-2 font-weight-bold">Planogram Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					 <input name="planogram_name" id="planogram_name" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? ucfirst($get_data->planogram_name) : '' }}" autocomplete="off" required></div>
		        </div>

	    <div class="col-md-4">
		 <div class="position-relative form-group">
			 <label for="valid_from" class="ml-2 font-weight-bold">Valid From<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input maxlength="25" name="valid_from" id="valid_from" placeholder="" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->valid_from : '' }}" autocomplete="off" required></div>
	    </div>

		</div> <!--form-row-->
									
		<div class="form-row">  
		
	    <div class="col-md-4">
		 	<div class="position-relative form-group"><label for="valid_to" class="ml-2 font-weight-bold">Valid To<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  	<input maxlength="25" name="valid_to" id="valid_to" placeholder=" " type="date" class="form-control" value="{{ request()->route('id') ? $get_data->valid_to : '' }}" autocomplete="off" required>
		   	<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
	       	</div>
        </div>
		 
		 <div class="col-md-4">
		 
	      <div class="position-relative form-group">
		   <label for="shelf_display_name" class="ml-2 font-weight-bold">
		    Shelf Display<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		   </label>
		   <select  class="mb-2 form-control" name="shelf_display" id="shelf_display" required >
		   @if(request()->route('id')) 	
              
		     @foreach($shelf_display as $shelf_display)
		       <option {{$get_data->shelf_display_name == $shelf_display->id ? 'selected' : '' }} value ="{{$shelf_display->id}}">{{ucfirst($shelf_display->name)}}</option>
		        @endforeach		
		     @else 
		        <option value=""> </option>
		        @foreach($shelf_display as $shelf_display)
		          <option value ="{{$shelf_display->id}}">{{ucfirst($shelf_display->name)}}</option>
		        @endforeach
				
		     @endif  
	         </select>
			 
			 
			 <input type="hidden" name="customer_add" id="customer_add" value="{{request()->route('id')? $get_data->customer:''}}"> 
			   
	        </div>
			
          </div>
		 

         
			 
		@php
		 $img= request()->route('id');
		@endphp													
		 @if($img!='')
		 @if($get_data->planogram_image1!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group">
		    <label for="planogram_image1" class="font-weight-bold ml-2">Before</label>
			 <a class="image-link" href="{{asset('storage/app/'.$get_data->planogram_image1)}}" data-lightbox="mygallery">Show image</a>			
			  <input name="planogram_image1" value="{{$get_data->planogram_image1}}" id="planogram_image1" placeholder="" type="file" class="form-control" autocomplete="off">
		    </div>
          </div>
		 @else
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
	      
	       <label class="font-weight-bold ml-2" for="planogram_image1" class="">Before image is not uploaded</label>
	        <input  maxlength="250"  name="planogram_image1" id="planogram_image1" placeholder="" type="file" class="form-control" autocomplete="off">
		  </div>  
		 </div>
		 @endif
         @else
	      <div class="col-md-4">
			<div class="position-relative form-group"><label for="planogram_image1" class="font-weight-bold ml-2">Before</label>
			 <input name="planogram_image1" id="planogram_image1" placeholder="" type="file" class="form-control" autocomplete="off" >
			</div>
		  </div>
		 @endif 

		</div> <!--form-row-->

		<div class="form-row">
		@php
		 $img= request()->route('id');
		@endphp													
		 @if($img!='')
		 @if($get_data->planogram_image2!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group"><label for="planogram_image2" class="font-weight-bold ml-2">After</label>
			<a class="image-link" href="{{asset('storage/app/'.$get_data->planogram_image2)}}" data-lightbox="mygallery">Show image</a>	
	        <input name="planogram_image2" value="{{$get_data->planogram_image2}}" id="planogram_image2" placeholder="" type="file" class="form-control" autocomplete="off">
           </div>
          </div>
		 @else
		  <div class="col-md-4">
		   <div class="position-relative form-group">
	        
	         <label class="font-weight-bold ml-2" for="planogram_image2" class="">After image is not uploaded</label>
	          <input  maxlength="250"  name="planogram_image2" id="planogram_image2" placeholder="" type="file" class="form-control" autocomplete="off">
             </div>  
            </div>
          @endif
          @else
           <div class="col-md-4">
	       <div class="position-relative form-group"><label for="planogram_image2" class="font-weight-bold ml-2">After</label>
	        <input name="planogram_image2" id="planogram_image2" placeholder="" type="file" class="form-control" autocomplete="off" >
	        </div>
           </div>  
		  @endif

		          

		  
		  <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="status" class="ml-2 font-weight-bold">   Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		    </label>
		    <select class="mb-2 form-control" name="status" id="status" required > 
		 @if(request()->route('id')) 		
		   <option value="">   </option>
		   <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
		   <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>                                            
		 @else 
		   <option value="">   </option>
		   <option value ="active">Active</option>
		   <option value="inactive">Inactive</option>
	     @endif 
		   </select></div>
         </div>
         </div>

		</div> <!--form-row-->
		 
		<!--form-row-->
		<div class="full-width-box text-center">
		   @if(request()->route('id'))
		    <button class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Update</button>
		   @else 
		    <button type="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button>
		   @endif
		     <a href="{{route('planogram_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
		    </div> <!--form-row-->
		   </form></br></br>
          </div> <!--card-body-->
         </div> <!--main-card mb-3 card-->                           
        </div> <!--tab-pane tabs-animation fade show active-->                             
       </div> <!--tab-content-->              
     @include('theme_layout/footer')                
<script>
	function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
   var jq = $.noConflict();

   jq(document).ready(function(){
	   $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#shelf_display').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       
       var region = '';
       $("#region").change(function(){
        
         var region =  jq('#region').val();
         var sub_region ='0';
        get_subregion(region, sub_region);
	   });
	   
		var customer = '';
       $("#customer_add").change(function(){
        
         var customer = jq('#customer_add').val();
		 var shelf_display ='0';
        get_shelf_display(customer, shelf_display);
 
     });
	 
	 var sub_region1 = '';
       $("#subregion_add").change(function(){
		   
         var sub_region1 =  jq('#subregion_add').val();
		 var customer1 ='0';
        get_customer(sub_region1, customer1);
	   });
	   
	   $("#shelf_display").change(function(){
		   
         var shelf_display =  jq('#shelf_display').val();
		 
		get_customer(shelf_display);
	   });
	 
     
     if(region =='') {
         
        var region_id =  jq('#region_id').val();
         var sub_region_id =  jq('#sub_region_id').val();
         
         if(!region_id=='')
         {
             get_subregion(region_id, sub_region_id);
         } 
     }  
     
     

  function get_subregion(region_id, city)
     {
         //alert(city);
         jq.ajax({
              url: "{{ URL('planogram/get_subregion/') }}" +"/" + region_id +'/'+city,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
            {
                jq('#subregion_add').html(respons);
				$('#subregion_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#subregion_add')[0].sumo.reload(); 
            }
         
          }
       });
     }

$('#shelf_display_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

       

if(customer =='') {
         
        var customer_id =  jq('#customer_id').val();
         var shelf_display_id =  jq('#shelf_display_id').val();
         
         if(!customer_id=='')
         {
             get_shelf_display(customer_id, shelf_display_id);
         } 
     } 


  function get_shelf_display(customer_id, shelf_display)
     {
         //alert(city);
         jq.ajax({
              url: "{{ URL('planogram/get_shelf_display/') }}" +"/" + customer_id +'/'+shelf_display,
              type:"GET",  
              
          success:function(respons)
          {
            if(respons)
            {
                jq('#shelf_display_add').html(respons);  
				$('#shelf_display_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#shelf_display_add')[0].sumo.reload();  
            }
         
          }
       });
     } 

 
	 
	 function get_customer(shelf_display)
     {
         //alert(city);
         jq.ajax({
              url: "{{ URL('planogram/get_customer/') }}" +"/" + shelf_display,
              type:"GET",
                
          success:function(respons)
          {
            if(respons)
            {
              jq('#customer_add').val(respons);
				
            }
         
          }
       });
     }
	 
    
});

 
        
</script>         