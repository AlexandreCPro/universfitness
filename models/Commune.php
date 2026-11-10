<?php

/** Table `commune` : les communes de France (liste de référence, en lecture seule). */
class Commune
{
    private static ?PDO $pdo = null;

    private static function pdo(): PDO
    {
        return self::$pdo ??= Database::getPdo();
    }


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

    public static function rechercher(string $texte, int $limite = 10): array
    {
        $texte = trim($texte);

        if ($texte === '') {
            return [];
        }

        $stmt = self::pdo()->prepare(
            'SELECT insee, libelle_commune, codepostal
             FROM commune
             WHERE libelle_commune LIKE :recherche
             ORDER BY libelle_commune
             LIMIT ' . $limite
        );
        $stmt->execute(['recherche' => $texte . '%']);


        return array_map(fn(array $c) => [
            'code'    => $c['insee'],
            'nom'     => $c['libelle_commune'],
            'cp'      => $c['codepostal'],
            'dep'     => '',
            'depCode' => '',
        ], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }


    public static function existe(string $codeInsee): bool
    {
        $stmt = self::pdo()->prepare('SELECT 1 FROM commune WHERE insee = :code LIMIT 1');
        $stmt->execute(['code' => $codeInsee]);

        return $stmt->fetchColumn() !== false;
    }
}
