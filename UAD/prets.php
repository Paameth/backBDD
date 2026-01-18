<?php
    require_once "../controllers/baseController.php";

    $base = new BaseController();
    $db = $base->db("UAD");

    // -------------- GET : Liste des prêts ----------------
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $stmt = $db->query("
            SELECT p.*, e.nom AS nom_etudiant, o.titre AS titre_ouvrage
            FROM PRET_UAD p
            JOIN ETUDIANT_UAD e ON e.IdEtud = p.Etud
            JOIN OUVRAGE_UAD o ON o.IdOuv = p.Ouvg
        ");
        echo json_encode($stmt->fetchAll());
        exit;
    }

    // -------------- POST : Ajouter un prêt ----------------
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $data = json_decode(file_get_contents("php://input"), true);

        // Vérifier stock
        $check = $db->prepare("SELECT stock FROM OUVRAGE_UAD WHERE IdOuv = ?");
        $check->execute([$data["IdOuv"]]);
        $ouvr = $check->fetch();

        if (!$ouvr || $ouvr["stock"] <= 0) {
            echo json_encode(["error" => "Stock insuffisant"]);
            exit;
        }


//////////////////////////////////////////////////////Rechercher si l'etudiant n'a pas ateint la limite d'emprunts



        // Ajouter le prêt
        $stmt = $db->prepare("
            INSERT INTO PRET_UAD (Ouvg, Etud, date_emprunt, date_retour)
            VALUES (?, ?, NOW(), NULL)
        ");
        $stmt->execute([$data["IdOuv"], $data["IdEtud"]]);

        // Mise à jour stock
        $updateStock = $db->prepare("UPDATE OUVRAGE_UAD SET stock = stock - 1 WHERE IdOuv = ?");
        $updateStock->execute([$data["IdOuv"]]);

        echo json_encode(["message" => "Prêt ajouté à UAD"]);
        exit;
    }

    // -------------- PUT : Enregistrer le retour ----------------
    if ($_SERVER["REQUEST_METHOD"] === "PUT") {
        $data = json_decode(file_get_contents("php://input"), true);

        $stmt = $db->prepare("
            UPDATE PRET_UAD SET date_retour = NOW()
            WHERE Ouvg = ? AND Etud = ? AND date_retour IS NULL
        ");
        $stmt->execute([$data["IdOuv"], $data["IdEtud"]]);

        // Ré-augmenter stock
        $updateStock = $db->prepare("UPDATE OUVRAGE_UAD SET stock = stock + 1 WHERE IdOuv = ?");
        $updateStock->execute([$data["IdOuv"]]);
//decrementer nombre emprunts etudiants
        echo json_encode(["message" => "Retour enregistré"]);
        exit;
    }

    // -------------- DELETE : supprimer un prêt ----------------
    if ($_SERVER["REQUEST_METHOD"] === "DELETE") {
        $data = json_decode(file_get_contents("php://input"), true);

        $stmt = $db->prepare("
            DELETE FROM PRET_UAD
            WHERE Ouvg = ? AND Etud = ?
        ");
        $stmt->execute([$data["IdOuv"], $data["IdEtud"]]);

        echo json_encode(["message" => "Prêt supprimé"]);
        exit;
    }

?>
