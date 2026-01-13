<?php

    require_once "../controllers/baseController.php";
    $base = new BaseController();

    $data = json_decode(file_get_contents("php://input"), true);

    $idOuv = $data["IdOuv"];
    $idEtud = $data["IdEtud"];
    $site = $data["site"]; // "UAD" ou "UGB"

    // Récupération de la BD ciblée
    $db = $base->db($site);

    //  Vérifier stock
    $stmt = $db->prepare("SELECT stock FROM OUVRAGE_{$site} WHERE IdOuv = ?");
    $stmt->execute([$idOuv]);
    $ouvrage = $stmt->fetch();

    if (!$ouvrage || $ouvrage["stock"] <= 0) {
        echo json_encode(["error" => "Ouvrage indisponible"]);
        exit;
    }

    //  Enregistrer l’emprunt
    $stmt = $db->prepare("INSERT INTO PRET_{$site} (Ouvg, Etud, date_emprunt, date_retour)
                        VALUES (?, ?, NOW(), NULL)");
    $stmt->execute([$idOuv, $idEtud]);

    //  Décrémenter stock
    $stmt = $db->prepare("UPDATE OUVRAGE_{$site} SET stock = stock - 1 WHERE IdOuv = ?");
    $stmt->execute([$idOuv]);

    echo json_encode(["message" => "Emprunt enregistré sur $site"]);

?>