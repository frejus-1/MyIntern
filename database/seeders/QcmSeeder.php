<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Support\Facades\DB;

class QcmSeeder extends Seeder
{

    public function run(): void
    {
        $data = $this->data();

        foreach ($data as $niveau => $techs) {
            foreach ($techs as $tech => $questions) {
                foreach ($questions as $q) {

                    $question = Question::create([
                        'question' => $q['q'],
                        'niveau' => $niveau,
                        'technologie' => $tech,
                        'difficulty' => $q['difficulty']
                    ]);

                    foreach ($q['a'] as $ans) {
                        Answer::create([
                            'question_id' => $question->id,
                            'answer' => $ans[0],
                            'is_correct' => $ans[1],
                        ]);
                    }
                }
            }
        }
    }
   private function data()
    {
        return [

        // 🟢 L1 - FACILE (20 QUESTIONS MIXTES)
'Première année' => [

'HTML' => [
$this->q('Tu veux afficher une image sur une page web avec une source dynamique venant d’un serveur. Quelle balise HTML est correcte ET valide ?', 'easy', [
'<img src="image.jpg">', true,
'<image src="image.jpg">', false,
'<img href="image.jpg">', false,
'<src img="image.jpg">', false
]),

$this->q('Quelle balise HTML est la plus appropriée pour créer un lien cliquable vers une autre page web ?', 'easy', [
'<a href="page.html">', true,
'<link href="page.html">', false,
'<url href="page.html">', false,
'<redirect page="page.html">', false
]),

$this->q('Dans un document HTML, quelle est la bonne pratique pour structurer un titre principal visible par les moteurs de recherche ?', 'easy', [
'<h1>', true,
'<title>', false,
'<meta>', false,
'<header>', false
]),

$this->q('Quel attribut HTML permet de fournir une description alternative pour une image (important pour accessibilité et SEO) ?', 'easy', [
'alt', true,
'title', false,
'description', false,
'name', false
]),

$this->q('Quel est le bon emplacement pour inclure un fichier CSS externe dans une page HTML ?', 'easy', [
'Dans <head>', true,
'Dans <body>', false,
'Dans <footer>', false,
'Dans <script>', false
]),
],

'CSS' => [
$this->q('Tu veux centrer horizontalement un texte dans une div. Quelle propriété CSS est la plus adaptée ?', 'easy', [
'text-align: center', true,
'align: center', false,
'center: text', false,
'position: center', false
]),

$this->q('Quelle propriété CSS permet de changer la couleur du texte sans affecter le fond ?', 'easy', [
'color', true,
'background-color', false,
'font-color', false,
'text-style', false
]),

$this->q('Tu veux ajouter un espace extérieur autour d’un élément HTML. Quelle propriété dois-tu utiliser ?', 'easy', [
'margin', true,
'padding', false,
'spacing', false,
'border', false
]),

$this->q('Quelle propriété CSS permet de rendre un élément invisible tout en gardant son espace ?', 'easy', [
'visibility: hidden', true,
'display: none', false,
'opacity: 0', false,
'hidden: true', false
]),

$this->q('Quelle unité CSS est relative à la taille de la police du parent ?', 'easy', [
'em', true,
'px', false,
'cm', false,
'pt', false
]),
],

'JS' => [
$this->q('Que va afficher ce code JavaScript : console.log(typeof 10); ?', 'easy', [
'number', true,
'string', false,
'int', false,
'undefined', false
]),

$this->q('Quel sera le résultat : console.log(5 + "5"); ?', 'easy', [
'55', true,
'10', false,
'undefined', false,
'erreur', false
]),

$this->q('Quel mot-clé permet de déclarer une variable avec portée bloc ?', 'easy', [
'let', true,
'var', false,
'constante', false,
'int', false
]),

$this->q('Quel sera le résultat : console.log(2 == "2"); ?', 'easy', [
'true', true,
'false', false,
'erreur', false,
'undefined', false
]),

$this->q('Quel événement JavaScript est déclenché lorsqu’un utilisateur clique sur un bouton ?', 'easy', [
'click', true,
'hover', false,
'change', false,
'focus', false
]),
],

'MySQL' => [
$this->q('Quelle requête SQL permet de récupérer toutes les lignes d’une table users ?', 'easy', [
'SELECT * FROM users', true,
'GET users', false,
'FETCH users', false,
'SHOW users', false
]),

$this->q('Quelle requête SQL permet d’ajouter une nouvelle ligne ?', 'easy', [
'INSERT INTO', true,
'ADD ROW', false,
'CREATE DATA', false,
'UPDATE', false
]),

$this->q('Quel mot-clé permet de supprimer des données ?', 'easy', [
'DELETE', true,
'REMOVE', false,
'DROP', false,
'CLEAR', false
]),

$this->q('Quelle clause permet de filtrer les résultats ?', 'easy', [
'WHERE', true,
'FILTER', false,
'SORT', false,
'GROUP', false
]),

$this->q('Que fait DROP TABLE ?', 'easy', [
'Supprime la table', true,
'Vide la table', false,
'Modifie la table', false,
'Ajoute colonne', false
]),
],

],
// 🟡 L2 - INTERMÉDIAIRE (20 QUESTIONS)
'Deuxième année' => [

'PHP' => [
$this->q('Que va afficher ce code : echo 5 . 5; ?', 'medium', [
'55', true,
'10', false,
'erreur', false,
'null', false
]),

$this->q('Quelle différence principale entre include et require en PHP ?', 'medium', [
'require stop si erreur', true,
'include stop script', false,
'identiques', false,
'require supprime fichier', false
]),

$this->q('Quelle variable globale contient les données POST ?', 'medium', [
'$_POST', true,
'$_GET', false,
'$POST', false,
'$_DATA', false
]),

$this->q('Que fait isset() ?', 'medium', [
'Vérifie existence variable', true,
'Crée variable', false,
'Supprime variable', false,
'Affiche variable', false
]),

$this->q('Quel sera le résultat : echo true + true;', 'medium', [
'2', true,
'true', false,
'1', false,
'erreur', false
]),
],

'Laravel' => [
$this->q('Quel est le rôle d’un middleware dans Laravel ?', 'medium', [
'Filtrer requêtes HTTP', true,
'Créer tables', false,
'Afficher vues', false,
'Compiler CSS', false
]),

$this->q('Quelle commande lance serveur Laravel ?', 'medium', [
'php artisan serve', true,
'php run', false,
'laravel start', false,
'serve php', false
]),

$this->q('Blade sert à ?', 'medium', [
'Template moteur', true,
'DB', false,
'API', false,
'JS', false
]),

$this->q('Que fait Route::post() ?', 'medium', [
'Gère requête POST', true,
'GET', false,
'DELETE', false,
'PUT', false
]),

$this->q('Quel dossier contient les vues ?', 'medium', [
'resources/views', true,
'app/views', false,
'public/views', false,
'storage/views', false
]),
],

'JavaScript' => [
$this->q('Que retourne typeof null ?', 'medium', [
'object', true,
'null', false,
'undefined', false,
'string', false
]),

$this->q('Que fait JSON.stringify() ?', 'medium', [
'Convertit objet en JSON', true,
'Parse JSON', false,
'Delete JSON', false,
'Créer API', false
]),

$this->q('Différence entre var et let ?', 'medium', [
'let = bloc', true,
'var = bloc', false,
'identiques', false,
'let global', false
]),

$this->q('Que fait setTimeout ?', 'medium', [
'Exécute après délai', true,
'Boucle', false,
'Condition', false,
'Stop script', false
]),

$this->q('Que retourne [] == false ?', 'medium', [
'true', true,
'false', false,
'erreur', false,
'undefined', false
]),
],

'MySQL' => [
$this->q('Que fait INNER JOIN ?', 'medium', [
'Intersection tables', true,
'Union tables', false,
'Delete', false,
'Insert', false
]),

$this->q('Que fait ORDER BY ?', 'medium', [
'Trier résultats', true,
'Filtrer', false,
'Ajouter', false,
'Supprimer', false
]),

$this->q('Que fait GROUP BY ?', 'medium', [
'Regrouper données', true,
'Delete', false,
'Insert', false,
'Sort', false
]),

$this->q('Que fait COUNT(*) ?', 'medium', [
'Compter lignes', true,
'Delete lignes', false,
'Créer table', false,
'Modifier DB', false
]),

$this->q('Que fait LIMIT ?', 'medium', [
'Limiter résultats', true,
'Delete', false,
'Join', false,
'Group', false
]),
],

],
'Troisième année' => [

'Laravel' => [
$this->q('Pourquoi utiliser une Queue dans Laravel ?', 'hard', [
'Tâches async', true,
'Afficher vues', false,
'Créer DB', false,
'CSS', false
]),

$this->q('Service Container sert à ?', 'hard', [
'Injection dépendances', true,
'Stocker données', false,
'Compiler CSS', false,
'Créer routes', false
]),

$this->q('Que fait cache() ?', 'hard', [
'Stockage temporaire', true,
'Delete DB', false,
'Créer table', false,
'API', false
]),

$this->q('Eloquent est ?', 'hard', [
'ORM', true,
'Framework JS', false,
'DB', false,
'Serveur', false
]),

$this->q('Migration rollback ?', 'hard', [
'Annule migration', true,
'Crée table', false,
'Delete DB', false,
'Insert', false
]),
],

'JavaScript' => [
$this->q('Que représente "this" ?', 'hard', [
'Contexte', true,
'Variable globale', false,
'Constante', false,
'Fonction', false
]),

$this->q('Promise sert à ?', 'hard', [
'Async', true,
'Loop', false,
'Condition', false,
'Event', false
]),

$this->q('Closure ?', 'hard', [
'Fonction avec scope', true,
'Loop', false,
'Objet', false,
'Classe', false
]),

$this->q('Event bubbling ?', 'hard', [
'Propagation', true,
'Stop', false,
'Loop', false,
'Async', false
]),

$this->q('async/await ?', 'hard', [
'Simplifie async', true,
'Loop', false,
'Condition', false,
'Event', false
]),
],

'Architecture' => [
$this->q('MVC signifie ?', 'hard', [
'Model View Controller', true,
'Multi View Code', false,
'Main Variable Class', false,
'None', false
]),

$this->q('API REST ?', 'hard', [
'Communication client-serveur', true,
'DB', false,
'CSS', false,
'HTML', false
]),

$this->q('Stateless ?', 'hard', [
'Pas de session', true,
'Stock données', false,
'Cache', false,
'Loop', false
]),

$this->q('JWT ?', 'hard', [
'Token auth', true,
'DB', false,
'Framework', false,
'Langage', false
]),

$this->q('SOLID ?', 'hard', [
'Principes OOP', true,
'Framework', false,
'DB', false,
'API', false
]),
],

'MySQL' => [
$this->q('Index ?', 'hard', [
'Accélère requêtes', true,
'Delete données', false,
'Créer table', false,
'Modifier serveur', false
]),

$this->q('Transaction ?', 'hard', [
'Opérations atomiques', true,
'Lecture seule', false,
'Delete DB', false,
'Index', false
]),

$this->q('ACID ?', 'hard', [
'Propriétés DB', true,
'Langage', false,
'Framework', false,
'API', false
]),

$this->q('INNER JOIN ?', 'hard', [
'Intersection', true,
'Union', false,
'Delete', false,
'Insert', false
]),

$this->q('LEFT JOIN ?', 'hard', [
'Tout gauche + match', true,
'Intersection', false,
'Delete', false,
'Update', false
]),
],

],
        ];
    }

    private function q($question, $difficulty, $answers)
    {
        return [
            'q' => $question,
            'difficulty' => $difficulty,
            'a' => [
                [$answers[0], $answers[1]],
                [$answers[2], $answers[3]],
                [$answers[4], $answers[5]],
                [$answers[6], $answers[7]],
            ]
        ];
    }
}