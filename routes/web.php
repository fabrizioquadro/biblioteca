<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\EmissorController;
use App\Http\Controllers\SituacaoController;
use App\Http\Controllers\AssuntoController;
use App\Http\Controllers\PublicacaoController;
use App\Http\Controllers\PesquisarController;
use App\Http\Controllers\UsuarioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [LoginController::class, 'index'])->name('index');
Route::get('/esqueceu_senha', [LoginController::class, 'esqueceu_senha'])->name('esqueceu_senha');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/recuperar_senha', [LoginController::class, 'recuperar_senha'])->name('recuperar_senha');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/perfil', [DashboardController::class, 'perfil'])->name('perfil');
    Route::post('/perfil/atualizar_foto', [DashboardController::class, 'atualizar_foto'])->name('perfil.atualizar_foto');
    Route::post('/perfil/update', [DashboardController::class, 'update'])->name('perfil.update');
    Route::get('/perfil/resetar_foto_perfil', [DashboardController::class, 'resetar_foto_perfil'])->name('perfil.resetar_foto_perfil');
    Route::get('/alterar_senha', [DashboardController::class, 'alterar_senha'])->name('alterar_senha');
    Route::post('/alterar_senha/update', [DashboardController::class, 'alterar_senha_update'])->name('alterar_senha.update');

    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios');
    Route::get('/usuarios/adicionar', [UsuarioController::class, 'adicionar'])->name('usuarios.adicionar');
    Route::get('/usuarios/editar/{id}', [UsuarioController::class, 'editar'])->name('usuarios.editar');
    Route::get('/usuarios/excluir/{id}', [UsuarioController::class, 'excluir'])->name('usuarios.excluir');
    Route::get('/usuarios/alterar_senha/{id}', [UsuarioController::class, 'alterar_senha'])->name('usuarios.alterar_senha');
    Route::post('/usuarios/insert', [UsuarioController::class, 'insert'])->name('usuarios.insert');
    Route::post('/usuarios/update', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::post('/usuarios/delete', [UsuarioController::class, 'delete'])->name('usuarios.delete');
    Route::post('/usuarios/alterar_senha_update', [UsuarioController::class, 'alterar_senha_update'])->name('usuarios.alterar_senha_update');

    Route::get('/tipos', [TipoController::class, 'index'])->name('tipos');
    Route::get('/tipos/adicionar', [TipoController::class, 'adicionar'])->name('tipos.adicionar');
    Route::get('/tipos/editar/{id}', [TipoController::class, 'editar'])->name('tipos.editar');
    Route::get('/tipos/excluir/{id}', [TipoController::class, 'excluir'])->name('tipos.excluir');
    Route::post('/tipos/insert', [TipoController::class, 'insert'])->name('tipos.insert');
    Route::post('/tipos/update', [TipoController::class, 'update'])->name('tipos.update');
    Route::post('/tipos/delete', [TipoController::class, 'delete'])->name('tipos.delete');

    Route::get('/emissor', [EmissorController::class, 'index'])->name('emissor');
    Route::get('/emissor/adicionar', [EmissorController::class, 'adicionar'])->name('emissor.adicionar');
    Route::get('/emissor/editar/{id}', [EmissorController::class, 'editar'])->name('emissor.editar');
    Route::get('/emissor/excluir/{id}', [EmissorController::class, 'excluir'])->name('emissor.excluir');
    Route::post('/emissor/insert', [EmissorController::class, 'insert'])->name('emissor.insert');
    Route::post('/emissor/update', [EmissorController::class, 'update'])->name('emissor.update');
    Route::post('/emissor/delete', [EmissorController::class, 'delete'])->name('emissor.delete');

    Route::get('/situacao', [SituacaoController::class, 'index'])->name('situacao');
    Route::get('/situacao/adicionar', [SituacaoController::class, 'adicionar'])->name('situacao.adicionar');
    Route::get('/situacao/editar/{id}', [SituacaoController::class, 'editar'])->name('situacao.editar');
    Route::get('/situacao/excluir/{id}', [SituacaoController::class, 'excluir'])->name('situacao.excluir');
    Route::post('/situacao/insert', [SituacaoController::class, 'insert'])->name('situacao.insert');
    Route::post('/situacao/update', [SituacaoController::class, 'update'])->name('situacao.update');
    Route::post('/situacao/delete', [SituacaoController::class, 'delete'])->name('situacao.delete');

    Route::get('/assuntos', [AssuntoController::class, 'index'])->name('assuntos');
    Route::get('/assuntos/adicionar', [AssuntoController::class, 'adicionar'])->name('assuntos.adicionar');
    Route::get('/assuntos/editar/{id}', [AssuntoController::class, 'editar'])->name('assuntos.editar');
    Route::get('/assuntos/excluir/{id}', [AssuntoController::class, 'excluir'])->name('assuntos.excluir');
    Route::post('/assuntos/insert', [AssuntoController::class, 'insert'])->name('assuntos.insert');
    Route::post('/assuntos/update', [AssuntoController::class, 'update'])->name('assuntos.update');
    Route::post('/assuntos/delete', [AssuntoController::class, 'delete'])->name('assuntos.delete');

    Route::get('/publicacaos', [PublicacaoController::class, 'index'])->name('publicacaos');
    Route::get('/publicacaos/adicionar', [PublicacaoController::class, 'adicionar'])->name('publicacaos.adicionar');
    Route::get('/publicacaos/editar/{id}', [PublicacaoController::class, 'editar'])->name('publicacaos.editar');
    Route::get('/publicacaos/excluir/{id}', [PublicacaoController::class, 'excluir'])->name('publicacaos.excluir');
    Route::get('/publicacaos/visualizar/{id}', [PublicacaoController::class, 'visualizar'])->name('publicacaos.visualizar');
    Route::get('/publicacaos/excluir_arquivo', [PublicacaoController::class, 'excluir_arquivo'])->name('publicacaos.excluir_arquivo');
    Route::post('/publicacaos/insert', [PublicacaoController::class, 'insert'])->name('publicacaos.insert');
    Route::post('/publicacaos/update', [PublicacaoController::class, 'update'])->name('publicacaos.update');
    Route::post('/publicacaos/delete', [PublicacaoController::class, 'delete'])->name('publicacaos.delete');

    Route::post('/pesquisar', [PesquisarController::class, 'index'])->name('pesquisar');
    Route::get('/pesquisar/assuntos/{id}', [PesquisarController::class, 'assuntos'])->name('pesquisar.assuntos');
});
