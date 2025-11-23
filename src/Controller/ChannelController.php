<?php

namespace App\Controller;

use App\Entity\Channel;
use App\Repository\ChannelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\ProgramService;

#[Route('/api/v1/channels')]
class ChannelController extends AbstractController
{
    #[Route(path:'', methods: ['GET'])]
    public function index(ChannelRepository $channelRepository): JsonResponse
    {
        $channels = $channelRepository->findAll();
        $data = array_map(fn($channel) => [
            'id' => $channel->getId(),
            'name' => $channel->getName(),
        ], $channels);

        if (empty($data)) {
            $data = [];
        }

        return $this->json($data);
    }

    #[Route(path:'', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $channel = new Channel();
        $channel->setName($data['name'] ?? null);
        $em->persist($channel);
        $em->flush();
        return $this->json(['id' => $channel->getId(), 'name' => $channel->getName()], 201);
    }

    #[Route(path:'/{id}', methods: ['DELETE'])]
    public function delete(int $id, ChannelRepository $channelRepository, EntityManagerInterface $em, ProgramService $programService): JsonResponse
    {
        $channel = $channelRepository->find($id);
        if (!$channel) {
            return $this->json(['error' => 'Channel not found'], 404);
        }

        if ($programService->channelHasPrograms($channel)) {
            return $this->json(['error' => 'Cannot delete channel because it still contains programs'], 409);
        }

        $em->remove($channel);
        $em->flush();
        return $this->json(null, 204);
    }
}

