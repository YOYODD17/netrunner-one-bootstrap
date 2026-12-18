<?php
include "connect.inc.php"; // connexion à la base

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Récupération et nettoyage
    $name    = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email   = htmlspecialchars(trim($_POST["email"] ?? ""));
    $subject = htmlspecialchars(trim($_POST["subject"] ?? ""));
    $message = htmlspecialchars(trim($_POST["message"] ?? ""));

    // Vérification basique
    if ($name && $email && $message) {

        // Insertion en base
        $sql = "INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$name, $email, $subject, $message]);

        // Envoi de mail (optionnel, fonctionne si ton hébergeur l’autorise)
        $to = "ton.email@domaine.com"; // <-- ton adresse ici
        $headers = "From: $name <$email>\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
        $mailSent = @mail($to, "Nouveau message : $subject", $message, $headers);

        // Message de retour
        if ($mailSent) {
            echo "<script>alert('Message envoyé et enregistré !'); window.location.href='Contact.html';</script>";
        } else {
            echo "<script>alert('Message enregistré, mais échec de l’envoi par email.'); window.location.href='Contact.html';</script>";
        }
    } else {
        echo "<script>alert('Merci de remplir tous les champs obligatoires.'); window.location.href='Contact.html';</script>";
    }
}
?>
