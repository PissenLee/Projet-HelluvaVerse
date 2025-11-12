<html>
<head></head>
<body>
<form class="box" action="#" method="get">
  <h1 class="box-logo box-title">Veuillez renseigner Tous les champs. </h1>
    <h1 class="box-title">Informations</h1>
  <p>Prénom : 
<input type="text" class="box-input" name="1st name" placeholder="Nom " required />
nom de famille :
<input type="text" class="box-input" name="familly name" placeholder="Prénom" required />
    Email :
<input type="text" class="box-input" name="email" placeholder="Email" required />
    Mot de Passe :
<input type="password" class="box-input" name="password" placeholder=" mdp(Indice c'est ZEEZI)" required /></br>
Age :
<input type="radio" name="age" value="-18" class="box-radio" id="petit" />
<label for="petit">-18</label>
<input type="radio" name="age" value="+18" class="box-radio" id="vieux" />
<label for="vieux">+18</label>
</br>
Votre couleur prèféré :<input type="color" name="age" value="+18" class="box-radio" id="vieux" /></br>
    <input type="submit" name="submit" value="Continuer vers la navigation" class="box-button" /></p>
    
<button class="button-85-1" role="button" id="1"><a href="Hazbin_Hotel_Page_principale.php">La page pricipale</a></button>

</form>
<?php 
if (isset($_GET(['1st name'])) && (isset($_GET(['familly name'])) && (isset($_GET(['email'])) && (isset($_GET(['password'])) && (isset($_GET(['age'])){
	if ($_GET(['password'])=='ZEEZI'){ 
		echo(youpi toi aussi tu la connais)
}
if(!isset($_GET)) && $_GET(['age'])=='+18' {
<button id="1">

} 
}
?>
</body>
</html>