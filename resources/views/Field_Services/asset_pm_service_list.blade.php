@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
    
      @if(Session::has('successMessage')) 
          <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
      @endif 
       
    
  </div>     <!--app-page-title--> 
  <div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	 <div class="pm_show" style="display:none">
     <a href="{{route('add_asset_pm_service')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-plus fa-w-20"></i>Add Asset PM Service</a>  
	 </div>      <!--d-inline-block dropdown-->
	 
	 <div class="daily_show" style="display:none">
     <a href="{{route('add_daily_inspection')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-plus fa-w-20"></i>Add Daily Inspection</a>  
	 </div>      <!--d-inline-block dropdown-->
	 
	 
	 
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
			   
		<div class="main-card mb-3 card"> 
	     <div class="card-body">
        <div style="height:calc(100% - 20px);padding: 10px;">
        <div class="form-row"> 
        <div class="col-md-3">
                <div class="position-relative form-group">
                <div class="main-card mb-4 card">
                  <div class="card-header"><i class="header-icon lnr-license icon-gradient bg-plum-plate"> </i><span id="">Category<span></div>
                  <div class="list-group">
                     @foreach($ast_category as $key=> $category_data)
                       
                        <a href="javascript:;" at="{{$category_data->category_name}}" id="{{$category_data->id}}" class="list-group-item list-group-item-action category @if($key==0) @php echo 'active' @endphp @endif"  onclick="return fun_change_item_plan({{$category_data->id}});"> {{$category_data->category_code}} - {{$category_data->category_name}} </a>
                      
                     @endforeach
                  </div>
                  </div>
                </div>
                
            </div>

            <div class="col-md-9">
                <div class="position-relative form-group">
                <div class="mb-3 card">
                    <div class="card-header-tab card-header">
                      <div class="card-header-title">
                          <i class="header-icon lnr-bicycle icon-gradient bg-love-kiss"> </i>
                          <span id="cat_name">Category<span>
                      </div>
                      <ul class="nav">
                          <li class="nav-item"><a data-toggle="tab" id="pm_but" href="#tab-eg5-0" class="active nav-link">PM Services</a></li>	
                          <li class="nav-item"><a data-toggle="tab" id="daily_but" href="#tab-eg5-1" class="nav-link">Dailly Inspections</a></li>
                         
                      </ul>
                   </div>
                     <div class="card-body">
                        <div class="tab-content">
                         <div class="tab-pane active" id="tab-eg5-0" role="tabpanel">
                          <table style="width: 100%;" id="" class="table table-hover table-striped table-bordered">
							           	<thead>
                          <tr>
                            <th style="width: 30%;" class="text-justify text-left">Pm Service</th>
			                <th class="text-justify text-left">Frequency</th>
                            <th class="text-justify text-left">Check Type</th>
     				        <th class="text-justify text-left">Inspection Type</th>
     				        <th class="text-justify text-left">Enabled</th>
							<th class="text-justify text-left"> Action </th>

						  </tr>
                        </thead>
                             <tbody id="pm_data">
                            </tbody>
                               
                           </table>
                                    
                        </div>
                       <div class="tab-pane" id="tab-eg5-1" role="tabpanel">

                       <table style="width: 100%;" id="" class="table table-hover table-striped table-bordered">
							           	<thead>
                          <tr>
                            <th class="text-justify text-left">Category</th>
			                <th class="text-justify text-left">PM Service</th>
                            <th class="text-justify text-left">Check Type</th>
     				        <th class="text-justify text-left">Status</th> 
     				      </tr>
                        </thead>
                             <tbody id="dailly_inspections_data"> 
                            </tbody>
                               
                           </table>
                                    
                      </div>
                    </div>
                </div>
                                        
                </div>
              </div>
          </div>
         </div>
        </div>
          </div>      <!--card-body-->
         </div>    <!--main-card mb-3 card-->
        </div>    <!--app-main__inner-->
      @include('theme_layout/footer')	
     </div>    <!--app-main__outer-->

 <script>

function fun_change_item_plan(cat_id){
     
         get_pm_service(cat_id);
         get_dailly_inspection(cat_id);
	  
    }

    function get_pm_service(cat_id){
       
	   jq.ajax({
					url: "{{ URL('asset_pm_list/') }}"+"/" +cat_id,
					type:"GET",
         success:function(respons)
					{
						jq('#pm_data').html(respons);
					}
			   });
		}

    function get_dailly_inspection(cat_id){
      jq.ajax({
            url: "{{ URL('get_dailly_inspection/') }}"+"/" +cat_id,
            type:"GET",
         success:function(respons)
            {
              jq('#dailly_inspections_data').html(respons);
            }
          });
      }
 
var jq = $.noConflict();
jq(document).ready(function(){
	$(".pm_show").show();
 
  $("#pm_but").click(function(){
    $(".pm_show").show();
    $(".daily_show").hide();
  }); 
  $("#daily_but").click(function(){
    $(".pm_show").hide();
    $(".daily_show").show();
  });
  
	
	
	
	
	
    
     get_pm_service($(".category").first().attr('id'));
     get_dailly_inspection($(".category").first().attr('id'));
     $("#cat_name").text($(".category").first().attr('at'));
  
  $(".category").click(function(){

      $(".category").each(function() {
      $( this ).removeClass('active');
   });

   
    $(this).addClass('active');
    $("#cat_name").text($(this).attr('at'));
    
});

@if(Session::has('successMessage'))
var toster=jq('#toster_id').val();
if(toster!=''){
	Swal.fire({ 
	  icon: 'success',
	  title: ''+toster,
	  showConfirmButton: false,
	  timer: 2000
				})
				} 
	{{ Session::forget('successMessage') }}
	
@endif
});

</script>