<?php
// Start output buffering and disable error display
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

// Absolute paths for required files
require(__DIR__ . '/../lib/tcpdf/tcpdf.php');
require(__DIR__ . '/../Controller/QuestionController.php');
require(__DIR__ . '/../Controller/AnswerController.php');

// Get data without any output
$questionController = new QuestionController();
$questions = $questionController->getAllQuestionsWithReplies();

// Create PDF instance
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Company');
$pdf->SetTitle('Questions and Answers Export');
$pdf->SetSubject('Q&A Export');
$pdf->SetKeywords('TCPDF, PDF, Q&A, Export');

// Set default header data
$pdf->SetHeaderData('', 0, 'Questions and Answers Report', 'Generated on ' . date('Y-m-d H:i:s'));

// Set header and footer fonts
$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(15, 25, 15);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// HTML content with styling matching your dashboard
$html = '
<style>
    .header { color: #2e7d32; font-size: 16px; font-weight: bold; text-align: center; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background-color: #2e7d32; color: white; padding: 8px; text-align: left; }
    td { padding: 8px; border: 1px solid #ddd; }
    .reply { background-color: #f8f9fa; padding: 5px; margin: 5px 0; border-left: 3px solid #4caf50; }
</style>

<div class="header">Questions and Answers Export</div>
<table>
    <thead>
        <tr>
            <th width="10%">ID</th>
            <th width="25%">Question</th>
            <th width="35%">Description</th>
            <th width="15%">Created At</th>
            <th width="15%">Replies Count</th>
        </tr>
    </thead>
    <tbody>';

foreach ($questions as $question) {
    $html .= '
        <tr>
            <td>'.$question['id_question'].'</td>
            <td>'.htmlspecialchars($question['question_text']).'</td>
            <td>'.htmlspecialchars($question['description']).'</td>
            <td>'.date('d/m/Y H:i', strtotime($question['created_at'])).'</td>
            <td>'.($question['replies_count'] ?? 0).'</td>
        </tr>';
    
    if (!empty($question['replies'])) {
        foreach ($question['replies'] as $reply) {
            $html .= '
        <tr>
            <td colspan="5">
                <div class="reply">
                    <strong>Reply:</strong> '.htmlspecialchars($reply['reponse_text']).'<br>
                    <small>Posted on: '.date('d/m/Y H:i', strtotime($reply['created_at'])).'</small>
                </div>
            </td>
        </tr>';
        }
    }
}

$html .= '
    </tbody>
</table>';

// Clear any output buffers and generate PDF
ob_end_clean();
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('qna_export_'.date('Ymd_His').'.pdf', 'D');
exit;
?>