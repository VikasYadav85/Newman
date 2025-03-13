@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
   <div class="page-title-heading">
	 <!--page-title-icon-->
	 <br>
	 <br>
         <div> Import List
          @if(Session::has('successMessage')) 
			<input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		  @endif 
     
      </div>
    </div><!--page-title-heading-->
	
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	   
	 </div>        <!--d-inline-block dropdown-->
	</div>         <!--page-title-actions-->
   </div>          <!--page-title-wrapper-->
  </div>           <!--app-page-title-->

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	 <h5 class="card-title"></h5>
	 <form action="{{ route('import') }}" onsubmit="return checkForm(this);" method="post" enctype="multipart/form-data"> 
				{{ csrf_field() }}
				<div class="form-group row">
	  <div class="col-md-4">
	  
		<div class="position-relative form-group">
		 <label for="select_menu" class="font-weight-bold mb-2">Menu</label> 
	     <select class="mb-2 form-control menudata" name="tbl_menu_data" id="tbl_menu_data" required>
              <option value=""></option>
			 @foreach($menu_data as $menu)
            <option value="{{$menu->id}}">{{ $menu->menu_name}}</option>
             @endforeach
          </select> 
      </div>
    </div>
          
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 
		   <label  class="font-weight-bold mb-2" >Submenu
		   </label>
		 
		   <select class="mb-2 form-control submenudata" name="tbl_submenu_data" id="tbl_submenu_data" required>
            </select> 
          
		</div>       <!--position-relative form-group-->
	   </div>       <!--form-group row"-->
	    
			<div class="col-md-4">
				<div class="position-relative form-group"><label class="font-weight-bold ml-2" for="upload_file" class="">Upload File</label> 
				<input  maxlength="250"  name="upload_file" id="upload_file" placeholder="" type="file" class="form-control" autocomplete="off">
				</div> 
		   </div>
     	</div>
	
	   <div class="text-center">
	    <Button value="import" class=" mb-2 mr-2 btn-hover-shine btn btn-primary btn-lg font-weight-bold import" name="btnsubmit" id="import_button">Import</Button>  
      </div>
     </form>
    </div>       <!--card-body-->
   </div>       <!--main-card mb-3 card-->
  </div>        <!--tab-pane tabs-animation fade show active-->
 </div>       <!--tab-content-->
</div>       <!--app-main__inner-->

@include('theme_layout/footer')
<script >
 var jq = $.noConflict();
 function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}

   jq(document).ready(function(){
	$('#tbl_menu_data').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	
         $("#tbl_menu_data").change(function(){
		 var menu_id =  jq('#tbl_menu_data').val();
	     get_sub_menu(menu_id);
        });
		
		/* $("#tbl_submenu_data").change(function(){
		 var submenu_name_impo =  jq('#tbl_submenu_data').val();
	     alert(submenu_name_impo);
 
        }); */ 
		
	function get_sub_menu(menu_id)
     {
		 jq.ajax({
		      url: "{{ URL('submenu_name_impo') }}" +"/" + menu_id,
              type:"GET",
          success:function(respons)
          {if(respons) 
			{
				jq('#tbl_submenu_data').html(respons);  
                $('#tbl_submenu_data').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#tbl_submenu_data')[0].sumo.reload();			  
			}
         
          }
       });
     } 
		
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
