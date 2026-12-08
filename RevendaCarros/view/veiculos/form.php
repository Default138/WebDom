<?php
#Página com o formulário de veículos (usada por inserir.php e alterar.php)
#Variáveis esperadas: $veiculo (Veiculo ou null) e $idMarca (marca selecionada)

require_once(__DIR__ . "/../../controller/MarcaController.php");
require_once(__DIR__ . "/../../model/Veiculo.php");
require_once(__DIR__ . "/../../util/Visual.php");

//Inclui a página que valida se o usuário está logado
require_once(__DIR__ . "/../login/verifica.php");

require_once(__DIR__ . "/../include/header.php");
require_once(__DIR__ . "/../include/menu.php");

//Lista de marcas para carregar o select
$marcas = (new MarcaController())->listar();
$editando = $veiculo && $veiculo->getId() > 0;
$corAtual = $veiculo ? $veiculo->getCor() : null;
$nomeModelo = $veiculo && $veiculo->getModelo() ? (string) $veiculo->getModelo()->getNome() : '';
$categoriaAtual = $veiculo && $veiculo->getModelo() ? $veiculo->getModelo()->getCategoria() : null;
$temImagem = $veiculo && $veiculo->getImagem();
$imagemLink = $temImagem && $veiculo->imagemEhLink();
?>

<span id="confUrlBase" data-url-base="<?= BASE_URL ?>"></span>

