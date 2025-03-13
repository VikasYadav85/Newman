		
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
         <!--page-title-wrapper-->
  </div>         <!--app-page-title-->        
 			
  <div class="main-card mb-3 card">
   <div class="card-body">
	 
        <div style="height:calc(100% - 20px);padding: 10px;">
        <div id="container" style="height: 100%;">

        <div class="mb-3 card">
            <div class="card-header card-header-tab-animation">
                <ul class="nav nav-justified">
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">  
                        <i class="fas fa-globe"></i><br>1. Company
                    </a></li>
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link"><i class="fas fa-light fa-map-marker-alt"></i><br>2. Sites</a></li>
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link"><i class="fas fa-light fa-map-pin"></i><br>3. Locations</a></li>                    
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link"><i class="fas fa-light fa-list-alt"></i><br>4. Categories</a></li>
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-4" class="nav-link"><i class="fas fa-database"></i><br>5. Database</a></li>
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-5" class="nav-link"><i class="fas fa fa-table"></i><br>6. Table Options</a></li>
                </ul>
            </div>      
            <div class="card-body">
                <div class="tab-content">

                    <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
                            <!-- === company form start ======== -->
                            @include('Field_Services.asset_company_details')
                            <!-- === company form end ===========-->
                    </div>

                   

                </div>
            </div>
        </div>



        </div>
        </div> 
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer-->
	 <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>

<script>

var jq = $.noConflict();
    jq(document).ready(function(){

	    $('#country').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#state').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       
        get_country(); 
        get_state(); 

    });
    


    function get_country()
    {
      jq.ajax({
        url: "{{ URL('get_asset_company_country/') }}",       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#country').html(respons);
          $('#country').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#country')[0].sumo.reload();  
        }
      }
    });
    } 


 </script> 
	  
<script>
// var jq = $.noConflict();

// jq(document).ready(function(){
// 	@if(Session::has('successMessage'))
// 	var toster=jq('#toster_id').val();
// 	if(toster!=''){
// 	   Swal.fire({ 
// 		 icon: 'success',
// 		 title: ''+toster,
// 		 showConfirmButton: false,
// 		 timer: 2000
// 		   })
// 	   }
// 	   {{ Session::forget('successMessage') }}  
//    @endif   

// });
</script>	

