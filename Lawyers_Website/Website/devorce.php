<?php
include_once 'header.php';
include_once 'preloder.php';
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Divorce Case Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }

        a{
            text-decoration: none;
        }

        .case-container {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
        }
        .case-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .case-meta {
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }
        .case-img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .case-content p {
            line-height: 1.7;
            color: #333;
        }
        .highlights ul {
            padding-left: 20px;
        }
    </style>
</head>

<body>
    <div class="case-container">
        <div class="case-title">Divorce Settlement Success</div>
        <div class="case-meta">Filed on: March 15, 2024 | Lawyer: Advocate Sana Khan | Location: Lahore Family Court</div>
        <img src="assets/img/legal/legal_2.png" alt="Divorce Case" class="case-img">

        <div class="case-content">
            <p>Our client approached us regarding a long-standing marital dispute that had affected both parties emotionally and financially. The objective was to reach a fair and peaceful divorce settlement without lengthy courtroom battles.</p>
            <p>Our legal team provided comprehensive counseling, helped mediate discussions between the involved individuals, and finalized the separation terms including child custody, property division, and maintenance rights — all in a dignified and lawful manner.</p>
        </div>

        <div class="highlights mt-4">
            <h5>Case Highlights:</h5>
            <ul>
                <li>Out-of-court mediation successfully completed in 4 weeks.</li>
                <li>Child custody granted in mutual agreement with visitation rights.</li>
                <li>Equitable distribution of joint assets without future liabilities.</li>
                <li>Maintenance rights negotiated and settled amicably.</li>
            </ul>
        </div>
    </div>
<?php 
include_once 'footer.php';
?>
