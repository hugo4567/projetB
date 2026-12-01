<?php

function create_session($date_debut, $date_fin, $batiment, $numero){
    global $bdd;

    return mysqli_query($bdd, "INSERT INTO Sessionn VALUES ($date_debut, $date_fin, '$batiment', '$numero';");
}


function read_session(){
    global $bdd;
    $res = mysqli_query($bdd, "SELECT * FROM Sessionn;");

    $session = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $session[] = $row;
    }

    return $session;
}

function read_Sessionnid($id){
    global $bdd;
    $res = mysqli_query($bdd, "SELECT * FROM Sessionn WHERE id=$id;");

    $session = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $session[] = $row;
    }

    return $session;
}


function update_session($date_debut, $date_fin, $batiment, $numero){
    global $bdd;

    return mysqli_query($bdd, "UPDATE FROM Sessionn SET date_debut=$date_debut, date_fin=$date_fin, batiment='$batiment', numero='$numero';");
}


function delete_session($id){
    global $bdd;

    return mysqli_query($bdd, "DELETE FROM Sessionn WHERE id=$id;");
}

?>