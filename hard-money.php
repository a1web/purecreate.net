<style>

td {text-align:right; padding:0;}

</style>

<?php
echo "<table>";

echo "<tr><th>ARV</th><th>65%</th><th>70%</th></tr>";
for ($i=10000; $i<=350000; $i=$i+5000)
{
  echo "<tr>";
  echo "<td>$i</td>";
  echo "<td>".$i*.65."</td>";
  echo "<td>".$i*.70."</td>";
  echo "</tr>";
}

echo "</table>";

?>
