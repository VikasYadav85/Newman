@php
$current_page = $_SERVER['REQUEST_URI'];
$host = $_SERVER['HTTP_HOST'];
$current_url = Route::current()->getName();
@endphp  
                                  
<?php

   $current_page1 = explode('/', str_replace('?', '/',$current_page));
  /*  dd($current_page1); */
   $user = Session::get('user_id');
   
    if($user==1) 
	{
		$menu_sql = DB::select("SELECT * FROM `tbl_menu` ORDER BY `order_menu` ASC");
	}
	else
	{

		$company_menu=Company_wise_menu();
		$menu_sub_sql1 = DB::select("SELECT s.id as sub_menu_id,s.menu_id,parent_sub_menu_level,sub_menu_name,parent_sub_menu,visible_menu  FROM tbl_sub_menu as s  WHERE s.sub_menu_url='".$current_page1[3]."'");
        
        $user_role = DB::select("SELECT user_role FROM tbl_user where id ='".$user."'");
        $menu_sql = DB::select("SELECT m.* FROM tbl_menu as m LEFT JOIN tbl_user_permission u ON u.parent_menu_id = m.id WHERE m.id IN(".$company_menu->menu_id.") AND u.user_role ='".$user_role[0]->user_role."' AND( u.allow_view = 1 OR  u.allow_create = 1 OR u.allow_edit = 1) GROUP BY m.id ORDER BY m.order_menu ASC");
	     
	}


	//getting current url menu id	
	$menu_sub_sql1 = DB::select("SELECT s.id as sub_menu_id,s.menu_id,parent_sub_menu_level,sub_menu_name,parent_sub_menu,visible_menu  FROM tbl_sub_menu as s  WHERE s.sub_menu_url='".$current_page1[3]."'");	

?>

