<?php

use iEducar\Packages\BuritiEventosFormacao\Http\Controllers\EventosController;
use Illuminate\Support\Facades\Route;

Route::prefix('eventos-formacao')->group(function (): void {
    Route::get('/', [EventosController::class, 'index']);
    Route::get('/eventos', [EventosController::class, 'eventos']);
    Route::post('/eventos/exportar', [EventosController::class, 'exportarEventos']);
    Route::post('/eventos', [EventosController::class, 'salvarEvento']);
    Route::get('/inscricoes', [EventosController::class, 'inscricoes']);
    Route::post('/inscricoes', [EventosController::class, 'salvarInscricao']);
    Route::get('/presenca', [EventosController::class, 'presenca']);
    Route::post('/presenca', [EventosController::class, 'salvarPresenca']);
    Route::get('/certificados', [EventosController::class, 'certificados']);
    Route::post('/certificados', [EventosController::class, 'emitirCertificado']);
    Route::post('/certificados/lote', [EventosController::class, 'emitirCertificadoLote']);
    Route::post('/certificados/pdf', [EventosController::class, 'baixarCertificadoPdf']);
    Route::post('/certificados/declaracao', [EventosController::class, 'declaracaoPresenca']);
    Route::get('/modelos', [EventosController::class, 'modelos']);
    Route::post('/modelos', [EventosController::class, 'salvarModelo']);
    Route::get('/avaliacao', [EventosController::class, 'avaliacao']);
    Route::post('/avaliacao', [EventosController::class, 'salvarAvaliacao']);
    Route::get('/feira', [EventosController::class, 'feira']);
    Route::post('/feira', [EventosController::class, 'salvarFeira']);
    Route::get('/graficos', [EventosController::class, 'graficos']);
    Route::get('/leitor', [EventosController::class, 'leitor']);
    Route::post('/leitor', [EventosController::class, 'salvarLeitor']);
});
