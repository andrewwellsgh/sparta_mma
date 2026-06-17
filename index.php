<?php
include 'functions.php';
$link_array = array("About","Trainers","Classes","Prices","Gallery","Contact","Shop"); 

?>
<!DOCTYPE HTML>
	<html>
		<head>
			<title>Sparta MMA Academy | Official Website</title>
			<meta charset="UTF-8"/>
			<meta description =" Everyone Welcome. MMA (Mixed Martial Arts) Gym in Eastbourne. First Class is Free. | Mixed Martial Arts (MMA) | Wrestling | Boxing | Muay Thai | BJJ (Brazilian Jiu Jitsu) | Yoga | Luta Livre">
			
			<link rel="stylesheet" type="text/css" href="normalize.css">
			<link rel="stylesheet" type="text/css" href="main5-2.css">
            <link rel="icon" href="img/favicon.ico" type="image/x-icon">

			<meta id="view" name="viewport" content="width=device-width, initial-scale=1.0"/>

		</head>

		<body>
            <div id="mobile_nav"  onclick="myFunction()">
                <img id="spartaTextMobile" src="img/icons/mobileTextLogo2.png"/>
			
                <div id="menuButton">
                    <img class="dropbtn" src="img/icons/blank.png"/>
                </div>

                <div class = "dropdown">
                    <div id="myDropdown" class="dropdown-content">
                        <?php echo_links();?>
                        <a href="https://www.facebook.com/spartaeastbourne/">Facebook</a>
                        <a href="https://www.instagram.com/adamurbanskimma/">Instagram</a>
                    </div>	
                </div>
            </div>


			<div class="headimage">
				<img src="img/spartaLogoHeader.png" alt="Sparta MMA Logo" id="spartaMMALogo"></img>
			</div>
			
			<div id="social_icons">
				<a href="http://www.riofighters.com.br/"><img src="img/rioFightersLogo.png" id="rioFightersLogo"></img></a>
				<a href="https://www.facebook.com/spartaeastbourne/"><img src="img/icons/facebook.png"></a>
				<a href="https://www.instagram.com/adamurbanskimma/"><img src="img/icons/instagram.png"></a>
			</div>

			<div id="navbar">
				<ul>
                    <?php echo_links();?>
				</ul>
			</div>

			<div id="donthavetobegreat">
				<img src="img/donthavetobegreat_2.jpg">
			</div>

			<!--<div id="full-screen-header-all-sizes">
				<div class="full-width-container">
					<img src="img/sparta-fight-series-bg.jpg" alt="Sparta Fight Series Header, Matching Now">
				</div>
				<!--<br>
				<button class="button" style="vertical-align:middle"><span>Buy Tickets </span></button>
				<p id="tickets-text">Multiple Options Available</p>-->
			<!--</div>-->

			
