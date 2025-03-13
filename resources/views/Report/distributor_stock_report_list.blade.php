@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
  <div class="app-main__inner">
    <div class="app-page-title">
      <div class="page-title-wrapper">
        <div class="page-title-heading">
         <br><br>
        <div>Van Stock Report 
        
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
	  <label  class="font-weight-bold mb-2" for="warehouse" class="">Warehouse</label> 
      <select class="mb-2 form-control" name="warehouse" id="warehouse" >
      <option value="{{$warehouse ->pluck('id')->implode(',')}}">Select All</option> 
      @foreach ($warehouse as $warehouses)
      <option value="{{$warehouses->id}}">{{$warehouses->warehouse_code}} - {{$warehouses->warehouse_name}}</option> 
          
      @endforeach
      </select>   
	</div> 
	
     <div class="col-md-4">
       <div class="position-relative form-group"><label for="material_type" class="font-weight-bold mb-2">Material Type</label> 
       <select class="mb-2 form-control" name="material_type" id="material_type" >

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
     
    <br> 
    
	<div class="col-md-4">
       <div class="position-relative form-group"><label for="report_selection" class="font-weight-bold mb-2">Report Selection</label> 
       <select class="mb-2 form-control" name="report_selection" id="report_selection" >
	    <option value="1">Piece</option>
	    <option value="2">Carton</option>
       </select> 
	   </div>
     </div>
	 
  </div>

    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit1" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	 
  <br><br> 

  <form id="" action="{{route('distributor_stock_export')}} " class=""  method="post">
    {{ csrf_field() }}
     
      <input autocomplete="off" name="distributor1" id="distributor1" value="s" type="hidden">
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
		$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_group_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#brand_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#report_selection').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
    @if(count($get_distributor)<=1)
    var get_distributor = jq('#distributor').val(); 
		if(get_distributor==0){
			var element= $(this).find('option:selected');
			var get_distributors=element.attr("data-value");
			all_get_distributor=get_distributors;
		}else{
			var get_distributor= jq('#distributor').val();
			all_get_distributor=get_distributor;
		}
		get_warehouse(all_get_distributor);
		get_material_type();
		   @endif

		$("#warehouse").change(function(){
		var get_distributor = jq('#warehouse').val(); 
		if(get_distributor==0){
			var element= $(this).find('option:selected');
			var get_distributors=element.attr("data-value");
			all_get_distributor=get_distributors;
        
		get_material_type();
		}else{
			var get_distributor= jq('#warehouse').val();
			all_get_distributor=get_distributor;
		}
		get_warehouse(all_get_distributor);
		get_material_type();
	});
		get_material_type();
	 
	function get_warehouse(all_get_distributor)
    {
      jq.ajax({
        url: "{{ URL('get_warehouse_stock/') }}"+"/" +all_get_distributor,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
         console.log(respons);



        }
      }
    });
    } 

    function get_material_type(all_get_distributor)
    {
      jq.ajax({
        url: "{{ URL('get_stock_material_type/') }}",       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#material_type').html(respons);
          $('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#material_type')[0].sumo.reload();  

          setTimeout(async () => {

            var type = jq('#material_type').val();
            if(type==0){
              var element= jq('#material_type').find('option:selected');
              var types=element.attr("data-value");
              all_type=types;
            }else{
              var type= jq('#material_type').val();
              all_type=type;
            }
            get_warehouse_brand(all_type);
            get_warehouse_material_group(all_type);

          }, 100);


        }
      }
    });
    } 

	 $("#warehouse").change(function(){  
      var warehouse = jq('#warehouse').val(); 
      if(warehouse == 0)
      {
      var element = $(this).find('option:selected'); 
      var warehouse = element.attr("data-value"); 
      all_warehouse= warehouse; 
          
      } 
      else{
          var warehouse = jq('#warehouse').val(); 
          all_warehouse= warehouse;
      } 
	    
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
		get_warehouse_brand(all_type);
		 get_warehouse_material_group(all_type);
	});
	 
	function get_warehouse_brand(all_type)
    {
      jq.ajax({
        url: "{{ URL('get_warehouse_brand/') }}"+"/" +all_type,       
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
	   
	  function get_warehouse_material_group(all_type)
    {
      jq.ajax({
        url: "{{ URL('get_warehouse_material_group/') }}"+"/" +all_type,       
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

            get_warehoue_material(all_brand,all_group); 

          }, 100);


        }
      }
    });
    } 


	 
    var all_brand = 0; 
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

      
	    get_warehoue_material(all_brand,all_group); 

     }); 


     function get_warehoue_material(all_brand, all_group)
    {
      jq.ajax({
        url: "{{ URL('get_warehoue_material/') }}"+"/" +all_brand+"/" +all_group,       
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
	 
	 
	 
     
	jq("#submit1").click(function(){ 
   
	  var report_selection = jq('#report_selection').val();
	  var get_distributors = jq('#distributor').val();
	  var types = jq('#material_type').val();
	  var warehouse = jq('#warehouse').val();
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

	  if(get_distributors == 0)
      {
      var element = jq('#distributor').find('option:selected'); 
      var get_distributors_id = element.attr("data-value"); 
      var get_distributor= get_distributors_id; 
       
      }
      else
      {
        var get_distributor = get_distributors;
      } 
	  
	  if(warehouse == 0)
      {
      var element = jq('#warehouse').find('option:selected'); 
      var warehouse = element.attr("data-value"); 
      var all_warehouse= warehouse; 
       
      }
      else
      {
        var all_warehouse = warehouse;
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
      if(get_distributor=='' ||  get_distributor==null)
	       {
		    get_distributor = 's';
	       } 
         if(warehouse =='' ||  warehouse ==null)
	       {
		    all_warehouse ='s';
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
 
 
	  
	   if(all_warehouse == 's')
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
	jq('#distributor1').val(get_distributor);
	jq('#warehouse1').val(all_warehouse);
	jq('#material_type1').val(type);
    jq('#brand_id1').val(all_brand);
    jq('#material_id1').val(all_material);
	jq('#report_selection1').val(report_selection);
      
         all_stock_report_list(get_distributor,warehouse,type,brand,material,report_selection); 
       
      } 
     }); 

      
 
 
    function all_stock_report_list(get_distributor,warehouse,type,brand,material,report_selection)
	{
	  jq.ajax({
      url: "{{ URL('all_stock_report_list/') }}"+"/" +get_distributor+"/"+warehouse+'/'+type+'/'+brand+'/'+material+'/'+report_selection,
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
   


    			