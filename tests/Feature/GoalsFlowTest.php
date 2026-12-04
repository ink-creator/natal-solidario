<?php

namespace Tests\Feature;

use App\Models\ClassAccess;
use App\Models\ClassGoalContribution;
use App\Models\Goal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GoalsFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_goal(): void
    {
        $this->get(route('admin.goals.index'))->assertRedirect(route('admin.login'));
        $this->loginAsAdmin();

        $this->assertDatabaseCount('goals', 0);

        $this->post(route('admin.goals.store'), [
            'name' => 'Produto de teste',
            'unit' => 'kg',
            'target_quantity' => '3',
            'minimum_quantity' => '1',
            'maximum_quantity' => '5',
        ])->assertRedirect(route('admin.goals.index'));

        $goal = Goal::firstOrFail();
        $this->assertSame('3.000', $goal->target_quantity);
        $this->assertSame('1.000', $goal->minimum_quantity);
        $this->assertSame('5.000', $goal->maximum_quantity);

        $this->put(route('admin.goals.update', $goal), [
            'name' => 'Produto atualizado',
            'unit' => 'pacotes',
            'target_quantity' => '4.5',
            'minimum_quantity' => '',
            'maximum_quantity' => '',
        ])->assertRedirect(route('admin.goals.index'));

        $goal->refresh();
        $this->assertSame('Produto atualizado', $goal->name);
        $this->assertSame('4.500', $goal->target_quantity);
        $this->assertNull($goal->minimum_quantity);
        $this->assertNull($goal->maximum_quantity);

        $classAccess = $this->createApprovedClass('turma-a@escola.edu.br');
        $child = Goal::create([
            'parent_id' => $goal->id,
            'name' => 'Subtópico de teste',
            'unit' => 'kg',
            'target_quantity' => '1',
        ]);
        ClassGoalContribution::create([
            'class_access_id' => $classAccess->id,
            'goal_id' => $goal->id,
            'quantity' => '2.5',
        ]);
        ClassGoalContribution::create([
            'class_access_id' => $classAccess->id,
            'goal_id' => $child->id,
            'quantity' => '1',
        ]);

        $this->delete(route('admin.goals.destroy', $goal))
            ->assertRedirect(route('admin.goals.index'));

        $this->assertDatabaseMissing('goals', ['id' => $goal->id]);
        $this->assertDatabaseMissing('goals', ['id' => $child->id]);
        $this->assertDatabaseMissing('class_goal_contributions', ['goal_id' => $goal->id]);
        $this->assertDatabaseMissing('class_goal_contributions', ['goal_id' => $child->id]);
    }

    public function test_admin_can_create_a_topic_and_its_subtopics_in_one_form(): void
    {
        $this->loginAsAdmin();

        $this->get(route('admin.goals.create'))
            ->assertOk()
            ->assertSee('Criar tópico e subtópicos')
            ->assertSee('Adicionar outro subtópico');

        $this->post(route('admin.goals.store'), [
            'name' => 'Cesta composta',
            'unit' => 'cestas',
            'target_quantity' => '10',
            'minimum_quantity' => '10',
            'subtopics' => [
                [
                    'name' => 'Arroz composto',
                    'unit' => 'kg',
                    'target_quantity' => '3',
                    'minimum_quantity' => '',
                    'maximum_quantity' => '',
                ],
                [
                    'name' => 'Macarrão composto',
                    'unit' => 'kg',
                    'target_quantity' => '1',
                    'minimum_quantity' => '',
                    'maximum_quantity' => '',
                ],
                [
                    'name' => '',
                    'unit' => '',
                    'target_quantity' => '',
                    'minimum_quantity' => '',
                    'maximum_quantity' => '',
                ],
            ],
        ])->assertRedirect(route('admin.goals.index'));

        $topic = Goal::with('children')->where('name', 'Cesta composta')->firstOrFail();
        $this->assertSame(2, $topic->children->count());
        $this->assertSame('3.000', $topic->children->firstWhere('name', 'Arroz composto')->target_quantity);
        $this->assertSame($topic->id, $topic->children->firstWhere('name', 'Macarrão composto')->parent_id);
    }

    public function test_invalid_subtopic_prevents_creation_of_the_whole_topic(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.goals.store'), [
            'name' => 'Cesta inválida',
            'unit' => 'cestas',
            'target_quantity' => '10',
            'subtopics' => [
                [
                    'name' => 'Subtópico inválido',
                    'unit' => 'kg',
                    'target_quantity' => '1',
                    'minimum_quantity' => '5',
                    'maximum_quantity' => '2',
                ],
            ],
        ])->assertSessionHasErrors('subtopics.0.maximum_quantity');

        $this->assertDatabaseCount('goals', 0);
    }

    public function test_admin_cannot_save_a_maximum_below_the_minimum(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.goals.store'), [
            'name' => 'Meta inválida',
            'unit' => 'unidades',
            'target_quantity' => '2',
            'minimum_quantity' => '5',
            'maximum_quantity' => '4',
        ])->assertSessionHasErrors('maximum_quantity');

        $this->assertDatabaseCount('goals', 0);
    }

    public function test_each_class_can_view_and_update_its_own_goal_quantities(): void
    {
        $goal = Goal::create([
            'name' => 'Item da meta',
            'unit' => 'kg',
            'target_quantity' => '3',
            'minimum_quantity' => null,
            'maximum_quantity' => null,
        ]);
        $classA = $this->createApprovedClass('turma-a@escola.edu.br');
        $classB = $this->createApprovedClass('turma-b@escola.edu.br');

        $this->withSession(['class_access_id' => $classA->id])
            ->get(route('classes.home'))
            ->assertOk()
            ->assertSee('Item da meta')
            ->assertSee('Quantidade-alvo');

        $this->withSession(['class_access_id' => $classA->id])
            ->put(route('classes.goals.update'), [
                'quantities' => [$goal->id => '5.25'],
            ])
            ->assertRedirect(route('classes.home'));

        $contribution = ClassGoalContribution::where('class_access_id', $classA->id)->firstOrFail();
        $this->assertSame('5.250', $contribution->quantity);
        $this->assertDatabaseMissing('class_goal_contributions', [
            'class_access_id' => $classB->id,
            'goal_id' => $goal->id,
        ]);
    }

    public function test_subtopics_calculate_basket_equivalents_from_class_quantities(): void
    {
        $this->loginAsAdmin();

        $basket = Goal::create([
            'name' => 'Cesta de teste',
            'unit' => 'cestas',
            'target_quantity' => '10',
            'minimum_quantity' => '10',
        ]);

        $this->get(route('admin.goals.create', ['parent_id' => $basket->id]))
            ->assertOk()
            ->assertSee('Cesta de teste');

        $this->post(route('admin.goals.store'), [
            'parent_id' => $basket->id,
            'name' => 'Arroz de teste',
            'unit' => 'kg',
            'target_quantity' => '3',
        ])->assertRedirect(route('admin.goals.index'));

        $this->post(route('admin.goals.store'), [
            'parent_id' => $basket->id,
            'name' => 'Macarrão de teste',
            'unit' => 'kg',
            'target_quantity' => '1',
        ])->assertRedirect(route('admin.goals.index'));

        $this->get(route('admin.goals.index'))
            ->assertOk()
            ->assertSee('Adicionar subtópico')
            ->assertSee('Arroz de teste')
            ->assertSee('Macarrão de teste');

        $classAccess = $this->createApprovedClass('turma-cesta@escola.edu.br');
        $rice = Goal::where('name', 'Arroz de teste')->firstOrFail();
        $pasta = Goal::where('name', 'Macarrão de teste')->firstOrFail();

        $this->withSession(['class_access_id' => $classAccess->id])
            ->put(route('classes.goals.update'), [
                'quantities' => [
                    $rice->id => '10',
                    $pasta->id => '4',
                ],
            ])
            ->assertRedirect(route('classes.home'));

        $this->withSession(['class_access_id' => $classAccess->id])
            ->get(route('classes.home'))
            ->assertOk()
            ->assertSee('3 cestas completas')
            ->assertSee('+ 1/3 da próxima')
            ->assertSee('3 1/3 cestas pelo item')
            ->assertSee('10 cestas');
    }

    public function test_class_cannot_submit_negative_or_unknown_goal_quantities(): void
    {
        $goal = Goal::create([
            'name' => 'Item da meta',
            'unit' => 'unidades',
            'target_quantity' => '1',
        ]);
        $classAccess = $this->createApprovedClass('turma@escola.edu.br');

        $this->withSession(['class_access_id' => $classAccess->id])
            ->put(route('classes.goals.update'), [
                'quantities' => [$goal->id => '-1'],
            ])
            ->assertSessionHasErrors('quantities.'.$goal->id);

        $this->withSession(['class_access_id' => $classAccess->id])
            ->put(route('classes.goals.update'), [
                'quantities' => [$goal->id => '1', 9999 => '10'],
            ])
            ->assertSessionHasErrors('quantities');

        $this->assertDatabaseCount('class_goal_contributions', 0);
    }

    private function loginAsAdmin(): void
    {
        config([
            'natal.admin_email' => 'admin@escola.edu.br',
            'natal.admin_password_hash' => Hash::make('senha-admin-segura'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@escola.edu.br',
            'password' => 'senha-admin-segura',
        ])->assertRedirect(route('admin.requests'));
    }

    private function createApprovedClass(string $email): ClassAccess
    {
        return ClassAccess::create([
            'class_name' => 'Turma '.strstr($email, '@', true),
            'institutional_email' => $email,
            'password' => Hash::make('senha-segura'),
            'status' => 'approved',
            'approved_at' => now(),
        ]);
    }
}
