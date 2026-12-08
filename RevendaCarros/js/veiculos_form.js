// Formulário de veículos - funcionalidades AJAX (XMLHttpRequest)
//  1) Sugerir os modelos já cadastrados da marca no campo Modelo (GET, JSON)
//  2) Validar a placa enquanto digita                            (GET, texto)
//  3) Gravar o veículo no banco                                   (POST, texto)

const urlBase = document.getElementById("confUrlBase").dataset.urlBase;

const form         = document.getElementById("frmVeiculo");
const selMarca     = document.getElementById("selMarca");
const txtModelo    = document.getElementById("txtModelo");
const selCategoria = document.getElementById("selCategoria");
const listaModelos = document.getElementById("listaModelos");
const spnModeloQtd = document.getElementById("spnModeloQtd");
const selCor       = document.getElementById("selCor");
const txtPlaca     = document.getElementById("txtPlaca");
const txtAno       = document.getElementById("txtAno");
const txtPreco     = document.getElementById("txtPreco");
const divPlacaMsg  = document.getElementById("divPlacaMsg");
const divMsgErro   = document.getElementById("divMsgErro");
const btnGravar    = document.getElementById("btnGravar");
const idVeiculo    = document.getElementById("hidId").value;

// ---------- 1) Campo Modelo (texto) com sugestões via AJAX ----------
let modelosDaMarca = []; // modelos já cadastrados para a marca escolhida

function idMarcaAtual() {
    return parseInt(selMarca.value, 10) || 0;
}

function carregarModelos() {
    const idMarca = idMarcaAtual();

    listaModelos.innerHTML = "";
    modelosDaMarca = [];
    txtModelo.disabled = idMarca <= 0;
    txtModelo.placeholder = idMarca > 0 ? "Digite o modelo" : "Escolha a marca primeiro";
    atualizarPreview();
    if (idMarca <= 0) return;

    const xhttp = new XMLHttpRequest();
    xhttp.open("GET", urlBase + "/api/lista_modelos.php?id_marca=" + idMarca);
    xhttp.onload = function () {
        // Ignora a resposta se deu erro ou se o usuário já trocou de marca
        if (xhttp.status !== 200 || idMarca !== idMarcaAtual()) return;

        modelosDaMarca = JSON.parse(xhttp.responseText);
        modelosDaMarca.forEach(m => {
            const op = document.createElement("option");
            op.value = m.nome;        // texto que vai para o campo
            op.label = m.categoria;   // aparece ao lado da sugestão
            listaModelos.appendChild(op);
        });
    };
    xhttp.send();
}

selMarca.addEventListener("change", carregarModelos);

txtModelo.addEventListener("input", function () {
    spnModeloQtd.textContent = txtModelo.value.length;

    // Se o nome digitado é de um modelo já cadastrado, preenche a categoria dele
    const nome = txtModelo.value.trim().toLowerCase();
    const iguais = modelosDaMarca.filter(m => m.nome.toLowerCase() === nome);
    if (iguais.length === 1)
        selCategoria.value = iguais[0].categoria;

    atualizarPreview();
});

// ---------- 2) Validação da placa ----------
let placaOk = false;
let timerPlaca = null;

function mostrarPlaca(ok, texto) {
    txtPlaca.classList.toggle("is-valid", ok === true);
    txtPlaca.classList.toggle("is-invalid", ok === false);
    divPlacaMsg.textContent = texto;
    divPlacaMsg.className = "form-text " +
        (ok === true ? "text-success" : ok === false ? "text-danger" : "");
}

function validarPlaca() {
    const placa = txtPlaca.value.trim();
    if (placa === "") {
        placaOk = false;
        mostrarPlaca(null, "Formato ABC1234 ou ABC1D23.");
        return;
    }

    const xhttp = new XMLHttpRequest();
    xhttp.open("GET", urlBase + "/api/verifica_placa.php?placa=" +
        encodeURIComponent(placa) + "&id=" + idVeiculo);
    xhttp.onload = function () {
        // Ignora respostas antigas (o usuário continuou digitando)
        if (placa !== txtPlaca.value.trim()) return;

        const resposta = xhttp.responseText.trim();
        placaOk = (resposta === "OK");
        mostrarPlaca(placaOk, placaOk ? "Placa disponível ✔" : resposta);
    };
    xhttp.send();
}

txtPlaca.addEventListener("input", function () {
    txtPlaca.value = txtPlaca.value.toUpperCase().replace(/[^A-Z0-9]/g, "");
    clearTimeout(timerPlaca);
    timerPlaca = setTimeout(validarPlaca, 350); // espera parar de digitar
});

