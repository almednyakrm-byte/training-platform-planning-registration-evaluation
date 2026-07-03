<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\CoursesController;
use App\Repository\CoursesRepository;
use App\Entity\Courses;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestCourses extends TestCase
{
    private $coursesController;
    private $coursesRepository;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock('PDO');
        $this->coursesRepository = $this->createMock(CoursesRepository::class);
        $this->coursesController = new CoursesController($this->coursesRepository);
    }

    public function testGetCourses(): void
    {
        $courses = [
            new Courses('Course 1', 'Description 1'),
            new Courses('Course 2', 'Description 2'),
        ];

        $this->coursesRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($courses);

        $response = $this->coursesController->getCourses();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($courses), $response->getContent());
    }

    public function testGetCourse(): void
    {
        $course = new Courses('Course 1', 'Description 1');

        $this->coursesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($course);

        $response = $this->coursesController->getCourse(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($course), $response->getContent());
    }

    public function testGetCourseNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->coursesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->coursesController->getCourse(1);
    }

    public function testCreateCourse(): void
    {
        $course = new Courses('Course 1', 'Description 1');

        $this->coursesRepository->expects($this->once())
            ->method('save')
            ->with($course);

        $request = new Request();
        $request->request->set('name', 'Course 1');
        $request->request->set('description', 'Description 1');

        $response = $this->coursesController->createCourse($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($course), $response->getContent());
    }

    public function testUpdateCourse(): void
    {
        $course = new Courses('Course 1', 'Description 1');

        $this->coursesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($course);

        $this->coursesRepository->expects($this->once())
            ->method('save')
            ->with($course);

        $request = new Request();
        $request->request->set('name', 'Course 1');
        $request->request->set('description', 'Description 1');

        $response = $this->coursesController->updateCourse(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($course), $response->getContent());
    }

    public function testUpdateCourseNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->coursesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $request->request->set('name', 'Course 1');
        $request->request->set('description', 'Description 1');

        $this->coursesController->updateCourse(1, $request);
    }

    public function testDeleteCourse(): void
    {
        $course = new Courses('Course 1', 'Description 1');

        $this->coursesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($course);

        $this->coursesRepository->expects($this->once())
            ->method('remove')
            ->with($course);

        $response = $this->coursesController->deleteCourse(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteCourseNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->coursesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->coursesController->deleteCourse(1);
    }
}


This test file covers the following scenarios:

- `testGetCourses`: Tests the GET request to retrieve all courses.
- `testGetCourse`: Tests the GET request to retrieve a single course by ID.
- `testGetCourseNotFound`: Tests the GET request to retrieve a non-existent course by ID.
- `testCreateCourse`: Tests the POST request to create a new course.
- `testUpdateCourse`: Tests the PUT request to update an existing course.
- `testUpdateCourseNotFound`: Tests the PUT request to update a non-existent course.
- `testDeleteCourse`: Tests the DELETE request to delete an existing course.
- `testDeleteCourseNotFound`: Tests the DELETE request to delete a non-existent course.

Each test method uses the `createMock` method to create a mock object for the `PDO` and `CoursesRepository` classes. The `expects` method is used to define the expected behavior of the mock objects. The `willReturn` method is used to specify the return value of the mock objects. The `assert` methods are used to verify the expected behavior of the controller methods.