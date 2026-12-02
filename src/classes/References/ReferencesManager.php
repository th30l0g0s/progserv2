<?php

namespace References;

require_once __DIR__ . '/../../utils/autoloader.php';

use Database;

/**
 * Lecture des tables de référence (listes fixes) :
 * `cantons`, `access_types`, `accommodation_types` et `amenities`.
 */
class ReferencesManager implements ReferencesManagerInterface {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    // Renvoie les cantons triés par nom, sous la forme [code => nom]
    // Ex. : ['AG' => 'Argovie', 'AI' => 'Appenzell Rhodes-Intérieures', ...]
    public function getCantons(): array {
        $sql = "SELECT code, name FROM cantons ORDER BY name ASC";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $cantons = [];

        foreach ($rows as $row) {
            $cantons[$row['code']] = $row['name'];
        }

        return $cantons;
    }

    // Renvoie les types d'accès sous la forme [id => code]
    // Ex. : [1 => 'paved', 2 => 'track', 3 => 'trail']
    public function getAccessTypeCodes(): array {
        return $this->getCodesFromTable("access_types");
    }

    // Renvoie les types d'hébergement sous la forme [id => code]
    public function getAccommodationTypeCodes(): array {
        return $this->getCodesFromTable("accommodation_types");
    }

    // Renvoie les équipements sous la forme [id => code]
    public function getAmenityCodes(): array {
        return $this->getCodesFromTable("amenities");
    }

    // Lit une table de référence (colonnes `id` et `code`).
    // Le nom de la table n'est jamais une saisie de l'utilisateur : il est écrit
    // en dur dans les trois méthodes ci-dessus (pas de risque d'injection SQL).
    private function getCodesFromTable(string $table): array {
        $sql = "SELECT id, code FROM $table ORDER BY id ASC";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $codes = [];

        foreach ($rows as $row) {
            $codes[$row['id']] = $row['code'];
        }

        return $codes;
    }
}
