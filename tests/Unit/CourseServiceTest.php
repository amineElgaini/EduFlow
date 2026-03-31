<?php

namespace Tests\Unit;

use App\Models\Course;
use App\Models\User;
use App\Models\Group;
use App\Models\Enrollment;
use App\Services\CourseService;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use App\Repositories\Interfaces\EnrollmentRepositoryInterface;
use App\Repositories\Interfaces\PaymentRepositoryInterface;
use App\Repositories\Interfaces\GroupRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryTestCase;
use PHPUnit\Framework\TestCase;

class CourseServiceTest extends TestCase
{
    protected $courseRepository;
    protected $enrollmentRepository;
    protected $paymentRepository;
    protected $groupRepository;
    protected $courseService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->courseRepository = Mockery::mock(CourseRepositoryInterface::class);
        $this->enrollmentRepository = Mockery::mock(EnrollmentRepositoryInterface::class);
        $this->paymentRepository = Mockery::mock(PaymentRepositoryInterface::class);
        $this->groupRepository = Mockery::mock(GroupRepositoryInterface::class);

        $this->courseService = new CourseService(
            $this->courseRepository,
            $this->enrollmentRepository,
            $this->paymentRepository,
            $this->groupRepository
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_it_can_get_all_courses()
    {
        $courses = new Collection([new Course()]);
        $this->courseRepository->shouldReceive('all')
            ->once()
            ->andReturn($courses);

        $result = $this->courseService->getAllCourses();

        $this->assertEquals($courses, $result);
    }

    public function test_it_can_get_teacher_courses()
    {
        $teacherId = 1;
        $courses = new Collection([new Course()]);
        $this->courseRepository->shouldReceive('findByTeacher')
            ->once()
            ->with($teacherId)
            ->andReturn($courses);

        $result = $this->courseService->getTeacherCourses($teacherId);

        $this->assertEquals($courses, $result);
    }

    public function test_it_can_create_a_course()
    {
        $teacherId = 1;
        $data = ['title' => 'New Course'];
        $course = new Course($data + ['teacher_id' => $teacherId]);

        $this->courseRepository->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($arg) use ($teacherId) {
                return $arg['teacher_id'] === $teacherId && $arg['title'] === 'New Course';
            }))
            ->andReturn($course);

        $result = $this->courseService->createCourse($data, $teacherId);

        $this->assertEquals($course, $result);
    }

    public function test_it_can_get_course_details_for_teacher()
    {
        $course = Mockery::mock(Course::class);
        $course->shouldReceive('load')
            ->once()
            ->with(['interests', 'students', 'groups.users'])
            ->andReturnSelf();

        $result = $this->courseService->getCourseDetailsForTeacher($course);

        $this->assertEquals($course, $result);
    }

    public function test_it_can_get_course_details_for_student()
    {
        $course = Mockery::mock(Course::class);
        $course->shouldReceive('load')
            ->once()
            ->with(['teacher', 'interests'])
            ->andReturnSelf();

        $result = $this->courseService->getCourseDetailsForStudent($course);

        $this->assertEquals($course, $result);
    }

    public function test_it_can_quit_a_course_successfully()
    {
        $user = new User(['id' => 1]);
        $user->id = 1; // Explicitly set if fillable doesn't include it
        $course = new Course(['id' => 1]);
        $course->id = 1;

        $this->enrollmentRepository->shouldReceive('delete')
            ->once()
            ->with($user->id, $course->id)
            ->andReturn(true);

        $this->groupRepository->shouldReceive('detachUser')
            ->once()
            ->with($user->id, $course->id);

        $result = $this->courseService->quitCourse($user, $course);

        $this->assertTrue($result);
    }

    public function test_it_returns_false_if_enrollment_deletion_fails()
    {
        $user = new User(['id' => 1]);
        $user->id = 1;
        $course = new Course(['id' => 1]);
        $course->id = 1;

        $this->enrollmentRepository->shouldReceive('delete')
            ->once()
            ->with($user->id, $course->id)
            ->andReturn(false);

        $result = $this->courseService->quitCourse($user, $course);

        $this->assertFalse($result);
    }

    public function test_it_can_get_course_statistics()
    {
        $course = Mockery::mock(Course::class);
        $course->shouldReceive('getAttribute')->with('title')->andReturn('Test Course');
        $course->shouldReceive('getAttribute')->with('id')->andReturn(1);
        
        $studentsMock = Mockery::mock();
        $studentsMock->shouldReceive('count')->once()->andReturn(10);
        $course->shouldReceive('students')->once()->andReturn($studentsMock);

        $groupsMock = Mockery::mock();
        $groupsMock->shouldReceive('count')->once()->andReturn(2);
        $course->shouldReceive('groups')->once()->andReturn($groupsMock);

        $this->paymentRepository->shouldReceive('getSumByCourse')
            ->once()
            ->with(1)
            ->andReturn(500.0);

        $result = $this->courseService->getCourseStatistics($course);

        $this->assertEquals([
            'course_title' => 'Test Course',
            'total_students' => 10,
            'total_groups' => 2,
            'total_revenue' => 500.0,
        ], $result);
    }

    public function test_it_can_update_a_course()
    {
        $course = new Course();
        $data = ['title' => 'Updated Course'];

        $this->courseRepository->shouldReceive('update')
            ->once()
            ->with($course, $data)
            ->andReturn($course);

        $result = $this->courseService->updateCourse($course, $data);

        $this->assertEquals($course, $result);
    }

    public function test_it_can_delete_a_course()
    {
        $course = new Course();

        $this->courseRepository->shouldReceive('delete')
            ->once()
            ->with($course)
            ->andReturn(true);

        $result = $this->courseService->deleteCourse($course);

        $this->assertTrue($result);
    }
}
