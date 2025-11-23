<?php

namespace App\Service;

use App\Entity\Channel;
use App\Repository\ProgramRepository;

class ProgramService
{
    private ProgramRepository $programRepository;

    public function __construct(ProgramRepository $programRepository)
    {
        $this->programRepository = $programRepository;
    }

    public function hasOverlap(Channel $channel, \DateTimeInterface $start, \DateTimeInterface $end): bool
    {
        $qb = $this->programRepository->createQueryBuilder('p');
        $qb->where('p.channel = :channel')
            ->andWhere('(:start < p.end AND :end > p.start)')
            ->setParameter('channel', $channel)
            ->setParameter('start', $start)
            ->setParameter('end', $end);
        return count($qb->getQuery()->getResult()) > 0;
    }

    public function checkMissingFields(array $data): array
    {
        $required = ['name', 'start', 'end', 'channel'];
        $missing = [];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $missing[] = $field;
            }
        }
        return $missing;
    }

    public function validateStartAndEnd(\DateTimeInterface $start, \DateTimeInterface $end): bool
    {
        return $start < $end;
    }

    public function channelHasPrograms(Channel $channel): bool
    {
        $qb = $this->programRepository->createQueryBuilder('p');
        $qb->where('p.channel = :channel')
            ->setParameter('channel', $channel);
        return count($qb->getQuery()->getResult()) > 0;
    }
}

