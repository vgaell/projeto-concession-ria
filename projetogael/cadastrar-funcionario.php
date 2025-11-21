<div style="
    height: 100vh;
    width: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center; 
    align-items: center;
    text-align: center;
">
    <div style="width: 350px;">
<h1>Cadastrar Funcionário</h1>
<form action= "?page=salvar-funcionario" method= "POST">
    <input type="hidden" name="acao" value= "cadastrar"></input>
    <div class = "mb-3">
        <label>Nome:
            <input type = "text" name="nome_funcionario"
            class="form-control"><label>
</div>
    <div class = "mb-3">
        <label>Email:
            <input type = "text" name="email_funcionario"
            class="form-control"><label>
</div>
     <div class = "mb-3">
        <label>Telefone:
            <input type = "text" name="telefone_funcionario"
            class="form-control"><label>
</div>
<div class= "mb-3">
    <button type = "submit" class="btn btn-primary">Enviar</button>
</div>
</form>