<?php

namespace Tests\Feature;

use App\Http\Livewire\CreateContract;
use App\Models\Category;
use App\Models\Company;
use App\Models\Contract;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class CreateEmployeeContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_contract_works_correctly()
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();
        $company = Company::factory()->create();

        $contract = Contract::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'company_id' => $company->id,
            'title' => fake()->text(40),
            'description' => fake()->text(500),
            'contract_number' => fake()->numberBetween(0, 9),
            'status' => 'active',
            'value' => 23,
            'start_date' => fake()->date,
            'end_date' => fake()->date
        ]);

        Livewire::actingAs($user)
            ->test(CreateContract::class)
            ->set('category', $category->id)
            ->set('company', $company->id)
            ->set('title', 'Testing Contract')
            ->set('description', fake()->text(500))
            ->set('contractNumber', fake()->numberBetween(0, 9))
            ->set('value', 23)
            ->set('startDate', fake()->date)
            ->set('endDate', fake()->date)
            ->call('createContract')
            ->assertSee('createContract');

        $response = $this->actingAs($user)->get(route('contract.index'));
        $response->assertSuccessful();
//        $response->assertSee('Testing Contract');

        $this->assertDatabaseHas('contracts', [
            'title' => 'Testing Contract'
        ]);
    }
}
