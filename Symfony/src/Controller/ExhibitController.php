<?php

namespace App\Controller;

use App\Entity\Exhibit;
use App\Form\ExhibitType;
use App\Repository\ExhibitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/exhibit')]
final class ExhibitController extends AbstractController
{
    #[Route(name: 'app_exhibit_index', methods: ['GET'])]
    #[IsGranted("ROLE_CLIENT")]
    public function index(Request $request, ExhibitRepository $exhibitRepository): Response
    {
        $filters = $request->query->all();
        $itemsPerPage = max(1, min(100, $request->query->getInt('itemsPerPage', 10)));
        $page = max(1, $request->query->getInt('page', 1));
        $result = $exhibitRepository->findPage($filters, $page, $itemsPerPage);

        return $this->render('exhibit/index.html.twig', [
            'exhibits' => $result['items'],
            'filters' => $filters,
            'itemsPerPage' => $itemsPerPage,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($result['total'] / $itemsPerPage)),
        ]);
    }

    #[Route('/new', name: 'app_exhibit_new', methods: ['GET', 'POST'])]
    #[IsGranted("ROLE_MANAGER")]
    public function new(Request $request, ExhibitRepository $exhibitRepository): Response
    {
        $exhibit = new Exhibit();
        $form = $this->createForm(ExhibitType::class, $exhibit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $exhibitRepository->save($exhibit);

            return $this->redirectToRoute('app_exhibit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('exhibit/new.html.twig', [
            'exhibit' => $exhibit,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_exhibit_show', methods: ['GET'])]
    #[IsGranted("ROLE_CLIENT")]
    public function show(Exhibit $exhibit): Response
    {
        return $this->render('exhibit/show.html.twig', [
            'exhibit' => $exhibit,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_exhibit_edit', methods: ['GET', 'POST'])]
    #[IsGranted("ROLE_MANAGER")]
    public function edit(Request $request, Exhibit $exhibit, ExhibitRepository $exhibitRepository): Response
    {
        $form = $this->createForm(ExhibitType::class, $exhibit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $exhibitRepository->save($exhibit);

            return $this->redirectToRoute('app_exhibit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('exhibit/edit.html.twig', [
            'exhibit' => $exhibit,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_exhibit_delete', methods: ['POST'])]
    #[IsGranted("ROLE_ADMIN")]
    public function delete(Request $request, Exhibit $exhibit, ExhibitRepository $exhibitRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$exhibit->getId(), $request->getPayload()->getString('_token'))) {
            $exhibitRepository->delete($exhibit);
        }

        return $this->redirectToRoute('app_exhibit_index', [], Response::HTTP_SEE_OTHER);
    }
}
