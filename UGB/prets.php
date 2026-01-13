<?php

    require_once "../controllers/baseController.php";

    $base = new BaseController();
    $db = $base->db("UGB");

    // ---------------- GET ----------------
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $stmt = $db->query("
            SELECT p.*, e.nom AS nom_etudiant, o.titre AS titre_ouvrage
            FROM PRET_UGB p
            JOIN ETUDIANT_UGB e ON e.IdEtud = p.Etud
            JOIN OUVRAGE_UGB o ON o.IdOuv = p.Ouvg
        ");
        echo json_encode($stmt->fetchAll());
        exit;
    }

    // ---------------- POST ----------------
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $data = json_decode(file_get_contents("php://input"), true);

        $check = $db->prepare("SELECT stock FROM OUVRAGE_UGB WHERE IdOuv = ?");
        $check->execute([$data["IdOuv"]]);
        $ouvr = $check->fetch();

        if (!$ouvr || $ouvr["stock"] <= 0) {
            echo json_encode(["error" => "Stock insuffisant"]);
            exit;
        }

        $stmt = $db->prepare("
            INSERT INTO PRET_UGB (Ouvg, Etud, date_emprunt, date_retour)
            VALUES (?, ?, NOW(), NULL)
        ");
        $stmt->execute([$data["IdOuv"], $data["IdEtud"]]);

        $db->prepare("UPDATE OUVRAGE_UGB SET stock = stock - 1 WHERE IdOuv = ?")
        ->execute([$data["IdOuv"]]);

        echo json_encode(["message" => "Prêt ajouté à UGB"]);
        exit;
    }

    // ---------------- PUT ----------------
    if ($_SERVER["REQUEST_METHOD"] === "PUT") {
        $data = json_decode(file_get_contents("php://input"), true);

        $db->prepare("
            UPDATE PRET_UGB SET date_retour = NOW()
            WHERE Ouvg = ? AND Etud = ? AND date_retour IS NULL
        ")->execute([$data["IdOuv"], $data["IdEtud"]]);

        $db->prepare("UPDATE OUVRAGE_UGB SET stock = stock + 1 WHERE IdOuv = ?")
        ->execute([$data["IdOuv"]]);

        echo json_encode(["message" => "Retour enregistré"]);
        exit;
    }

    // ---------------- DELETE ----------------
    if ($_SERVER["REQUEST_METHOD"] === "DELETE") {
        $data = json_decode(file_get_contents("php://input"), true);

        $db->prepare("
            DELETE FROM PRET_UGB
            WHERE Ouvg = ? AND Etud = ?
        ")->execute([$data["IdOuv"], $data["IdEtud"]]);

        echo json_encode(["message" => "Prêt supprimé"]);
        exit;
    }
    
?>