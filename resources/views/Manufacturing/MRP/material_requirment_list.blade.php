@include('theme_layout/header')
@include('theme_layout/nav')

<style>
      #pdf_export {
        display: none;
        margin: 8px 0 -70px  0; /* Adjust as needed for your layout */

    }
    
    @media (min-width: 768px) {
        #pdf_export {
            margin-right: 15px; /* Adjust the margin-right for larger screens */
        }
    }
    
    @media (min-width: 992px) {
        #pdf_export {
            margin-right: 30px; /* Adjust the margin-right for even larger screens */
        }
    }
    
    /* Add more media queries as needed for different screen sizes */
    
      .sdsdsa
      {
        margin-left:70% !important;  
        position: relative;
      }
      .sdsdsas
      {
        margin-left:83% !important;

      }
    .text-center {

     text-align: center;
     }
    .modal-body{ 
     /* max-width: 900px; */
     /* overflow-x: auto !important; */
     }
	 
	 .scroll_dive{
     /* max-width: 900px; */
     /* overflow-x: auto !important; */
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
    <div class="app-page-title">
      <div class="page-title-wrapper">
        <div class="page-title-heading">
        <br><br> 
        <div>Material Requirment List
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
    </div>       <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>  
  <!--app-page-title-->   
  <div class="main-card mb-3 card">
   <div class="card-body">	
    <div class="form-row">
     <div class="col-md-4">
       <div class="position-relative form-group"><label for="material_type" class="font-weight-bold mb-2">Material </label> 
       <select class="mb-2 form-control" name="material" id="material" > 
       <option value=""></option> 
       @foreach($material as $materials)
			<option  value="{{$materials->id}}" >{{ ucfirst($materials->material_code) }} - {{ ucfirst($materials->material_name) }}</option>	
			@endforeach
	    </select> 
	   </div>
     </div> 

     <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="brand_id" class="">From Date</label> 
    <input autocomplete="off"  type="date" id="from_date" name="from_date" class="form-control " value="" >
	</div> 

  <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="material_group" class="">To Date</label> 
    <input autocomplete="off"  type="date" id="to_date" name="to_date" class="form-control " value="" >  
	</div> 
 
	<div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="material_id" class=""> Material Type</label> 
    <input autocomplete="off"  type="text" id="material_type_name" name="material_type_name" class="form-control " value="" readonly style="color:#808080"> 	 
    <input autocomplete="off"  type="hidden" id="material_type" name="material_type" class="form-control " value="" > 	 
		</select>
    </div>
	
	  <div class="col-md-4">
      <div class="position-relative form-group"><label for="report_selection" class="font-weight-bold mb-2">Material Group</label> 
      <input autocomplete="off"  type="text" id="material_group_name" name="material_group_name" class="form-control " value="" readonly style="color:#808080">  
    <input autocomplete="off"  type="hidden" id="material_group" name="material_group" class="form-control " value="" >  
	     </select> 
	    </div>
     </div>
	
	
	
  </div>

    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Search</button>
      </div>	
    </div>	 
  <br><br> 

   

      <form id="" class="" action="{{ route('material_requirment_pdf') }}" method="post">
          {{ csrf_field() }}
          <input autocomplete="off" name="material12" id="material12" value="s" type="hidden">
       <input autocomplete="off" name="from_date12" id="from_date12" value="s" type="hidden">
       <input autocomplete="off" name="to_date12" id="to_date12" value="s" type="hidden">
       <input autocomplete="off" name="material_type12" id="material_type12" value="s" type="hidden">
       <input autocomplete="off" name="material_group12" id="material_group12" value="s" type="hidden">
       <button  id="pdf_export" style="display:none; " class=" sdsdsa mt-3 btn btn-primary btn-lg" >Export PDF</button>
       
    </form>
        
         
    <form id="" action="{{route('material_requiriment_export')}} " class=""  method="post">
    {{ csrf_field() }}
    
       <input autocomplete="off" name="material1" id="material1" value="s" type="hidden">
       <input autocomplete="off" name="from_date1" id="from_date1" value="s" type="hidden">
       <input autocomplete="off" name="to_date1" id="to_date1" value="s" type="hidden">
       <input autocomplete="off" name="material_type1" id="material_type1" value="s" type="hidden">
       <input autocomplete="off" name="material_group1" id="material_group1" value="s" type="hidden">
        <button  id="export" style="display:none; " class="mt-3 btn btn-primary btn-lg sdsdsas sdsdsa" >Export XLS</button>
        
        </form>    

  <div class="container " id="report_data">	
  </div> 
  <br> <br>  
   </div>       <!--card-body-->
  </div>        <!--main-card mb-3 card-->
</div>         <!--app-main__inner-->
			   
		@include('theme_layout/footer')	
			
	
<script>
     var jq = $.noConflict();
     jq(document).ready(function(){ 
		$('#material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#brand_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_group_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#report_selection').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
	$("#material").change(function(){
		var material = jq('#material').val(); 
    get_material_group(material);
		get_material_type(material);   
    //alert(material);
	});
	 
	function get_material_group(material)
    {
      jq.ajax({
        url: "{{ URL('get_material_groups/') }}"+"/" +material,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          var json = JSON.parse(respons);
          jq('#material_group_name').val(json.category_code +" - "+ json.category_name);
			      jq('#material_group').val(json.id);
         
        }
      }
    });
    } 
   

    function get_material_type(material)
    {
      jq.ajax({
        url: "{{ URL('get_material_types/') }}"+"/" +material,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        { 
          var json = JSON.parse(respons);
          jq('#material_type_name').val(json.type_code +" - "+ json.type);
			      jq('#material_type').val(json.id);
         
        }
      }
    });
    } 

 
	jq("#submit").click(function(){ 
	  var material = jq('#material').val();
	  var from_date = jq('#from_date').val();
	  var to_date = jq('#to_date').val();
	  var material_type = jq('#material_type').val();
	  var material_group = jq('#material_group').val();

    if(material !='')
        {  
        var material = jq('#material').val();
        var all_material = material; 
        
        }
        else
        {
          var all_material = material;
        }  
      
        if(material =='' ||  material ==null)
	       {
          all_material ='s';
	       }

       if(from_date !='')
        {  
        var from_date = jq('#from_date').val();
        var all_from_date = from_date; 
        
        }
        else
        {
          var all_from_date = from_date;
        }  
      
        if(from_date =='' ||  from_date ==null)
	       {
          all_from_date ='s';
	       }

         if(to_date !='')
        {  
        var to_date = jq('#to_date').val();
        var all_to_date = to_date; 
        
        }
        else
        {
          var all_to_date = to_date;
        }  
      
        if(to_date =='' ||  to_date ==null)
	       {
          all_to_date ='s';
	       }

     if(all_material == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Material!',
         })
      }
      else if(all_from_date == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select From Date!',
         })
      }
      else if(all_to_date == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select To Date!',
         })
      }
          
        
	  jq('#material1').val(material);
    jq('#from_date1').val(from_date);
    jq('#to_date1').val(to_date);
	  jq('#material_type1').val(material_type);
	  jq('#material_group1').val(material_group);

    jq('#material12').val(material);
    jq('#from_date12').val(from_date);
    jq('#to_date12').val(to_date);
	  jq('#material_type12').val(material_type);
	  jq('#material_group12').val(material_group);
    
    get_material_requirment_list(material,from_date,to_date,material_type,material_group);  
        
  }); 

       
 
    function get_material_requirment_list(material,from_date,to_date,material_type,material_group)
	      {
	  jq.ajax({
      url: "{{ URL('get_material_requirment_lists/') }}"+"/" +material+"/"+from_date+'/'+to_date+'/'+material_type+'/'+material_group,
      type:"GET",
      success:function(respons) 
          {
			 if(respons){ 
				 var data = jQuery.parseJSON(respons); 
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();	
        if(no_data){
				   jq('#export').hide(); 
           jq('#pdf_export').hide();  
         }
  				 else{
          jq('#export').show();	 
          jq('#pdf_export').show();  
           }  								
			  }  
			
	      }
		});
	   } 

     function get_material_requirment_pdf(material,from_date,to_date,material_type,material_group)
	      {
	  jq.ajax({
      url: "{{ URL('get_material_requirment_pdfs/') }}"+"/" +material+"/"+from_date+'/'+to_date+'/'+material_type+'/'+material_group,    
      type:"GET",
      success:function(respons)
          {
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#pdf_export').hide();
				 else
          jq('#pdf_export').show();	
			  }  
	      } 
		});
	}
      });


	
</script>
   


    			