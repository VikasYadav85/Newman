@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
   <div class="app-page-title custom_list">
     </div> <!--app-page-title--> 

    <div class="main-card mb-3 card">
	     <div class="card-body">	 
		  @if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		 @endif 	
		   
		 <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
	     </div>
	       </div> <!--main-card mb-3 card-->
	      </div> <!--app-main_inner-->
		 
	   @include('theme_layout/footer')	
	      
		<script>

var grid = new Fancy.Grid({
  //config
  
 
  renderTo: document.querySelector('#container'),
  paging: true,
  title: 'Promotion List <a href="{{route("promotion")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i> Add Promotion</a>',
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
            url: "{{ URL('promotion_list_ajax') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
          index: 'material_code',
          width: 130,
          locked: true,
          title: 'Material Code',
           
         },{
          index: 'material_name',
          width: 250,
          title: 'Material Name'
        },
        
        {
          index: 'from_date',
          title: 'From date',
          width: 150
             
        }, 
        {
          index: 'to_date',
          width: 150,
		  title: 'To Date'
        }, 
       
	   
		{
          index: 'amount',
          width:  150,
          title: 'Amount',
          
        },
		{
          index: 'status',
          width:  80,
          title: 'Status',
		   render: function(o){
              if(o.value == 'Inactive'){
                o.style = {
                  color: '#E46B67'
                };
              }
              else{
                o.style = {
                  color: '#65AE6E'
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
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="promotion/' + o.id + '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> <a class="dropdown-item" href="promotion_view/' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View </i> </a></ul>  </div>'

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