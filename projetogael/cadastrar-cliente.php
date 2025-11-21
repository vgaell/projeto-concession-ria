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
        <h1>Cadastrar Cliente</h1>
        
        <form action="?page=salvar-cliente" method="POST">
            <input type="hidden" name="acao" value="cadastrar">

            <div class="mb-3 text-start">
                <label>Nome:
                    <input type="text" name="nome_cliente" class="form-control">
                </label>
            </div>

            <div class="mb-3 text-start">
                <label>CPF:
                    <input type="text" name="cpf_cliente" class="form-control">
                </label>
            </div>

            <div class="mb-3 text-start">
                <label>Email:
                    <input type="text" name="email_cliente" class="form-control">
                </label>
            </div>

            <div class="mb-3 text-start">
                <label>Telefone:
                    <input type="text" name="telefone_cliente" class="form-control">
                </label>
            </div>

            <div class="mb-3 text-start">
                <label>Endereço:
                    <input type="text" name="endereco_cliente" class="form-control">
                </label>
            </div>

            <div class="mb-3 text-start">
                <label>Data de nascimento:
                    <input type="date" name="dt_nasc_cliente" class="form-control">
                </label>
            </div>

            <div>
                <button type="submit" class="btn btn-primary w-100">Enviar</button>
            </div>
        </form>
    </div>
</div>
