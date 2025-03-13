@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
  <div class="app-main__inner">
    <div class="app-page-title">
      <div class="page-title-wrapper">
        <div class="page-title-heading">
        <br><br> 
        <div>Warehouse Stock Report 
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
       <div class="position-relative form-group"><label for="material_type" class="font-weight-bold mb-2">Material Type</label> 
       <select class="mb-2 form-control" name="material_type" id="material_type" >
	    
       <option value=""></option> 
		  <option value="0" data-value="{{$typeId}}">Select All</option>
			@foreach($type as $type_name)
			<option  value="{{$type_name->id}}" >{{ ucfirst($type_name->type_code) }} - {{ ucfirst($type_name->type) }}</option>	
			@endforeach
	    </select> 
	   </div>
     </div>
 

    <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="brand_id" class="">Brand</label> 
      <select class="mb-2 form-control" name="brand_id" id="brand_id" >
      <option value=""></option> 
      </select>   
	</div> 

  <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="material_group" class="">Material Group</label> 
      <select class="mb-2 form-control" name="material_group" id="material_group_id" >
      <option value=""></option> 
      </select>   
	</div> 


	  
	<div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="material_id" class=""> Material</label>  
		<select class="mb-2 form-control" name="material_id" id="material_id" > 
		</select>
    </div>
	
	<div class="col-md-4">
       <div class="position-relative form-group"><label for="report_selection" class="font-weight-bold mb-2">Report Selection</label> 
       <select class="mb-2 form-control" name="report_selection" id="report_selection" >
	    <option value="1">Piece</option>
	    <option value="2">Carton</option>
      
	    </select> 
	   </div>
     </div>
	  <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="warehouse" class="">Warehouse</label> 
      <select class="mb-2 form-control" name="warehouse" id="warehouse" >
      <option  > </option>
      @foreach ($warehouse as $warehouses)
      <option value="{{$warehouses->id}}">{{$warehouses->warehouse_code}} - {{$warehouses->warehouse_name}}</option>           
      @endforeach
      </select>   
	   </div> 
	
	
  </div>

    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	 
  <br><br> 

  <form id="" action="{{route('warehouse_stock_report_export_url')}} " class=""  method="post">
    {{ csrf_field() }}
      <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
      <input autocomplete="off" name="material_type1" id="material_type1" value="s" type="hidden">
       <input autocomplete="off" name="brand_id1" id="brand_id1" value="s" type="hidden">
       <input autocomplete="off" name="material_id1" id="material_id1" value="s" type="hidden">
       <input autocomplete="off" name="report_selection1" id="report_selection1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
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
		$('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#brand_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_group_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#report_selection').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
	

   $("#warehouse").change(function(){  
      var warehouse = jq('#warehouse').val(); 
        
     }); 

     $("#material_type").change(function(){
		var type = jq('#material_type').val();
		if(type==0){
			var element= $(this).find('option:selected');
			var types=element.attr("data-value");
			all_type=types;
		}else{
			var type= jq('#material_type').val();
			all_type=type;
		}
		get_brand(all_type);
    get_material_group(all_type);

	});
	 
	function get_brand(all_type)
    {
      jq.ajax({
        url: "{{ URL('get_warehouse_stock_brand/') }}"+"/" +all_type,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#brand_id').html(respons);
          $('#brand_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#brand_id')[0].sumo.reload();  
        }
      }
    });
    } 


    function get_material_group(all_type)
    {
      jq.ajax({
        url: "{{ URL('get_warehouse_stock_material_group/') }}"+"/" +all_type,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#material_group_id').html(respons);
          $('#material_group_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#material_group_id')[0].sumo.reload();  

          setTimeout(async () => {
       
      
          var brand_id = jq('#brand_id').val(); 

          if(brand_id == 0)
          {
          var element = jq('#brand_id').find('option:selected'); 
          var brand = element.attr("data-value"); 
          all_brand= brand; 
              
          } 
          else{
              var brand_id = jq('#brand_id').val(); 
              all_brand= brand_id;
          } 

          // for material group

          var material_group_id = jq('#material_group_id').val(); 
          
          if(material_group_id == 0)
          {
          var element = jq('#material_group_id').find('option:selected'); 
          var group = element.attr("data-value"); 
          all_group= group; 
          } 
          else{
              var material_group_id = jq('#material_group_id').val(); 
              all_group= material_group_id;
          } 

          
          get_material(all_brand,all_group); 
 
        }, 100);


        }
      }
    });
    } 


	 
    var all_material = 0; 
    //Getting Material on changing Brand
    $("#material_group_id").change(function(){  

      var brand_id = jq('#brand_id').val(); 
      if(brand_id == 0)
      {
      var element = jq('#brand_id').find('option:selected'); 
      var brand = element.attr("data-value"); 
      all_brand= brand; 
          
      } 
      else{
          var brand_id = jq('#brand_id').val(); 
          all_brand= brand_id;
      } 

      // for material group

      var material_group_id = jq('#material_group_id').val(); 
      if(material_group_id == 0)
      {
      var element = $(this).find('option:selected'); 
      var group = element.attr("data-value"); 
      all_group= group; 
          
      } 
      else{
          var material_group_id = jq('#material_group_id').val(); 
          all_group= material_group_id;
      } 

      
	    get_material(all_brand,all_group); 

     }); 


     function get_material(all_brand, all_group)
    {
      jq.ajax({
        url: "{{ URL('get_warehoue_material_stock/') }}"+"/" +all_brand+"/" +all_group,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#material_id').html(respons);
          $('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#material_id')[0].sumo.reload();  
        }
      }
    });
    } 
	 
    $("#material_id").change(function(){ 
	 var material = jq('#material_id').val();
    	 
   if(material == 0)
        {

        var element = $(this).find('option:selected'); 
        var data = element.attr("data-value"); 
        all_material = data;  
        } 
        else{ 
        all_material = material; 
        }  
     }); 
	jq("#submit").click(function(){ 
	  var warehouses = jq('#warehouse').val();
	  var report_selection = jq('#report_selection').val();
	  var types = jq('#material_type').val();
	  var brand = jq('#brand_id').val();
	  var material = jq('#material_id').val();
      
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
	  if(brand == 0)
      {
      var element = jq('#brand_id').find('option:selected'); 
      var brand = element.attr("data-value"); 
      var all_brand= brand; 
       
      }
      else
      {
        var all_brand = brand;
      } 
      if(material == 0)
        {  
        var element = jq('#material_id').find('option:selected'); 
        var material = element.attr("data-value"); 
        var all_material = material; 
        
        }
        else
        {
          var all_material = material;
        } 

    if(type=='' ||  type==null)
	       {
		    type = 's';
	       } 
         if(brand =='' ||  brand ==null)
	       {
		    all_brand ='s';
	       }

         if(material =='' ||  material ==null)
	       {
          all_material ='s';
	       }
  if(report_selection =='' ||  report_selection ==null)
	       {
          report_selection ='s';
	       }
         
  if(warehouses =='')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Warehouse!',
         })
      }
	  else if(type == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Material Type!',
         })
      } 
      
	 
	 else if(all_brand == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Brand!',
         })
      }
	 else if(all_material == 's')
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
	  jq('#warehouse1').val(warehouses);
	  jq('#material_type1').val(type);
    jq('#brand_id1').val(all_brand);
    jq('#material_id1').val(all_material);
	  jq('#report_selection1').val(report_selection);
      
         get_report_list(type,brand,material,report_selection,warehouses); 
       // get_report(year, month,all_brand, all_material, brandAll, materialAll) 
      } 
     }); 

      
 
 
    function get_report_list(type,brand,material,report_selection,warehouses)
	{
	  jq.ajax({
      url: "{{ URL('warehouse_stock_report_list/') }}"+"/" +type+"/"+brand+'/'+material+'/'+report_selection+'/'+warehouses,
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
   


    			