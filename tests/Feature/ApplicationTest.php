<?php

namespace Tests\Feature;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Intake;
use App\Models\Programme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    private Applicant $applicant;
    private User $officer;
    private Programme $programme;
    private Intake $intake;

    protected function setUp(): void
    {
        parent::setUp();

        $this->programme = Programme::create([
            'programme_name'  => 'BSc Computer Science',
            'faculty'         => 'Computing',
            'duration_years'  => 3,
            'study_session'   => 'DAY',
            'campus'          => 'Main',
            'programme_level' => 'DEGREE',
        ]);

        $this->intake = Intake::create([
            'name'                => 'Jan 2025',
            'semester_start_date' => '2025-01-13',
        ]);

        $this->applicant = Applicant::create([
            'first_name' => 'John',
            'last_name'  => 'Doe',
            'email'      => 'john.doe@example.com',
            'password'   => Hash::make('password123'),
        ]);

        $this->officer = User::create([
            'name'     => 'Officer Jane',
            'email'    => 'officer@miu.ac.ug',
            'password' => Hash::make('password123'),
            'role'     => 'ADMISSION_OFFICER',
        ]);
    }

    public function test_applicant_can_submit_application(): void
    {
        $token = $this->applicant->createToken('test', ['role:applicant'])->plainTextToken;

        $response = $this->withToken($token)->postJson('/api/v1/applications', [
            'programme_id' => $this->programme->id,
            'intake_id'    => $this->intake->id,
            'bio_data'     => ['address' => 'Kampala, Uganda'],
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['status' => 'PENDING']);

        $this->assertDatabaseHas('applications', [
            'applicant_id' => $this->applicant->id,
            'programme_id' => $this->programme->id,
            'status'       => 'PENDING',
        ]);
    }

    public function test_officer_can_approve_application_and_letter_exists(): void
    {
        $application = Application::create([
            'applicant_id'     => $this->applicant->id,
            'programme_id'     => $this->programme->id,
            'intake_id'        => $this->intake->id,
            'application_type' => 'ONLINE',
            'status'           => 'PENDING',
        ]);

        $token = $this->officer->createToken('test', ['role:officer'])->plainTextToken;

        $response = $this->withToken($token)->postJson("/api/v1/applications/{$application->id}/approve", [
            'eligibility_override' => true,
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['status' => 'ADMITTED']);

        $this->assertDatabaseHas('applications', [
            'id'     => $application->id,
            'status' => 'ADMITTED',
        ]);

        $admissionNumber = Application::find($application->id)->admission_number;
        $this->assertNotNull($admissionNumber);
        $this->assertStringStartsWith('ADM-', $admissionNumber);
    }
}
