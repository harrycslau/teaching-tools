<html>
<style>
h2 {
  font-family: "Helvetica Neue", Helvetica, "微軟正黑體", "Arial Unicode MS", sans-serif;
}
td {
  font-family: "Helvetica Neue", Helvetica, "微軟正黑體", "Arial Unicode MS", sans-serif;
  font-size: 10px;
}
</style>
<body>
<h2>Apparatus Challenge: Scores Summary</h2>
<?php
  error_reporting(0);
  
  // ******** access the database and courses table ********
  $pdo = new PDO('mysql:host=localhost;dbname=spkc', 'spkc', 'SCIspkc1234');

  $cls = Array("1F","1G","1H","1J","1L","1P");
  echo "<table cellspacing=0 cellpadding=6 border=1>";
  for ($i=0;$i<count($cls);$i++) {
    $q = "SELECT tbs.num, tbs.name, tb1.score
          FROM appadb_students AS tbs 
          LEFT OUTER JOIN (SELECT name, max(score) AS score FROM appadb_score WHERE class='".$cls[$i]."' GROUP BY name) AS tb1
          ON tb1.name = tbs.name
          WHERE tbs.class='".$cls[$i]."'
          ORDER BY tbs.num+0";
    $result = $pdo->query($q);
    echo "<td valign=top><table>";
    echo "<tr><td colspan=3><b>".$cls[$i]."</b></td></tr>";
    echo "<tr><td><u>Num</u></td><td><u>Name</u></td><td align=right><u>Score</u></td></tr>";
    foreach ($result as $row) {
      echo "<tr><td>".$row["num"]."</td>";
      echo "<td>".$row["name"]."</td>";
      echo "<td align=right>".($row["score"]==""?"N/A":$row["score"])."</td></tr>";
    }
    echo "</table></td>";
  }
  echo "</table>";
?>
</body>
</html>
