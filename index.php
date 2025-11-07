<?php
require_once 'config/conexao.php';
include 'templates/cabecalho.php';
?>

<h2 class="titulo-pagina">Últimas Notícias</h2>
<p class="subtitulo">Acompanhe as principais atualizações do mundo da tecnologia e da inovação.</p>

<div class="noticias-container">
    <?php
    $sql = "SELECT titulo, conteudo, data_publicacao FROM noticias ORDER BY data_publicacao DESC";
    $resultado = $conexao->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        while ($noticia = $resultado->fetch_assoc()) {
            $data = new DateTime($noticia['data_publicacao']);
            $data_formatada = $data->format('d/m/Y H:i');
            $conteudo_curto = mb_substr($noticia['conteudo'], 0, 250);
            if (mb_strlen($noticia['conteudo']) > 250) {
                $conteudo_curto .= "...";
            }

            echo '<article class="card">';
            echo '  <div class="card-conteudo">';
            echo '      <h3>' . htmlspecialchars($noticia['titulo']) . '</h3>';
            echo '      <p>' . htmlspecialchars($conteudo_curto) . '</p>';
            echo '      <div class="card-meta">Publicado em: ' . $data_formatada . '</div>';
            echo '  </div>';
            echo '</article>';
        }
    } else {
        echo "<p>Nenhuma notícia encontrada no banco de dados.</p>";
    }

    $conexao->close();
    ?>
</div>

<?php include 'templates/rodape.php'; ?>
