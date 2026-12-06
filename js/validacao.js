
function mostrarErro(campo, mensagem) {
  campo.classList.add("is-invalid");
  campo.classList.remove("is-valid");

  let erro = document.getElementById("erro_" + campo.id);
  erro.textContent = mensagem;
  erro.classList.add("d-block");
}

function mostrarSucesso(campo) {
  campo.classList.add("is-valid");
  campo.classList.remove("is-invalid");

  let erro = document.getElementById("erro_" + campo.id);
  erro.textContent = "";
  erro.classList.remove("d-block");
}


function validarTexto(campo, mensagem) {
  if (campo.value.trim() === "") {
    mostrarErro(campo, mensagem);
    return false;
  }
  mostrarSucesso(campo);
  return true;
}

function validarEmail(campo) {
  let email = campo.value.trim();

  if (email === "") {
    mostrarErro(campo, "Informe o e-mail.");
    return false;
  }
  if (!email.includes("@") || !email.includes(".")) {
    mostrarErro(campo, "E-mail inválido. Ex.: nome@exemplo.com");
    return false;
  }
  mostrarSucesso(campo);
  return true;
}

function validarTelefone(campo) {
  let numeros = campo.value.replace(/\D/g, ""); 

  if (campo.value.trim() === "") {
    mostrarErro(campo, "Informe o telefone.");
    return false;
  }
  if (numeros.length !== 10 && numeros.length !== 11) {
    mostrarErro(campo, "Telefone inválido. Use DDD + número.");
    return false;
  }
  mostrarSucesso(campo);
  return true;
}

function validarCPF(campo) {
  let numeros = campo.value.replace(/\D/g, "");

  if (campo.value.trim() === "") {
    mostrarErro(campo, "Informe o CPF.");
    return false;
  }
  if (numeros.length !== 11) {
    mostrarErro(campo, "CPF inválido. Ele deve ter 11 números.");
    return false;
  }
  mostrarSucesso(campo);
  return true;
}

function validarQuantidade(campo) {
  let numero = Number(campo.value);

  if (campo.value.trim() === "") {
    mostrarErro(campo, "Informe quantas pessoas moram na unidade.");
    return false;
  }
  if (numero < 1 || numero > 20) {
    mostrarErro(campo, "Digite um número entre 1 e 20.");
    return false;
  }
  mostrarSucesso(campo);
  return true;
}

function validarMensagem(campo) {
  if (campo.value.trim().length < 10) {
    mostrarErro(campo, "A mensagem precisa ter pelo menos 10 caracteres.");
    return false;
  }
  mostrarSucesso(campo);
  return true;
}

function validarAceite(campo) {
  if (!campo.checked) {
    mostrarErro(campo, "É necessário autorizar o uso dos dados.");
    return false;
  }
  mostrarSucesso(campo);
  return true;
}

function validarSituacao(form) {
  let marcado = form.querySelector('input[name="situacao_moradia"]:checked');
  let radios = form.querySelectorAll('input[name="situacao_moradia"]');
  let erro = document.getElementById("erro_situacao_moradia");

  if (marcado === null) {
    for (let i = 0; i < radios.length; i++) {
      radios[i].classList.add("is-invalid");
    }
    erro.textContent = "Escolha a situação da moradia.";
    erro.classList.add("d-block");
    return false;
  }

  for (let i = 0; i < radios.length; i++) {
    radios[i].classList.remove("is-invalid");
  }
  erro.textContent = "";
  erro.classList.remove("d-block");
  return true;
}

function limparFormulario(form) {
  form.reset();

  let campos = form.querySelectorAll(".is-valid, .is-invalid");
  for (let i = 0; i < campos.length; i++) {
    campos[i].classList.remove("is-valid", "is-invalid");
  }

  let erros = form.querySelectorAll(".invalid-feedback");
  for (let i = 0; i < erros.length; i++) {
    erros[i].textContent = "";
    erros[i].classList.remove("d-block");
  }
}

let formCadastro = document.getElementById("form-cadastro");

if (formCadastro !== null) {
  formCadastro.addEventListener("submit", function (evento) {
    evento.preventDefault(); 

    
    let tudoOk = true;

    if (!validarTexto(document.getElementById("nome_morador"), "Informe o nome completo.")) tudoOk = false;
    if (!validarCPF(document.getElementById("cpf_morador"))) tudoOk = false;
    if (!validarTexto(document.getElementById("data_nascimento"), "Informe a data de nascimento.")) tudoOk = false;
    if (!validarTelefone(document.getElementById("telefone_morador"))) tudoOk = false;
    if (!validarEmail(document.getElementById("email_morador"))) tudoOk = false;
    if (!validarTexto(document.getElementById("bloco_residencial"), "Selecione o bloco.")) tudoOk = false;
    if (!validarTexto(document.getElementById("numero_apartamento"), "Informe o apartamento.")) tudoOk = false;
    if (!validarTexto(document.getElementById("tempo_moradia"), "Selecione há quanto tempo mora no bairro.")) tudoOk = false;
    if (!validarSituacao(formCadastro)) tudoOk = false;
    if (!validarQuantidade(document.getElementById("qtd_moradores"))) tudoOk = false;
    if (!validarAceite(document.getElementById("aceite_termos"))) tudoOk = false;

    if (tudoOk) {
      formCadastro.submit(); // so envia ao PHP se passou na validacao do navegador
    }
  });
}

let formContato = document.getElementById("form-contato");

if (formContato !== null) {
  formContato.addEventListener("submit", function (evento) {
    evento.preventDefault();

    let tudoOk = true;

    if (!validarTexto(document.getElementById("nome_contato"), "Informe seu nome.")) tudoOk = false;
    if (!validarEmail(document.getElementById("email_contato"))) tudoOk = false;
    if (!validarTexto(document.getElementById("assunto_contato"), "Selecione o assunto.")) tudoOk = false;
    if (!validarMensagem(document.getElementById("mensagem_contato"))) tudoOk = false;

    let alerta = document.getElementById("mensagem_sucesso");

    if (tudoOk) {
      alerta.classList.remove("d-none");
      limparFormulario(formContato);
    } else {
      alerta.classList.add("d-none");
    }
  });
}