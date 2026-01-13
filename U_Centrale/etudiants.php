<?php
    require_once "../controllers/baseController.php";

    $base = new BaseController();

    $uad = $base->db("UAD")->query("SELECT * FROM ETUDIANT_UAD")->fetchAll();
    $ugb = $base->db("UGB")->query("SELECT * FROM ETUDIANT_UGB")->fetchAll();

    echo json_encode(array_merge($uad, $ugb));

?>