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
         <div> Account Chart
          @if(Session::has('successMessage')) 
			<input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		  @endif 
      <?php
          $i = 1;
      ?>
      </div>
    </div><!--page-title-heading-->
	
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
        </div><!--dropdown-menu-right-->
        </div><!--d-inline-block dropdown-->
       </div> <!--page-title-actions-->
      </div><!--page-title-wrapper-->
    </div> <!--app-page-title-->

    <div class="main-card mb-3 card">
     <div class="card-body">
         <!-- Use a pseudo HTML list -->
          <div class="container">
	
	
  <div id="treeview_container" class="hummingbird-treeview well h-scroll-large">
          <!-- <div id="treeview_container" class="hummingbird-treeview"> -->
    <ul id="treeview" class="hummingbird-base">


	@foreach($account_group as $key=> $account_group)
 
      <li><i class="fa fa-plus"></i> <label>{{$account_group->group_name}}</label>
	     <?php 
          $group_type = DB::select('SELECT * FROM tbl_account_type   WHERE group_id='.$account_group->id.' AND status="active" ');
		    ?>

		     <ul>
         
          @foreach($group_type as $key=> $group_type1)
         
              <li style="color: black;"><i class="fa fa-plus"></i><label>{{$group_type1->type}}</label>

                      <?php 
                        $sub_group = DB::select('SELECT * FROM tbl_account_sub_group   WHERE type='.$group_type1->id.' AND status="active" ');
                      ?>

                      <ul>

                        @foreach($sub_group as $key=> $sub_group1)
                          <li style="color: black;"><i class="fa fa-plus"></i><label>{{$sub_group1->sub_account_group}}</label>

                          <?php 
                          $gl_master = DB::select('SELECT * FROM tbl_gl_master   WHERE account_sub_group='.$sub_group1->id.' AND status="active" ');
                          ?>

                          <ul>


                          <li>
                          @if(count($gl_master)>0)
                          <table class="table">
                            <thead>
                            
                              <tr>
                                <th scope="col">#</th>
                                <th scope="col">GL Code</th>
                                <th scope="col" style="text-align: left;">GL Name</th>
                                <th scope="col">Status</th>
                              </tr>
                            

                            </thead>
                            <tbody>
                            
                            @foreach($gl_master as $key => $gl_data)
                              <tr>
                                <th scope="row">{{$i++}}</th>
                                <td>{{$gl_data->gl_code}}</td>
                                <td style="text-align: left;">{{ucfirst($gl_data->gl_name)}}</td>
                                <td>{{ucfirst($gl_data->status)}}</td>
                              </tr>

                            @endforeach

                          <?php $i = 1; ?>

                            </tbody>
                          </table>

                          @endif
                          </li>                      


                          </ul>

                          </li>
                        @endforeach
                      </ul>




              </li>
		    	@endforeach
			  </ul>
	    </li>
	@endforeach
     
      </ul>
    </div>
  
</div>

     </div><!--card-body-->
    </div><!--main-card mb-3 card-->
   </div><!--app-main__inner-->
  @include('theme_layout/footer')	
 </div><!--app-main__outer-->
<script>
var jq = $.noConflict();
jq(document).ready(function(){

jq("#treeview").hummingbird();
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