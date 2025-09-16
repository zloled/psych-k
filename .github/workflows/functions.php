
   //Show BL video only for 4  days 
   
   function showvid() {
       global $wpdb;
      global $current_user;
       $idz=get_current_user_id();
  wp_get_current_user();
  if ( is_user_logged_in() ) {
   if( current_user_can('editor') || current_user_can('administrator') ) {  
    
    ?>
       <div style="padding:56.25% 0 0 0;position:relative;"><iframe src="https://player.vimeo.com/video/673108932?h=cb975aeb86&amp;badge=0&amp;autopause=0&amp;player_id=0&amp;app_id=58479" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen style="position:absolute;top:0;left:0;width:100%;height:100%;" title="Science behind PSYCH-K&amp;reg; with dr. Bruce H. Lipton"></iframe></div><script src="https://player.vimeo.com/api/player.js"></script>
 <meta http-equiv="refresh" content="7200">
    <br><br>
<center> <h2> La scienza dietro PSYCH-K® con il dr. Bruce H. Lipton</h2></center>
     <center><iframe src="https://player.vimeo.com/video/695762972?h=55ce3bf1e4" width="640" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></center>
       <?php
    
 }else {
  
  
//is_user_logged_in()
if ( true ) {
    
      
       $rez= $wpdb->get_var("SELECT time FROM videoshow WHERE usern=$idz");
  if(get_post_meta(get_the_ID(), 'viewed', true) == '1' & $rez ){
   // this is viewed post
   $time = strtotime('now');
    $idz=get_current_user_id();
  
       if ($time<$rez ) {
       
       ?>
       <div style="padding:56.25% 0 0 0;position:relative;"><iframe src="https://player.vimeo.com/video/673108932?h=cb975aeb86&amp;badge=0&amp;autopause=0&amp;player_id=0&amp;app_id=58479" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen style="position:absolute;top:0;left:0;width:100%;height:100%;" title="Science behind PSYCH-K&amp;reg; with dr. Bruce H. Lipton"></iframe></div><script src="https://player.vimeo.com/api/player.js"></script>
 <meta http-equiv="refresh" content="7200"><br><br>
<center> <h2> La scienza dietro PSYCH-K® con il dr. Bruce H. Lipton</h2></center>
       <center><iframe src="https://player.vimeo.com/video/695762972?h=55ce3bf1e4" width="640" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></center>
       <?php
       
   } 
   else
   {
       
       echo "Sorry, your view time is over";
   }
   
}else {
    $id=get_current_user_id();
    $date= strtotime('+7 days');
    
    	$data= array (
    	    'usern' => $id,
    	    'time' => $date,
    	    );
    $table_name= 'videoshow';
	$result = $wpdb->insert($table_name, $data);
	
	?>
	<div style="padding:56.25% 0 0 0;position:relative;"><iframe src="https://player.vimeo.com/video/673108932?h=cb975aeb86&amp;badge=0&amp;autopause=0&amp;player_id=0&amp;app_id=58479" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen style="position:absolute;top:0;left:0;width:100%;height:100%;" title="Science behind PSYCH-K&amp;reg; with dr. Bruce H. Lipton"></iframe></div><script src="https://player.vimeo.com/api/player.js"></script>
 <br><br>
<center> <h2> La scienza dietro PSYCH-K® con il dr. Bruce H. Lipton</h2></center>
       <center><iframe src="https://player.vimeo.com/video/695762972?h=55ce3bf1e4" width="640" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></center>
	<meta http-equiv="refresh" content="7200">
	<?php
	
	add_post_meta(get_the_ID(), 'viewed', '1');
   }}
   else { 
	  
       // echo "Sorry, this content available only to registered users!";
   }
       
   }
  
} else {
    echo '<b>Please log-in first to access the contents of this page</b> <br><br>';
    echo do_shortcode( '[theme-my-login]' ); 
}
  

       
   }
add_shortcode( 'showid', 'showvid' );
   
