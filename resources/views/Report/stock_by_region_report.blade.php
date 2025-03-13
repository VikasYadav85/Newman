 
@include('theme_layout/header')
@include('theme_layout/nav')
 
<div class="app-main__outer">
  <div class="app-main__inner">
   <div class="app-page-title">
     <div class="page-title-wrapper">
       <div class="page-title-heading">
            
          <div>Stock By Region Report</div>
		   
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
    </div>       <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
 
  <!--app-page-title-->   
  <div class="main-card mb-3 card">
   <div class="card-body">	

    <div class="form-row">
 
    @include('Common_dropdown.commonDropdown', ['type' => 'region', 'regiondata' => $reg])
	 @if(count($reg)>0) 
      
     <div class="col-md-4">
      <div class="position-relative form-group">
        <label for="select_region" class="font-weight-bold mb-2">Sub Region</label>  
    <select class="mb-2 form-control" name="sub_region" id="sub_region" >

    </select> 

	  </div>
     </div>
		 <div class="col-md-4">
       <div class="position-relative form-group"><label for="material_type" class="font-weight-bold mb-2">Material Type</label> 
       <select class="mb-2 form-control" name="material_type" id="material_type" >

	    </select> 
	   </div>
     </div>
	 
	 <div class="col-md-4">
       <div class="position-relative form-group"><label for="report_selection" class="font-weight-bold mb-2">Report Selection</label> 
       <select class="mb-2 form-control" name="report_selection" id="report_selection" >
	    <option value="1">Piece</option>
	    <option value="2">Carton</option>
      
	    </select> 
	   </div>
     </div>
	 @endif 
     </div>
    
    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	
    <!---->
	<br>
  <form id="" action="{{route('stock_by_region_export')}}" class=""  method="post">
    {{ csrf_field() }}
     
       <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
       <input autocomplete="off" name="subregion1" id="subregion1" value="s" type="hidden">
       <input autocomplete="off" name="type1" id="type1" value="s" type="hidden">
       <input autocomplete="off" name="report_selection1" id="report_selection1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
       
    <div class="container" id="report_data">	
      </div>   

      <br> 
  </form>
  
   <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="false" >
	 <div class="modal-dialog mt-5 "  role="document"> 
    <div class="modal-body" id=""  style="height:930px;"> 
     <div class="container" id="region_body_id" style="height:442px; !important">
	   <div class="form-row">
		 <div class="col-xl-6">
			 <div class="main-card mb-3 card" style="width:681px;">
				 <div class="card-body" style="height: px;">
				   <!-- <h5 class="card-title">Total Customer Category</h5>-->
					<div id="region_performance_wise" style="height: 390px; width: 100%;">
					</div>
				 </div>
			</div> 
	     </div>
	     <br>
	   </div>
	  </div>
     </div>
    </div>
   </div>
  </div>
 </div>
</div>
  			   
@include('theme_layout/footer')	

</div>	 

<script>

var jq = $.noConflict();
jq(document).ready(function(){
 
        $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#sub_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
        $('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
        $('#report_selection').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
        all_region=0;  
        
        @if(count($reg)<=1)
			    var region  = jq('#region').val();
        if(region == 0)
         {
            var element = $(this).find('option:selected'); 
            var region = element.attr("data-value"); 
            all_region = region; 
        
          } 
        else{
            all_region = region;
		 
	        } 
           get_subregion(all_region);
           get_material();
		    @endif

        $("#region").change(function(){ 
        var region  = jq('#region').val();
        if(region == 0)
        {
        var element = $(this).find('option:selected'); 
        var region = element.attr("data-value"); 
        all_region = region; 
        
        } 
        else{
            all_region = region;
		 
		} 
         
        // alert(all_region);
        get_subregion(all_region);
        get_material();
     });



    function get_subregion(all_region)
      {
      jq.ajax({
        url: "{{ URL('get_subregion_of_stock_by_region_report/') }}"+"/" +all_region,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#sub_region').html(respons);
          $('#sub_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#sub_region')[0].sumo.reload();  
        }
      }
    });
    } 


    function get_material()
     {
      jq.ajax({
        url: "{{ URL('get_material_of_stock_by_region_report') }}",       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#material_type').html(respons);
          $('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#material_type')[0].sumo.reload();  
        }
      }
    });
    }



    //On Change sub region
    $("#sub_region").change(function(){ 
	    var subregion = jq('#sub_region').val();
    	 
        if(subregion == 0)
        {

        var element = $(this).find('option:selected'); 
        var data = element.attr("data-value"); 
        all_subregion = data; 
          
        } 
        else{
             
        all_subregion = subregion;

        } 

    });


    jq("#submit").click(function(){ 
	 var report_selection = jq('#report_selection').val();
	  var types = jq('#material_type').val();
    var region = jq('#region').val();
    var subregion = jq('#sub_region').val(); 
    if(region == 0)
      {
      var element = jq('#region').find('option:selected'); 
      var region = element.attr("data-value"); 
      var all_region= region;  
      }
      else
      {
        var all_region = region;
      }


        if(subregion == 0)
        {

        var element = jq('#sub_region').find('option:selected'); 
        var data = element.attr("data-value"); 
        var all_subregion = data;  
        }
        else
        {
          var all_subregion = subregion;
        }
		if(types == 0)
      {
      var element = jq('#material_type').find('option:selected'); 
      var types_id = element.attr("data-value"); 
      var type= types_id; 
       
      }
      else
      {
        var type = types;
      }
 
         if(region =='' ||  region ==null)
	       {
		    all_region ='s';
	       }

         if(subregion =='' ||  subregion ==null)
	       {
          all_subregion ='s';
	       }
		   if(type=='' ||  type==null)
	       {
		    type = 's';
	       }
		   if(report_selection =='' ||  report_selection ==null)
	       {
          report_selection ='s';
	       }

        if(all_region == 's'){
        Swal.fire({

        icon: 'error',
        title: 'Please Select Region!',
        }) 
      }
	  
	  else if(all_subregion == 's')
      {
		 Swal.fire({ 
          icon: 'error',
          title: 'Please Select Sub Region!',
         })
      } 
	  else if(type == 's')
      {
		 Swal.fire({
          icon: 'error',
          title: 'Please Select Material Type!',
         })
      } 
	  else if(report_selection == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Report Selection!',
         })
      } 
      else{
        jq('#region1').val(all_region);
		jq('#subregion1').val(all_subregion);
		jq('#type1').val(type);
		jq('#report_selection1').val(report_selection);
      
         get_report_list(all_region,all_subregion,type,report_selection); 
      }

    });
	
   function get_report_list(all_region,all_subregion,type,report_selection)
	 {
	  jq.ajax({
      url: "{{ URL('stock_by_region_data_list/') }}"+"/" +all_region+"/"+all_subregion+'/'+type+'/'+report_selection,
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
 
});  

</script>
	 