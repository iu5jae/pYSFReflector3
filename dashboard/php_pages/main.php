<?php
// main.php - Compatible PHP 7.4 / 8.0+ / 8.1 / 8.2 / 8.3
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$db = openDb();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="refresh" content="<?php echo (int)REFRESH_MAIN; ?>"/>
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
      <th scope="col">Status</th>
      <th scope="col">Call</th>
      <th scope="col">Gateway</th>
      <th scope="col">Description</th>
      <th scope="col">Radio</th>
      <th scope="col">Serial</th>
      <th scope="col">Target</th>
      <th scope="col">GID</th>
      <th scope="col">Stream</th>
      <th scope="col">Data_type</th>
      <th scope="col">Call_mode</th>
      <th scope="col">Frame</th>
      <th scope="col">Deviation</th>
      <th scope="col">UTC_Time(QSO)</th>
      <th scope="col">Map</th>
    </tr>
  </thead>
  <tbody>
<?php
if ($db === null) {
    echo '<tr><td colspan="16">Database non disponibile</td></tr>';
} else {
    $res = runQuery($db, 'SELECT * FROM streams ORDER BY date_time DESC LIMIT ' . (int)ROWS_MAIN);
    $nr = 1;
    if ($res === null) {
        echo '<tr><td colspan="16">Errore query streams</td></tr>';
    } else {
        while (($row = $res->fetchArray(SQLITE3_ASSOC)) !== false) {
            $status = (string)($row['status'] ?? '');
            switch ($status) {
                case 'TX': echo "<tr class='table-success'>"; break;
                case 'TO': echo "<tr class='table-danger'>"; break;
                case 'TD': echo "<tr class='table-info'>"; break;
                case 'WD': echo "<tr class='table-warning'>"; break;
                case 'TB': echo "<tr class='table-dark'>"; break;
                default:   echo "<tr>"; break;
            }

            $lat = (string)($row['latitude'] ?? '');
            $lon = (string)($row['longitude'] ?? '');
            if ($lat !== '' && $lon !== '') {
                $osm = "<button type='button' class='btn btn-outline-dark'><a href='" .
                    h('https://www.openstreetmap.org/?mlat=' . $lat . '&mlon=' . $lon) .
                    "' target='_blank'>Show position</a></button>";
            } else {
                $osm = '';
            }

            echo "<th scope='row'>" . $nr . "</th>";
            echo "<td>" . h($status) . "/" . h($row['dgid'] ?? '') . "</td>";
            echo "<td>" . h($row['call'] ?? '') . "</td>";
            echo "<td>" . h($row['gw'] ?? '') . "</td>";
            echo "<td>" . h($row['gid_desc'] ?? '') . "</td>";
            echo "<td>" . h($row['radio_code'] ?? '') . "</td>";
            echo "<td>" . h($row['radio_id'] ?? '') . "</td>";
            echo "<td>" . h($row['target'] ?? '') . "</td>";
            echo "<td>" . h($row['SQC'] ?? '') . "</td>";
            echo "<td>" . h($row['stream_id'] ?? '') . "</td>";
            echo "<td>" . h($row['DT'] ?? '') . "</td>";
            echo "<td>" . h($row['CM'] ?? '') . "</td>";
            echo "<td>" . h($row['FT'] ?? '') . "</td>";
            echo "<td>" . h($row['Dev'] ?? '') . "</td>";
            echo "<td>" . h($row['time'] ?? '') . "</td>";
            echo "<td>" . $osm . "</td>";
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