<?php
/**
 * Système de Facturation Simple - Niveau L2
 * Caractéristiques : PHP, CSS (Print-friendly), JS pour Code-barres
 */

// 1. Données de la facture (Simulées dans un tableau)
$entreprise = [
    "nom" => "DIGITAL SERVICES SARL",
    "adresse" => "Boulevard du 30 Juin, Kinshasa",
    "email" => "contact@digitalservices.cd"
];

$client = [
    "nom" => "Jean Dupont",
    "adresse" => "12 Av. de l'Equateur",
    "ville" => "Gombe, Kinshasa"
];

$numeroFacture = "FAC-2026-0042";
$dateFacture = date("d/m/Y");

// Articles de la facture
$articles = [
    ["designation" => "Ordinateur Laptop Core i7", "quantite" => 1, "prix_unitaire" => 850],
    ["designation" => "Souris Sans Fil Logitech", "quantite" => 2, "prix_unitaire" => 25],
    ["designation" => "Installation Système & Logiciels", "quantite" => 1, "prix_unitaire" => 50],
];

// 2. Logique de calcul
$sousTotal = 0;
foreach ($articles as $item) {
    $sousTotal += ($item['quantite'] * $item['prix_unitaire']);
}

$tvaTaux = 0.16; // 16% (Taux standard en RDC)
$montantTva = $sousTotal * $tvaTaux;
$totalTTC = $sousTotal + $montantTva;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture - <?php echo $numeroFacture; ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; line-height: 1.6; }
        .facture-container { width: 800px; margin: auto; border: 1px solid #eee; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #3498db; padding-bottom: 20px; }
        .infos { display: flex; justify-content: space-between; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        table th { background: #3498db; color: white; padding: 10px; text-align: left; }
        table td { padding: 10px; border-bottom: 1px solid #eee; }
        .total-box { margin-top: 30px; text-align: right; }
        .total-box p { font-size: 1.2em; margin: 5px 0; }
        .barcode-section { margin-top: 40px; text-align: center; border-top: 1px dashed #ccc; padding-top: 20px; }
        .btn-print { background: #2ecc71; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px; margin-bottom: 20px; }
        @media print { .btn-print { display: none; } .facture-container { box-shadow: none; border: none; } }
    </style>
</head>
<body>

    <div class="facture-container">
        <button class="btn-print" onclick="window.print()">Imprimer la facture</button>

        <div class="header">
            <div>
                <h1><?php echo $entreprise['nom']; ?></h1>
                <p><?php echo $entreprise['adresse']; ?><br><?php echo $entreprise['email']; ?></p>
            </div>
            <div style="text-align: right;">
                <h2 style="color: #3498db;">FACTURE</h2>
                <p><strong>N° :</strong> <?php echo $numeroFacture; ?></p>
                <p><strong>Date :</strong> <?php echo $dateFacture; ?></p>
            </div>
        </div>

        <div class="infos">
            <div>
                <strong>Facturé à :</strong><br>
                <?php echo $client['nom']; ?><br>
                <?php echo $client['adresse']; ?><br>
                <?php echo $client['ville']; ?>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th>Qté</th>
                    <th>Prix Unitaire ($)</th>
                    <th>Total ($)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $item): ?>
                <tr>
                    <td><?php echo $item['designation']; ?></td>
                    <td><?php echo $item['quantite']; ?></td>
                    <td><?php echo number_format($item['prix_unitaire'], 2); ?></td>
                    <td><?php echo number_format($item['quantite'] * $item['prix_unitaire'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-box">
            <p>Sous-Total : <strong><?php echo number_format($sousTotal, 2); ?> $</strong></p>
            <p>TVA (16%) : <strong><?php echo number_format($montantTva, 2); ?> $</strong></p>
            <p style="font-weight: bold; color: #e74c3c; font-size: 1.5em;">TOTAL TTC : <?php echo number_format($totalTTC, 2); ?> $</p>
        </div>

        <div class="barcode-section">
            <p>Scannez pour vérification</p>
            <svg id="barcode"></svg>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
    <script>
        JsBarcode("#barcode", "<?php echo $numeroFacture; ?>", {
            format: "CODE128",
            lineColor: "#333",
            width: 2,
            height: 50,
            displayValue: true
        });
    </script>
</body>
</html>