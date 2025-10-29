<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>php du portfolio</title>
</head>
<body>
  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nom = htmlspecialchars($_POST['nom']);
        $email = htmlspecialchars($_POST['email']);
        $message = htmlspecialchars($_POST['message']);
        $to = "coco1.dumontet@gmail.com";
        $subject = "Nouveau message de votre portfolio";
        $body = "Nom: $nom\nEmail: $email\nMessage:\n$message";
        $header = "From: $email";

        if (mail($to, $subject, $body, $header)) {
            echo "<h2>Merci, $nom! Votre message a été envoyé avec succès.</h2>";
        } else {
            echo "<h2>Désolé, une erreur s'est produite. Veuillez réessayer plus tard.</h2>";
        }

        // Vous pouvez ajouter ici le code pour envoyer l'email ou stocker les données 

        
    }
  ?>
</body>
</html>