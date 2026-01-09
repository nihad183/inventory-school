<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { 
            font-family: "Times New Roman", serif; 
            font-size: 14px; 
            color: #080808; 
            line-height: 1.8; 
        }
        .logo {
            float: left;
            width: 60px;
            margin-top: -10px;
        }

        .official-text {
            text-align: center;
            margin-left: 15px;
        }

        h2, h4, h6 {
            margin: 2px 0;
            font-weight: bold;
        }

        h2 { font-size: 18px; }
        h4 { font-size: 14px; }
        h6 { font-size: 13px; }

        .separator {
            border-top: 1px solid #000;
            margin: 10px 0 30px 0;
            clear: both;
        }

        .doc-number {
            font-size: 12px;
            text-align: left;
            margin-bottom: 5px;
        }

        .title { 
            text-align: center; 
            font-size: 22px; 
            font-weight: bold; 
            text-decoration: underline; 
            margin-bottom: 55px;
            margin-top: 20px;
        }

        .content { 
            font-size: 14px; 
            margin-bottom: 60px;
        }

        .info { 
            margin-bottom: 15px; 
        }

        .signature {
            text-align: left;
            font-size: 14px;
            margin-top: 50px;
        }

        .clearfix::after { 
            content: ""; 
            clear: both; 
            display: table; 
        }
    </style>
</head>
<body>

    <div class="clearfix">
        <img src="{{ public_path('uploads/photos/logo.png') }}" class="logo" alt="Logo">
        <div class="official-text">
            <h2>République Algérienne Démocratique et Populaire</h2>
            <h4>Ministère de la Formation et de l'Enseignement</h4>
            <h6>{{ $school_name }}</h6>
        </div>
    </div>

    <div class="separator"></div>

    <div class="doc-number">
        N°: 2026/ATT/IMG/{{ $employee->id }}/
    </div>

    <div class="title">ATTESTATION DE TRAVAIL</div>

    <div class="content">
        <p>Nous soussignons, le Directeur(trice) de {{ $school_name }}, attestons par la présente que :</p>

        <div class="info"><strong>M :</strong> {{ $employee->last_name }} {{ $employee->first_name }}</div>
        <div class="info"><strong>Né(e) le :</strong> {{ $employee->birth_date ? $employee->birth_date->format('d/m/Y') : 'N/A' }}</div>
        <div class="info"><strong>Adresse :</strong> {{ $employee->address ?? 'N/A' }}</div>
        <div class="info"><strong>Fait partie de notre personnel depuis :</strong> {{ $start_date }}</div>
        <div class="info"><strong>Exerce la fonction de :</strong> {{ $employee->position }}</div>

        <p>La présente attestation lui est délivrée pour faire valoir ce que de droit.</p>
    </div>

    <div class="signature">
           Le Directeur<br>
        Signature et cachet
    </div>

</body>
</html>
