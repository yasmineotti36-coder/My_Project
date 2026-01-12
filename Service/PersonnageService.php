<?php

namespace Service;

use Models\PersonnageDAO;
use Models\ElementDAO;
use Models\OriginDAO;
use Models\UnitClassDAO;
use Models\Personnage;
use Models\Element;
use Models\Origin;
use Models\UnitClass;

class PersonnageService {
    private PersonnageDAO $personnageDAO;
    private ElementDAO $elementDAO;
    private OriginDAO $originDAO;
    private UnitClassDAO $unitClassDAO;
    
    public function __construct() {
        $this->personnageDAO = new PersonnageDAO();
        $this->elementDAO = new ElementDAO();
        $this->originDAO = new OriginDAO();
        $this->unitClassDAO = new UnitClassDAO();
    }
    
    /**
     * Récupère tous les personnages et les transforme en objets Personnage complets
     */
    public function getAllPersonnages(): array {
    $personnagesData = $this->personnageDAO->getAll();
    $personnages = [];
    
    foreach ($personnagesData as $data) {
        $personnages[] = $this->buildPersonnage($data);
    }
    
    return $personnages;
}
    
    /**
     * Récupère un personnage par ID et le transforme en objet Personnage complet
     */
    public function getPersonnageById(string $id): ?Personnage {
        $data = $this->personnageDAO->getByID($id);
        
        if (!$data) {
            return null;
        }
        
        return $this->buildPersonnage($data);
    }
    
    /**
     * Construit un objet Personnage complet avec ses relations
     */
    private function buildPersonnage(array $data): Personnage {
        // Créer l'objet Element
        $element = null;
        if (!empty($data['element'])) {
            $elementData = $this->elementDAO->getByID($data['element']);
            if ($elementData) {
                $element = new Element(
                    $elementData['id'],
                    $elementData['name'],
                    $elementData['url_img']
                );
            }
        }
        
        // Créer l'objet UnitClass
        $unitClass = null;
        if (!empty($data['unitclass'])) {
            $unitClassData = $this->unitClassDAO->getByID($data['unitclass']);
            if ($unitClassData) {
                $unitClass = new UnitClass(
                    $unitClassData['id'],
                    $unitClassData['name'],
                    $unitClassData['url_img']
                );
            }
        }
        
        // Créer l'objet Origin
        $origin = null;
        if (!empty($data['origin'])) {
            $originData = $this->originDAO->getByID($data['origin']);
            if ($originData) {
                $origin = new Origin(
                    $originData['id'],
                    $originData['name'],
                    $originData['url_img']
                );
            }
        }
        
        // Créer et retourner l'objet Personnage complet
        return new Personnage(
            $data['id'],
            $data['name'],
            $element,
            $unitClass,
            $data['rarity'],
            $origin,
            $data['url_img']
        );
    }
    
    /**
     * Crée un personnage
     */
    public function createPersonnage(array $data): bool {
        return $this->personnageDAO->createPersonnage($data);
    }
    
    /**
     * Met à jour un personnage
     */
    public function updatePersonnage(array $data): bool {
        return $this->personnageDAO->updatePersonnage($data);
    }
    
    /**
     * Supprime un personnage
     */
    public function deletePersonnage(string $id): bool {
        return $this->personnageDAO->deletePersonnage($id);
    }
}