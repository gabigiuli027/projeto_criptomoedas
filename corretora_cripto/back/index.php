<?php

header("Content-Type: application/json;charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

require "config.php";

$rota = $_GET["rota"] ?? "";
$metodo = $_SERVER["REQUEST_METHOD"];

$corpo = json_decode(file_get_contents("php://input"), true) ?? [];

function teste(){
    echo json_encode(["mensagem" => "Back-end respondendo com sucesso!"]);
    exit;
}

//CREATE USUARIOS
function createUsuarios($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO USUARIOS (NOME_COMPLETO, EMAIL, TELEFONE, CPF, CEP, ESTADO, CIDADE, RUA, BAIRRO, NUMERO, EMAIL_CONFIRMADO, STATUS)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)"
    );
    $stmt->execute([$dados["nome_completo"], 
                    $dados["email"], 
                    $dados["telefone"], 
                    $dados["cpf"],
                    $dados["cep"],
                    $dados["estado"],
                    $dados["cidade"],
                    $dados["rua"],
                    $dados["bairro"],
                    $dados["numero"],
                    $dados["email_confirmado"],
                    $dados["status"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Usuario criado com sucesso!",
        "id" => $con->lastInsertId()]
    );
}
//READ USUARIOS
function readUsuarios($con){
    $stmt = $con->query("SELECT * FROM usuarios");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE USUARIOS
function updateUsuarios($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE USUARIOS SET nome_completo = ?, email = ?, telefone = ?, cpf = ?, cep = ?, estado = ?, cidade = ?, rua = ?, bairro = ?, numero = ?, email_confirmado = ?, status = ?
        WHERE id_usuario = ?"
    );
    $stmt -> execute([ $dados["nome_completo"], 
                       $dados["email"], 
                       $dados["telefone"], 
                       $dados["cpf"],
                       $dados["cep"],
                       $dados["estado"],
                       $dados["cidade"],
                       $dados["rua"],
                       $dados["bairro"],
                       $dados["numero"],
                       $dados["email_confirmado"],
                       $dados["status"],
                       $id]);
    echo json_encode(["mensagem" => "Usuario alterado com sucesso!"]);
}
//DELETE USUARIOS
function deleteUsuarios($con, $id){
    $stmt= $con->prepare("DELETE FROM Usuarios WHERE id_usuario = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Usuario removido com sucesso!"]);
}

//OUTROS CRUDS SÃO FEITOS JUNTO

//CREATE CONTAS
function createContas($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO CONTAS (ID_USUARIO, SALDO, MOEDA, DATA_CRIACAO)
            VALUES (?,?,?,?)"
    );
    $stmt->execute([$dados["id_usuario"], 
                    $dados["saldo"], 
                    $dados["moeda"], 
                    $dados["data_criacao"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Conta criada com sucesso!",
        "id" => $con->lastInsertId()]
    );
}   
//READ CONTAS
function readContas($con){
    $stmt = $con->query("SELECT * FROM Contas");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE CONTAS
function updateContas($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Contas SET id_usuario = ?, saldo = ?, moeda = ?, data_criacao = ?
        WHERE id_conta = ?"
    );
    $stmt -> execute([ $dados["id_usuario"], 
                       $dados["saldo"], 
                       $dados["moeda"], 
                       $dados["data_criacao"], 
                       $id]);
    echo json_encode(["mensagem" => "Conta alterada com sucesso!"]);
}
//DELETE CONTAS
function deleteContas($con, $id){
    $stmt= $con->prepare("DELETE FROM Contas WHERE id_conta = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Conta removida com sucesso!"]);
}

//OUTRO

//CREATE CRIPTOMOEDAS
function createCriptomoedas($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO CRIPTOMOEDAS (NOME, TICKER, DESCRICAO, DATA_CRIACAO, DATA_LANCAMENTO_CORRETORA, URL_SITE_PROJETO, MAX_HISTORICO, MIN_HISTORICO)
            VALUES (?,?,?,?,?,?,?,?)"
    );
    $stmt->execute([$dados["nome"], 
                    $dados["ticker"], 
                    $dados["descricao"], 
                    $dados["data_criacao"],
                    $dados["data_lancamento_corretora"],
                    $dados["url_site_projeto"],
                    $dados["max_historico"],
                    $dados["min_historico"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Criptomoeda criada com sucesso!",
        "id" => $con->lastInsertId()]
    );
}
//READ CRIPTOMOEDAS
function readCriptomoedas($con){
    $stmt = $con->query("SELECT * FROM Criptomoedas");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE CRIPTOMOEDAS
function updateCriptomoedas($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Criptomoedas SET nome = ?, ticker = ?, descricao = ?, data_criacao = ?, data_lancamento_corretora = ?, url_site_projeto = ?, max_historico = ?, min_historico = ?
        WHERE id_criptomoeda = ?"
    );
    $stmt -> execute([ $dados["nome"], 
                       $dados["ticker"], 
                       $dados["descricao"], 
                       $dados["data_criacao"],
                       $dados["data_lancamento_corretora"],
                       $dados["url_site_projeto"],
                       $dados["max_historico"],
                       $dados["min_historico"],
                       $id]);
    echo json_encode(["mensagem" => "Criptomoeda alterada com sucesso!"]);
}
//DELETE CRIPTOMOEDAS
function deleteCriptomoedas($con, $id){
    $stmt= $con->prepare("DELETE FROM Criptomoedas WHERE id_criptomoeda = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Criptomoeda removida com sucesso!"]);
}

//OUTRO

