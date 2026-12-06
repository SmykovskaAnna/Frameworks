<?php

namespace App\Controller;

use App\Dto\CreateExhibition;
use App\Entity\Exhibition;
use App\Form\ExhibitionType;
use App\Repository\ExhibitionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/exhibition')]
final class ExhibitionController extends AbstractController
{
    #[Route(name: 'app_exhibition_index', methods: ['GET'])]
    #[IsGranted("ROLE_CLIENT")]
    public function index(Request $request, ExhibitionRepository $exhibitionRepository): Response
    {
        $filters = $request->query->all();
        $itemsPerPage = max(1, min(100, $request->query->getInt('itemsPerPage', 10)));
        $page = max(1, $request->query->getInt('page', 1));
        $result = $exhibitionRepository->findPage($filters, $page, $itemsPerPage);

        return $this->render('exhibition/index.html.twig', [
            'exhibitions' => $result['items'],
            'filters' => $filters,
            'itemsPerPage' => $itemsPerPage,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($result['total'] / $itemsPerPage)),
        ]);
    }

    #[Route(name: 'app_exhibition_create', methods: ['POST'], format: 'json')]
    #[IsGranted('ROLE_MANAGER')]
    public function create(
        #[MapRequestPayload(acceptFormat: 'json')] CreateExhibition $data,
        ExhibitionRepository $exhibitionRepository,
    ): JsonResponse {
        $exhibition = (new Exhibition())
            ->setName(trim($data->name))
            ->setDescription(trim($data->description))
            ->setStartDate(new \DateTime($data->startDate))
            ->setEndDate(new \DateTime($data->endDate));

        $exhibitionRepository->save($exhibition);

        return $this->json([
            'id' => $exhibition->getId(),
            'name' => $exhibition->getName(),
            'description' => $exhibition->getDescription(),
            'startDate' => $data->startDate,
            'endDate' => $data->endDate,
        ], Response::HTTP_CREATED, [
            'Location' => $this->generateUrl('app_exhibition_show', ['id' => $exhibition->getId()]),
        ]);
    }

    #[Route('/{id}', name: 'app_exhibition_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    #[IsGranted("ROLE_CLIENT")]
    public function show(Exhibition $exhibition): Response
    {
        return $this->render('exhibition/show.html.twig', [
            'exhibition' => $exhibition,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_exhibition_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted("ROLE_MANAGER")]
    public function edit(Request $request, Exhibition $exhibition, ExhibitionRepository $exhibitionRepository): Response
    {
        $form = $this->createForm(ExhibitionType::class, $exhibition);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $exhibitionRepository->save($exhibition);

            return $this->redirectToRoute('app_exhibition_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('exhibition/edit.html.twig', [
            'exhibition' => $exhibition,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_exhibition_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted("ROLE_ADMIN")]
    public function delete(Request $request, Exhibition $exhibition, ExhibitionRepository $exhibitionRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$exhibition->getId(), $request->getPayload()->getString('_token'))) {
            $exhibitionRepository->delete($exhibition);
        }

        return $this->redirectToRoute('app_exhibition_index', [], Response::HTTP_SEE_OTHER);
    }
}
