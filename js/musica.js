let playlistAtualId = null;
function abrirModal(playlist) {

    playlistAtualId = playlist.id;

    document.getElementById('modalPlaylist').style.display = 'block';

    document.getElementById('id').value = playlist.id;
    document.getElementById('nome').value = playlist.nome;
    document.getElementById('tempo').value = playlist.tempo;
    document.getElementById('nome_a').value = playlist.cantor;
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

    window.location.href = "excluir_musica.php?id=" + playlistAtualId;
}


