<?php

it('verifica se o admin consegue ver a pagina do rh', function () {
    //criar admin
    createAdminUser();

    //efetuar login
    auth()->loginUsingId(1);

    //verificar com sucesso 
    expect($this->get('/rh-users')->status())->toBe(200);
});

it('verifica se usuario nao logado acessa no home', function () {

    //verifica se ao clicar no home ou em outra pagian é direcionado para login 
    expect($this->get('/admin')->status())->toBe(302);
});

it('verificar se logado, é possivel accesar ao login', function () {
    //criar admin
    createAdminUser();

    //efetuar login
    auth()->loginUsingId(1);

    //verificar se acessa no login
    expect($this->get('/login')->status())->toBe(302);
});

it('verifica se user logado acessa na rota do reset de senha', function () {
    //criar admin
    createAdminUser();

    //efetuar login
    auth()->loginUsingId(1);

    //verificar se acessa na rota do reset de senha
    expect($this->get('/forgot-password')->status())->toBe(302);
});
