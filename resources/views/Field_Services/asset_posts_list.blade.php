
@include('theme_layout/header')
@include('theme_layout/nav')

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			 
			Asset Post
	 </div>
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
     <form id="closeForm_save" >
		    {{ csrf_field() }}
        <div class="form-row mb-3">    

          <div class="col-md-4">
            <div class="position-relative form-group">
             <label for="asset_c" class="ml-2 font-weight-bold"> Month</label>
              <select class="form-control" name="month" id="month_id" required>
                 <option value=""></option>
                 @for($month = 1; $month <= 12; $month++)
                  <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
                 @endfor
              </select>

            </div>
          </div> 
   
         <div class="col-md-4">
          <div class="position-relative form-group">
             <label for="asset_c" class="ml-2 font-weight-bold">Asset Class</label>
               <select class="form-control" name="asset_name" id="asset_name" required>
                 <option value=""></option>
                 <option value="{{$asset->pluck('id')->implode(',')}}">Select All</option>
                  @foreach($asset as $asset_data)
                   <option value="{{$asset_data->id}}">{{$asset_data->asset_class_code}}</option>
                  @endforeach
               </select> 
           </div>
         </div> 
 
         <div class="col-md-4">
          <div class="position-relative form-group">
             <label for="asset_c" class="ml-2 font-weight-bold">Asset</label>
               <select class="form-control" name="asset_master" id="asset_master" required>
                 
               </select> 
           </div>
         </div> 

        </div><!--form-row-->
       
        <div class="container mt-4" id="report_data" >
        </div>
        </form>  

	   <div class="full-width-box text-center">
			 <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg" style="width: 15%;"onclick="showConfirmation()">Asset Process </button> 
			<a href="{{route('asset_posts_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	    
    
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 <script>
     var jq = $.noConflict();
	  jq(document).ready(function(){
       $('#asset_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       $('#asset_master').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       $('#month_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       
       $('#asset_name').on('change',function(){
           var asset =$('#asset_name').val();
           var month_id =$('#month_id').val();
           get_asset_master_posts_data(asset);

       });
 
       $('#asset_master').on('change',function(){
           var asset =$('#asset_name').val();
           var asset_master =$('#asset_master').val();
           var month_id =$('#month_id').val();
           get_asset_posts_data(asset,asset_master,month_id);
       });

       function get_asset_master_posts_data(asset)
        {
            jq.ajax({
             url:"{{URL('/get_asset_master_posts_data')}}"+'/'+asset,
             type:"GET",
             success: function(response)
              {
                  jq('#asset_master').html(response);
                  $('#asset_master').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                  $('#asset_master')[0].sumo.reload(); 
              },
             error: function(xhr, status, error)
              {
                     console.error(error);
              }
            });
        }

       function get_asset_posts_data(asset,asset_master,month_id)
        {
            jq.ajax({
             url:"{{URL('/get_asset_posts_data')}}"+'/'+asset+'/'+asset_master+'/'+month_id,
             type:"GET",
             success: function(response) {
                        
                 $('#report_data').html(response.html);
                 if ($('#report_data tbody tr').length == 0)
                  {
                      Swal.fire({
                        icon: 'error',
                        title: 'Please Check Your Asset Already Post Or Not Processed',
                        showCancelButton: false,
                        confirmButtonText: 'Ok'
                        }); 
                     $('#submit').prop('disabled', true);  
                  }
                 else
                  {
                     $('#submit').prop('disabled', false); 
                  }
               },
               error: function(xhr, status, error) {
                     console.error(error);
               }
            });
        }
 
     });
 </script>
 <script>
    function showConfirmation() {
        
            $('.loadering').show();
            $('#submit').prop('disabled', true);	
            const deprecation_start_date=[];
            const purchase_cost=[];
            const salvage=[];
            const net_book_value=[];
            const depreciaton_apply=[];
            const depreciaton_method=[];
            const depreciaton_value=[];
            const asset_class_id=[];
            const asset_master_id=[];
            const month_id=[];
            const preveous_net_book_value=[];  

            $.each($(".deprecation_start_date"), function() {

               deprecation_start_date.push($(this).val()); 
            });

            $.each($(".purchase_cost"), function() {

               purchase_cost.push($(this).val()); 
            });

            $.each($(".salvage"), function() {

               salvage.push($(this).val()); 
            });

            $.each($(".net_book_value"), function() {

               net_book_value.push($(this).val()); 
            });

            $.each($(".depreciaton_apply"), function() {

               depreciaton_apply.push($(this).val()); 
            });

            $.each($(".depreciaton_method"), function() {

               depreciaton_method.push($(this).val()); 
            });

            $.each($(".depreciaton_value"), function() {

               depreciaton_value.push($(this).val()); 
            });
            $.each($(".asset_class_id"), function() {

               asset_class_id.push($(this).val()); 
            });
            $.each($(".asset_master_id"), function() {

               asset_master_id.push($(this).val()); 
            });
            $.each($(".month_id"), function() {

            month_id.push($(this).val()); 
            });
            $.each($(".preveous_net_book_value"), function() {

               preveous_net_book_value.push($(this).val()); 
            });
            let formData = new FormData();

				formData.append("deprecation_start_date", deprecation_start_date); 
				formData.append("purchase_cost", purchase_cost); 
				formData.append("salvage", salvage); 
				formData.append("net_book_value", net_book_value);  
				formData.append("depreciaton_apply", depreciaton_apply);  
				formData.append("depreciaton_method", depreciaton_method);  
				formData.append("depreciaton_value", depreciaton_value);  
				formData.append("asset_class_id", asset_class_id);  
				formData.append("asset_master_id", asset_master_id);  
				formData.append("month_id", month_id);  
				formData.append("preveous_net_book_value", preveous_net_book_value);  
            
				$.ajaxSetup({
				headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
				});
 
            $.ajax({
                url: "{{URL('asset_posts_store/') }}",
                type: 'POST',
                data: formData,
                processData: false,
		   	 	 contentType: false,
			      success:function(responce) {
                      $('.loadering').hide();
                  
                    if(responce.status==true)
                     {

                          Swal.fire({
                            
                            icon: 'success',
                            title: ''+responce.message,
                            showConfirmButton: false,
                            timer: 1000
                            });
                            setTimeout(function(){
                                location.replace("{{ URL('asset_posts_list/') }}");
                          }, 1000); 
                                
                     }
                    else
                     {
                        Swal.fire({
                        icon: 'error',
                        title: ''+responce.message,
                        showCancelButton: false,
                        confirmButtonText: 'Ok'
                        }); 
                                
                     }
                 }
			      }); 
          }
  </script>

<!-- CSS -->
<style>
.btn-confirm-class
 {
        background-color: blue;
        color: white;
 }

.btn-cancel-class
 {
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