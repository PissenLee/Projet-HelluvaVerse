<html>
	<head>
		<meta charset="utf-8">
		<title> Personnages d'Hazbin Hôtel </title>
		<link href="Hazbin_hotel_Personnage.css" rel="stylesheet"/>
		<link href="adam_logo-removebg-preview.ico" rel="icon"/>	
</head>
<nav>
  	<ul>
		<li class="Penta"><a href="Hazbin_Hotel_Page_principale.php"><img src="Le_beau_Pentagrame.png"/> </a></li>
    		<li class="deroulant"><a href="#">Hazbin Hôtel &ensp;</a>
      		<ul class="sous">
        		<li><a href="Page_hazbin_hotel_seulement.php">Plot </a></li>
        		<li><a href="Hazbin_hotel_Personage.php">Personnages</a></li>
        		<li><a href="Hazbin_hotel_chansons_off.php">chansons_off</a></li>
			<li><a href="Hazbin_hotel_tableau_des_Ep.php">Tableau des épisodes</a></li>
      	</ul>
    		</li>
    		<li class="deroulant"><a href="#">Helluva Boss &ensp;</a>
      		<ul class="sous">
        		<li><a href="Page_Helluva_boss_seulement.php">Plot et construction du monde</a></li>
        		<li><a href="Helluva_Boss_personnages.php">Personnages importants</a></li>
        		<li><a href="Helluva_Boss_Chansons.php">chansons</a></li>
			<li><a href="Helluva_Boss_tableau_des_Ep.php">Tableau des épisodes</a></li>
      		</ul>
    		</li>
    		<li><a href="HelluvaVerse_contact.php">Contact</a></li>
    		<li><a href="HelluvaVerse_a_propos.php">A propos</a></li>
  		</ul>
	</nav>
<body>
		<img src="Logo_Hazbin_Hotel.png" class="image_titre"/>
	<div>
		<img id="image" src="Le_beau_Pentagrame.png" class ="penti" onclick = "Pentourne()"/>
		<button class="boutonPerso" role="button" id="anges">
  <span class="text" >
<a href="Hazbin_hotel_perso_Anges.php">Les Anges<a></span>
</button>

		<button class="boutonPerso" role="button" id="vees">
  <span class="text" >
<a href="Hazbin_hotel_perso_Vees.php">Les Vees<a></span>
</button>

		<button class="boutonPerso" role="button" id="hotel"><a href="Hazbin_hotel_perso_hotel.php">
  <span class="text" >
Hôtel<a></span>
</button>

		<button class="boutonPerso" role="button" id="overlord">
  <span class="text"><a href="Hazbin_hotel_perso_overlords.php">Overlords<a></span>
</button>

		<button class="boutonPerso" role="button" id="autres"><span class="text" ><a href="Hazbin_hotel_perso_autres.php"> Les autres <a></span>
</button>

		</div>
		<script>
		var djaTourné = false;
		
		function affichageListe(){
			if(djaTourné){
				var aff = document.getElementsByClassName('boutonPerso');
				for (let i=0; i < aff.length;i++) {
				aff[i].style.display = 'block';
				}
			}
			else{
				var aff = document.getElementsByClassName('boutonPerso');
				for (let i=0; i < aff.length;i++) {
				aff[i].style.display = 'none';
				}
			}
		}
		
		function Pentourne() {
			
			var img = document.getElementById('image');
			if (!djaTourné) {
				img.style.transform = 'rotate(560deg)';
				img.style.scale = 1.6;
				djaTourné = true;
				setTimeout(affichageListe, 1500);
			}
			else {
				img.style.transform = 'rotate(-560deg)';
				img.style.scale = 1;
				djaTourné = false;
				affichageListe();
			}
		}		
		</script>

	</body>
</html>
