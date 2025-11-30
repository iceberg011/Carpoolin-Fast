<?php
require '../Controller/QuestionController.php';
require  '../Controller/AnswerController.php';

$questionController = new QuestionController();
$answerController = new AnswerController();

$questions = $questionController->getAllQuestionsWithReplies();

// Journal pour vérifier DOCUMENT_ROOT
error_log("DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Questions et Réponses</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
:root {
    --primary-color: #2e7d32;
    --primary-hover: #1b5e20;
    --secondary-color: #212121;
    --accent-color: #4caf50;
    --accent-hover: #388e3c;
    --light-color: #f8f9fa;
    --dark-color: #121212;
    --text-primary: #212529;
    --text-secondary: #495057;
    --success-color: #4caf50;
    --danger-color: #f44336;
    --warning-color: #ff9800;
    --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    --border-radius: 12px;
    --border-radius-sm: 8px;
    --transition-speed: 0.3s;
    --gold-accent: #d4af37;
}

[data-theme="dark"] {
    --primary-color: #388e3c;
    --primary-hover: #4caf50;
    --secondary-color: #121212;
    --accent-color: #66bb6a;
    --accent-hover: #81c784;
    --light-color: #1e1e1e;
    --dark-color: #f8f9fa;
    --text-primary: #f8f9fa;
    --text-secondary: #adb5bd;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    transition: background-color var(--transition-speed), color var(--transition-speed);
}

body {
    font-family: 'Inter', sans-serif;
    background-color: var(--light-color);
    color: var(--text-primary);
    line-height: 1.65;
    font-size: 15px;
    font-weight: 400;
    padding: 20px;
    min-height: 100vh;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    background-color: white;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px;
    background-color: var(--primary-color);
    color: white;
    border-bottom: 3px solid var(--gold-accent);
}

h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2.2rem;
    font-weight: 600;
    letter-spacing: -0.5px;
    line-height: 1.2;
    color: white;
}

.question-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-top: 20px;
}

.question-table th {
    background-color: var(--secondary-color);
    color: white;
    font-weight: 600;
    padding: 16px;
    text-align: left;
    font-size: 0.8rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    border-bottom: 3px solid var(--gold-accent);
}

.question-table td {
    padding: 1.1rem 1rem;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    vertical-align: middle;
    background-color: white;
    font-size: 0.95rem;
}

.question-table tr:hover td {
    background-color: rgba(46, 125, 50, 0.05);
}

