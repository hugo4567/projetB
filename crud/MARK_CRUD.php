<?php
/*---------------------------------------
CRUD: Gestion de l'entité mark(note)
---------------------------------------*/


/*
	CR: créé un nouvel enregistrement  
	suppose un id auto-incrementé
*/

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function creer_note($conn, $note, $activityid){
	$sql="INSERT INTO `Mark`(`mark`, `activity_id`) value('$note', '$activityid')";
	$ret=mysqli_query($conn, $sql) ;
    $resactivity = $conn-->query("SELECT 1 FROM Mark WHERE id = $activityid")
    if ($resActivity -> num_rows === 0){
        throw throwable
    }
    $resMark == conn-> query....
	return $ret ; 	
}

