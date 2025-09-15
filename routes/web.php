<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AtendenteController;
use App\Http\Controllers\ServicosController;

use App\Http\Middleware\CheckIsLogged;
use App\Http\Middleware\CheckIsNotLogged;

use App\Http\Middleware\CheckIsLoggedAdmin;
use App\Http\Middleware\CheckIsNotLoggedAdmin;

use App\Http\Middleware\CheckSession;


// ROTAS DE CLIENTE



Route::middleware([CheckIsNotLogged::class])->group(function () {
    Route::get('/login-user', [AuthController::class, 'loginUser'])->name('login-user');
    Route::post('/usuarioLoginSubmit', [AuthController::class, 'logarUser'])->name('loginUsuarioSubmit');
    Route::post('/cadastroSubmit', [AuthController::class, 'cadastrarUser'])->name('cadastroUsuarioSubmit');
});


Route::middleware([CheckIsLogged::class, CheckSession::class])->group(function () {
    Route::get('/', [MainController::class, 'main'])->name('main');
    Route::get('/editar-usuario', [MainController::class, 'editarUsuario'])->name('editarUsuario');
    Route::post('/editar-usuario-submit', [MainController::class, 'editarUsuarioSubmit'])->name('editarUsuarioSubmit');
    Route::get('/minhas-reservas', [MainController::class, 'minhasReservas'])->name('minhasReservas');

    Route::get('/agendamento/{servico_id}', [ServicosController::class, 'agendar'])->name('agendamento');
    Route::post('/agendamento/horarios-disponiveis', [ServicosController::class, 'getHorariosDisponiveis'])->name('horariosDisponiveis');
    Route::post('/agendamento-submit', [ServicosController::class, 'submitAgendamento'])->name('submitAgendamento');

    Route::post('/reservas/cancelar/{reserva_id}', [ServicosController::class, 'reservasCancelar'])->name('reservasCancelar');

   
});


// ROTAS DE ADMIN

Route::middleware([CheckIsNotLoggedAdmin::class])->group(function () {
    Route::get('/emitente/cadastroEmitente', [AuthController::class, 'cadastroEmitente'])->name('cadastroEmitente');
    Route::post('/emitente/cadastroEmitenteSubmit', [AuthController::class, 'emitenteSubmit'])->name('emitenteSubmit');

    Route::get('/cadastroFuncionarioAdmin/{identificador}', [AuthController::class, 'cadastroFuncionarioAdmin'])->name('cadastroFuncionarioAdmin');
    Route::post('/funcionarioAdminSubmit', [AuthController::class, 'funcionarioAdminSubmit'])->name('funcionarioAdminSubmit');

    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/loginSubmit', [AuthController::class, 'loginSubmit'])->name('loginSubmit');
});


Route::middleware([CheckIsLoggedAdmin::class, CheckSession::class])->group(function () {

    Route::get('/admin', [MainController::class, 'index'])->name('index');

    // Emitente
    Route::get('/editarEmitente', [MainController::class, 'editarEmitente'])->name('editarEmitente');
    Route::post('/editarEmitenteSubmit', [MainController::class, 'editarEmitenteSubmit'])->name('editarEmitenteSubmit');

    // Funcionários
    Route::get('/funcionarios', [AtendenteController::class, 'funcionarios'])->name('funcionarios');
    Route::get('/editarFuncionario/{id}', [AtendenteController::class, 'editarFuncionario'])->name('editarFuncionario');
    Route::post('/funcionarios/{id}/editar', [AtendenteController::class, 'editarFuncionarioSubmit'])->name('editarFuncionarioSubmit');

    Route::get('/adicionarFuncionario', [AtendenteController::class, 'adicionarFuncionario'])->name('adicionarFuncionario');
    Route::post('/adicionarFuncionarioSubmit', [AtendenteController::class, 'adicionarFuncionarioSubmit'])->name('adicionarFuncionarioSubmit');

    Route::delete('/deletarFuncionario/{id}', [AtendenteController::class, 'deletarFuncionario'])->name('deletarFuncionario');

    // Clientes
    Route::get('/clientes', [MainController::class, 'clientes'])->name('clientes');
    Route::get('/adicionarCliente', [MainController::class, 'adicionarCliente'])->name('adicionarCliente');
    Route::get('/adicionarClienteSubmit', [MainController::class, 'adicionarClienteSubmit'])->name('adicionarClienteSubmit');

    Route::get('/editarCliente/{id}', [MainController::class, 'editarCliente'])->name('editarCliente');
    Route::get('/editarClienteSubmit', [MainController::class, 'editarClienteSubmit'])->name('editarClienteSubmit');

    Route::delete('/deletarCliente/{id}', [MainController::class, 'deletarCliente'])->name('deletarCliente');

    // Dados da empresa
    Route::get('/dados-empresa', [AdminController::class, 'meusDados'])->name('meusDados');
    Route::post('/dados-empresa-submit', [AdminController::class, 'meusDadosSubmit'])->name('meusDadosSubmit');

    Route::post('/dados-empresa-resetar', [AdminController::class, 'resetarDados'])->name('resetarDados');


    // Serviços
    Route::get('/servicos', [ServicosController::class, 'servicos'])->name('servicos');
    Route::get('/servicos-adicionar', [ServicosController::class, 'servicosAdicionar'])->name('servicosAdicionar');
    Route::post('/servicos/adicionar', [ServicosController::class, 'servicosAdicionarSubmit'])->name('servicosAdicionarSubmit');

    Route::get('/servico/editar/{id}', [ServicosController::class, 'EditarServico'])->name('EditarServico');
    Route::post('/servicos-adicionar-submit', [ServicosController::class, 'EditarServicoSubmit'])->name('EditarServicoSubmit');

    Route::delete('/deletar-servico/{id}', [ServicosController::class, 'DeletarServico'])->name('DeletarServico');

    //Reservas

    Route::get('/reservas', [AdminController::class, 'Reservas'])->name('Reservas');

    Route::post('/reservas/cancelar/{reserva_id}', [ServicosController::class, 'reservasCancelar'])->name('reservas.cancelar');
    Route::post('/reservas/finalizar/{reserva_id}', [ServicosController::class, 'reservasFinalizar'])->name('reservas.finalizar');

    
});

// LOGOUT

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logoutCliente', [AuthController::class, 'logoutCliente'])->name('logoutCliente');