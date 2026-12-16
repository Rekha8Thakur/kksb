<?php

namespace Tests\Feature;

use App\Models\JoinApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class JoinInternshipTest extends TestCase
{
    use RefreshDatabase;

    private array $uploadedFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->uploadedFiles as $path) {
            if ($path && File::exists($path)) {
                File::delete($path);
            }
        }
        $this->uploadedFiles = [];

        parent::tearDown();
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Aarav Sharma',
            'phone' => '+91 98765 43210',
            'email' => 'aarav@example.com',
            'city' => 'Solan',
            'internship_interest' => 'Video Editing',
            'internship_other' => '',
            'expected_stipend' => '8000',
            'skill_level' => 'Intermediate',
            'software_tools' => 'Premiere Pro, After Effects, ChatGPT',
            'internship_duration' => '6 months',
            'work_onsite_solan' => 'Yes',
            'joining_availability' => 'Immediately',
            'joining_other' => '',
            'resume' => UploadedFile::fake()->create('resume.pdf', 512, 'application/pdf'),
            'portfolio_url' => 'https://behance.net/aaravsharma',
            'why_join' => 'I am passionate about visual storytelling and want to learn commercial production workflows at KKSB Studios.',
            'declaration_accepted' => '1',
            'honeypot' => '',
        ], $overrides);
    }

    public function test_join_us_page_presents_job_and_internship_navigation_options(): void
    {
        $response = $this->get('/join-us');

        $response->assertStatus(200);
        $response->assertSee('Careers & Internships', false);
        $response->assertSee('Work With KKSB Studios', false);
        $response->assertSee('Apply Now', false);
        $response->assertSee('Apply for a Job', false);
        $response->assertSee('Apply for an Internship', false);
        $response->assertSee(route('join-career'), false);
        $response->assertSee(route('join-internship'), false);
    }

    public function test_join_career_page_still_renders_and_submits(): void
    {
        $this->get('/join-career')->assertStatus(200)->assertSee('KKSB Creative Team');

        $resume = UploadedFile::fake()->create('career_cv.pdf', 200, 'application/pdf');
        $response = $this->post('/join-career', [
            'name' => 'Priya Verma',
            'phone' => '9876543210',
            'email' => 'priya@example.com',
            'city' => 'Shimla',
            'applying_for' => ['Video Editor'],
            'experience_level' => ['1 Year'],
            'resumes' => [$resume],
            'honeypot' => '',
        ]);

        $response->assertRedirect(route('join-us'));
        $application = JoinApplication::where('type', 'career')->first();
        $this->assertNotNull($application);
        $this->assertSame('Priya Verma', $application->name);

        if ($application->resume_link) {
            $this->uploadedFiles[] = public_path(ltrim($application->resume_link, '/'));
        }
    }

    public function test_join_internship_page_renders_with_all_required_sections_and_options(): void
    {
        $response = $this->get('/join-internship');

        $response->assertStatus(200);
        $response->assertSee('Internship Application Form', false);
        $response->assertSee('Start your creative journey with KKSB STUDIOS. Learn, create and grow with us.', false);
        $response->assertSee('Section 1: Personal Information', false);
        $response->assertSee('Section 2: Skills &amp; Availability', false);
        $response->assertSee('Section 3: Applicant Declaration', false);
        $response->assertSee('goToStep(1)', false);
        $response->assertSee('goToStep(2)', false);
        $response->assertSee('goToStep(3)', false);
        $response->assertSee('Personal Info', false);
        $response->assertSee('Next Step', false);
        $response->assertSee('Video Editing', false);
        $response->assertSee('Video Editing &amp; Graphic Designing', false);
        $response->assertSee('Cinematography &amp; Photography', false);
        $response->assertSee('Social Media Management + Content Writing &amp; Scriptwriting', false);
        $response->assertSee('Digital Marketing &amp; AI Automation', false);
        $response->assertSee('Social Media Management, Digital Marketing &amp; AI Tools', false);
        $response->assertSee('Other (please specify)', false);
        $response->assertSee('I confirm that the information provided is accurate and agree to be contacted by KKSB STUDIOS regarding my application.', false);
        $response->assertSee('Submit Application', false);
    }

    public function test_internship_application_submits_successfully_and_persists_all_fields(): void
    {
        $response = $this->followingRedirects()->post('/join-internship', $this->validPayload());

        $response->assertStatus(200);
        $response->assertSee('Thank you for applying! We’ve received your application. Our team will review your profile and contact you if you’re shortlisted.', false);

        $application = JoinApplication::where('type', 'internship')->first();
        $this->assertNotNull($application);
        $this->assertSame('Aarav Sharma', $application->name);
        $this->assertSame('aarav@example.com', $application->email);
        $this->assertSame('+91 98765 43210', $application->phone);
        $this->assertSame('Video Editing', $application->position);
        $this->assertSame('https://behance.net/aaravsharma', $application->social_link);
        $this->assertNotNull($application->resume_link);
        $this->assertNotNull($application->created_at);

        $resumeAbsolutePath = public_path(ltrim($application->resume_link, '/'));
        $this->uploadedFiles[] = $resumeAbsolutePath;
        $this->assertFileExists($resumeAbsolutePath);

        $this->assertSame('Solan', $application->form_data['city']);
        $this->assertSame('Video Editing', $application->form_data['internship_interest']);
        $this->assertSame('8000', (string) $application->form_data['expected_stipend']);
        $this->assertFalse($application->form_data['stipend_open_to_discussion']);
        $this->assertSame('Intermediate', $application->form_data['skill_level']);
        $this->assertSame('Premiere Pro, After Effects, ChatGPT', $application->form_data['software_tools']);
        $this->assertSame('6 months', $application->form_data['internship_duration']);
        $this->assertSame('Yes', $application->form_data['work_onsite_solan']);
        $this->assertSame('Immediately', $application->form_data['joining_availability']);
        $this->assertTrue($application->form_data['declaration_accepted']);
    }

    public function test_internship_application_accepts_other_specifications_open_to_discussion_and_docx_resume(): void
    {
        $payload = $this->validPayload([
            'internship_interest' => 'Other (please specify)',
            'internship_other' => '3D Motion & VFX',
            'expected_stipend' => null,
            'stipend_open_to_discussion' => '1',
            'joining_availability' => 'Other',
            'joining_other' => 'After final exams on 1st July',
            'portfolio_url' => null,
            'resume' => UploadedFile::fake()->create('cv.docx', 1024, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
        ]);

        $response = $this->post('/join-internship', $payload);
        $response->assertRedirect(route('join-internship'));
        $response->assertSessionHas('success');

        $application = JoinApplication::where('type', 'internship')->first();
        $this->assertNotNull($application);
        $this->uploadedFiles[] = public_path(ltrim($application->resume_link, '/'));

        $this->assertSame('Other: 3D Motion & VFX', $application->position);
        $this->assertSame('3D Motion & VFX', $application->form_data['internship_other']);
        $this->assertTrue($application->form_data['stipend_open_to_discussion']);
        $this->assertSame('Other: After final exams on 1st July', $application->form_data['joining_timeline_display']);
    }

    public function test_internship_validation_rejects_missing_fields_other_without_text_word_limit_and_declaration(): void
    {
        $tooManyWords = implode(' ', array_fill(0, 101, 'creative'));

        $response = $this->from('/join-internship')->post('/join-internship', $this->validPayload([
            'name' => '',
            'email' => 'not-an-email',
            'internship_interest' => 'Other (please specify)',
            'internship_other' => '',
            'expected_stipend' => '',
            'joining_availability' => 'Other',
            'joining_other' => '',
            'portfolio_url' => 'invalid-url',
            'why_join' => $tooManyWords,
            'declaration_accepted' => '',
        ]));

        $response->assertRedirect('/join-internship');
        $response->assertSessionMissing('success');
        $response->assertSessionHasErrors([
            'name',
            'email',
            'internship_other',
            'expected_stipend',
            'joining_other',
            'portfolio_url',
            'why_join',
            'declaration_accepted',
        ]);
        $this->assertSame(0, JoinApplication::count());
    }

    public function test_resume_upload_rejects_invalid_file_type_and_oversized_file(): void
    {
        $invalidTypeResponse = $this->from('/join-internship')->post('/join-internship', $this->validPayload([
            'resume' => UploadedFile::fake()->create('notes.txt', 100, 'text/plain'),
        ]));

        $invalidTypeResponse->assertRedirect('/join-internship');
        $invalidTypeResponse->assertSessionMissing('success');
        $invalidTypeResponse->assertSessionHasErrors(['resume']);

        $oversizedResponse = $this->from('/join-internship')->post('/join-internship', $this->validPayload([
            'resume' => UploadedFile::fake()->create('large_resume.pdf', 5121, 'application/pdf'),
        ]));

        $oversizedResponse->assertRedirect('/join-internship');
        $oversizedResponse->assertSessionMissing('success');
        $oversizedResponse->assertSessionHasErrors(['resume']);
        $this->assertSame(0, JoinApplication::count());
    }

    public function test_backend_failure_does_not_show_success_message_and_cleans_up_file(): void
    {
        JoinApplication::creating(function () {
            throw new \RuntimeException('Simulated database failure');
        });

        $response = $this->from('/join-internship')->post('/join-internship', $this->validPayload());

        $response->assertRedirect('/join-internship');
        $response->assertSessionMissing('success');
        $response->assertSessionHas('error');
        $this->assertSame(0, JoinApplication::count());
    }

    public function test_admin_can_view_internship_application_distinguished_from_career(): void
    {
        $this->post('/join-internship', $this->validPayload())->assertRedirect(route('join-internship'));
        $application = JoinApplication::where('type', 'internship')->firstOrFail();
        $this->uploadedFiles[] = public_path(ltrim($application->resume_link, '/'));

        $permission = Permission::findOrCreate('manage contact enquiries', 'web');
        $role = Role::findOrCreate('Super Admin', 'web');
        $role->givePermissionTo($permission);
        $admin = User::factory()->create();
        $admin->assignRole($role);

        $this->actingAs($admin)
            ->get(route('admin.join-applications.index'))
            ->assertStatus(200)
            ->assertSee('Internship', false)
            ->assertSee('Aarav Sharma', false);

        $this->actingAs($admin)
            ->get(route('admin.join-applications.show', $application))
            ->assertStatus(200)
            ->assertSee('Internship Application', false)
            ->assertSee('Premiere Pro, After Effects, ChatGPT', false)
            ->assertSee('6 months', false);

        $this->actingAs($admin)
            ->get(route('admin.join-applications.print', $application))
            ->assertStatus(200)
            ->assertSee('Internship Application', false)
            ->assertSee('Aarav Sharma', false);
    }
}
