<?php
#Funções de apoio para montar o visual (SVG do carro e card de veículo)

require_once(__DIR__ . "/../model/Veiculo.php");

//Escapa texto para exibir em HTML com segurança
function h($texto): string {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

//Desenho do carro em SVG. A cor da lataria vem da variável CSS --car
function svgCarro(): string {
    return '<svg class="car-svg" viewBox="0 0 300 130" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Carro">'
        . '<defs><linearGradient id="brilho" x1="0" y1="0" x2="0" y2="1">'
        . '<stop offset="0" stop-color="#fff" stop-opacity=".45"/><stop offset=".55" stop-color="#fff" stop-opacity="0"/>'
        . '<stop offset="1" stop-color="#000" stop-opacity=".18"/></linearGradient></defs>'
        . '<ellipse cx="150" cy="118" rx="128" ry="7" fill="rgba(15,23,42,.22)"/>'
        . '<path class="car-lataria" d="M14 94 C14 82 22 76 36 73 L74 52 C86 44 100 40 118 40 L186 40 C202 40 214 45 226 56 L252 72 C270 75 286 81 286 94 L286 102 L14 102 Z"/>'
        . '<path d="M14 94 C14 82 22 76 36 73 L74 52 C86 44 100 40 118 40 L186 40 C202 40 214 45 226 56 L252 72 C270 75 286 81 286 94 L286 102 L14 102 Z" fill="url(#brilho)"/>'
        . '<path d="M82 56 L103 47 L146 47 L146 71 L68 71 Z" fill="#cfe6f6" opacity=".92"/>'
        . '<path d="M153 47 L188 47 C197 47 204 52 211 59 L226 71 L153 71 Z" fill="#cfe6f6" opacity=".92"/>'
        . '<rect x="148" y="47" width="3" height="40" fill="rgba(0,0,0,.25)"/>'
        . '<rect x="14" y="96" width="272" height="6" rx="3" fill="rgba(0,0,0,.2)"/>'
        . '<path d="M268 82 L286 86 L286 92 L266 92 Z" fill="#fde68a"/>'
        . '<path d="M14 86 L26 84 L26 92 L14 94 Z" fill="#ef4444"/>'
        . '<circle cx="82" cy="102" r="23" fill="#0f172a"/><circle cx="82" cy="102" r="17" fill="#1f2937"/>'
        . '<circle cx="82" cy="102" r="9" fill="#d1d5db"/><circle cx="82" cy="102" r="3.5" fill="#6b7280"/>'
        . '<circle cx="222" cy="102" r="23" fill="#0f172a"/><circle cx="222" cy="102" r="17" fill="#1f2937"/>'
        . '<circle cx="222" cy="102" r="9" fill="#d1d5db"/><circle cx="222" cy="102" r="3.5" fill="#6b7280"/>'
        . '</svg>';
}

//Placa no estilo Mercosul
function htmlPlaca(?string $placa): string {
    return '<div class="placa"><span class="placa-top">BRASIL</span>'
         . '<span class="placa-num">' . h($placa) . '</span></div>';
}

//Card de um veículo. Se $acoes = true, mostra os botões ver/editar/excluir
function cardVeiculo(Veiculo $v, bool $acoes = true): string {
    $marca = $v->getModelo()->getMarca();
    ob_start(); ?>
    <div class="col-12 col-md-6 col-xl-4 car-col"
         data-marca="<?= h($marca->getId()) ?>"
         data-busca="<?= h(mb_strtolower($marca . " " . $v->getModelo() . " " . $v->getPlaca() . " " . $v->getCor())) ?>">
        <article class="car-card" style="--car: <?= h($v->getCorHex()) ?>">
            <?php $foto = $v->getImagemUrl(); ?>
            <div class="car-stage<?= $foto ? ' com-foto' : '' ?>">
                <span class="tag tag-marca"><?= h($marca) ?></span>
                <span class="tag tag-cat"><?= h($v->getModelo()->getCategoria()) ?></span>
                <?= svgCarro() ?>
                <?php if ($foto): ?>
                    <!-- Se a imagem não carregar (link quebrado), volta a mostrar o desenho do carro -->
                    <img class="car-foto" src="<?= h($foto) ?>" loading="lazy"
                         alt="<?= h($marca . ' ' . $v->getModelo()) ?>" referrerpolicy="no-referrer"
                         onerror="this.parentNode.classList.remove('com-foto'); this.remove();" />
                <?php endif; ?>
            </div>
            <div class="car-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <h5 class="car-modelo"><?= h($v->getModelo()) ?></h5>
                        <div class="car-sub"><?= h($marca) ?> · <?= h($v->getAno()) ?></div>
                    </div>
                    <?= htmlPlaca($v->getPlaca()) ?>
                </div>
                <ul class="car-specs">
                    <li><i class="bi bi-speedometer2"></i> <?= h($v->getKmFormatado()) ?></li>
                    <li><span class="cor-dot"></span> <?= h($v->getCor()) ?></li>
                    <li><i class="bi bi-geo-alt"></i> <?= h($marca->getPais()) ?></li>
                </ul>
                <div class="car-footer">
                    <div class="car-preco"><?= h($v->getPrecoFormatado()) ?></div>
                    <?php if ($acoes): ?>
                    <div class="car-acoes">
                        <button type="button" class="btn btn-ficha btn-ver"
                                data-id="<?= $v->getId() ?>">
                            <i class="bi bi-eye"></i> Ver ficha</button>
                        <a class="btn-icone" title="Editar"
                           href="alterar.php?id=<?= $v->getId() ?>"><i class="bi bi-pencil-square"></i></a>
                        <a class="btn-icone btn-icone-perigo" title="Excluir"
                           href="excluir.php?id=<?= $v->getId() ?>"
                           onclick="return confirm('Confirma a exclusão do <?= h($marca . ' ' . $v->getModelo()) ?> (<?= h($v->getPlaca()) ?>)?')"><i class="bi bi-trash3"></i></a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    </div>
    <?php
    return ob_get_clean();
}
