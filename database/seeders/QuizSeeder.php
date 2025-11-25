<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Liste des quiz avec leurs questions et toutes les réponses possibles
        $quizzes = [
            [
                'title' => 'Algorithmiques de Base',
                'description' => 'Un quiz pour tester vos connaissances en algorithmique de base.',
                'questions' => [
                    [
                        'text' => "Quel est le résultat de l’addition de 5 et 7 ?",
                        'correct' => '12',
                        'wrong' => ['10', '13', '14'],
                    ],
                    [
                        'text' => "Quelle structure de données suit le principe LIFO (Last In First Out) ?",
                        'correct' => 'Pile',
                        'wrong' => ['File', 'Table de hachage', 'Liste chaînée'],
                    ],
                    [
                        'text' => "Quel algorithme est utilisé pour trier un tableau en comparant des éléments adjacents à plusieurs reprises ?",
                        'correct' => 'Tri à bulles',
                        'wrong' => ['Tri rapide', 'Tri par insertion', 'Tri par sélection'],
                    ],
                    [
                        'text' => "Quelle instruction permet de répéter un bloc de code un certain nombre de fois ?",
                        'correct' => 'Boucle',
                        'wrong' => ['Condition', 'Fonction', 'Variable'],
                    ],
                    [
                        'text' => "Quel mot-clé permet de définir une fonction en PHP ?",
                        'correct' => 'function',
                        'wrong' => ['def', 'fun', 'proc'],
                    ],
                ],
            ],
            [
                'title' => 'Structures de Données',
                'description' => 'Un quiz pour tester vos connaissances sur les structures de données.',
                'questions' => [
                    [
                        'text' => "Une file (Queue) suit quel principe ?",
                        'correct' => 'FIFO',
                        'wrong' => ['LIFO', 'LILO', 'FILO'],
                    ],
                    [
                        'text' => "Quel type de structure permet un accès rapide à des paires clé-valeur ?",
                        'correct' => 'Table de hachage',
                        'wrong' => ['Pile', 'File', 'Arbre binaire'],
                    ],
                    [
                        'text' => "Quel type de structure est idéale pour représenter des hiérarchies ?",
                        'correct' => 'Arbre',
                        'wrong' => ['Liste', 'Pile', 'Queue'],
                    ],
                    [
                        'text' => "Quelle structure de données est utilisée pour implémenter un appel de fonctions récursives ?",
                        'correct' => 'Pile',
                        'wrong' => ['File', 'Liste', 'Table de hachage'],
                    ],
                    [
                        'text' => "Quelle structure est optimisée pour l’insertion et la suppression rapide à n’importe quelle position ?",
                        'correct' => 'Liste chaînée',
                        'wrong' => ['Tableau', 'Pile', 'Queue'],
                    ],
                ],
            ],
            [
                'title' => 'Complexité et Algorithmes',
                'description' => 'Un quiz sur la complexité et les algorithmes avancés.',
                'questions' => [
                    [
                        'text' => "La complexité d’un algorithme de recherche binaire est de quel ordre ?",
                        'correct' => 'O(log n)',
                        'wrong' => ['O(n)', 'O(n^2)', 'O(1)'],
                    ],
                    [
                        'text' => "Quel algorithme est utilisé pour trouver le plus court chemin dans un graphe pondéré ?",
                        'correct' => "Dijkstra",
                        'wrong' => ['Bellman-Ford', 'Floyd-Warshall', 'Prim'],
                    ],
                    [
                        'text' => "Quel algorithme est souvent utilisé pour le tri rapide (QuickSort) ?",
                        'correct' => 'Diviser pour régner',
                        'wrong' => ['Tri à bulles', 'Tri par insertion', 'Recherche linéaire'],
                    ],
                    [
                        'text' => "Quel est l’ordre de complexité du tri par insertion dans le pire des cas ?",
                        'correct' => 'O(n^2)',
                        'wrong' => ['O(n log n)', 'O(n)', 'O(log n)'],
                    ],
                    [
                        'text' => "Quel algorithme est utilisé pour détecter un cycle dans un graphe ?",
                        'correct' => 'DFS (parcours en profondeur)',
                        'wrong' => ['BFS', 'Dijkstra', 'Kruskal'],
                    ],
                ],
            ],
        ];

        // Création des quiz, questions et réponses
        foreach ($quizzes as $quizData) {
            $quiz = Quiz::create([
                'title' => $quizData['title'],
                'description' => $quizData['description'],
            ]);

            foreach ($quizData['questions'] as $qData) {
                $question = $quiz->questions()->create([
                    'question_text' => $qData['text'],
                ]);

                // Réponse correcte
                $question->answers()->create([
                    'answer_text' => $qData['correct'],
                    'is_correct' => true,
                ]);

                // Réponses fausses
                foreach ($qData['wrong'] as $wrongAnswer) {
                    $question->answers()->create([
                        'answer_text' => $wrongAnswer,
                        'is_correct' => false,
                    ]);
                }
            }
        }
    }
}
