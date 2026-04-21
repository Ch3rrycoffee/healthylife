<!DOCTYPE html>
<html lang="pt-br">
    
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Consulta</title>
    <link rel="stylesheet" type="text/css" href="estilo.css">
</head>
<body>
    <div class="titulo-container">
 <h1 class="titulo">Hospital HealthyLife</h1>
 <img src ="foto/logohospt.png" alt="Logo do Hospital HealthyLife" class="logo">
</div>
     <div class="container">
    <form class="formul" method="get" action="cadastro.php">
       
        <table class= "formulario">
        <h1 class="tituloform">Olá, seja bem-vindo ao Hospital HealthyLife, abaixo está o <br> 
        formulário de cadastro para consulta:</h1>
            <tr>
                <td><label class="label-text">Nome:</label></td>
                <td><input type="text" name="nome" required size="20"></td>
            </tr>

            <tr>
                <td><label class="label-text">Email:</label></td>
                <td><input type="email" name="email" required size="20"></td>
            </tr>

            <tr>
                <td><label class="label-text">Telefone:</label></td>
                <td><input type="tel" name="telefone" required placeholder="(11) 99999-9999"></td>
            </tr>

            <tr>
                <td><label class="label-text">Data de nascimento:</label></td>
                <td><input type="date" name="dataNascimento" required></td>
            </tr>

            <tr>
                <td><label class="label-text">Endereço:</label></td>
                <td><textarea name="endereco" rows="3" cols="22"required></textarea></td>
            </tr>

            
            <tr>
                <td><label class="label-text">Sexo:</label></td>
                <td>
                    <label>Masculino</label><input type="radio" name="sexo" required onchange="this.value='M'" value="M">
                    <label>Feminino</label><input type="radio" name="sexo" onchange="this.value='F'" value="F">
                </td>
            </tr>
        
            <tr>
                <td><label class="label-text">Especialidade desejada:</label></td>
                <td>
                    <select name="tipoConsulta" required>
                        <option value="disabled selected" class="option-value">Selecione aqui</option>
                        <option value="M" class="option-value">Clínico Geral</option>
                        <option value="D" class="option-value">Dentista</option>
                        <option value="F" class="option-value">Cardiologista</option>
                        <option value="E" class="option-value">Endocrinologista</option>
                        <option value="A" class="option-value">Dermatologista</option>
                        <option value="P" class="option-value">Pediatra</option>
                        <option value="R" class="option-value">Psiquiatra</option>
                        <option value="S" class="option-value">Ginecologista</option>
                        <option value="O" class="option-value">Oncologista</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td><label class="label-text">Possui alguma doença crônica?</label></td>
                <td>
                   <label>Sim</label> <input type="radio" name="doencaCronica" value="S" onclick="document.getElementById('doenca').required = true;">
                  <label>Não</label> <input type="radio" name="doencaCronica" value="N" onclick="document.getElementById('doenca').required = false;">

                  <input type="text" id="doenca" name="qualDoencaCronica">
                </td>
            </tr>

              <tr>
                <td><label class="label-text">Possui alguma deficiência?</label></td>
                <td>
                    <label>Sim</label><input type="radio" name="deficiencia"  value="S" onclick="document.getElementById('deficiencia').required = true;">
                    <label>Não</label><input type="radio" name="deficiencia"  value="N" onclick="document.getElementById('deficiencia').required = false;">
                 <input type="text" id="deficiencia" name="qualDeficiencia">
                </td>
                
            </tr>


            <tr>
                <td><label class="label-text">Seu atendimento é urgente e<br> precisa ser priorizado?
                <br>   (Pergunta obrigatória)</label></td>
                <td>
                    <label>Sim é urgente</label><input type="radio" name="urgente" value="S" onclick ="document.getElementById('dataConsulta').required = true;">
                    <label>Não é urgente</label><input type="radio" name="urgente" value="N" onclick="document.getElementById('dataConsulta').required = false;">
                </td>
            </tr>

            <tr>
                <td><label class="label-text">Possui plano de saúde?</label></td>
                <td>
                    <label>Sim</label><input type="radio" name="planoSaude" value="S" onclick="document.getElementById('dataConsulta').required = true;">
                    <label>Não</label><input type="radio" name="planoSaude" value="N" onclick="document.getElementById('dataConsulta').required = false;">
                </td>
            </tr>

            <tr>
                <td><label class="label-text">Possui alguma alergia?</label></td>
                <td>
                    <label>Sim</label><input type="radio" name="alergia" onclick="document.getElementById('qualAlergia').required = true;" value="S">
                    <label>Não</label><input type="radio" name="alergia"  onclick="document.getElementById('qualAlergia').required = false;" value="N">
                <input type="text" id="qualAlergia" name="qualAlergia">
                </td>
         </tr>

            <tr>
                <td><label class="label-text">Quando gostaria de marcar <br>sua consulta?</label></td>
                <td><input type="datetime-local" name="dataConsulta" required></td>
            </tr>

          

<tr>
    <td><label class="label-text">Senha:</label></td>
    <td><input type="password" name="senha" size="20" required></td>
</tr>

<tr>
    <td><label class="label-text">Confirma senha:</label></td>
    <td><input type="password" name="confirmaSenha" size="20" required></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="enviar" value="Enviar">
        <input type="reset" name="limpar" value="Limpar">
    </td>
</tr>

</table>

</form>
</div>
</body>
</html>
