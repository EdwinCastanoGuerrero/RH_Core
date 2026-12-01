<?php

use App\Models\User;
use App\Models\Department;
use Illuminate\Validation\Rules\Exists;

it('testas se o admin pode inserir um novo user rh', function () {

    //cria usuario admin
    createAdminUser();
    //cria o departamento
    createDepartment('Administração');
    createDepartment('Rh');

    //login com admin
    $result = $this->post('login', [
        'email' => 'admin@gmail.com',
        'password' => 'Aa123456'
    ]);

    //verificar o login do admin
    expect($result->status())->toBe(302);
    $this->get('/')->assertRedirect(route('home'));

    $this->post('/rh-users/create-colaborator', [
        'name' => 'rh user 1',
        'email' => 'rh-user@gmail.com',
        'department_id' => 2,
        'address' => 'rua 1',
        'zip_code' => '8606060',
        'city' => 'londres',
        'phone' => '890088990',
        'salary' => '10000.00',
        'admission_date' => '2022-02-10',
        'role' => 'rh',
        'permissions' => ["rh"],
    ]);

    $this->assertDatabaseHas('users', [
        'name' => 'rh user 1',
        'email' => 'rh-user@gmail.com',
        'role' => 'rh',
        'permissions' => '["rh"]',
    ]);
});


it('testas se o Rh pode inserir um novo user', function () {

    //cria usuario rh
    createRhUser();
    //cria o departamento
    createDepartment('Administração');
    createDepartment('Rh');
    createDepartment('Bazar');

    //login com rh
    $result = $this->post('login', [
        'email' => 'rh@gmail.com',
        'password' => 'Aa123456'
    ]);

    // //verificar o login do rh
    expect(auth()->User()->role)->toBe('rh');

    $result = $this->post('/rh-management/createCollaborator', [
        'name' => 'pedro',
        'email' => 'pedro@hotmail.com',
        'department_id' => 3,
        'address' => 'rua 2',
        'zip_code' => '60790000',
        'city' => 'londres',
        'phone' => '9999999999',
        'salary' => '234567',
        'admission_date' => '2010-08-10',
        'role' => 'colaborator',
        'permissions' => ["colaborator"],

    ]);

    // $this->assertDatabaseHas('users', [
    //     'email' => 'pedro@hotmail.com',
    // ]);

    expect(User::where('email', 'pedro@hotmail.com'))->exists()->toBeTrue();
    
});

function createDepartment($nome)
{
    return Department::create([
        'name' => $nome,
        'created_at' => now(),
        'updated_at' => now()
    ]);
};
