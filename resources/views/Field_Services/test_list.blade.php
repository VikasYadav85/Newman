		
@include('theme_layout/header')
@include('theme_layout/nav')


<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
    
      @if(Session::has('successMessage')) 
          <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
      @endif 
       
    
  </div>     <!--app-page-title-->
  
			   
		<div class="main-card mb-3 card">
		
	     <div class="card-body">
        <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
		
		  
          </div>      <!--card-body-->
		  
         </div> 
        </div>    <!--app-main__inner-->
		 
		 @foreach($get_datas as $data)
			<div class="modal mt-5 fade"  id="view" role="dialog" abindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
			
				<div class="modal-dialog mt-5 " role="document">
					
				<div class="modal-content " > 
					<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">QR Code</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					 
					<div class="modal-body">
					  <div class="card-body d-flex justify-content-center">
						
								<?php
								
								 	$code = "Serial Number : $data->serial_number \nAsset Code : $data->asset_code \nModel Number : $data->model_number "; 
								?>
								 
								{!! QrCode::size(300)->generate($code) !!}
									 
						</div>
					 </div> <!--modal-body-->
					  
					<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				</div> <!--modal-content-->
				
				</div> <!--modal-dialog mt-5-->
				
			</div> <!--modal fade mt-5-->
	  	@endforeach
		 
      @include('theme_layout/footer')	
     </div>    <!--app-main__outer-->
	 <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>

<script>

var grid = new Fancy.Grid({
  //config
  
 
  renderTo: document.querySelector('#container'),
  paging: true,
  title: ' Test List<a href="{{route("test")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i> Add  Test</a>',
  renderTo: 'container',
   
  height: 500,
  trackOver: true,
   
tbar: [{
      type: 'search',
      width: 350,
      emptyText: 'Search',
      paramsMenu: false,
      paramsText: 'Parameters'
    }],
cellTrackOver: true, 

  paging: {
    pageSize: 20,
    pageSizeData: [5,10,20,50]
  },
    
  data: {
        remoteSort: true,
        remoteFilter: true,
        remotePage: true,
          proxy: { 
            url: "{{ URL('test_list_ajax') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
          index: 'asset_code',
          width: 120,
          locked: true,
          title: 'Asset Code',
           
         },
		 { 
          index: 'serial_number',
          width: 190,
          locked: true,
          title: 'Serial Number',
           
         },
        {
          index: 'model_number',
          title: 'Model Number',
          width: 130
           
        }, 
        {
          index: 'supplier_name',
          width: 200,
		  
          title: 'Supplier'
        }, 
       {
          index: 'manufacturer',
          width:  200,
          title: 'Manufacturer',
          
        },{
          index: 'status',
          width:  80,
          title: 'Status',
		   render: function(o){
            if(o.value == 'Dishpatched'){
                o.style = {
                  color: '#9feb34'
                };
              }
              else if(o.value == 'CheckIn'){
                o.style = {
                  color: '#9feb34'
                };
              }
              else if(o.value == 'CheckOut'){
                o.style = {
                  color: '#34eb43'
                };
              }
              else if(o.value == 'Reserved'){
                o.style = {
                  color: '#eb3453'
                };
              }
              else if(o.value == 'Available'){
                o.style = {
                  color: '#34eb83'
                };
              }
              
              o.value = o.value;

              return o;
            }
          
        },
        {
            type: 'string',
			width: 100,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="asset_master/' + o.id + '"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a> <a class="dropdown-item" data-toggle="modal" href="asset_master_view/' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" data-toggle="modal" data-toggle="modal" data-target="#view "><i class="fas fa-qrcode qrcode" aria-hidden="true"> QR</i> </a>  </ul>  </div>'

            ].join('');
              
            return o;
            },
            flex: 1
      }
     
    ]
});
  
 </script> 
	  
<script>
var jq = $.noConflict();

jq(document).ready(function(){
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
