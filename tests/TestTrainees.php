// TestTrainees.php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\TraineesController;
use App\Repository\TraineesRepository;
use App\Entity\Trainee;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Paginator\PaginationInterface;
use Symfony\Component\Paginator\PaginatorInterface;
use Symfony\Component\Routing\RouterInterface;

class TestTrainees extends TestCase
{
    private $traineesController;
    private $traineesRepository;
    private $trainee;
    private $request;
    private $router;
    private $paginator;
    private $pdo;

    protected function setUp(): void
    {
        $this->traineesRepository = $this->createMock(TraineesRepository::class);
        $this->trainee = new Trainee();
        $this->trainee->setId(1);
        $this->trainee->setName('John Doe');
        $this->trainee->setEmail('john.doe@example.com');

        $this->request = $this->createMock(Request::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->paginator = $this->createMock(PaginatorInterface::class);

        $this->pdo = $this->createMock(\PDO::class);
        $this->pdo->method('prepare')->willReturn($this->createMock(\PDOStatement::class));

        $this->traineesController = new TraineesController(
            $this->traineesRepository,
            $this->router,
            $this->paginator,
            $this->pdo
        );
    }

    public function testGetTrainees(): void
    {
        $this->traineesRepository->method('findAll')->willReturn([$this->trainee]);
        $response = $this->traineesController->getTrainees($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetTrainee(): void
    {
        $this->traineesRepository->method('find')->willReturn($this->trainee);
        $this->request->method('get')->willReturn(1);
        $response = $this->traineesController->getTrainee($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetTraineeNotFound(): void
    {
        $this->traineesRepository->method('find')->willReturn(null);
        $this->request->method('get')->willReturn(1);
        $this->expectException(NotFoundHttpException::class);
        $this->traineesController->getTrainee($this->request);
    }

    public function testCreateTrainee(): void
    {
        $this->traineesRepository->method('save')->willReturn($this->trainee);
        $this->request->method('request')->willReturn(['name' => 'Jane Doe', 'email' => 'jane.doe@example.com']);
        $response = $this->traineesController->createTrainee($this->request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateTrainee(): void
    {
        $this->traineesRepository->method('find')->willReturn($this->trainee);
        $this->request->method('get')->willReturn(1);
        $this->request->method('request')->willReturn(['name' => 'Jane Doe', 'email' => 'jane.doe@example.com']);
        $response = $this->traineesController->updateTrainee($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testUpdateTraineeNotFound(): void
    {
        $this->traineesRepository->method('find')->willReturn(null);
        $this->request->method('get')->willReturn(1);
        $this->expectException(NotFoundHttpException::class);
        $this->traineesController->updateTrainee($this->request);
    }

    public function testDeleteTrainee(): void
    {
        $this->traineesRepository->method('find')->willReturn($this->trainee);
        $this->request->method('get')->willReturn(1);
        $response = $this->traineesController->deleteTrainee($this->request);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteTraineeNotFound(): void
    {
        $this->traineesRepository->method('find')->willReturn(null);
        $this->request->method('get')->willReturn(1);
        $this->expectException(NotFoundHttpException::class);
        $this->traineesController->deleteTrainee($this->request);
    }
}