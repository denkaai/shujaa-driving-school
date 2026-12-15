<?php

namespace Tests\Feature;

use App\Mail\EnquirySubmitted;
use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SiteRoutesAndEnquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_routes_return_200_and_no_anchor_navigation(): void
    {
        $routes = [
            '/',
            '/courses',
            '/courses/class-a',
            '/courses/class-b',
            '/courses/class-c',
            '/courses/class-d',
            '/fees',
            '/endorsement',
            '/fleet',
            '/enrol',
            '/faq',
            '/contact',
            '/sitemap.xml',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);

            if ($uri !== '/sitemap.xml') {
                // Only #main-content skip link is allowed; no # anchor navigation.
                $html = str_replace('href="#main-content"', '', $response->getContent());
                $this->assertStringNotContainsString('href="#', $html, "Unexpected anchor link found on {$uri}");
            }
        }

        $notFound = $this->get('/does-not-exist');
        $notFound->assertStatus(404);
        $notFound->assertSee('Wrong turn');
    }

    public function test_enquiry_validation_errors(): void
    {
        $response = $this->post('/enrol', [
            '_form_started_at' => time() - 5,
        ]);

        $response->assertSessionHasErrors(['full_name', 'phone', 'course_class', 'consent']);
        $this->assertSame(0, Enquiry::count());
    }

    public function test_enquiry_honeypot_blocks_submission(): void
    {
        $response = $this->post('/enrol', [
            'website' => 'https://spam.example.com',
            '_form_started_at' => time() - 5,
            'full_name' => 'Bot User',
            'phone' => '0712345678',
            'course_class' => 'Class B',
            'consent' => '1',
        ]);

        $response->assertStatus(422);
        $this->assertSame(0, Enquiry::count());
    }

    public function test_enquiry_minimum_time_check_blocks_instant_submit(): void
    {
        $response = $this->post('/enrol', [
            '_form_started_at' => time(),
            'full_name' => 'Fast User',
            'phone' => '0712345678',
            'course_class' => 'Class B',
            'consent' => '1',
        ]);

        $response->assertSessionHasErrors(['form']);
        $this->assertSame(0, Enquiry::count());
    }

    public function test_valid_enquiry_saves_row_and_sends_mail_and_rate_limits(): void
    {
        Mail::fake();
        RateLimiter::clear('enrol');

        $payload = [
            '_form_started_at' => time() - 5,
            'full_name' => 'Jane Wanjiku',
            'phone' => '0712345678',
            'email' => 'jane@example.com',
            'course_class' => 'Class C',
            'preferred_start' => '2026-12-20',
            'message' => 'Morning classes preferred',
            'consent' => '1',
        ];

        $response = $this->post('/enrol', $payload);
        $response->assertRedirect('/enrol/thank-you');

        $this->assertDatabaseHas('enquiries', [
            'full_name' => 'Jane Wanjiku',
            'phone' => '0712345678',
            'email' => 'jane@example.com',
            'course_class' => 'Class C',
            'consent' => 1,
        ]);

        Mail::assertSent(EnquirySubmitted::class, function (EnquirySubmitted $mail) {
            return $mail->hasTo('shujaadrivingsch@gmail.com')
                && $mail->envelope()->subject === 'New enquiry: Class C - Jane Wanjiku'
                && $mail->hasReplyTo('jane@example.com');
        });

        // Submit 4 more times (total 5) then 6th must be rate limited (429).
        for ($i = 0; $i < 4; $i++) {
            $this->post('/enrol', $payload)->assertRedirect('/enrol/thank-you');
        }
        $this->post('/enrol', $payload)->assertStatus(429);
    }
}
