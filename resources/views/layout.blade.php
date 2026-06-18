<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Sistema de Cursos</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="/favicon.ico">
</head>

<body>

    <header>
        <h1>Sistema de Cursos e Estudantes</h1>

        @auth
            <nav>
                <a href="/cursos">Cursos</a>
                <a href="/estudantes">Estudantes</a>
                <a href="/cursos/relatorio">Relatório</a>
                <a href="/logout">Sair</a>

            </nav>
        @endauth
    </header>

    <div class="container">
        @yield('conteudo')
    </div>

    <div id="modalExcluir" class="modal">
        <div class="modal-conteudo">
            <h3>Confirmar Exclusão</h3>

            <p>Tem certeza que deseja excluir?</p>

            <button class="btn-cancelar" onclick="fecharModal()">
                Cancelar
            </button>

            <button class="btn-confirmar" id="btnConfirmar">
                Excluir
            </button>
        </div>
    </div>

    <script>
        let formularioAtual;

        function abrirModal(event) {
            event.preventDefault();

            formularioAtual = event.target;

            document.getElementById('modalExcluir').style.display = 'block';
        }

        function fecharModal() {
            document.getElementById('modalExcluir').style.display = 'none';
        }

        document.getElementById('btnConfirmar').onclick = function () {
            formularioAtual.submit();
        };
    </script>

    <script>
setTimeout(() => {

    document.querySelectorAll('.alert-success, .alert-erro-estudante')
        .forEach(alerta => {

            alerta.style.opacity = '0';

            setTimeout(() => alerta.remove(), 500);

        });

}, 3000);
</script>
</body>

</html>