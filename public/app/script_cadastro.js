
document.addEventListener('DOMContentLoaded', function () {
    const tipoUsuario = document.getElementById('tipoUsuarioId');
    const usuarioCliente = document.querySelectorAll('.usuario_cliente');
    const usuarioPrestador = document.querySelectorAll('.usuario_prestador');

    // Alternar visibilidade da senha ao clicar no ícone
    const passwordIcons = document.querySelectorAll('.password-icon');
    passwordIcons.forEach(icon => {
        icon.addEventListener('click', function () {
            const input = this.parentElement.querySelector('.form-control');
            input.type = input.type === 'password' ? 'text' : 'password';
            this.classList.toggle('fa-eye');
        });
    });

    // Alternar visibilidade da senha ao clicar no ícone
    $('.password-icon').on('click', function() {
        const input = $(this).prev('input');
        const type = input.attr('type') === 'password' ? 'text' : 'password';
        input.attr('type', type);
        $(this).toggleClass('fa-eye-slash fa-eye');
    });

    // Consulta CEP automática --> coleta os dados via elementByID
    const cepInput = document.getElementById('cep');
    const addressInput = document.getElementById('rua');
    const bairroInput = document.getElementById('bairro');
    const cidadeInput = document.getElementById('cidade');
    const estadoInput = document.getElementById('estado');

    // Evento ao perder o foco do campo CEP
    cepInput.addEventListener('blur', () => {
        const cep = cepInput.value.replace(/\D/g, '');

        if (cep.length !== 8) {
            document.getElementById('cep-message').textContent = 'CEP inválido.';
            return;
        }

        // Consulta da API ViaCEP
        fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(data => {
                if (data.erro) {
                    document.getElementById('cep-message').textContent = 'CEP não encontrado.';
                    return;
                }

                addressInput.value = data.logradouro;
                bairroInput.value = data.bairro;
                cidadeInput.value = data.localidade;
                estadoInput.value = data.uf;
                document.getElementById('cep-message').textContent = '';
            })
            .catch(() => {
                document.getElementById('cep-message').textContent = 'Erro ao buscar o CEP.';
            });
    });

    // Máscaras para campos de formulário
    $('#cpf').mask('000.000.000-00');
    $('#cnpj').mask('00.000.000/0000-00');
    $('#telefone').mask('(00) 00000-0000');
    $('#cep').mask('00000-000');

    function toggleCliente() {
        // Verifica se o valor selecionado é "Cliente"
        if (tipoUsuario.value.toLowerCase() === 'cliente' || tipoUsuario.value.toLowerCase() === 'empresa') {
            usuarioCliente.forEach(el => el.style.display = 'block');
        } else {
            usuarioCliente.forEach(el => el.style.display = 'none');
        }
    }

    function togglePrestador() {
        // Verifica se o valor selecionado é "Prestador"
        if (tipoUsuario.value.toLowerCase() === 'prestador' || tipoUsuario.value.toLowerCase() === 'empresa') {
            usuarioPrestador.forEach(el => el.style.display = 'block');
        } else {
            usuarioPrestador.forEach(el => el.style.display = 'none');
        }
    }
    
    window.toggleServicoInputs = function (Id) {
        const detalhes = document.getElementById('detalhes_' + Id);
        const checkbox = document.getElementById('check_' + Id);

        if (checkbox.checked) {
            detalhes.style.display = 'block';
        } else {
            detalhes.style.display = 'none';

            // Limpa os campos se desmarcado
            detalhes.querySelectorAll('input, textarea').forEach(input => {
                input.value = '';
            });
        }
    };

    // Executa ao carregar a página
    toggleCliente();
    togglePrestador();

    // Executa ao mudar o tipo de usuário
    tipoUsuario.addEventListener('change', toggleCliente);
    tipoUsuario.addEventListener('change', togglePrestador);

});

