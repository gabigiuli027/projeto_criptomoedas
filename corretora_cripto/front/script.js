// Endereço do back-end: troque pelo caminho da SUA pasta
const API = "http://localhost/projeto_criptomoedas/BACK/index.php";

// pk = nome do id da tabela | campos = [nome, rótulo, tipo do input]
const E = {
  usuarios:{nome:"Usuários",pk:"id_usuario",campos:[["nome_completo","Nome completo"],["email","E-mail","email"],["telefone","Telefone"],["cpf","CPF"],["cep","CEP"],["estado","Estado"],["cidade","Cidade"],["rua","Rua"],["bairro","Bairro"],["numero","Número"],["email_confirmado","E-mail confirmado (0 ou 1)","number"],["status","Status"]]},
  contas:{nome:"Contas",pk:"id_conta",campos:[["id_usuario","ID do usuário","number"],["saldo","Saldo","number"],["moeda","Moeda"],["data_criacao","Data de criação","date"]]},
  criptomoedas:{nome:"Criptomoedas",pk:"id_criptomoeda",campos:[["nome","Nome"],["ticker","Ticker"],["descricao","Descrição"],["data_criacao","Data de criação","date"],["data_lancamento_corretora","Lançamento na corretora","date"],["url_site_projeto","Site do projeto","url"],["max_historico","Máximo histórico","number"],["min_historico","Mínimo histórico","number"]]},
  historico_precos:{nome:"Histórico de preços",pk:"id_historico",campos:[["id_criptomoeda","ID da criptomoeda","number"],["data_hora","Data e hora","datetime-local"],["valor_atual","Valor atual","number"]]},
  carteiras:{nome:"Carteiras",pk:"id_carteira",campos:[["id_usuario","ID do usuário","number"],["id_criptomoeda","ID da criptomoeda","number"],["quantidade","Quantidade","number"]]},
  transacoes:{nome:"Transações",pk:"id_transacao",campos:[["id_conta","ID da conta","number"],["id_criptomoeda","ID da criptomoeda","number"],["tipo","Tipo (compra ou venda)"],["quantidade","Quantidade","number"],["valor_unitario","Valor unitário","number"],["valor_total","Valor total","number"],["data_hora","Data e hora","datetime-local"]]}
};

let atual = "usuarios", editando = null;
const $ = id => document.getElementById(id);

function aviso(texto, tipo){ const m=$("msg"); m.textContent=texto; m.className="msg "+tipo; }
function limpaAviso(){ $("msg").className="msg"; }
function esc(v){ return String(v ?? "").replace(/[&<>"]/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c])); }

async function chamar(metodo, id, corpo){
  const url = API + "?rota=" + atual + (id !== null ? "&id=" + encodeURIComponent(id) : "");
  const op = {method: metodo};
  if (corpo){ op.headers = {"Content-Type":"application/json"}; op.body = JSON.stringify(corpo); }
  const r = await fetch(url, op);
  const txt = await r.text();
  let json; try { json = JSON.parse(txt); } catch(e){ throw new Error("O servidor não devolveu JSON. Confira o caminho da API e o config.php."); }
  if (!r.ok || (json && json.erro)) throw new Error((json && json.erro) || "Erro " + r.status);
  return json;
}

function montaMenu(){
  Object.keys(E).forEach(k => {
    const b = document.createElement("button");
    b.textContent = E[k].nome; b.dataset.k = k;
    b.onclick = () => trocar(k);
    $("menu").appendChild(b);
  });
}

function trocar(k){
  atual = k; editando = null; limpaAviso();
  document.querySelectorAll("nav button").forEach(b => b.classList.toggle("on", b.dataset.k === k));
  $("titulo").textContent = E[k].nome;
  montaForm(); carregar();
}

function montaForm(){
  const f = $("form"); f.innerHTML = "";
  E[atual].campos.forEach(([n,l,t]) => {
    const lb = document.createElement("label"); lb.textContent = l;
    const i = document.createElement("input");
    i.name = n; i.type = t || "text"; i.required = true;
    if (i.type === "number") i.step = "any";
    lb.appendChild(i); f.appendChild(lb);
  });
  const a = document.createElement("div"); a.className = "acoes";
  a.innerHTML = '<button class="btn" type="submit">' + (editando !== null ? "Salvar alterações" : "Cadastrar") + '</button>' +
    (editando !== null ? '<button class="btn sec" type="button" id="cancelar">Cancelar</button>' : "");
  f.appendChild(a);
  if (editando !== null) $("cancelar").onclick = () => { editando = null; montaForm(); limpaAviso(); };
}

$("form").addEventListener("submit", async ev => {
  ev.preventDefault();
  const corpo = {};
  [...$("form").elements].forEach(x => { if (x.name) corpo[x.name] = x.value; });
  if (corpo.data_hora) corpo.data_hora = corpo.data_hora.replace("T"," ") + (corpo.data_hora.length === 16 ? ":00" : "");
  try {
    const r = editando !== null ? await chamar("PUT", editando, corpo) : await chamar("POST", null, corpo);
    aviso(r.mensagem || "Salvo com sucesso!", "ok");
    editando = null; montaForm(); carregar();
  } catch(err){ aviso(err.message, "erro"); }
});

async function carregar(){
  const box = $("lista");
  box.innerHTML = '<div class="vazio">Carregando...</div>';
  try {
    const dados = await chamar("GET", null, null);
    if (!Array.isArray(dados) || dados.length === 0){
      box.innerHTML = '<div class="vazio">Nenhum registro ainda. Use o formulário acima para cadastrar.</div>'; return;
    }
    const cols = Object.keys(dados[0]);
    let h = "<table><thead><tr>" + cols.map(c => "<th>" + c.replace(/_/g," ") + "</th>").join("") + "<th></th></tr></thead><tbody>";
    dados.forEach((d,i) => {
      h += "<tr>" + cols.map(c => "<td>" + esc(d[c]) + "</td>").join("") + '<td class="fim">' +
        '<button class="btn sec sm" data-ed="' + i + '">Editar</button>' +
        '<button class="btn del sm" data-ex="' + i + '">Excluir</button></td></tr>';
    });
    box.innerHTML = h + "</tbody></table>";
    box.querySelectorAll("[data-ed]").forEach(b => b.onclick = () => editar(dados[b.dataset.ed]));
    box.querySelectorAll("[data-ex]").forEach(b => b.onclick = () => excluir(dados[b.dataset.ex]));
  } catch(err){
    box.innerHTML = '<div class="vazio">Não foi possível carregar a lista.</div>';
    aviso(err.message, "erro");
  }
}

function editar(d){
  editando = d[E[atual].pk]; limpaAviso(); montaForm();
  [...$("form").elements].forEach(x => {
    if (!x.name || d[x.name] == null) return;
    let v = String(d[x.name]);
    if (x.type === "datetime-local") v = v.replace(" ","T").slice(0,16);
    x.value = v;
  });
  window.scrollTo({top:0,behavior:"smooth"});
}

async function excluir(d){
  const pk = E[atual].pk;
  if (!confirm("Excluir este registro (" + pk + " " + d[pk] + ")?")) return;
  try {
    const r = await chamar("DELETE", d[pk], null);
    aviso(r.mensagem || "Removido com sucesso!", "ok"); carregar();
  } catch(err){ aviso(err.message, "erro"); }
}

montaMenu(); trocar("usuarios");
