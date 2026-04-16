<?php
class connexion
{
public function CNXbase()
{
$dbc=new PDO('mysql:host=localhost;dbname=projet','root','');
echo "connexion reussi ";
return $dbc; // dbc c'est un objet 
}
}
?>