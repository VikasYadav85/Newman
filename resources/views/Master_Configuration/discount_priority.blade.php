@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">       
    @if(Session::has('successMessage')) 
          <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
      @endif 
       
        <div>  
		  Discount Priority 
        </div>       
    </div> <!-- end page title heading -->
                            
        <div class="page-title-actions">
         <div class="d-inline-block dropdown">             

         </div>        
        </div> <!-- end page title actions -->  
    </div>  <!-- end page title wrapper -->
  </div>   <!-- end app page title  -->         
</br>

    <div class="tab-content">
     <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
      <div class="main-card mb-3 card">
       <div class="card-body">
        <form id="" class="" onsubmit="return checkForm(this);"
        action="{{ route('discount_priority_store') }}" method="post">
         {{ csrf_field() }}              



          <table class="table">
            <thead>
              <tr>
                <th scope="col">Discount Based On</th>
                <th scope="col">From Date</th>
                <th scope="col">To Date</th>
                <th scope="col">Description</th>
                <th scope="col">Set Priority</th>
              </tr>
            </thead>
            <tbody>
            @if(count($category) > 0 || count($brand) > 0 || count($material) > 0 )
            @foreach($category as $key => $cat)

              <tr>
                <td>Category</td>
                <td>{{date('d-m-Y',strtotime($cat->from_date))}}</td>
                <td>{{date('d-m-Y',strtotime($cat->to_date))}}</td>
                <td>{{$cat->discount_name}}</td>
                <td>
                <input autocomplete="off"  name="category_priority_{{$key}}" id="category_priority_{{$key}}" placeholder="" type="text" value="{{($cat->priority == '' ? '' : $cat->priority)}}" class="form-control" onkeypress="return event.charCode >= 48 && event.charCode <= 57" >
                <input autocomplete="off"  name="category_{{$key}}" id="category_{{$key}}" placeholder="" type="hidden" value="{{$cat->id}}" class="form-control" >
                </td>
              </tr>

            @endforeach
            @foreach($brand as $key1 => $bran)

              <tr>
                <td>Brand</td>
                <td>{{date('d-m-Y',strtotime($bran->from_date))}}</td>
                <td>{{date('d-m-Y',strtotime($bran->to_date))}}</td>
                <td>{{$bran->discount_name}}</td>
                <td>
                <input autocomplete="off"  name="brand_priority_{{$key1}}" id="brand_priority_{{$key1}}" placeholder="" type="text" value="{{($bran->priority == '' ? '' : $bran->priority)}}" class="form-control" onkeypress="return event.charCode >= 48 && event.charCode <= 57" >
                <input autocomplete="off"  name="brand_{{$key1}}" id="brand_{{$key1}}" placeholder="" type="hidden" value="{{$bran->id}}" class="form-control" >
                
              </td>
              </tr>

            @endforeach

            @foreach($material as $key2 => $mat)

              <tr>
                <td>Material</td>
                <td>{{date('d-m-Y',strtotime($mat->from_date))}}</td>
                <td>{{date('d-m-Y',strtotime($mat->to_date))}}</td>
                <td>{{$mat->discount_name}}</td>
                <td>
                <input autocomplete="off"  name="material_priority_{{$key2}}" id="material_priority_{{$key2}}" placeholder="" type="text" value="{{($mat->priority == '' ? '' : $mat->priority)}}" class="form-control" onkeypress="return event.charCode >= 48 && event.charCode <= 57" >
                <input autocomplete="off"  name="material_{{$key2}}" id="material_{{$key2}}" placeholder="" type="hidden" value="{{$mat->id}}" class="form-control" >
                
              </td>
              </tr>



            @endforeach

            </tbody>
          </table>
                             
                
        <div class="full-width-box text-center">
        <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
        </div>

            @else

            <tr>
                <td colspan="5" class="text-danger">No Data Found.</td>
            </tr>

            </tbody>
          </table>


            @endif



              </form>
            </div> <!--card-body-->
         </div> <!--main-card mb-3 card-->
      </div> <!--tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpan-->
    </div> <!--tab-content-->
 </div> <!--app-main__inner-->
 
 @include('theme_layout/footer')
                 
 <script>
   var jq = $.noConflict();
   function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
   jq(document).ready(function(){   
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#discount_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
   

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
})
 </script>
   
                

