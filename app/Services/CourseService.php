<?php

namespace App\Services;

use App\Models\Course;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use App\Repositories\Interfaces\EnrollmentRepositoryInterface;
use App\Repositories\Interfaces\PaymentRepositoryInterface;
use App\Repositories\Interfaces\GroupRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CourseService
{
    protected $courseRepository;
    protected $enrollmentRepository;
    protected $paymentRepository;
    protected $groupRepository;

    public function __construct(
        CourseRepositoryInterface $courseRepository,
        EnrollmentRepositoryInterface $enrollmentRepository,
        PaymentRepositoryInterface $paymentRepository,
        GroupRepositoryInterface $groupRepository
    ) {
        $this->courseRepository = $courseRepository;
        $this->enrollmentRepository = $enrollmentRepository;
        $this->paymentRepository = $paymentRepository;
        $this->groupRepository = $groupRepository;
    }

    /**
     * Get all courses with their teacher and interests.
     *
     * @return Collection
     */
    public function getAllCourses(): Collection
    {
        return $this->courseRepository->all();
    }

    public function filterCourses(array $filters): Collection
    {
        return $this->courseRepository->filter($filters);
    }

    /**
     * Get courses created by a specific teacher.
     *
     * @param int $teacherId
     * @return Collection
     */
    public function getTeacherCourses(int $teacherId): Collection
    {
        return $this->courseRepository->findByTeacher($teacherId);
    }

    /**
     * Get recommended courses for a student based on their interests.
     *
     * @param \App\Models\User $student
     * @return Collection
     */
    public function getRecommendedCourses($student): Collection
    {
        $interestIds = $student->interests->pluck('id')->toArray();
        return $this->courseRepository->getRecommended($interestIds);
    }

    public function getStudentEnrolledCourses(int $userId): Collection
    {
        return $this->courseRepository->findEnrolledByUser($userId);
    }

    /**
     * Create a new course.
     *
     * @param array $data
     * @param int $teacherId
     * @return Course
     */
    public function createCourse(array $data, int $teacherId): Course
    {
        $data['teacher_id'] = $teacherId;
        return $this->courseRepository->create($data);
    }

    /**
     * Get course details with specific relations for the teacher.
     *
     * @param Course $course
     * @return Course
     */
    public function getCourseDetailsForTeacher(Course $course): Course
    {
        return $course->load(['interests', 'students', 'groups.users']);
    }

    /**
     * Get course details with specific relations for the student.
     *
     * @param Course $course
     * @return Course
     */
    public function getCourseDetailsForStudent(Course $course): Course
    {
        return $course->load(['teacher', 'interests']);
    }

    /**
     * Quit a course for a student.
     *
     * @param \App\Models\User $user
     * @param Course $course
     * @return bool
     */
    public function quitCourse($user, Course $course): bool
    {
        if (!$this->enrollmentRepository->delete($user->id, $course->id)) {
            return false;
        }

        $this->groupRepository->detachUser($user->id, $course->id);

        return true;
    }

    /**
     * Calculate statistics for a course.
     *
     * @param Course $course
     * @return array
     */
    public function getCourseStatistics(Course $course): array
    {
        return [
            'course_title' => $course->title,
            'total_students' => $course->students()->count(),
            'total_groups' => $course->groups()->count(),
            'total_revenue' => $this->paymentRepository->getSumByCourse($course->id),
        ];
    }

    /**
     * Update an existing course.
     *
     * @param Course $course
     * @param array $data
     * @return Course
     */
    public function updateCourse(Course $course, array $data): Course
    {
        return $this->courseRepository->update($course, $data);
    }

    /**
     * Delete a course.
     *
     * @param Course $course
     * @return bool|null
     */
    public function deleteCourse(Course $course): ?bool
    {
        return $this->courseRepository->delete($course);
    }
}
