<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter des étudiants</title>
    <link rel="stylesheet" href="{{ asset('css/ajout-etudiant.css') }}">
</head>
<body>
    @include('sidebar')

    <main class="page-ajout">
        <h1>Ajouter des étudiants</h1>
        <p class="gris">Importez la liste des étudiants à partir d’un fichier.</p>

        <form id="form-ajout">
            <label for="fichier">Fichier des étudiants</label>
            <input type="file" id="fichier" name="fichier" accept=".csv,.xlsx,.xls" required>
            <small>Formats acceptés : CSV ou Excel (.xlsx, .xls).</small>
            <button type="submit">Afficher la liste</button>
            <p id="message" role="status"></p>
        </form>

        <section class="carte-liste" id="carte-liste" hidden>
            <h2>Liste des étudiants</h2>
            <p id="total"></p>
            <div class="outils">
                <input type="search" id="recherche" placeholder="Rechercher un nom, un matricule…" aria-label="Rechercher un étudiant">
                <label>Afficher
                    <select id="par-page">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                    </select>
                </label>
            </div>
            <div class="defilement">
                <table>
                    <thead><tr id="entetes"></tr></thead>
                    <tbody id="lignes"></tbody>
                </table>
            </div>
            <nav class="pagination" aria-label="Pagination">
                <button type="button" id="precedent">Précédent</button>
                <span id="page"></span>
                <button type="button" id="suivant">Suivant</button>
            </nav>
        </section>
    </main>
    <script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js" defer></script>
    <script src="{{ asset('js/ajout-etudiant.js') }}" defer></script>
</body>
</html>