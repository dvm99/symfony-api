<?php

namespace App\Controller;

use App\Entity\Program;
use App\Repository\ProgramRepository;
use App\Repository\ChannelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\ProgramService;

#[Route('/api/v1/programs')]
class ProgramController extends AbstractController
{
    #[Route(path:'', methods: ['GET'])]
    public function index(ProgramRepository $programRepository): JsonResponse
    {
        $programs = $programRepository->findAll();
        $data = array_map(fn($program) => [
            'id' => $program->getId(),
            'name' => $program->getName(),
            'start' => $program->getStart()?->format('c'),
            'end' => $program->getEnd()?->format('c'),
            'channel' => $program->getChannel()?->getId(),
        ], $programs);

        if (empty($data)) {
            $data = [];
        }

        return $this->json($data);
    }

    #[Route(path:'/channel/{channel}', methods: ['GET'])]
    public function getByChannel(int $channel, ProgramRepository $programRepository): JsonResponse
    {
        $programs = $programRepository->findBy(['channel' => $channel]);
        $data = array_map(fn($program) => [
            'id' => $program->getId(),
            'name' => $program->getName(),
            'start' => $program->getStart()?->format('c'),
            'end' => $program->getEnd()?->format('c'),
            'channel' => $program->getChannel()?->getId(),
        ], $programs);

        if (empty($data)) {
            $data = [];
        }

        return $this->json($data);
    }

    /**
     * @throws Exception
     */
    #[Route(path:'', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, ChannelRepository $channelRepository, ProgramService $programService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $missingFields = $programService->checkMissingFields($data);
        if (!empty($missingFields)) {
            return $this->json([
                'error' => 'Missing required fields',
                'fields' => $missingFields
            ], 400);
        }

        $channel = $channelRepository->find($data['channel']);
        if (!$channel) {
            return $this->json(['error' => 'Channel not found'], 404);
        }

        $start = new \DateTime($data['start']);
        $end = new \DateTime($data['end']);

        if (!$programService->validateStartAndEnd($start, $end)) {
            return $this->json(['error' => 'Invalid start and end times'], 400);
        }

        if ($programService->hasOverlap($channel, $start, $end)) {
            return $this->json(['error' => 'Overlapping program exists in this channel'], 409);
        }

        $program = new Program();
        $program->setName($data['name']);
        $program->setStart($start);
        $program->setEnd($end);
        $program->setChannel($channel);

        $em->persist($program);
        $em->flush();
        return $this->json([
            'id' => $program->getId(),
            'name' => $program->getName(),
            'start' => $program->getStart()?->format('c'),
            'end' => $program->getEnd()?->format('c'),
            'channel' => $program->getChannel()?->getId(),
        ], 201);
    }

    #[Route(path:'/{id}', methods: ['DELETE'])]
    public function delete(int $id, ProgramRepository $programRepository, EntityManagerInterface $em): JsonResponse
    {
        $program = $programRepository->find($id);
        if (!$program) {
            return $this->json(['error' => 'Program not found'], 404);
        }
        $em->remove($program);
        $em->flush();
        return $this->json(null, 204);
    }
}

