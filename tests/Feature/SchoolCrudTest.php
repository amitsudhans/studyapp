<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithType(int $type): User
    {
        $user = User::factory()->create(['status' => 1]);
        UserProfile::create([
            'user_id' => $user->id,
            'type' => $type,
            'status' => 1,
        ]);

        return $user->fresh('profile');
    }

    public function test_guest_cannot_access_schools(): void
    {
        $this->get(route('schools.index'))->assertRedirect(route('login'));
    }

    public function test_teacher_and_student_cannot_access_or_modify_schools(): void
    {
        $school = School::factory()->create();
        $teacher = $this->createUserWithType(1);
        $student = $this->createUserWithType(2);

        foreach ([$teacher, $student] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get(route('schools.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('schools.store'), ['name' => 'Blocked School'])->assertForbidden();
            $this->actingAs($nonAdmin)->put(route('schools.update', $school), ['name' => 'Updated Name'])->assertForbidden();
            $this->actingAs($nonAdmin)->delete(route('schools.destroy', $school))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('dashboard'))->assertDontSee(route('schools.index'));
        }
    }

    public function test_admin_can_view_create_update_and_delete_schools(): void
    {
        $admin = $this->createUserWithType(3);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('schools.index'));

        $this->actingAs($admin)
            ->post(route('schools.store'), [
                'name' => 'Green Valley Public School',
                'head' => 'Dr. Meera Nair',
                'contactno' => '9876543210',
                'district' => 'Ernakulam',
                'state' => 'Kerala',
                'country' => 'India',
                'address' => 'MG Road, Kochi',
            ])
            ->assertRedirect(route('schools.index'));

        $this->assertDatabaseHas('schools', [
            'name' => 'Green Valley Public School',
            'head' => 'Dr. Meera Nair',
            'district' => 'Ernakulam',
        ]);

        $school = School::where('name', 'Green Valley Public School')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('schools.index', ['search' => 'Green Valley']))
            ->assertOk()
            ->assertSee('Green Valley Public School')
            ->assertSee('Dr. Meera Nair');

        $this->actingAs($admin)
            ->put(route('schools.update', $school), [
                'name' => 'Green Valley Senior Secondary School',
                'head' => 'Dr. Rajesh Kumar',
                'contactno' => '9998887776',
                'district' => 'Thrissur',
                'state' => 'Kerala',
                'country' => 'India',
                'address' => 'Swaraj Round, Thrissur',
            ])
            ->assertRedirect(route('schools.index'));

        $this->assertDatabaseHas('schools', [
            'id' => $school->id,
            'name' => 'Green Valley Senior Secondary School',
            'head' => 'Dr. Rajesh Kumar',
            'district' => 'Thrissur',
        ]);

        $this->actingAs($admin)
            ->delete(route('schools.destroy', $school))
            ->assertRedirect(route('schools.index'));

        $this->assertDatabaseMissing('schools', ['id' => $school->id]);
    }

    public function test_school_name_is_required(): void
    {
        $admin = $this->createUserWithType(3);

        $this->actingAs($admin)
            ->post(route('schools.store'), [
                'name' => '',
            ])
            ->assertSessionHasErrors('name');
    }
}
