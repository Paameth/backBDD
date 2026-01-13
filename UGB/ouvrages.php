<?php

    require_once "../controllers/baseController.php";

    $base = new BaseController();
    $db = $base->db("UGB");

    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $stmt = $db->query("SELECT * FROM OUVRAGE_UGB");
        echo json_encode($stmt->fetchAll());
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $data = json_decode(file_get_contents("php://input"), true);

        $stmt = $db->prepare("INSERT INTO OUVRAGE_UGB (IdOuv, titre, Auteur, editeur, annee, domaine, stock)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data["IdOuv"],
            $data["titre"],
            $data["Auteur"],
            $data["editeur"],
            $data["annee"],
            $data["domaine"],
            $data["stock"]
        ]);

        echo json_encode(["message" => "Ouvrage ajouté à UGB"]);
    }


?>