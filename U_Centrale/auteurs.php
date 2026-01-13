<?php
    require_once "../controllers/baseController.php";
    $base = new BaseController();

    $uad = $base->db("UAD");
    $ugb = $base->db("UGB");

    $data = json_decode(file_get_contents("php://input"), true);

    // GET : récupérer auteurs depuis UAD (suffisant)
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $stmt = $uad->query("SELECT * FROM AUTEUR");
        echo json_encode($stmt->fetchAll());
        exit;
    }

    // POST : ajouter dans les deux bases
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $sql = "INSERT INTO AUTEUR (IdAut, nom_auteur) VALUES (?, ?)";

        $uad->prepare($sql)->execute([$data["IdAut"], $data["nom_auteur"]]);
        $ugb->prepare($sql)->execute([$data["IdAut"], $data["nom_auteur"]]);

        echo json_encode(["message" => "Auteur ajouté dans UAD et UGB"]);
        exit;
    }

    // PUT : modifier dans les deux bases
    if ($_SERVER["REQUEST_METHOD"] === "PUT") {

        $sql = "UPDATE AUTEUR SET nom_auteur = ? WHERE IdAut = ?";

        $uad->prepare($sql)->execute([$data["nom_auteur"], $data["IdAut"]]);
        $ugb->prepare($sql)->execute([$data["nom_auteur"], $data["IdAut"]]);

        echo json_encode(["message" => "Auteur modifié dans UAD et UGB"]);
        exit;
    }

    // DELETE : supprimer partout
    if ($_SERVER["REQUEST_METHOD"] === "DELETE") {

        $sql = "DELETE FROM AUTEUR WHERE IdAut = ?";

        $uad->prepare($sql)->execute([$data["IdAut"]]);
        $ugb->prepare($sql)->execute([$data["IdAut"]]);

        echo json_encode(["message" => "Auteur supprimé dans UAD et UGB"]);
        exit;
    }
?>