<div class="app-main">
 <div class="app-sidebar sidebar-text-light">
  <div class="app-header__logo">
   <div class="logo-src"></div>
	<div class="header__pane ml-auto">
	
	<div>
	 <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
		<span class="hamburger-box">
		<span class="hamburger-inner"></span>
		</span>
	 </button>
	</div>

	</div>     <!--header__pane ml-auto-->
   </div>     <!--app-header__logo-->

   <div class="app-header__mobile-menu">
	<div>
	 <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
		<span class="hamburger-box">
		<span class="hamburger-inner"></span>
		</span>
	 </button>
	</div>
  </div>    <!--app-header__mobile-menu-->
   <div class="app-header__menu">
   <span>
	 <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
		<span class="btn-icon-wrapper">
	 <i class="fa fa-ellipsis-v fa-w-6"></i>
		</span>
	 </button>
	</span>

   </div>    <!--app-header__menu-->
   
   <div class="scrollbar-sidebar">
	<div class="app-sidebar__inner">
	 <ul class="vertical-nav-menu">
	 <li class="app-sidebar__heading">Menu </li>
		@foreach($menu_sql as $key=> $menu_details)
	 <li class ="
		@if(!empty($menu_sub_sql1))
		@if($menu_sub_sql1[0]->menu_id!='')
		@if($menu_sub_sql1[0]->menu_id==$menu_sql[$key]->id)
		 @php
		  echo 'mm-active'; 
		 @endphp 
		@endif
		@endif
		@endif
		" >
	 <a href="#">
	 <i class="metismenu-icon  {{$menu_sql[$key]->menu_icon}}"></i>
		{{$menu_sql[$key]->menu_name }}
	 <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
	 </a>
	 <ul class ="
		@if(!empty($menu_sub_sql1))
		@if($menu_sub_sql1[0]->menu_id!='')
		@if($menu_sub_sql1[0]->menu_id==$menu_sql[$key]->id)
		 @php
		  echo 'mm-show'; 
		 @endphp 
		@endif
		@endif

		@endif "
		>
		   <?php 
		      if($user==1) 
	          {
				
				    $company_menu=Company_wise_menu();
					{{-- if(in_array("22", explode(",",$company_menu->menu_id)))
					{
						$menu_sub_sql = DB::select("SELECT s.* FROM tbl_sub_menu as s  WHERE s.visible_menu = 1 AND s.id !=9  AND s.menu_id = '".$menu_sql[$key]->id."' ORDER BY `sub_menu_order` ASC ");
					}
					else
					{ --}}
						$menu_sub_sql = DB::select("SELECT s.* FROM tbl_sub_menu as s  WHERE s.visible_menu = 1  AND s.menu_id = '".$menu_sql[$key]->id."' ORDER BY `sub_menu_order` ASC ");
					{{-- } --}}
		      }

	         else
	         {

				$company_menu=Company_wise_menu();
				$user_role = DB::select("SELECT user_role FROM tbl_user where id ='".$user."'");
				
              {{-- if(in_array("22", explode(",",$company_menu->menu_id)))
					{
						$menu_sub_sql = DB::select("SELECT s.* FROM tbl_sub_menu as s JOIN tbl_user_permission u ON u.sub_menu_id = s.id WHERE s.visible_menu = 1  AND s.menu_id = '".$menu_sql[$key]->id."' AND s.id !=9 AND u.user_role = '".$user_role[0]->user_role."' AND( u.allow_view = 1 OR  u.allow_create = 1 OR u.allow_edit = 1) GROUP BY s.id  ORDER BY `sub_menu_order` ASC");
					}
					else
					{ --}}
						$menu_sub_sql = DB::select("SELECT s.* FROM tbl_sub_menu as s JOIN tbl_user_permission u ON u.sub_menu_id = s.id WHERE s.visible_menu = 1  AND s.menu_id = '".$menu_sql[$key]->id."' AND u.user_role = '".$user_role[0]->user_role."' AND( u.allow_view = 1 OR  u.allow_create = 1 OR u.allow_edit = 1) GROUP BY s.id  ORDER BY `sub_menu_order` ASC");

					{{-- } --}}
           
		     }
		   ?>

			 
			 
				
				 <!--if sub menu label is exist-->
					
					@foreach($menu_sub_sql as $key1=> $menu_sub_sqll)
					@if($menu_sub_sqll->sub_menu_level==1)
					<li> 
					 <a href="#">
					 <i class="metismenu-icon">
					 </i>{{$menu_sub_sqll->sub_menu_name}}
					 <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
					 </a>
					    <ul class ="
							@if(!empty($menu_sub_sql1))
							@if($menu_sub_sql1[0]->menu_id!='')
					        @if($menu_sub_sql1[0]->parent_sub_menu_level==$menu_sub_sqll->id)
							 @php
							  echo 'mm-show'; 
							 @endphp 
							@endif
							@endif
                            @endif "
							>
							@foreach($menu_sub_sql as  $sub_menu_details) 
							@if($menu_sub_sqll->id==$sub_menu_details->parent_sub_menu_level)
						    <li> 
							  <a  href="{{ $sub_menu_details->sub_menu_url=='javascript:' ? $sub_menu_details->sub_menu_url : 'http://'.$host.'/'.$current_page1[1].'/'.$current_page1[2].'/'.   $sub_menu_details->sub_menu_url }}" class="{{$menu_sub_sql1[0]->visible_menu==1? ($sub_menu_details->id==$menu_sub_sql1[0]->sub_menu_id? 'mm-active':'') :($sub_menu_details->id==$menu_sub_sql1[0]->parent_sub_menu? 'mm-active':'')}}">
							  <i class="metismenu-icon">
							 </i>{{$sub_menu_details->sub_menu_name}}
							 </a>
							 </li>
							@endif  <!--Maintaining sub menu name under sub menu label-->
							@endforeach
						 </ul>
					 </li>
					 
					<!--Here Maintaining sub menu name Without sub menu label-->
					@else
						@if($menu_sub_sqll->parent_sub_menu_level==0)
					   <li> 
						 <a href="{{ $menu_sub_sqll->sub_menu_url=='javascript:' ? $menu_sub_sqll->sub_menu_url :  'http://'.$host.'/'.$current_page1[1].'/'.$current_page1[2].'/'.$menu_sub_sqll->sub_menu_url}}" class="{{$menu_sub_sql1[0]->visible_menu==1? ($menu_sub_sqll->id==$menu_sub_sql1[0]->sub_menu_id? 'mm-active':'') :($menu_sub_sqll->id==$menu_sub_sql1[0]->parent_sub_menu? 'mm-active':'')}}">
						 <i class="metismenu-icon">
						 </i>{{$menu_sub_sqll->sub_menu_name}}
						 </a>
					   </li>
					   @endif
					@endif  <!--Here Maintaining sub menu name Without sub menu label-->
					@endforeach
           </ul>
	 </li>
		@endforeach
	 </li>
	 </ul>
	 </ul> 
	</div>     <!--app-sidebar__inner-->
  </div>     <!--scrollbar-sidebar-->
 </div>     <!--app-sidebar sidebar-shadow bg-night-sky sidebar-text-light-->

