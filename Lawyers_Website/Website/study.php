<?php 
include_once 'header.php';
include_once 'preloder.php';
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Visa Case Details</title>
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
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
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
            list-style-type: square;
            padding-left: 20px;
        }
    </style>
</head>

<body>
    <div class="case-container">
        <div class="case-title">Successful Study Visa Approval</div>
        <div class="case-meta">Filed on: January 20, 2025 | Lawyer: Advocate Ali Raza | Location: Islamabad Immigration
            Office</div>
        <img src="assets/img/legal/legal_3.png" alt="Study Visa Case" class="case-img">

        <div class="case-content">
            <p>Our client aspired to pursue higher education in Canada but faced several visa rejections due to
                insufficient documentation and poor SOP (Statement of Purpose). The case required strategic intervention
                and flawless presentation of the client's academic profile.</p>
            <p>We guided the client in preparing all necessary documentation, proof of funds, and a convincing SOP. Our
                immigration lawyer also ensured all embassy requirements were met without errors, leading to a
                successful study visa issuance within weeks.</p>
        </div>

        <div class="highlights mt-4">
            <h5>Case Highlights:</h5>
            <ul>
                <li>Reapplication with complete academic and financial documents.</li>
                <li>Revised SOP drafted with focus on future goals and return plan.</li>
                <li>Embassy interview preparation with mock sessions.</li>
                <li>Visa granted within 3 weeks of submission.</li>
            </ul>
        </div>
    </div>
    <?php
    include_once 'footer.php';
    ?>