<?php
    require_once "../controllers/baseController.php";

    $base = new BaseController();
    $db = $base->db("UGB");


    // Récupérer tous les étudiants
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $stmt = $db->query("SELECT * FROM ETUDIANT_UGB");
        echo json_encode($stmt->fetchAll());
    }

    // Ajouter un étudiant
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $data = json_decode(file_get_contents("php://input"), true);

        $stmt = $db->prepare("INSERT INTO ETUDIANT_UGB ( nom, adresse, universite, specialite, nbreEmprunts)
                            VALUES ( ?, ?, ?, ?, ?)");
        $stmt->execute([
            //$data["IdEtud"],
            $data["nom"],
            $data["adresse"],
            $data["universite"],
            $data["specialite"],
            0
        ]);

        echo json_encode(["message" => "Etudiant ajouté à UAD"]);
    }


        // ---------------- PUT (Modifier) ----------------
    if ($_SERVER["REQUEST_METHOD"] === "PUT") {

        $stmt = $db->prepare("
            UPDATE ETUDIANT_UGB
            SET nom = ?, adresse = ?, universite = ?, specialite = ?
            WHERE IdEtud = ?
        ");

        $stmt->execute([
            $data["nom"],
            $data["adresse"],
            $data["universite"],
            $data["specialite"],
            $data["IdEtud"]
        ]);

        echo json_encode(["message" => "Étudiant modifié"]);
        exit;
    }

    // ---------------- DELETE (Supprimer) ----------------
    if ($_SERVER["REQUEST_METHOD"] === "DELETE") {

        $stmt = $db->prepare("DELETE FROM ETUDIANT_UGB WHERE IdEtud = ?");
        $stmt->execute([$data["IdEtud"]]);

        echo json_encode(["message" => "Étudiant supprimé"]);
        exit;
    }
?>