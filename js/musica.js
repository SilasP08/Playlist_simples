let musicaAtualId = null;
function abrirModal(playlist) {

    musicaAtualId = musica.id;

    document.getElementById('modalPlaylist').style.display = 'block';

    document.getElementById('id').value = musica.id;
    document.getElementById('nome').value = playlist.nome;
    document.getElementById('tempo').value = playlist.tempo;
    document.getElementById('cantor').value = playlist.cantor;
    document.getElementById('genero').value = playlist.genero;
    document.getElementById('link').value = playlist.link;
}
function fecharModal() {
    document.getElementById('modalPlaylist').style.display = 'none';
}
function excluirMusica() {

    if (!confirm("Tem certeza que deseja excluir este produto?")) {
        return;
    }

    window.location.href = "excluir_produto.php?id=" + produtoAtualId;
}