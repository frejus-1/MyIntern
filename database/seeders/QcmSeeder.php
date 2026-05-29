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

            // 🟢 L1 - FACILE
            'Première année' => [

                'HTML' => [
                    // correct = pos 1
                    $this->q('Quelle balise HTML permet d\'afficher une image sur une page web ?', 'easy', [
                        '<img src="image.jpg">',
                        true,
                        '<image src="image.jpg">',
                        false,
                        '<photo src="image.jpg">',
                        false,
                        '<src img="image.jpg">',
                        false
                    ]),
                    // correct = pos 2
                    $this->q('Quelle balise crée un lien cliquable vers une autre page web ?', 'easy', [
                        '<link href="page.html">',
                        false,
                        '<a href="page.html">Cliquez</a>',
                        true,
                        '<url href="page.html">',
                        false,
                        '<button href="page.html">',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Quelle balise représente le titre principal d\'une page, important pour le SEO ?', 'easy', [
                        '<title>',
                        false,
                        '<header>',
                        false,
                        '<h1>',
                        true,
                        '<heading>',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Quel attribut fournit une description alternative à une image pour l\'accessibilité ?', 'easy', [
                        'title',
                        false,
                        'description',
                        false,
                        'name',
                        false,
                        'alt',
                        true
                    ]),
                    // correct = pos 5
                    $this->q('Dans quelle section d\'une page HTML place-t-on le lien vers un fichier CSS externe ?', 'easy', [
                        '<body>',
                        false,
                        '<head>',
                        true,
                        '<footer>',
                        false,
                        '<script>',
                        false
                    ]),
                ],

                'CSS' => [
                    // correct = pos 3
                    $this->q('Quelle propriété CSS permet de centrer un texte horizontalement dans son conteneur ?', 'easy', [
                        'align: center',
                        false,
                        'center: text',
                        false,
                        'text-align: center',
                        true,
                        'position: center',
                        false
                    ]),
                    // correct = pos 1
                    $this->q('Quelle propriété CSS change uniquement la couleur du texte ?', 'easy', [
                        'color',
                        true,
                        'background-color',
                        false,
                        'font-color',
                        false,
                        'text-color',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Quelle propriété CSS ajoute un espace extérieur autour d\'un élément HTML ?', 'easy', [
                        'padding',
                        false,
                        'spacing',
                        false,
                        'border',
                        false,
                        'margin',
                        true
                    ]),
                    // correct = pos 2
                    $this->q('Comment rendre un élément invisible tout en conservant l\'espace qu\'il occupe dans la page ?', 'easy', [
                        'display: none',
                        false,
                        'visibility: hidden',
                        true,
                        'hidden: true',
                        false,
                        'opacity: hidden',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Quelle unité CSS est relative à la taille de police de l\'élément parent ?', 'easy', [
                        'px',
                        false,
                        'rem',
                        false,
                        'em',
                        true,
                        'vw',
                        false
                    ]),
                ],

                'JS' => [
                    // correct = pos 2
                    $this->q('Que va afficher ce code : console.log(typeof 42); ?', 'easy', [
                        'string',
                        false,
                        'number',
                        true,
                        'int',
                        false,
                        'undefined',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Quel est le résultat de : console.log(5 + "3"); ?', 'easy', [
                        '8',
                        false,
                        'NaN',
                        false,
                        'erreur',
                        false,
                        '"53"',
                        true
                    ]),
                    // correct = pos 1
                    $this->q('Quel mot-clé déclare une variable dont la portée est limitée au bloc courant ?', 'easy', [
                        'let',
                        true,
                        'var',
                        false,
                        'define',
                        false,
                        'int',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Que retourne console.log(2 == "2"); en JavaScript ?', 'easy', [
                        'false',
                        false,
                        'erreur',
                        false,
                        'true',
                        true,
                        'undefined',
                        false
                    ]),
                    // correct = pos 2
                    $this->q('Quel événement JavaScript se déclenche quand l\'utilisateur clique sur un élément ?', 'easy', [
                        'hover',
                        false,
                        'click',
                        true,
                        'change',
                        false,
                        'keydown',
                        false
                    ]),
                ],

                'MySQL' => [
                    // correct = pos 1
                    $this->q('Quelle requête SQL récupère toutes les colonnes de tous les enregistrements d\'une table "users" ?', 'easy', [
                        'SELECT * FROM users',
                        true,
                        'GET ALL FROM users',
                        false,
                        'FETCH users',
                        false,
                        'SHOW users',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Quelle instruction SQL insère un nouvel enregistrement dans une table ?', 'easy', [
                        'ADD ROW INTO',
                        false,
                        'CREATE DATA',
                        false,
                        'INSERT INTO',
                        true,
                        'UPDATE INTO',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Quel mot-clé SQL supprime des enregistrements d\'une table ?', 'easy', [
                        'REMOVE',
                        false,
                        'ERASE',
                        false,
                        'CLEAR',
                        false,
                        'DELETE',
                        true
                    ]),
                    // correct = pos 2
                    $this->q('Quelle clause SQL filtre les résultats selon une condition ?', 'easy', [
                        'FILTER',
                        false,
                        'WHERE',
                        true,
                        'HAVING',
                        false,
                        'SORT',
                        false
                    ]),
                    // correct = pos 1
                    $this->q('Que fait l\'instruction "DROP TABLE users" en SQL ?', 'easy', [
                        'Supprime définitivement la table et toutes ses données',
                        true,
                        'Vide uniquement les données sans supprimer la structure',
                        false,
                        'Renomme la table users',
                        false,
                        'Crée une copie de sauvegarde de la table',
                        false
                    ]),
                ],

            ],

            // 🟡 L2 - INTERMÉDIAIRE
            'Deuxième année' => [

                'PHP' => [
                    // correct = pos 2
                    $this->q('Que va afficher ce code PHP : echo 5 . 5; ?', 'medium', [
                        '10',
                        false,
                        '55',
                        true,
                        'erreur',
                        false,
                        'null',
                        false
                    ]),
                    // correct = pos 1
                    $this->q('Quelle est la différence principale entre "include" et "require" en PHP ?', 'medium', [
                        'require arrête le script en cas d\'erreur, include génère seulement un avertissement',
                        true,
                        'include arrête le script, require génère un avertissement',
                        false,
                        'Les deux sont identiques, seul le nom diffère',
                        false,
                        'require vérifie la syntaxe avant l\'exécution',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Quelle superglobale PHP contient les données envoyées via un formulaire en méthode POST ?', 'medium', [
                        '$_GET',
                        false,
                        '$POST',
                        false,
                        '$_REQUEST',
                        false,
                        '$_POST',
                        true
                    ]),
                    // correct = pos 3
                    $this->q('Que fait la fonction isset() en PHP ?', 'medium', [
                        'Crée une variable si elle n\'existe pas',
                        false,
                        'Supprime une variable de la mémoire',
                        false,
                        'Vérifie si une variable est définie et n\'est pas null',
                        true,
                        'Affiche la valeur d\'une variable',
                        false
                    ]),
                    // correct = pos 2
                    $this->q('Quel sera le résultat de : echo true + true; en PHP ?', 'medium', [
                        'true',
                        false,
                        '2',
                        true,
                        '1',
                        false,
                        'erreur',
                        false
                    ]),
                ],

                'Laravel' => [
                    // correct = pos 3
                    $this->q('Quel est le rôle principal d\'un middleware dans Laravel ?', 'medium', [
                        'Générer les migrations de base de données',
                        false,
                        'Compiler les fichiers CSS et JS',
                        false,
                        'Intercepter et filtrer les requêtes HTTP avant qu\'elles atteignent le contrôleur',
                        true,
                        'Gérer l\'affichage des templates Blade',
                        false
                    ]),
                    // correct = pos 1
                    $this->q('Quelle commande Artisan démarre le serveur de développement Laravel ?', 'medium', [
                        'php artisan serve',
                        true,
                        'php artisan run',
                        false,
                        'laravel start',
                        false,
                        'php serve artisan',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Quel est le rôle du moteur de templates Blade dans Laravel ?', 'medium', [
                        'Gérer les connexions à la base de données',
                        false,
                        'Créer et exécuter des migrations',
                        false,
                        'Envoyer des requêtes vers des APIs externes',
                        false,
                        'Écrire du PHP dans les vues avec une syntaxe simplifiée',
                        true
                    ]),
                    // correct = pos 2
                    $this->q('Que fait Route::post(\'/login\', [AuthController::class, \'login\']); dans Laravel ?', 'medium', [
                        'Définit une route GET vers /login',
                        false,
                        'Définit une route POST qui appelle la méthode login du contrôleur',
                        true,
                        'Supprime la route /login existante',
                        false,
                        'Redirige toutes les requêtes vers /login',
                        false
                    ]),
                    // correct = pos 1
                    $this->q('Dans quelle arborescence se trouvent les fichiers de vues Blade dans Laravel ?', 'medium', [
                        'resources/views',
                        true,
                        'app/views',
                        false,
                        'public/views',
                        false,
                        'storage/views',
                        false
                    ]),
                ],

                'JavaScript' => [
                    // correct = pos 4
                    $this->q('Que retourne typeof null en JavaScript ?', 'medium', [
                        'null',
                        false,
                        'undefined',
                        false,
                        'boolean',
                        false,
                        'object',
                        true
                    ]),
                    // correct = pos 1
                    $this->q('Que fait JSON.stringify() en JavaScript ?', 'medium', [
                        'Convertit un objet JavaScript en chaîne JSON',
                        true,
                        'Parse une chaîne JSON en objet JavaScript',
                        false,
                        'Supprime des propriétés d\'un objet JSON',
                        false,
                        'Valide le format d\'une chaîne JSON',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Quelle est la différence principale entre var et let en JavaScript ?', 'medium', [
                        'var a une portée de bloc, let a une portée de fonction',
                        false,
                        'var et let sont identiques depuis ES6',
                        false,
                        'let a une portée de bloc, var a une portée de fonction ou globale',
                        true,
                        'let ne peut pas être réassigné après déclaration',
                        false
                    ]),
                    // correct = pos 2
                    $this->q('Que fait la fonction setTimeout(fn, 2000) en JavaScript ?', 'medium', [
                        'Répète fn toutes les 2 secondes indéfiniment',
                        false,
                        'Exécute fn une seule fois après 2000 millisecondes',
                        true,
                        'Bloque l\'exécution du script pendant 2 secondes',
                        false,
                        'Annule fn si elle dure plus de 2 secondes',
                        false
                    ]),
                    // correct = pos 1
                    $this->q('Que retourne [] == false en JavaScript ?', 'medium', [
                        'true, car un tableau vide est converti en 0 lors de la comparaison abstraite',
                        true,
                        'false, car un tableau est toujours truthy',
                        false,
                        'erreur de type',
                        false,
                        'undefined',
                        false
                    ]),
                ],

                'MySQL' => [
                    // correct = pos 2
                    $this->q('Que fait INNER JOIN entre deux tables dans une requête SQL ?', 'medium', [
                        'Retourne toutes les lignes de la table gauche même sans correspondance',
                        false,
                        'Retourne uniquement les lignes ayant une correspondance dans les deux tables',
                        true,
                        'Fusionne les deux tables en une seule définitivement',
                        false,
                        'Supprime les doublons entre les deux tables',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Quel est le rôle de la clause ORDER BY dans une requête SQL ?', 'medium', [
                        'Filtrer les résultats selon une condition',
                        false,
                        'Regrouper les lignes par valeur identique',
                        false,
                        'Limiter le nombre de résultats retournés',
                        false,
                        'Trier les résultats selon une ou plusieurs colonnes',
                        true
                    ]),
                    // correct = pos 1
                    $this->q('Que fait la clause GROUP BY dans une requête SQL ?', 'medium', [
                        'Regroupe les lignes ayant la même valeur pour permettre des agrégations',
                        true,
                        'Supprime les doublons dans les résultats',
                        false,
                        'Trie les résultats par ordre alphabétique',
                        false,
                        'Crée un index sur une colonne',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Que retourne COUNT(*) dans une requête SQL ?', 'medium', [
                        'La somme des valeurs d\'une colonne',
                        false,
                        'Le nombre de colonnes de la table',
                        false,
                        'Le nombre total de lignes retournées par la requête',
                        true,
                        'La valeur maximale d\'une colonne',
                        false
                    ]),
                    // correct = pos 2
                    $this->q('À quoi sert la clause LIMIT dans une requête SQL ?', 'medium', [
                        'Filtrer les lignes selon une condition',
                        false,
                        'Restreindre le nombre de lignes retournées par la requête',
                        true,
                        'Regrouper les résultats identiques',
                        false,
                        'Trier les résultats dans un ordre précis',
                        false
                    ]),
                ],

            ],

            // 🔴 L3 - DIFFICILE
            'Troisième année' => [

                'Laravel' => [
                    // correct = pos 3
                    $this->q('Pourquoi utiliser les Queues (files d\'attente) dans une application Laravel ?', 'hard', [
                        'Pour accélérer le rendu des vues Blade',
                        false,
                        'Pour gérer la pagination des résultats Eloquent',
                        false,
                        'Pour exécuter des tâches longues en arrière-plan sans bloquer la réponse HTTP',
                        true,
                        'Pour mettre en cache les requêtes SQL fréquentes',
                        false
                    ]),
                    // correct = pos 1
                    $this->q('Quel est le rôle principal du Service Container dans Laravel ?', 'hard', [
                        'Gérer l\'injection de dépendances et la résolution automatique des classes',
                        true,
                        'Stocker les données de session entre les requêtes',
                        false,
                        'Compiler et minifier les assets CSS et JS',
                        false,
                        'Créer et gérer les routes de l\'application',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Que permet de faire la façade Cache dans Laravel ?', 'hard', [
                        'Supprimer les enregistrements expirés de la base de données',
                        false,
                        'Créer une table dédiée aux données temporaires',
                        false,
                        'Compresser les réponses HTTP pour améliorer les performances',
                        false,
                        'Stocker et récupérer des données temporaires pour éviter des calculs répétitifs',
                        true
                    ]),
                    // correct = pos 2
                    $this->q('Qu\'est-ce qu\'Eloquent dans Laravel ?', 'hard', [
                        'Un moteur de templates pour les vues',
                        false,
                        'Un ORM qui associe chaque table de la base à un modèle PHP',
                        true,
                        'Un système de gestion des files de messages',
                        false,
                        'Un outil de débogage intégré à Laravel',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Que fait la commande php artisan migrate:rollback dans Laravel ?', 'hard', [
                        'Supprime définitivement toutes les tables de la base de données',
                        false,
                        'Crée une nouvelle migration vide pour la prochaine étape',
                        false,
                        'Annule le dernier lot de migrations exécutées',
                        true,
                        'Insère des données de test via les seeders',
                        false
                    ]),
                ],

                'JavaScript' => [
                    // correct = pos 4
                    $this->q('Que représente "this" dans une méthode d\'un objet en JavaScript ?', 'hard', [
                        'Une référence à la variable globale window',
                        false,
                        'Une copie de l\'objet au moment de sa création',
                        false,
                        'La fonction elle-même, accessible récursivement',
                        false,
                        'Le contexte d\'exécution, soit l\'objet qui a appelé la méthode',
                        true
                    ]),
                    // correct = pos 1
                    $this->q('À quoi servent les Promises en JavaScript ?', 'hard', [
                        'Gérer des opérations asynchrones et leurs résultats futurs (succès ou échec)',
                        true,
                        'Créer des boucles infinies de manière optimisée',
                        false,
                        'Définir des constantes immuables dans un module',
                        false,
                        'Déclencher des événements sur des éléments du DOM',
                        false
                    ]),
                    // correct = pos 2
                    $this->q('Qu\'est-ce qu\'une closure (fermeture) en JavaScript ?', 'hard', [
                        'Une boucle qui s\'arrête automatiquement après un délai',
                        false,
                        'Une fonction qui capture et mémorise les variables de son scope lexical',
                        true,
                        'Un objet immuable créé avec Object.freeze()',
                        false,
                        'Une classe dont le constructeur est privé',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Qu\'est-ce que l\'event bubbling en JavaScript ?', 'hard', [
                        'Un mécanisme pour répéter un événement à intervalles réguliers',
                        false,
                        'Une technique pour créer des événements personnalisés sur mesure',
                        false,
                        'La propagation d\'un événement depuis l\'élément cible vers ses parents dans le DOM',
                        true,
                        'Un moyen d\'annuler un événement avant qu\'il ne se déclenche',
                        false
                    ]),
                    // correct = pos 1
                    $this->q('Quel est l\'avantage principal de async/await par rapport aux Promises chaînées (.then) ?', 'hard', [
                        'Écrire du code asynchrone avec une syntaxe lisible proche du code synchrone',
                        true,
                        'Exécuter plusieurs fonctions en parallèle automatiquement',
                        false,
                        'Remplacer complètement les callbacks et les événements DOM',
                        false,
                        'Permettre l\'exécution de JavaScript côté serveur',
                        false
                    ]),
                ],

                'Architecture' => [
                    // correct = pos 2
                    $this->q('Que signifie l\'acronyme MVC dans le développement logiciel ?', 'hard', [
                        'Multi Variable Compiler',
                        false,
                        'Model – View – Controller',
                        true,
                        'Main Virtual Code',
                        false,
                        'Modular View Constructor',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Qu\'est-ce qu\'une API REST et quel est son rôle principal ?', 'hard', [
                        'Un langage de requête pour les bases de données relationnelles',
                        false,
                        'Un framework JavaScript pour créer des interfaces dynamiques',
                        false,
                        'Un protocole de chiffrement des communications réseau',
                        false,
                        'Un style d\'architecture permettant la communication entre client et serveur via HTTP',
                        true
                    ]),
                    // correct = pos 1
                    $this->q('Que signifie "stateless" dans le contexte des APIs REST ?', 'hard', [
                        'Chaque requête est indépendante : le serveur ne conserve aucun état de session entre les appels',
                        true,
                        'Le serveur stocke l\'état de la session dans une base de données dédiée',
                        false,
                        'Le client doit mettre en cache toutes les réponses du serveur',
                        false,
                        'Les données sont chiffrées pour ne pas exposer l\'état interne du serveur',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Qu\'est-ce qu\'un JWT (JSON Web Token) et à quoi sert-il ?', 'hard', [
                        'Un format de base de données NoSQL orienté documents',
                        false,
                        'Un protocole de chiffrement symétrique des données',
                        false,
                        'Un token signé permettant d\'authentifier un utilisateur sans maintenir de session serveur',
                        true,
                        'Un langage de description d\'APIs REST',
                        false
                    ]),
                    // correct = pos 2
                    $this->q('Que représentent les principes SOLID en développement orienté objet ?', 'hard', [
                        'Un ensemble de patterns de conception pour les bases de données relationnelles',
                        false,
                        'Cinq principes pour écrire un code orienté objet maintenable et extensible',
                        true,
                        'Un framework de tests unitaires pour les applications PHP',
                        false,
                        'Une méthodologie de gestion de projet agile',
                        false
                    ]),
                ],

                'MySQL' => [
                    // correct = pos 1
                    $this->q('Quel est le rôle d\'un index dans une base de données MySQL ?', 'hard', [
                        'Accélérer les recherches en créant une structure de données optimisée sur une colonne',
                        true,
                        'Supprimer automatiquement les enregistrements obsolètes',
                        false,
                        'Contraindre l\'unicité des valeurs d\'une colonne',
                        false,
                        'Lier deux tables via une clé étrangère',
                        false
                    ]),
                    // correct = pos 4
                    $this->q('Que garantit une transaction dans MySQL ?', 'hard', [
                        'Une lecture des données sans verrouillage des lignes',
                        false,
                        'La suppression automatique des doublons lors d\'une insertion',
                        false,
                        'Un index automatique sur toutes les colonnes impliquées',
                        false,
                        'Un ensemble d\'opérations atomiques : tout réussit ou tout est annulé (rollback)',
                        true
                    ]),
                    // correct = pos 2
                    $this->q('Que désigne l\'acronyme ACID dans le contexte des bases de données ?', 'hard', [
                        'Un langage de requête alternatif à SQL pour les bases NoSQL',
                        false,
                        'Quatre propriétés garantissant la fiabilité des transactions : Atomicité, Cohérence, Isolation, Durabilité',
                        true,
                        'Un algorithme de chiffrement utilisé pour sécuriser les mots de passe',
                        false,
                        'Un type d\'index composite pour les requêtes complexes',
                        false
                    ]),
                    // correct = pos 3
                    $this->q('Quelle est la différence entre INNER JOIN et LEFT JOIN dans MySQL ?', 'hard', [
                        'LEFT JOIN retourne uniquement les lignes sans correspondance dans la table droite',
                        false,
                        'INNER JOIN retourne toutes les lignes de la table gauche même sans correspondance',
                        false,
                        'LEFT JOIN retourne toutes les lignes de la gauche + les correspondances, INNER JOIN seulement les lignes correspondantes',
                        true,
                        'Il n\'y a aucune différence de résultat, seulement de performance',
                        false
                    ]),
                    // correct = pos 1
                    $this->q('Dans quels cas est-il pertinent d\'utiliser un index composite (multi-colonnes) en MySQL ?', 'hard', [
                        'Lorsque les requêtes filtrent fréquemment sur plusieurs colonnes combinées dans le WHERE',
                        true,
                        'Lorsque la table contient moins de 1000 enregistrements',
                        false,
                        'Pour remplacer une clé primaire sur une table sans identifiant unique',
                        false,
                        'Uniquement sur les colonnes de type TEXT ou BLOB',
                        false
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
