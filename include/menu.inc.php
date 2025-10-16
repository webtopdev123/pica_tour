<?php



$style = 'style="background:#0D5C9E; color:#fff;"';



?>



<ul class="menu" id="menu">



<li><a href="index.php" class="menulink" <?=($menu=='index')?$style:'';?> >Home</a></li>



<li><a href="" class="menulink" <?=($menu=='who-we-are')?$style:'';?>>Who We Are</a> <!--who-we-are.php -->



   <ul>



      <li><a href="about-jago.php">ABOUT JAGO</a></li>



      <li><a href="aims-and-objectives.php">AIMS &amp; OBJECTIVES</a></li>



      <li><a href="action-plan.php">ACTION PLAN </a></li>



      <li><a href="executive-body.php">EXCUTIVE BODY</a></li>



      <li><a href="man-behind-jago.php">MAN BEHIND JAGO</a></li>



    </ul>



</li>



<li><a href="" class="menulink" <?=($menu=='what-we-do')?$style:'';?>>What We Do</a> <!--what-we-do.php-->



   <ul>



      <li><a href="activity-details.php">ACTIVITY DETAILS</a></li>



      <li><a href="mobile-theatres.php">MOBILE THEATRES</a></li>



    </ul>



</li>



<li><a href="" class="menulink" <?=($menu=='our-work')?$style:'';?>>Our Work</a>



   <ul>



     <?php 

                                

		$query = "SELECT DISTINCT category, id from air_our_work ORDER BY display_order";

				  

		$errNo = $con->DML_executeQry($query);



		while ($rowCategory = mysql_fetch_object($errNo))

		{

            

      ?>

      <li><a href="our-work.php?id=<?=$rowCategory->id?>"><?=strtoupper($rowCategory->category)?></a></li>



	  <?php

	    }

	  ?>



    </ul>



</li>



<li><a href="" class="menulink" <?=($menu=='ihf2013')?$style:'';?>>International Health Festival 2013</a><!--festival.php-->



   <ul>

      <li><a href="patrons-of-the-festival.php">PATRONS OF The FESTIVAL</a></li>

      <li><a href="collaborations.php">COLLABORATIONS</a></li>

      <li><a href="festival-coverage.php">Festival Coverage</a></li>

      <li><a href="about-festival.php">ABOUT FESTIVAL</a></li>

      <li><a href="objectives-of-festival.php">OBJECTIVES OF FESTIVAL</a></li>

      <li><a href="our-sponsors.php">OUR SPONSORS</a></li>

      <li><a href="programs-and-schedule.php">PROGRAMS &amp; SCHEDULE</a></li>

   </ul>

</li>



<li><a href="" class="menulink" <?=($menu=='gallery')?$style:'';?>>Gallery</a><!--gallery.php-->



   <ul>



      <li><a href="photos.php">PHOTOS</a></li>



      <li><a href="videos.php">VIDEOS</a></li>



      <li><a href="coverage.php">COVERAGE</a></li>



   </ul>



</li>



<li><a href="work-with-jago.php" class="menulink" <?=($menu=='work-with-jago')?$style:'';?>>Work With Jago</a></li>



<li><a href="contact.php" class="menulink" <?=($menu=='contact')?$style:'';?>>Contact Us</a></li>



</ul>



                                                        



<script type="text/javascript">



var menu=new menu.dd("menu");



menu.init("menu","menuhover");



</script> 

