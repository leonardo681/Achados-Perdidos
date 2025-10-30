function abrirModal(nome, periodo, sala, disciplina, local, modelo, horario, descricao, imagem) {
    document.getElementById('modal-titulo').innerText = nome;
    document.getElementById('modal-periodo').innerHTML = "<strong>Período:</strong> " + periodo;
    document.getElementById('modal-sala').innerHTML = "<strong>Sala:</strong> " + sala;
    document.getElementById('modal-disciplina').innerHTML = "<strong>Disciplina:</strong> " + disciplina;
    document.getElementById('modal-local').innerHTML = "<strong>Local:</strong> " + local;
    document.getElementById('modal-modelo').innerHTML = "<strong>Modelo/Marca:</strong> " + modelo;
    document.getElementById('modal-horario').innerHTML = "<strong>Horário/Data:</strong> " + horario;
    document.getElementById('modal-descricao').innerHTML = "<strong>Descrição:</strong> " + descricao;
    document.getElementById('modal-img').src = imagem;

    document.getElementById('meuModal').style.display = "block";
}

function fecharModal() {
    document.getElementById('meuModal').style.display = "none";
}