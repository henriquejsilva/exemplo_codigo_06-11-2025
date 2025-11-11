<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard\Dashboard;
use App\Livewire\Estoque\Estoque;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\User\UserEdit;
use App\Livewire\User\UserIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', Login::class )->name('login');
Route::get('/dashboard', Dashboard::class)->middleware('auth')->name('dashboard');
Route::get('/user', UserIndex::class)->middleware('auth')->name('user.index');
Route::get('/user/edt/{id}', UserEdit::class)->middleware('auth')->name('user.edit');
Route::get('/produtos', ProdutoCreate::class)->middleware('auth')->name('produto.create');
Route::get('/produtos/index',ProdutoIndex::class)->middleware('auth')->name('produto.index');
Route::get('/stock', Estoque::class)->name('stock')->middleware('auth');