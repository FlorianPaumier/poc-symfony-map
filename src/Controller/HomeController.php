<?php

namespace App\Controller;

use App\Entity\Point;
use App\Repository\PointRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    private const MAX_PAGE_SIZE = 500;

    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(Request $request, PointRepository $pointRepository): JsonResponse
    {
        $limit = min(max((int) $request->query->get('limit', 100), 1), self::MAX_PAGE_SIZE);
        $offset = max((int) $request->query->get('offset', 0), 0);

        return $this->json($pointRepository->findPageAsGeoJson($limit, $offset));
    }

    #[Route('/point', name: 'app_point', methods: ['POST'])]
    public function point(
        EntityManagerInterface $entityManager,
        Request $request,
        PointRepository $pointRepository
    ): JsonResponse {
        $geometry = $request->getPayload()->all()['geometry'] ?? null;

        // Expect [longitude, latitude] as numbers within valid WGS84 ranges.
        if (
            !is_array($geometry)
            || count($geometry) !== 2
            || !is_numeric($geometry[0])
            || !is_numeric($geometry[1])
            || abs((float) $geometry[0]) > 180
            || abs((float) $geometry[1]) > 90
        ) {
            return $this->json(
                ['error' => 'geometry must be [longitude, latitude] within WGS84 bounds'],
                Response::HTTP_BAD_REQUEST
            );
        }

        // Cast to float so only numeric literals reach the WKT string.
        $point = (new Point())->setGeometry(sprintf(
            'POINT(%F %F)',
            (float) $geometry[0],
            (float) $geometry[1]
        ));

        $entityManager->persist($point);
        $entityManager->flush();

        return $this->json(
            ['id' => $point->getId(), 'geometry' => $point->getGeometry()],
            Response::HTTP_CREATED
        );
    }
}
