
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="../Style/The_Utilmate_Style.css">
    <link rel="icon" href="../Images/Astral Sation.png" type="image/png">
    <meta charset="UTF-8">
    <title>Feedback</title>
</head>
<body>
    <header>
        <nav class="navbar">
            <div>
                <img class="logo-vaisseaux" src="../Images/Astral Sation.png" alt="logo-vaisseaux"/>
            </div>
            <ul class="nav-links">
                <li><a href="../index.html">Accueil</a></li>
                <li><a href="../sous-dossier/Page_actualité.html">Actualité</a></li>
                <li><a href="../sous-dossier/Page_Presentation.html">Présentation</a></li>
                <li><a href="./sous-dossier/Page_exploration.html">Exploration</a></li>
                <li><a href="../sous-dossier/Page_Contrat.html">Contrat</a></li>
                <li><a href="./Page_feedback.html">Feedback</a></li>
                <li><a href="../sous-dossier/Page_Connexion.html" class="Connection">Connection</a></li>
                <li><a href="../sous-dossier/Page_custom.html" class="Connection"><img class="account" src="../Images/account.png" alt="Compte"/></a></li>
            </ul>
        </nav>
    </header>
    <?php
    // Vérifier si des données ont été soumises
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Récupérer les données du formulaire
        $feedback = isset($_POST["feedback"]) ? $_POST["feedback"] : "";
    
        // Connexion à la base de données
        $connexion = new mysqli("localhost", "root", "", "astra");
    
        // Vérifier la connexion
        if ($connexion->connect_error) {
            die("Erreur de connexion à la base de données : " . $connexion->connect_error);
        }
    
        // Préparer la requête d'insertion
        $requete = $connexion->prepare("INSERT INTO feedback (users_feedback) VALUES (?)");
    
        // Vérifier si la préparation de la requête a réussi
        if ($requete) {
            // Liaison des paramètres
            $requete->bind_param("s", $feedback);
    
            // Exécuter la requête
            if ($requete->execute()) {
                echo "<p>Données enregistrées avec succès dans la base de données.</p>";
            } else {
                echo "<p>Erreur lors de l'enregistrement des données dans la base de données : " . $requete->error . "</p>";
            }
            
            // Fermer la requête
            $requete->close();
        } else {
            echo "<p>Erreur de préparation de la requête : " . $connexion->error . "</p>";
        }
    
        // Fermer la connexion
        $connexion->close();
    }
?>




    <footer>
        <p>&copy; 2024 Astral Sation. Tous droits réservés.</p>
    </footer>
<div class="video-background">
    <video autoplay muted loop>
      <source src="../Video/purple-infinity-galaxy-moewalls-com.mp4" type="video/mp4">
    </video>
</body>
</html>
