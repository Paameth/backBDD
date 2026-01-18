<?php

    require_once "../controllers/baseController.php";
    $base = new BaseController();

    $data = json_decode(file_get_contents("php://input"), true);

    $idOuv = $data["IdOuv"];
    $idEtud = $data["IdEtud"];
    $siteOrigine = $data["siteOrigine"]; // "UAD" ou "UGB"
    $siteEmprunt = $data["siteEmprunt"]; // "UAD" ou "UGB"

    // Récupération de la BD ciblée
    $db = $base->db($siteEmprunt);
    $db1 = $base->db($siteOrigine);
    
    //  Vérifier stock
    $stmt = $db->prepare("SELECT stock FROM OUVRAGE_{$siteEmprunt} WHERE IdOuv = ?");
    $stmt->execute([$idOuv]);
    $ouvrage = $stmt->fetch();

    if (!$ouvrage || $ouvrage["stock"] <= 0) {
        echo json_encode(["error" => "Ouvrage indisponible"]);
        exit;
    }

    //  Enregistrer l’emprunt
    $stmt = $db1->prepare("INSERT INTO PRET_{$siteOrigine} (Ouvg, Etud, date_emprunt, date_retour)
                        VALUES (?, ?, NOW(), NULL)");
    $stmt->execute([$idOuv, $idEtud]);

    //  Décrémenter stock
    $stmt = $db->prepare("UPDATE OUVRAGE_{$siteEmprunt} SET stock = stock - 1 WHERE IdOuv = ?");
    $stmt->execute([$idOuv]);
    // Incrementer le nombre d'emprunt
    $stmt = $db1->prepare("UPDATE ETUDIANT_{$siteOrigine} SET nbreEmprunts = nbreEmprunts + 1 WHERE idEtud = ?");
    $stmt->execute([$idEtud]);

    echo json_encode(["message" => "Emprunt enregistré sur $siteOrigine"]);

?>