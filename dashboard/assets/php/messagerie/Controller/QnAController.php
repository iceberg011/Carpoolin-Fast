<?php
require_once '/../Model/QnAModel.php'; // Assure-toi que le chemin est correct

class QnAController
{
    // Lister toutes les questions
    public function listQuestions()
    {
        $model = new QnAModel();  // Créer une instance du modèle QnA
        $questions = $model->getAllQuestions();  // Récupérer toutes les questions
        return $questions;  // Retourner la liste
    }

    // Obtenir les réponses d'une question spécifique
    public function getReplies($id_question)
    {
        $model = new QnAModel();  // Créer une instance du modèle QnA
        return $model->getRepliesByQuestionId($id_question);  // Renvoyer les réponses
    }

    // Ajouter une réponse à une question
    public function addReply($id_question, $id_utilisateur, $reponse_text)
    {
        $model = new QnAModel();  // Créer une instance du modèle QnA
        $model->addReply($id_question, $id_utilisateur, $reponse_text);  // Ajouter la réponse
    }

    // Ajouter une nouvelle question
    public function addQuestion($id_utilisateur, $question_text, $description)
    {
        $model = new QnAModel();  // Créer une instance du modèle QnA
        $model->addQuestion($id_utilisateur, $question_text, $description);  // Ajouter la question
    }

    // Ajouter un like à une question
    public function likeQuestion($id_question)
    {
        if (!$id_question) {
            throw new Exception("ID de la question invalide");
        }

        $model = new QnAModel();
        $model->incrementQuestionLikes($id_question);  // Incrémenter le nombre de likes
    }

    // Ajouter un like à une réponse
    public function likeReply($id_reponse)
    {
        $model = new QnAModel();
        $model->incrementReplyLikes($id_reponse);  // Incrémenter le nombre de likes de la réponse
    }

    // Supprimer une question
    public function deleteQuestion($id_question)
    {
        $model = new QnAModel();
        $model->deleteQuestion($id_question);  // Supprimer la question
    }

    // Supprimer une réponse
    public function deleteReply($id_reponse)
    {
        $model = new QnAModel();
        $model->deleteReply($id_reponse);  // Supprimer la réponse
    }
}
?>