// ---------- Pré-visualização do card ----------
function atualizarPreview() {
    const opCor = selCor.options[selCor.selectedIndex];
    document.getElementById("cardPreview").style.setProperty("--car", opCor.dataset.hex);

    const opMarca = selMarca.options[selMarca.selectedIndex];
    document.getElementById("prevMarca").textContent =
        selMarca.value > 0 ? opMarca.textContent.trim() : "Marca";
    document.getElementById("prevModelo").textContent = txtModelo.value.trim() || "Modelo";
    document.getElementById("prevCor").textContent = selCor.value || "Cor";
    document.getElementById("prevAno").textContent = txtAno.value || "Ano";

    const preco = parseFloat(txtPreco.value);
    document.getElementById("prevPreco").textContent = isNaN(preco) ? "R$ 0,00" :
        preco.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}

[selCor, txtAno, txtPreco].forEach(el => el.addEventListener("input", atualizarPreview));

// ---------- Foto do veículo: arquivo do computador OU link ----------
const fileFoto   = document.getElementById("fileFoto");
const txtUrl     = document.getElementById("txtImagemUrl");
const chkRemover = document.getElementById("chkRemoverImagem"); // só existe ao editar
const prevFoto   = document.getElementById("prevFoto");
const prevStage  = document.getElementById("prevStage");
const divFotoMsg = document.getElementById("divFotoMsg");
const TAMANHO_MAX = 5 * 1024 * 1024; // 5 MB
const fotoInicial = prevFoto.getAttribute("src") || ""; // foto que o veículo já tem (edição)
let timerUrl = null;

function mostrarFoto(src) {
    divFotoMsg.textContent = "";
    if (!src) {
        prevFoto.style.display = "none";
        prevFoto.removeAttribute("src");
        prevStage.classList.remove("com-foto");
        return;
    }
    prevFoto.style.display = "";
    prevFoto.src = src;
    prevStage.classList.add("com-foto");
}

// Link quebrado ou que não é imagem: avisa e volta ao desenho do carro
prevFoto.addEventListener("error", function () {
    if (!prevFoto.getAttribute("src")) return;
    mostrarFoto(null);
    divFotoMsg.textContent = "Não foi possível carregar a imagem deste endereço.";
});

fileFoto.addEventListener("change", function () {
    const arq = fileFoto.files[0];
    if (!arq) { mostrarFoto(fotoInicial); return; }

    if (!arq.type.startsWith("image/") || arq.size > TAMANHO_MAX) {
        fileFoto.value = "";
        mostrarFoto(fotoInicial);
        divFotoMsg.textContent = arq.size > TAMANHO_MAX
            ? "A imagem é muito grande (máximo de 5 MB)."
            : "O arquivo escolhido não é uma imagem.";
        return;
    }

    txtUrl.value = "";                       // só uma das opções vale
    if (chkRemover) chkRemover.checked = false;
    mostrarFoto(URL.createObjectURL(arq));   // mostra no card antes de gravar
});

txtUrl.addEventListener("input", function () {
    clearTimeout(timerUrl);
    timerUrl = setTimeout(function () {
        const url = txtUrl.value.trim();
        fileFoto.value = "";                 // só uma das opções vale
        if (chkRemover) chkRemover.checked = false;
        mostrarFoto(url || fotoInicial);
    }, 500);
});

if (chkRemover) {
    chkRemover.addEventListener("change", function () {
        if (chkRemover.checked) {
            fileFoto.value = "";
            txtUrl.value = "";
            mostrarFoto(null);
        } else {
            mostrarFoto(fotoInicial);
        }
    });
}

// ---------- 3) Gravar via AJAX ----------
form.addEventListener("submit", function (e) {
    e.preventDefault();
    divMsgErro.style.display = "none";
    btnGravar.disabled = true;

    const xhttp = new XMLHttpRequest();
    xhttp.open("POST", urlBase + "/api/salvar_veiculo.php");
    xhttp.onload = function () {
        const erros = xhttp.responseText.trim();
        if (xhttp.status === 200 && erros === "") {
            window.location = "listar.php"; // gravou: volta para a lista
            return;
        }
        divMsgErro.textContent = erros || "Erro inesperado ao gravar.";
        divMsgErro.style.display = "block";
        btnGravar.disabled = false;
    };
    xhttp.onerror = function () {
        divMsgErro.textContent = "Não foi possível falar com o servidor.";
        divMsgErro.style.display = "block";
        btnGravar.disabled = false;
    };
    xhttp.send(new FormData(form)); // envia os campos do formulário por POST
});

// Estado inicial (ao editar, já vem marca/modelo/placa preenchidos)
carregarModelos();
if (txtPlaca.value.trim() !== "") validarPlaca();