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
         
	<div> Asset List  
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
       <label  class="font-weight-bold mb-2" for="asset_class" class="">Asset Class</label>
        <select class="form-control" name="asset_class" id="asset_class_id" > 
        <option value=""></option>
        <option value="0" data-value="{{$classId}}">Select All</option>

        @foreach($asset_class as $asset_class_data)
        <option value="{{$asset_class_data->id}}">{{$asset_class_data->asset_class_code}}-{{$asset_class_data->asset_class_name}}</option>
         @endforeach
        </select> 
      </div> 

      <div class="col-md-4">
       <label  class="font-weight-bold mb-2" for="asset_category" class="">Asset Category</label>
        <select class="form-control" name="asset_category" id="asset_category_id" > 
        <option value=""></option>
        <option value="0" data-value="{{$catId}}">Select All</option>

        @foreach($asset_category as $asset_category_data)
        <option value="{{$asset_category_data->id}}">{{$asset_category_data->asset_category_code}}-{{$asset_category_data->asset_category_name}}</option>
         @endforeach
        </select> 
      </div> 

      <div class="col-md-4">
       <label  class="font-weight-bold mb-2" for="asset_id" class="">Asset</label>
        <select class="form-control" name="asset_id" id="asset_id"> 
        
        </select> 
      </div> 
 						   
	</div>
	</br>

   <div class="form-row">
       
       <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="region" class="">Asset Status</label>
            <select class="mb-2 form-control" name="asset_status" id="asset_status_id" > 
           
            </select> 
        </div>
      </div>
      
    <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1000000; " src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab"  width="120" height="50"> 
    </div>
	   
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('asset_master_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
  <br><br> 

  <form id="" class="" action="{{ route('asset_master_export') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="asset_class1" id="asset_class1" value="s" type="hidden">
      <input autocomplete="off" name="asset_category1" id="asset_category1" value="s" type="hidden">
       <input autocomplete="off" name="asset_id1" id="asset_id1" value="s" type="hidden">
        <input autocomplete="off" name="asset_status_id1" id="asset_status_id1" value="s" type="hidden"> 
        	
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>

         <form id="" class="" action="{{ route('asset_master_pdf') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="asset_class2" id="asset_class2" value="s" type="hidden">
      <input autocomplete="off" name="asset_category2" id="asset_category2" value="s" type="hidden">
       <input autocomplete="off" name="asset_id2" id="asset_id2" value="s" type="hidden">
        <input autocomplete="off" name="asset_status_id2" id="asset_status_id2" value="s" type="hidden"> 
        	
        <button  id="export_pdf" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export PDF</button>
		
        </form>
   
		<div class="container" id="report_data"> 

      </div>
       
    </div>  
   </div> 
 </div> 
   
	@include('theme_layout/footer')	
   
    <script>
     var jq = $.noConflict();
       jq(document).ready(function(){
		   $('#asset_class_id').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		   $('#asset_category_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#asset_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#asset_status_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    
       $('#asset_category_id').change(function(){
           var category=$('#asset_category_id').val();
           var ass_class=$('#asset_class_id').val();
           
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

            if(ass_class == 0)
            {
            var element = jq('#asset_class_id').find('option:selected'); 
            var groups = element.attr("data-value"); 
            asset_class= groups; 
            } 
            else{
                var asset_class = jq('#asset_class_id').val(); 
                asset_class= asset_class;
            } 

           asset_master_data(asset_class,asset_category);
            
       });

       $('#asset_id').change(function(){
           var asset_id=$('#asset_id').val();

            if(asset_id == 0)
            {
            var element = jq('#asset_id').find('option:selected'); 
            var groups = element.attr("data-value"); 
            asset_id= groups; 
            } 
            else{
                var asset_id = jq('#asset_id').val(); 
                asset_id= asset_id;
            } 
 
           asset_master_status(asset_id);
       });

        
       $("#submit").click(function(){
           var category=$('#asset_category_id').val();
           var ass_class=$('#asset_class_id').val();
           var asset=$('#asset_id').val();
           var asset_status=$('#asset_status_id').val();

           if(ass_class == 0)
            {
            var element = jq('#asset_class_id').find('option:selected'); 
            var groups = element.attr("data-value"); 
            asset_class= groups; 
            } 
            else{
                var asset_class = jq('#asset_class_id').val(); 
                asset_class= asset_class;
            }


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

           if(asset == 0)
            {
            var element = jq('#asset_id').find('option:selected'); 
            var groups = element.attr("data-value"); 
            asset_id= groups; 
            } 
            else{
                var asset_id = jq('#asset_id').val(); 
                asset_id= asset_id;
            }
            
            if(asset_status == 0)
            {
            var element = jq('#asset_status_id').find('option:selected'); 
            var groups = element.attr("data-value"); 
            asset_status_id= groups; 
            } 
            else{
                var asset_status_id = jq('#asset_status_id').val(); 
                asset_status_id= asset_status_id;
            } 
  
            	jq('#asset_class1').val(asset_class);
              jq('#asset_category1').val(asset_category);
              jq('#asset_id1').val(asset_id);
              jq('#asset_status_id1').val(asset_status_id); 

              	jq('#asset_class2').val(asset_class);
              jq('#asset_category2').val(asset_category);
              jq('#asset_id2').val(asset_id);
              jq('#asset_status_id2').val(asset_status_id); 

           get_data_asset(asset_class,asset_category,asset_id,asset_status_id);
           get_data_asset_pdf(asset_class,asset_category,asset_id,asset_status_id);


       });
  
     function asset_master_data(asset_class,asset_category)
       {
               jq.ajax({
                    url:"{{URL('/asset_master_data/')}}"+"/"+asset_class+"/"+asset_category,
                    type:"GET",
                    success:function(response){
                      jq('#asset_id').html(response);
                      $('#asset_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                      $('#asset_id')[0].sumo.reload(); 
                          jq('#img').hide();

                          setTimeout(async () => {
                              var asset_id = jq('#asset_id').val(); 
                          
                          if(asset_id == 0)
                          {
                          var element = jq('#asset_id').find('option:selected'); 
                          var groups = element.attr("data-value"); 
                          asset_id= groups; 
                          } 
                          else{
                              var asset_id = jq('#asset_id').val(); 
                              asset_id= asset_id;
                          } 

                        
                          asset_master_status(asset_id);
                        
                  
                        }, 100);
                    }
               }); 
       }

       function asset_master_status(asset_id)
       {
               jq.ajax({
                    url:"{{URL('/asset_master_status/')}}"+"/"+asset_id,
                    type:"GET",
                    success:function(response){
                      jq('#asset_status_id').html(response);
                      $('#asset_status_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                      $('#asset_status_id')[0].sumo.reload(); 
                          jq('#img').hide();

                          setTimeout(async () => {
                              var asset_status_id = jq('#asset_status_id').val(); 
                          
                          if(asset_status_id == 0)
                          {
                          var element = jq('#asset_status_id').find('option:selected'); 
                          var groups = element.attr("data-value"); 
                          asset_status_id= groups; 
                          } 
                          else{
                              var asset_status_id = jq('#asset_status_id').val(); 
                              asset_status_id= asset_status_id;
                          } 
 
                        }, 100);

                    }
               }); 
       }

       function get_data_asset(asset_class,asset_category,asset_id,asset_status)
       {
               jq.ajax({
                    url:"{{URL('/get_data_asset/')}}"+"/"+asset_class+"/"+asset_category+"/"+asset_id+"/"+asset_status,
                    type:"GET",
                    success:function(respons)
                      {
                  if(respons){ 
                    var data = jQuery.parseJSON(respons);
                    $('#report_data').html(data.html);
                    var  no_data= jq('#no_data').text();
                    if(no_data)
                      jq('#export').hide();
                      
                    else
                    jq('#export').show();						
                    }  
                    }
               }); 
       }

        function get_data_asset_pdf(asset_class,asset_category,asset_id,asset_status)
       {
               jq.ajax({
                    url:"{{URL('/get_data_asset/')}}"+"/"+asset_class+"/"+asset_category+"/"+asset_id+"/"+asset_status,
                    type:"GET",
                    success:function(respons)
                      {
                  if(respons){ 
                    var data = jQuery.parseJSON(respons);
                    $('#report_data').html(data.html);
                    var  no_data= jq('#no_data').text();
                    if(no_data)
                      
                       jq('#export_pdf').hide();
                    else
                   
                     jq('#export_pdf').show();					
                    }  
                    }
               }); 
       }

	   });
   </script>			
    			