<?php
	include("menu.html");

	$codigo = $_GET['codigo'];
	$nome = "";
	$telefone = "";
	$email = "";
	$idade = "";
	$estado_natal = "";

	$link = mysqli_connect("localhost", "root", "udesc", "agenda", 3306);

	$query = "SELECT * FROM agenda WHERE coda='$codigo'";
	$result = mysqli_query($link, $query);
	if ($row = mysqli_fetch_row($result)) {
		$nome = $row[1];
		$telefone = $row[2];
		$email = $row[3];
		$idade = $row[4];
		$estado_natal = $row[5];
	}

	mysqli_close($link);
?>

<form name="formAlterar" action='alterar.php' method='post'>
	<input type="hidden" name="codigo" value=<?php echo $codigo; ?>>

	<b>Alterar usuário codigo <?php echo $codigo; ?>:</b>
	
	<br><br>
	Nome: <input type="text" name="nome" value=<?php echo $nome; ?> required>
	
	<br><br>
	Telefone: <input type="text" name="telefone" value=<?php echo $telefone; ?> required>
	
	<br><br>
	Email: <input type="email" name="email" value=<?php echo $email; ?> required>

	<br><br>
	Idade: <input type="number" name="idade" value=<?php echo $idade; ?> required>

	<br><br>
	Estado natal:
	<select name="estado_natal"> 
		<option value="">Selecione o Estado</option> 
		<option value="ac" <?php echo ($estado_natal == 'ac') ? 'selected' : '' ?>>Acre</option> 
		<option value="al" <?php echo ($estado_natal == 'al') ? 'selected' : '' ?>>Alagoas</option> 
		<option value="am" <?php echo ($estado_natal == 'am') ? 'selected' : '' ?>>Amazonas</option> 
		<option value="ap" <?php echo ($estado_natal == 'ap') ? 'selected' : '' ?>>Amapá</option> 
		<option value="ba" <?php echo ($estado_natal == 'ba') ? 'selected' : '' ?>>Bahia</option> 
		<option value="ce" <?php echo ($estado_natal == 'ce') ? 'selected' : '' ?>>Ceará</option> 
		<option value="df" <?php echo ($estado_natal == 'df') ? 'selected' : '' ?>>Distrito Federal</option> 
		<option value="es" <?php echo ($estado_natal == 'es') ? 'selected' : '' ?>>Espírito Santo</option> 
		<option value="go" <?php echo ($estado_natal == 'go') ? 'selected' : '' ?>>Goiás</option> 
		<option value="ma" <?php echo ($estado_natal == 'ma') ? 'selected' : '' ?>>Maranhão</option> 
		<option value="mt" <?php echo ($estado_natal == 'mt') ? 'selected' : '' ?>>Mato Grosso</option> 
		<option value="ms" <?php echo ($estado_natal == 'ms') ? 'selected' : '' ?>>Mato Grosso do Sul</option> 
		<option value="mg" <?php echo ($estado_natal == 'mg') ? 'selected' : '' ?>>Minas Gerais</option> 
		<option value="pa" <?php echo ($estado_natal == 'pa') ? 'selected' : '' ?>>Pará</option> 
		<option value="pb" <?php echo ($estado_natal == 'pb') ? 'selected' : '' ?>>Paraíba</option> 
		<option value="pr" <?php echo ($estado_natal == 'pr') ? 'selected' : '' ?>>Paraná</option> 
		<option value="pe" <?php echo ($estado_natal == 'pe') ? 'selected' : '' ?>>Pernambuco</option> 
		<option value="pi" <?php echo ($estado_natal == 'pi') ? 'selected' : '' ?>>Piauí</option> 
		<option value="rj" <?php echo ($estado_natal == 'rj') ? 'selected' : '' ?>>Rio de Janeiro</option> 
		<option value="rn" <?php echo ($estado_natal == 'rn') ? 'selected' : '' ?>>Rio Grande do Norte</option> 
		<option value="ro" <?php echo ($estado_natal == 'ro') ? 'selected' : '' ?>>Rondônia</option> 
		<option value="rs" <?php echo ($estado_natal == 'rs') ? 'selected' : '' ?>>Rio Grande do Sul</option> 
		<option value="rr" <?php echo ($estado_natal == 'rr') ? 'selected' : '' ?>>Roraima</option> 
		<option value="sc" <?php echo ($estado_natal == 'sc') ? 'selected' : '' ?>>Santa Catarina</option> 
		<option value="se" <?php echo ($estado_natal == 'se') ? 'selected' : '' ?>>Sergipe</option> 
		<option value="sp" <?php echo ($estado_natal == 'sp') ? 'selected' : '' ?>>São Paulo</option> 
		<option value="to" <?php echo ($estado_natal == 'to') ? 'selected' : '' ?>>Tocantins</option> 
	</select>

	<br><br>
	<input type='submit' name='editar' value='Editar'>
</form>
<hr>

<script>
    function validarInsercao() {
        var nome = document.forms["formAlterar"]["nome"].value;
        var telefone = document.forms["formAlterar"]["telefone"].value;
        var email = document.forms["formAlterar"]["email"].value;
        var idade = document.forms["formAlterar"]["idade"].value;
        var estado = document.forms["formAlterar"]["estado_natal"].value;

        if (nome.trim() === "" || telefone.trim() === "" || email.trim() === "" || idade === "" || estado === "") {
            alert("Por favor, preencha todos os campos antes de continuar.");
            return false;
        }
        return true;
    }
</script>