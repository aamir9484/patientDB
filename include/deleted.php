<?php
	include_once 'config.php';
	include_once 'functions.php';

	$blog_cat_id = $_GET['id'];
	
		$delete_post	=	"SELECT * FROM 	 where blog_cat_id like '%$blog_cat_id%'";
	
		$res	=	mysqli_query($connection_database, $delete_post);
		$total 	= mysqli_num_rows($res);
		if($total > 0){
			while($row = mysqli_fetch_assoc($res)){
			
			$post_id		= $row['id']; 
			$blog_cat_id2	= $row['blog_cat_id'];
			$post_img		= $row['post_image'];
			$cat_id			= explode(',',$blog_cat_id2);	
			$file			= "../images/$post_img";
			$da_array_count = count($cat_id);
			
			if($da_array_count > 1){
			
				foreach($cat_id	 as $sk){
					if($blog_cat_id != $sk){
						$new_cat_id	.= "$sk,";
					}
				}
					$update_id = substr($new_cat_id, 0, -1);
					$update	=	"Update blog_post set blog_cat_id='$update_id'  where id ='$post_id'";
					mysqli_query($connection_database, $update); 
					
					$deleted = "DELETE FROM blog_cat WHERE id ='$blog_cat_id'";
					mysqli_query($connection_database, $deleted);
					$_SESSION['error'] = $error[] = "Deleted Successfully == trash == danger";
					location('../categories.php');		
								
				$new_cat_id='';
			}else {
					if(!empty($post_img)){
						unlink($file);
					}
					$deleted = "DELETE FROM blog_post WHERE blog_cat_id ='$blog_cat_id'";
					mysqli_query($connection_database, $deleted);
					
					$deleted = "DELETE FROM blog_cat WHERE id ='$blog_cat_id'";
					mysqli_query($connection_database, $deleted);
					$_SESSION['error'] = $error[] = "Deleted Successfully == trash == danger";
					location('../categories.php');				
				}
				
			}
		}else{
			$deleted = "DELETE FROM blog_cat WHERE id ='$blog_cat_id'";
			mysqli_query($connection_database, $deleted);
			$_SESSION['error'] = $error[] = "Deleted Successfully == trash == danger";
			
			location('../categories.php');	
			
		}
		
		
		
		

?>