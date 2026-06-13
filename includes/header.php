<?php
$school = [
      'name'         => 'Do-Estdot International School',
      'tagline'      => 'Service & Humanity',
      'address'      => '14/16, Ifelodun Street, Idimu, Lagos',
      'phone_number' => '+2348078097874',
      'logo'         => 'assets/images/dd-logo.png'
];

?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="./assets/css/output.css" rel="stylesheet">
      <link href="./assets/css/style.css" rel="stylesheet">
      <link rel="shortcut icon" href="<?= $school['logo'] ?>" type="image/x-icon">
      <script src="./assets/scripts/jquery.js"></script>
      <title><?= strtoupper($school['name']) . " - " . ucfirst($school['tagline']) ?></title>
</head>

<body>