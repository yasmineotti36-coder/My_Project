<?php
namespace Controllers;

use League\Plates\Engine;
use Helpers\Message;
use Service\PersonnageService;

class PersoController {
    protected Engine $templates;
    private MainController $mainController;
    private PersonnageService $personnageService;
    
    public function __construct() {
        $this->templates = new Engine('Views');
        $this->mainController = new MainController();
        $this->personnageService = new PersonnageService();
    }
    
    public function displayAddPerso(?Message $message = null): void {
        $elementDAO = new \Models\ElementDAO();
        $originDAO = new \Models\OriginDAO();
        $unitclassDAO = new \Models\UnitClassDAO();
        
        $elements = $elementDAO->getAll();
        $origins = $originDAO->getAll();
        $unitclasses = $unitclassDAO->getAll();
        
        echo $this->templates->render('add-perso', [
            'elements' => $elements,
            'origins' => $origins,
            'unitclasses' => $unitclasses,
            'message' => $message
        ]);
    }
    
    public function displayAddElement(?Message $message = null): void {
        echo $this->templates->render('add-element', [
            'message' => $message
        ]);
    }
    
    public function addElement(array $data): void {
        try {
            $type = $data['type'] ?? null;
            $name = $data['name'] ?? null;
            $urlImg = $data['url_img'] ?? '';
            
            if (!$type || !$name) {
                $message = new Message(
                    "Type ou nom manquant.",
                    Message::MESSAGE_COLOR_ERROR,
                    "Erreur"
                );
                $this->displayAddElement($message);
                return;
            }
            
            $success = false;
            switch ($type) {
                case 'element':
                    $elementDAO = new \Models\ElementDAO();
                    $success = $elementDAO->create($name, $urlImg);
                    break;
                case 'origin':
                    $originDAO = new \Models\OriginDAO();
                    $success = $originDAO->create($name, $urlImg);
                    break;
                case 'unitclass':
                    $unitclassDAO = new \Models\UnitClassDAO();
                    $success = $unitclassDAO->create($name, $urlImg);
                    break;
            }
            
            if ($success) {
                \Service\LogService::log("CREATE", "Ajout de $type: $name");
                
                $message = new Message(
                    "L'élément a été ajouté avec succès !",
                    Message::MESSAGE_COLOR_SUCCESS,
                    "Succès"
                );
                $this->mainController->index($message);
            } else {
                $message = new Message(
                    "Erreur lors de l'ajout.",
                    Message::MESSAGE_COLOR_ERROR,
                    "Erreur"
                );
                $this->displayAddElement($message);
            }
            
        } catch (\Exception $e) {
            $message = new Message(
                "Erreur : " . $e->getMessage(),
                Message::MESSAGE_COLOR_ERROR,
                "Erreur"
            );
            $this->displayAddElement($message);
        }
    }
    
    public function addPerso(array $data): void {
        try {
            $data['id'] = uniqid();
            
            // Utiliser le SERVICE
            $success = $this->personnageService->createPersonnage($data);
            
            if ($success) {
                \Service\LogService::log("CREATE", "Ajout du personnage: " . $data['name']);
                
                $message = new Message(
                    "Le personnage a été ajouté avec succès !",
                    Message::MESSAGE_COLOR_SUCCESS,
                    "Succès"
                );
                $this->mainController->index($message);
            } else {
                $message = new Message(
                    "Erreur lors de l'ajout du personnage.",
                    Message::MESSAGE_COLOR_ERROR,
                    "Erreur"
                );
                $this->mainController->index($message);
            }
            
        } catch (\Exception $e) {
            $message = new Message(
                "Erreur : " . $e->getMessage(),
                Message::MESSAGE_COLOR_ERROR,
                "Erreur"
            );
            $this->mainController->index($message);
        }
    }
    
    public function deletePersoAndIndex(string $id): void {
        if (empty($id)) {
            $message = new Message(
                "ID manquant pour la suppression.",
                Message::MESSAGE_COLOR_ERROR,
                "Erreur"
            );
            $this->mainController->index($message);
            return;
        }
        
        try {
            // Utiliser le SERVICE
            $success = $this->personnageService->deletePersonnage($id);
            
            if ($success) {
                \Service\LogService::log("DELETE", "Suppression du personnage ID: $id");
                
                $message = new Message(
                    "Le personnage a été supprimé avec succès !",
                    Message::MESSAGE_COLOR_SUCCESS,
                    "Succès"
                );
                $this->mainController->index($message);
            } else {
                $message = new Message(
                    "Erreur lors de la suppression.",
                    Message::MESSAGE_COLOR_ERROR,
                    "Erreur"
                );
                $this->mainController->index($message);
            }
        } catch (\Exception $e) {
            $message = new Message(
                "Erreur : " . $e->getMessage(),
                Message::MESSAGE_COLOR_ERROR,
                "Erreur"
            );
            $this->mainController->index($message);
        }
    }
    
    public function displayEditPerso(string $id, ?Message $message = null): void {
        try {
            // Utiliser le SERVICE
            $personnage = $this->personnageService->getPersonnageById($id);
            
            if (!$personnage) {
                $message = new Message(
                    "Personnage introuvable.",
                    Message::MESSAGE_COLOR_ERROR,
                    "Erreur"
                );
                $this->mainController->index($message);
                return;
            }
            
            $elementDAO = new \Models\ElementDAO();
            $originDAO = new \Models\OriginDAO();
            $unitclassDAO = new \Models\UnitClassDAO();
            
            echo $this->templates->render('add-perso', [
                'elements' => $elementDAO->getAll(),
                'origins' => $originDAO->getAll(),
                'unitclasses' => $unitclassDAO->getAll(),
                'personnage' => $personnage,
                'message' => $message,
                'isEdit' => true
            ]);
        } catch (\Exception $e) {
            $message = new Message(
                "Erreur : " . $e->getMessage(),
                Message::MESSAGE_COLOR_ERROR,
                "Erreur"
            );
            $this->mainController->index($message);
        }
    }
    
    public function editPersoAndIndex(array $data): void {
        try {
            // Utiliser le SERVICE
            $success = $this->personnageService->updatePersonnage($data);
            
            if ($success) {
                \Service\LogService::log("UPDATE", "Modification du personnage: " . $data['name']);
                
                $message = new Message(
                    "Le personnage a été modifié avec succès !",
                    Message::MESSAGE_COLOR_SUCCESS,
                    "Succès"
                );
                $this->mainController->index($message);
            } else {
                $message = new Message(
                    "Erreur lors de la modification.",
                    Message::MESSAGE_COLOR_ERROR,
                    "Erreur"
                );
                $this->mainController->index($message);
            }
        } catch (\Exception $e) {
            $message = new Message(
                "Erreur : " . $e->getMessage(),
                Message::MESSAGE_COLOR_ERROR,
                "Erreur"
            );
            $this->mainController->index($message);
        }
    }
}