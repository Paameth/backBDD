<?php
    require_once "../controllers/baseController.php";
    $base = new BaseController();

    // Récupère UAD
    $uad = $base->db("UAD")->query("
        SELECT 'UAD' AS site, p.*, e.nom AS etudiant, o.titre AS ouvrage
        FROM PRET_UAD p
        JOIN ETUDIANT_UAD e ON e.IdEtud = p.Etud
        JOIN OUVRAGE_UAD o ON o.IdOuv = p.Ouvg
    ")->fetchAll();

    // Récupère UGB
    $ugb = $base->db("UGB")->query("
        SELECT 'UGB' AS site, p.*, e.nom AS etudiant, o.titre AS ouvrage
        FROM PRET_UGB p
        JOIN ETUDIANT_UGB e ON e.IdEtud = p.Etud
        JOIN OUVRAGE_UGB o ON o.IdOuv = p.Ouvg
    ")->fetchAll();

    // Fusionner et afficher
    echo json_encode(array_merge($uad, $ugb));
?>