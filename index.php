<?php
	include("menu.html");

	$link = mysqli_connect("localhost", "root", "udesc", "agenda", 3306);

	$query = "SELECT * FROM agenda ORDER BY nome";
	$result = mysqli_query($link, $query);

	echo "SELECT: $query<br>";
?>

<table border=\"1\">
	<tr>
		<td><b>Código</b></td>
		<td><b>Nome</b></td>
		<td><b>Telefone</b></td>
		<td><b>E-mail</b></td>
		<td><b>Idade</b></td>
		<td><b>Estado Natal</b></td>
		<td><b>&nbsp;</b></td>
		<td><b>&nbsp;</b></td></tr>

<?php
	while ($row = mysqli_fetch_row($result)) {
		$nome_escapado = addslashes($row[1]);

		echo "<tr>";
        echo "<td>".$row[0]."</td>";
        echo "<td>".$row[1]."</td>";
        echo "<td>".$row[2]."</td>";
        echo "<td>".$row[3]."</td>";
        echo "<td>".$row[4]."</td>";
        echo "<td>".strtoupper($row[5])."</td>";

		echo "<td><a href=\"deletar.php?codigo=".$row[0]."\" onclick=\"return confirmarExclusao('".$nome_escapado."');\">deletar</a>";
		echo "<td><a href=\"form_alterar.php?codigo=".$row[0]."\">alterar</a></tr>";
	}
	echo "</table><hr>";

	mysqli_close($link);
?>

<script>
    function confirmarExclusao(nome) {
        return confirm("Tem certeza que deseja excluir o registro de " + nome + "?");
    }
</script>