//CREATE HISTORICO_PRECOS
function createHistoricoPrecos($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO HISTORICO_PRECOS (ID_CRIPTOMOEDA, DATA_HORA, VALOR_ATUAL)
            VALUES (?,?,?)"
    );
    $stmt->execute([$dados["id_criptomoeda"], 
                    $dados["data_hora"], 
                    $dados["valor_atual"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Preço registrado com sucesso!",
        "id" => $con->lastInsertId()]
    );
}
//READ HISTORICO_PRECOS
function readHistoricoPrecos($con){
    $stmt = $con->query("SELECT * FROM Historico_Precos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE HISTORICO_PRECOS
function updateHistoricoPrecos($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Historico_Precos SET id_criptomoeda = ?, data_hora = ?, valor_atual = ?
        WHERE id_historico = ?"
    );
    $stmt -> execute([ $dados["id_criptomoeda"], 
                       $dados["data_hora"], 
                       $dados["valor_atual"], 
                       $id]);
    echo json_encode(["mensagem" => "Preço alterado com sucesso!"]);
}
//DELETE HISTORICO_PRECOS
function deleteHistoricoPrecos($con, $id){
    $stmt= $con->prepare("DELETE FROM Historico_Precos WHERE id_historico = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Preço removido com sucesso!"]);
}

//OUTRO

//CREATE CARTEIRAS
function createCarteiras($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO CARTEIRAS (ID_USUARIO, ID_CRIPTOMOEDA, QUANTIDADE)
            VALUES (?,?,?)"
    );
    $stmt->execute([$dados["id_usuario"], 
                    $dados["id_criptomoeda"], 
                    $dados["quantidade"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Carteira criada com sucesso!",
        "id" => $con->lastInsertId()]
    );
}
//READ CARTEIRAS
function readCarteiras($con){
    $stmt = $con->query("SELECT * FROM Carteiras");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE CARTEIRAS
function updateCarteiras($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Carteiras SET id_usuario = ?, id_criptomoeda = ?, quantidade = ?
        WHERE id_carteira = ?"
    );
    $stmt -> execute([ $dados["id_usuario"], 
                       $dados["id_criptomoeda"], 
                       $dados["quantidade"], 
                       $id]);
    echo json_encode(["mensagem" => "Carteira alterada com sucesso!"]);
}
//DELETE CARTEIRAS
function deleteCarteiras($con, $id){
    $stmt= $con->prepare("DELETE FROM Carteiras WHERE id_carteira = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Carteira removida com sucesso!"]);
}

//OUTRO

//CREATE TRANSACOES
function createTransacoes($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO TRANSACOES (ID_CONTA, ID_CRIPTOMOEDA, TIPO, QUANTIDADE, VALOR_UNITARIO, VALOR_TOTAL, DATA_HORA)
            VALUES (?,?,?,?,?,?,?)"
    );
    $stmt->execute([$dados["id_conta"], 
                    $dados["id_criptomoeda"], 
                    $dados["tipo"], 
                    $dados["quantidade"],
                    $dados["valor_unitario"],
                    $dados["valor_total"],
                    $dados["data_hora"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Transação criada com sucesso!",
        "id" => $con->lastInsertId()]
    );
}
//READ TRANSACOES
function readTransacoes($con){
    $stmt = $con->query("SELECT * FROM Transacoes");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE TRANSACOES
function updateTransacoes($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Transacoes SET id_conta = ?, id_criptomoeda = ?, tipo = ?, quantidade = ?, valor_unitario = ?, valor_total = ?, data_hora = ?
        WHERE id_transacao = ?"
    );
    $stmt -> execute([ $dados["id_conta"], 
                       $dados["id_criptomoeda"], 
                       $dados["tipo"], 
                       $dados["quantidade"],
                       $dados["valor_unitario"],
                       $dados["valor_total"],
                       $dados["data_hora"],
                       $id]);
    echo json_encode(["mensagem" => "Transação alterada com sucesso!"]);
}
//DELETE TRANSACOES
function deleteTransacoes($con, $id){
    $stmt= $con->prepare("DELETE FROM Transacoes WHERE id_transacao = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Transação removida com sucesso!"]);
}


//ROTAS NOMEADAS
if ($rota === "usuarios") {
    switch($metodo){
        case "POST":
            createUsuarios($con, $corpo);
            break;
        case "GET":
            readUsuarios($con);
            break;
        case "PUT":
            updateUsuarios($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteUsuarios($con, $_GET["id"]);
            break;
        default:
            teste();

    }

}else if ($rota === "contas"){
   switch($metodo){
        case "POST":
            createContas($con, $corpo);
            break;
        case "GET":
            readContas($con);
            break;
        case "PUT":
            updateContas($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteContas($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}else if ($rota === "criptomoedas"){
   switch($metodo){
        case "POST":
            createCriptomoedas($con, $corpo);
            break;
        case "GET":
            readCriptomoedas($con);
            break;
        case "PUT":
            updateCriptomoedas($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteCriptomoedas($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}else if ($rota === "historico_precos"){
   switch($metodo){
        case "POST":
            createHistoricoPrecos($con, $corpo);
            break;
        case "GET":
            readHistoricoPrecos($con);
            break;
        case "PUT":
            updateHistoricoPrecos($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteHistoricoPrecos($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}else if ($rota === "carteiras"){
   switch($metodo){
        case "POST":
            createCarteiras($con, $corpo);
            break;
        case "GET":
            readCarteiras($con);
            break;
        case "PUT":
            updateCarteiras($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteCarteiras($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}else if ($rota === "transacoes"){
   switch($metodo){
        case "POST":
            createTransacoes($con, $corpo);
            break;
        case "GET":
            readTransacoes($con);
            break;
        case "PUT":
            updateTransacoes($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteTransacoes($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}
