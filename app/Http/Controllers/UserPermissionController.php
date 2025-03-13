<?php

namespace App\Http\Controllers;

use App\Models\RouteModel;
use App\Models\SalesAreaModel;
use App\Models\CustomerVisitPlanModel;
use App\Models\UserRoleModel;
use App\Models\SubMenuModel;
use App\Models\UserPermissionModel;
use App\Models\MenuModel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class UserPermissionController extends Controller
 {
    
  public function add(Request $request)
   {	
	 
	$user = Session::get('user_id');
   
	if($user==1) 
	{
     $user_role = UserRoleModel::all()->sortByDesc('id');
	}else{
		$user_role = UserRoleModel::all()->sortByDesc('id')->where('id','!=',1);
	}
	 $company_menu=Company_wise_menu();
	 $user = Session::get('user_id');
   
		if($user==1) 
		{
			$menu = MenuModel::select('tbl_menu.*','tbl_sub_menu.sub_menu_level','tbl_sub_menu.parent_sub_menu_level')
			      ->leftJoin('tbl_sub_menu', 'tbl_menu.id', '=', 'tbl_sub_menu.menu_id')
			      ->where('status', '=','active')
				  ->GroupBy('tbl_sub_menu.menu_id')
				  ->get()->all();
		}
		else
		{
			$company_menu=Company_wise_menu();
            $menu = MenuModel::select('tbl_menu.*','tbl_sub_menu.sub_menu_level','tbl_sub_menu.parent_sub_menu_level')->where('status', '=','active')
				  ->leftJoin('tbl_sub_menu', 'tbl_menu.id', '=', 'tbl_sub_menu.menu_id')
			      ->Wherein('tbl_menu.id',explode(",",$company_menu->menu_id))->GroupBy('tbl_sub_menu.menu_id')->get()->all();
          
		}
			 	
	 return view('User & Role Configuration.user_permission',compact('user_role','menu'));
   }
		
  public function get_submenu($id1,$role)
   {
       
	$user_details=login_role_info();
   
	$user = Session::get('user_id');
   
	if($user==1) 
	{
     
		$get_data = DB::select("SELECT riheader.*,user_p.allow_view,user_p.allow_edit,user_p.allow_create,user_p.user_role
		FROM  tbl_sub_menu as riheader
		LEFT JOIN (SELECT * FROM tbl_user_permission WHERE user_role=".$role." and parent_menu_id =".$id1.") as user_p on riheader.id=user_p.sub_menu_id
		WHERE riheader.menu_id =".$id1." AND riheader.visible_menu='1' AND riheader.parent_sub_menu_level ='0'");

	}else{

		$get_data=DB::select("SELECT s.* FROM tbl_sub_menu as s JOIN tbl_user_permission user_p ON user_p.sub_menu_id = s.id WHERE s.visible_menu = 1  AND s.menu_id = '".$id1."' AND user_p.user_role = '".$user_details->user_role_id."' AND( user_p.allow_view = 1 OR  user_p.allow_create = 1 OR user_p.allow_edit = 1)  GROUP BY s.id  ORDER BY `sub_menu_order` ASC");
		
		foreach($get_data as $data){
		   $sub_menu_id[]=$data->id;
		}
		$get_data = DB::select ("SELECT riheader.*,user_p.allow_view,user_p.allow_edit,user_p.allow_create,user_p.user_role
		FROM  tbl_sub_menu as riheader
		LEFT JOIN (SELECT * FROM tbl_user_permission WHERE user_role=".$role." and parent_menu_id =".$id1.") as user_p on riheader.id=user_p.sub_menu_id
		WHERE riheader.menu_id =".$id1." AND riheader.id IN(".implode(",",$sub_menu_id).") AND riheader.visible_menu='1' AND riheader.parent_sub_menu_level ='0'");

	}


	$submenuDataByLevel = array();
	
	foreach ($get_data as $key1=> $submenu) {
		$sub_menu_level = $submenu->sub_menu_level;
		$submenuDataByLevel[$sub_menu_level][] = $submenu;
		 
	}
	  
	?>
	
	<table style="width: 100%;"  class="table table-hover table-striped table-bordered"> 
		<thead>
			<tr>
				<th class="text-justify text-center">All <input  class="applyAllrow<?php echo $id1; ?>" value="1" type="checkbox" name="" id="applyAllrow" autocomplete="off" onclick="allchecked1(<?php echo $id1; ?>)"></th>
				<th class="text-justify text-center">Sub Menu</th>
				<th class="text-justify text-center">View</th>
				<th class="text-justify text-center">Edit</th>
				<th class="text-justify text-center">Create</th>
			</tr>
		</thead>		   
		<tbody>
		<?php
		foreach ($submenuDataByLevel as $level => $submenuData) {
			foreach ($submenuData as $key2 => $submenu) {
				if ($level == 1) {
					 
					echo '<tr>
							<th colspan="5" style="background-color: lightgrey" class="text-justify text-center">' . $submenu->sub_menu_name . '
							</th>
							<input name="parent_menu1[]"  value="' . $submenu->menu_id . '" type="hidden" id="parent_menu1" autocomplete="off">
							<input name="parent_menu[]"  value="' . $id1 . '" type="hidden" id="parent_menu" autocomplete="off">
						  </tr>';

						  ?>
					         
						  <?php
		
							$submenu_data = DB::select("SELECT riheader.*,user_p.allow_view,user_p.allow_edit,user_p.allow_create,user_p.user_role
							FROM  tbl_sub_menu as riheader
							LEFT JOIN (SELECT * FROM tbl_user_permission WHERE user_role=".$role.") as user_p on riheader.id=user_p.sub_menu_id
							WHERE riheader.menu_id =".$id1." AND riheader.visible_menu='1' AND riheader.parent_sub_menu_level =".$submenu->id." ");
							 
							?>
                              <?php
							   
							   foreach($submenu_data as $key=>  $submenu_name)
								 {
									  ?>
									 <tr>
										<td>
											<input name="parent_menu[]"  value="<?php echo $id1; ?>" type="hidden" id="parent_menu" autocomplete="off" >
											 
											<input name="parentsub_menu_level[]"  value="<?php echo $submenu_name->parent_sub_menu_level; ?>" type="hidden" id="parentsub_menu_level" autocomplete="off" >
								            
											<input <?php  if($submenu_name->allow_view=='1' && $submenu_name->allow_edit=='1' &&$submenu_name->allow_create=='1' && $submenu_name->user_role==$role){echo "checked";} ?> class="Allrow<?php echo $submenu_name->id; ?> rowchecked1<?php echo $id1; ?>" value="1" type="checkbox"  id="allrow<?php echo $key; ?>" autocomplete="off" onclick="checked1(<?php echo $submenu_name->id.','.$key; ?>)">
										      
											<input name="submenu_id1[]" class="Allrow<?php echo $submenu_name->id; ?>" value="<?php echo $submenu_name->id; ?>" type="hidden" id="allrow<?php echo $key; ?>" autocomplete="off">
										</td> 
										<td class="font-weight-bold text-justify text-left"><?php echo $submenu_name->sub_menu_name; ?></td>
										<td>
										   <input <?php  if($submenu_name->allow_view=='1' && $submenu_name->user_role==$role){echo "checked";} ?> class="rowchecked<?php  echo $key.'s'.$submenu_name->id; ?>  rowchecked1<?php echo $id1; ?>" value="1-<?php echo $submenu->id; ?>" type="checkbox" name="view[<?php echo $submenu_name->id; ?>]" id="view<?php echo $key; ?>" autocomplete="off">
										</td>
										    
										<td>
										   <input <?php  if($submenu_name->allow_edit=='1' && $submenu_name->user_role==$role){echo "checked";} ?> class="rowchecked<?php echo $key.'s'.$submenu_name->id; ?>  rowchecked1<?php echo $id1; ?>" value="1-<?php echo $submenu->id; ?>" type="checkbox" name="edit[<?php echo $submenu_name->id; ?>]" id="edit<?php echo $key; ?>" autocomplete="off">
										</td>
										<td>
										
										   <input <?php  if($submenu_name->allow_create=='1' && $submenu_name->user_role==$role){echo "checked";} ?> class="rowchecked<?php  echo $key.'s'.$submenu_name->id; ?> rowchecked1<?php echo $id1; ?>" value="1-<?php echo $submenu->id; ?>" type="checkbox" name="create[<?php echo $submenu_name->id; ?>]" id="create<?php echo $key; ?>" autocomplete="off">
										</td>
										
									 </tr>
										<?php
									   
								 }
				} else {
					 
					echo '<tr>
							<td>
								<input name="parent_menu[]"  value="' . $id1 . '" type="hidden" id="parent_menu" autocomplete="off">
								<input ' . ($submenu->allow_view == '1' && $submenu->allow_edit == '1' && $submenu->allow_create == '1' && $submenu->user_role == $role ? 'checked' : '') . ' class="Allrow' . $submenu->id . ' rowchecked1' . $id1 . '" value="1" type="checkbox"  id="allrow' . $submenu->id . '" autocomplete="off" onclick="checked1(' . $submenu->id . ',' . $key1 . ')">
								<input name="submenu_id1[]" class="Allrow' . $submenu->id . '" value="' . $submenu->id . '" type="hidden" id="allrow' . $key1 . '" autocomplete="off">
							</td>
							<td class="font-weight-bold text-justify text-left">' . $submenu->sub_menu_name . '</td>
							<td>
								<input ' . ($submenu->allow_view == '1' && $submenu->user_role == $role ? 'checked' : '') . ' class="rowchecked' . $key1 . 's' . $submenu->id . '  rowchecked1' . $id1 . '" value="1-0" type="checkbox" name="view[' . $submenu->id . ']" id="view' . $key1 . '" autocomplete="off">
							</td>
							<td>
								<input ' . ($submenu->allow_edit == '1' && $submenu->user_role == $role ? 'checked' : '') . ' class="rowchecked' . $key1 . 's' . $submenu->id . '  rowchecked1' . $id1 . '" value="1-0" type="checkbox" name="edit[' . $submenu->id . ']" id="edit' . $key1 . '" autocomplete="off">
							</td>
							<td>
								<input ' . ($submenu->allow_create == '1' && $submenu->user_role == $role ? 'checked' : '') . ' class="rowchecked' . $key1 . 's' . $submenu->id . ' rowchecked1' . $id1 . '" value="1-0" type="checkbox" name="create[' . $submenu->id . ']" id="create' . $key1 . '" autocomplete="off">
							</td>
						  </tr>';
						}
					}
				}
				?>
				</tbody>
			</table>	
          <?php
	 }
		
    public function save(Request $request)
	 { 
	
		      
		 ini_set('memory_limit', '-1');
		 DB::beginTransaction();
		 try{
			$parent_menu= array_unique($request->parent_menu);
			$data=new UserPermissionModel;
			$get_data_role=UserPermissionModel::all()->sortByDesc('id')->where('user_role', '=', $request->role)->WhereIn('parent_menu_id', $parent_menu);
			if($get_data_role!='')   
			   {
				   
				  UserPermissionModel::where('user_role', '=', $request->role)->WhereIn('parent_menu_id', $parent_menu)->delete();
					
			   }
		  $flag_array=array();
			foreach($request->submenu_id1 as $key => $n)
			  {
				
				   $insert_data=array();
							   
				   $insert_data['user_role'] = $request->role;
				   $insert_data['parent_menu_id'] = $request->parent_menu[$key] ?? '';
				   $insert_data['sub_menu_id'] = $request->submenu_id1[$key];
				
					if(isset($request->view))
					  { 
						
						 if(array_key_exists($n, $request->view)) 
							{
								$parent_sub_menu_level=explode("-",$request->view[$n]);
							    if(isset($parent_sub_menu_level[1]) && $parent_sub_menu_level[1]>0){
							
									if(!isset($flag_array[$parent_sub_menu_level[1]])){
										
										$flag_array[$parent_sub_menu_level[1]]=$parent_sub_menu_level[1];
			   
										$insert_data['allow_view'] =1; 
										$insert_data['allow_edit'] =1;
										$insert_data['allow_create'] =1;
										$insert_data['sub_menu_id'] = $parent_sub_menu_level[1];
										UserPermissionModel::insert($insert_data);
										$insert_data['allow_edit'] =0;
										$insert_data['allow_create'] =0;
										$insert_data['sub_menu_id'] = $request->submenu_id1[$key];
                                	}

								 }

							   $insert_data['allow_view'] =1; 
						   
							}else{
							   $insert_data['allow_view'] =0;
   
							}
					  }

			
				if(isset($request->edit))
				  { 
					if(array_key_exists($n, $request->edit)) 
					  {
						 
						  $insert_data['allow_edit'] =1;
					   
					  }
					  else{
					   $insert_data['allow_edit'] =0;
   
					}
				  }
				if(isset($request->create))
				  { 
					 if(array_key_exists($n, $request->create)) 
					   {

						  $insert_data['allow_create'] =1;
					   
						} else{
						   $insert_data['allow_create'] =0;
	   
						}
				   }
				   
				   UserPermissionModel::insert($insert_data);
					
			  }

		
		   DB::Commit();
	       return redirect(route('user_permission'))->with('successMessage','Role Assigned Successfully'); 
		}
		catch(\Exception $exception){
		   
			 DB::rollback();
			 return redirect()->back()->with('alertMessage',"","Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage()); 

		}
		catch (\Throwable $exception) {
			 		 
			DB::rollback();
			return redirect()->back()->with('alertMessage',"Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage()); 
		} 
    	
     }

 }
