<?php

namespace App\Controller;

use App\Entity\ExhibitionExhibit;
use App\Form\ExhibitionExhibitType;
use App\Repository\ExhibitionExhibitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/exhibition/exhibit')]
final class ExhibitionExhibitController extends AbstractController
{
    #[Route(name: 'app_exhibition_exhibit_index', methods: ['GET'])]
    #[IsGranted("ROLE_CLIENT")]
    public function index(Request $request, ExhibitionExhibitRepository $exhibitionExhibitRepository): Response
    {
        $filters = $request->query->all();
        $itemsPerPage = max(1, min(100, $request->query->getInt('itemsPerPage', 10)));
        $page = max(1, $request->query->getInt('page', 1));
        $result = $exhibitionExhibitRepository->findPage($filters, $page, $itemsPerPage);

        return $this->render('exhibition_exhibit/index.html.twig', [
            'exhibition_exhibits' => $result['items'],
            'filters' => $filters,
            'itemsPerPage' => $itemsPerPage,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($result['total'] / $itemsPerPage)),
        ]);
    }

    #[Route('/new', name: 'app_exhibition_exhibit_new', methods: ['GET', 'POST'])]
    #[IsGranted("ROLE_MANAGER")]
    public function new(Request $request, ExhibitionExhibitRepository $exhibitionExhibitRepository): Response
    {
        $exhibitionExhibit = new ExhibitionExhibit();
        $form = $this->createForm(ExhibitionExhibitType::class, $exhibitionExhibit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $exhibitionExhibitRepository->save($exhibitionExhibit);

            return $this->redirectToRoute('app_exhibition_exhibit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('exhibition_exhibit/new.html.twig', [
            'exhibition_exhibit' => $exhibitionExhibit,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_exhibition_exhibit_show', methods: ['GET'])]
    #[IsGranted("ROLE_CLIENT")]
    public function show(ExhibitionExhibit $exhibitionExhibit): Response
    {
        return $this->render('exhibition_exhibit/show.html.twig', [
            'exhibition_exhibit' => $exhibitionExhibit,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_exhibition_exhibit_edit', methods: ['GET', 'POST'])]
    #[IsGranted("ROLE_MANAGER")]
    public function edit(Request $request, ExhibitionExhibit $exhibitionExhibit, ExhibitionExhibitRepository $exhibitionExhibitRepository): Response
    {
        $form = $this->createForm(ExhibitionExhibitType::class, $exhibitionExhibit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $exhibitionExhibitRepository->save($exhibitionExhibit);

            return $this->redirectToRoute('app_exhibition_exhibit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('exhibition_exhibit/edit.html.twig', [
            'exhibition_exhibit' => $exhibitionExhibit,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_exhibition_exhibit_delete', methods: ['POST'])]
    #[IsGranted("ROLE_ADMIN")]
    public function delete(Request $request, ExhibitionExhibit $exhibitionExhibit, ExhibitionExhibitRepository $exhibitionExhibitRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$exhibitionExhibit->getId(), $request->getPayload()->getString('_token'))) {
            $exhibitionExhibitRepository->delete($exhibitionExhibit);
        }

        return $this->redirectToRoute('app_exhibition_exhibit_index', [], Response::HTTP_SEE_OTHER);
    }
}
