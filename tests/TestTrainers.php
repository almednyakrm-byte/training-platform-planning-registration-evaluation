<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\TrainersController;
use App\Repository\TrainersRepository;
use App\Entity\Trainers;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class TestTrainers extends TestCase
{
    private $trainerController;
    private $trainerRepository;
    private $tokenStorage;

    protected function setUp(): void
    {
        $this->trainerRepository = $this->createMock(TrainersRepository::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);
        $this->trainerController = new TrainersController($this->trainerRepository, $this->tokenStorage);
    }

    public function testGetTrainers()
    {
        $this->trainerRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                new Trainers('John Doe', 'john@example.com'),
                new Trainers('Jane Doe', 'jane@example.com'),
            ]);

        $response = $this->trainerController->getTrainers();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetTrainer()
    {
        $trainer = new Trainers('John Doe', 'john@example.com');
        $this->trainerRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($trainer);

        $response = $this->trainerController->getTrainer(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetTrainerNotFound()
    {
        $this->trainerRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->trainerController->getTrainer(1);
    }

    public function testCreateTrainer()
    {
        $trainer = new Trainers('John Doe', 'john@example.com');
        $this->trainerRepository->expects($this->once())
            ->method('save')
            ->with($trainer);

        $request = new Request([], [], ['name' => 'John Doe', 'email' => 'john@example.com']);
        $response = $this->trainerController->createTrainer($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateTrainer()
    {
        $trainer = new Trainers('John Doe', 'john@example.com');
        $this->trainerRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($trainer);
        $this->trainerRepository->expects($this->once())
            ->method('save')
            ->with($trainer);

        $request = new Request([], [], ['name' => 'John Doe', 'email' => 'john@example.com']);
        $response = $this->trainerController->updateTrainer(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateTrainerNotFound()
    {
        $this->trainerRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->trainerController->updateTrainer(1, new Request());
    }

    public function testDeleteTrainer()
    {
        $trainer = new Trainers('John Doe', 'john@example.com');
        $this->trainerRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($trainer);
        $this->trainerRepository->expects($this->once())
            ->method('remove')
            ->with($trainer);

        $response = $this->trainerController->deleteTrainer(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteTrainerNotFound()
    {
        $this->trainerRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->trainerController->deleteTrainer(1);
    }
}