<!-- Pages ***************************************************************************** /!-->
			<div id="about" class="main_content_formatting">
				<br>
				<h1> About </h1>
				<p>
				Sparta MMA was established in 2005 by Adam Urbański who is also the Head Coach of the club. Since then it has produced and developed not just excellent fighters but athletes too, assisting them in achieving their goals. All participants sign an athlete’s code of conduct and abide by the rules & regulations of the club.<br><br>
				The philosophy of respect is practiced throughout the gym and all are welcomed to train in an ego free environment. Enjoying your time while training is of paramount importance at Sparta. Training at Sparta is open to all ages, abilities, backgrounds and experience levels, from the complete beginner to the serious athlete both male and female. Come along, get fit, get in shape, meet new people and above all have fun!
				<br><br>
				
				<div id="bottomDetails">For more information give us a call on 07983 609 265 or 01323 351914.

				<br>

					<br>Your first class is free.<br>
					Everyone welcome.
					
				</div>
				<br>
			</div>

			<!-- Pages ***************************************************************************** /!-->

			<!--<div id="parallax"></div>-->


			<!-- Pages ***************************************************************************** /!-->
			

			<div id="trainers" class="main_content_formatting">
				<br>
				<h1> Trainers </h1>
				
					<div class="trainerstext">
				

						<h2>Adam Urbański</h2>
						<h3>Head Coach - 5-0</h3>
					</div>
               
                    <div class="see_info_container">
                     <a href="stats_page.php?a=adam">
                      <img class="see_info round_edge" src="img/see_info_button.jpg"/>
                     </a>
                    </div>
                  
					<img class="trainerMobile" src="img/adamMobile2.png"></img>
					<img class="trainercutout" id="adam" src="img/adamCutout3.png"></img>
                     
					<div class="trainerstext" id="TrainersTextAdam">



						<p>The owner of Sparta MMA and Lead Trainer has been involved in the sports industry for over 20 years. He holds WKMA Pro MMA Lightweight Title and his MMA record is 5-0. He’s been competing successively in a many Freestyle Wrestling and Submission Grappling competitions in UK and in Europe. 

						<p>Born in Poland, Adam started freestyle wrestling at the age of 13 years old. Since then, he has been training and competing in MMA gyms all over the world. <br><br>
						His main coach is <a href="http://www.ufc.com/fighter/Milton-Vieira?id=">Milton Vieira,</a> who is the owner of Rio Fighters gym in Brazil. He is a former fighter in UFC Pride and has a black belt in Jiu-Jitsu and Lute Livre.<br><br>

						Adam holds a number of specialised qualification certificates in:<br></p>

						<div id="doubleColumn">
                            Black Belt in Brazilian Jiu Jitsu<br>
							Wrestling coaching UKCC certification under BWA-British<br> Wrestling Association<br>
							Brown Belt in Lute Livre<br>
							Door Supervisor and Self Defence Specialist<br>
							MMA Judge and referee by Marc Goddard from UFC<br>
							Gym Instructor<br>
							Kettlebell Instructor<br>
							Circuit Training instructor<br>
							Emergency First Aid<br>
							Safeguarding<br>						
							CRB<br>
							Adam is also a Nutrition &amp; Healthy Eating Specialist.
						</div>
						<br> <br>

					</div>
					
							
					
					<div class="trainerstext">

						<h2>Dinko Pelhic</h2>
						<h3>MMA Coach - 6-1-1</h3>
					</div>
					<img class="trainerMobile" src="img/dinkoMobile.png"></img>
					<img class="trainercutout" id="dinko" src="img/dinkocutout.png"></img>
					<div class="trainerstext">
							<br> <br> 
							

							<p> Dinko has been involved in sports since he was 5 years old, starting with football and rugby then eventually moving onto karate and kickboxing.<br> <br>
							<br> <br>
							 He has been training at Sparta for nearly 4 years now and hold a record of 6-1-1. He is the current dynamite fight series featherweight champion. Dinko says "MMA has given me the best discipline and confidence and would recommend training at Sparta no matter what level you are, everyone is welcome."</p>

						</div>
						
						<br> <br> 
						
						
						<div class="trainerstext">
							

							<h2>Jorge "El Salvaje" Sendra Garcia</h2>
							<h3>Boxing Coach - 29-4-2</h3>
						</div>
							<img class="trainerMobile" src="img/jorgeMobile.png">
							</img>
							<img class="trainercutout" id="jorge" src="img/jorgecutout.png">
							</img>
						<div class="trainerstext">

							<p> Sendra was born in Spain before relocating to South Africa at an early age where he learned to box and later turned professional. <br>


							Middleweight Jorge boasts years of experience and a dedication to the sport matched by few. As a successful international boxer, he has trained in Spain & South Africa, and boxed in matches in many countries. Jorge “The Wild” Sendra joins Sparta as the boxing coach. <br><br>

							Jorge says “If you have come to mess around, you are in the wrong class!”</p>
							<br>
						</div>	
            </div>
            

			<div id="parallax2"></div>
            
			<div class="timetable main_content_formatting" id="classes"> <br>
				
				
                <?php include 'timetable.php';?>
				
			<div id="prices" class="main_content_formatting">
			
					<br>
				<h1>Prices</h1>

				<p>
				 	<p id="free">First Class is Free!</p> <p id="everyoneWelcome">Everyone welcome.</p>					<p>£5.00 per class for kids BJJ, MMA / Adults Boxing<br>
					£7.50 per class for adults BJJ or MMA class<br>
					£50.00 per month for BJJ classes<br>
					£50.00 per month for MMA classes<br>
					£75.00 per month for unlimited admission<br>
					<p id="privateClass">£25 for one PRIVATE CLASS in<br> MMA/BJJ/Muay Thai/Boxing/Strength & Conditioning</p>
					</p>
 					<br>
			</div>

			<div id="gallery" class="main_content_formatting">
				<br>
				<h1>Gallery</h1>
				
					<div class='embedsocial-album' data-ref="2e395bb5f0040fd360a6b509a3e79b0a4d7a5198"></div>
					
					<div id="galleryVideos">
						<!-- Hi Computer Nerds! Yes! You can watch the old videos by using these links! <iframe class="galleryVideo" src="https://www.youtube.com/embed/jXkU3vFYsiA" frameborder="0" allowfullscreen></iframe>
						<iframe class="galleryVideo"  src="https://www.youtube.com/embed/txbOZrz30BQ" frameborder="0" allowfullscreen></iframe>
						<iframe class="galleryVideo"  src="https://www.youtube.com/embed/LXCCa7H9ASE" frameborder="0" allowfullscreen></iframe>
						<iframe class="galleryVideo"  src="https://www.youtube.com/embed/EsiFklp2f9E" frameborder="0" allowfullscreen></iframe>-->

						<iframe class="galleryVideo"  src="https://www.youtube.com/embed/9Hdf_CLLEfg" frameborder="0" allowfullscreen></iframe>
						<!-- Youtube blocked this video.<iframe class="galleryVideo"  src="https://www.youtube.com/embed/RbuOcFjCf88" frameborder="0" allowfullscreen></iframe>-->
						<iframe class="galleryVideo"  src="https://www.youtube.com/embed/qIOY36jdVCg" frameborder="0" allowfullscreen></iframe>
					</div>



				<br>
				<br>

			</div>

			<div class="location main_content_formatting" id="contact">
				<br>
			<h1>Contact</h1>
			

			<p>
				Our Address Is:
				81/83 Dudley Road, 
				Eastbourne, East Sussex, BN22 8HE <br>
				For more information, give us a call on
				07983 609 265 or 01323 351914.
				<br>
				<br>
			</p>
			<br>
			    
			    <iframe id="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2522.927337190543!2d0.29190376287921815!3d50.77692054347739!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47df71457d9560d5%3A0x30192434bc387936!2sSparta+MMA!5e0!3m2!1sen!2suk!4v1488297043741" width="800" height="600" frameborder="0" style="border:0" allowfullscreen></iframe>

			<br>
				
				
			<br>
			</div>

			<div id="shop" class="main_content_formatting">
			<br>
				<h1>Shop</h1>
				
				<p id="shopHeading">All items are available for purchase directly from the SPARTA Gym at class times.<br><br>
				</p>

				<div class="itemBox">
					<img src="img/shop/yellowGloves.png"></img>
					<p>Yellow Pretorian Boxing Gloves</p>
					<p>£45.00</p>	
				</div>
				<div class="itemBox" id="firstItem">
					<img src="img/shop/blackGloves.png"></img>
					<p> Black Pretorian Boxing Gloves</p>
					<p>£45.00</p>
				</div>					
				<div class="itemBox">
					<img src="img/shop/whiteShinguards.png"></img>
					<p>White Pretorian Shin Guards</p>
					<p>£45.00</p>
				</div>
				<div class="itemBox">
					<img src="img/shop/greenShinguards.png"></img>
					<p>Green Pretorian Shin Guards</p>
					<p>£50.00</p>
				</div>
				<div class="itemBox">
					<img src="img/shop/mouthguards.png"></img>
					<p>Mouthguard</p>
					<p>£5.00</p>
				</div>
				<div class="itemBox">
					<img src="img/shop/spartaMMAHat.png"></img>
					<p>Sparta MMA Beanie Hat</p>
					<p>£15.00</p>	
				</div>
				<div class="itemBox">
					<img src="img/shop/spartaHoodie.png"></img>
					<p>Sparta MMA Hoodie</p>
					<p>£25.00</p>	
				</div>
				<div class="itemBox">
					<img src="img/shop/spartaMMAT-Shirt.png"></img>
					<p>Sparta MMA T-Shirt</p>
					<p>£15.00</p>	
				</div>
			<br>
			<br>
			</div>

			<div id="qBar">
				<img src="img/qualificationsBar.png" id="qBarLarge"></img>
				<img src="img/medBar.png" id="qBarMed"></img>
				<img src="img/smallBar.png" id="qBarSmall"></img>
			</div>

		

			<div id="branding">
				<p>This site &copy; Sparta MMA <?php echo date('o');?></p>
			</div>

			
			
			<script src="javascript/jquery3.2.1.js"></script>
			<script src="javascript/navbar.js"></script>
			<script src="javascript/navSmall.js"></script>
			<script src="javascript/embedSocial.js"></script>


			

			

			

			



			
		</body>

	</html>