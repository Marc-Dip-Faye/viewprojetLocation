<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client - Historique des locations</title>

    <link rel="stylesheet" href="/css/client/historique.css">
    <!-- Font Awesome pour l'icône de recherche -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- HEADER AVEC NAVIGATION -->
    <header class="header">

        <div class="breadcrumb">
            <span>Dashboard</span>
            <span>/</span>
            <strong>Client</strong>
        </div>

        <nav class="main-nav">
            <a href="#">Liste véhicules</a>
            <a href="#">Facture</a>
            <a href="#" class="active">Historique</a>
        </nav>

        <div class="profile">
            <img src="profil.jpg" alt="Photo profil">
            <span>Jean</span>
        </div>

    </header>

    <div class="container">

        <!-- CONTENU PRINCIPAL -->
        <main class="content">

            <div class="page-header">

                <h1>Historique de location</h1>

                <!-- BARRE DE RECHERCHE -->
                <div class="search-box">
                    <input type="text" placeholder="Rechercher une location..." class="search-input">
                    <!-- <button class="btn-search">
                        <i class="fas fa-search"></i> Rechercher
                    </button> -->
                </div>

            </div>

            <!-- TABLEAU D'HISTORIQUE -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date de départ</th>
                            <th>Date de retour</th>
                            <th>Véhicule</th>
                            <th>Durée</th>
                            <th>Montant total</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>15 Jan 2024</td>
                            <td>18 Jan 2024</td>
                            <td>Toyota Yaris</td>
                            <td>3 jours</td>
                            <td>45 000 FCFA</td>
                            <td><span class="status completed">Terminé</span></td>
                        </tr>
                        <tr>
                            <td>02 Fév 2024</td>
                            <td>04 Fév 2024</td>
                            <td>Peugeot 3008 GT</td>
                            <td>2 jours</td>
                            <td>90 000 FCFA</td>
                            <td><span class="status completed">Terminé</span></td>
                        </tr>
                        <tr>
                            <td>10 Mar 2024</td>
                            <td>11 Mar 2024</td>
                            <td>Mercedes Classe C</td>
                            <td>1 jour</td>
                            <td>75 000 FCFA</td>
                            <td><span class="status cancelled">Annulé</span></td>
                        </tr>
                        <tr>
                            <td>20 Avr 2024</td>
                            <td>25 Avr 2024</td>
                            <td>Renault Clio V</td>
                            <td>5 jours</td>
                            <td>90 000 FCFA</td>
                            <td><span class="status completed">Terminé</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </main>

    </div>

</body>
</html>