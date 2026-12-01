// Listagem de veículos
//  - Ficha do veículo em um card/modal (GET, JSON)  -> api/detalhe_veiculo.php
//  - Filtro de marca e busca (feito no navegador)

const urlBase = document.getElementById("confUrlBase").dataset.urlBase;

// ---------- Ficha do veículo via AJAX ----------
const modalEl = document.getElementById("modalFicha");
// O Bootstrap é carregado no rodapé (depois deste script), então o modal
// só é criado na primeira vez em que for usado.
let modalFicha = null;
function getModal() {
    if (modalFicha === null)
        modalFicha = new bootstrap.Modal(modalEl);
    return modalFicha;
}
const fichaConteudo = document.getElementById("fichaConteudo");

function criar(tag, classe, texto) {
    const el = document.createElement(tag);
    if (classe) el.className = classe;
    if (texto !== undefined) el.textContent = texto;
    return el;
}

function itemFicha(rotulo, valor) {
    const item = criar("div", "ficha-item");
    item.appendChild(criar("small", "", rotulo));
    item.appendChild(criar("strong", "", valor));
    return item;
}

function mostrarFicha(v) {
    fichaConteudo.innerHTML = "";
    fichaConteudo.style.setProperty("--car", v.corHex);

    // Palco com o carro pintado na cor do veículo
    const palco = criar("div", "ficha-stage");
    palco.appendChild(document.getElementById("tplCarro").content.cloneNode(true));

    // Se o veículo tem foto, ela cobre o palco (se falhar, o desenho do carro continua lá)
    if (v.imagemUrl) {
        const foto = criar("img", "car-foto");
        foto.alt = v.marca + " " + v.modelo;
        foto.referrerPolicy = "no-referrer";
        foto.onerror = function () { palco.classList.remove("com-foto"); foto.remove(); };
        foto.src = v.imagemUrl;
        palco.classList.add("com-foto");
        palco.appendChild(foto);
    }
    const fechar = criar("button", "btn-close position-absolute top-0 end-0 m-3");
    fechar.type = "button";
    fechar.setAttribute("data-bs-dismiss", "modal");
    palco.appendChild(fechar);
    fichaConteudo.appendChild(palco);

    const corpo = criar("div", "p-4");

    const topo = criar("div", "d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3");
    const titulo = criar("div");
    titulo.appendChild(criar("div", "text-uppercase fw-bold small text-secondary", v.marca + " · " + v.categoria));
    titulo.appendChild(criar("h3", "fw-bold mb-0", v.modelo));
    topo.appendChild(titulo);

    const placa = criar("div", "placa");
    placa.appendChild(criar("span", "placa-top", "BRASIL"));
    placa.appendChild(criar("span", "placa-num", v.placa));
    topo.appendChild(placa);
    corpo.appendChild(topo);

    const grade = criar("div", "ficha-grid");
    grade.appendChild(itemFicha("Ano", v.ano));
    grade.appendChild(itemFicha("Cor", v.cor));
    grade.appendChild(itemFicha("Quilometragem", v.kmFormatado));
    grade.appendChild(itemFicha("Origem da marca", v.pais));
    corpo.appendChild(grade);

    const rodape = criar("div", "d-flex justify-content-between align-items-center mt-4");
    rodape.appendChild(criar("div", "ficha-preco", v.precoFormatado));
    const editar = criar("a", "btn btn-accent");
    editar.href = "alterar.php?id=" + v.id;
    editar.textContent = "Editar veículo";
    rodape.appendChild(editar);
    corpo.appendChild(rodape);

    fichaConteudo.appendChild(corpo);
}

function mostrarCarregando() {
    fichaConteudo.innerHTML = "";
    const c = criar("div", "p-5 text-center");
    c.appendChild(criar("div", "spinner-border text-danger"));
    fichaConteudo.appendChild(c);
}

function abrirFicha(id) {
    mostrarCarregando();
    getModal().show();

    const xhttp = new XMLHttpRequest();
    xhttp.open("GET", urlBase + "/api/detalhe_veiculo.php?id=" + id);
    xhttp.onload = function () {
        if (xhttp.status !== 200) {
            fichaConteudo.innerHTML = "";
            fichaConteudo.appendChild(criar("div", "p-5 text-center text-danger", "Veículo não encontrado."));
            return;
        }
        mostrarFicha(JSON.parse(xhttp.responseText));
    };
    xhttp.onerror = function () {
        fichaConteudo.innerHTML = "";
        fichaConteudo.appendChild(criar("div", "p-5 text-center text-danger", "Erro ao falar com o servidor."));
    };
    xhttp.send();
}

document.querySelectorAll(".btn-ver").forEach(btn =>
    btn.addEventListener("click", () => abrirFicha(btn.dataset.id)));

// ---------- Filtros ----------
const txtBusca = document.getElementById("txtBusca");
const selFiltroMarca = document.getElementById("selFiltroMarca");
const spnQtd = document.getElementById("spnQtd");
const divSem = document.getElementById("divSemResultado");

function filtrar() {
    const termo = txtBusca.value.trim().toLowerCase();
    const marca = selFiltroMarca.value;
    let visiveis = 0;

    document.querySelectorAll(".car-col").forEach(col => {
        const ok = (marca === "0" || col.dataset.marca === marca) &&
                   col.dataset.busca.includes(termo);
        col.style.display = ok ? "" : "none";
        if (ok) visiveis++;
    });

    spnQtd.textContent = visiveis;
    divSem.style.display = (visiveis === 0 && document.querySelector(".car-col")) ? "block" : "none";
}

txtBusca.addEventListener("input", filtrar);
selFiltroMarca.addEventListener("change", filtrar);