<div class="mb-4">
    <h2 class="secao-titulo mb-0"><?= $editando ? 'Alterar' : 'Novo' ?> veículo</h2>
    <div class="secao-sub">Preencha os dados abaixo. Os campos são validados na hora.</div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <form name="frmCadastroVeiculo" id="frmVeiculo" class="form-card" method="POST" novalidate>
            <input type="hidden" name="id" id="hidId" value="<?= $veiculo ? $veiculo->getId() : 0 ?>" />

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="txtPlaca" class="form-label">Placa</label>
                    <input type="text" id="txtPlaca" name="placa" maxlength="8" autocomplete="off"
                        class="form-control input-placa" placeholder="ABC1D23"
                        value="<?= h($veiculo ? $veiculo->getPlaca() : '') ?>" />
                    <div id="divPlacaMsg" class="form-text">Formato ABC1234 ou ABC1D23.</div>
                </div>

                <div class="col-md-6">
                    <label for="txtAno" class="form-label">Ano</label>
                    <input type="number" id="txtAno" name="ano" class="form-control"
                        min="1950" max="<?= date('Y') + 1 ?>" placeholder="<?= date('Y') ?>"
                        value="<?= h($veiculo ? $veiculo->getAno() : '') ?>" />
                </div>

                <div class="col-md-6">
                    <label for="selMarca" class="form-label">Marca</label>
                    <select id="selMarca" name="marca" class="form-select">
                        <option value="0">---Selecione---</option>
                        <?php foreach($marcas as $m): ?>
                            <option value="<?= $m->getId() ?>"
                                <?= $idMarca == $m->getId() ? 'selected' : '' ?>>
                                <?= h($m) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Modelo digitado. As sugestões (datalist) vêm via AJAX conforme a marca -->
                <div class="col-md-6">
                    <label for="txtModelo" class="form-label">Modelo</label>
                    <input type="text" id="txtModelo" name="modelo" list="listaModelos"
                        maxlength="<?= Modelo::NOME_MAX ?>" autocomplete="off"
                        class="form-control" placeholder="Digite o modelo"
                        value="<?= h($nomeModelo) ?>" />
                    <datalist id="listaModelos"></datalist>
                    <div class="form-text"><span id="spnModeloQtd"><?= mb_strlen($nomeModelo) ?></span>/<?= Modelo::NOME_MAX ?> caracteres</div>
                </div>

                <div class="col-md-6">
                    <label for="selCategoria" class="form-label">Categoria</label>
                    <select id="selCategoria" name="categoria" class="form-select">
                        <option value="">---Selecione---</option>
                        <?php foreach(Modelo::CATEGORIAS as $cat): ?>
                            <option value="<?= h($cat) ?>"
                                <?= $categoriaAtual === $cat ? 'selected' : '' ?>><?= h($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="selCor" class="form-label">Cor</label>
                    <select id="selCor" name="cor" class="form-select">
                        <option value="" data-hex="#9ca3af">---Selecione---</option>
                        <?php foreach(Veiculo::CORES as $nome => $hex): ?>
                            <option value="<?= h($nome) ?>" data-hex="<?= $hex ?>"
                                <?= $corAtual === $nome ? 'selected' : '' ?>><?= h($nome) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="txtKm" class="form-label">Quilometragem</label>
                    <div class="input-group">
                        <input type="number" id="txtKm" name="km" class="form-control" min="0"
                            value="<?= h($veiculo ? $veiculo->getKm() : '') ?>" />
                        <span class="input-group-text">km</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="txtPreco" class="form-label">Preço</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="number" id="txtPreco" name="preco" class="form-control"
                            min="0" step="0.01"
                            value="<?= h($veiculo ? $veiculo->getPreco() : '') ?>" />
                    </div>
                </div>

                <!-- Foto do veículo (opcional): arquivo do computador OU link -->
                <div class="col-12">
                    <label class="form-label">Foto do veículo
                        <span class="text-secondary fw-normal">(opcional)</span></label>

                    <ul class="nav nav-pills nav-pills-foto mb-2">
                        <li class="nav-item">
                            <button type="button" class="nav-link <?= $imagemLink ? '' : 'active' ?>"
                                data-bs-toggle="pill" data-bs-target="#abaArquivo">
                                <i class="bi bi-upload"></i> Do computador</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link <?= $imagemLink ? 'active' : '' ?>"
                                data-bs-toggle="pill" data-bs-target="#abaLink">
                                <i class="bi bi-link-45deg"></i> Colar link</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade <?= $imagemLink ? '' : 'show active' ?>" id="abaArquivo">
                            <input type="file" id="fileFoto" name="foto" class="form-control"
                                accept="image/jpeg,image/png,image/webp,image/gif" />
                            <div class="form-text">JPG, PNG, WEBP ou GIF, até 5 MB.</div>
                        </div>
                        <div class="tab-pane fade <?= $imagemLink ? 'show active' : '' ?>" id="abaLink">
                            <input type="url" id="txtImagemUrl" name="imagem_url" class="form-control"
                                placeholder="https://exemplo.com/foto-do-carro.jpg" maxlength="255"
                                value="<?= $imagemLink ? h($veiculo->getImagem()) : '' ?>" />
                            <div class="form-text">Cole o endereço de uma imagem da internet.</div>
                        </div>
                    </div>

                    <?php if ($temImagem): ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="chkRemoverImagem"
                                name="remover_imagem" value="1" />
                            <label class="form-check-label" for="chkRemoverImagem">
                                Remover a foto atual (voltar ao desenho do carro)</label>
                        </div>
                    <?php endif; ?>

                    <div id="divFotoMsg" class="form-text text-danger"></div>
                </div>
            </div>

            <div id="divMsgErro" class="alert alert-danger msg-erro mt-3 mb-0" style="display: none;"></div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" id="btnGravar" class="btn btn-accent">
                    <i class="bi bi-check2-circle"></i> Gravar</button>
                <a href="listar.php" class="btn btn-outline-secondary" style="border-radius: 12px;">Voltar</a>
            </div>
        </form>
    </div>

    <!-- Pré-visualização: o carro muda de cor conforme a escolha -->
    <div class="col-lg-5">
        <div class="car-card preview-card" id="cardPreview"
             style="--car: <?= $veiculo ? h($veiculo->getCorHex()) : '#9ca3af' ?>">
            <div class="car-stage<?= $temImagem ? ' com-foto' : '' ?>" id="prevStage">
                <span class="tag tag-marca" id="prevMarca">Marca</span>
                <span class="tag tag-cat">Pré-visualização</span>
                <?= svgCarro() ?>
                <img class="car-foto" id="prevFoto" alt="Pré-visualização da foto" referrerpolicy="no-referrer"
                     src="<?= $temImagem ? h($veiculo->getImagemUrl()) : '' ?>"
                     <?= $temImagem ? '' : 'style="display: none;"' ?> />
            </div>
            <div class="car-body">
                <h5 class="car-modelo" id="prevModelo">Modelo</h5>
                <div class="car-sub"><span id="prevCor">Cor</span> · <span id="prevAno">Ano</span></div>
                <div class="car-preco mt-3" id="prevPreco">R$ 0,00</div>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/js/veiculos_form.js"></script>

<?php
require_once(__DIR__ . "/../include/footer.php");
?>