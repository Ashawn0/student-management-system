<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\DiscussionPost;
use App\Models\DiscussionThread;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Resource;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $instructor = User::factory()->create([
            'name' => 'Professor Ada Lovelace',
            'email' => 'professor@example.com',
            'role' => 'instructor',
            'headline' => 'Computer Science Chair',
            'bio' => 'Teaches distributed systems and guides the capstone cohort.',
        ]);

        $students = User::factory()
            ->count(6)
            ->state(['role' => 'student'])
            ->sequence(
                ['name' => 'Taylor Brooks', 'email' => 'taylor@example.com'],
                ['name' => 'Jordan Rivera', 'email' => 'jordan@example.com'],
                ['name' => 'Morgan Chen', 'email' => 'morgan@example.com'],
                ['name' => 'Casey Alvarez', 'email' => 'casey@example.com'],
                ['name' => 'Reese Patel', 'email' => 'reese@example.com'],
                ['name' => 'Jamie Singh', 'email' => 'jamie@example.com'],
            )
            ->create();

        $course = Course::create([
            'instructor_id' => $instructor->id,
            'code' => 'CS-401',
            'title' => 'Collaborative Systems Design',
            'term' => 'Winter 2025',
            'description' => 'Project-based exploration of modern product delivery, documentation, and presentation.',
            'status' => 'published',
            'visibility' => 'institution',
            'enrollment_code' => 'CS401WIN',
            'credits' => 4,
            'starts_at' => Carbon::now()->subWeek(),
            'ends_at' => Carbon::now()->addMonths(2),
        ]);

        foreach ($students as $student) {
            CourseEnrollment::create([
                'course_id' => $course->id,
                'user_id' => $student->id,
                'role' => 'student',
                'status' => 'active',
                'joined_at' => now(),
            ]);
        }

        $foundations = $course->modules()->create([
            'title' => 'Foundations',
            'description' => 'Kick-off, playing with requirements, and high-level architecture.',
            'position' => 1,
            'publish_at' => now()->subDays(3),
        ]);

        $delivery = $course->modules()->create([
            'title' => 'Delivery & Feedback',
            'description' => 'Async collaboration, review cycles, and showcase prep.',
            'position' => 2,
            'publish_at' => now()->addDays(2),
        ]);

        $foundations->lessons()->createMany([
            [
                'title' => 'Course Logistics',
                'summary' => 'Expectations, tooling, grading, and open Q&A.',
                'content' => 'Slides + recording available in the resource hub.',
            ],
            [
                'title' => 'User Journey Mapping',
                'summary' => 'Hands-on activity focusing on storyboarding.',
                'content' => 'Bring sticky notes; we will map flows live.',
            ],
        ]);

        $delivery->lessons()->create([
            'title' => 'Narratives & Demo prep',
            'summary' => 'Crafting a tight walkthrough for professors.',
            'content' => 'Demo template + checklist included.',
        ]);

        $course->resources()->create([
            'type' => 'link',
            'title' => 'Project Charter Template',
            'description' => 'Use this to scope your project pitch.',
            'external_url' => 'https://example.com/templates/charter',
        ]);

        $assignment = $course->assignments()->create([
            'module_id' => $foundations->id,
            'title' => 'Sprint 1 Brief',
            'instructions' => 'Outline the problem, success metrics, and initial architecture sketch.',
            'submission_type' => 'both',
            'max_score' => 100,
            'open_at' => now()->subDay(),
            'due_at' => now()->addDays(5),
        ]);

        $students->take(3)->each(function (User $student) use ($assignment) {
            $assignment->submissions()->create([
                'student_id' => $student->id,
                'status' => 'submitted',
                'content' => 'Draft uploaded via shared doc link.',
                'submitted_at' => now()->subHours(rand(1, 24)),
            ]);
        });

        $course->announcements()->create([
            'author_id' => $instructor->id,
            'title' => 'Welcome & Kick-off recording',
            'body' => 'Posting the kickoff deck + recording. Drop questions in the discussion thread.',
            'is_pinned' => true,
            'publish_at' => now()->subDays(2),
            'published_at' => now()->subDays(2),
        ]);

        $thread = $course->discussionThreads()->create([
            'author_id' => $students->first()->id,
            'title' => 'Recommended research repos?',
            'body' => 'Any favorite resources for early user interviews?',
            'last_activity_at' => now()->subHours(6),
        ]);

        $thread->posts()->create([
            'author_id' => $instructor->id,
            'body' => 'Check the curated list in the resource hub and the optional reading from IDEO.',
        ]);

        $thread->posts()->create([
            'author_id' => $students->get(1)->id,
            'body' => 'We used the Nielsen Norman Group playbook last semester and loved it.',
        ]);
    }
}
