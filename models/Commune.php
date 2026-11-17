<?php

/** Table `commune` : les communes de France (liste de référence, en lecture seule). */
class Commune
{
    private static ?PDO $pdo = null;

    private static function pdo(): PDO
    {
        return self::$pdo ??= Database::getPdo();
    }


    /**
     * Met un texte sous la forme stockée dans NomRecherche_Com :
     * minuscules, sans accents, et tout ce qui n'est ni lettre ni chiffre devient "-".
     * "Château Chinon" => "chateau-chinon", "L'Abergement" => "l-abergement"
     */
    public static function normaliser(string $texte): string
    {
        $texte = mb_strtolower(trim($texte), 'UTF-8');

        $texte = strtr($texte, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a', 'å' => 'a',
            'ç' => 'c',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'í' => 'i', 'ì' => 'i',
            'ô' => 'o', 'ö' => 'o', 'ó' => 'o', 'ò' => 'o', 'õ' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ú' => 'u',
            'ÿ' => 'y', 'ñ' => 'n', 'œ' => 'oe', 'æ' => 'ae',
        ]);

        return ltrim(preg_replace('/[^a-z0-9]+/', '-', $texte), '-');
    }


    /**
     * Communes dont le nom commence par $texte, les plus peuplées d'abord.
     * Même principe que recherche_clients.php du prof : LIKE 'texte%' + LIMIT.
     */
    public static function rechercher(string $texte, int $limite = 10): array
    {
        $recherche = self::normaliser($texte);

        if ($recherche === '') {
            return [];
        }


        // $recherche ne contient que a-z, 0-9 et "-" : pas de % ni _ à échapper
        $stmt = self::pdo()->prepare(
            'SELECT Code_Insee, Nom_Com, CodePostal_Com, Dep_Code, Dep_Nom
             FROM commune
             WHERE NomRecherche_Com LIKE :recherche
             ORDER BY Population_Com DESC, Nom_Com
             LIMIT ' . $limite
        );
        $stmt->execute(['recherche' => $recherche . '%']);


        return array_map(fn(array $c) => [
            'code'    => $c['Code_Insee'],
            'nom'     => $c['Nom_Com'],
            'cp'      => $c['CodePostal_Com'],
            'dep'     => $c['Dep_Nom'],
            'depCode' => $c['Dep_Code'],
        ], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }


    public static function existe(string $codeInsee): bool
    {
        $stmt = self::pdo()->prepare('SELECT 1 FROM commune WHERE Code_Insee = :code LIMIT 1');
        $stmt->execute(['code' => $codeInsee]);

        return $stmt->fetchColumn() !== false;
    }
}
