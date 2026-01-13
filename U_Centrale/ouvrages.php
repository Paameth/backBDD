<?php

    require_once "../controllers/baseController.php";

    $base = new BaseController();

    $uad = $base->db("UAD")->query("SELECT * FROM OUVRAGE_UAD")->fetchAll();
    $ugb = $base->db("UGB")->query("SELECT * FROM OUVRAGE_UGB")->fetchAll();

    echo json_encode(array_merge($uad, $ugb));

?>