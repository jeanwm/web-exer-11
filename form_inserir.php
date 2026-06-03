<?php
	include("menu.html");
?>

<form name="formInserir" action="inserir.php" method="post">
	<b>Inserir novo usuário:<b>
		
	<br><br>
	Nome: <input type="text" name="nome" required>
	
	<br><br>
	Telefone: <input type="text" name="telefone" required>
	
	<br><br>
	Email: <input type="email" name="email" required>

	<br><br>
	Idade: <input type="number" name="idade" required>

	<br><br>
	Estado natal:
	<select name="estado_natal" required> 
		<option value="">Selecione o Estado</option> 
		<option value="ac">Acre</option> 
		<option value="al">Alagoas</option> 
		<option value="am">Amazonas</option> 
		<option value="ap">Amapá</option> 
		<option value="ba">Bahia</option> 
		<option value="ce">Ceará</option> 
		<option value="df">Distrito Federal</option> 
		<option value="es">Espírito Santo</option> 
		<option value="go">Goiás</option> 
		<option value="ma">Maranhão</option> 
		<option value="mt">Mato Grosso</option> 
		<option value="ms">Mato Grosso do Sul</option> 
		<option value="mg">Minas Gerais</option> 
		<option value="pa">Pará</option> 
		<option value="pb">Paraíba</option> 
		<option value="pr">Paraná</option> 
		<option value="pe">Pernambuco</option> 
		<option value="pi">Piauí</option> 
		<option value="rj">Rio de Janeiro</option> 
		<option value="rn">Rio Grande do Norte</option> 
		<option value="ro">Rondônia</option> 
		<option value="rs">Rio Grande do Sul</option> 
		<option value="rr">Roraima</option> 
		<option value="sc">Santa Catarina</option> 
		<option value="se">Sergipe</option> 
		<option value="sp">São Paulo</option> 
		<option value="to">Tocantins</option> 
	</select>
	
	<br><br>
	<input type="submit" name="adicionar" value="Adicionar">
</form>
<hr>

<script>
    function validarInsercao() {
        var nome = document.forms["formInserir"]["nome"].value;
        var telefone = document.forms["formInserir"]["telefone"].value;
        var email = document.forms["formInserir"]["email"].value;
        var idade = document.forms["formInserir"]["idade"].value;
        var estado = document.forms["formInserir"]["estado_natal"].value;

        if (nome.trim() === "" || telefone.trim() === "" || email.trim() === "" || idade === "" || estado === "") {
            alert("Por favor, preencha todos os campos antes de continuar.");
            return false;
        }
        return true;
    }
</script>