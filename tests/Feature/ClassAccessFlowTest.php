<?php

namespace Tests\Feature;

use App\Models\ClassAccess;
use App\Models\ClassOption;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ClassAccessFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_class_can_request_access_and_password_is_hashed(): void
    {
        ClassOption::create(['name' => 'Turma 3A']);

        $response = $this->post(route('classes.register.store'), [
            'class_name' => 'Turma 3A',
            'institutional_email' => 'TURMA3A@escola.edu.br',
            'password' => 'senha-segura',
        ]);

        $classAccess = ClassAccess::firstOrFail();

        $response->assertRedirect(route('classes.register'))
            ->assertSessionHas('success');
        $this->assertSame('pending', $classAccess->status);
        $this->assertSame('turma3a@escola.edu.br', $classAccess->institutional_email);
        $this->assertTrue(Hash::check('senha-segura', $classAccess->password));
        $this->assertNotSame('senha-segura', $classAccess->password);
    }

    public function test_duplicate_class_name_or_email_is_rejected(): void
    {
        ClassOption::create(['name' => 'Turma 3A']);
        ClassOption::create(['name' => 'Turma 3B']);

        ClassAccess::create([
            'class_name' => 'Turma 3A',
            'institutional_email' => 'turma3a@escola.edu.br',
            'password' => Hash::make('senha-segura'),
            'status' => 'pending',
        ]);

        $this->post(route('classes.register.store'), [
            'class_name' => 'Turma 3A',
            'institutional_email' => 'outra@escola.edu.br',
            'password' => 'senha-segura',
        ])->assertSessionHasErrors('class_name');

        $this->post(route('classes.register.store'), [
            'class_name' => 'Turma 3B',
            'institutional_email' => 'turma3a@escola.edu.br',
            'password' => 'senha-segura',
        ])->assertSessionHasErrors('institutional_email');
    }

    public function test_pending_class_cannot_log_in_and_admin_must_be_authenticated_to_approve(): void
    {
        $classAccess = ClassAccess::create([
            'class_name' => 'Turma 3A',
            'institutional_email' => 'turma3a@escola.edu.br',
            'password' => Hash::make('senha-segura'),
            'status' => 'pending',
        ]);

        $this->post(route('classes.login.store'), [
            'institutional_email' => $classAccess->institutional_email,
            'password' => 'senha-segura',
        ])->assertSessionHasErrors('institutional_email');

        $this->get(route('classes.home'))->assertRedirect(route('classes.login'));
        $this->get(route('admin.requests'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.requests.approve', $classAccess))
            ->assertRedirect(route('admin.login'));

        $this->assertSame('pending', $classAccess->fresh()->status);
    }

    public function test_class_area_stays_protected_when_an_approved_class_exists(): void
    {
        ClassAccess::create([
            'class_name' => 'Turma aprovada',
            'institutional_email' => 'aprovada@escola.edu.br',
            'password' => Hash::make('senha-segura'),
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        $this->get(route('classes.home'))->assertRedirect(route('classes.login'));
    }

    public function test_admin_can_approve_a_class_and_the_class_can_log_in(): void
    {
        config([
            'natal.admin_email' => 'admin@escola.edu.br',
            'natal.admin_password_hash' => Hash::make('senha-admin-segura'),
        ]);

        $classAccess = ClassAccess::create([
            'class_name' => 'Turma 3A',
            'institutional_email' => 'turma3a@escola.edu.br',
            'password' => Hash::make('senha-segura'),
            'status' => 'pending',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@escola.edu.br',
            'password' => 'senha-admin-segura',
        ])->assertRedirect(route('admin.requests'));

        $this->post(route('admin.requests.approve', $classAccess))
            ->assertRedirect(route('admin.requests'));

        $classAccess->refresh();
        $this->assertSame('approved', $classAccess->status);
        $this->assertNotNull($classAccess->approved_at);

        $this->post(route('classes.login.store'), [
            'institutional_email' => $classAccess->institutional_email,
            'password' => 'senha-segura',
        ])->assertRedirect(route('classes.home'));

        $this->get(route('classes.home'))
            ->assertOk()
            ->assertSee('Turma 3A');
    }

    public function test_admin_can_add_multiple_turmas_with_custom_names(): void
    {
        config([
            'natal.admin_email' => 'admin@escola.edu.br',
            'natal.admin_password_hash' => Hash::make('senha-admin-segura'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@escola.edu.br',
            'password' => 'senha-admin-segura',
        ])->assertRedirect(route('admin.requests'));

        $this->get(route('admin.classes'))->assertOk()->assertSee('Adicionar turmas');

        $this->post(route('admin.classes.store'), ['names' => "1º Informática A\n1º Informática B"])
            ->assertRedirect(route('admin.classes'));

        $this->assertDatabaseHas('class_options', ['name' => '1º Informática A']);
        $this->assertDatabaseHas('class_options', ['name' => '1º Informática B']);
        $this->get(route('classes.register'))
            ->assertOk()
            ->assertSee('1º Informática A')
            ->assertSee('1º Informática B');
    }

    public function test_admin_can_edit_and_delete_a_class_and_its_access_records(): void
    {
        config([
            'natal.admin_email' => 'admin@escola.edu.br',
            'natal.admin_password_hash' => Hash::make('senha-admin-segura'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@escola.edu.br',
            'password' => 'senha-admin-segura',
        ])->assertRedirect(route('admin.requests'));

        $classOption = ClassOption::create(['name' => '1º Informática']);
        ClassAccess::create([
            'class_name' => $classOption->name,
            'institutional_email' => 'turma@escola.edu.br',
            'password' => Hash::make('senha-segura'),
            'status' => 'pending',
        ]);

        $this->get(route('admin.classes.edit', $classOption))
            ->assertOk()
            ->assertSee('1º Informática');

        $this->put(route('admin.classes.update', $classOption), ['name' => '1º Informática A'])
            ->assertRedirect(route('admin.classes'));
        $this->assertDatabaseHas('class_options', ['name' => '1º Informática A']);
        $this->assertDatabaseHas('class_accesses', ['class_name' => '1º Informática A']);

        $this->delete(route('admin.classes.destroy', $classOption))
            ->assertRedirect(route('admin.classes'));
        $this->assertDatabaseMissing('class_options', ['id' => $classOption->id]);
        $this->assertDatabaseMissing('class_accesses', ['institutional_email' => 'turma@escola.edu.br']);
    }

    public function test_bulk_add_rejects_all_names_if_one_is_duplicate(): void
    {
        config([
            'natal.admin_email' => 'admin@escola.edu.br',
            'natal.admin_password_hash' => Hash::make('senha-admin-segura'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@escola.edu.br',
            'password' => 'senha-admin-segura',
        ])->assertRedirect(route('admin.requests'));

        ClassOption::create(['name' => '1º Informática A']);

        $this->post(route('admin.classes.store'), [
            'names' => "2º Informática\n1º Informática A",
        ])->assertSessionHasErrors('names');

        $this->assertDatabaseMissing('class_options', ['name' => '2º Informática']);
    }

    public function test_a_class_must_choose_an_option_configured_by_admin(): void
    {
        $this->post(route('classes.register.store'), [
            'class_name' => 'Turma não cadastrada',
            'institutional_email' => 'turma@escola.edu.br',
            'password' => 'senha-segura',
        ])->assertSessionHasErrors('class_name');

        $this->assertDatabaseCount('class_accesses', 0);
    }

    public function test_class_login_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('classes.login.store'), [
                'institutional_email' => 'inexistente@escola.edu.br',
                'password' => 'senha-incorreta',
            ]);
        }

        $this->post(route('classes.login.store'), [
            'institutional_email' => 'inexistente@escola.edu.br',
            'password' => 'senha-incorreta',
        ])->assertTooManyRequests();
    }
}
