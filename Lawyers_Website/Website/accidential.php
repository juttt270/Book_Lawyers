<!-- case_details.html -->
<?php
include_once 'header.php';
include_once 'preloder.php';
 ?>
  <title>Case Details - Car Accident Insurance</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 0;
    }
    .case-container {
      max-width: 1140px;
      margin: 50px auto;
      background: #fff;
      padding: 30px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      border-radius: 10px;
    }
    .case-img img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      border-radius: 10px;
    }
    .case-content h2 {
      font-size: 32px;
      margin-top: 25px;
      color: #2b2b2b;
    }
    .case-meta {
      color: #777;
      margin-bottom: 20px;
      font-size: 14px;
    }
    .case-content p {
      line-height: 1.8;
      font-size: 16px;
      color: #444;
    }
    .case-content ul {
      margin-top: 20px;
    }
    .case-content ul li {
      padding: 5px 0;
      font-size: 15px;
      color: #333;
    }
  </style>
</head>
<body>
  <div class="case-container">
    <div class="case-img">
      <img src="assets/img/legal/legal_1.png" alt="Car Accident Insurance">
    </div>
    <div class="case-content">
      <h2>Car Accident Insurance Critical Case</h2>
      <div class="case-meta">Filed: January 2024 | Location: Islamabad | Lawyer: Mr. Saeed Malik</div>
      <p>
        This case involved a high-impact collision resulting in severe injuries to the victim. The insurance provider initially denied full coverage,
        citing procedural delays. Legal intervention was necessary to ensure fair compensation.
      </p>
      <p>
        Our team investigated the claim, gathered evidence from the crash site, medical records, and police reports. After a series of court hearings,
        the client was awarded full compensation and medical support, setting a precedent for future similar cases.
      </p>
      <ul>
        <li>✔ Full compensation secured: PKR 1.8 Million</li>
        <li>✔ Legal duration: 4.5 months</li>
        <li>✔ Medical coverage included</li>
        <li>✔ Out-of-court negotiation avoided</li>
      </ul>
      <p>
        This case highlights the importance of proper documentation and timely legal consultation in dealing with accident-related insurance claims.
      </p>
    </div>
  </div>
<?php include_once("footer.php");?>