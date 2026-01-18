<?php
    require_once "../controllers/baseController.php";
    $base = new BaseController();
    $db = $base->db("UAD"); // Connexion à la base UAD

    $data = json_decode(file_get_contents("php://input"), true);

    $email = $data['email'];
    $password = $data['password'];
    $type = $data['type']; // 'etudiant' ou 'employe'

    // Choix de la table selon le type
    if($type == 'etudiant'){
        $table = 'etudiant_uad';
        $id_col = 'IdEtud';
    } elseif($type == 'employe'){
        $table = 'employe_uad';
        $id_col = 'IdEmp';
    } else {
        http_response_code(400);
        echo json_encode(['error'=>'Type invalide']);
        exit;
    }

    // Vérifier l'email
    $stmt = $db->prepare("SELECT * FROM $table WHERE email=:email");
    $stmt->execute(['email'=>$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    //if($user && password_verify($password, $user['password'])){
    if($user && $password === $user['password']){
        echo json_encode([
            'success'=>'Connexion réussie UAD',
            'user'=>[
                'id'=> $user[$id_col],
                'nom'=> $user['nom'],
                'email'=> $user['email'],
                'type'=> $type
            ]
        ]);
    } else {
        echo json_encode(['error'=>'Email ou mot de passe incorrect']);
    }
    
?>
