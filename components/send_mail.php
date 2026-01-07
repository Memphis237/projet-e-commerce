<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

function envoyer_facture($commande, $produits, $total_commande, $id_com) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'pouassinelson@gmail.com';
        $mail->Password = 'tkwy igpd ftns fxba';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // === EXPÉDITEUR / DESTINATAIRE ===
        $mail->setFrom('pouassinelson@gmail.com', 'Boutique en ligne');
        $mail->addAddress($commande['mail_cl'], $commande['prenom_cl'] . ' ' . $commande['nom_cl']);

        $mail->isHTML(true);
        $mail->Subject = "Votre facture - Commande #$id_com";

        $message = "<h2>Bonjour {$commande['prenom_cl']} {$commande['nom_cl']},</h2>";
        $message .= "<p>Merci pour votre commande n° <strong>$id_com</strong>.</p>";
        $message .= "<table border='1' cellpadding='5' cellspacing='0' width='100%'>
                        <tr><th>Produit</th><th>Quantité</th><th>Total</th></tr>";
        
        foreach ($produits as $p) {
            $message .= "<tr>
                <td>{$p['nom_prod']}</td>
                <td>{$p['quantite']}</td>
                <td>" . number_format($p['total_ligne'], 2) . " £</td>
            </tr>";
        }
        
        $message .= "</table>
                    <p><strong>Total : " . number_format($total_commande, 2) . " £</strong></p>
                    <p>À bientôt sur notre boutique !</p>";

        $mail->Body = $message;
        $mail->send();
        
        return true;
    } catch (Exception $e) {
        error_log("Erreur envoi email : {$mail->ErrorInfo}");
        return false;
    }
}
?>