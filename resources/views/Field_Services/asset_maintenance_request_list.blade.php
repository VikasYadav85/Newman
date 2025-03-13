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
         </div>      <!--main-card mb-3 card-->
        </div>    <!--app-main__inner-->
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
  title: 'List Maintenance Request <a href="{{route("asset_maintenance_request")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i> Add Maintenance Request</a> ',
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
            url: "{{ URL('asset_maintenance_request_list_ajax') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
          index: 'maintainance_request',
          width: 230,
          locked: true,
          title: 'Maintainance Request No',
           
        },{ 
          index: 'customer_code',
          width: 280,
          locked: true,
          title: ' Customer',  
           
        },{ 
          index: 'technician_name',
          width: 150,
          locked: true,
          title: 'Technician Name',
           
        },
		
		{ 
          index: 'asset_code',
          width: 130,
          locked: true,
          title: 'Asset Code',
           
        },
		{ 
          index: 'serial_no',
          width: 130,
          locked: true,
          title: 'Serial No',
           
        },
      {
          index: 'call_duration',
          title: 'Call Duration',
          width: 120
           
        }, 
         
        {
            type: 'string',
			width:70,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
            o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="asset_maintenance_request_view/' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a></ul>  </div>'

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