.action-btn {
    display: inline-block;
    padding: 8px 16px;
    border-radius: var(--border-radius-sm);
    text-decoration: none;
    font-weight: 500;
    font-size: 13px;
    min-width: 80px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.edit-btn {
    background-color: var(--accent-color);
    color: white;
}

.edit-btn:hover {
    background-color: var(--accent-hover);
    transform: translateY(-2px);
}

.delete-btn {
    background-color: var(--danger-color);
    color: white;
}

.delete-btn:hover {
    background-color: #e53935;
    transform: translateY(-2px);
}

.replies-btn {
    background-color: var(--primary-color);
    color: white;
}

.replies-btn:hover {
    background-color: var(--primary-hover);
    transform: translateY(-2px);
}

.replies-panel {
    display: none;
    padding: 15px;
    background-color: var(--light-color);
    border-left: 3px solid var(--accent-color);
    margin-top: 10px;
}

.reply-list {
    list-style-type: none;
    padding: 0;
}

.reply-item {
    padding: 10px;
    margin-bottom: 10px;
    background-color: white;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.error-message {
    color: var(--danger-color);
    padding: 14px 20px;
    margin: 20px 24px 0;
    border-radius: var(--border-radius-sm);
    display: flex;
    align-items: center;
    font-size: 14px;
    background-color: rgba(244, 67, 54, 0.15);
}

/* Dark mode full fixes */
[data-theme="dark"] body {
    background-color: var(--secondary-color);
}

[data-theme="dark"] .container {
    background-color: var(--secondary-color);
    color: #ffffff;
}

[data-theme="dark"] .question-table th,
[data-theme="dark"] .question-table td {
    color: #ffffff !important;
    background-color: var(--secondary-color);
}

[data-theme="dark"] .replies-panel {
    background-color: var(--secondary-color);
}

[data-theme="dark"] .reply-item {
    background-color: #1e1e1e;
    color: #ffffff;
}

[data-theme="dark"] .edit-btn {
    background-color: #66bb6a;
    color: #ffffff;
}

[data-theme="dark"] .edit-btn:hover {
    background-color: #81c784;
}

[data-theme="dark"] .delete-btn {
    background-color: #ef5350;
    color: #ffffff;
}

[data-theme="dark"] .delete-btn:hover {
    background-color: #e53935;
}

[data-theme="dark"] .replies-btn {
    background-color: #4caf50;
    color: #ffffff;
}

[data-theme="dark"] .replies-btn:hover {
    background-color: #66bb6a;
}

/* Add this new style */
[data-theme="dark"] .action-btn.export-btn {
    background-color: #d4af37;
    color: #121212;
}

[data-theme="dark"] .action-btn.export-btn:hover {
    background-color: #e6c050;
}

@media (max-width: 768px) {
    body {
        padding: 15px;
    }
    .question-table th, 
    .question-table td {
        padding: 12px 8px;
    }
    .action-btn {
        padding: 8px 12px;
        font-size: 12px;
        min-width: auto;
    }
}
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Gestion des Questions et Réponses</h1>
            <a href="export_pdf.php" class="action-btn" style="background-color: #d4af37; color: white; text-decoration: none;">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table class="question-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Description</th>
                        <th>Créé le</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $question): ?>
                        <tr>
                            <td><?= htmlspecialchars($question['id_question']) ?></td>
                            <td><?= htmlspecialchars($question['question_text']) ?></td>
                            <td><?= htmlspecialchars($question['description']) ?></td>
                            <td><?= date('d/m/Y H:i:s', strtotime($question['created_at'])) ?></td>
                            <td>
                            <?php
                                $attachments = isset($question['attachments']) ? $question['attachments'] : [];
                                $imageShown = false;
                                
                                foreach ($attachments as $file) {
                                    $extension = pathinfo($file['file_path'], PATHINFO_EXTENSION);
                                    $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    
                                    if ($isImage) {
                                        // Construct the correct web-accessible path
                                        $imageUrl = '/carpooler integration/html/uploads/' . basename($file['file_path']);
                                        
                                        // Debug the constructed URL and server path
                                        error_log("Constructed Image URL: " . $imageUrl);
                                        $serverPath = realpath(__DIR__ . '/uploads/' . basename($file['file_path']));
                                        error_log("Server Path: " . ($serverPath ? $serverPath : "File not found"));
                                        
                                        echo '<img src="' . htmlspecialchars($imageUrl) . '" 
                                                style="max-width:100px; max-height:100px; border-radius:8px;" 
                                                alt="' . htmlspecialchars($file['file_name']) . '">';
                                        $imageShown = true;
                                        break;
                                    }
                                }
                                if (!$imageShown) {
                                    echo '<span style="color: #888;">Aucune image</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <button class="action-btn replies-btn" onclick="toggleReplies(<?= $question['id_question'] ?>)">
                                    Réponses (<?= $question['replies_count'] ?? 0 ?>)
                                </button>
                                <a href="edit_question.php?id=<?= $question['id_question'] ?>" class="action-btn edit-btn">Modifier</a>
                                <a href="delete_question.php?id=<?= $question['id_question'] ?>" class="action-btn delete-btn" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette question ?');">Supprimer</a>
                            </td>
                        </tr>
                        <tr id="replies-<?= $question['id_question'] ?>" class="replies-panel">
                            <td colspan="6">
                                <h3>Réponses</h3>
                                <?php if (!empty($question['replies'])): ?>
                                    <ul class="reply-list">
                                        <?php foreach ($question['replies'] as $reply): ?>
                                            <li class="reply-item">
                                                <div><?= htmlspecialchars($reply['reponse_text']) ?></div>
                                                <div style="margin-top:5px;">
                                                    Posté le: <?= date('d/m/Y H:i:s', strtotime($reply['created_at'])) ?>
                                                    <div style="margin-top:5px;">
                                                        <a href="edit_reply.php?id=<?= $reply['id_reponse'] ?>" class="action-btn edit-btn">Modifier</a>
                                                        <a href="delete_reply.php?id=<?= $reply['id_reponse'] ?>" class="action-btn delete-btn" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réponse ?');">Supprimer</a>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p>Aucune réponse pour cette question.</p>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function toggleReplies(questionId) {
            const panel = document.getElementById(`replies-${questionId}`);
            panel.style.display = panel.style.display === 'none' ? 'table-row' : 'none';
        }

        window.addEventListener('DOMContentLoaded', () => {
            const hash = window.location.hash;
            if (hash.startsWith('#reply-')) {
                const questionId = hash.replace('#reply-', '');
                const panel = document.getElementById(`replies-${questionId}`);
                if (panel) {
                    panel.style.display = 'table-row';
                    panel.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    </script>
</body>
</html>