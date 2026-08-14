<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="/dossier parent/Style/The_Utilmate_Style.css">
    <link rel="icon" href="/dossier parent/Images/Astral Sation.png" type="image/png">
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>
    <header>
        <nav class="navbar">
            <div>
                <img class="logo-vaisseaux" src="/dossier parent/Images/Astral Sation.png" alt="logo-vaisseaux"/>
            </div>
            <ul class="nav-links">
                <li><a href="/dossier parent/index.html">Accueil</a></li>
                <li><a href="/dossier parent/sous-dossier/Page_actualité.html">Actualité</a></li>
                <li><a href="/dossier parent/sous-dossier/Page_Presentation.html">Présentation</a></li>
                <li><a href="v/sous-dossier/Page_exploration.html">Exploration</a></li>
                <li><a href="/dossier parent/sous-dossier/Page_Contrat.html">Contrat</a></li>
                <li><a href="./Page_feedback.html">Feedback</a></li>
                <li><a href="/dossier parent/sous-dossier/Page_Connexion.html" class="Connection">Connection</a></li>
                <li><a href="/dossier parent/sous-dossier/Page_Connexion.html" class="Connection"><img class= "account" src="/dossier parent/Images/account.png"/></a></li>
            </ul>
        </nav>
<section>
        <?php
        // Connexion à la base de données
        $conn = mysqli_connect("localhost", "root", "", "astra");

        // Vérification de la connexion
        if (!$conn) {
            die("Erreur de connexion : " . mysqli_connect_error());
        }

        // Requête pour sélectionner tous les utilisateurs
        $sql = "SELECT * FROM utilsateurs";
        $result = mysqli_query($conn, $sql);

        // Vérification de la requête
        if (!$result) {
            die("Erreur de requête : " . mysqli_error($conn));
        }

        // Affichage des résultats
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['password'] . "</td>";
                echo "<td>" . $row['phone_number'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Aucun résultat trouvé.</td></tr>";
        }
        // Fermeture de la connexion
        mysqli_close($conn);
        ?> 
    </section>
    <footer>
        <p>&copy; 2024 Astral Sation. Tous droits réservés.</p>
    </footer>
    <div class="video-background">
        <video autoplay muted loop>
          <source src="/dossier parent/Video/galaxy-nebula-moewalls-com.mp4" type="video/mp4">
        </video>
</body>
</html>
