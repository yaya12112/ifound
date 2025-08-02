<?php
    include "koneksi.php";
    $id = $_GET['i'];

    $query = "DELETE FROM detail WHERE id='".$id."'";

    if ($connection->query($query) === true){
        header('Location: movie_list_admin.php');
    }else{
        echo "Terdapat error saat hapus data anggota, dengan error " .
        $connection->error.$query;
    }
?>