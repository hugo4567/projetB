<?php

function create_room($batiment, $numero){
    global $bdd;
    return mysqli_query($bdd, "INSERT INTO Room VALUES ('$batiment', '$numero');");
}

function read_rooms(){
    global $bdd;
    $res = mysqli_query($bdd, "SELECT * FROM Room;");

    $rooms = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $rooms[] = $row;
    }

    return $rooms;
}

function update_room($batiment, $numero){
    global $bdd;
    return mysqli_query($bdd, "UPDATE FROM Room SET batiment='$batiment', numero='$numero';");
}

function delete_room($batiment, $numero){
    global $bdd;
    return mysqli_query($bdd, "DELETE FROM Room WHERE batiment='$batiment' AND numero='$numero';");
}

?>