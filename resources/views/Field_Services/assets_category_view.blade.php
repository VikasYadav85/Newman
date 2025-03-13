@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	 
	 <div>Asset Category View</div>
	 
	</div>  <!--page-title-heading-->
	 <div class="page-title-actions">
	  <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	   <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	  </div>
	 </div>   <!--page-title-actions-->
   </div> <!--page-title-wrapper -->
  </div>  <!--app-page-title -->  
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body">
      <div class="container">

	   <div class="form-group row">

        <div class="col-md-4">
		 <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2" for="asset_category_code" class="">Asset Category Code</label>
			<input  value="{{$get_data[0]->category_code}} "  type="text" class="form-control" readonly  >
			</div>
		   </div>
		 
		<div class="col-md-4">
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="asset_category_name">Asset Category Name</label>
			<input  value="{{ucfirst($get_data[0]->category_name)}}"  type="text" class="form-control" readonly>
			</div>
		   </div>


		<div class="col-md-4">
			<div  class="position-relative form-group">
		  	<label  class="font-weight-bold ml-2" for="asset_class_id" class="">Asset Class</label>
		   	<input readonly class="mb-2 form-control" name="operating_sys" value="{{ucfirst($get_data[0]->asset_class_name)}}" id="operating_sys"> 
		 	</div>
		</div> 
	  
	  <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="status" class="">Status:</label>
		   <input readonly class="mb-2 form-control" name="status" value="{{ucfirst($get_data[0]->status)}}" id="status">
		 </div>        <!--position ralative form group-->
		</div>
	   </div>   <!--end form group row-->
	   
<!--  add row -->				
<!--for distributor-->
    
   
	   </div>     <!--container-->
              <br><br>
     </div>     <!--card body-->
    </div>       <!--main-card mb-3 card"-->                    
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>    <!--app-main__inner-->
@include('theme_layout/footer')
 
<script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script> 				    