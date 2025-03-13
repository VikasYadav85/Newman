@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
  <div class="app-main__inner">
    <div class="app-page-title">
      <div class="page-title-wrapper">
        <div class="page-title-heading">

        <style>
 .canvasjs-chart-canvas{
  width: 1159px !important;
  height: 360px !important;

}

.carousel-control-next-icon,
.carousel-control-prev-icon {
  filter: invert(1);
}

a.carousel-control-next,
a.carousel-control-prev{
	padding-left:50px;
	Height:50px; 
  width: 50px;  
}
</style>
           
        <div>Material Performance Report 
        @php 
		    $year='';
		    $month='';
		    $performance_chart='';
        $i = 0;
        
			
		    @endphp
        @if(request()->route('material_id'))

          @php           
            $performance_chart = Session::get('get_data_chart');
          @endphp

        @else
        @php
        $final_chart = '';
        @endphp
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
       <div class="position-relative form-group"><label for="select_warehouse" class="font-weight-bold mb-2">Year</label> 
       <select class="mb-2 form-control" name="year" id="year" >
       @foreach($get_data as $key=> $get_datass)
		    <option {{request()->route('year')== date('Y', strtotime($get_datass->start_date)) ? 'selected' : ''}} value="{{date('Y', strtotime($get_datass->start_date))}}" > {{ date("Y", strtotime($get_datass->start_date))}} </option> 
		   @endforeach
	    </select> 
	   </div>
     </div>
											
    <div class="col-md-4">
      <div class="position-relative form-group">
      <label for="select_warehouse" class="font-weight-bold mb-2">Month</label> 
		  <select class="mb-2 form-control" name="month" id="month" >
		  <option  {{request()->route('month')== 'all' ? 'selected' : ''}} value="all">ALL</option>
			    <option {{request()->route('month')== '01' ? 'selected' : ''}} value ="01">January</option>
				<option {{request()->route('month')== '02' ? 'selected' : ''}} value ="02">February</option>
				<option {{request()->route('month')== '03' ? 'selected' : ''}} value="03">March</option>
				<option {{request()->route('month')== '04' ? 'selected' : ''}} value="04">April</option>
				<option {{request()->route('month')== '05' ? 'selected' : ''}} value="05">May</option>
				<option {{request()->route('month')== '06' ? 'selected' : ''}} value="06">June</option>
				<option {{request()->route('month')== '07' ? 'selected' : ''}} value="07">July</option>
				<option {{request()->route('month')== '08' ? 'selected' : ''}} value="08">August</option>
				<option {{request()->route('month')== '09' ? 'selected' : ''}} value="09">September</option>
				<option {{request()->route('month')== '10' ? 'selected' : ''}} value="10">October</option>
				<option {{request()->route('month')== '11' ? 'selected' : ''}} value="11">November</option>
				<option {{request()->route('month')== '12' ? 'selected' : ''}} value="12">December</option>
	    </select>  
	    </div>
    </div>


    <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="brand" class="">Brand</label>
		 
		  
      @if(request()->route('brand'))
      <select class="mb-2 form-control" name="brand" id="brand_id" >

        @if(request()->route('brandAll') == 'yes')

        <option {{request()->route('brandAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$brandId}}">Select All</option>
        @foreach($brand as $brand_name)
        <option value="{{$brand_name->id}}" >{{ ucfirst($brand_name->brand_code) }} - {{ ucfirst($brand_name->brand_name) }}</option>	
        @endforeach
        </select> 

        @else

        <option  value="0" data-value="{{$brandId}}">Select All</option>
        @foreach($brand as $brand_name)
        <option {{request()->route('brand')== $brand_name->id ? 'selected' : ''}} value="{{$brand_name->id}}" >{{ ucfirst($brand_name->brand_code) }} - {{ ucfirst($brand_name->brand_name) }}</option>	
        @endforeach
        </select> 



        @endif


      
      @else
      <select class="mb-2 form-control" name="brand" id="brand_id" >

		  <option value="0" data-value="{{$brandId}}">Select All</option>
			@foreach($brand as $brand_name)
			<option  value="{{$brand_name->id}}" >{{ ucfirst($brand_name->brand_code) }} - {{ ucfirst($brand_name->brand_name) }}</option>	
			@endforeach
      </select> 

      @endif
		
	  </div>

											
	<div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="material" class=""> Material</label> 
    

    @if(request()->route('material_id'))
		<select class="mb-2 form-control" name="material" id="material_id" > 


      @if(request()->route('materialAll') == 'yes')

      <option {{request()->route('materialAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$materialId}}">Select All</option>
			@foreach($material as $mat)
			<option value="{{$mat->id}}" >{{ ucfirst($mat->material_code) }} - {{ ucfirst($mat->material_name) }}</option>	
			@endforeach

      @else

      <option  value="0" data-value="{{$materialId}}">Select All</option>
			@foreach($material as $mat)
			<option {{request()->route('material_id')== $mat->id ? 'selected' : ''}} value="{{$mat->id}}" >{{ ucfirst($mat->material_code) }} - {{ ucfirst($mat->material_name) }}</option>	
			@endforeach



      @endif


		</select>

    @else
    
		<select class="mb-2 form-control" name="material" id="material_id" > 
   
		</select>
    @endif
	</div>
    
  
  </div>

    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	 
  <br><br> 

  <form id="" action="{{ route('company_material_performance_export') }}" class=""  method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="year1" id="year1" value="s" type="hidden">
      <input autocomplete="off" name="month1" id="month1" value="s" type="hidden">
       <input autocomplete="off" name="brand1" id="brand1" value="s" type="hidden">
       <input autocomplete="off" name="material1" id="material1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>


  <div class="container " id="report_data">	
  </div>
  <br> <br> 

  @if(request()->route('material_id'))

  <div id="carouselExampleControls" class="carousel slide" data-interval="false"> 
  @php $j=0; @endphp
  <div class="carousel-inner">

    @foreach($final_chart as $key => $dop)
    @if($j==0)
    <div class="carousel-item active" > 
    <div id="chart_graph{{$key}}" style="height: 390px !important; width: 100% !important;"  alt="{{$key}}"> 
    </div> 
    </div>
    @else
    <div class="carousel-item"> 
    <div id="chart_graph{{$key}}" style="height: 390px !important; width: 100% !important;"  alt="{{$key}}"> 
    </div>
 
    </div>
  <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>

    @endif
   @php $j++; @endphp
     
    @endforeach

  </div>


  
  </div>

  @endif



   <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
	 <div class="modal-dialog mt-5 "  role="document">
      <div class="modal-content " style="width: 149%;" >
       <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Performance Chart</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true">&times;</span>
         </button>
       </div>

    <div class="modal-body" id=""  style="height:930px;"> 
     <div class="container" id="region_body_id" style="height:442px; !important">
	   <div class="form-row">
		 <div class="col-xl-6">
			 <div class="main-card mb-3 card" style="width:681px;">
				 <div class="card-body" style="height: px;">
				   <!-- <h5 class="card-title">Total Customer Category</h5>-->
					<div id="salesman_performance_wise" style="height: 390px; width: 100%;">
					</div>
				 </div>
			</div> 
	    </div>
	   <br>
</div>

	<div class="form-row">
	   <div class="col-xl-6">
	      <div class="main-card mb-3 card" style="width:681px;">
			<div class="card-body" style="height: px;">
			<div id="salesman_performance_wise_pie_chart" style="height: 390px; width: 100%;"></div>
			</div>
		  </div> 
	    </div>
	    </div>
	   </div>	 							 
      </div>
     </div>
     </div>
    </div >
   </div>       <!--card-body-->
  </div>        <!--main-card mb-3 card-->
</div>         <!--app-main__inner-->
			   
		@include('theme_layout/footer')	
			
	
<script>
     var jq = $.noConflict();
     jq(document).ready(function(){
	    $('#year').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#month').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#brand_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

    var all_material = 0; 


    setTimeout(async () => {
    var brand_id = jq('#brand_id').val();
    if(brand_id == 0)
    {
    var element = jq('#brand_id').find('option:selected'); 
    var brand = element.attr("data-value"); 
    all_brand= brand; 
    } 
    else
    {
      var brand_id = jq('#brand_id').val(); 
      all_brand= brand_id;
    } 
    get_material(all_brand); 
    });



    //Getting Material on changing Brand
    $("#brand_id").change(function(){ 

      var brand_id = jq('#brand_id').val();
          
      if(brand_id == 0)
      {
      var element = $(this).find('option:selected'); 
      var brand = element.attr("data-value"); 
      all_brand= brand; 
          
      } 
      else{
          var brand_id = jq('#brand_id').val(); 
          all_brand= brand_id;
      } 
	    get_material(all_brand); 

     });


     function get_material(all_brand)
    {
      jq.ajax({
        url: "{{ URL('get_material_performance_material_list/') }}"+"/" +all_brand,       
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
		var year = jq('#year').val();
	    var month = jq('#month').val();
	    var brand = jq('#brand_id').val();
	    var material = jq('#material_id').val();
      var value = jq('#material_id').val();
      var materialAll = 'no';
      var brandAll = 'no';
 
      if(brand == 0)
      {
      var element = jq('#brand_id').find('option:selected'); 
      var brand = element.attr("data-value"); 
      var all_brand= brand; 
      brandAll = 'yes';
          
      }
      else
      {
        var all_brand = brand;
      } 
      if(material == 0)
        {

        var element = jq('#material_id').find('option:selected'); 
        var data = element.attr("data-value"); 
        var all_material = data; 
        materialAll = 'yes'; 
        }
        else
        {
          var all_material = material;
        }  
      if(year=='' ||  year==null)
	       {
		    year = 's';
	       }

         if(month =='' ||  month ==null)
	       {
		    month ='s';
	       }

         if(brand =='' ||  brand ==null)
	       {
		    all_brand ='s';
	       }

         if(material =='' ||  material ==null)
	       {
          all_material ='s';
	       }
 
     if(all_brand == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Material Selection Is Brand!!',
         })
      }
     else  if(all_material == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Material Selection Is Mandatory!!',
         })
      }
	 
	else   if(month == 's')
      { 
		 Swal.fire({

          icon: 'error',
          title: 'Material Selection Is Month!!',
         })
      }
	 else  if(year == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Material Selection Is Year!!',
         })
      } 
      else{ 
        // get_report_list(year,month,all_material);
        get_report(year, month,all_brand, all_material, brandAll, materialAll) 
      } 
     }); 

      @if(request()->route('year')) 
        var year = {{request()->route('year')}};
        var month = "{{request()->route('month')}}";
        var brand = "{{request()->route('brand')}}";
        var all_material = "{{request()->route('material_id')}}";
        jq('#year1').val(year);
        jq('#month1').val(month);
        jq('#brand1').val(brand);
        jq('#material1').val(all_material);
      get_report_list(year,month,brand,all_material);
 
      @endif
 
    function get_report(year,month,brand,material_id, brandAll, materialAll)
    { 
      location.replace("{{ URL('get_material_performance/') }}"+"/"+year+'/'+month+'/'+brand+'/'+material_id+'/'+brandAll+'/'+materialAll);  
	  } 
    function get_report_list(year,month,brand,material)
	{
	  jq.ajax({
      url: "{{ URL('get_material_performance_list/') }}"+"/" +year+"/"+month+'/'+brand+'/'+material,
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
   
<?php if($final_chart!='')
  {   
?>	
   salesman_performance_wise_pie_chart 
   
<script type="text/javascript" src="{{ url('../public/js/canvasjs.min.js')}}"></script> 
         
<?php
foreach($final_chart as $key => $data)
{
?>   

<script>



var chart = new CanvasJS.Chart("chart_graph<?php echo $key ?>", {
  height: 390,
  width: 1150,

	title:{
		text: ""
	},
	subtitles: [{
		//text: "Material Performance"
	}],
	data:[{
    color:"steelblue",
		type: "column",
		showInLegend: "true",
		legendText: "{legendText}",
		indexLabelFontSize: 16,
		indexLabel: "",
		yValueFormatString: "#,##0",
		dataPoints: <?php echo json_encode($data, JSON_NUMERIC_CHECK); ?> 
	}]
});
chart.render();
</script>

<?php
}
  }
?>





    			