<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier Hebdomadaire</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }

        .controls {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .btn-danger {
            background-color: #f44336;
        }

        .btn-danger:hover {
            background-color: #da190b;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background-color: #2196F3;
            color: white;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #ddd;
        }

        th:first-child {
            min-width: 200px;
        }

        th:not(:first-child) {
            min-width: 120px;
            text-align: center;
        }

        td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        td:first-child {
            background-color: #f9f9f9;
        }

        td:not(:first-child) {
            text-align: center;
        }

        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            background-color: white;
            cursor: pointer;
        }

        select:focus {
            outline: none;
            border-color: #2196F3;
            box-shadow: 0 0 0 2px rgba(33, 150, 243, 0.2);
        }

        input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            text-align: center;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #2196F3;
            box-shadow: 0 0 0 2px rgba(33, 150, 243, 0.2);
        }

        .btn-remove {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn-remove:hover {
            background-color: #da190b;
        }

        tbody tr:hover {
            background-color: #f5f5f5;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            th, td {
                padding: 8px;
                font-size: 14px;
            }

            th:first-child {
                min-width: 150px;
            }

            th:not(:first-child) {
                min-width: 80px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Calendrier Hebdomadaire</h1>
        
        <div class="controls">
            <button class="btn" onclick="ajouterLigne()">+ Ajouter une activité</button>
            <button class="btn btn-danger" onclick="supprimerToutesLignes()">Supprimer toutes les lignes</button>
        </div>

        <div class="table-wrapper">
            <table id="calendrierTable">
                <thead>
                    <tr>
                        <th>Catégorie</th>
                        <th>Lundi</th>
                        <th>Mardi</th>
                        <th>Mercredi</th>
                        <th>Jeudi</th>
                        <th>Vendredi</th>
                        <th>Samedi</th>
                        <th>Dimanche</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <!-- Les lignes seront ajoutées dynamiquement ici -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Catégories disponibles
        const categories = [
            'projet',
            'chantier',
            'vide d\'équipe',
            'formation',
            'réunion',
            'maintenance',
            'développement',
            'support',
            'autre'
        ];

        // Compteur pour générer des IDs uniques
        let ligneCounter = 0;

        // Fonction pour obtenir les jours de la semaine
        function obtenirJoursSemaine() {
            const jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
            return jours;
        }

        // Fonction pour ajouter une nouvelle ligne
        function ajouterLigne() {
            const tbody = document.getElementById('tableBody');
            const ligne = document.createElement('tr');
            ligne.id = 'ligne-' + ligneCounter;

            // Colonne catégorie
            const tdCategorie = document.createElement('td');
            const selectCategorie = document.createElement('select');
            selectCategorie.name = 'categorie-' + ligneCounter;
            selectCategorie.id = 'categorie-' + ligneCounter;
            
            // Option vide par défaut
            const optionVide = document.createElement('option');
            optionVide.value = '';
            optionVide.textContent = '-- Sélectionner --';
            selectCategorie.appendChild(optionVide);
            
            // Ajouter les options de catégories
            categories.forEach(categorie => {
                const option = document.createElement('option');
                option.value = categorie;
                option.textContent = categorie.charAt(0).toUpperCase() + categorie.slice(1);
                selectCategorie.appendChild(option);
            });
            
            tdCategorie.appendChild(selectCategorie);
            ligne.appendChild(tdCategorie);

            // Colonnes pour les jours de la semaine
            const jours = obtenirJoursSemaine();
            jours.forEach(jour => {
                const td = document.createElement('td');
                const input = document.createElement('input');
                input.type = 'number';
                input.name = jour.toLowerCase() + '-' + ligneCounter;
                input.id = jour.toLowerCase() + '-' + ligneCounter;
                input.min = '0';
                input.max = '24';
                input.step = '0.5';
                input.placeholder = '0';
                td.appendChild(input);
                ligne.appendChild(td);
            });

            // Colonne action (bouton supprimer)
            const tdAction = document.createElement('td');
            const btnSupprimer = document.createElement('button');
            btnSupprimer.className = 'btn-remove';
            btnSupprimer.textContent = 'Supprimer';
            btnSupprimer.onclick = function() {
                supprimerLigne(ligneCounter);
            };
            tdAction.appendChild(btnSupprimer);
            ligne.appendChild(tdAction);

            tbody.appendChild(ligne);
            ligneCounter++;
        }

        // Fonction pour supprimer une ligne spécifique
        function supprimerLigne(id) {
            const ligne = document.getElementById('ligne-' + id);
            if (ligne) {
                ligne.remove();
            }
        }

        // Fonction pour supprimer toutes les lignes
        function supprimerToutesLignes() {
            if (confirm('Êtes-vous sûr de vouloir supprimer toutes les activités ?')) {
                const tbody = document.getElementById('tableBody');
                tbody.innerHTML = '';
                ligneCounter = 0;
            }
        }

        // Ajouter une ligne par défaut au chargement de la page
        window.onload = function() {
            ajouterLigne();
        };
    </script>
</body>
</html>
