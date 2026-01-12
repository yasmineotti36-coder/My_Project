<?php

namespace Controllers;

use League\Plates\Engine;
use Helpers\Message;
use Service\PersonnageService;

class MainController
{
    private Engine $templates;
    private PersonnageService $personnageService;

    public function __construct() {
        $this->templates = new Engine('Views');
        $this->personnageService = new PersonnageService();
    }

  public function index(?Message $message = null): void {
    $listPersonnage = $this->personnageService->getAllPersonnages();
    
    echo $this->templates->render('home', [
        'gameName' => 'Genshin Impact',
        'listPersonnage' => $listPersonnage,
        'message' => $message
    ]);
}

    public function displayLogin(?Message $message = null): void {
        echo $this->templates->render('login', [
            'message' => $message
        ]);
    }

    public function processLogin(string $username, string $password): void {
        if (empty($username) || empty($password)) {
            $message = new Message(
                "Veuillez remplir tous les champs.",
                Message::MESSAGE_COLOR_ERROR,
                "Erreur"
            );
            $this->displayLogin($message);
            return;
        }
        
        \Service\AuthService::login($username, $password);
        
        if (\Service\AuthService::isLoggedIn()) {
            \Service\LogService::log("LOGIN", "Connexion de l'utilisateur: $username");
            
            $message = new Message(
                "Connexion réussie. Bienvenue $username",
                Message::MESSAGE_COLOR_SUCCESS,
                "Succès"
            );
            $this->index($message);
        } else {
            \Service\LogService::log("LOGIN_FAILED", "Échec de connexion pour: $username");
            
            $message = new Message(
                "Nom d'utilisateur ou mot de passe incorrect.",
                Message::MESSAGE_COLOR_ERROR,
                "Erreur"
            );
            $this->displayLogin($message);
        }
    }

    public function logout(): void {
        $username = $_SESSION['username'] ?? 'Utilisateur';
        \Service\AuthService::logout();
        \Service\LogService::log("LOGOUT", "Déconnexion de l'utilisateur: $username");
        
        $message = new Message(
            "Vous avez été déconnecté avec succès.",
            Message::MESSAGE_COLOR_SUCCESS,
            "Déconnexion"
        );
        $this->index($message);
    }

    public function displayLogs(?string $fileName = null): void {
        $logFiles = \Service\LogService::getLogFiles();
        $logContent = '';
        
        if ($fileName) {
            $logContent = \Service\LogService::getLogContent($fileName);
        }
        
        echo $this->templates->render('logs', [
            'logFiles' => $logFiles,
            'selectedFile' => $fileName,
            'logContent' => $logContent
        ]);
    }
}