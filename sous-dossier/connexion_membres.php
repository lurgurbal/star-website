<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Style/The_Utilmate_Style.css">
    <link rel="icon" href="../Images/Herta space sation(black).png" type="image/png">
    <title>Inscription</title>
</head>
<body>
    <header>
        <nav class="navbar">
            <div>
                <img class="logo-vaisseaux" src="../Images/Astral Sation.png" alt="logo-vaisseaux"/>
            </div>
            <ul class="nav-links">
                <li><a href="../index.html">Accueil</a></li>
                <li><a href="./Page_actualité.html">Actualité</a></li>
                <li><a href="./Page_Presentation.html">Présentation</a></li>
                <li><a href="./Page_exploration.html">Exploration</a></li>
                <li><a href="./Page_Contrat.html">Contrat</a></li>
                <li><a href="./Page_feedback.html">Feedback</a></li>
                <li><a href="./Page_Connexion.html" class="Connection">Connexion</a></li>
                <li><a href="./Page_Connexion.html" class="Connection"><img class="account" src="../Images/account.png" alt="Compte"/></a></li>
            </ul>
        </nav>
    </header>
<?php
    // Vérifier si des données ont été soumises
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Récupérer les données du formulaire
        $email = isset($_POST["email"]) ? $_POST["email"] : "";
        $username = isset($_POST["portable"]) ? $_POST["portable"] : "";
        $password = isset($_POST["password"]) ? password_hash($_POST["password"], PASSWORD_BCRYPT) : "";
    
        // Connexion à la base de données
        $connexion = new mysqli("localhost", "root", "", "astra");
    
        // Vérifier la connexion
        if ($connexion->connect_error) {
            die("Erreur de connexion à la base de données : " . $connexion->connect_error);
        }
    
        // Préparer la requête d'insertion
        $requete = $connexion->prepare("INSERT INTO utilisateurs (email, portable, password) VALUES (?, ?, ?)");
    
        // Vérifier si la préparation de la requête a réussi
        if ($requete) {
            // Liaison des paramètres
            $requete->bind_param("sis", $email, $portable,$password);
    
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

        <div class="video-background">
            <video autoplay muted loop>
                <source src="../Video/purple-infinity-galaxy-moewalls-com.mp4" type="video/mp4">
                Votre navigateur ne supporte pas les vidéos.
            </video>
        </div>
        <div class="overlay-connextion">
        <!-- Contenu principal -->
        <section class="a-propos-connexion">
            <h1><strong>Merci pour votre connexion ! Content de vous revoir.</strong></h1>
                <!-- Personnalisation -->
                <section id="customization">
                    <h2>Personnalisez votre expérience</h2>
                    <p>Modifiez votre profil et définissez vos préférences.</p>
                    <a href="profile" class="customize-button">Personnaliser</a>
                </section>

                <!-- Suggestions personnalisées -->
                <section id="suggestions">
                    <h2>Suggestions pour vous</h2>
                    <ul>
                        <li>Explorez les nouvelles fonctionnalités.</li>
                        <li>Consultez votre activité récente.</li>
                        <li>Rejoignez nos communautés populaires.</li>
                    </ul>
                </section>

            <!-- Bouton de retour -->
            <div class="overlay">
                <a href="../index.html" class="index-button">Retourner à l'Accueil</a>
            </div>
        </section>

    </div>
</body>
</html>