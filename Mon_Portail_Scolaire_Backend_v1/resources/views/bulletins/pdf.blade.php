<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bulletin de Notes</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .school-info h1 {
            margin: 0 0 10px 0;
            font-size: 18px;
            font-weight: bold;
        }
        
        .school-info p {
            margin: 2px 0;
            font-size: 11px;
        }
        
        .bulletin-title h2 {
            margin: 15px 0 5px 0;
            font-size: 16px;
            text-decoration: underline;
        }
        
        .student-section {
            border: 1px solid #000;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .student-details {
            display: table;
            width: 100%;
        }
        
        .detail-row {
            display: table-row;
        }
        
        .detail-row .label {
            display: table-cell;
            font-weight: bold;
            width: 150px;
            padding: 5px 10px 5px 0;
        }
        
        .detail-row .value {
            display: table-cell;
            border-bottom: 1px dotted #000;
            padding: 5px 0;
        }
        
        .grades-table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
            margin-bottom: 20px;
        }
        
        .grades-table th,
        .grades-table td {
            border: 1px solid #000;
            padding: 8px 4px;
            text-align: center;
        }
        
        .grades-table th {
            background: #f0f0f0;
            font-weight: bold;
        }
        
        .grades-table .matiere-name {
            text-align: left;
            font-weight: bold;
        }
        
        .summary-section {
            border: 2px solid #000;
            padding: 15px;
            background: #f8f8f8;
            margin-bottom: 20px;
        }
        
        .summary-title {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 15px;
        }
        
        .summary-grid {
            display: table;
            width: 100%;
        }
        
        .summary-item {
            display: table-cell;
            text-align: center;
            width: 33.33%;
        }
        
        .summary-label {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 5px;
        }
        
        .summary-value {
            font-size: 16px;
            font-weight: bold;
        }
        
        .appreciation-section {
            border: 1px solid #000;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .appreciation-section h4 {
            margin: 0 0 10px 0;
            text-decoration: underline;
            text-align: center;
        }
        
        .signatures-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .signature-block {
            display: table-cell;
            text-align: center;
            width: 50%;
            padding: 0 20px;
        }
        
        .signature-block p {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 40px;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 40px;
        }
        
        .footer {
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-info">
            <h1>INSTITUT SUPÉRIEUR D'INFORMATIQUE</h1>
            <p>Adresse: Dakar, Sénégal</p>
            <p>Tél: +221 33 XXX XX XX | Email: contact@isi.edu.sn</p>
        </div>
        <div class="bulletin-title">
            <h2>BULLETIN DE NOTES</h2>
            <p>{{ ucfirst(str_replace('_', ' ', $bulletin->periode)) }} - {{ $bulletin->annee_scolaire }}</p>
        </div>
    </div>
    
    <div class="student-section">
        <div class="student-details">
            <div class="detail-row">
                <span class="label">Nom et Prénom:</span>
                <span class="value">{{ $bulletin->eleve->user->nom }} {{ $bulletin->eleve->user->prenom }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Matricule:</span>
                <span class="value">{{ $bulletin->eleve->matricule_eleve }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Classe:</span>
                <span class="value">{{ $bulletin->eleve->classe->nom }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Date de naissance:</span>
                <span class="value">{{ \Carbon\Carbon::parse($bulletin->eleve->date_naissance)->format('d/m/Y') }}</span>
            </div>
        </div>
    </div>
    
    <table class="grades-table">
        <thead>
            <tr>
                <th>MATIÈRES</th>
                <th>COEFF</th>
                <th>MOYENNE</th>
                <th>APPRÉCIATION</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4" style="text-align: center; font-style: italic;">Notes détaillées à implémenter</td>
            </tr>
        </tbody>
    </table>
    
    <div class="summary-section">
        <div class="summary-title">RÉSULTATS SCOLAIRES</div>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-label">MOYENNE GÉNÉRALE:</div>
                <div class="summary-value">{{ $bulletin->moyenne_generale }}/20</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">MENTION:</div>
                <div class="summary-value">{{ $bulletin->mention }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">RANG:</div>
                <div class="summary-value">{{ $bulletin->rang }}/{{ $bulletin->total_eleves }}</div>
            </div>
        </div>
    </div>
    
    <div class="appreciation-section">
        <h4>APPRÉCIATION DU CONSEIL DE CLASSE:</h4>
        <p>{{ $bulletin->appreciation ?: 'Bon travail, continuez vos efforts.' }}</p>
    </div>
    
    <div class="signatures-section">
        <div class="signature-block">
            <p>Le Directeur des Études</p>
            <div class="signature-line"></div>
        </div>
        <div class="signature-block">
            <p>Le Directeur</p>
            <div class="signature-line"></div>
        </div>
    </div>
    
    <div class="footer">
        <p>Édité le {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        <p>Ce bulletin est confidentiel et ne peut être reproduit sans autorisation.</p>
    </div>
</body>
</html>