<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ProdutoController;

/*
|--------------------------------------------------------------------------
| Rotas Web — verbos HTTP RESTful corretos
|--------------------------------------------------------------------------
|
| Verbo     URI                          Ação        Nome da rota
| -------   ---------------------------  ----------  -------------------------
| GET       /fornecedores                index       fornecedores.index
| GET       /fornecedores/create         create      fornecedores.create
| POST      /fornecedores                store       fornecedores.store
| GET       /fornecedores/{id}           show        fornecedores.show
| GET       /fornecedores/{id}/edit      edit        fornecedores.edit
| PUT       /fornecedores/{id}           update      fornecedores.update
| DELETE    /fornecedores/{id}           destroy     fornecedores.destroy
|
| GET       /produtos                    index       produtos.index
| GET       /produtos/create             create      produtos.create
| POST      /produtos                    store       produtos.store
| GET       /produtos/{id}              show        produtos.show
| GET       /produtos/{id}/edit         edit        produtos.edit
| PUT       /produtos/{id}              update      produtos.update
| DELETE    /produtos/{id}              destroy     produtos.destroy
|
*/

Route::get('/', fn() => redirect()->route('produtos.index'));

Route::resource('fornecedores', FornecedorController::class);
Route::resource('produtos',     ProdutoController::class);
