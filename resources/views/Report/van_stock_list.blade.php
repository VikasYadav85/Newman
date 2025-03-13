 @include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{
     max-width: 900px;
     overflow-x: auto !important;
     }
	 
	 .scroll_dive{
     max-width: 900px;
     overflow-x: auto !important;
     }
	 
	 .container{
      min-width: 1100px;
     overflow-x: auto !important; 
     }
	 
    </style> 
  
   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>   
      <div class="app-page-title">
       <div class="page-title-wrapper"> 
        <div class="page-title-heading">
         
	<div> Van Stock Report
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
<br>  
  <div class="main-card mb-3 card">
   <div class="card-body">
    <!-- date filte-->
     <div class="form-row">

      <div class="col-md-4">
        <div class="position-relative form-group">
         <label  class="font-weight-bold mb-2" for="region" class=""> Warehouse</label> 
         <select class="mb-2 form-control" name="warehouse_ids" id="warehouse_ids" > 
         <option value="{{$warehouse ->pluck('id')->implode(',')}}">Select All</option>
         @foreach ($warehouse as $warehouses)
             <option value="{{$warehouses->id}}">{{$warehouses->warehouse_code}} - {{$warehouses->warehouse_name}}</option>
         @endforeach
         </select>
  	   </div>
    </div>
  
	 <div class="col-md-4">
   <div class="position-relative form-group">
	  <label  class="font-weight-bold mb-2" for="region" class=""> Van/Route</label> 
		<select class="mb-2 form-control" name="route" id="route" > 
   </select>
	</div></div>
  <div class="col-md-4">
  <div class="position-relative form-group">
	  <label  class="font-weight-bold mb-2" for="customer" class="">Brand </label> 
		<select class="mb-2 form-control" name="brand" id="brand" >

		</select>
    </div></div>
    
	   
 
    <div class="col-md-4">
    <div class="position-relative form-group">
	  <label  class="font-weight-bold mb-2" for="customer" class="">Material Group</label> 
		<select class="mb-2 form-control" name="material_group" id="material_group" >
     </select>
    </div></div>
      
    <div class="col-md-4">
    <div class="position-relative form-group">
	  <label  class="font-weight-bold mb-2" for="customer" class="">Material</label> 
		<select class="mb-2 form-control" name="material" id="material" >   
		</select>
    </div></div>
      
		<div class="col-md-4">
    <div class="position-relative form-group">
	  <label  class="font-weight-bold mb-2" for="route" class="">Report Selection</label>
		 <select class="form-control" name="report_selection" id="report_selection" > 
        <option value="1">Piece</option>
        <option value="2">Carton</option>
       </select> 
    </div>
    </div>
   
    </div>
	 
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('van_stock_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
  <br><br> 
  
   <form id="" class="" action="{{route('get_van_stock_report_excel')}}" method="post"> 
    {{ csrf_field() }}
     <input autocomplete="off" name="warehouse_idss" id="warehouse_idss" value="s" type="hidden">
     <input autocomplete="off" name="route1" id="route1" value="s" type="hidden">
     <input autocomplete="off" name="brand1" id="brand1" value="s" type="hidden">
     <input autocomplete="off" name="material1" id="material1" value="s" type="hidden">
       <input autocomplete="off" name="material_group1" id="material_group1" value="s" type="hidden"> 
      <input autocomplete="off" name="report_selection1" id="report_selection1" value="s" type="hidden">
       
         
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		  
        </form>
		<div class="container" id="report_data">
      </div>
       
    </div>  
   </div> 
 </div> 

   <div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 892px; margin-left: -72px;; margin-bottom:100px;">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Total Sales</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
             </button>
           </div>
          <div  class="modal-body" id="sales_body_id"> 
         </div>
        </div>
     </div>
    </div >
     
			   
	@include('theme_layout/footer')	
    <script>
     var jq = $.noConflict();
       jq(document).ready(function(){
		$('#route').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		$('#brand').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		$('#material').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		 $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#material_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#report_selection').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#warehouse_ids').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        
		var all_distributor=0;
	  var all_route=0;
	  var all_brand=0;
	  var all_material=0;
	  var all_material_group=0;

	  
			    var distributor_value = jq('#warehouse_ids').val(); 
	      if(distributor_value == 0){ 
          var element = $(this).find('option:selected'); 
          var distributor = element.attr("data-value");
          all_distributor= distributor;
        }
        else
        {

          var distributor = jq('#warehouse_ids').val();
          
          all_distributor= distributor; 
        } 
        get_route(all_distributor);
        get_brand();
        get_material_group();
		   
		
		//for sub region	
      $("#warehouse_ids").change(function(){
	 var distributor_value = jq('#warehouse_ids').val(); 
	 if(distributor_value == 0){ 
    //var distributor = jq('#distributor').val();
    var element = $(this).find('option:selected'); 
        var distributor = element.attr("data-value");
      all_distributor= distributor;
        }
        else
        {

          var distributor = jq('#warehouse_ids').val();
          
          all_distributor= distributor; 
        } 
        get_route(all_distributor);
        get_brand();
        get_material_group();
	     
     });

     $("#route").change(function(){
	   var route_value = jq('#route').val(); 
	   if(route_value == 0){ 
        var element = $(this).find('option:selected'); 
        var route = element.attr("data-value");
		    all_route=route;

        }else{

          var route = jq('#route').val();
		       all_route=route;
        }  
       
       }); 
       
       $("#brand").change(function(){
	     var brand_value = jq('#brand').val(); 
	   if(brand_value == 0){ 
      //var brand = jq('#brand').val(); 
          var element = $(this).find('option:selected'); 
          var brand = element.attr("data-value");
		    all_brand=brand;

        }else{

          var brand = jq('#brand').val();
		       all_brand=brand;
        }  
           //get_material(all_brand,0);   
        
       }); 

        $("#material_group").change(function(){
	      var material_group_value = jq('#material_group').val(); 
	      if(material_group_value == 0){ 
    
        var element = $(this).find('option:selected'); 
        var material_group = element.attr("data-value");
		    all_material_group=material_group;

        }else{
        var material_group = jq('#material_group').val();
		    all_material_group=material_group;
        }  
        get_material(all_brand,all_material_group);   
         
       }); 

       $("#material").change(function(){
	   var material_value = jq('#material').val(); 
	   if(material_value == 0){ 
        var element = $(this).find('option:selected'); 
        var material = element.attr("data-value");
		    all_material=material;

        }else{

          var material = jq('#material').val();
		       all_material=material;
        }  
        
       }); 
 
   function get_route(all_distributor)
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_van_stock_route/') }}"+"/" +all_distributor,       
      type:"GET",
      success:function(respons) 
      {
        
			if(respons)
			{
			  jq('#route').html(respons);
			  $('#route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	          $('#route')[0].sumo.reload();  
			 }
	      }
		});
	} 
  
  function get_brand()
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_van_stock_brand') }}",       
      type:"GET",
      success:function(respons) 
      {
        
			if(respons)
			{
			  jq('#brand').html(respons);
			  $('#brand').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	          $('#brand')[0].sumo.reload();  
			 }
	      }
		});
	} 


  function get_material_group()
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_van_stock_material_group') }}",       
      type:"GET",
      success:function(respons) 
      {
        //alert(respons);
			if(respons)
			{

			  jq('#material_group').html(respons);
			  $('#material_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      $('#material_group')[0].sumo.reload();  

        setTimeout(async () => {

          var brand_value = jq('#brand').val(); 
          if(brand_value == 0){ 
          //var brand = jq('#brand').val(); 
          var element = jq('#brand').find('option:selected'); 
          var brand = element.attr("data-value");
          all_brand=brand;

          }else{

            var brand = jq('#brand').val();
            all_brand=brand;
          }  



          var material_group_value = jq('#material_group').val(); 
          if(material_group_value == 0){ 
      
          var element = jq('#material_group').find('option:selected'); 
          var material_group = element.attr("data-value");
          all_material_group=material_group;

          }else{
          var material_group = jq('#material_group').val();
          all_material_group=material_group;
          }  
          get_material(all_brand,all_material_group);   


        }, 100);


			}
	    }
		});
	} 
  

  function get_material(all_brand,all_material_group)
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_van_stock_material/') }}"+"/" +all_brand+"/"+all_material_group,       
      type:"GET",
      success:function(respons) 
      {
        //alert(respons);
			if(respons)
			{
			  jq('#material').html(respons);
			  $('#material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      $('#material')[0].sumo.reload();  
			 }
	      }
		});
	} 

  jq("#submit").click(function(){ 
    var material_group = jq('#material_group').val(); 
    var material = jq('#material').val(); 
    var brand = jq('#brand').val();
    var route = jq('#route').val();
    var report_selection = jq('#report_selection').val();
    var distributor = jq('#warehouse_ids').val();

        

        var report_selection = jq('#report_selection').val(); 
        if(report_selection==0)
	       {
          report_selection='s';
	       }
            
	       if(distributor == 0)
	        {
            var element = jq('#warehouse_ids').find('option:selected'); 
           var distributor = element.attr("data-value");
           all_distributor= distributor ;
          }
          else
          {
           var all_distributor = distributor;
         } 
 
          if(route == 0)
	        {
            var element = jq('#route').find('option:selected'); 
           var route = element.attr("data-value");
           all_route= route ;
          }
          else
          {
           var all_route = route;
          } 

 
         if(brand == 0)
	        {
            var element = jq('#brand').find('option:selected'); 
           var brand = element.attr("data-value");
           all_brand= brand ;
          }
          else
          {
           var all_brand = brand;
          }

          if(material_group == 0)
	        {
            var element = jq('#material_group').find('option:selected'); 
           var material_group = element.attr("data-value");
           all_material_group= material_group ;
          }
          else
          {
           var all_material_group = material_group;
          }

          if(material == 0)
	        {
            var element = jq('#material').find('option:selected'); 
           var material = element.attr("data-value");
           all_material= material ;
          }
          else
          {
           var all_material = material;
          }

          if(all_distributor == null || all_distributor == '')
          {
		       Swal.fire({

          icon: 'error',
          title: 'Please Select Warehouse!',
         })
      }   

         else if(all_route == null || all_route == '')
      {
		 Swal.fire({  

          icon: 'error',
          title: 'Please Select Van/Route!',
         })
      } 
      
	 
	 else if(all_brand == null || all_brand == '')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Brand!',
         })
      }

    //   else if(all_material_group == null || all_material_group == '')
    //   {
		//  Swal.fire({

    //       icon: 'error',
    //       title: 'Please Select Material Group!',
    //      })
    //   }

	 else if(all_material == null || all_material == '')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Material!',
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
         jq('#warehouse_idss').val(distributor);
         jq('#route1').val(route);
         jq('#brand1').val(brand);
         jq('#material1').val(material);
         jq('#material_group1').val(material_group);
        jq('#report_selection1').val(report_selection);
         
         
	           //alert(distributor+'/'+route+'/'+brand+'/'+material+'/'+material_group+'/'+report_selection);
           get_van_stock_report(distributor,route,brand,material,material_group,report_selection);
      }
   });

  function get_van_stock_report(distributor,route,brand,material,material_group,report_selection)
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_van_stock_report/') }}"+"/"+distributor+"/"+route+"/"+brand+"/"+material+"/"+material_group+"/"+report_selection,       
      type:"GET",
      success:function(respons) 
      {
        //alert(respons);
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
    			