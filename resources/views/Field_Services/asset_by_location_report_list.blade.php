 @include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
    
     .container{ 
     max-width: 98%;
     max-height: 500px;
     overflow-x: auto !important;
     overflow-y: auto !important;
     }
	 
    </style> 

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>   
      <div class="app-page-title">
       <div class="page-title-wrapper"> 
        <div class="page-title-heading">
         
	<div> Asset By Location  
	  @if(Session::has('successMessage'))
	   <div class="alert  alert-success mt-3" >
	    {{ Session::get('successMessage') }}
		</div>
		@endif
	   </div>
     </div>
							
    <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
      <div class="page-title-actions"> 
        </div> 
         <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
           <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link">
               <i class="nav-link-icon lnr-inbox"></i>
               <span>
	           Inbox
               </span>
              <div class="ml-auto badge badge-pill badge-secondary">86</div>
              </a>
            </li>
			
    <li class="nav-item">
     <a class="nav-link">
      <i class="nav-link-icon lnr-book"></i>
        <span>
	       Book
        </span>
       <div class="ml-auto badge badge-pill badge-danger">5</div>
      </a>
    </li>
	
   <li class="nav-item">
    <a class="nav-link">
      <i class="nav-link-icon lnr-picture"></i>
        <span>
	     Picture
        </span>
      </a>
    </li>
	
    <li class="nav-item">
     <a disabled class="nav-link disabled">
      <i class="nav-link-icon lnr-file-empty"></i>
         <span>
	      File Disabled
         </span>
        </a>
       </li>
      </ul>
     </div>
    </div>
   </div>
  </div>        <!--page-title-wrapper-->
</div>          <!--app-page-title-->  

  <div class="main-card mb-3 card">
   <div class="card-body">
    <!-- date filte-->
     <div class="form-row">
      <div class="col-md-4">
       <label  class="font-weight-bold mb-2" for="asset_location" class="">Asset Location</label>
        <select class="form-control" name="asset_location" id="asset_location_id" > 
        <option value=""></option>
        <option value="0" data-value="{{$locId}}">Select All</option>

        @foreach($location as $location_data)
         <option value="{{$location_data->id}}">{{$location_data->asset_location_code}}-{{$location_data->location_name}}</option>
        @endforeach
        </select> 
      </div> 

      <div class="col-md-4">
       <label  class="font-weight-bold mb-2" for="asset_category" class="">Asset Category</label>
        <select class="form-control" name="asset_category" id="asset_category_id" > 
        <option value=""></option>
        <option value="0" data-value="{{$catId}}">Select All</option>
        @foreach($categary as $categary_data)
         <option value="{{$categary_data->id}}">{{$categary_data->asset_category_code}}-{{$categary_data->asset_category_name}}</option>
        @endforeach
        </select> 
      </div> 
  	   
	</div>
	</br>

   <div class="form-row">
        
    <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1000000; " src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab"  width="120" height="50"> 
    </div>
	   
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('asset_master_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
  <br><br> 
   
		<div class="container" id="report_data">
      </div>
       
    </div>  
   </div> 
 </div> 
   
	@include('theme_layout/footer')	
   
    <script>
     var jq = $.noConflict();
       jq(document).ready(function(){
		   $('#asset_location_id').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		   $('#asset_category_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  
       $("#submit").click(function(){
           var category=$('#asset_category_id').val();
           var location_id=$('#asset_location_id').val();
           
           if(category == 0)
            {
            var element = jq('#asset_category_id').find('option:selected'); 
            var groups = element.attr("data-value"); 
            asset_category= groups; 
            } 
            else{
                var asset_category = jq('#asset_category_id').val(); 
                asset_category= asset_category;
            }

            if(location_id == 0)
            {
            var element = jq('#asset_location_id').find('option:selected'); 
            var groups = element.attr("data-value"); 
            asset_location_id= groups; 
            } 
            else{
                var asset_location_id = jq('#asset_location_id').val(); 
                asset_location_id= asset_location_id;
            }

           get_data_asset_location(asset_location_id,asset_category);
 
       });
     
       function get_data_asset_location(asset_location_id,asset_category)
       {
               jq.ajax({
                    url:"{{URL('/get_data_asset_location/')}}"+"/"+asset_location_id+"/"+asset_category,
                    type:"GET",
                    success:function(response){
                      if(response){ 
                      var data = jQuery.parseJSON(response);
                      $('#report_data').html(data.html);
                      					
                      } 
                    }
               }); 
       }

	   });
   </script>			
    			