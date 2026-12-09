<?php
// linked.php - Compatible PHP 7.4 / 8.0+ / 8.1 / 8.2 / 8.3
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$db = openDb();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="refresh" content="<?php echo (int)REFRESH_LINKED; ?>"/>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <title>pYSF3 C4FM Multi Streams Reflector</title>
    <meta name="author" content="IU5JAE, IK5XMK, grupporadiofirenze.net">
    <meta name="copyright" content="open source software for hamradio">
    <meta name="keywords" content="c4fm, reflector, ysf protocol, yaesu, gruppo radio firenze">
    <style>
      a:link, a:visited, a:hover, a:active { text-decoration: none; }
    </style>
  </head>
  <body>

<div class="pos-f-t">
  <div class="collapse" id="navbarToggleExternalContent">
    <div class="bg-light p-4">
      <h4 class="text-black">Menu</h4>
      <a class="nav-item nav-link text-black" href="./main.php">Main - QSO traffic</a>
      <a class="nav-item nav-link text-black" href="./linked.php">Repeaters, hotspots and bridges linked</a>
      <a class="nav-item nav-link text-black" href="./blocked.php">Callsigns blocked in time</a>
    </div>
  </div>
  <nav class="navbar navbar-light bg-white">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
      <a class="navbar-brand" href="#">
        <img src="http://xlx039.dmrbrescia.it/db/img/logo_bm2222.jpg" width="100" height="100" alt="BM2222">
      </a>
    </button>
    <span class="navbar-text">
      <a class="text-dark" href="http://www.grupporadiofirenze.net"><button type="button" class="btn btn-primary">pYSF3 C4FM Multi Streams Reflector</button></a>
    </span>
  </nav>
</div>

<div>
<table class="table">
  <thead class="thead-dark">
    <tr>
      <th scope="col">#</th>
      <th scope="col">Call</th>
      <th scope="col">DG_ID_(Description)</th>
      <th scope="col">Gateway_IP</th>
      <th scope="col">Refl_outgoing_port</th>
      <th scope="col">0/60</th>
      <th scope="col">Connected_from</th>
      <th scope="col">Muted</th>
      <th scope="col">Locked</th>
      <th scope="col">Status</th>
      <th scope="col">Back_to_home</th>
      <th scope="col">BTH_in_secs</th>
      <th scope="col">Activated_secs</th>
      <th scope="col">Missing_secs</th>
    </tr>
  </thead>
  <tbody>
<?php
if ($db === null) {
    echo '<tr><td colspan="14">Database non disponibile</td></tr>';
} else {
    $res = runQuery($db, 'SELECT * FROM connected ORDER BY T_HOLD, CF');
    $nr = 1;
    if ($res === null) {
        echo '<tr><td colspan="14">Errore query connected</td></tr>';
    } else {
        while (($row = $res->fetchArray(SQLITE3_ASSOC)) !== false) {
            $bthTout = i($row['BTH_TOUT'] ?? 0);
            $bthTcorr = i($row['BTH_TCORR'] ?? 0);
            $diff = $bthTout - $bthTcorr;

            echo "<tr>";
            echo "<th scope='row'>" . $nr . "</th>";
            echo "<td>" . h($row['call'] ?? '') . "</td>";
            echo "<td>" . h($row['DGID'] ?? '') . "</td>";
            echo "<td>" . h($row['IP'] ?? '') . "</td>";
            echo "<td>UDP: " . h($row['port'] ?? '') . "</td>";
            echo "<td>" . h($row['TC'] ?? '') . "</td>";
            echo "<td>" . h($row['CF'] ?? '') . "</td>";
            echo "<td>" . h($row['LO'] ?? '') . "</td>";
            echo "<td>" . h($row['LK'] ?? '') . "</td>";
            echo "<td>" . h($row['T_HOLD'] ?? '') . "</td>";
            echo "<td>" . h($row['BTH_DGID'] ?? '') . "</td>";
            echo "<td>" . h($bthTout) . "</td>";
            echo "<td>" . h($bthTcorr) . "</td>";
            echo "<td>" . h($diff) . "</td>";
            echo "</tr>\n";
            ++$nr;
        }
        $res->finalize();
    }
}
?>
  </tbody>
</table>
</div>

<footer class="bg-light text-center text-lg-start">
<?php
if ($db !== null) {
    renderFooter($db);
    $db->close();
} else {
    echo '<div class="text-center p-3" style="background-color: rgba(0,0,0,0.2);">Reflector: DB non disponibile</div>';
}
?>
</footer>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
  </body>
</html>