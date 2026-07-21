<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client - Mes Factures</title>

    <link rel="stylesheet" href="/css/client/facture.css">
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
            <a href="#" class="active">Facture</a>
            <a href="#">Historique</a>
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
                <h1>Mes Factures</h1>
            </div>

            <!-- CARTES RÉSUMÉ -->
            <div class="summary-grid">
                <div class="summary-card">
                    <span class="summary-label">Total payé</span>
                    <span class="summary-value">180 000 FCFA</span>
                </div>
                <!-- <div class="summary-card pending">
                    <span class="summary-label">En attente</span>
                    <span class="summary-value">45 000 FCFA</span>
                </div> -->
                <div class="summary-card">
                    <span class="summary-label">Nombre de factures</span>
                    <span class="summary-value">4</span>
                </div>
            </div>

            <!-- TABLEAU DES FACTURES -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>N° Facture</th>
                            <th>Date</th>
                            <th>Véhicule</th>
                            <th>Période</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>#FAC-2024-001</strong></td>
                            <td>15 Jan 2024</td>
                            <td>Toyota Yaris</td>
                            <td>15 Jan - 18 Jan (3j)</td>
                            <td>45 000 FCFA</td>
                            <td><span class="status paid">Payée</span></td>
                            <td><button class="btn-download">Télécharger</button></td>
                        </tr>
                        <tr>
                            <td><strong>#FAC-2024-002</strong></td>
                            <td>02 Fév 2024</td>
                            <td>Peugeot 3008 GT</td>
                            <td>02 Fév - 04 Fév (2j)</td>
                            <td>90 000 FCFA</td>
                            <td><span class="status paid">Payée</span></td>
                            <td><button class="btn-download">Télécharger</button></td>
                        </tr>
                        <tr>
                            <td><strong>#FAC-2024-003</strong></td>
                            <td>20 Fév 2024</td>
                            <td>Renault Clio V</td>
                            <td>20 Fév - 22 Fév (2j)</td>
                            <td>36 000 FCFA</td>
                            <td><span class="status paid">Payée</span></td>
                            <td><button class="btn-download">Télécharger</button></td>
                        </tr>
                        <tr>
                            <td><strong>#FAC-2024-004</strong></td>
                            <td>10 Mar 2024</td>
                            <td>Mercedes Classe C</td>
                            <td>10 Mar - 11 Mar (1j)</td>
                            <td>75 000 FCFA</td>
                            <td><span class="status paid">Payée</span></td>
                            <td><button class="btn-download">Télécharger</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </main>

    </div>

</body>
</html>