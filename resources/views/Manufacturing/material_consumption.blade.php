
@include('theme_layout/header')
@include('theme_layout/nav')

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div> Material Consumption </div>
	</div>      <!--page-title-heading-->
                                  
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
     <div class="loadering" style="display: none;"></div>
	  
        <div class="form-row mb-3">    
        <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
        
        <label for="select_warehouse" class="font-weight-bold"> From Date</label>
        <input type="date" class="form-control fromdates" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
        
        </div>        <!--col-md-6  date position-relative form-group-->
        
        <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
        
          <label for="select_warehouse" class="font-weight-bold "> To Date</label>
        <input type="date" class="form-control todates" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
        
        </div>       <!--col-md-6  date position-relative form-group-->

        <div class="col-md-4">
          <div class="position-relative form-group ">
            <label class="font-weight-bold">Material Type</label>
            <select class="mb-2 form-control" name="material_type" id="material_type">  
          <option value=""></option>
          <!-- <option value="{{ implode(',', $material_type->pluck('id')->toArray()) }}">Select All</option> -->
                @foreach($material_type as $material_type_data) 
            <option value="{{$material_type_data->id}}">{{$material_type_data->material_code}} - {{$material_type_data->type}}</option>
            @endforeach
            </select>
          </div>       
        </div> 
        
        <div class="col-md-4">
          <div class="position-relative form-group ">
            <label class="font-weight-bold">Material</label>
            <select class="mb-2 form-control" name="material" id="material">  
            </select>
          </div>       
        </div> 

        <div class="col-md-4">
          <div class="position-relative form-group ">
            <label class="font-weight-bold">Production</label>
            <select class="mb-2 form-control" name="production" id="production">  
           <option value="{{ implode(',', $production->pluck('id')->toArray()) }}">Select All</option> 
                @foreach($production as $production_data) 
            <option value="{{$production_data->id}}">{{$production_data->production_order}}</option>
            @endforeach
            </select>
          </div>       
        </div> 

   </div><!--form-row-->

       <div class="form-row">
	      <div class="col-md-12 text-center">
		     <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">Filter</button> 
		     <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		    </div>  
		   </div>  
	    </div>
  		 
  <br> 

        <div class="row">
         
         <div class="col-md-12 text-right">
            <form action="{{ route('get_material_consumption_export') }}" method="post">
            {{ csrf_field() }}
            <input autocomplete="off" name="material_name1" id="material_name1" value="" type="hidden">
            <input autocomplete="off" name="material_type1" id="material_type1" value="" type="hidden">
            <input autocomplete="off" name="from_date1" id="from_date1" value="" type="hidden">
            <input autocomplete="off" name="to_date1" id="to_date1" value="" type="hidden">
            <input autocomplete="off" name="production1" id="production1" value="" type="hidden">
            <button id="export" style="display:none; float:right; margin-bottom: 10px;" class="mt-3 btn btn-success btn-lg" >Export XLS</button>
            </form>
         </div>
        </div>

       <div class="container" id="report_data">
         
       </div>

        <div class="modalpopup"> </div>
 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')

 <script>

    var jq = $.noConflict();
	 
            jq(document).ready(function(){
          $('#material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#production').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          
          $('#material_type').on('change',function(){
               var material_type=$('#material_type').val();
                get_material_data(material_type);
           });

           function get_material_data(material_type)
            {
              jq.ajax({
                url:"{{URL('get_material_data_based_type')}}"+"/"+material_type,
                type:"GET",
                success:function(response)
                 {
                  
                      jq('#material').html(response);
                      $('#material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                      $('#material')[0].sumo.reload();  
                 }
              });
            }

            $("#submit").on('click',function(){
                var from_date=$('#fromdate').val();
                var to_date=$('#todate').val();
                var material_type=$('#material_type').val();
                var material=$('#material').val();
                var production=$('#production').val();
                
                var from_date1=$('#from_date1').val(from_date);
                var to_date1=$('#to_date1').val(to_date);
                var material_name1=$('#material_name1').val(material);
                var material_type1=$('#material_type1').val(material_type);
                var production1=$('#production1').val(production);

                $('.loadering').show();
                if(material)
                {
                    get_material_consumption(from_date,to_date,material_type,material,production);

                }
                else
                {
                  Swal.fire({
        
                    icon: 'warning',
                    title: 'Select Material First',
                    showConfirmButton: true,
                    timer: 4000
                  });
                  $('.loadering').hide();

                }
          });
          function get_material_consumption(from_date,to_date,material_type,material,production)
           {
             jq.ajax({
                url:'{{URL('get_material_consumption')}}'+'/'+from_date+'/'+to_date+'/'+material_type+'/'+material+'/'+production,
                type:'GET',
                dataType: 'html',
                success:function(response)
                 {
                     $('.loadering').hide();
                     var data = jQuery.parseJSON(response);
				             $('#report_data').html(data.html);
                     if ($('#report_data table tbody tr').length > 0)
                      {
                          jq('#export').show();
                      }
                     else
                      {
                          jq('#export').hide();
                      }
                 },
                error: function(xhr, status, error)
                 {
                    console.error(error);
                 }
                });
           }
  
});
</script>
 
<!-- CSS -->
<style>
    .btn-confirm-class {
        background-color: blue;
        color: white;
    }

    .btn-cancel-class {
        background-color: red;
        color: white;
    }
    .loadering
      {
            position: absolute;
            top:0px;
            right:0px;
            width:100%;
            height:100%;
            background-color:#978e8e8c;
            background-size:115px;
            background-repeat:no-repeat;
            background-position:center;
            z-index:10000000;
            background-image: url(http://174.138.3.35/sfa_demo/public/images/logos/load.png.gif);
      }
</style>