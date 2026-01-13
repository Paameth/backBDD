<?php

class BaseController {

    private $pdo = [];

    private $config = [
        "UAD" => [
            "host" => "localhost",
            "dbname" => "bib_uad",
            "user" => "root",
            "pass" => ""
        ],
        "UGB" => [
            "host" => "localhost",
            "dbname" => "bib_ugb",
            "user" => "root",
            "pass" => ""
        ]
    ];

    public function __construct()
    {
        foreach ($this->config as $key => $db) {
            try {
                $this->pdo[$key] = new PDO(
                    "mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8",
                    $db['user'],
                    $db['pass']
                );
                $this->pdo[$key]->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->pdo[$key]->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            } catch (PDOException $e) {
                echo json_encode([
                    "error" => "Impossible de se connecter à la BD : $key",
                    "details" => $e->getMessage()
                ]);
                exit;
            }
        }
    }

    // Récupérer la connexion par nom (UAD ou UGB)
    public function db($site)
    {
        return $this->pdo[$site] ?? null;
    }

    /*
    // Tous les clients (site1 + site2)
    public function getAllClients() {
        $results = [];
        foreach (['site1', 'site2'] as $site) {
            try {
                $stmt = $this->pdo[$site]->query("SELECT * FROM client");
                echo " client recuperer";
                $results[$site] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $results[$site] = ['error' => $e->getMessage()];
            }
        }
        header('Content-Type: application/json');
        echo json_encode($results);
        exit; 
    }

    // Clients avec leurs commandes
    public function getClientsWithOrders() {
        $clients = $this->getAllClientsWithoutEcho(); // methode interne pour recuperer les clients
        $commandes = [];
        try {
            $stmt = $this->pdo['site3']->query("SELECT * FROM commande");
            $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $commandes = ['error' => $e->getMessage()];
        }

        // Ajouter les commandes a chaque client
        foreach ($clients as &$c) {
            $c['commandes'] = [];
            foreach ($commandes as $cmd) {
                if (isset($cmd['nclient']) && $cmd['nclient'] == $c['nclient']) {
                    $c['commandes'][] = $cmd;
                }
            }
        }

        header('Content-Type: application/json');
        echo json_encode($clients);
        exit;
    }

    // Methode interne pour recuperer les clients sans echo
    private function getAllClientsWithoutEcho() {
        $results = [];
        foreach (['site1', 'site2'] as $site) {
            try {
                $stmt = $this->pdo[$site]->query("SELECT * FROM client");
                $results = array_merge($results, $stmt->fetchAll(PDO::FETCH_ASSOC));
            } catch (PDOException $e) {
                // Ignorer l'erreur pour cette methode
            }
        }
        return $results;
    }
        */
}
