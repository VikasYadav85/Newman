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
         
	<div> Asset Check Out  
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
       <label  class="font-weight-bold mb-2" for="assigned_to" class="">Assigned To</label>
        <select class="form-control" name="assigned_to" id="assigned_to_id" > 
         <option value=""></option>
         <option value="1">Job Site</option>
         <option value="2">Employee</option>
         <option value="3">Customer</option>
 
        </select> 
      </div> 

      <div class="col-md-4">
       <label  class="font-weight-bold mb-2" for="assign_name" class="">Assign Name</label>
        <select class="form-control" name="assign_name" id="assign_name_id" > 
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
		   $('#assigned_to_id').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		   $('#assign_name_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  

       $('#assigned_to_id').change(function(){
            var assign_name =$('#assigned_to_id').val();
            get_assign_name(assign_name);
       });

       function get_assign_name(assign_name){
             jq.ajax({
                 url:"{{URL('/get_assign_name')}}"+"/"+assign_name,
                 type:'GET',
                 
                 success:function(response){
                      
                      jq('#assign_name_id').html(response);
                      $('#assign_name_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                      $('#assign_name_id')[0].sumo.reload();  
                 }
             });
       }

       $("#submit").click(function(){
           var assigned_to_id=$('#assigned_to_id').val();
           var assign_name_id=$('#assign_name_id').val();
           
           if(assign_name_id == 0)
            {
            var element = jq('#assign_name_id').find('option:selected'); 
            var groups = element.attr("data-value"); 
            all_assign_name_id= groups; 
            } 
            else{
                var all_assign_name_id = jq('#assign_name_id').val(); 
                all_assign_name_id= all_assign_name_id;
            }
 
           get_all_reservation_data(assigned_to_id,all_assign_name_id);
 
       });
     
       function get_all_reservation_data(assigned_to_id,all_assign_name_id)
       {
               jq.ajax({
                    url:"{{URL('/get_all_reservation_data/')}}"+"/"+assigned_to_id,
                    type:"POST",
                    data:{
                    "_token": "{{ csrf_token() }}",
                    all_assign_name_id:all_assign_name_id},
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
    			